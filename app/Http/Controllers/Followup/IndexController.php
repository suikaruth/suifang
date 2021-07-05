<?php

namespace App\Http\Controllers\Followup;

use App\Http\Controllers\BackendController;
use App\Http\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class IndexController extends BackendController
{

    public function dashboard()
    {
        $data = array();
        $data['os'] = php_uname('s');
        $data['method'] = php_sapi_name();
        $data['phpversion'] = PHP_VERSION;
        $data['serverName'] = $_SERVER['HTTP_HOST'];
        $data['port'] = $_SERVER['SERVER_PORT'];
        $data['web'] = $_SERVER['SERVER_SOFTWARE'];
        $data['http'] = $_SERVER["SERVER_PROTOCOL"];
        $data['httpstatus'] = $_SERVER["HTTP_CONNECTION"];
        $data['upload_enable'] = ini_get('file_uploads');
        $data['file_max_size'] = ini_get('post_max_size');
        $data['charset'] = ini_get('default_charset');
        return view('backend.basic.dashboard',compact('data'));
    }


    public function passwordReset(Request $request){

        if($this->isPost()){
            $check = $request->input('check');
            $userId = Auth::id();
            $post = $request->all();

            $password = $post['password'];
            $new_passowrd = $post['new_password'];
            $confirm_password = $post['confirm_password'];
            $adminModel = new Admin();
            if($check){
                $adminInfo = $adminModel->getInfo($userId);
                if(Hash::check($password, $adminInfo['password'])){
                    return $this->ajaxReturn(['ok'=>'原密码正确']);
                }else{
                    return $this->ajaxReturn(['error'=>'原密码错误']);
                }
            }

            if($new_passowrd != $confirm_password ){
                return $this->ajaxReturn(['code'=>100,'msg'=>'新密码和确认密码不一致,请重新输入']);
            }

            if($new_passowrd == $password ){
                return $this->ajaxReturn(['code'=>100,'msg'=>'新密码和旧密码不能一致,请重新输入']);
            }
            //修改密码并退出
            $adminModel = $adminModel->find($userId);
            $adminModel->password = Hash::make($new_passowrd);
            $adminModel->save();

            //Auth::logout();
            return $this->ajaxReturn(['code'=>200,'msg'=>'密码修改成功']);
        }

        return view('backend.basic.passwordReset');
    }


}
