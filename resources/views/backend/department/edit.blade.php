@extends('backend.layouts.admin')
@section('content')
    <div class="box">
        <form action="{{ url('/followup/'.$CONTROLLER_NAME.'/edit/'.$info['id'])}}" method="post" class="form_single">
            <div class="box-body">
                <div class="form-group clearfix">
                    <label class="col-sm-2"><span class="red_icon">*</span>科室名称</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="name" placeholder="科室名称"
                               value="@if(!empty($info)){{ $info->name }}@endif" data-rule="required">
                    </div>
                </div>

                <div class="form-group clearfix">
                    <label class="col-xs-12 col-sm-3 col-md-2 control-label"><span class="red_icon">*</span>所属医院</label>
                    <div class="col-sm-6 col-xs-12">
                        <select name="hospital_id" id="hospital_id" class="form-control" data-rule="required"
                                data-msg="请选择医院" data-ok="ok" data-target="#hospital_error">
                            <option value="">请选择医院</option>
                            @foreach($hospitals as $hospital)
                                <option value="{{$hospital['id']}}"
                                        @if($info['hospital_id'] == $hospital['id']) selected @endif>{{$hospital['hospital_name']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div id="hospital_error"></div>
                </div>

                <div class="form-group clearfix">
                    <label class="col-xs-12 col-sm-3 col-md-2 control-label"><span class="red_icon">*</span>科室负责人</label>
                    <div class="col-sm-6 col-xs-12">
                        <select name="admin_id" id="admin_id" class="form-control" data-rule="required"
                                data-msg="请选择科室负责人" data-ok="ok" data-target="#admin_error">
                            <option value="">请选择科室负责人</option>
                            @foreach($admins as $admin)
                                <option value="{{$admin['id']}}"
                                        @if($info['admin_id'] == $admin['id']) selected @endif>{{$admin['realname']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div id="admin_error"></div>
                </div>
                <script type="text/javascript">
                    $("#hospital_id").change(function () {
                        var dataList = [];
                        $.ajax({
                            type: "get",
                            url: "/followup/ajax/getAdmin",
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
                        $("#admin_id").empty();
                        $("#admin_id").select2({
                            data: dataList,
                            placeholder: '请选择科室负责人',//默认文字提示
                            language: "zh-CN",//汉化
                            allowClear: true//允许清空
                        })
                    });
                </script>
                <div class="form-group clearfix">
                    <label class="col-sm-2"><span class="red_icon">*</span>排序号</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="sort" placeholder="排序"
                               value="@if(!empty($info)){{ $info->sort }}@endif" data-rule="required">
                    </div>
                </div>
            </div>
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
@endsection