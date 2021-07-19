<?php
/**
 * 字典
 * @author: alan
 * @Date: 17/5/2
 */
namespace App\Http\Models;

class Dict extends Base {

    protected $table = 'dict';

    protected $primarykey = 'id';

    public $mp_dict_type = [
        1 => '诊断',
        2 => '计划时间类型'
    ];

    public function hospital(){
        return $this->belongsTo(Hospital::class,'hospital_id','id')->where('is_del',0);
    }

    public function department(){
        return $this->belongsTo(Department::class,'depart_id','depart_id')->where('is_del',0);
    }
}