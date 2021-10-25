<?php

namespace App\Http\Controllers\Followup;

use App\Http\Controllers\BackendController;
use App\Http\Logic\DepartmentLogic;
use App\Http\Logic\DictLogic;
use App\Http\Logic\FollowupGroupAdminLogic;
use App\Http\Logic\FollowupGroupLogic;
use App\Http\Logic\FollowupGroupPatientLogic;
use App\Http\Logic\PatientGroupLogic;
use App\Http\Logic\PatientGroupRelationLogic;
use App\Http\Logic\PatientPlanLogic;
use App\Http\Logic\PlanLogic;
use App\Http\Logic\PatientLogic;
use App\Http\Logic\PlanTaskLogic;
use App\Http\Models\Diagnosis;
use App\Http\Models\FollowupGroup;
use App\Http\Models\Patient;
use App\Http\Models\PatientGroup;
use App\Http\Models\PatientPlan;
use App\Http\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PatientPlanController extends BackendController
{
    private $logic;
    private $planLogic;

    public function __construct()
    {
        parent::__construct();
        $this->logic = new PatientPlanLogic();
        $this->model = new PatientPlan();
        $this->planLogic = new PlanLogic();
        $this->planModel = new Plan();
        $this->dictLogic = new DictLogic();
        $this->departmentLogic = new DepartmentLogic();
        $this->diagnosisModel = new Diagnosis();
        $this->followupGroupAdminLogic = new FollowupGroupAdminLogic();
        $this->followupGroupPatientLogic = new FollowupGroupPatientLogic();
        $this->followupGroupLogic = new FollowupGroupLogic();
        $this->patientGroupLogic = new PatientGroupLogic();
        $this->patientLogic = new PatientLogic();
        $this->patientGroupRelationLogic = new PatientGroupRelationLogic();
        $this->planTaskLogic = new PlanTaskLogic();
        $this->DiagnosisModel = new Diagnosis();
        $this->patientModel = new Patient();
    }

    public function index(Request $request)
    {
        $list = $this->planLogic->getList($request,$this->followup_group_id);

        $plan_id = $request->input('plan_id');
        $plan_id = $plan_id ?: $list[0]['id'];

        $patientgroup = [];
        if($this->getPatientGroups($this->followup_group_id)->isNotEmpty()){
            $patientgroup = $this->getPatientGroups($this->followup_group_id)->pluck('name','id')->toArray();
        }

        return admin_view('patient_plan.patient_plan_index',compact('list','plan_id','patientgroup'));
    }

    public function detail(Request $request)
    {
        $plan_id = $request->input('plan_id');

        $followup_group_list = FollowupGroup::get();
        $followup_group_list = array_column(json_decode(json_encode($followup_group_list), true), NULL, 'id');
        $patent_group_list = PatientGroup::get();
        $patent_group_list = array_column(json_decode(json_encode($patent_group_list), true), NULL, 'id');
        $info = $this->planLogic->getInfo($plan_id);
        if ($info) {
            $followup_group_id = explode(',', $info['followup_group_id']);
            $followup_group = [];
            foreach ($followup_group_id as $ke => $va) {
                $followup_group[] = $followup_group_list[$va]['name'];
            }
            $info['followup_group'] = implode(',', $followup_group);
            $patient_group_id = explode(',', $info['patient_group_id']);
            $patent_group = [];
            foreach ($patient_group_id as $ke => $va) {
                $patent_group[] = $patent_group_list[$va]['name'];
            }
            $info['patient_group'] = implode(',', $patent_group);
        }

        $patientPlanList = $this->logic->getList(['zpd_patient_plan.plan_id' => $plan_id], 'patient_id');

        foreach ($patientPlanList as &$val) {
            $departmentInfo = $this->departmentLogic->getOne(['depart_id' => $val['patient']['department_id']]);
            $val['patient']['department_name'] = $departmentInfo['name'];
            $diagnosisInfo = $this->DiagnosisModel->getInfoByPatientId($val['patient']['id']);
            if (!empty($diagnosisInfo)) {
                $val['patient']['zhuyuan_num'] = $diagnosisInfo['zhuyuan_num'];
            } else {
                $val['patient']['zhuyuan_num'] = '';
            }
            $pgInfo = $this->patientGroupRelationLogic->getInfoByPatientId($val['patient_id']);
            $val['patient_group_name'] = $pgInfo['patientgroup']['name'];
        }

        $this->assign('status_array', $this->planModel->mp_status);
        $this->assign('info', $info);
        $this->assign('patientPlanList', $patientPlanList);
        $this->assign('plan_id', $plan_id);

        return admin_view('patient_plan.patient_plan_detail');
    }

    public function edit(Plan $plan,Request $request)
    {

        if ($this->isPost()) {
            $post = $request->all();
            $plan_id = $post['plan_id'];
            if (empty($post['patient_id_enabled']) && empty($post['patient_id_disabled'])) {
                $msg = ['msg' => "请选择患者"];
                return $this->ajaxReturn($msg);
            }
            $patient_id = explode(',', $post['patient_id_enabled']);
            $patient_id_disabled = explode(',', $post['patient_id_disabled']);
            $planTaskList = $this->planTaskLogic->getAllList(['plan_id' => $plan_id])->toArray();

            DB::beginTransaction();
            $this->model->where('plan_id', $plan_id)
                ->whereNotIn('patient_id', $patient_id_disabled)
                ->update(['is_del' => 1]);
            $insert['plan_id'] = $plan_id;
            $insert['status'] = 1;
            $insert['created_at'] = date('Y-m-d H:i:s', time());
            $datetype = ['天' => 'day', '周' => 'week', '月' => 'month'];
            $dict = [2001 => 'chuyuan_time', 2002 => 'shoushu_time', 2003 => 'hualiao_time', 2004 => 'fangliao_time', 'chuyuan_time' => '出院', 'shoushu_time' => '手术', 'hualiao_time' => '化疗医嘱', 'fangliao_time' => '放疗医嘱'];
            if ($post['patient_id_enabled']) {
                foreach ($planTaskList as $key => $val) {
                    foreach ($patient_id as $ke => $va) {
                        $insert['template_id'] = $val['template_id'];
                        $insert['type'] = $val['type'];
                        $insert['patient_id'] = $va;
                        $insert['admin_id'] = $this->admin_id;
                        $insert['followup_mode'] = $val['followup']['fangshi'];
                        $diagnosisInfo = $this->DiagnosisModel->getInfoByPatientId($va)->toArray();
                        $start_col = $dict[$val['start_day_type']];
                        if (strtotime($diagnosisInfo[$start_col]) <= 0) {
                            $msg = ['msg' => "患者{$diagnosisInfo['xingming']}暂无{$dict[$start_col]}时间，无法生成计划，请确认"];
                            DB::rollback();
                            return $this->ajaxReturn($msg);
                        }
                        $end_col = $dict[$val['end_day_type']];
                        if (strtotime($diagnosisInfo[$end_col]) <= 0) {
                            $msg = ['msg' => "患者{$diagnosisInfo['xingming']}暂无{$dict[$start_col]}时间，无法生成计划，请确认"];
                            DB::rollback();
                            return $this->ajaxReturn($msg);
                        }
                        $start_time = "+{$val['start_day']} {$datetype[$val['start_day_type1']]}";
                        $insert['start_time'] = date("Y-m-d H:i:s", strtotime($start_time, strtotime($diagnosisInfo[$start_col])));
                        $end_time = "+{$val['end_day']} {$datetype[$val['end_day_type1']]}";
                        $insert['end_time'] = date("Y-m-d H:i:s", strtotime($end_time, strtotime($diagnosisInfo[$end_col])));
                        $id = $this->model->insertGetId($insert);
                        if (!$id) {
                            $msg = ['msg' => '保存失败'];
                            DB::rollback();
                            return $this->ajaxReturn($msg);
                        }
                    }
                }
            }
            DB::commit();
            $msg = ['code' => 200, 'msg' => '操作成功', 'url' => '/followup/patient_plan/index'];
            return $this->ajaxReturn($msg);

        }

        //查询该随访计划下的患者数据
        $patientPlanList = $this->logic->getListByPlanId($plan->id)->toArray();
        $patientPlanPatientId = array_column($patientPlanList, 'patient_id');

        $patientPlanPatientIdDisabled = $patientPlanPatientIdEnabled = [];
        foreach ($patientPlanList as $key => $val) {
            if ($val['status'] == 1 && $val['start_time'] < date('Y-m-d H:i:s', time())) {
                $patientPlanList[$key]['disabled'] = true;
                $patientPlanPatientIdDisabled[] = $val['patient_id'];
            } else {
                $patientPlanList[$key]['disabled'] = false;
                $patientPlanPatientIdEnabled[] = $val['patient_id'];
            }
        }

        //查询当前随访组下的患者分组
        if($this->getPatientGroups($this->followup_group_id)->isNotEmpty()){
            $patientgroup = $this->getPatientGroups($this->followup_group_id)->pluck('name','id')->toArray();
        }

        //获取不在随访计划下的患者数据
        $noPlanPatientList = $this->patientLogic->getNoPlanPatient(array_keys($patientgroup),$patientPlanPatientId,$this->hospital_id,$this->department_id )->toArray();

        $tmp = [];
        foreach ($noPlanPatientList as $key => $val) {
            if ($val['is_die'] == 1) {
                unset($noPlanPatientList[$key]);
                continue;
            }
            if (in_array($val['patientid'], $tmp)) {
                unset($noPlanPatientList[$key]);
                continue;
            } else {
                $tmp[] = $val['patientid'];
            }

        }
        sort($noPlanPatientList);

        $patientPlanPatientIdDisabled = implode(',', $patientPlanPatientIdDisabled);
        $patientPlanPatientIdEnabled = implode(',', $patientPlanPatientIdEnabled);

        return admin_view('patient_plan.fenpai',
            compact('plan','patientPlanList','noPlanPatientList',
                'patientPlanPatientIdDisabled','patientPlanPatientIdEnabled'));
    }

    /**
     * 查询不在计划内的患者数据
     * @param Request $request
     * @return mixed
     */
    public function getNoPlanPatient(Request $request)
    {

        $patient_ids = $request->input('patient_ids');
        $patient_ids = explode(',', $patient_ids);

        $patient_group_id = $request->input('patient_group_id');
        if(!$patient_group_id){
            $patient_group_ids = $this->getPatientGroups($this->followup_group_id)->pluck('id')->toArray();
        }else{
            $patient_group_ids = [$patient_group_id];
        }

        $noPlanPatientList = $this->patientLogic->getNoPlanPatient($patient_group_ids,$patient_ids,$this->hospital_id,$this->department_id )->toArray();
        $tmp = [];
        foreach ($noPlanPatientList as $key => $val) {
            if ($val['is_die'] == 1) {
                unset($noPlanPatientList[$key]);
                continue;
            }
            if (in_array($val['patientid'], $tmp)) {
                unset($noPlanPatientList[$key]);
                continue;
            } else {
                $tmp[] = $val['patientid'];
            }

        }
        sort($noPlanPatientList);
        return $this->ajaxReturn($noPlanPatientList);
    }

}