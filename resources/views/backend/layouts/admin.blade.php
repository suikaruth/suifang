@include('backend.layouts.top')
@include('backend.layouts.header')
@include('backend.layouts.sidebar_left')
@include('backend.layouts.crumbs')
@yield('content')
@include('backend.layouts.footer')
{{--@include('backend.layouts.sidebar_right')--}}
@include('backend.layouts.bottom')