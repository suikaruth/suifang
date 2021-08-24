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
        .daterangepicker .ranges{
            width: 100%!important;
            margin: 0 auto;
            text-align: center!important;
        }
    </style>
@endsection
@section('content')
    <div class="box">
        <form action="{{ route('medical.edit', ['patient' => $patient->patientid])}}" method="post"
              class="form_single">
            <div class="box-body">
                <div class="form-group clearfix">
                    <label class="col-sm-2">手机号(多个电话号码请用,分隔)</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="phone" placeholder="手机号" value="{{$patient->phone}}" data-rule="required" style="width: 550px;">
                    </div>
                </div>
                <div class="form-group clearfix">
                    <label class="col-sm-2">放疗时间</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control fangliao_time" name="fangliao_time" placeholder="放疗时间" value="{{\Carbon\Carbon::parse($patient->diagnosis->fangliao_time)->format('Y-m-d H:i')}}" data-rule="required" style="width: 550px;" readonly>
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
        $(function () {
            var init_time = $('.fangliao_time').val();
            var option = {
                startDate: init_time,
                minDate: init_time,
                singleDatePicker: true,
                timePicker: true,
                timePickerIncrement: 1,
                timePicker12Hour: false,
                format: 'YYYY-MM-DD HH:mm',
                locale: {
                    //设置显示格式
                    applyLabel: '确定',
                    cancelLabel: '取消',
                    fromLabel: "起始时间",
                    toLabel: "结束时间",
                    customRangeLabel: '自定义',
                    daysOfWeek: ['日', '一', '二', '三', '四', '五', '六'],
                    monthNames: ['一月', '二月', '三月', '四月', '五月', '六月', '七月', '八月', '九月', '十月', '十一月', '十二月' ],
                    firstDay: 1
                },
            };
            $('.fangliao_time').daterangepicker(option, function (start, end, label) {

                $('.fangliao_time').html(start.format('YYYY-MM-DD HH:mm'));

                var $inittime = Date.parse(init_time);
                var $currenttime = Date.parse($('.fangliao_time').val());
                if ($inittime !==  $currenttime) {
                    // layer.msg('放疗时间发生变化，放疗计划将重新生成，请确认！', {icon: 5, time: 800});
                    layer.confirm('放疗时间发生变化，放疗计划将重新生成，请确认！', {
                        btn: ['确认']
                    });
                }
            });
        });
    </script>
@endsection