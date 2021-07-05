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
                        <input type="text" style="width: 200px" name="start_time" id="start_time" class="form-control" value="{{$get['start_time']}}" />
                    </div>
                    <div class="input-group">
                        <button class="btn" type="submit"><i class="fa fa-search"></i> 搜 索</button>
                    </div>
                </form>
            </div>
            <script type="text/javascript">
                $('#start_time').daterangepicker(null, function(start, end, label) {
                    console.log(start.toISOString(), end.toISOString(), label);
                });
            </script>
        </div>
        <!-- /.box-header -->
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
        <!-- /.box-body -->
    </div>
    <script>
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