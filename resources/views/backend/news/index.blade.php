@extends('backend.layouts.admin')
@section('css')
    <style>
        .input-group {
            margin: 5px 0px;
        }
        .form-group {
            margin: 0px;
            float: left;
            width: 100%;
        }
        label {
            font-weight: normal;
        }
        .input-group .form-control {
            border-top-left-radius: 5px;
            border-bottom-left-radius: 5px;
        }
        .page {
            border: 1px solid #d2d6de;
            border-radius: 5px;
            padding: 0px;
        }
        .page-sidebar {
            height: 663px;
            overflow-y: auto;
            float: left;
            position: relative;
            padding: 0px;
        }
        .page-sidebar .sidebar-list {
            list-style: none;
            padding: 0;
        }
        .page-sidebar .sidebar-list .active {
            background: #8977f6;
            color: white;
        }
        .page-sidebar .sidebar-list a {
            display: block;
            line-height: 21px;
            margin: 0;
            padding: 20px 10px;
            font-size: 14px;
            color: #a1a4a9;
            background: #ffffff;
        }
        .page-sidebar .sidebar-list a p:first-child {
            color: #606266;
            font-size: 16px;
        }
        .page-sidebar .sidebar-list a:hover, .page-sidebar .sidebar-list a:hover > p:first-child, .active p:first-child{
            background: #8977f6;
            color: white !important;
        }
        .page-sidebar .sidebar-list p{
            margin: 0;
            padding: 0px 10px;
            word-wrap: break-word;
            word-break: normal;
        }
        .page-content {
            padding: 15px;
            height: 663px;
            overflow-y: auto;
            float: left;
            position: relative;
        }
        .page-content .input-group {
            width: 100%;
        }
        .toolbar {
            position: relative;
            display: block;
            padding: 20px;
            border-bottom: 1px solid #e6eaef;
            float: left;
            width: 100%;
        }
        .form-title {
            position: relative;
            display: block;
            border-left: 3px solid #8977f6;
            font-size: 18px;
            color: #303133;
            margin: 20px 0px;
            padding-left: 10px;
            float: left;
            width: 100%;
        }
        span {
            word-wrap: break-word;
        }
        .jump,.hasRead,.noRead{
            cursor: pointer;
        }
    </style>
