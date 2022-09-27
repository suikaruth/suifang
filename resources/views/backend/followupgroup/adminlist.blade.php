@extends('backend.layouts.adminNoHead')
@section('content')
    <style type="text/css">
        .w40 {
            width: 40px;
        }
    </style>



    <div class="box-header">
        <div class="searchbar">
            <form method="get">
                @include('backend.search_common.hospital')
                <div class="input-group">
                    <input type="text" name="name" class="form-control" value="{{$get['name']}}" placeholder="姓名">
                </div>
                <div class="input-group">
                    <button class="btn" type="submit"><i class="fa fa-search"></i> 搜 索</button>
                </div>
            </form>
        </div>
    </div>

    <div class="box-body">
        <table class="table table-bordered table-hover">
            <thead>
            <tr>
                <th width="20%">工号</th>
                <th width="20%">姓名</th>
                <th width="20%">医院</th>
                <th width="20%">科室</th>
                <th width="20%">操作</th>
            </tr>
            </thead>
            @if ($list->isNotEmpty())
                <tbody>
                @foreach($list as $item)
                    <tr>
                        <td align="center">{{ $item->user_number }}</td>
                        <td align="center">{{ $item->realname }}</td>
                        <td align="center">{{ $item->hospital->hospital_name}}</td>
                        <td align="center">{{ $item->department->name}}</td>
                        <td align="center">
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
                </tbody>
                @if($list->hasPages() > 0)
                    <tr>
                        <td colspan="5" align="center"> {!! $list->render() !!}</td>
                    </tr>
                @endif
            @else
                <tr class="odd">
                    <td colspan="5" class="text-center" valign="top">无数据</td>
                </tr>
            @endif
        </table>
    </div>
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
@endsection
