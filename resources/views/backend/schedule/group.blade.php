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
        .form-group{
            display: flex;
        }
        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove{
            float: right;
            margin-left: 2px;
        }
    </style>
@endsection
@section('content')
    <div class="box">
        <form action="{{ route('schedule.change_group', ['patient' => $patient->patientid])}}" method="post"
              class="form_single">
            <div class="box-body" style="text-align: center">
                <div class="form-group">
                    <label class="col-sm-2 col-sm-offset-2">当前患者分组为：</label>
                    <div class="col-sm-6" style="text-align: left">
                        {{implode(',',array_pluck($patient->patientgroup,'name'))}}
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-2 col-sm-offset-2">变更患者分组为：</label>
                    <div class="col-sm-6" style="text-align: left;">
                        <select name="group[]" id="group" class="form-control" multiple="multiple" style="width: 400px">
                            @foreach($groups as $k=>$name)
                                <option value="{{$k}}" @if(in_array($name,array_pluck($patient->patientgroup,'name'))) selected @endif>{{$name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group" style="text-align: left;padding-left: 40px;color: red">
                    <label class="col-sm-6 col-sm-offset-2">变更分组时未完成的计划数据将中止</label>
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
        $("#group").select2({
            placeholder: "请选择患者分组"
        });
    </script>
@endsection