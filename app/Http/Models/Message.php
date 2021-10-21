<?php
/**
 * 站内信
 * @author: alan
 * @Date: 17/5/2
 */
namespace App\Http\Models;

class Message extends Base {

    protected $table = 'message';

    protected $primarykey = 'id';


    public function hospital(){
        return $this->belongsTo(Hospital::class,'hospital_id','id')->where('is_del',0);
    }

    public function department(){
        return $this->belongsTo(Department::class,'department_id','depart_id')->where('is_del',0);
    }

    public function group(){
        return $this->belongsTo(FollowupGroup::class,'followup_group_id','id')->where('is_del',0);
    }
}