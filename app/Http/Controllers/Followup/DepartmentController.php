<?php

namespace App\Http\Controllers\Followup;

use App\Http\Controllers\BackendController;
use App\Http\Logic\DepartmentLogic;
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
    public function edit(Request $request,$id = 0){
        if($this->isPost()){
            $post = $request->all();
            $msg = $this->logic->edit($post);
            $msg['url'] = '/followup/department/index';
            return $this->ajaxReturnWithQuery($msg);
        }
        $info = $this->logic->getInfo($id);

        //获取负责人列表
        $this->getAdmins($info->hospital_id);

        return admin_view('department.edit')->with('info',$info);
    }


}