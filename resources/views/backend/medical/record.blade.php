@extends('backend.layouts.admin')
@section('css')
    <style>
        .toolbar a {
            margin: 10px 10px 0px 10px;
        }

        .btn-lg {
            font-size: 14px;
        }

        .btn.btn-link {
            border: none !important;
            background: transparent none !important;
            color: #08c !important;
            text-shadow: none !important;
            box-shadow: none !important;
        }

        .input-group {
            width: 15%;
            margin: 5px 0px;
            text-align: center;
        }

        .input-group .form-control {
            border-top-left-radius: 5px;
            border-bottom-left-radius: 5px;
        }

        .input-group-btn .btn {
            border-top-right-radius: 5px;
            border-bottom-right-radius: 5px;
        }

        .page-sidebar {
            width: 16.5%;
            float: left;
            border: 1px solid #d2d6de;
            border-right: 0;
            border-top-left-radius: 5px;
            border-bottom-left-radius: 5px;
            height: auto;
        }

        .page-sidebar .sidebar-list {
            list-style: none;
            padding: 0;
        }

        .page-sidebar .sidebar-list li {
        }

        .page-sidebar .sidebar-list .active {
            background: #8977f6;
            color: white;
        }

        .page-sidebar .sidebar-list span {
            padding-left: 10px;
        }

        .page-sidebar .sidebar-list a {
            display: block;
            margin: 0;
            padding: 10px 0 5px 0;
            font-size: 12px;
            color: #737373;
        }

        .page-sidebar .sidebar-list a:hover {
            background: #8977f6;
            color: white;
        }

        .page-sidebar .sidebar-list a .item {
            height: 30px;
        }

        .page-sidebar .sidebar-list a .item::after {
            content: "";
            display: block;
            clear: both;
            height: 0;
        }

        .page-sidebar .sidebar-list a .item .left {
            float: left;
            width: 30px;
        }

        .page-sidebar .sidebar-list a .item .left > i {
            padding-left: 10px;
        }

        .page-sidebar .sidebar-list a .item .right {
            width: 100px;
            padding-left: 10px;
            float: left;
        }

        .page-sidebar .sidebar-list a .item .right > p {
            height: 15px;
            line-height: 15px;
            margin: 0 0 0 0 !important;

            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .page-content {
            border: 1px solid #d2d6de;
            border-top-right-radius: 5px;
            border-bottom-right-radius: 5px;
            padding: 15px;
            height: auto;
            overflow-y: auto;
        }

        .form-title {
            position: relative;
            display: block;
            padding: 8px 0;
            font-size: 15px;
            font-weight: 300;
            color: #262626;
            margin-bottom: 15px;
            float: left;
            width: 100%;
        }

        .btn-danger {
            background-color: #dd4b39 !important;
        }

        .title {
            border-left: 3px solid #8977f6 !important;
            color: #262626 !important;
            font-weight: bold !important;
            margin-bottom: 20px;
        }

        .title span {
            margin-left: 10px;
        }

    </style>
@endsection
@section('js')
@endsection
@section('content')
    <div class="box">
        <div class="box-header">
            <div class="searchbar">
                <form method="get">
                    @if($admin_id == 1)
                        {{--                        <div class="input-group">--}}
                        {{--                            <select name="hospital_id" id="hospital_id" class="form-control">--}}
                        {{--                                <option value="">请选择医院</option>--}}
                        {{--                                @foreach($hospitals as $hospital)--}}
                        {{--                                    <option value="{{$hospital['id']}}"--}}
                        {{--                                            @if($get['hospital_id'] == $hospital['id']) selected @endif>{{$hospital['hospital_name']}}</option>--}}
                        {{--                                @endforeach--}}
                        {{--                            </select>--}}
                        {{--                        </div>--}}
                    @endif

                    <div class="input-group">
                        <span class="add-on input-group-addon"><i
                                    class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                        <input type="text" style="width: 200px" name="start_time" id="start_time" class="form-control"
                               value="{{$get['start_time']}}" placeholder="请选择随访计划日期" autocomplete="off"/>
                    </div>

                    <div class="input-group">
                        <select name="followup_mode" id="followup_mode" class="form-control">
                            <option value="">请选择随访方式</option>
                            @foreach($modes as $k=>$mode)
                                <option value="{{$k}}"
                                        @if(isset($get['mode']) && $k == $get['mode']) selected @endif>{{$mode}}</option>
                            @endforeach
                        </select>
                    </div>

                    <button class="btn" type="submit"><i class="fa fa-search"></i> 搜 索</button>
                </form>

            </div>
        </div>
        <div class="box-body">
            <div class="page-sidebar">
                <form method="get">
{{--                    <div class="input-group">--}}
{{--                        <input type="text" name="name" id="name" style="min-width: 100px !important;margin-left: 10px;"--}}
{{--                               class="form-control" placeholder="患者名称" value="{{$get['name']}}">--}}
{{--                        <input type="hidden" name="hospital_id" value="{{$get['hospital_id']}}">--}}
{{--                        <input type="hidden" name="followup_mode" value="{{$get['followup_mode']}}">--}}
{{--                        <input type="hidden" name="patient_group_id" value="{{$get['patient_group_id']}}">--}}
{{--                        <input type="hidden" name="status" value="{{$get['status']}}">--}}
{{--                        <span class="input-group-btn">--}}
{{--                            <button type="submit" class="btn btn-flat"><i class="fa fa-search"></i></button>--}}
{{--                        </span>--}}
{{--                    </div>--}}
                </form>

                <ul class="sidebar-list">
                    @if (count($list) > 0)
                        @foreach($list as $vo)
                            <li>
                                <a href="?name={{$get['name']}}&patient_id={{$vo['id']}}&hospital_id={{$get['hospital_id']}}&followup_mode={{$get['followup_mode']}}&patient_group_id={{$$get['patient_group_id']}}&status={{$get['status']}}"
                                   @if($vo['id'] == $patient_id)class="active"@endif>
                                    <div class="item">
                                        <div class="left">
                                            @if($vo['sex'] ==1)
                                                <i class="fa fa-male fa-2x"></i>
                                            @else
                                                <i class="fa fa-female fa-2x"></i>
                                            @endif
                                        </div>
                                        <div class="right">
                                            <p>{{$vo['name']}}</p>
                                            <p>诊断：{{$vo['diagnosis']['ruyuan_zhengduan']}}</p>
                                        </div>
                                    </div>

                                </a>
                            </li>
                        @endforeach
                    @endif
                </ul>

                <div class="input-group text-center">
                    {{$list->render()}}
                </div>
            </div>
            <div class="col-md-10 page-content">
                <div class="title">
                    <span>{{$patient['name']}}基本信息</span>
                    @if($patient)
                        &nbsp;
                        <a href="javascript:void(0);" data-title="详细信息" data-width="90%" data-height="90%"
                           data-url="{{ route('patient.detail', ['patient' => $patient->id])}}"
                           class="btn btn-sm ajax-dialog">详细信息
                        </a>
                        &nbsp;
                        <a href="javascript:void(0);" data-title="编 辑" data-width="600px" data-height="400px"
                           data-url="{{ route('patient.edit', ['patient' => $patient->id])}}"
                           class="btn btn-sm ajax-dialog"><i class="fa fa-edit"></i> 编 辑
                        </a>
                    @endif
                    @if($patient['followup_status'] == 1)
                        &nbsp;
                        <a class="btn btn-sm btn-danger" href="javascript:void(0)"
                           onclick="over('{{$patient_id}}');"> 结束计划</a>
                    @endif
                </div>
                <table class="table table-bordered">
                    <tr>
                        <td>联系电话</td>
                        <td>{{$patient->phone}}</td>
                        <td>性别</td>
                        <td>{{\App\Http\Models\Patient::$sexMap[$patient->sex]}}</td>
                        <td>年龄</td>
                        <td>{{$patient->age}}</td>
                    </tr>
                    <tr>
                        <td>微信号</td>
                        <td>{{$patient->wechat}}</td>
                        <td>身份证号</td>
                        <td>{{$patient->id_card}}</td>
                        <td>出生日期</td>
                        <td>{{$patient->birth_day}}</td>
                    </tr>
                </table>
                <div class="title">
                    <span> 随访反馈</span>
                    &nbsp;&nbsp;
                    @if($patient['followup_status'] != 2 && $patient_id)
                        <a href="javascript:void(0);" data-title="添加随访表单" data-width="80%" data-height="80%"
                           data-url="{{ route('schedule.add', ['patient' => $patient->id])}}"
                           class="btn btn-sm ajax-dialog"><i class="fa fa-plus"></i> 添加随访表单
                        </a>
                    @endif
                </div>
                <table class="table table-bordered">
                    <tr>
                        <td>计划名称</td>
                        <td>分派时间</td>
                        <td>随访表单</td>
                        <td>状态</td>
                        <td>随访方式</td>
                        <td>计划开始时间</td>
                        <td>计划结束时间</td>
                        <td>实际完成时间</td>
                        <td>随访结果</td>
                        <td>随访结果备注</td>
                        <td>操作</td>
                    </tr>
                    @foreach($suifangs as $suifang)
                        <tr>
                            <td style="display:block;width:100px;border-bottom:0;border-right:0;word-break:keep-all;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                {{$suifang->plan->name}}
                            </td>
                            <td>{{formatTime($suifang->created_at)}}</td>
                            <td>{{$suifang->followup->name}}</td>
                            <td>{{\App\Http\Models\PatientPlan::$stateMap[$suifang->status]}}</td>
                            <td>{{\App\Http\Models\PatientPlan::$modeMap[$suifang->followup_mode]}}</td>
                            <td>{{formatTime($suifang->start_time)}}</td>
                            <td>{{formatTime($suifang->end_time)}}</td>
                            <td>{{formatTime($suifang->finish_time)}}</td>
                            <td>{{$suifang->result}}</td>
                            <td>{{$suifang->remark}}</td>
                            <td>
                                @inject('act', 'App\Presenters\PatientPlanActPresenter')
                                {!!$act->getActHtml($suifang)!!}
{{--                                <a href="javascript:void(0)" data-width="90%" data-height="90%" data-title="随访详情"--}}
{{--                                   data-url="{{ route('schedule.show', ['patient_plan' => $suifang->id])}}"--}}
{{--                                   class="btn btn-sm ajax-dialog">详情</a>--}}

{{--                                @if($suifang['status'] == 1)--}}
{{--                                    <a href="{{ route('schedule.delete', ['id' => $suifang->id,'patient_id' => $patient_id])}}"--}}
{{--                                       class="btn btn-sm confirm ajax-get">--}}
{{--                                        <i class="fa fa-trash-o"></i>删除--}}
{{--                                    </a>--}}
{{--                                @endif--}}

{{--                                <a href="javascript:void(0)" data-width="90%" data-height="90%" data-title="随访结果"--}}
{{--                                   data-url="{{ route('schedule.edit', ['patient_plan' => $suifang->id])}}"--}}
{{--                                   class="btn btn-sm ajax-dialog">随访结果</a>--}}

{{--                                @if($suifang['followup_mode'] == 1)--}}
{{--                                <a href="javascript:void(0)" data-width="90%" data-height="90%" data-title="随访详情"--}}
{{--                                   data-url="{{ route('schedule.edit', ['patient_plan' => $suifang->id])}}"--}}
{{--                                   class="btn btn-sm ajax-dialog">转电话随访</a>--}}
{{--                                @endif--}}

                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
        <div class="box-footer clearfix text-center">
        </div>
    </div>
    <script type="text/javascript">
        $(function () {
            $("#hospital_id").change(function () {
                var dataList = [];
                $.ajax({
                    type: "get",
                    url: "/followup/ajax/getFollowupGroup",
                    data: {
                        hospital_id: $("#hospital_id").val(),
                    },
                    dataType: "json",
                    async: false,
                    contentType: "application/json",
                    success: function (data) {
                        dataList = data;
                    },
                    error: function (data) {

                    }
                });
                $("#followup_mode").empty();
                $("#followup_mode").select2({
                    data: dataList,
                    placeholder: '请选择随访组',//默认文字提示
                    language: "zh-CN",//汉化
                    allowClear: true//允许清空
                })
                $("#patient_group_id").empty();
                $("#patient_group_id").select2({
                    data: [],
                    placeholder: '请选择患者分组',//默认文字提示
                    language: "zh-CN",//汉化
                    allowClear: true//允许清空
                })
            });

            $("#followup_mode").change(function () {
                var dataList = [];
                $.ajax({
                    type: "get",
                    url: "/followup/patient/medicalrecord",
                    data: {
                        op_type: 1,
                        followup_mode: $("#followup_mode").val(),
                    },
                    dataType: "json",
                    async: false,
                    contentType: "application/json",
                    success: function (data) {
                        dataList = data;
                    },
                    error: function (data) {

                    }
                });
                $("#patient_group_id").empty();
                $("#patient_group_id").select2({
                    data: dataList,
                    placeholder: '请选择',//默认文字提示
                    language: "zh-CN",//汉化
                    allowClear: true//允许清空
                })
            });

            // $('#start_time').daterangepicker({
            //     singleDatePicker:true,
            //     showDropdowns:false,
            // }, function(start, end, label) {
            //     console.log(start.toISOString(), end.toISOString(), label);
            // });

            var option = {
                startDate: new Date(),
                singleDatePicker: true,
                timePicker: true,
                timePickerIncrement: 1,
                timePicker12Hour: false,
                format: 'YYYY-MM-DD',
            };
            $('#start_time').daterangepicker(option, function (start, end, label) {
                $('#start_time').html(start.format('YYYY-MM-DD'));
            });

            $("#tizheng_time").select2();
            $("#tizheng_time").change(function () {
                $.get('/followup/patient/gettizheng', {
                    patient_id: '{{$patient_id}}',
                    tizheng_time: $("#tizheng_time").val()
                }, function (res) {
                    $(".tizheng_item").remove();
                    res.data.map(function (item) {
                        if (item.realdata == null)
                            item.realdata = '无';
                        $("<tr class='tizheng_item'>"
                            + "<td>" + item.type + "</td>"
                            + "<td>" + item.name + "</td>"
                            + "<td>" + item.realdata + "</td>"
                            + "<td>" + item.unit + "</td>"
                            + "</tr>").appendTo($("#tizheng tbody"));
                    });
                })
            })

            function over(patient_id) {
                layer.confirm("确定要结束吗？", function () {
                    $.get('/followup/patient/over', {patient_id: patient_id}, function (res) {
                        layer.msg(res.msg, {icon: 1});
                        window.location.reload();
                    })
                });

            }
        });
    </script>
@endsection