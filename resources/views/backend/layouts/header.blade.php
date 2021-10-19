<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper animsition">
    <header class="main-header">
        <!-- Logo -->
        <a href="javascript:void(span0);" class="logo">
            <!-- mini logo for sidebar mini 50x50 pixels -->
            <span class="logo-mini sidebar-toggle" data-toggle="offcanvas" role="button"></span>
            <!-- logo for regular state and mobile devices -->
            <span class="logo-lg"><b>随访系统</b></span>

        </a>
        <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button"></a>
        <!-- Header Navbar: style can be found in header.less -->
        <nav class="navbar navbar-static-top">
            <!-- Sidebar toggle button-->
            <!--<span class="title"><b>随访系统</b></span>-->
            <div class="navbar-custom-menu">
                <ul class="nav navbar-nav">
                    <li class="dropdown"></li>
                </ul>
                <ul class="nav navbar-nav">
                    @if($select_group_admin->isNotEmpty())
                    <li class="dropdown user user-menu">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                            <span class="hidden-xs">切换随访组</span>
                            <span class="fa fa-caret-down"></span>
                        </a>
                        <div class="dropdown-menu group-dropdown-menu">
                            @foreach($select_group_admin as $group)
                                <a href="javascript:void(0)" class="choose-group @if($group['id'] == $current_group->id) current @endif" data-group-id="{{$group['id']}}">{{$group['name']}}</a>
                            @endforeach
                        </div>
                    </li>
                    @endif
                    <li id="newicon">
                        <a href="{{ url('/followup/news/index') }}" style="padding: 0px;margin: 12px 0;background-color: initial;">
                            <img src="{{ URL::asset('/followup/ext/adminlte/dist/img/xiaoxi.jpg') }}">
                        </a>
                    </li>
                    <!-- User Account: style can be found in dropdown.less -->
                    <li class="dropdown user user-menu">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                            <span class="hidden-xs">{{$adminInfo['user_number']}}&nbsp;&nbsp;{{$adminInfo['realname']}}</span>
                            <span class="fa fa-caret-down"></span>
                        </a>
                        <ul class="dropdown-menu">
                            <!-- User image -->
                            <li class="user-header" style="height: 90px">
                                <p>
{{--                                    {{$adminInfo['user_number']}}&nbsp;&nbsp;{{$adminInfo['realname']}} | {{$adminInfo['role']['name']}}--}}
                                    {{$adminInfo['user_number']}}&nbsp;&nbsp;{{$adminInfo['realname']}}
                                    <small>本次登录时间：{{$adminInfo['login_time']}}</small>
                                </p>
                            </li>
                            <li class="user-footer">
                                <div class="pull-left">
                                    <a href="/followup/password/reset" class="btn btn-flat">修改密码</a>
                                </div>
                                <div class="pull-right">
                                    <a class="btn btn-flat logout" url="{{ url('/followup/logout') }}">安全退出</a>
                                </div>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>
    </header>