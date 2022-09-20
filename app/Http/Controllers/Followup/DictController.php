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

        $list = $this->logic->getList($request, $this->hospital_id, $this->department_id);

        $this->assign('mp_dict_type',$this->model->mp_dict_type);
        $dn = true;
        return admin_view('dict.index',compact('list','dn'));
    }

    /**
     * 添加
     */
    public function add(Request $request,$id = 0){
        if($this->isPost()){
            $post = $request->all();
            $post['dict_id'] = $post['dict_type'].$post['dict_no'];

            $id = $post['id'];

            $dictModel = new Dict();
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

        $mp_dict_type = $this->model->mp_dict_type;

        //dict_no 项目代码自动生成 获取最大的值 +1
        $max_dict_no = Dict::query()->max('dict_no');
        $dict_no = str_pad($max_dict_no + 1, 5, '0', STR_PAD_LEFT);

        return admin_view('dict.add',compact('mp_dict_type','dict_no'));

    }

    /**
     * 编辑
     */
    public function edit(Request $request,$id = 0){
        if($this->isPost()){
            $post = $request->all();
            $post['dict_id'] = $post['dict_type'].$post['dict_no'];

            $id = $post['id'];
            $dictModel = new Dict();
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

        $this->assign('mp_dict_type',$this->model->mp_dict_type);
        return admin_view('dict.edit',compact('info'));
    }

}