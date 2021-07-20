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

        .page-sidebar .sidebar-list li {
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

        .input-group select {
            min-width: 160px !important;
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

        .page-sidebar p > i {
            font-style: normal;
            color: red;
        }

        .item {
            display: flex;
        }

        .ajax-disable {
            color: #7d7a7a !important;
            cursor: auto !important;
        }

        .page-sidebar .sidebar-list a .item .right {
            width: 60px !important;
        }

        .select2-container--default .select2-selection--single {
            border-radius: 4px !important;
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
                    @if($admin_id == 1)
                        <div class="input-group">
                            <select name="hospital_id" id="hospital_id" class="form-control">
                                <option value="">请选择医院</option>
                                @foreach($hospitals as $hospital)
                                    <option value="{{$hospital['id']}}"
                                            @if($get['hospital_id'] == $hospital['id']) selected @endif>{{$hospital['hospital_name']}}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div class="input-group">
                        <select name="department_id" id="department_id" class="form-control">
                            <option value="">请选择科室</option>
                            @foreach($deps as $dep)
                                <option value="{{$dep['depart_id']}}"
                                        @if($get['department_id'] == $dep['depart_id']) selected @endif>{{$dep['name']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-group">
                        <select name="followup_group_id" id="followup_group_id" class="form-control">
                            <option value="">请选择随访组</option>
                            @foreach($groups as $group)
                                <option value="{{$group['id']}}"
                                        @if($get['followup_group_id'] == $group['id']  ) selected @endif>{{$group['name']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-group">
                        <select name="patient_group_id" id="patient_group_id" class="form-control">
                            <option value="">请选择患者分组</option>
                            @foreach($patientgroups as $patientgroup)
                                <option value="{{$patientgroup['id']}}"
                                        @if($get['patient_group_id'] == $patientgroup['id']) selected @endif>{{$patientgroup['name']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-group">
                        <select name="status" id="status" class="form-control">
                            <option value="">请选择计划状态</option>
                            @foreach(\App\Http\Models\PatientPlan::$resMap as $k=>$status)
                                <option value="{{$k}}"
                                        @if(isset($get['status']) && $k == $get['status']) selected @endif>{{$status}}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn" type="submit"><i class="fa fa-search"></i>搜索</button>
                </form>
            </div>
        </div>
        <div class="box-body">
            @if($patient)
                <div class="page-sidebar">
                    <form method="get">
                        <div class="input-group">
                            <input type="text" name="name" id="name" style="min-width: 100px !important;margin-left: 10px;"
                                   class="form-control" placeholder="患者名称" value="{{$get['name']}}">
                            <input type="hidden" name="hospital_id" value="{{$get['hospital_id']}}">
                            <input type="hidden" name="department_id" value="{{$get['department_id']}}">
                            <input type="hidden" name="followup_group_id" value="{{$get['followup_group_id']}}">
                            <input type="hidden" name="patient_group_id" value="{{$get['patient_group_id']}}">
                            <input type="hidden" name="status" value="{{$get['status']}}">
                            <span class="input-group-btn">
                                <button type="submit" class="btn btn-flat"><i class="fa fa-search"></i></button>
                            </span>
                        </div>
                    </form>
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
            $("#hospital_id").select2();
            $("#department_id").select2();
            $("#followup_group_id").select2();
            $("#patient_group_id").select2();
            $("#status").select2();

            $("#hospital_id").change(function () {
                var dataList = [];
                $.ajax({
                    type: "get",
                    url: "/followup/ajax/getDepartment",
                    data: {
                        hospital_id: $("#hospital_id").val(),
                    },
                    dataType: "json",
                    async: false,
                    contentType: "application/json",
                    success: function (data) {
                        dataList = data;
                    },
                    error: function (data) {

                    }
                });
                $("#department_id").empty();
                $("#department_id").select2({
                    data: dataList,
                    placeholder: '请选择科室',
                    language: "zh-CN",
                    allowClear: false
                })

                $("#followup_group_id").empty();
                $("#followup_group_id").select2({
                    data: [],
                    placeholder: '请选择随访组',
                    language: "zh-CN",
                    allowClear: false
                })
                $("#patient_group_id").empty();
                $("#patient_group_id").select2({
                    data: [],
                    placeholder: '请选择患者分组',
                    language: "zh-CN",
                    allowClear: false
                })
            });

            $("#department_id").change(function () {
                var dataList = [];
                $.ajax({
                    type: "get",
                    url: "/followup/ajax/getFollowupGroup",
                    data: {
                        hospital_id: $("#hospital_id").val(),
                        department_id: $("#department_id").val(),
                    },
                    dataType: "json",
                    async: false,
                    contentType: "application/json",
                    success: function (data) {
                        dataList = data;
                    },
                    error: function (data) {

                    }
                });

                $("#followup_group_id").empty();
                $("#followup_group_id").select2({
                    data: dataList,
                    placeholder: '请选择随访组',
                    language: "zh-CN",
                    allowClear: false
                })
                $("#patient_group_id").empty();
                $("#patient_group_id").select2({
                    data: [],
                    placeholder: '请选择患者分组',
                    language: "zh-CN",
                    allowClear: false
                })
            });

            $("#followup_group_id").change(function () {
                var dataList = [];
                $.ajax({
                    type: "get",
                    url: "/followup/patient/medicalrecord",
                    data: {
                        op_type: 1,
                        followup_group_id: $("#followup_group_id").val(),
                    },
                    dataType: "json",
                    async: false,
                    contentType: "application/json",
                    success: function (data) {
                        dataList = data;
                    },
                    error: function (data) {

                    }
                });
                $("#patient_group_id").empty();
                $("#patient_group_id").select2({
                    data: dataList,
                    placeholder: '请选择',//默认文字提示
                    language: "zh-CN",//汉化
                    allowClear: false//允许清空
                })
            });


            $(document).on("click", ".patient-item", function () {
                var name = $("input[name='name']").val(),
                    hospital_id = $("input[name='hospital_id']").val(),
                    department_id = $("input[name='department_id']").val(),
                    followup_group_id = $("input[name='followup_group_id']").val(),
                    patient_group_id = $("input[name='patient_group_id']").val(),
                    status = $("input[name='status']").val(),
                    patient_id = $(this).data('patientid');

                window.location.href = '/followup/patient/medicalrecord?name='+name+'&patient_id='+patient_id+
                    '&hospital_id='+hospital_id+'&department_id='+department_id+'&followup_group_id='+followup_group_id+
                    '&patient_group_id='+patient_group_id+'&status='+status;
            });
        });
    </script>
@endsection