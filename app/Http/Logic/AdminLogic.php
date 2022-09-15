<?php
/**
 * 后台管理员
 * @author alan
 * Date: 18/11/22
 */

namespace App\Http\Logic;

use App\Http\Models\Admin;
use App\Http\Models\Hospital;

class AdminLogic extends BaseLogic
{

    public function __construct()
    {
        $this->model = new Admin();
    }

    /**
     * 列表
     */
    public function getAllList($request,$page = 20)
    {
        $name = $request->input('name');
        $hospital_id = $request->input('hospital_id')??'';
        $department_id = $request->input('department_id')??'';

        return $this->model->with(['department','hospital'])
            ->when($hospital_id , function ($query) use ($hospital_id) {
                return $query->where('hospital_id', $hospital_id);
            })
            ->when($department_id, function ($query) use ($department_id) {
                return $query->where('department_id', $department_id);
            })
            ->when($name, function ($query) use ($name) {
                return $query->where('realname', 'like', '%' . $name . '%');
            })
            ->where('is_del',0)
            ->where('realname','<>','超级管理员')
            ->paginate($page);

    }

    /**
     * 列表
     */
    public function getList($request,$hospital_id,$page = 20)
    {
        $name = $request->input('name');

        $department_id = $request->input('department_id')??'';

        $list = $this->model->with(['department','hospital'])
            ->when($hospital_id , function ($query) use ($hospital_id) {
                return $query->whereIn('hospital_id', $hospital_id);
            })
            ->when($department_id, function ($query) use ($department_id) {
                return $query->where('department_id', $department_id);
            })
            ->when($name, function ($query) use ($name) {
                return $query->where('realname', 'like', '%' . $name . '%');
            })
            ->where('is_del',0)
            ->where('realname','<>','超级管理员')
            ->paginate($page);

        return $list;
    }


}