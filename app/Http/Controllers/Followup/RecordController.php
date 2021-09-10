<?php

namespace App\Http\Controllers\Followup;

use App\Http\Controllers\BackendController;
use App\Http\Models\PatientPlan;
use App\Http\Models\FollowupGroup;
use App\Http\Logic\PatientPlanLogic;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;

use Illuminate\Http\Request;

class RecordController extends BackendController
{
    public function __construct()
    {
        parent::__construct();
        $this->patientPlan      = new PatientPlan();
        $this->followupGroup    = new FollowupGroup();
        $this->PatientPlanLogic = new PatientPlanLogic();

        $result = $this->followupGroup->with(['hospital','department'])->get()->toArray();
        $this->hosDepSfz = $this->setHosDepSfz($result);
    }

    /**
     * Notes:随访记录统计
     * User: logic
     * DateTime: 2021/7/15 上午11:12
     */
    public function statisticslist(PatientPlan $patientPlan,Request $request)
    {
        $depart = self::getUserDepartMentData($this->hosDepSfz);
        $where  = self::setWhereConditionToday($request, $depart['depart_ids']);
        //echo "<pre>";print_r($where);die();
        //DB::connection()->enableQueryLog();
        $list   = $this->PatientPlanLogic->getRecordStatisticslistForToday($where['where'], $where['departCondition'],$request);
        //echo "<pre>";print_r(DB::getQueryLog());die();
        $this->assign('statusMap',$patientPlan::$statusMap);
        $this->assign('list',$list);
        $this->assign('depart',$depart['depart_ids']);
        $this->assign('pageWhere',$where['pageWhere']);
        $this->assign('modeMap',$patientPlan::$modeMap);
        $this->assign('setHosDepSfz',$depart['hosDepSfz']);
        return admin_view('record.statisticslist');
    }

    /**
     * Notes:已发生的随访记录统计
     * User: logic
     * DateTime: 2021/7/15 上午11:14
     */
    public function alreadyStatistics(Request $request)
    {
        $depart = self::getUserDepartMentData($this->hosDepSfz);
        $start_time = $request->input('start_time');    // 时间
        $hospital_id = $_GET['hospital']??key($depart['hosDepSfz']);
        $where = self::setWhereCondition($request,'', $depart['depart_ids'],$hospital_id);
        $list = $this->PatientPlanLogic->getRecordStatisticsTotalList($where['where'],$where['departCondition']);
        $data = self::algorithmStatistics($list,$where);
        $total= self::algorithmCountTotal($data);
        $this->assign('data',$total);
        $this->assign('start_time',$start_time);
        $this->assign('setHosDepSfz',$depart['hosDepSfz']);
        $this->assign('hospital_id',$hospital_id);
        return admin_view('record.alreadyStatistics');
    }

    /**
     * Notes:未开始的随访统计
     * User: logic
     * DateTime: 2021/7/15 上午11:14
     */
    public function nostartStatistics(PatientPlan $patientPlan,Request $request)
    {
        $depart = self::getUserDepartMentData($this->hosDepSfz);
        $morenRangeDate = date("Y-m-d",time()) .' - ' . date("Y-m-d",time());
        $where = self::setWhereCondition($request,1,$depart['depart_ids']);
        $list = $this->PatientPlanLogic->getRecordStatisticslist($where['where'], true, $where['departCondition']);
        $this->assign('statusMap',$patientPlan::$statusMap);
        $this->assign('morenRangeDate',$morenRangeDate);
        $this->assign('list',$list);
        $this->assign('pageWhere',$where['pageWhere']);
        $this->assign('modeMap',$patientPlan::$modeMap);
        $this->assign('setHosDepSfz',$depart['hosDepSfz']);
        return admin_view('record.nostatisticslist');
    }


