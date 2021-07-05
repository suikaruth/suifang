<?php
/**
 * 后台视图组织.
 * User: alan
 * Date: 2017/9/4
 * Time: 16:21
 */
namespace App\Http\Composers;

use Illuminate\Contracts\View\View;
use App\Http\Models\Hospital;
use Illuminate\Support\Facades\Auth;

class BackendComposer
{
    /**
     * compose.
     *
     * @param View $view 视图对象
     */
    public function compose(View $view)
    {
        $model = new Hospital;
        $where = [];
        if(!empty(Auth::guard('admin')->user()->hospital_id))
            $where['id'] = Auth::guard('admin')->user()->hospital_id;
        $hospitals = $model->selectData($where);
        $view->with('hospitals', $hospitals);
    }

}