<?php
/**
 * 体征记录表
 * @author: alan
 * @Date: 17/5/2
 */
namespace App\Http\Models;

class Bodysign extends Base {

    protected $table = 'bodysign';

    protected $primarykey = 'id';

    /**
     * 根据患者id,录入体征时间获取体征数据
     * @param $patient_id
     * @param $tizheng_time
     * @return array
     */
    public function getBodySign($patient_id,$tizheng_time){
        if (!$patient_id) return false;
        return $this->whereRaw("patient_id=".$patient_id." and FROM_UNIXTIME(created_at,'%Y-%m-%d')='{$tizheng_time}'")
            ->where('is_del',0)
            ->get()
            ->toArray();
    }

}