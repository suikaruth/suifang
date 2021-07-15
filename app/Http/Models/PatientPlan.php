<?php
/**
 * Created by PhpStorm.
 * User: 葛灬先生
 * Date: 2018/11/29
 * Time: 14:44
 */

namespace App\Http\Models;


class PatientPlan extends Base
{
    protected $table = 'patient_plan';

    protected $primarykey = 'id';

    public $mp_status =[
        1=>'未完成',
        2=>'已完成',
        3=>'计划结束',
    ];
    public $mp_type =[
        1 => '随访',
        2 => '宣教',
    ];

    public function followup(){
        return $this->belongsTo(Followup::class,'template_id','id')->where('is_del',0);
    }

    public function mission(){
        return $this->belongsTo(Mission::class,'template_id','id')->where('is_del',0);
    }

    public function patient(){
        return $this->hasOne(Patient::class,'patientid','patient_id')->where('is_del',0);
    }
    public function diagnosis(){
        return $this->hasOne(Diagnosis::class,'patient_id','patient_id')->where('is_del',0);
    }

    /**
     * 获取任务
     * @param $patient_id
     * @param $type 1随访 2宣教
     */
    public function getPatientPlan($patient_id, $type){
        $list =  $this->where(['patient_id'=>$patient_id,'type'=>$type,'is_del'=>0])->get();
        foreach ($list as &$item){
            $item['format_status'] = $this->mp_status[$item['status']];
            $item['format_start_time']  = $item['start_time'] > 0 ?date("Y-m-d",$item['start_time']) :'';
            $item['format_end_time']    = $item['end_time'] > 0 ?date("Y-m-d",$item['end_time']) :'';
            $item['format_finish_time'] = $item['finish_time'] > 0 ?date("Y-m-d",$item['finish_time']) :'';
        }
        return $list;
    }


}