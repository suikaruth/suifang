<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper animsition">
    <header class="main-header">
        <a href="javascript:void(0);" class="logo">
            <span class="logo-mini sidebar-toggle" data-toggle="offcanvas" role="button"></span>
            <span class="logo-lg"><b>随访系统</b></span>
        </a>
        <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button"></a>
        <nav class="navbar navbar-static-top">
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
                    <li class="user user-menu">
                        <div class="user-info">
                            <a href="/followup/news/index" id="newicon">
                                <i class="fa fa-bell-o"></i>消息
                                <sup></sup>
                            </a>
                            <a href="/followup/password/reset">
                                <i class="fa fa-lock"></i>修改密码</a>
                            <a href="javascript:void(0);" class="user-name">
                                <i class="fa fa-user"></i>{{$adminInfo['realname']}} - {{$current_group->name}}</span>
                            </a>
                            <a>|</a>
                            <a url="{{ url('/followup/logout') }}" class="logout">
                                <i class="fa fa-sign-out"></i>退出</a>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>
    </header>