/**
 * Created by alan on 2018/11/30.
 */
$("#hospital_id").change(function () {
    var dataList = [];
    $.ajax({
        type:"get",
        url:"/followup/ajax/getFollowupGroup",
        data:{
            hospital_id:$("#hospital_id").val(),
        },
        dataType:"json",
        async:false,
        contentType:"application/json",
        success:function(data){
            dataList = data;
        },
        error:function(data){

        }
    });
    $("#followup_group_id").empty();
    $("#followup_group_id").select2({
        data: dataList,
        placeholder:'请选择随访组',//默认文字提示
        language: "zh-CN",//汉化
        allowClear: true//允许清空
    })
});