    /**
     * Notes:随访患者统计列表、随访次数统计列表
     * User: logic
     * DateTime: 2021/7/28 上午10:04
     * @param Request $request
     */
    public function totalPatientList(PatientPlan $patientPlan,Request $request)
    {
        $type = $request->input('type');    // 统计列表类型
        if($type) {
            $depart = self::getUserDepartMentData($this->hosDepSfz);
            $where= self::setWhereCondition($request,'', $depart['depart_ids']);
            $list = $this->PatientPlanLogic->getRecordStatisticslist($where['where'],false,$where['departCondition']);
            $data = []; // 初始化空集合
            $this->assign('statusMap',$patientPlan::$statusMap);
            $this->assign('modeMap',$patientPlan::$modeMap);
            switch ($type) {
                case 'patient' :
                    foreach($list as $k => $v){
                        $data[$v->patientid][] = $v;
                    }
                    $this->assign('list',$data);
                    return admin_view('record.totalPatientList');
                    break;
                case 'num' :
                    $this->assign('list',$list);
                    return admin_view('record.totalNumList');
                    break;
                default:
                    return false;
            }
        }
    }

    /**
     * Notes:医院、科室、随访组 数据关系重组
     * User: logic
     * DateTime: 2021/7/16 下午5:46
     * @param array $data
     */
    protected function setHosDepSfz($data = [])
    {
        $result = [];
        if($data) {
            $DATAONE = [];
            foreach($data as $k => $v) {
                $DATAONE[$k] = [
                    'id' => $v['id'],
                    'hospital_id' => $v['hospital_id'],
                    'department_id' => $v['department_id'],
                    'name' => $v['name'],
                    'hospital_name' => !empty($v['hospital']['hospital_name']) ? $v['hospital']['hospital_name'] : '',
                    'department_name' => !empty($v['department']['name']) ? $v['department']['name'] : '',
                ];
            }

            if($DATAONE) {
                $DATATWO = $hospital = $department = [];
                // 检出医院和科室
                foreach($DATAONE as $k => $v) {
                    if(empty($DATATWO[$v['hospital_id']][$v['department_id']][$v['id']])) {
                        $DATATWO[$v['hospital_id']][$v['department_id']][$v['id']] = [
                            'id' => $v['id'],
                            'name' => $v['name']
                        ];
                    }
                    $hospital[$v['hospital_id']] = $v['hospital_name'];
                    $department[$v['department_id']] = $v['department_name'];
                }

                if($DATATWO) {
                    $result = [];
                    foreach($DATATWO as $k => $v) {
                        $result[$k] = [
                            'name' => $hospital[$k],
                            'child' => self::setDepartment($v,$department)
                        ];
                    }
                }
            }
        }
        return $result;
    }

    /**
     * Notes:医院、科室 建立分层关系
     * User: logic
     * DateTime: 2021/7/16 下午6:52
     * @param $data
     * @param $department
     * @return array
     */
    protected function setDepartment($data,$department)
    {
        $arr = [];
        foreach($data as $k => $v) {
            $arr[$k] = [
                'name' => $department[$k],
                'child' => $v
            ];
        }
        return $arr;
    }

