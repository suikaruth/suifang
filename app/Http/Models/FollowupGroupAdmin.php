<?php
/**
 * 随访组和用户关联表
 * @author: alan
 * @Date: 18/11/22
 */
namespace App\Http\Models;

class FollowupGroupAdmin extends Base {

    protected $table = 'followup_group_admin';

    protected $primarykey = 'id';

    /**
     * 获取随访组成员
     * @param $followup_group_id
     */
    public function getAdminData($followup_group_id,$department_id=''){
        if (!$followup_group_id) return false;
        return $this->from('zpd_followup_group_admin as p1')
            ->where(['p1.followup_group_id'=>$followup_group_id,'p1.is_del'=>0,'p2.is_del'=>0])
            ->when($department_id, function ($query) use ($department_id) {
                return $query->whereIn('p2.department_id', explode(',',$department_id));
            })
            ->leftJoin('zpd_admin as p2','p1.admin_id','=','p2.id')
            ->select('p1.is_leader','p2.realname','p2.id')
            ->get()
            ->toArray();
    }
    /**
     * 获取组长
     * @param $followup_group_id
     */
    public function getleader($followup_group_id){
        if (!$followup_group_id) return false;
        return $this->from('zpd_followup_group_admin as p1')
            ->where(['p1.followup_group_id'=>$followup_group_id,'p1.is_del'=>0,'p2.is_del'=>0,'p1.is_leader'=>1])
            ->leftJoin('zpd_admin as p2','p1.admin_id','=','p2.id')
            ->select('p1.is_leader','p2.realname','p2.id')
            ->first();
    }

    public function admin(){
        return $this->belongsTo(Admin::class,'admin_id','id')->where('is_del',0);
    }

    public function followup_group(){
        return $this->belongsTo(FollowupGroup::class,'followup_group_id','id')->where('is_del',0);
    }
}