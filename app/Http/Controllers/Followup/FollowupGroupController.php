<?php
namespace App\Http\Controllers\Followup;

use App\Http\Controllers\BackendController;
use App\Http\Logic\AdminLogic;
use App\Http\Logic\FollowupGroupLogic;
use App\Http\Models\FollowupGroup;
use App\Http\Models\FollowupGroupAdmin;
use App\Http\Models\PatientGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class FollowupGroupController extends BackendController
{
    /**
     * constructer.
     *
     */
    public function __construct()
    {
        parent::__construct();
        $this->logic = new FollowupGroupLogic();
        $this->model = new FollowupGroup();
    }
    /**
     * 列表
     */
    public function index(Request $request)
    {
        $where = [];
        /*if ($this->admin_id != 1){
            $where['hospital_id'] = $this->hospital_id;
        }elseif($request->input('hospital_id')){
            $where['hospital_id'] = $request->input('hospital_id');
        }*/
        $name = $request->input('name');
        //$department_id = $request->input('department_id');
        if ($name){
            $where[] = ['name','like','%'.$name.'%'];
        }
        /*if ($department_id){
            $where['department_id'] = $department_id;
        }else{
            if($this->department_id)
                $where['department_id'] = $this->department_id;
        }*/
        $list = $this->logic->getList($where);
        if (count($list) > 0){
            foreach ($list as &$item){
                //判断是否已增加
                $followupgroupadminModel = new FollowupGroupAdmin();
                $followupgroupadmin = $followupgroupadminModel->selectOne(['followup_group_id'=>$item->id,'is_leader'=>1]);
                if($followupgroupadmin['id'] > 0){
                    $item['leader_name'] = $followupgroupadmin['admin']['realname'];
                }
            }
        }
        //获取科室列表
        $this->getDeps();
        return admin_view('followupgroup.index',compact('list'));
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

            $msg['url'] = '/followup/followupgroup/index';
            return $this->ajaxReturnWithQuery($msg);
        }
        $info = $this->logic->getInfo($id);
        //获取科室列表
        $this->getDeps($info->hospital_id);
        //获取所属随访组成员
        $followupgroupadminModel = new FollowupGroupAdmin();
        $admins = $followupgroupadminModel->getAdminData($id,$this->department_id);
        $this->assign('admins',$admins);

        return admin_view('followupgroup.edit')->with('info',$info);
    }
    /**
     * 增加随访组成员
     */
    public function addadmin(Request $request,$id = 0){
        $info = $this->logic->getInfo($id);
        if ($this->isPost()){
            $post = $request->all();
            $id = $post['id'];
            $admin_ids = $post['admin_ids'];
            $leader_id = $post['leader'];
            unset($post['admin_ids']);
            unset($post['leader']);
            $this->logic->edit($post);


            $followupgroupadminModel = new FollowupGroupAdmin();
            $followupgroupadminModel->doDelete(['followup_group_id'=>$id]);

            if (!empty($admin_ids)){
                $data = [];
                foreach ($admin_ids as $admin_id){
                    if ($admin_id == $leader_id){
                        $leader = 1;
                    }else{
                        $leader = 0;
                    }
                    $tmp = [
                        'followup_group_id'=>$id,
                        'admin_id'=>$admin_id,
                        'is_leader'=>$leader,
                        'created_at'=>date('Y-m-d H:i:s',time()),
                    ];
                    array_push($data,$tmp);
                }
                $followupgroupadminModel = new FollowupGroupAdmin();
                $followupgroupadminModel->insert($data);
            }

            return $this->ajaxReturn(['code'=>200,'msg'=>'操作成功']);
        }

        //获取科室列表
        $this->getDeps($info->hospital_id);
        //获取所属随访组成员
        $followupgroupadminModel = new FollowupGroupAdmin();
        $admins = $followupgroupadminModel->getAdminData($id,$this->department_id);
        $this->assign('admins',$admins);
        //获取组长
        $leader = $followupgroupadminModel->getleader($id);
        $this->assign('leader',$leader);
        return admin_view('followupgroup.addadmin')->with('info',$info);
    }
    /**
     * 用户加入随访组
     */
    public function adminlist(Request $request){
        $where = [];
        $where[] = ['id','>',1]; //排除超级管理员
        $realname = $request->input('realname');
        $department_id = $request->input('department_id');
        $followup_group_id = $request->input('followup_group_id');
        //读取该随访组所在医院的随访组
        $followupgroupModel = new FollowupGroup();
        $info = $followupgroupModel->getInfo($followup_group_id);
        if ($info){
            $where['hospital_id'] = $info['hospital_id'];
        }
        if ($realname){
            $where[] = ['realname','like','%'.$realname.'%'];
        }
        if($department_id){
            $where['department_id'] = $department_id;
        }else{
            if($this->department_id)
                $where['department_id'] = $this->department_id;
        }
        $logic = new AdminLogic();
        $list = $logic->getList($where,'*',['created_at'=>'desc'],5);
        if (count($list) > 0){
            foreach ($list as &$item){
                //判断是否已增加
                $followupgroupadminModel = new FollowupGroupAdmin();
                $followupgroupadmin = $followupgroupadminModel->selectOne(['admin_id'=>$item['id'],'followup_group_id'=>$followup_group_id]);
                if($followupgroupadmin['id'] > 0){
                    $item['is_add'] = 1;
                    $item['is_leader'] = $followupgroupadmin['is_leader'];
                }else{
                    $item['is_add'] = 0;
                }

            }
        }
        $list->appends($_GET);
        //获取科室列表
        $this->getDeps($info['hospital_id']);
        return admin_view('followupgroup.adminlist',compact('list'));
    }

    /**
     * 软删除
     * @param $ids
     */
    public function delete(Request $request){
       $ids = $request->input('ids');
       $check = $request->input('check');
       if ($check == 1){
           $patientgroupModel = new PatientGroup();
           $total = $patientgroupModel->getCount(['followup_group_id'=>$ids]);
           if ($total > 0){
               return $this->ajaxReturn(['code'=>100,'msg'=>'']);
           }else{
               return $this->ajaxReturn(['code'=>200,'msg'=>'']);
           }
       }

        if(is_string($ids)){
            $ids = explode(',',$ids);
        }
        $msg = $this->logic->drop($ids);
        $msg['url'] = '/followup/'.CONTROLLER_NAME.'/index';

        //同步删除患者分组
        $patientgroupModel = new PatientGroup();
        $patientgroupModel->where(['followup_group_id'=>$ids])->update(['is_del'=>1]);

        return $this->ajaxReturn($msg);
    }

    /**
     * 批量删除
     * @param $ids
     */
    public function batchDelete(Request $request){

        $ids = $request->input('ids');
        $check = $request->input('check');
        if ($check == 1){
            if ($ids){
                foreach ($ids as $id){
                    $patientgroupModel = new PatientGroup();
                    $total = $patientgroupModel->getCount(['followup_group_id'=>$id]);
                    if ($total > 0){
                        return $this->ajaxReturn(['code'=>100,'msg'=>'']);
                    }else{
                        return $this->ajaxReturn(['code'=>200,'msg'=>'']);
                    }
                }
            }
        }

        $msg = $this->logic->drop($ids);
        $msg['url'] = '/followup/'.CONTROLLER_NAME.'/index';

        //同步删除患者分组
        if ($ids){
            foreach ($ids as $id){
                $patientgroupModel = new PatientGroup();
                $patientgroupModel->where(['followup_group_id'=>$ids])->update(['is_del'=>1]);
            }
        }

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
            $msg['url'] = '/followup/medical/record';
            return $this->ajaxReturn($msg);
        }

        return admin_view('followupgroup.change_group');

    }


}