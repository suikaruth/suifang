<?php

namespace App\Http\Controllers\Followup;

use App\Http\Controllers\BackendController;
use App\Http\Models\Admin;
use App\Http\Models\Role;
use Illuminate\Http\Request;
use App\Http\Logic\AdminLogic;
use Illuminate\Support\Facades\DB;

class UserController extends BackendController
{
    private $logic;
    /**
     * constructer.
     *
     * @param AdminLogic $userLogic
     */
    public function __construct()
    {
        parent::__construct();
        $this->logic = new AdminLogic();
    }

    public function index(Request $request)
    {
        if($this->is_except_role){
            $users = $this->logic->getAllList($request);
        }else{
            $users = $this->logic->getList($request,$this->hospital_id);
        }
        $users->appends($_GET);
        return admin_view('user.index', compact('users'));
    }

    /**
     * 添加
     */
    public function add(Request $request)
    {
        if ($this->isPost()) {
            $post = $request->all();
            $post['password'] = 'a123456';
            $post['hospital_id'] = $post['hospital_id']??0;
            $post['department_id'] = $post['department_id']??'';
            $user = Admin::create($post);
            //更新用户关联数据
            $user->group()->sync($post['followup_group_id']);
            $user->role()->sync($post['role_id']);
            $user->hospitals()->sync($post['admin_hospital']);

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
        $allhospitals = $this->getAllHospitals();
        $allgroups = $this->getAllGroups();

        return admin_view('user.add', compact('allhospitals','allgroups'));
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
            $user->hospitals()->sync($post['admin_hospital']);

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
        $allhospitals = $this->getAllHospitals();
        $allgroups = $this->getAllGroups();

        return admin_view('user.edit',compact('user','allhospitals','allgroups'));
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
     * 根据角色判断 绑定医院数据还是随访组数据
     */
    public function toggle(Role $role,Request $request)
    {
        return $this->ajaxReturn(['code'=>200,'data'=>$role]);
    }


    /**
     * 校验用户角色数据
     */
    public function checkUserRole(Request $request)
    {
        $role = $request->role;
        $hospital_id = $request->hospital_id;
        $group_id = $request->group_id;
        //查询医院权限角色数据
        $all_role = Role::query()->where('id',$role)->get();

        $group_count = $all_role->where('type',1)->count();
        $hospital_count = $all_role->where('type',2)->count();

        if ($hospital_count > 0 && $group_count > 0) {
            return $this->ajaxReturn(['code'=>100,'msg'=>'请选择相同数据权限的角色']);
        }

        //modify by Hex@2022-09-05 for超级管理员除外 可不选医院
        if($hospital_count > 0 && !$hospital_id
            && !isExceptRole($all_role->pluck('name')->toArray())
        ){
            return $this->ajaxReturn(['code'=>100,'msg'=>'请选择医院权限数据']);
        }

//        if($group_count > 0 && !$group_id)
//        {
//            return $this->ajaxReturn(['code'=>100,'msg'=>'请选择随访组权限数据']);
//        }

        return $this->ajaxReturn(['code'=>200]);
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
     * 软删除
     * @param $ids
     */
    public function delete(Request $request)
    {
        $ids = $request->input('ids');
        $ids = is_array($ids) ? $ids : [$ids];

        Admin::query()->whereIn('id',$ids)->update(['is_del' => 1]);

        $msg = [
            'code' => 200,
            'msg'  => '操作成功',
            'data' => [],
            'url'  => '/followup/'.CONTROLLER_NAME.'/index',
            'id'   => '',
        ];

        return $this->ajaxReturn($msg);
    }

}