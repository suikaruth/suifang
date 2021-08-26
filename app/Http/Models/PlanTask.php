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

    public $mp_is_canyu =[
        1 => '是',
        2 => '否',
    ];

    public function followup()
    {
        return $this->belongsTo(Followup::class, 'template_id', 'id')->where('is_del', 0);
    }

}