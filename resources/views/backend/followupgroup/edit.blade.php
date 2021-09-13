@extends('backend.layouts.adminNoHead')
@section('content')
    <div class="box">
        <form action="{{ url('/followup/'.$CONTROLLER_NAME.'/edit')}}" method="post" class="form_single">
            <div class="box-body">
                <div class="form-group clearfix">
                    <label class="col-sm-2">随访组名称</label>
                    <div class="col-sm-6" >
                        <input type="text" class="form-control" name="name" placeholder="随访组名称" value="@if(!empty($info)){{ $info->name }}@endif" data-rule="required" style="width: 300px;">
                    </div>
                </div>
                @if($admin_id == 1)
                <div class="form-group clearfix">
                    <label class="col-sm-2">所属医院</label>
                    <div class="col-sm-6">
                        <select name="hospital_id" id="hospital_id" class="form-control" data-rule="required" data-msg="请选择医院" data-ok="ok" data-target="#hospital_error" style="width: 300px;">
                            <option value="">请选择医院</option>
                            @foreach($hospitals as $hospital)
                                <option value="{{$hospital['id']}}" @if($info['hospital_id'] == $hospital['id']) selected @endif>{{$hospital['hospital_name']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div id="hospital_error"></div>
                </div>
                @endif
                <div class="form-group clearfix">
                    <label class="col-sm-2">科室</label>
                    <div class="col-sm-6">
                        <select name="department_id" id="department_id" class="form-control" style="width: 300px;" data-rule="required" data-msg="请选择科室" data-ok="ok" data-target="#depart_error">
                            <option value="">请选择科室</option>
                            @foreach($deps as $dep)
                                <option value="{{$dep['depart_id']}}" @if($info['department_id'] == $dep['depart_id'] || $department_id == $dep['depart_id']) selected @endif>{{$dep['name']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div id="depart_error"></div>
                </div>
                <script src="{{ URL::asset('/followup/js/hospitaldepartment.js')}}"></script>
            </div>
            {!! csrf_field() !!}
            <input type="hidden" name="id" value="@if(!empty($info)){{ $info->id }}@endif">
            <div class="box-footer">
                <input type="hidden" id="dialog" value="1">
                <button type="submit" class="btn btn-primary ladda-button ajax-post" data-style="slide-up" target-form="form_single">
                    <span class="ladda-label">确 定</span>
                </button>
            </div>
        </form>
    </div>
    <script type="text/javascript">
        $("#hospital_id").select2();
        $("#department_id").select2();
    </script>
@endsection