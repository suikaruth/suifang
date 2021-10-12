<?php
/**
 * Created by PhpStorm.
 * User: 葛灬先生
 * Date: 2018/11/28
 * Time: 10:21
 */

namespace App\Http\Controllers\Followup;


use App\Http\Controllers\BackendController;
use App\Http\Logic\DictLogic;
use App\Http\Logic\FollowupLogic;
use App\Http\Logic\MissionLogic;
use App\Http\Logic\PlanLogic;
use App\Http\Logic\PlanTaskLogic;
use App\Http\Logic\QuestionLogic;
use App\Http\Models\FollowupGroup;
use App\Http\Models\Plan;
use App\Http\Models\PlanTask;
use App\Http\Models\PatientGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PlanController extends BackendController
{
    public function __construct()
    {
        parent::__construct();
        $this->logic = new PlanLogic();
        $this->model = new Plan();
        $this->planTaskLogic = new PlanTaskLogic();
        $this->planTaskModel = new PlanTask();
        $this->dictLogic = new DictLogic();
        $this->followupLogic = new FollowupLogic();
        $this->missionLogic = new MissionLogic();
        $this->questionLogic = new QuestionLogic();
        $this->day_unit_type = ['天'=>'天','周'=>'周','月'=>'月'];
    }

    public function index(Request $request){
        $where = $statusWhere = [];
        $status = $request->input('status');
        $this->assign('status',$status);
        if ($status || $status == '0')
            $where['status'] = $status;
        $name = $request->input('name');
        $this->assign('name',$name);
        if ($name) {
            $where[] = ['name', 'like', '%' . $name . '%'];
            $statusWhere[] = ['name', 'like', '%' . $name . '%'];
        }
        $followup_group_id = $request->input('followup_group_id');
        $patient_group_id = $request->input('patient_group_id');
        $str = '';
        if ($followup_group_id) {
            $str = "(find_in_set(".$followup_group_id.",followup_group_id))";
        }
        if ($patient_group_id) {
            if(!empty($str))
                $str.= ' and ';
            $str.= "(find_in_set(".$patient_group_id.",patient_group_id))";
        }
        /*$department_id = $request->input('department_id');//去除科室和病区查询 delete by xjl @20211012
        if($department_id){
            $where['department_id'] = $department_id;
            $statusWhere['department_id'] = $department_id;
        }else {
            if($this->department_id) {
                $where['department_id'] = $this->department_id;
                $statusWhere['department_id'] = $this->department_id;
            }
        }
        $hospital_id = $request->input('hospital_id');
        if ($hospital_id){
            $this->assign('hospital_id',$hospital_id);
            $statusWhere['hospital_id'] = $where['hospital_id'] = $hospital_id;
            $list = $this->logic->getList($where,[],['*'],10,[],$str);

            unset($where['status']);
            $allCount = $this->logic->getCount($where,[],$str);
            $statusWhere['status'] = 0;
            $StartCount = $this->logic->getCount($statusWhere,[],$str);
            $statusWhere['status'] = 1;
            $StopCount = $this->logic->getCount($statusWhere,[],$str);

        }elseif ($this->hospital_id){
            $whereIn = ['hospital_id',explode(',',$this->hospital_id)];
            $list = $this->logic->getList($where,$whereIn,['*'],10,[],$str);

            unset($where['status']);
            $allCount = $this->logic->getCount($where,$whereIn,$str);
            $statusWhere['status'] = 0;
            $StartCount = $this->logic->getCount($statusWhere,$whereIn,$str);
            $statusWhere['status'] = 1;
            $StopCount = $this->logic->getCount($statusWhere,$whereIn,$str);

        }else{
            $list = $this->logic->getList($where,[],['*'],10,[],$str);

            unset($where['status']);
            $allCount = $this->logic->getCount($where,[],$str);
            $statusWhere['status'] = 0;
            $StartCount = $this->logic->getCount($statusWhere,[],$str);
            $statusWhere['status'] = 1;
            $StopCount = $this->logic->getCount($statusWhere,[],$str);
        }*/
        $list = $this->logic->getList($where,[],['*'],10,[],$str);

        unset($where['status']);
        $allCount = $this->logic->getCount($where,[],$str);
        $statusWhere['status'] = 0;
        $StartCount = $this->logic->getCount($statusWhere,[],$str);
        $statusWhere['status'] = 1;
        $StopCount = $this->logic->getCount($statusWhere,[],$str);

        $followup_group_list = FollowupGroup::get();
        $followup_group_list = array_column(json_decode(json_encode($followup_group_list),true), NULL, 'id');
        $patent_group_list = PatientGroup::get();
        $patent_group_list = array_column(json_decode(json_encode($patent_group_list),true), NULL, 'id');
        foreach ($list as $key => $val){
            if ($key == 0){
                $plan_id_temp = $val['id'];
            }
        }
        $this->assign('list',$list);

        $plan_id = $request->input('plan_id');

        $followup_list = $mission_list =[];

        if ($plan_id || $plan_id_temp) {
            if (!$plan_id)
                $plan_id = $plan_id_temp;

            $info = $this->logic->getInfo($plan_id);
            if ($info) {
                if ($info['plan_task']) {
                    foreach ($info['plan_task'] as $key => $val) {
                        if ($val['type'] == 1) {
                            $followup_info = $this->followupLogic->getInfo($val['template_id']);
                            $followup_list[$key] = $val;
                            $followup_list[$key]['info'] = $followup_info;
                        } elseif ($val['type'] == 2) {
                            $mission_info = $this->missionLogic->getInfo($val['template_id']);
                            $mission_list[$key] = $val;
                            $mission_list[$key]['info'] = $mission_info;
                        }
                    }
                }

                $followup_group_id = explode(',',$info['followup_group_id']);
                $followup_group = [];
                foreach ($followup_group_id as $ke => $va){
                    $followup_group[] = $followup_group_list[$va]['name'];
                }
                $info['followup_group'] = implode(',',$followup_group);
                $patient_group_id = explode(',',$info['patient_group_id']);
                $patent_group = [];
                foreach ($patient_group_id as $ke => $va){
                    $patent_group[] = $patent_group_list[$va]['name'];
                }
                $info['patient_group'] = implode(',',$patent_group);
            }
        }

        $day_type_list = $this->dictLogic->getListByType('',2);//modify by xjl 去除医院关联关系 @20211012
        $day_type_list = array_column(json_decode(json_encode($day_type_list),true), NULL, 'dict_id');

        $this->getDeps();
        $this->getfollowupgroup();
        $this->getpatientgroup();
        $this->assign('day_type_list',$day_type_list);

        $this->assign('status_array',$this->model->mp_status);
        $this->assign('info',$info);
        $this->assign('followup_list',$followup_list);
        $this->assign('mission_list',$mission_list);
        $this->assign('allCount',$allCount);
        $this->assign('StartCount',$StartCount);
        $this->assign('StopCount',$StopCount);
        $this->assign('plan_id',$plan_id);
        $list->appends($_GET);

        return admin_view('plan.plan_index');
    }

    public function editStatusStop($id){
        $data['id'] = $id;
        $data['status'] = 1;
        $msg = $this->logic->edit($data);
        $msg['url'] = '/followup/plan/index';
        return $this->ajaxReturn($msg);
    }

    public function editStatusStart($id){
        $data['id'] = $id;
        $data['status'] = 0;
        $msg = $this->logic->edit($data);
        $msg['url'] = '/followup/plan/index';
        return $this->ajaxReturn($msg);
    }

    public function taskEditStatus($id){
        $data['id'] = $id;
        $data['is_del'] = 1;
        $msg = $this->planTaskLogic->edit($data);
        $msg['url'] = '/followup/plan/index';
        return $this->ajaxReturnWithQuery($msg);
    }

    public function edit(Request $request,$id= 0){

        if($this->isPost()){
            $post = $request->all();
            if ($post['id']){
                $plan_data['id'] = $post['id'];
            }

            if (empty($post['followup_id'])){
                $msg = ['msg' => '请添加随访计划'];
                return $this->ajaxReturn($msg);
            }

            $plan_data['name'] = $post['name'];
            $plan_data['hospital_id'] = $post['hospital_id'];
            $plan_data['admin_id'] = $this->admin_id;
            $plan_data['department_id'] = $post['department_id'];
            $plan_data['followup_group_id'] = implode(',',$post['followup_group_id']);
            $plan_data['patient_group_id'] = implode(',',$post['patient_group_id']);

            $followup_id_array = $post['followup_id'];
            $followup_start_day_array = $post['followup_start_day'];
            $followup_start_day_type_array = $post['followup_start_day_type'];
            $followup_end_day_array = $post['followup_end_day'];
            $followup_end_day_type_array = $post['followup_end_day_type'];
            $followup_start_day_type1_array = $post['followup_start_day_type1'];
            $followup_end_day_type1_array = $post['followup_end_day_type1'];
            $is_canyu = $post['is_canyu'];
            $plan_task_followup['type'] = 1;

            DB::beginTransaction();
            $msg = $this->logic->edit($plan_data);
            if ($msg['code'] != 200){
                $msg = ['msg' => '保存失败'];
                DB::rollback();
                return $this->ajaxReturn($msg);
            }
            if ($post['id']) {
                $this->planTaskModel->where('plan_id', $post['id'])->where('is_del',0)->update(['is_del' => 1,'updated_at' => date('Y-m-d H:i:s',time())]);
                $plan_task_followup['plan_id'] = $post['id'];
                $plan_task_mission['plan_id'] = $post['id'];
            }else{
                $plan_task_followup['plan_id'] = $msg['id'];
                $plan_task_mission['plan_id'] = $msg['id'];
            }
            if ($followup_id_array){
                foreach ($followup_id_array as $key => $val){
                    $plan_task_followup['template_id'] = $val;
                    $plan_task_followup['start_day'] = $followup_start_day_array[$key];
                    $plan_task_followup['start_day_type'] = $followup_start_day_type_array[$key];
                    $plan_task_followup['end_day'] = $followup_end_day_array[$key];
                    $plan_task_followup['end_day_type'] = $followup_end_day_type_array[$key];
                    $plan_task_followup['start_day_type1'] = $followup_start_day_type1_array[$key];
                    $plan_task_followup['end_day_type1'] = $followup_end_day_type1_array[$key];
                    $plan_task_followup['created_at'] = date('Y-m-d H:i:s',time());
                    $plan_task_followup['is_canyu'] = $is_canyu[$key];
                    $id = $this->planTaskModel->insertGetId($plan_task_followup);
                    if ($id <= 0){
                        $msg = ['msg' => '保存失败'];
                        DB::rollback();
                        return $this->ajaxReturn($msg);
                    }
                }
            }

            DB::commit();
            $msg['url'] = '/followup/plan/index';
            return $this->ajaxReturnWithQuery($msg);
        }

        $info = $this->logic->getInfo($id);
        $followup_list = $mission_list =[];
        $followup_ids = $mission_ids = [];
        if ($info['plan_task']){
            foreach ($info['plan_task'] as $key => $val){
                if ($val['type'] == 1){
                    $followup_ids[] = $val['template_id'];
                    $followup_info = $this->followupLogic->getInfo($val['template_id']);
                    $followup_list[$key] = $val;
                    $followup_list[$key]['info'] = $followup_info;
                }elseif ($val['type'] == 2){
                    $mission_ids[] = $val['template_id'];
                    $mission_info = $this->missionLogic->getInfo($val['template_id']);
                    $mission_list[$key] = $val;
                    $mission_list[$key]['info'] = $mission_info;
                }
            }
        }

        if (!empty($info)){
            $this->getfollowupgroup($info['hospital_id'],$info['department_id']);
            $this->getpatientgroup($info['hospital_id'],$info['department_id']);
            $day_type_list = $this->dictLogic->getListByType($info['hospital_id'],2);
        }else{
            $this->getfollowupgroup($this->hospital_id,$this->department_id);
            $this->getpatientgroup($this->hospital_id,$this->department_id);
            $day_type_list = $this->dictLogic->getListByType($info['hospital_id'],2);
        }

        $day_type_list = array_column(json_decode(json_encode($day_type_list),true), NULL, 'dict_id');
        $this->getDeps();

        $this->assign('day_type_list',$day_type_list);

        $this->assign('followup_ids',$followup_ids==''?$followup_ids:implode(',',$followup_ids));
        $this->assign('mission_ids',$mission_ids==''?$mission_ids:implode(',',$mission_ids));
        $this->assign('status_array',$this->model->mp_status);
        $this->assign('info',$info);
        $this->assign('followup_list',$followup_list);
        $this->assign('mission_list',$mission_list);

        $this->assign('query_string',base64_decode($_COOKIE["query_string"]));

        return admin_view('plan.plan_edit');
    }


    public function addTemplate(Request $request){
        $ids = $request->input('ids');
        $type = $request->input('type');
        $hospital_id = $request->input('hospital_id');
        $department_id = $request->input('department_id');
        $where['hospital_id'] = $hospital_id;
        $where['department_id'] = $department_id;
        $whereIn = [];
        if(!empty($ids) && $ids != 'null')
            $whereIn = ['followup_group_id',explode(',',$ids)];

        $list = [];
        if ($type == 1){
            $list = $this->followupLogic->getNoSelected($where,$whereIn);
        }elseif ($type == 2){
            $list = $this->missionLogic->getNoSelected($where,$whereIn);
        }
        $day_type_list = $this->dictLogic->getListByType($hospital_id,2);

        $this->assign('day_type_list',$day_type_list);
        $this->assign('type',$type);
        $this->assign('list',$list);
        $this->assign('day_unit_type',$this->day_unit_type);
        $this->assign('mp_is_canyu',$this->planTaskModel->mp_is_canyu);
        return admin_view('plan.plan_add_template');
    }

    public function templateDetail(Request $request){
        $template_id = $request->input('template_id');
        $type = $request->input('type');

        $disease_list = $this->dictLogic->getListByType($this->hospital_id,1);
        $disease_list = array_column(json_decode(json_encode($disease_list),true), NULL, 'dict_id');

        $info = [];
        if ($type==1){
            $info = $this->followupLogic->getInfo($template_id);
            if ($info) {
                foreach ($info['followup_question'] as $key => $val) {
                    $questionInfo = $this->questionLogic->getInfo($val['question_id']);
                    if (!empty($questionInfo)) {
                        $info['followup_question'][$key]['question'] = $questionInfo['question'];
                        $info['followup_question'][$key]['type'] = $questionInfo['type'];
                        $info['followup_question'][$key]['value'] = $questionInfo['type'] == 3 ? $questionInfo['value'] : explode(',', $questionInfo['value']);
                    }
                }

                $disease_id = explode(',', $info['disease_id']);
                $disease = [];
                foreach ($disease_id as $ke => $va) {
                    $disease[] = $disease_list[$va]['dict_name'];
                }
                $info['disease'] = implode(',', $disease);
            }
        }elseif ($type==2){
            $info = $this->missionLogic->getInfo($template_id);
            if ($info){
                $info['type'] = $this->model->mp_type[$info['type']];

                $disease_id = explode(',',$info['disease_id']);
                $disease = [];
                foreach ($disease_id as $ke => $va){
                    $disease[] = $disease_list[$va]['dict_name'];
                }
                $info['disease'] = implode(',',$disease);
            }
        }

        $this->assign('info',$info);
        $this->assign('type',$type);
        return admin_view('plan.plan_template');
    }

    public function editTemplate(Request $request){
        $post = $request->all();
        $type = $post['type'];
        $hospital_id = $post['hospital_id'];

        if ($type == 1){
            $info = $this->followupLogic->getInfo($post['template_id']);
        }elseif ($type == 2){
            $info = $this->missionLogic->getInfo($post['template_id']);
        }
        $day_type_list = $this->dictLogic->getListByType($hospital_id,2);

        $this->assign('day_type_list',$day_type_list);
        $this->assign('type',$type);
        $this->assign('info',$info);
        $this->assign('start_day',$post['start_day']);
        $this->assign('start_day_type',$post['start_day_type']);
        $this->assign('end_day',$post['end_day']);
        $this->assign('end_day_type',$post['end_day_type']);
        $this->assign('mp_is_canyu',$this->planTaskModel->mp_is_canyu);
        $this->assign('start_day_type1',$post['start_day_type1']);
        $this->assign('end_day_type1',$post['end_day_type1']);
        $this->assign('day_unit_type',$this->day_unit_type);
        $this->assign('is_canyu',$post['is_canyu']??2);

        return admin_view('plan.plan_edit_template');
    }

}