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
        $question_ids = $request->input('question_ids');
        $disease_id = $request->input('disease_id');
        $question = $request->input('question');
        $type = $request->input('type');
        $hospital_id = $request->input('hospital_id');
        $department_id = $request->input('department_id');

        return $this->model->with(['department','hospital'])
            ->when($hospital_id, function ($query) use ($hospital_id) {
                return $query->where('hospital_id', $hospital_id);
            })
            ->when($department_id, function ($query) use ($department_id) {
                return $query->where('department_id', $department_id);
            })
            ->when($question, function ($query) use ($question) {
                return $query->where('question', 'like', '%' . $question . '%');
            })
            ->when($type, function ($query) use ($type) {
                return $query->where('type', $type);
            })
            ->when($disease_id, function ($query) use ($disease_id) {
                return $query->whereRaw("find_in_set($disease_id,disease_id)");
            })
            ->when($question_ids, function ($query) use ($question_ids) {
                return $query->whereNotIn('id', explode(',', $question_ids));
            })
            ->where('is_del', 0)
            ->latest()
            ->paginate($page);

    }


}