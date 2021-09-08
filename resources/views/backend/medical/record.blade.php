@extends('backend.layouts.admin')
@section('css')
    <link rel="stylesheet" href="{{ URL::asset('/followup/css/schedule.css') }}">
    <!-- DateRangePicker -->
    <script src="{{ URL::asset('/followup/ext/daterangepicker/js/moment.js')}}"></script>
    <script src="{{ URL::asset('/followup/ext/daterangepicker/js/daterangepicker.js')}}"></script>

@endsection
@section('js')
@endsection
@section('content')
    <div class="box">
        <div class="box-header">
            <div class="searchbar">
                <form method="get">
                    <div class="input-group">
                        <input type="text" style="width: 200px" name="start_time" id="start_time" class="form-control"
                               value="{{$get['start_time']?:now()->toDateString()}}" placeholder="请选择随访计划日期" autocomplete="off"/>
                    </div>
                    <div class="input-group">
                        <select name="mode" id="mode" class="form-control">
                            <option value="">请选择随访方式</option>
                            @foreach(\App\Http\Models\PatientPlan::$modeMap as $k=>$mode)
                                <option value="{{$k}}"
                                        @if(isset($get['mode']) && $k == $get['mode']) selected @endif>{{$mode}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-group">
                        <select name="status" id="status" class="form-control">
                            <option value="">请选择状态</option>
                            @foreach(\App\Http\Models\PatientPlan::$statusMap as $k=>$status)
                                <option value="{{$k}}"
                                        @if(isset($get['status']) && $k == $get['status']) selected @endif>{{$status}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-group">
                        <input type="text" style="min-width: 120px!important;" name="name" class="form-control"
                               value="{{$get['name']}}" placeholder="患者姓名" autocomplete="off"/>
                    </div>

                    <button class="btn" type="submit"><i class="fa fa-search"></i> 搜 索</button>
                </form>
            </div>
        </div>
        <div class="box-body">
            @if($patient)
                <div class="page-sidebar">
                    <p>随访患者共计<i>{{$total}}</i>名</p>
                    <p>微信随访<i>{{$wx}}</i>人，电话随访<i>{{$tel}}</i>人</p>
                    @include('backend.medical.patient_list')
                </div>
                <div class="col-md-10 page-content">
                    @include('backend.medical.plan_list')
                </div>
            @else
                <div class="" style="text-align: center">
                    暂无数据
                </div>
            @endif
        </div>
    </div>
    <script type="text/javascript">
        $(function () {
            var option = {
                startDate: new Date(),
                singleDatePicker: true,
                timePicker: false,
                timePickerIncrement: 1,
                timePicker12Hour: false,
                format: 'YYYY-MM-DD',
                language: 'cn',
            };
            $('#start_time').daterangepicker(option, function (start, end, label) {
                $('#start_time').html(start.format('YYYY-MM-DD'));
            });

            $(document).on("click", ".patient-item", function () {
                var time = $('#start_time').val(),
                    name = $("input[name='name']").val(),
                    patient_id = $(this).data('patientid'),
                    mode = $('#mode').val(),
                    status = $('#status').val();
                window.location.href = '/followup/medical/record?start_time='+time+'&mode='+mode+'&status='+status+'&name='+name+'&patient_id='+patient_id;
            });

            var height = $(window).height() - 180;
            $('.page-sidebar,.page-content').css({'height': height});
        });
    </script>
@endsection