<?php
/**
 * 患者
 * @author: alan
 * @Date: 17/5/2
 */

namespace App\Http\Models;

class Patient extends Base
{
    const SEX_MALE   = 1;
    const SEX_FEMALE  = 2;

    protected $table = 'patient';

    protected $primarykey = 'id';

    protected $keyType = 'string';

    public static $sexMap = [
        self::SEX_MALE    => '男',
        self::SEX_FEMALE  => '女'
    ];

    public $mp_sex = [
        1 => '男',
        2 => '女',
    ];

    public $mp_status = [
        0 => '未安排计划',
        1 => '计划进行中',
        2 => '计划已结束',
    ];


    protected $fillable = [
        'phone',
        'is_die'
    ];

    public function getRouteKeyName()
    {
        return 'patientid';
    }

    public function getKeyName()
    {
        return 'patientid';
    }


    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'id')->where('is_del', 0);
    }

    public function diagnosis()
    {
        return $this->belongsTo(Diagnosis::class, 'patientid', 'patient_id')->where('is_del', 0);
    }

    public function department(){
        return $this->belongsTo(Department::class,'department_id','depart_id')->where('is_del',0);
    }

    public function hospital()
    {
        return $this->belongsTo(Hospital::class, 'hospital_id', 'id')->where('is_del', 0);
    }

    public function followupgroup()
    {
        return $this->belongsToMany(FollowupGroup::class, 'zpd_followup_group_patient', 'patient_id', 'followup_group_id')->withPivot('is_del')->wherePivot('is_del', 0);
    }

    public function patientgroup()
    {
        return $this->belongsToMany(PatientGroup::class, 'zpd_patient_group_relation', 'patient_id', 'patient_group_id')->withPivot('is_del')->wherePivot('is_del', 0);
    }


    public function shoushu()
    {
        return $this->hasOne(Shoushu::class, 'patient_id', 'patientid');
    }

}