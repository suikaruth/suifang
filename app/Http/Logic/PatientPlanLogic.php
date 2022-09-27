<?php
/**
 * Created by PhpStorm.
 * User: 葛灬先生
 * Date: 2018/11/30
 * Time: 10:39
 */

namespace App\Http\Logic;


use App\Http\Models\Base;
use App\Http\Models\PatientPlan;
use Illuminate\Support\Facades\DB;

class PatientPlanLogic extends Base
{
    protected $model;

    public function __construct()
    {
        parent::__construct();
        $this->model = new PatientPlan();
    }

    /**
     * 列表
     */
    public function getList($where = [], $groupBy = '', $field = ['*'], $limit = 15, $orWhere = [])
    {
        $where['zpd_patient_plan.is_del'] = 0;
        $where['zpd_patient.is_del'] = 0;
        return $this->model
            ->join('zpd_patient', 'zpd_patient_plan.patient_id', '=', 'zpd_patient.patientid')
            ->with(['patient.diagnosis','patient.patientgroup','patient.hospital','patient.department'])
            ->where($where)
            ->orWhere($orWhere)
            ->groupBy($groupBy)
            ->select($field)
            ->paginate($limit);
    }

    /**
     * 列表
     */
    public function getListByPlanId($id)
    {
        return $this->model->with(['patient.department'])
            ->from('zpd_patient_plan as pp')
            ->join('zpd_patient as p', 'pp.patient_id', '=', 'p.patientid')
            ->where('pp.plan_id', $id)
            ->where( 'pp.is_del', 0)
            ->where('p.is_die', 0)
            ->where('p.is_del', 0)
            ->groupBy('pp.patient_id')
            ->orderBy('pp.start_time', 'asc')
            ->get();

    }

    public function getCountByPatient($patient_ids, $where = [])
    {
        return $this->model
            ->whereIn('patient_id', $patient_ids)
            ->where($where)
            ->where('is_del', 0)
            ->get();
    }

    public function getCountByAdminId($where = [])
    {
        return $this->model->where($where)->where('is_del', 0)->count();
    }


    /**
     * 当前随访组下的患者随访数据
     */
    public function getListByfollowup($request, $hospital_id = '', $department_id = '')
    {
        $start_time = $request->input('start_time');

        return $this->model
            ->from('zpd_patient_plan as pp')
            ->leftJoin('zpd_patient as p', 'pp.patient_id', '=', 'p.patientid')
            ->when($start_time, function ($query) use ($start_time) {
                list($startTime, $endTime) = explode(' - ', $start_time);

                $query->whereDate('pp.start_time', '>=', $startTime)
                    ->whereDate('pp.start_time', '<=', $endTime);
            })
            ->whereIn('p.hospital_id', $hospital_id)
            ->whereIn('p.department_id', $department_id)
            ->where('p.is_del', 0)
            ->where('pp.is_del', 0)
            ->select('pp.*')
            ->get();

    }



    /**
     * 获取患者随访计划数据
     * @param $patient_id
     * @return PatientPlan[]|\Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection
     */
    public function getListsByPatientId($patient_id,$group_ids = [])
    {

        $list = $this->model->with(['followup','group', 'plan.group', 'planlogs' => function ($query) {
            $query->where('updated_field', 'followup_mode');
        }])
            ->where(['patient_id' => $patient_id, 'type' => 1, 'is_del' => 0])
            ->when($group_ids, function ($query) use ($group_ids) {
                $query->whereIn('followup_group_id', $group_ids);
            })
            ->orderBy('start_time')
            ->get();

        return $list;
    }

