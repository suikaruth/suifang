<?php

namespace App\Http\Controllers\Followup;

use App\Http\Controllers\BackendController;
use App\Http\Logic\PatientLogic;
use App\Http\Logic\PatientPlanLogic;
use App\Http\Models\Patient;
use App\Http\Models\Diagnosis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MedicalController extends BackendController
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
        $patient_id = $request->input('patient_id');
        list($total,$wx,$tel,$list) = $this->logic->getTodayMedicalList($request,$this->hospital_id,$this->department_id);

        $patient_id = $patient_id ?: $list[0]['patientid'];
        $patient = $this->model->with(['shoushu'=>function($query){
            $query->orderBy('modify_time', 'desc');
        }])->where('patientid',$patient_id)->first();
        $suifangs = $this->plan_logic->getListsByPatientId($patient_id);

        return admin_view('medical.record', compact('list', 'total','wx','tel',
            'patient', 'patient_id', 'suifangs'));
    }


    public function detail(Patient $patient,Request $request)
    {
        return admin_view('medical.detail', compact('patient'));
    }

    public function detail_other(Patient $patient,Request $request)
    {
        if ($this->isPost()) 
        {
            $post = $request->all();
            $type = $post['type'];
            $patientid = $post['patientid'];
            $patient = $this->model->where('patientid',$patientid)->first();
            $list = $this->logic->getDetailList($patientid,$type);

            return admin_view('medical.detail_other', compact('patient','list','type'));
        }
    }


    public function edit(Patient $patient, Request $request)
    {
        if ($this->isPost()) {
            $phone = preg_replace('/，/', ',', $request->phone);
            $phone = explode(',',$phone);
            foreach ($phone as $val){
                $val1 = preg_replace('/-/', '', $val);
                if(!is_numeric($val1)){
                    return $this->ajaxReturn(['code'=>100,'msg'=>"{$val} 请填写正确的号码"]);
                }
            }
            $request->fangliao_time .= ':00';

            if( $patient->diagnosis->fangliao_time != $request->fangliao_time){
                $patient->diagnosis->update([
                    'fangliao_time'     => $request->fangliao_time
                ]);
                DB::statement("call pro_php_update_fangliao_time('$patient->patientid','$request->fangliao_time')");
            }

            $phone = implode(',',$phone);
            $patient->update([
                'phone'     => $phone
            ]);

            return $this->ajaxReturn(['code' => 200, 'msg' => '操作成功']);
        }

        return admin_view('medical.edit', compact('patient'));
    }

}