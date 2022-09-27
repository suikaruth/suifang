<div class="input-group">
    <select name="hospital_id" id="group_hospital_id" class="form-control">
        <option value="">请选择随访组医院</option>
        @foreach($hospitals as $hospital)
            <option value="{{$hospital['id']}}" @if($get['hospital_id'] == $hospital['id']) selected @endif>{{$hospital['hospital_name']}}</option>
        @endforeach
    </select>
</div>
<div class="input-group">
    <select name="department_id" id="group_department_id" class="form-control">
        <option value="">请选择随访组科室</option>
        @if($get['hospital_id'] || $get['department_id'])
            @foreach($deps as $dp)
                <option value="{{$dp['depart_id']}}" @if(is_numeric($get['department_id']) && $get['department_id'] == $dp['depart_id']) selected @endif>{{$dp['name']}}</option>
            @endforeach
        @endif
    </select>
</div>

<div class="input-group" @if($dn) style="display: none!important;" @endif>
    <select name="group_id" id="followup_group_id_without" class="form-control">
        <option value="">请选择随访组</option>
        @if($get['group_id'] || $get['department_id'])
            @foreach($select_group_admin as $group)
                <option value="{{$group['id']}}"
                        @if(is_numeric($get['group_id']) && $get['group_id'] == $group['id']) selected @endif>{{$group['name']}}</option>
            @endforeach
        @endif
    </select>
</div>

<script src="{{ URL::asset('/followup/js/hospitaldepartment.js')}}"></script>