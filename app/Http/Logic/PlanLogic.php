<?php
/**
 * Created by PhpStorm.
 * User: 葛灬先生
 * Date: 2018/11/28
 * Time: 10:18
 */

namespace App\Http\Logic;


use App\Http\Models\Plan;

class PlanLogic extends BaseLogic
{
    public function __construct()
    {
        $this->model = new Plan();
    }

    /**
     * 列表
     */
    public function getList($where=[],$whereIn=[],$field=['*'],$limit=10,$orWhere=[],$str=''){
        $where['is_del'] = 0;
        if (!empty($whereIn)){
            return $this->model->when(!empty($str),function ($query) use ($str){
                return $query->whereRaw($str);
            })->where($where)->whereIn($whereIn[0],$whereIn[1])->orWhere($orWhere)->select($field)->simplepaginate($limit);
        }else{
            return $this->model->when(!empty($str),function ($query) use ($str){
                return $query->whereRaw($str);
            })->where($where)->orWhere($orWhere)->select($field)->simplepaginate($limit);
        }
    }

    public function getInfo($id)
    {
        return $this->model
            ->with(['plan_task'])
            ->where('is_del',0)
            ->where('id',$id)
            ->first();
    }

    /**
     * 统计
     */
    public function getCount($where=[],$whereIn=[],$str=''){
        $where['is_del'] = 0;
        if (!empty($whereIn)){
            return $this->model->when(!empty($str),function ($query) use ($str){
                return $query->whereRaw($str);
            })->where($where)->whereIn($whereIn[0],$whereIn[1])->count();
        }else{
            return $this->model->when(!empty($str),function ($query) use ($str){
                return $query->whereRaw($str);
            })->where($where)->count();
        }
    }

    /**
     * Notes:随访计划，医院、科室、随访组 关系集合
     * User: logic
     * DateTime: 2021/7/16 下午4:26
     */
    public function getHosDepGroup(){
        $where['is_del'] = 0;
        $field = ['hospital_id','department_id','followup_group_id'];
        $this->model->where($where)->select($field);
    }

}