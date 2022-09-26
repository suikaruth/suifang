<?php

namespace App\Http\Logic;

use App\Http\Models\PatientGroup;
use App\Http\Models\Department;

class PatientGroupLogic extends BaseLogic
{

    public function __construct()
    {
        $this->model = new PatientGroup();
    }

    /**
     * 列表
     */
    public function getList($request, $hospital_id = '')
    {
        $name = $request->input('name');
        $username = $request->input('username');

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

        if($request->input('group_id')??''){
            $all = false;
            $group_id = [$request->input('group_id')];
        }

        $list = $this->model->with(['followupgroup.departments.hospital', 'patients'])
            ->when($username, function ($query) use ($username) {
                $query->whereHas('patients', function ($query) use ($username) {
                    $query->where('name', 'like', '%' . $username . '%');
                });
            })
//            ->when($hospital_id, function ($query) use ($hospital_id) {
//                return $query->where('hospital_id', $hospital_id);
//            })
//            ->when($department_id, function ($query) use ($department_id) {
//                return $query->where('department_id', $department_id);
//            })
            ->when(!$all, function ($query) use ($group_id) {
                return $query->whereIn('followup_group_id', $group_id);
            })
            ->when($name, function ($query) use ($name) {
                return $query->where('name', 'like', '%' . $name . '%');
            })
            ->where('is_del', 0)
            ->orderBy('id', 'desc')
            ->get();

        return $list;
    }

    public function getListByFollowupGroup($followup_group_id)
    {
        return $this->model->where('followup_group_id', $followup_group_id)->where('is_del', 0)->get();
    }

}