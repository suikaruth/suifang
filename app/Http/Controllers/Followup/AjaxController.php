<?php

namespace App\Http\Controllers\Followup;

use App\Http\Controllers\Controller;
use App\Http\Logic\FileLogic;
use App\Http\Models\Admin;
use App\Http\Models\Department;
use App\Http\Models\FollowupGroup;
use App\Http\Models\PatientGroup;
use Illuminate\Http\Request;


class AjaxController extends Controller
{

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
     * 获取科室
     * @param Request $request
     */
    public function getDepartment(Request $request){
        $hospital_id = $request->input('hospital_id');

        $data = [];
        $departmentModel = new Department();
        $deps = $departmentModel->selectData(['hospital_id'=>$hospital_id],['sort'=>'asc','created_at'=>'desc']);
        array_push($data, [
            'id' => '',
            'text' => '',
        ]);
        if (!empty($deps)) {
            foreach ($deps as $dep) {
                array_push($data, [
                    'id' => $dep['depart_id'],
                    'text' => $dep['name'],
                ]);
            }
        }
        return $this->ajaxReturn($data);
    }

    /**
     * 获取随访组
     * @param Request $request
     */
    public function getFollowupGroup(Request $request){
        $hospital_id = $request->input('hospital_id');
        $department_id = $request->input('department_id');

        $data = [];
        $groupsModel = new FollowupGroup();
        $where = [];
        if($hospital_id)
            $where['hospital_id'] = $hospital_id;
        if($department_id)
            $where['department_id'] = $department_id;
        $groups = $groupsModel->selectData($where,['created_at'=>'desc']);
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

    /**
     * 获取admins
     * @param Request $request
     */
    public function getAdmin(Request $request){
        $hospital_id = $request->input('hospital_id');

        $data = [];
        $adminModel = new Admin();
        $admins = $adminModel->selectData(['hospital_id'=>$hospital_id],['created_at'=>'desc']);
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
    public function getPatientGroup(Request $request){
        $followup_group_id = $request->input('followup_group_id');

        $data = [];
        $groupsModel = new PatientGroup();
        $groups = $groupsModel->where('is_del',0)->whereIn('followup_group_id',$followup_group_id)->orderBy('created_at','desc')->get();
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
