@extends('backend.layouts.adminNoHead')
@section('css')
    <style>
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
    </style>
@endsection
@section('content')
    <div class="box">
        <div class="box-body">
            <div class="form-group clearfix">
                <label class="col-xs-12 col-sm-3 col-md-2 control-label">计划开始时间</label>
                <div class="col-sm-6 col-xs-12 members">
                    {{$patient_plan->start_time}}
                </div>
            </div>
            <div class="form-group clearfix">
                <label class="col-xs-12 col-sm-3 col-md-2 control-label">计划结束时间</label>
                <div class="col-sm-6 col-xs-12 members">
                    {{$patient_plan->end_time}}
                </div>
            </div>
            <div class="form-group clearfix">
                <label class="col-xs-12 col-sm-3 col-md-2 control-label">随访名称</label>
                <div class="col-sm-6 col-xs-12 members">
                    {{$followup->name}}
                </div>
            </div>
            <div class="form-group clearfix">
                <label class="col-xs-12 col-sm-3 col-md-2 control-label">问卷</label>
                <div class="col-sm-8 col-xs-12">
                    @foreach($questions as $val)
                        @if($val['type'] == 1)
                            <div class="form-group">
                                <label class="input-group">{{$val['question']}}：</label>
                                @foreach(explode(',',$val['value']) as $va)
                                    <div class="input-group">
                                        <input type="radio" disabled name="{{$val['id']}}" @if($va == $val['answers']) checked @endif><span>{{$va}}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                        @if($val['type'] == 2)
                            <div class="form-group">
                                <label class="input-group">{{$val['question']}}：</label>
                                @foreach(explode(',',$val['value']) as $va)
                                    <div class="input-group">
                                        <input type="checkbox" disabled name="{{$val['id']}}" @if(in_array($va,explode(',',$val['answers']))) checked @endif><span>{{$va}}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                        @if($val['type'] == 3)
                            <div class="form-group">
                                <label class="input-group">{{$val['question']}}：</label>
                                <div class="input-group">
                                    <input type="text" disabled class="form-control" value="{{$val['answers']}}">
                                </div>
                            </div>
                        @endif
                        @if($val['type'] == 4)
                            <div class="form-group">
                                <label class="input-group">{{$val['question']}}：</label>
                                <div class="input-group">
                                    <textarea type="text" disabled class="form-control">{{$val['answers']}}</textarea>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection