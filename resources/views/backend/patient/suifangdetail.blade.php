@extends('backend.layouts.adminNoHead')
@section('content')
    <div class="box">
        <div class="box-body">
                <div class="form-group clearfix">
                    <label class="col-xs-12 col-sm-3 col-md-2 control-label">随访名称</label>
                    <div class="col-sm-6 col-xs-12 members">
                      {{$followup['name']}}
                    </div>
                </div>
                <div class="form-group clearfix">
                    <label class="col-xs-12 col-sm-3 col-md-2 control-label">疾病分类</label>
                    <div class="col-sm-6 col-xs-12 members">
                        {{$followup['disease']}}
                    </div>
                </div>
                <div class="form-group clearfix">
                    <label class="col-xs-12 col-sm-3 col-md-2 control-label">问卷</label>
                    <div class="col-sm-8 col-xs-12 members">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <td width="15%">编号</td>
                                    <td width="15%">题型</td>
                                    <td width="40%">问题</td>
                                    <td width="20%">选项</td>
                                    <td width="10%">结果</td>
                                </tr>
                                @foreach($questions as $question)
                                    <tr>
                                        <td>{{$question['question']['id']}}</td>
                                        <td>{{$question['question']['format_type']}}</td>
                                        <td>{{$question['question']['question']}}</td>
                                        <td>{{$question['question']['value']}}</td>
                                        <td>{{$question['answer']}}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
    </div>
@endsection