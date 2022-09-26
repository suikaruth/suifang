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
            justify-content: center;
        }
    </style>
@endsection
@section('content')
    <div class="box">
        <form action="{{ route('schedule.add', ['patient' => $patient->patientid])}}" method="post" class="form_single">
            <div class="box-body" style="text-align: center">
                <div class="form-group">
                    <div class="input-group">
                        <span class="input-group-addon">随访表单</span>
                        <select name="followup_id" id="followup_id" class="form-control" data-rule="required"
                                data-msg="请选择随访表单">
                            <option value="">请选择随访表单</option>
                            @foreach($followups as $followup)
                                <option value="{{$followup['id']}}">{{$followup['name']}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <div class="input-group">
                        <span class="input-group-addon">开始时间</span>
                        <input type="text" style="width: 200px" name="start_time" id="start_time" class="form-control"
                               value="" autocomplete="off" data-rule="开始时间:required" readonly/>
                    </div>
                </div>

                <div class="form-group">
                    <div class="input-group">
                        <span class="input-group-addon">结束时间</span>
                        <input type="text" style="width: 200px" name="end_time" id="end_time" class="form-control"
                               value="" autocomplete="off" data-rule="结束时间:required" readonly/>
                    </div>
                </div>

                <div class="form-group">
                    <div class="input-group">
                        <span class="input-group-addon">&nbsp;&nbsp;&nbsp;&nbsp;随访组</span>
                        <select name="followup_group_id" id="followup_group_id" class="form-control" data-rule="随访组:required">
                            <option value="">请选择随访组</option>
                                @foreach($groups as $group)
                                    <option value="{{$group['id']}}">{{$group['name']}}</option>
                                @endforeach
                        </select>
                    </div>
                </div>

            </div>

            {!! csrf_field() !!}
            <input type="hidden" id="dialog" value="1">
            <div class="box-footer">
                <button type="submit" class="btn ladda-button ajax-post" data-style="slide-up"
                        target-form="form_single">
                    <span class="ladda-label">确 定</span>
                </button>
            </div>
        </form>
    </div>
    <script>
        $(function () {

            if ($("#followup_id").length > 0) {
                $("#followup_id").select2();
            }


            if ($("#followup_group_id").length > 0) {
                $("#followup_group_id").select2();
            }


            $('#start_time').daterangepicker({
                startDate: new Date(),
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
                startDate: new Date(),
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