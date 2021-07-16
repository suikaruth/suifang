<?php

namespace App\Http\Controllers\Followup;

use App\Http\Controllers\BackendController;
use App\Http\Logic\PatientLogic;
use App\Http\Logic\PatientPlanLogic;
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

class MedicalController extends BackendController
{
    protected $logic;
    protected $plan_logic;
    protected $model;

    public function __construct()
    {
        parent::__construct();
        $this->logic = new PatientLogic();
        $this->plan_logic = new PatientPlanLogic();
        $this->model = new Patient();
    }

    /**
     * 病案查看
     */
    public function index(Request $request)
    {
        //搜索联动
        $op_type = $request->input('op_type');
        if ($op_type > 0) {
            return $this->ajaxData($op_type, $request);
        }

        $patient_id = $request->input('patient_id');
        $list = $this->logic->getList($request, $this->admin_id, $this->hospital_id, true, true);
        $list->appends($_GET);

        $patient_id = $patient_id ?: $list[0]->id;
        $patient = $this->logic->getInfo($patient_id);
        $suifangs = $this->plan_logic->getListsByPatientId($patient_id);
        $modes = PatientPlan::$modeMap;
        return admin_view('medical.record', compact('list', 'patient', 'patient_id', 'suifangs', 'modes'));
    }


    public function detail(Patient $patient,Request $request)
    {
        $patient_id = $patient['diagnosis']['patient_id'];
        $result = $this->logic->getDetailList($patient_id);

        $bingchengjilu = $result['bingchengjilu'];
        $shoushu = $result['shoushu'];
        $jiancha = $result['jiancha'];
        $jianya = $result['jianya'];
        $hualiao = $result['hualiao'];
        $fangliao = $result['fangliao'];


        return admin_view('medical.detail', compact('patient','bingchengjilu','shoushu','jiancha','jianya','hualiao','fangliao'));
    }


    public function edit(Patient $patient, Request $request)
    {
        return admin_view('medical.edit', compact('patient'));
    }


    /**
     * 结束计划
     * @param Request $request
     * @return mixed
     */
    public function over(Request $request)
    {
        $patient_id = $request->input('patient_id');
        //将患者的随访状态置为已结束
        $data = [];
        $data['id'] = $patient_id;
        $data['followup_status'] = 2;
        $this->logic->edit($data);

        //将患者任务中未开始的置为已过期
        $patientplanModel = new PatientPlan();
        $patientplanModel->where(['patient_id' => $patient_id, 'status' => 1])->update(['status' => 3]);

        return $this->ajaxReturn(['code' => 200, 'msg' => '操作成功', 'url' => '/followup/patient/medicalrecord?patient_id=' . $request->input('patient_id')]);
    }


    /**
     * 搜索联动
     * @param $op_type
     * @param $request
     * @return mixed
     */
    private function ajaxData($op_type, $request)
    {
        if ($op_type == 1) {
            $followup_group_id = $request->input('followup_group_id');
            $data = [];
            $patientgroupModel = new PatientGroup();
            $patientgroups = $patientgroupModel->selectData(['followup_group_id' => $followup_group_id]);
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