@extends('backend.layouts.adminNoHead')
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
                    <div class="col-md-10">
                        <div class="form-group">
                            <label>题型分类：</label>
                            <select name="type" id="type" class="form-control"  disabled="disabled"  data-rule="required">
                                <option disabled value="" selected>请选择题型</option>
                                @foreach(\App\Http\Models\Question::$typeMap as $key => $type)
                                    <option value="{{$key}}" @if($info['type'] == $key) selected @endif>{{$type}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-10">
                        <div class="form-group">
                            <label>诊断：</label>
                            <select name="disease_id[]" id="disease_id" multiple disabled="disabled"  class="form-control">
                                @foreach($disease_list as $key => $val)
                                    <option value="{{$key}}">{{$val}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <script type="text/javascript">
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
{{--                <button type="button" class="btn ladda-button btn-cancel">--}}
{{--                    <span class="ladda-label">返回</span>--}}
{{--                </button>--}}
            </div>

        </div>
    </form>
@endsection