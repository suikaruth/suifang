<?php
/**
 * 患者分组
 * @author: alan
 * @Date: 17/5/2
 */
namespace App\Http\Models;

class PatientGroup extends Base {

    protected $table = 'patient_group';

    protected $primarykey = 'id';

    public function followupgroup(){
        return $this->belongsTo(FollowupGroup::class,'followup_group_id','id')->where('is_del',0);
    }

    /*public function hospital(){
        return $this->belongsTo(Hospital::class,'hospital_id','id')->where('is_del',0);
    }

    public function department(){
        return $this->belongsTo(Department::class,'department_id','depart_id')->where('is_del',0);
    }*/
}