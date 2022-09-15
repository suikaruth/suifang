<?php

namespace App\Http\Models;

class FollowupGroupDepartment extends Base
{

    protected $table = 'followup_group_department';

    /**
     * 获取随访组明细数据
     * @return \Illuminate\Database\Eloquent\Relations\belongsTo
     */
    public function group(){
        return $this->belongsTo(FollowupGroup::class,'followup_group_id','id');
    }


}