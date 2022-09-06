<?php
/**
 * 科室
 * @author alan
 * Date: 18/11/22
 */
namespace App\Http\Logic;

use App\Http\Models\Hospital;

class HospitalLogic extends BaseLogic
{

    public function __construct()
    {
        $this->model = new Hospital();
    }

}