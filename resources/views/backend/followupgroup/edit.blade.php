@extends('backend.layouts.adminNoHead')
@section('css')
    <style>
        .form-group {
            display: flex;
        }

        .form-group label {
            width: 100px;
        }

        .input-text {
            width: 300px;
        }

        .select2-container--default .select2-selection--single {
            border-radius: 4px !important;
        }

        .select2-container {
            width: 300px !important;
        }
    </style>
@endsection
@section('content')
    <div class="box">
        <form action="{{route('group.edit', ['info' => $info->id])}}" method="post" class="form_single">
            <div class="box-body">
                <div class="form-group">
                    <label><span class="red_icon">*</span>随访组名称</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="name" placeholder="随访组名称"
                               value="{{ $info->name }}" data-rule="required" style="width: 300px;">
                    </div>
                </div>
                <div class="form-group">
                    <label><span class="red_icon">*</span>绑定数据</label>
                    <div class="col-sm-4">
                        <select name="hospital_id" id="hospital_id" class="form-control">
                            <option value="">请选择医院</option>
                            @foreach($hospitals as $hospital)
                                <option value="{{$hospital['id']}}">{{$hospital['hospital_name']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-4">
                        <select name="department_id" id="department_id" class="form-control">
                            <option value="">请选择科室</option>
                        </select>
                    </div>
                    <div class="col-sm-1 btn-add">
                        <a href="javascript:void(0)" class="btn">
                            <i class="fa fa-plus"></i>
                        </a>
                    </div>
                </div>
                <div class="bind-content">
                    @if($info->departments->isNotEmpty())
                        @foreach($info->departments as $department)
                            <div class="form-group">
                                <label></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control input-text" name="hospital_name[]"
                                           value="{{$department->hospital->hospital_name}}" readonly>
                                </div>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control input-text" name="depart_name[]"
                                           value="{{$department->name}}" readonly>
                                    <input type="hidden" class="form-control input-text" name="depart_ids[]"
                                           value="{{$department->depart_id}}">
                                </div>
                                <div class="col-sm-1 btn-bind">
                                    <a href="javascript:void(0)" class="btn">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
                <div class="box-footer">
                    <input type="hidden" id="dialog" value="1">
                    <button type="submit" class="btn btn-primary ladda-button ajax-post" data-style="slide-up"
                            target-form="form_single">
                        <span class="ladda-label">确 定</span>
                    </button>
                </div>
        </form>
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

        // $("#department_id").change(function () {
        //     var hospital_name = $("#hospital_id").find("option:selected").text();
        //     var depart_id = $("#department_id").val();
        //     var depart_name = $("#department_id").find("option:selected").text();
        //
        //     var html = '<div class="form-group">'
        //         + '<label></label>'
        //         + '<div class="col-sm-4">'
        //         + '<input type="text" class="form-control input-text" name="hospital_name[]"  value="' + hospital_name + '" readonly>'
        //         + '</div>'
        //         + '<div class="col-sm-4">'
        //         + '<input type="text" class="form-control input-text" name="depart_name[]" value="' + depart_name + '" readonly>'
        //         + '<input type="hidden" class="form-control input-text" name="depart_ids[]" value="' + depart_id + '">'
        //         + '</div>'
        //         + '<div class="col-sm-1 btn-bind">'
        //         + '<a href="javascript:void(0)" class="btn">'
        //         + '<i class="fa fa-trash"></i>'
        //         + '</a>';
        //     +'</div>';
        //
        //     $(".bind-content").append(html);
        //
        // });

        $(".btn-add").click(function () {

            var hospital_name = $("#hospital_id").find("option:selected").text();
            var depart_id = $("#department_id").val();
            var depart_name = $("#department_id").find("option:selected").text();

            if(!hospital_name || !depart_id || !depart_name){
                layer.msg('请选择医院和科室数据');
                return;
            }
            var html = '<div class="form-group">'
                + '<label></label>'
                + '<div class="col-sm-4">'
                +   '<input type="text" class="form-control input-text" name="hospital_name[]"  value="'+hospital_name+'" readonly>'
                + '</div>'
                + '<div class="col-sm-4">'
                +   '<input type="text" class="form-control input-text" name="depart_name[]" value="'+depart_name+'" readonly>'
                +   '<input type="hidden" class="form-control input-text" name="depart_ids[]" value="'+depart_id+'">'
                + '</div>'
                + '<div class="col-sm-1 btn-bind">'
                +   '<a href="javascript:void(0)" class="btn">'
                +       '<i class="fa fa-trash"></i>'
                +   '</a>';
            + '</div>';

            $(".bind-content").append(html);

            //初始化医院、科室数据
            $('#hospital_id').val($('#hospital_id option:eq(0)').val()).select2();
            $("#department_id").empty();
            $("#department_id").append('<option value="">请选择科室</option>');
            $("#department_id").select2();


        });

        //删除绑定数据
        $(document).on('click', '.btn-bind', function (event) {
            $(this).parent().remove();
        });

        /**
         * 具有医院权限的角色时 医院必选
         * @returns {boolean}
         */
        function afterSubmit() {
            var role = $('#role_id').val();
            var hospital_id = $('#admin_hospital').val();
            var group_id = $('#followup_group_id_user').val();
            var flag = true;
            $.ajax({
                type : "post",
                url : "/followup/user/checkUserRole",
                data : {role: role,hospital_id:hospital_id,group_id:group_id},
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