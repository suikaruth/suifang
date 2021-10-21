<?php

namespace App\Http\Controllers\Followup;

use App\Http\Controllers\BackendController;
use App\Http\Logic\MessageLogic;
use Illuminate\Http\Request;

class NewsController extends BackendController
{
    public function __construct()
    {
        parent::__construct();
        $this->logic = new MessageLogic();
    }

    public function index(Request $request)
    {
        $list = $this->logic->getListArr($request,$this->hospital_id,$this->department_id);
        $list->appends($_GET);

        return admin_view('news.index', compact('list'));
    }


}