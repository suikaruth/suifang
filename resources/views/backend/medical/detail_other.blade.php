@if($type == 'bingcheng')
    <table class="table table-bordered other-bordered">
        <thead>
            <tr>
                <th style="width: 60px;">床号</th>
                <th style="width: 60px;">姓名</th>
                <th style="width: 60px;">性别</th>
                <th style="width: 60px;">年龄</th>
                <th style="width: 60px;">住院号</th>
                <th style="width: 70px;">记录时间</th>
                <th style="width: 70px;">记录类别</th>
                <th style="width: 90px;">记录类别(具)</th>
                <th style="width: 500px;">病程记录</th>
            </tr>
        </thead>
        <tbody>
        @foreach($list as $vo)
            <tr>
                <td>{{$patient['diagnosis']['bingchuang_hao']}}</td>
                <td>{{$patient['name']}}</td>
                <td>
                    @if($patient['sex'] == 1)
                        男
                    @elseif($patient['sex'] == 2)
                        女
                    @else
                        保密
                    @endif   
                </td>
                <td>{{$patient['age']}}</td>
                <td>{{$patient['diagnosis']['zhuyuan_num']}}</td>
                <td>{{$vo['record_time']}}</td>
                <td>{{$vo['bingcheng_sub_leibie']}}</td>
                <td>{{$vo['bingcheng_leibie']}}</td>
                <td style="padding: 1px;">
                    <div class="td-content">{{$vo['content']}}</div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endif

@if($type == 'shoushu')
    <table class="table table-bordered other-bordered">
        <thead>
            <tr>
                <th style="width: 60px;">床号</th>
                <th style="width: 60px;">姓名</th>
                <th style="width: 60px;">性别</th>
                <th style="width: 60px;">年龄</th>
                <th style="width: 60px;">住院号</th>
                <th style="width: 80px;">术前pg-sga</th>
                <th style="width: 150px;">手术名称</th>
                <th style="width: 70px;">麻醉方法</th>
                <th style="width: 90px;">手术开始时间</th>
                <th style="width: 80px;">手术结束时间</th>
                <th style="width: 80px;">手术医生</th>
            </tr>
        </thead>
        <tbody>
        @foreach($list as $vo)
            <tr>
                <td>{{$patient['diagnosis']['bingchuang_hao']}}</td>
                <td>{{$patient['name']}}</td>
                <td>
                    @if($patient['sex'] == 1)
                        男
                    @elseif($patient['sex'] == 2)
                        女
                    @else
                        保密
                    @endif   
                </td>
                <td>{{$patient['age']}}</td>
                <td>{{$patient['diagnosis']['zhuyuan_num']}}</td>
                <td>{{$vo['sq_pg_sga']}}</td>
                <td>{{$vo['shoushumingcheng']}}</td>
                <td>{{$vo['mazuifangfa']}}</td>
                <td>{{$vo['star_time']}}</td>
                <td>{{$vo['end_time']}}</td>
                <td>{{$vo['doctor_name']}}</td>
            </tr>
        @endforeach
        </tbody>
        
    </table>
@endif

@if($type == 'jiancha')
	<table class="table table-bordered other-bordered">
	    <thead>
	        <tr>
	            <th style="width: 50px;">床号</th>
	            <th style="width: 50px;">姓名</th>
	            <th style="width: 50px;">性别</th>
	            <th style="width: 50px;">年龄</th>
	            <th style="width: 50px;">住院号</th>
	            <th style="width: 70px;">检查设备</th>
	            <th style="width: 70px;">检查部位</th>
	            <th style="width: 70px;">检查方式</th>
	            <th style="width: 100px;">影像描述</th>
	            <th style="width: 100px;">影像建议</th>
	            <th style="width: 60px;">检查者</th>
	            <th style="width: 82px;">检查时间</th>
	            <th style="width: 60px;">报告者</th>
	            <th style="width: 82px;">报告时间</th>
	            <th style="width: 60px;">审核者</th>
	            <th style="width: 82px;">审核时间</th>
	        </tr>
	    </thead>
	    <tbody>
	    @foreach($list as $vo)
	        <tr>
	            <td>{{$patient['diagnosis']['bingchuang_hao']}}</td>
	            <td>{{$patient['name']}}</td>
	            <td>
	                @if($patient['sex'] == 1)
	                    男
	                @elseif($patient['sex'] == 2)
	                    女
	                @else
	                    保密
	                @endif   
	            </td>
	            <td>{{$patient['age']}}</td>
	            <td>{{$patient['diagnosis']['zhuyuan_num']}}</td>
	            <td>{{$vo['jiancha_shebei']}}</td>
	            <td>{{$vo['jiancha_buwei']}}</td>
	            <td>{{$vo['jiancha_fangshi']}}</td>
	            <td style="padding: 1px;">
	                <div class="td-content">{{$vo['yingxiang_miaoshu']}}</div>
	            </td>
	            <td>{{$vo['yingxiang_jianyi']}}</td>
	            <td>{{$vo['jiancha_zhe']}}</td>
	            <td>{{$vo['jiancha_time']}}</td>
	            <td>{{$vo['baogao_zhe']}}</td>
	            <td>{{$vo['baogao_time']}}</td>
	            <td>{{$vo['shenhe_zhe']}}</td>
	            <td>{{$vo['shenhe_time']}}</td>
	        </tr>
	    @endforeach
	    </tbody>
	</table>
