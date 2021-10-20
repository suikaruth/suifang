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
                        <span class="input-group-addon">随访组名称</span>
                        <input class="form-control" name="name" value="{{$get['name']}}">
                    </div>
                    <div class="input-group">
                        <button class="btn" type="submit"><i class="fa fa-search"></i> 搜 索</button>
                    </div>
                    <a class="btn ajax-dialog" data-title="新增随访组" data-width="75%" data-height="70%"
                       data-url="{{ route('group.add')}}"><i class="fa fa-plus"></i> 新 增</a>
                    <a class="btn btn-danger batchDelete"><i class="fa fa-close"></i> 删 除</a>
                </form>
            </div>
        </div>
        <div class="box-body">
            <table class="table table-bordered table-hover">
                <thead>
                <tr>
                    <th><input type="checkbox" class="selectAll" data-select="0"/></th>
                    <th>ID</th>
                    <th>随访组名称</th>
                    <th>创建时间</th>
                    <th>操作</th>
                </tr>
                </thead>
                @if (!empty($list))
                    <tbody>
                    @foreach($list as $item)
                        <tr>
                            <td><input type="checkbox" name="ids[]" value="{{$item->id}}"/></td>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->created_at }}</td>
                            <td>
                                <a href="javascript:void(0)" data-title="增加随访组成员" data-width="100%" data-height="100%"
                                   data-url="{{url('/followup/followupgroup/addadmin',['id'=>$item->id])}}"
                                   class="btn ajax-dialog">
                                    <i class="fa fa-edit"></i> 增加护士/医生
                                </a>
                                <a href="javascript:void(0)" data-title="编辑" data-width="75%" data-height="70%"
                                   data-url="{{route('group.edit', ['info' => $item->id])}}"
                                   class="btn ajax-dialog">
                                    <i class="fa fa-edit"></i> 编 辑
                                </a>
                                <a href="javascript:void(0)" data-id="{{$item->id}}"
                                   data-url="{{url('/followup/followupgroup/drop',['id'=>$item->id])}}"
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
                        <td colspan="5" class="text-center" valign="top">无数据</td>
                    </tr>
                    </tbody>
                @endif
            </table>
        </div>

        <div class="box-footer clearfix text-center">
            {!! $list->render() !!}
        </div>
        <script type="text/javascript">
            $(".batchDelete").click(function () {
                var isSelected = false;
                var ids = [];
                $("input[name^=ids]").each(function () {
                    if ($(this).is(":checked")) {
                        ids.push($(this).val());
                        isSelected = true;
                    }
                });

                if (!isSelected) {
                    alert("无选择项");
                    return false;
                }
                $.post('/followup/followupgroup/batchDelete', {ids: ids, check: 1}, function (data) {
                    var confirm = false;
                    if (data.code == 100) {
                        confirm = true
                    }
                    if (confirm) {
                        layer.confirm("随访组下的所属患者分组也会被删除，是否确定删除？", {icon: 3}, function () {
                            $.post('/followup/followupgroup/batchDelete', {ids: ids}, function (data) {
                                if (data.code == 200) {
                                    obalert(data);
                                    window.location.reload();
                                } else {
                                    obalert(data);
                                    return;
                                }
                            });
                        })
                    } else {
                        $.post('/followup/followupgroup/batchDelete', {ids: ids}, function (data) {
                            if (data.code == 200) {
                                obalert(data);
                                window.location.reload();
                            } else {
                                obalert(data);
                                return;
                            }
                        });
                    }
                });
            })
            $(".delete").each(function () {
                $(this).click(function () {
                    var ids = $(this).data('id');
                    $.post('/followup/followupgroup/delete', {ids: ids, check: 1}, function (data) {
                        var confirm = false;
                        if (data.code == 100) {
                            confirm = true
                        }
                        if (confirm) {
                            layer.confirm("随访组下的所属患者分组也会被删除，是否确定删除？", {icon: 3}, function () {
                                $.post('/followup/followupgroup/delete', {ids: ids}, function (data) {
                                    if (data.code == 200) {
                                        obalert(data);
                                        window.location.reload();
                                    } else {
                                        obalert(data);
                                        return;
                                    }
                                });
                            })
                        } else {
                            $.post('/followup/followupgroup/delete', {ids: ids}, function (data) {
                                if (data.code == 200) {
                                    obalert(data);
                                    window.location.reload();
                                } else {
                                    obalert(data);
                                    return;
                                }
                            });
                        }
                    });
                });
            });
        </script>
    </div>
@endsection