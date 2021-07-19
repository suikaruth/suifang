<?php

namespace App\Http\Controllers\Followup;

use App\Http\Controllers\BackendController;
use App\Http\Logic\FollowupGroupLogic;
use App\Http\Logic\PatientLogic;
use App\Http\Logic\PatientPlanLogic;
use App\Http\Models\Bodysign;
use App\Http\Models\BodysignDic;
use App\Http\Models\Dict;
use App\Http\Models\Followup;
use App\Http\Models\FollowupAnswer;
use App\Http\Models\FollowupGroupPatient;
use App\Http\Models\FollowupQuestion;
use App\Http\Models\Patient;
use App\Http\Models\PatientGroup;
use App\Http\Models\PatientPlan;
use App\Http\Models\Question;
use Illuminate\Http\Request;

class MedicalPersonalController extends BackendController
{
    protected $logic;
    protected $plan_logic;
    protected $model;

    public function __construct()
    {
        parent::__construct();
        $this->logic = new PatientLogic();
        $this->plan_logic = new PatientPlanLogic();
        $this->model = new Patient();
    }

    /**
     * 病案查看
     */
    public function index(Request $request)
    {
        //搜索联动
        $op_type = $request->input('op_type');
        if ($op_type > 0) {
            return $this->ajaxData($op_type, $request);
        }

        $patient_id = $request->input('patient_id');
        $list = $this->logic->getMedicalList($request, $this->admin_id, $this->hospital_id, true, true);
        $list->appends($_GET);

        $patient_id = $patient_id ?: $list[0]->patientid;
        $this->getDeps();
        $this->getfollowupgroup();
//        $this->getbodysigndic($patient_id);

        //根据随访id读取自定义患者分组
        $patientgroupModel = new PatientGroup();
        $patientgroups = $patientgroupModel->selectData(['followup_group_id' => $request->input('followup_group_id')]);

        $patient = $this->model->where('patientid', $patient_id)->first();

        $suifangs = $this->plan_logic->getListsByPatientId($patient_id);

        return admin_view('medical_personal.index', compact('list', 'patient', 'patient_id',
            'patientgroups', 'suifangs'));
    }
    

    /**
     * 获取体征数据
     * @param Request $request
     */
    public function gettizheng(Request $request)
    {
        $patient_id = $request->input('patient_id');
        $tizheng_time = $request->input('tizheng_time');

        $where = [];
        $bodysigndicModel = new BodysignDic();
//        if($this->admin_id != 1){
//            $where['hospital_id'] = $this->hospital_id;
//        }
        $bodysigndics = $bodysigndicModel->selectData($where);

        $bodysignModel = new Bodysign();
        $bodysigns = $bodysignModel->getBodySign($patient_id, $tizheng_time);

        $bodysigns = array_column($bodysigns, null, 'dic_id');
        foreach ($bodysigndics as &$bodysigndic) {
            $bodysigndic['realdata'] = $bodysigns[$bodysigndic['id']]['value'];
        }
        return $this->ajaxReturn(['code' => 200, 'data' => $bodysigndics]);
    }

    /**
     * 搜索联动
     * @param $op_type
     * @param $request
     * @return mixed
     */
    private function ajaxData($op_type, $request)
    {
        if ($op_type == 1) {
            $followup_group_id = $request->input('followup_group_id');
            $data = [];
            $patientgroupModel = new PatientGroup();
            $patientgroups = $patientgroupModel->selectData(['followup_group_id' => $followup_group_id]);
            array_push($data, [
                'id' => '',
                'text' => '',
            ]);
            if (!empty($patientgroups)) {
                foreach ($patientgroups as $patientgroup) {
                    array_push($data, [
                        'id' => $patientgroup['id'],
                        'text' => $patientgroup['name'],
                    ]);
                }
            }
            return $this->ajaxReturn($data);
        }
    }
}