@endif

@if($type == 'jianyan')
	<div class="zuo-box">
	    <table class="table table-bordered other-bordered">
	        <thead>
	            <tr>
	                <th style="width: 60px;">床号</th>
	                <th style="width: 60px;">姓名</th>
	                <th style="width: 60px;">性别</th>
	                <th style="width: 60px;">年龄</th>
	                <th style="width: 60px;">住院号</th>
	                <th style="width: 70px;">检查项目</th>
	                <th style="width: 70px;">检查时间</th>
	            </tr>
	        </thead>
	        <tbody>
	        @foreach($list as $key => $vo)
	            <tr class="zuo-content" data-id="{{$vo['id']}}" @if($key == 0)style="background: #00c0ef;"@endif>
	                <td>{{$patient['diagnosis']['bingchuang_hao']}}</td>
	                <td>{{$patient['name']}}</td>
	                <td>
	                    @if($patient['sex'] == 1)
	                        男
	                    @elseif($patient['sex'] == 2)
	                        女
	                    @else
	                        保密
	                    @endif   
	                </td>
	                <td>{{$patient['age']}}</td>
	                <td>{{$patient['diagnosis']['zhuyuan_num']}}</td>
	                <td>{{$vo['jiancha_mingcheng']}}</td>
	                <td>{{$vo['jiancha_time']}}</td>
	            </tr>
	        @endforeach
	        </tbody>
	    </table>
	</div>
	<div class="left-box">
	@if($list)
	    @foreach($list as $key => $val)
	        <table id="left-content{{$val['id']}}" class="table table-bordered other-bordered left-content" @if($key > 0)style="display:none;"@endif>
	            <thead>
	                <tr>
	                    <th style="width: 60px;">项目名称</th>
	                    <th style="width: 60px;">结果</th>
	                    <th style="width: 60px;">异常标志</th>
	                    <th style="width: 60px;">参考范围</th>
	                </tr>
	            </thead>
	            <tbody>
	            @foreach($val['result_info'] as $va)
	                <tr>
	                    <td>{{$va['zhongwen_mingcheng']}}</td>
	                    <td>{{$va['jiancha_result']}}</td>
	                    <td>{{$va['yichang_tag']}}</td>
	                    <td>{{$va['cankaozhi_zonghe']}}</td>
	                </tr>
	            @endforeach
	            </tbody>
	        </table>
	    @endforeach
	@else
	    <table class="table table-bordered other-bordered left-content">
	        <thead>
	            <tr>
	                <th style="width: 60px;">项目名称</th>
	                <th style="width: 60px;">结果</th>
	                <th style="width: 60px;">异常标志</th>
	                <th style="width: 60px;">参考范围</th>
	            </tr>
	        </thead>
	    </table>
	@endif 
	</div>
	<div style="clear: both;"></div>   
@endif

