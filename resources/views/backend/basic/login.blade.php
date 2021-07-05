@extends('backend.layouts.master')
@section('css')
@endsection
@section('js')

@endsection
@section('content')
    <style type="text/css">
        html{
            background: url('{{ URL::asset('/followup/img/login_bg.png') }}') no-repeat;
            background-size:1920px 1100px;
            position: fixed;
            right: 0;
            bottom: 0;
            min-width: 100%;
            min-height: 100%;
            z-index: -100;
        }
    </style>
    <div class="admin-login-box">
        <div class="login-logo">
            <a href="" class="login-logo-a">随访系统</a>
        </div>

        <!-- /.login-logo -->
        <div class="login-box-body">
            <p class="login-box-msg">请输入您的登录信息</p>
            <form action="/followup/login" method="post" class="admin-login-form">
                <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
                <div class="form-group has-feedback" style="margin-top: 20px;">
                    <input type="text" name="username" value="" class="form-control" placeholder="请输入您的用户名">
                    <span class="glyphicon glyphicon-user form-control-feedback"></span>
                </div>
                <div class="form-group has-feedback">
                    <input type="password" name="password" value="" class="form-control" placeholder="请输入您的密码">
                    <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                </div>
                <!--<div>
                    验证码：<img src="{{ url('/followup/captcha') }}"  alt="captcha" class="admin-login-captcha-img captcha_change" id="captcha_img"/>
                </div
                <br/>
                <div class="row">
                    <div class="col-xs-8">
                        <input type="text" name="verify" class="form-control verify" placeholder="请输入您的验证码">
                        <span class="glyphicon glyphicon-open form-control-feedback admin-login-captcha-input-icon"></span>
                    </div>
                    <div class="col-xs-4">
                        <button type="button" class="btn btn-primary btn-block btn-flat captcha_change">换一张</button>
                    </div>
                </div>-->
                <div class="social-auth-links text-center" style="margin-top: 20px; margin-bottom: 60px;">
                    <button  type="submit" class="btn btn-block btn-facebook ladda-button login-submit-button" data-style="slide-up">
                        <span class="ladda-label">登 录</span>
                    </button>
                    <!--<button  type="button" class="btn btn-block btn-google btn-flat">忘记密码</button>-->
                </div>
            </form>
            <!-- /.social-auth-links -->
            <!--<a href="#">找回密码</a><br>-->
        </div>
        <!-- /.login-box-body -->
    </div>
    <!-- /.login-box -->
@endsection