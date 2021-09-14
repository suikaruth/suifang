<?php

namespace App\Http\Controllers\Followup;

use App\Http\Controllers\BackendController;
use App\Http\Logic\DictLogic;
use App\Http\Models\Dict;
use Illuminate\Http\Request;


class DictController extends BackendController
{
    /**
     * constructer.
     *
     */
    public function __construct()
    {
        parent::__construct();
        $this->logic = new DictLogic();
        $this->model = new Dict();
    }

    public function index(Request $request)
    {
        $where = [];
        if ($this->admin_id != 1){
            $where['hospital_id'] = $this->hospital_id;
        }elseif($request->input('hospital_id')){
            $where['hospital_id'] = $request->input('hospital_id');
        }

        $name = $request->input('name');
        $dict_type = $request->input('dict_type');
        if ($name){
            $where[] = ['dict_name','like',"%".$name."%"];
        }
        if ($dict_type){
            $where[] = ['dict_type','=',$dict_type];
        }
        if($this->department_id)
            $where['depart_id'] = $this->department_id;

        $list = $this->logic->getList($where);
        //获取科室列表
        $this->getDeps();
        $this->assign('mp_dict_type',$this->model->mp_dict_type);
        return admin_view('dict.index',compact('list'));
    }

    /**
     * 编辑、添加
     */
    public function edit(Request $request,$id = 0){
        if($this->isPost()){
            $post = $request->all();
            $dictModel = new Dict();
            if ($this->admin_id != 1){
                $post['hospital_id'] = $this->hospital_id;
            }
            $id = $post['id'];

            if($id > 0){
                $count = $dictModel->getCount(['dict_id'=>$post['dict_id'],'hospital_id'=>$post['hospital_id'],['id','<>',$id]]);
            }else{
                $count = $dictModel->getCount(['dict_id'=>$post['dict_id'],'hospital_id'=>$post['hospital_id']]);
            }
            if( $count > 0){
                return $this->ajaxReturn(['code'=>100,'msg'=>'项目代码已存在']);
            }
            $msg = $this->logic->edit($post);
            $msg['url'] = '/followup/dict/index';
            return $this->ajaxReturnWithQuery($msg);
        }
        $info = $this->logic->getInfo($id);
        $this->getDeps();
        $this->assign('mp_dict_type',$this->model->mp_dict_type);
        return admin_view('dict.edit')->with('info',$info);
    }


}