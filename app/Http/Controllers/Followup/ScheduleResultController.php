<?php

namespace App\Http\Controllers\Followup;

use App\Http\Controllers\BackendController;
use App\Http\Models\FollowupGroup;
use App\Http\Models\Plan;
use App\Http\Logic\PatientPlanLogic;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;


class ScheduleResultController extends BackendController
{
    public function __construct(PatientPlanLogic $PatientPlanLogic)
    {
        parent::__construct();
        $this->logic = $PatientPlanLogic;
    }

    /**
     * 随访结果统计
     * @param Request $request
     * @return mixed
     */
    public function index(Request $request)
    {
        $this->getDeps();

        list($originalDatas, $planFollowups) = $this->logic->getChartlList($request, $this->admin_id, $this->hospital_id, $this->department_id);

        $headerPlan = $planFollowupArr = [];
        foreach ($planFollowups as $planFollowup) {
            if ($planFollowup->followup && $planFollowup->plan) {
                if (!$headerPlan[$planFollowup->plan->id]) {
                    $headerPlan[$planFollowup->plan->id]= [
                        'plan_name' => $planFollowup->plan->name,
                        'rowspan' => 1,
                        'colspan' => 1,
                    ];
                }
                $count = count($planFollowup->followup->question->toArray()) + 2;
                $followup = [
                    'plan_id' => $planFollowup->plan->id,
                    'template_id' => $planFollowup->followup->id,
                    'title' => $planFollowup->followup->name,
                    'rowspan' => 1,
                    'colspan' => $count,
                    'question_title' => array_pluck($planFollowup->followup->question, 'question', 'id'),
                ];
                $plan_followup_key = $planFollowup->plan->id . '_' . $planFollowup->followup->id;
                $headerPlan[$planFollowup->plan->id]['followup'][$plan_followup_key] = $followup;
                $planFollowupArr[$plan_followup_key] = $followup;
                //额外增加 计划开始时间、计划结束时间两列
                $headerPlan[$planFollowup->plan->id]['colspan'] += $count;
            }
        }

        $patients = [];
        foreach ($originalDatas as $original) {

            //过滤记录过答案且表单数据正常的随访数据
            if ($original->plan && $original->followup && $original->answer->isNotEmpty()) {
                if (!$patients[$original->patient_id]) {
                    $patients[$original->patient_id]['patient'] = $original->patient->toArray();
                    $patients[$original->patient_id]['rowspan'] = 1;
                    $i = 1;
                }
                //简化随访表单答案数据
                $answer = array_pluck($original->answer, 'answer', 'followup_question_id');

                foreach ($planFollowupArr as $followup_detail) {
                    $plan_id = $followup_detail['plan_id'];
                    $template_id = $followup_detail['template_id'];
                    $patient_followup_key = $plan_id . '_' . $template_id;

                    if(!$patients[$original->patient_id]['plan'][$i][$plan_id]['fenpai_time']){
                        $patients[$original->patient_id]['plan'][$i][$plan_id]['fenpai_time'] = '';
                    }

                    if ($patients[$original->patient_id]['plan'][$i][$plan_id]['followup'][$patient_followup_key]) {
                        $i++;
                        $patients[$original->patient_id]['rowspan']++;
                    }

                    $patient_answer = [];
                    foreach ($followup_detail['question_title'] as $question_id => $question_title) {
                        $patient_answer[$question_id] = '';
                        if ($original->plan_id == $plan_id && $original->template_id == $template_id) {
                            $patient_answer[$question_id] = $answer[$question_id] ?? '';
                        }
                    }
                    $start_time = $end_time = '';
                    if ($original->plan_id == $plan_id && $original->template_id == $template_id) {
                        $start_time = $original->start_time;
                        $end_time =  $original->end_time;
                        $patients[$original->patient_id]['plan'][$i][$plan_id]['fenpai_time'] = $original->created_at;
                    }

                    $patients[$original->patient_id]['plan'][$i][$plan_id]['followup'][$patient_followup_key] = [
                        'plan_id' => $plan_id,
                        'template_id' => $template_id,
                        'start_time' => $start_time,
                        'end_time' => $end_time,
                        'answer' => $patient_answer
                    ];
                }
            }

        }

        return admin_view('schedule.chart',compact('headerPlan','planFollowupArr', 'patients'));
    }
}