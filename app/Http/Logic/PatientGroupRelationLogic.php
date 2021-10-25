<?php

namespace App\Http\Logic;


use App\Http\Models\PatientGroupRelation;

class PatientGroupRelationLogic extends BaseLogic
{
    public function __construct()
    {
        $this->model = new PatientGroupRelation();
    }

    public function getInfoByPatientId($patient_id)
    {
        return $this->model->with(['patientgroup'])->where('patient_id', $patient_id)->where('is_del', 0)->first();
    }
}