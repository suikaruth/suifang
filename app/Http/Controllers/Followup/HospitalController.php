<?php

namespace App\Http\Controllers\Followup;

use App\Http\Controllers\BackendController;
use App\Http\Logic\HospitalLogic;
use App\Http\Models\Hospital;
use Illuminate\Http\Request;


class HospitalController extends BackendController
{
    /**
     * constructer.
     *
     */
    public function __construct()
    {
        parent::__construct();
        $this->logic = new HospitalLogic();
    }

    public function index(Request $request)
    {
        $list = Hospital::query()
            ->when((!$this->is_except_role), function ($query) use ($request) {
                return $query->where('id', $this->hospital_id);
            })
            ->when(($request->name??''), function ($query) use ($request) {
                return $query->where('hospital_name', 'like', '%' . $request->name . '%');
            })
            ->where('is_del', 0)
            ->paginate($this->pageSize);

        $list->appends($_GET);

        return admin_view('hospital.index',compact('list'));
    }

    /**
     * 添加
     */
    public function add(Request $request)
    {
        if($this->isPost()){
            Hospital::create([
                'hospital_name' => $request->hospital_name,
                'address' => $request->address,
                'is_del' => 0,
                'created_at' => now()
            ]);
            $msg = [
                'code' => '200',
                'msg'  => '操作成功',
                'data' => '',
                'url' => '/followup/hospital/index'
            ];
            return $this->ajaxReturnWithQuery($msg);
        }
        return admin_view('hospital.add');
    }


    /**
     * 编辑
     */
    public function edit(Hospital $info, Request $request)
    {
        if($this->isPost()){
            $post = $request->all();
            $post['updated_at'] = now();
            $info->update($post);
            $msg = [
                'code' => '200',
                'msg'  => '操作成功',
                'data' => $info,
                'url' => '/followup/hospital/index'
            ];
            return $this->ajaxReturnWithQuery($msg);
        }
        return admin_view('hospital.edit', compact('info'));
    }


}