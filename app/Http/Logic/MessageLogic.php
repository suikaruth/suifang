<?php

namespace App\Http\Logic;

use App\Http\Models\Message;
use Illuminate\Support\Facades\DB;

class MessageLogic extends BaseLogic
{

    public function __construct()
    {
        $this->model = new Message();
    }
    /**
     * 列表
     */
    public function getList($where=[],$field=['*'],$orderBy=['created_at'=>'desc'],$limit=20,$groupBy='')
    {
        $list = $this->model->pageData($where, $field, $orderBy, $limit, $groupBy);

        foreach($list as &$item)
        {
            $item['format_dict_type'] = $this->model->mp_dict_type[$item['dict_type']];
        }
        return $list;
    }

    public function getListArr($request,$hospital_id = [], $department_id = [],$limit=20)
    {

        $status = $request->input('status');

        $list = $this->model->with(['hospital','department','group'])
                ->where('type', 1)
                ->where('terminal_type', 2)
                ->where('is_del', 0)
                ->whereIn('hospital_id', $hospital_id)
                ->whereIn('department_id', $department_id)
                ->when(is_numeric($status), function ($query) use ($status) {
                    return $query->where('remind_flag', $status);
                })
                ->orderBy('id','desc')
                ->paginate($limit);

        return $list;
    }

}