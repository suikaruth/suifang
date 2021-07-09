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
                        <span class="input-group-addon">科室名称</span>
                        <input class="form-control" name="name" value="{{$get['name']}}">
                    </div>
                        <div class="input-group">
                            <button class="btn" type="submit"><i class="fa fa-search"></i> 搜 索</button>
                        </div>
{{--                        <a class="btn" href="{{ url('/followup/'.$CONTROLLER_NAME.'/edit') }}"><i class="fa fa-plus"></i> 新 增</a>--}}
{{--                        <a class="btn btn-danger batchDrop" data-controllerName="{{$CONTROLLER_NAME}}"><i class="fa fa-close"></i> 删 除</a>--}}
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
                    <th>科室名称</th>
                    <th>科室负责人</th>
                    @if($admin_id == 1)
                        <th>排序号</th>
                        <th>创建时间</th>
                        <th>操作</th>
                    @endif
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
                            <td>{{ $item->admin->realname }}</td>
                            @if($admin_id == 1)
                                <td>{{ $item->sort }}</td>
                                <td>{{ $item->created_at > 0 ? date("Y-m-d H:i:s", $item->created_at) : '' }}</td>
                                <td>
                                    <a href="{{ url('/followup/'.$CONTROLLER_NAME.'/edit',['id'=>$item->id])}}" class="btn">
                                        <i class="fa fa-edit"></i> 编 辑
                                    </a>
                                    <a href="{{url('/followup/'.$CONTROLLER_NAME.'/drop',['id'=>$item->id])}}" class="btn btn-danger confirm ajax-get">
                                        <i class="fa fa-trash-o"></i> 删 除
                                    </a>
                                </td>
                            @endif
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

    </div>
@endsection