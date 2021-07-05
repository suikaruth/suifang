<?php
/**
 * 菜单
 * @author: alan
 * @Date: 17/5/2
 */
namespace App\Http\Models;


class Menu extends Base {

    protected $table = 'menu';

    protected $primarykey = 'id';

    public $mp_is_hide =[
        0 => '否',
        1 => '是'
    ];


}