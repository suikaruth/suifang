<?php
/**
 * Created by PhpStorm.
 * User: 葛灬先生
 * Date: 2018/11/30
 * Time: 14:23
 */

namespace App\Http\Logic;


use App\Http\Models\FollowupGroupAdmin;

class FollowupGroupAdminLogic extends BaseLogic
{
    public function __construct()
    {
        $this->model = new FollowupGroupAdmin();
    }

    public function getGroupByAdmin($admin_id){
        return $this->model->with(['followup_group'])->where('admin_id',$admin_id)->where('is_del',0)->get();
    }

}