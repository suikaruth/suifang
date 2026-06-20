@extends('backend.layouts.admin')
@section('css')
    <style>
        .input-group{
            margin-top: 5px;
        }
        .mleft5{
            margin-left: -5px;
        }
    </style>
@endsection
@section('js')
    <script src="{{ URL::asset('/followup/js/echarts.js')}}" type="text/javascript"></script>
@endsection
@section('content')
    <div class="box">
        <div class="box-header">
            <div class="searchbar">
                <form class="searchParam" action="{{url('/followup/record/statisticslist')}}" style="display:inline;">
                    <div class="input-group">
                        <span class="add-on input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                        <input type="text" style="width: 200px" readonly name="start_time" id="start_time" class="form-control" value="{{$get['start_time']??now()->toDateString().' - '.now()->toDateString()}}" autocomplete="off" />
                    </div>
                    <div class="input-group">
                        <select name="hospital_id" id="hospital_id" class="form-control">
                            <option value="">请选择医院</option>
                            @foreach($hospitals as $hospital)
                                <option value="{{$hospital['id']}}"
                                        @if($get['hospital_id'] == $hospital['id']) selected @endif>{{$hospital['hospital_name']}}</option>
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
                        <input name="username" type="text" style="width: 200px" class="form-control" value="{{$get['username']}}" placeholder="患者姓名"/>
                    </div>
                    <div class="input-group">
                        <select name="status" id="status" class="form-control select2" data-msg="反馈状态">
                            <option value="">反馈状态</option>
                            @foreach(\App\Http\Models\PatientPlan::$statusMap as $k => $val)
                                <option value="{{$k}}" @if(is_numeric($get['status']) && $get['status'] == $k) selected @endif>{{$val}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-group">
                        <select name="followup_mode" id="followup_mode" class="form-control select2" data-msg="随访方式">
                            <option value="">随访方式</option>
                            @foreach(\App\Http\Models\PatientPlan::$modeMap as $k => $val)
                                <option value="{{$k}}" @if(is_numeric($get['followup_mode']) && $get['followup_mode'] == $k) selected @endif>{{$val}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-group">
                        <button class="btn" type="submit"><i class="fa fa-search"></i> 搜 索</button>
                    </div>
                    <div class="input-group">
                        <a href="{{url('/followup/record/statisticslist')}}" class="btn" type="button" ><i class="fa fa-search"></i> 重 置</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="box-body">
            <table  class="table table-bordered table-hover">
                <thead>
                <tr>
                    <th>所属医院</th>
                    <th>所属科室</th>
                    <th>随访组</th>
                    <th>患者姓名</th>
                    <th>病案号</th>
                    <th>性别</th>
                    <th>年龄</th>
                    <th>计划名称</th>
                    <th>分派时间</th>
                    <th>随访表单</th>
                    <th>状态</th>
                    <th>随访方式</th>
                    <th>预计开始时间</th>
                    <th>预计结束时间</th>
                    <th>反馈时间</th>
                    <th>完成时间</th>
                    <th>随访结果</th>
                    <th>操作</th>
                </tr>
                </thead>
                @if (count($list) > 0)
                    <tbody>
                    @foreach($list as $key => $val)
                        <tr>
                            <td>{{$val->hospital_name}}</td>
                            <td>{{$val->department_name}}</td>
                            <td>{{$val->followup_name}}</td>
                            <td>{{$val->username}}</td>
                            <td>{{$val->patientid}}</td>
                            <td>@if($val->sex == 1) 男 @else 女 @endif</td>
                            <td>{{$val->age}}</td>
                            <td>{{$val->plan_name}}</td>
                            <td>{{$val->created_at}}</td>
                            <td>{{$val->fromname}}</td>
                            <td>{{\App\Http\Models\PatientPlan::$statusMap[$val->status]}}</td>
                            <td>{{\App\Http\Models\PatientPlan::$modeMap[$val->followup_mode]}}</td>
                            <td>{{$val->start_time > 0 ? $val->start_time : ''}}</td>
                            <td>{{$val->end_time > 0 ? $val->end_time : ''}}</td>
                            <td>{{$val->finish_time > 0 ? $val->finish_time : ''}}</td>
                            <td>{{$val->resulted_at > 0?$val->resulted_at :''}}</td>
                            <td>{{$val->result}}</td>
                            <td>
                                <button class="btn btn-default" onclick="checkDetail({{$val->id}});"><i class="fa fa-edit"></i> 查看详情</button>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                @else
                    <tbody><tr class="odd"><td colspan="17" class="text-center" valign="top">无数据</td></tr></tbody>
                @endif
            </table>
        </div>
        <div class="box-footer clearfix text-center">
            {!! $list->render() !!}
        </div>
    </div>
    <script src="{{ URL::asset('/followup/js/hospitaldepartment.js')}}"></script>
    <script>

        //时间组
        var myDate = '', YEARS = '', MONTHS = '', DAYS = '', HOURS = '', MINUTES = '';

        //其他组
        var start_time = '', username = '', status = '', followup_mode = '';

        $(function(){
            myDate  = new Date();
            YEARS   = myDate.getFullYear();     //获取当前年份
            MONTHS  = myDate.getMonth()+1;      //获取当前月份
            DAYS    = myDate.getDate();         //获取当前天数
            HOURS   = myDate.getHours();        //获取当前小时数(0-23)
            MINUTES = myDate.getMinutes();      //获取当前分钟数(0-59)

            $('#start_time').daterangepicker({
                //设置是否显示事件
                timePicker: false,
                //设置开始日期
                endDate: moment(new Date()),
                //设置结束器日期
                maxDate:'2099-12-31',
                //设置最大日期
                "opens": "center",
                timePickerIncrement: 5,
                format: 'YYYY-MM-DD',
                ranges: {
                    '今天': [moment().subtract(0, 'days'), moment().subtract(0, 'days')],
                    '最近一周': [moment().subtract(6, 'days'), moment().subtract(0, 'days')],
                    '本月': [moment().startOf('month'), moment().endOf('month')],
                    '最近一个月': getDaterange(1),
                    '最近三个月': getDaterange(3),
                    '最近一年': getDaterange(12),
                },
                showWeekNumbers: true,
                locale: {
                    //设置显示格式
                    applyLabel: '确定',
                    //确定按钮文本
                    cancelLabel: '取消',
                    //取消按钮文本
                    fromLabel: "起始时间",
                    toLabel: "结束时间",
                    customRangeLabel: '自定义',
                    daysOfWeek: ['日', '一', '二', '三', '四', '五', '六'],
                    monthNames: ['一月', '二月', '三月', '四月', '五月', '六月', '七月', '八月', '九月', '十月', '十一月', '十二月' ],
                    firstDay: 1
                },
            },
            function(start, end, label) {
                timeRangeChange = [start.format('YYYY-MM-DD'), end.format('YYYY-MM-DD')]
            });

        });

        /**
         * @author:logic
         * @param follow_plan_id
         * @desc: 详情事件
         */
        function checkDetail(follow_plan_id) {
            layer.open({
                type: 2,
                title: '随访详情',
                shadeClose: true,
                shade: 0.2,
                area: ['970px', '500px'],
                content: '/followup/schedule/show/'+follow_plan_id
            });
        }

        function getDaterange(num) {
            return [moment().subtract(num, 'month'), moment()];
        }

    </script>
@endsection