<?php

namespace App\Http\Controllers\Followup;

use App\Http\Controllers\Controller;
use App\Http\Logic\FileLogic;
use App\Http\Models\Admin;
use App\Http\Models\Department;
use App\Http\Models\FollowupGroup;
use App\Http\Models\FollowupGroupDepartment;
use App\Http\Models\Hospital;
use App\Http\Models\PatientGroup;
use App\Http\Models\Plan;
use App\Http\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class AjaxController extends Controller
{
    protected $current_group;
    protected $admin_user;

    public function __construct()
    {
        parent::__construct();
        $this->middleware(function ($request, $next) {
            $this->current_group = currentGroup()->getCurrentGroup();
            $this->admin_user = Auth::guard('admin')->user();
            return $next($request);
        });
    }


    public function upload(Request $request)
    {
        $action = $request->input('action');
        $ueditor = $request->input('ueditor');
        if ($action == 'config') {
            $ueditorConfig = config('ueditor');
            return $this->ajaxReturn($ueditorConfig);
        }

        if ($ueditor == 1) {
            $file = $request->file('upfile');
        } else {
            $file = $request->file('Filedata');
        }

        $fileLogic = new FileLogic();
        $msg = $fileLogic->upload($file);

        if ($ueditor == 1) {
            /**
             * 得到上传文件所对应的各个参数,数组结构
             * array(
             *     "state" => "",          //上传状态，上传成功时必须返回"SUCCESS"
             *     "url" => "",            //返回的地址
             *     "title" => "",          //新文件名
             *     "original" => "",       //原始文件名
             *     "type" => ""            //文件类型
             *     "size" => "",           //文件大小
             * )
             */
            $data = [];
            $data['state'] = 'SUCCESS';
            $data['url'] = $msg['data'];
            $data['original'] = $file->getClientOriginalName();
            $data['size'] = $file->getClientSize();
            $data['type'] = '.' . $file->getClientOriginalExtension();
            $data['title'] = $msg['name'];
            return $this->ajaxReturn($data);
        } else {
            return $this->ajaxReturn($msg);
        }
    }

    /**
     * 获取随访组下医院和患者分组数据
     * @param Request $request
     */
    public function getHospitalWithPatient(Request $request)
    {
        $followup_group_id = $request->input('followup_group_id');

        $hospitalList = $patientGroupList = [];
        $groups = FollowupGroup::query()->with(['departments.hospital', 'patientGroup'])->whereIn('id', $followup_group_id)->get();
        array_push($hospitalList, [
            'id' => '',
            'text' => '',
        ]);
        array_push($patientGroupList, [
            'id' => '',
            'text' => '',
        ]);
        if ($groups && $groups->isNotEmpty()) {
            foreach ($groups as $k => $group) {
                if ($group->patientGroup->isNotEmpty()) {
                    foreach ($group->departments as $department) {
                        array_push($hospitalList, [
                            'id' => $department['hospital']['id'],
                            'text' => $department['hospital']['hospital_name'],
                        ]);
                    }
                }
                if ($group->patientGroup->isNotEmpty()) {
                    foreach ($group->patientGroup as $patientGroup) {
                        array_push($patientGroupList, [
                            'id' => $patientGroup['id'],
                            'text' => $patientGroup['name'],
                        ]);
                    }
                }
            }
        }


        $hospitalList = array_unique($hospitalList, SORT_REGULAR);
        $patientGroupList = array_unique($patientGroupList, SORT_REGULAR);

        return $this->ajaxReturn(compact('hospitalList', 'patientGroupList'));
    }

    /**
     * 获取随访组下的科室
     * @param Request $request
     */
    public function getDepartment(Request $request)
    {
        $hospital_id = $request->input('hospital_id');

        $data = [];
        $group = FollowupGroup::query()->with(['departments' => function ($query) use ($hospital_id) {
            $query->when($hospital_id, function ($query) use ($hospital_id) {
                return $query->where('hospital_id', $hospital_id)->where('is_del',0)->oldest('sort');
            });
        }])
            ->where('id', $this->current_group->id)
            ->first();

        array_push($data, [
            'id' => '',
            'text' => '',
        ]);
        if ($group->departments && $group->departments->isNotEmpty()) {
            foreach ($group->departments as $department) {
                array_push($data, [
                    'id' => $department['depart_id'],
                    'text' => $department['name'],
                ]);
            }
        }
        $data = array_unique($data, SORT_REGULAR);
        return $this->ajaxReturn($data);
    }

    /**
     * 获取医院下的科室
     * @param Request $request
     */
    public function getDepartmentNotGroup(Request $request)
    {
        $hospital_id = $request->input('hospital_id');

        $data = [];
        $departments = Department::query()
             ->when($hospital_id, function ($query) use ($hospital_id) {
                 return $query->where('hospital_id', $hospital_id);
             })
            ->where('is_del', 0)
            ->oldest('sort')
            ->get();

        array_push($data, [
            'id' => '',
            'text' => '',
        ]);
        if ($departments->isNotEmpty()) {
            foreach ($departments as $department) {
                array_push($data, [
                    'id' => $department['depart_id'],
                    'text' => $department['name'],
                ]);
            }
        }

        return $this->ajaxReturn($data);
    }


    /**
     * 获取admins
     * @param Request $request
     */
    public function getAdmin(Request $request)
    {
        $hospital_id = $request->input('hospital_id');

        $data = [];
        $adminModel = new Admin();
        $admins = $adminModel->selectData(['hospital_id' => $hospital_id], ['created_at' => 'desc']);
        array_push($data, [
            'id' => '',
            'text' => '',
        ]);
        if (!empty($admins)) {
            foreach ($admins as $admin) {
                array_push($data, [
                    'id' => $admin['id'],
                    'text' => $admin['realname'],
                ]);
            }
        }
        return $this->ajaxReturn($data);
    }

    /**
     * 获取患者分组
     * @param Request $request
     */
    public function getPatientGroup(Request $request)
    {
        $followup_group_id = $request->input('followup_group_id');
        $followup_group_id = is_array($followup_group_id) ? $followup_group_id : [$followup_group_id];

        $data = [];
        $groupsModel = new PatientGroup();
        $groups = $groupsModel->where('is_del', 0)
            ->whereIn('followup_group_id', $followup_group_id)
            ->orderBy('created_at', 'desc')->get();
        array_push($data, [
            'id' => '',
            'text' => '',
        ]);
        if (!empty($groups)) {
            foreach ($groups as $group) {
                array_push($data, [
                    'id' => $group['id'],
                    'text' => $group['name'],
                ]);
            }
        }
        return $this->ajaxReturn($data);
    }

    public function newsRead(Request $request)
    {
        if ($this->isPost()) {
            $post = $request->all();
            $ids = $post['ids'];

            $re = DB::table('zpd_message')->whereIn('id', $ids)->update(['remind_flag' => 1, 'updated_at' => date('Y-m-d H:i:s')]);

            if ($re) {
                return $this->ajaxReturn(['code' => 200, 'msg' => '操作成功', 'readIds' => $ids]);
            } else {
                return $this->ajaxReturn(['code' => 100, 'msg' => '操作失败']);
            }

        } else {
            return $this->ajaxReturn(['code' => 100, 'msg' => '非法操作']);
        }
    }

    public function newsReadAgin(Request $request)
    {
        if ($this->isPost()) {
            $post = $request->all();
            $id = intval($post['id']);
            $type = intval($post['type']);

            if ($type == 1) {
                $data = ['remind_flag' => 0, 'updated_at' => date('Y-m-d H:i:s')];
            } else {
                $data = ['remind_flag' => 1, 'updated_at' => date('Y-m-d H:i:s')];
            }

            $re = DB::table('zpd_message')->where('id', '=', $id)->update($data);

            if ($re) {
                return $this->ajaxReturn(['code' => 200, 'msg' => '操作成功', 'id' => $id]);
            } else {
                return $this->ajaxReturn(['code' => 100, 'msg' => '操作失败']);
            }

        } else {
            return $this->ajaxReturn(['code' => 100, 'msg' => '非法操作']);
        }
    }

    //实时获取消息
    public function getNews(Request $request)
    {
        if ($this->isPost()) {
            $this->admin_user = Auth::guard('admin')->user();
            $this->hospital_id = $this->admin_user->hospital_id;
            $this->department_id = $this->admin_user->department_id;

            $where = [];
            $where['type'] = 1;
            $where['terminal_type'] = 2;
            $where['is_del'] = 0;
            $where['remind_flag'] = 0;

            if ($this->admin_id != 1) {
                $where['hospital_id'] = $this->hospital_id;
            }

            if (!empty($this->department_id)) {
                $where['department_id'] = $this->department_id;
            }

            $num = DB::table('zpd_message')->where($where)->count();

            return $this->ajaxReturn(['code' => 200, 'msg' => '操作成功', 'num' => $num]);

        } else {
            return $this->ajaxReturn(['code' => 100, 'msg' => '非法操作']);
        }
    }

    /**
     * 获取随访计划
     */
    public function getplan(Request $request)
    {
        $followup_group_id = $request->input('followup_group_id');
        $data = [];
        array_push($data, [
            'id' => '',
            'text' => '',
        ]);
        //获取随访计划
        Plan::query()
            ->when($followup_group_id, function ($query) use ($followup_group_id) {
                return $query->whereRaw("find_in_set($followup_group_id,followup_group_id)");
            })
            ->get()
            ->each(function (Plan $plan) use (&$data) {
                array_push($data, [
                    'id' => $plan['id'],
                    'text' => $plan['name'],
                ]);
            });

        return $this->ajaxReturn($data);
    }

    /**
     * 获取科室下的随访组数据
     * @param Request $request
     */
    public function getGroupsByDepartment(Request $request)
    {
        $department_id = $request->input('department_id');

        $data = [];

        $admin_role = $this->admin_user->role->isNotEmpty()?$this->admin_user->role->pluck('type', 'name')->toArray():[];
        //随访组角色需过滤随访组数据
        $group_ids = [];
        if (in_array(Role::TYPE_GROUP, $admin_role)) {
            $group_ids = $this->admin_user->group->pluck('id')->toArray();
        }

        $infos = FollowupGroupDepartment::query()->with(['group'])
            ->where('depart_id', $department_id)
            ->when($group_ids, function ($query) use ($group_ids) {
                return $query->whereIn('followup_group_id', $group_ids);
            })
            ->get();

        array_push($data, [
            'id' => '',
            'text' => '',
        ]);
        if ($infos->isNotEmpty()) {
            foreach ($infos as $info) {
                array_push($data, [
                    'id' => $info['group']['id'],
                    'text' => $info['group']['name'],
                ]);
            }
        }
        $data = array_unique($data, SORT_REGULAR);
        return $this->ajaxReturn($data);
    }


    /**
     * 获取患者分组
     * @param Request $request
     */
    public function getPatientGroupForFenpai(Request $request)
    {
        $hospital_id = $request->input('hospital_id');
        $department_id = $request->input('department_id');
        $followup_group_id = $request->input('followup_group_id');

        $data = [];

        $groups = PatientGroup::query()->where('is_del', 0)
            ->where('followup_group_id', $followup_group_id)
            ->where('hospital_id', $hospital_id)
            ->where('department_id', $department_id)
            ->orderBy('created_at', 'desc')
            ->get();

        array_push($data, [
            'id' => '',
            'text' => '',
        ]);
        if (!empty($groups)) {
            foreach ($groups as $group) {
                array_push($data, [
                    'id' => $group['id'],
                    'text' => $group['name'],
                ]);
            }
        }
        return $this->ajaxReturn($data);
    }


}
