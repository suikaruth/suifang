<?php

namespace App\Http\Middleware;

use App\Http\Logic\MenuLogic;
use App\Http\Models\AdminLog;
use App\Http\Models\Menu;
use App\Http\Models\Role;
use App\Http\Models\RoleMp;
use Closure;
use Illuminate\Support\Facades\Auth;

class AdminAuth
{
    protected $except = ['followup/schedule/*','followup/patient/*','followup/medical/*','followup/followupgroup/changeFollowupGroup'];

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if(!Auth::check()){
            return redirect(url('/followup/login'));
        }

        $adminId = Auth::id();
        $adminInfo = Auth::user();

        $roleModel = new Role();
        $role = $roleModel->getInfo($adminInfo['role_id']);

        $adminLogModel = new AdminLog();
        $log = $adminLogModel->selectOne(['admin_id'=>$adminId],['id'=>'DESC']);
        if(!empty($log)){
            $adminInfo['login_time'] = $log['created_at'];
        }
        view()->share('adminInfo', $adminInfo);
        $rules = explode(',',$role['rules']);

        $menuModel = new Menu();
        //获取当前菜单信息
        $currentMenu = $menuModel->selectOne(['url'=>BASE_URI]);
        if (!empty($currentMenu['pid'])){
            $menuInfo = $menuModel->getInfo($currentMenu['pid']);
            if (!empty($menuInfo['name'])){
                $currentMenu['parent_name'] = $menuInfo['name'];
            }
        }
        $isAjax = isset($_SERVER["HTTP_X_REQUESTED_WITH"]) && strtolower($_SERVER["HTTP_X_REQUESTED_WITH"])=="xmlhttprequest" ? true : false ;
        $allowMenus = [
            '/followup/index/dashboard',
        ];

        if((!in_array($currentMenu['id'],$rules) || empty($role) ) && $adminId != 1 && CONTROLLER_NAME != 'ajax' && !in_array(BASE_URI,$allowMenus) && !$this->shouldPassThrough($request)){
            if($isAjax){
                return response()->json(['code'=>100,'msg'=>'您没有权限操作']);
            }else{
                return abort('401','你没有权限执行');
            }
        }

        $menuModel = new Menu();
        $menuLogic = new MenuLogic();
        if($adminId != 1 && $role['id'] != 1){
            $menus = $menuModel->selectData(['is_hide'=>0],['sort'=>'DESC'])->whereIN('id',$rules)->toArray();
        }else{
            $menus = $menuModel->selectData(['is_hide'=>0],['sort'=>'DESC'])->toArray();
        }
        // 获取过滤后的菜单树
        $menuTree = list_to_tree($menus,'id','pid','child');
        // 菜单转换为视图
        $menuView = $menuLogic->menuToView($menuTree);
        // 菜单自动选择
        $menuView = $menuLogic->selectMenu($menuView, $currentMenu);
        // 获取面包屑
        $crumbsView = $menuLogic->getCrumbsView();

        view()->share('menuInfo',$currentMenu);
        // 菜单视图
        view()->share('menu_view', $menuView);
        // 面包屑视图
        view()->share('crumbs_view', $crumbsView);

        return $next($request);
    }


    public function shouldPassThrough($request)
    {
        foreach ($this->except as $uri) {
            if ($request->is($uri)) {
                return true;
            }
        }
        return false;
    }

}
