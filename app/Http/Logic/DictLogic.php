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
    public function getList($where = [], $field = ['*'], $orderBy = ['sort' => 'asc', 'created_at' => 'desc'], $limit = 20, $groupBy = '')
    {
        $list = $this->model->pageData($where, $field, $orderBy, $limit, $groupBy);
        foreach ($list as &$item) {
            $item['format_dict_type'] = $this->model->mp_dict_type[$item['dict_type']];
        }
        return $list;
    }

    public function getListByType($hospital_id, $type, $department_id = '')
    {
        $where['dict_type'] = $type;

        $list = $this->model
            ->when($hospital_id, function ($query) use ($hospital_id) {
                return $query ->whereIn('hospital_id',  $hospital_id);
            })
            ->when($department_id, function ($query) use ($department_id) {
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