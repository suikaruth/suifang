<?php
/**
 * 科室
 * @author alan
 * Date: 18/11/22
 */

namespace App\Http\Logic;

use App\Http\Models\FollowupGroup;
use App\Http\Models\Patient;
use App\Http\Models\PatientPlan;
use App\Http\Models\PatientGroupRelation;
use Illuminate\Support\Facades\DB;

class PatientLogic extends BaseLogic
{

    public function __construct()
    {
        $this->model = new Patient();
    }

    /**
     * 列表
     */
    public function getPatientList($request, $hospital_id, $department_id)
    {
        $name = $request->input('name');
        $ruyuan_zhengduan = $request->input('ruyuan_zhengduan');

        return  $this->model
            ->from('zpd_patient as p1')
            ->select('p1.*')
            ->leftJoin('zpd_diagnosis as p2', 'p1.patientid', '=', 'p2.patient_id')
            ->when($ruyuan_zhengduan, function ($query) use ($ruyuan_zhengduan) {
                return $query->where('p2.ruyuan_zhengduan', 'like', "%{$ruyuan_zhengduan}%");
            })
            ->when($name, function ($query) use ($name) {
                return $query->where('p1.name', 'like', '%' . $name . '%');
            })
            ->when($hospital_id, function ($query) use ($hospital_id) {
                return $query->whereIn('p1.hospital_id', $hospital_id);
            })
            ->when($department_id, function ($query) use ($department_id) {
                return $query->whereIn('p1.department_id', $department_id);
            })
            ->where('p1.is_del', 0)
            ->orderBy('p1.created_at', 'desc')
            ->orderBy('p1.id', 'desc')
            ->groupBy('p1.patientid')
            ->paginate(20);

    }



    /**
     * 列表
     */
    public function getList($request, $hospital_id, $department_id, $isPage, $simplepaginate = false)
    {
        $patient_ids = $request->input('patient_ids');
        $status = $request->input('status');
        $name = $request->input('name');
        $ruyuan_zhengduan = $request->input('ruyuan_zhengduan');
        $followup_group_id = $request->input('followup_group_id');

        $query =  $this->model->with(['followupgroup'])
            ->from('zpd_patient as p1')
            ->select('p1.*')
            ->leftJoin('zpd_diagnosis as p2', 'p1.patientid', '=', 'p2.patient_id')
            ->leftJoin('zpd_followup_group_patient as p4', 'p1.patientid', '=', 'p4.patient_id')
            ->when($patient_ids, function ($query) use ($patient_ids) {
                $patient_ids = explode(',', $patient_ids);
                return $query->whereIn('p1.patientid', $patient_ids);
            })
            ->when($ruyuan_zhengduan, function ($query) use ($ruyuan_zhengduan) {
                return $query->where('p2.ruyuan_zhengduan', 'like', "%{$ruyuan_zhengduan}%");
            })
            ->when($followup_group_id, function ($query) use ($followup_group_id) {
                return $query->where('p4.followup_group_id', $followup_group_id);
            })
            ->when($name, function ($query) use ($name) {
                return $query->where('p1.name', 'like', '%' . $name . '%');
            })
            ->when(is_numeric($status), function ($query) use ($status) {
                return $query->where('p1.followup_status', $status);
            })
            ->whereIn('p1.hospital_id', $hospital_id)
            ->when($department_id, function ($query) use ($department_id) {
                return $query->whereIn('p1.department_id', $department_id);
            })
            ->where('p1.is_del', 0)
            ->orderBy('p1.created_at', 'desc')
            ->orderBy('p1.id', 'desc')
            ->groupBy('p1.patientid');


        $query1 = clone $query;

        $limit = 20;
        if (!$isPage) {
            $limit = 99999;
        }

        if ($simplepaginate) {
            return $query->simplepaginate($limit);
        } else {
            return $query1->paginate($limit);
        }

    }


