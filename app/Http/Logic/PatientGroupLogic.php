<?php
/**
 * 患者分组
 * @author alan
 * Date: 18/11/22
 */
namespace App\Http\Logic;

use App\Http\Models\PatientGroup;
use Illuminate\Support\Facades\DB;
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
        //$list = $this->model->pageData($where, $field, $orderBy, $limit, $groupBy);
     
        $list = DB::table('zpd_followup_group as a')
                ->select('c.id', 'a.name as followup_name', 'c.name as group_name')
                ->leftJoin('zpd_followup_group_department as b', 'a.id', '=', 'b.followup_group_id')
                ->leftJoin('zpd_patient_group as c', 'c.followup_group_id', '=', 'a.id');             
        if(!is_null($where))$list = $list->where($where);     
              $list =  $list->orderBy('id','desc')
                ->paginate($limit);
 
        
        /*foreach($list as &$item){
            $item['format_dict_type'] = $this->model->mp_dict_type[$item['dict_type']];
        }*/
        
        return $list;
    }

    public function getListByFollowupGroup($followup_group_id){
        return $this->model->where('followup_group_id',$followup_group_id)->where('is_del',0)->get();
    }

}