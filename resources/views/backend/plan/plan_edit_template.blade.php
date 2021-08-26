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
                <select name="template_id" id="template_id" class="form-control" disabled>
                    <option value="{{$info['id']}}">{{$info['name']}}</option>
                </select>
                </div>
            </div>
            <div class="form-group">
                <div class="input-group">
                <span class="input-group-addon">开始时间</span>
                    <select name="start_day_type" id="start_day_type" class="form-control">
                        @foreach($day_type_list as $key => $val)
                            <option value="{{$val['dict_id']}}" @if ($val['dict_id'] == $start_day_type) selected @endif>{{$val['dict_name']}}</option>
                        @endforeach
                    </select>
                <input id="start_day" class="form-control" value="{{$start_day}}" style="width: 120px !important;min-width: 120px !important">
                <select name="start_day_type1" id="start_day_type1" class="form-control" style="width: 80px;min-width: 80px !important">
                    @foreach($day_unit_type as $key => $val)
                        <option value="{{$key}}" @if ($key == $start_day_type1) selected @endif>{{$key}}</option>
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
                                <option value="{{$val['dict_id']}}" @if ($val['dict_id'] == $end_day_type) selected @endif>{{$val['dict_name']}}</option>
                            @endforeach
                        </select>
                    <input id="end_day" class="form-control" value="{{$end_day}}" style="width: 120px !important;min-width: 120px !important">
                    <select name="end_day_type1" id="end_day_type1" class="form-control" style="width: 80px;min-width: 80px !important">
                        @foreach($day_unit_type as $key => $val)
                            <option value="{{$key}}" @if ($key == $end_day_type1) selected @endif>{{$key}}</option>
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
                        <input type="radio" name="is_canyu" id="is_canyu" value="{{$key}}" @if($key == $is_canyu) checked @endif>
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
            data['start_day'] = $('#start_day').val();
            data['end_day'] = $('#end_day').val();
            data['start_day_type'] = $('#start_day_type').val();
            data['end_day_type'] = $('#end_day_type').val();
            data['start_day_type_text'] = $('#start_day_type option:selected').text();
            data['end_day_type_text'] =  $('#end_day_type option:selected').text();
            data['start_day_type1_text'] = $('#start_day_type1 option:selected').text();
            data['end_day_type1_text'] =  $('#end_day_type1 option:selected').text();
            data['is_canyu'] = $("input[name='is_canyu']:checked").val();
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