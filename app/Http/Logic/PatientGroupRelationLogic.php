<?php
/**
 * Created by PhpStorm.
 * User: 葛灬先生
 * Date: 2018/11/30
 * Time: 15:16
 */

namespace App\Http\Logic;


use App\Http\Models\PatientGroupRelation;

class PatientGroupRelationLogic extends BaseLogic
{
    public function __construct()
    {
        $this->model = new PatientGroupRelation();
    }

    public function getNoPlanPatientByPatientGroup($patient_group_id,$patientPlanPatientId){
        return $this->model->with(['patient'])->where('patient_group_id',$patient_group_id)->whereNotIn('patient_id',$patientPlanPatientId)->where('is_del',0)->get();
    }
}