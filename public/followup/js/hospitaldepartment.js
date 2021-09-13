$("#hospital_id").select2();
$("#department_id").select2();
$("#followup_group_id").select2();
$("#patient_group_id").select2();
$("#hospital_id").change(function () {
    var dataList = [];
    $.ajax({
        type:"get",
        url:"/followup/ajax/getDepartment",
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
    $("#department_id").empty();
    $("#department_id").select2({
        data: dataList,
        placeholder:'请选择科室',//默认文字提示
        language: "zh-CN",//汉化
        allowClear: true//允许清空
    })
    $("#followup_group_id").empty();
    $("#followup_group_id").select2({
        data: [],
        placeholder:'请选择随访组',//默认文字提示
        language: "zh-CN",//汉化
        allowClear: true//允许清空
    })
    $("#patient_group_id").empty();
    $("#patient_group_id").select2({
        data: [],
        placeholder:'请选择患者分组',//默认文字提示
        language: "zh-CN",//汉化
        allowClear: true//允许清空
    })
});
$("#department_id").change(function () {
    if(!$("#department_id").val()) {
        $("#followup_group_id").empty();
        $("#patient_group_id").empty();
        return
    }
    $.ajax({
        type:"get",
        url:"/followup/ajax/getFollowupGroup",
        data:{
            department_id:$("#department_id").val(),
        },
        dataType:"json",
        async:false,
        contentType:"application/json",
        success:function(data){
            $("#followup_group_id").empty();
            $("#followup_group_id").select2({
                data: data,
                placeholder:'请选择随访组',//默认文字提示
                language: "zh-CN",//汉化
                allowClear: true//允许清空
            })
        },
        error:function(data){}
    });
});