<?php

namespace App\Http\Logic;

use App\Http\Models\Department;

class DepartmentLogic extends BaseLogic
{

    public function __construct()
    {
        $this->model = new Department();
    }

    /**
     * 列表
     */
    public function getList($request, $hospital_id)
    {

        $name = $request->input('name');

        $list = $this->model
            ->when($name, function ($query) use ($name) {
                return $query->where('name', 'like', '%' . $name . '%');
            })
            ->when($hospital_id, function ($query) use ($hospital_id) {
                return $query->whereIn('hospital_id', $hospital_id);
            })
            ->where('is_del',0)
            ->oldest('sort')
            ->paginate(20);

        return $list;
    }

    /**
     * 列表
     */
    public function getListByHospital($hospital_ids = [],$department_id = [])
    {
        $list = $this->model
            ->with(['patient', 'hospital'])
            ->whereIn('hospital_id', $hospital_ids)
            ->when($department_id, function ($query) use ($department_id) {
                return $query->whereIn('depart_id', $department_id);
            })
            ->get();
        return $list;
    }


}