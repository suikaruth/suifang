<?php

namespace App\Http\Models;


class Followup extends Base
{
    const TYPE_COMMON   = 1;
    const TYPE_SPECIAL  = 2;

    const MODE_WX   = 1;
    const MODE_TEL  = 2;

    protected $table = 'followup';

    protected $primarykey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'followup_group_id',
        'name',
        'description',
        'disease_id',
        'admin_id',
        'type',
        'fangshi',
        'is_del'
    ];

    public static $mp_type = [
        self::TYPE_COMMON => '常规随访',
        self::TYPE_SPECIAL => '专病随访'
    ];

    public static $mp_fangshi = [
        self::MODE_WX => '微信随访',
        self::MODE_TEL => '电话随访'
    ];

    public function followup_question(){
        return $this->hasMany(FollowupQuestion::class,'followup_id','id')->where('is_del',0);
    }

    public function hospital(){
        return $this->belongsTo(Hospital::class,'hospital_id','id')->where('is_del',0);
    }

    public function followupgroup(){
        return $this->belongsTo(FollowupGroup::class,'followup_group_id','id')->where('is_del',0);
    }

    public function department(){
        return $this->belongsTo(Department::class,'department_id','depart_id')->where('is_del',0);
    }


    public function question()
    {
        return $this->belongsToMany(Question::class, 'zpd_followup_question', 'followup_id', 'question_id')->withPivot('is_del')->wherePivot('is_del', 0);
    }

}