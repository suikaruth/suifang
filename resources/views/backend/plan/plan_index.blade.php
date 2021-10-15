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
        .page-sub-sidebar{
            float: left;
            position: relative;
            height: 663px;
            overflow-y: auto;
            padding: 0px;
        }
        .page-sidebar .sidebar-list, .page-sub-sidebar .sidebar-list {
            list-style: none;
            padding: 0;
        }
        .page-sidebar .sidebar-list .active, .page-sub-sidebar .sidebar-list .active {
            background: #8977f6;
            color: white;
        }
        .page-sidebar .sidebar-list a {
            display: block;
            padding-top: 40px;
            padding-bottom: 40px;
            padding-left: 10px;
            font-size: 16px;
            color: #606266;
            background: #f8f8f8;
        }
        .page-sub-sidebar .sidebar-list a {
            display: block;
            line-height: 21px;
            margin: 0;
            padding: 20px 10px;
            font-size: 14px;
            color: #a1a4a9;
            background: #ffffff;
        }
        .page-sub-sidebar .sidebar-list a p:first-child {
            color: #606266;
            font-size: 16px;
        }
        .page-sidebar .sidebar-list a:hover,  .page-sub-sidebar .sidebar-list a:hover, .page-sub-sidebar .sidebar-list a:hover > p:first-child, .active p:first-child{            background: #8977f6;
            color: white !important;
        }
        .page-sidebar .sidebar-list p, .page-sub-sidebar .sidebar-list p{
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
        .table thead tr {
            background-color: #f5f7fa;
        }
        .table-bordered>thead>tr>th, .table-bordered>tbody>tr>th, .table-bordered>tfoot>tr>th, .table-bordered>thead>tr>td, .table-bordered>tbody>tr>td, .table-bordered>tfoot>tr>td {
            border: 1px solid #ebeef5;
        }
    </style>
@endsection
@section('js')
@endsection
@section('content')
    <div class="box">
        <div class="box-header">
            <div class="searchbar">
                <form method="get" action="{{url('/followup/plan/index')}}" style="display:inline;">
                    <input type="text" name="type" hidden="hidden" style="display: none" value="{{$type}}">
                    <div class="input-group">
                        <span class="input-group-addon">模板名称</span>
                        <input type="text" name="name" id="name" class="form-control" placeholder="名称" value="{{$_GET['name']}}">
                    </div>
                    {{-- @if($admin_id == 1)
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
                    </div>-->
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
                <div class="input-group">
                    <a class="btn" href="{{url('/followup/plan/edit')}}" style="float: right"><i class="fa fa-plus"></i> 新 增</a>
                </div>
            </div>
            <script src="{{ URL::asset('/followup/js/hospitaldepartment.js')}}"></script>
        </div>
        <div class="box-body">
            <div class="page col-md-12">
                <div class="page-sidebar col-md-1">
                    <ul class="sidebar-list">
                        <li >
                            <a href="{{url('/followup/plan/index')}}?status=&name={{$name}}&hospital_id={{$get['hospital_id']}}&page={{$get['page']}}&department_id={{$get['department_id']}}&followup_group_id={{$get['followup_group_id']}}&patient_group_id={{$get['patient_group_id']}}" @if(!$status && $status != '0') class="active"@endif>
                                <p>全部计划({{$allCount}})</p>
                            </a>
                        </li>
                        <li >
                            <a href="{{url('/followup/plan/index')}}?status=0&name={{$name}}&hospital_id={{$get['hospital_id']}}&page={{$get['page']}}&department_id={{$get['department_id']}}&followup_group_id={{$get['followup_group_id']}}&patient_group_id={{$get['patient_group_id']}}" @if($status == '0') class="active"@endif>
                                <p>启用计划({{$StartCount}})</p>
                            </a>
                        </li>
                        <li >
                            <a href="{{url('/followup/plan/index')}}?status=1&name={{$name}}&hospital_id={{$get['hospital_id']}}&page={{$get['page']}}&department_id={{$get['department_id']}}&followup_group_id={{$get['followup_group_id']}}&patient_group_id={{$get['patient_group_id']}}" @if($status==1) class="active"@endif>
                                <p>停用计划({{$StopCount}})</p>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="page-sub-sidebar col-md-2">
                    <ul class="sidebar-list">
                        @if (count($list) > 0)
                            @foreach($list as $vo)
                                <li>
                                    <a href="?plan_id={{$vo['id']}}&status={{$status}}&name={{$name}}&hospital_id={{$get['hospital_id']}}&page={{$get['page']}}&department_id={{$get['department_id']}}&followup_group_id={{$get['followup_group_id']}}&patient_group_id={{$get['patient_group_id']}}" @if($vo['id'] == $plan_id)class="active"@endif>
                                        <p>{{$vo['name']}}</p>
                                        <!--去除医院、科室和计划绑定关系 delete by xjl @20211012-->
                                       <!-- @if($admin_id == 1)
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
                <div class="col-md-9 page-content">
                    <div class="toolbar">
                        @if($info)
                            <a class="btn" href="{{url('/followup/plan/edit', array('id' => $info['id']))}}"><i class="fa fa-edit"></i> 编 辑</a>
                            @if($info['status']==0)
                                <a class="btn btn-danger confirm ajax-get"  href="{{url('/followup/plan/editStatusStop', array('id' => $info['id']))}}"><i class="fa fa-trash-o"></i> 停 用</a>
                            @else
                                <a class="btn btn-success confirm ajax-get"  href="{{url('/followup/plan/editStatusStart', array('id' => $info['id']))}}"><i class="fa fa-trash-o"></i> 启 用</a>
                            @endif
                        @endif
                    </div>
                    <div class="form-title">
                        <span>基本信息</span>
                    </div>
                    <div class="col-md-12 form-group">
                        <ul class="col-md-12 form-group" style="font-size: 14px;color: #909399;">
                            <li class="col-md-6">
                                <label >计划名称：<span style="color: #303133">@if($info){{$info['name']}}@endif</span></label>
                            </li>
                            <li class="col-md-6">
                                <label>状态：<span style="color: #303133">@if($info){{\App\Http\Models\Plan::$statusMap[$info['status']]}}@endif</span></label>
                            </li>
                            <!--@if($admin_id == 1)
                                <li class="col-md-6">
                                    <label>所属医院：<span style="color: #303133">@if($info){{$info['hospital']['hospital_name']}}@endif</span></label>
                                </li>
                            @endif-->
                            <li class="col-md-6">
                                <label>所属随访组：<span style="color: #303133">@if($info){{$info['followup_group']}}@endif</span></label>
                            </li>
                            <li class="col-md-6">
                                <label>患者分组：<span style="color: #303133">@if($info){{$info['patient_group']}}@endif</span></label>
                            </li>

                        </ul>
                    </div>
                    <div class="form-title">
                        <span>随访计划</span>
                    </div>
                    <div class="col-md-12 form-group"  style="padding: 0px;">
                        <table  class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>序号</th>
                                    <th>随访表单</th>
                                    <th>预计开始时间</th>
                                    <th>预计结束时间</th>
{{--                                    <th>随访率</th>--}}
                                </tr>
                            </thead>
                            @if (count($followup_list) > 0)
                                <tbody>
                                @foreach($followup_list as $ke => $vo)
                                    <tr data-template-id="{{$vo['template_id']}}" data-type="1" class="template">
                                        <th>{{$ke+1}}</th>
                                        <th>{{$vo['info']['name']}}</th>
                                        <th>{{$day_type_list[$vo['start_day_type']]['dict_name']}}{{$vo['start_day']}}{{$vo['start_day_type1']}}</th>
                                        <th>{{$day_type_list[$vo['end_day_type']]['dict_name']}}{{$vo['end_day']}}{{$vo['end_day_type1']}}</th>
{{--                                        <th>{{$vo['sfpercent']}}</th>--}}
                                    </tr>
                                @endforeach
                                </tbody>
                            @endif
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.box-body -->

        <div class="box-footer clearfix text-center">
        </div>

    </div>
    <script>
        var ue = UE.getEditor('container');
        ue.ready(function() {
            ue.setDisabled();
        });
        
        $('.template').click(function () {
            var type = $(this).attr('data-type');
            var template_id = $(this).attr('data-template-id');
            layer.open({
                type: 2,
                title: '表单详情',
                shadeClose: false,
                shade: 0.3,
                area: ['80%', '80%'],
                content: '/followup/plan/template?type='+type+'&template_id=' + template_id,
            });
        });
    </script>
@endsection