    /**
     * Notes:算法统计
     * User: logic
     * DateTime: 2021/7/21 下午4:41
     * @param $data
     */
    protected function algorithmStatistics($data,$where = [])
    {
        $hosdepart = [];
        $depart_ids= [];
        foreach($data as $k => $v) {
            $depart_ids[$v->depart_id] = $v->depart_id;
            // 初始化数据信息
            $hosdepart[$v->hospital_id.'_'.$v->depart_id] = [
                'hospital_name'     => $v->hospital_name,
                'department_name'   => $v->department_name,
                'hospital_id'       => $v->hospital_id,
                'department_id'     => $v->depart_id,
                'totalUser'         => 0,
                'totalNum'          => 0,
                'totalOksfNum'      => 0,
                'totalNosfNum'      => 0,
                'totalfysfNum'      => 0,
                'totalswsfNum'      => 0,
                // 'allCountTotalNum'  => $this->PatientPlanLogic->getCountTotalNum($v->depart_id),
                // 'allCountUsersNum'  => $this->PatientPlanLogic->allCountUsersNum($v->depart_id),
                'allCountTotalNum'  => 0,
                'allCountUsersNum'  => 0
            ];
        }
        $hosdepart['heji'] = [
            'hospital_name'     => '合计',
            'department_name'   => '',
            'hospital_id'       => '',
            'department_id'     => '',
            'totalUser'         => 0,
            'totalNum'          => 0,
            'totalOksfNum'      => 0,
            'totalNosfNum'      => 0,
            'totalfysfNum'      => 0,
            'totalswsfNum'      => 0,
            'allCountTotalNum'  => 0,
            'allCountUsersNum'  => 0,
        ];
        $hosdepart = self::getDepartTotal($hosdepart,$depart_ids,$where);

        if(!$data->isEmpty()) {
            $totalUserArr = [];
            foreach ($data as $k => $v) {
                if (!empty($v->hospital_id)) {
                    // 统计随访总人数
                    $totalUser = !empty($hosdepart[$v->hospital_id . '_' . $v->depart_id]['totalUser']) ? $hosdepart[$v->hospital_id . '_' . $v->depart_id]['totalUser'] : 1;
                    if (empty($totalUserArr[$v->hospital_id . '_' . $v->depart_id][$v->patient_id])) {
                        $totalUser = $hosdepart[$v->hospital_id . '_' . $v->depart_id]['totalUser'];
                        $totalUser++;
                        $totalUserArr[$v->hospital_id . '_' . $v->depart_id][$v->patient_id] = true;
                        $hosdepart['heji']['totalUser']++;
                    }
                    $hosdepart[$v->hospital_id . '_' . $v->depart_id]['totalUser'] = $totalUser;


                    if ($v->status) {
                        $field = '';
                        switch ($v->status) {
                            // 随访完成总次数
                            case 5:
                                $field = 'totalOksfNum';
                                break;
                            // 失访总次数
                            case 1:
                                $field = 'totalNosfNum';
                                break;
                            // 返院总人数
                            case 9:
                                $field = 'totalfysfNum';
                                break;
                            // 死亡总人数
                            case 7:
                                $field = 'totalswsfNum';
                                break;
                        }
                        if ($field) {
                            $hosdepart = self::algorithmTotal($hosdepart, $v->hospital_id, $v->depart_id, $v->patient_id, $field);
                        }
                    }
                    $hosdepart = self::algorithmTotal($hosdepart, $v->hospital_id, $v->depart_id, '', 'totalNum');
                }
            }

        }

        return $hosdepart;
    }

    /**
     * Notes: 统计总数计算
     * User: logic
     * DateTime: 2021/7/21 下午5:38
     * @param $hosdepart
     * @param $hospital_id
     * @param $depart_id
     * @param $field
     */
    protected function algorithmTotal(&$hosdepart,$hospital_id,$depart_id,$patient_id = '',$field)
    {
        $num = 1;
        static $uniquePatient = [];
        if($patient_id != ''){
            if(empty($uniquePatient[$hospital_id.'_'.$depart_id.'_'.$patient_id][$field])){
                if(!empty($hosdepart[$hospital_id.'_'.$depart_id][$field])) {
                    $num = $hosdepart[$hospital_id.'_'.$depart_id][$field];
                    $num++;
                    $hosdepart['heji'][$field] ++;
                }
                $hosdepart[$hospital_id.'_'.$depart_id][$field] = $num;
                $uniquePatient[$hospital_id.'_'.$depart_id.'_'.$patient_id][$field] = 1;
            }
        } else {
            if(!empty($hosdepart[$hospital_id.'_'.$depart_id][$field])) {
                $num = $hosdepart[$hospital_id.'_'.$depart_id][$field];
                $num++;
            }
            $hosdepart[$hospital_id.'_'.$depart_id][$field] = $num;
            $hosdepart['heji'][$field] ++;
        }

        return $hosdepart;
    }

    /**
     * Notes:各项指标统计计算
     * User: logic
     * DateTime: 2021/7/22 上午10:51
     * @param $data
     */
    protected function algorithmCountTotal($data=[])
    {
        if(!empty($data)) {
            foreach($data as $k => $v) {
                // 随访完成率
                $data[$k]['totalOksfNum_lv'] = number_format(($v['totalOksfNum'] / $v['totalNum']) * 100, 2);
                // 失访率
                $data[$k]['totalNosfNum_lv'] = number_format(($v['totalNosfNum'] / $v['totalNum']) * 100, 2);
                // 返院率
                $data[$k]['totalfysfNum_lv'] = number_format(($v['totalfysfNum'] / $v['totalUser']) * 100, 2);
                // 死亡率
                $data[$k]['totalswsfNum_lv'] = number_format(($v['totalswsfNum'] / $v['totalUser']) * 100, 2);
            }
        }
        return $data;
    }

