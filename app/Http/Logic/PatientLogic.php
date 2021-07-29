<?php
/**
 * 科室
 * @author alan
 * Date: 18/11/22
 */

namespace App\Http\Logic;

use App\Http\Models\Patient;
use App\Http\Models\PatientPlan;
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
    public function getList($request, $admin_id, $hospital_id, $depart_id, $isPage, $simplepaginate = false)
    {
        $patient_ids = $request->input('patient_ids');
        $status = $request->input('status');
        $name = $request->input('name');
        $department_id = $request->input('department_id');
        $ruyuan_zhengduan = $request->input('ruyuan_zhengduan');
        $patient_group_id = $request->input('patient_group_id');
        $followup_group_id = $request->input('followup_group_id');

        $where = [];
        if ($admin_id != 1) {
            $where['p1.hospital_id'] = $hospital_id;
            if ($depart_id)
                $where['p1.department_id'] = $depart_id;
        } elseif ($request->input('hospital_id')) {
            $where['hospital_id'] = $request->input('hospital_id');
        }

        if ($name) {
            $where[] = ['p1.name', 'like', '%' . $name . '%'];
        }
        if ($status || ($status == 0 && $status != '')) {
            $where[] = ['p1.followup_status', '=', $status];
        }
        if ($department_id) {
            $where[] = ['p1.department_id', '=', $department_id];
        }
        $limit = 20;
        if (!$isPage) {
            $limit = 99999;
        }
        if ($simplepaginate) {

            return $this->model->from('zpd_patient as p1')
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
                ->where($where)
                ->orderBy('p1.created_at', 'desc')
                ->orderBy('p1.id', 'desc')
                ->groupBy('p1.patientid')
                ->where('p1.is_del', 0)
                ->simplepaginate($limit);
        } else {
            return $this->model->from('zpd_patient as p1')
                ->select('p1.*')
                ->leftJoin('zpd_diagnosis as p2', 'p1.patientid', '=', 'p2.patient_id')
                ->leftJoin('zpd_followup_group_patient as p4', 'p1.patientid', '=', 'p4.patient_id')
                ->when($patient_ids, function ($query) use ($patient_ids) {
                    $patient_ids = explode(',', $patient_ids);
                    return $query->whereIn('p1.id', $patient_ids);
                })
                ->when($ruyuan_zhengduan, function ($query) use ($ruyuan_zhengduan) {
                    return $query->where('p2.ruyuan_zhengduan', 'like', "%{$ruyuan_zhengduan}%");
                })
                ->when($followup_group_id, function ($query) use ($followup_group_id) {
                    return $query->where('p4.followup_group_id', $followup_group_id);
                })
                ->where($where)
                ->groupBy('p1.patientid')
                ->orderBy('p1.created_at', 'desc')
                ->orderBy('p1.id', 'desc')
                ->paginate($limit);

        }


    }


    /**
     * 列表
     */
    public function getMedicalList($request, $admin_id, $hospital_id = '', $department_id = '')
    {
        $hospital_id = ($admin_id != 1) ? $hospital_id : $request->input('hospital_id');
        $department_id = $department_id ?: $request->input('department_id');
        $followup_group_id = $request->input('followup_group_id');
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

        $list = $this->model->with(['followupgroup'])
            ->from('zpd_patient as p')
            ->leftJoin('zpd_patient_plan as pp', 'p.patientid', '=', 'pp.patient_id')
            ->leftJoin('zpd_followup_group_patient as fgr', 'p.patientid', '=', 'fgr.patient_id')
            ->leftJoin('zpd_patient_group_relation as pgr', 'p.patientid', '=', 'pgr.patient_id')
            ->when($hospital_id, function ($query) use ($hospital_id) {
                return $query->where('p.hospital_id', $hospital_id);
            })
            ->when($department_id, function ($query) use ($department_id) {
                return $query->where('p.department_id', $department_id);
            })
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
            ->where('p.is_del', 0)
            ->where('pp.is_del', 0)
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
        $list = $this->model->with(['followupgroup'])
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
            ->when($hospital_id, function ($query) use ($hospital_id) {
                return $query->where('p.hospital_id', $hospital_id);
            })
            ->when($department_id, function ($query) use ($department_id) {
                return $query->where('p.department_id', $department_id);
            })
            ->when($name, function ($query) use ($name) {
                return $query->where('p.name', 'like', '%' . $name . '%');
            })
            ->where('p.is_del', 0)
            ->where('pp.is_del', 0)
            ->select('p.*', 'pp.followup_mode')
            ->groupBy('p.patientid')
            ->orderBy('p.patientid')
            ->get();


        $total = $list->count();

        //mydify by Hex@20210729 for 随访方式维度按照人次统计
        $wx = $this->model
            ->from('zpd_patient as p')
            ->leftJoin('zpd_patient_plan as pp', 'pp.patient_id', '=', 'p.patientid')
            ->when($status, function ($query) use ($status) {
                return $query->where('pp.status', $status);
            })
            ->when($start_time, function ($query) use ($start_time) {
                return $query->whereDate('pp.start_time', '<=', $start_time)
                    ->whereDate('pp.end_time', '>=', $start_time);
            })
            ->when($hospital_id, function ($query) use ($hospital_id) {
                return $query->where('p.hospital_id', $hospital_id);
            })
            ->when($department_id, function ($query) use ($department_id) {
                return $query->where('p.department_id', $department_id);
            })
            ->when($name, function ($query) use ($name) {
                return $query->where('p.name', 'like', '%' . $name . '%');
            })
            ->where('p.is_del', 0)
            ->where('pp.is_del', 0)
            ->where('pp.followup_mode', PatientPlan::MODE_WX)
            ->select('p.*', 'pp.followup_mode')
            ->groupBy('p.patientid')
            ->get()
            ->count();

        $tel = $this->model->with(['followupgroup'])
            ->from('zpd_patient as p')
            ->leftJoin('zpd_patient_plan as pp', 'pp.patient_id', '=', 'p.patientid')
            ->when($status, function ($query) use ($status) {
                return $query->where('pp.status', $status);
            })
            ->when($start_time, function ($query) use ($start_time) {
                return $query->whereDate('pp.start_time', '<=', $start_time)
                    ->whereDate('pp.end_time', '>=', $start_time);
            })
            ->when($hospital_id, function ($query) use ($hospital_id) {
                return $query->where('p.hospital_id', $hospital_id);
            })
            ->when($department_id, function ($query) use ($department_id) {
                return $query->where('p.department_id', $department_id);
            })
            ->when($name, function ($query) use ($name) {
                return $query->where('p.name', 'like', '%' . $name . '%');
            })
            ->where('p.is_del', 0)
            ->where('pp.is_del', 0)
            ->where('pp.followup_mode', PatientPlan::MODE_TEL)
            ->select('p.*', 'pp.followup_mode')
            ->groupBy('p.patientid')
            ->get()
            ->count();


        $wx = ($mode == PatientPlan::MODE_TEL)?0:$wx;
        $tel = ($mode == PatientPlan::MODE_WX)?0:$tel;

        return [$total, $wx, $tel, $list->toArray()];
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