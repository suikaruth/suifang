@extends('backend.layouts.admin')
@section('css')
    <style>
        .input-group{
            margin-top: 5px;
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
                    <div class="input-group">
                        <input class="form-control" name="name" value="{{$get['name']}}" placeholder="分组名称">
                    </div>
                    <!--<div class="input-group">
                        <select name="followup_group_id" id="followup_group_id" class="form-control">
                            <option value="">请选择随访组</option>                           
                                @foreach($groups as $gp)
                                    <option value="{{$gp['id']}}" @if(is_numeric($get['followup_group_id']) && $get['followup_group_id'] == $gp['id']) selected @endif>{{$gp['name']}}</option>
                                @endforeach                         
                        </select>
                    </div>-->
                    <input name="followup_group_id" id="followup_group_id" value="{{$current_group->id}}" type="hidden">
                    <div class="input-group">
                        <select name="hospital_id" id="hospital_id" class="form-control" >
                            <option value="">请选择医院</option>
                            @foreach($hospitals as $hospital)
                                <option value="{{$hospital['id']}}" @if($get['hospital_id'] == $hospital['id']) selected @endif>{{$hospital['hospital_name']}}</option>
                            @endforeach
                        </select>
                    </div>
                   
                    <div class="input-group">
                        <select name="department_id" id="department_id" class="form-control">
                            <option value="">请选择科室</option>
                            @if(!empty($get['department_id']) || !empty($get['hospital_id']) || !empty($hospital_id))
                                @foreach($deps as $dp)
                                    <option value="{{$dp['depart_id']}}" @if(is_numeric($get['department_id']) && $get['department_id'] == $dp['depart_id']) selected @endif>{{$dp['name']}}</option>
                                @endforeach
                            @endif
                        </select>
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
                <script src="{{ URL::asset('/followup/js/hospitaldepartment.js')}}"></script>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            <table class="table table-bordered table-hover">
                <thead>
                <tr>
                    <th><input type="checkbox" class="selectAll" data-select="0"/></th>
                    <!-- @if($admin_id == 1)
                        <th>所属医院</th>
                    @endif
                   <th>科室</th>-->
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
                            <!--@if($admin_id == 1)
                                <td>{{ $item->hospital->hospital_name }}</td>
                            @endif
                            <td>{{ $item->department->name }}</td>-->
                            <td>{{ $item->followup_name }}</td>
                            <td>{{ $item->group_name }}</td>
                            <td>{{ $item->patients }}</td>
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
        <!-- /.box-body -->

        <div class="box-footer clearfix text-center">
            {!! $list->render() !!}
        </div>

    </div>
@endsection