<?php
/**
 * Created by PhpStorm.
 * User: 葛灬先生
 * Date: 2018/12/24
 * Time: 14:31
 */

namespace App\Http\Controllers\Followup;


use App\Http\Controllers\BackendController;
use App\Http\Logic\DepartmentLogic;
use App\Http\Logic\PatientPlanLogic;
use App\Http\Models\PatientPlan;
use Illuminate\Http\Request;

class ChartsController extends BackendController
{
    public function __construct()
    {
        parent::__construct();
        $this->patientPlanLogic = new PatientPlanLogic();
        $this->patientPlanModel = new PatientPlan();
        $this->departmentLogic = new DepartmentLogic();
    }

    public function chartsByDepartment(Request $request)
    {

        $list = $this->departmentLogic->getListByHospital($this->hospital_id,$this->department_id)->toArray();

        $where = [];

        $type = $request->input('type');
        if ($type)
            $where['type'] = $type;

        $start_time = $request->input('start_time');

        if ($start_time != '') {
            $where[] = ['start_time', '>=', strtotime(substr($start_time, 0, 10) . ' 00:00:00')];
            $where[] = ['start_time', '<=', strtotime(substr($start_time, -10) . ' 23:59:59')];
        }

        foreach ($list as $key => $val) {
            $statusWhere = [];
            $statusWhere['status'] = 5;
            $list[$key]['finish'] = $this->patientPlanLogic->getCountByPatient(array_column($val['patient'], 'patientid'), $statusWhere, $where);
            $statusWhere = [];
            $statusWhere[] = ['status', '<>', 5];
            $list[$key]['unfinish'] = $this->patientPlanLogic->getCountByPatient(array_column($val['patient'], 'patientid'), $statusWhere, $where);
            if ($list[$key]['finish'] && $list[$key]['unfinish']) {
                $list[$key]['finish_rate'] = round($list[$key]['finish'] / ($list[$key]['finish'] + $list[$key]['unfinish']), 2) * 100;
            } else {
                $list[$key]['finish_rate'] = 0;
            }
            $list[$key]['hospital_name'] = $val['hospital']['hospital_name'];
        }
        array_multisort(array_column($list, 'finish_rate'), SORT_DESC, $list);

        $this->assign('list', $list);
        $this->assign('get', $_GET);
        $this->assign('type_arr', $this->patientPlanModel->mp_type);
        return admin_view('charts.charts_by_department');
    }


    public function chartsByAdminId(Request $request)
    {

        $original_data = $this->patientPlanLogic->getListByfollowup($request, $this->hospital_id, $this->department_id);

        $followupFinishCount = $original_data->where('type',1)->where('status',5)->count();
        $followupUnfinishCount = $original_data->where('type',1)->where('status','<>', 5)->count();
        $missionFinishCount = $original_data->where('type',2)->where('status',5)->count();
        $missionUnfinishCount = $original_data->where('type',2)->where('status','<>', 5)->count();
        
        return admin_view('charts.charts_by_admin_id',
            compact('followupFinishCount','followupUnfinishCount',
                            'missionFinishCount','missionUnfinishCount')
        );
    }

}