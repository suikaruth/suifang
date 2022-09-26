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
    //随访方式
    const MODE_WX  = 1;
    const MODE_TEL = 2;

    //状态
    const STATUS_PENDING   = 1;
    const STATUS_RECEIVED  = 3;
    const STATUS_FINISH    = 5;
    const STATUS_DIE       = 7;
    const STATUS_IN        = 9;
    const STATUS_CHANGE    = 11;
    const STATUS_GROUP     = 13;

    //异常状态筛选
    const PENDING_TIME_OVER    = 30;
    const RECEIVED_UNFINISH    = 31;
    const FINISHED             = 32;

    protected $table = 'patient_plan';

    protected $primarykey = 'id';

    protected $fillable = [
        'patient_id',
        'plan_id',
        'template_id',
        'followup_group_id',
        'type',
        'status',
        'followup_mode',
        'result',
        'resulted_at',
        'remark',
        'updated_by',
        'message',
        'start_time',
        'end_time',
        'finish_time',
        'admin_id',
        'is_del',
    ];

    public $mp_status = [
        1 => '未完成',
        2 => '已完成',
        3 => '计划结束',
    ];

    public $mp_type = [
        1 => '随访',
        2 => '宣教',
    ];

    public static $statusMap = [
        self::STATUS_PENDING    => '待反馈',
        self::STATUS_RECEIVED   => '已反馈',
        self::STATUS_FINISH     => '已完成',
        self::STATUS_DIE        => '死亡终止',
        self::STATUS_IN         => '入院终止',
        self::STATUS_CHANGE     => '转科终止',
        self::STATUS_GROUP      => '转组终止',
    ];

    public static $resultMap = [
        self::STATUS_PENDING    => ['死亡','无法联系'],
        self::STATUS_RECEIVED   => ['正常','变异'],
        self::STATUS_FINISH     => ['正常','变异', '死亡','无法联系'],
        self::STATUS_DIE        => ['正常','变异', '死亡','无法联系'],
        self::STATUS_IN         => ['正常','变异', '死亡','无法联系'],
        self::STATUS_CHANGE     => ['正常','变异', '死亡','无法联系'],
        self::STATUS_GROUP      => ['正常','变异', '死亡','无法联系'],
    ];


    public static $modeMap = [
        self::MODE_WX  => '微信随访',
        self::MODE_TEL => '电话随访'
    ];

    public static $resMap = [
        self::PENDING_TIME_OVER   => '待反馈已过期',
        self::RECEIVED_UNFINISH   => '已反馈未处理',
        self::FINISHED            => '计划已结束',
    ];

    protected $casts = [
        'status'        => 'int',
        'followup_mode' => 'int',
    ];

    public function followup()
    {
        return $this->belongsTo(Followup::class, 'template_id', 'id')->where('is_del', 0);
    }

    public function mission()
    {
        return $this->belongsTo(Mission::class, 'template_id', 'id')->where('is_del', 0);
    }

    public function patient()
    {
        return $this->hasOne(Patient::class,'patientid','patient_id')->where('is_del',0);
    }

    public function diagnosis()
    {
        return $this->hasOne(Diagnosis::class, 'patient_id', 'patient_id')->where('is_del', 0);
    }

    public function plan()
    {
        return $this->hasOne(Plan::class, 'id', 'plan_id')->where('is_del', 0);
    }

    public function planlogs()
    {
        return $this->hasMany(PatientPlanLog::class, 'patient_plan_id', 'id');
    }

    public function answer()
    {
        return $this->hasMany(FollowupAnswer::class, 'patient_plan_id', 'id')->where('is_del', 0);
    }

    public function admin(){

        return $this->hasOne(Admin::class,'id','updated_by');
    }

    public function group()
    {
        return $this->belongsTo(FollowupGroup::class, 'followup_group_id', 'id')->where('is_del', 0);
    }

    /**
     * 获取任务
     * @param $patient_id
     * @param $type 1随访 2宣教
     */
    public function getPatientPlan($patient_id, $type)
    {
        $list = $this->where(['patient_id' => $patient_id, 'type' => $type, 'is_del' => 0])->get();
        foreach ($list as &$item) {
            $item['format_status'] = $this->mp_status[$item['status']];
            $item['format_start_time'] = $item['start_time'] > 0 ? date("Y-m-d", $item['start_time']) : '';
            $item['format_end_time'] = $item['end_time'] > 0 ? date("Y-m-d", $item['end_time']) : '';
            $item['format_finish_time'] = $item['finish_time'] > 0 ? date("Y-m-d", $item['finish_time']) : '';
        }
        return $list;
    }

}