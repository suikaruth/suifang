<?php

/**
 * Created by PhpStorm.
 * User: Hex
 * Date: 2017/10/10
 * Time: 16:23
 */
namespace App\Observers;

use App\Http\Models\PatientPlan;
use App\Http\Models\PatientPlanLog;
use Illuminate\Support\Facades\Auth;

class PatientPlanObserver
{

    public function __construct()
    {

    }

    /**
     * 随访方式变化时，新增日志数据.
     * @param \App\Http\Models\PatientPlan $model
     */
    public function updated(PatientPlan $model)
    {
        if($model->isDirty('followup_mode')){
            PatientPlanLog::create([
                'patient_plan_id'    => $model->id,
                'val_before'         => PatientPlan::$modeMap[$model->getOriginal('followup_mode')],
                'val_after'          => PatientPlan::$modeMap[$model->followup_mode],
                'updated_field'      => 'followup_mode',
                'updated_by'         => Auth::id()
            ]);
        }

        if($model->isDirty('remark')){
            PatientPlanLog::create([
                'patient_plan_id'    => $model->id,
                'val_before'         => $model->getOriginal('remark'),
                'val_after'          => $model->remark,
                'updated_field'      => 'remark',
                'updated_by'         => Auth::id()
            ]);
        }
    }
}
