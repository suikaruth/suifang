<?php

namespace App\Http\Logic;

use App\Http\Models\PatientGroup;

class PatientGroupLogic extends BaseLogic
{

    public function __construct()
    {
        $this->model = new PatientGroup();
    }

    /**
     * 列表
     */
    public function getList($request, $followup_group_id = '')
    {
        $name = $request->input('name');
        $username = $request->input('username');
        $hospital_id = $request->input('hospital_id');
        $department_id = $request->input('department_id');
        $group_id = $request->input('group_id');

        $list = $this->model->with(['followupgroup', 'patients','hospital','department'])
            ->when($username, function ($query) use ($username) {
                $query->whereHas('patients', function ($query) use ($username) {
                    $query->where('name', 'like', '%' . $username . '%');
                });
            })
            ->when($hospital_id, function ($query) use ($hospital_id) {
                return $query->where('hospital_id', $hospital_id);
            })
            ->when($department_id, function ($query) use ($department_id) {
                return $query->where('department_id', $department_id);
            })
            ->when($group_id, function ($query) use ($group_id) {
                return $query->where('followup_group_id', $group_id);
            })
            ->when($name, function ($query) use ($name) {
                return $query->where('name', 'like', '%' . $name . '%');
            })
            ->when($followup_group_id, function ($query) use ($followup_group_id) {
                return $query->where('followup_group_id', $followup_group_id);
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