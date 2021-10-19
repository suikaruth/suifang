<?php

namespace App\Http\Models;

class Role extends Base {

    protected $table = 'role';

    protected $primarykey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'module',
        'name',
        'description',
        'status',
        'rules',
        'is_del',
    ];


}