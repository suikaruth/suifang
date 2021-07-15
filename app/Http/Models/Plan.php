<?php
/**
 * Created by PhpStorm.
 * User: 葛灬先生
 * Date: 2018/11/28
 * Time: 10:10
 */

namespace App\Http\Models;


class Plan extends Base
{
    protected $table = 'plan';

    protected $primarykey = 'id';

    public $mp_status =[
        0 => '正常',
        1 => '停用',
    ];

    public function plan_task(){
        return $this->hasMany(PlanTask::class,'plan_id','id')->where('is_del',0);
    }

    public function hospital(){
        return $this->belongsTo(Hospital::class,'hospital_id','id')->where('is_del',0);
    }

    public function department(){
        return $this->belongsTo(Department::class,'department_id','depart_id')->where('is_del',0);
    }
}