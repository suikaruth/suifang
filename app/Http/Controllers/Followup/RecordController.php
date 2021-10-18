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
    }

    /**
     * Notes:随访记录统计
     * User: logic
     * DateTime: 2021/7/15 上午11:12
     */
    public function statisticslist(PatientPlan $patientPlan,Request $request)
    {

        $list = $this->PatientPlanLogic->getRecordStatisticslistForToday($request,$this->hospital_id,$this->department_id);

        $list->appends($_GET);

        return admin_view('record.statisticslist',compact('list'));
    }

    /**
     * Notes:已发生的随访记录统计
     * User: logic
     * DateTime: 2021/7/15 上午11:14
     */
    public function alreadyStatistics(Request $request)
    {
        $this->getDeps();
        $list = $this->PatientPlanLogic->getAlreadyRecordStatistics($request,$this->hospital_id,$this->department_id);

        $data = self::algorithmStatistics($list,$request);
        $data= self::algorithmCountTotal($data);

        return admin_view('record.alreadyStatistics',compact('data'));
    }

    /**
     * Notes:未开始的随访统计
     * User: logic
     * DateTime: 2021/7/15 上午11:14
     */
    public function nostartStatistics(Request $request)
    {
        $this->getDeps();

        $list = $this->PatientPlanLogic->getNoStartRecordStatistics($request,$this->hospital_id,$this->department_id);

        $list->appends($_GET);

        return admin_view('record.nostatisticslist',compact('list'));
    }


    /**
     * Notes:随访患者统计列表、随访次数统计列表
     * User: logic
     * DateTime: 2021/7/28 上午10:04
     * @param Request $request
     */
    public function totalPatientList(PatientPlan $patientPlan,Request $request)
    {
        $type = $request->input('type');

        if($type) {
            $list = $this->PatientPlanLogic->getRecordStatisticslist($request,$this->hospital_id,$this->department_id);

            $data = [];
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
     * Notes:算法统计
     * User: logic
     * DateTime: 2021/7/21 下午4:41
     * @param $data
     */
    protected function algorithmStatistics($data,$request)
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
        $hosdepart = self::getDepartTotal($hosdepart,$depart_ids,$request);

        if(!$data->isEmpty()) {
            $totalUserArr = [];
            foreach ($data as $k => $v) {
                if (!empty($v->hospital_id)) {
                    // 统计随访总人数
                    $implode_k = $v->hospital_id . '_' . $v->depart_id;
                    $totalUser = !empty($hosdepart[$implode_k]['totalUser']) ? $hosdepart[$implode_k]['totalUser'] : 1;
                    if (empty($totalUserArr[$implode_k][$v->patient_id])) {
                        $totalUser = $hosdepart[$implode_k]['totalUser'];
                        $totalUser++;
                        $totalUserArr[$implode_k][$v->patient_id] = true;
                        $hosdepart['heji']['totalUser']++;
                    }
                    $hosdepart[$implode_k]['totalUser'] = $totalUser;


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
                $data[$k]['totalOksfNum_lv'] = $v['totalNum']?number_format(($v['totalOksfNum'] / $v['totalNum']) * 100, 2):0;
                // 失访率
                $data[$k]['totalNosfNum_lv'] = $v['totalNum']?number_format(($v['totalNosfNum'] / $v['totalNum']) * 100, 2):0;
                // 返院率
                $data[$k]['totalfysfNum_lv'] = $v['totalUser']?number_format(($v['totalfysfNum'] / $v['totalUser']) * 100, 2):0;
                // 死亡率
                $data[$k]['totalswsfNum_lv'] = $v['totalUser']?number_format(($v['totalswsfNum'] / $v['totalUser']) * 100, 2):0;
            }
        }
        return $data;
    }


    /**
     * Notes: 科室随访次数、随访人数统计
     * User: logic
     * DateTime: 2021/7/23 下午2:03
     * @param $hosdepart
     * @param $depart_ids
     */
    protected function getDepartTotal($hosdepart = [],$depart_ids = [],$request) {
        if($hosdepart && $depart_ids) {
            $depart_ids = array_values($depart_ids);
            // 统计总人数、统计总次数
            list($totalOne,$totalTwo) = $this->PatientPlanLogic->getDepartTotalNum($depart_ids,$request);

            $totalOnes= [];
            $totalTwos= [];
            if($totalOne) {
                foreach($totalOne as $k=>$v) {
                    $totalOnes[$v][] = $k;
                }
            }

            if($totalTwo) {
                foreach($totalTwo as $k=>$v) {
                    $totalTwos[$v][] = $k;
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

}
