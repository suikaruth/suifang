<?php
/**
 * 患者分组
 * @author alan
 * Date: 18/11/22
 */
namespace App\Http\Logic;

use App\Http\Models\PatientGroup;

class PatientGroupLogic extends BaseLogic
{

    public function __construct()
    {
        $this->model = new PatientGroup();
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

    public function getListByFollowupGroup($followup_group_id){
        return $this->model->where('followup_group_id',$followup_group_id)->where('is_del',0)->get();
    }

}