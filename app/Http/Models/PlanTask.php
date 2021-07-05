<?php
/**
 * Created by PhpStorm.
 * User: 葛灬先生
 * Date: 2018/11/28
 * Time: 10:08
 */
namespace App\Http\Models;

class PlanTask extends Base
{
    protected $table = 'plan_task';

    protected $primarykey = 'id';

    public $mp_type =[
        1 => '随访',
        2 => '宣教',
    ];

}