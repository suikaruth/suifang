<?php

namespace App\Http\Logic;

use App\Http\Models\Dict;

class DictLogic extends BaseLogic
{

    public function __construct()
    {
        $this->model = new Dict();
    }

    /**
     * 列表
     */
    public function getList($request, $hospital_id = '', $department_id = '',$page = 20)
    {

        $dict_type = $request->input('dict_type');
        $name = $request->input('name');

        $list = $this->model
//            ->when($hospital_id, function ($query) use ($hospital_id) {
//                return $query ->whereIn('hospital_id',  $hospital_id);
//            })
//            ->when($department_id, function ($query) use ($department_id) {
//                return $query->whereIn('depart_id', $department_id);
//            })
            ->when($dict_type, function ($query) use ($dict_type) {
                return $query ->whereIn('dict_type',  $dict_type);
            })
            ->when($name, function ($query) use ($name) {
                return $query->where('dict_name', 'like', '%' . $name . '%');
            })
            ->where('is_del', 0)
            ->oldest('sort')
            ->paginate($page);

        return $list;

    }

    public function getListByType($type, $hospital_id = '', $department_id = '')
    {
        $where['dict_type'] = $type;

        $list = $this->model
            ->when($hospital_id, function ($query) use ($hospital_id) {
                $hospital_id = is_array($hospital_id) ? $hospital_id : [$hospital_id];
                return $query ->whereIn('hospital_id',  $hospital_id);
            })
            ->when($department_id, function ($query) use ($department_id) {
                $department_id = is_array($department_id) ? $department_id : [$department_id];
                return $query->whereIn('depart_id', $department_id);
            })
            ->where($where)
            ->where('is_del', 0)
            ->orderBy('sort', 'asc')
            ->get();

        foreach ($list as &$item) {
            $item['format_dict_type'] = $this->model->mp_dict_type[$item['dict_type']];
        }
        return $list;
    }

}