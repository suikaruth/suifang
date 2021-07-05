@extends('backend.layouts.adminNoHead')
@section('content')
    <div class="box">
        <div class="box-body">
            <div class="form-group clearfix">
                <label class="col-xs-12 col-sm-3 col-md-2 control-label">宣教标题</label>
                <div class="col-sm-6 col-xs-12 members">
                  {{$mission['name']}}
                </div>
            </div>
            <div class="form-group clearfix">
                <label class="col-xs-12 col-sm-3 col-md-2 control-label">宣教类型</label>
                <div class="col-sm-6 col-xs-12 members">
                    {{$mission['format_type']}}
                </div>
            </div>
            <div class="form-group clearfix">
                <label class="col-xs-12 col-sm-3 col-md-2 control-label">疾病分类</label>
                <div class="col-sm-6 col-xs-12 members">
                    {{$mission['disease']}}
                </div>
            </div>
            <div class="form-group clearfix">
                <label class="col-xs-12 col-sm-3 col-md-2 control-label">宣教内容</label>
                <div class="col-sm-6 col-xs-12 members">
                    {!! $mission['context']  !!}
                </div>
            </div>
        </div>
    </div>
@endsection