<?php
/**
 * 科室
 * @author alan
 * Date: 18/11/22
 */
namespace App\Http\Logic;

use App\Http\Models\Department;

class DepartmentLogic extends BaseLogic
{

    public function __construct()
    {
        $this->model = new Department();
    }
    /**
     * 列表
     */
    public function getList($where=[],$field=['*'],$orderBy=['sort'=>'asc','created_at'=>'desc'],$limit=20,$groupBy=''){
        $list = $this->model->pageData($where, $field, $orderBy, $limit, $groupBy);
        foreach($list as &$item){

        }
        return $list;
    }
    /**
     * 列表
     */
    public function getListByHospital($hospital_ids=[]){
        if (!empty($hospital_ids)){
            $list = $this->model->with(['patient','hospital'])->whereIn('hospital_id',$hospital_ids)->get();
        }else{
            $list = $this->model->with(['patient','hospital'])->get();
        }
        return $list;
    }



}