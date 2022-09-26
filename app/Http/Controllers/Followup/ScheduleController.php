<?php

namespace App\Http\Controllers\Followup;

use App\Http\Controllers\BackendController;
use App\Http\Models\Dict;
use App\Http\Models\Followup;
use App\Http\Models\FollowupAnswer;
use App\Http\Models\FollowupGroup;
use App\Http\Models\Patient;
use App\Http\Models\PatientPlan;
use App\Http\Models\PatientGroup;
use App\Http\Models\PatientGroupRelation;
use App\Http\Models\Question;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ScheduleController extends BackendController
{
    protected $wx;

    public function __construct()
    {
        parent::__construct();
        $this->wx = config('wxtemp');
    }

    /**
     * 增加随访
     * @param Request $request
     * @return mixed
     */
    public function add(Patient $patient, Request $request)
    {
        if ($this->isPost()) {
            $start_time = $request->input('start_time');
            $end_time = $request->input('end_time');

            //获取随访表单数据
            $followup = Followup::query()->where('id',$request->input('followup_id'))->first();

            PatientPlan::create([
                'patient_id' => $patient->patientid,
                'template_id' => $request->input('followup_id'),
                'followup_group_id' => $request->input('followup_group_id'),
                'type' => 1,
                'start_time' => Carbon::parse($start_time)->startOfDay()->toDateTimeString(),
                'end_time' => Carbon::parse($end_time)->endOfDay()->toDateTimeString(),
                'admin_id' => $this->admin_id,
                'followup_mode' => $followup->fangshi
            ]);

            return $this->ajaxReturn(['code' => 200, 'msg' => '操作成功']);
        }
        $this->getfollowup();
        $dicts = (new Dict())->selectData(['hospital_id' => $patient['hospital_id'], 'dict_type' => 2]);

        //患者所属随访组与登录用户随访组交集
        $patient_groups = $patient->followupgroup->pluck('id')->toArray();
        $admin_groups = $this->group_ids;

        $groups = FollowupGroup::query()
            ->whereIn('id',array_intersect($patient_groups,$admin_groups))
            ->where('is_del',0)
            ->get();

        return admin_view('schedule.add', compact('dicts', 'patient','groups'));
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
            ->pluck('answer', 'followup_question_id');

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
                ->get()
                ->each(function (PatientPlan $item) use ($request) {
                    $item->update([
                        'followup_mode' => $request->followup_mode,
                        'updated_by' => $this->admin_id,
                    ]);
                });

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
                'followup_mode' => ($request->followup_mode == 1) ? 2 : 1,
                'updated_by' => $this->admin_id,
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
            $status = $patient_plan->status;

            //待反馈->无法联系->待反馈
            //待反馈->死亡->死亡终止
            if ($patient_plan->status == PatientPlan::STATUS_PENDING && ($request->result ?? '') && $request->result == '死亡') {
                $status = PatientPlan::STATUS_DIE;
            }
            //已反馈->已完成
            if ($patient_plan->status == PatientPlan::STATUS_RECEIVED) {
                $status = PatientPlan::STATUS_FINISH;
            }
            $update = [
                'status' => $status,
                'updated_by' => $this->admin_id
            ];
            if ($request->result ?? '') {
                $update['result'] = $request->result;
            }
            if ($request->remark ?? '') {
                $update['remark'] = $request->remark;
            }
            if ($request->message ?? '') {
                $update['message'] = $request->message;
                //随访反馈提醒
                $url = $this->wx['url'] . '?type=6&patient_plan_id=' . $patient_plan->id;
                curlGet($url);
            }
            //记录第一次更新result字段的时间
            if($patient_plan->resulted_at == '0000-00-00 00:00:00'){
                $update['resulted_at'] = now();
            }

            $patient_plan->update($update);

            //死亡终止的患者 待反馈&&已反馈的计划数据状态更新为死亡终止，患者数据更新为已死亡
            if ($status == PatientPlan::STATUS_DIE) {
                PatientPlan::query()
                    ->where('patient_id', $patient_plan->patient_id)
                    ->whereIn('status', [PatientPlan::STATUS_PENDING, PatientPlan::STATUS_RECEIVED])
                    ->update([
                        'status' => PatientPlan::STATUS_DIE,
                        'updated_by' => $this->admin_id
                    ]);

                $patient_plan->patient->update(['is_die' => 1]);
            }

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
    public function againRemind(PatientPlan $patient_plan, Request $request)
    {
        if ($this->isPost()) {
            $url = $this->wx['url'] . '?type=5&patient_plan_id=' . $patient_plan->id . '&is_old=1';
            curlGet($url);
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
            //获取单选和多选对应的宣教内容
            $followup = $patient_plan->followup;
            $original_questions = $followup->question->where('is_del', 0)
                ->whereIn('type',[Question::TYPE_SELECT,Question::TYPE_CHECKBOX])
                ->sortBy('id')->toArray();

            $questions_vals = array_pluck($original_questions,'value','id');
            $questions_xuanjiao = array_pluck($original_questions,'xuanjiao','id');
            $message = '';

            foreach ($request->input() as $k => $v) {
                if ($v) {
                    $insert[] = [
                        'followup_id' => $patient_plan->template_id,
                        'patient_id' => $patient_plan->patient_id,
                        'patient_plan_id' => $patient_plan->id,
                        'followup_question_id' => $k,
                        'answer' => is_array($v) ? implode(',', $v) : $v
                    ];

                    //获取选项对应的宣教内容
                    if (array_key_exists($k, $questions_vals)) {
                        $checked_vals = is_array($v) ? $v : explode(',', $v);
                        foreach ($checked_vals as $checked_val) {
                            $xuanjiao_k = array_search($checked_val, explode(',', $questions_vals[$k]));
                            $xuanjiao = json_decode($questions_xuanjiao[$k],true);
                            if ($xuanjiao && $xuanjiao_k !== false && $xuanjiao[$xuanjiao_k]['is_xuanjiao']) {
                                $message .= trim($xuanjiao[$xuanjiao_k]['content']);
                            }
                        }
                    }

                }
            }

            DB::transaction(function () use ($insert, $patient_plan,$message) {
                FollowupAnswer::insert($insert);
                $patient_plan->update([
                    'finish_time' => now(),
                    'status' => PatientPlan::STATUS_RECEIVED,
                    'updated_by' => $this->admin_id,
                    'message' => $message,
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

            DB::transaction(function () use ($patient, $request) {

                //获取患者变更前的分组数据
                $query = PatientGroupRelation::where('patient_id', $patient->patientid)->where('is_del',0);
                $patient_group_ids = $query->pluck('patient_group_id')->toArray();

                //删除原分组数据，插入新分组数据
//                $query->delete();
                $query->update(['is_del' =>1]);
                foreach ($request->group as $group_id) {
                    $insert[] = [
                        'patient_group_id' => $group_id,
                        'patient_id' => $patient->patientid,
                        'created_at' => now(),
                        'updated_at' => now()
                    ];
                }
                PatientGroupRelation::insert($insert);

                //获取患者分组交集数据 此分类下计划数据不变
                $intersect_ids = array_intersect($patient_group_ids, $request->group);

                //获取原有的患者分组差集数据 此分类下计划数据终止
                $diff_old_ids = array_diff($patient_group_ids, $request->group);

                if($diff_old_ids){
                    //获取患者所属随访组&&所属分组的计划数据
                    $plan_ids = DB::table('zpd_plan as p')
//                        ->leftJoin('zpd_followup_group_patient as fr', function ($join) {
//                            $join->whereRaw("find_in_set(fr.followup_group_id,p.followup_group_id)");
//                        })
                        ->leftJoin('zpd_followup_group_patient as fr', 'fr.followup_group_id', '=', 'p.followup_group_id')
                        ->leftJoin('zpd_patient_group_relation as pr', function ($join) {
                            $join->whereRaw("find_in_set(pr.patient_group_id,p.patient_group_id)");
                        })
                        ->where('fr.patient_id', $patient->patientid)
                        ->where('pr.patient_id', $patient->patientid)
                        ->whereIn('pr.patient_group_id',$diff_old_ids)
                        ->groupBy('p.id')
                        ->pluck('p.id')
                        ->toArray();

                    //终止未完成的计划任务
                    PatientPlan::query()
                        ->where('patient_id', $patient->patientid)
                        ->whereIn('status', [PatientPlan::STATUS_PENDING, PatientPlan::STATUS_RECEIVED])
                        ->whereIn('plan_id', $plan_ids)
                        ->update([
                            'status'     => PatientPlan::STATUS_GROUP,
                            'updated_by' => $this->admin_id
                        ]);
                }

                //获取现有的患者分组差集数据 新增此分类下计划数据
                $diff_new_ids = array_diff($request->group, $patient_group_ids);

                if ($diff_new_ids) {
                    array_walk($diff_new_ids, function ($group_id) use ($patient){
                        //调用自动生成计划任务
                        DB::statement("call pro_php_update_patient_group('$patient->patientid','$group_id')");
                    });
                }

            });

            return $this->ajaxReturn(['code' => 200, 'msg' => '操作成功']);
        }

        $groups = PatientGroup::query()
            ->where('followup_group_id', $this->followup_group_id)
            ->where('is_del', 0)
            ->pluck('name', 'id');
        return admin_view('schedule.group', compact('patient', 'groups'));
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