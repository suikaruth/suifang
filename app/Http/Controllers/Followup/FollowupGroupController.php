<?php

namespace App\Http\Controllers\Followup;

use App\Http\Controllers\BackendController;
use App\Http\Logic\AdminLogic;
use App\Http\Logic\FollowupGroupLogic;
use App\Http\Models\FollowupGroup;
use App\Http\Models\FollowupGroupAdmin;
use App\Http\Models\PatientGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FollowupGroupController extends BackendController
{
    protected $logic;

    public function __construct()
    {
        parent::__construct();
        $this->logic = new FollowupGroupLogic();
    }

    /**
     * 列表
     */
    public function index(Request $request)
    {
        $list = $this->logic->getList($request,$this->hospital_id);

        foreach ($list as &$v){
            $hospitals = $v->departments->pluck('hospital')->pluck('hospital_name')->unique()->toArray();
            $v['hospital_name'] = implode('<br>',$hospitals);
            $v['department_name'] = implode('<br>',$v->departments->pluck('name')->toArray());
        }
        unset($v);

        $list->appends($_GET);
        $dn = true;
        return admin_view('followupgroup.index', compact('list','dn'));
    }

    /**
     * 添加
     */
    public function add(Request $request)
    {
        if ($this->isPost()) {
            $post = $request->all();

            $group = DB::transaction(function () use ($post) {

                $post['admin_id'] = $this->admin_id;
                $group = FollowupGroup::create($post);
                if($post['depart_ids']){
                    $group->departments()->sync(array_unique($post['depart_ids']));
                }

                return $group;

            });

            $msg = [
                'code' => 200,
                'msg'  => '操作成功',
                'data' => [],
                'url'  => '/followup/followupgroup/index',
                'id'   => $group->id,
            ];
            return $this->ajaxReturnWithQuery($msg);

        }

        $hospitals = $this->getHospitals();
        return admin_view('followupgroup.add',compact('hospitals'));
    }

    /**
     * 编辑
     */
    public function edit(FollowupGroup $info,Request $request)
    {
        if ($this->isPost()) {
            $post = $request->all();

            $group = DB::transaction(function () use ($post,$info) {

                $post['admin_id'] = $this->admin_id;
                $info->update($post);
                if($post['depart_ids']){
                    $info->departments()->sync(array_unique($post['depart_ids']));
                }else{
                    $info->departments()->detach();
                }
                return $info;
            });

            $msg = [
                'code' => 200,
                'msg'  => '操作成功',
                'data' => [],
                'url'  => '/followup/followupgroup/index',
                'id'   => $group->id,
            ];
            return $this->ajaxReturnWithQuery($msg);
        }

        $hospitals = $this->getHospitals();

        return admin_view('followupgroup.edit',compact('info','hospitals'));
    }

    /**
     * 校验随访组名
     */
    public function checkName(Request $request)
    {
        $post = $request->all();

        //判断用户名是否存在
        $model = new FollowupGroup();
        $count = $model->getCount(['name' => $post['name']]);

        if ($count > 0) {
            return $this->ajaxReturn(['error' => '用户名已存在']);
        } else {
            return $this->ajaxReturn(['ok' => '检查通过']);
        }
    }

    /**
     * 增加随访组成员
     */
    public function addadmin(FollowupGroup $info,Request $request)
    {
        if ($this->isPost()) {
            $post = $request->all();
            $info->admins()->sync($post['admin_ids']);
            return $this->ajaxReturn(['code' => 200, 'msg' => '操作成功']);
        }

        $admins = $info->admins;
        return admin_view('followupgroup.addadmin',compact('info','admins'));
    }

    /**
     * 获取用户数据
     */
    public function adminlist(FollowupGroup $info,Request $request)
    {
        $hospitals = $this->getHospitals();
        $logic = new AdminLogic();

        if($this->is_except_role){
            $list = $logic->getAllList($request);
        }else{
            $list = $logic->getList($request,$this->hospital_id);
        }

        $list->appends($_GET);
        //已在随访组的用户id
        $admin_ids = $info->admins->isNotEmpty()?$info->admins->pluck('id')->toArray():[];
        $deps = ($request->hospital_id??'')?$this->getDepartments($request->hospital_id):[];
        return admin_view('followupgroup.adminlist', compact('info','list','hospitals','deps','admin_ids'));
    }

    /**
     * 软删除
     * @param $ids
     */
    public function delete(FollowupGroup $info,Request $request)
    {
        DB::transaction(function () use ($info) {

            $info->doDelete(['id' => $info->id]);

            //同步删除患者分组
            $patientgroupModel = new PatientGroup();
            $patientgroupModel->where(['followup_group_id' => $info->id])->update(['is_del' => 1]);

        });

        $msg = [
            'code' => 200,
            'msg'  => '操作成功',
            'data' => [],
            'url'  => '/followup/'.CONTROLLER_NAME.'/index',
            'id'   => $info->id,
        ];

        return $this->ajaxReturn($msg);
    }

    /**
     * 批量删除
     * @param $ids
     */
    public function batchDelete(Request $request)
    {

        $ids = $request->input('ids');

        DB::transaction(function () use ($ids) {

            FollowupGroup::query()->whereIn('id',$ids)->delete();

            //同步删除患者分组
            $patientgroupModel = new PatientGroup();
            $patientgroupModel->whereIn('followup_group_id',$ids)->update(['is_del' => 1]);

        });

        $msg = [
            'code' => 200,
            'msg'  => '操作成功',
            'data' => [],
            'url'  => '/followup/'.CONTROLLER_NAME.'/index',
            'id'   => '',
        ];

        return $this->ajaxReturn($msg);
    }


    /**
     * 切换登录用户的随访组
     * @param Request $request
     * @return mixed
     */
    public function getChangeFollowupGroup(Request $request)
    {
        if ($this->isPost()) {
            currentGroup()->chose($request->id);

            $msg['url'] = $request->current_url;
            if (str_contains($request->current_url, 'followupgroup/changeFollowupGroup')) {
                $msg['url'] = '/followup/medical/record';
            }

            return $this->ajaxReturn($msg);
        }

        return admin_view('followupgroup.change_group');

    }



    /**
     * 医院、科室筛选随访组
     * 患者分组、计划 只和随访组相关
     * @param Request $request
     * @return mixed
     */
    public function chooseGroup(Request $request)
    {

        if ($this->isAjax()) {
            $hospital_id = $request->hospital_id??'';
            $department_id = $request->department_id??'';
            $group_id = [];
            if($hospital_id){
                $groups = getGroupsByHospital($hospital_id);
                $group_id = $groups->pluck('followup_group_id')->unique()->all();
            }

            if($department_id){
                $groups = getGroupsByDepartment($department_id);
                $group_id = $groups->pluck('id')->unique()->all();
            }

            $msg = [
                'code' => 200,
                'msg'  => '操作成功',
                'data' => $group_id,
            ];

            return $this->ajaxReturn($msg);
        }

        return admin_view('followupgroup.choose_group');

    }


}