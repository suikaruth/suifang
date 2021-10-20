<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>随访系统</title>
    <link rel="stylesheet" href="{{ URL::asset('/followup/ext/adminlte/bootstrap/css/bootstrap.min.css') }}">
    <script src="{{ URL::asset('/followup/ext/adminlte/plugins/jQuery/jquery-2.2.3.min.js') }}"></script>
    <script src="{{ URL::asset('/followup/ext/adminlte/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ URL::asset('/followup/ext/layer/layer/layer.js') }}"></script>
    <link rel="stylesheet" href="{{ URL::asset('/followup/ext/font-awesome/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('/followup/ext/ionicons/css/ionicons.min.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('/followup/css/backend_skin') }}.css">
    {!! Html::style('/followup/ext/select2/dist/css/select2.min.css') !!}
    {!! Html::script('/followup/ext/select2/dist/js/select2.full.min.js',['type'=>'text/javascript']) !!}
    <style type="text/css">
        .w40 {
            width: 40px;
        }

        .box-body {
            margin-top: 10px !important;
            padding-bottom: 0 !important;
        }
        .select2-container--default .select2-selection--single{
            height: 34px;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered{
            line-height: 34px;
        }
    </style>
</head>
<body>
<div class="main">

    <table class="table table-bordered table-hover">
        <form method="get">
            <tr>
                <td>
                    <input type="text" name="name" class="form-control" value="{{$get['name']}}"
                           placeholder="姓名">
                </td>
                <td><select name="hospital_id" id="hospital_id" class="form-control">
                        <option value="">请选择医院</option>
                        @foreach($hospitals as $hospital)
                            <option value="{{$hospital['id']}}" @if($get['hospital_id'] == $hospital['id']) selected @endif>{{$hospital['hospital_name']}}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <select name="department_id" id="department_id" class="form-control">
                        <option value="">请选择科室</option>
                        @foreach($deps as $dep)
                            <option value="{{$dep['depart_id']}}"
                                    @if($get['department_id'] == $dep['depart_id']) selected @endif>{{$dep['name']}}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="submit" class="btn btn-sm btn-primary" value="搜索"/>
                </td>
            </tr>
        </form>
        <tr>
            <th width="20%">工号</th>
            <th width="20%">姓名</th>
            <th width="20%">科室</th>
            <th width="40%">操作</th>
        </tr>
        @if ($list->isNotEmpty())
            @foreach($list as $item)
                <tr>
                    <td>{{ $item->user_number }}</td>
                    <td>{{ $item->realname }}</td>
                    <td>{{ $item->department->name}}</td>
                    <td>
                        <a href="javascript:void(0);" data-id="{{$item->id}}"
                           @if(!in_array($item->id,$admin_ids)) style="display: none;" @endif
                           onclick="addfollowupgroup('{{$get['followup_group_id']}}','{{$item->id}}','{{$item->realname}}')"
                           class="btn-sm btn-primary w40 add add-{{ $item->id }}">
                            <i class="fa fa-plus-square"></i>
                        </a>
                        <a href="javascript:void(0);" data-id="{{$item->id}}"
                           @if(in_array($item->id,$admin_ids)) style="display: none;" @endif
                           onclick="deletefollowupgroup('{{$get['followup_group_id']}}','{{$item->id}}','{{$item->realname}}')"
                           class="btn-sm btn-primary w40 delete-{{ $item->id }}">
                            <i class="fa fa-trash-o"></i>
                        </a>
                    </td>
                </tr>
            @endforeach
            @if($list->hasPages() > 0)
                <tr>
                    <td colspan="4" align="center"> {!! $list->render() !!}</td>
                </tr>
            @endif
        @else
            <tr class="odd">
                <td colspan="4" class="text-center" valign="top">无数据</td>
            </tr>
        @endif
    </table>
    <script type="text/javascript">
        $(document).ready(function () {
            init();
        });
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
                placeholder: '请选择科室',//默认文字提示
                language: "zh-CN",//汉化
                allowClear: true//允许清空
            })
        });

        /**
         * 增加用户
         */
        function addfollowupgroup(followupgroup_id, admin_id, admin_name) {
            $(".add-" + admin_id).hide();
            $(".delete-" + admin_id).show();
            parent.addmember(followupgroup_id, admin_id, admin_name);
        }

        /**
         * 删除用户
         */
        function deletefollowupgroup(followupgroup_id, admin_id, admin_name) {
            $(".add-" + admin_id).show();
            $(".delete-" + admin_id).hide();
            parent.deletemember(followupgroup_id, admin_id, admin_name);
        }

        /**
         * 设为组长
         */
        function setleader(followupgroup_id, admin_id) {
            $(".add-" + admin_id).hide();
            $(".delete-" + admin_id).show();
            parent.setleader(followupgroup_id, admin_id, false);
        }

        /**
         * 数据初始化
         */
        function init() {
            var add_ids = [];
            var leader = 0;
            $(window.parent.document).find("input[name^=admin_ids]").each(function () {
                add_ids.push($(this).val());
                if ($(this).parent().hasClass('active')) {
                    leader = $(this).val();
                }
            });

            $(".add").each(function () {
                var id = $(this).data('id');
                if (in_array(id, add_ids)) {
                    $(".add-" + id).hide();
                    $(".delete-" + id).show();
                } else {
                    $(".add-" + id).show();
                    $(".delete-" + id).hide();
                }
            });
        }

        function in_array(search, array) {
            for (var i in array) {
                if (array[i] == search) {
                    return true;
                }
            }
            return false;
        }
    </script>
</div>
</body>
</html>