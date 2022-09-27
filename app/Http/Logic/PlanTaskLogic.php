<?php
/**
 * Created by PhpStorm.
 * User: 葛灬先生
 * Date: 2018/11/28
 * Time: 15:29
 */

namespace App\Http\Logic;


use App\Http\Models\PlanTask;

class PlanTaskLogic extends BaseLogic
{
    public function __construct()
    {
        $this->model = new PlanTask();
    }

    /**
     * 列表
     */
    public function getAllList($where=[],$orWhere=[]){
        $where['is_del'] = 0;
        return $this->model->with(['followup'])->where($where)->orWhere($orWhere)->get();
    }

}