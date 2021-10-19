<?php
/**
 * 后台管理员
 * @author alan
 * Date: 18/11/22
 */

namespace App\Http\Logic;

use App\Http\Models\Admin;
use App\Http\Models\Hospital;

class AdminLogic extends BaseLogic
{

    public function __construct()
    {
        $this->model = new Admin();
    }

    /**
     * 列表
     */
    public function getList($request)
    {
        $list = $this->model;
        return $list;
    }

}