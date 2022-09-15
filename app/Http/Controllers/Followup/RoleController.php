<?php
namespace App\Http\Controllers\Followup;

use App\Http\Controllers\BackendController;
use App\Http\Models\Menu;
use App\Http\Models\Role;
use Illuminate\Http\Request;
use App\Http\Logic\RoleLogic;

class RoleController extends BackendController
{

    /**
     * constructer.
     *
     */
    public function __construct()
    {
        parent::__construct();
        $this->logic = new RoleLogic();
    }

    public function index(Request $request)
    {
        $where = [];
        $name = $request->input('name');
        if ($name){
            $where[] = ['name','like',"%".$name."%"];
        }
        $roles = $this->logic->getList($where);

        return admin_view('role.index',compact('roles'));
    }

    /**
     * 编辑、添加
     */
    public function edit(Request $request,$id = 0){
        if($this->isPost()){
            $post = $request->all();
            $msg = $this->logic->edit($post);
            $msg['url'] = '/followup/role/index';
            return $this->ajaxReturnWithQuery($msg);
        }
        $info = $this->logic->getInfo($id);

        $roleModel = new Role();
        $role = $roleModel->getInfo($id);
        $rules = [] ;
        if($role['rules'] != ''){
            $rules = explode(',',$role['rules']);
        }

        $menuModel = new Menu();
        $data = $menuModel->selectData([],['sort'=>'DESC'])->toArray();
        $menus = [];
        if(!empty($data)){
            foreach ($data as $item){
                $checked = false;
                if(in_array($item['id'],$rules)){
                    $checked = true;
                }
                $menus[] = [
                    'id'        => $item['id'],
                    'pId'       => $item['pid'],
                    'name'      => $item['name'],
                    'target'    => $item['url'],
                    'checked'   => $checked,
                    'open'      => true,
                ];
            }
        }
        $this->assign('menus', \GuzzleHttp\json_encode($menus));

        return admin_view('role.edit')->with('role',$info);
    }


}