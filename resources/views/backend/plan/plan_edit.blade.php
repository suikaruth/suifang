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
        .btn-danger {
            background-color: #dd4b39 !important;
        }
    </style>
@endsection
@section('js')

@endsection
@section('content')
    <div class="box">
        <form action="/followup/plan/edit" method="post" class="form_single">
            <div class="box-body">
                <div class="form-title">
                    <span style="font-size: 20px">基本信息</span>
                </div>
                <div class="row">
                    <div class="col-md-10">
                        <div class="form-group">
                            <span style="font-size: 16px">计划名称：</span>
                            <input name="name" class="form-control" value="@if($info){{$info['name']}}@endif" data-rule="required">
                        </div>
                    </div>
                    @if($admin_id == 1)
                    <div class="col-md-10">
                        <div class="form-group">
                            <span style="font-size: 16px">所属医院：</span>
                            <select name="hospital_id" id="hospital_id" class="form-control" data-rule="required">
                                <option value="">请选择医院</option>
                                @foreach($hospitals as $hospital)
                                    <option value="{{$hospital['id']}}" @if($info['hospital_id'] == $hospital['id']) selected @endif>{{$hospital['hospital_name']}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                        <script>
                            $("#hospital_id").select2();
                        </script>
                    @else
                        <input type="hidden" name="hospital_id" id="hospital_id" value="{{$hospital_id}}"/>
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
                            <span style="font-size: 16px">所属随访组：</span>
                            <select name="followup_group_id[]" id="followup_group_id" class="form-control" data-rule="required" multiple="multiple">
                                @if($info['followup_group_id'])
                                    @foreach($groups as $key => $val)
                                        <option value="{{$val['id']}}" @if(in_array($val['id'],explode(',',$info['followup_group_id']))) selected @endif>{{$val['name']}}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="col-md-10">
                        <div class="form-group">
                            <span style="font-size: 16px">患者分组：</span>
                            <select name="patient_group_id[]" id="patient_group_id" class="form-control" data-rule="required" multiple="multiple">
                                @if($info['patient_group_id'])
                                    @foreach($patientgroup as $key => $val)
                                        <option value="{{$val['id']}}" @if(in_array($val['id'],explode(',',$info['patient_group_id']))) selected @endif>{{$val['name']}}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                </div>
                <script type="text/javascript">
                    $("#department_id").select2();
                    $("#followup_group_id").select2();
                    $("#patient_group_id").select2();
                    $("#hospital_id").change(function() {
                        var hospital_id = $("#hospital_id").val();
                        $("#followup").find("tr").remove();
                        $('#followup_ids').attr('value','')
                        $("#mission").find("tr").remove();
                        $('#mission_ids').attr('value','')
                        if (hospital_id=='' || hospital_id == undefined){
                        }else {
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
                        $.ajax({
                            type:"get",
                            url:"/followup/ajax/getFollowupGroup",
                            data:{
                                department_id:$("#department_id").val(),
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
                    });
                    $("#followup_group_id").change(function () {
                        $.ajax({
                            type:"get",
                            url:"/followup/ajax/getPatientGroup",
                            data:{
                                followup_group_id:$("#followup_group_id").val(),
                            },
                            dataType:"json",
                            async:false,
                            contentType:"application/json",
                            success:function(data){
                                $("#patient_group_id").empty();
                                $("#patient_group_id").select2({
                                    data: data,
                                    placeholder:'请选择随访组',//默认文字提示
                                    language: "zh-CN",//汉化
                                    allowClear: true//允许清空
                                })
                            },
                            error:function(data){}
                        });
                    });
                </script>
                <div class="form-title">
                    <span style="font-size: 20px">随访计划</span>
                    <a class="btn add_template" data-type="1" style="float:right;margin-right: 20px;"><i class="fa fa-plus"></i> 新 增</a>
                </div>
                <div class="form-group">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>序号</th>
                                <th>随访表单</th>
                                <th>预计开始时间</th>
                                <th>预计结束时间</th>
{{--                                <th>随访率</th>--}}
                                <th>操作</th>
                            </tr>
                        </thead>
                        <tbody id="followup">
                            @if (count($followup_list) > 0)
                                @foreach($followup_list as $key => $vo)
                                    <tr>
                                        <th>{{$key+1}}</th>
                                        <th>{{$vo['info']['name']}}<input name="followup_id[]" style="display: none" value="{{$vo['info']['id']}}"></th>

                                        <th><span>{{$day_type_list[$vo['start_day_type']]['dict_name']}}{{$vo['start_day']}}天</span><input name="followup_start_day[]" style="display: none" value="{{$vo['start_day']}}"><input name="followup_start_day_type[]" style="display: none" value="{{$vo['start_day_type']}}"><input name="followup_start_day_type1[]" style="display: none" value="{{$vo['start_day_type1']}}"></th>

                                        <th><span>{{$day_type_list[$vo['end_day_type']]['dict_name']}}{{$vo['end_day']}}天</span><input name="followup_end_day[]" style="display: none" value="{{$vo['end_day']}}"><input name="followup_end_day_type[]" style="display: none" value="{{$vo['end_day_type']}}"><input name="followup_end_day_type1[]" style="display: none" value="{{$vo['end_day_type1']}}"></th>

{{--                                        <th>{{$vo['sfpercent']}}</th>--}}
                                        <th>
                                            <a class="btn edit_template" data-type="1" data-template-id="{{$vo['info']['id']}}"><i class="fa fa-edit"></i> 编 辑</a>
                                            <a class="btn btn-danger del_followup" data-template-id="{{$vo['info']['id']}}"><i class="fa fa-trash-o"></i> 删 除</a>
                                        </th>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                    <input id="followup_ids" style="display: none" value="{{$followup_ids}}">
                </div>
            </div>
            <div class="box-footer">
                <input type="hidden" name="id" value="@if($info){{$info['id']}}@endif"/>
                <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
                <button  type="submit" class="btn btn-primary ladda-button ajax-post" data-style="slide-up" target-form="form_single">
                    <span class="ladda-label">提 交</span>
                </button>
                <a class="btn" onclick="window.location.href='/followup/plan/index{{$query_string}}'"> 返 回</a>
            </div>
        </form>
    </div>
    <script>


        $(".box").on("click",".del_followup",function(){
            var followup_ids = $('#followup_ids').val();
            var template_id = $(this).attr('data-template-id');
            var followup_ids_array = followup_ids.split(",");
            for (var item in followup_ids_array) {
                if (followup_ids_array[item] == template_id){
                    followup_ids_array.splice(item,1);
                    break;
                }
            }
            followup_ids = followup_ids_array.join(",");
            $('#followup_ids').attr('value',followup_ids);
            $(this).parent().parent().remove();
        });
        $(".box").on("click",".del_mission",function(){
            var mission_ids = $('#mission_ids').val();
            var template_id = $(this).attr('data-template-id');
            var mission_ids_array = mission_ids.split(",");
            for (var item in mission_ids_array) {
                if (mission_ids_array[item] == template_id){
                    mission_ids_array.splice(item,1);
                    break;
                }
            }
            mission_ids = mission_ids_array.join(",");
            $('#mission_ids').attr('value',mission_ids);
            $(this).parent().parent().remove();
        });

        $('.add_template').click(function () {
            var hospital_id = $("#hospital_id").val();
            var department_id = $("#department_id").val();
            if (hospital_id=='' || hospital_id==undefined){
                layer.msg('请选择所属医院');
            }else if(department_id=='' || department_id==undefined){
                layer.msg('请选择科室');
            }else {
                var mission_ids = $('#mission_ids').val();
                var followup_ids = $('#followup_group_id').val();
                var type = $(this).attr('data-type');
                if (type == 1) {
                    layer.open({
                        type: 2,
                        title: '新增表单',
                        shadeClose: false,
                        shade: 0.3,
                        area: ['60%', '60%'],
                        btn: ['确定', '关闭'],
                        content: '/followup/plan/add_template?type=1&ids=' + followup_ids +'&hospital_id=' +hospital_id+'&department_id=' +department_id,
                        yes: function (index, layero) {
                            var iframeWin = window[layero.find('iframe')[0]['name']];
                            var data = iframeWin.getData();
                            if (data['end_day'] == null || data['end_day'] == undefined || data['end_day'] == '') {
                                parent.layer.msg('请填写结束时间');
                                return;
                            }
                            if (data['end_day_type_text'] == null || data['end_day_type_text'] == undefined || data['end_day_type_text'] == '') {
                                parent.layer.msg('请填写结束时间');
                                return;
                            }
                            var myDate = new Date();
                            var myDate1 = new Date();
                            var ary2 = {};
                            ary2["天"] = 1;
                            ary2["周"] = 7;
                            ary2["月"] = 30;
                            myDate.setDate(myDate.getDate() + ary2[data['start_day_type1_text']] * parseInt(data['start_day']))
                            var start = myDate.getTime();
                            myDate1.setDate(myDate1.getDate() + ary2[data['end_day_type1_text']] * parseInt(data['end_day']))
                            var end = myDate1.getTime();
                            if (end < start) {
                                parent.layer.msg('结束时间需在开始时间之后');
                                return;
                            }
                            var trlen = $("#followup").find("tr").length + 1
                            var html = '<tr>\n' +
                                '<th>'+trlen+'</th>\n' +

                                '<th>'+ data['name'] + '<input name="followup_id[]" style="display: none" value="' + data['template_id'] + '">' + '</th>\n' +

                                '<th><span>'+ data['start_day_type_text'] + data['start_day']+ data['start_day_type1_text'] + '</span><input name="followup_start_day[]" style="display: none" value="' + data['start_day'] + '"><input name="followup_start_day_type[]" style="display: none" value="' + data['start_day_type'] + '"><input name="followup_start_day_type1[]" style="display: none" value="' + data['start_day_type1_text'] + '">'+ '</th>\n' +

                                '<th><span>'+ data['end_day_type_text'] + data['end_day']+ data['end_day_type1_text'] + '</span><input name="followup_end_day[]" style="display: none" value="' + data['end_day'] + '"><input name="followup_end_day_type[]" style="display: none" value="' + data['end_day_type'] + '"><input name="followup_end_day_type1[]" style="display: none" value="' + data['end_day_type1_text'] + '">' + '</th>' +

                                // '<th>'+ data['sfpercent'] + '<input name="sfpercent[]" style="display: none" value="' + data['sfpercent'] + '">' + '</th>\n' +

                                '<th>\n' +
                                '<a class="btn edit_template" data-type="1" data-template-id="'+ data['template_id'] +'"><i class="fa fa-edit"></i> 编 辑</a>\n'+
                                '<a class="btn btn-danger del_followup" data-template-id="'+ data['template_id'] +'"><i class="fa fa-trash-o"></i> 删 除</a>\n' +
                                '</th>\n' +
                                '</tr>';
                            $("#followup").append(html);
                            var followup_ids = $('#followup_ids').val();
                            var followup_ids_array = followup_ids.split(",");
                            followup_ids_array.push(data['template_id']);
                            $('#followup_ids').attr('value', followup_ids_array.join(","));
                            layer.closeAll();
                        }
                    });
                } else if (type == 2) {
                    layer.open({
                        type: 2,
                        title: '新增表单',
                        shadeClose: false,
                        shade: 0.3,
                        area: ['60%', '60%'],
                        btn: ['确定', '关闭'],
                        content: '/followup/plan/add_template?type=2&ids=' + mission_ids +'&hospital_id=' +hospital_id,
                        yes: function (index, layero) {
                            var iframeWin = window[layero.find('iframe')[0]['name']];
                            var data = iframeWin.getData();
                            var html = '<tr>\n' +
                                '<th>' + data['name'] + '<input name="mission_id[]" style="display: none" value="' + data['template_id'] + '">' + '</th>\n' +
                                '<th><span>'+ data['start_day_type_text'] + data['start_day'] + '天</span><input name="mission_start_day[]" style="display: none" value="' + data['start_day'] + '"><input name="mission_start_day_type[]" style="display: none" value="' + data['start_day_type'] + '">' + '</th>\n' +
                                '<th>\n' +
                                '<a class="btn edit_template" data-type="2" data-template-id="'+ data['template_id'] +'"><i class="fa fa-edit"></i> 编 辑</a>\n'+
                                '<a class="btn btn-danger del_mission" data-template-id="'+ data['template_id'] +'"><i class="fa fa-trash-o"></i> 删 除</a>\n' +
                                '</th>\n' +
                                '</tr>';
                            $("#mission").append(html);
                            var mission_ids = $('#mission_ids').val();
                            var mission_ids_array = mission_ids.split(",");
                            mission_ids_array.push(data['template_id']);
                            $('#mission_ids').attr('value', mission_ids_array.join(","));
                            layer.closeAll();
                        }
                    });
                }
            };
        });

        $(".box").on("click",".edit_template",function(){
            var type = $(this).attr('data-type');
            var template_id = $(this).attr('data-template-id');
            var hospital_id = $("#hospital_id").val();

            var item = $(this).parent().parent();


            if (type == 1){
                var start_day = $(this).parent().parent().find("input[name='followup_start_day[]']").val();
                var start_day_type = $(this).parent().parent().find("input[name='followup_start_day_type[]']").val();
                var end_day = $(this).parent().parent().find("input[name='followup_end_day[]']").val();
                var end_day_type = $(this).parent().parent().find("input[name='followup_end_day_type[]']").val();
                var start_day_type1 = $(this).parent().parent().find("input[name='followup_start_day_type1[]']").val();
                var end_day_type1 = $(this).parent().parent().find("input[name='followup_end_day_type1[]']").val();
                // var sfpercent = $(this).parent().parent().find("input[name='sfpercent[]']").val();
            }else if (type == 2){
                var start_day = $(this).parent().parent().find("input[name='mission_start_day[]']").val();
                var start_day_type = $(this).parent().parent().find("input[name='mission_start_day_type[]']").val();
                var end_day = '';
                var end_day_type = '';
            }

            layer.open({
                type: 2,
                title: '新增表单',
                shadeClose: false,
                shade: 0.3,
                area: ['60%', '60%'],
                btn: ['确定', '关闭'],
                content: '/followup/plan/edit_template?type='+type+'&template_id='+template_id+ '&hospital_id='+hospital_id
                +'&start_day='+start_day+'&start_day_type='+start_day_type+'&end_day='+end_day+'&end_day_type='+end_day_type+'&start_day_type1='+start_day_type1+'&end_day_type1='+end_day_type1,
                yes: function (index, layero) {
                    var iframeWin = window[layero.find('iframe')[0]['name']];
                    var data = iframeWin.getData();
                    if (type == 1) {
                        if (data['end_day'] == null || data['end_day'] == undefined || data['end_day'] == '') {
                            parent.layer.msg('请填写结束时间');
                            return;
                        }
                        if (data['end_day_type_text'] == null || data['end_day_type_text'] == undefined || data['end_day_type_text'] == '') {
                            parent.layer.msg('请填写结束时间');
                            return;
                        }
                        var myDate = new Date();
                        var myDate1 = new Date();
                        var ary2 = {};
                        ary2["天"] = 1;
                        ary2["周"] = 7;
                        ary2["月"] = 30;
                        myDate.setDate(myDate.getDate() + ary2[data['start_day_type1_text']] * parseInt(data['start_day']))
                        var start = myDate.getTime();
                        myDate1.setDate(myDate1.getDate() + ary2[data['end_day_type1_text']] * parseInt(data['end_day']))
                        var end = myDate1.getTime();
                        if (end < start) {
                            parent.layer.msg('结束时间需在开始时间之后');
                            return;
                        }
                        item.find("input[name='followup_start_day[]']").attr('value',data['start_day']);
                        item.find("input[name='followup_start_day_type[]']").attr('value',data['start_day_type']);
                        item.find("input[name='followup_start_day_type1[]']").attr('value',data['start_day_type1_text']);
                        item.find("input[name='followup_start_day[]']").parent().find('span').html(data['start_day_type_text']+data['start_day']+data['start_day_type1_text']);

                        item.find("input[name='followup_end_day[]']").attr('value',data['end_day']);
                        item.find("input[name='followup_end_day_type[]']").attr('value',data['end_day_type']);
                        item.find("input[name='followup_end_day[]']").parent().find('span').html(data['end_day_type_text']+data['end_day']+data['end_day_type1_text']);
                        item.find("input[name='followup_end_day_type1[]']").attr('value',data['end_day_type1_text']);

                        // item.find("input[name='sfpercent']").parent().html(data['sfpercent']);

                    }else if (type == 2){
                        item.find("input[name='mission_start_day[]']").attr('value',data['start_day']);
                        item.find("input[name='mission_start_day_type[]']").attr('value',data['start_day_type']);
                        item.find("input[name='mission_start_day[]']").parent().find('span').html(data['start_day_type_text']+data['start_day']+'天');
                    }
                    layer.closeAll();
                }
            });



        });
    </script>
@endsection

