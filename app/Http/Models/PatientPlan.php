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
    const STATE_PENDING   = 1;
    const STATE_RECEIVED  = 3;
    const STATE_FINISH    = 5;
    const STATE_DIE       = 7;
    const STATE_IN        = 9;
    const STATE_CHANGE    = 11;

    protected $table = 'patient_plan';

    protected $primarykey = 'id';

    public $mp_status = [
        1 => '未完成',
        2 => '已完成',
        3 => '计划结束',
    ];

    public $mp_type = [
        1 => '随访',
        2 => '宣教',
    ];

    public static $stateMap = [
        self::STATE_PENDING    => '待反馈',
        self::STATE_RECEIVED   => '已反馈',
        self::STATE_FINISH     => '已完成',
        self::STATE_DIE        => '死亡中止',
        self::STATE_IN         => '入院中止',
        self::STATE_CHANGE     => '转科中止',
    ];

    public static $modeMap = [
        self::MODE_WX => '微信随访',
        self::MODE_TEL => '电话随访'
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