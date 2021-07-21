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
    public function getList($where=[],$whereIn=[],$orderBy=['created_at','desc'],$field=['*'],$limit=10,$orWhere=[]){
        $where['is_del'] = 0;
        if (!empty($whereIn)){
            return $this->model->where($where)->whereIn($whereIn[0],$whereIn[1])->orWhere($orWhere)->orderBy($orderBy[0],$orderBy[1])->select($field)->simplepaginate($limit);
        }else{
            return $this->model->where($where)->orWhere($orWhere)->orderBy($orderBy[0],$orderBy[1])->select($field)->simplepaginate($limit);
        }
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