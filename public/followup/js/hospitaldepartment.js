/**
 * 随访组、医院、科室、患者分组联动
 */
$(function () {

    if ($("#hospital_id").length > 0) {
        $("#hospital_id").select2();
    }

    if ($("#department_id").length > 0) {
        $("#department_id").select2();
    }

    if ($("#followup_group_id").length > 0) {
        $("#followup_group_id").select2();
    }

    if ($("#patient_group_id").length > 0) {
        $("#patient_group_id").select2();
    }

    // $("#followup_group_id").change(function () {
    //     if (!$("#followup_group_id").val()) {
    //         $("#hospital_id").empty();
    //         $("#department_id").empty();
    //         $("#patient_group_id").empty();
    //         return;
    //     }
    //     var hospitalList = [];
    //     var patientGroupList = [];
    //     $.ajax({
    //         type: "get",
    //         url: "/followup/ajax/getHospitalWithPatient",
    //         data: {
    //             followup_group_id: $("#followup_group_id").val(),
    //         },
    //         dataType: "json",
    //         async: false,
    //         contentType: "application/json",
    //         success: function (data) {
    //             hospitalList = data.hospitalList;
    //             patientGroupList = data.patientGroupList;
    //         },
    //         error: function (data) {
    //         }
    //     });
    //     $("#hospital_id").empty();
    //     $("#hospital_id").select2({
    //         data: hospitalList,
    //         placeholder: '请选择医院',
    //         language: "zh-CN",
    //         allowClear: true
    //     })
    //     $("#patient_group_id").empty();
    //     $("#patient_group_id").select2({
    //         data: patientGroupList,
    //         placeholder: '请选择患者分组',
    //         language: "zh-CN",
    //         allowClear: true
    //     })
    //     $("#department_id").empty();
    //     $("#department_id").select2({
    //         data: [],
    //         placeholder: '请选择科室',
    //         language: "zh-CN",
    //         allowClear: true
    //     })
    // });

    $("#hospital_id").change(function () {

        if (!$("#hospital_id").val()) {
            $("#department_id").empty();
            return;
        }

        var dataList = [];
        $.ajax({
            type: "get",
            url: "/followup/ajax/getDepartmentNotGroup",
            data: {
                hospital_id: $("#hospital_id").val(),
            },
            dataType: "json",
            async: false,
            contentType: "application/json",
            success: function (data) {
                dataList = data;
            },
            error: function (data) {

            }
        });
        $("#department_id").empty();
        $("#department_id").select2({
            data: dataList,
            placeholder: '请选择科室',
            language: "zh-CN",
            allowClear: true
        })
    });


    $("#followup_group_id").change(function () {
        if (!$("#followup_group_id").val()) {
            $("#patient_group_id").empty();
            return;
        }
        var patientGroupList = [];
        $.ajax({
            type: "get",
            url: "/followup/ajax/getPatientGroup",
            data: {
                followup_group_id: $("#followup_group_id").val(),
            },
            dataType: "json",
            async: false,
            contentType: "application/json",
            success: function (data) {
                dataList = data;
            },
            error: function (data) {
            }
        });
        $("#patient_group_id").empty();
        $("#patient_group_id").select2({
            data: dataList,
            placeholder: '请选择患者分组',
            language: "zh-CN",
            allowClear: true
        })
    });


    if ($("#group_hospital_id").length > 0) {
        $("#group_hospital_id").select2();
    }

    if ($("#group_department_id").length > 0) {
        $("#group_department_id").select2();
    }

    if ($("#followup_group_id_without").length > 0) {
        $("#followup_group_id_without").select2();
    }

    $("#group_hospital_id").change(function () {

        if (!$("#group_hospital_id").val()) {
            $("#group_department_id").empty();
            $("#followup_group_id_without").empty();
            $("#patient_group_id").empty();
            return;
        }

        var dataList = [];
        $.ajax({
            type: "get",
            url: "/followup/ajax/getDepartmentNotGroup",
            data: {
                hospital_id: $("#group_hospital_id").val(),
            },
            dataType: "json",
            async: false,
            contentType: "application/json",
            success: function (data) {
                dataList = data;
            },
            error: function (data) {

            }
        });
        $("#group_department_id").empty();
        $("#group_department_id").select2({
            data: dataList,
            placeholder: '请选择随访组科室',
            language: "zh-CN",
            allowClear: true
        })

        $("#followup_group_id_without").empty();
        $("#followup_group_id_without").select2({
            data: [],
            placeholder: '请选择随访组',
            language: "zh-CN",
            allowClear: true
        })

        $("#patient_group_id").empty();
        $("#patient_group_id").select2({
            data: [],
            placeholder: '请选择患者分组',
            language: "zh-CN",
            allowClear: true
        })

    });


    $("#group_department_id").change(function () {

        if (!$("#group_department_id").val()) {
            $("#followup_group_id_without").empty();
            $("#patient_group_id").empty();
            return;
        }

        var dataList = [];
        $.ajax({
            type: "get",
            url: "/followup/ajax/getGroupsByDepartment",
            data: {
                department_id: $("#group_department_id").val(),
            },
            dataType: "json",
            async: false,
            contentType: "application/json",
            success: function (data) {
                dataList = data;
            },
            error: function (data) {

            }
        });
        $("#followup_group_id_without").empty();
        $("#followup_group_id_without").select2({
            data: dataList,
            placeholder: '请选择随访组',
            language: "zh-CN",
            allowClear: true
        })

        $("#patient_group_id").empty();
        $("#patient_group_id").select2({
            data: [],
            placeholder: '请选择患者分组',
            language: "zh-CN",
            allowClear: true
        })
    });


    $("#followup_group_id_without").change(function () {
        if (!$("#followup_group_id_without").val()) {
            $("#patient_group_id").empty();
            return;
        }
        var dataList = [];
        $.ajax({
            type: "get",
            // url: "/followup/ajax/getPatientGroupForFenpai",
            url: "/followup/ajax/getPatientGroup",
            data: {
                // hospital_id: $("#group_hospital_id").val(),
                // department_id: $("#group_department_id").val(),
                followup_group_id: $("#followup_group_id_without").val(),
            },
            dataType: "json",
            async: false,
            contentType: "application/json",
            success: function (data) {
                dataList = data;
            },
            error: function (data) {
            }
        });
        $("#patient_group_id").empty();
        $("#patient_group_id").select2({
            data: dataList,
            placeholder: '请选择患者分组',
            language: "zh-CN",
            allowClear: true
        })
    });



    $(document).on('click', '.check-group', function() {
        layer.open({
            type: 2,
            btn: ['确定'],
            yes: function (index, layero) {
                var group = $(layero).find("iframe")[0].contentWindow.getGroup();
                if( group.id == undefined){
                    parent.layer.msg('请选择随访组');
                }else{
                    layer.close(index);
                    $('.followup_group_id').val(group.id);
                    $('.followup_group_name').val(group.name);
                    parent.getPatientGroup(group.id);
                }

            },
            title: '选择随访组',
            area: ['55%', '65%'],
            content: $(this).data('url'),
            skin: 'layui-layer-demo',
            maxmin: false,
            shade: 0.1,
            shadeClose:true,
        });
    });

});
