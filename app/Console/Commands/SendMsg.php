<?php
/**
 * Created by PhpStorm.
 * User: 葛灬先生
 * Date: 2018/12/5
 * Time: 10:57
 */

namespace App\Console\Commands;


use App\Http\Models\Message;
use App\Http\Models\PatientPlan;
use Flc\Dysms\Client;
use Flc\Dysms\Request\SendSms;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SendMsg extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'msg {action}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '短消息发送';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
        $this->patientPlanModel = new PatientPlan();
        $this->messageModel = new Message();

    }

    /**
     * Execute the console command.
     * php /Users/alan/zhongpuda/yhdj/artisan order action
     * @return mixed
     */
    public function handle()
    {
        $params = $this->arguments();
        $action = $params['action'];
        $this->info("send msg");
        switch ($action){
            case 'send':
                $this->send();
                break;
        }
        $this->info("over");
    }


    /**
     * 订单相关场景发送短息
     */
    public function send(){
        $where['is_del'] = 0;
        $where['status'] = 1;
        $patientPlanList=$this->patientPlanModel
            ->with(['patient'])
            ->where($where)
            ->whereBetween('start_time',[strtotime(date('Y-m-d',time())),strtotime(date('Y-m-d',time()).' 23:59:59')])
            ->get()->toArray();
        DB::beginTransaction();
        foreach ($patientPlanList as $key => $val){
            $params = [];
            $phone = $val['patient']['phone'];
            if($val['type'] == 1){
                $params['type'] = '随访';
            }elseif ($val['type'] == 2){
                $params['type'] = '宣教';
            }

            //调用接口发送短信
            $config = [
                'accessKeyId'    => 'LTAI1twEbxJHltQG',
                'accessKeySecret' => 'ZDDqH6rX2wRoAAsxREVtvvhAppmStj',
            ];
            $client  = new Client($config);
            $sendSms = new SendSms;
            $sendSms->setPhoneNumbers($phone);
            $sendSms->setSignName('慧兰医疗');
            $sendSms->setTemplateCode('SMS_152284049');
            $sendSms->setTemplateParam($params);
            $sendSms->setOutId('');
            $result = $client->execute($sendSms);
            $response = objToArr($result);

            if($response['Code'] == 'OK' && $response['Message']=='OK' ){
                //插入消息库
                $messageData['hospital_id'] = $val['patient']['hospital_id'];
                $messageData['patient_id'] = $val['patient_id'];
                $messageData['patient_plan_id'] = $val['id'];
                $messageData['type'] = $val['type'];
                $messageData['remind_flag'] = 0;
                $messageData['created_at'] = time();
                if($val['type'] == 1){
                    $messageData['title'] = '随访消息';
                    $messageData['content'] = '您有新的随访计划待处理';
                }elseif ($val['type'] == 2){
                    $messageData['title'] = '宣教消息';
                    $messageData['content'] = '您有新的宣教计划待处理';
                }
                $messageId=$this->messageModel->insertGetId($messageData);
                if (!$messageId){
                    DB::rollback();
                    return $this->info('error');
                }
            }else{
                DB::rollback();
                return $this->info('error');
            }
        }
        DB::commit();
        return $this->info('success');


    }

}