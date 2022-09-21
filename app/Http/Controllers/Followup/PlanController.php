<?php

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
        $this->day_unit_type = ['天' => '天', '周' => '周', '月' => '月'];
    }

    public function index(Request $request)
    {
        $original_list = $list = $this->logic->getList($request);

        $allCount = count($original_list);
        $StartCount = $original_list->where('status', 0)->count();
        $StopCount = $original_list->where('status', 1)->count();

        $status = $request->input('status');

        //过滤选中状态的计划数据
        if (is_numeric($status)) {
            $list = $original_list->where('status', $status)->values();
        }

        $plan_id = $request->input('plan_id');
        $plan_id = $plan_id ?: $list[0]['id'];

        $followup_list = $mission_list = [];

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

            //获取随访组对应的医院、科室数据
            $hospitals = $info->group->departments->pluck('hospital')->pluck('hospital_name')->unique()->toArray();
            $info['hospital_name'] = implode(',',$hospitals);
            $info['department_name'] = implode(',',$info->group->departments->pluck('name')->toArray());
        }

        //modify by xjl 去除医院关联关系 @20211012
        $day_type_list = $this->dictLogic->getListByType('', 2);
        $day_type_list = array_column(json_decode(json_encode($day_type_list), true), NULL, 'dict_id');

        $patientgroup = [];
        if($this->getPatientGroups($this->followup_group_id)->isNotEmpty()){
            $patientgroup = $this->getPatientGroups($this->followup_group_id)->pluck('name','id')->toArray();
        }

        return admin_view('plan.plan_index',compact('list','plan_id','day_type_list','info',
        'followup_list','mission_list','allCount','StartCount','StopCount','patientgroup'));
    }


    public function edit(Request $request, $id = 0)
    {

        if ($this->isPost()) {
            $post = $request->all();
            if ($post['id']) {
                $plan_data['id'] = $post['id'];
            }

            if (empty($post['followup_id'])) {
                $msg = ['msg' => '请添加随访计划'];
                return $this->ajaxReturn($msg);
            }

            $plan_data['name'] = $post['name'];
            $plan_data['admin_id'] = $this->admin_id;
//            $plan_data['followup_group_id'] = implode(',', $post['followup_group_id']);
            $plan_data['followup_group_id'] = $post['followup_group_id'];
            if($post['patient_group_id']){
                $plan_data['patient_group_id'] = implode(',', $post['patient_group_id']);
            }
            $plan_data['hospital_id'] = $post['hospital_id'];
            $plan_data['department_id'] = $post['department_id'];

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
            if ($msg['code'] != 200) {
                $msg = ['msg' => '保存失败'];
                DB::rollback();
                return $this->ajaxReturn($msg);
            }
            if ($post['id']) {
                $this->planTaskModel->where('plan_id', $post['id'])->where('is_del', 0)->update(['is_del' => 1, 'updated_at' => date('Y-m-d H:i:s', time())]);
                $plan_task_followup['plan_id'] = $post['id'];
                $plan_task_mission['plan_id'] = $post['id'];
            } else {
                $plan_task_followup['plan_id'] = $msg['id'];
                $plan_task_mission['plan_id'] = $msg['id'];
            }
            if ($followup_id_array) {
                foreach ($followup_id_array as $key => $val) {
                    $plan_task_followup['template_id'] = $val;
                    $plan_task_followup['start_day'] = $followup_start_day_array[$key];
                    $plan_task_followup['start_day_type'] = $followup_start_day_type_array[$key];
                    $plan_task_followup['end_day'] = $followup_end_day_array[$key];
                    $plan_task_followup['end_day_type'] = $followup_end_day_type_array[$key];
                    $plan_task_followup['start_day_type1'] = $followup_start_day_type1_array[$key];
                    $plan_task_followup['end_day_type1'] = $followup_end_day_type1_array[$key];
                    $plan_task_followup['created_at'] = date('Y-m-d H:i:s', time());
                    $plan_task_followup['is_canyu'] = $is_canyu[$key];
                    $id = $this->planTaskModel->insertGetId($plan_task_followup);
                    if ($id <= 0) {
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
        $followup_list = $mission_list = [];
        $followup_ids = $mission_ids = [];
        if ($info['plan_task']) {
            foreach ($info['plan_task'] as $key => $val) {
                if ($val['type'] == 1) {
                    $followup_ids[] = $val['template_id'];
                    $followup_info = $this->followupLogic->getInfo($val['template_id']);
                    $followup_list[$key] = $val;
                    $followup_list[$key]['info'] = $followup_info;
                } elseif ($val['type'] == 2) {
                    $mission_ids[] = $val['template_id'];
                    $mission_info = $this->missionLogic->getInfo($val['template_id']);
                    $mission_list[$key] = $val;
                    $mission_list[$key]['info'] = $mission_info;
                }
            }
        }

        if (!empty($info)) {
            $this->getfollowupgroup($info['hospital_id'], $info['department_id']);
            $this->getpatientgroup($info['hospital_id'], $info['department_id']);
            $day_type_list = $this->dictLogic->getListByType($info['hospital_id'], 2);
        } else {
            $this->getfollowupgroup($this->hospital_id, $this->department_id);
            $this->getpatientgroup($this->hospital_id, $this->department_id);
            $day_type_list = $this->dictLogic->getListByType($info['hospital_id'], 2);
        }

        $day_type_list = array_column(json_decode(json_encode($day_type_list), true), NULL, 'dict_id');


        $this->assign('day_type_list', $day_type_list);

        $this->assign('followup_ids', $followup_ids == '' ? $followup_ids : implode(',', $followup_ids));
        $this->assign('mission_ids', $mission_ids == '' ? $mission_ids : implode(',', $mission_ids));
        $this->assign('status_array', $this->model->mp_status);
        $this->assign('info', $info);
        $this->assign('followup_list', $followup_list);
        $this->assign('mission_list', $mission_list);

        $this->assign('query_string', base64_decode($_COOKIE["query_string"]));

        return admin_view('plan.plan_edit');
    }


    public function addTemplate(Request $request)
    {
        $ids = $request->input('ids');
        $type = $request->input('type');
        $where = [];
        $whereIn = [];
//        if ($this->followup_group_id)
//            $whereIn = ['followup_group_id', [$this->followup_group_id]];

        $list = [];
        if ($type == 1) {
            $list = $this->followupLogic->getNoSelected($where, $whereIn);
        } elseif ($type == 2) {
            $list = $this->missionLogic->getNoSelected($where, $whereIn);
        }
        $day_type_list = $this->dictLogic->getListByType($this->hospital_id, 2);

        $this->assign('day_type_list', $day_type_list);
        $this->assign('type', $type);
        $this->assign('list', $list);
        $this->assign('day_unit_type', $this->day_unit_type);
        $this->assign('mp_is_canyu', $this->planTaskModel->mp_is_canyu);
        return admin_view('plan.plan_add_template');
    }

    public function templateDetail(Request $request)
    {
        $template_id = $request->input('template_id');
        $type = $request->input('type');

        $info = [];
        if ($type == 1) {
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
            }
        } elseif ($type == 2) {
            $info = $this->missionLogic->getInfo($template_id);
            if ($info) {
                $info['type'] = $this->model->mp_type[$info['type']];
            }
            $disease_list = $this->dictLogic->getListByType($this->hospital_id, 1,$this->department_id);
            $disease_list = $disease_list->pluck('dict_name','dict_id')->toArray();

            $disease_id = explode(',', $info['disease_id']);
            $disease = [];
            foreach ($disease_id as $ke => $va) {
                $disease[] = $disease_list[$va]??'';
            }
            $info['disease'] = implode(',', $disease);
        }

        $this->assign('info', $info);
        $this->assign('type', $type);
        return admin_view('plan.plan_template');
    }

    public function editTemplate(Request $request)
    {
        $post = $request->all();
        $type = $post['type'];

        if ($type == 1) {
            $info = $this->followupLogic->getInfo($post['template_id']);
        } elseif ($type == 2) {
            $info = $this->missionLogic->getInfo($post['template_id']);
        }
        $day_type_list = $this->dictLogic->getListByType($this->hospital_id, 2);

        $this->assign('day_type_list', $day_type_list);
        $this->assign('type', $type);
        $this->assign('info', $info);
        $this->assign('start_day', $post['start_day']);
        $this->assign('start_day_type', $post['start_day_type']);
        $this->assign('end_day', $post['end_day']);
        $this->assign('end_day_type', $post['end_day_type']);
        $this->assign('mp_is_canyu', $this->planTaskModel->mp_is_canyu);
        $this->assign('start_day_type1', $post['start_day_type1']);
        $this->assign('end_day_type1', $post['end_day_type1']);
        $this->assign('day_unit_type', $this->day_unit_type);
        $this->assign('is_canyu', $post['is_canyu'] ?? 2);

        return admin_view('plan.plan_edit_template');
    }

    /**
     * 停用
     * @param $id
     * @return mixed
     */
    public function editStatusStop($id)
    {
        $data['id'] = $id;
        $data['status'] = 1;
        $msg = $this->logic->edit($data);
        $msg['url'] = '/followup/plan/index';
        return $this->ajaxReturn($msg);
    }

    /**
     * 启用
     * @param $id
     * @return mixed
     */
    public function editStatusStart($id)
    {
        $data['id'] = $id;
        $data['status'] = 0;
        $msg = $this->logic->edit($data);
        $msg['url'] = '/followup/plan/index';
        return $this->ajaxReturn($msg);
    }

}