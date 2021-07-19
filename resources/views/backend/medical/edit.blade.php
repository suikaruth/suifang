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
        <form action="{{ route('medical.edit', ['patient' => $patient->patientid])}}" method="post"
              class="form_single">
            <div class="box-body">
                <div class="form-group clearfix">
                    <label class="col-sm-2">手机号</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="phone" placeholder="手机号" value="{{$patient->phone}}" data-rule="required,mobile" style="width: 200px;">
                    </div>
                </div>
            </div>
            {!! csrf_field() !!}
            <input type="hidden" id="dialog" value="1">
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