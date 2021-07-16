<?php
/**
 * Created by PhpStorm.
 * User: 葛灬先生
 * Date: 2018/11/29
 * Time: 14:44
 */

namespace App\Http\Models;


class PatientPlanLog extends Base
{
    use Traits\UserTrait;

    protected $table = 'patient_plan_log';

    protected $primarykey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'patient_plan_id',
        'val_before',
        'val_after',
        'updated_field',
        'updated_by',
    ];

}