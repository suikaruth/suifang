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
        <form action="{{ url('/followup/'.$CONTROLLER_NAME.'/addfollowupgroup')}}" method="post" class="form_single">
            <div class="box-body">
                <div class="form-group clearfix">
                    <label class="col-xs-12 col-sm-3 col-md-2 control-label">已经加入的随访小组</label>
                    <div class="col-sm-6 col-xs-12 members">
                        @if($groups)
                            @foreach($groups as $group)
                                <span onclick="deletemember('{{$info['id']}}','{{$group['id']}}',true)"
                                     >{{$group['name']}}<input type="hidden" name="group_ids[]" value="{{$group['id']}}" /></span>
                            @endforeach
                        @endif
                    </div>
                </div>
                <!-- 患者增加到随访组 -->
                <div class="form-group clearfix">
                    <iframe id="external-frame"
                            src="/followup/patient/followupgrouplist?patient_id={{$info['id']}}"></iframe>
                </div>
            </div>
            {!! csrf_field() !!}
            <input type="hidden" name="id" value="@if(!empty($info)){{ $info->id }}@endif">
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
             * 增加随访组
             */
            function addmember(patient_id, group_id, group_name) {
                var is_add = 0;
                $("input[name^=group_ids]").each(function () {
                    if ($(this).val() == group_id){
                        is_add = 1;
                    }
                });
                if (is_add == 1){
                    layer.msg('该随访组已增加',{icon:2});
                    return false;
                }
                $('<span onclick="deletemember('+patient_id+','+group_id+',true)">'+group_name+'<input type="hidden" name="group_ids[]" value="'+group_id+'"> </span>').appendTo(".members");
            }
            /**
             * 删除随访组
             */
            function deletemember(patient_id, group_id,confirm) {
                if (confirm){
                    layer.confirm("确定要删除吗？",{icon:3},function(index){
                        //删除随访组
                        $("input[name^=group_ids]").each(function () {
                            if ($(this).val() == group_id){
                                $(this).parent().remove();
                            }
                        });
                        document.getElementById("external-frame").contentWindow.init();
                        layer.close(index);
                    }, function(index){
                        layer.close(index);
                    })
                }else{
                    //删除随访组
                    $("input[name^=group_ids]").each(function () {
                        if ($(this).val() == group_id){
                            $(this).parent().remove();
                        }
                    });
                    document.getElementById("external-frame").contentWindow.init();
                }
            }
            function resetmember() {
                $(".members").empty();
                document.getElementById("external-frame").contentWindow.init();
            }
            function setIframeHeight(iframe) {
                if (iframe) {
                    var iframeWin = iframe.contentWindow || iframe.contentDocument.parentWindow;
                    if (iframeWin.document.body) {
                        iframe.height = iframeWin.document.documentElement.scrollHeight || iframeWin.document.body.scrollHeight;
                    }
                }
            }
            window.onload = function () {
                setIframeHeight(document.getElementById('external-frame'));
            };
        </script>
    </div>
@endsection