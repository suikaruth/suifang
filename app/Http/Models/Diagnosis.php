<?php
/**
 * 就诊信息表
 * @author: alan
 * @Date: 17/5/2
 */
namespace App\Http\Models;

class Diagnosis extends Base {

    protected $table = 'diagnosis';

    protected $primarykey = 'id';

    protected $fillable = [
        'fangliao_time',
    ];

    public function department(){
        return $this->belongsTo(Department::class,'department_id','depart_id')->where('is_del',0);
    }

    public function getInfoByPatientId($patient_id){
        return $this->where('patient_id',$patient_id)->first();
    }
}