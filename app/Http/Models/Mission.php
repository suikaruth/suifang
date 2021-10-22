<?php

namespace App\Http\Models;


class Mission extends Base
{
    protected $table = 'mission';

    protected $primarykey = 'id';

    public $mp_type =[
        1 => '宣教表单',
        2 => '用药指导',
        3 => '复诊提醒'
    ];
    public $mp_status =[
        1 => '未完成',
        2 => '完成',
        3 => '过期'
    ];

    public function hospital(){
        return $this->belongsTo(Hospital::class,'hospital_id','id')->where('is_del',0);
    }
}