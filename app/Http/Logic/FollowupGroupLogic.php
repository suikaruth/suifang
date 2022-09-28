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
    public function getList($request,$hospital_id = '',$page = 20)
    {
        //查询医院、科室下的随访组数据
        $hospital_id = $request->input('hospital_id')??$hospital_id;
        $department_id = $request->input('department_id')??'';

        $all = true;
        if($hospital_id){
            $all = false;
            $groups = getGroupsByHospital($hospital_id);
            $group_id = $groups->pluck('followup_group_id')->unique()->all();
        }

        if($department_id){
            $all = false;
            $groups = getGroupsByDepartment($department_id);
            $group_id = $groups->pluck('id')->unique()->all();
        }


        $name = $request->input('name');
        $list = $this->model->with(['departments.hospital'])
            ->when($name, function ($query) use ($name) {
                return $query->where('name', 'like', '%' . $name . '%');
            })
            ->when(!$all, function ($query) use ($group_id) {
                return $query->whereIn('id', $group_id);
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

    public function getListByGroup($request,$group_ids=[])
    {
        $name = $request->input('name');
        $list = $this->model->with(['departments.hospital'])
            ->whereIn('id', $group_ids)
            ->when($name, function ($query) use ($name) {
                return $query->where('name', 'like', '%' . $name . '%');
            })
            ->paginate(20);

        return $list;

    }


}