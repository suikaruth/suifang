<?php

namespace App\Http\Controllers;

use App\Http\Models\Admin;
use App\Http\Models\Department;
use App\Http\Models\Followup;
use App\Http\Models\Dict;
use App\Http\Models\FollowupGroup;
use App\Http\Models\Hospital;
use App\Http\Models\Mission;
use App\Http\Models\PatientGroup;
use App\Http\Models\Plan;
use App\Http\Models\Role;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BackendController extends Controller
{
    use AuthorizesRequests, DispatchesJobs;

    protected $admin_user;
    protected $admin_id;
    protected $http_domain;
    protected $pageSize;
    protected $admin_role;
    protected $is_admin;
    protected $is_except_role;
    protected $is_hospital;
    protected $is_group;
    protected $hospital_id;
    protected $department_id;
    protected $group_ids;
    protected $followup_group_id;
    protected $init_hospital_ids;


    public function __construct()
    {
        parent::__construct();
        $this->middleware('admin.auth');
        $this->middleware('beforeAnyDbQuery');
        $this->assign('get', $_GET);
        $this->middleware(function ($request, $next) {
            $this->admin_user = Auth::guard('admin')->user();
            $this->admin_id = Auth::id();
            view()->share('admin_id', $this->admin_id);
            $this->http_domain = env('API_URL');
            $this->pageSize = 20;

            $this->admin_role = $this->admin_user->role->isNotEmpty() ? $this->admin_user->role->pluck('type', 'name')->toArray() : [];
            $this->is_admin = in_array('超级管理员', array_keys($this->admin_role))?true:false;
            $this->is_except_role = isExceptRole(array_keys($this->admin_role));

            view()->share('admin_role', $this->admin_role);
            view()->share('is_admin', $this->is_admin);

            /**
             * modify by Hex@20220914 for 下拉框 医院、随访组数据逻辑
             * 1、超级管理员返回所有医院、所有随访组
             * 2、卫健委返回所有医院、所有随访组
             * 3、医院管理员返回医院权限数据、医院权限下的随访组
             * 4、随访组返回随访组绑定的医院
             */
            $this->init_hospital_ids = [];
            $this->group_ids = [];

            if($this->is_except_role){

                $select_group_admin = $this->getGroups();

                $this->group_ids = $select_group_admin->pluck('id')->toArray();

            }else{

                $this->is_hospital = in_array(Role::TYPE_HOSPITAL, $this->admin_role);
                if ($this->is_hospital) {

                    //用户绑定的医院数据、科室数据、随访组数据
                    $original_admin =  Admin::query()->with('hospitals.groups')->find($this->admin_id);

                    $this->init_hospital_ids = $original_admin->hospitals->pluck('id')->unique()->all();

                    $original_groups = $original_admin->hospitals->pluck('groups')->collapse();

                    $this->group_ids = $original_groups->pluck('followup_group_id')->unique()->all();

                    $select_group_admin = $this->getGroups();

                }

                $this->is_group = in_array(Role::TYPE_GROUP, $this->admin_role);
                if ($this->is_group) {

                    //用户绑定的随访组
                    $this->group_ids = $this->admin_user->group->pluck('id')->toArray();

                    $select_group_admin = $this->getGroups();

                    //随访组下的医院
                    $init_hospitals = $select_group_admin->pluck('departments')->collapse();
                    $this->init_hospital_ids = $init_hospitals->pluck('hospital_id')->unique()->all();

                }

            }

            //随访组下的患者用户分组
            $patientgroups = $select_group_admin->pluck('patientGroup')->collapse();
            view()->share('patientgroups', $patientgroups?$patientgroups->toArray():[]);

            view()->share('select_group_admin', $select_group_admin);

            //获取最终的医院数据
            $hospitals = $this->getHospitals();

            view()->share('hospitals', $hospitals);

            //where筛选条件中的医院或科室数据 默认返回用户对应权限下的医院数据
            $this->hospital_id = $this->department_id = [];

            $this->hospital_id = $hospitals->pluck('id')->toArray();

            if ($_REQUEST['hospital_id'] ?? '') {
                $this->hospital_id = [$_REQUEST['hospital_id']];
            }

            //获取医院下的科室数据
            $this->getDeps();

            if ($_REQUEST['department_id'] ?? '') {
                $this->department_id = [$_REQUEST['department_id']];
            }

            return $next($request);
        });
    }

    /**
     * 获取随访组数据
     */
    public function getGroups()
    {
        return FollowupGroup::query()
            ->with('departments','patientGroup')
            ->where('is_del', 0)
            ->when(!$this->is_except_role, function ($query){
                return $query->whereIn('id', $this->group_ids);
            })
            ->get();

    }

    /**
     * 获取科室列表
     */
    public function getDeps($hospital_id = 0)
    {
        $hospital_id = $hospital_id?:$this->hospital_id;
        $deps = Department::query()
            ->when($hospital_id, function ($query) use ($hospital_id) {
                $hospital_id = is_array($hospital_id) ? $hospital_id : [$hospital_id];
                return $query->whereIn('hospital_id', $hospital_id);
            })
            ->where('is_del',0)
            ->oldest('sort')
            ->get()
            ->toArray();

        $this->department_id = array_column($deps,'depart_id');

        $this->assign('deps', $deps);
    }

    /**
     * 获取用户列表
     */
    public function getAdmins($hospital_id = 0)
    {
        $adminModel = new Admin();
        if ($this->admin_id != 1 && !$hospital_id) {
            $where['hospital_id'] = $this->hospital_id;
        } elseif ($hospital_id) {
            $where['hospital_id'] = $hospital_id;
        }
        $where['is_del'] = 0;
        $where[] = ['id', '>', 1];
        $admins = $adminModel->selectData($where);
        $this->assign('admins', $admins);
    }

    /**
     * 获取用户角色
     */
    public function getRoles()
    {
        $roleModel = new Role();
        $where['is_del'] = 0;
        $roles = $roleModel->selectData($where)->toArray();
        $this->assign('roles', $roles);
    }

    /**
     * 获取随访表单
     */
    public function getfollowup()
    {
        if ($this->followup_group_id)
            $where['followup_group_id'] = $this->followup_group_id;

        $followupModel = new Followup();
        $followups = $followupModel->selectData($where);
        $this->assign('followups', $followups);
    }

    /**
     * 获取宣教表单
     */
    public function getmission($hospital_id = 0)
    {
        $where = [];
        if ($this->admin_id != 1 && !$hospital_id) {
            $where['hospital_id'] = $this->hospital_id;
        } elseif ($hospital_id) {
            $where['hospital_id'] = $hospital_id;
        }

        $missionModel = new Mission();
        $missions = $missionModel->selectData($where);
        $this->assign('missons', $missions);
    }

    /**
     * 获取随访组
     */
    public function getfollowupgroup($hospital_id = 0, $department_id = 0)
    {
        $where = [];
        if ($this->followup_group_id)
            $where['id'] = $this->followup_group_id;

        //获取所属随访组成员
        $followupgroupModel = new FollowupGroup();
        $groups = $followupgroupModel->selectData($where);
        $this->assign('groups', $groups);
    }

    /**
     * 获取患者组
     */
    public function getpatientgroup($hospital_id = 0, $department_id = 0)
    {
        $where = [];

        if ($this->followup_group_id)
            $where['followup_group_id'] = $this->followup_group_id;

        //获取所属患者组成员
        $patientgroupModel = new PatientGroup();
        $groups = $patientgroupModel->selectData($where);
        $this->assign('patientgroup', $groups);
    }

    /**
     * 软删除
     * @param $ids
     */
    public function drop($ids)
    {
        if (is_string($ids)) {
            $ids = explode(',', $ids);
        }
        $msg = $this->logic->drop($ids);
        $msg['url'] = '/followup/' . CONTROLLER_NAME . '/index';
        return $this->ajaxReturn($msg);
    }

    /**
     * 软删除
     * @param $ids
     */
    public function dropWithQuery($ids)
    {
        if (is_string($ids)) {
            $ids = explode(',', $ids);
        }
        $msg = $this->logic->drop($ids);
        $msg['url'] = '/followup/' . CONTROLLER_NAME . '/index';
        return $this->ajaxReturnWithQuery($msg);
    }

    /**
     * 批量删除
     * @param $ids
     */
    public function batchDrop(Request $request)
    {
        $ids = $request->input('ids');
        $msg = $this->logic->drop($ids);
        $msg['url'] = '/followup/' . CONTROLLER_NAME . '/index';
        return $this->ajaxReturn($msg);
    }

    /**
     * 批量删除
     * @param $ids
     */
    public function batchDropWithQuery(Request $request)
    {
        $ids = $request->input('ids');
        $msg = $this->logic->drop($ids);
        $msg['url'] = '/followup/' . CONTROLLER_NAME . '/index';
        return $this->ajaxReturnWithQuery($msg);
    }

    public function getDisease(Request $request)
    {
        $hospital_id = $request->input('hospital_id');
        $dictModel = new Dict();
        if ($hospital_id)
            $where['hospital_id'] = $hospital_id;
        $where['dict_type'] = 1;
        $where['is_del'] = 0;
        $list = $dictModel->where($where)->orderBy('sort', 'asc')->get();
        foreach ($list as $key => $item) {
            $DiseaseList[$key]['id'] = $item['dict_id'];
            $DiseaseList[$key]['text'] = $item['dict_name'];
        }
        return $this->ajaxReturn($DiseaseList);
    }

    public function getplan()
    {
        $followup_group_id = $this->followup_group_id;
        $data = [];

        //获取随访计划
        $plans = Plan::query()
            ->when($followup_group_id, function ($query) use ($followup_group_id) {
                return $query->whereRaw("find_in_set($followup_group_id,followup_group_id)");
            })
            ->get()
            ->toArray();

        $this->assign('plans', $plans);

    }

    /**
     * 获取所有医院数据
     * @return Hospital[]|\Illuminate\Database\Eloquent\Collection
     */
    public function getHospitals()
    {
        return Hospital::query()
            ->when($this->init_hospital_ids, function ($query){
                return $query->whereIn('id', $this->init_hospital_ids);
            })
            ->where('is_del', 0)
            ->get();
    }

    /**
     * 获取所有科室数据
     * @param string $hospital_id
     * @return array|\Illuminate\Database\Concerns\BuildsQueries[]|\Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection
     */
    public function getDepartments($hospital_id = '')
    {
        return Department::query()
            ->when($hospital_id, function ($query) use ($hospital_id) {
                return $query->where('hospital_id', $hospital_id);
            })
            ->where('is_del',0)
            ->oldest('sort')
            ->get();
    }


    /**
     * 获取随访组下患者分组
     */
    public function getPatientGroups($followup_group_id = '')
    {

        return PatientGroup::query()
            ->when($followup_group_id, function ($query) use ($followup_group_id) {
                return $query->where('followup_group_id', $followup_group_id);
            })
            ->where('is_del',0)
            ->get();
    }

    /**
     * 获取所有医院数据
     * @return Hospital[]|\Illuminate\Database\Eloquent\Collection
     */
    public function getAllHospitals()
    {
        return Hospital::query()->where('is_del', 0)->get();
    }

    /**
     * 获取所有随访组数据
     * @return Hospital[]|\Illuminate\Database\Eloquent\Collection
     */
    public function getAllGroups()
    {
        return FollowupGroup::query()->where('is_del', 0)->get();
    }

}
