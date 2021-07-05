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
        .page-sidebar .sidebar-list a:hover,  .page-sub-sidebar .sidebar-list a:hover, .page-sub-sidebar .sidebar-list a:hover > p:first-child, .active p:first-child{
            background: #8977f6;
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
    </style>
@endsection
@section('js')
@endsection
@section('content')
    <div class="box">
        <div class="box-header">
            <div class="searchbar">
                <form method="get" action="{{url('/followup/mission/index')}}" style="display:inline;">
                    <input type="text" name="type" hidden="hidden" style="display: none" value="{{$type}}">
                    <div class="input-group">
                        <span class="input-group-addon">模板名称</span>
                        <input type="text" name="name" id="name" class="form-control" placeholder="模板名称" value="{{$name}}">
                    </div>
                    <div class="input-group">
                        <span class="input-group-addon">所属医院</span>
                        <select name="hospital_id" id="hospital_id" class="form-control" placeholder="请选择医院">
                            <option value="">请选择医院</option>
                            @foreach($hospitals as $hospital)
                                <option value="{{$hospital['id']}}" @if(is_numeric($get['hospital_id']) && $get['hospital_id'] == $hospital['id']) selected @endif>{{$hospital['hospital_name']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-group">
                        <button class="btn" type="submit"><i class="fa fa-search"></i> 搜 索</button>
                    </div>
                </form>
                <div class="input-group">
                    <a class="btn" href="{{url('/followup/mission/edit')}}" style="float: right"><i class="fa fa-plus"></i> 新 增</a>
                </div>
            </div>
            <script type="text/javascript">
                $("#hospital_id").select2();
            </script>
        </div>
        <div class="box-body">
            <div class="page col-md-12">
                <div class="page-sidebar col-md-1">
                    <ul class="sidebar-list">
                        <li >
                            <a href="?type=" @if(!$type) class="active"@endif>
                                <p>全部表单({{$allCount}})</p>
                            </a>
                        </li>
                        <li >
                            <a href="?type=1" @if($type == 1) class="active"@endif>
                                <p>宣教表单({{$followupCount}})</p>
                            </a>
                        </li>
                        <li >
                            <a href="?type=2" @if($type == 2) class="active"@endif>
                                <p>用药指导({{$medicationCount}})</p>
                            </a>
                        </li>
                        <li >
                            <a href="?type=3" @if($type == 3) class="active"@endif>
                                <p>复诊提醒({{$massageCount}})</p>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="page-sub-sidebar col-md-2">
                    <ul class="sidebar-list">
                        @if (count($list) > 0)
                            @foreach($list as $vo)
                                <li >
                                    <a href="?mission_id={{$vo['id']}}&type={{$type}}&name={{$name}}&hospital_id={{$hospital_id}}&page={{$get['page']}}" @if($vo['id'] == $mission_id)class="active"@endif>
                                        <p>{{$vo['name']}}</p>
                                        <p>{{$vo['hospital_name']}}</p>
                                        <p>疾病分类：{{$vo['disease']}}</p>
                                    </a>
                                </li>
                            @endforeach
                        @endif
                    </ul>

                    <div class="input-group text-center">
                        {!! $list->render() !!}
                    </div>
                </div>
                <div class="page-content col-md-9">
                    <div class="toolbar">
                        @if($info)
                            <a class="btn" href="{{url('/followup/mission/edit', array('id' => $info['id']))}}"><i class="fa fa-edit"></i> 编 辑</a>
                            <a class="btn" href="{{url('/followup/mission/copy', array('id' => $info['id']))}}"><i class="fa fa-copy"></i> 复 制 模 板</a>
                            <a class="btn btn-danger confirm ajax-get"  href="{{url('/followup/mission/drop', array('id' => $info['id']))}}"><i class="fa fa-trash-o"></i> 删 除</a>
                        @endif
                    </div>
                    <div class="form-title">
                        <span>基本信息</span>
                    </div>
                    <div class="col-md-12 form-group">
                        <ul class="col-md-12 form-group" style="font-size: 14px;color: #909399;">
                            <li class="col-md-6">
                                <label >模板名称：<span style="color: #303133">@if($info){{$info['name']}}@endif</span></label>
                            </li>
                            <li class="col-md-6">
                                <label>模板类型：<span style="color: #303133">@if($info){{$info['type']}}@endif</span></label>
                            </li>
                            <li class="col-md-6">
                                <label>疾病分类：<span style="color: #303133">@if($info){{$info['disease']}}@endif</span></label>
                            </li>
                            <li class="col-md-6">
                                <label>所属医院：<span style="color: #303133">@if($info){{$info['hospital']['hospital_name']}}@endif</span></label>
                            </li>
                        </ul>
                    </div>
                    <div class="form-title">
                        <span>表单详情</span>
                    </div>
                    <div class="col-md-12 form-group"  >
                        <textarea id="container" name="content">@if($info){{$info['context']}}@endif</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        var ue = UE.getEditor('container',{
            autoHeightEnabled: false,
            toolbars: [
            ],
        });
        ue.ready(function() {
            ue.setDisabled();
        });
    </script>
@endsection