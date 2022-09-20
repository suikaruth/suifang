@extends('backend.layouts.admin')
@section('content')
    <div class="box">
        <form action="{{ url('/followup/'.$CONTROLLER_NAME.'/edit',['id'=>$info->id])}}" method="post" class="form_single">
            <div class="box-body">
                <div class="form-group clearfix">
                    <label class="col-sm-2"><span class="red_icon">*</span>医院名称</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="hospital_name" placeholder="医院名称" value="@if(!empty($info)){{ $info->hospital_name }}@endif" data-rule="required">
                    </div>
                </div>
                <div class="form-group clearfix">
                    <label class="col-sm-2"><span class="red_icon">*</span>医院地址</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="address" placeholder="医院地址" value="@if(!empty($info)){{ $info->address }}@endif" data-rule="required">
                    </div>
                </div>
            </div>
            {!! csrf_field() !!}
            <input type="hidden" name="id" value="@if(!empty($info)){{ $info->id }}@endif">
            <div class="box-footer">
                <button type="submit" class="btn ladda-button ajax-post" data-style="slide-up" target-form="form_single">
                    <span class="ladda-label">确 定</span>
                </button>
                <a class="btn" onclick="javascript:history.back(-1);return false;"> 返 回</a>
            </div>
        </form>
    </div>
@endsection