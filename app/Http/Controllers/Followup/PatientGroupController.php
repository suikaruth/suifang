<?php

namespace App\Http\Controllers\Followup;

use App\Http\Controllers\BackendController;
use App\Http\Logic\PatientGroupLogic;
use App\Http\Models\FollowupGroupPatient;
use App\Http\Models\PatientGroup;
use App\Http\Models\PatientGroupRelation;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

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
    }

    public function index(Request $request)
    {
        $customer = '当随访组下患者较多时，您可先对患者分组，再分派计划';
        $list = $this->logic->getList($request,$this->hospital_id);

        foreach ($list as &$v){
            $hospitals = $v->followupgroup->departments->pluck('hospital')->pluck('hospital_name')->unique()->toArray();
            $v['hospital_name'] = implode('<br>',$hospitals);
            $v['department_name'] = implode('<br>',$v->followupgroup->departments->pluck('name')->toArray());
        }
        unset($v);

        return admin_view('patientgroup.index', compact('list', 'customer'));
    }

    /**
     * 编辑、添加
     */
    public function edit(Request $request, $id = 0)
    {
        if ($this->isPost()) {
            $post = $request->all();
            $msg = $this->logic->edit($post);
            $msg['url'] = '/followup/patientgroup/index';
            return $this->ajaxReturnWithQuery($msg);
        }
        $info = $this->logic->getInfo($id);
        //医院或随房组下的随访组数据

        return admin_view('patientgroup.edit',compact('info'));
    }

    /**
     * 添加分组成员
     */
    public function addpatient(Request $request)
    {
        $id = $request->input('id');
        if ($this->isPost()) {

            $patientgrouprelationModel = new PatientGroupRelation();
            $patientgrouprelationModel->doDelete(['patient_group_id' => $id]);
            $patientIds = $request->input('patient_ids');
            if ($patientIds)
                $patientIds = explode(',', $patientIds);
            if ($patientIds) {
                foreach ($patientIds as $patientId) {
                    $data = [];
                    $data['patient_id'] = $patientId;
                    $data['patient_group_id'] = $id;
                    $data['created_at'] = date('Y-m-d H:i:s', time());
                    $patientgrouprelationModel = new PatientGroupRelation();
                    $patientgrouprelationModel->insert($data);
                }
            }

            return $this->ajaxReturnWithQuery(['code' => 200, 'msg' => '操作成功']);
        }

        $info = $this->logic->getInfo($id);

        //获取随访组患者
        $followupgrouppatientModel = new FollowupGroupPatient();
        $followupgroup_patients = $followupgrouppatientModel->getpatientdata($info['followup_group_id']);

        //获取自定义分组患者
        $patientgrouprelationModel = new PatientGroupRelation();
        $patientgroup_patients = $patientgrouprelationModel->getpatientdata($id);
        $patientgroup_patient_ids = array_column($patientgroup_patients, 'id');

        return admin_view('patientgroup.addpatient',compact('info','followupgroup_patients',
            'patientgroup_patients','patientgroup_patient_ids'));
    }


}