    /**
     * Notes:随访记录统计列表
     * User: logic
     * DateTime: 2021/7/19 下午3:58
     * @param $where
     * @return mixed
     */
    public function getRecordStatisticslistForToday($request, $hospital_id = [], $department_id = [])
    {

        $start_time = $request->input('start_time') ?: now()->toDateString() . ' - ' . now()->toDateString();    // 时间
        $username = $request->input('username');      // 患者姓名
        $status = $request->input('status');        // 状态
        $followup_mode = $request->input('followup_mode'); // 随访方式

        $list = DB::table('zpd_patient_plan as a')
            ->leftJoin('zpd_patient as b', 'b.patientid', '=', 'a.patient_id')
            ->leftJoin('zpd_followup as g', 'g.id', '=', 'a.template_id')
            ->leftJoin('zpd_followup_group as c', 'c.id', '=', 'g.followup_group_id')
            ->leftJoin('zpd_hospital as d', 'd.zpd_hospital_id', '=', 'b.hospital_id')
            ->leftJoin('zpd_department as e', 'e.depart_id', '=', 'b.department_id')
            ->leftJoin('zpd_plan as f', 'f.id', '=', 'a.plan_id')
            ->when($status, function ($query) use ($status) {
                $query->where('a.status', $status);
            })
            ->when($followup_mode, function ($query) use ($followup_mode) {
                $query->where('a.followup_mode', $followup_mode);
            })
            ->when($username, function ($query) use ($username) {
                $query->where('b.name', 'like', '%' . $username . '%');
            })
            //modify by Hex@20210826 for 已完成状态 过滤结果记录时间字段在时间区间内的数据
            ->when($start_time, function ($query) use ($start_time) {
                list($startTime, $endTime) = explode(' - ', $start_time);

                $query->whereDate('a.end_time', '>=', $startTime)
                    ->whereDate('a.start_time', '<=', $endTime . ' 23:59:59');

                $query->whereRaw("IF(a.status = 5,date(a.resulted_at) >= '" . $startTime . "' and date(a.resulted_at) <= '" . $endTime . "',1=1)");
            })
            ->whereIn('b.hospital_id', $hospital_id)
            ->whereIn('b.department_id', $department_id)
            ->where('a.is_del', 0)
            ->where('c.is_del', 0)
            ->select([
                'a.id', 'a.status', 'a.type', 'a.followup_mode', 'a.result', 'a.start_time', 'a.end_time', 'a.finish_time', 'a.resulted_at',
                'b.patientid', 'b.name as username', 'b.sex', 'b.age',
                'c.name as followup_name', 'c.id as followup_group_id',
                'd.hospital_name',
                'e.name as department_name',
                'f.name as plan_name', 'f.created_at',
                'g.name as fromname'
            ])->paginate(10);

        return $list;
    }


    /**
     * Notes:已发生的随访统计
     * User: logic
     * DateTime: 2021/7/21 下午3:59
     * @param $where
     */
    public function getAlreadyRecordStatistics($request, $hospital_id = [], $department_id = [])
    {
        $start_time = $request->input('start_time');

        return $list = DB::table('zpd_patient_plan as a')
            ->leftJoin('zpd_patient as p', 'p.patientid', '=', 'a.patient_id')
            ->leftJoin('zpd_hospital as d', 'd.zpd_hospital_id', '=', 'p.hospital_id')
            ->leftJoin('zpd_department as e', 'e.depart_id', '=', 'p.department_id')
            ->when($start_time, function ($query) use ($start_time) {
                list($startTime, $endTime) = explode(' - ', $start_time);

                $query->whereDate('a.start_time', '>=', $startTime)
                    ->whereDate('a.end_time', '<=', $endTime);

            })
            ->whereIn('e.hospital_id', $hospital_id)
            ->whereIn('e.depart_id', $department_id)
            ->where('a.is_del', 0)
            ->select([
                'a.id', 'a.patient_id', 'a.status', 'a.type', 'a.followup_mode', 'a.result', 'a.start_time', 'a.end_time', 'a.finish_time',
                'd.hospital_name', 'd.zpd_hospital_id as hospital_id',
                'e.name as department_name', 'e.depart_id',
            ])
            ->get();
    }

