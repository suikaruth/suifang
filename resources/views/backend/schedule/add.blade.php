@extends('backend.layouts.adminNoHead')
@section('content')
    <div class="box">
        <form action="{{ route('schedule.add', ['patient' => $patient->patientid])}}" method="post" class="form_single">
            <div class="box-body" style="text-align: center">
                <div class="form-group">
                    <div class="input-group">
                        <span class="input-group-addon">随访表单</span>
                        <select name="followup_id" id="followup_id" class="form-control" data-rule="required"
                                data-msg="请选择随访表单">
                            <option value="">请选择随访表单</option>
                            @foreach($followups as $followup)
                                <option value="{{$followup['id']}}">{{$followup['name']}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <div class="input-group">
                        <span class="input-group-addon">开始时间</span>
                        <select name="start_type" id="start_type" class="form-control">
                            @if($dicts)
                                @foreach($dicts as $dict)
                                    <option value="{{$dict['dict_id']}}">{{$dict['dict_name']}}</option>
                                @endforeach
                            @endif
                        </select>
                        <input type="text" name="start_days" class="form-control" data-rule="开始时间:required"
                               placeholder="请输入天数" autocomplete="off">
                    </div>
                </div>

                <div class="form-group">
                    <div class="input-group">
                        <span class="input-group-addon">结束时间</span>
                        <select name="end_type" id="end_type" class="form-control">
                            @if($dicts)
                                @foreach($dicts as $dict)
                                    <option value="{{$dict['dict_id']}}">{{$dict['dict_name']}}</option>
                                @endforeach
                            @endif
                        </select>
                        <input type="text" name="end_days" class="form-control" data-rule="结束时间:required"
                               placeholder="请输入天数" autocomplete="off">
                    </div>
                </div>
            </div>

            {!! csrf_field() !!}
            <input type="hidden" id="dialog" value="1">
            <div class="box-footer">
                <button type="submit" class="btn ladda-button ajax-post" data-style="slide-up"
                        target-form="form_single">
                    <span class="ladda-label">确 定</span>
                </button>
            </div>
        </form>
    </div>

@endsection