@extends('backend.layouts.admin')
@section('css')
    <style>
        .toolbar a {
            margin: 10px 10px 0px 10px;
        }

        .btn-lg {
            font-size: 14px;
        }

        .btn.btn-link {
            border: none !important;
            background: transparent none !important;
            color: #08c !important;
            text-shadow: none !important;
            box-shadow: none !important;
        }

        .input-group {
            width: 15%;
            margin: 5px 0px;
            text-align: center;
        }

        .input-group .form-control {
            border-top-left-radius: 5px;
            border-bottom-left-radius: 5px;
        }

        .input-group-btn .btn {
            border-top-right-radius: 5px;
            border-bottom-right-radius: 5px;
        }

        .page-sidebar {
            width: 16.5%;
            float: left;
            border: 1px solid #d2d6de;
            border-right: 0;
            border-top-left-radius: 5px;
            border-bottom-left-radius: 5px;
            height: auto;
        }

        .page-sidebar .sidebar-list {
            list-style: none;
            padding: 0;
        }

        .page-sidebar .sidebar-list .active {
            background: #8977f6;
            color: white;
        }

        .page-sidebar .sidebar-list span {
            padding-left: 10px;
        }

        .page-sidebar .sidebar-list a {
            display: block;
            margin: 0;
            padding: 10px 0 5px 0;
            font-size: 12px;
            color: #737373;
        }

        .page-sidebar .sidebar-list a:hover {
            background: #8977f6;
            color: white;
        }

        .page-sidebar .sidebar-list a .item {
            height: 30px;
        }

        .page-sidebar .sidebar-list a .item::after {
            content: "";
            display: block;
            clear: both;
            height: 0;
        }

        .page-sidebar .sidebar-list a .item .left {
            float: left;
            width: 30px;
        }

        .page-sidebar .sidebar-list a .item .left > i {
            padding-left: 10px;
        }

        .page-sidebar .sidebar-list a .item .right {
            width: 100px;
            padding-left: 10px;
            float: left;
        }

        .page-sidebar .sidebar-list a .item .right > p {
            height: 15px;
            line-height: 15px;
            margin: 0 0 0 0 !important;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .page-content {
            border: 1px solid #d2d6de;
            border-top-right-radius: 5px;
            border-bottom-right-radius: 5px;
            padding: 15px;
            height: auto;
            overflow-y: auto;
        }

        .form-title {
            position: relative;
            display: block;
            padding: 8px 0;
            font-size: 15px;
            font-weight: 300;
            color: #262626;
            margin-bottom: 15px;
            float: left;
            width: 100%;
        }

        .btn-danger {
            background-color: #dd4b39 !important;
        }

        .title {
            border-left: 3px solid #8977f6 !important;
            color: #262626 !important;
            font-weight: bold !important;
            margin-bottom: 20px;
        }

        .title span {
            margin-left: 10px;
        }

        tbody td {
            text-align: center;
        }

        .table-plan {
            width: 99%;
            padding: 0 !important;
            overflow: auto;
        }

        .table-plan table tr th:nth-last-child(2), .table-plan table tr td:nth-last-child(2) {
            padding-right: 10px;
        }

        .table-plan td:last-child, .table-plan th:last-child {
            position: sticky;
            right: 0;
            z-index: 1;
            background-color: #f5f7fa;
        }

        .btn-blue {
            background: #3c8dbc !important;
        }

        .act {
            display: flex;
            flex-flow: row wrap;
            width: 160px;
            justify-content: center;
        }

        .act > div {
            /*width: 70px;*/
            margin-bottom: 2px;
            margin-right: 2px;
            padding: 2px 5px;
            text-align: center;
            font-size: 12px;
            border-radius: 5px;
            color: #398df5;
            cursor: pointer;
        }

        .input-group select {
            min-width: 160px !important;
        }

        .page-sidebar p>i{
            font-style: normal;
            color: red;
        }
        .item{
            display: flex;
        }

        .ajax-disable{
            color: #7d7a7a!important;
            cursor:auto!important;
        }

        .page-sidebar .sidebar-list a .item .right{
            width: 60px!important;
        }
    </style>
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
                    <p>共有<i>{{$total}}</i>个随访患者，电话随访<i>{{$total - $wx}}</i>人，微信随访<i>{{$wx}}</i>人</p>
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

            $(document).on("click", ".ajax-dialog-remind", function () {
                $.post($(this).data('url'), {}, function (res) {
                    layer.msg("已成功发送提醒消息给患者！", {icon: 1});
                }, 'json');
            });

        });
    </script>
@endsection