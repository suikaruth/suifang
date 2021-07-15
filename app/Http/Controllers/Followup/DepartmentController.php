<?php

namespace App\Http\Controllers\Followup;

use App\Http\Controllers\BackendController;
use App\Http\Logic\DepartmentLogic;
use App\Http\Models\Department;
use Illuminate\Http\Request;


class DepartmentController extends BackendController
{
    /**
     * constructer.
     *
     */
    public function __construct()
    {
        parent::__construct();
        $this->logic = new DepartmentLogic();
        $this->model = new Department();
    }

    public function index(Request $request)
    {
        $where = [];
        if ($this->admin_id != 1){
            $where['hospital_id'] = $this->hospital_id;
            if($this->department_id)
                $where['depart_id'] = $this->department_id;
        }elseif($request->input('hospital_id')){
            $where['hospital_id'] = $request->input('hospital_id');
        }

        $name = $request->input('name');
        if ($name){
            $where[] = ['name','like','%'.$name.'%'];
        }

        $list = $this->logic->getList($where);

        return admin_view('department.index',compact('list'));
    }

    /**
     * 编辑、添加
     */
    public function edit(Request $request,$id = 0){
        if($this->isPost()){
            $post = $request->all();
            if ($this->admin_id != 1){
                $post['hospital_id'] = $this->hospital_id;
            }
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