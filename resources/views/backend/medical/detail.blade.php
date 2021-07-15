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
            </div>
            <div class="tab-pane fade" id="shoushu">
            </div>
            <div class="tab-pane fade" id="jiancha">
            </div>
            <div class="tab-pane fade" id="jianyan">
            </div>
            <div class="tab-pane fade" id="fangliao">
            </div>
            <div class="tab-pane fade" id="hualiao">
            </div>
        </div>
    </div>
@endsection