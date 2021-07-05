<?php
/**
 * Created by PhpStorm.
 * User: 葛灬先生
 * Date: 2018/11/26
 * Time: 11:35
 */

namespace App\Http\Logic;


use App\Http\Models\FollowupQuestion;

class FollowupQuestionLogic extends BaseLogic
{
    public function __construct()
    {
        $this->model = new FollowupQuestion();
    }

    /**
     * 列表
     */
    public function getList($where=[],$orderBy=[],$field=['*'],$limit=20,$orWhere=[]){
        $where['is_del'] = 0;
        return $this->model->where($where)->orWhere($orWhere)->select($field)->orderBy(['sort' => 'desc'])->paginate($limit);
    }

    public function getInfoByFollowupID($followup_id){
        return $this->model->where(['followup_id' => $followup_id])->get();
    }
}