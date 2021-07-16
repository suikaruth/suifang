<?php

namespace App\Presenters;

use App\Http\Models\PatientPlan;

class PatientPlanActPresenter
{
    /**
     * 返回操作
     * @param  [type]     $patient_plan[患者计划数据]
     * @return [type]     [HTML]
     */
    public function getActHtml($patient_plan)
    {

        $actArr = [
            '查看详情' => route('schedule.show', ['patient_plan' => $patient_plan->id]),
            '删除' => route('schedule.delete', ['patient_plan' => $patient_plan->id]),
            '随访结果' => route('schedule.result', ['patient_plan' => $patient_plan->id]),
            '转电话随访' => route('schedule.change_mode', ['patient_plan' => $patient_plan->id]),
            '转微信随访' => route('schedule.change_mode', ['patient_plan' => $patient_plan->id]),
            '记录随访' => route('schedule.answer', ['patient_plan' => $patient_plan->id]),
            '变更时间' => route('schedule.change_time', ['patient_plan' => $patient_plan->id]),
            '再次提醒' => route('schedule.remind', ['patient_plan' => $patient_plan->id]),
        ];

        $html = <<<EOF
                       <div data-width="90%" data-height="90%"
                                               data-title="查看详情"
                                               data-url="{$actArr['查看详情']}"
                                               class="btn btn-sm btn-blue ajax-dialog">查看详情</div>         
EOF;

        //待反馈
        if ($patient_plan->status === PatientPlan::STATUS_PENDING) {

            if ($patient_plan->followup_mode === PatientPlan::MODE_TEL) {
                $html = <<<EOF
                       <div data-width="90%" data-height="90%"
                                               data-title="记录随访"
                                               data-url="{$actArr['记录随访']}"
                                               class="btn btn-sm btn-blue ajax-dialog">记录随访</div>         
EOF;

                $html .= <<<EOF
                       <div data-width="40%" data-height="40%"
                                               data-title="转微信随访"
                                               data-url="{$actArr['转微信随访']}"
                                               class="btn btn-sm btn-blue ajax-dialog">转微信随访</div>         
EOF;
            }

            if ($patient_plan->followup_mode === PatientPlan::MODE_WX) {
                $html .= <<<EOF
                       <div data-width="40%" data-height="40%"
                                               data-title="转电话随访"
                                               data-url="{$actArr['转电话随访']}"
                                               class="btn btn-sm btn-blue ajax-dialog">转电话随访</div>         
EOF;
                $html .= <<<EOF
                       <div data-width="90%" data-height="90%"
                                               data-title="再次提醒"
                                               data-url="{$actArr['再次提醒']}"
                                               class="btn btn-sm btn-blue ajax-dialog">再次提醒</div>         
EOF;

            }

            $html .= <<<EOF
                       <div data-width="40%" data-height="40%"
                                               data-title="删除"
                                               data-url="{$actArr['删除']}"
                                               class="btn btn-sm btn-blue ajax-dialog">删除</div>         
EOF;
            if($patient_plan->start_time >= now()){
                $html .= <<<EOF
                       <div data-width="50%" data-height="75%"
                                               data-title="随访时间变更"
                                               data-url="{$actArr['变更时间']}"
                                               class="btn btn-sm btn-blue ajax-dialog">变更时间</div>         
EOF;
            }

        }

        $html .= <<<EOF
                       <div data-width="70%" data-height="80%"
                                               data-title="随访结果"
                                               data-url="{$actArr['随访结果']}"
                                               class="btn btn-sm btn-blue ajax-dialog">随访结果</div>         
EOF;

        return $html;

    }

}