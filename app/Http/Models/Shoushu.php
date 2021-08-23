<?php
/**
 * 手术基础数据
 * @author: alan
 * @Date: 17/5/2
 */

namespace App\Http\Models;

use Illuminate\Support\Facades\Redis;

class Shoushu extends Base
{
    protected $table = 'zhuyuan_shoushu_basic_info';

    protected $primarykey = 'id';

    public function __construct()
    {
        $this->setTable($this->getTable());
    }
}