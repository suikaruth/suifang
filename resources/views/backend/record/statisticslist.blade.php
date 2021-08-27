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
                        <select name="hospital" id="hospital" class="form-control select2" onchange="getChangeData('hospital',$(this));" data-msg="请选择医院">
                            <option value="">医院</option>
                        </select>
                    </div>
                    <div class="input-group mleft5">
                        <select name="department" id="department" class="form-control select2" onchange="getChangeData('department',$(this));" data-msg="请选择科室">
                            <option value="">科室</option>
                        </select>
                    </div>
                    <div class="input-group mleft5">
                        <select name="group_id" id="group" class="form-control select2" onchange="getChangeData('group',$(this));" data-msg="请选择随访组">
                            <option value="">随访组</option>
                        </select>
                    </div>
                    <div class="input-group">
                        <input name="username" type="text" style="width: 200px" class="form-control" value="{{$get['username']}}" placeholder="患者姓名"/>
                    </div>
                    <div class="input-group">
                        <select name="status" id="status" class="form-control select2" data-msg="反馈状态">
                            <option value="">反馈状态</option>
                            @foreach($statusMap as $k => $val)
                                <option value="{{$k}}" @if(is_numeric($get['status']) && $get['status'] == $k) selected @endif>{{$val}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-group">
                        <select name="followup_mode" id="followup_mode" class="form-control select2" data-msg="随访方式">
                            <option value="">随访方式</option>
                            @foreach($modeMap as $k => $val)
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
                            <td>{{$statusMap[$val->status]}}</td>
                            <td>{{$modeMap[$val->followup_mode]}}</td>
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
            {!! $list->appends($pageWhere)->render() !!}
        </div>
    </div>
    <script>

        //时间组
        var myDate = '', YEARS = '', MONTHS = '', DAYS = '', HOURS = '', MINUTES = '';

        //住院、科室、随访组
        var hospital_id = "{{$get['hospital']}}", department_id = "{{$get['department']}}", group_id = "{{$get['group_id']}}";

        //数据集合
        var setHosDepSfzData = {};

        //其他组
        var start_time = '', username = '', status = '', followup_mode = '';

        $(function(){
            myDate  = new Date();
            YEARS   = myDate.getFullYear();     //获取当前年份
            MONTHS  = myDate.getMonth()+1;      //获取当前月份
            DAYS    = myDate.getDate();         //获取当前天数
            HOURS   = myDate.getHours();        //获取当前小时数(0-23)
            MINUTES = myDate.getMinutes();      //获取当前分钟数(0-59)

            // 联动组装
            var setHosDepSfz = '{!!json_encode($setHosDepSfz)!!}';

            if(setHosDepSfz){
                setHosDepSfzData = eval('(' + setHosDepSfz + ')');
                eachChangeData('hospital',setHosDepSfzData);
            }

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

            //医院、科室、随访组 默认联动
            if(hospital_id){
                // 默认医院
                $('#hospital').find('option[value='+hospital_id+']').prop("selected",true);
                $('#hospital').find('option[value='+hospital_id+']').trigger('change');
            }

            if(department_id){
                // 默认科室
                $('#department').find('option[value='+department_id+']').prop("selected",true);
                $('#department').find('option[value='+department_id+']').trigger('change');
            }

            if(group_id){
                // 默认随访组
                $('#group').find('option[value='+group_id+']').prop("selected",true);
                $('#group').find('option[value='+group_id+']').trigger('change');
            }

            $("#hospital,#department,#group").select2();
        });

        /**
         * @author:logic
         * @desc:医院、科室、随访组 onchange 事件
         * @param type
         * @param obj
         * */
        function getChangeData(type,obj){
            var DATAOBJ = {};
            if(type == 'hospital'){
                hospital_id = obj.find('option:selected').val();
                if(hospital_id){
                    if(typeof(setHosDepSfzData[hospital_id]['child']) == "object" && !setHosDepSfzData[hospital_id]['child'].length){
                        DATAOBJ = setHosDepSfzData[hospital_id]['child'];
                    }
                    eachChangeData('department',DATAOBJ);
                    //重置随访组
                    $('.newaddgroup').remove();
                }
            } else if(type == 'department'){
                department_id = obj.find('option:selected').val();
                if(hospital_id && department_id){
                    if(typeof(setHosDepSfzData[hospital_id]['child'][department_id]['child']) == "object" && !setHosDepSfzData[hospital_id]['child'][department_id]['child'].length){
                        DATAOBJ = setHosDepSfzData[hospital_id]['child'][department_id]['child'];
                    }
                    eachChangeData('group',DATAOBJ);
                }
            } else if(type == 'group'){
                group_id = obj.find('option:selected').val();
                return;
            }
        }

        /**
         * @author:logic
         * @desc:遍历数据
         * @param typeID
         * @param data
         */
        function eachChangeData(typeID,data) {
            var yiyuan_html = '';
            yiyuan_html += '<option value="">'+$('#'+typeID).find('option').eq(0).text()+'</option>';
            $.each(data,function(i,item){
                if(item.name){
                    yiyuan_html += '<option value='+i+' class="newadd'+typeID+'">'+item.name+'</option>';
                }
            });
            $('#'+typeID).empty().append(yiyuan_html);
        }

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
            // if(MONTHS == 2){
            //     var dayNUm = getPrevDays(YEARS,MONTHS); //获取当月最后一天
            //     if(DAYS == dayNUm){
            //         //如果当天是当月最后一天，上个月自动匹配最后一天
            //         return [moment().subtract(1, 'month').endOf('month'), moment()]
            //     }
            // }
            // if(MONTHS == 3){
            //     var dayNUm = getPrevDays(YEARS,MONTHS * 1 - 1);
            //     if(DAYS > dayNUm){
            //         //如果当天大于上个月最后一天，上个月自动匹配到最后一天
            //         return [moment().subtract(1, 'month').endOf('month'), moment()]
            //     }
            // }
            // if(DAYS == getPrevDays(YEARS,MONTHS)){
            //     //如果当天是最后一天，匹配的就是当月
            //     return [moment().startOf('month'),moment()];
            // } else {
            //     return [moment().subtract(1, 'month'), moment()];
            // }
        }
        // function getPrevDays(year,month){
        //     return new Date(year, month, 0).getDate();
        // }
    </script>
@endsection