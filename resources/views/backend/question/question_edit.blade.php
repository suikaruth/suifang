@extends('backend.layouts.admin')
@section('css')
    <style>
        .col-md-11,.col-md-1 {
            padding-left: 0px;
            margin-top: 10px;
        }

        .xuanjiao-box{
            margin-top:20px;
            margin-left:20px;   
        }

        .xuanjiao-box .form-group{
            display: flex;
        }
        .xuanjiao-box .form-group label{
            width:110px;
        }
        
        .xuanjiao-box .form-group textarea{
            width:100%;
        }
    </style>
@endsection
@section('js')
@endsection
@section('content')
    <form action="{{ URL('/followup/question/edit') }}" method="post" class="form_single">
        <div class="box">
            <div class="box-body">
                <div class="row">
                    {{--@if($admin_id == 1)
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
                        <script>
                            $("#hospital_id").select2();
                        </script>
                    @else
                        <input type="hidden" name="hospital_id" id="hospital_id" value="{{$hospital_id}}"/>
                    @endif
                    <div class="col-md-10">
                        <label>科室</label>
                        <div class="form-group">
                            <select name="department_id" id="department_id" class="form-control" data-rule="required">
                                <option value="">请选择科室</option>
                                @foreach($deps as $dep)
                                    <option value="{{$dep['depart_id']}}" @if($info['department_id'] == $dep['depart_id'] || $department_id == $dep['depart_id']) selected @endif>{{$dep['name']}}</option>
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
                                    <option value="{{$key}}" @if($info['type'] == $key) selected @endif>{{$type}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-10">
                        <div class="form-group">
                            <label>诊断：</label>
                            <select name="disease_id[]" id="disease_id" multiple class="form-control">
                                {{--@if($hospital_id || $info['hospital_id'])--}}
                                    @foreach($disease_list as $key => $val)
                                        <option value="{{$key}}">{{$val['dict_name']}}</option>
                                    @endforeach
                                {{--@endif--}}
                            </select>
                        </div>
                    </div>
                    <script type="text/javascript">
                        $("#department_id").select2();
                        $("#disease_id").select2();
                        var disease_id ='{{$info['disease_id']}}';
                        $("#disease_id").val(disease_id.split(',')).trigger('change');
                    </script>
                    <div class="col-md-10">
                        <div class="form-group">
                            <label>题目：</label>
                            <input class="form-control @if($info['type'] == 4) hidden @endif" name="question" placeholder="请输入题目" value="{{ $info['question'] }}" type="text">

                            <textarea name="question1" class="form-control @if($info['type'] != 4) hidden @endif" rows="3">{{ $info['question'] }}</textarea>
                        </div>
                    </div>
                    
                    <div class="col-md-10">
                        <div class="form-group">
                            <label>是否必填：</label>
                            
                            @if($info['is_bitian'] == 1)
                                <input type="radio" name="is_bitian" value="1" checked="checked"> 是
                                &nbsp;&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="is_bitian" value="0"> 否
                            @else
                                <input type="radio" name="is_bitian" value="1"> 是
                                &nbsp;&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="is_bitian" value="0" checked="checked"> 否
                            @endif                                
                        </div>
                    </div>

                    <div class="col-md-10 value" @if(in_array($info['type'],[3,4])) hidden @endif>
                        <div class="form-group">
                            <label>选项：</label>
                            <a class="btn btn-sm add" style="float:right;"><i class="fa fa-plus"></i> 新 增</a>
                        </div>
                        @if(count($info['value']) > 0)
                            @foreach($info['value'] as $key => $val)
                                <div class="value-item">
                                    <div class="col-md-11" style="padding-left: 0px;">

                                        <input class="form-control xuanxiang" name="value[]" placeholder="请输入选项" value="{{$val}}" type="text">
                                        
                                        <div class="xuanjiao-box">
                                            <div class="form-group">
                                                <label>是否进行宣教:</label>
                                                @if($info['xuanjiao'][$key]['is_xuanjiao'] == 1)
                                                    <input type="radio" value="1" name='is_xuanjiao_{{$key}}' class="is_xuanjiao" checked="checked"> 是 
                                                    &nbsp;&nbsp;&nbsp;&nbsp;
                                                    <input type="radio" value="0" name='is_xuanjiao_{{$key}}' class="is_xuanjiao"> 否  
                                                @else
                                                    <input type="radio" value="1" name='is_xuanjiao_{{$key}}' class="is_xuanjiao"> 是 
                                                    &nbsp;&nbsp;&nbsp;&nbsp;
                                                    <input type="radio" value="0" name='is_xuanjiao_{{$key}}' class="is_xuanjiao"  checked="checked"> 否  
                                                @endif
                                            </div>
                                            
                                            @if($info['xuanjiao'][$key]['is_xuanjiao'] == 1)
                                                <div class="form-group xuanjiao-con">
                                                    <label>宣教内容:</label>
                                                    <textarea  rows="3" class="xuanjiao_con"> {{$info['xuanjiao'][$key]['content']}} </textarea>
                                                </div>
                                            @else
                                                <div class="form-group xuanjiao-con" style="display:none;">
                                                    <label>宣教内容:</label>
                                                    <textarea  rows="3" class="xuanjiao_con"> {{$info['xuanjiao'][$key]['content']}} </textarea>
                                                </div>
                                            @endif
                                                
                                        </div>

                                    </div>
                                    <div class="col-md-1">
                                        <a class="btn del"><i class="fa fa-trash-o"></i> 删 除</a>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
            <div class="box-footer">
                <input type="hidden" name="id" value="{{$info['id']}}"/>
                <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
                <button  type="submit" class="btn ladda-button ajax-post" data-style="slide-up" target-form="form_single" onclick="checkform();" id="submit-button">
                    <span class="ladda-label">确 定</span>
                </button>
                <input type="hidden" name="xuanjiao" value="[]" id="xuanjiao-value">
                <a class="btn" onclick="javascript:history.back(-1);return false;"> 返 回</a>
            </div>
        </div>
    </form>

    <script type="text/javascript">
        
        function checkform(){

            var xuanjiao_con = [] ;

            var check = true;

            $(".value-item").each(function(){

                var xuanxiang = $(this).find(".xuanxiang").val();

                if(xuanxiang){

                    var is_xuanjiao = $(this).find("input[type='radio']:checked").val();
                    var content = $(this).find(".xuanjiao_con").val();

                    if(is_xuanjiao == 0){
                        content = "" ;
                    }

                    if(is_xuanjiao == 1 && !content.trim()){

                        check = false;
                    }

                    var data = {
                        is_xuanjiao:is_xuanjiao,
                        content:content
                    }

                    xuanjiao_con.push(data);
                }
            });

            if(!check){

                parent.layer.msg("填写宣教内容");
                $("#submit-button").removeAttr("target-form");
                return false;
            }else{

                $("#submit-button").attr("target-form","form_single");
            }

            var xuanjiao_con = JSON.stringify( xuanjiao_con );
            $("#xuanjiao-value").val(xuanjiao_con);
        }

        /*$("#hospital_id").change(function() {
            var hospital_id = $("#hospital_id").val();
            if (hospital_id=='' || hospital_id == undefined){
                $("#disease_id").find("option").remove();
                $('#disease_id').attr('disabled','disabled')
            }else {
                $('#disease_id').removeAttr('disabled');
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
            }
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
                            keyword:params.term,
                            hospital_id: $("#hospital_id").val(),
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

            var key = $(".xuanjiao-box").length;

            var html = '<div class="value-item"><div class="col-md-11" style="padding-left: 0px;">\n' +
                '<input class="form-control xuanxiang" name="value[]" placeholder="请输入选项" value="" type="text">\n' +
                '<div class="xuanjiao-box"> ' +
                '    <div class="form-group"> ' +
                '        <label>是否进行宣教:</label> ' +
                '        <input type="radio" class="is_xuanjiao" name="is_xuanjiao_' + key + '" value="1"> 是  ' +
                '        &nbsp;&nbsp;&nbsp;&nbsp; ' +
                '        <input type="radio" class="is_xuanjiao" checked="checked"  name="is_xuanjiao_' + key + '" value="0"> 否  ' +
                '    </div>   ' +
                '    <div class="form-group xuanjiao-con" style="display:none;"> ' +
                '        <label>宣教内容:</label> ' +
                '        <textarea class="xuanjiao_con" rows="3">  </textarea> ' +
                '    </div> ' +
                '</div> ' +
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
                    $('.value-item').remove();
                }
            });

            $(".value").on("change" , ".value-item .is_xuanjiao" ,function(){

                var value = $(this).val();

                if(value == 1){

                    $(this).parent(".form-group").parent(".xuanjiao-box").find(".xuanjiao-con").css("display","block");
                }else{

                    $(this).parent(".form-group").parent(".xuanjiao-box").find(".xuanjiao-con").css("display","none");
                }
            });

        });

    </script>

@endsection