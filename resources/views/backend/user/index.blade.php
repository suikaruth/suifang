@extends('backend.layouts.admin')
@section('css')
    <style>
        .table tr td {
            text-align: center;
        }
    </style>
@endsection
@section('js')
@endsection
@section('content')
    <div class="box">
        <div class="box-header">
            <div class="searchbar">
                <form method="get">
                    <div class="input-group">
                        <select name="hospital_id" id="hospital_id" class="form-control">
                            <option value="">请选择医院</option>
                            @foreach($hospitals as $hospital)
                                <option value="{{$hospital['id']}}"
                                        @if($get['hospital_id'] == $hospital['id']) selected @endif>{{$hospital['hospital_name']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-group">
                        <select name="department_id" id="department_id" class="form-control">
                            <option value="">请选择科室</option>
                            @foreach($deps as $dep)
                                <option value="{{$dep['depart_id']}}"
                                        @if($get['department_id'] == $dep['depart_id']) selected @endif>{{$dep['name']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-group">
                        <input class="form-control" name="name" placeholder="用户名" autocomplete="off"
                               value="{{$get['name']}}">
                    </div>
                    <div class="input-group">
                        <button class="btn" type="submit"><i class="fa fa-search"></i> 搜 索</button>
                    </div>
                    <a class="btn" href="{{ url('/followup/user/add') }}"><i class="fa fa-plus"></i> 新 增</a>
                    <a class="btn btn-danger batchDelete" data-controllerName="{{$CONTROLLER_NAME}}"><i
                                class="fa fa-close"></i> 删 除</a>
                </form>
            </div>
        </div>
        <div class="box-body">
            <table class="table table-bordered table-hover text-nowrap">
                <thead>
                <tr>
                    <th><input type="checkbox" class="selectAll" data-select="0"/></th>
                    <th>ID</th>
                    <th>所属医院</th>
                    <th>科室</th>
                    <th>登录账号</th>
                    <th>姓名</th>
                    <th>状态</th>
                    <th>操作</th>
                </tr>
                </thead>
                @if (!empty($users))
                    <tbody>
                    @foreach($users as $res)
                        <tr>
                            <td><input type="checkbox" name="ids[]" value="{{$res->id}}"/></td>
                            <td>{{ $res->id }}</td>
                            <td>{{ $res->hospital->hospital_name }}</td>
                            <td>{{ $res->department->name }}</td>
                            <td>{{ $res->user_number }}</td>
                            <td>{{ $res->realname }}</td>
                            <td id="td_{{$res->id}}">{{ \App\Http\Models\Admin::$mp_status[$res->status] }}</td>
                            <td>
                                <a href="{{ url('/followup/user/edit',['id'=>$res->id])}}" class="btn">
                                    <i class="fa fa-edit"></i> 编 辑
                                </a>
                                <a id="a_{{$res->id}}" href="javascript:void(0);" class="btn"
                                   onclick="changeStatus('{{$res->id}}')">
                                    @if($res->status == 2)
                                        <i class="fa fa-edit"></i> 启用
                                    @else
                                        <i class="fa fa-edit"></i> 禁用
                                    @endif
                                </a>
                                <a href="{{ url('/followup/user/paswordReset',['id'=>$res->id])}}" class="btn ajax-get">
                                    <i class="fa fa-key"></i> 密码重置
                                </a>
                                <a href="javascript:void(0)" data-id="{{$res->id}}"
                                   class="btn btn-danger delete">
                                    <i class="fa fa-trash-o"></i> 删 除
                                </a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                @else
                    <tbody>
                    <tr class="odd">
                        <td colspan="8" class="text-center" valign="top">无数据</td>
                    </tr>
                    </tbody>
                @endif
            </table>
        </div>
        <div class="box-footer clearfix text-center">
            {!! $users->render() !!}
        </div>
        <script type="text/javascript">

            $("#hospital_id").select2();
            $("#department_id").select2();

            $("#hospital_id").change(function () {
                var dataList = [];
                $.ajax({
                    type: "get",
                    url: "/followup/ajax/getDepartmentNotGroup",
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
                $("#department_id").empty();
                $("#department_id").select2({
                    data: dataList,
                    placeholder: '请选择科室',
                    language: "zh-CN",
                    allowClear: true
                })
            });

            function changeStatus(id) {
                $.get('/followup/user/changeStatus/' + id, {}, function (res) {
                    if (res.code == 100) {
                        obalert(res);
                        return false;
                    }
                    var status = $("#td_" + id).text();
                    if (status == '禁用') {
                        $("#td_" + id).text('启用');
                        $("#a_" + id).html("<i class='fa fa-edit'></i> 禁用");
                    } else {
                        $("#td_" + id).text('禁用');
                        $("#a_" + id).html("<i class='fa fa-edit'></i> 启用");
                    }
                })
            }

            $(document).on("click", ".delete", function () {
                var id = $(this).data('id');
                layer.confirm("是否确定删除？", {icon: 3}, function () {
                    $.post('/followup/user/delete', {ids: id}, function (data) {
                        if (data.code == 200) {
                            obalert(data);
                            window.location.reload();
                        } else {
                            obalert(data);
                            return;
                        }
                    });
                })
            });

            $(document).on("click", ".batchDelete", function () {
                var isSelected = false;
                var ids = [];
                $("input[name^=ids]").each(function () {
                    if ($(this).is(":checked")) {
                        ids.push($(this).val());
                        isSelected = true;
                    }
                });

                if (!isSelected) {
                    layer.msg("暂未勾选用户数据", {icon: 2, time: 2000});
                    return false;
                }

                layer.confirm("是否确定删除？", {icon: 3}, function () {
                    $.post('/followup/user/delete', {ids: ids}, function (data) {
                        if (data.code == 200) {
                            obalert(data);
                            window.location.reload();
                        } else {
                            obalert(data);
                            return;
                        }
                    });
                })

            })

        </script>

    </div>
@endsection