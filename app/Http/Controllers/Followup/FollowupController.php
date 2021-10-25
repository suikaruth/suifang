<?php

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
        $this->followupQuestionLogic = new FollowupQuestionLogic();
        $this->followupQuestionModel = new FollowupQuestion();
        $this->questionLogic = new QuestionLogic();
        $this->questionModel = new Question();
        $this->dictLogic = new DictLogic();
    }

    public function index(Request $request)
    {
        $list = $this->logic->getList($request,$this->followup_group_id);

        $followup_id = $request->input('followup_id');
        $followup_id = $followup_id ?: $list[0]['id'];
        //获取表单详情数据
        $info = [];
        if($followup_id){
            $info = $this->logic->getInfo($followup_id);

            foreach ($info['followup_question'] as $key => $val) {
                $questionInfo = $this->questionLogic->getInfo($val['question_id']);
                if (!empty($questionInfo)) {
                    $info['followup_question'][$key]['question'] = $questionInfo['question'];
                    $info['followup_question'][$key]['type'] = $questionInfo['type'];
                    $info['followup_question'][$key]['value'] = in_array($questionInfo['type'], [3, 4]) ? $questionInfo['value'] : explode(',', $questionInfo['value']);
                }
            }
        }

        $list->appends($_GET);
        return admin_view('followup.followup_index', compact('list', 'info','followup_id'));
    }

    public function add(Request $request)
    {
        if ($this->isPost()) {
            $post = $request->all();

            $followup = DB::transaction(function () use ($post) {

                $post['followup_group_id'] = $this->followup_group_id;
                $post['admin_id'] = $this->admin_id;
                $followup = Followup::create($post);

                $sort = $post['sort'];
                $question_ids = $post['question_id'];

                if($question_ids){
                    foreach ($question_ids as $key => $question_id) {
                        $insert[] = [
                            'followup_id' => $followup->id,
                            'question_id' => $question_id,
                            'sort' => $sort[$key]??0,
                            'created_at' => now()
                        ];
                    }
                    FollowupQuestion::insert($insert);
                }

                return $followup;
            });

            $msg = [
                'code' => 200,
                'msg'  => '操作成功',
                'data' => [],
                'url'  => '/followup/followup/index',
                'id'   => $followup->id,
            ];

            return $this->ajaxReturnWithQuery($msg);
        }

        return admin_view('followup.add');
    }

    public function edit(Followup $info,Request $request)
    {
        if ($this->isPost()) {
            $post = $request->all();


            $followup = DB::transaction(function () use ($post,$info) {

                $this->followupQuestionModel->where('followup_id', $info->id)->update(['is_del' => 1, 'updated_at' => date('Y-m-d H:i:s', time())]);

                $post['admin_id'] = $this->admin_id;
                $info->update($post);

                $sort = $post['sort'];
                $question_ids = $post['question_id'];

                if($question_ids){
                    foreach ($question_ids as $key => $question_id) {
                        $insert[] = [
                            'followup_id' => $info->id,
                            'question_id' => $question_id,
                            'sort' => $sort[$key]??0,
                            'created_at' => now()
                        ];
                    }
                    FollowupQuestion::insert($insert);
                }

                return $info;
            });

            $msg = [
                'code' => 200,
                'msg'  => '操作成功',
                'data' => [],
                'url'  => '/followup/followup/index',
                'id'   => $followup->id,
            ];

            return $this->ajaxReturnWithQuery($msg);
        }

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

        $question_ids = implode(',', $question_ids);

        return admin_view('followup.followup_edit',compact('info','question_ids'));
    }

    /**
     * 复制模板
     * @param $id
     * @return mixed
     */
    public function copy(Followup $info)
    {
        $info['name'] = $info['name'] . '(复制)';
        foreach ($info['followup_question'] as $key => $val) {
            $questionInfo = $this->questionLogic->getInfo($val['question_id']);
            if (!empty($questionInfo)) {
                $info['followup_question'][$key]['question'] = $questionInfo['question'];
                $info['followup_question'][$key]['type'] = $questionInfo['type'];
                $info['followup_question'][$key]['value'] = $questionInfo['type'] == 3 ? $questionInfo['value'] : explode(',', $questionInfo['value']);
            }
            $question_ids[] = $val['question_id'];
        }

        $question_ids = implode(',', $question_ids);

        return admin_view('followup.copy',compact('info','question_ids'));
    }

    public function questionSelect(Request $request)
    {
        $where = $whereNotIn = [];
        $question_ids = $request->input('question_ids');

        $this->assign('question_ids', $question_ids);
        $question = $request->input('question');
        if ($question)
            $where[] = ['question', 'like', '%' . $question . '%'];
        $type = $request->input('type');
        $disease_id = $request->input('disease_id');

        if ($type) {
            $where['type'] = $type;
        }
        if ($question_ids) {
            $whereNotIn = ['id', explode(',', $question_ids)];
        }
        $str = '';
        if ($disease_id)
            $str = "(find_in_set(" . $disease_id . " ,disease_id))";

        $type_array = $this->questionModel->mp_type;
        $this->assign('type_array', $type_array);

        $list = $this->questionLogic->getList($str, $where, $whereNotIn, [], ['id', 'question', 'value', 'type']);

        $disease_list = $this->dictLogic->getListByType($this->hospital_id, 1, $this->department_id);
        $disease_list = array_column(json_decode(json_encode($disease_list), true), NULL, 'dict_id');
        $this->assign('disease_list', $disease_list);
        foreach ($list as $key => $val) {
            $list[$key]['value'] = $val['type'] == 3 ? $val['value'] : explode(',', $val['value']);

            $disease_id = explode(',', $val['disease_id']);
            $disease = [];
            foreach ($disease_id as $ke => $va) {
                $disease[] = $disease_list[$va]['dict_name'];
            }
            $list[$key]['disease'] = implode(',', $disease);
        }

        $list->appends($_GET);
        $this->assign('list', $list);

        return admin_view('followup.followup_question_select');
    }

    public function addQuestion(Request $request)
    {
        if ($this->isPost()) {
            $post = $request->all();
            if (array_key_exists('value', $post)) {
                $post['value'] = array_filter($post['value']);
                $post['value'] = implode(',', $post['value']);
            }
            $msg = $this->logic->edit($post);
        }
        $hospital_id = $request->input('hospital_id');
        $type_array = $this->questionModel->mp_type;
        $this->assign('type_array', $type_array);
        $disease_list = $this->dictLogic->getListByType($hospital_id, 1);
        $disease_list = array_column(json_decode(json_encode($disease_list), true), NULL, 'dict_id');

        $this->assign('hospital_id', $hospital_id);
        $this->assign('disease_list', $disease_list);
        return admin_view('followup.followup_add_question');
    }

}