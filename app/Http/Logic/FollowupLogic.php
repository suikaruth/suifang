<?php
/**
 * Created by PhpStorm.
 * User: 葛灬先生
 * Date: 2018/11/26
 * Time: 9:57
 */

namespace App\Http\Logic;


use App\Http\Models\Followup;

class FollowupLogic extends BaseLogic
{
    public function __construct()
    {
        $this->model = new Followup();
    }

    /**
     * 列表
     */
    public function getList($request, $followup_group_id = '')
    {
        $name = $request->input('name');

        return $this->model
            ->when($name, function ($query) use ($name) {
                return $query->where('name', 'like', '%' . $name . '%');
            })
            ->when($followup_group_id, function ($query) use ($followup_group_id) {
                return $query->where('followup_group_id', $followup_group_id);
            })
            ->where('is_del', 0)
            ->latest()
            ->simplePaginate(10);
    }

    public function getInfo($id)
    {
        return $this->model
            ->with(['followup_question'])
            ->where('id',$id)
            ->first();
    }

    /**
     * 列表
     */
    public function getNoSelected($where=[], $whereIn=[]){
        $where['is_del'] = 0;
        return $this->model->where($where)
            ->when($whereIn,function ($query) use ($whereIn){
                return $query->whereIn($whereIn[0],$whereIn[1]);
            })->get();
    }
}