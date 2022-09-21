<?php
/**
 * Created by PhpStorm.
 * User: 葛灬先生
 * Date: 2018/11/28
 * Time: 10:18
 */

namespace App\Http\Logic;


use App\Http\Models\Plan;

class PlanLogic extends BaseLogic
{
    public function __construct()
    {
        $this->model = new Plan();
    }

    /**
     * 列表
     */
    public function getList($request,$status = '')
    {

//        $status = $request->input('status')??0;

        //查询医院、科室下的随访组数据
        $hospital_id = $request->input('hospital_id')??'';
        $department_id = $request->input('department_id')??'';

        $all = true;
        if($hospital_id){
            $all = false;
            $groups = getGroupsByHospital($hospital_id);
            $group_id = $groups->pluck('followup_group_id')->unique()->all();
        }

        if($department_id){
            $all = false;
            $groups = getGroupsByDepartment($department_id);
            $group_id = $groups->pluck('id')->unique()->all();
        }

        if($request->input('group_id')??''){
            $all = false;
            $group_id = [$request->input('group_id')];
        }

        $name = $request->input('name');
        $patient_group_id = $request->input('patient_group_id');


        $list = $this->model
//            ->when($hospital_id, function ($query) use ($hospital_id) {
//                return $query->where('hospital_id', $hospital_id);
//            })
//            ->when($department_id, function ($query) use ($department_id) {
//                return $query->where('department_id', $department_id);
//            })
            ->when($name, function ($query) use ($name) {
                return $query->where('name', 'like', '%' . $name . '%');
            })
            ->when(!$all, function ($query) use ($group_id) {
                return $query->whereIn('followup_group_id', $group_id);
            })
            ->when($patient_group_id, function ($query) use ($patient_group_id) {
                return $query->whereRaw("find_in_set($patient_group_id,patient_group_id)");
            })
            ->when(is_numeric($status), function ($query) use ($status) {
                return $query->where('status', $status);
            })
            ->where('is_del',0)
            ->latest()
            ->get();

        return $list;
    }


    public function getInfo($id)
    {
        return $this->model
            ->with(['plan_task','group.departments.hospital'])
            ->where('is_del',0)
            ->where('id',$id)
            ->first();
    }

    /**
     * 统计
     */
    public function getCount($where=[],$whereIn=[],$str=''){
        $where['is_del'] = 0;
        if (!empty($whereIn)){
            return $this->model->when(!empty($str),function ($query) use ($str){
                return $query->whereRaw($str);
            })->where($where)->whereIn($whereIn[0],$whereIn[1])->count();
        }else{
            return $this->model->when(!empty($str),function ($query) use ($str){
                return $query->whereRaw($str);
            })->where($where)->count();
        }
    }

    /**
     * Notes:随访计划，医院、科室、随访组 关系集合
     * User: logic
     * DateTime: 2021/7/16 下午4:26
     */
    public function getHosDepGroup(){
        $where['is_del'] = 0;
        $field = ['hospital_id','department_id','followup_group_id'];
        $this->model->where($where)->select($field);
    }

}