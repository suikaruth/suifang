<?php

namespace App\Http\Controllers\Followup;

use App\Http\Logic\LoginLogic;
use App\Http\Requests;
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
        if($this->isPost()){
            $username = $request->input('username');
            $password = $request->input('password');
            $verify = $request->input('verify');

            $loginLogic = new LoginLogic();
            $msg = $loginLogic->login($username,$password,$verify);
            $msg['url'] = '/followup/medical/record';
            //add by Hex@20211012 for 获取用户所属随访组数据
            $groups = count($this->guard()->user()->group->toArray());
            currentGroup()->chose(($groups > 0)?$groups[0]['id']:0);
            $msg['groups'] = $groups;

            return $this->ajaxReturn($msg);
        }
       return view('backend.basic.login');
    }

    /**
     * 验证码
     */
    public function captcha(){
        //生成验证码图片的Builder对象，配置相应属性
        $builder = new CaptchaBuilder();
        //可以设置图片宽高及字体
        $builder->build($width = 100, $height = 40, $font = null);
        //获取验证码的内容
        $phrase = $builder->getPhrase();

        //把内容存入session
        session()->put('milkcaptcha',$phrase);
        //生成图片
        header('Content-type: image/jpeg');
        return $builder->output();
    }

    /**
     * 注销登录
     */
    public function logout()
    {
        Auth::logout();
        $msg = ['code'=>200,'msg'=>'注销成功','data'=>'','url'=>'/followup/login'];
        return $this->ajaxReturn($msg);
    }
}