    /**
     * 列表
     */
    public function getMedicalListbak($request,$hospital_id = [], $department_id = [],$followup_group_id)
    {

        $patient_group_id = $request->input('patient_group_id');
        $name = $request->input('name');

        $status_original = $request->input('status');
        $time = false;
        switch ($status_original) {
            case 30: //待反馈已过期
                $status = [PatientPlan::STATUS_PENDING];
                $time = true;
                break;
            case 31: //已反馈未处理
                $status = [PatientPlan::STATUS_RECEIVED];
                break;
            case 32: //计划已结束
                $status = [
                    PatientPlan::STATUS_FINISH,
                    PatientPlan::STATUS_DIE,
                    PatientPlan::STATUS_IN,
                    PatientPlan::STATUS_CHANGE,
                    PatientPlan::STATUS_GROUP,
                ];
                break;
            default:
                $status = [];
                break;
        }

        $list = $this->model->with(['patientgroup'])
            ->from('zpd_patient as p')
            ->leftJoin('zpd_patient_plan as pp', 'p.patientid', '=', 'pp.patient_id')
            ->leftJoin('zpd_followup_group_patient as fgr', 'p.patientid', '=', 'fgr.patient_id')
            ->leftJoin('zpd_patient_group_relation as pgr', 'p.patientid', '=', 'pgr.patient_id')
            ->when($followup_group_id, function ($query) use ($followup_group_id) {
                return $query->where('fgr.followup_group_id', $followup_group_id);
            })
            ->when($patient_group_id, function ($query) use ($patient_group_id) {
                return $query->where('pgr.patient_group_id', $patient_group_id);
            })
            ->when($name, function ($query) use ($name) {
                return $query->where('p.name', 'like', '%' . $name . '%');
            })
            ->when($status, function ($query) use ($status) {
                return $query->whereIn('pp.status', $status);
            })
            ->when($time, function ($query) use ($request) {
                return $query->whereDate('pp.end_time', '<', now()->toDateString());
            })
            ->whereIn('p.hospital_id', $hospital_id)
            ->when($department_id, function ($query) use ($department_id) {
                return $query->whereIn('p.department_id', $department_id);
            })
            ->where('p.is_del', 0)
            ->where('pp.is_del', 0)
            ->select('p.*')
            ->groupBy('p.patientid')
            ->orderBy('p.patientid')
            ->get();

        return $list->toArray();

    }

    /**
     * 病案查看
     * 无计划的患者也需要展示 不能联表查询
     * 左侧展示所有患者 筛选条件单独处理
     */
    public function getMedicalList($request,$hospital_id = [], $department_id = [],$group_ids = [])
    {

        $followup_group_id = $request->input('followup_group_id')??$group_ids;
        $patient_group_id = $request->input('patient_group_id')??'';

        $status_original = $request->input('status') ?? '';
        $time = false;
        switch ($status_original) {
            case 30: //待反馈已过期
                $status = [PatientPlan::STATUS_PENDING];
                $time = true;
                break;
            case 31: //已反馈未处理
                $status = [PatientPlan::STATUS_RECEIVED];
                break;
            case 32: //计划已结束
                $status = [
                    PatientPlan::STATUS_FINISH,
                    PatientPlan::STATUS_DIE,
                    PatientPlan::STATUS_IN,
                    PatientPlan::STATUS_CHANGE,
                    PatientPlan::STATUS_GROUP,
                ];
                break;
            default:
                $status = [];
                break;
        }

        $name = $request->input('name')??'';

        $list = $this->model->with(['patientgroup'])
            ->from('zpd_patient as p')
            ->when($name, function ($query) use ($name) {
                return $query->where('p.name', 'like', '%' . $name . '%');
            })
            ->whereIn('p.hospital_id', $hospital_id)
            ->when($department_id, function ($query) use ($department_id) {
                return $query->whereIn('p.department_id', $department_id);
            })
            ->when($followup_group_id, function ($query) use ($followup_group_id) {
                $followup_group_id = is_array($followup_group_id) ? $followup_group_id : [$followup_group_id];
                return $query
                    ->leftJoin('zpd_followup_group_patient as fgp', 'p.patientid', '=', 'fgp.patient_id')
                    ->whereIn('fgp.followup_group_id', $followup_group_id)
                    ->where('fgp.is_del', 0);
            })
            ->when($patient_group_id, function ($query) use ($patient_group_id) {
                return $query
                    ->leftJoin('zpd_patient_group_relation as pgr', 'p.patientid', '=', 'pgr.patient_id')
                    ->where('pgr.patient_group_id', $patient_group_id)
                    ->where('pgr.is_del', 0);
            })
            ->when($status, function ($query) use ($status,$time) {
                return $query
                    ->leftJoin('zpd_patient_plan as pp', 'p.patientid', '=', 'pp.patient_id')
                    ->whereIn('pp.status', $status)
                    ->when($time, function ($query) use ($time) {
                        return $query->whereDate('pp.end_time', '<', now()->toDateString());
                    })
                    ->where('pp.is_del', 0);
            })
            ->where('p.is_del', 0)
            ->select('p.*')
            ->groupBy('p.patientid')
            ->orderBy('p.patientid')
            ->get();

        return $list->toArray();

    }