    /**
     * Notes:未开始随访记录列表
     * User: logic
     * DateTime: 2021/7/19 下午3:58
     * @param $where
     * @return mixed
     */
    public function getNoStartRecordStatistics($request, $hospital_id = [], $department_id = [])
    {
        $start_time = $request->input('start_time') ?: now()->toDateString() . ' - ' . now()->toDateString();    // 时间
        $username = $request->input('username');      // 患者姓名
        $followup_mode = $request->input('followup_mode'); // 随访方式


        $list = DB::table('zpd_patient_plan as a')
            ->leftJoin('zpd_patient as b', 'b.patientid', '=', 'a.patient_id')
            ->leftJoin('zpd_followup as g', 'g.id', '=', 'a.template_id')
            ->leftJoin('zpd_followup_group as c', 'c.id', '=', 'g.followup_group_id')
            ->leftJoin('zpd_hospital as d', 'd.zpd_hospital_id', '=', 'b.hospital_id')
            ->leftJoin('zpd_department as e', 'e.depart_id', '=', 'b.department_id')
            ->leftJoin('zpd_plan as f', 'f.id', '=', 'a.plan_id')
            ->when($followup_mode, function ($query) use ($followup_mode) {
                $query->where('a.followup_mode', $followup_mode);
            })
            ->when($username, function ($query) use ($username) {
                $query->where('b.name', 'like', '%' . $username . '%');
            })
            ->when($start_time, function ($query) use ($start_time) {
                list($startTime, $endTime) = explode(' - ', $start_time);

                $query->whereDate('a.end_time', '>=', $startTime)
                    ->whereDate('a.start_time', '<=', $endTime . ' 23:59:59');
            })
            ->whereIn('b.hospital_id', $hospital_id)
            ->whereIn('b.department_id', $department_id)
            ->where('a.is_del', 0)
            ->where('c.is_del', 0)
            ->select([
                'a.id', 'a.status', 'a.type', 'a.followup_mode', 'a.result', 'a.start_time', 'a.end_time', 'a.finish_time',
                'b.patientid', 'b.name as username', 'b.sex', 'b.age',
                'c.name as followup_name', 'c.id as followup_group_id',
                'd.hospital_name',
                'e.name as department_name',
                'f.name as plan_name', 'f.created_at',
                'g.name as fromname'
            ])->paginate(10);

        return $list;
    }


    /**
     * Notes:随访记录列表
     * User: logic
     * DateTime: 2021/7/19 下午3:58
     * @param $where
     * @return mixed
     */
    public function getRecordStatisticslist($request, $hospital_id = [], $department_id = [])
    {
        $start_time = $request->input('start_time');

        $list = DB::table('zpd_patient_plan as a')
            ->leftJoin('zpd_patient as b', 'b.patientid', '=', 'a.patient_id')
            ->leftJoin('zpd_followup as g', 'g.id', '=', 'a.template_id')
            ->leftJoin('zpd_followup_group as c', 'c.id', '=', 'g.followup_group_id')
            ->leftJoin('zpd_hospital as d', 'd.zpd_hospital_id', '=', 'b.hospital_id')
            ->leftJoin('zpd_department as e', 'e.depart_id', '=', 'b.department_id')
            ->leftJoin('zpd_plan as f', 'f.id', '=', 'a.plan_id')
            ->when($start_time, function ($query) use ($start_time) {
                list($startTime, $endTime) = explode(' - ', $start_time);

                $query->whereDate('a.start_time', '>=', $startTime)
                    ->whereDate('a.end_time', '<=', $endTime . ' 23:59:59');

            })
            ->whereIn('b.hospital_id', $hospital_id)
            ->whereIn('b.department_id', $department_id)
            ->where('a.is_del', 0)
            ->where('c.is_del', 0)
            ->select([
                'a.id', 'a.status', 'a.type', 'a.followup_mode', 'a.result', 'a.start_time', 'a.end_time', 'a.finish_time',
                'b.patientid', 'b.name as username', 'b.sex', 'b.age',
                'c.name as followup_name', 'c.id as followup_group_id',
                'd.hospital_name',
                'e.name as department_name',
                'f.name as plan_name', 'f.created_at',
                'g.name as fromname'
            ])
            ->get();

        return $list;

    }


    /**
     * Notes: 随访次数总统计
     * User: logic
     * DateTime: 2021/7/22 上午10:42
     * @param $department_id
     */
    public function getCountTotalNum($department_id)
    {
        return DB::table('zpd_patient_plan as a')
            ->leftJoin('zpd_followup as g', 'g.id', '=', 'a.template_id')
            ->where(['g.department_id' => $department_id, 'a.is_del' => 0])
            ->count('a.id');
    }

