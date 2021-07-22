<?php
/**
 * Created by PhpStorm.
 * User: 葛灬先生
 * Date: 2018/11/26
 * Time: 9:59
 */

namespace App\Http\Controllers\Followup;


use App\Http\Controllers\BackendController;
use App\Http\Logic\DictLogic;
use App\Http\Logic\FollowupLogic;
use App\Http\Logic\FollowupQuestionLogic;
use App\Http\Logic\QuestionLogic;
use App\Http\Models\Followup;
use App\Http\Models\FollowupQuestion;
use App\Http\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FollowupController extends BackendController
{
    public function __construct()
    {
        parent::__construct();
        $this->logic = new FollowupLogic();
        $this->model = new Followup();
        $this->followupQuestionLogic = new FollowupQuestionLogic();
        $this->followupQuestionModel = new FollowupQuestion();
        $this->questionLogic = new QuestionLogic();
        $this->questionModel = new Question();
        $this->dictLogic = new DictLogic();
    }

    public function index(Request $request){
        $followup_id = $request->input('followup_id');
        $followup_group_id = $request->input('followup_group_id');
        $department_id = $request->input('department_id');
        $name = $request->input('name');
        $this->assign('name',$name);

        $where = [];
        if ($name)
            $where[] = ['name','like','%'.$name.'%'];
        if($department_id){
            $where['department_id'] = $department_id;
        }else {
            if ($this->department_id)
                $where['department_id'] = $this->department_id;
        }
        if($followup_group_id)
            $where['followup_group_id'] = $followup_group_id;
        $hospital_id = $request->input('hospital_id');
        if ($hospital_id){
            $this->assign('hospital_id',$hospital_id);
            $where['hospital_id'] = $hospital_id;
            $list = $this->logic->getList($where);
        }elseif ($this->hospital_id){
            $whereIn = ['hospital_id',explode(',',$this->hospital_id)];
            $list = $this->logic->getList($where,$whereIn);
        }else{
            $list = $this->logic->getList($where);
        }
        foreach ($list as $key => $val){
            if ($key == 0){
                $followup_id_temp = $val['id'];
            }
        }

        $this->assign('list',$list);


        if ($followup_id || $followup_id_temp) {
            if (!$followup_id)
                $followup_id = $followup_id_temp;

            $info = $this->logic->getInfo($followup_id);
            if ($info){
                foreach ($info['followup_question'] as $key => $val){
                    $questionInfo = $this->questionLogic->getInfo($val['question_id']);
                    if (!empty($questionInfo)){
                        $info['followup_question'][$key]['question'] = $questionInfo['question'];
                        $info['followup_question'][$key]['type'] = $questionInfo['type'];
                        $info['followup_question'][$key]['value'] = in_array($questionInfo['type'],[3,4])? $questionInfo['value'] : explode(',',$questionInfo['value']);
                    }
                }
                $info['mp_type_text'] = $this->model->mp_type[$info['type']];
                $info['mp_fangshi_text'] = $this->model->mp_fangshi[$info['fangshi']];
            }
        }else{
            $info = [];
        }
        $this->getDeps();
        $this->getfollowupgroup();
        $this->assign('info',$info);
        $this->assign('followup_id',$followup_id);
        $list->appends($_GET);
        return admin_view('followup.followup_index');
    }

    public function edit(Request $request,$id = 0){
        if($this->isPost()){
            $post = $request->all();
            $sort = $post['sort'];
            $question_ids = $post['question_id'];
//            $post['disease_id'] = implode(',',$post['disease_id']);
            unset($post['sort']);
            unset($post['question_id']);
            DB::beginTransaction();
            $msg = $this->logic->edit($post);
            $this->followupQuestionModel->where('followup_id',$post['id'])->update(['is_del' => 1,'updated_at' => date('Y-m-d H:i:s',time())]);
            if ($post['id']){
                $data['followup_id'] = $post['id'];
            }else{
                $data['followup_id'] = $msg['id'];
            }
            unset($post['id']);
            if (!empty($sort)) {
                foreach ($sort as $key => $val) {
                    $data['sort'] = $val;
                    $data['question_id'] = $question_ids[$key];
                    $data['created_at'] = date('Y-m-d H:i:s',time());
                    $id = $this->followupQuestionModel->insertGetId($data);
                    if ($id <= 0) {
                        DB::rollback();
                        $msg = ['msg' => '保存失败'];
                        return $this->ajaxReturn($msg);
                    }
                }
            }
            DB::commit();
            $msg['url'] = '/followup/followup/index';
            return $this->ajaxReturnWithQuery($msg);
        }
        $info = $this->logic->getInfo($id);
        $question_ids = [];
        if ($info)
            foreach ($info['followup_question'] as $key => $val) {
                $questionInfo = $this->questionLogic->getInfo($val['question_id']);
                if (!empty($questionInfo)) {
                    $info['followup_question'][$key]['question'] = $questionInfo['question'];
                    $info['followup_question'][$key]['type'] = $questionInfo['type'];
                    $info['followup_question'][$key]['value'] = $questionInfo['type'] == 3 ? $questionInfo['value'] : explode(',', $questionInfo['value']);
                }
                $question_ids[] = $val['question_id'];
            }
        $this->getDeps();
        $this->assign('question_ids',implode(',',$question_ids));
        $this->assign('info',$info);
        $this->assign('mp_type',$this->model->mp_type);
        $this->assign('mp_fangshi',$this->model->mp_fangshi);
        return admin_view('followup.followup_edit');
    }

    public function questionSelect(Request $request){
        $where = $whereNotIn = [];
        $question_ids = $request->input('question_ids');

        $this->assign('question_ids',$question_ids);
        $question = $request->input('question');
        if ($question)
            $where[] = ['question','like','%'.$question.'%'];
        $type = $request->input('type');
        $disease_id = $request->input('disease_id');
        $department_id = $request->input('department_id');
        if ($type){
            $where['type'] = $type;
        }
        if ($question_ids){
            $whereNotIn = ['id',explode(',',$question_ids)];
        }
        $str = '';
        if($disease_id)
            $str = "(find_in_set(".$disease_id." ,disease_id))";
        if ($department_id){
            $where['department_id'] = $department_id;
        }
        $type_array = $this->questionModel->mp_type;
        $this->assign('type_array',$type_array);
        $hospital_id = $request->input('hospital_id');
        $this->assign('hospital_id',$hospital_id);
        $where['hospital_id'] = $hospital_id;
        $list = $this->questionLogic->getList($str,$where,$whereNotIn);

        $disease_list = $this->dictLogic->getListByType($this->hospital_id,1,$this->department_id);
        $disease_list = array_column(json_decode(json_encode($disease_list),true), NULL, 'dict_id');
        $this->assign('disease_list',$disease_list);
        foreach ($list as $key => $val){
            $list[$key]['value'] = $val['type'] == 3 ? $val['value'] : explode(',',$val['value']);

            $disease_id = explode(',',$val['disease_id']);
            $disease = [];
            foreach ($disease_id as $ke => $va){
                $disease[] = $disease_list[$va]['dict_name'];
            }
            $list[$key]['disease'] = implode(',',$disease);
        }

        $list->appends($_GET);
        $this->assign('list',$list);

        return admin_view('followup.followup_question_select');
    }

    public function copy($id){
        $info = $this->logic->getInfo($id);

        $info['name'] = $info['name'].'(复制)';
        unset($info['id']);

        foreach ($info['followup_question'] as $key => $val){
            $questionInfo = $this->questionLogic->getInfo($val['question_id']);
            if (!empty($questionInfo)){
                $info['followup_question'][$key]['question'] = $questionInfo['question'];
                $info['followup_question'][$key]['type'] = $questionInfo['type'];
                $info['followup_question'][$key]['value'] = $questionInfo['type'] == 3 ? $questionInfo['value'] : explode(',',$questionInfo['value']);
            }
            $question_ids[] = $val['question_id'];
        }
        $disease_list = $this->dictLogic->getListByType($info['hospital_id'],1);
        $disease_list = array_column(json_decode(json_encode($disease_list),true), NULL, 'dict_id');
        $this->assign('disease_list',$disease_list);
        $this->assign('info',$info);
        $this->assign('question_ids',implode(',',$question_ids));
        $this->assign('type',$this->model->mp_type);
        return admin_view('followup.followup_edit');
    }

    public function addQuestion(Request $request){
        if($this->isPost()) {
            $post = $request->all();
            if (array_key_exists('value', $post)) {
                $post['value'] = array_filter($post['value']);
                $post['value'] = implode(',', $post['value']);
            }
            $msg = $this->logic->edit($post);
        }
        $hospital_id = $request->input('hospital_id');
        $type_array = $this->questionModel->mp_type;
        $this->assign('type_array',$type_array);
        $disease_list = $this->dictLogic->getListByType($hospital_id,1);
        $disease_list = array_column(json_decode(json_encode($disease_list),true), NULL, 'dict_id');
        $this->getDeps();
        $this->assign('hospital_id',$hospital_id);
        $this->assign('disease_list',$disease_list);
        return admin_view('followup.followup_add_question');
    }

}