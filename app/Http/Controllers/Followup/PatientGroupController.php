<?php

namespace App\Http\Controllers\Followup;

use App\Http\Controllers\BackendController;
use App\Http\Logic\PatientGroupLogic;
use App\Http\Models\FollowupGroupPatient;
use App\Http\Models\PatientGroup;
use App\Http\Models\PatientGroupRelation;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Http\Logic\DepartmentLogic;

class PatientGroupController extends BackendController
{
    /**
     * constructer.
     *
     */
    public function __construct()
    {
        parent::__construct();
        $this->logic = new PatientGroupLogic();
        $this->model = new PatientGroup();
        $this->Dlogic = new DepartmentLogic();
    }

    public function index(Request $request)
    {
        /*if ($this->admin_id != 1){
            $where['hospital_id'] = $this->hospital_id;
            if($this->department_id)
                $where['department_id'] = $this->department_id;
        }elseif($request->input('hospital_id')){
            $where['hospital_id'] = $request->input('hospital_id');
        }*/
  
        $hospital_id = $request->input('hospital_id');
        $department_id = $request->input('department_id');       
        
        if($this->hospital_id && !$department_id){  
        
            $departList = $this->Dlogic->getListByHospital($this->hospital_id);
            if($departList->isNotEmpty()){
                foreach($departList as $dk => $dv){
                    $depart_lists[] = $dv->depart_id;
                }
                $where[]  = [
                    function ($query) use ($depart_lists) {
                        $query->whereIn('b.depart_id', $depart_lists);
                    },
                ];
            } 
              
        }
        $name = $request->input('name');
        //$followup_group_id = $request->input('followup_group_id');
        $followup_group_id = $this->current_group->id;//当前登录随访组
        $username = $request->input('username');
        if ($name){
            $where[] = ['c.name','like','%'.$name.'%'];
        }
        if ($followup_group_id){
            $where['b.followup_group_id'] = $followup_group_id;
        }
        /*$department_id = $request->input('department_id');
        if($department_id){
            $where['department_id'] = $department_id;
        }else {
            if ($this->department_id)
                $where['department_id'] = $this->department_id;
        }*/

        
        if($department_id){
            $where['b.depart_id'] = $department_id;
        }

        $list = $this->logic->getList($where);
        
        if ($list->isNotEmpty()){
            $patientgrouprelationModel = new PatientGroupRelation();
            foreach ($list as &$item){
                $patients = $patientgrouprelationModel->getpatientdata($item->id,$username);
              
                if(!empty($patients)){
                  
                    $item->patients = join(',',array_column($patients,'name'));
                }
                
            }
            if(!empty($username)) {
                $newList = $list->reject(function ($value) {
                    return empty($value->patients);
                });
                $list = new LengthAwarePaginator($newList, count($newList), 20);
            }
        }
        
        $this->getDeps();
        $this->getfollowupgroup();
        $this->assign('customer','当随访组下患者较多时，您可先对患者分组，再分派计划');
        return admin_view('patientgroup.index',compact('list'));
    }

    /**
     * 编辑、添加
     */
    public function edit(Request $request,$id = 0){
        if($this->isPost()){
            $post = $request->all();
            if ($this->admin_id != 1){
                $post['hospital_id'] = $this->hospital_id;
            }
            $msg = $this->logic->edit($post);
            $msg['url'] = '/followup/patientgroup/index';
            return $this->ajaxReturnWithQuery($msg);
        }
        $info = $this->logic->getInfo($id);
        $this->getfollowupgroup($info->hospital_id);
        $this->getDeps();
        return admin_view('patientgroup.edit')->with('info',$info);
    }

    /**
     * 添加分组成员
     */
    public function addpatient(Request $request){
        $id = $request->input('id');
        if($this->isPost()){

            $patientgrouprelationModel = new PatientGroupRelation();
            $patientgrouprelationModel->doDelete(['patient_group_id'=>$id]);
            $patientIds = $request->input('patient_ids');
            if ($patientIds )
                $patientIds = explode(',',$patientIds);
            if ($patientIds){
                foreach ($patientIds as $patientId){
                    $data = [];
                    $data['patient_id'] = $patientId;
                    $data['patient_group_id'] = $id;
                    $data['created_at'] = date('Y-m-d H:i:s',time());
                    $patientgrouprelationModel = new PatientGroupRelation();
                    $patientgrouprelationModel->insert($data);
                }
            }

            return $this->ajaxReturnWithQuery(['code'=>200,'msg'=>'操作成功']);
        }

        $info = $this->logic->getInfo($id);
        //获取随访组患者
        $followupgrouppatientModel = new FollowupGroupPatient();
        $followupgroup_patients = $followupgrouppatientModel->getpatientdata($info['followup_group_id']);
        $this->assign('followupgroup_patients',$followupgroup_patients);

        //获取自定义分组患者
        $patientgrouprelationModel = new PatientGroupRelation();
        $patientgroup_patients = $patientgrouprelationModel->getpatientdata($id);
        $this->assign('patientgroup_patients',$patientgroup_patients);

        $this->assign('patientgroup_patient_ids',array_column($patientgroup_patients,'id'));

        return admin_view('patientgroup.addpatient')->with('info',$info);
    }


}