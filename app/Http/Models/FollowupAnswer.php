<?php
/**
 * Created by PhpStorm.
 * User: alan
 * Date: 2018/11/26
 * Time: 11:34
 */

namespace App\Http\Models;


class FollowupAnswer extends Base
{
    protected $table = 'followup_answer';

    protected $primarykey = 'id';

    public $timestamps = true;

    /**
     * 根据patient_plan_id 获取答案
     * @param $patient_plan_id
     * @return array
     */
    public function getAnswer($patient_plan_id,$followup_id){
        return  $this->where(['patient_plan_id'=>$patient_plan_id,'followup_id'=>$followup_id,'is_del'=>0])->get()->toArray();

    }
}