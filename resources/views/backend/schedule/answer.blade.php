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
        </table>
        <div class="title">
            <span>问卷</span>
        </div>
        <form action="{{ route('schedule.answer', ['patient_plan' => $patient_plan->id])}}" method="post"
              class="form_single">
            <div class="box-body">
                <div class="form-group clearfix">
                    @foreach($questions as $val)
                        @if($val['type'] == 1)
                            <div class="form-group">
                                <label class="input-group">{{$val['question']}}：</label>
                                @foreach(explode(',',$val['value']) as $va)
                                    <div class="input-group">
                                        <label>
                                            <input type="radio" name="{{$val['id']}}"
                                                   value="{{$va}}"><span>{{$va}}</span>

                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                        @if($val['type'] == 2)
                            <div class="form-group">
                                <label class="input-group">{{$val['question']}}：</label>
                                @foreach(explode(',',$val['value']) as $va)
                                    <div class="input-group">
                                        <label>
                                            <input type="checkbox" name="{{$val['id']}}[]"
                                                   value="{{$va}}"><span>{{$va}}</span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                        @if($val['type'] == 3)
                            <div class="form-group">
                                <label class="input-group">{{$val['question']}}：</label>
                                <div class="input-group">
                                    <input type="text" class="form-control textarea" name="{{$val['id']}}"
                                           value="{{$val['value']}}">
                                </div>
                            </div>
                        @endif
                        @if($val['type'] == 4)
                            <div class="form-group">
                                <label class="input-group">{{$val['question']}}：</label>
                                <div class="input-group">
                                    <textarea type="text" class="form-control textarea" name="{{$val['id']}}"></textarea>
                                </div>
                            </div>
                        @endif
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