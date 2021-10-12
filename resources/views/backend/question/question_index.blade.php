@extends('backend.layouts.admin')
@section('css')
@endsection
@section('js')
@endsection
@section('content')
    <div class="box">
        <div class="box-header">
            <div class="searchbar">
                <form method="get"  action="{{url('/followup/question/index')}}" style="display:inline;">
                    <div class="input-group">
                        <span class="input-group-addon">题目</span>
                        <input class="form-control" name="question" value="{{$get['question']}}">
                    </div>
                    <div class="input-group">
                        <span class="input-group-addon">题型分类</span>
                        <select name="type" id="type" class="form-control">
                            <option value="">请选择题型</option>
                            @foreach($type_array as $key => $type)
                                <option value="{{$key}}" @if($get['type'] == $key) selected @endif>{{$type}}</option>
                            @endforeach
                        </select>
                    </div>
                    <!--@if($admin_id == 1)
                    <div class="input-group">
                        <span class="input-group-addon">所属医院</span>
                        <select name="hospital_id" id="hospital_id" class="form-control">
                            <option value="">请选择医院</option>
                            @foreach($hospitals as $hospital)
                                <option value="{{$hospital['id']}}" @if($get['hospital_id'] == $hospital['id']) selected @endif>{{$hospital['hospital_name']}}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <div class="input-group">
                        <span class="input-group-addon">科室</span>
                        <select name="department_id" id="department_id" class="form-control">
                            <option value="">请选择科室</option>
                            @foreach($deps as $dp)
                                <option value="{{$dp['depart_id']}}" @if(is_numeric($get['department_id']) && $get['department_id'] == $dp['depart_id']) selected @endif>{{$dp['name']}}</option>
                            @endforeach
                        </select>
                    </div>-->
                    <div class="input-group">
                        <button class="btn" type="submit"><i class="fa fa-search"></i> 搜 索</button>
                    </div>
                </form>
                <div class="input-group">
                    <a class="btn" href="{{url('/followup/question/edit')}}" style="float: right"><i class="fa fa-plus"></i> 新 增</a>
                </div>
            </div>
            <script type="text/javascript">
                $("#type").select2();
                //$("#hospital_id").select2();
                //$("#department_id").select2();
            </script>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            <table  class="table table-bordered table-hover">
                <thead>
                <tr>
                    <th>序号</th>
                    <th>题目</th>
                    <th>诊断</th>
                    <th>题型分类</th>
                   <!-- @if($admin_id == 1)
                        <th>所属医院</th>
                    @endif
                    <th>科室</th>-->
                    <th>操作</th>
                </tr>
                </thead>
                @if (count($list) > 0)
                    <tbody>
                    @foreach($list as $ke => $vo)
                        <tr>
                            <th>{{($ke+1)+20*(($_GET['page']??1)-1)}}</th>
                            <th>{{$vo['question']}}</th>
                            <th>{{$vo['disease']}}</th>
                            <th>{{$vo['type']}}</th>
                            <!--@if($admin_id == 1)
                                <th>{{$vo['hospital']['hospital_name']}}</th>
                            @endif
                            <th>{{$vo['department']['name']}}</th>-->
                            <th>
                                <a class="btn" href="{{url('/followup/question/detail', array('id' => $vo['id']))}}"><img src="{{ URL::asset('/followup/img/detail.png') }}" style="width: 16px;height: 14px;"> 查 看</a>
                                <a class="btn" href="{{url('/followup/question/edit', array('id' => $vo['id']))}}"><i class="fa fa-edit"></i> 编 辑</a>
                                <a class="btn btn-danger confirm ajax-get"  href="{{url('/followup/question/drop', array('id' => $vo['id']))}}"><i class="fa fa-trash-o"></i> 删 除</a>
                            </th>
                        </tr>
                    @endforeach
                    </tbody>
                @else
                    <tbody><tr class="odd"><td colspan="5" class="text-center" valign="top">无数据</td></tr></tbody>
                @endif
            </table>
        </div>
        <!-- /.box-body -->

        <div class="box-footer clearfix text-center">
            {!! $list->render() !!}
        </div>

    </div>
    <script>

        // $('.detail').click(function () {
        //     var id = $(this).attr('data-id');
        //     layer.open({
        //         type: 2,
        //         title: '查看内容',
        //         shadeClose: false,
        //         shade: 0.3,
        //         area: ['40%', '40%'],
        //         btn:['关闭'],
        //         content: '/followup/question/detail?id='+id,
        //     })
        // });
        
    </script>
@endsection