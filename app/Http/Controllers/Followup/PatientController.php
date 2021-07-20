<?php

namespace App\Http\Controllers\Followup;

use App\Http\Controllers\BackendController;
use App\Http\Logic\FollowupGroupLogic;
use App\Http\Logic\PatientLogic;
use App\Http\Models\Bodysign;
use App\Http\Models\BodysignDic;
use App\Http\Models\Dict;
use App\Http\Models\Followup;
use App\Http\Models\FollowupAnswer;
use App\Http\Models\FollowupGroupPatient;
use App\Http\Models\FollowupQuestion;
use App\Http\Models\Message;
use App\Http\Models\Mission;
use App\Http\Models\Patient;
use App\Http\Models\PatientGroup;
use App\Http\Models\PatientPlan;
use App\Http\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PatientController extends BackendController
{
    /**
     * constructer.
     *
     */
    public function __construct()
    {
        parent::__construct();
        $this->logic = new PatientLogic();
        $this->model = new Patient();
    }

    public function index(Request $request)
    {

        $list = $this->logic->getList($request,$this->admin_id,$this->hospital_id,$this->department_id,true);

        if ($list){
            foreach ($list as &$item){
                $item['format_sex'] = $this->model->mp_sex[$item['sex']];
            }
        }
        $this->getDeps();
        $this->getfollowupgroup();

        return admin_view('patient.index',compact('list'));
    }

    /**
     * 编辑、添加
     */
    public function edit(Request $request,$id = 0){
        if($this->isPost()){
            $post = $request->all();
            if ($this->admin_id != 1){
                $post['hospital_id'] = $this->hospital_id;
            }
            $msg = $this->logic->edit($post);
            $msg['url'] = '/followup/patient/index';
            return $this->ajaxReturnWithQuery($msg);
        }
        $info = $this->logic->getInfo($id);

        //获取负责人列表
        $this->getAdmins();

        return admin_view('patient.edit')->with('info',$info);
    }

    /**
     * 出院患者信息同步
     */
    public function rsynchospitalpatient(){

    }

    /**
     * 群发留言
     */
    public function batchsendmessage(Request $request){
        if ($this->isPost()){
            $patient_ids = $request->input('patient_ids');
            if ($patient_ids == ''){
                return $this->ajaxReturn(['code'=>100,'msg'=>'请勾选患者']);
            }
            $list = $this->logic->getList($request, $this->admin_id, $this->hospital_id,false);
            if ($list){
                foreach ($list as $item){
                    $messageModel = new Message();
                    $data = [];
                    $data['patient_id'] = $item['id'];
                    $data['hospital_id'] = $item['hospital_id'];
                    $data['type'] = 3;
                    $data['title']   = $request->input('title');
                    $data['content'] = $request->input('content');
                    $data['admin_id']= $this->admin_id;
                    $data['created_at'] = time();
                    $messageModel->insert($data);
                }
            }
            return $this->ajaxReturnWithQuery(['code'=>200,'msg'=>'操作成功','url'=>'/followup/patient/index']);
        }
        return admin_view('patient.batchsendmessage');
    }

    /**
     * 群发短信
     */
    public function batchsendsms(){

    }

    /**
     * 批量加入随访组
     */
    public function batchaddfollowupgroup(Request $request){
        if ($this->isPost()){
            $patient_ids = $request->input('patient_ids');
            if ($patient_ids == ''){
                return $this->ajaxReturn(['code'=>100,'msg'=>'请勾选患者']);
            }
            $patient_ids = explode(',',$patient_ids);
            if ($patient_ids){
                foreach ($patient_ids as $patient_id){
                    $where = [];
                    $where['patient_id'] = $patient_id;
                    $where['followup_group_id'] = $request->input('followup_group_id');
                    $followupgroupModel = new FollowupGroupPatient();
                    $count = $followupgroupModel->getCount($where);
                    if($count > 0) continue;
                    unset($where);

                    $followupgroupModel = new FollowupGroupPatient();
                    $data = [];
                    $data['patient_id'] = $patient_id;
                    $data['followup_group_id'] = $request->input('followup_group_id');
                    $data['created_at'] = time();
                    $followupgroupModel->insert($data);
                }
            }
            return $this->ajaxReturnWithQuery(['code'=>200,'msg'=>'操作成功','url'=>'/followup/patient/index']);
        }

        $this->getfollowupgroup();

        return admin_view('patient.batchaddfollowupgroup');
    }

    /**
     * 加入随访组
     */
    public function addfollowupgroup(Request $request){
        $id = $request->input('patient_id');
        if ($this->isPost()){
            $post = $request->all();
            $id = $post['id'];
            $table_name = env('DB_PREFIX').'patient';
            $info = DB::select("select * from {$table_name} where id = :id", [':id'=>$id]);
            $patient_id = $info[0]->patientid;
            $followupgrouppatientModel = new FollowupGroupPatient();
            $followupgrouppatientModel->doDelete(['patient_id'=>$patient_id]);
            $group_ids = $post['group_ids'];
            if (!empty($group_ids)){
                $data = [];
                foreach ($group_ids as $group_id){
                    $tmp = [
                        'followup_group_id'=>$group_id,
                        'patient_id'=>$patient_id,
                        'created_at'=>date('Y-m-d H:i:s',time())
                    ];
                    array_push($data,$tmp);
                }
                $followupgrouppatientModel = new FollowupGroupPatient();
                $followupgrouppatientModel->insert($data);
            }

            return $this->ajaxReturn(['code'=>200,'msg'=>'操作成功']);
        }
        $info = $this->logic->getInfo($id);
        //获取所属随访组成员
        $followupgrouppatientModel = new FollowupGroupPatient();
        $groups = $followupgrouppatientModel->getgroupdata($info['patientid']);
        $this->assign('groups',$groups);

        $this->getDeps();
        return admin_view('patient.addfollowupgroup')->with('info',$info);
    }

    /**
     * 随访组列表
     */
    public function followupgrouplist(Request $request){
        $where = [];
        $name = $request->input('name');
        $patient_id = $request->input('patient_id');
        //读取该患者所在医院的随访组
        $patientModel = new Patient();
        $info = $patientModel->getInfo($patient_id);
        if ($info){
            $where['hospital_id'] = $info['hospital_id'];
        }
        $department_id = $request->input('department_id');
        if ($name){
            $where[] = ['name','like','%'.$name.'%'];
        }
        if($department_id){
            $where['department_id'] = $department_id;
        }
        $logic = new FollowupGroupLogic();
        $list = $logic->getList($where,'*',['created_at'=>'desc'],5);
        if (count($list) > 0){
            foreach ($list as &$item){
                //判断是否已增加
                $followupgrouppatientModel = new FollowupGroupPatient();
                $followupgrouppatient = $followupgrouppatientModel->selectOne(['patient_id'=>$patient_id,'followup_group_id'=> $item['id']]);
                if($followupgrouppatient['id'] > 0){
                    $item['is_add'] = 1;
                }else{
                    $item['is_add'] = 0;
                }
                $patients = $followupgrouppatientModel->getpatientdata($item['id']);
                $item['patients'] = join(',',array_column($patients,'name'));

            }
        }
        $list->appends($_GET);
        //获取科室列表
        $this->getDeps($info['hospital_id']);
        return admin_view('patient.followupgrouplist',compact('list'));
    }
    /**
     * 病案查看
     */
    public function medicalrecord(Request $request){
        //搜索联动
        $op_type = $request->input('op_type');
        if ($op_type > 0){
            return $this->ajaxData($op_type,$request);
        }

        $patient_id = $request->input('patient_id');
        $list = $this->logic->getList($request,$this->admin_id,$this->hospital_id,true,true);
        $list->appends($_GET);
        if (!$patient_id){
            $patient_id = $list[0]->id;
        }
        if ($list){
            foreach ($list as &$item){
                $item['format_sex'] = $this->model->mp_sex[$item['sex']];
            }
        }
        $this->getfollowupgroup();
        $this->getbodysigndic($patient_id);

        //根据随访id读取自定义患者分组
        $patientgroupModel = new PatientGroup();
        $patientgroups = $patientgroupModel->selectData(['followup_group_id'=>$request->input('followup_group_id')]);
        $this->assign('patientgroups',$patientgroups);

        $info = $this->logic->getInfo($patient_id);
        if ($info){
            $info['format_sex'] = $this->model->mp_sex[$info['sex']];
        }
        $patientplanModel = new PatientPlan();
        $suifangs = $patientplanModel->getPatientPlan($patient_id,1);
        $this->assign('suifangs',$suifangs);
        $xuanjiaos = $patientplanModel->getPatientPlan($patient_id,2);
        $this->assign('xuanjiaos',$xuanjiaos);

        $this->assign('mp_status',$this->model->mp_status);
        $this->assign('patient_id', $patient_id);

        return admin_view('patient.medicalrecord',compact('list','info'));
    }
    /**
     * 结束计划
     * @param Request $request
     * @return mixed
     */
    public function over(Request $request){
        $patient_id = $request->input('patient_id');
        //将患者的随访状态置为已结束
        $data=[];
        $data['id'] = $patient_id;
        $data['followup_status'] = 2;
        $this->logic->edit($data);

        //将患者任务中未开始的置为已过期
        $patientplanModel = new PatientPlan();
        $patientplanModel->where(['patient_id'=>$patient_id,'status'=>1])->update(['status'=>3]);

        return $this->ajaxReturn(['code'=>200,'msg'=>'操作成功','url'=>'/followup/patient/medicalrecord?patient_id='.$request->input('patient_id')]);
    }
    /**
     * 增加随访
     * @param Request $request
     * @return mixed
     */
    public function addsuifangtask(Request $request){
        $patient_id = $request->input('patient_id');
        $patient = $this->model->getInfo($patient_id);
        if($this->isPost()){
            $followup_id = $request->input('followup_id');
            $start_days = $request->input('start_days');
            $end_days = $request->input('end_days');
            $start_type = $request->input('start_type');
            $end_type = $request->input('end_type');
            if (!$start_type || !$end_type){
                return $this->ajaxReturn(['code'=>100,'msg'=>'请选择出院或者术后']);
            }

            //根据出院、术后获取起点时间
            $dictModel = new Dict();
            $dict = $dictModel->selectOne(['dict_id'=>$start_type]);
            if ($dict['dict_name'] == "出院"){
                $start_time = $patient['diagnosis']['chuyuan_time'];
            }elseif($dict['dict_name'] == "术后"){
                $start_time = $patient['diagnosis']['shoushu_time'];
            }
            //根据出院、术后获取重点时间
            $dictModel = new Dict();
            $dict = $dictModel->selectOne(['dict_id'=>$end_type]);
            if ($dict['dict_name'] == "出院"){
                $end_time = $patient['diagnosis']['chuyuan_time'];
            }elseif($dict['dict_name'] == "术后"){
                $end_time = $patient['diagnosis']['shoushu_time'];
            }
            if ($start_days > $end_days){
                return $this->ajaxReturn(['code'=>100,'msg'=>'开始时间不能大于结束时间']);
            }

            $data = [];
            $data['patient_id'] = $patient_id;
            $data['template_id'] = $followup_id;
            $data['type'] = 1;
            $data['status'] =1;
            $data['start_time'] = $start_time + $start_days*86400;
            $data['end_time'] = $end_time + $end_days*86400;
            $data['admin_id'] = $this->admin_id;

            $patientplanModel = new PatientPlan();
            $patientplanModel->insert($data);
            return $this->ajaxReturn(['code'=>200,'msg'=>'操作成功']);
        }
        $this->getfollowup($patient['hospital_id']);
        $dictModel = new Dict();
        $dicts = $dictModel->selectData(['hospital_id'=>$patient['hospital_id'],'dict_type'=>2]);
        $this->assign('dicts',$dicts);

        return admin_view('patient.addsuifangtask');
    }

    /**
     * 增加宣教
     * @param Request $request
     * @return mixed
     */
    public function addxuanjiaotask(Request $request){
        $patient_id = $request->input('patient_id');
        $patient = $this->model->getInfo($patient_id);
        if($this->isPost()){
            $mission_id = $request->input('mission_id');
            $start_days = $request->input('start_days');
            $start_type = $request->input('start_type');

            //根据出院、术后获取起点时间
            $dictModel = new Dict();
            $dict = $dictModel->selectOne(['dict_id'=>$start_type]);
            if ($dict['dict_name'] == "出院"){
                $start_time = $patient['diagnosis']['chuyuan_time'];
            }elseif($dict['dict_name'] == "术后"){
                $start_time = $patient['diagnosis']['shoushu_time'];
            }

            
            $data = [];
            $data['patient_id'] = $patient_id;
            $data['template_id'] = $mission_id;
            $data['type'] = 2;
            $data['status'] =1;
            $data['start_time'] = $start_time + $start_days*86400;
            $data['admin_id'] = $this->admin_id;

            $patientplanModel = new PatientPlan();
            $patientplanModel->insert($data);
            return $this->ajaxReturn(['code'=>200,'msg'=>'操作成功']);
        }
        $this->getmission($patient['hospital_id']);

        $dictModel = new Dict();
        $dicts = $dictModel->selectData(['hospital_id'=>$patient['hospital_id'],'dict_type'=>2]);
        $this->assign('dicts',$dicts);
        return admin_view('patient.addxuanjiaotask');
    }

    /**
     * 随访详情
     * @param Request $request
     * @return mixed
     */
    public function suifangdetail(Request $request){
        $patient_plan_id = $request->input('id');
        $patientplanModel = new PatientPlan();
        $patientplan = $patientplanModel->getInfo($patient_plan_id);
        $followupModel = new Followup();
        $followup = $followupModel->getInfo($patientplan['template_id']);
        if ($followup['disease_id'] != ''){
            $dict_ids = explode(',',$followup['disease_id']);
            $dictModel = new Dict();
            $followup['disease'] = $dictModel->whereIn('dict_id',$dict_ids)->get()->pluck('dict_name')->implode(',');
        }
        $this->assign('followup',$followup);

        $followupquestionModel = new FollowupQuestion();
        $questions = $followupquestionModel->selectData(['followup_id'=>$followup['id']]);

        $followupanswerModel = new FollowupAnswer();
        $answers = $followupanswerModel->getAnswer($patient_plan_id,$followup['id']);
        $answers = array_column($answers,null,'followup_question_id');
        $questionModel = new Question();
        foreach ($questions as &$question){
            $question['answer'] = $answers[$question['question_id']]['answer'];
            $question['question']['format_type'] = $questionModel->mp_type[$question['question']['type']];
        }

        $this->assign('questions',$questions);

        return admin_view('patient.suifangdetail');
    }

    /**
     * 宣教详情
     * @param Request $request
     * @return mixed
     */
    public function xuanjiaodetail(Request $request){
        $patientplanModel = new PatientPlan();
        $patientplan = $patientplanModel->getInfo($request->input('id'));
        $missionModel = new Mission();
        $mission = $missionModel->getInfo($patientplan['template_id']);
        if ($mission['disease_id'] != ''){
            $dict_ids = explode(',',$mission['disease_id']);
            $dictModel = new Dict();
            $mission['disease'] = $dictModel->whereIn('dict_id',$dict_ids)->get()->pluck('dict_name')->implode(',');
        }
        if ($mission){
            $mission['format_type'] = $missionModel->mp_type[$mission['type']];
        }
        $this->assign('mission',$mission);

        return admin_view('patient.xuanjiaodetail');
    }


    /**
     * 删除任务
     * @param Request $request
     * @return mixed
     */
    public function deletepatientplan(Request $request){
        if ($this->isGet()){
            $patientplanModel = new PatientPlan();
            $patientplanModel->doDelete(['id'=>$request->input('id')]);
            return $this->ajaxReturn(['code'=>200,'msg'=>'删除成功','url'=>'/followup/patient/medicalrecord?patient_id='.$request->input('patient_id')]);
        }
    }

    /**
     * 获取体征数据
     * @param Request $request
     */
    public function gettizheng(Request $request){
        $patient_id = $request->input('patient_id');
        $tizheng_time = $request->input('tizheng_time');

        $where = [];
        $bodysigndicModel = new BodysignDic();
//        if($this->admin_id != 1){
//            $where['hospital_id'] = $this->hospital_id;
//        }
        $bodysigndics = $bodysigndicModel->selectData($where);

        $bodysignModel = new Bodysign();
        $bodysigns = $bodysignModel->getBodySign($patient_id,$tizheng_time);

        $bodysigns = array_column($bodysigns,null,'dic_id');
        foreach ($bodysigndics as &$bodysigndic){
            $bodysigndic['realdata'] = $bodysigns[$bodysigndic['id']]['value'];
        }
        return $this->ajaxReturn(['code'=>200,'data'=>$bodysigndics]);
    }

    /**
     * 搜索联动
     * @param $op_type
     * @param $request
     * @return mixed
     */
    private function ajaxData($op_type,$request){
        if ($op_type == 1) {
            $followup_group_id = $request->input('followup_group_id');
            $data = [];
            $patientgroupModel = new PatientGroup();
            $patientgroups = $patientgroupModel->selectData(['followup_group_id'=>$followup_group_id]);
            array_push($data, [
                'id' => '',
                'text' => '',
            ]);
            if (!empty($patientgroups)) {
                foreach ($patientgroups as $patientgroup) {
                    array_push($data, [
                        'id' => $patientgroup['id'],
                        'text' => $patientgroup['name'],
                    ]);
                }
            }
            return $this->ajaxReturn($data);
        }
    }
}