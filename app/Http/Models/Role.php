<?php

namespace App\Http\Models;

class Role extends Base
{
    const TYPE_GROUP = 1;
    const TYPE_HOSPITAL = 2;

    protected $table = 'role';

    protected $primarykey = 'id';

    public $timestamps = true;

    public static $type = [
        self::TYPE_GROUP => '随访组权限',
        self::TYPE_HOSPITAL => '医院权限'
    ];

    protected $fillable = [
        'module',
        'name',
        'description',
        'status',
        'type',
        'rules',
        'is_del',
    ];


}