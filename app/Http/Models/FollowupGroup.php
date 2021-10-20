<?php
/**
 * 随访组
 * @author: alan
 * @Date: 18/11/22
 */
namespace App\Http\Models;

class FollowupGroup extends Base {

    protected $table = 'followup_group';

    protected $primarykey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'name',
        'admin_id',
        'is_del'
    ];

    /**
     * 获取随访组包含的医院科室数据
     * @return \Illuminate\Database\Eloquent\Relations\belongsToMany
     */
    public function departments(){
        return $this->belongsToMany(Department::class,'zpd_followup_group_department','followup_group_id','depart_id');
    }

    /**
     * 获取随访组包含的患者分组
     * @return \Illuminate\Database\Eloquent\Relations\hasMany
     */
    public function patientGroup(){
        return $this->hasMany(PatientGroup::class,'followup_group_id','id')->where('is_del',0);
    }

    /**
     * 获取随访组包含的用户数据
     * @return \Illuminate\Database\Eloquent\Relations\belongsToMany
     */
    public function admins(){
        return $this->belongsToMany(Admin::class,'zpd_followup_group_admin','followup_group_id','admin_id');
    }

}