@if($type == 'fangliao')
    <table class="table table-bordered other-bordered">
        <thead>
            <tr>
                <th style="width: 50px;">床号</th>
                <th style="width: 50px;">姓名</th>
                <th style="width: 50px;">性别</th>
                <th style="width: 50px;">年龄</th>
                <th style="width: 60px;">住院号</th>
                <th style="width: 70px;">医嘱名称</th>
                <th style="width: 50px;">频次</th>
                <th style="width: 40px;">每日次数</th>
                <th style="width: 40px;">医嘱类型</th>
                <th style="width: 40px;">医嘱状态</th>
                <th style="width: 60px;">执行方式</th>
                <th style="width: 70px;">开始时间</th>
                <th style="width: 70px;">停止时间</th>
                <th style="width: 70px;">开立日期</th>
                <th style="width: 80px;">医嘱开始执行护士审核通过时间</th>
                <th style="width: 80px;">医嘱停止执行下达时间</th>
                <th style="width: 80px;">医嘱停止执行护士审核通过时间</th>
            </tr>
        </thead>
        <tbody>
        @foreach($list as $key => $vo)
            <tr>
                <td>{{$patient['diagnosis']['bingchuang_hao']}}</td>
                <td>{{$patient['name']}}</td>
                <td>
                    @if($patient['sex'] == 1)
                        男
                    @elseif($patient['sex'] == 2)
                        女
                    @else
                        保密
                    @endif   
                </td>
                <td>{{$patient['age']}}</td>
                <td>{{$patient['diagnosis']['zhuyuan_num']}}</td>
                <td style="padding: 1px;">
                    <div class="td-content">{{$vo['content']}} {{$vo['guige']}}</div>
                </td>
                <td>{{$vo['pinlv']}}</td>
                <td>{{$vo['meiri_cishu']}}</td>
                <td>{{$vo['type']}}</td>
                <td>{{$vo['yizhu_state']}}</td>
                <td>
                    @if($patient['zhixing_fangshi'] == 1)
                        扫描
                    @elseif($patient['zhixing_fangshi'] == 2)
                        点击
                    @else
                        不限制
                    @endif   
                </td>
                <td>{{$vo['start_time']}}</td>
                <td>{{$vo['stop_time']}}</td>
                <td>{{$vo['his_create_start_time']}}</td>
                <td>{{$vo['hushi_shenhe_start_time']}}</td>
                <td>{{$vo['his_create_stop_time']}}</td>
                <td>{{$vo['hushi_shenhe_stop_time']}}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endif

@if($type == 'hualiao')
    <table class="table table-bordered other-bordered">
        <thead>
            <tr>
                <th style="width: 50px;">床号</th>
                <th style="width: 50px;">姓名</th>
                <th style="width: 50px;">性别</th>
                <th style="width: 50px;">年龄</th>
                <th style="width: 60px;">住院号</th>
                <th style="width: 70px;">医嘱名称</th>
                <th style="width: 50px;">频次</th>
                <th style="width: 40px;">每日次数</th>
                <th style="width: 40px;">医嘱类型</th>
                <th style="width: 40px;">医嘱状态</th>
                <th style="width: 60px;">执行方式</th>
                <th style="width: 70px;">开始时间</th>
                <th style="width: 70px;">停止时间</th>
                <th style="width: 70px;">开立日期</th>
                <th style="width: 80px;">医嘱开始执行护士审核通过时间</th>
                <th style="width: 80px;">医嘱停止执行下达时间</th>
                <th style="width: 80px;">医嘱停止执行护士审核通过时间</th>
            </tr>
        </thead>
        <tbody>
        @foreach($list as $key => $vo)
            <tr>
                <td>{{$patient['diagnosis']['bingchuang_hao']}}</td>
                <td>{{$patient['name']}}</td>
                <td>
                    @if($patient['sex'] == 1)
                        男
                    @elseif($patient['sex'] == 2)
                        女
                    @else
                        保密
                    @endif   
                </td>
                <td>{{$patient['age']}}</td>
                <td>{{$patient['diagnosis']['zhuyuan_num']}}</td>
                <td style="padding: 1px;">
                    <div class="td-content">{{$vo['content']}} {{$vo['guige']}}</div>
                </td>
                <td>{{$vo['pinlv']}}</td>
                <td>{{$vo['meiri_cishu']}}</td>
                <td>{{$vo['type']}}</td>
                <td>{{$vo['yizhu_state']}}</td>
                <td>
                    @if($patient['zhixing_fangshi'] == 1)
                        扫描
                    @elseif($patient['zhixing_fangshi'] == 2)
                        点击
                    @else
                        不限制
                    @endif   
                </td>
                <td>{{$vo['start_time']}}</td>
                <td>{{$vo['stop_time']}}</td>
                <td>{{$vo['his_create_start_time']}}</td>
                <td>{{$vo['hushi_shenhe_start_time']}}</td>
                <td>{{$vo['his_create_stop_time']}}</td>
                <td>{{$vo['hushi_shenhe_stop_time']}}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endif