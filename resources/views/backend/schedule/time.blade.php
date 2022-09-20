@extends('backend.layouts.adminNoHead')
@section('css')
    <!-- DateRangePicker -->
    <script src="{{ URL::asset('/followup/ext/daterangepicker/js/moment.js')}}"></script>
    <script src="{{ URL::asset('/followup/ext/daterangepicker/js/daterangepicker.js')}}"></script>

    <style>
        .input-group-addon {
            border: none !important;
        }

        .box-footer {
            text-align: right;
        }

        .btn-cancel {
            background: #ddd !important;
            color: #000 !important;
        }
        .form-group{
            display: flex;
        }
    </style>
@endsection
@section('content')
    <div class="box">
        <form action="{{ route('schedule.change_time', ['patient_plan' => $patient_plan->id])}}" method="post"
              class="form_single">
            <div class="box-body" style="text-align: center">
                <div class="form-group">
                    <label class="col-sm-2">计划开始时间</label>
                    <div class="col-sm-6">
                        <input type="text" style="width: 200px" name="start_time" id="start_time" class="form-control"
                               value="{{formatDate($patient_plan->start_time)}}" autocomplete="off"/>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-sm-2">计划结束时间</label>
                    <div class="col-sm-6">
                        <input type="text" style="width: 200px" name="end_time" id="end_time" class="form-control"
                               value="{{formatDate($patient_plan->end_time)}}" autocomplete="off"/>
                    </div>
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
        $(function () {

            $('#start_time').daterangepicker({
                startDate: $('#start_time').val(),
                singleDatePicker: true,
                timePicker: false,
                timePickerIncrement: 1,
                timePicker12Hour: false,
                format: 'YYYY-MM-DD',
                minDate: moment().subtract("days", 1),
            }, function (start, end, label) {
                $('#start_time').html(start.format('YYYY-MM-DD'));
                callback();
            });

            $('#end_time').daterangepicker({
                startDate: $('#end_time').val(),
                singleDatePicker: true,
                timePicker: false,
                timePickerIncrement: 1,
                timePicker12Hour: false,
                format: 'YYYY-MM-DD',
                minDate: moment().subtract("days", 1),
            }, function (start, end, label) {
                $('#end_time').html(start.format('YYYY-MM-DD'));
                callback();
            });

            function callback(){
                var $starttime = Date.parse($('#start_time').val());
                var $endtime = Date.parse($('#end_time').val());
                if ($endtime < $starttime) {
                    layer.msg('结束时间不能小于开始时间', {icon: 5, time: 800});
                    return false;
                }
            }
        });
    </script>
@endsection