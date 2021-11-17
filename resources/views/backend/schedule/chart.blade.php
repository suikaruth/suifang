@extends('backend.layouts.admin')
@section('css')
    <style>
        .input-group {
            margin-top: 5px;
        }

        .mleft5 {
            margin-left: -5px;
        }

        .box-body {
            width: 100%;
            overflow-x: auto;
        }

        thead tr th, tbody tr td {
            border: 1px solid #b1adad !important;
            display: table-cell;
            vertical-align: middle !important;
        }


        .th-fixed {
            position: sticky;
            z-index: 2;
            background-color: #f5f7fa !important;
            border: 1px solid #b1adad !important;
        }

        .fixed0 {
            left: 0;
        }

        .box-body {
            padding: 10px 0 !important;
        }
    </style>
@endsection
@section('content')
    <div class="box">
        <div class="box-header">
            <div class="searchbar">
                <form class="searchParam" style="display:inline;">
                    <div class="input-group">
                        <select name="hospital_id" id="hospital_id" class="form-control">
                            <option value="">请选择医院</option>
                            @foreach($hospitals as $hospital)
                                <option value="{{$hospital['id']}}"
                                        @if($get['hospital_id'] == $hospital['id']) selected @endif>{{$hospital['hospital_name']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-group">
                        <select name="department_id" id="department_id" class="form-control">
                            <option value="">请选择科室</option>
                            @if(!empty($get['department_id']) || !empty($get['hospital_id']) || !empty($hospital_id))
                                @foreach($deps as $dep)
                                    <option value="{{$dep['depart_id']}}"
                                            @if($get['department_id'] == $dep['depart_id'] || $department_id == $dep['depart_id']) selected @endif>{{$dep['name']}}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="input-group">
                        <select name="plan_id" id="plan_id" class="form-control select2" data-msg="随访计划">
                            <option value="">请选择随访计划</option>
                            @foreach($plans as $plan)
                                <option value="{{$plan['id']}}"
                                        @if($get['plan_id'] == $plan['id']) selected @endif>{{$plan['name']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-group">
                        <input name="name" type="text" style="width: 200px" class="form-control"
                               value="{{$get['name']}}" placeholder="患者姓名"/>
                    </div>
                    <div class="input-group">
                        <input name="bingan_hao" type="text" style="width: 200px" class="form-control"
                               value="{{$get['bingan_hao']}}" placeholder="病案号"/>
                    </div>
                    <div class="input-group">
                        <button class="btn" type="submit"><i class="fa fa-search"></i> 搜 索</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="chart-ajax">
            @include('backend.schedule.chart_ajax')
        </div>
    </div>
    <script>
        $("#hospital_id").select2();
        $("#department_id").select2();
        $("#followup_group_id").select2();
        $("#plan_id").select2();

        $("#hospital_id").change(function () {
            var dataList = [];
            $.ajax({
                type: "get",
                url: "/followup/ajax/getDepartmentNotGroup",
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
        });

        $(function () {
            var colspan0 = $('.fixed0').outerWidth(true) - 1;
            var colspan1 = $('.fixed1').outerWidth(true) - 1;
            var colspan2 = $('.fixed2').outerWidth(true) - 1;
            $('.fixed1').css({left: colspan0 + 'px'});
            $('.fixed2').css({left: colspan0 + colspan1 + 'px'});
            $('.fixed3').css({left: colspan0 + colspan1 + colspan2 + 'px'});
        });
    </script>
@endsection