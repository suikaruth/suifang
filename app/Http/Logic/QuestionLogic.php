<?php
/**
 * Created by PhpStorm.
 * User: 葛灬先生
 * Date: 2018/11/23
 * Time: 13:50
 */

namespace App\Http\Logic;


use App\Http\Models\Question;

class QuestionLogic extends BaseLogic
{
    public function __construct()
    {
        $this->model = new Question();
    }

    /**
     * 列表
     */
    public function getList($str,$where=[],$whereNotIn=[],$whereIn=[],$field=['*'],$limit=20,$orWhere=[]){
        $where['is_del'] = 0;
        if (!empty($whereNotIn) && !empty($whereIn)){
            return $this->model->when($str,function ($query) use ($str){
                return $query->whereRaw($str);
            })->where($where)->whereIn($whereIn[0],$whereIn[1])->whereNotIn($whereNotIn[0],$whereNotIn[1])->orWhere($orWhere)->select($field)->paginate($limit);
        }elseif (!empty($whereNotIn)){
            return $this->model->when($str,function ($query) use ($str){
                return $query->whereRaw($str);
            })->where($where)->whereNotIn($whereNotIn[0],$whereNotIn[1])->orWhere($orWhere)->select($field)->paginate($limit);
        }elseif (!empty($whereIn)){
            return $this->model->when($str,function ($query) use ($str){
                return $query->whereRaw($str);
            })->where($where)->whereIn($whereIn[0],$whereIn[1])->orWhere($orWhere)->select($field)->paginate($limit);
        }else{
            return $this->model->when($str,function ($query) use ($str){
                return $query->whereRaw($str);
            })->where($where)->orWhere($orWhere)->select($field)->paginate($limit);
        }

    }


}