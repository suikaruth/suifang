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
                        <span class="input-group-addon">角色名称</span>
                        <input class="form-control" name="name" value="{{$get['name']}}">
                    </div>
                    <div class="input-group">
                        <button class="btn" type="submit"><i class="fa fa-search"></i> 搜 索</button>
                    </div>
                    <a class="btn" href="{{ url('/followup/role/edit') }}"><i class="fa fa-plus"></i> 新 增</a>
                    <a class="btn btn-danger batchDrop" data-controllerName="{{$CONTROLLER_NAME}}"><i class="fa fa-close"></i> 删 除</a>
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
                    <th>角色名称</th>
                    <th>角色描述</th>
                    <th>创建时间</th>
                    <th>操作</th>
                </tr>
                </thead>
                @if (!empty($roles))
                    <tbody>
                    @foreach($roles as $res)
                        <tr>
                            <td><input type="checkbox" name="ids[]" value="{{$res->id}}" /></td>
                            <td>{{ $res->id }}</td>
                            <td>{{ $res->name }}</td>
                            <td>{{ $res->description }}</td>
                            <td>{{ $res->created_at > 0 ? date("Y-m-d H:i:s", $res->created_at) : '' }}</td>
                            <td>
                                <a href="{{ url('/followup/role/edit',['id'=>$res->id])}}" class="btn">
                                    <i class="fa fa-edit"></i> 编 辑
                                </a>
                                <a href="{{url('/followup/role/drop',['id'=>$res->id])}}" class="btn btn-danger confirm ajax-get">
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
            {!! $roles->render() !!}
        </div>

    </div>
@endsection