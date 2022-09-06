<?php

namespace App\Http\Models;

class Hospital extends Base
{
    protected $table = 'hospital';

    protected $primarykey = 'id';

    protected $fillable = [
        'hospital_name',
        'address',
        'is_del'
    ];
}