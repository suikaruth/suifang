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

        .box-footer {
            text-align: right;
        }

        .btn-cancel {
            background: #ddd !important;
            color: #000 !important;
        }
        .input-group-n{
            width:25%!important;
        }
    </style>
@endsection
@section('content')
    <div class="box">

        <div class="title">
            <span>{{$patient_plan->patient->name}}基本信息</span>
            <span class="btn btn-sm ajax-dialog" data-width="70%" data-height="85%" data-title="随访结果"
                  data-url="{{route('schedule.result', ['patient_plan' => $patient_plan->id])}}">
                @if($patient_plan->result) 结果查看 @else 结果处理 @endif</span>
        </div>
        <table class="table table-bordered">
            <tr>
                <td>所属医院</td>
                <td>{{$patient_plan->patient->hospital->hospital_name}}</td>
                <td>所属科室</td>
                <td>{{$patient_plan->patient->department->name}}</td>
                <td>联系电话</td>
                <td>{{$patient_plan->patient->phone}}</td>
            </tr>
            <tr>
                <td>年龄</td>
                <td>{{$patient_plan->patient->age}}</td>
                <td>性别</td>
                <td>{{\App\Http\Models\Patient::$sexMap[$patient_plan->patient->sex]}}</td>
                <td>文化程度</td>
                <td>{{$patient_plan->patient->xueli}}</td>
            </tr>
            <tr>
                <td>身份证号</td>
                <td>{{$patient_plan->patient->id_card}}</td>
                <td>家庭住址</td>
                <td colspan="3">{{$patient_plan->patient->dizhi}}</td>
            </tr>
            <tr>
                <td>所属随访组</td>
                <td colspan="5">{{$patient_plan->patient->followupgroup?implode(',',array_pluck($patient_plan->patient->followupgroup,'name')):''}}</td>
            </tr>
            <tr>
                <td>患者分组</td>
                <td colspan="5">{{$patient_plan->patient->patientgroup?implode(',',array_pluck($patient_plan->patient->patientgroup,'name')):''}}</td>
            </tr>
            <tr>
                <td>出院时间</td>
                <td>{{$patient_plan->patient->diagnosis->chuyuan_time}}</td>
                <td>手术时间</td>
                <td>{{$patient_plan->patient->shoushu->star_time}}</td>
                <td>手术名称</td>
                <td >{{$patient_plan->patient->shoushu->shoushumingcheng}}</td>
            </tr>
            <tr>
                <td>放疗时间</td>
                <td>{{$patient_plan->patient->diagnosis->fangliao_time}}</td>
                <td>化疗时间</td>
                <td>{{$patient_plan->patient->diagnosis->hualiao_time}}</td>
                <td>主管医生</td>
                <td>{{$patient_plan->patient->diagnosis->doctor}}</td>
            </tr>
        </table>

        <div class="title">
            <span>随访基本信息</span>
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
        </table>

        <div class="title">
            <span>问卷</span>
        </div>
        <form action="{{ route('schedule.answer', ['patient_plan' => $patient_plan->id])}}" method="post"
              class="form_single">
            <div class="box-body">
                <div class="form-group clearfix">
                    @foreach($questions as $key => $val)
                        <div class="form-group">
                            <label class="input-group">{{$key + 1}} :  {{$val['question']}}：</label>
                            @if($val['type'] == 1)
                                @foreach(explode(',',$val['value']) as $va)
                                    <div class="input-group input-group-n">
                                        <label>
                                            <input type="radio" name="{{$val['id']}}" value="{{$va}}"><span>{{$va}}</span>
                                        </label>
                                    </div>
                                @endforeach
                            @endif
                            @if($val['type'] == 2)
                                @foreach(explode(',',$val['value']) as $va)
                                    <div class="input-group input-group-n">
                                        <label>
                                            <input type="checkbox" name="{{$val['id']}}[]" value="{{$va}}"><span>{{$va}}</span>
                                        </label>
                                    </div>
                                @endforeach
                            @endif
                            @if($val['type'] == 3)
                                <div class="input-group">
                                    <input type="text" class="form-control textarea" name="{{$val['id']}}" value="{{$val['value']}}">
                                </div>
                            @endif
                            @if($val['type'] == 4)
                                <div class="input-group">
                                    <textarea type="text" class="form-control textarea" name="{{$val['id']}}"></textarea>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
                <div class="box-footer">
                    <input type="hidden" id="dialog" value="1">
                    <button type="button" class="btn ladda-button btn-cancel">
                        <span class="ladda-label">取消</span>
                    </button>
                    <button type="submit" class="btn btn-primary ladda-button ajax-post" data-style="slide-up"
                            target-form="form_single">
                        <span class="ladda-label">确定</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection