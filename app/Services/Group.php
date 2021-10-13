<?php

namespace App\Services;

use App\Http\Models\FollowupGroup;
use Illuminate\Support\Facades\Session;

/**
 * 服务提供类.
 */
class Group
{

    /**
     * 当前是否有选择随访组.
     *
     * @return bool|int
     */
    public function chosedId()
    {
        return Session::get('current_group_id');
    }

    /**
     * 切换随访组.
     * @param int $groupId 随访组的Id
     */
    public function chose($groupId)
    {
        return Session::put('current_group_id', $groupId);
    }

    /**
     * 获取当前选择的Group.
     * @return FollowupGroup
     */
    public function getCurrentGroup()
    {
        return FollowupGroup::where('id', Session::get('current_group_id'))->first();
    }
}
