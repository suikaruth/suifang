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
    public function getList($request,$is_except_role,$group_ids,$page = 20)
    {
        $name = $request->input('name');
        $list = $this->model
            ->when($name, function ($query) use ($name) {
                return $query->where('name', 'like', '%' . $name . '%');
            })
            ->when(!$is_except_role, function ($query) use ($group_ids){
                return $query->whereIn('id', $group_ids);
            })
            ->paginate($page);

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