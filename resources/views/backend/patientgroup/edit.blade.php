@extends('backend.layouts.admin')
@section('content')
    <div class="box">
        <form action="{{ url('/followup/'.$CONTROLLER_NAME.'/edit')}}" method="post" class="form_single">
            <div class="box-body">
                <div class="form-group clearfix">
                    <label class="col-sm-2">分组名称</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="name" placeholder="分组名称" value="@if(!empty($info)){{ $info->name }}@endif" data-rule="required">
                    </div>
                </div>
               <!-- @if($admin_id == 1)
                    <div class="form-group clearfix">
                        <label class="col-sm-2">所属医院</label>
                        <div class="col-sm-6">
                            <select name="hospital_id" id="hospital_id" @if(!empty($info))disabled="disabled"@endif class="form-control" data-rule="required" data-msg="请选择医院" data-ok="ok" data-target="#hospital_error">
                                <option value="">请选择医院</option>
                                @foreach($hospitals as $hospital)
                                    <option value="{{$hospital['id']}}" @if($info['hospital_id'] == $hospital['id']) selected @endif>{{$hospital['hospital_name']}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div id="hospital_error"></div>
                    </div>
                @endif
                <div class="form-group clearfix">
                    <label class="col-sm-2">所属科室</label>
                    <div class="col-sm-6">
                        <select name="department_id" id="department_id" @if(!empty($info))disabled="disabled"@endif class="form-control" data-rule="required" data-msg="请选择科室" data-ok="ok" data-target="#department_error">
                            <option value="">请选择科室</option>
                            @foreach($deps as $dep)
                                <option value="{{$dep['depart_id']}}" @if($info['department_id'] == $dep['depart_id'] || $department_id == $dep['depart_id']) selected @endif>{{$dep['name']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div id="department_error"></div>
                </div>-->
                <div class="form-group clearfix">
                    <label class="col-sm-2">随访组</label>
                    <div class="col-sm-6">
                        <select name="followup_group_id" id="followup_group_id" @if(!empty($info))disabled="disabled"@endif class="form-control" data-rule="required" data-msg="请选择随访组" >
                            <option value="">请选择随访组</option>
                            @foreach($groups as $patientgroup)
                                <option value="{{$patientgroup['id']}}" @if($info['followup_group_id'] == $patientgroup['id']) selected @endif>{{$patientgroup['name']}}</option>
                            @endforeach
                        </select>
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
                <script type="text/javascript">
                    $("#hospital_id").select2();
                    $("#department_id").select2();
                    $("#followup_group_id").select2();
                    $("#hospital_id").change(function () {
                        var dataList = [];
                        $.ajax({
                            type:"get",
                            url:"/followup/ajax/getDepartment",
                            data:{
                                hospital_id:$("#hospital_id").val(),
                            },
                            dataType:"json",
                            async:false,
                            contentType:"application/json",
                            success:function(data){
                                dataList = data;
                            },
                            error:function(data){

                            }
                        });
                        $("#department_id").empty();
                        $("#department_id").select2({
                            data: dataList,
                            placeholder:'请选择随访组',//默认文字提示
                            language: "zh-CN",//汉化
                            allowClear: true//允许清空
                        })
                    });
                    $("#department_id").change(function () {
                        var dataList = [];
                        $.ajax({
                            type:"get",
                            url:"/followup/ajax/getFollowupGroup",
                            data:{
                                department_id:$("#department_id").val(),
                            },
                            dataType:"json",
                            async:false,
                            contentType:"application/json",
                            success:function(data){
                                dataList = data;
                            },
                            error:function(data){

                            }
                        });
                        $("#followup_group_id").empty();
                        $("#followup_group_id").select2({
                            data: dataList,
                            placeholder:'请选择随访组',//默认文字提示
                            language: "zh-CN",//汉化
                            allowClear: true//允许清空
                        })
                    });
                </script>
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
@endsection