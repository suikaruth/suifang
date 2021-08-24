@extends('backend.layouts.adminNoHead')
@section('css')
    <link rel="stylesheet" href="{{ URL::asset('/followup/css/schedule.css') }}">
    <style>
        .box {
            padding: 10px;
            box-sizing: border-box;
        }

        .input-group {
            margin: 5px 0;
        }

        .form-group {
            margin: 0;
            float: left;
            width: 100%;
        }

        label {
            font-weight: normal;
        }

        .input-group .form-control {
            border-top-left-radius: 5px;
            border-bottom-left-radius: 5px;
        }

        .input-group {
            width: 100%;
            text-align: left;
        }

        .form-title {
            position: relative;
            display: block;
            border-left: 3px solid #8977f6;
            font-size: 18px;
            color: #303133;
            margin: 20px 0;
            padding-left: 10px;
            float: left;
            width: 100%;
        }
        .input-group-n{
            width:25%!important;
        }
        .ret-box{
            margin-left:10px;
            margin-top:15px;
        }
    
        .ret-box span{
            margin-right:20px;
            margin-bottom:5px;
        }
    </style>
@endsection
@section('content')
    <div class="box">
        <div class="title">
            <span>{{$patient_plan->patient->name}}基本信息</span>  <span class="btn btn-sm" id="print">打印</span>
        </div>
        <table class="table table-bordered">
            <tr>
                <td>所属医院</td>
                <td>{{$patient_plan->patient->hospital->hospital_name}}</td>
                <td>所属科室</td>
                <td>{{$patient_plan->patient->department->name}}</td>
                <td>联系电话</td>
                <td>{{$patient_plan->patient->phone}}</td>
            </tr>
            <tr>
                <td>年龄</td>
                <td>{{$patient_plan->patient->age}}</td>
                <td>性别</td>
                <td>{{\App\Http\Models\Patient::$sexMap[$patient_plan->patient->sex]}}</td>
                <td>文化程度</td>
                <td>{{$patient_plan->patient->xueli}}</td>
            </tr>
            <tr>
                <td>身份证号</td>
                <td>{{$patient_plan->patient->id_card}}</td>
                <td>家庭住址</td>
                <td colspan="3">{{$patient_plan->patient->dizhi}}</td>
            </tr>
            <tr>
                <td>所属随访组</td>
                <td colspan="5">{{$patient_plan->patient->followupgroup?implode(',',array_pluck($patient_plan->patient->followupgroup,'name')):''}}</td>
            </tr>
            <tr>
                <td>患者分组</td>
                <td colspan="5">{{$patient_plan->patient->patientgroup?implode(',',array_pluck($patient_plan->patient->patientgroup,'name')):''}}</td>
            </tr>
            <tr>
                <td>出院时间</td>
                <td>{{$patient_plan->patient->diagnosis->chuyuan_time}}</td>
                <td>手术时间</td>
                <td>{{$patient_plan->patient->shoushu->star_time}}</td>
                <td>手术名称</td>
                <td >{{$patient_plan->patient->shoushu->shoushumingcheng}}</td>
            </tr>
            <tr>
                <td>放疗时间</td>
                <td>{{$patient_plan->patient->diagnosis->fangliao_time}}</td>
                <td>化疗时间</td>
                <td colspan="3">{{$patient_plan->patient->diagnosis->hualiao_time}}</td>
            </tr>
        </table>
        <div class="title">
            <span>随访基本信息</span>
        </div>
        <table class="table table-bordered">
            <tr>
                <td>随访名称</td>
                <td>{{$followup->name}}</td>
                <td>计划开始时间</td>
                <td>{{$patient_plan->start_time}}</td>
                <td>计划结束时间</td>
                <td>{{$patient_plan->end_time}}</td>
            </tr>
        </table>
        <div class="title">
            <span>问卷</span>
        </div>
        <div class="box-body">
            <div class="form-group clearfix">
                @foreach($questions as $key => $val)
                    @if($val['type'] == 1)
                        <div class="form-group">
                            <label class="input-group">{{$key + 1}} : {{$val['question']}}：</label>
                            @foreach(explode(',',$val['value']) as $va)
                                <div class="input-group input-group-n">
                                    <input type="radio" disabled name="{{$val['id']}}"
                                           @if($va == $val['answers']) checked @endif><span>{{$va}}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    @if($val['type'] == 2)
                        <div class="form-group">
                            <label class="input-group">{{$key + 1}} :  {{$val['question']}}：</label>
                            @foreach(explode(',',$val['value']) as $va)
                                <div class="input-group input-group-n">
                                    <input type="checkbox" disabled name="{{$val['id']}}"
                                           @if(in_array($va,explode(',',$val['answers']))) checked @endif><span>{{$va}}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    @if($val['type'] == 3)
                        <div class="form-group">
                            <label class="input-group">{{$key + 1}} :  {{$val['question']}}：</label>
                            <div class="input-group">
                                <input type="text" disabled class="form-control textarea" value="{{$val['answers']}}">
                            </div>
                        </div>
                    @endif
                    @if($val['type'] == 4)
                        <div class="form-group">
                            <label class="input-group">{{$key + 1}} :  {{$val['question']}}：</label>
                            <div class="input-group">
                                <textarea type="text" disabled class="form-control textarea">{{$val['answers']}}</textarea>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

    <div style="display: none;">
        <div id="page1" class="breakable">
            <div class="title">
                <span>{{$patient_plan->patient->name}}基本信息</span>
            </div>
            <table class="table table-bordered">
                <tr>
                    <td>所属医院</td>
                    <td>{{$patient_plan->patient->hospital->hospital_name}}</td>
                    <td>所属科室</td>
                    <td>{{$patient_plan->patient->department->name}}</td>
                    <td>联系电话</td>
                    <td>{{$patient_plan->patient->phone}}</td>
                </tr>
                <tr>
                    <td>年龄</td>
                    <td>{{$patient_plan->patient->age}}</td>
                    <td>性别</td>
                    <td>{{\App\Http\Models\Patient::$sexMap[$patient_plan->patient->sex]}}</td>
                    <td>文化程度</td>
                    <td>{{$patient_plan->patient->xueli}}</td>
                </tr>
                <tr>
                    <td>身份证号</td>
                    <td>{{$patient_plan->patient->id_card}}</td>
                    <td>家庭住址</td>
                    <td colspan="3">{{$patient_plan->patient->dizhi}}</td>
                </tr>
                <tr>
                    <td>所属随访组</td>
                    <td colspan="5">{{$patient_plan->patient->followupgroup?implode(',',array_pluck($patient_plan->patient->followupgroup,'name')):''}}</td>
                </tr>
                <tr>
                    <td>患者分组</td>
                    <td colspan="5">{{$patient_plan->patient->patientgroup?implode(',',array_pluck($patient_plan->patient->patientgroup,'name')):''}}</td>
                </tr>
                <tr>
                    <td>出院时间</td>
                    <td>{{$patient_plan->patient->diagnosis->chuyuan_time}}</td>
                    <td>手术时间</td>
                    <td>{{$patient_plan->patient->shoushu->star_time}}</td>
                    <td>手术名称</td>
                    <td >{{$patient_plan->patient->shoushu->shoushumingcheng}}</td>
                </tr>
                <tr>
                    <td>放疗时间</td>
                    <td>{{$patient_plan->patient->diagnosis->fangliao_time}}</td>
                    <td>化疗时间</td>
                    <td colspan="3">{{$patient_plan->patient->diagnosis->hualiao_time}}</td>
                </tr>
            </table>
            <div class="title">
                <span>随访基本信息</span>
            </div>
            <table class="table table-bordered">
                <tr>
                    <td>随访名称</td>
                    <td>{{$followup->name}}</td>
                    <td>计划开始时间</td>
                    <td>{{$patient_plan->start_time}}</td>
                    <td>计划结束时间</td>
                    <td>{{$patient_plan->end_time}}</td>
                </tr>
            </table>
            <div class="title">
                <span>问卷</span>
            </div>
            <div class="box-body">
                <div class="form-group clearfix">
                    @foreach($questions as $key => $val)
                        @if($val['type'] == 1)
                            <div class="form-group">
                                <label class="input-group">{{$key + 1}} : {{$val['question']}}：</label>
                                @foreach(explode(',',$val['value']) as $va)
                                    <div class="input-group input-group-n">
                                        <input type="radio" disabled name="{{$val['id']}}"
                                               @if($va == $val['answers']) checked @endif><span>{{$va}}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                        @if($val['type'] == 2)
                            <div class="form-group">
                                <label class="input-group">{{$key + 1}} :  {{$val['question']}}：</label>
                                @foreach(explode(',',$val['value']) as $va)
                                    <div class="input-group input-group-n">
                                        <input type="checkbox" disabled name="{{$val['id']}}"
                                               @if(in_array($va,explode(',',$val['answers']))) checked @endif><span>{{$va}}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                        @if($val['type'] == 3)
                            <div class="form-group">
                                <label class="input-group">{{$key + 1}} :  {{$val['question']}}：</label>
                                <div class="input-group">
                                    <input type="text" disabled class="form-control textarea" value="{{$val['answers']}}">
                                </div>
                            </div>
                        @endif
                        @if($val['type'] == 4)
                            <div class="form-group">
                                <label class="input-group">{{$key + 1}} :  {{$val['question']}}：</label>
                                <div class="input-group">
                                    <textarea type="text" disabled class="form-control textarea">{{$val['answers']}}</textarea>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
            
            <div class="ret-box form-group">
                <span>随访时间： {{$patient_plan->finish_time}}</span>   <span>随访护士： {{$patient_plan->admin->realname}}</span>  
                <br/>
                <span>随访结果： {{$patient_plan->result}}</span> 
            </div>
        </div>
            
    </div>
    <script>
        $(function () {
        
            $("#print").click(function(){

                let how = "打印预览" ;

                /*var myDoc = {
                    //scale :1,
                    portrait : false, // 纵向  
                    marginLeft : 5, //设置左边距，单位为mm  
                    documents: document ,
                    // noMargins: true,
                    copyrights: '杰创软件拥有版权  www.jatools.com' // 版权声明必须
                };*/
                
                var myDoc = {  
                    settings : {  
                        paperName : "A4", // 纸张名称  
                        portrait : false, // 纵向  
                        marginLeft : 5, //设置左边距，单位为mm  
                        marginTop : 5,  
                        marginRight : 5,  
                        marginBottom : 5
                    },  
                    documents : document,  
                    copyrights : '杰创软件拥有版权  www.jatools.com'  
                };

                var jcp = getJCP();
                // 调用打印方法
                if (how == '打印预览')
                    jcp.printPreview(myDoc, false);
                else if (how == '弹出打印机选择对话框打印') {
                    jcp.print(myDoc, true);
                } else
                    jcp.print(myDoc, false); // 不弹出对话框打印

            });
            
        });
    </script>
@endsection