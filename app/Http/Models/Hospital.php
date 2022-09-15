<?php

namespace App\Http\Models;

use Illuminate\Database\Eloquent\Builder;

class Hospital extends Base
{
    protected $table = 'hospital';

    protected $primarykey = 'id';

    protected $fillable = [
        'hospital_name',
        'address',
        'is_del'
    ];

    public function department(){
        return $this->hasMany(Department::class,'hospital_id','id')->where('is_del',0);
    }


    /**
     * 通过科室远程关联随访组数据
     * @return \Illuminate\Database\Eloquent\Relations\hasManyThrough
     * 532->科室数据6(4)->随访组数据1
     */
    public function groups(){
        return $this->hasManyThrough(
            FollowupGroupDepartment::class,
            Department::class,
            'hospital_id', //Department外键
            'depart_id', //FollowupGroupDepartment外键
            'id', //Hospital本地键
            'depart_id'); //Department本地键
    }


}