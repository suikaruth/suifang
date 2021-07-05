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
                        <span class="input-group-addon">名称</span>
                        <input class="form-control" name="name" value="">
                    </div>
                    <div class="input-group">
                        <span class="input-group-addon">菜单</span>
                        <select name="pid" id="pid" class="form-control">
                            <option value="">请选择菜单</option>
                            @foreach($menu_select as $menu)
                                <option value="{{ $menu['id']  }}" @if($get['pid'] == $menu['id']) selected @endif>{{ $menu['name']  }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-group">
                        <button class="btn" type="submit"><i class="fa fa-search"></i> 搜 索</button>
                    </div>
                    <a class="btn" href="{{url('/followup/menu/edit')}}"><i class="fa fa-plus"></i> 新 增</a>
                    <a class="btn btn-danger batchDrop" data-controllerName="{{$CONTROLLER_NAME}}"><i class="fa fa-close"></i> 删 除</a>
                </form>
            </div>
        </div>
        <script type="text/javascript">
            $("#pid").select2();
        </script>
        <!-- /.box-header -->
        <div class="box-body">
            <table  class="table table-bordered table-hover">
                <thead>
                <tr>
                    <th><input type="checkbox" class="selectAll" data-select="0" /></th>
                    <th>名称</th>
                    <th>排序</th>
                    <th>url</th>
                    <th>图标</th>
                    <th>隐藏</th>
                    <th>操作</th>
                </tr>
                </thead>
                @if (count($list) > 0)
                <tbody>
                @foreach($list as $vo)
                <tr>
                    <td><input type="checkbox" name="ids[]" value="{{$vo['id']}}" /></td>
                    <td>{{$vo['name']}}</td>
                    <td>{{$vo['sort']}}</td>
                    <td>{{$vo['url']}}</td>
                    <td>{{$vo['icon']}}</td>
                    <td>{{$vo['format_is_hide']}}</td>
                    <td>
                        <a class="btn" href="{{url('/followup/menu/edit', array('id' => $vo['id']))}}"><i class="fa fa-edit"></i> 编 辑</a>
                        &nbsp;
                        <a class="btn btn-danger confirm ajax-get"  href="{{url('/followup/menu/drop', array('id' => $vo['id']))}}"><i class="fa fa-trash-o"></i> 删 除</a>
                    </td>
                </tr>
                @endforeach
                </tbody>
                @else
                <tbody><tr class="odd"><td colspan="7" class="text-center" valign="top">无数据</td></tr></tbody>
                @endif
            </table>
        </div>
        <!-- /.box-body -->

        <div class="box-footer clearfix text-center">
            {!! $list->render() !!}
        </div>

    </div>
@endsection