<?php
/**
 * 站内信
 * @author alan
 * Date: 18/11/22
 */
namespace App\Http\Logic;

use App\Http\Models\Message;

class MessageLogic extends BaseLogic
{

    public function __construct()
    {
        $this->model = new Message();
    }
    /**
     * 列表
     */
    public function getList($where=[],$field=['*'],$orderBy=['created_at'=>'desc'],$limit=20,$groupBy=''){
        $list = $this->model->pageData($where, $field, $orderBy, $limit, $groupBy);
        foreach($list as &$item){
            $item['format_dict_type'] = $this->model->mp_dict_type[$item['dict_type']];
        }
        return $list;
    }

}