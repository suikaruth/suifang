<?php

namespace App\Http\Controllers\Followup;

use App\Http\Logic\LoginLogic;
use App\Http\Models\FollowupGroup;
use App\Http\Models\Role;
use App\Http\Controllers\Controller;
use Gregwar\Captcha\CaptchaBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class LoginController extends Controller
{
    protected function guard()
    {
        return Auth::guard('admin');
    }

    /**
     * 登录
     */
    public function login(Request $request)
    {
        if ($this->isPost()) {
            $username = $request->input('username');
            $password = $request->input('password');
            $verify = $request->input('verify');

            $loginLogic = new LoginLogic();
            $msg = $loginLogic->login($username, $password, $verify);
            $msg['url'] = '/followup/medical/record';

            if (!$this->guard()->user()) {
                return $this->ajaxReturn($msg);
            }

            //未绑定角色
            if (collect($this->guard()->user()->role)->isEmpty()) {
                $msg['code'] = 100;
                $msg['msg'] = '暂无登录权限,请联系管理员！';
                return $this->ajaxReturn($msg);
            }

            $admin_role = $this->guard()->user()->role->pluck('type', 'name')->toArray();

            //非特殊角色用户
            if (!isExceptRole(array_keys($admin_role))) {

                //医院数据权限
                if (in_array(Role::TYPE_HOSPITAL, $admin_role)) {

                    //未绑定医院 不允许登录
                    $hospital = $this->guard()->user()->hospitals->count();

                    if (!$hospital) {
                        $msg['code'] = 100;
                        $msg['msg'] = '您未绑定医院,请联系管理员！';
                        return $this->ajaxReturn($msg);
                    }
                }

                //随访组数据权限
                if (in_array(Role::TYPE_GROUP, $admin_role)) {

                    $groups = $this->guard()->user()->group->count();

                    //未绑定随访组 不允许登录
                    if (!$groups) {
                        $msg['code'] = 100;
                        $msg['msg'] = '您未参与随访组,请联系管理员！';
                        return $this->ajaxReturn($msg);
                    }
                }

            }

            return $this->ajaxReturn($msg);
        }

        return view('backend.basic.login');
    }

    /**
     * 验证码
     */
    public
    function captcha()
    {
        //生成验证码图片的Builder对象，配置相应属性
        $builder = new CaptchaBuilder();
        //可以设置图片宽高及字体
        $builder->build($width = 100, $height = 40, $font = null);
        //获取验证码的内容
        $phrase = $builder->getPhrase();

        //把内容存入session
        session()->put('milkcaptcha', $phrase);
        //生成图片
        header('Content-type: image/jpeg');
        return $builder->output();
    }

    /**
     * 注销登录
     */
    public
    function logout()
    {
        Auth::logout();
        $msg = ['code' => 200, 'msg' => '注销成功', 'data' => '', 'url' => '/followup/login'];
        return $this->ajaxReturn($msg);
    }
}
