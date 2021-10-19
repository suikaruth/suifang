@extends('backend.layouts.adminNoHead')
@section('css')
    <style>
        .col-md-11,.col-md-1 {
            padding-left: 0px;
            margin-top: 10px;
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
    </style>
@endsection
@section('js')
@endsection
@section('content')
    <form>
        <div class="box">
            <div class="box-body">
                <div class="row">
                   {{-- @if($admin_id == 1)
                    <div class="col-md-10">
                        <div class="form-group">
                            <label>所属医院：</label>
                            <select name="hospital_id" id="hospital_id" class="form-control" data-rule="required" readonly>
                                <option value="">请选择医院</option>
                                @foreach($hospitals as $hospital)
                                    <option value="{{$hospital['id']}}" >{{$hospital['hospital_name']}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    @endif
                    <div class="col-md-10">
                        <div class="form-group">
                            <label>科室：</label>
                            <select name="department_id" id="department_id" class="form-control" data-rule="required">
                                <option value="">请选择科室</option>
                                @foreach($deps as $dep)
                                  <option value="{{$dep['depart_id']}}" @if($department_id == $dep['depart_id']) selected @endif>{{$dep['name']}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>--}}
                    <div class="col-md-10">
                        <div class="form-group">
                            <label>题型分类：</label>
                            <select name="type" id="type" class="form-control" data-rule="required">
                                <option disabled value="" selected>请选择题型</option>
                                @foreach($type_array as $key => $type)
                                    <option value="{{$key}}">{{$type}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-10">
                        {{--<div class="form-group">
                            <label>诊断：</label>
                            <select name="disease_id[]" id="disease_id" multiple class="form-control" data-rule="required">
                            </select>
                        </div>--}}
                        <div class="form-group">
                            <label>诊断：</label>
                            <select name="disease_id[]" id="disease_id" multiple class="form-control" data-rule="required">
                                <option value="">请选择诊断</option>
                                @foreach($disease_list as $key => $type)
                                    <option value="{{$key}}" @if($get['disease_id'] == $key) selected @endif>{{$type['dict_name']}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <script type="text/javascript">
                        /*$("#hospital_id").select2();
                        $("#department_id").select2();*/
                        $("#disease_id").select2();
                    </script>
                    <div class="col-md-10">
                        <div class="form-group">
                            <label>题目：</label>
                            <input class="form-control" name="question" placeholder="请输入题目" type="text">
                            <textarea name="question1" class="form-control hidden" rows="3"></textarea>
                        </div>
                    </div>

                    <div class="col-md-10 value" hidden>
                        <div class="form-group">
                            <label>选项：</label>
                            <a class="btn btn-sm add" style="float:right;"><i class="fa fa-plus"></i> 新 增</a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </form>

    <script>
        /*$("#hospital_id").change(function() {
            var hospital_id = $("#hospital_id").val();
            $.ajax({
                type:"get",
                url:"/followup/ajax/getDepartment",
                data:{
                    hospital_id: hospital_id
                },
                dataType:"json",
                async:false,
                contentType:"application/json",
                success:function(data){
                    $("#department_id").empty();
                    $("#disease_id").empty();
                    $("#department_id").select2({
                        data: data,
                        placeholder:'请选择科室',//默认文字提示
                        language: "zh-CN",//汉化
                        allowClear: true//允许清空
                    })
                },
                error:function(data){
                }
            });
        });

        $("#department_id").change(function() {
            $("#disease_id").empty();
            $("#disease_id").select2({
                placeholder:'请选择诊断',//默认文字提示
                language: "zh-CN",//汉化
                allowClear: true,
                ajax: {
                    url: "/followup/question/getDisease",
                    type: "POST",
                    data: function (params) {
                        var query = {
                            hospital_id: $("#hospital_id").val() || "{{$_GET['hospital_id']}}}",
                            department_id: $("#department_id").val(),
                            page: params.page || 1
                        }
                        return query;
                    }
                }
            })
        })*/
        $(".del").click(function(){
            $(this).parent().parent().remove();
        });
        $('.add').click(function () {
            var html = '<div><div class="col-md-11" style="padding-left: 0px;">\n' +
                '<input class="form-control" name="value" placeholder="请输入选项" value="" type="text">\n' +
                '</div>\n' +
                '<div class="col-md-1">\n' +
                '<a class="btn del"><i class="fa fa-trash-o"></i> 删 除</a>\n' +
                '</div></div>'
            $(".value").append(html).find(".del").click(function(){
                $(this).parent().parent().remove();
                $('.add').show();
            });
        });
        $(document).ready(function() {
            $("#type").change(function () {
                var key = $(this).children('option:selected').val()
                if(key == 4){
                    $("input[name='question']").addClass('hidden')
                    $("textarea[name='question1']").removeClass('hidden')
                }else{
                    $("input[name='question']").removeClass('hidden')
                    $("textarea[name='question1']").addClass('hidden')
                }
                if ($.inArray(key,['3','4']) < 0){
                    $('.value').show();
                }else {
                    $('.value').hide();
                }
            });
        });
        function getData() {
            var data = [];
            var value = [];
            data['department_id'] = $('#department_id').val();
            data['type'] = $('#type').val();
            data['disease_id'] = $('#disease_id').val();
            data['question'] = $("input[name='question']").val();
            data['question1'] = $("textarea[name='question1']").val();
            $("input[name='value']").each(function(){
                value.push($(this).val());
            });

            if (value.length > 0){
                data['value'] = value;
            }else {
                data['value'] = '';
            }
            return data;

        }
    </script>

@endsection