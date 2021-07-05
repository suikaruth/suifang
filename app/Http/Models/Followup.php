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

    public function followup_question(){
        return $this->hasMany(FollowupQuestion::class,'followup_id','id')->where('is_del',0);
    }

    public function hospital(){
        return $this->belongsTo(Hospital::class,'hospital_id','id')->where('is_del',0);
    }
}