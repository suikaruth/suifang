@extends('backend.layouts.admin')
@section('css')
    <style>
        .input-group{
            margin-top: 5px;
        }
        .mleft5{
            margin-left: -5px;
        }
        .position-relative{
            position: relative;
        }
        .position-absolute{
            position: absolute;
        }
        .pointer{
            cursor: pointer;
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
                <form class="searchParam" action="{{url('/followup/record/already_statistics')}}" style="display:inline;">
                    <div class="input-group">
                        <span class="add-on input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                        <input type="text" style="width: 200px" readonly name="start_time" id="start_time" class="form-control" value="{{$get['start_time']}}" autocomplete="off" />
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
                    <div class="input-group">
                        <button class="btn" type="submit"><i class="fa fa-search"></i> 搜 索</button>
                    </div>
                    <div class="input-group">
                        <a href="{{url('/followup/record/already_statistics')}}" class="btn" type="button" ><i class="fa fa-search"></i> 重 置</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="box-body">
            <ul class="nav nav-tabs">
                <li role="presentation" class="active"><a href="javascript:void(0);">表格</a></li>
                <li role="presentation"><a href="javascript:void(0)">图形</a></li>
            </ul>
            <table class="table table-bordered table-hover biaogetuxing">
                <thead>
                <tr>
                    <th>所属医院</th>
                    <th>所属科室</th>
                    <th>随访人数</th>
                    <th>随访次数</th>
                    <th class="position-relative sfwcl pointer" onclick="showInfo('sfwcl');">随访完成率<span class="glyphicon glyphicon-question-sign position-absolute" aria-hidden="true"></span></th>
                    <th class="position-relative sfl pointer" onclick="showInfo('sfl');">失访率<span class="glyphicon glyphicon-question-sign position-absolute" aria-hidden="true"></span></th>
                    <th>返院人数</th>
                    <th class="position-relative fyl pointer" onclick="showInfo('fyl');">返院率<span class="glyphicon glyphicon-question-sign position-absolute" aria-hidden="true"></span></th>
                    <th>死亡人数</th>
                    <th class="position-relative swl pointer" onclick="showInfo('swl');">死亡率<span class="glyphicon glyphicon-question-sign position-absolute" aria-hidden="true"></span></th>
                </tr>
                </thead>
                @if (count($data) > 0)
                    <tbody>
                    @foreach($data as $key => $val)
                        <tr>
                            <td>{{$val['hospital_name']}}</td>
                            <td>{{$val['department_name']}}</td>
                            <td class="pointer" onclick="totalList('patient', '{{$val['hospital_id']}}', '{{$val['department_id']}}');"><a href="javascript:void(0);">{{$val['totalUser']}}</a></td>
                            <td class="pointer" onclick="totalList('num', '{{$val['hospital_id']}}', '{{$val['department_id']}}');"><a href="javascript:void(0);">{{$val['totalNum']}}</a></td>
                            <td>{{$val['totalOksfNum_lv']}}%</td>
                            <td>{{$val['totalNosfNum_lv']}}%</td>
                            <td>{{$val['totalfysfNum']}}</td>
                            <td>{{$val['totalfysfNum_lv']}}%</td>
                            <td>{{$val['totalswsfNum']}}</td>
                            <td>{{$val['totalswsfNum_lv']}}%</td>
                        </tr>
                    @endforeach
                    </tbody>
                @else
                    <tbody><tr class="odd"><td colspan="11" class="text-center" valign="top">无数据</td></tr></tbody>
                @endif
                <tbody><tr><td colspan="10">*随访完成率=随访状态为已完成的随访次数/总随访次数；失访率=随访状态为待反馈/总随访次数；返院率=返院患者人数/随访总人数；死亡率=死亡患者人数/随访总人数。</td></tr></tbody>
            </table>

                <div id="followup_charts" class="biaogetuxing" style="width: 100%;height:400px;display: none;"></div>
        </div>
    </div>
    <script>

        //时间组
        var myDate = '', YEARS = '', MONTHS = '', DAYS = '', HOURS = '', MINUTES = '';

        //住院、科室、随访组
        var hospital_id = "{{$get['hospital']}}", department_id = "{{$get['department']}}";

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

            $("#hospital,#department").select2();

            /**
             * @author:logic
             * @desc:图形导航切换事件
             * */
            $('.nav-tabs').on('click','li',function(){
                 $('.active').removeClass('active');
                 $(this).addClass('active');
                 $('.biaogetuxing').hide();
                 $('.biaogetuxing').eq($(this).index()).show();
                 if($(this).index() == 1){
                     showtuxing();
                 }
            });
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
            } else if (type == 'department'){
                department_id = obj.find('option:selected').val();
                if(hospital_id && department_id){
                    if(typeof(setHosDepSfzData[hospital_id]['child'][department_id]['child']) == "object" && !setHosDepSfzData[hospital_id]['child'][department_id]['child'].length){
                        DATAOBJ = setHosDepSfzData[hospital_id]['child'][department_id]['child'];
                    }
                    eachChangeData('group',DATAOBJ);
                }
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

        function getDaterange(num) {
            return [moment().subtract(num, 'month'), moment()];
        }

        /**
         * @author:logic
         * @desc:trips提示
         * @param type
         */
        function showInfo(type) {
            var desc = '';
            switch (type) {
                case 'sfwcl':
                    desc = '随访完成率=随访状态为已完成的随访次数/总随访次数。';
                    break;
                case 'sfl':
                    desc = '失访率=随访状态为待反馈/总随访次数。';
                    break;
                case 'fyl':
                    desc = '返院率=返院患者人数/随访总人数。';
                    break;
                case 'swl':
                    desc = '死亡率=死亡患者人数/随访总人数。';
                    break;
                default:
                    return false;
            }
            layer.tips(desc, '.'+type, {tips: [1, '#3595CC'], time: 4000});
        }

        function showtuxing() {
            var totalData = '{!!json_encode($data)!!}';
            var setJsonTotalData = eval('(' + totalData + ')');
            var xAxisData = [];
            var seriesData= [];
            $.each(setJsonTotalData,function (i,item) {
                xAxisData.push(item.department_name);
                seriesData.push(item.totalOksfNum_lv);
            });
            // 基于准备好的dom，初始化echarts实例
            var followup_charts = echarts.init(document.getElementById('followup_charts'));

            // 指定图表的配置项和数据
            var followup_charts_option = {
                title : {
                    text: '科室随访完成率统计',
                    x:'center'
                },
                color: ['#3398DB'],
                tooltip: {
                    trigger: 'axis',
                    axisPointer: {
                        type: 'shadow'
                    },
                    formatter: "{a} <br/>{b} : {c} %"
                },
                grid: {
                    left: '3%',
                    right: '4%',
                    bottom: '3%',
                    containLabel: true
                },
                xAxis: [
                    {
                        type: 'category',
                        data: xAxisData,
                        axisTick: {
                            alignWithLabel: true
                        }
                    }
                ],
                yAxis: [
                    {
                        type: 'value',
                        axisLabel:{formatter:'{value} %'}
                    }
                ],
                series: [
                    {
                        name: '直接访问',
                        type: 'bar',
                        barWidth: '60%',
                        data: seriesData
                    }
                ]
            };
            followup_charts.setOption(followup_charts_option);
        }

        /**
         * @author:logic
         * @param follow_plan_id
         * @desc: 统计详情
         */
        function totalList(type, hospital_id, department_id) {
            var start_time = '{{$start_time}}';
            if(type == 'patient'){
                var desc = '随访人数详情';
            } else {
                var desc = '随访次数详情';
            }
            layer.open({
                type: 2,
                title: desc,
                shadeClose: true,
                shade: 0.2,
                maxmin: true, //开启最大化最小化按钮
                area: ['1024px', '500px'],
                content: '/followup/record/totalPatientList?type='+type+'&hospital='+hospital_id+'&department='+department_id+'&start_time='+start_time
            });
        }
    </script>
@endsection