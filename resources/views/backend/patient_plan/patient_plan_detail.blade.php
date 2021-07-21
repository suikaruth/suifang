@extends('backend.layouts.adminNoHead')
@section('css')
    <style>
        .toolbar {
            position: relative;
            display: block;
            padding: 20px;
            border-bottom: 1px solid #e6eaef;
            float: left;
            width: 100%;
        }
        .form-title {
            position: relative;
            display: block;
            border-left: 3px solid #8977f6;
            font-size: 18px;
            color: #303133;
            margin: 20px 0px;
            padding-left: 10px;
            float: left;
            width: 100%;
        }
        span {
            word-wrap: break-word;
        }
        tbody>tr>th {
            font-weight: normal;
        }
        thead>tr>th {
            text-align: center;
        }
        span {
            word-wrap: break-word;
        }
        .btn {
            display: inline-block;
            margin-bottom: 0;
            font-weight: 400;
            text-align: center;
            white-space: nowrap;
            vertical-align: middle;
            touch-action: manipulation;
            cursor: pointer;
            border-radius: 3px;
            box-shadow: none;
            border: 1px solid transparent;
            background: #8977f6;
            color: #fff;
        }
        .btn:focus, .btn:hover {
            color: #fff;
            text-decoration: none;
        }
        .table thead tr {
            background-color: #f5f7fa;
        }
        .form-group {
            float: left;
            width: 100%;
        }
    </style>
@endsection
@section('js')
@endsection
@section('content')
    <div>
        <div class="toolbar">
            @if($plan_id && $info['status']==0)
                <a class="btn edit" data-id="{{$info['id']}}"><i class="fa fa-edit"></i> 分 派</a>
            @endif
        </div>
        <div class="form-title">
            <span>基本信息</span>
        </div>
        <div class="col-md-12 form-group">
            <ul class="col-md-12 form-group" style="font-size: 14px;color: #909399;">
                <li class="col-md-6">
                    <label >计划名称：<span style="color: #303133">@if($plan_id){{$info['name']}}@endif</span></label>
                </li>
                <li class="col-md-6">
                    <label >状态：<span style="color: #303133">@if($plan_id){{$status_array[$info['status']]}}@endif</span></label>
                </li>
                @if($admin_id == 1)
                    <li class="col-md-6">
                        <label>所属医院：<span style="color: #303133">@if($plan_id){{$info['hospital']['hospital_name']}}@endif</span></label>
                    </li>
                @endif
                <li class="col-md-6">
                    <label>所属随访组：<span style="color: #303133">@if($plan_id){{$info['followup_group']}}@endif</span></label>
                </li>
                <li class="col-md-6">
                    <label>患者分组：<span style="color: #303133">@if($plan_id){{$info['patient_group']}}@endif</span></label>
                </li>
            </ul>
        </div>
        <div class="form-title">
            <span>已分派患者<span style="font-size: 14px;">(只展示计划未停用患者)</span></span>
        </div>
        <div class="col-md-12 form-group"  style="padding: 0px;display: table;width: 100%;">
            <table  class="table table-bordered table-hover">
                <thead>
                <tr>
                    <th>患者分组</th>
                    <th>姓名</th>
                    <th>住院号</th>
                    <th>性别</th>
                    <th>年龄</th>
                    <th>科室</th>
                    <th>入院诊断</th>
                    <th>入院日期</th>
                    <th>出院日期</th>
                    <th>电话</th>
{{--                    <th>微信号</th>--}}
                </tr>
                </thead>
                @if (count($patientPlanList) > 0)
                <tbody>
                @foreach($patientPlanList as $vo)
                <tr>
                    <th>{{$vo['patient_group_name']}}</th>
                    <th>{{$vo['patient']['name']}}</th>
                    <th>{{$vo['patient']['zhuyuan_num']}}</th>
                    <th>@if ($vo['patient']['sex'] ==1 ) 男 @elseif ($vo['patient']['sex'] == 2) 女 @endif</th>
                    <th>{{$vo['patient']['age']}}</th>
                    <th>{{$vo['patient']['department_name']}}</th>
                    <th>{{$vo['diagnosis']['ruyuan_zhengduan']}}</th>
                    <th>{{$vo['diagnosis']['ruyuan_time']}}</th>
                    <th>{{$vo['diagnosis']['chuyuan_time']}}</th>
                    <th>{{$vo['patient']['phone']}}</th>
{{--                    <th>{{$vo['patient']['wechat']}}</th>--}}
                </tr>
                @endforeach

                </tbody>
                @endif
            </table>
            <div class="clearfix text-center">
                {!! $patientPlanList->appends(['plan_id' => $plan_id])->render() !!}
            </div>
        </div>

    </div>
        <script>
            $('.edit').click(function () {
                var id = $(this).attr('data-id');
                var hospital_id = '{{$info['hospital_id']}}';
                var department_id = '{{$info['department_id']}}';
                layer.open({
                    type: 2,
                    title: '计划分派',
                    shadeClose: false,
                    shade: 0.3,
                    area: ['80%', '80%'],
                    content: '/followup/patient_plan/edit?id='+id+'&hospital_id='+hospital_id+'&department_id='+department_id,
                    btn: ['确定','关闭'],
                    yes: function (index, layero) {
                        var iframeWin = window[layero.find('iframe')[0]['name']];
                        var patient_id_disabled = iframeWin.$('#patient_id_disabled').val();
                        var patient_id_enabled = iframeWin.$('#patient_id_enabled').val();
                        $.ajax({
                            url: "/followup/patient_plan/edit",
                            type: "post",
                            data: {patient_id_disabled:patient_id_disabled,patient_id_enabled: patient_id_enabled,plan_id:id},
                            success: function (data) {
                                if (data['code']==200){
                                    parent.layer.msg(data['msg'],{time:2000},function () {
                                        window.location.reload();
                                    });
                                }else {
                                    parent.layer.msg(data['msg']);
                                }
                            }
                        });
                    }
                });
            });
        </script>
@endsection