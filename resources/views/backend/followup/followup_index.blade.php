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

        .page-sidebar .sidebar-list a:hover, .page-sidebar .sidebar-list a:hover > p:first-child, .active p:first-child {
            background: #8977f6;
            color: white !important;
        }

        .page-sidebar .sidebar-list p {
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
                <form method="get" action="{{url('/followup/followup/index')}}" style="display:inline;">
                    @include('backend.search_common.hospital')
                    <div class="input-group">
                        <input type="text" name="name" id="name" class="form-control" placeholder="表单名称"
                               value="{{$get['name']}}">
                    </div>
                    <div class="input-group">
                        <button class="btn" type="submit"><i class="fa fa-search"></i> 搜 索</button>
                    </div>
                </form>
                <div class="input-group">
                    <a class="btn" href="{{url('/followup/followup/add')}}" style="float: right">
                        <i class="fa fa-plus"></i> 新 增
                    </a>
                </div>
            </div>
        </div>
        <div class="box-body">
            <div class="page col-md-12">
                <div class="col-md-2 page-sidebar">
                    <ul class="sidebar-list">
                        @if (count($list) > 0)
                            @foreach($list as $vo)
                                <li>
                                    <a href="?followup_id={{$vo['id']}}&name={{$get['name']}}&hospital_id={{$get['hospital_id']}}&department_id={{$get['department_id']}}&page={{$get['page']}}"
                                       @if($vo['id'] == $followup_id)class="active"@endif>
                                        <p>{{$vo['name']}}</p>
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
                    @if($info)
                        <div class="toolbar">
                            <a class="btn" href="{{url('/followup/followup/edit', array('id' => $info['id']))}}"><i
                                        class="fa fa-edit"></i> 编 辑</a>
                            <a class="btn" href="{{url('/followup/followup/copy', array('id' => $info['id']))}}"><i
                                        class="fa fa-copy"></i> 复 制 模 板</a>
                            <a class="btn btn-danger confirm ajax-dialog"
                               data-url="{{ route('followup.delete', ['id' => $info['id']])}}"  data-width="40%" data-height="40%" href="javascript:void(0)"><i
                                        class="fa fa-trash-o"></i> 删 除</a>
                        </div>
                        <div class="form-title">
                            <span style="font-size: 20px;float: left;">基本信息</span>
                        </div>
                        <div class="col-md-12 form-group">
                            <ul class="col-md-12 form-group" style="font-size: 14px;color: #909399;">
                                <li class="col-md-6">
                                    <label>模板名称：<span style="color: #303133">{{$info['name']}}</span></label>
                                </li>
                                <li class="col-md-6">
                                    <label>模板类型：<span
                                                style="color: #303133">{{\App\Http\Models\Followup::$mp_type[$info['type']]}}</span></label>
                                </li>
                                <li class="col-md-6">
                                    <label>随访方式：<span
                                                style="color: #303133">{{\App\Http\Models\Followup::$mp_fangshi[$info['fangshi']]}}</span></label>
                                </li>
                                <li class="col-md-6">
                                    <label>所属医院：<span style="color: #303133">{{$info['hospital']['hospital_name']}}</span></label>
                                </li>
                                <li class="col-md-6">
                                    <label>所属科室：<span style="color: #303133">{{$info['department']['name']}}</span></label>
                                </li>
                            </ul>
                        </div>
                        <div class="form-title">
                            <h4>表单详情</h4>
                        </div>
                        <div class="col-md-12">
                            @foreach($info['followup_question'] as $val)
                                @if($val['type'] == 1)
                                    <div class="form-group">
                                        <label class="input-group">{{$val['question']}}：</label>
                                        @foreach($val['value'] as $va)
                                            <div class="input-group">
                                                <input type="radio" disabled name="{{$val['id']}}"><span>{{$va}}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                                @if($val['type'] == 2)
                                    <div class="form-group">
                                        <label class="input-group">{{$val['question']}}：</label>
                                        @foreach($val['value'] as $va)
                                            <div class="input-group">
                                                <input type="checkbox" disabled
                                                       name="{{$val['id']}}"><span>{{$va}}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                                @if($val['type'] == 3)
                                    <div class="form-group">
                                        <label class="input-group">{{$val['question']}}：</label>
                                        <div class="input-group">
                                            <input type="text" disabled class="form-control" value="{{$val['value']}}">
                                        </div>
                                    </div>
                                @endif
                                @if($val['type'] == 4)
                                    <div class="form-group">
                                        <label class="input-group">{{$val['question']}}：</label>
                                        <div class="input-group">
                                            <textarea disabled class="form-control">{{$val['value']}}</textarea>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>

                    @else
                        <div class="" style="text-align: center">
                            暂无数据
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection