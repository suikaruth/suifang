@extends('backend.layouts.adminNoHead')
@section('content')
    <div class="box">
        <form action="{{ url('/followup/'.$CONTROLLER_NAME.'/batchsendmessage')}}" method="post" class="form_single">
            <div class="box-body">
                <div class="form-group clearfix">
                    <label class="col-sm-2">留言标题</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="title" placeholder="留言标题" value="" data-rule="required" >
                    </div>
                </div>
                <div class="form-group clearfix">
                    <label class="col-sm-2">留言内容</label>
                    <div class="col-sm-6">
                        <textarea type="text" class="form-control" rows="5" name="content" placeholder="留言内容" value="" data-rule="required" ></textarea>
                    </div>
                </div>
            </div>
            {!! csrf_field() !!}
            <div class="box-footer">
                <input type="hidden" id="dialog" value="1" />
                <input type="hidden" name="name" value="{{$get['name']}}"/>
                <input type="hidden" name="department_id" value="{{$get['department_id']}}"/>
                <input type="hidden" name="ruyuan_zhengduan" value="{{$get['ruyuan_zhengduan']}}"/>
                <input type="hidden" name="patient_group_id" value="{{$get['patient_group_id']}}"/>
                <input type="hidden" name="patient_ids" value="{{$get['patient_ids']}}"/>
                <button type="submit" class="btn ladda-button ajax-post" data-style="slide-up" target-form="form_single">
                    <span class="ladda-label">确 定</span>
                </button>
            </div>
        </form>
    </div>
@endsection