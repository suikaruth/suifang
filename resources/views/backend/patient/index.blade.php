@extends('backend.layouts.admin')
@section('css')
    <style>
        .box-body{
            width: 100%;
            overflow-x: auto;
        }
        .table{
            width: 110%;
            max-width: 110%;
        }
        .table th:last-child,  .table tr td:last-child {
            position: sticky;
            right: 0;
            z-index: 1;
            background-color: #f5f7fa;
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
                        <input class="form-control" name="name" value="{{$get['name']}}" placeholder="患者名称">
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
                    <script src="{{ URL::asset('/followup/js/hospital_followup.js')}}"></script>
                    <div class="input-group">
                        <input class="form-control" name="ruyuan_zhengduan" value="{{$get['ruyuan_zhengduan']}}" placeholder="入院诊断">
                    </div>
                    <div class="input-group">
                        <select name="followup_group_id" id="followup_group_id" class="form-control" >
                            <option value="">请选择随访组</option>
                            @foreach($groups as $group)
                                <option value="{{$group['id']}}" @if($get['followup_group_id'] == $group['id']) selected @endif>{{$group['name']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-group">
                        <button class="btn" type="submit"><i class="fa fa-search"></i> 搜 索</button>
                    </div>
                </form>
            </div>
            <div class="toolbar" style="margin-top: 10px;">
                <!--<a href="javascript:void(0);"  data-title="出院患者信息同步" data-width="90%" data-height="80%"  class="btn open-dialog">
                    <i class="fa fa-plus"></i> 出院患者信息同步
                </a>-->
{{--                <a href="javascript:void(0);"  data-title="群发留言" data-width="80%" data-height="80%" data-url="{{url('/followup/'.$CONTROLLER_NAME.'/batchsendmessage')}}" class="btn open-dialog">--}}
{{--                    <i class="fa fa-envelope-o"></i> 群发留言--}}
{{--                </a>--}}
                <!--<a href="javascript:void(0);"  data-title="群发短信" data-width="90%" data-height="80%"  class="btn open-dialog">
                    <i class="fa fa-mobile"></i> 群发短信
                </a>-->
{{--                <a href="javascript:void(0);" data-validate="1"  data-title="批量加入随访组" data-width="800px" data-height="300px" data-url="{{url('/followup/'.$CONTROLLER_NAME.'/batchaddfollowupgroup')}}" class="btn open-dialog">--}}
{{--                    <i class="fa fa-plus"></i> 批量加入随访组--}}
{{--                </a>--}}
            </div>
            <script type="text/javascript">
                $(".open-dialog").each(function () {
                    $(this).click(function(){
                        @if($admin_id == 1)
                            var validate = $(this).data('validate');
                            if(validate){
                                var hospital_id = '{{$get['hospital_id']}}';
                                if (!hospital_id){
                                    layer.msg("非相同医院患者无法批量加入",{icon:2});
                                    return false;
                                }
                            }
                        @endif

                        var url = $(this).data('url');
                        if (!url) return ;
                        var ids = [] ;
                        $("input[name^=ids]").each(function () {
                            if($(this).is(":checked")){
                                ids.push($(this).val());
                            }
                        });
                        //如果勾选checkbox
                        if (ids){
                            url += '?'+'patient_ids='+ids.join(',');
                        }else{
                            url += '?'+$("form").serialize();
                        }

                        var title = $(this).data('title');
                        var width = $(this).data('width');
                        var height = $(this).data('height');
                        layer.ready(function () {
                            layer.open({
                                type: 2,
                                title: title,
                                maxmin: true,
                                area: [width, height],
                                shade:0.3,
                                content: url,
                            });
                        });
                    });
                });
            </script>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th><input type="checkbox" class="selectAll" data-select="0"/></th>
                        <th>姓名</th>
                        @if($admin_id == 1)
                            <th>所属医院</th>
                        @endif
                        <th>住院号</th>
                        <th>病案号</th>
                        <th>性别</th>
                        <th>年龄</th>
                        <th>科室</th>
                        <th>入院诊断</th>
                        <th>入院日期</th>
                        <th>出院日期</th>
                        <th>操作</th>
                    </tr>
                </thead>
                @if (!empty($list))
                    <tbody>
                    @foreach($list as $item)
                        <tr>
                            <td><input type="checkbox" name="ids[]" value="{{$item->id}}" /></td>
                            <td>{{ $item->name }}</td>
                            @if($admin_id == 1)
                                <td>{{ $item->hospital->hospital_name }}</td>
                            @endif
                            <td>{{ $item->diagnosis->zhuyuan_num }}</td>
                            <td>{{ $item->bingan_hao }}</td>
                            <td>{{ $item->format_sex }}</td>
                            <td>{{ $item->age }}</td>
                            <td>{{ $item->department->name }}</td>
                            <td style="display:block;width:100px;border-bottom:0;border-right:0;word-break:keep-all;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $item->diagnosis->ruyuan_zhengduan }}</td>
                            <td>{{ $item->diagnosis->ruyuan_time ??''}}</td>
                            <td>{{ $item->diagnosis->chuyuan_time ??'' }}</td>
                            <td>
                                <a href="javascript:void(0);"  data-title="编 辑" data-width="600px" data-height="400px" data-url="{{url('/followup/medical/edit',['patient'=>$item->patientid])}}" class="btn btn-sm ajax-dialog">
                                    <i class="fa fa-edit"></i> 编 辑
                                </a>
                                <a href="javascript:void(0);" data-title="详细信息" data-width="90%" data-height="90%"
                                   data-url="{{ route('patient.detail', ['patient' => $item->patientid])}}"
                                   class="btn btn-sm ajax-dialog">详情
                                </a>
                                <a href="javascript:void(0);"  data-title="加入随访组" data-width="80%" data-height="80%" data-url="{{url('/followup/'.$CONTROLLER_NAME.'/addfollowupgroup?patient_id='.$item->id)}}" class="btn btn-sm ajax-dialog">
                                    <i class="fa fa-plus"></i> 加入随访组
                                </a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                @else
                    <tbody>
                    <tr class="odd">
                        <td colspan="13" class="text-center" valign="top">无数据</td>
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