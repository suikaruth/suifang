@extends('backend.layouts.adminNoHead')
@section('css')
    <style>
        .nav{
            box-sizing: border-box;
            margin: 10px;
        }

        .nav-pills>li>a{
            width: 70px!important;
            color: #8977f6!important;
            background: #f1f1f1!important;
            border-radius: 5px!important;
            padding:5px!important;
            font-weight:normal;!important;
            font-size: 12px!important;
            text-align: center;
        }

        .nav-pills>li.active>a{
            color: #fff!important;
            background: #8977f6!important;
            font-weight:normal;!important;
            border-top-color: #8977f6!important;
        }

        .tab-content-lb{
            padding: 10px;
            box-sizing: border-box;
        }
        .other-bordered th,.other-bordered td{
            text-align: center;
        }
        .td-content{
            max-height: 70px;
            overflow-y: auto;
            text-align: left;
        }
        .td-content::-webkit-scrollbar,.left-box::-webkit-scrollbar,.zuo-box::-webkit-scrollbar {
            /*滚动条整体样式*/
            width : 2px;  /*高宽分别对应横竖滚动条的尺寸*/
            height: 1px;
        }
        .td-content::-webkit-scrollbar-thumb,.left-box::-webkit-scrollbar-thumb,.zuo-box::-webkit-scrollbar-thumb {
            /*滚动条里面小方块*/
            border-radius: 10px;
            box-shadow   : inset 0 0 5px rgba(0, 0, 0, 0.2);
            background   : #ccc;
        }
        .td-content::-webkit-scrollbar-track,.left-box::-webkit-scrollbar-track,.zuo-box::-webkit-scrollbar-track {
            /*滚动条里面轨道*/
            box-shadow   : inset 0 0 5px rgba(0, 0, 0, 0.2);
            border-radius: 10px;
            background   : #ededed;
        }
        .zuo-content{
            cursor: pointer;
        }
        tbody>tr:hover
        { 
            background-color:#00c0ef47;
        }
        .zuo-box{
            float: left;
            width: 50%;
            overflow-y: auto;
            height: 455px;
        }
        .left-box{
            float: left;
            width: 45%;
            margin-left: 15px;
            overflow-y: auto;
            height: 455px;
        }
        table{
            font-size: 13px;
        }
        th{
            display: table-cell;
            vertical-align: middle !important;
            padding: 5px !important;
        }
    
    </style>
