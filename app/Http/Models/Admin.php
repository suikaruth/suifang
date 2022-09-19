<?php

namespace App\Http\Models;

use Illuminate\Auth\Authenticatable;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;


class Admin extends Base implements AuthenticatableContract, CanResetPasswordContract
{
    use Authenticatable, CanResetPassword;
    use Traits\HospitalTrait;

    const STATUS_USE   = 1;
    const STATUS_DISABLE  = 2;

    protected $table = 'admin';

    protected $primarykey = 'id';

    public static $mp_status = [
        self::STATUS_USE => '启用',
        self::STATUS_DISABLE => '禁用'
    ];

    protected $fillable = [
        'hospital_id',
        'department_id',
        'realname',
        'username',
        'user_number',
        'password',
        'status',
        'is_del'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];


    /**
     * 获取所属随访组数据
     * @return \Illuminate\Database\Eloquent\Relations\belongsToMany
     */
    public function group(){
        return $this->belongsToMany(FollowupGroup::class,'zpd_followup_group_admin','admin_id','followup_group_id');
    }

    /**
     * 获取所属角色数据
     * @return \Illuminate\Database\Eloquent\Relations\belongsToMany
     */
    public function role(){
        return $this->belongsToMany(Role::class,'zpd_admin_role','admin_id','role_id');
    }

    /**
     * 获取医院权限数据
     * @return \Illuminate\Database\Eloquent\Relations\belongsToMany
     */
    public function hospitals(){
        return $this->belongsToMany(Hospital::class,'zpd_admin_hospital','admin_id','hospital_id');
    }

}