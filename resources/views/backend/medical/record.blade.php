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

        tbody td{
            text-align: center;
        }
        .table-plan{
            width:99%;
            padding: 0!important;
            overflow: auto;
        }
        .table-plan table tr th:nth-last-child(2), .table-plan table tr td:nth-last-child(2) {
            padding-right: 10px;
        }
        .table-plan td:last-child,.table-plan th:last-child {
            position: sticky;
            right: 0;
            z-index: 1;
            background-color: #e0eaf7;
        }
        .btn-blue{
            background: #3c8dbc!important;
        }
        .act {
            display: flex;
            flex-flow: row wrap;
            width: 160px;
        }

        .act>div{
            width: 75px;
            margin-bottom: 2px;
            margin-right: 2px;
            padding: 2px 0;
            text-align: center;
            color: #fff;
            font-size: 12px;
            border-radius: 5px;
            cursor: pointer;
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
                        <input type="text" style="width: 200px" name="start_time" id="start_time"
                               class="form-control"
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
                    <div class="input-group">
                        <select name="followup_mode" id="followup_mode" class="form-control">
                            <option value="">请选择随访方式</option>
                            @foreach(\App\Http\Models\PatientPlan::$modeMap as $k=>$mode)
                                <option value="{{$k}}"
                                        @if(isset($get['mode']) && $k == $get['mode']) selected @endif>{{$mode}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-group">
                        <select name="followup_mode" id="followup_mode" class="form-control">
                            <option value="">请选择状态</option>
                            @foreach(\App\Http\Models\PatientPlan::$statusMap as $k=>$status)
                                <option value="{{$status}}"
                                        @if(isset($get['status']) && $k == $get['status']) selected @endif>{{$status}}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn" type="submit"><i class="fa fa-search"></i> 搜 索</button>
                </form>
            </div>
        </div>
        <div class="box-body">
            <div class="page-sidebar">
                <ul class="sidebar-list">
                    @if (count($list) > 0)
                        @foreach($list as $vo)
                            <li>
                                <a href="?name={{$get['name']}}&patient_id={{$vo['patientid']}}&hospital_id={{$get['hospital_id']}}&followup_mode={{$get['followup_mode']}}&patient_group_id={{$$get['patient_group_id']}}&status={{$get['status']}}"
                                   @if($vo['patientid'] == $patient_id)class="active"@endif>
                                    <div class="item">
                                        <div class="left">
                                            <i class="fa @if($vo['sex'] ==1) fa-male @else fa-female @endif fa-2x"></i>
                                        </div>
                                        <div class="right">
                                            <p>{{$vo['name']}}</p>
                                            <p>{{implode(',',array_pluck($vo->followupgroup,'name'))}}</p>
                                        </div>
                                    </div>
                                </a>
                            </li>
                        @endforeach
                    @endif
                </ul>
            </div>
            <div class="col-md-10 page-content">
                <div class="title">
                    <span>{{$patient['name']}}基本信息</span>
                    @if($patient)
                        &nbsp;
                        <a href="javascript:void(0);" data-title="详细信息" data-width="90%" data-height="90%"
                           data-url="{{ route('patient.detail', ['patient' => $patient->patientid])}}"
                           class="btn btn-sm ajax-dialog">详细信息
                        </a>
                        &nbsp;
                        <a href="javascript:void(0);" data-title="编辑" data-width="600px" data-height="400px"
                           data-url="{{ route('patient.edit', ['patient' => $patient->patientid])}}"
                           class="btn btn-sm ajax-dialog"><i class="fa fa-edit"></i>编辑
                        </a>
                    @endif
                </div>
                <table class="table table-bordered">
                    <tr>
                        <td>所属医院</td>
                        <td>{{$patient->hospital->hospital_name}}</td>
                        <td>所属科室</td>
                        <td>{{$patient->department->name}}</td>
                        <td>所属随访组</td>
                        <td>{{implode(',',array_pluck($patient->followupgroup,'name'))}}</td>
                    </tr>
                    <tr>
                        <td>患者分组</td>
                        <td>{{$patient->phone}}</td>
                        <td>住院号</td>
                        <td>{{$patient->diagnosis->zhuyuan_num}}</td>
                        <td>性别</td>
                        <td>{{\App\Http\Models\Patient::$sexMap[$patient->sex]}}</td>
                    </tr>
                    <tr>
                        <td>年龄</td>
                        <td>{{$patient->age}}</td>
                        <td>身份证号</td>
                        <td>{{$patient->id_card}}</td>
                        <td>出生日期</td>
                        <td>{{$patient->birth_day}}</td>
                    </tr>
                </table>
                <div class="title">
                    <span>随访反馈</span>
                    &nbsp;&nbsp;
                    @if($patient['followup_status'] != 2 && $patient_id)
                        <a href="javascript:void(0);" data-title="添加随访表单" data-width="70%" data-height="70%"
                           data-url="{{ route('schedule.add', ['patient' => $patient->patientid])}}"
                           class="btn btn-sm ajax-dialog"><i class="fa fa-plus"></i>添加随访表单
                        </a>
                    @endif
                    <a href="javascript:void(0);" data-title="转随访方式" data-width="50%" data-height="50%"
                       data-url="{{ route('schedule.batch_change', ['patient' => $patient->patientid])}}"
                       class="btn btn-sm btn-blue ajax-dialog">批量转换随访方式
                    </a>
                </div>
                <div class="table-plan">
                    <table class="table table-bordered table-hover text-nowrap" >
                        <thead>
                        <tr>
                            <th>计划名称</th>
                            <th>分派时间</th>
                            <th>随访表单</th>
                            <th>状态</th>
                            <th>随访方式</th>
                            <th>计划开始时间</th>
                            <th>计划结束时间</th>
                            <th>实际完成时间</th>
                            <th>随访结果</th>
                            <th>随访结果备注</th>
                            <th>操作</th>
                        </tr>
                        </thead>
                        @if (!empty($suifangs))
                            <tbody>
                            @foreach($suifangs as $suifang)
                                <tr>
                                    <td style="display:block;width:100px;border-bottom:0;border-right:0;word-break:keep-all;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                        {{$suifang->plan->name}}
                                    </td>
                                    <td>{{formatDate($suifang->created_at)}}</td>
                                    <td>{{$suifang->followup->name}}</td>
                                    <td>{{\App\Http\Models\PatientPlan::$statusMap[$suifang->status]}}</td>
                                    <td>{{\App\Http\Models\PatientPlan::$modeMap[$suifang->followup_mode]}}</td>
                                    <td>{{formatDate($suifang->start_time)}}</td>
                                    <td>{{formatDate($suifang->end_time)}}</td>
                                    <td>{{formatDate($suifang->finish_time)}}</td>
                                    <td>{{$suifang->result}}</td>
                                    <td>{{$suifang->remark}}</td>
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
                                <td colspan="11" class="text-center" valign="top">无数据</td>
                            </tr>
                            </tbody>
                        @endif
                    </table>
                </div>
            </div>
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

            var option = {
                startDate: new Date(),
                singleDatePicker: true,
                timePicker: false,
                timePickerIncrement: 1,
                timePicker12Hour: false,
                format: 'YYYY-MM-DD',
            };
            $('#start_time').daterangepicker(option, function (start, end, label) {
                $('#start_time').html(start.format('YYYY-MM-DD'));
            });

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