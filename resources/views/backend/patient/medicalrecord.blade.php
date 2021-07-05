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
                            @foreach($mp_status as $key=> $status_name)
                                <option value="{{$key}}"
                                        @if($get['status'] == $key && $get['status'] != '') selected @endif>{{$status_name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn" type="submit"><i class="fa fa-search"></i> 搜 索</button>
                </form>
                <script type="text/javascript">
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
                </script>
            </div>
        </div>
        <div class="box-body">
            <div class="page-sidebar">
                <form method="get">
                    <div class="input-group">
                        <input type="text" name="name" id="name" style="min-width: 100px !important;margin-left: 10px;"
                               class="form-control" placeholder="患者名称" value="{{$get['name']}}">
                        <input type="hidden" name="hospital_id" value="{{$get['hospital_id']}}">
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
                                <a href="?name={{$get['name']}}&patient_id={{$vo['id']}}&hospital_id={{$get['hospital_id']}}&followup_group_id={{$get['followup_group_id']}}&patient_group_id={{$$get['patient_group_id']}}&status={{$get['status']}}"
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
                                            <p>{{$vo['name']}}({{$vo['age']}})</p>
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
                    <span>{{$info['name']}}基本信息</span>
                        @if($info)
                            &nbsp; 
                            <a href="javascript:void(0);" data-title="编 辑" data-width="600px"
                               data-height="400px"
                               data-url="{{url('/followup/'.$CONTROLLER_NAME.'/edit',['id'=>$info->id])}}"
                               class="btn btn-sm ajax-dialog">
                                <i class="fa fa-edit"></i> 编 辑
                            </a>
                            &nbsp;
                            <a href="javascript:void(0);" data-title="留言" data-width="80%" data-height="80%"
                               data-url="{{url('/followup/'.$CONTROLLER_NAME.'/batchsendmessage?patient_ids='.$patient_id)}}"
                               class="btn btn-sm ajax-dialog">
                                <i class="fa fa-envelope-o"></i> 留言
                            </a>
                        @endif
                        @if($info['followup_status'] == 1)
                             &nbsp;
                            <a class="btn btn-sm btn-danger" href="javascript:void(0)"
                               onclick="over('{{$patient_id}}');"> 结束计划</a>
                        @endif
                        <script type="text/javascript">
                            function over(patient_id) {
                                layer.confirm("确定要结束吗？", function () {
                                    $.get('/followup/patient/over', {patient_id: patient_id}, function (res) {
                                        layer.msg(res.msg, {icon: 1});
                                        window.location.reload();
                                    })
                                });

                            }
                        </script>
                </div>
                <table class="table table-bordered">
                    <tr>
                        <td>联系电话</td>
                        <td>{{$info->phone}}</td>
                        <td>性别</td>
                        <td>{{$info->format_sex}}</td>
                        <td>年龄</td>
                        <td>{{$info->age}}</td>
                    </tr>
                    <tr>
                        <td>微信号</td>
                        <td>{{$info->wechat}}</td>
                        <td>身份证号</td>
                        <td>{{$info->id_card}}</td>
                        <td>出生日期</td>
                        <td>{{$info->birth_day}}</td>
                    </tr>
                </table>

                <div class="title"><span>就诊信息</span></div>
                <table class="table table-bordered">
                    <tr>
                        <td>就诊日期</td>
                        <td>{{$info['diagnosis']['diagnosis_time']>0? date("Y-m-d",$info['diagnosis']['diagnosis_time']) :''}}</td>
                        <td>手术日期</td>
                        <td>{{$info['diagnosis']['shoushu_time']>0? date("Y-m-d",$info['diagnosis']['shoushu_time']) :''}}</td>
                        <td>出院日期</td>
                        <td>{{$info['diagnosis']['chuyuan_time']>0? date("Y-m-d",$info['diagnosis']['chuyuan_time']) :''}}</td>
                        <td>住院号</td>
                        <td>{{$info['diagnosis']['zhuyuan_num']}}</td>
                    </tr>
                    <tr>
                        <td>就诊医院</td>
                        <td>{{$info['hospital']['hospital_name']}}</td>
                        <td>就诊科室</td>
                        <td>{{$info['diagnosis']['department']['name']}}</td>
                        <td>主治医师</td>
                        <td>{{$info['diagnosis']['doctor']}}</td>
                        <td>治疗项目</td>
                        <td>{{$info['diagnosis']['item']}}</td>
                    </tr>
                    <tr>
                        <td>综合诊断</td>
                        <td colspan="7">{{$info['diagnosis']['comprehensive_diagnosis']}}</td>
                    </tr>
                    <tr>
                        <td>基本详情</td>
                        <td colspan="7">{{$info['diagnosis']['basic_condition']}}</td>
                    </tr>
                </table>

                <div class="title"><span>体征详情</span></div>
                <table class="table table-bordered" id="tizheng">
                    <tr>
                        <td colspan="4">
                            <select name="tizheng_time" id="tizheng_time" class="form-control" style="width: 200px;">
                                @if($dates)
                                    @foreach($dates as $date)
                                        <option value="{{$date}}">{{$date}}</option>
                                    @endforeach
                                @endif
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>测量方式</td>
                        <td>类别名称</td>
                        <td>实际记录</td>
                        <td>单位</td>
                    </tr>
                    @if($bodysigndics)
                        @foreach($bodysigndics as $bodysigndic)
                            <tr class="tizheng_item">
                                <td>{{$bodysigndic['type']}}</td>
                                <td>{{$bodysigndic['name']}} </td>
                                <td>{{$bodysigndic['realdata']}}</td>
                                <td>{{$bodysigndic['unit']}} </td>
                            </tr>
                        @endforeach
                    @endif
                </table>
                <script type="text/javascript">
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
                <div class="title">
                    <span> 随访反馈</span>
                    &nbsp;&nbsp;
                    @if($info['followup_status'] != 2 && $patient_id)
                        <a href="javascript:void(0);" data-title="添加随访表单" data-width="80%" data-height="80%"
                           data-url="{{url('/followup/'.$CONTROLLER_NAME.'/addsuifangtask?patient_id='.$patient_id)}}"
                           class="btn btn-sm ajax-dialog">
                            <i class="fa fa-plus"></i> 添加随访表单
                        </a>
                    @endif
                </div>
                <table class="table table-bordered">

                    <tr>
                        <td>随访表单</td>
                        <td>状态</td>
                        <td>计划开始时间</td>
                        <td>计划结束时间</td>
                        <td>实际完成时间</td>
                        <td>操作</td>
                    </tr>
                    @foreach($suifangs as $suifang)
                        <tr>
                            <td style="display:block;width:100px;border-bottom:0;border-right:0;word-break:keep-all;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{$suifang['followup']['name']}}</td>
                            <td>{{$suifang['format_status']}}</td>
                            <td>{{$suifang['format_start_time']}}</td>
                            <td>{{$suifang['format_end_time']}}</td>
                            <td>{{$suifang['format_finish_time']}}</td>
                            <td>
                                <a href="javascript:void(0)" data-width="90%" data-height="90%" data-title="随访详情"
                                   data-url="{{url('/followup/'.$CONTROLLER_NAME.'/suifangdetail?patient_id='.$patient_id.'&id='.$suifang->id)}}" class="btn btn-sm ajax-dialog"><img src="{{ URL::asset('/followup/img/detail.png') }}" style="width: 16px;height: 14px;"> 详情</a>
                                @if($suifang['status'] == 1)
                                    <a href="{{url('/followup/'.$CONTROLLER_NAME.'/deletepatientplan?patient_id='.$patient_id.'&id='.$suifang->id)}}"
                                       class="btn btn-sm confirm ajax-get">
                                        <i class="fa fa-trash-o"></i> 删 除
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </table>

                <div class="title">
                    <span>宣教反馈</span>
                    &nbsp;&nbsp;
                    @if($info['followup_status'] != 2 && $patient_id)
                        <a href="javascript:void(0);" data-title="添加宣教表单" data-width="80%" data-height="80%"
                           data-url="{{url('/followup/'.$CONTROLLER_NAME.'/addxuanjiaotask?patient_id='.$patient_id)}}"
                           class="btn btn-sm ajax-dialog">
                            <i class="fa fa-plus"></i> 添加宣教表单
                        </a>
                    @endif
                </div>

                <table class="table table-bordered">
                    <tr>
                        <td>宣教表单</td>
                        <td>状态</td>
                        <td>计划开始时间</td>
                        <td>实际完成时间</td>
                        <td>操作</td>
                    </tr>
                    @foreach($xuanjiaos as $xuanjiao)
                        <tr>
                            <td style="display:block;width:100px;border-bottom:0;border-right:0;word-break:keep-all;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{$xuanjiao['mission']['name']}}</td>
                            <td>{{$xuanjiao['format_status']}}</td>
                            <td>{{$xuanjiao['format_start_time']}}</td>
                            <td>{{$xuanjiao['format_finish_time']}}</td>
                            <td>
                                <a href="javascript:void(0)" data-width="90%" data-height="90%" data-title="宣教详情"
                                   data-url="{{url('/followup/'.$CONTROLLER_NAME.'/xuanjiaodetail?patient_id='.$patient_id.'&id='.$xuanjiao->id)}}" class="btn btn-sm ajax-dialog"> <img src="{{ URL::asset('/followup/img/detail.png') }}" style="width: 16px;height: 14px;"> 详情</a>
                                @if($xuanjiao['status'] == 1)
                                    <a href="{{url('/followup/'.$CONTROLLER_NAME.'/deletepatientplan?patient_id='.$patient_id.'&id='.$xuanjiao->id)}}"
                                       class="btn btn-sm confirm ajax-get">
                                        <i class="fa fa-trash-o"></i> 删 除
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
        <!-- /.box-body -->
        <div class="box-footer clearfix text-center">
        </div>
    </div>

@endsection