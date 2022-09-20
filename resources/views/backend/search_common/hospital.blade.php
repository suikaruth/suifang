<div class="input-group">
    <select name="hospital_id" id="hospital_id" class="form-control">
        <option value="">请选择医院</option>
        @foreach($hospitals as $hospital)
            <option value="{{$hospital['id']}}" @if($get['hospital_id'] == $hospital['id']) selected @endif>{{$hospital['hospital_name']}}</option>
        @endforeach
    </select>
</div>
<div class="input-group"  @if($dn) style="display: none!important;" @endif>
    <select name="department_id" id="department_id" class="form-control">
        <option value="">请选择科室</option>
        @if($get['hospital_id'] || $get['department_id'])
            @foreach($deps as $dp)
                <option value="{{$dp['depart_id']}}" @if(is_numeric($get['department_id']) && $get['department_id'] == $dp['depart_id']) selected @endif>{{$dp['name']}}</option>
            @endforeach
        @endif
    </select>
</div>
<script src="{{ URL::asset('/followup/js/hospitaldepartment.js')}}"></script>