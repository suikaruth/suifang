@extends('backend.layouts.admin')
@section('content')
    <div class="box">
        <form action="{{ url('/followup/'.$CONTROLLER_NAME.'/edit')}}" method="post" class="form_single">
            <div class="box-body">
{{--                <div class="form-group clearfix">--}}
{{--                    <label class="col-sm-2"><span class="red_icon">*</span>所属医院</label>--}}
{{--                    <div class="col-sm-6">--}}
{{--                        <select name="hospital_id" id="hospital_id" class="form-control" data-rule="required"--}}
{{--                                data-msg="请选择医院" data-ok="ok" data-target="#hospital_error">--}}
{{--                            <option value="">请选择医院</option>--}}
{{--                            @foreach($hospitals as $hospital)--}}
{{--                                <option value="{{$hospital['id']}}"--}}
{{--                                        @if($info['hospital_id'] == $hospital['id']) selected @endif>{{$hospital['hospital_name']}}</option>--}}
{{--                            @endforeach--}}
{{--                        </select>--}}
{{--                    </div>--}}
{{--                    <div id="hospital_error"></div>--}}
{{--                </div>--}}
{{--                <div class="form-group clearfix">--}}
{{--                    <label class="col-sm-2">所属科室</label>--}}
{{--                    <div class="col-sm-6">--}}
{{--                        <select name="depart_id" id="department_id" class="form-control" data-rule="required"--}}
{{--                                data-msg="请选择科室" data-ok="ok" data-target="#department_error">--}}
{{--                            <option value="">请选择科室</option>--}}
{{--                            @foreach($deps as $des)--}}
{{--                                <option value="{{$des['depart_id']}}"--}}
{{--                                        @if($info['depart_id'] == $des['depart_id'] || $department_id == $des['depart_id']) selected @endif>{{$des['name']}}</option>--}}
{{--                            @endforeach--}}
{{--                        </select>--}}
{{--                    </div>--}}
{{--                    <div id="department_error"></div>--}}
{{--                </div>--}}
                <div class="form-group clearfix">
                    <label class="col-sm-2"><span class="red_icon">*</span>项目代码</label>
                    <div class="col-sm-6">
                        <input type="text"  class="form-control" readonly
                               name="dict_no" placeholder="项目代码" value="@if(!empty($info)){{ $info->dict_no }}@endif"
                               data-rule="required,length(~10)">
                    </div>
                </div>
                <div class="form-group clearfix">
                    <label class="col-xs-12 col-sm-3 col-md-2 control-label"><span class="red_icon">*</span>项目类型</label>
                    <div class="col-sm-6 col-xs-12">
                        <select name="dict_type" id="dict_type" class="form-control" data-rule="required"
                                data-msg="请选择项目类型" data-ok="ok" data-target="#dict_type_error">
                            <option value="">请选择项目类型</option>
                            @foreach($mp_dict_type as $key=> $dict_type_name)
                                <option value="{{$key}}"
                                        @if($info['dict_type'] == $key) selected @endif>{{$dict_type_name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div id="dict_type_error"></div>
                </div>
                <div class="form-group clearfix">
                    <label class="col-sm-2"><span class="red_icon">*</span>项目名称</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="dict_name" placeholder="项目名称"
                               value="@if(!empty($info)){{ $info->dict_name }}@endif" data-rule="required">
                    </div>
                </div>
                <div class="form-group clearfix">
                    <label class="col-sm-2"><span class="red_icon">*</span>排序号</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="sort" placeholder="排序"
                               value="@if(!empty($info)){{ $info->sort }}@endif" data-rule="required">
                    </div>
                </div>
            </div>
            {!! csrf_field() !!}
            <input type="hidden" name="id" value="@if(!empty($info)){{ $info->id }}@endif">
            <div class="box-footer">
                <button type="submit" class="btn ladda-button ajax-post" data-style="slide-up"
                        target-form="form_single">
                    <span class="ladda-label">确 定</span>
                </button>
                <a class="btn" onclick="javascript:history.back(-1);return false;"> 返 回</a>
            </div>
        </form>
    </div>
    <script>
        $("#hospital_id").select2();
        $("#department_id").select2();
        $("#hospital_id").change(function () {
            var hospital_id = $("#hospital_id").val();
            $.ajax({
                type: "get",
                url: "/followup/ajax/getDepartmentNotGroup",
                data: {
                    hospital_id: hospital_id
                },
                dataType: "json",
                async: false,
                contentType: "application/json",
                success: function (data) {
                    $("#department_id").empty();
                    $("#department_id").select2({
                        data: data,
                        placeholder: '请选择科室',//默认文字提示
                        language: "zh-CN",//汉化
                        allowClear: true//允许清空
                    })
                },
                error: function (data) {
                }
            });
        })
    </script>
@endsection