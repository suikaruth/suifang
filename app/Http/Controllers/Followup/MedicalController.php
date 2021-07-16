<?php

namespace App\Http\Controllers\Followup;

use App\Http\Controllers\BackendController;
use App\Http\Logic\PatientLogic;
use App\Http\Logic\PatientPlanLogic;
use App\Http\Models\Patient;
use App\Http\Models\PatientGroup;
use App\Http\Models\PatientPlan;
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
        $list = $this->logic->getMedicalList($request, $this->admin_id, $this->hospital_id, true, true);
        $list->appends($_GET);

        $patient_id = $patient_id ?: $list[0]->patientid;
        $patient = $this->model->where('patientid',$patient_id)->first();
        $suifangs = $this->plan_logic->getListsByPatientId($patient_id);
        return admin_view('medical.record', compact('list', 'patient', 'patient_id', 'suifangs'));
    }


    public function detail(Patient $patient,Request $request)
    {

        $result = $this->logic->getDetailList($patient->patientid);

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