    /**
     * Notes:组装条件where
     * User: logic
     * DateTime: 2021/7/22 下午3:28
     * @param $request
     * @return mixed
     */
    protected function setWhereConditionToday($request, $depart_ids = [])
    {
        $start_time         = $request->input('start_time')?: now()->toDateString().' - '.now()->toDateString();    // 时间
        $hospital           = $request->input('hospital');      // 医院id
        $department         = $request->input('department');    // 科室id
        $group_id           = $request->input('group_id');      // 随访组id
        $username           = $request->input('username');      // 患者姓名
        $status             = $request->input('status');        // 状态
        $followup_mode      = $request->input('followup_mode'); // 随访方式

        // 分页条件句集合
        $pageCondition = [];

        // 科室集合
        $departCondition = [];

        $where['a'] = [
            ["a.is_del", "=", "0"]
        ];
        $where['b'] = [];
        $where['c'] = [
            ["c.is_del", "=", "0"]
        ];

        // 组装筛选条件句集合
        if($start_time) {
            list($startTime,$endTime) = explode(' - ',$start_time);
            array_push($where['a'],["a.end_time", ">=", "".$startTime.""]);
            array_push($where['a'],["a.start_time", "<=",  "".$endTime.' 23:59:59'.""]);
            $pageCondition['start_time'] = $start_time;
        }

        if($status) {
            array_push($where['a'],["a.status", "=", $status]);
            $pageCondition['status'] = $status;
        }

        if($followup_mode) {
            array_push($where['a'],["a.followup_mode", "=", "".$followup_mode.""]);
            $pageCondition['followup_mode'] = $followup_mode;
        }

        if($username) {
            array_push($where['b'],["b.name", "like", "%".$username."%"]);
            array_push($where['b'],["b.is_del", "=", "0"]);
            $pageCondition['followup_mode'] = $followup_mode;
        }

        if($hospital) {
            array_push($where['c'],["c.hospital_id", "=", "".$hospital.""]);
            $pageCondition['hospital'] = $hospital;
        }

        if($department) {
            array_push($where['c'],["c.department_id", "=", "".$department.""]);
            $pageCondition['department'] = $department;
        } elseif ($depart_ids) {
            $departCondition = $depart_ids;
        }

        if($group_id) {
            array_push($where['c'],["c.id", "=", "".$group_id.""]);
            $pageCondition['group_id'] = $group_id;
        }

        return ['where' => $where, 'pageWhere' => $pageCondition, 'departCondition' => $departCondition];
    }


    /**
     * Notes:组装条件where
     * User: logic
     * DateTime: 2021/7/22 下午3:28
     * @param $request
     * @return mixed
     */
    protected function setWhereCondition($request,$dateType='',$depart_ids = [],$hospital_id = '')
    {
        $start_time         = $request->input('start_time');    // 时间
        $hospital           = $request->input('hospital');      // 医院id
        $department         = $request->input('department');    // 科室id
        $group_id           = $request->input('group_id');      // 随访组id
        $username           = $request->input('username');      // 患者姓名
        $status             = $request->input('status');        // 状态
        $followup_mode      = $request->input('followup_mode'); // 随访方式

        // 分页条件句集合
        $pageCondition = [];

        // 科室集合
        $departCondition = [];

        $where['a'] = [
            ["a.is_del", "=", "0"]
        ];
        $where['b'] = [];
        $where['c'] = [
            ["c.is_del", "=", "0"]
        ];
        // 组装筛选条件句集合
        if($start_time) {
            list($startTime,$endTime) = explode(' - ',$start_time);
            array_push($where['a'],["a.end_time", ">=", "".$startTime.""]);
            array_push($where['a'],["a.start_time", "<=",  "".$endTime.' 23:59:59'.""]);
            $pageCondition['start_time'] = $start_time;
        }

        if($dateType) {
            if(empty($start_time)) {
                $startTime = date("Y-m-d",time());
                array_push($where['a'],["a.start_time", ">=", "".$startTime.""]);
                $pageCondition['start_time'] = $start_time;
            }
        }

        if($status) {
            array_push($where['a'],["a.status", "=", $status]);
            $pageCondition['status'] = $status;
        }

        if($followup_mode) {
            array_push($where['a'],["a.followup_mode", "=", "".$followup_mode.""]);
            $pageCondition['followup_mode'] = $followup_mode;
        }

        if($username) {
            array_push($where['b'],["b.name", "like", "%".$username."%"]);
            array_push($where['b'],["b.is_del", "=", "0"]);
            $pageCondition['followup_mode'] = $followup_mode;
        }

        if($hospital) {
            array_push($where['c'],["c.hospital_id", "=", "".$hospital.""]);
            $pageCondition['hospital'] = $hospital;
        }

        if($hospital_id){
            array_push($where['c'],["c.hospital_id", "=", "".$hospital_id.""]);
            $pageCondition['hospital'] = $hospital_id;
        }

        if($department) {
            array_push($where['c'],["c.department_id", "=", "".$department.""]);
            $pageCondition['department'] = $department;
        } elseif ($depart_ids) {
            $departCondition = $depart_ids;
        }

        if($group_id) {
            array_push($where['c'],["c.id", "=", "".$group_id.""]);
            $pageCondition['group_id'] = $group_id;
        }

        return ['where' => $where, 'pageWhere' => $pageCondition, 'departCondition' => $departCondition];
    }

