@extends('backend.layouts.adminNoHead')
@section('css')
    <style>
        .toolbar a {
            margin: 10px 10px 0px 10px;
        }
        .page-sidebar .sidebar-list li {
            border-bottom: 1px solid #d2d6de;
            margin: 5px;
        }
        .page-sidebar .sidebar-list a {
            display: block;
            line-height: 15px;
            margin: 0;
            padding: 10px 0 5px 10px;
            font-size: 12px;
            color: #737373;
            border-radius: 5px;
            background: rgba(60, 141, 188, 0.3);
        }
        .page-sidebar .sidebar-list a:hover {
            background: #3c8dbc;
            color: white;
        }
        .page-sidebar .sidebar-list p{
            margin: 0;
            padding: 0px 10px;
            word-wrap: break-word;
            word-break: normal;
        }
        .page-content {
            border: 1px solid #d2d6de;
            border-top-right-radius: 5px;
            border-bottom-right-radius: 5px;
            padding: 15px;
            height: 663px;
            overflow-y: auto;
        }
        .form-title {
            position: relative;
            display: block;
            padding: 8px 0;
            border-bottom: 1px dashed rgba(0,0,0,.2);
            font-size: 15px;
            font-weight: 300;
            color: #262626;
            margin-bottom: 15px;
            float: left;
            width: 100%;
        }
        .input-group {
            width: 100%;
        }
    </style>
@endsection
@section('js')
@endsection
@section('content')
    <div class="box">
            <div class="col-md-12 page-content">
                <div class="form-title">
                    <span style="font-size: 20px;float: left;">基本信息</span>
                </div>
                <div class="col-md-12 form-group">
                    <div class="col-md-6">
                        <span style="font-size: 15px">模板名称：@if($info){{$info['name']}}@endif</span>
                    </div>
                    @if($type == 2)
                    <div class="col-md-6">
                        <span style="font-size: 15px">模板类型：@if($info){{$info['type']}}@endif</span>
                    </div>
                    @endif
                    <div class="col-md-6">
                        <span style="font-size: 15px">疾病分类：@if($info){{$info['disease']}}@endif</span>
                    </div>
                    <div class="col-md-6">
                        <span style="font-size: 15px">所属医院：@if($info){{$info['hospital']['hospital_name']}}@endif</span>
                    </div>
                </div>
                <div class="form-title">
                    <h4>表单详情</h4>
                </div>
                <div class="col-md-12 form-group"  >
                    @if($type == 1)
                        @if($info)
                            @foreach($info['followup_question'] as $val)
                                @if($val['type'] == 1)
                                    <div class="form-group">
                                        <label class="input-group">{{$val['question']}}：</label>
                                        @foreach($val['value'] as $va)
                                            <div class="input-group">
                                                <input type="radio" name="{{$val['id']}}"><span>{{$va}}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                                @if($val['type'] == 2)
                                    <div class="form-group">
                                        <label class="input-group">{{$val['question']}}：</label>
                                        @foreach($val['value'] as $va)
                                            <div class="input-group">
                                                <input type="checkbox" name="{{$val['id']}}"><span>{{$va}}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                                @if($val['type'] == 3)
                                    <div class="form-group">
                                        <label class="input-group">{{$val['question']}}：</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" value="{{$val['value']}}">
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        @endif
                    @elseif($type ==2)
                        <textarea id="container" name="content">@if($info){{$info['context']}}@endif</textarea>
                    @endif

                </div>
            </div>
        <!-- /.box-body -->

        <div class="box-footer clearfix text-center">
        </div>

    </div>
    <script>
        var ue = UE.getEditor('container');
        ue.ready(function() {
            ue.setDisabled();
        });
    </script>
@endsection