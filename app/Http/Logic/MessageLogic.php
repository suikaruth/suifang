<?php
/**
 * 站内信
 * @author alan
 * Date: 18/11/22
 */
namespace App\Http\Logic;

use App\Http\Models\Message;
use Illuminate\Support\Facades\DB;

class MessageLogic extends BaseLogic
{

    public function __construct()
    {
        $this->model = new Message();
    }
    /**
     * 列表
     */
    public function getList($where=[],$field=['*'],$orderBy=['created_at'=>'desc'],$limit=20,$groupBy='')
    {
        $list = $this->model->pageData($where, $field, $orderBy, $limit, $groupBy);

        foreach($list as &$item)
        {
            $item['format_dict_type'] = $this->model->mp_dict_type[$item['dict_type']];
        }
        return $list;
    }

    public function getListArr($where=[],$limit=20)
    {
        $list = DB::table('zpd_message as m')
                ->select('m.*', 'f.name as department_name', 'd.name as patient_group_name', 'b.name as followup_group_name', 'e.hospital_name')
                ->leftJoin('zpd_followup_group_patient as a', 'm.patient_id', '=', 'a.patient_id')
                ->leftJoin('zpd_followup_group as b', 'a.followup_group_id', '=', 'b.id')
                ->leftJoin('zpd_patient_group_relation as c', 'm.patient_id', '=', 'c.patient_id')
                ->leftJoin('zpd_patient_group as d', 'c.patient_group_id', '=', 'd.id')
                ->leftJoin('zpd_hospital as e', 'm.hospital_id', '=', 'e.id')
                ->leftJoin('zpd_department as f', 'f.id', '=', 'b.department_id')
                ->where($where)
                ->orderBy('id','desc')
                ->paginate($limit);
        return $list;
    }

}