@extends('backend.layouts.admin')
@section('css')
    <link rel="stylesheet" href="{{ URL::asset('/followup/css/schedule.css') }}">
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
                    <form method="get" style="width: 100%">
                        <div class="page-sidebar-search">
                            <input type="text" name="name" id="name"
                                   class="form-control" placeholder="患者名称" value="{{$get['name']}}" autocomplete="off">
                            <input type="hidden" name="hospital_id" value="{{$get['hospital_id']}}">
                            <input type="hidden" name="department_id" value="{{$get['department_id']}}">
                            <input type="hidden" name="followup_group_id" value="{{$get['followup_group_id']}}">
                            <input type="hidden" name="patient_group_id" value="{{$get['patient_group_id']}}">
                            <input type="hidden" name="status" value="{{$get['status']}}">
                            <button type="submit" class="btn btn-flat btn-search"><i class="fa fa-search"></i></button>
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

            var height = $(window).height() - 180;
            $('.page-sidebar,.page-content').css({'height': height});
        });
    </script>
@endsection