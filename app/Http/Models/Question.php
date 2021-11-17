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
    use Traits\HospitalTrait;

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

}