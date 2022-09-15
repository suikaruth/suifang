<?php
/**
 * 科室
 * @author: alan
 * @Date: 17/5/2
 */
namespace App\Http\Models;

class Department extends Base {

    protected $table = 'department';

    protected $primarykey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'hospital_id',
        'depart_id',
        'name',
        'admin_id',
        'sort',
        'is_del'
    ];

    public function getKeyName()
    {
        return 'depart_id';
    }

    public function getRouteKeyName()
    {
        return 'id';
    }

    public function admin(){
        return $this->belongsTo(Admin::class,'admin_id','id')->where('is_del',0);
    }

    public function patient(){
        return $this->hasMany(Patient::class,'department_id','depart_id')->where('is_del',0);
    }

    public function hospital(){
        return $this->belongsTo(Hospital::class,'hospital_id','id')->where('is_del',0);
    }

    /**
     * 获取科室绑定的随访组数据
     * @return \Illuminate\Database\Eloquent\Relations\belongsToMany
     */
    public function groups(){
        return $this->belongsToMany(FollowupGroup::class,'zpd_followup_group_department','depart_id','followup_group_id');
    }

}