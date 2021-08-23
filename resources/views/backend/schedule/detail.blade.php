@extends('backend.layouts.adminNoHead')
@section('css')
    <link rel="stylesheet" href="{{ URL::asset('/followup/css/schedule.css') }}">
    <style>
        .box {
            padding: 10px;
            box-sizing: border-box;
        }

        .input-group {
            margin: 5px 0;
        }

        .form-group {
            margin: 0;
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

        .input-group {
            width: 100%;
            text-align: left;
        }

        .form-title {
            position: relative;
            display: block;
            border-left: 3px solid #8977f6;
            font-size: 18px;
            color: #303133;
            margin: 20px 0;
            padding-left: 10px;
            float: left;
            width: 100%;
        }
        .input-group-n{
            width:25%!important;
        }
    </style>
@endsection
@section('content')
    <div class="box">
        <div class="title">
            <span>基本信息</span>
        </div>
        <table class="table table-bordered">
            <tr>
                <td>随访名称</td>
                <td>{{$followup->name}}</td>
                <td>计划开始时间</td>
                <td>{{$patient_plan->start_time}}</td>
                <td>计划结束时间</td>
                <td>{{$patient_plan->end_time}}</td>
            </tr>
            <tr>
                <td>出院时间</td>
                <td>{{$patient_plan->patient->diagnosis->chuyuan_time}}</td>
                <td>放疗时间</td>
                <td>{{$patient_plan->patient->diagnosis->fangliao_time}}</td>
                <td>化疗时间</td>
                <td>{{$patient_plan->patient->diagnosis->hualiao_time}}</td>
            </tr>
            <tr>
                <td>手术时间</td>
                <td>{{$patient_plan->patient->shoushu->star_time}}</td>
                <td>手术名称</td>
                <td colspan="3">{{$patient_plan->patient->shoushu->shoushumingcheng}}</td>
            </tr>
        </table>
        <div class="title">
            <span>问卷</span>
        </div>
        <div class="box-body">
            <div class="form-group clearfix">
                @foreach($questions as $val)
                    @if($val['type'] == 1)
                        <div class="form-group">
                            <label class="input-group">{{$val['question']}}：</label>
                            @foreach(explode(',',$val['value']) as $va)
                                <div class="input-group input-group-n">
                                    <input type="radio" disabled name="{{$val['id']}}"
                                           @if($va == $val['answers']) checked @endif><span>{{$va}}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    @if($val['type'] == 2)
                        <div class="form-group">
                            <label class="input-group">{{$val['question']}}：</label>
                            @foreach(explode(',',$val['value']) as $va)
                                <div class="input-group input-group-n">
                                    <input type="checkbox" disabled name="{{$val['id']}}"
                                           @if(in_array($va,explode(',',$val['answers']))) checked @endif><span>{{$va}}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    @if($val['type'] == 3)
                        <div class="form-group">
                            <label class="input-group">{{$val['question']}}：</label>
                            <div class="input-group">
                                <input type="text" disabled class="form-control textarea" value="{{$val['answers']}}">
                            </div>
                        </div>
                    @endif
                    @if($val['type'] == 4)
                        <div class="form-group">
                            <label class="input-group">{{$val['question']}}：</label>
                            <div class="input-group">
                                <textarea type="text" disabled class="form-control textarea">{{$val['answers']}}</textarea>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
@endsection