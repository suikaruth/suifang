@extends('backend.layouts.adminNoHead')
@section('css')
    <style>
        .verticalalign{
            vertical-align:middle!important;
        }
    </style>
@endsection
@section('content')
    <div class="box" style="border-top:0px;">
        <div class="box-body" style="margin-top: 0px;">
            <table  class="table table-bordered table-hover">
                <thead>
                <tr>
                    <th>所属科室</th>
                    <th>患者姓名</th>
                    <th>病案号</th>
                    <th>性别</th>
                    <th>年龄</th>
                    <th>计划名称</th>
                    <th>分派时间</th>
                    <th>随访表单</th>
                    <th>状态</th>
                    <th>随访方式</th>
                    <th>预计开始时间</th>
                    <th>预计结束时间</th>
                    <th>反馈时间</th>
                    <th>随访结果</th>
                    <th>操作</th>
                </tr>
                </thead>
                @if (count($list) > 0)
                    <tbody>
                    @foreach($list as $k => $v)
                        @foreach($v as $key => $val)
                        <tr>
                            @if($key==0)
                            <td class="verticalalign" rowspan="{{count($v)}}">{{$val->department_name}}</td>
                            <td class="verticalalign" rowspan="{{count($v)}}">{{$val->username}}</td>
                            <td class="verticalalign" rowspan="{{count($v)}}">{{$val->patientid}}</td>
                            <td class="verticalalign" rowspan="{{count($v)}}">@if($val->sex == 1) 男 @else 女 @endif</td>
                            <td class="verticalalign" rowspan="{{count($v)}}">{{$val->age}}</td>
                            @endif
                            <td>{{$val->plan_name}}</td>
                            <td>{{$val->created_at}}</td>
                            <td>{{$val->fromname}}</td>
                            <td>{{\App\Http\Models\PatientPlan::$statusMap[$val->status]}}</td>
                            <td>{{\App\Http\Models\PatientPlan::$modeMap[$val->followup_mode]}}</td>
                            <td>{{$val->start_time > 0 ? $val->start_time : ''}}</td>
                            <td>{{$val->end_time > 0 ? $val->end_time : ''}}</td>
                            <td>{{$val->finish_time > 0 ? $val->finish_time : ''}}</td>
                            <td>{{$val->result}}</td>
                            <td>
                                <button class="btn btn-default" onclick="checkDetail({{$val->id}});"><i class="fa fa-edit"></i> 查看详情</button>
                            </td>
                        </tr>
                        @endforeach
                    @endforeach
                    </tbody>
                @else
                    <tbody><tr class="odd"><td colspan="17" class="text-center" valign="top">无数据</td></tr></tbody>
                @endif
            </table>
        </div>
    </div>
    <script>
        /**
         * @author:logic
         * @param follow_plan_id
         * @desc: 详情事件
         */
        function checkDetail(follow_plan_id) {
            layer.open({
                type: 2,
                title: '随访详情',
                shadeClose: true,
                shade: 0.2,
                area: ['970px', '500px'],
                content: '/followup/schedule/show/'+follow_plan_id
            });
        }
    </script>
@endsection