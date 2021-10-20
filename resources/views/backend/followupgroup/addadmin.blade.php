@extends('backend.layouts.adminNoHead')
@section('content')
    <div class="box">
        <style type="text/css">
            .members span {
                border: 1px solid #cccccc;
                padding: 5px 10px;
                border-radius: 5px;
                cursor: pointer;
            }

            .members .active {
                background-color: #00a65a;
                color: white;
            }

            .members span:not(:first-child ) {
                margin-left: 5px;
            }

            iframe {
                width: 100%;
                border: 0px;
            }
        </style>
        <form action="{{route('group.addadmin', ['info' => $info->id])}}" method="post" class="form_single">
            <div class="box-body">
                <div class="form-group clearfix">
                    <label class="col-sm-2">随访组名称</label>
                    <div class="col-sm-6">
                        {{ $info->name }}
                    </div>
                </div>
                <div class="form-group clearfix">
                    <label class="col-xs-12 col-sm-3 col-md-2 control-label">成员</label>
                    <div class="col-sm-6 col-xs-12 members">
                        @if($admins)
                            @foreach($admins as $admin)
                                <span>
                                    {{$admin['realname']}}
                                    <input type="hidden" name="admin_ids[]" value="{{$admin['id']}}">
                                </span>
                            @endforeach
                        @endif
                    </div>
                </div>
                <div class="form-group clearfix">
                    <iframe id="external-frame"
                            src="/followup/followupgroup/adminlist/{{$info->id}}"></iframe>
                </div>
            </div>
            <div class="box-footer">
                <input type="hidden" id="dialog" value="1">
                <button type="submit" class="btn btn-primary ladda-button ajax-post" data-style="slide-up"
                        target-form="form_single">
                    <span class="ladda-label">确 定</span>
                </button>
                <a href="javascript:void(0)" onclick="resetmember();" class="btn btn-danger">重 置</a>
            </div>
        </form>
        <script type="text/javascript">

            /**
             * 增加用户
             */
            function addmember(followupgroup_id, admin_id, admin_name) {
                var is_add = 0;
                $("input[name^=admin_ids]").each(function () {
                    if ($(this).val() == admin_id) {
                        is_add = 1;
                    }
                });
                if (is_add == 1) {
                    layer.msg('该用户已增加', {icon: 2});
                    return false;
                }
                $('<span>' + admin_name + '<input type="hidden" name="admin_ids[]" value="' + admin_id + '"> </span>').appendTo(".members");
            }

            /**
             * 删除用户
             */
            function deletemember(followupgroup_id, admin_id, admin) {
                //删除用户
                $("input[name^=admin_ids]").each(function () {
                    if ($(this).val() == admin_id) {
                        $(this).parent().remove();
                    }
                });
            }

            function resetmember() {
                $(".members").empty();
                document.getElementById("external-frame").contentWindow.init();
            }

            //内容自适应
            window.onload = function () {
                setIframeHeight(document.getElementById('external-frame'));
            };

            function setIframeHeight(iframe) {
                if (iframe) {
                    var iframeWin = iframe.contentWindow || iframe.contentDocument.parentWindow;
                    if (iframeWin.document.body) {
                        iframe.height = iframeWin.document.documentElement.scrollHeight || iframeWin.document.body.scrollHeight;
                    }
                }
            }
        </script>
    </div>
@endsection