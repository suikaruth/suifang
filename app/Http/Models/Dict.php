<?php

namespace App\Http\Models;

class Dict extends Base
{
    const TYPE_ZD = 1;
    const TYPE_TIME = 2;

    protected $table = 'dict';

    protected $primarykey = 'id';

    public $mp_dict_type = [
        1 => '诊断',
        2 => '计划时间类型'
    ];

    public static $typeMap = [
        self::TYPE_ZD    => '诊断',
        self::TYPE_TIME   => '计划时间类型',
    ];

    public function hospital()
    {
        return $this->belongsTo(Hospital::class, 'hospital_id', 'id')->where('is_del', 0);
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'depart_id', 'depart_id')->where('is_del', 0);
    }
}