@extends('backend.layouts.admin')
@section('css')
    <style>
        .input-group{
            margin-top: 5px;
        }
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
                <form method="get" style="display:inline;">
                    @include('backend.search_common.hospitalbygroup')
                    <div class="input-group">
                        <input class="form-control" name="name" value="{{$get['name']}}" placeholder="分组名称">
                    </div>
                    <div class="input-group">
                        <input class="form-control" name="username" value="{{$get['username']}}" placeholder="患者姓名">
                    </div>
                    <div class="input-group">
                        <button class="btn" type="submit"><i class="fa fa-search"></i> 搜 索</button>
                    </div>
                    <div class="input-group">
                        <a class="btn" href="{{ url('/followup/'.$CONTROLLER_NAME.'/edit') }}"><i class="fa fa-plus"></i> 新 增</a>
                    </div>
                    <div class="input-group">
                        <a class="btn btn-danger batchDrop" data-controllerName="{{$CONTROLLER_NAME}}"><i class="fa fa-close"></i> 删 除</a>
                    </div>
                </form>
            </div>
        </div>
        <div class="box-body">
            <table class="table table-bordered table-hover">
                <thead>
                <tr>
                    <th><input type="checkbox" class="selectAll" data-select="0"/></th>
                    <th>所属医院</th>
                    <th>科室</th>
                    <th>随访组</th>
                    <th>分组名称</th>
                    <th>分组患者</th>
                    <th>操作</th>
                </tr>
                </thead>
                @if (!empty($list))
                    <tbody>
                    @foreach($list as $item)
                        <tr>
                            <td><input type="checkbox" name="ids[]" value="{{$item->id}}" /></td>
                            <th>{{ $item->hospital->hospital_name }}</th>
                            <th>{{ $item->department->name }}</th>
                            <td>{{ $item->followupgroup->name }}</td>
                            <td>{{ $item->name }}</td>
                            <td>
                                @if($item->patients->isNotEmpty())
                                    {{implode(',',$item->patients->pluck('name')->toArray())}}
                                @endif
                            </td>
                            <td>
                                <a href="{{ url('/followup/'.$CONTROLLER_NAME.'/edit',['id'=>$item->id])}}" class="btn">
                                    <i class="fa fa-edit"></i> 编 辑
                                </a>
                                <a href="javascript:void(0)" data-title="增加分组成员" data-width="80%" data-height="80%" data-url="{{url('/followup/'.$CONTROLLER_NAME.'/addpatient?id='.$item->id)}}" class="btn ajax-dialog">
                                    <i class="fa fa-plus"></i> 增加患者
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
    </div>
@endsection