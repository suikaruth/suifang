<?php
/**
 * 短信发送
 * @author alan
 * Date: 18/11/22
 */
namespace App\Http\Logic;

use App\Http\Models\SysSmsLog;
use Flc\Dysms\Client;
use Flc\Dysms\Request\SendSms;


class SmsSendLogic
{
    private $msg_template;

    public function __construct()
    {
        $this->msg_template = [
            '直播半小时前通知主播'=>'SMS_139231141'
        ];
    }

    /**
     * 订单相关场景发送短息
     */
    public function send($phone, $userType, $sendType, $msgTitle, $zhiboTitle){
        if($phone == ''){
            return ['code'=>100,'msg'=>'手机号不能为空'];
        }
        $sysSmsLogModel = new SysSmsLog();
        $random = getRandom();
        //调用接口发送短信
        $config = [
            'accessKeyId'    => 'LTAI1twEbxJHltQG',
            'accessKeySecret' => 'ZDDqH6rX2wRoAAsxREVtvvhAppmStj',
        ];
        $client  = new Client($config);
        $sendSms = new SendSms;
        $msgTemps = $this->msg_template;
        $sendSms->setPhoneNumbers($phone);
        $sendSms->setSignName('慧兰医疗HL');
        $sendSms->setTemplateCode($msgTemps[$msgTitle]);
        $sendSms->setTemplateParam(['zhibo_title' => $zhiboTitle]);
        $sendSms->setOutId('');
        $result = $client->execute($sendSms);
        $response = objToArr($result);

        if($response['Code'] == 'OK' && $response['Message']=='OK' ){
            //记录短信日志
            $sysSmsLogModel->type = $userType;
            $sysSmsLogModel->sms_type = $sendType;
            $sysSmsLogModel->phone = $phone;
            $sysSmsLogModel->verify_code = $random;
            $sysSmsLogModel->contents = '' ;
            $sysSmsLogModel->return_data = \GuzzleHttp\json_encode($response);
            $sysSmsLogModel->send_url = '';
            $sysSmsLogModel->send_time = date('Y-m-d H:i:s',time());
            $sysSmsLogModel->return_time = date('Y-m-d H:i:s',time());
            //   $sysSmsLogModel->add_ip = ip2long( $this->get_client_ip());
            $sysSmsLogModel->save();
            return ['code'=>200,'msg'=>$response['Message']];
        }else{
            return ['code'=>102,'msg'=>$response['Message']];
        }

    }

}