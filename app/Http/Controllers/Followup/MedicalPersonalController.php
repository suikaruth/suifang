<?php

namespace App\Http\Controllers\Followup;

use App\Http\Controllers\BackendController;
use App\Http\Logic\PatientLogic;
use App\Http\Logic\PatientPlanLogic;
use App\Http\Models\Patient;
use Illuminate\Http\Request;

class MedicalPersonalController extends BackendController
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

        $patient_id = $request->input('patient_id');
        $list = $this->logic->getMedicalList($request,$this->hospital_id,$this->department_id,$this->group_ids);

        $patient_id = $patient_id ?: $list[0]['patientid'];
        $patient = $this->model->where('patientid', $patient_id)->first();

        //过滤患者的计划数据
        $followup_group_id = $request->input('followup_group_id')??$this->group_ids;
        $followup_group_id = is_array($followup_group_id) ? $followup_group_id : [$followup_group_id];

        $suifangs = $this->plan_logic->getListsByPatientId($patient_id,$followup_group_id);

        return admin_view('medical_personal.index', compact('list', 'patient', 'patient_id', 'suifangs'));
    }

}