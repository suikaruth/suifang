<?php
namespace App\Http\Models\Traits;

use App\Http\Models\Admin;

trait UserTrait {

    /**
     * 获取操作人员信息
     */
    public function admin()
    {
        return $this->belongsTo(Admin::class,'updated_by','id');
    }

}