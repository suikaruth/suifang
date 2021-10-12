<?php
/**
 * Created by PhpStorm.
 * User: 葛灬先生
 * Date: 2018/11/30
 * Time: 10:43
 */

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
        $this->patientGroupRelationLogic = new PatientGroupRelationLogic();
        $this->planTaskLogic = new PlanTaskLogic();
        $this->DiagnosisModel = new Diagnosis();
        $this->patientModel = new Patient();
    }

    public function index(Request $request){
        $where = [];
        $name = $request->input('name');
        $this->assign('name',$name);
        if ($name)
            $where[] = ['name','like','%'.$name.'%'];
        $where['status'] = 0;
        $hospital_id = $request->input('hospital_id');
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
        /*$department_id = $request->input('department_id');//去除医院、科室和计划分派关系 delete by xjl @20211012
        if($department_id){
            $where['department_id'] = $department_id;
        }else {
            if ($this->department_id)
                $where['department_id'] = $this->department_id;
        }
        if ($hospital_id){
            $this->assign('hospital_id',$hospital_id);
            $where['hospital_id'] = $hospital_id;
            $list = $this->planLogic->getList($where,[],['*'],10,[],$str);
        }elseif ($this->hospital_id){
            $whereIn = ['hospital_id',explode(',',$this->hospital_id)];
            $list = $this->planLogic->getList($where,$whereIn,['*'],10,[],$str);
        }else{
            $list = $this->planLogic->getList($where,[],['*'],10,[],$str);
        }*/
        $list = $this->planLogic->getList($where,[],['*'],10,[],$str);
        foreach ($list as $key => $val){
            if ($key == 0){
                $plan_id_temp = $val['id'];
            }
        }
        $plan_id = $request->input('plan_id');
        if (!$plan_id){
            $plan_id = $plan_id_temp;
        }

        $this->getDeps();
        $this->getfollowupgroup();
        $this->getpatientgroup();
        $this->assign('list',$list);

        $list->appends($_GET);
        $this->assign('status_array',$this->planModel->mp_status);

        $this->assign('plan_id',$plan_id);

        return admin_view('patient_plan.patient_plan_index');
    }

    public function detail(Request $request){
        $plan_id = $request->input('plan_id');

        $followup_group_list = FollowupGroup::get();
        $followup_group_list = array_column(json_decode(json_encode($followup_group_list),true), NULL, 'id');
        $patent_group_list = PatientGroup::get();
        $patent_group_list = array_column(json_decode(json_encode($patent_group_list),true), NULL, 'id');
        $info = $this->planLogic->getInfo($plan_id);
        if ($info){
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

        $patientPlanList = $this->logic->getList(['zpd_patient_plan.plan_id' => $plan_id],'patient_id');

        foreach ($patientPlanList as &$val){
            $departmentInfo = $this->departmentLogic->getOne(['depart_id' => $val['patient']['department_id']]);
            $val['patient']['department_name'] = $departmentInfo['name'];
            $diagnosisInfo = $this->DiagnosisModel->getInfoByPatientId($val['patient']['id']);
            if (!empty($diagnosisInfo)){
                $val['patient']['zhuyuan_num'] = $diagnosisInfo['zhuyuan_num'];
            }else{
                $val['patient']['zhuyuan_num'] = '';
            }
            $pgInfo = $this->patientGroupRelationLogic->getInfoByPatientId($val['patient_id']);
            $val['patient_group_name'] = $pgInfo['patientgroup']['name'];
        }

        $this->assign('status_array',$this->planModel->mp_status);
        $this->assign('info',$info);
        $this->assign('patientPlanList',$patientPlanList);
        $this->assign('plan_id',$plan_id);

        return admin_view('patient_plan.patient_plan_detail');
    }

    public function edit(Request $request){
        if ($this->isPost()){
            $post = $request->all();
            $plan_id = $post['plan_id'];
            if(empty($post['patient_id_enabled']) && empty($post['patient_id_disabled'])){
                $msg = ['msg' => "请选择患者"];
                return $this->ajaxReturn($msg);
            }
            $patient_id = explode(',',$post['patient_id_enabled']);
            $patient_id_disabled = explode(',',$post['patient_id_disabled']);
            $planTaskList = $this->planTaskLogic->getAllList(['plan_id'=>$plan_id])->toArray();
            DB::beginTransaction();
            $this->model->where('plan_id',$plan_id)
                ->whereNotIn('patient_id',$patient_id_disabled)
                ->update(['is_del'=>1]);
            $insert['plan_id'] = $plan_id;
            $insert['status'] = 1;
            $insert['created_at'] = date('Y-m-d H:i:s',time());
            $datetype = ['天'=>'day','周'=>'week','月'=>'month'];
            $dict = [2001=>'chuyuan_time',2002=>'shoushu_time',2003=>'hualiao_time',2004=>'fangliao_time','chuyuan_time'=>'出院','shoushu_time'=>'手术','hualiao_time'=>'化疗医嘱','fangliao_time'=>'放疗医嘱'];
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
                        if(strtotime($diagnosisInfo[$start_col]) <= 0){
                            $msg = ['msg' => "患者{$diagnosisInfo['xingming']}暂无{$dict[$start_col]}时间，无法生成计划，请确认"];
                            DB::rollback();
                            return $this->ajaxReturn($msg);
                        }
                        $end_col = $dict[$val['end_day_type']];
                        if(strtotime($diagnosisInfo[$end_col]) <= 0){
                            $msg = ['msg' => "患者{$diagnosisInfo['xingming']}暂无{$dict[$start_col]}时间，无法生成计划，请确认"];
                            DB::rollback();
                            return $this->ajaxReturn($msg);
                        }
                        $start_time = "+{$val['start_day']} {$datetype[$val['start_day_type1']]}";
                        $insert['start_time'] = date("Y-m-d H:i:s",strtotime($start_time,strtotime($diagnosisInfo[$start_col])));
                        $end_time = "+{$val['end_day']} {$datetype[$val['end_day_type1']]}";
                        $insert['end_time'] = date("Y-m-d H:i:s",strtotime($end_time,strtotime($diagnosisInfo[$end_col])));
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
            $msg= ['code' => 200, 'msg'  => '操作成功', 'url' => '/followup/patient_plan/index'];
            return $this->ajaxReturn($msg);

        }
        $id = $request->input('id');
        $hospital_id = $request->input('hospital_id');
        $department_id = $request->input('department_id');
        $this->assign('hospital_id',$hospital_id);
        $patientPlanList = $this->logic->getListByPlanId($id)->toArray();
        $patientPlanPatientId = array_column($patientPlanList, 'patient_id');
        $patientPlanPatientIdDisabled = $patientPlanPatientIdEnabled =[];
        foreach ($patientPlanList as $key => $val){
            if ($val['status']==1 && $val['start_time']<date('Y-m-d H:i:s',time())){
                $patientPlanList[$key]['disabled'] = true;
                $patientPlanPatientIdDisabled[] = $val['patient_id'];
            }else{
                $patientPlanList[$key]['disabled'] = false;
                $patientPlanPatientIdEnabled[] = $val['patient_id'];
            }
            $departmentInfo = $this->departmentLogic->getOne(['depart_id' => $val['patient']['department_id']]);
            $patientPlanList[$key]['patient']['department_name'] = $departmentInfo['name'];

        }

        $followupGroupAllList = $this->followupGroupLogic->getGroupByHospital($hospital_id,$department_id)->toArray();
        $followupGroupId = array_column($followupGroupAllList, 'id');

        $noPlanPatientList = $this->followupGroupPatientLogic->getNoPlanPatientByFollowupGroup($followupGroupId,$patientPlanPatientId)->toArray();

        $tmp = [];
        foreach ($noPlanPatientList as $key => $val) {
            if($val['patient']['is_die'] == 1){
                unset($noPlanPatientList[$key]);
                continue;
            }
            if (in_array($val['patient_id'], $tmp)) {
                unset($noPlanPatientList[$key]);
                continue;
            } else {
                $tmp[] = $val['patient_id'];
            }


            $departmentInfo = $this->departmentLogic->getOne(['depart_id' => $val['patient']['department_id']]);
            $noPlanPatientList[$key]['patient']['department_name'] = $departmentInfo['name'];

            $diagnosisInfo = $this->DiagnosisModel->getInfoByPatientId($val['patient_id']);
            if (empty($diagnosisInfo) || empty($diagnosisInfo['chuyuan_time'])){
                $noPlanPatientList[$key]['patient']['chuyuan_time'] = '';
            }else{
                $noPlanPatientList[$key]['patient']['chuyuan_time'] = $diagnosisInfo['chuyuan_time'];
            }

        }
        sort($noPlanPatientList);

        $this->assign('patientPlanPatientIdDisabled',implode(',',$patientPlanPatientIdDisabled));
        $this->assign('patientPlanPatientIdEnabled',implode(',',$patientPlanPatientIdEnabled));
        $this->assign('patientPlanList',$patientPlanList);
        $this->assign('noPlanPatientList',$noPlanPatientList);
        $this->assign('followupGroupAllList',$followupGroupAllList);
        return admin_view('patient_plan.patient_plan_edit');
    }

    public function getPatientGroupByFollowupGroup(Request $request){
        $followup_group_id = $request->input('followup_group_id');
        $patientGroupList = $this->patientGroupLogic->getListByFollowupGroup($followup_group_id)->toArray();
        return $this->ajaxReturn($patientGroupList);
    }

    public function getNoPlanPatientByPatientGroup(Request $request){
        $patient_group_id = $request->input('patient_group_id');
        $patient_ids = $request->input('patient_ids');
        $noPlanPatientList = $this->patientGroupRelationLogic->getNoPlanPatientByPatientGroup($patient_group_id,explode(',',$patient_ids))->toArray();
        $tmp = [];
        foreach ($noPlanPatientList as $key => $val){
            if($val['patient']['is_die'] == 1){
                unset($noPlanPatientList[$key]);
                continue;
            }
            if (in_array($val['patient_id'], $tmp)) {
                unset($noPlanPatientList[$key]);
                continue;
            } else {
                $tmp[] = $val['patient_id'];
            }
            $departmentInfo = $this->departmentLogic->getOne(['depart_id' => $val['patient']['department_id']]);
            $noPlanPatientList[$key]['patient']['department_name'] = $departmentInfo['name'];

            $diagnosisInfo = $this->DiagnosisModel->getInfoByPatientId($val['patient_id']);
            if (empty($diagnosisInfo) || empty($diagnosisInfo['chuyuan_time'])){
                $noPlanPatientList[$key]['patient']['chuyuan_time'] = '';
            }else{
                $noPlanPatientList[$key]['patient']['chuyuan_time'] = $diagnosisInfo['chuyuan_time'];
            }
        }
        sort($noPlanPatientList);
        return $this->ajaxReturn($noPlanPatientList);
    }

    public function getNoPlanPatientByFollowupGroup(Request $request){
        $hospital_id = $request->input('hospital_id');
        $department_id = $request->input('department_id');
        $followup_group_id = $request->input('followup_group_id');
        $patient_ids = $request->input('patient_ids');
        if ($followup_group_id) {
            $noPlanPatientList = $this->followupGroupPatientLogic->getNoPlanPatientByFollowupGroup(explode(',', $followup_group_id), explode(',', $patient_ids))->toArray();
        }else{
            $followupGroupAllList = $this->followupGroupLogic->getGroupByHospital($hospital_id,$department_id)->toArray();
            $followupGroupId = array_column($followupGroupAllList, 'id');
            $noPlanPatientList = $this->followupGroupPatientLogic->getNoPlanPatientByFollowupGroup($followupGroupId,explode(',',$patient_ids))->toArray();
        }
        $tmp = [];
        foreach ($noPlanPatientList as $key => $val) {
            if($val['patient']['is_die'] == 1){
                unset($noPlanPatientList[$key]);
                continue;
            }
            if (in_array($val['patient_id'], $tmp)) {
                unset($noPlanPatientList[$key]);
                continue;
            } else {
                $tmp[] = $val['patient_id'];
            }
            $departmentInfo = $this->departmentLogic->getOne(['depart_id' => $val['patient']['department_id']]);
            $noPlanPatientList[$key]['patient']['department_name'] = $departmentInfo['name'];

            $diagnosisInfo = $this->DiagnosisModel->getInfoByPatientId($val['patient_id']);
            if (empty($diagnosisInfo) || empty($diagnosisInfo['chuyuan_time'])){
                $noPlanPatientList[$key]['patient']['chuyuan_time'] = '';
            }else{
                $noPlanPatientList[$key]['patient']['chuyuan_time'] = $diagnosisInfo['chuyuan_time'];
            }
        }
        sort($noPlanPatientList);
        return $this->ajaxReturn($noPlanPatientList);
    }

}