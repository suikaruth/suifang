<?php
namespace App\Http\Models\Traits;

use App\Http\Models\Department;
use App\Http\Models\Hospital;

trait HospitalTrait {

    public function department(){
        return $this->belongsTo(Department::class,'department_id','depart_id')->where('is_del',0);
    }

    public function hospital(){
        return $this->belongsTo(Hospital::class,'hospital_id','id')->where('is_del',0);
    }


}