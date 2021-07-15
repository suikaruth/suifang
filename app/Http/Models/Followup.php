<?php
/**
 * Created by PhpStorm.
 * User: 葛灬先生
 * Date: 2018/11/26
 * Time: 9:56
 */

namespace App\Http\Models;


class Followup extends Base
{
    protected $table = 'followup';

    protected $primarykey = 'id';

    public $mp_type = [
        1 => '常规随访',
        2 => '专病随访'
    ];

    public $mp_fangshi = [
        1 => '微信随访',
        2 => '电话随访'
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