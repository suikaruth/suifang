$(function () {

    $('input:not([autocomplete]),textarea:not([autocomplete]),select:not([autocomplete])').attr('autocomplete', 'off');

    //刷新验证码
    $(".captcha_change").click(function () {
        var captcha_img_obj = $("#captcha_img");
        captcha_img_obj.attr("src", "/followup/captcha?" + Math.random());
    });

    //退出
    $(".logout").click(function () {
        $.get($(this).attr('url'), {}, success, "json");
        return false;
        function success(data) {
            obalert(data);
        }
    });

    //登录
    $(".admin-login-form").submit(function () {
        button.start('.login-submit-button');
        var self = $(this);
        $.post(self.attr("action"), self.serialize(), success, "json");
        return false;
        // function success(data) {
        //     obalert(data);
        //     $(".verify").val('');
        //     $(".captcha_change").click();
        //     button.stop('.login-submit-button');
        // }

        function success(data) {

            if (data.code == 100) {
                toast.error(data.msg);
                button.stop('.login-submit-button');
                return false;
            }
            if(data.code == 200){
                //add by Hex@20211012 for 登录时选择随访组
               // if(data.groups > 1){
               //     layer.open({
               //         type: 2,
               //         title: '提示',
               //         maxmin: false,
               //         area: ['50%', '45%'],
               //         shade: 0.3,
               //         content: '/followup/followupgroup/changeFollowupGroup'
               //     });
               // }else{
                   setTimeout(function () {
                       window.location.href = data.url;
                   }, 10);
               // }
            }else{
                toast.error(data.msg);
            }
            $(".verify").val('');
            $(".captcha_change").click();
            button.stop('.login-submit-button');
        }

    });

    $(document).on('click', '.choose-group', function () {
        var groupid =  $(this).data('group-id');
        var fdata = 'id='+groupid+'&current_url='+ window.location.href;
        $.post('/followup/followupgroup/changeFollowupGroup', fdata,
            function (data) {
                parent.layer.closeAll();
                parent.window.location.href = data.url;
            }, 'json');
    });

    //ajax get请求
    $('.ajax-get').click(function () {
        var target;
        if ($(this).hasClass('confirm')) {
            if (!confirm('确认要执行该操作吗?')) {
                return false;
            }
        }

        if ((target = $(this).attr('href')) || (target = $(this).attr('url'))) {
            $.get(target).success(function (data) {
                obalert(data);
            });
        }
        return false;
    });

    $('.form_single').validator({
        timely: 2,
        stopOnError: true,
    });

    $('.ajax-dialog').click(function () {
        event.stopPropagation();
        var url = $(this).data('url');
        var title = $(this).data('title');
        var width = $(this).data('width');
        var height = $(this).data('height');
        layer.ready(function () {
            layer.open({
                type: 2,
                title: title,
                maxmin: true,
                area: [width, height],
                shade:0.3,
                content: url,
                cancel: function () {
                    //右上角关闭回调
                    if (url.indexOf('followup/schedule/show') != -1) {
                        window.parent.location.reload(); //父窗口刷新
                    }
                }
            });
        });
    });

    //ajax post submit请求
    $('.ajax-post').click(function () {

        if( typeof beforeSubmit == "function" ){
            var valiate = beforeSubmit();
            if (!valiate) return false;
        }
        var target, query, form;
        var target_form = $(this).attr('target-form');
        var that = this;
        var nead_confirm = false;
        if (($(this).attr('type') == 'submit') || (target = $(this).attr('href')) || (target = $(this).attr('url'))) {
            form = $('.' + target_form);
            if ($(this).attr('hide-data') === 'true') {//无数据时也可以使用的功能
                form = $('.hide-data');
                query = form.serialize();
            } else if (form.get(0) == undefined) {
                return false;
            } else if (form.get(0).nodeName == 'FORM') {
                if ($(this).hasClass('confirm')) {
                    if (!confirm('确认要执行该操作吗?')) {
                        return false;
                    }
                }
                if ($(this).attr('url') !== undefined) {
                    target = $(this).attr('url');
                } else {
                    target = form.get(0).action;
                }
                query = form.serialize();
            } else if (form.get(0).nodeName == 'INPUT' || form.get(0).nodeName == 'SELECT' || form.get(0).nodeName == 'TEXTAREA') {

                form.each(function (k, v) {
                    if (v.type == 'checkbox' && v.checked == true) {
                        nead_confirm = true;
                    }
                })

                if (nead_confirm && $(this).hasClass('confirm')) {
                    if (!confirm('确认要执行该操作吗?')) {
                        return false;
                    }
                }
                query = form.serialize();
            } else {
                if ($(this).hasClass('confirm')) {
                    if (!confirm('确认要执行该操作吗?')) {
                        return false;
                    }
                }
                query = form.find('input,select,textarea').serialize();
            }

            $('.'+target_form).isValid(function () {

                if( typeof afterSubmit == "function" ){
                    var aftervaliate = afterSubmit();
                    if (!aftervaliate) return false;
                }

                var is_ladda_button = $(that).hasClass('ladda-button');
                is_ladda_button ? button.start('.ladda-button') : $(that).addClass('disabled').attr('autocomplete', 'off').prop('disabled', true);

                $.post(target, query).success(function (data) {

                    if ($("#dialog").val() == 1) {
                        if(data.code=='200'){
                            if(data.parentReload == 1){
                                obalert(data);
                                window.parent.location.href = data.url;//跳转到自定义的页面
                                var index = parent.layer.getFrameIndex(window.name);
                                parent.layer.close(index);
                            }else{
                                obalert(data);
                                window.parent.location.reload(); //父窗口刷新
                                var index = parent.layer.getFrameIndex(window.name);
                                parent.layer.close(index);
                            }

                        }else if(data.code =='100'){
                            obalert(data);
                            is_ladda_button ? button.stop('.ladda-button') : $(that).removeClass('disabled').prop('disabled', false);
                        }
                    } else {
                        obalert(data);
                        is_ladda_button ? button.stop('.ladda-button') : $(that).removeClass('disabled').prop('disabled', false);
                    }
                });
            });
        }
        return false;
    });
});

