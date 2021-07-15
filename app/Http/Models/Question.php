<?php
/**
 * Created by PhpStorm.
 * User: 葛灬先生
 * Date: 2018/11/23
 * Time: 11:56
 */

namespace App\Http\Models;


class Question extends Base
{
    protected $table = 'question';

    protected $primarykey = 'id';

    public $mp_type =[
        1 => '单选',
        2 => '多选',
        3 => '填空',
        4 => '主观题'
    ];

    public function hospital(){
        return $this->belongsTo(Hospital::class,'hospital_id','id')->where('is_del',0);
    }

    public function department(){
        return $this->belongsTo(Department::class,'department_id','depart_id')->where('is_del',0);
    }
}