@endsection
@section('js')
@endsection
@section('content')
    <div class="box">
        <div class="box-header">
            <div class="searchbar">
                <form method="get" action="{{url('/followup/news/index')}}" style="display:inline;">
                    <div class="input-group">
                        <select name="hospital_id" id="hospital_id" class="form-control" placeholder="请选择医院">
                            <option value="">请选择医院</option>
                            @foreach($hospitals as $hospital)
                                <option value="{{$hospital['id']}}" @if(is_numeric($get['hospital_id']) && $get['hospital_id'] == $hospital['id']) selected @endif>{{$hospital['hospital_name']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-group">
                        <select name="department_id" id="department_id" class="form-control">
                            <option value="">请选择科室</option>
                            @if(!empty($get['department_id']) || !empty($get['hospital_id']) || !empty($hospital_id))
                                @foreach($deps as $dep)
                                    <option value="{{$dep['depart_id']}}"
                                            @if($get['department_id'] == $dep['depart_id']) selected @endif>{{$dep['name']}}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="input-group">
                        <select name="status" id="status" class="form-control">
                            <option value="">请选择消息状态</option>
                            <option value="全部" @if(($get['status']??'') && $get['status'] =='全部') selected @endif>全部</option>
                            @foreach(\App\Http\Models\Message::$readMap as $k=>$status)
                                <option value="{{$k}}"
                                        @if(is_numeric($get['status']) && $k == $get['status']) selected @endif>{{$status}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-group">
                        <button class="btn" type="submit"><i class="fa fa-search"></i> 搜 索</button>
                    </div>
                </form>
            </div>
            <div class="input-group">
                <button class="btn" type="submit" id="read">批量已读</button>
            </div>
        </div>
        <div class="box-body">
            <table class="table table-bordered table-hover">
                <thead>
                <tr>
                    <th><input type="checkbox" class="selectAll" data-select="0"/></th>
                    <th>所属医院</th>
                    <th>所属科室</th>
                    <th>随访组</th>
                    <th>发送时间</th>
                    <th>消息内容</th>
                    <th>操作</th>
                </tr>
                </thead>
                @if (!empty($list))
                    <tbody>
                    @foreach($list as $item)
                        <tr>
                            <td class="inputdata">
                            @if($item->remind_flag != 1)
                                <input type="checkbox" name="ids[]" value="{{$item->id}}" />
                            @endif
                            </td>
                            <td>{{ $item->hospital->hospital_name }}</td>
                            <td>{{ $item->department->name }}</td>
                            <td>{{ $item->group->name }}</td>
                            <td>{{ $item->created_at }}</td>
                            <td class="jump" title="点击可跳转" data-id="{{$item->id}}" patient_id="{{$item->patient_id}}">{{ $item->content }}</td>
                            <td class="isRead{{$item->id}}">
                                @if($item->remind_flag == 1)
                                    <span style="color: #1C9AD2" class="hasRead" data-id="{{$item->id}}">已读</span>
                                @else
                                    <span style="color: #dd4b39" class="noRead" data-id="{{$item->id}}">未读</span>
                                @endif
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
        <div class="box-footer clearfix text-center">
            {!! $list->render() !!}
        </div>
    </div>
    <script src="{{ URL::asset('/followup/js/hospitaldepartment.js')}}"></script>
    <script>

        $("#read").click(function () 
        {
            var isSelected = false;
            var ids = [] ;

            $("input[name^=ids]").each(function () 
            {
                if($(this).is(":checked")){
                    ids.push($(this).val());
                    isSelected = true;
                }
            });

            if(!isSelected){
                toast.error("无选择项");
                return false;
            }

            $.post('/followup/Ajax/newsRead',{ids:ids},function (data) {
                obalert(data);
                if(data.code == 200)
                {
                    for (x in data.readIds) 
                    {
                        $('.isRead'+data.readIds[x]).html('<span style="color: #1C9AD2" class="hasRead" data-id="'+data.readIds[x]+'">已读</span>');
                        $('.isRead'+data.readIds[x]).parents('tr').find('input').remove();
                    }
                    $('.selectAll').click();
                }
            },'json');
        });

        $('.jump').click(function(){
            var id = $(this).attr('data-id');
            var patient_id = $(this).attr('patient_id');

            $.post('/followup/Ajax/newsReadAgin',{id:id,type:2},function (data) {
                if(data.code == 200)
                {
                    window.location.href = '/followup/patient/medicalrecord?patient_id='+patient_id;
                    return false;
                }
                obalert(data);
            },'json');
            
        });

        $(document).on('click','.hasRead',function()
        {
            var id = $(this).attr('data-id');
            $.post('/followup/Ajax/newsReadAgin',{id:id,type:1},function (data) {
                obalert(data);
                if(data.code == 200)
                {
                    $('.isRead'+data.id).html('<span style="color: #dd4b39" class="noRead" data-id="'+data.id+'">未读</span>');
                    $('.isRead'+data.id).parents('tr').find('.inputdata').html('<input type="checkbox" name="ids[]" value="'+data.id+'">');
                }
            },'json');
        });

        $(document).on('click','.noRead',function()
        {
            var id = $(this).attr('data-id');
            $.post('/followup/Ajax/newsReadAgin',{id:id,type:2},function (data) {
                obalert(data);
                if(data.code == 200)
                {
                    $('.isRead'+data.id).html('<span style="color: #1C9AD2" class="hasRead" data-id="'+data.id+'">已读</span>');
                    $('.isRead'+data.id).parents('tr').find('input').remove();
                }
            },'json');
        });

    </script>
@endsection