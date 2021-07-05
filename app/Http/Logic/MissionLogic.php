<?php
/**
 * Created by PhpStorm.
 * User: 葛灬先生
 * Date: 2018/11/21
 * Time: 17:42
 */

namespace App\Http\Logic;


use App\Http\Models\Mission;

class MissionLogic extends BaseLogic
{
    public function __construct()
    {
        $this->model = new Mission();
    }

    /**
     * 列表
     */
    public function getList($where=[],$whereIn=[],$orderBy=['created_at','desc'],$field=['*'],$limit=10,$orWhere=[]){
        $where['is_del'] = 0;
        if (!empty($whereIn)){
            return $this->model->where($where)->whereIn($whereIn[0],$whereIn[1])->orWhere($orWhere)->select($field)->orderBy($orderBy[0],$orderBy[1])->simplepaginate($limit);
        }else{
            return $this->model->where($where)->orWhere($orWhere)->select($field)->orderBy($orderBy[0],$orderBy[1])->simplepaginate($limit);
        }
    }
    /**
     * 统计
     */
    public function getCount($where=[],$whereIn=[]){
        $where['is_del'] = 0;
        if (!empty($whereIn)){
            return $this->model->where($where)->whereIn($whereIn[0],$whereIn[1])->count();
        }else{
            return $this->model->where($where)->count();
        }
    }

    /**
     * 列表
     */
    public function getNoSelected($where=[], $whereNotIn=[]){
        $where['is_del'] = 0;
        return $this->model->where($where)->whereNotIn($whereNotIn[0],$whereNotIn[1])->get();
    }


}