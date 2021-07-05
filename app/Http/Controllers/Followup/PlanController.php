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
use App\Http\Models\Plan;
use App\Http\Models\PlanTask;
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
    }

    public function index(Request $request){
        $where = [];
        $status = $request->input('status');
        $this->assign('status',$status);
        if ($status || $status == '0')
            $where['status'] = $status;
        $name = $request->input('name');
        $this->assign('name',$name);
        if ($name)
            $where[] = ['name','like','%'.$name.'%'];
        $hospital_id = $request->input('hospital_id');
        if ($hospital_id){
            $this->assign('hospital_id',$hospital_id);
            $statusWhere['hospital_id'] = $where['hospital_id'] = $hospital_id;
            $list = $this->logic->getList($where);

            $allCount = $this->logic->getCount();
            $statusWhere['status'] = 0;
            $StartCount = $this->logic->getCount($statusWhere);
            $statusWhere['status'] = 1;
            $StopCount = $this->logic->getCount($statusWhere);

        }elseif ($this->hospital_id){
            $whereIn = ['hospital_id',explode(',',$this->hospital_id)];
            $list = $this->logic->getList($where,$whereIn);

            $allCount = $this->logic->getCount([],$whereIn);
            $statusWhere['status'] = 0;
            $StartCount = $this->logic->getCount($statusWhere,$whereIn);
            $statusWhere['status'] = 1;
            $StopCount = $this->logic->getCount($statusWhere,$whereIn);

        }else{
            $list = $this->logic->getList($where);

            $allCount = $this->logic->getCount();
            $statusWhere['status'] = 0;
            $StartCount = $this->logic->getCount($statusWhere);
            $statusWhere['status'] = 1;
            $StopCount = $this->logic->getCount($statusWhere);
        }

        $disease_list = $this->dictLogic->getListByType($this->hospital_id,1);
        $disease_list = array_column(json_decode(json_encode($disease_list),true), NULL, 'dict_id');
        $this->assign('disease_list',$disease_list);

        foreach ($list as $key => $val){
            $disease_id = explode(',',$val['disease_id']);
            $disease = [];
            foreach ($disease_id as $ke => $va){
                $disease[] = $disease_list[$va]['dict_name'];
            }
            $list[$key]['disease'] = implode(',',$disease);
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

                $disease_id = explode(',', $info['disease_id']);
                $disease = [];
                foreach ($disease_id as $ke => $va) {
                    $disease[] = $disease_list[$va]['dict_name'];
                }
                $info['disease'] = implode(',', $disease);
            }
        }

        $day_type_list = $this->dictLogic->getListByType($info['hospital_id'],2);
        $day_type_list = array_column(json_decode(json_encode($day_type_list),true), NULL, 'dict_id');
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

            if (empty($post['followup_id']) && empty($post['mission_id'])){
                $msg = ['msg' => '请添加随访计划或宣教计划'];
                return $this->ajaxReturn($msg);
            }

            $plan_data['name'] = $post['name'];
            $plan_data['disease_id'] = implode(',',$post['disease_id']);
            $plan_data['hospital_id'] = $post['hospital_id'];
            $plan_data['admin_id'] = $this->admin_id;

            $followup_id_array = $post['followup_id'];
            $followup_start_day_array = $post['followup_start_day'];
            $followup_start_day_type_array = $post['followup_start_day_type'];
            $followup_end_day_array = $post['followup_end_day'];
            $followup_end_day_type_array = $post['followup_end_day_type'];

            $plan_task_followup['type'] = 1;

            $mission_id_array = $post['mission_id'];
            $mission_start_day_array = $post['mission_start_day'];
            $mission_start_day_type_array = $post['mission_start_day_type'];

            $plan_task_mission['type'] = 2;

            DB::beginTransaction();
            $msg = $this->logic->edit($plan_data);
            if ($msg['code'] != 200){
                $msg = ['msg' => '保存失败'];
                DB::rollback();
                return $this->ajaxReturn($msg);
            }
            if ($post['id']) {
                $this->planTaskModel->where('plan_id', $post['id'])->where('is_del',0)->update(['is_del' => 1,'updated_at' => time()]);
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
                    $plan_task_followup['created_at'] = time();
                    $id = $this->planTaskModel->insertGetId($plan_task_followup);
                    if ($id <= 0){
                        $msg = ['msg' => '保存失败'];
                        DB::rollback();
                        return $this->ajaxReturn($msg);
                    }
                }
            }
            if ($mission_id_array) {
                foreach ($mission_id_array as $key => $val) {
                    $plan_task_mission['template_id'] = $val;
                    $plan_task_mission['start_day'] = $mission_start_day_array[$key];
                    $plan_task_mission['start_day_type'] = $mission_start_day_type_array[$key];
                    $plan_task_mission['created_at'] = time();
                    $id = $this->planTaskModel->insertGetId($plan_task_mission);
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
        $followup_ids = $mission_ids = '';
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
            $disease_list = $this->dictLogic->getListByType($info['hospital_id'],1);
            $day_type_list = $this->dictLogic->getListByType($info['hospital_id'],2);
        }else{
            $disease_list = $this->dictLogic->getListByType($this->hospital_id,1);
            $day_type_list = $this->dictLogic->getListByType($info['hospital_id'],2);
        }

        $disease_list = array_column(json_decode(json_encode($disease_list),true), NULL, 'dict_id');
        $day_type_list = array_column(json_decode(json_encode($day_type_list),true), NULL, 'dict_id');
        $this->assign('disease_list',$disease_list);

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
        $where['hospital_id'] = $hospital_id;
        $whereNotIn = ['id',explode(',',$ids)];
        $list = [];
        if ($type == 1){
            $list = $this->followupLogic->getNoSelected($where,$whereNotIn);
        }elseif ($type == 2){
            $list = $this->missionLogic->getNoSelected($where,$whereNotIn);
        }
        $day_type_list = $this->dictLogic->getListByType($hospital_id,2);

        $this->assign('day_type_list',$day_type_list);
        $this->assign('type',$type);
        $this->assign('list',$list);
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

        return admin_view('plan.plan_edit_template');
    }

}