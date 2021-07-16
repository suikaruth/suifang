@extends('backend.layouts.adminNoHead')
@section('css')
    <style>
        .row {
            margin: 0;
        }
        .input-group {
            width: 80%;
            margin: 5px 0px;
        }
    </style>
@endsection
@section('js')
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
                @if($info)
                    @if($info['type'] == 1)
                        <div class="form-group" >
                            <label class="input-group">{{$info['question']}}：</label>
                            @foreach($info['value'] as $va)
                                <div class="input-group">
                                    <input type="radio" name="{{$info['id']}}"><span>{{$va}}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    @if($info['type'] == 2)
                        <div class="form-group">
                            <label class="input-group">{{$info['question']}}：</label>
                            @foreach($info['value'] as $va)
                                <div class="input-group">
                                    <input type="checkbox" name="{{$info['id']}}"><span>{{$va}}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    @if($info['type'] == 3)
                        <div class="form-group">
                            <label class="input-group">{{$info['question']}}：</label>
                            <div class="input-group">
                                <input type="text" class="form-control" value="">
                            </div>
                        </div>
                    @endif
                    @if($info['type'] == 4)
                        <div class="form-group">
                            <label class="input-group">{{$info['question']}}：</label>
                            <div class="input-group">
                                <textarea name="question" class="form-control"></textarea>
                            </div>
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
@endsection
