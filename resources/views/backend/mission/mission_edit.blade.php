@extends('backend.layouts.admin')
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
            width: 100%;
        }
        .row {
            margin: 0;
        }
        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            color: #000;
        }
    </style>
@endsection
@section('js')
@endsection
@section('content')
    <div class="box">
        <form action="/followup/mission/edit" method="post" class="form_single">
        <div class="box-body">
            <div class="form-title">
                <span style="font-size: 20px">基本信息</span>
            </div>
            <div class="row">
                <div class="col-md-10">
                    <div class="form-group">
                        <span style="font-size: 16px">模板名称：</span>
                        <input name="name" class="form-control" value="@if($info){{$info['name']}}@endif" data-rule="required">
                    </div>
                </div>
                <div class="col-md-10">
                    <div class="form-group">
                        <span style="font-size: 16px">模板类型：</span>
                        <select name="type" class="form-control">
                            @foreach($type as $key => $val)
                                <option value="{{$key}}" @if($info) @if($info['type'] == $key) selected @endif @endif>{{$val}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-10">
                    <div class="form-group">
                        <label>所属医院：</label>
                        <select name="hospital_id" id="hospital_id" class="form-control" data-rule="required">
                            <option value="">请选择医院</option>
                            @foreach($hospitals as $hospital)
                                <option value="{{$hospital['id']}}" @if($info['hospital_id'] == $hospital['id']) selected @endif>{{$hospital['hospital_name']}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-10">
                    <div class="form-group">
                        <span style="font-size: 16px">疾病分类：</span>
                        <select name="disease_id[]" id="disease_id" class="form-control" @if(!$hospital_id && !$info['hospital_id']) disabled @endif multiple="multiple">
                            @foreach($disease_list as $key => $val)
                                <option value="{{$key}}">{{$val['dict_name']}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <script type="text/javascript">
                $("#hospital_id").select2();
                $("#disease_id").select2();
                var disease_id ='{{$info['disease_id']}}';
                $("#disease_id").val(disease_id.split(',')).trigger('change');
            </script>
            <div class="form-title">
                <span style="font-size: 20px">表单详情</span>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <textarea id="container" name="context" data-rule="required">@if($info){{$info['context']}}@endif</textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="box-footer">
            <input type="hidden" name="id" value="@if($info){{$info['id']}}@endif"/>
            <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
            <button  type="submit" class="btn btn-primary ladda-button ajax-post" data-style="slide-up" target-form="form_single">
                <span class="ladda-label">提 交</span>
            </button>
            <a class="btn" onclick="javascript:history.back(-1);return false;"> 返 回</a>
        </div>
        </form>
    </div>
    <script>
        var ue = UE.getEditor('container',{
            autoHeightEnabled: false,
        });

        $("#hospital_id").change(function() {
            var hospital_id = $("#hospital_id").val();
            if (hospital_id=='' || hospital_id == undefined){
                $("#disease_id").find("option").remove();
                $('#disease_id').attr('disabled','disabled')
            }else {
                $('#disease_id').removeAttr('disabled');
                $.ajax({
                    url: "/followup/mission/getDisease",
                    type: "post",
                    data: {hospital_id: hospital_id},
                    success: function (data) {
                        $("#disease_id").empty();
                        $("#disease_id").select2({
                            data: data,
                            placeholder:'请选择疾病',//默认文字提示
                            language: "zh-CN",//汉化
                            allowClear: true//允许清空
                        })
                    }
                });
            }
        });
    </script>
@endsection

