@extends('backend.layouts.admin')
@section('css')
    <link rel="stylesheet" href="{{ asset('/followup/css/pretty.min.css') }}">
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
        .input-group {
            width: 80%;
            margin: 5px 0px;
        }
        #question .form-group {
            padding: 10px;
            background: #d2d6de69;
            border-radius: 10px;
        }
        .pretty.primary input[type='radio']:checked+label i.default:before {
            background-color:#8977f6 !important;
            color:transparent
        }
        .pretty.primary input[type='radio']:checked+label i.default:after {
            background-color:initial !important;
            border-color:#8977f6
        }
    </style>
@endsection
@section('js')

@endsection
@section('content')
    <script src="{{ URL::asset('/followup/js/Sortable.js')}}" type="text/javascript"></script>
    <div class="box">
        <form action="/followup/followup/edit" method="post" class="form_single">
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
                            @foreach($mp_type as $key=>$vo)
                                <div class="pretty circle primary">
                                    <input type="radio" name="type" value="{{$key}}" @if($key==$info['type'] || $key == 1) checked @endif >
                                    <label><i class="default"></i>{{$vo}}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-md-10">
                        <div class="form-group">
                            <span style="font-size: 16px">随访方式：</span>
                            @foreach($mp_fangshi as $key=>$vo)
                                <div class="pretty circle primary">
                                    <input type="radio" name="fangshi" value="{{$key}}" @if($key==$info['fangshi'] || $key == 1) checked @endif >
                                    <label><i class="default"></i>{{$vo}}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @if($admin_id == 1)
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
                    @endif
                    <div class="col-md-10">
                        <div class="form-group">
                            <label>科室：</label>
                            <select name="department_id" id="department_id" class="form-control" data-rule="required">
                                <option value="">请选择科室</option>
                                @foreach($deps as $des)
                                    <option value="{{$des['depart_id']}}" @if($info['department_id'] == $des['depart_id']) selected @endif>{{$des['name']}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-10">
                        <div class="form-group">
                            <label>随访组：</label>
                            <select name="followup_group_id" id="followup_group_id" class="form-control" data-rule="required">
                                <option value="">请选择随访组</option>
                            </select>
                        </div>
                    </div>
                </div>
                <script type="text/javascript">
                    $("#hospital_id").select2();
                    $("#department_id").select2();
                    $("#followup_group_id").select2();
                </script>
                <div class="form-title">
                    <span style="font-size: 20px">表单详情</span>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group" id="question">
                            @if($info)
                                @foreach($info['followup_question'] as $val)
                                    @if($val['type'] == 1)
                                        <div class="form-group question" >
                                            <input type="text" style="display: none" hidden name="sort[]" value="{{$val['sort']}}">
                                            <input type="text" style="display: none" hidden name="question_id[]" value="{{$val['question_id']}}">
                                            <label class="input-group">{{$val['question']}}：</label>
                                            <a class="btn btn-sm del" style="margin-left: 20px;"><i class="fa fa-trash-o"></i> 删 除</a>
                                            @foreach($val['value'] as $va)
                                                <div class="input-group">
                                                    <input type="radio" name="{{$val['id']}}" disabled><span>{{$va}}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                    @if($val['type'] == 2)
                                        <div class="form-group question">
                                            <input type="text" style="display: none" hidden name="sort[]" value="{{$val['sort']}}">
                                            <input type="text" style="display: none" hidden name="question_id[]" value="{{$val['question_id']}}">
                                            <label class="input-group">{{$val['question']}}：</label>
                                            <a class="btn btn-sm del" style="margin-left: 20px;"><i class="fa fa-trash-o"></i> 删 除</a>
                                            @foreach($val['value'] as $va)
                                                <div class="input-group">
                                                    <input type="checkbox" name="{{$val['id']}}" disabled><span>{{$va}}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                    @if($val['type'] == 3)
                                        <div class="form-group question">
                                            <input type="text" style="display: none" hidden name="sort[]" value="{{$val['sort']}}">
                                            <input type="text" style="display: none" hidden name="question_id[]" value="{{$val['question_id']}}">
                                            <label class="input-group">{{$val['question']}}：</label>
                                            <a class="btn btn-sm del" style="margin-left: 20px;"><i class="fa fa-trash-o"></i> 删 除</a>
                                            <div class="input-group">
                                                <input type="text" class="form-control" value="" disabled>
                                            </div>
                                        </div>
                                    @endif
                                    @if($val['type'] == 4)
                                        <div class="form-group question">
                                            <input type="text" style="display: none" hidden name="sort[]" value="{{$val['sort']}}">
                                            <input type="text" style="display: none" hidden name="question_id[]" value="{{$val['question_id']}}">
                                            <label class="input-group">{{$val['question']}}：</label>
                                            <a class="btn btn-sm del" style="margin-left: 20px;"><i class="fa fa-trash-o"></i> 删 除</a>
                                            <div class="input-group">
                                                <textarea class="form-control" value="" disabled></textarea>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="box-footer clearfix text-center">
                <a class="btn add" ><i class="fa fa-plus"></i> 从题库中选择</a>
                <a class="btn add_new" ><i class="fa fa-plus"></i> 题库新增题目</a>
            </div>
            <div class="box-footer">
                <input type="hidden" name="id" value="@if($info){{$info['id']}}@endif"/>
                <input type="hidden" id="question_ids" value="@if($question_ids){{$question_ids}}@endif"/>
                <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
                <button  type="submit" class="btn btn-primary ladda-button ajax-post" data-style="slide-up" target-form="form_single">
                    <span class="ladda-label">提 交</span>
                </button>
                <a class="btn" onclick="javascript:history.back(-1);return false;"> 返 回</a>
            </div>
        </form>
    </div>
    <script>
        getFollowupgroup($("#department_id").val());
        $("#hospital_id").change(function() {
            var hospital_id = $("#hospital_id").val();
            $("#question").find(".question").remove();
            $('#question_ids').attr('value','')
            if (hospital_id=='' || hospital_id == undefined){
                // $("#disease_id").find("option").remove();
                // $('#disease_id').attr('disabled','disabled')
            }else {
                // $('#disease_id').removeAttr('disabled');
                // $.ajax({
                //     url: "/followup/followup/getDisease",
                //     type: "post",
                //     data: {hospital_id: hospital_id},
                //     success: function (data) {
                //         $("#disease_id").empty();
                //         $("#disease_id").select2({
                //             data: data,
                //             placeholder:'请选择疾病',//默认文字提示
                //             language: "zh-CN",//汉化
                //             allowClear: true//允许清空
                //         })
                //     }
                // });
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
            }
        });
        $("#department_id").change(function () {
            getFollowupgroup()
        });
        function getFollowupgroup(id) {
            if(id == '') return
            var did = $("#department_id").val()
            if(id)
                did = id

            $.ajax({
                type:"get",
                url:"/followup/ajax/getFollowupGroup",
                data:{
                    department_id:did
                },
                dataType:"json",
                async:false,
                contentType:"application/json",
                success:function(data){
                    $("#followup_group_id").empty();
                    $("#followup_group_id").select2({
                        data: data,
                        placeholder:'请选择随访组',//默认文字提示
                        language: "zh-CN",//汉化
                        allowClear: true//允许清空
                    })
                },
                error:function(data){}
            });
            if(id)
                $("#followup_group_id").select2('val',id)
        }
        var question = document.getElementById('question');
        var sortable = Sortable.create(question,{
            onEnd: function (/**Event*/evt) {
                $('.question').each(function(index){
                    $(this).find("input[name='sort']").attr('value',index)
                });
            },
        });
        $(".del").click(function(){
            var question_ids = $('#question_ids').val();
            var question_id = $(this).parent().find("input[name='question_id[]']").attr('value');
            var question_ids_array = question_ids.split(",");
            for (var item in question_ids_array) {
                if (question_ids_array[item] == question_id){
                    question_ids_array.splice(item,1);
                    break;
                }
            }
            question_ids = question_ids_array.join(",");
            $('#question_ids').attr('value',question_ids);
            $(this).parent().remove();
        });

        $('.add').click(function () {
            var hospital_id = $("#hospital_id").val();
            if (hospital_id=='' || hospital_id==undefined){
                layer.msg('请优选选择所属医院');
            }else {
                var question_ids = $('#question_ids').val();
                layer.open({
                    type: 2,
                    title: '新增问题',
                    shadeClose: false,
                    shade: 0.3,
                    area: ['60%', '60%'],
                    btn: ['确定', '关闭'],
                    content: '/followup/followup/question_select?question_ids=' + question_ids +'&hospital_id='+hospital_id,
                    yes: function (index, layero) {
                        var iframeWin = window[layero.find('iframe')[0]['name']];
                        var ids = iframeWin.getIds();
                        for (var item in ids) {
                            var val = JSON.parse(ids[item]);
                            if (val['type'] == 3) {
                                var html = '<div class="form-group question">\n' +
                                    '<input type="text" style="display: none" hidden name="sort[]" value="">\n' +
                                    '<input type="text" style="display: none" hidden name="question_id[]" value="' + val['id'] + '">\n' +
                                    '<label class="input-group">' + val['question'] + '：</label>\n' +
                                    '<a class="btn btn-sm del" style="margin-left: 20px;"><i class="fa fa-trash-o"></i> 删 除</a>\n' +
                                    '<div class="input-group">\n' +
                                    '<input type="text" class="form-control" value="" disabled>\n' +
                                    '</div>\n' +
                                    '</div>';
                            } else if (val['type'] == 1) {
                                var html = '<div class="form-group question" >\n' +
                                    '<input type="text" style="display: none" hidden name="sort[]" value="">\n' +
                                    '<input type="text" style="display: none" hidden name="question_id[]" value="' + val['id'] + '">\n' +
                                    '<label class="input-group">' + val['question'] + '：</label>\n' +
                                    '<a class="btn btn-sm del" style="margin-left: 20px;"><i class="fa fa-trash-o"></i> 删 除</a>\n';
                                for (var value_item in val['value']) {
                                    var radio_html = '<div class="input-group">\n' +
                                        '<input type="radio" name="' + val['id'] + '" disabled><span>' + val['value'][value_item] + '</span>\n' +
                                        '</div>';
                                    html = html + radio_html;
                                    radio_html = null;
                                }
                                html = html + '</div>';
                            } else if (val['type'] == 2) {
                                var html = '<div class="form-group question" >\n' +
                                    '<input type="text" style="display: none" hidden name="sort[]" value="">\n' +
                                    '<input type="text" style="display: none" hidden name="question_id[]" value="' + val['id'] + '">\n' +
                                    '<label class="input-group">' + val['question'] + '：</label>\n' +
                                    '<a class="btn btn-sm del" style="margin-left: 20px;"><i class="fa fa-trash-o"></i> 删 除</a>\n';
                                for (var checkbox_html in val['value']) {
                                    var checkbox_html = '<div class="input-group">\n' +
                                        '<input type="checkbox" name="' + val['id'] + '" disabled><span>' + val['value'][checkbox_html] + '</span>\n' +
                                        '</div>';
                                    html = html + checkbox_html;
                                    checkbox_html = null;
                                }
                                html = html + '</div>';
                            }else if (val['type'] == 4) {
                                var html = '<div class="form-group question">\n' +
                                    '<input type="text" style="display: none" hidden name="sort[]" value="">\n' +
                                    '<input type="text" style="display: none" hidden name="question_id[]" value="' + val['id'] + '">\n' +
                                    '<label class="input-group">' + val['question'] + '：</label>\n' +
                                    '<a class="btn btn-sm del" style="margin-left: 20px;"><i class="fa fa-trash-o"></i> 删 除</a>\n' +
                                    '<div class="input-group">\n' +
                                    '<textarea class="form-control" value="" disabled></textarea>\n' +
                                    '</div>\n' +
                                    '</div>';
                            }
                            $("#question").append(html).find(".del").click(function () {
                                var question_ids = $('#question_ids').val();
                                var question_id = $(this).parent().find("input[name='question_id[]']").attr('value');
                                var question_ids_array = question_ids.split(",");
                                for (var item in question_ids_array) {
                                    if (question_ids_array[item] == question_id) {
                                        question_ids_array.splice(item, 1);
                                        break;
                                    }
                                }
                                question_ids = question_ids_array.join(",");
                                $('#question_ids').attr('value', question_ids);
                                $(this).parent().remove();
                            });
                            var question_ids = $('#question_ids').val();
                            var question_ids_array = question_ids.split(",");
                            question_ids_array.push(val['id']);
                            $('#question_ids').attr('value', question_ids_array.join(","));
                            html = null;
                        }
                        $('.question').each(function (index) {
                            $(this).find("input[name='sort[]']").attr('value', index)
                        });

                        layer.closeAll();
                    }
                });
            }
        });

        $('.add_new').click(function () {
            var hospital_id = $("#hospital_id").val();
            if (hospital_id=='' || hospital_id==undefined){
                layer.msg('请优选选择所属医院');
            }else {
                layer.open({
                    type: 2,
                    title: '新增问题',
                    shadeClose: false,
                    shade: 0.3,
                    area: ['60%', '60%'],
                    btn: ['确定', '关闭'],
                    content: '/followup/followup/add_question?hospital_id='+hospital_id,
                    yes: function (index, layero) {
                        var iframeWin = window[layero.find('iframe')[0]['name']];
                        var data = iframeWin.getData();
                        if (data['type'] == null || data['type'] == ''){
                            parent.layer.msg('请选择题型');return;
                        }
                        if (data['disease_id'] == null || data['disease_id'] == ''){
                            parent.layer.msg('请选择疾病');return;
                        }
                        if (data['question'] == null || data['question'] == ''){
                            parent.layer.msg('请输入题目');return;
                        }
                        $.ajax({
                            url: "/followup/question/edit",
                            type: "post",
                            data: {hospital_id:hospital_id,disease_id:data['disease_id'],question:data['question'],type:data['type'],value:data['value'],},
                            success: function (return_data) {
                                if (return_data['code']==200){
                                    if (data['type'] == 3) {
                                        var html = '<div class="form-group question">\n' +
                                            '<input type="text" style="display: none" hidden name="sort[]" value="">\n' +
                                            '<input type="text" style="display: none" hidden name="question_id[]" value="' + return_data['id'] + '">\n' +
                                            '<label class="input-group">' + data['question'] + '：</label>\n' +
                                            '<a class="btn btn-sm del" style="margin-left: 20px;"><i class="fa fa-trash-o"></i> 删 除</a>\n' +
                                            '<div class="input-group">\n' +
                                            '<input type="text" class="form-control" value="" disabled>\n' +
                                            '</div>\n' +
                                            '</div>';
                                    } else if (data['type'] == 1) {
                                        var html = '<div class="form-group question" >\n' +
                                            '<input type="text" style="display: none" hidden name="sort[]" value="">\n' +
                                            '<input type="text" style="display: none" hidden name="question_id[]" value="' + return_data['id'] + '">\n' +
                                            '<label class="input-group">' + data['question'] + '：</label>\n' +
                                            '<a class="btn btn-sm del" style="margin-left: 20px;"><i class="fa fa-trash-o"></i> 删 除</a>\n';
                                        for (var value_item in data['value']) {
                                            var radio_html = '<div class="input-group">\n' +
                                                '<input type="radio" name="' + return_data['id'] + '" disabled><span>' + data['value'][value_item] + '</span>\n' +
                                                '</div>';
                                            html = html + radio_html;
                                            radio_html = null;
                                        }
                                        html = html + '</div>';
                                    } else if (data['type'] == 2) {
                                        var html = '<div class="form-group question" >\n' +
                                            '<input type="text" style="display: none" hidden name="sort[]" value="">\n' +
                                            '<input type="text" style="display: none" hidden name="question_id[]" value="' + return_data['id'] + '">\n' +
                                            '<label class="input-group">' + data['question'] + '：</label>\n' +
                                            '<a class="btn btn-sm del" style="margin-left: 20px;"><i class="fa fa-trash-o"></i> 删 除</a>\n';
                                        for (var checkbox_html in data['value']) {
                                            var checkbox_html = '<div class="input-group">\n' +
                                                '<input type="checkbox" name="' + return_data['id'] + '" disabled><span>' + data['value'][checkbox_html] + '</span>\n' +
                                                '</div>';
                                            html = html + checkbox_html;
                                            checkbox_html = null;
                                        }
                                        html = html + '</div>';
                                    }else if (data['type'] == 4) {
                                        var html = '<div class="form-group question">\n' +
                                            '<input type="text" style="display: none" hidden name="sort[]" value="">\n' +
                                            '<input type="text" style="display: none" hidden name="question_id[]" value="' + return_data['id'] + '">\n' +
                                            '<label class="input-group">' + data['question'] + '：</label>\n' +
                                            '<a class="btn btn-sm del" style="margin-left: 20px;"><i class="fa fa-trash-o"></i> 删 除</a>\n' +
                                            '<div class="input-group">\n' +
                                            '<textarea class="form-control" value="" disabled></textarea>\n' +
                                            '</div>\n' +
                                            '</div>';
                                    }
                                    $("#question").append(html).find(".del").click(function () {
                                        var question_ids = $('#question_ids').val();
                                        var question_id = $(this).parent().find("input[name='question_id[]']").attr('value');
                                        var question_ids_array = question_ids.split(",");
                                        for (var item in question_ids_array) {
                                            if (question_ids_array[item] == question_id) {
                                                question_ids_array.splice(item, 1);
                                                break;
                                            }
                                        }
                                        question_ids = question_ids_array.join(",");
                                        $('#question_ids').attr('value', question_ids);
                                        $(this).parent().remove();
                                    });
                                    var question_ids = $('#question_ids').val();
                                    var question_ids_array = question_ids.split(",");
                                    question_ids_array.push(return_data['id']);
                                    $('#question_ids').attr('value', question_ids_array.join(","));
                                    $('.question').each(function (index) {
                                        $(this).find("input[name='sort[]']").attr('value', index)
                                    });
                                    parent.layer.closeAll();
                                }else {
                                    parent.layer.msg(return_data['msg']);
                                }
                            }
                        });
                    }
                });
            }
        });
    </script>
@endsection

