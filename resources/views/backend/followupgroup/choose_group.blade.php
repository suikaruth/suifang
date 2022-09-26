@extends('backend.layouts.adminNoHead')
@section('css')
    <link rel="stylesheet" href="{{ asset('/followup/css/pretty.min.css') }}">
    <style>
        .choose-group-box{
            display: flex;
            flex-flow: row wrap;
            padding: 0;
            margin: 0;
        }
        .choose-group {
            padding: 0 10px;
            height: 34px;
            line-height: 34px;
            background: #8977f6;
            margin-right: 15px;
            margin-bottom: 10px;
            border: none;
            color: #fff;
        }

        .group-list {
            display: flex;
            flex-flow: row wrap;
            padding: 10px;
            margin-top: 20px;
        }
        .pretty{
            margin-right: 30px;
        }
        .pretty.primary input[type='radio']:checked+label i.default:before {
            background-color:#8977f6 !important;
            color:transparent
        }
        .pretty.primary input[type='radio']:checked+label i.default:after {
            background-color:initial !important;
            border-color:#8977f6
        }
    </style>
@endsection
@section('content')
    <div class="box">
        <div class="box-body">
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
            <div class="input-group search-group">
                <button class="btn" type="button"><i class="fa fa-search"></i> 搜 索</button>
            </div>
        </div>
        <div class="group-list">
            @foreach($select_group_admin as $group)
                <div class="pretty circle primary" data-id="{{$group['id']}}">
                    <input type="radio" name="group" class="group-radio" value="{{$group['id']}}" data-name="{{$group['name']}}">
                    <label><i class="default"></i>{{$group['name']}}</label>
                </div>
            @endforeach
        </div>
    </div>

    <script src="{{ URL::asset('/followup/js/hospitaldepartment.js')}}"></script>
    <script>

        $('.group-radio').click(function(){

            $('.group-radio').not(this).prop('checked', false);
            $('.group-radio').not(this).data('checked', false);

            if ($(this).data('checked')){
                $(this).prop('checked', false);
                $(this).data('checked', false);
            } else {
                $(this).prop('checked', true);
                $(this).data('checked', true);
            }
        });

        $(document).on('click', '.search-group', function() {
            $.ajax({
                type: "get",
                url: "/followup/followupgroup/chooseGroup",
                data: {
                    hospital_id: $("#group_hospital_id").val(),
                    department_id: $("#group_department_id").val(),
                },
                dataType: "json",
                async: false,
                contentType: "application/json",
                success: function (res) {

                    if(res.code == 200 && res.data.length > 0){

                        $(".pretty").each(function () {
                            $(this).children('input').removeAttr('checked');
                            if(res.data.includes($(this).data('id'))){
                                $(this).show();
                            }else{
                                $(this).hide();
                            }
                        });

                    }

                },
                error: function (res) {

                }
            });
        });


        // 父窗口回调
        function getGroup() {
            var group = [];
            group.id =  $("input[name='group']:checked").val();
            group.name =   $("input[name='group']:checked").data('name');

            return group;
        }
    </script>
@endsection