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
                            <select name="hospital_id" id="hospital_id" class="form-control"  disabled="disabled"  data-rule="required">
                                <option value="">请选择医院</option>
                                @foreach($hospitals as $hospital)
                                    <option value="{{$hospital['id']}}" @if($info['hospital_id'] == $hospital['id']) selected @endif>{{$hospital['hospital_name']}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    @else
                        <input type="hidden" name="hospital_id" id="hospital_id" value="{{$hospital_id}}"/>
                    @endif
                    <div class="col-md-10">
                        <label>科室</label>
                        <div class="form-group">
                            <select name="department_id" id="department_id" class="form-control" disabled="disabled"   data-rule="required">
                                <option value="">请选择科室</option>
                                @foreach($deps as $dep)
                                    <option value="{{$dep['depart_id']}}" @if($info['department_id'] == $dep['depart_id']) selected @endif>{{$dep['name']}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>--}}
                    <div class="col-md-10">
                        <div class="form-group">
                            <label>题型分类：</label>
                            <select name="type" id="type" class="form-control"  disabled="disabled"  data-rule="required">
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
                            <select name="disease_id[]" id="disease_id" multiple disabled="disabled"  class="form-control">
                                @if($hospital_id || $info['hospital_id'])
                                    @foreach($disease_list as $key => $val)
                                        <option value="{{$key}}">{{$val['dict_name']}}</option>
                                    @endforeach
                                @endif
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
                            <input class="form-control @if($info['type'] == 4) hidden @endif" name="question" placeholder="请输入题目" value="{{ $info['question'] }}"  disabled="disabled"  type="text">

                            <textarea name="question1" class="form-control @if($info['type'] != 4) hidden @endif" disabled="disabled"  rows="3">{{ $info['question'] }}</textarea>
                        </div>
                    </div>
                    
                    <div class="col-md-10">
                        <div class="form-group">
                            <label>是否必填：</label>
                            
                            @if($info['is_bitian'] == 1)
                                <input type="radio" name="is_bitian" value="1" disabled="disabled" checked="checked"> 是
                                &nbsp;&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="is_bitian" value="0" disabled="disabled"> 否
                            @else
                                <input type="radio" name="is_bitian" value="1" disabled="disabled"> 是
                                &nbsp;&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="is_bitian" value="0" checked="checked" disabled="disabled"> 否
                            @endif                                
                        </div>
                    </div>

                    <div class="col-md-10 value" @if(in_array($info['type'],[3,4])) hidden @endif>
                        <div class="form-group">
                            <label>选项：</label>
                        </div>
                        @if(count($info['value']) > 0)
                            @foreach($info['value'] as $key => $val)
                                <div class="value-item">
                                    <div class="col-md-11" style="padding-left: 0px;">

                                        <input class="form-control xuanxiang" name="value[]" placeholder="请输入选项" value="{{$val}}" type="text" disabled="disabled">
                                        
                                        <div class="xuanjiao-box">
                                            <div class="form-group">
                                                <label>是否进行宣教:</label>
                                                @if($info['xuanjiao'][$key]['is_xuanjiao'] == 1)
                                                    <input type="radio" value="1" name='is_xuanjiao_{{$key}}' class="is_xuanjiao" checked="checked" disabled="disabled"> 是 
                                                    &nbsp;&nbsp;&nbsp;&nbsp;
                                                    <input type="radio" value="0" name='is_xuanjiao_{{$key}}' class="is_xuanjiao" disabled="disabled"> 否  
                                                @else
                                                    <input type="radio" value="1" name='is_xuanjiao_{{$key}}' class="is_xuanjiao" disabled="disabled"> 是 
                                                    &nbsp;&nbsp;&nbsp;&nbsp;
                                                    <input type="radio" value="0" name='is_xuanjiao_{{$key}}' class="is_xuanjiao"  checked="checked" disabled="disabled"> 否  
                                                @endif
                                            </div>
                                            
                                            @if($info['xuanjiao'][$key]['is_xuanjiao'] == 1)
                                                <div class="form-group xuanjiao-con">
                                                    <label>宣教内容:</label>
                                                    <textarea  rows="3" class="xuanjiao_con" disabled="disabled"> {{$info['xuanjiao'][$key]['content']}} </textarea>
                                                </div>
                                            @else
                                                <div class="form-group xuanjiao-con" style="display:none;">
                                                    <label>宣教内容:</label>
                                                    <textarea  rows="3" class="xuanjiao_con" disabled="disabled"> {{$info['xuanjiao'][$key]['content']}} </textarea>
                                                </div>
                                            @endif
                                                
                                        </div>

                                    </div>
                                    <div class="col-md-1">
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
            <div class="box-footer">
                <a class="btn" onclick="javascript:history.back(-1);return false;"> 返 回</a>
            </div>
        </div>
    </form>
@endsection