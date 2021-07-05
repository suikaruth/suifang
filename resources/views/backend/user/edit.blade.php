@extends('backend.layouts.admin')
@section('content')
    <div class="box">
        <form action="{{ url('/followup/user/edit')}}" method="post" class="form_single">
            <div class="box-body">
                <div class="form-group clearfix">
                    <label class="col-xs-12 col-sm-3 col-md-2 control-label">登录名</label>
                    <div class="col-sm-6">
                        <input type="text"
                               class="form-control"
                               name="username"
                               placeholder="用户名"
                               @if($user) disabled @endif
                               value="@if(!empty($user)){{ $user['username'] }}@endif"
                               data-rule="required,length(4~),remote[/followup/user/edit?_token={{csrf_token()}}&id={{$user->id}}&checkUsername=1]"
                        />
                    </div>
                </div>
                <div class="form-group clearfix">
                    <label class="col-xs-12 col-sm-3 col-md-2 control-label">真实姓名</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="realname"
                               value="@if(!empty($user)){{ $user['realname'] }}@endif" data-rule="required"  />
                    </div>
                </div>
                @if($admin_id == 1)
                <div class="form-group clearfix">
                    <label class="col-xs-12 col-sm-3 col-md-2 control-label">所属医院</label>
                    <div class="col-sm-6 col-xs-12">
                        <select name="hospital_id" id="hospital_id" class="form-control" data-rule="required" data-msg="请选择医院" data-ok="ok" data-target="#hospital_error">
                            <option value="">请选择医院</option>
                            @foreach($hospitals as $hospital)
                                <option value="{{$hospital['id']}}" @if($user['hospital_id'] == $hospital['id']) selected @endif>{{$hospital['hospital_name']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div id="hospital_error"></div>
                </div>
                @endif
                <div class="form-group clearfix">
                    <label class="col-xs-12 col-sm-3 col-md-2 control-label">科室</label>
                    <div class="col-sm-6 col-xs-12">
                        <select name="department_id" id="department_id" class="form-control" data-rule="required" data-msg="请选择科室" data-ok="ok" data-target="#department_error">
                            <option value="">请选择科室</option>
                            @foreach($deps as $dep)
                                <option value="{{$dep['id']}}" @if($user['department_id'] == $dep['id']) selected @endif>{{$dep['name']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div id="department_error"></div>
                </div>
                <script type="text/javascript">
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
                            placeholder:'请选择科室',//默认文字提示
                            language: "zh-CN",//汉化
                            allowClear: true//允许清空
                        })
                    });
                </script>
                <div class="form-group clearfix">
                    <label class="col-xs-12 col-sm-3 col-md-2 control-label">角色</label>
                    <div class="col-sm-6 col-xs-12">
                        <select name="role_id" id="role_id" class="form-control" data-rule="required" data-msg="请选择角色" data-ok="ok" data-target="#role_error">
                            <option value="">请选择角色</option>
                            @foreach($roles as $role)
                                <option value="{{$role['id']}}" @if($user['role_id'] == $role['id']) selected @endif>{{$role['name']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div id="role_error"></div>
                </div>
                <div class="form-group clearfix">
                    <label class="col-xs-12 col-sm-3 col-md-2 control-label">状态</label>
                    <div class="col-sm-6">
                        <select name="status"  id="status" class="form-control"  @if($user) disabled @endif  data-rule="required" data-msg="请选择状态" data-ok="ok" data-target="#status_error">
                            @foreach($mp_status as $key=>$status_name)
                                <option value="{{$key}}" @if($user['status'] == $key) selected @endif>{{$status_name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div id="status_error"></div>
                </div>
                <input type="hidden" name="_token" id="_token" value="{{csrf_token()}}" />
                <input type="hidden" name="id" value="@if(!empty($user)){{ $user['id'] }}@endif">
                <div class="box-footer">
                    <button type="submit" class="btn ladda-button ajax-post" data-style="slide-up" target-form="form_single">
                        <span class="ladda-label">确 定</span>
                    </button>
                    <a class="btn" onclick="javascript:history.back(-1);return false;"> 返 回</a>
                </div>
            </div>
        </form>
    </div>
@endsection