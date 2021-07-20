<ul class="sidebar-list">
    @if (count($list) > 0)
        @foreach($list as $vo)
            <li>
                <a href="javascript:void(0);" class="patient-item @if($vo['patientid'] == $patient_id) active @endif"
                   data-patientid="{{$vo['patientid']}}">
                    <div class="item">
                        <div class="left">
                            <i class="fa @if($vo['sex'] ==1) fa-male @else fa-female @endif fa-2x"></i>
                        </div>
                        <div class="right">
                            <p>{{$vo['name']}}</p>
                            <p>{{implode(',',array_pluck($vo['followupgroup'],'name'))}}</p>
                        </div>
                        <div class="right" style="margin-right: 5px">
                            <span data-title="变更患者分组" data-width="60%" data-height="70%" style="padding: 5px!important;"
                                  data-url="{{ route('schedule.change_group', ['patient' => $vo['patientid']])}}"
                                  class="btn btn-sm btn-blue ajax-dialog">变更分组
                            </span>
                        </div>
                    </div>
                </a>
            </li>
        @endforeach
    @endif
</ul>