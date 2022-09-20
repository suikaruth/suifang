@extends('backend.layouts.adminNoHead')
@section('css')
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
    </style>
@endsection
@section('content')
    <div class="box">
        <div class="box-body">
            @include('backend.search_common.hospitalbygroup')
        </div>
    </div>
    <script>
        // 父窗口回调
        function getGroup() {
            var group = [];
            group.id =  $("#followup_group_id_without").val();
            group.name =   $("#followup_group_id_without").find("option:selected").text();

            return group;
        }
    </script>
@endsection