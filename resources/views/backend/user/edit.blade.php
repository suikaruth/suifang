@extends('backend.layouts.admin')
@section('css')
    <style>
        .select2-container--default .select2-selection--multiple .select2-selection__rendered li{
            padding-left: 15px;
        }
    </style>
@endsection
@section('content')
    <div class="box">
        <form action="{{ route('user.edit', ['user' => $user['id']])}}" method="post" class="form_single">
            <div class="box-body">
                <div class="form-group clearfix">
                    <label class="col-xs-12 col-sm-3 col-md-2 control-label">登录账号</label>
                    <div class="col-sm-6">
                        <input type="text"
                               class="form-control"
                               name="user_number"
                               placeholder="登录账号"
                               disabled
                               value="{{ $user['user_number'] }}"/>
                    </div>
                </div>
                <div class="form-group clearfix">
                    <label class="col-xs-12 col-sm-3 col-md-2 control-label">真实姓名</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="realname"
                               value="{{ $user['realname'] }}" data-rule="required"  />
                    </div>
                </div>
                <div class="form-group clearfix">
                    <label class="col-xs-12 col-sm-3 col-md-2 control-label">所属随访组</label>
                    <div class="col-sm-6 col-xs-12">
                        <select name="followup_group_id[]" id="followup_group_id_user" class="form-control"  multiple="multiple">
                            <option value="">请选择随访组</option>
                            @foreach($select_group_admin as $group)
                                <option value="{{$group['id']}}" @if($user->group && in_array($group['id'],array_pluck($user->group,'id'))) selected @endif>{{$group['name']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div id="hospital_error"></div>
                </div>

                <div class="form-group clearfix">
                    <label class="col-xs-12 col-sm-3 col-md-2 control-label">所属医院</label>
                    <div class="col-sm-6 col-xs-12">
                        <select name="hospital_id" id="hospital_id" class="form-control">
                            <option value="">请选择医院</option>
                            @foreach($hospitals as $hospital)
                                <option value="{{$hospital['id']}}" @if($user['hospital_id'] == $hospital['id']) selected @endif>{{$hospital['hospital_name']}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group clearfix">
                    <label class="col-xs-12 col-sm-3 col-md-2 control-label">科室</label>
                    <div class="col-sm-6 col-xs-12">
                        <select name="department_id" id="department_id" class="form-control">
                            <option value="">请选择科室</option>
                            @foreach($deps as $dep)
                                <option value="{{$dep['depart_id']}}" @if($user['department_id'] == $dep['depart_id']) selected @endif>{{$dep['name']}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group clearfix">
                    <label class="col-xs-12 col-sm-3 col-md-2 control-label">角色</label>
                    <div class="col-sm-6 col-xs-12">
                        <select name="role_id[]" id="role_id" class="form-control" data-rule="required" data-msg="请选择角色" data-ok="ok" data-target="#role_error" multiple="multiple">
                            <option value="">请选择角色</option>
                            @foreach($roles as $role)
                                <option value="{{$role['id']}}" @if($user->role && in_array($role['id'],array_pluck($user->role,'id'))) selected @endif>{{$role['name']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div id="role_error"></div>
                </div>
                <div class="form-group clearfix">
                    <label class="col-xs-12 col-sm-3 col-md-2 control-label">状态</label>
                    <div class="col-sm-6">
                        <select name="status"  id="status" class="form-control"  @if($user) disabled @endif  data-rule="required" data-msg="请选择状态" data-ok="ok" data-target="#status_error">
                            @foreach(\App\Http\Models\Admin::$mp_status as $key=>$status_name)
                                <option value="{{$key}}" @if($user['status'] == $key) selected @endif>{{$status_name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div id="status_error"></div>
                </div>
                <input type="hidden" name="_token" id="_token" value="{{csrf_token()}}" />
                <div class="box-footer">
                    <button type="submit" class="btn ladda-button ajax-post" data-style="slide-up" target-form="form_single">
                        <span class="ladda-label">确 定</span>
                    </button>
                    <a class="btn" onclick="javascript:history.back(-1);return false;"> 返 回</a>
                </div>
            </div>
        </form>
    </div>
    <script src="{{ URL::asset('/followup/js/hospitaldepartment.js')}}"></script>
    <script>
        $("#role_id").select2({
            placeholder: "请选择角色"
        });

        $("#followup_group_id_user").select2({
            placeholder: "请选择随访组"
        });

        /**
         * 具有医院权限的角色时 医院必选
         * @returns {boolean}
         */
        function afterSubmit() {
            var role = $('#role_id').val();
            var hospital_id = $('#hospital_id').val();
            var flag = true;
            $.ajax({
                type : "post",
                url : "/followup/user/checkUserRole",
                data : {role: role,hospital_id:hospital_id},
                async : false,
                success : function(res){
                    if (res.code == 100) {
                        flag = false;
                        layer.msg(res.msg, {icon: 2,time:2000});
                        return false;
                    }
                }
            });

            return flag;
        }

    </script>
@endsection