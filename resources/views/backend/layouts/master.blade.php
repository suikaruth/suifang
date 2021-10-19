<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>随访系统</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.6 -->
    <link rel="stylesheet" href="{{ URL::asset('followup/ext/adminlte/bootstrap/css/bootstrap.min.css') }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ URL::asset('followup/ext/adminlte/dist/css/AdminLTE.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('/followup/ext/animsition/dist/css/animsition.min.css') }}" media="all">
    <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
    <link rel="stylesheet" href="{{ URL::asset('followup/ext/adminlte/dist/css/skins/_all-skins.css')}}">
    <link rel="stylesheet" href="{{ URL::asset('followup/ext/toastr/toastr.min.css')}}">
    <link rel="stylesheet" href="{{ URL::asset('followup/ext/btnloading/dist/ladda-themeless.min.css')}}">
    <link rel="stylesheet" href="{{ URL::asset('followup/css/backend.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('followup/ext/remodal/remodal.css')}}" media="all">
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('followup/ext/remodal/remodal-default-theme.css')}}" media="all">
    <!-- jQuery 2.2.3 -->
    <script src="{{ URL::asset('followup/ext/adminlte/plugins/jQuery/jquery-2.2.3.min.js')}}"></script>
    <script src="{{ URL::asset('followup/ext/animsition/dist/js/jquery.animsition.min.js')}}"></script>
    <!-- Bootstrap 3.3.6 -->
    <script src="{{ URL::asset('followup/ext/adminlte/bootstrap/js/bootstrap.min.js')}}"></script>
    <script src="{{ URL::asset('followup/js/init.js')}}"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ URL::asset('followup/ext/font-awesome/css/font-awesome.min.css') }}">
    <!-- Ionicons -->
    <link rel="stylesheet" href="{{ URL::asset('followup/ext/ionicons/css/ionicons.min.css') }}">
    <!-- nice Validate-->
    <script src="{{ URL::asset('/followup/ext/nice-validator/dist/jquery.validator.js?local=zh-CN')}}"></script>
    <!-- uploadifive-->
    <script src="{{ URL::asset('followup/ext/uploadifive/jquery.uploadifive.min.js')}}" type="text/javascript"></script>
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('followup/ext/uploadifive/uploadifive.css')}}">
    <!-- layer -->
    <script src="{{ URL::asset('followup/ext/layer/layer/layer.js')}}" type="text/javascript"></script>
    <!-- select2 -->
    {!! Html::style('followup/ext/select2/dist/css/select2.min.css') !!}
    {!! Html::script('followup/ext/select2/dist/js/select2.full.min.js',['type'=>'text/javascript']) !!}


</head>
<body class="hold-transition login-page admin-login-body-background">


@yield('content')
<script src="{{ URL::asset('followup/ext/adminlte/dist/js/app.min.js')}}"></script>
<script src="{{ URL::asset('followup/ext/adminlte/dist/js/init.js')}}"></script>
<script src="{{ URL::asset('followup/ext/toastr/toastr.min.js')}}"></script>
<script src="{{ URL::asset('followup/ext/btnloading/dist/spin.min.js')}}"></script>
<script src="{{ URL::asset('followup/ext/btnloading/dist/ladda.min.js')}}"></script>
<script src="{{ URL::asset('followup/ext/remodal/remodal.min.js')}}"></script>
<script src="{{ URL::asset('followup/js/backend.js')}}"></script>
<link rel="stylesheet" href="{{ URL::asset('followup/css/backend_skin.css')}}">
@yield('js')
</body>
</html>
