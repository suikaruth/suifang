@extends('backend.layouts.adminNoHead')
@section('content')
    <div class="box">
        <form action="{{ url('/followup/'.$CONTROLLER_NAME.'/batchaddfollowupgroup')}}" method="post" class="form_single">
            <div class="box-body">
                <div class="form-group clearfix">
                    <label class="col-sm-2">随访组</label>
                    <div class="col-sm-6">
                        <select name="followup_group_id" id="followup_group_id" class="form-control" data-rule="required" data-msg="请选择随访组">
                            <option value="">请选择随访组</option>
                            @if($groups)
                                @foreach($groups as $group)
                                    <option value="{{$group['id']}}">{{$group['name']}}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>
            </div>
            {!! csrf_field() !!}
            <input type="hidden" id="dialog" value="1">
            <input type="hidden" name="name" value="{{$get['name']}}"/>
            <input type="hidden" name="department_id" value="{{$get['department_id']}}"/>
            <input type="hidden" name="ruyuan_zhengduan" value="{{$get['ruyuan_zhengduan']}}"/>
            <input type="hidden" name="patient_group_id" value="{{$get['patient_group_id']}}"/>
            <input type="hidden" name="patient_ids" value="{{$get['patient_ids']}}"/>
            <div class="box-footer">
                <button type="submit" class="btn ladda-button ajax-post" data-style="slide-up" target-form="form_single">
                    <span class="ladda-label">确 定</span>
                </button>
            </div>
        </form>
    </div>
@endsection