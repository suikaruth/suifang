<?php
/**
 * 随访组和患者关联表
 * @author: alan
 * @Date: 18/11/22
 */
namespace App\Http\Models;

class FollowupGroupPatient extends Base {

    protected $table = 'followup_group_patient';

    protected $primarykey = 'id';

    public function patient(){
        return $this->belongsTo(Patient::class,'patient_id','patientid')->where('is_del',0);
    }

    public function getgroupdata($patient_id){
        if (!$patient_id) return false;
        return $this->from('zpd_followup_group_patient as p1')
            ->where(['p1.patient_id'=>$patient_id,'p1.is_del'=>0,'p2.is_del'=>0])
            ->leftJoin('zpd_followup_group as p2','p1.followup_group_id','=','p2.id')
            ->select('p2.name','p2.id')
            ->get()
            ->toArray();
    }

    public function getpatientdata($followup_group_id){
        if (!$followup_group_id) return false;
        return $this->from('zpd_followup_group_patient as p1')
            ->where(['p1.followup_group_id'=>$followup_group_id,'p1.is_del'=>0,'p2.is_del'=>0])
            ->leftJoin('zpd_patient as p2','p1.patient_id','=','p2.patientid')
            ->select('p2.name','p2.patientid as id')
            ->get()
            ->toArray();
    }

}