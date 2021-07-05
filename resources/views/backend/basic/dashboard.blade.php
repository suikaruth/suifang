@extends('backend.layouts.admin')
@section('css')
@endsection
@section('js')
@endsection
@section('content')
    <div class="box">
        <div class="table-responsive panel-body">
            <table class="table table-hover">
                <tbody>
                <tr>
                    <td width="30%">操作系统:</td>
                    <td width="70%">{{ $data['os'] }}</td>
                </tr>
                <tr>
                    <td>web服务器:</td>
                    <td>{{ $data['web'] }}</td>
                </tr>
                <tr>
                    <td>PHP版本:</td>
                    <td>{{ $data['phpversion'] }}</td>
                </tr>
                <tr>
                    <td>服务器名:</td>
                    <td>{{ $data['serverName'] }}</td>
                </tr>
                <tr>
                    <td>端口号:</td>
                    <td>{{ $data['port'] }}</td>
                </tr>
                <tr>
                    <td>PHP运行方式:</td>
                    <td>{{ $data['method'] }}</td>
                </tr>
                <tr>
                    <td>HTTP协议版本:</td>
                    <td>{{ $data['http'] }}</td>
                </tr>
                <tr>
                    <td>HTTP链接状态:</td>
                    <td>{{ $data['httpstatus'] }}</td>
                </tr>
                <tr>
                    <td>文件上传是否开启:</td>
                    <td>{{ $data['upload_enable']  ? '开启':'否' }}</td>
                </tr>
                <tr>
                    <td>上传文件最大限制:</td>
                    <td>{{ $data['file_max_size']}}</td>
                </tr>
                <tr>
                    <td>字符集编码格式:</td>
                    <td>{{ $data['charset']}}</td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection