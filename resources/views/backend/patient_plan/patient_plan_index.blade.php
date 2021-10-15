@extends('backend.layouts.admin')
@section('css')
    <style>
        .input-group {
            margin: 5px 0px;
        }
        .form-group {
            margin: 0px;
            float: left;
            width: 100%;
        }
        label {
            font-weight: normal;
        }
        .input-group .form-control {
            border-top-left-radius: 5px;
            border-bottom-left-radius: 5px;
        }
        .page {
            border: 1px solid #d2d6de;
            border-radius: 5px;
            padding: 0px;
        }
        .page-sidebar {
            height: 663px;
            overflow-y: auto;
            float: left;
            position: relative;
            padding: 0px;
        }
        .page-sidebar .sidebar-list {
            list-style: none;
            padding: 0;
        }
        .page-sidebar .sidebar-list .active {
            background: #8977f6;
            color: white;
        }
        .page-sidebar .sidebar-list a {
            display: block;
            line-height: 21px;
            margin: 0;
            padding: 20px 10px;
            font-size: 14px;
            color: #a1a4a9;
            background: #ffffff;
        }
        .page-sidebar .sidebar-list a p:first-child {
            color: #606266;
            font-size: 16px;
        }
        .page-sidebar .sidebar-list a:hover, .page-sidebar .sidebar-list a:hover > p:first-child, .active p:first-child{
            background: #8977f6;
            color: white !important;
        }
        .page-sidebar .sidebar-list p{
            margin: 0;
            padding: 0px 10px;
            word-wrap: break-word;
            word-break: normal;
        }
        .page-content {
            padding: 15px;
            height: 663px;
            overflow-y: auto;
            float: left;
            position: relative;
        }
        .page-content .input-group {
            width: 100%;
        }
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
    </style>
@endsection
@section('js')
@endsection
@section('content')
    <div class="box">
        <div class="box-header">
            <div class="searchbar">
                <form method="get" action="{{url('/followup/patient_plan/index')}}" style="display:inline;">
                    <div class="input-group">
                        <span class="input-group-addon">模板名称</span>
                        <input type="text" name="name" id="name" class="form-control" placeholder="名称" value="{{$name}}">
                    </div>
                    {{--@if($admin_id == 1)
                    <div class="input-group">
                        <span class="input-group-addon">所属医院</span>
                        <select name="hospital_id" id="hospital_id" class="form-control" placeholder="请选择医院">
                            <option value="">请选择医院</option>
                            @foreach($hospitals as $hospital)
                                <option value="{{$hospital['id']}}" @if(is_numeric($get['hospital_id']) && $get['hospital_id'] == $hospital['id']) selected @endif>{{$hospital['hospital_name']}}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <div class="input-group">
                        <select name="department_id" id="department_id" class="form-control">
                            <option value="">请选择科室</option>
                            @if(!empty($get['department_id']) || !empty($get['hospital_id']) || !empty($hospital_id))
                                @foreach($deps as $dp)
                                    <option value="{{$dp['depart_id']}}" @if(is_numeric($get['department_id']) && $get['department_id'] == $dp['depart_id']) selected @endif>{{$dp['name']}}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="input-group">
                        <select name="followup_group_id" id="followup_group_id" class="form-control">
                            <option value="">请选择随访组</option>
                            @if(!empty($get['followup_group_id']) || !empty($get['department_id']))
                                @foreach($groups as $gp)
                                    <option value="{{$gp['id']}}" @if(is_numeric($get['followup_group_id']) && $get['followup_group_id'] == $gp['id']) selected @endif>{{$gp['name']}}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>--}}
                    <div class="input-group">
                        <select name="patient_group_id" id="patient_group_id" class="form-control">
                            <option value="">请选择患者分组</option>
                            {{--@if(!empty($get['patient_group_id']) || !empty($get['followup_group_id']))--}}
                                @foreach($patientgroup as $pg)
                                    <option value="{{$pg['id']}}" @if(is_numeric($get['patient_group_id']) && $get['patient_group_id'] == $pg['id']) selected @endif>{{$pg['name']}}</option>
                                @endforeach
                            {{--@endif--}}
                        </select>
                    </div>
                    <div class="input-group">
                        <button class="btn" type="submit"><i class="fa fa-search"></i> 搜 索</button>
                    </div>
                </form>
            </div>
            <script src="{{ URL::asset('/followup/js/hospitaldepartment.js')}}"></script>
        </div>
        <div class="box-body">
            <div class="page col-md-12">
                <div class="col-md-2 page-sidebar">
                    <ul class="sidebar-list">
                        @if (count($list) > 0)
                            @foreach($list as $vo)
                                <li>
                                    <a href="?plan_id={{$vo['id']}}&name={{$name}}&hospital_id={{$get['hospital_id']}}&page={{$get['page']}}&department_id={{$get['department_id']}}&followup_group_id={{$get['followup_group_id']}}&patient_group_id={{$get['patient_group_id']}}" @if($vo['id'] == $plan_id) class="active" @endif>
                                        <p>{{$vo['name']}}</p>
                                        <!--@if($admin_id == 1)
                                            <p>{{$vo['hospital']['hospital_name']}}</p>
                                        @endif
                                        <p>{{$vo['department']['name']}}</p>-->
                                    </a>
                                </li>
                            @endforeach
                        @endif
                    </ul>

                    <div class="input-group text-center">
                        {!! $list->render() !!}
                    </div>
                </div>
                <div class="col-md-10 page-content">
                    <iframe frameborder="no" scrolling="yes" id="external-frame" src="/followup/patient_plan/detail?plan_id={{$plan_id}}" style="width: 100%;height: 99%;"></iframe>
                </div>
            </div>
        </div>
        <!-- /.box-body -->
    </div>
    <script>
        $('.edit').click(function () {
            var id = $(this).attr('data-id');
            //var hospital_id = '{{$info['hospital_id']}}';
            layer.open({
                type: 2,
                title: '计划分派',
                shadeClose: false,
                shade: 0.3,
                area: ['60%', '65%'],
                //content: '/followup/patient_plan/edit?id='+id+'&hospital_id='+hospital_id,
                content: '/followup/patient_plan/edit?id='+id,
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

        window.onload = function () {
            setIframeHeight(document.getElementById('external-frame'));
        };
    </script>
@endsection