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

        $list = $this->model->with(['followupgroup', 'patients'])
            ->when($username, function ($query) use ($username) {
                $query->whereHas('patients', function ($query) use ($username) {
                    $query->where('name', 'like', '%' . $username . '%');
                });
            })
            ->when($name, function ($query) use ($name) {
                return $query->where('name', 'like', '%' . $name . '%');
            })
            ->where('followup_group_id', $followup_group_id)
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