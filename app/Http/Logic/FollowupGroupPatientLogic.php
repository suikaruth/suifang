<?php
/**
 * Created by PhpStorm.
 * User: 葛灬先生
 * Date: 2018/11/30
 * Time: 14:59
 */

namespace App\Http\Logic;


use App\Http\Models\FollowupGroupPatient;

class FollowupGroupPatientLogic extends BaseLogic
{
    public function __construct()
    {
        $this->model = new FollowupGroupPatient();
    }

}