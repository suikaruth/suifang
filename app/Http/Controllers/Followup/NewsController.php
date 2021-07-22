<?php
namespace App\Http\Controllers\Followup;

use App\Http\Controllers\BackendController;
use App\Http\Logic\MessageLogic;
use App\Http\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NewsController extends BackendController
{
    public function __construct()
    {
        parent::__construct();
        $this->logic = new MessageLogic();
        $this->model = new Message();
    }

    public function index(Request $request)
    {
        $hospital_id = $request->input('hospital_id');
        $keshi_id = $request->input('keshi_id');
        $followup_group_id = $request->input('followup_group_id');

        $where = [];
        $where['m.type'] = 1;
        $where['m.terminal_type'] = 2;
        $where['m.is_del'] = 0;

        if ($this->admin_id != 1){
            $where['m.hospital_id'] = $this->hospital_id;
        }elseif($request->input('hospital_id')){
            $where['m.hospital_id'] = $request->input('hospital_id');
        }

        if ($keshi_id){
            $where['m.department_id'] = $keshi_id;
        }else if(!empty($this->department_id)){
            $where['m.department_id'] = $this->department_id;
        }

        if ($followup_group_id){
            $where['m.followup_group_id'] = $followup_group_id;
        }

        $list = $this->logic->getListArr($where);

        $this->getDeps();//科室
        $this->getfollowupgroup();//随访组
        $list->appends($_GET);

        return admin_view('news.index',compact('list'));
    }

    

}