/**
 * 提示或提示并跳转
 */
var obalert = function (data) {
    if(data.code == 200){
        if(data.msg != '')
            toast.success(data.msg);
    }else{
        toast.error(data.msg);
    }
    if (data.url && data.code == 200) {
        setTimeout(function () {
            location.href = data.url;
        }, 10);
    }
};

/**
 * 按钮状态便捷类
 * @type {start, stop}
 */
var button = {
    start: function (selectors) {
        var btn = Ladda.create(document.querySelector(selectors));
        btn.start();
    },
    stop: function (selectors) {
        var btn = Ladda.create(document.querySelector(selectors));
        btn.stop();
    }
};
/**
 * 操纵toastor的便捷类
 * @type {{success: success, error: error, info: info, warning: warning}}
 */
var toast = {
    /**
     * 成功提示
     * @param text 内容
     * @param title 标题
     */
    success: function (text, title) {
        $(".toast").remove();
        toastr.options = {
            "closeButton": true,
            "debug": false,
            "positionClass": "toast-top-center",
            "onclick": null,
            "showDuration": "1000",
            "hideDuration": "3000",
            "timeOut": "5000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        };
        toastr.success(text, title);
    },
    /**
     * 失败提示
     * @param text 内容
     * @param title 标题
     */
    error: function (text, title) {
        $(".toast").remove();
        toastr.options = {
            "closeButton": true,
            "debug": false,
            "positionClass": "toast-top-center",
            "onclick": null,
            "showDuration": "1000",
            "hideDuration": "3000",
            "timeOut": "5000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        };
        toastr.error(text, title);
    },
    /**
     * 信息提示
     * @param text 内容
     * @param title 标题
     */
    info: function (text, title) {
        $(".toast").remove();
        toastr.options = {
            "closeButton": true,
            "debug": false,
            "positionClass": "toast-top-center",
            "onclick": null,
            "showDuration": "1000",
            "hideDuration": "3000",
            "timeOut": "5000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        };
        toastr.info(text, title);
    },
    /**
     * 警告提示
     * @param text 内容
     * @param title 标题
     */
    warning: function (text, title) {
        $(".toast").remove();
        toastr.options = {
            "closeButton": true,
            "debug": false,
            "positionClass": "toast-top-center",
            "onclick": null,
            "showDuration": "1000",
            "hideDuration": "3000",
            "timeOut": "5000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        };
        toastr.warning(text, title);
    }
};
$(".search-img").click(function () {
    $("#theFrm").submit();
});

//删除按钮事件
$(".batchDrop").click(function () {
    if(confirm('确定要删除吗？')){
        var controllerName = $(this).attr('data-controllerName');
        var functionName = $(this).attr('data-functionName');
        var params = $(this).attr("data-params");
        if(typeof functionName == 'undefined' || functionName == ''){
            functionName = 'batchDrop';
        }
        if(typeof params == 'undefined' || params == ''){
            params = '';
        }
        var isSelected = false;
        var ids = [] ;
        $("input[name^=ids]").each(function () {
            if($(this).is(":checked")){
                ids.push($(this).val());
                isSelected = true;
            }
        });

        if(!isSelected){
            alert("无选择项");
            return false;
        }
        $.post('/followup/'+controllerName+'/'+functionName+'?'+params,{ids:ids},function (data) {
            if(data.code == 200){
                obalert(data);
                window.location.reload();
            } else{
                obalert(data);
                return;
            }
        });
    }
});
//全选checkbox点击事件
$(".selectAll").click(function () {
    select = $(this).attr('data-select');
    if(select == 0){
        $("input[name^=ids]").each(function () {
            $(this).prop("checked",true);
        });
        $(this).attr('data-select',1)
    }else if(select == 1){
        $("input[name^=ids]").each(function () {
            $(this).prop("checked",false);
        });
        $(this).attr('data-select',0)
    }
});
//单个checkbox点击事件
$("input[name^=ids]").each(function () {
    $(this).click(function () {
        var isSelected = false;
        $("input[name^=ids]").each(function () {
            if($(this).is(":checked")){
                isSelected = true;
            }
        });
        if(isSelected){
            $(".selectAll").attr('data-select',1);
            $(".selectAll").prop("checked",true);
        }else{
            $(".selectAll").attr('data-select',0);
            $(".selectAll").prop("checked",false);
        }
    });
});

function stringToArray(arr){
    return arr.split(',');
}

function isInArray(arr, val){
    var i, iLen;
    if(!(arr instanceof Array) || arr.length === 0){
        return false;
    }
    if(typeof Array.prototype.indexOf === 'function'){
        return !!~arr.indexOf(val)
    }
    for(i = 0, iLen = arr.length; i < iLen; i++){
        if(val === arr[i]){
            return true;
        }
    }
    return false;
}

//实时获取消息
setInterval (function () {
    $.post('/followup/Ajax/getNews',{},function (data) {
        if(data.code == 200)
        {
            if(data.num == 0){
                $('#newicon').find('sup').css('display', 'none');
            }else{
                $('#newicon').find('sup').css('display', 'block');
            }
        }
    },'json');
}, 100000000);