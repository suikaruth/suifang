@extends('backend.layouts.adminNoHead')
@section('css')
    <link rel="stylesheet" href="{{ asset('/followup/css/pretty.min.css') }}">
@endsection
@section('js')
@endsection
@section('content')
    <div class="box">
        <div class="box-header">

        </div>
        <!-- /.box-header -->
        <div class="box-body" style="text-align: center">
            <div class="form-group">
                <div class="input-group">
                <span class="input-group-addon">表单名称</span>
                <select name="template_id" id="template_id" class="form-control">
                    <option value="">请选择表单</option>
                    @foreach($list as $key => $val)
                        <option value="{{$val['id']}}">{{$val['name']}}</option>
                    @endforeach
                </select>
                </div>
            </div>
            <div class="form-group">
                <div class="input-group">
                <span class="input-group-addon">开始时间</span>
                    <select name="start_day_type" id="start_day_type" class="form-control">
                        @foreach($day_type_list as $key => $val)
                            <option value="{{$val['dict_id']}}">{{$val['dict_name']}}</option>
                        @endforeach
                    </select>
                <input type="number" id="start_day" class="form-control" value="" style="width: 120px !important;min-width: 120px !important">
                <select name="start_day_type1" id="start_day_type1" class="form-control" style="width: 80px;min-width: 80px !important">
                    @foreach($day_unit_type as $key => $val)
                        <option value="{{$key}}">{{$key}}</option>
                    @endforeach
                </select>
                </div>
            </div>
            @if ($type == 1)
                <div class="form-group">
                    <div class="input-group">
                    <span class="input-group-addon">结束时间</span>
                        <select name="end_day_type" id="end_day_type" class="form-control">
                            @foreach($day_type_list as $key => $val)
                                <option value="{{$val['dict_id']}}">{{$val['dict_name']}}</option>
                            @endforeach
                        </select>
                    <input type="number" id="end_day" class="form-control" value="" style="width: 120px !important;min-width: 120px !important">
                    <select name="end_day_type1" id="end_day_type1" class="form-control" style="width: 80px;min-width: 80px !important">
                        @foreach($day_unit_type as $key => $val)
                            <option value="{{$key}}">{{$key}}</option>
                        @endforeach
                    </select>
                    </div>
                </div>
            @endif
            <div class="form-group">
                <div class="input-group">
                    <span class="input-group-addon" style="border: none">患者可不参与该次随访</span>
                </div>
                    @foreach($mp_is_canyu as $key => $val)
                        <div class="pretty circle primary">
                            <input type="radio" name="is_canyu" value="{{$key}}" @if($key == 2) checked @endif>
                            <label><i class="default"></i>{{$val}}</label>
                        </div>
                    @endforeach
            </div>
        </div>

    </div>
    <script>
        $("#template_id").select2();
        
        function getData() {
            var data = [];
            data['template_id'] = $('#template_id').val();
            data['start_day'] = $('#start_day').val();
            data['name'] = $('#template_id option:selected').text();//选中的文本
            data['end_day'] = $('#end_day').val();
            data['start_day_type'] = $('#start_day_type').val();
            data['end_day_type'] = $('#end_day_type').val();
            data['start_day_type_text'] = $('#start_day_type option:selected').text();
            data['end_day_type_text'] =  $('#end_day_type option:selected').text();
            data['start_day_type1_text'] = $('#start_day_type1 option:selected').text();
            data['end_day_type1_text'] =  $('#end_day_type1 option:selected').text();
            data['is_canyu'] = $("input[name='is_canyu']:checked").val();
            if (data['template_id']==null || data['template_id']==undefined || data['template_id']=='') {
                parent.layer.msg('请选择模板');return;
            }
            if (data['start_day']==null || data['start_day']==undefined || data['start_day']=='') {
                parent.layer.msg('请填写开始时间');return;
            }
            if (data['start_day_type_text']==null || data['start_day_type_text']==undefined || data['start_day_type_text']=='') {
                parent.layer.msg('请填写开始时间类型');return;
            }

            return data;
        }
    </script>
@endsection