<?php

namespace App\Http\Models;


class Plan extends Base
{
    use Traits\HospitalTrait;

    const STATUS_ENABLE   = 0;
    const STATUS_DISABLE  = 1;

    protected $table = 'plan';

    protected $primarykey = 'id';


    public static $statusMap = [
        self::STATUS_ENABLE    => '正常',
        self::STATUS_DISABLE   => '停用',
    ];

    public $mp_status =[
        0 => '正常',
        1 => '停用',
    ];

    public function plan_task(){
        return $this->hasMany(PlanTask::class,'plan_id','id')->where('is_del',0);
    }

    /**
     * 获取计划所属的随访组数据
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function group(){
        return $this->belongsTo(FollowupGroup::class,'followup_group_id','id')->where('is_del',0);
    }

}