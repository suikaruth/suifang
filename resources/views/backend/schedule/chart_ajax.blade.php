<div class="box-body">
    <table class="table table-bordered table-hover text-nowrap">

        @if (count($patients) > 0)
            <thead>
            <tr>
                <th rowspan="3" class="th-fixed fixed0">所属医院</th>
                <th rowspan="3" class="th-fixed fixed1">所属科室</th>
                <th rowspan="3" class="th-fixed fixed2">随访组</th>
                <th rowspan="3" class="th-fixed fixed3">患者姓名</th>
                <th rowspan="3">病案号</th>
                <th rowspan="3">性别</th>
                <th rowspan="3">年龄</th>
                <th rowspan="3">联系电话</th>
                <th rowspan="3">家庭住址</th>
                <th rowspan="3">诊断</th>
                <th rowspan="3">肿瘤分期</th>
                <th rowspan="3">入院日期</th>
                <th rowspan="3">入院时身高</th>
                <th rowspan="3">入院时体重</th>
                <th rowspan="3">入院时PG-SGA</th>
                <th rowspan="3">入院时NRS2002</th>
                <th rowspan="2" colspan="5">入院时检验结果</th>
                <th rowspan="3">术前体重</th>
                <th rowspan="3">术前PG-SGA</th>
                <th rowspan="3">术前NRS2002</th>
                <th rowspan="2" colspan="5">术前检验结果</th>
                <th rowspan="3">手术日期</th>
                <th rowspan="3">出院前体重</th>
                <th rowspan="3">出院前PG-SGA</th>
                <th rowspan="3">出院前NRS2002</th>
                <th rowspan="2" colspan="5">出院前检验结果</th>
                <th rowspan="3">出院日期</th>
                @foreach($headerPlan as $plan)
                    <th rowspan="{{$plan['rowspan']}}" colspan="{{$plan['colspan']}}">{{$plan['plan_name']}}</th>
                @endforeach
            </tr>
            <tr>
                @foreach($headerPlan as $plan)
                    <th rowspan="2" colspan="1">分派时间</th>
                    @foreach($plan['followup'] as $followup)
                        <th rowspan="{{$followup['rowspan']}}"
                            colspan="{{$followup['colspan']}}">{{$followup['title']}}</th>
                    @endforeach
                @endforeach
            </tr>
            <tr>
                <th>总蛋白</th>
                <th>白蛋白</th>
                <th>前白蛋白</th>
                <th>C反应蛋白</th>
                <th>血红蛋白</th>
                <th>总蛋白</th>
                <th>白蛋白</th>
                <th>前白蛋白</th>
                <th>C反应蛋白</th>
                <th>血红蛋白</th>
                <th>总蛋白</th>
                <th>白蛋白</th>
                <th>前白蛋白</th>
                <th>C反应蛋白</th>
                <th>血红蛋白</th>
                @foreach($planFollowupArr as $followup)
                    <th>预计开始时间</th>
                    <th>预计结束时间</th>
                    @foreach($followup['question_title'] as $question)
                        <th>{{$question}}</th>
                    @endforeach
                @endforeach
            </tr>
            </thead>
            <tbody>
            @foreach($patients as $patient)
                <tr>
                    <td rowspan="{{$patient['rowspan']}}" class="th-fixed fixed0">{{$patient['patient']['hospital']['hospital_name']}}</td>
                    <td rowspan="{{$patient['rowspan']}}" class="th-fixed fixed1">{{$patient['patient']['department']['name']}}</td>
                    <td rowspan="{{$patient['rowspan']}}" class="th-fixed fixed2">{{implode(',',array_column($patient['patient']['followupgroup'],'name'))}}</td>
                    <td rowspan="{{$patient['rowspan']}}" class="th-fixed fixed3">{{$patient['patient']['name']}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['bingan_hao']}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{App\Http\Models\Patient::$sexMap[$patient['patient']['sex']]}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['age']}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['phone']}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['dizhi']}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['diagnosis']['ruyuan_zhengduan']}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['diagnosis']['ruyuan_zhengduan']}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['diagnosis']['ruyuan_time']}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['diagnosis']['shengao']??''}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['diagnosis']['tizhong']??''}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['diagnosis']['ryq_pg_sga']}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['diagnosis']['nrs2002']??''}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['diagnosis']['danbai1']??''}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['diagnosis']['danbai2']??''}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['diagnosis']['danbai3']??''}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['diagnosis']['danbai4']??''}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['diagnosis']['danbai5']??''}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['diagnosis']['ssq_shengao']??''}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['diagnosis']['ssq_pg_sga']}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['diagnosis']['ssq_nrs2002']??''}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['diagnosis']['danbai1']??''}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['diagnosis']['danbai2']??''}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['diagnosis']['danbai3']??''}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['diagnosis']['danbai4']??''}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['diagnosis']['danbai5']??''}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['diagnosis']['shoushu_time']}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['diagnosis']['cyq_tizhong']??''}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['diagnosis']['cyq_pg_sga']}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['diagnosis']['cyq_nrs2002']??''}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['diagnosis']['danbai1']??''}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['diagnosis']['danbai2']??''}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['diagnosis']['danbai3']??''}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['diagnosis']['danbai4']??''}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['diagnosis']['danbai5']??''}}</td>
                    <td rowspan="{{$patient['rowspan']}}">{{$patient['patient']['diagnosis']['chuyuan_time']}}</td>

                    @foreach($patient['plan'][1] as $patient_plan_item)
                        <td>{{$patient_plan_item['fenpai_time']}}</td>
                        @foreach($patient_plan_item['followup'] as $patient_plan)
                            <td>{{$patient_plan['start_time']}}</td>
                            <td>{{$patient_plan['end_time']}}</td>
                            @foreach($patient_plan['answer'] as $answer)
                                <td>{{$answer}}</td>
                            @endforeach
                        @endforeach
                    @endforeach
                </tr>
                @if($patient['rowspan'] > 1)

                    @for ($i = 2; $i <= $patient['rowspan']; $i++)
                        <tr>
                            @foreach($patient['plan'][$i] as $patient_plan_item)
                                <td>{{$patient_plan_item['fenpai_time']}}</td>
                                @foreach($patient_plan_item['followup'] as $patient_plan)
                                    <td>{{$patient_plan['start_time']}}</td>
                                    <td>{{$patient_plan['end_time']}}</td>
                                    @foreach($patient_plan['answer'] as $answer)
                                        <td>{{$answer}}</td>
                                    @endforeach
                                @endforeach
                            @endforeach
                        </tr>
                    @endfor

                @endif
            @endforeach
            </tbody>
        @else
            <p style="text-align: center">
                无数据
            </p>
        @endif
    </table>
</div>