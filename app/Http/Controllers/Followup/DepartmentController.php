<?php

namespace App\Http\Controllers\Followup;

use App\Http\Controllers\BackendController;
use App\Http\Logic\DepartmentLogic;
use App\Http\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends BackendController
{

    public function __construct()
    {
        parent::__construct();
        $this->logic = new DepartmentLogic();
    }

    public function index(Request $request)
    {
        $list = $this->logic->getList($request,$this->hospital_id,$this->department_id);
        $list->appends($_GET);
        return admin_view('department.index',compact('list'));
    }

    /**
     * 编辑、添加
     */
    public function edit(Department $info, Request $request){
        if($this->isPost()){
            $post = $request->all();
            Department::query()->where('id',$info->id)->update($post);
            $msg = [
                'code' => 200,
                'msg'  => '操作成功',
                'data' => [],
                'url'  => '/followup/department/index',
                'id'   => $info->id,
            ];

            return $this->ajaxReturnWithQuery($msg);
        }

        //获取负责人列表
        $this->getAdmins($info->hospital_id);

        return admin_view('department.edit')->with('info',$info);
    }


}