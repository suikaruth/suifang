<?php

namespace App\Http\Controllers\Followup;

use App\Http\Controllers\BackendController;
use App\Http\Logic\DictLogic;
use App\Http\Logic\QuestionLogic;
use App\Http\Models\Dict;
use App\Http\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends BackendController
{
    public function __construct()
    {
        parent::__construct();
        $this->logic = new QuestionLogic();
        $this->model = new Question();
        $this->dictLogic = new DictLogic();
    }

    /**
     * 列表
     */
    public function index(Request $request)
    {

        $list = $this->logic->getLists($request,$this->hospital_id);

        $disease_list = $this->dictLogic->getListByType('', 1, $this->department_id);
        $disease_list = $disease_list->pluck('dict_name','dict_id')->toArray();

        foreach ($list as $key => $val) {

            $disease_id = explode(',', $val['disease_id']);
            $disease = [];
            foreach ($disease_id as $va) {
                $disease[] = $disease_list[$va]??'';
            }
            $list[$key]['disease'] = implode(',', $disease);
        }

        $list->appends($_GET);

        return admin_view('question.question_index', compact('list'));
    }

    /**
     * 编辑、添加
     */
    public function edit(Request $request, $id = 0)
    {
        if ($this->isPost()) {
            $post = $request->all();
            if (!in_array($post['type'], [3, 4])) {
                if (array_key_exists('value', $post) && !empty($post['value'])) {
                    $post['value'] = array_filter($post['value']);
                    $post['value'] = implode(',', $post['value']);
                    if (empty($post['value'])) {
                        $msg['msg'] = '选项值至少存在一项内容';
                        return $this->ajaxReturn($msg);
                    }
                } else {
                    $msg['msg'] = '选项值至少存在一项内容';
                    return $this->ajaxReturn($msg);
                }
            } else
                $post['value'] = '';
            if ($post['type'] == 3) {
                if (empty($post['question'])) {
                    $msg['msg'] = '请填写题目';
                    return $this->ajaxReturn($msg);
                }
            }
            if ($post['type'] == 4) {
                if (empty($post['question1'])) {
                    $msg['msg'] = '请填写题目';
                    return $this->ajaxReturn($msg);
                }
                $post['question'] = $post['question1'];
            }
            unset($post['question1']);
            $post['disease_id'] = $post['disease_id'] ? implode(',', $post['disease_id']) : '';

            foreach ($post as $key => &$p) {

                if (strstr($key, "is_xuanjiao_")) {
                    unset($post[$key]);
                }
            }

            $msg = $this->logic->edit($post);
            $msg['url'] = '/followup/question/index';
            return $this->ajaxReturnWithQuery($msg);
        }

        $info = $this->logic->getInfo($id);

        if ($info['xuanjiao']) {
            $info['xuanjiao'] = json_decode($info['xuanjiao'], true);
        }

        if($info['value']){
            $info['value'] = explode(',', $info['value']);
        }


        $disease_list = $this->dictLogic->getListByType($this->hospital_id, 1,$this->department_id);
        $disease_list = $disease_list->pluck('dict_name','dict_id')->toArray();

        return view('backend.question.question_edit',compact('info','disease_list'));
    }

    public function detail(Question $info, Request $request)
    {

        if ($info['xuanjiao']) {

            $info['xuanjiao'] = json_decode($info['xuanjiao'], true);
        }

        $info['value'] = explode(',', $info['value']);

        $disease_list = $this->dictLogic->getListByType($this->hospital_id, 1);
        $disease_list = $disease_list->pluck('dict_name','dict_id')->toArray();

        return view('backend.question.question_detail',compact('info','disease_list'));
    }

    public function getDisease(Request $request)
    {
        //$hospital_id = $request->input('hospital_id');
        //$department_id = $request->input('department_id');
        $keyword = $request->input('keyword');
        $page = $request->input('page');
        $pageSize = 15;
        $dictModel = new Dict();
        //$where['hospital_id']=$hospital_id;
        //$where['depart_id']=$department_id;
        if ($keyword)
            $where[] = ['dict_name', 'like', "%{$keyword}%"];
        $where['dict_type'] = 1;
        $where['is_del'] = 0;
        $list = $dictModel->where($where)->offset(($page - 1) * $pageSize)
            ->limit($pageSize)->orderBy('sort', 'asc')->get();
        //查询是否有下一页
        $nextCount = $dictModel->where($where)->offset($page * $pageSize)->limit($pageSize)->get();
        $DiseaseList = array();
        $pagination = array();
        foreach ($list as $key => $item) {
            $DiseaseList[$key]['id'] = $item['dict_id'];
            $DiseaseList[$key]['text'] = $item['dict_name'];
        }
        if (count($nextCount) > 0) {
            $pagination['more'] = true;
        } else {
            $pagination['more'] = false;
        }
        $data = [
            'results' => $DiseaseList,
            'pagination' => $pagination,
        ];
        return $this->ajaxReturn($data);
    }

}