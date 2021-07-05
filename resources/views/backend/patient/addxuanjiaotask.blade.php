@extends('backend.layouts.adminNoHead')
@section('content')
    <div class="box">
        <form action="{{ url('/followup/'.$CONTROLLER_NAME.'/addxuanjiaotask')}}" method="post" class="form_single">
            <div class="box-body" style="text-align: center">

                <div class="form-group">
                    <div class="input-group">
                        <span class="input-group-addon">宣教表单</span>
                        <select name="mission_id" id="mission_id" class="form-control" data-rule="required" data-msg="请选择宣教表单">
                            <option value="">请选择宣教表单</option>
                            @foreach($missons as $misson)
                                <option value="{{$misson['id']}}">{{$misson['name']}}</option>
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
                                    <option value="{{$dict['dict_id']}}" >{{$dict['dict_name']}}</option>
                                @endforeach
                            @endif
                        </select>
                        <input type="text" name="start_days" class="form-control" data-rule="开始时间:required" placeholder="请输入出院的天数">
                    </div>
                </div>
            </div>
            {!! csrf_field() !!}
            <input type="hidden" name="patient_id" value="{{$get['patient_id']}}">
            <input type="hidden" id="dialog" value="1">
            <div class="box-footer">
                <button type="submit" class="btn ladda-button ajax-post" data-style="slide-up"
                        target-form="form_single">
                    <span class="ladda-label">确 定</span>
                </button>
            </div>
        </form>
        <script type="text/javascript">
        </script>
    </div>
@endsection