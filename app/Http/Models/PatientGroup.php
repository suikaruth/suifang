<?php

namespace App\Http\Models;

class PatientGroup extends Base
{
    use Traits\HospitalTrait;

    protected $table = 'patient_group';

    protected $primarykey = 'id';

    public function followupgroup()
    {
        return $this->belongsTo(FollowupGroup::class, 'followup_group_id', 'id')->where('is_del', 0);
    }

    /**
     * 获取患者分组包含的患者数据
     * @return \Illuminate\Database\Eloquent\Relations\belongsToMany
     */
    public function patients()
    {
        return $this->belongsToMany(Patient::class, 'zpd_patient_group_relation', 'patient_group_id', 'patient_id')->withPivot('is_del')->wherePivot('is_del', 0);
    }

}