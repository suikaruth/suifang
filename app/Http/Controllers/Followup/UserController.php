<?php

namespace App\Http\Controllers\Followup;

use App\Http\Controllers\BackendController;
use App\Http\Models\Admin;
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
        $where = [];
        $where[] = ['id', '>', 1];
        if ($this->admin_id != 1) {
            $where['hospital_id'] = $this->hospital_id;
        } elseif ($request->input('hospital_id')) {
            $where['hospital_id'] = $request->input('hospital_id');
        }

        $name = $request->input('name');
        $department_id = $request->input('department_id');
        if ($name) {
            $where[] = ['username', 'like', "%" . $name . "%"];
        }

        if ($department_id) {
            $where[] = ['department_id', '=', $department_id];
        } else {
            if ($this->department_id)
                $where['department_id'] = $this->department_id;
        }

        $users = $this->logic->getList($request);
        $this->getDeps();
        $users->appends($_GET);

        return admin_view('user.index', compact('users'));
    }

    /**
     * 编辑、添加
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
     * 编辑、添加
     */
    public function edit(Request $request, $id = 0)
    {
        if ($this->isPost()) {
            $post = $request->all();

            dd($post);

            $id = $post['id'];
            //判断用户名是否存在
            $adminModel = new Admin();
            if ($id > 0) {
                $count = $adminModel->getCount(['user_number' => $post['user_number'], ['id', '<>', $id]]);
            } else {
                $count = $adminModel->getCount(['user_number' => $post['user_number']]);
            }
            if ($post['checkUsername'] == 1) { //ajax检查用户名
                if ($count > 0) {
                    return $this->ajaxReturn(['error' => '用户名已存在']);
                } else {
                    return $this->ajaxReturn(['ok' => '检查通过']);
                }
            }
            if ($count > 0) {
                return $this->ajaxReturn(['code' => 100, 'msg' => '用户名已存在']);
            }
            if (intval($id) == 0) {
                $post['password'] = 'a123456';
            }
            if ($this->admin_id != 1) {
                $post['hospital_id'] = $this->hospital_id;
            }

            $msg = $this->logic->edit($post);
            $msg['url'] = '/followup/user/index';
            return $this->ajaxReturnWithQuery($msg);
        }
        $info = $this->logic->getInfo($id);

        $this->getRoles();
        $this->assign('mp_status', $this->model->mp_status);
        $this->getDeps($info->hospital_id);
        return admin_view('user.edit')->with('user', $info);
    }

    /**
     * 编辑、添加
     */
    public function checkUsername(Request $request, $id = 0)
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
}