<?php
/**
 * Created by PhpStorm.
 * User: 葛灬先生
 * Date: 2018/11/21
 * Time: 17:45
 */

namespace App\Http\Controllers\Followup;


use App\Http\Controllers\BackendController;
use App\Http\Logic\DictLogic;
use App\Http\Logic\MissionLogic;
use App\Http\Models\Mission;
use Illuminate\Http\Request;

class MissionController extends BackendController
{
    public function __construct()
    {
        parent::__construct();
        $this->logic = new MissionLogic();
        $this->model =  new Mission();
        $this->dictLogic = new DictLogic();
    }

    public function index(Request $request){
        $mission_id = $request->input('mission_id');

        $type = $request->input('type');
        $this->assign('type',$type);
        $name = $request->input('name');
        $this->assign('name',$name);




        $where = [];
        $hospital_id = $request->input('hospital_id');

        if ($type)
            $where['type'] = $type;
        if ($name)
            $where[] = ['name','like','%'.$name.'%'];
        if ($hospital_id){
            $this->assign('hospital_id',$hospital_id);
            $typeWhere['hospital_id'] = $where['hospital_id'] = $hospital_id;
            $list = $this->logic->getList($where);

            $allCount = $this->logic->getCount();
            $typeWhere['type'] = 1;
            $followupCount = $this->logic->getCount($typeWhere);
            $typeWhere['type'] = 2;
            $medicationCount = $this->logic->getCount($typeWhere);
            $typeWhere['type'] = 3;
            $massageCount = $this->logic->getCount($typeWhere);
        }elseif ($this->hospital_id){
            $whereIn = ['hospital_id',explode(',',$this->hospital_id)];
            $list = $this->logic->getList($where,$whereIn);

            $allCount = $this->logic->getCount([],$whereIn);
            $typeWhere['type'] = 1;
            $followupCount = $this->logic->getCount($typeWhere,$whereIn);
            $typeWhere['type'] = 2;
            $medicationCount = $this->logic->getCount($typeWhere,$whereIn);
            $typeWhere['type'] = 3;
            $massageCount = $this->logic->getCount($typeWhere,$whereIn);
        }else{
            $list = $this->logic->getList($where);

            $allCount = $this->logic->getCount();
            $typeWhere['type'] = 1;
            $followupCount = $this->logic->getCount($typeWhere);
            $typeWhere['type'] = 2;
            $medicationCount = $this->logic->getCount($typeWhere);
            $typeWhere['type'] = 3;
            $massageCount = $this->logic->getCount($typeWhere);
        }

        $disease_list = $this->dictLogic->getListByType($this->hospital_id,1);
        $disease_list = array_column(json_decode(json_encode($disease_list),true), NULL, 'dict_id');

        foreach ($list as $key => $val){
            $disease_id = explode(',',$val['disease_id']);
            $disease = [];
            foreach ($disease_id as $ke => $va){
                $disease[] = $disease_list[$va]['dict_name'];
            }
            $list[$key]['disease'] = implode(',',$disease);

            if ($key == 0){
                $mission_id_temp = $val['id'];
            }
        }
        $this->assign('list',$list);

        if ($mission_id || $mission_id_temp) {
            if (!$mission_id)
                $mission_id = $mission_id_temp;

            $info = $this->logic->getInfo($mission_id);
            if ($info) {
                $info['type'] = $this->model->mp_type[$info['type']];

                $disease_id = explode(',', $info['disease_id']);
                $disease = [];
                foreach ($disease_id as $ke => $va) {
                    $disease[] = $disease_list[$va]['dict_name'];
                }
                $info['disease'] = implode(',', $disease);
            }
        }else{
            $info = [];
        }
        $list->appends($_GET);
        $this->assign('info',$info);
        $this->assign('mission_id',$mission_id);
        $this->assign('allCount',$allCount);
        $this->assign('followupCount',$followupCount);
        $this->assign('medicationCount',$medicationCount);
        $this->assign('massageCount',$massageCount);

        return admin_view('mission.mission_index');

    }

    public function edit(Request $request, $id = 0){
        if($this->isPost()){
            $post = $request->all();
            $post['disease_id'] = implode(',',$post['disease_id']);
            $msg = $this->logic->edit($post);
            $msg['url'] = '/followup/mission/index';
            return $this->ajaxReturnWithQuery($msg);
        }
        $info = $this->logic->getInfo($id);
        if (!empty($info)){
            $disease_list = $this->dictLogic->getListByType($info['hospital_id'],1);
        }else{
            $disease_list = $this->dictLogic->getListByType($this->hospital_id,1);
        }
        $disease_list = array_column(json_decode(json_encode($disease_list),true), NULL, 'dict_id');
        $this->assign('disease_list',$disease_list);
        $this->assign('info',$info);
        $this->assign('type',$this->model->mp_type);
        return admin_view('mission.mission_edit');
    }

    public function copy($id){
        $info = $this->logic->getInfo($id);
        $info['name'] = $info['name'].'(复制)';
        unset($info['id']);

        $disease_list = $this->dictLogic->getListByType($info['hospital_id'],1);
        $disease_list = array_column(json_decode(json_encode($disease_list),true), NULL, 'dict_id');
        $this->assign('info',$info);
        $this->assign('disease_list',$disease_list);
        $this->assign('type',$this->model->mp_type);
        return admin_view('mission.mission_edit');
    }

}