    /**
     * Notes: 科室随访次数、随访人数统计
     * User: logic
     * DateTime: 2021/7/23 下午2:03
     * @param $hosdepart
     * @param $depart_ids
     */
    protected function getDepartTotal($hosdepart = [],$depart_ids = [],$where = []) {
        if($hosdepart && $depart_ids) {
            $depart_ids = array_values($depart_ids);
            // 统计总人数
            $totalOne = $this->PatientPlanLogic->getDepartTotalNum($depart_ids,1,$where);
            // 统计总次数
            $totalTwo = $this->PatientPlanLogic->getDepartTotalNum($depart_ids,2,$where);
            $totalOnes= [];
            $totalTwos= [];
            if($totalOne) {
                foreach($totalOne as $k=>$v) {
                    $totalOnes[$v->department_id][] = $v->patient_id;
                }
            }

            if($totalTwo) {
                foreach($totalTwo as $k=>$v) {
                    $totalTwos[$v->department_id][] = $v->id;
                }
            }

            foreach($hosdepart as $k => $v) {
                if(isset($totalOnes[$v['department_id']])) {
                    $hosdepart[$k]['allCountUsersNum'] = count($totalOnes[$v['department_id']]);
                    $hosdepart['heji']['allCountUsersNum'] += count($totalOnes[$v['department_id']]);
                }
                if(isset($totalTwos[$v['department_id']])) {
                    $hosdepart[$k]['allCountTotalNum'] = count($totalTwos[$v['department_id']]);
                    $hosdepart['heji']['allCountTotalNum'] += count($totalTwos[$v['department_id']]);
                }
            }
        }
        return $hosdepart;
    }

    /**
     * Notes:获取登录者的科室信息
     * User: logic
     * DateTime: 2021/7/28 下午3:05
     * @param $hosDepSfz
     */
    protected function getUserDepartMentData($hosDepSfz = [])
    {
        $data = $this->PatientPlanLogic->getUserDepartment($this->admin_user->role_id,$this->admin_user->user_number);
        $department_ids = [];
        $depart_ids     = [];
        $newHosDepSfz   = [];

        //$department_ids['2030101'] = '2030101';
        if($this->admin_user->role_id != 1) {
            if($data) {
                foreach($data as $k => $v) {
                    $department_ids[$v->department_id]  = $v->department_id;
                    $depart_ids[]                       = $v->department_id;
                }
            }

            $newHosDepSfz[$this->admin_user->hospital_id] = $hosDepSfz[$this->admin_user->hospital_id];
            $hosDepSfz = $newHosDepSfz;

            foreach($hosDepSfz as $k => $v) {
                if(isset($hosDepSfz[$this->admin_user->hospital_id])) {
                    foreach($v['child'] as $key => $val) {
                        if(!isset($department_ids[$key])) {
                            unset($hosDepSfz[$k]['child'][$key]);
                        }
                    }
                }
            }
        }

        return ['hosDepSfz' => $hosDepSfz, 'depart_ids' => $depart_ids, 'hospital_ids' => $this->admin_user->hospital_id];
    }
}
