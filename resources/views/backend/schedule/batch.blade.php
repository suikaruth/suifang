@extends('backend.layouts.adminNoHead')
@section('css')
    <style>
        .input-group-addon {
            border: none !important;
        }

        .box-footer {
            text-align: right;
        }

        .btn-cancel {
            background:#ddd!important;
            color: #000!important;
        }
    </style>
@endsection
@section('content')
    <div class="box">
        <form action="{{ route('schedule.batch_change', ['patient' => $patient->patientid])}}" method="post"
              class="form_single">
            <div class="box-body" style="text-align: center">
                <div class="form-group">
                    <div class="input-group">
                        <label class="input-group-addon">批量转换为</label>
                        <select name="followup_mode" id="followup_mode" class="form-control" data-rule="required"
                                data-msg="请选择随访方式">
                            <option value="">请选择随访方式</option>
                            @foreach(\App\Http\Models\PatientPlan::$modeMap as $k=>$mode)
                                <option value="{{$k}}">{{$mode}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    转换随访方式后，所有未完成的随访都将转成您选择的随访方式，是否确认进行批量转换？
                </div>
            </div>
            <div class="box-footer">
                <input type="hidden" id="dialog" value="1">
                <button type="button" class="btn ladda-button btn-cancel">
                    <span class="ladda-label">取消</span>
                </button>
                <button type="submit" class="btn btn-primary ladda-button ajax-post" data-style="slide-up"
                        target-form="form_single">
                    <span class="ladda-label">确定</span>
                </button>
            </div>
        </form>
    </div>
    <script>
        $(document).on("click", ".btn-cancel", function () {
            parent.layer.closeAll();
        });
    </script>
@endsection