<ul class="sidebar-list">
    @if (count($list) > 0)
        @foreach($list as $vo)
            <li>
                <div class="patient-item @if($vo['patientid'] == $patient_id) active @endif"
                     data-patientid="{{$vo['patientid']}}">
                    <div class="left">
                        <i class="fa @if($vo['sex'] ==1) fa-male @else fa-female @endif fa-2x"></i>
                    </div>
                    <div class="middle">
                        <p>{{$vo['name']}}</p>
                        <p>{{$vo['patientgroup']?implode(',',array_pluck($vo['patientgroup'],'name')):''}}</p>
                    </div>
                    <div class="right">
                        <span data-title="变更患者分组" data-width="60%" data-height="70%"
                                  data-url="{{ route('schedule.change_group', ['patient' => $vo['patientid']])}}"
                                  class="ajax-dialog">变更分组
                        </span>
                    </div>
                </div>
            </li>
        @endforeach
    @endif
</ul>