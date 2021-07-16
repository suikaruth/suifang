<?php
/**
 * Created by PhpStorm.
 * User: alan
 * Date: 17/5/2
 * Time: 上午9:34
 */
namespace App\Http\Logic;

use App\Http\Models\Admin;
use App\Http\Models\AdminLog;
use function EasyWeChat\Payment\get_client_ip;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginLogic extends BaseLogic{
    /**
     * @author alan
     * @param $username
     * @param $password
     * @param $verify
     * @return boolean
     */
    public function login($username,$password,$verify){
        if (empty($username) || empty($password)) {
            return $this->fail('账号或密码不能为空');
        }

//        if (empty($verify)) {
//            return $this->fail('验证码不能为空');
//        }
//        $milkcaptcha = session()->get('milkcaptcha');
//        if ($milkcaptcha != $verify) {
//            return $this->fail('验证码输入错误');
//        }

        $adminModel = new Admin();
        $adminInfo = $adminModel->selectOne(['user_number'=>$username]);

        if (empty($adminInfo)) {
            return $this->fail('用户不存在');
        }


        if($adminInfo['status'] != 1){
            return $this->fail('账号已被禁用');
        }

        if(Auth::attempt(['user_number' =>  $username, 'password' => $password,'is_del'=>0])){
            $adminlogModel = new AdminLog();

            $admin = Auth::user();
            $adminlogModel->admin_id = Auth::id();
            $adminlogModel->admin_name = $admin['username'];
            $adminlogModel->ip = get_client_ip();
            $adminlogModel->created_at = date('Y-m-d H:i:s',time());
            $adminlogModel->save();

            return $this->success('登录成功');
        } else {
            return $this->fail('密码输入错误');
        }
    }
}