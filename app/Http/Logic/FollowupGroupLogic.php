<?php
/**
 * 随访组
 * @author alan
 * Date: 18/11/22
 */
namespace App\Http\Logic;

use App\Http\Models\FollowupGroup;

class FollowupGroupLogic extends BaseLogic
{

    public function __construct()
    {
        $this->model = new FollowupGroup();
    }
    /**
     * 列表
     */
    public function getList($where=[],$field=['*'],$orderBy=['created_at'=>'desc'],$limit=20,$groupBy=''){
        $list = $this->model->pageData($where, $field, $orderBy, $limit, $groupBy);
        foreach($list as &$item){

        }
        return $list;
    }

    public function getGroupByHospital($hospital_id,$department_id=''){
        if ($hospital_id) {
            return $this->model->whereIn('hospital_id', explode(',', $hospital_id))                     ->when($department_id,function ($query) use ($department_id){
                return $query->where("department_id",$department_id);
            })->where('is_del', 0)->get();
        }else{
            return $this->model->when($department_id,function ($query) use ($department_id){
                return $query->where("department_id",$department_id);
            })->where('is_del', 0)->get();
        }
    }

}