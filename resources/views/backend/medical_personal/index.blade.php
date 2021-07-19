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

        .input-group select {
            min-width: 160px !important;
        }

        .table-plan {
            width: 99%;
            padding: 0 !important;
            overflow: auto;
        }

        .table-plan table tr th:nth-last-child(2), .table-plan table tr td:nth-last-child(2) {
            padding-right: 10px;
        }

        .table-plan td:last-child, .table-plan th:last-child {
            position: sticky;
            right: 0;
            z-index: 1;
            background-color: #f5f7fa;
        }

        .btn-blue {
            background: #3c8dbc !important;
        }

        .act {
            display: flex;
            flex-flow: row wrap;
            width: 160px;
            justify-content: center;
        }

        .act > div {
            /*width: 70px;*/
            margin-bottom: 2px;
            margin-right: 2px;
            padding: 2px 5px;
            text-align: center;
            font-size: 12px;
            border-radius: 5px;
            color: #398df5;
            cursor: pointer;
        }

        .input-group select {
            min-width: 160px !important;
        }

        .page-sidebar p > i {
            font-style: normal;
            color: red;
        }

        .item {
            display: flex;
        }

        .ajax-disable {
            color: #7d7a7a !important;
            cursor: auto !important;
        }

        .page-sidebar .sidebar-list a .item .right {
            width: 60px !important;
        }

        .select2-container--default .select2-selection--single{
            border-radius:4px!important;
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
                        <div class="input-group">
                            <select name="hospital_id" id="hospital_id" class="form-control">
                                <option value="">请选择医院</option>
                                @foreach($hospitals as $hospital)
                                    <option value="{{$hospital['id']}}"
                                            @if($get['hospital_id'] == $hospital['id']) selected @endif>{{$hospital['hospital_name']}}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div class="input-group">
                        <select name="department_id" id="department_id" class="form-control">
                            <option value="">请选择科室</option>
                            @foreach($deps as $dep)
                                <option value="{{$dep['depart_id']}}" @if($get['department_id'] == $dep['depart_id']) selected @endif>{{$dep['name']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-group">
                        <select name="followup_group_id" id="followup_group_id" class="form-control">
                            <option value="">请选择随访组</option>
                            @foreach($groups as $group)
                                <option value="{{$group['id']}}"
                                        @if($get['followup_group_id'] == $group['id']  ) selected @endif>{{$group['name']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-group">
                        <select name="patient_group_id" id="patient_group_id" class="form-control">
                            <option value="">请选择患者分组</option>
                            @foreach($patientgroups as $patientgroup)
                                <option value="{{$patientgroup['id']}}"
                                        @if($get['patient_group_id'] == $patientgroup['id']) selected @endif>{{$patientgroup['name']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-group">
                        <select name="status" id="status" class="form-control">
                            <option value="">请选择计划状态</option>
                            @foreach(\App\Http\Models\PatientPlan::$statusMap as $k=>$status)
                                <option value="{{$k}}"
                                        @if(isset($get['status']) && $k == $get['status']) selected @endif>{{$status}}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn" type="submit"><i class="fa fa-search"></i>搜索</button>
                </form>
            </div>
        </div>
        <div class="box-body">
            <div class="page-sidebar">
                <form method="get">
                    <div class="input-group">
                        <input type="text" name="name" id="name" style="min-width: 100px !important;margin-left: 10px;"
                               class="form-control" placeholder="患者名称" value="{{$get['name']}}">
                        <input type="hidden" name="hospital_id" value="{{$get['hospital_id']}}">
                        <input type="hidden" name="department_id" value="{{$get['department_id']}}">
                        <input type="hidden" name="followup_group_id" value="{{$get['followup_group_id']}}">
                        <input type="hidden" name="patient_group_id" value="{{$get['patient_group_id']}}">
                        <input type="hidden" name="status" value="{{$get['status']}}">
                        <span class="input-group-btn">
                            <button type="submit" class="btn btn-flat"><i class="fa fa-search"></i></button>
                        </span>
                    </div>
                </form>
                <ul class="sidebar-list">
                    @if (count($list) > 0)
                        @foreach($list as $vo)
                            <li>
                                <a href="?name={{$get['name']}}&patient_id={{$vo['patientid']}}&hospital_id={{$get['hospital_id']}}&followup_group_id={{$get['followup_group_id']}}&patient_group_id={{$get['patient_group_id']}}&status={{$get['status']}}"
                                   @if($vo['patientid'] == $patient_id)class="active"@endif>
                                    <div class="item">
                                        <div class="left">
                                            <i class="fa @if($vo['sex'] ==1) fa-male @else fa-female @endif fa-2x"></i>
                                        </div>
                                        <div class="right">
                                            <p>{{$vo['name']}}</p>
                                            <p>{{implode(',',array_pluck($vo['followupgroup'],'name'))}}</p>
                                        </div>
                                        <div class="right" style="margin-right: 5px">
                                                <span data-title="变更患者分组" data-width="60%" data-height="70%"
                                                      style="padding: 5px!important;"
                                                      data-url="{{ route('schedule.change_group', ['patient' => $vo['patientid']])}}"
                                                      class="btn btn-sm btn-blue ajax-dialog">变更分组
                                                </span>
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
                    &nbsp;
                    <a href="javascript:void(0);" data-title="详细信息" data-width="90%" data-height="90%"
                       data-url="{{ route('patient.detail', ['patient' => $patient->patientid])}}"
                       class="btn btn-sm ajax-dialog">详细信息
                    </a>
                    &nbsp;
                    <a href="javascript:void(0);" data-title="编辑" data-width="70%" data-height="60%"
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
                        <td>所属随访组</td>
                        <td>{{$patient->followupgroup?implode(',',array_pluck($patient->followupgroup,'name')):''}}</td>
                    </tr>
                    <tr>
                        <td>患者分组</td>
                        <td>{{$patient->patientgroup?implode(',',array_pluck($patient->patientgroup,'name')):''}}</td>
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
                    <span>随访反馈</span>&nbsp;&nbsp;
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
                    <table class="table table-bordered table-hover text-nowrap">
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
                                    <td>  @if(count($suifang->planlogs)>0)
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

                {{--                <div class="title"><span>体征详情</span></div>--}}
                {{--                <table class="table table-bordered" id="tizheng">--}}
                {{--                    <tr>--}}
                {{--                        <td colspan="4">--}}
                {{--                            <select name="tizheng_time" id="tizheng_time" class="form-control" style="width: 200px;">--}}
                {{--                                @if($dates)--}}
                {{--                                    @foreach($dates as $date)--}}
                {{--                                        <option value="{{$date}}">{{$date}}</option>--}}
                {{--                                    @endforeach--}}
                {{--                                @endif--}}
                {{--                            </select>--}}
                {{--                        </td>--}}
                {{--                    </tr>--}}
                {{--                    <tr>--}}
                {{--                        <td>测量方式</td>--}}
                {{--                        <td>类别名称</td>--}}
                {{--                        <td>实际记录</td>--}}
                {{--                        <td>单位</td>--}}
                {{--                    </tr>--}}
                {{--                    @if($bodysigndics)--}}
                {{--                        @foreach($bodysigndics as $bodysigndic)--}}
                {{--                            <tr class="tizheng_item">--}}
                {{--                                <td>{{$bodysigndic['type']}}</td>--}}
                {{--                                <td>{{$bodysigndic['name']}} </td>--}}
                {{--                                <td>{{$bodysigndic['realdata']}}</td>--}}
                {{--                                <td>{{$bodysigndic['unit']}} </td>--}}
                {{--                            </tr>--}}
                {{--                        @endforeach--}}
                {{--                    @endif--}}
                {{--                </table>--}}
            </div>
        </div>
        <!-- /.box-body -->
        <div class="box-footer clearfix text-center">
        </div>
    </div>
    <script type="text/javascript">
        $("#deaprtment_id").select2();
        $("#followup_group_id").select2();
        $("#patient_group_id").select2();
        $("#status").select2();

        $("#hospital_id").change(function () {
            var dataList = [];
            $.ajax({
                type: "get",
                url: "/followup/ajax/getDepartment",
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
            $("#deaprtment_id").empty();
            $("#deaprtment_id").select2({
                data: dataList,
                placeholder: '请选择科室',//默认文字提示
                language: "zh-CN",//汉化
                allowClear: true//允许清空
            })

            $("#followup_group_id").empty();
            $("#followup_group_id").select2({
                data: [],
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

        $("#deaprtment_id").change(function () {
            var dataList = [];
            $.ajax({
                type: "get",
                url: "/followup/ajax/getFollowupGroup",
                data: {
                    hospital_id: $("#hospital_id").val(),
                    department_id: $("#department_id").val(),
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

            $("#followup_group_id").empty();
            $("#followup_group_id").select2({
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

        $("#followup_group_id").change(function () {
            var dataList = [];
            $.ajax({
                type: "get",
                url: "/followup/patient/medicalrecord",
                data: {
                    op_type: 1,
                    followup_group_id: $("#followup_group_id").val(),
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

    </script>
@endsection