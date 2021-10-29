<?php

namespace App\Http\Logic;

use App\Http\Models\Question;
use Illuminate\Support\Facades\DB;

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



    /**
     * 题库列表
     */
    public function getLists($request,$page = 20)
    {

        $question = $request->input('question');
        $type = $request->input('type');

        return $this->model
            ->when($question, function ($query) use ($question) {
                return $query->where('question', 'like', '%' . $question . '%');
            })
            ->when($type, function ($query) use ($type) {
                return $query->where('type', $type);
            })
            ->where('is_del', 0)
            ->latest()
            ->paginate($page);

    }


}