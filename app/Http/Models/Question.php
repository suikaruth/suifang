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
    //问题类型
    const TYPE_SELECT     = 1;
    const TYPE_CHECKBOX   = 2;
    const TYPE_FILL       = 3;
    const TYPE_TEXT       = 4;

    protected $table = 'question';

    protected $primarykey = 'id';

    public static $typeMap = [
        self::TYPE_SELECT    => '单选',
        self::TYPE_CHECKBOX  => '多选',
        self::TYPE_FILL      => '填空',
        self::TYPE_TEXT      => '主观题',
    ];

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