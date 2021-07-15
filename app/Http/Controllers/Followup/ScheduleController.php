<?php

namespace App\Http\Controllers\Followup;

use App\Http\Controllers\BackendController;
use App\Http\Logic\PatientLogic;
use App\Http\Models\Dict;
use App\Http\Models\Followup;
use App\Http\Models\FollowupAnswer;
use App\Http\Models\FollowupQuestion;
use App\Http\Models\Patient;
use App\Http\Models\PatientGroup;
use App\Http\Models\PatientPlan;
use App\Http\Models\Question;
use Illuminate\Http\Request;

class ScheduleController extends BackendController
{
    protected $logic;
    protected $model;

    public function __construct()
    {
        parent::__construct();
        $this->logic = new PatientLogic();
        $this->model = new Patient();
    }

    /**
     * 增加随访
     * @param Request $request
     * @return mixed
     */
    public function add(Patient $patient,Request $request)
    {
        $patient_id = $request->input('patient_id');
        $patient = $this->model->getInfo($patient_id);
        if ($this->isPost()) {
            $followup_id = $request->input('followup_id');
            $start_days = $request->input('start_days');
            $end_days = $request->input('end_days');
            $start_type = $request->input('start_type');
            $end_type = $request->input('end_type');
            if (!$start_type || !$end_type) {
                return $this->ajaxReturn(['code' => 100, 'msg' => '请选择出院或者术后']);
            }

            //根据出院、术后获取起点时间
            $dictModel = new Dict();
            $dict = $dictModel->selectOne(['dict_id' => $start_type]);
            if ($dict['dict_name'] == "出院") {
                $start_time = $patient['diagnosis']['chuyuan_time'];
            } elseif ($dict['dict_name'] == "术后") {
                $start_time = $patient['diagnosis']['shoushu_time'];
            }
            //根据出院、术后获取重点时间
            $dictModel = new Dict();
            $dict = $dictModel->selectOne(['dict_id' => $end_type]);
            if ($dict['dict_name'] == "出院") {
                $end_time = $patient['diagnosis']['chuyuan_time'];
            } elseif ($dict['dict_name'] == "术后") {
                $end_time = $patient['diagnosis']['shoushu_time'];
            }
            if ($start_days > $end_days) {
                return $this->ajaxReturn(['code' => 100, 'msg' => '开始时间不能大于结束时间']);
            }

            $data = [];
            $data['patient_id'] = $patient_id;
            $data['template_id'] = $followup_id;
            $data['type'] = 1;
            $data['status'] = 1;
            $data['start_time'] = $start_time + $start_days * 86400;
            $data['end_time'] = $end_time + $end_days * 86400;
            $data['admin_id'] = $this->admin_id;

            $patientplanModel = new PatientPlan();
            $patientplanModel->insert($data);
            return $this->ajaxReturn(['code' => 200, 'msg' => '操作成功']);
        }
        $this->getfollowup($patient['hospital_id']);
        $dictModel = new Dict();
        $dicts = $dictModel->selectData(['hospital_id' => $patient['hospital_id'], 'dict_type' => 2]);

        return admin_view('schedule.add',compact('dicts'));
    }

    /**
     * 随访详情
     * @param Request $request
     * @return mixed
     */
    public function show(PatientPlan $patient_plan,Request $request)
    {
        $followup = $patient_plan->followup;
        $questions = $followup->question->where('is_del', 0)->sortBy('id');
        $answers = $patient_plan->answer
            ->whereIn('followup_question_id', array_column($questions->toArray(), 'id'))
            ->sortBy('id');

        return admin_view('schedule.detail',compact('patient_plan','followup','questions','answers'));
    }


    public function edit(PatientPlan $patient_plan,Request $request)
    {
        $patient_plan_id = $patient_plan->id;
        $patientplanModel = new PatientPlan();
        $patientplan = $patientplanModel->getInfo($patient_plan_id);
        $followupModel = new Followup();
        $followup = $followupModel->getInfo($patientplan['template_id']);dd($followup);
        if ($followup['disease_id'] != '') {
            $dict_ids = explode(',', $followup['disease_id']);
            $dictModel = new Dict();
            $followup['disease'] = $dictModel->whereIn('dict_id', $dict_ids)->get()->pluck('dict_name')->implode(',');
        }


        $followupquestionModel = new FollowupQuestion();
        $questions = $followupquestionModel->selectData(['followup_id' => $followup['id']]);

        $followupanswerModel = new FollowupAnswer();
        $answers = $followupanswerModel->getAnswer($patient_plan_id, $followup['id']);
        $answers = array_column($answers, null, 'followup_question_id');
        $questionModel = new Question();
        foreach ($questions as &$question) {
            $question['answer'] = $answers[$question['question_id']]['answer'];
            $question['question']['format_type'] = $questionModel->mp_type[$question['question']['type']];
        }

        return admin_view('schedule.edit',compact('followup','questions'));
    }


    /**
     * 删除任务
     * @param Request $request
     * @return mixed
     */
    public function delete(Request $request)
    {
        if ($this->isGet()) {
            $patientplanModel = new PatientPlan();
            $patientplanModel->doDelete(['id' => $request->input('id')]);
            return $this->ajaxReturn(['code' => 200, 'msg' => '删除成功', 'url' => '/followup/patient/medicalrecord?patient_id=' . $request->input('patient_id')]);
        }
    }

}