<?php

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of the routes that are handled
| by your application. Just tell Laravel the URIs it should respond
| to using a Closure or controller method. Build something great!
|
*/

Route::group(['middleware' => ['web']], function () {
    /*登陆*/
    Route::any('/login', ['uses' => 'LoginController@login']);
    /*登录注销*/
    Route::get('/logout', ['uses' => 'LoginController@logout']);
    /*验证码*/
    Route::get('/captcha', ['uses' => 'LoginController@captcha']);
    /* 后台首页 */
    Route::get('/index/dashboard', ['uses' => 'IndexController@dashboard']);
    Route::any('/password/reset', ['uses' => 'IndexController@passwordReset']);
    /*菜单*/
    Route::get('/menu/index',['uses' => 'MenuController@index']);
    Route::any('/menu/edit/{id?}',['uses' => 'MenuController@edit']);
    Route::get('/menu/drop/{ids}',['uses' => 'MenuController@drop']);
    Route::post('/menu/batchDrop',['uses' => 'MenuController@batchDrop']);

    /*管理员管理*/
    Route::get('/user/index',['uses' => 'UserController@index',]);
    Route::any('/user/add',['uses' => 'UserController@add','as'=>'user.add']);
    Route::any('/user/edit/{user}',['uses' => 'UserController@edit','as'=>'user.edit']);
    Route::post('/user/delete',['uses' => 'UserController@delete']);
    Route::get('/user/paswordReset/{id}',['uses' => 'UserController@paswordReset']);
    Route::get('/user/changeStatus/{id}',['uses' => 'UserController@changeStatus']);
    Route::any('/user/checkUsername',['uses' => 'UserController@checkUsername','as'=>'user.checkUsername']);
    Route::any('/user/checkUserRole',['uses' => 'UserController@checkUserRole','as'=>'user.checkUserRole']);
    Route::any('/user/checkToggle/{role}',['uses' => 'UserController@toggle','as'=>'user.toggle']);


    /*角色管理*/
    Route::get('/role/index',['uses' => 'RoleController@index']);
    Route::any('/role/edit/{id?}',['uses' => 'RoleController@edit']);
    Route::get('/role/drop/{ids}',['uses' => 'RoleController@drop']);
    Route::post('/role/batchDrop',['uses' => 'RoleController@batchDrop']);

    /*部门管理*/
    Route::get('/department/index',['uses' => 'DepartmentController@index']);
    Route::any('/department/edit/{info}',['uses' => 'DepartmentController@edit']);
    Route::any('/department/delete/{info}',['uses' => 'DepartmentController@delete']);

    /*随访组*/
    Route::get('/followupgroup/index',['uses' => 'FollowupGroupController@index']);
    Route::any('/followupgroup/adminlist/{info}',['uses' => 'FollowupGroupController@adminlist']);
    Route::any('/followupgroup/addadmin/{info}',['uses' => 'FollowupGroupController@addadmin','as'=>'group.addadmin']);
    Route::any('/followupgroup/add',['uses' => 'FollowupGroupController@add','as'=>'group.add']);
    Route::any('/followupgroup/edit/{info}',['uses' => 'FollowupGroupController@edit','as'=>'group.edit']);
    Route::any('/followupgroup/delete/{info}',['uses' => 'FollowupGroupController@delete']);
    Route::post('/followupgroup/batchDelete',['uses' => 'FollowupGroupController@batchDelete']);
    Route::any('/followupgroup/changeFollowupGroup',['uses' => 'FollowupGroupController@getChangeFollowupGroup']);
    Route::any('/followupgroup/checkName',['uses' => 'FollowupGroupController@checkName','as'=>'group.checkName']);
    Route::any('/followupgroup/chooseGroup',['uses' => 'FollowupGroupController@chooseGroup','as'=>'group.chooseGroup']);


    Route::any('/ajax/upload',['uses' => 'AjaxController@upload']);
    Route::any('/ajax/api',['uses' => 'AjaxController@api']);
    Route::any('/ajax/getHospitalWithPatient',['uses' => 'AjaxController@getHospitalWithPatient']);
    Route::any('/ajax/getDepartment',['uses' => 'AjaxController@getDepartment']);
    Route::any('/ajax/getDepartmentNotGroup',['uses' => 'AjaxController@getDepartmentNotGroup']);
    Route::any('/ajax/getFollowupGroup',['uses' => 'AjaxController@getFollowupGroup']);
    Route::any('/ajax/getPatientGroup',['uses' => 'AjaxController@getPatientGroup']);
    Route::any('/ajax/getAdmin',['uses' => 'AjaxController@getAdmin']);
    Route::any('/ajax/getplan',['uses' => 'AjaxController@getplan']);
    Route::any('/ajax/getGroupsByDepartment',['uses' => 'AjaxController@getGroupsByDepartment']);
    Route::any('/ajax/getPatientGroupForFenpai',['uses' => 'AjaxController@getPatientGroupForFenpai']);

    /*宣教模板*/
    Route::get('/mission/index',['uses' => 'MissionController@index',]);
    Route::any('/mission/edit/{id?}',['uses' => 'MissionController@edit',]);
    Route::get('/mission/drop/{id?}',['uses' => 'MissionController@drop',]);
    Route::post('/mission/getDisease',['uses' => 'MissionController@getDisease',]);
    Route::any('/mission/copy/{id?}',['uses' => 'MissionController@copy',]);

    /*题库*/
    Route::get('/question/index',['uses' => 'QuestionController@index',]);
    Route::any('/question/edit/{id?}',['uses' => 'QuestionController@edit',]);
    Route::get('/question/drop/{ids}',['uses' => 'QuestionController@drop']);
    Route::get('/question/detail/{info}',['uses' => 'QuestionController@detail','as'=>'question.detail']);
    Route::post('/question/getDisease',['uses' => 'QuestionController@getDisease',]);

    /*数据字典*/
    Route::get('/dict/index',['uses' => 'DictController@index']);
    Route::any('/dict/add',['uses' => 'DictController@add']);
    Route::any('/dict/edit/{id?}',['uses' => 'DictController@edit']);
    Route::get('/dict/drop/{ids}',['uses' => 'DictController@drop']);
    Route::post('/dict/batchDrop',['uses' => 'DictController@batchDrop']);

    /*随访模板*/
    Route::get('/followup/index',['uses' => 'FollowupController@index',]);
    Route::any('/followup/add',['uses' => 'FollowupController@add','as'=>'followup.add']);
    Route::any('/followup/edit/{info}',['uses' => 'FollowupController@edit','as'=>'followup.edit']);
    Route::any('/followup/copy/{info}',['uses' => 'FollowupController@copy','as'=>'followup.copy']);
    Route::any('/followup/question_select',['uses' => 'FollowupController@questionSelect',]);
    Route::any('/followup/add_question',['uses' => 'FollowupController@addQuestion',]);
    Route::post('/followup/getDisease',['uses' => 'FollowupController@getDisease',]);
    Route::get('/followup/drop/{id?}',['uses' => 'FollowupController@drop',]);
    Route::any('/followup/delete/{followup}',['uses' => 'FollowupController@delete','as'=>'followup.delete']);

    /*患者管理*/
    Route::get('/patient/index',['uses' => 'PatientController@index']);
    Route::any('/patient/edit/{id?}',['uses' => 'PatientController@edit']);
    Route::any('/patient/batchsendmessage',['uses' => 'PatientController@batchsendmessage']); //群发留言
    Route::any('/patient/batchaddfollowupgroup',['uses' => 'PatientController@batchaddfollowupgroup']); //批量加入随访组
    Route::any('/patient/addfollowupgroup',['uses' => 'PatientController@addfollowupgroup']); //加入随访组
    Route::get('/patient/followupgrouplist',['uses' => 'PatientController@followupgrouplist']); //随访组列表
    Route::any('/patient/addxuanjiaotask',['uses' => 'PatientController@addxuanjiaotask']); //增加宣教任务
    Route::get('/patient/deletepatientplan',['uses' => 'PatientController@deletepatientplan']); //删除任务
    Route::get('/patient/xuanjiaodetail',['uses' => 'PatientController@xuanjiaodetail']); //宣教详情


    /*计划制定*/
    Route::get('/plan/index',['uses' => 'PlanController@index',]);
    Route::get('/plan/editStatusStop/{id?}',['uses' => 'PlanController@editStatusStop',]);
    Route::get('/plan/editStatusStart/{id?}',['uses' => 'PlanController@editStatusStart',]);
    Route::any('/plan/edit/{id?}',['uses' => 'PlanController@edit',]);
    Route::get('/plan/add_template',['uses' => 'PlanController@addTemplate',]);
    Route::post('/plan/getDisease',['uses' => 'PlanController@getDisease',]);
    Route::get('/plan/template',['uses' => 'PlanController@templateDetail',]);
    Route::get('/plan/edit_template',['uses' => 'PlanController@editTemplate',]);

    /*自定义患者分组*/
    Route::get('/patientgroup/index',['uses' => 'PatientGroupController@index']);
    Route::any('/patientgroup/addpatient',['uses' => 'PatientGroupController@addpatient']);
    Route::any('/patientgroup/edit/{id?}',['uses' => 'PatientGroupController@edit']);
    Route::get('/patientgroup/drop/{ids}',['uses' => 'PatientGroupController@drop']);
    Route::post('/patientgroup/batchDrop',['uses' => 'PatientGroupController@batchDrop']);

    Route::get('/patient_plan/index',['uses' => 'PatientPlanController@index',]);
    Route::any('/patient_plan/edit/{plan}',['uses' => 'PatientPlanController@edit',]);
    Route::post('/ajax/getNoPlanPatient',['uses' => 'PatientPlanController@getNoPlanPatient',]);
    Route::any('/patient_plan/detail',['uses' => 'PatientPlanController@detail',]);


    Route::get('/charts/charts_by_department',['uses' => 'ChartsController@chartsByDepartment',]);
    Route::get('/charts/charts_by_admin_id',['uses' => 'ChartsController@chartsByAdminId',]);


    # ------------------ 病案查看 ------------------------
    Route::get('/patient/medicalrecord',['uses' => 'MedicalPersonalController@index']);
    Route::get('/patient/gettizheng',['uses' => 'MedicalPersonalController@gettizheng']);


    # ------------------ 病案查看（日历） ------------------------
    Route::get('/medical/record',['uses' => 'MedicalController@index','as'=>'medical.record']);
    Route::get('/patient/detail/{patient}',['uses' => 'MedicalController@detail','as'=>'patient.detail']);
    Route::any('/medical/edit/{patient}',['uses' => 'MedicalController@edit','as'=>'medical.edit']);
    Route::any('/schedule/add/{patient}',['uses' => 'ScheduleController@add','as'=>'schedule.add']);
    Route::any('/schedule/batch_change/{patient}',['uses' => 'ScheduleController@batch','as'=>'schedule.batch_change']);
    Route::get('/schedule/show/{patient_plan}',['uses' => 'ScheduleController@show','as'=>'schedule.show']);
    Route::any('/schedule/change_group/{patient}',['uses' => 'ScheduleController@changeGroup','as'=>'schedule.change_group']);
    Route::any('/schedule/change_mode/{patient_plan}',['uses' => 'ScheduleController@changeMode','as'=>'schedule.change_mode']);
    Route::any('/schedule/change_time/{patient_plan}',['uses' => 'ScheduleController@changeTime','as'=>'schedule.change_time']);
    Route::any('/schedule/result/{patient_plan}',['uses' => 'ScheduleController@result','as'=>'schedule.result']);
    Route::any('/schedule/delete/{patient_plan}',['uses' => 'ScheduleController@delete','as'=>'schedule.delete']);
    Route::any('/schedule/answer/{patient_plan}',['uses' => 'ScheduleController@answer','as'=>'schedule.answer']);
    Route::any('/schedule/again_remind/{patient_plan}',['uses' => 'ScheduleController@againRemind','as'=>'schedule.again_remind']);
    Route::post('/medical/detail_other',['uses' => 'MedicalController@detail_other']);
    Route::post('/medical/detail_iframe/{patient}',['uses' => 'MedicalController@detail_iframe']);


    /*随访统计*/
    //随访记录统计
    Route::any('/record/statisticslist',['uses' => 'RecordController@statisticslist']);

    //已发生的随访统计
    Route::get('/record/already_statistics',['uses' => 'RecordController@alreadyStatistics','as'=>'record.alreadyStatistics']);

    //未开始的随访统计
    Route::get('/record/nostart_statistics',['uses' => 'RecordController@nostartStatistics','as'=>'record.nostartStatistics']);

    //统计列表
    Route::get('/record/totalPatientList',['uses' => 'RecordController@totalPatientList','as'=>'record.totalPatientList']);

    # ------------------ 消息 ------------------------
    Route::get('/news/index', ['uses' => 'NewsController@index']);
    Route::post('/Ajax/newsRead', ['uses' => 'AjaxController@newsRead']);
    Route::post('/Ajax/newsReadAgin', ['uses' => 'AjaxController@newsReadAgin']);
    Route::post('/Ajax/getNews', ['uses' => 'AjaxController@getNews']);

    # ------------------ 随访结果统计 ------------------------
    Route::any('/schedule_result/statistics',['uses' => 'ScheduleResultController@index']);

    # ------------------ 医院管理 ------------------------
    Route::get('/hospital/index',['uses' => 'HospitalController@index']);
    Route::any('/hospital/add',['uses' => 'HospitalController@add']);
    Route::any('/hospital/edit/{info}',['uses' => 'HospitalController@edit']);
    Route::get('/hospital/drop/{ids}',['uses' => 'HospitalController@drop']);
    Route::post('/hospital/batchDrop',['uses' => 'HospitalController@batchDrop']);

});