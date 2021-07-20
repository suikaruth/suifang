@extends('backend.layouts.adminNoHead')
@section('content')
    <div class="box">
        <script type="text/javascript" src="{{ asset('/followup/js/multiselect.min.js') }}"></script>
        <form action="{{ url('/followup/'.$CONTROLLER_NAME.'/addpatient')}}" method="post" class="form_single">
            <div class="box-body">
                <div class="row">
                    <div class="col-xs-4">
                        <div class="form-group" style="text-align: center;">
                            <label>{{$info->followupgroup->name}}</label>
                        </div>
                        <select name="from[]" id="multi_d"  class="form-control" size="8" multiple="multiple">
                            @if($followupgroup_patients)
                                @foreach($followupgroup_patients as $patient)
                                    @if(!in_array($patient['patientid'],$patientgroup_patient_ids))
                                    <option value="{{$patient['patientid']}}">{{$patient['name']}}</option>
                                    @endif
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="col-xs-2">
                        <div class="form-group">
                            <label></label>
                        </div>
                        <button type="button" id="multi_d_rightAll" class="btn btn-default btn-block" style="margin-top: 20px;"><i class="glyphicon glyphicon-forward"></i></button>
                        <button type="button" id="multi_d_rightSelected" class="btn btn-default btn-block"><i class="glyphicon glyphicon-chevron-right"></i></button>
                        <button type="button" id="multi_d_leftSelected" class="btn btn-default btn-block"><i class="glyphicon glyphicon-chevron-left"></i></button>
                        <button type="button" id="multi_d_leftAll" class="btn btn-default btn-block"><i class="glyphicon glyphicon-backward"></i></button>
                    </div>
                    <div class="col-xs-4">
                        <div class="form-group" style="text-align: center;">
                            <label></label>
                        </div>
                        <select  name="to[]" id="multi_d_to" class="form-control" size="8" multiple="multiple">
                            @if($patientgroup_patients)
                                @foreach($patientgroup_patients as $patient)
                                    <option value="{{$patient['patientid']}}" selected>{{$patient['name']}}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>
            </div>
            {!! csrf_field() !!}
            <input type="hidden" name="id" value="@if(!empty($info)){{ $info->id }}@endif">
            <input type="hidden" name="patient_ids" id="patient_ids" value="{{join(',',$patientgroup_patient_ids)}}">
            <input type="hidden" id="dialog" value="1">
            <div class="box-footer">
                <button type="submit" class="btn ladda-button ajax-post" data-style="slide-up" target-form="form_single">
                    <span class="ladda-label">确 定</span>
                </button>
            </div>
        </form>
        <script type="text/javascript">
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
                            var $left_options = Multiselect.$right.children(':visible');
                            Multiselect.$left.eq(0).append($left_options);

                            if ( typeof Multiselect.callbacks.sort == 'function' && !silent ) {
                                Multiselect.$left.eq(0).find('> option').sort(Multiselect.callbacks.sort).appendTo(Multiselect.$left.eq(0));
                            }
                        }
                        initData();
                    },
                    moveToRight: function(Multiselect, $options, event, silent, skipStack) {
                        console.log(2);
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
                    patient_ids.push($(this).val());
                });
                //处理选择框内为空的场景
                if($("#multi_d_to").find("option").length == 0)
                    $("#patient_ids").val('');

                if (patient_ids.length > 0)
                    $("#patient_ids").val(patient_ids.join(','))
            }
        </script>
    </div>
@endsection