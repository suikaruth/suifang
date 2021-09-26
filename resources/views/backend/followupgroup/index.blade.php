@extends('backend.layouts.admin')
@section('css')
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
                    @if($admin_id == 1)
                        <div class="input-group">
                            <select name="hospital_id" id="hospital_id" class="form-control" >
                                <option value="">请选择医院</option>
                                @foreach($hospitals as $hospital)
                                    <option value="{{$hospital['id']}}" @if($get['hospital_id'] == $hospital['id']) selected @endif>{{$hospital['hospital_name']}}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div class="input-group">
                        <select name="department_id" id="department_id" class="form-control" >
                            <option value="">请选择科室</option>
                            @foreach($deps as $dep)
                                <option value="{{$dep['depart_id']}}" @if($get['department_id'] == $dep['depart_id']) selected @endif>{{$dep['name']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <script src="{{ URL::asset('/followup/js/hospitaldepartment.js')}}"></script>
                    <div class="input-group">
                        <button class="btn" type="submit"><i class="fa fa-search"></i> 搜 索</button>
                    </div>
                    <a class="btn ajax-dialog" data-title="新增随访组" data-width="600px" data-height="400px" data-url="{{url('/followup/'.$CONTROLLER_NAME.'/edit')}}"> <i class="fa fa-plus"></i> 新 增</a>
                    <a class="btn btn-danger batchDelete"><i class="fa fa-close"></i> 删 除</a>
                </form>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            <table class="table table-bordered table-hover">
                <thead>
                <tr>
                    <th><input type="checkbox" class="selectAll" data-select="0"/></th>
                    <th>ID</th>
                    @if($admin_id == 1)
                        <th>所属医院</th>
                    @endif
                    <th>随访组名称</th>
                    <th>组长</th>
                    <th>科室</th>
                    <th>创建时间</th>
                    <th>操作</th>
                </tr>
                </thead>
                @if (!empty($list))
                    <tbody>
                    @foreach($list as $item)
                        <tr>
                            <td><input type="checkbox" name="ids[]" value="{{$item->id}}" /></td>
                            <td>{{ $item->id }}</td>
                            @if($admin_id == 1)
                                <td>{{ $item->hospital->hospital_name }}</td>
                            @endif
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->leader_name }}</td>
                            <td>{{ $item->department->name }}</td>
                            <td>{{ $item->created_at }}</td>
                            <td>
                                <a href="javascript:void(0)" data-title="增加随访组成员" data-width="100%" data-height="90%" data-url="{{url('/followup/'.$CONTROLLER_NAME.'/addadmin',['id'=>$item->id])}}" class="btn ajax-dialog">
                                    <i class="fa fa-edit"></i> 增加护士/医生
                                </a>
                                <a href="javascript:void(0)" data-id="{{$item->id}}" data-url="{{url('/followup/'.$CONTROLLER_NAME.'/drop',['id'=>$item->id])}}" class="btn btn-danger delete">
                                    <i class="fa fa-trash-o"></i> 删 除
                                </a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                @else
                    <tbody>
                    <tr class="odd">
                        <td colspan="7" class="text-center" valign="top">无数据</td>
                    </tr>
                    </tbody>
                @endif
            </table>
        </div>
        <!-- /.box-body -->
        <div class="box-footer clearfix text-center">
            {!! $list->render() !!}
        </div>
        <script type="text/javascript">
            $("#hospital_id").select2();
            $("#department_id").select2();
            $(".batchDelete").click(function(){
                var isSelected = false;
                var ids = [] ;
                $("input[name^=ids]").each(function () {
                    if($(this).is(":checked")){
                        ids.push($(this).val());
                        isSelected = true;
                    }
                });

                if(!isSelected){
                    alert("无选择项");
                    return false;
                }
                $.post('/followup/followupgroup/batchDelete',{ids:ids,check:1},function (data) {
                    var confirm = false;
                    if(data.code == 100){
                        confirm = true
                    }
                    if (confirm){
                        layer.confirm("随访组下的所属患者分组也会被删除，是否确定删除？",{icon:3},function () {
                            $.post('/followup/followupgroup/batchDelete',{ids:ids},function (data) {
                                if(data.code == 200){
                                    obalert(data);
                                    window.location.reload();
                                } else{
                                    obalert(data);
                                    return;
                                }
                            });
                        })
                    }else{
                        $.post('/followup/followupgroup/batchDelete',{ids:ids},function (data) {
                            if(data.code == 200){
                                obalert(data);
                                window.location.reload();
                            } else{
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
                    $.post('/followup/followupgroup/delete',{ids:ids,check:1},function (data) {
                        var confirm = false;
                        if(data.code == 100){
                            confirm = true
                        }
                        if (confirm){
                            layer.confirm("随访组下的所属患者分组也会被删除，是否确定删除？",{icon:3},function () {
                                $.post('/followup/followupgroup/delete',{ids:ids},function (data) {
                                    if(data.code == 200){
                                        obalert(data);
                                        window.location.reload();
                                    } else{
                                        obalert(data);
                                        return;
                                    }
                                });
                            })
                        }else{
                            $.post('/followup/followupgroup/delete',{ids:ids},function (data) {
                                if(data.code == 200){
                                    obalert(data);
                                    window.location.reload();
                                } else{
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