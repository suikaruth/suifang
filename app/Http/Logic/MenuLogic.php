<?php
/**
 * Created by PhpStorm.
 * User: alan
 * Date: 17/5/2
 * Time: 上午9:34
 */
namespace App\Http\Logic;

use App\Http\Models\Menu;

class MenuLogic extends BaseLogic{

    // 面包屑
    public static $crumbs       = [];
    // 菜单Select结构
    public static $menuSelect   = [];


    public function __construct(array $attributes = [])
    {
        $this->model = new Menu();
    }

    /**
     * 列表
     */
    public function getList($where=[],$field=['*'],$orderBy=['created_at'=>'desc'],$limit=20,$groupBy='',$orWhere=[]){
        $where['is_del'] = 0;
        return $this->model->where($where)->orWhere($orWhere)->select($field)->orderBy($orderBy[0],$orderBy[1])->paginate($limit);
    }

    /**
     * 菜单转视图
     */
    public function menuToView($menu_list = [], $child = 'child')
    {
        $menu_view = '';
        //遍历菜单列表
        foreach ($menu_list as $menu_info) {
            $url = url($menu_info['url']);
            if (!empty($menu_info[$child])) {
                $icon = empty($menu_info['icon']) ? 'fa-dot-circle-o' : $menu_info['icon'];
                $menu_view.=  "<li menu_id='".$menu_info['id']."'>
                                 <a href='$url'><i class='fa $icon'></i> <span>".$menu_info['name']."</span>
                                   <span class='pull-right-container'>
                                     <i class='fa fa-angle-left pull-right'></i>
                                   </span>
                                 </a>
                                 <ul class='treeview-menu'>".$this->menuToView($menu_info[$child],  $child)."</ul>
                               </li>";
            } else {
                $icon = empty($menu_info['icon']) ? 'fa-circle-o' : $menu_info['icon'];
                $menu_view .= "<li menu_id='".$menu_info['id']."'><a href='$url'><i class='fa $icon'></i> <span>".$menu_info['name']."</span></a></li>";
            }
        }
        return $menu_view;
    }


    /**
     * 菜单选择
     */
    public function selectMenu($menu_view = '', $menu_info)
    {
        // 获取自己及父菜单列表
        $this->getParentMenuList($menu_info['id']);

        // 选中面包屑中的菜单
        foreach (self::$crumbs as $menu_info) {
            $replace_data = "menu_id='".$menu_info['id']."'";
            $menu_view = str_replace($replace_data, " class='active' ", $menu_view);
        }
        return $menu_view;
    }

    /**
     * 获取自己及父菜单列表
     */
    public function getParentMenuList($menu_id = 0)
    {
        $menu_info = $this->model->selectOne(['id' => $menu_id]);
        !empty($menu_info['pid']) && $this->getParentMenuList($menu_info['pid']);
        self::$crumbs [] = $menu_info;
    }

    /**
     * 获取面包屑
     */
    public function getCrumbsView()
    {
        $crumbs_view = "<ol class='breadcrumb'>";
        foreach (self::$crumbs as $menu_info) {
            $icon = empty($menu_info['icon']) ? 'fa-circle-o' : $menu_info['icon'];
            $crumbs_view .= "<li><a><i class='fa $icon'></i> ".$menu_info['name']."</a></li>";
        }
        $crumbs_view .= "</ol>";
        return $crumbs_view;
    }

    /**
     * 菜单转Select
     */
    public function menuToSelect($menu_list = [], $level = 0, $name = 'name', $child = 'child')
    {

        foreach ($menu_list as $info) {
            $tmp_str = str_repeat("&nbsp;", $level * 4);
            $tmp_str .= "├";
            $info['level'] = $level;
            $info[$name] = empty($level) || empty($info['pid']) ? $info[$name] . "&nbsp;" : $tmp_str . $info[$name] . "&nbsp;";
            if (!array_key_exists($child, $info)) {
                array_push(self::$menuSelect, $info);
            } else {
                $tmp_ary = $info[$child];
                unset($info[$child]);
                array_push(self::$menuSelect, $info);
                $this->menuToSelect($tmp_ary, ++$level, $name, $child);
            }
        }
        return self::$menuSelect;
    }

}