<div class="title">
    <span>{{$patient['name']}}基本信息</span>
    &nbsp;
    <a href="javascript:void(0);" data-title="详细信息-{{$patient->name}}" data-width="95%" data-height="95%"
       data-url="{{ route('patient.detail', ['patient' => $patient->patientid])}}"
       class="btn btn-sm ajax-dialog">详细信息
    </a>
    &nbsp;
    <a href="javascript:void(0);" data-title="编辑" data-width="70%" data-height="85%"
       data-url="{{ route('medical.edit', ['patient' => $patient->patientid])}}"
       class="btn btn-sm ajax-dialog"><i class="fa fa-edit"></i>编辑
    </a>
</div>
<table class="table table-bordered">
    <tr>
        <td>所属医院</td>
        <td>{{$patient->hospital->hospital_name}}</td>
        <td>所属科室</td>
        <td>{{$patient->department->name}}</td>
        <td>联系电话</td>
        <td>{{$patient->phone}}</td>
    </tr>
    <tr>
        <td>年龄</td>
        <td>{{$patient->age}}</td>
        <td>性别</td>
        <td>{{\App\Http\Models\Patient::$sexMap[$patient->sex]}}</td>
        <td>文化程度</td>
        <td>{{$patient->xueli}}</td>
    </tr>
    <tr>
        <td>身份证号</td>
        <td>{{$patient->id_card}}</td>
        <td>家庭住址</td>
        <td colspan="3">{{$patient->dizhi}}</td>
    </tr>
    <tr>
        <td>所属随访组</td>
        <td colspan="5">{{$patient->followupgroup?implode(',',array_pluck($patient->followupgroup,'name')):''}}</td>
    </tr>
    <tr>
        <td>患者分组</td>
        <td colspan="5">{{$patient->patientgroup?implode(',',array_pluck($patient->patientgroup,'name')):''}}</td>
    </tr>
    <tr>
        <td>出院时间</td>
        <td>{{$patient->diagnosis->chuyuan_time}}</td>
        <td>手术时间</td>
        <td>{{$patient->shoushu->star_time}}</td>
        <td>手术名称</td>
        <td>{{$patient->shoushu->shoushumingcheng}}</td>
    </tr>
    <tr>
        <td>放疗时间</td>
        <td>{{$patient->diagnosis->fangliao_time}}</td>
        <td>化疗时间</td>
        <td>{{$patient->diagnosis->hualiao_time}}</td>
        <td>主管医生</td>
        <td>{{$patient->diagnosis->doctor}}</td>
    </tr>
</table>
<div class="title">
    <span>随访反馈</span>&nbsp;&nbsp;
    @if($patient['followup_status'] != 2 && $patient_id)
        <a href="javascript:void(0);" data-title="添加随访计划" data-width="50%" data-height="75%"
           data-url="{{ route('schedule.add', ['patient' => $patient->patientid])}}"
           class="btn btn-sm ajax-dialog"><i class="fa fa-plus"></i>添加随访计划
        </a>
    @endif
    <a href="javascript:void(0);" data-title="转随访方式" data-width="55%" data-height="55%"
       data-url="{{ route('schedule.batch_change', ['patient' => $patient->patientid])}}"
       class="btn btn-sm ajax-dialog">批量转换随访方式
    </a>
</div>
<div class="table-plan">
    <table class="table table-bordered table-hover text-nowrap">
        <thead>
        <tr>
            <th></th>
            <th>随访组</th>
            <th>随访表单</th>
            <th>状态</th>
            <th>随访方式</th>
            <th>预计开始时间</th>
            <th>预计结束时间</th>
            <th>反馈时间</th>
            <th>随访结果</th>
            <th>随访结果备注</th>
            <th>计划名称</th>
            <th>分派时间</th>
            <th>操作</th>
        </tr>
        </thead>
        @if (!empty($suifangs))
            <tbody>
            @foreach($suifangs as $suifang)
                <tr>
                    <td>
                        @if(formatDate($suifang->start_time) <= now()->toDateString() && formatDate($suifang->end_time) >= now()->toDateString() )
                            <img class="today" src="{{asset('followup/img/today.png')}}">
                        @endif
                    </td>
                    @if($suifang->followup_group_id)
                        <td title="{{$suifang->group->name}}">{{$suifang->group->name}}</td>
                    @else
                        <td title="{{$suifang->plan->group->name}}">{{$suifang->plan->group->name}}</td>
                    @endif
                    <td class="text-br" title="{{$suifang->followup->name}}">{{$suifang->followup->name}}</td>
                    <td>{{\App\Http\Models\PatientPlan::$statusMap[$suifang->status]}}</td>
                    <td>
                        @if(count($suifang->planlogs)>0)
                            @foreach($suifang->planlogs as $log)
                                @if ($loop->first)
                                    <span>{{$log->val_before}}</span></br>
                                @endif
                                <span>-{{$log->val_after}}</span></br>
                            @endforeach
                        @else
                            {{\App\Http\Models\PatientPlan::$modeMap[$suifang->followup_mode]}}
                        @endif
                    </td>
                    <td>{{formatDate($suifang->start_time)}}</td>
                    <td>{{formatDate($suifang->end_time)}}</td>
                    <td>{{formatDate($suifang->finish_time)}}</td>
                    <td>{{$suifang->result}}</td>
                    <td>{{$suifang->remark}}</td>
                    <td class="text-br" title="{{$suifang->plan->name}}">
                        {{$suifang->plan->name}}
                    </td>
                    <td>{{formatDate($suifang->created_at)}}</td>
                    <td>
                        <div class="act">
                            @inject('act', 'App\Presenters\PatientPlanActPresenter')
                            {!!$act->getActHtml($suifang)!!}
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        @else
            <tbody>
            <tr class="odd">
                <td colspan="12" class="text-center" valign="top">无数据</td>
            </tr>
            </tbody>
        @endif
    </table>
</div>
<script>
    $(document).on("click", ".ajax-dialog-remind", function () {
        $.post($(this).data('url'), {}, function (res) {
            layer.msg("已成功发送提醒消息给患者！", {icon: 1});
        }, 'json');
    });
</script>