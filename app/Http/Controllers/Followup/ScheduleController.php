<?php

namespace App\Http\Controllers\Followup;

use App\Http\Controllers\BackendController;
use App\Http\Models\Dict;
use App\Http\Models\FollowupAnswer;
use App\Http\Models\Patient;
use App\Http\Models\PatientPlan;
use App\Http\Models\PatientGroup;
use App\Http\Models\PatientGroupRelation;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ScheduleController extends BackendController
{

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * 增加随访
     * @param Request $request
     * @return mixed
     */
    public function add(Patient $patient, Request $request)
    {
        if ($this->isPost()) {
            $start_days = $request->input('start_days');
            $end_days = $request->input('end_days');
            $start_type = $request->input('start_type');
            $end_type = $request->input('end_type');
            if (!$start_type || !$end_type) {
                return $this->ajaxReturn(['code' => 100, 'msg' => '请选择出院或者术后或者化疗医嘱']);
            }

            //根据出院、术后获取起点时间
            $dictModel = new Dict();
            $start_dict = $dictModel->selectOne(['dict_id' => $start_type]);
            $field = $this->getTimeField($start_dict['dict_name']);

            $start_time = Carbon::parse($patient['diagnosis'][$field])->addDays($start_days)->startOfDay()->toDateTimeString();

            //根据出院、术后获取重点时间
            $end_dict = $dictModel->selectOne(['dict_id' => $end_type]);
            $field = $this->getTimeField($end_dict['dict_name']);
            $end_time = Carbon::parse($patient->diagnosis->$field)->addDays($end_days)->endOfDay()->toDateTimeString();

            if ($start_time >= $end_time) {
                return $this->ajaxReturn(['code' => 100, 'msg' => '开始时间不能大于结束时间']);
            }

            PatientPlan::create([
                'patient_id' => $patient->patientid,
                'template_id' => $request->input('followup_id'),
                'type' => 1,
                'start_time' => $start_time,
                'end_time' => $end_time,
                'admin_id' => $this->admin_id,
            ]);

            return $this->ajaxReturn(['code' => 200, 'msg' => '操作成功']);
        }
        $this->getfollowup($patient['hospital_id']);
        $dicts = (new Dict())->selectData(['hospital_id' => $patient['hospital_id'], 'dict_type' => 2]);

        return admin_view('schedule.add', compact('dicts', 'patient'));
    }


    /**
     * 随访详情
     * @param Request $request
     * @return mixed
     */
    public function show(PatientPlan $patient_plan, Request $request)
    {
        $followup = $patient_plan->followup;
        $questions_original = $followup->question->where('is_del', 0)->sortBy('id')->toArray();
        $answers = $patient_plan->answer
            ->whereIn('followup_question_id', array_column($questions_original, 'id'))
            ->pluck('answer','followup_question_id');

        $questions = [];
        array_map(function ($item) use (&$questions, $answers) {
            $item['answers'] = $answers[$item['id']] ?? '';
            $questions[] = $item;
        }, $questions_original);

        return admin_view('schedule.detail', compact('patient_plan', 'followup', 'questions'));
    }

    /**
     * 批量转随访方式
     * @param Request $request
     * @return mixed
     */
    public function batch(Patient $patient, Request $request)
    {
        if ($this->isPost()) {
            PatientPlan::query()
                ->where('patient_id', $patient->patientid)
                ->where('status', PatientPlan::STATUS_PENDING)
                ->where('followup_mode', '<>', $request->followup_mode)
                ->update([
                    'followup_mode' => $request->followup_mode
                ]);

            return $this->ajaxReturn(['code' => 200, 'msg' => '操作成功']);
        }

        return admin_view('schedule.batch', compact('patient'));
    }

    /**
     * 单个转随访方式
     * @param Request $request
     * @return mixed
     */
    public function changeMode(PatientPlan $patient_plan, Request $request)
    {
        if ($this->isPost()) {

            $patient_plan->update([
                'followup_mode'  => ($request->followup_mode == 1)?2:1,
                'updated_by'     => $this->admin_id,
            ]);

            return $this->ajaxReturn(['code' => 200, 'msg' => '操作成功']);
        }

        return admin_view('schedule.mode', compact('patient_plan'));
    }

    /**
     * 修改时间
     * @param Request $request
     * @return mixed
     */
    public function changeTime(PatientPlan $patient_plan, Request $request)
    {
        if ($this->isPost()) {
            $patient_plan->update([
                'start_time' => Carbon::parse($request->start_time)->startOfDay()->toDateTimeString(),
                'end_time' => Carbon::parse($request->end_time)->endOfDay()->toDateTimeString(),
            ]);

            return $this->ajaxReturn(['code' => 200, 'msg' => '操作成功']);
        }

        return admin_view('schedule.time', compact('patient_plan'));
    }


    /**
     * 随访结果
     * @param Request $request
     * @return mixed
     */
    public function result(PatientPlan $patient_plan, Request $request)
    {
        if ($this->isPost()) {

            $update = [
                'status'      => PatientPlan::STATUS_FINISH,
                'updated_by'  => $this->admin_id
            ];
            if($request->result??''){
                $update['result'] = $request->result;
            }
            if($request->remark??''){
                $update['remark'] = $request->remark;
            }
            if($request->message??''){
                $update['message'] = $request->message;
            }
            $patient_plan->update($update);

            return $this->ajaxReturn(['code' => 200, 'msg' => '操作成功']);
        }

        return admin_view('schedule.result', compact('patient_plan'));
    }


    /**
     * 删除
     * @param Request $request
     * @return mixed
     */
    public function delete(PatientPlan $patient_plan, Request $request)
    {
        if ($this->isPost()) {
            $patient_plan->doDelete(['id' => $patient_plan->id]);

            return $this->ajaxReturn(['code' => 200, 'msg' => '操作成功']);
        }

        return admin_view('schedule.delete', compact('patient_plan'));
    }

    /**
     * 随访消息提醒
     * @param Request $request
     * @return mixed
     */
    public function remind(PatientPlan $patient_plan, Request $request)
    {
        if ($this->isPost()) {
            $url = 'http://test.dkzpd.com/sfapi/v1/wxtemplate/index?type=5&patient_plan_id='.$patient_plan->id.'&is_old=1';
//            curlGet($url);
            return $this->ajaxReturn(['code' => 200, 'msg' => '操作成功']);
        }
    }

    /**
     * 记录随访
     * @param Request $request
     * @return mixed
     */
    public function answer(PatientPlan $patient_plan, Request $request)
    {
        if ($this->isPost()) {

            foreach ($request->input() as $k =>$v){
                if($v){
                    $insert[] = [
                        'followup_id' => $patient_plan->template_id,
                        'patient_id' => $patient_plan->patient_id,
                        'patient_plan_id' => $patient_plan->id,
                        'followup_question_id' => $k,
                        'answer' => is_array($v)?implode(',',$v):$v
                    ];
                }
            }

            DB::transaction(function () use ($insert, $patient_plan) {
                FollowupAnswer::insert($insert);

                $patient_plan->update([
                    'status'      => PatientPlan::STATUS_RECEIVED,
                    'updated_by'  => $this->admin_id,
                ]);
            });

            return $this->ajaxReturn(['code' => 200, 'msg' => '操作成功']);
        }

        $followup = $patient_plan->followup;
        $questions = $followup->question->where('is_del', 0)->sortBy('id');

        return admin_view('schedule.answer', compact('patient_plan', 'followup', 'questions'));
    }

    /**
     * 变更分组
     * @param Request $request
     * @return mixed
     */
    public function changeGroup(Patient $patient, Request $request)
    {
        if ($this->isPost()) {
            //TODO
            foreach ($request->group as $group_id) {
                $insert[] = [
                    'patient_group_id' => $group_id,
                    'patient_id' => $patient->patientid,
                ];
            }
            PatientGroupRelation::insert($insert);

            return $this->ajaxReturn(['code' => 200, 'msg' => '操作成功']);
        }
        $groups = PatientGroup::query()
            ->where('hospital_id',$patient->hospital_id)
            ->where('department_id',$patient->department_id)
            ->pluck('name','id');
        return admin_view('schedule.group', compact('patient','groups'));
    }


    /**
     * 根据字典类型获取初始时间
     * @param $dict_name
     * @return array
     */
    public function getTimeField($dict_name)
    {
        switch ($dict_name) {
            case '出院':
                $field = 'chuyuan_time';
                break;
            case '术后':
                $field = 'shoushu_time';
                break;
            case '化疗医嘱':
                $field = 'hualiao_time';
                break;
            default:
                $field = '';
                break;
        }

        return $field;
    }
}