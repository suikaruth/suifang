@extends('backend.layouts.adminNoHead')
@section('content')
    <div class="box">
        <form action="{{ url('/followup/'.$CONTROLLER_NAME.'/edit')}}" method="post" class="form_single">
            <div class="box-body">
                <div class="form-group clearfix">
                    <label class="col-sm-2">手机号</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="phone" placeholder="手机号" value="@if(!empty($info)){{ $info->phone }}@endif" data-rule="required,mobile" style="width: 200px;">
                    </div>
                </div>
{{--                <div class="form-group clearfix">--}}
{{--                    <label class="col-sm-2">微信号</label>--}}
{{--                    <div class="col-sm-6">--}}
{{--                        <input type="text" class="form-control" name="wechat" placeholder="微信号" value="@if(!empty($info)){{ $info->wechat }}@endif" data-rule="required" style="width: 200px;">--}}
{{--                    </div>--}}
{{--                </div>--}}
            </div>
            {!! csrf_field() !!}
            <input type="hidden" name="id" value="@if(!empty($info)){{ $info->id }}@endif">
            <input type="hidden" id="dialog" value="1">
            <div class="box-footer">
                <button type="submit" class="btn ladda-button ajax-post" data-style="slide-up" target-form="form_single">
                    <span class="ladda-label">确 定</span>
                </button>
            </div>
        </form>
    </div>
@endsection