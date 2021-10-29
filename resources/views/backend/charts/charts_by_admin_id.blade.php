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
                <form method="get"  action="{{url('/followup/charts/charts_by_admin_id')}}" style="display:inline;">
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
                <div class="col-md-6">
                    <div id="followup_charts" style="width: 100%;height:400px;"></div>
                </div>
                <div class="col-md-6">
                    <div id="mission_charts" style="width: 100%;height:400px;"></div>
                </div>
            </div>
        </div>
    </div>
    <script>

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
        var followup_charts = echarts.init(document.getElementById('followup_charts'));

        // 指定图表的配置项和数据
        var followup_charts_option = {
            title : {
                text: '随访完成比',
                x:'center'
            },
            tooltip : {
                trigger: 'item',
                formatter: "{a} <br/>{b} : {c} ({d}%)"
            },
            legend: {
                orient: 'vertical',
                left: 'left',
                data: ['完成量','未完成量']
            },
            color : ['#37a2da','#e062ae'],
            series : [
                {
                    name: '随访完成量',
                    type: 'pie',
                    radius : '55%',
                    center: ['50%', '50%'],
                    label:{
                        show:true,
                        formatter: '{b}:{c}({d}%)'
                    },
                    data:[
                        {value:'{{$followupFinishCount}}', name:'完成量'},
                        {value:'{{$followupUnfinishCount}}', name:'未完成量'},
                    ],
                    itemStyle: {
                        emphasis: {
                            shadowBlur: 10,
                            shadowOffsetX: 0,
                            shadowColor: 'rgba(0, 0, 0, 0.5)'
                        }
                    }
                }
            ]
        };

        // 使用刚指定的配置项和数据显示图表。
        followup_charts.setOption(followup_charts_option);


        // 基于准备好的dom，初始化echarts实例
        var mission_charts = echarts.init(document.getElementById('mission_charts'));

        // 指定图表的配置项和数据
        var mission_charts_option = {
            title : {
                text: '宣教完成比',
                x:'center'
            },
            tooltip : {
                trigger: 'item',
                formatter: "{a} <br/>{b} : {c} ({d}%)"
            },
            legend: {
                orient: 'vertical',
                left: 'left',
                data: ['完成量','未完成量']
            },
            color : ['#d48265','#91c7ae'],
            series : [
                {
                    name: '宣教完成量',
                    type: 'pie',
                    radius : '55%',
                    center: ['50%', '50%'],
                    label:{
                        show:true,
                        formatter: '{b}:{c}({d}%)'
                    },
                    data:[
                        {value:'{{$missionFinishCount}}', name:'完成量'},
                        {value:'{{$missionUnfinishCount}}', name:'未完成量'},
                    ],
                    itemStyle: {
                        emphasis: {
                            shadowBlur: 10,
                            shadowOffsetX: 0,
                            shadowColor: 'rgba(0, 0, 0, 0.5)'
                        }
                    }
                }
            ]
        };

        // 使用刚指定的配置项和数据显示图表。
        mission_charts.setOption(mission_charts_option);
    </script>
@endsection