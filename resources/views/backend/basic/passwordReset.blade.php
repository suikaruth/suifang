@extends('backend.layouts.admin')
@section('css')
@endsection
@section('js')
@endsection
@section('content')
    <form action="{{ URL('/followup/password/reset') }}" method="post" class="form_single">
        <div class="box">
            <div class="box-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><span class="red_icon">*</span>老密码</label>
                            <input class="form-control" name="password" data-rule="required,remote(/followup/password/reset?check=1&_token={{csrf_token()}})"  data-ok="ok"  value="" type="password">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><span class="red_icon">*</span>新密码</label>
                            <input class="form-control" name="new_password" data-rule="新密码:required,password"  data-ok="ok"  value="" type="password">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><span class="red_icon">*</span>确认密码</label>
                            <input class="form-control" name="confirm_password" data-rule="确认密码:required,password,match(new_password)"  data-ok="ok"  value="" type="password">
                        </div>
                    </div>
                </div>
            </div>
            <div class="box-footer">
                <input type="hidden" name="id" value="{{$info['id']}}"/>
                <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
                <button  type="submit" class="btn ladda-button ajax-post" data-style="slide-up" target-form="form_single">
                    <span class="ladda-label">确 定</span>
                </button>

                <a class="btn" onclick="javascript:history.back(-1);return false;"> 返 回</a>
            </div>
        </div>
    </form>
@endsection