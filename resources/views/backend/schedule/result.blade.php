@extends('backend.layouts.adminNoHead')
@section('css')
    <style>

        .box-footer {
            text-align: right;
        }

        .btn-cancel {
            background: #ddd !important;
            color: #000 !important;
        }
    </style>
@endsection
@section('content')
    <div class="box">
        <form action="{{ route('schedule.result', ['patient_plan' => $patient_plan->id])}}" method="post"
              class="form_single">
            <div class="box-body">
                <div class="form-group clearfix">
                    <label class="col-sm-2">随访结果</label>
                    <div class="col-sm-6">
                        <select name="result" id="result" class="form-control" data-rule="required" data-msg="请选择随访结果"
                         @if(!in_array($patient_plan->status, [\App\Http\Models\PatientPlan::STATUS_PENDING, \App\Http\Models\PatientPlan::STATUS_RECEIVED])) disabled @endif>
                            <option value="">请选择随访结果</option>
                            @foreach(\App\Http\Models\PatientPlan::$resultMap[$patient_plan->status] as $result)
                                <option value="{{$result}}" @if($result == $patient_plan->result) selected @endif>{{$result}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group clearfix">
                    <label class="col-sm-2">随访结果备注</label>
                    <div class="col-sm-6">
                        <textarea type="text" class="form-control" rows="5" name="remark" data-rule="required" style="resize:none;">{{$patient_plan->remark}}</textarea>
                    </div>
                </div>
                <div class="form-group clearfix">
                    <label class="col-sm-2">随访结果消息</label>
                    <div class="col-sm-6">
                        <textarea type="text" class="form-control" rows="5" name="message" style="resize:none;"
                                  @if(!in_array($patient_plan->status, [\App\Http\Models\PatientPlan::STATUS_PENDING, \App\Http\Models\PatientPlan::STATUS_RECEIVED])) disabled @endif>{{$patient_plan->message}}</textarea>
                    </div>
                </div>
            </div>
            {!! csrf_field() !!}
            <div class="box-footer">
                <input type="hidden" id="dialog" value="1"/>
                <button type="button" class="btn ladda-button btn-cancel">
                    <span class="ladda-label">返回</span>
                </button>
                <button type="submit" class="btn btn-primary ladda-button ajax-post" data-style="slide-up"
                        target-form="form_single">
                    <span class="ladda-label">提交</span>
                </button>
            </div>
            <div id="tips" style="display:none;text-align: center">
                <h4>您提交的结果为：<span style="color: red">死亡</span></h4>
                <p>提交后，随访结果无法再修改，请确认填写无误再提交！</p>
            </div>
        </form>
    </div>
    <script>
        $("#result").change(function() {
            var result = $("#result").val();

            if(result == '死亡'){
                layer.open({
                    type: 1,
                    title: '提示',
                    area: ['400px', '200px'],
                    shadeClose: true,
                    content: $('#tips')
                });
            }
        })
    </script>
@endsection