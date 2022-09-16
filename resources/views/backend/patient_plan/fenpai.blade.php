@extends('backend.layouts.adminNoHead')
@section('css')
    <style>
        .form-title {
            position: relative;
            display: block;
            padding: 8px 0;
            border-bottom: 1px dashed rgba(0,0,0,.2);
            font-size: 15px;
            font-weight: 300;
            color: #262626;
            margin-bottom: 15px;
            float: left;
            width: 100%;
        }
        .btn {
            display: inline-block;
            margin-bottom: 0;
            font-weight: 400;
            text-align: center;
            white-space: nowrap;
            vertical-align: middle;
            touch-action: manipulation;
            cursor: pointer;
            border-radius: 3px;
            box-shadow: none;
            border: 1px solid transparent;
            background: #8977f6;
            color: #fff;
        }
        .btn:focus, .btn:hover {
            color: #fff;
            text-decoration: none;
        }
        .select2-container .select2-selection--single{
            border-radius: 5px !important;
        }
    </style>
@endsection
@section('content')
    <div class="box">
        <script type="text/javascript" src="{{ asset('/followup/js/multiselect.min.js') }}"></script>
        <div class="box-body">
            <div class="row">
                <div class="col-xs-12 form-group">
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
                                            @if($get['department_id'] == $dep['depart_id']) selected @endif>{{$dep['name']}}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="input-group">
                        <select name="followup_group_id" id="followup_group_id" class="form-control">
                            <option value="">请选择随访组</option>
                            @foreach($select_group_admin as $followupGroup)
                                <option value="{{$followupGroup['id']}}"
                                        @if($get['followup_group_id'] == $followupGroup['id']) selected @endif>{{$followupGroup['name']}}</option>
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
                    <a class="btn search" href="javascript:void(0)"><i class="fa fa-search"></i> 搜索</a>
                </div>
                <div class="col-xs-5">
                    <select name="from[]" id="multi_d"  class="form-control" multiple="multiple" style="height: 100%;min-height: 150px;">
                        @if($noPlanPatientList)
                            @foreach($noPlanPatientList as $patient)
                                <option value="{{$patient['patientid']}}">{{$patient['name']}} -- @if ($patient['sex']==1)男@elseif ($patient['sex']==2)女@endif -- {{$patient['department']['name']}}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div class="col-xs-2">
                    <button type="button" id="multi_d_rightAll" class="btn btn-default btn-block"><i class="glyphicon glyphicon-forward"></i></button>
                    <button type="button" id="multi_d_rightSelected" class="btn btn-default btn-block"><i class="glyphicon glyphicon-chevron-right"></i></button>
                    <button type="button" id="multi_d_leftSelected" class="btn btn-default btn-block"><i class="glyphicon glyphicon-chevron-left"></i></button>
                    <button type="button" id="multi_d_leftAll" class="btn btn-default btn-block"><i class="glyphicon glyphicon-backward"></i></button>
                </div>
                <div class="col-xs-5">
                    <select  name="to[]" id="multi_d_to" class="form-control" multiple="multiple" style="height: 100%;min-height: 150px;">
                        @if($patientPlanList)
                            @foreach($patientPlanList as $patient)
                                <option value="{{$patient['patient_id']}}" @if ($patient['disabled'] == true) disabled @endif>{{$patient['patient']['name']}} -- @if ($patient['patient']['sex']==1)男@elseif ($patient['patient']['sex']==2)女@endif -- {{$patient['patient']['department']['name']}}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
            </div>
        </div>
        <input type="hidden" name="patient_id_disabled" id="patient_id_disabled" value="{{$patientPlanPatientIdDisabled}}">
        <input type="hidden" name="patient_id_enabled" id="patient_id_enabled" value="{{$patientPlanPatientIdEnabled}}">
        <script src="{{ URL::asset('/followup/js/hospitaldepartment.js')}}"></script>
        <script type="text/javascript">
            $('.search').click(function () {

                var patient_group_id = $("#patient_group_id").val();
                var patient_id_enabled = $("#patient_id_enabled").val();
                var patient_id_disabled = $("#patient_id_disabled").val();
                var hospital_id = $("#hospital_id").val();
                var department_id = $("#department_id").val();
                var patient_ids = patient_id_disabled + ',' + patient_id_enabled;

                $.ajax({
                    url: "/followup/ajax/getNoPlanPatient",
                    type: "post",
                    data: {
                        patient_ids: patient_ids,
                        hospital_id:hospital_id,
                        department_id:department_id,
                        patient_group_id:patient_group_id
                    },
                    success: function (data) {
                        $("#multi_d").find("option").remove();
                        for (var item in data) {
                            if (data[item]['sex']==1){
                                data[item]['sex'] = '男';
                            }else if(data[item]['sex']==2) {
                                data[item]['sex'] = '女';
                            }
                            var html = '<option value="'+data[item]['patientid']+'">'+data[item]['name']+' -- '+data[item]['sex']+' -- '+data[item]['department']['name']+'</option>'
                            $("#multi_d").append(html);
                        }
                    }
                });
            });


            $(document).ready(function($) {
                $('#multi_d').multiselect({
                    right: '#multi_d_to',
                    rightSelected: '#multi_d_rightSelected',
                    leftSelected: '#multi_d_leftSelected',
                    rightAll: '#multi_d_rightAll',
                    leftAll: '#multi_d_leftAll',
                    keepRenderingSort: true,
                    sort: {
                        left: function(a, b) {
                            return a.value > b.value ? 1 : -1;
                        },
                        right: function(a, b) {
                            return a.value > b.value ? -1 : 1;
                        }
                    },
                    moveToLeft: function(Multiselect, $options, event, silent, skipStack) {
                        var button = $(event.currentTarget).attr('id');
                        if (button == 'multi_d_leftSelected') {
                            var $left_options = Multiselect.$right.find('> option:selected');
                            Multiselect.$left.eq(0).append($left_options);

                            if ( typeof Multiselect.callbacks.sort == 'function' && !silent ) {
                                Multiselect.$left.eq(0).find('> option').sort(Multiselect.callbacks.sort).appendTo(Multiselect.$left.eq(0));
                            }
                        } else if (button == 'multi_d_leftAll') {
                            var $left_options = Multiselect.$right.children(':enabled');
                            Multiselect.$left.eq(0).append($left_options);

                            if ( typeof Multiselect.callbacks.sort == 'function' && !silent ) {
                                Multiselect.$left.eq(0).find('> option').sort(Multiselect.callbacks.sort).appendTo(Multiselect.$left.eq(0));
                            }
                        }
                        initData();
                    },
                    moveToRight: function(Multiselect, $options, event, silent, skipStack) {
                        var button = $(event.currentTarget).attr('id');
                        if (button == 'multi_d_rightSelected') {
                            var $left_options = Multiselect.$left.find('> option:selected');
                            Multiselect.$right.eq(0).append($left_options);

                            if ( typeof Multiselect.callbacks.sort == 'function' && !silent ) {
                                Multiselect.$right.eq(0).find('> option').sort(Multiselect.callbacks.sort).appendTo(Multiselect.$right.eq(0));
                            }
                        } else if (button == 'multi_d_rightAll') {
                            var $left_options = Multiselect.$left.children(':visible');
                            Multiselect.$right.eq(0).append($left_options);

                            if ( typeof Multiselect.callbacks.sort == 'function' && !silent ) {
                                Multiselect.$right.eq(0).find('> option').sort(Multiselect.callbacks.sort).appendTo(Multiselect.$right.eq(0));
                            }
                        }
                        initData();
                    },
                });
            });

            function initData() {
                var patient_ids = [];
                $("#multi_d_to").find("option").each(function () {
                    if ($(this).attr('disabled') != 'disabled'){
                        patient_ids.push($(this).val());
                    }
                });
                //处理选择框内为空的场景
                if($("#multi_d_to").find('option:enabled').length == 0)
                    $("#patient_id_enabled").val('');

                if (patient_ids.length > 0)
                    $("#patient_id_enabled").val(patient_ids.join(','))
            }
        </script>
    </div>
@endsection