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
    public function getList($where=[],$groupBy='',$field=['*'],$limit=15,$orWhere=[]){
        $where['zpd_patient_plan.is_del'] = 0;
        $where['zpd_patient.is_del'] = 0;
        return $this->model->join('zpd_patient','zpd_patient_plan.patient_id','=','zpd_patient.id')
            ->with(['patient'])
            ->with(['diagnosis'])
            ->where('zpd_patient.followup_status','<>',2)
            ->where($where)
            ->orWhere($orWhere)
            ->groupBy($groupBy)
            ->select($field)
            ->paginate($limit);
    }
    /**
     * 列表
     */
    public function getListByPlanId($id,$department_id){

        return $this->model->join(env('DB_PREFIX').'patient',env('DB_PREFIX').'patient_plan.patient_id','=',env('DB_PREFIX').'patient.patientid')
            ->with(['patient'])
            ->where(env('DB_PREFIX').'patient.followup_status','<>',2)
            ->where(env('DB_PREFIX').'patient_plan.plan_id',$id)
            ->where(env('DB_PREFIX').'patient_plan.is_del',0)
            ->where(env('DB_PREFIX').'patient.is_del',0)
            ->where(env('DB_PREFIX').'patient.department_id',$department_id)
            ->groupBy(env('DB_PREFIX').'patient_plan.patient_id')
            ->orderBy(env('DB_PREFIX').'patient_plan.start_time','asc')
            ->get();
    }

    public function getCountByPatient($patient_ids,$statusWhere=[],$where=[]){
        return $this->model->whereIn('patient_id',$patient_ids)->where($statusWhere)->where($where)->where('is_del',0)->count();
    }

    public function getCountByAdminId($where=[]){
        return $this->model->where($where)->where('is_del',0)->count();
    }


    /**
     * 获取患者随访计划数据
     * @param $patient_id
     * @return PatientPlan[]|\Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection
     */
    public function getListsByPatientId($patient_id)
    {
        $list = $this->model->with(['followup', 'plan', 'planlogs' => function ($query) {
                    $query->where('updated_field', 'followup_mode');
            }])
            ->where(['patient_id' => $patient_id, 'type' => 1, 'is_del' => 0])->get();

        return $list;
    }

}