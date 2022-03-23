@extends('backend.layouts.adminNoHead')
@section('css')
    <style>
        .nav{
            box-sizing: border-box;
            margin: 10px;
        }

        .nav-pills>li>a{
            width: 85px!important;
            color: #8977f6!important;
            background: #f1f1f1!important;
            border-radius: 5px!important;
            padding:5px!important;
            font-weight:normal;!important;
            font-size: 12px!important;
            text-align: center;
        }

        .nav-pills>li.active>a{
            color: #fff!important;
            background: #8977f6!important;
            font-weight:normal;!important;
            border-top-color: #8977f6!important;
        }

        .tab-content-lb{
            padding: 10px;
            box-sizing: border-box;
        }
        .other-bordered th,.other-bordered td{
            text-align: center;
        }
        .td-content{
            max-height: 70px;
            overflow-y: auto;
            text-align: left;
        }
        .td-content::-webkit-scrollbar,.left-box::-webkit-scrollbar,.zuo-box::-webkit-scrollbar {
            /*滚动条整体样式*/
            width : 2px;  /*高宽分别对应横竖滚动条的尺寸*/
            height: 1px;
        }
        .td-content::-webkit-scrollbar-thumb,.left-box::-webkit-scrollbar-thumb,.zuo-box::-webkit-scrollbar-thumb {
            /*滚动条里面小方块*/
            border-radius: 10px;
            box-shadow   : inset 0 0 5px rgba(0, 0, 0, 0.2);
            background   : #ccc;
        }
        .td-content::-webkit-scrollbar-track,.left-box::-webkit-scrollbar-track,.zuo-box::-webkit-scrollbar-track {
            /*滚动条里面轨道*/
            box-shadow   : inset 0 0 5px rgba(0, 0, 0, 0.2);
            border-radius: 10px;
            background   : #ededed;
        }
        .zuo-content{
            cursor: pointer;
        }
        tbody>tr:hover
        { 
            background-color:#00c0ef47;
        }
        .zuo-box{
            float: left;
            width: 50%;
            overflow-y: auto;
            height: 455px;
        }
        .left-box{
            float: left;
            width: 45%;
            margin-left: 15px;
            overflow-y: auto;
            height: 455px;
        }
        table{
            font-size: 13px;
        }
        th{
            display: table-cell;
            vertical-align: middle !important;
            padding: 5px !important;
        }
    
    </style>
@endsection
@section('content')

    <div class="box">
        <ul class="nav nav-pills">
            <li role="presentation" class="cuttab active">
                <a data-toggle="tab" href="#bingan">病案记录</a>
            </li>
            <li role="presentation" class="cuttab" data-type="bingcheng">
                <a data-toggle="tab" href="#list">病程记录</a>
            </li>
            <li role="presentation" class="cuttab" data-type="shoushu">
                <a data-toggle="tab" href="#list">手术信息</a>
            </li>
            <li role="presentation" class="cuttab" data-type="jiancha">
                <a data-toggle="tab" href="#list">检查</a>
            </li>
            <li role="presentation" class="cuttab" data-type="jianyan">
                <a data-toggle="tab" href="#list">检验</a>
            </li>
            <li role="presentation" class="cuttab" data-type="fangliao">
                <a data-toggle="tab" href="#list">放疗</a>
            </li>
            <li role="presentation" class="cuttab" data-type="hualiao">
                <a data-toggle="tab" href="#list">化疗</a>
            </li>
            @foreach($tabs as $k=>$tab)
                <li role="presentation" class="li-iframe" data-type="{{$k}}">
                    <a data-toggle="tab" href="#list">{{$tab['tit']}}</a>
                </li>
            @endforeach
        </ul>
        <div class="tab-content tab-content-lb">
            <div class="tab-pane fade in active" id="bingan">
                <table class="table table-bordered">
                    <tr>
                        <td>就诊日期</td>
                        <td>{{$patient['diagnosis']['diagnosis_time']>0? date("Y-m-d",$patient['diagnosis']['diagnosis_time']) :''}}</td>
                        <td>手术日期</td>
                        <td>{{$patient['diagnosis']['shoushu_time']>0? date("Y-m-d",$patient['diagnosis']['shoushu_time']) :''}}</td>
                        <td>出院日期</td>
                        <td>{{$patient['diagnosis']['chuyuan_time']>0? date("Y-m-d",$patient['diagnosis']['chuyuan_time']) :''}}</td>
                        <td>病案号</td>
                        <td>{{$patient['bingan_hao']}}</td>
                    </tr>
                    <tr>
                        <td>就诊医院</td>
                        <td>{{$patient['hospital']['hospital_name']}}</td>
                        <td>就诊科室</td>
                        <td>{{$patient['diagnosis']['department']['name']}}</td>
                        <td>主治医师</td>
                        <td>{{$patient['diagnosis']['doctor']}}</td>
                        <td>治疗项目</td>
                        <td>{{$patient['diagnosis']['item']}}</td>
                    </tr>
                    <tr>
                        <td>入院时PG-SGA</td>
                        <td colspan="7">{{$patient['diagnosis']['ryq_pg_sga']}}</td>
                    </tr>
                    <tr>
                        <td>综合诊断</td>
                        <td colspan="7">{{$patient['diagnosis']['comprehensive_diagnosis']}}</td>
                    </tr>
                    <tr>
                        <td>基本详情</td>
                        <td colspan="7">{{$patient['diagnosis']['basic_condition']}}</td>
                    </tr>
                </table>
            </div>
            <div class="tab-pane fade" id="list">

            </div>
        </div>
    </div>
@endsection
@section('js')
    <script type="text/javascript">
        $(function(){

            //内容自适应
            window.onload = function () {
                setISubframeHeight(document.getElementById('ydhl-frame'));
            };


            $(document).on('click','.zuo-content',function()
            {
                var id  = $(this).attr('data-id');
                $('.zuo-content').removeAttr('style');
                $(this).attr('style','background: #00c0ef;');
                
                $('.left-content').hide();
                $('#left-content'+id).show();

            });

            $(document).on('click','.li-iframe',function()
            {
                var index = layer.load(1, {
                    shade: [0.1,'#fff'] //0.1透明度的白色背景
                });
                $('#list').html('');
                var type  = $(this).attr('data-type');
                var patientid = "{{$patient['patientid']}}";
                $.post('/followup/medical/detail_iframe/'+patientid,{patientid:patientid,type:type},function (data) {
                    $('#list').html(data);
                    setISubframeHeight(document.getElementById('ydhl-frame'));
                    layer.close(index);
                },'html');

            });

            $('.cuttab').click(function()
            {
                var index = layer.load(1, {
                  shade: [0.1,'#fff'] //0.1透明度的白色背景
                });
                $('#list').html('');
                var type  = $(this).attr('data-type');
                var patientid = "{{$patient['patientid']}}";
                $.post('/followup/medical/detail_other',{patientid:patientid,type:type},function (data) {
                    $('#list').html(data);
                    layer.close(index);
                },'html');

            });

        });

        function setISubframeHeight(iframe) {
            if (iframe) {
                iframe.height = parent.window.innerHeight - $(".nav-pills").height() - 120;
            }
        }

    </script>
@endsection