    /**
     * Notes:随访人数总统计
     * User: logic
     * DateTime: 2021/7/22 上午11:00
     * @param $department_id
     */
    public function allCountUsersNum($department_id)
    {
        return DB::table('zpd_patient_plan as a')
            ->leftJoin('zpd_followup as g', 'g.id', '=', 'a.template_id')
            ->where(['g.department_id' => $department_id, 'a.is_del' => 0])
            ->distinct('a.patient_id')
            ->count('a.patient_id');
    }

    /**
     * Notes:科室随访次数、随访人数统计
     * User: logic
     * DateTime: 2021/7/23 下午2:09
     * @param $depart_ids
     * @param $type
     */
    public function getDepartTotalNum($depart_ids,$request)
    {

        $start_time = $request->input('start_time');
        $totalPatient = $totalTimes = [];
        $original_data = DB::table('zpd_patient_plan as a')
            ->leftJoin('zpd_patient as p', 'p.patientid', '=', 'a.patient_id')
            ->when($start_time, function ($query) use ($start_time) {
                list($startTime, $endTime) = explode(' - ', $start_time);

                $query->whereDate('a.start_time', '>=', $startTime)
                    ->whereDate('a.end_time', '<=', $endTime . ' 23:59:59');

            })
            ->where('a.is_del', 0)
            ->whereIn('p.department_id', $depart_ids)
            ->get(['a.id', 'a.patient_id', 'p.department_id']);

        if ($original_data->isNotEmpty()) {
            $totalPatient = $original_data->pluck('department_id', 'patient_id');
            $totalTimes = $original_data->pluck('department_id', 'id');
        }

        return [$totalPatient, $totalTimes];
    }

    /**
     * Notes:获取登录者所拥有的科室id
     * User: logic
     * DateTime: 2021/7/28 下午2:52
     * @param string $role_id
     * @param string $user_number
     */
    public function getUserDepartment($role_id = '', $user_number = '')
    {
        $data = [];
        if ($role_id != 1) {
            $data = DB::table('zpd_admin')
                ->where(['user_number' => $user_number])
                ->distinct('department_id')
                ->get(['department_id']);
        }
        return $data;
    }

    /**
     * 随访结果统计列表
     */
    public function getChartlList($request, $hospital_id = [], $department_id = [])
    {

        $plan_id = $request->input('plan_id');
        $name = $request->input('name');
        $bingan_hao = $request->input('bingan_hao');

        $query = $this->model->with(['followup.question', 'plan'])
            ->from('zpd_patient_plan as pp')
            ->leftJoin('zpd_patient as p', 'p.patientid', '=', 'pp.patient_id')
            ->leftJoin('zpd_followup_group_patient as fgr', 'p.patientid', '=', 'fgr.patient_id')
            ->when($plan_id, function ($query) use ($plan_id) {
                return $query->where('pp.plan_id', $plan_id);
            })
            ->when($name, function ($query) use ($name) {
                return $query->where('p.name', 'like', '%' . $name . '%');
            })
            ->when($bingan_hao, function ($query) use ($bingan_hao) {
                return $query->where('p.bingan_hao', 'like', '%' . $bingan_hao . '%');
            })
//            ->when($time, function ($query) use ($request) {
//                return $query->whereDate('pp.end_time', '<', now()->toDateString());
//            })
            ->whereIn('p.hospital_id', $hospital_id)
            ->whereIn('p.department_id', $department_id)
            ->where('p.is_del', 0)
            ->where('pp.is_del', 0)
            ->where('pp.plan_id', '<>', 0)
            ->where('pp.status', '<>', PatientPlan::STATUS_PENDING)
            ->select('pp.*');

        $query1 = clone $query;

        $planFollowups = $query->groupBy('pp.plan_id', 'pp.template_id')
            ->orderBy('pp.plan_id')
            ->orderBy('pp.template_id')
            ->get();

        $list = $query1->with(['patient.hospital', 'patient.department', 'patient.diagnosis', 'patient.followupgroup',
            'answer' => function ($query) {
                return $query->where('followup_question_id', '<>', 0);
            }])->groupBy('pp.id')
            ->orderBy('pp.patient_id')
            ->orderBy('pp.plan_id')
            ->orderBy('pp.template_id')
            ->get();

        return [$list, $planFollowups];

    }
}