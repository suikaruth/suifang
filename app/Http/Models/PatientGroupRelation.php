<?php
/**
 * 患者和自定义分组关联表
 * @author: alan
 * @Date: 18/11/22
 */
namespace App\Http\Models;

class PatientGroupRelation extends Base {

    protected $table = 'patient_group_relation';

    protected $primarykey = 'id';

    public $timestamps = true;

    public function patient(){
        return $this->belongsTo(Patient::class,'patient_id','patientid')->where('is_del',0);
    }

    public function patientgroup(){
        return $this->belongsTo(PatientGroup::class,'patient_group_id','id')->where('is_del',0);
    }

    public function getpatientdata($patient_group_id,$username=''){
        if (!$patient_group_id) return false;
        return $this->from('zpd_patient_group_relation as p1')
            ->where(['p1.patient_group_id'=>$patient_group_id,'p1.is_del'=>0,'p2.is_del'=>0])
            ->leftJoin('zpd_patient as p2','p1.patient_id','=','p2.patientid')
            ->when(!empty($username),function ($query) use ($username){
                return $query->where('p2.name','like',"%{$username}%");
            })
            ->select('p2.name','p2.patientid as id')
            ->get()
            ->toArray();
    }

}