<?php

namespace App\Http\Logic;


use App\Http\Models\Followup;

class FollowupLogic extends BaseLogic
{
    public function __construct()
    {
        $this->model = new Followup();
    }

    /**
     * 列表
     */
    public function getList($request, $followup_group_id = '')
    {
        $name = $request->input('name');
        $hospital_id = $request->input('hospital_id');
        $department_id = $request->input('department_id');

        return $this->model
            ->when($hospital_id, function ($query) use ($hospital_id) {
                return $query->where('hospital_id', $hospital_id);
            })
            ->when($department_id, function ($query) use ($department_id) {
                return $query->where('department_id', $department_id);
            })
            ->when($name, function ($query) use ($name) {
                return $query->where('name', 'like', '%' . $name . '%');
            })
            ->when($followup_group_id, function ($query) use ($followup_group_id) {
                return $query->where('followup_group_id', $followup_group_id);
            })
            ->where('is_del', 0)
            ->latest()
            ->simplePaginate(10);
    }

    public function getInfo($id)
    {
        return $this->model
            ->with(['followup_question','question','department','hospital'])
            ->where('id',$id)
            ->first();
    }

    /**
     * 列表
     */
    public function getNoSelected($where=[], $whereIn=[],$init_hospital_ids){
        $where['is_del'] = 0;
        return $this->model->where($where)
            ->when($whereIn,function ($query) use ($whereIn){
                return $query->whereIn($whereIn[0],$whereIn[1]);
            })
            ->when($init_hospital_ids, function ($query) use ($init_hospital_ids) {
                return $query->whereIn('hospital_id', $init_hospital_ids);
            })->get();
    }
}