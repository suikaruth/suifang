<?php
/**
 * 站内信
 * @author: alan
 * @Date: 17/5/2
 */

namespace App\Http\Models;

class Message extends Base
{
    use Traits\HospitalTrait;
    //状态
    const READED  = 1;
    const UNREAD  = 0;

    protected $table = 'message';

    protected $primarykey = 'id';

    public static $readMap = [
        self::READED   => '已读',
        self::UNREAD   => '未读',
    ];


    public function group()
    {
        return $this->belongsTo(FollowupGroup::class, 'followup_group_id', 'id')->where('is_del', 0);
    }
}