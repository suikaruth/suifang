<?php

namespace App\Http\Controllers\Followup;

use App\Http\Controllers\BackendController;
use App\Http\Models\Admin;
use App\Http\Models\Department;
use App\Http\Models\Hospital;
use Illuminate\Http\Request;
use App\Http\Logic\AdminLogic;

class UserController extends BackendController
{
    /**
     * constructer.
     *
     * @param AdminLogic $userLogic
     */
    public function __construct()
    {
        parent::__construct();
        $this->logic = new AdminLogic();
        $this->model = new Admin();
    }

    public function index(Request $request)
    {
        $users = $this->logic->getList($request);
        $users->appends($_GET);
        $hospitals = $this->getHospitals();
        $deps = ($request->hospital_id??'')?$this->getDepartments($request->hospital_id):[];
        return admin_view('user.index', compact('users','hospitals','deps'));
    }

    /**
     * 添加
     */
    public function add(Request $request)
    {
        if ($this->isPost()) {
            $post = $request->all();
            $post['password'] = 'a123456';
            $user = Admin::create($post);
            //更新用户关联数据
            $user->group()->sync($post['followup_group_id']);
            $user->role()->sync($post['role_id']);

            $msg = [
                'code' => 200,
                'msg'  => '操作成功',
                'data' => [],
                'url'  => '/followup/user/index',
                'id'   => $user->id,
            ];
            return $this->ajaxReturnWithQuery($msg);
        }

        $this->getRoles();
        return admin_view('user.add');
    }

    /**
     * 编辑
     */
    public function edit(Admin $user,Request $request)
    {
        if ($this->isPost()) {
            $post = $request->all();
            $user->update($post);
            //更新用户关联数据
            $user->group()->sync($post['followup_group_id']);
            $user->role()->sync($post['role_id']);
            $msg = [
                'code' => 200,
                'msg'  => '操作成功',
                'data' => [],
                'url'  => '/followup/user/index',
                'id'   => $user->id,
            ];
            return $this->ajaxReturnWithQuery($msg);
        }

        $this->getRoles();
        $hospitals = $this->getHospitals();
        $deps = $this->getDepartments($user->hospital_id);
        return admin_view('user.edit',compact('user','hospitals','deps'));
    }

    /**
     * 校验用户名
     */
    public function checkUsername(Request $request)
    {
        $post = $request->all();
        $id = $post['id'];
        //判断用户名是否存在
        $adminModel = new Admin();
        if ($id > 0) {
            $count = $adminModel->getCount(['user_number' => $post['user_number'], ['id', '<>', $id]]);
        } else {
            $count = $adminModel->getCount(['user_number' => $post['user_number']]);
        }

        if ($count > 0) {
            return $this->ajaxReturn(['error' => '用户名已存在']);
        } else {
            return $this->ajaxReturn(['ok' => '检查通过']);
        }
    }

    /**
     * 密码重置
     * @param Request $request
     */
    public function paswordReset(Request $request, $id)
    {
        $data = [];
        $data['password'] = 'a123456';
        $data['id'] = $id;
        $msg = $this->logic->edit($data);
        return $this->ajaxReturn($msg);
    }

    /**
     * 启用、禁用
     * @param Request $request
     */
    public function changeStatus(Request $request, $id)
    {
        $data = [];
        $data['id'] = $id;
        $info = $this->logic->getInfo($id);
        if ($info['status'] == 1) {
            $data['status'] = 2;
        } elseif ($info['status'] == 2) {
            $data['status'] = 1;
        }
        $msg = $this->logic->edit($data);
        return $this->ajaxReturn($msg);
    }

    /**
     * 获取所有医院数据
     * @return Hospital[]|\Illuminate\Database\Eloquent\Collection
     */
    public function getHospitals()
    {
       return Hospital::where('is_del',0)->get();
    }

    /**
     * 获取所有科室数据
     * @param string $hospital_id
     * @return array|\Illuminate\Database\Concerns\BuildsQueries[]|\Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection
     */
    public function getDepartments($hospital_id = '')
    {
        return Department::query()
            ->when($hospital_id, function ($query) use ($hospital_id){
                return $query->where('hospital_id', $hospital_id);
            })
            ->get();
    }
}