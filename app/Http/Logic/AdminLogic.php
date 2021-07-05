<?php
/**
 * 后台管理员
 * @author alan
 * Date: 18/11/22
 */
namespace App\Http\Logic;

use App\Http\Models\Admin;
use App\Http\Models\Hospital;

class AdminLogic extends BaseLogic
{

    public function __construct()
    {
        $this->model = new Admin();
    }
    /**
     * 列表
     */
    public function getList($where=[],$field=['*'],$orderBy=['created_at'=>'desc'],$limit=20,$groupBy=''){
        $list = $this->model->pageData($where, $field, $orderBy, $limit, $groupBy);
        foreach($list as &$item){
            $item['format_status'] = $this->model->mp_status[$item['status']];
        }
        return $list;
    }

}