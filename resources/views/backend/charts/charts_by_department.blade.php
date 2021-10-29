@extends('backend.layouts.admin')
@section('css')
@endsection
@section('js')
    <script src="{{ URL::asset('/followup/js/echarts.js')}}" type="text/javascript"></script>
@endsection
@section('content')
    <div class="box">
        <div class="box-header">
            <div class="searchbar">
                <form method="get"  action="{{url('/followup/charts/charts_by_department')}}" style="display:inline;">
                    <div class="input-group">
                        <span class="input-group-addon">所属医院</span>
                        <select name="hospital_id" id="hospital_id" class="form-control" data-msg="请选择医院">
                            <option value="">请选择医院</option>
                            @foreach($hospitals as $hospital)
                                <option value="{{$hospital['id']}}" @if($get['hospital_id'] == $hospital['id']) selected @endif>{{$hospital['hospital_name']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-group">
                        <span class="input-group-addon">表单类型</span>
                        <select name="type" id="type" class="form-control" data-msg="请选择表单类型">
                            <option value="">请选择表单类型</option>
                            @foreach($type_arr as $key => $type)
                                <option value="{{$key}}" @if($get['type'] == $key) selected @endif>{{$type}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-group">
                        <span class="add-on input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                        <input type="text" style="width: 200px" name="start_time" id="start_time" class="form-control" value="{{$get['start_time']}}" autocomplete="off"/>
                    </div>
                    <div class="input-group">
                        <button class="btn" type="submit"><i class="fa fa-search"></i> 搜 索</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="box-body">
            <div class="col-md-12">
                <div class="col-md-4">
                    <table  class="table table-bordered table-hover">
                        <thead>
                        <tr>
                            <th>所属医院</th>
                            <th>科室</th>
                            <th>完成率</th>
                            <th>排名</th>
                        </tr>
                        </thead>
                        @if (count($list) > 0)
                            <tbody>
                            @foreach($list as $ke => $vo)
                                <tr>
                                    <th>{{$vo['hospital']['hospital_name']}}</th>
                                    <th>{{$vo['name']}}</th>
                                    <th>{{$vo['finish_rate']}}%</th>
                                    <th>{{$ke+1}}</th>
                                </tr>
                            @endforeach
                            </tbody>
                        @else
                            <tbody><tr class="odd"><td colspan="5" class="text-center" valign="top">无数据</td></tr></tbody>
                        @endif
                    </table>
                </div>
                <div class="col-md-8">
                    <div id="charts_by_department" style="width: 100%;height:400px;"></div>
                </div>
            </div>
        </div>
    </div>
    <script>

        $("#hospital_id").select2();
        $('#start_time').daterangepicker({
                //设置是否显示事件
                timePicker: false,
                //设置开始日期
                endDate: moment(new Date()),
                //设置结束器日期
                maxDate: moment(new Date()),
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

        function getDaterange(num) {
            return [moment().subtract(num, 'month'), moment()];
        }

        // 基于准备好的dom，初始化echarts实例
        var charts_by_department = echarts.init(document.getElementById('charts_by_department'));

        // 指定图表的配置项和数据
        var charts_by_department_option = {
            title: {
                text: '科室{{$type_arr[$get["type"]]}}表单完成率统计',
                textStyle:{
                    fontSize:28,
                },
                left:'center',
            },
            tooltip: {
                formatter:'{c}%'
            },
            legend: {
                data:['人数']
            },
            xAxis: {
                data: [
                    @foreach($list as $val)
                        "{{$val['name']}}",
                    @endforeach
                ],
                axisLabel:{
                    interval:0,
                    rotate:25,
                    textStyle: {
                        color: 'black',
                        fontSize: 12,
                    }
                },
            },
            yAxis: [{
                type: 'value',
                axisLabel: {
                    show: true,
                    interval: 'auto',
                    formatter: '{value} %'
                },
                show: true
            }],
            series: [{
                name: '特殊照顾项目',
                type: 'bar',
                data: [
                    @foreach($list as $val)
                        "{{$val['finish_rate']}}",
                    @endforeach
                ],
                label:{
                    show:true,
                    position:'top',
                    formatter: '{c}%'
                },
                itemStyle: {
                    //通常情况下：
                    normal:{
                        //每个柱子的颜色即为colorList数组里的每一项，如果柱子数目多于colorList的长度，则柱子颜色循环使用该数组
                        color: function (params){
                            var colorList = ['#c23531','#2f4554', '#61a0a8', '#d48265', '#91c7ae','#749f83',  '#ca8622', '#bda29a','#6e7074', '#546570', '#c4ccd3','#c23531','#2f4554', '#61a0a8', '#d48265', '#91c7ae','#749f83',  '#ca8622', '#bda29a','#6e7074', '#546570', '#c4ccd3', '#ca8622', '#bda29a','#6e7074', '#546570', '#c4ccd3'];
                            return colorList[params.dataIndex];
                        }
                    },
                    //鼠标悬停时：
                    emphasis: {
                        shadowBlur: 10,
                        shadowOffsetX: 0,
                        shadowColor: 'rgba(0, 0, 0, 0.5)'
                    }
                },
            }]
        };

        // 使用刚指定的配置项和数据显示图表。
        charts_by_department.setOption(charts_by_department_option);
    </script>
@endsection