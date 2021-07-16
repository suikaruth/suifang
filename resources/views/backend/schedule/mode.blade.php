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
        <form action="{{ route('schedule.change_mode', ['patient_plan' => $patient_plan->id])}}" method="post"
              class="form_single">
            <div class="box-body" style="text-align: center">
                <div class="form-group">
                    转换随访方式后，原有的随访记录内容将全部清除，是否确定进行转换？
                </div>
            </div>
            <div class="box-footer">
                <input type="hidden" id="dialog" value="1">
                <input type="hidden" name="followup_mode" value="{{$patient_plan->followup_mode}}">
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