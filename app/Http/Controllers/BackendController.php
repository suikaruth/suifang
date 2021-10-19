<?php

namespace App\Http\Controllers;

use App\Http\Models\Admin;
use App\Http\Models\Bodysign;
use App\Http\Models\BodysignDic;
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

    /**
     * 获取当前医院id
     */
    protected $hospital_id;
    protected $department_id;
    protected $followup_group_id;
    protected $pageSize;
    /**
     * 当前登录用户
     */
    protected $admin_user;
    protected $http_domain;
    protected $admin_id;
    protected $current_group;
    protected $group_depars;
    protected $depart_ids;

    public function __construct()
    {
        parent::__construct();
        $this->middleware('admin.auth');
        $this->middleware('beforeAnyDbQuery');
        $this->assign('get',$_GET);
        $this->middleware(function ($request, $next) {
            $this->admin_user = Auth::guard('admin')->user();
            $this->admin_id = Auth::id();
            view()->share('admin_id',$this->admin_id);
            $this->http_domain = env('API_URL');
            $this->pageSize = 20;

            //add by Hex@20211012 for 获取登录用户所属随访组，返回当前随访组数据；管理员返回所有随访组数据
            if($this->admin_user->id == 1){
                $select_group_admin = FollowupGroup::query()->where('is_del',0)->get();
            }else{
                $select_group_admin = $this->admin_user->group;
            }
            view()->share('select_group_admin', $select_group_admin);
            
            $this->current_group = currentGroup()->getCurrentGroup();
            view()->share('current_group', $this->current_group);

            //modify by Hex@20211012 for viewcomposer 引起多次查询 调整至中间件请求
            $group_depars = $this->current_group->departments;
            $this->group_depars = $group_depars?$group_depars->toArray():[];
            $this->depart_ids = array_pluck($this->group_depars,'depart_id');
            $this->followup_group_id = $this->current_group->id;

            $hospitals = Hospital::query()
                //获取随访组下的医院数据，管理员暂定返回所有医院
                ->when($group_depars && $group_depars->isNotEmpty(), function ($query) use ($group_depars) {
                    return $query->whereIn('id', $group_depars->pluck('hospital_id')->toArray());
                })
                ->when($group_depars && $group_depars->isEmpty(), function ($query){
                    return $query->whereIn('id', []);
                })
                ->get();

            view()->share('hospitals', $hospitals);

            $this->hospital_id = $this->department_id = [];

            if($group_depars && $group_depars->isNotEmpty()){
                $this->hospital_id = array_unique($group_depars->pluck('hospital_id')->toArray());
                $this->department_id = array_unique($group_depars->pluck('depart_id')->toArray());
            }

            if($_REQUEST['hospital_id']??''){
                $this->hospital_id = [$_REQUEST['hospital_id']];
            }
            if($_REQUEST['department_id']??''){
                $this->department_id = [$_REQUEST['department_id']];
            }

            //获取随访组下的用户分组
            $patientgroups = $this->current_group->patientGroup;
            view()->share('patientgroups', $patientgroups?:[]);

            return $next($request);
        });
    }

    /**
     * 获取科室列表
     */
    public function getDeps($hospital_id = 0)
    {
        $hospital_id = $this->hospital_id;
        $depart_ids = $this->depart_ids;
        $deps = Department::query()
            ->when($hospital_id, function ($query) use ($hospital_id) {
                return $query->whereIn('hospital_id', $hospital_id);
            })
            ->when($depart_ids, function ($query) use ($depart_ids){
                return $query->whereIn('depart_id', $depart_ids);
            })
            ->get()->toArray();

        $this->assign('deps', $deps);
    }

    /**
     * 获取用户列表
     */
    public function getAdmins($hospital_id=0){
        $adminModel = new Admin();
        if ($this->admin_id != 1 && !$hospital_id){
            $where['hospital_id'] = $this->hospital_id;
        }elseif($hospital_id){
            $where['hospital_id'] = $hospital_id;
        }
        $where['is_del'] = 0;
        $where[] = ['id','>',1];
        $admins = $adminModel->selectData($where);
        $this->assign('admins',$admins);
    }

    /**
     * 获取用户角色
     */
    public function getRoles(){
        $roleModel = new Role();
        $where['is_del'] = 0;
        $roles = $roleModel->selectData($where)->toArray();
        $this->assign('roles',$roles);
    }
    /**
     * 获取随访表单
     */
    public function getfollowup($hospital_id=0){
        $where = [];
        if ($this->admin_id != 1 && !$hospital_id){
            $where['hospital_id'] = $this->hospital_id;
        }elseif($hospital_id){
            $where['hospital_id'] = $hospital_id;
        }
        if($this->department_id)
            $where['department_id'] = $this->department_id;
        $followupModel = new Followup();
        $followups = $followupModel->selectData($where);
        $this->assign('followups',$followups);
    }

    /**
     * 获取宣教表单
     */
    public function getmission($hospital_id=0){
        $where = [];
        if ($this->admin_id != 1 && !$hospital_id){
            $where['hospital_id'] = $this->hospital_id;
        }elseif($hospital_id){
            $where['hospital_id'] = $hospital_id;
        }

        $missionModel = new Mission();
        $missions = $missionModel->selectData($where);
        $this->assign('missons',$missions);
    }
    /**
     * 获取随访组
     */
    public function getfollowupgroup($hospital_id=0,$department_id=0){
        $where = [];
        if ($this->admin_id != 1 && !$hospital_id){
            $where['hospital_id'] = $this->hospital_id;
        }elseif($hospital_id){
            $where['hospital_id'] = $hospital_id;
        }

        /*
        if($department_id)
            $where['department_id'] = $department_id;
        else{
            if($this->department_id)
                $where['department_id'] = $this->department_id;
        }
        */

        //获取所属随访组成员
        $followupgroupModel = new FollowupGroup();
        $groups = $followupgroupModel->selectData($where);
        $this->assign('groups',$groups);
    }

    /**
     * 获取患者组
     */
    public function getpatientgroup($hospital_id=0,$department_id=0){
        $where = [];
        /*if ($this->admin_id != 1 && !$hospital_id){
            $where['hospital_id'] = $this->hospital_id;
        }elseif($hospital_id){
            $where['hospital_id'] = $hospital_id;
        }
        if($department_id)
            $where['department_id'] = $department_id;
        else{
            if($this->department_id)
                $where['department_id'] = $this->department_id;
        }*/

        if($this->followup_group_id)
            $where['followup_group_id'] = $this->followup_group_id;
       
        //获取所属患者组成员
        $patientgroupModel = new PatientGroup();        
        $groups = $patientgroupModel->selectData($where);      
        $this->assign('patientgroup',$groups);
    }

    /**
     * 获取体征字典
     */
    public function getbodysigndic($patient_id ){
        $where = [];
        $bodysigndicModel = new BodysignDic();
//        if($this->admin_id != 1){
//            $where['hospital_id'] = $this->hospital_id;
//        }
        $bodysigndics = $bodysigndicModel->selectData($where);

        $bodysignModel = new Bodysign();
        $current = $bodysignModel->selectOne(['patient_id'=>$patient_id],['created_at'=>'desc']);
        $search_day = $current?$current['created_at']:date("Y-m-d");

        $dates = $bodysignModel->selectRaw("FROM_UNIXTIME(created_at,'%Y-%m-%d') as t")
            ->where($where)
            ->where('patient_id',$patient_id)
            ->where('is_del',0)
            ->orderBy('t','desc')
            ->groupBy('t')
            ->get()
            ->pluck('t')
            ->toArray();
        $this->assign('dates',$dates);

        $bodysigns = $bodysignModel->getBodySign($patient_id,$search_day);
        if ($bodysigns)
            $bodysigns = array_column($bodysigns,null,'dic_id');
        foreach ($bodysigndics as &$bodysigndic){
            $bodysigndic['realdata'] = $bodysigns[$bodysigndic['id']]['value'];
        }
        $this->assign('today',$search_day);
        $this->assign('bodysigndics',$bodysigndics);
    }


    /**
     * 软删除
     * @param $ids
     */
    public function drop($ids){
        if(is_string($ids)){
            $ids = explode(',',$ids);
        }
        $msg = $this->logic->drop($ids);
        $msg['url'] = '/followup/'.CONTROLLER_NAME.'/index';
        return $this->ajaxReturn($msg);
    }
    /**
     * 软删除
     * @param $ids
     */
    public function dropWithQuery($ids){
        if(is_string($ids)){
            $ids = explode(',',$ids);
        }
        $msg = $this->logic->drop($ids);
        $msg['url'] = '/followup/'.CONTROLLER_NAME.'/index';
        return $this->ajaxReturnWithQuery($msg);
    }

    /**
     * 批量删除
     * @param $ids
     */
    public function batchDrop(Request $request){
        $ids = $request->input('ids');
        $msg = $this->logic->drop($ids);
        $msg['url'] = '/followup/'.CONTROLLER_NAME.'/index';
        return $this->ajaxReturn($msg);
    }
    /**
     * 批量删除
     * @param $ids
     */
    public function batchDropWithQuery(Request $request){
        $ids = $request->input('ids');
        $msg = $this->logic->drop($ids);
        $msg['url'] = '/followup/'.CONTROLLER_NAME.'/index';
        return $this->ajaxReturnWithQuery($msg);
    }

    public function getDisease(Request $request){
        $hospital_id = $request->input('hospital_id');
        $dictModel = new Dict();
        if ($hospital_id)
            $where['hospital_id']=$hospital_id;
        $where['dict_type']=1;
        $where['is_del']=0;
        $list = $dictModel->where($where)->orderBy('sort','asc')->get();
        foreach($list as $key => $item){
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

}