    /**
     * 今日病案查看
     */
    public function getTodayMedicalList($request, $hospital_id = '', $department_id = '')
    {
        $start_time = $request->input('start_time') ?: now()->toDateString();
        $mode = $request->input('mode');
        $status = $request->input('status');
        $name = $request->input('name');

        //获取符合条件的随访计划数据
        $list = $this->model->with(['patientgroup'])
            ->from('zpd_patient as p')
            ->leftJoin('zpd_patient_plan as pp', 'pp.patient_id', '=', 'p.patientid')
            ->when($status, function ($query) use ($status) {
                return $query->where('pp.status', $status);
            })
            ->when($mode, function ($query) use ($mode) {
                return $query->where('pp.followup_mode', $mode);
            })
            ->when($start_time, function ($query) use ($start_time) {
                return $query->whereDate('pp.start_time', '<=', $start_time)
                    ->whereDate('pp.end_time', '>=', $start_time);
            })
            ->when($name, function ($query) use ($name) {
                return $query->where('p.name', 'like', '%' . $name . '%');
            })
            ->whereIn('p.hospital_id', $hospital_id)
            ->when($department_id, function ($query) use ($department_id) {
                return $query->whereIn('p.department_id', $department_id);
            })
            ->where('p.is_del', 0)
            ->where('pp.is_del', 0)
            ->select('p.*', 'pp.followup_mode')
            ->groupBy('p.patientid')
            ->orderBy('p.patientid')
            ->get();


        $total = $list->count();

        //mydify by Hex@20210729 for 随访方式维度按照人次统计
        $query = $this->model
            ->from('zpd_patient as p')
            ->leftJoin('zpd_patient_plan as pp', 'pp.patient_id', '=', 'p.patientid')
            ->when($status, function ($query) use ($status) {
                return $query->where('pp.status', $status);
            })
            ->when($start_time, function ($query) use ($start_time) {
                return $query->whereDate('pp.start_time', '<=', $start_time)
                    ->whereDate('pp.end_time', '>=', $start_time);
            })
            ->when($name, function ($query) use ($name) {
                return $query->where('p.name', 'like', '%' . $name . '%');
            })
            ->whereIn('p.hospital_id', $hospital_id)
            ->when($department_id, function ($query) use ($department_id) {
                return $query->whereIn('p.department_id', $department_id);
            })
            ->where('p.is_del', 0)
            ->where('pp.is_del', 0);

        $query1 = clone $query;

        $wx = $query->where('pp.followup_mode', PatientPlan::MODE_WX)
            ->select('p.*', 'pp.followup_mode')
            ->groupBy('p.patientid')
            ->get()
            ->count();

        $tel = $query1->where('pp.followup_mode', PatientPlan::MODE_TEL)
            ->select('p.*', 'pp.followup_mode')
            ->groupBy('p.patientid')
            ->get()
            ->count();


        $wx = ($mode == PatientPlan::MODE_TEL)?0:$wx;
        $tel = ($mode == PatientPlan::MODE_WX)?0:$tel;

        return [$total, $wx, $tel, $list->toArray()];
    }


