<?php

namespace App\Http\Controllers\Followup;

use App\Http\Controllers\BackendController;
use App\Http\Logic\MenuLogic;
use App\Http\Models\Menu;
use Illuminate\Http\Request;


class MenuController extends BackendController
{
    public function __construct()
    {
        parent::__construct();
        $this->logic = new MenuLogic();
        $this->model = new Menu();
    }

    /**
     * 列表
     */
    public function index(Request $request)
    {
        $where = [];
        $orWhere = [];
        if($_GET['pid'] != ''){
            $where[] = ['pid','=',$_GET['pid']];
            $orWhere[] = ['id','=',$_GET['pid']];
        }
        $list = $this->logic->getList($where,'*',['created_at','desc'],20,'',$orWhere);
        $list->appends($_GET);
        $this->assign('list',$list);
        foreach($list as &$item){
            $item['format_is_hide'] = $this->model->mp_is_hide[$item['is_hide']];
        }

        $menu_select = $this->model->selectData()->toArray();
        $this->assign('menu_select', $menu_select);

        return view('backend.menu.menu_index');
    }

    /**
     * 编辑、添加
     */
    public function edit(Request $request, $id = 0){
        if($this->isPost()){
            $post = $request->all();
            $menuLogic = new MenuLogic();
            $msg = $menuLogic->edit($post);
            $msg['url'] = '/followup/menu/index';
            return $this->ajaxReturnWithQuery($msg);
        }
        $info = $this->logic->getInfo($id);
        $menus = $this->model->selectData(['is_hide'=>0])->toArray();
        $menuTree = list_to_tree($menus,'id','pid','child');
        $menu_select = $this->logic->menuToSelect($menuTree);
        $this->assign('menu_select', $menu_select);
        return view('backend.menu.menu_edit')->with('info',$info);
    }

}
