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
    public function getList($request, $admin_id, $hospital_id, $department_id, $isPage, $simplepaginate = false)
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
            if ($department_id)
                $where['p1.department_id'] = $department_id;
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
                ->leftJoin('zpd_patient_group_relation as p3', 'p1.patientid', '=', 'p3.patient_id')
                ->leftJoin('zpd_followup_group_patient as p4', 'p1.patientid', '=', 'p4.patient_id')
                ->when($patient_ids, function ($query) use ($patient_ids) {
                    $patient_ids = explode(',', $patient_ids);
                    return $query->whereIn('p1.patientid', $patient_ids);
                })
                ->when($ruyuan_zhengduan, function ($query) use ($ruyuan_zhengduan) {
                    return $query->where(['p2.ruyuan_zhengduan' => $ruyuan_zhengduan]);
                })
                ->when($patient_group_id, function ($query) use ($patient_group_id) {
                    return $query->where(['p3.patient_group_id' => $patient_group_id]);
                })
                ->when($followup_group_id, function ($query) use ($followup_group_id) {
                    return $query->where('p4.followup_group_id', $followup_group_id);
                })
                ->where($where)
                ->orderBy('p1.created_at', 'desc')
                ->orderBy('p1.id', 'desc')
                ->groupBy('p3.patient_id')
                ->groupBy('p4.patient_id')
                ->where('p1.is_del', 0)
                ->simplepaginate($limit);
        } else {
            return $this->model->from('zpd_patient as p1')
                ->select('p1.*')
                ->leftJoin('zpd_diagnosis as p2', 'p1.id', '=', 'p2.patient_id')
                ->leftJoin('zpd_patient_group_relation as p3', 'p1.patientid', '=', 'p3.patient_id')
                ->leftJoin('zpd_followup_group_patient as p4', 'p1.patientid', '=', 'p4.patient_id')
                ->when($patient_ids, function ($query) use ($patient_ids) {
                    $patient_ids = explode(',', $patient_ids);
                    return $query->whereIn('p1.id', $patient_ids);
                })
                ->when($ruyuan_zhengduan, function ($query) use ($ruyuan_zhengduan) {
                    return $query->where(['p2.ruyuan_zhengduan' => $ruyuan_zhengduan]);
                })
                ->when($patient_group_id, function ($query) use ($patient_group_id) {
                    return $query->where(['p3.patient_group_id' => $patient_group_id]);
                })
                ->when($followup_group_id, function ($query) use ($followup_group_id) {
                    return $query->where('p4.followup_group_id', $followup_group_id);
                })
                ->where($where)
                ->groupBy('p3.patient_id')
                ->groupBy('p4.patient_id')
                ->orderBy('p1.created_at', 'desc')
                ->orderBy('p1.id', 'desc')
                ->paginate($limit);

        }


    }



    /**
     * 列表
     */
    public function getMedicalList($request, $admin_id, $hospital_id, $department_id, $isPage, $simplepaginate = false)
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
            if ($department_id)
                $where['p1.department_id'] = $department_id;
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
                ->leftJoin('zpd_patient_group_relation as p3', 'p1.patientid', '=', 'p3.patient_id')
                ->leftJoin('zpd_followup_group_patient as p4', 'p1.patientid', '=', 'p4.patient_id')
                ->when($patient_ids, function ($query) use ($patient_ids) {
                    $patient_ids = explode(',', $patient_ids);
                    return $query->whereIn('p1.patientid', $patient_ids);
                })
                ->when($ruyuan_zhengduan, function ($query) use ($ruyuan_zhengduan) {
                    return $query->where(['p2.ruyuan_zhengduan' => $ruyuan_zhengduan]);
                })
                ->when($patient_group_id, function ($query) use ($patient_group_id) {
                    return $query->where(['p3.patient_group_id' => $patient_group_id]);
                })
                ->when($followup_group_id, function ($query) use ($followup_group_id) {
                    return $query->where('p4.followup_group_id', $followup_group_id);
                })
                ->where($where)
                ->orderBy('p1.created_at', 'desc')
                ->orderBy('p1.id', 'desc')
                ->groupBy('p3.patient_id')
                ->groupBy('p4.patient_id')
                ->where('p1.is_del', 0)
                ->simplepaginate($limit);
        } else {
            return $this->model->from('zpd_patient as p1')
                ->select('p1.*')
                ->leftJoin('zpd_diagnosis as p2', 'p1.id', '=', 'p2.patient_id')
                ->leftJoin('zpd_patient_group_relation as p3', 'p1.patientid', '=', 'p3.patient_id')
                ->leftJoin('zpd_followup_group_patient as p4', 'p1.patientid', '=', 'p4.patient_id')
                ->when($patient_ids, function ($query) use ($patient_ids) {
                    $patient_ids = explode(',', $patient_ids);
                    return $query->whereIn('p1.id', $patient_ids);
                })
                ->when($ruyuan_zhengduan, function ($query) use ($ruyuan_zhengduan) {
                    return $query->where(['p2.ruyuan_zhengduan' => $ruyuan_zhengduan]);
                })
                ->when($patient_group_id, function ($query) use ($patient_group_id) {
                    return $query->where(['p3.patient_group_id' => $patient_group_id]);
                })
                ->when($followup_group_id, function ($query) use ($followup_group_id) {
                    return $query->where('p4.followup_group_id', $followup_group_id);
                })
                ->where($where)
                ->groupBy('p3.patient_id')
                ->groupBy('p4.patient_id')
                ->orderBy('p1.created_at', 'desc')
                ->orderBy('p1.id', 'desc')
                ->paginate($limit);

        }
    }

    /**
     * 今日病案查看
     */
    public function getTodayMedicalList($request)
    {
        $start_time = $request->input('start_time')?:now()->toDateString();
        $mode = $request->input('mode');
        $status = $request->input('status');
        $name = $request->input('name');

        //获取符合条件的随访计划数据
        $patient_plans = PatientPlan::query()
            ->when($status, function ($query) use ($status) {
                return $query->where('status', $status);
            })
            ->when($mode, function ($query) use ($mode) {
                return $query->where('followup_mode', $mode);
            })
            ->when($start_time, function ($query) use ($start_time) {
                return $query->where('start_time', '<=', $start_time)->where('end_time', '>=', $start_time);
            })
            ->where('is_del', 0)
            ->groupBy('patient_id')
            ->orderBy('patient_id')
            ->get();

        $total = $patient_plans->count();
        $wx = $patient_plans->where('followup_mode', PatientPlan::MODE_WX)->count();

        $list = [];

        $patient_ids = $patient_plans->pluck('patient_id')->toArray();

        if($patient_ids){
            $list = $this->model->with(['followupgroup'])
                ->when($name, function ($query) use ($name) {
                    return $query->where('name', 'like', '%' .$name.'%' );
                })
                ->whereIn('patientid', $patient_ids)
                ->orderBy('id', 'desc')
                ->get()->toArray();
        }

        return [$total,$wx,$list];
    }

    /**
     * djc 2021/07/15 详细信息 弹窗 病案记录 病程记录 手术信息等
     */
    public function getDetailList($patient_id = 0)
    {
        $pwhere[] = ['patient_id', '=', $patient_id];

        //病案记录
        $bcwhere[] = ['bingcheng_leibie', 'like', '%病程记录%'];

        $bingchengjilu = DB::table('zhuyuan_bingchengjilu')->where(array_merge($pwhere,$bcwhere))->orderBy('id','desc')->get();
        $bingchengjilu = json_decode(json_encode($bingchengjilu),true);


        $shoushu = DB::table('zhuyuan_shoushu_basic_info')->where($pwhere)->orderBy('id','desc')->get();
        $shoushu = json_decode(json_encode($shoushu),true);

        //检查
        $jiancha = DB::table('pacs_jiancha_info')->where($pwhere)->orderBy('id','desc')->get();
        $jiancha = json_decode(json_encode($jiancha),true);

        //检验
        $jianya = DB::table('lis_jiancha_info')->where($pwhere)->orderBy('jiancha_time','desc')->get();
        $jianya = json_decode(json_encode($jianya),true);

        $jiancha_info_ids = [];
        foreach ($jianya as $key => $va) {
            $jiancha_info_ids[] = $va['id'];
        }

        if ($jiancha_info_ids) {
            $jianya_result = DB::table('lis_jiancha_result')->whereIn('jiancha_result_info_id', $jiancha_info_ids)->get();
            $jianya_result = json_decode(json_encode($jianya_result), true);

            foreach ($jianya_result as $key => $va) {
                $jianya_arr[$va['jiancha_result_info_id']][] = $va;
            }

            foreach ($jianya as $key => $va) {
                $jianya[$key]['result_info'] = $jianya_arr[$va['id']] ? $jianya_arr[$va['id']] : [];
            }
        }

        //放疗
        $flwhere[] = ['yongfa', '=', '放疗药品'];
        $fangliao = DB::table('yizhu_basic_info')->where(array_merge($pwhere,$flwhere))->orderBy('yizhu_id','desc')->get();
        $fangliao = json_decode(json_encode($fangliao),true);

        //化疗
        $hlwhere[] = ['yongfa', '=', '化疗药品'];
        $hualiao = DB::table('yizhu_basic_info')->where(array_merge($pwhere,$hlwhere))->orderBy('yizhu_id','desc')->get();
        $hualiao = json_decode(json_encode($hualiao),true);

        $result = array(
            'bingchengjilu' => $bingchengjilu,
            'shoushu' => $shoushu,
            'jiancha' => $jiancha,
            'jianya' => $jianya,
            'fangliao' => $fangliao,
            'hualiao' => $hualiao
        );
        return $result;
    }
}