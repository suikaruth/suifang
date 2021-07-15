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

    public function admin(){
        return $this->belongsTo(Admin::class,'admin_id','id')->where('is_del',0);
    }

    public function department(){
        return $this->belongsTo(Department::class,'department_id','depart_id')->where('is_del',0);
    }

    public function hospital(){
        return $this->belongsTo(Hospital::class,'hospital_id','id')->where('is_del',0);
    }

}