    /**
     * 不在随访计划下患者数据
     */
    public function getNoPlanPatient($patientId = [], $patient_group_id = [],$followup_group_id=[])
    {

        return $this->model->with(['patientgroup','department'])
            ->from('zpd_patient as p')
            ->when($patient_group_id, function ($query) use ($patient_group_id) {
                return $query
                    ->leftJoin('zpd_patient_group_relation as pgr', 'p.patientid', '=', 'pgr.patient_id')
                    ->whereIn('pgr.patient_group_id', $patient_group_id)
                    ->where('pgr.is_del', 0);
            })
            ->when($followup_group_id, function ($query) use ($followup_group_id) {
                return $query
                    ->leftJoin('zpd_followup_group_patient as fgp', 'p.patientid', '=', 'fgp.patient_id')
                    ->whereIn('fgp.followup_group_id', $followup_group_id)
                    ->where('fgp.is_del', 0);
            })
            ->when($patientId, function ($query) use ($patientId) {
                return $query->whereNotIn('p.patientid', $patientId);
            })
//            ->whereIn('p.hospital_id', $hospital_id)
//            ->when($department_id, function ($query) use ($department_id) {
//                return $query->whereIn('p.department_id', $department_id);
//            })
            ->where('p.is_die', 0)
            ->where('p.is_del', 0)

            ->select('p.*')
            ->groupBy('p.patientid')
            ->orderBy('p.patientid')
            ->get();

    }


    /**
     * djc 2021/07/15 详细信息 弹窗 病案记录 病程记录 手术信息等
     */
    public function getDetailList($patient_id = 0, $type = 'bingcheng')
    {
        $pwhere[] = ['patient_id', '=', $patient_id];
        $result = [];

        if ($type == 'bingcheng') {
            //病案记录
            $bingchengjilu = DB::table('zhuyuan_bingchengjilu')->where($pwhere)->orderBy('id', 'desc')->get();
            $result = json_decode(json_encode($bingchengjilu), true);
        }

        if ($type == 'shoushu') {
            //手术
            $shoushu = DB::table('zhuyuan_shoushu_basic_info')->where($pwhere)->orderBy('id', 'desc')->get();
            $result = json_decode(json_encode($shoushu), true);
        }

        if ($type == 'jiancha') {
            //检查
            $jiancha = DB::table('pacs_jiancha_info')->where($pwhere)->orderBy('id', 'desc')->get();
            $result = json_decode(json_encode($jiancha), true);
        }

        if ($type == 'jianyan') {
            //检验
            $jianya = DB::table('lis_jiancha_info')->where($pwhere)->orderBy('jiancha_time', 'desc')->get();
            $result = json_decode(json_encode($jianya), true);

            $jiancha_info_ids = [];
            foreach ($result as $key => $va) {
                $jiancha_info_ids[] = $va['id'];
            }

            if ($jiancha_info_ids) {
                $jianya_result = DB::table('lis_jiancha_result')->whereIn('jiancha_result_info_id', $jiancha_info_ids)->get();
                $jianya_result = json_decode(json_encode($jianya_result), true);

                foreach ($jianya_result as $key => $va) {
                    $jianya_arr[$va['jiancha_result_info_id']][] = $va;
                }

                foreach ($result as $key => $va) {
                    $result[$key]['result_info'] = $jianya_arr[$va['id']] ? $jianya_arr[$va['id']] : [];
                }
            }
        }

        if ($type == 'fangliao') {
            //放疗
            $flwhere[] = ['content', 'like', '%放疗%'];
            $fangliao = DB::table('yizhu_basic_info')->where(array_merge($pwhere, $flwhere))->orderBy('yizhu_id', 'desc')->get();
            $result = json_decode(json_encode($fangliao), true);
        }

        if ($type == 'hualiao') {
            //化疗
            $hlwhere[] = ['yongfa', '=', '化疗药品'];
            $hualiao = DB::table('yizhu_basic_info')->where(array_merge($pwhere, $hlwhere))->orderBy('yizhu_id', 'desc')->get();
            $result = json_decode(json_encode($hualiao), true);
        }

        return $result;
    }
}