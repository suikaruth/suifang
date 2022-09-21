@extends('backend.layouts.admin')
@section('css')
    <style>
        .followup-group .msg-box{
            float: right;
            margin-left: 5px;
        }
        .followup-group .msg-box .msg-wrap{
            margin-left: 6px!important;
            margin-top: 5px!important;
        }
    </style>
@endsection
@section('content')
    <div class="box">
        <form action="{{ url('/followup/'.$CONTROLLER_NAME.'/edit')}}" method="post" class="form_single">
            <div class="box-body">


                <div class="form-group clearfix">
                    <label class="col-sm-2"><span class="red_icon">*</span>随访组</label>
                    <div class="col-sm-6">
                        <input type="hidden" class="followup_group_id" name="followup_group_id" value="@if(!empty($info)){{ $info['followup_group_id'] }}@endif">
                        <input type="text" class="form-control followup_group_name" name="followup_group_name" value="@if(!empty($info)){{ $info['followupgroup']['name'] }}@endif" data-rule="required" autocomplete="off" disabled>
                    </div>
{{--                    <div class="col-sm-3">--}}
{{--                        <select name="hospital_id" id="group_hospital_id" @if(!empty($info))disabled="disabled"@endif class="form-control">--}}
{{--                            <option value="">请选择随访组医院</option>--}}
{{--                            @foreach($hospitals as $hospital)--}}
{{--                                <option value="{{$hospital['id']}}"--}}
{{--                                        @if($info['hospital_id'] == $hospital['id']) selected @endif>{{$hospital['hospital_name']}}</option>--}}
{{--                            @endforeach--}}
{{--                        </select>--}}
{{--                    </div>--}}

{{--                    <div class="col-sm-3">--}}
{{--                        <select name="department_id" id="group_department_id" @if(!empty($info))disabled="disabled"@endif class="form-control">--}}
{{--                            <option value="">请选择随访组科室</option>--}}
{{--                            @if($info && $info['department_id'])--}}
{{--                                @foreach($deps as $dep)--}}
{{--                                    <option value="{{$dep['depart_id']}}"--}}
{{--                                            @if($info['department_id'] == $dep['depart_id']) selected @endif>{{$dep['name']}}</option>--}}
{{--                                @endforeach--}}
{{--                            @endif--}}
{{--                        </select>--}}
{{--                    </div>--}}
                </div>

                <div class="form-group clearfix">
                    <label class="col-sm-2"></label>
                    <div class="col-sm-2">
                        <a href="javascript:void(0);" class="btn check-group"  data-url="{{ route('group.chooseGroup')}}"><i class="fa fa-edit"></i> 选择随访组</a>
                    </div>
                </div>
{{--                <div class="form-group clearfix">--}}
{{--                    <label class="col-sm-2"></label>--}}
{{--                    <div class="col-sm-3 followup-group">--}}
{{--                        <select name="followup_group_id" id="followup_group_id_without" @if(!empty($info))disabled="disabled"@endif class="form-control" data-rule="required" data-msg="请选择随访组" >--}}
{{--                            <option value="">请选择随访组</option>--}}
{{--                            @if($info && $info['department_id'])--}}
{{--                                @foreach($select_group_admin as $group)--}}
{{--                                    <option value="{{$group['id']}}"--}}
{{--                                            @if($info['followup_group_id'] == $group['id']) selected @endif>{{$group['name']}}</option>--}}
{{--                                @endforeach--}}
{{--                            @endif--}}
{{--                        </select>--}}
{{--                    </div>--}}
{{--                </div>--}}

                <div class="form-group clearfix">
                    <label class="col-sm-2"><span class="red_icon">*</span>分组名称</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="name" placeholder="分组名称" value="@if(!empty($info)){{ $info->name }}@endif" data-rule="required" autocomplete="off">
                    </div>
                </div>

                <div class="form-group clearfix">
                    <label class="col-sm-2">规则</label>
                    <div class="col-sm-10">
                        <label>医嘱：</label>
                        <input class="form-inline" name="yizhu" value="{{ $info['yizhu'] }}"/>
                        <label>诊断：</label>
                        <input class="form-inline" name="zhenduan" value="{{ $info['zhenduan'] }}"/>
                        <label>*该规则用于自动为患者分组，如不设置可手动分组</label>
                    </div>
                </div>
            </div>
            {!! csrf_field() !!}
            <input type="hidden" name="id" value="@if(!empty($info)){{ $info->id }}@endif">
            <div class="box-footer">
                <button type="submit" class="btn ladda-button ajax-post" data-style="slide-up" target-form="form_single">
                    <span class="ladda-label">确 定</span>
                </button>
                <a class="btn" onclick="javascript:history.back(-1);return false;"> 返 回</a>
            </div>
        </form>
    </div>
    <script src="{{ URL::asset('/followup/js/hospitaldepartment.js')}}"></script>
    <script>
        $("#followup_group_id_without").select2();

    </script>
@endsection