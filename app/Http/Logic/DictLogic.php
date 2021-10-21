<?php
/**
 * 字典
 * @author alan
 * Date: 18/11/22
 */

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
        if ($department_id)
            $where['depart_id'] = $department_id;
        if ($hospital_id) {
            $list = $this->model->where($where)->whereIn('hospital_id',  $hospital_id)->orderBy('sort', 'asc')->where('is_del', 0)->get();
        } else {
            $list = $this->model->where($where)->orderBy('sort', 'asc')->where('is_del', 0)->get();
        }
        foreach ($list as &$item) {
            $item['format_dict_type'] = $this->model->mp_dict_type[$item['dict_type']];
        }
        return $list;
    }

}