@endsection
@section('content')

    <div class="box">
        <ul class="nav nav-pills">
            <li role="presentation" class="active">
                <a data-toggle="tab" href="#bingan">病案记录</a>
            </li>
            <li role="presentation" class="">
                <a data-toggle="tab" href="#bingcheng">病程记录</a>
            </li>
            <li role="presentation" class="">
                <a data-toggle="tab" href="#shoushu">手术信息</a>
            </li>
            <li role="presentation" class="">
                <a data-toggle="tab" href="#jiancha">检查</a>
            </li>
            <li role="presentation" class="">
                <a data-toggle="tab" href="#jianyan">检验</a>
            </li>
            <li role="presentation" class="">
                <a data-toggle="tab" href="#fangliao">放疗</a>
            </li>
            <li role="presentation" class="">
                <a data-toggle="tab" href="#hualiao">化疗</a>
            </li>
        </ul>
        <div class="tab-content tab-content-lb">
            <div class="tab-pane fade in active" id="bingan">
                <table class="table table-bordered">
                    <tr>
                        <td>就诊日期</td>
                        <td>{{$patient['diagnosis']['diagnosis_time']>0? date("Y-m-d",$patient['diagnosis']['diagnosis_time']) :''}}</td>
                        <td>手术日期</td>
                        <td>{{$patient['diagnosis']['shoushu_time']>0? date("Y-m-d",$patient['diagnosis']['shoushu_time']) :''}}</td>
                        <td>出院日期</td>
                        <td>{{$patient['diagnosis']['chuyuan_time']>0? date("Y-m-d",$patient['diagnosis']['chuyuan_time']) :''}}</td>
                        <td>住院号</td>
                        <td>{{$patient['diagnosis']['zhuyuan_num']}}</td>
                    </tr>
                    <tr>
                        <td>就诊医院</td>
                        <td>{{$patient['hospital']['hospital_name']}}</td>
                        <td>就诊科室</td>
                        <td>{{$patient['diagnosis']['department']['name']}}</td>
                        <td>主治医师</td>
                        <td>{{$patient['diagnosis']['doctor']}}</td>
                        <td>治疗项目</td>
                        <td>{{$patient['diagnosis']['item']}}</td>
                    </tr>
                    <tr>
                        <td>综合诊断</td>
                        <td colspan="7">{{$patient['diagnosis']['comprehensive_diagnosis']}}</td>
                    </tr>
                    <tr>
                        <td>基本详情</td>
                        <td colspan="7">{{$patient['diagnosis']['basic_condition']}}</td>
                    </tr>
                </table>
            </div>
            <div class="tab-pane fade" id="bingcheng">
                <table class="table table-bordered other-bordered">
                    <thead>
                        <tr>
                            <th style="width: 60px;">床号</th>
                            <th style="width: 60px;">姓名</th>
                            <th style="width: 60px;">性别</th>
                            <th style="width: 60px;">年龄</th>
                            <th style="width: 60px;">住院号</th>
                            <th style="width: 70px;">记录时间</th>
                            <th style="width: 70px;">记录类别</th>
                            <th style="width: 90px;">记录类别(具)</th>
                            <th style="width: 500px;">病程记录</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($bingchengjilu as $vo)
                        <tr>
                            <td>{{$patient['diagnosis']['bingchuang_hao']}}</td>
                            <td>{{$patient['name']}}</td>
                            <td>
                                @if($patient['sex'] == 1)
                                    男
                                @elseif($patient['sex'] == 2)
                                    女
                                @else
                                    保密
                                @endif   
                            </td>
                            <td>{{$patient['age']}}</td>
                            <td>{{$patient['diagnosis']['zhuyuan_num']}}</td>
                            <td>{{$vo['record_time']}}</td>
                            <td>{{$vo['bingcheng_sub_leibie']}}</td>
                            <td>{{$vo['bingcheng_leibie']}}</td>
                            <td style="padding: 1px;">
                                <div class="td-content">{{$vo['content']}}</div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                    
                </table>
            </div>
            <div class="tab-pane fade" id="shoushu">
                <table class="table table-bordered other-bordered">
                    <thead>
                        <tr>
                            <th style="width: 60px;">床号</th>
                            <th style="width: 60px;">姓名</th>
                            <th style="width: 60px;">性别</th>
                            <th style="width: 60px;">年龄</th>
                            <th style="width: 60px;">住院号</th>
                            <th style="width: 150px;">手术名称</th>
                            <th style="width: 70px;">麻醉方法</th>
                            <th style="width: 90px;">手术开始时间</th>
                            <th style="width: 80px;">手术结束时间</th>
                            <th style="width: 80px;">手术医生</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($shoushu as $vo)
                        <tr>
                            <td>{{$patient['diagnosis']['bingchuang_hao']}}</td>
                            <td>{{$patient['name']}}</td>
                            <td>
                                @if($patient['sex'] == 1)
                                    男
                                @elseif($patient['sex'] == 2)
                                    女
                                @else
                                    保密
                                @endif   
                            </td>
                            <td>{{$patient['age']}}</td>
                            <td>{{$patient['diagnosis']['zhuyuan_num']}}</td>
                            <td>{{$vo['shoushumingcheng']}}</td>
                            <td>{{$vo['mazuifangfa']}}</td>
                            <td>{{$vo['star_time']}}</td>
                            <td>{{$vo['end_time']}}</td>
                            <td>{{$vo['doctor_name']}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                    
                </table>
            </div>
            <div class="tab-pane fade" id="jiancha">
                <table class="table table-bordered other-bordered">
                    <thead>
                        <tr>
                            <th style="width: 50px;">床号</th>
                            <th style="width: 50px;">姓名</th>
                            <th style="width: 50px;">性别</th>
                            <th style="width: 50px;">年龄</th>
                            <th style="width: 50px;">住院号</th>
                            <th style="width: 70px;">检查设备</th>
                            <th style="width: 70px;">检查部位</th>
                            <th style="width: 70px;">检查方式</th>
                            <th style="width: 100px;">影像描述</th>
                            <th style="width: 100px;">影像建议</th>
                            <th style="width: 60px;">检查者</th>
                            <th style="width: 82px;">检查时间</th>
                            <th style="width: 60px;">报告者</th>
                            <th style="width: 82px;">报告时间</th>
                            <th style="width: 60px;">审核者</th>
                            <th style="width: 82px;">审核时间</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($jiancha as $vo)
                        <tr>
                            <td>{{$patient['diagnosis']['bingchuang_hao']}}</td>
                            <td>{{$patient['name']}}</td>
                            <td>
                                @if($patient['sex'] == 1)
                                    男
                                @elseif($patient['sex'] == 2)
                                    女
                                @else
                                    保密
                                @endif   
                            </td>
                            <td>{{$patient['age']}}</td>
                            <td>{{$patient['diagnosis']['zhuyuan_num']}}</td>
                            <td>{{$vo['jiancha_shebei']}}</td>
                            <td>{{$vo['jiancha_buwei']}}</td>
                            <td>{{$vo['jiancha_fangshi']}}</td>
                            <td style="padding: 1px;">
                                <div class="td-content">{{$vo['yingxiang_miaoshu']}}</div>
                            </td>
                            <td>{{$vo['yingxiang_jianyi']}}</td>
                            <td>{{$vo['jiancha_zhe']}}</td>
                            <td>{{$vo['jiancha_time']}}</td>
                            <td>{{$vo['baogao_zhe']}}</td>
                            <td>{{$vo['baogao_time']}}</td>
                            <td>{{$vo['shenhe_zhe']}}</td>
                            <td>{{$vo['shenhe_time']}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                    
                </table>
            </div>
            <div class="tab-pane fade" id="jianyan">
                <div class="zuo-box">
                    <table class="table table-bordered other-bordered">
                        <thead>
                            <tr>
                                <th style="width: 60px;">床号</th>
                                <th style="width: 60px;">姓名</th>
                                <th style="width: 60px;">性别</th>
                                <th style="width: 60px;">年龄</th>
                                <th style="width: 60px;">住院号</th>
                                <th style="width: 70px;">检查项目</th>
                                <th style="width: 70px;">检查时间</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($jianya as $key => $vo)
                            <tr class="zuo-content" data-id="{{$vo['id']}}" @if($key == 0)style="background: #00c0ef;"@endif>
                                <td>{{$patient['diagnosis']['bingchuang_hao']}}</td>
                                <td>{{$patient['name']}}</td>
                                <td>
                                    @if($patient['sex'] == 1)
                                        男
                                    @elseif($patient['sex'] == 2)
                                        女
                                    @else
                                        保密
                                    @endif   
                                </td>
                                <td>{{$patient['age']}}</td>
                                <td>{{$patient['diagnosis']['zhuyuan_num']}}</td>
                                <td>{{$vo['jiancha_mingcheng']}}</td>
                                <td>{{$vo['jiancha_time']}}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="left-box">
                @if($jianya)
                    @foreach($jianya as $key => $val)
                        <table id="left-content{{$val['id']}}" class="table table-bordered other-bordered left-content" @if($key > 0)style="display:none;"@endif>
                            <thead>
                                <tr>
                                    <th style="width: 60px;">项目名称</th>
                                    <th style="width: 60px;">结果</th>
                                    <th style="width: 60px;">异常标志</th>
                                    <th style="width: 60px;">参考范围</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($val['result_info'] as $va)
                                <tr>
                                    <td>{{$va['zhongwen_mingcheng']}}</td>
                                    <td>{{$va['jiancha_result']}}</td>
                                    <td>{{$va['yichang_tag']}}</td>
                                    <td>{{$va['cankaozhi_zonghe']}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    @endforeach
                @else
                    <table class="table table-bordered other-bordered left-content">
                        <thead>
                            <tr>
                                <th style="width: 60px;">项目名称</th>
                                <th style="width: 60px;">结果</th>
                                <th style="width: 60px;">异常标志</th>
                                <th style="width: 60px;">参考范围</th>
                            </tr>
                        </thead>
                    </table>
                @endif 
                </div>
                <div style="clear: both;"></div>
            </div>
            <div class="tab-pane fade" id="fangliao">
                <table class="table table-bordered other-bordered">
                    <thead>
                        <tr>
                            <th style="width: 50px;">床号</th>
                            <th style="width: 50px;">姓名</th>
                            <th style="width: 50px;">性别</th>
                            <th style="width: 50px;">年龄</th>
                            <th style="width: 60px;">住院号</th>
                            <th style="width: 70px;">医嘱名称</th>
                            <th style="width: 50px;">频次</th>
                            <th style="width: 40px;">每日次数</th>
                            <th style="width: 40px;">医嘱类型</th>
                            <th style="width: 40px;">医嘱状态</th>
                            <th style="width: 60px;">执行方式</th>
                            <th style="width: 70px;">开始时间</th>
                            <th style="width: 70px;">停止时间</th>
                            <th style="width: 70px;">开立日期</th>
                            <th style="width: 80px;">医嘱开始执行护士审核通过时间</th>
                            <th style="width: 80px;">医嘱停止执行下达时间</th>
                            <th style="width: 80px;">医嘱停止执行护士审核通过时间</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($fangliao as $key => $vo)
                        <tr>
                            <td>{{$patient['diagnosis']['bingchuang_hao']}}</td>
                            <td>{{$patient['name']}}</td>
                            <td>
                                @if($patient['sex'] == 1)
                                    男
                                @elseif($patient['sex'] == 2)
                                    女
                                @else
                                    保密
                                @endif   
                            </td>
                            <td>{{$patient['age']}}</td>
                            <td>{{$patient['diagnosis']['zhuyuan_num']}}</td>
                            <td style="padding: 1px;">
                                <div class="td-content">{{$vo['content']}} {{$vo['guige']}}</div>
                            </td>
                            <td>{{$vo['pinlv']}}</td>
                            <td>{{$vo['meiri_cishu']}}</td>
                            <td>{{$vo['type']}}</td>
                            <td>{{$vo['yizhu_state']}}</td>
                            <td>
                                @if($patient['zhixing_fangshi'] == 1)
                                    扫描
                                @elseif($patient['zhixing_fangshi'] == 2)
                                    点击
                                @else
                                    不限制
                                @endif   
                            </td>
                            <td>{{$vo['start_time']}}</td>
                            <td>{{$vo['stop_time']}}</td>
                            <td>{{$vo['his_create_start_time']}}</td>
                            <td>{{$vo['hushi_shenhe_start_time']}}</td>
                            <td>{{$vo['his_create_stop_time']}}</td>
                            <td>{{$vo['hushi_shenhe_stop_time']}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="tab-pane fade" id="hualiao">
                <table class="table table-bordered other-bordered">
                    <thead>
                        <tr>
                            <th style="width: 50px;">床号</th>
                            <th style="width: 50px;">姓名</th>
                            <th style="width: 50px;">性别</th>
                            <th style="width: 50px;">年龄</th>
                            <th style="width: 60px;">住院号</th>
                            <th style="width: 70px;">医嘱名称</th>
                            <th style="width: 50px;">频次</th>
                            <th style="width: 40px;">每日次数</th>
                            <th style="width: 40px;">医嘱类型</th>
                            <th style="width: 40px;">医嘱状态</th>
                            <th style="width: 60px;">执行方式</th>
                            <th style="width: 70px;">开始时间</th>
                            <th style="width: 70px;">停止时间</th>
                            <th style="width: 70px;">开立日期</th>
                            <th style="width: 80px;">医嘱开始执行护士审核通过时间</th>
                            <th style="width: 80px;">医嘱停止执行下达时间</th>
                            <th style="width: 80px;">医嘱停止执行护士审核通过时间</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($hualiao as $key => $vo)
                        <tr>
                            <td>{{$patient['diagnosis']['bingchuang_hao']}}</td>
                            <td>{{$patient['name']}}</td>
                            <td>
                                @if($patient['sex'] == 1)
                                    男
                                @elseif($patient['sex'] == 2)
                                    女
                                @else
                                    保密
                                @endif   
                            </td>
                            <td>{{$patient['age']}}</td>
                            <td>{{$patient['diagnosis']['zhuyuan_num']}}</td>
                            <td style="padding: 1px;">
                                <div class="td-content">{{$vo['content']}} {{$vo['guige']}}</div>
                            </td>
                            <td>{{$vo['pinlv']}}</td>
                            <td>{{$vo['meiri_cishu']}}</td>
                            <td>{{$vo['type']}}</td>
                            <td>{{$vo['yizhu_state']}}</td>
                            <td>
                                @if($patient['zhixing_fangshi'] == 1)
                                    扫描
                                @elseif($patient['zhixing_fangshi'] == 2)
                                    点击
                                @else
                                    不限制
                                @endif   
                            </td>
                            <td>{{$vo['start_time']}}</td>
                            <td>{{$vo['stop_time']}}</td>
                            <td>{{$vo['his_create_start_time']}}</td>
                            <td>{{$vo['hushi_shenhe_start_time']}}</td>
                            <td>{{$vo['his_create_stop_time']}}</td>
                            <td>{{$vo['hushi_shenhe_stop_time']}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script type="text/javascript">
        $(function(){
            $('.zuo-content').click(function()
            {
                var id  = $(this).attr('data-id');
                $('.zuo-content').removeAttr('style');
                $(this).attr('style','background: #00c0ef;');
                
                $('.left-content').hide();
                $('#left-content'+id).show();

            });
        });
    </script>
@endsection