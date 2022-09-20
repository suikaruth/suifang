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
            <div class="col-sm-12 col-xs-12 choose-group-box">
                @foreach($select_group_admin as $group)
                    <button class="choose-group" data-group-id="{{$group['id']}}">{{$group['name']}}</button>
                @endforeach
            </div>
        </div>
    </div>
@endsection