<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function __construct()
    {
        error_reporting(E_ALL ^E_NOTICE);
        $this->initConfig();
    }

    public function initConfig(){
        $request_uri = substr($_SERVER['REQUEST_URI'],1);
        $uris = explode('/',$request_uri);
        $module_name = !empty($uris[0]) ? $uris[0] : 'admin';
        $controller_name = !empty($uris[1]) ? $uris[1] :'index';

        if(strpos($uris[2],'?') !== false){
            $params = explode('?',$uris[2]);
            $uris[2] = $params[0];
        }
        $action_name = !empty($uris[2]) ? $uris[2] :'dashboard';

        define('MODULE_NAME', $module_name);
        define('CONTROLLER_NAME',$controller_name);
        view()->share('CONTROLLER_NAME', $controller_name);
        define('ACTION_NAME', $action_name);
        if ($action_name == 'index'){
            $params = $this->convertUrlQuery($_SERVER['QUERY_STRING']);
            foreach ($params as &$val){
                $val = urldecode($val);
            }
            //跳转参数 cookie存储
            unset($params['_url']);
            setcookie("query_string",base64_encode('?'.http_build_query($params)),time()+7200,'/');
        }
        define('BASE_URI','/'.$module_name.'/'.$controller_name.'/'.$action_name);
    }

    /**
     * 将字符串变为参数
     * @param string
     * @return $array_query
     */
    function convertUrlQuery($query)
    {
        $queryParts = explode('&', $query);
        $params = array();
        foreach ($queryParts as $param) {
            $item = explode('=', $param);
            $params[$item[0]] = $item[1];
        }
        return $params;
    }
    /**
     * 将参数变为字符串
     * @param $array_query
     * @return string string
     */
    function getUrlQuery($array_query)
    {
        $tmp = array();
        foreach($array_query as $k=>$param)
        {
            $tmp[] = $k.'='.$param;
        }
        $params = implode('&',$tmp);
        return $params;
    }

    public function isGet()
    {
        return $_SERVER['REQUEST_METHOD']=="GET" ? true : false ;
    }

    public function isPost()
    {
        return $_SERVER['REQUEST_METHOD']=="POST" ? true : false ;
    }

    public function isAjax()
    {
        return isset($_SERVER["HTTP_X_REQUESTED_WITH"]) && strtolower($_SERVER["HTTP_X_REQUESTED_WITH"])=="xmlhttprequest" ? true : false ;
    }

    /**
     * 传变量到视图
     * @param $key
     * @param $value
     */
    public function assign($key,$value){
        view()->share($key,$value);
    }

    /**
     * @author alan
     * @date 2017-05-02
     * @param $msg
     * @param $type
     * @return mixed
     */
    public function ajaxReturnWithQuery($msg= ['code' => 200, 'msg'  => '操作成功', 'data' => ''],$type='json')
    {
        if(array_key_exists('url',$msg))
            $msg['url'] .= base64_decode($_COOKIE["query_string"]);
        switch($type){
            case 'json':
                return response()->json($msg);
                break;
            case 'jsonp':
                $request = new Request();
                return response()->json($msg)
                    ->setCallback($request->input('callback'));
                break;

            default:
                return response()->json($msg);
        }
    }
    /**
     * @author alan
     * @date 2017-05-02
     * @param $msg
     * @param $type
     * @return mixed
     */
    public function ajaxReturn($msg= ['code' => 200, 'msg'  => '操作成功', 'data' => ''],$type='json')
    {
        switch($type){
            case 'json':
                return response()->json($msg);
                break;
            case 'jsonp':
                $request = new Request();
                return response()->json($msg)
                    ->setCallback($request->input('callback'));
                break;

            default:
                return response()->json($msg);
        }
    }

    /**
     * @author alan
     * @date 2017-05-02
     * @param $url
     * @param $params
     * @return \Illuminate\Http\RedirectResponse
     */
    public function redirect($url='/', $params=[])
    {
        $url = env('APP_URL').$url ;
        return redirect($url)->with($params);
    }
}
