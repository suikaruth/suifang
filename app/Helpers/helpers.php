<?php

use App\Http\Models\Admin;
use App\Http\Models\FollowupGroup;
use App\Http\Models\Hospital;
use App\Http\Models\Department;
use App\Http\Models\Role;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Carbon\Carbon;

/**
 * 把返回的数据集转换成Tree
 * @param array $list 要转换的数据集
 * @param string $pid parent标记字段
 * @param string $level level标记字段
 * @return array
 */
if (!function_exists('list_to_tree')) {
    function list_to_tree($list, $pk = 'id', $pid = 'pid', $child = '_child', $root = 0)
    {

        // 创建Tree
        $tree = [];
        if (is_array($list)) {
            // 创建基于主键的数组引用
            $refer = [];
            foreach ($list as $key => $data) {
                $refer[$data[$pk]] =& $list[$key];
            }

            foreach ($list as $key => $data) {
                // 判断是否存在parent
                $parentId = $data[$pid];
                if ($root == $parentId) {
                    $tree[] =& $list[$key];
                } else if (isset($refer[$parentId])) {
                    $parent =& $refer[$parentId];
                    if (is_object($parent)) {
                        $parent = $parent->toArray();
                    }
                    $parent[$child][] =& $list[$key];
                }
            }
        }
        return $tree;
    }
}


/**
 *  生成指定长度的随机字符串(包含大写英文字母, 小写英文字母, 数字)*
 * @param int $length 需要生成的字符串的长度
 * @return string 包含 大小写英文字母 和 数字 的随机字符串
 */
if (!function_exists('randomString')) {
    function randomString($length)
    {
        //生成一个包含 大写英文字母, 小写英文字母, 数字 的数组
        $arr = array_merge(range(0, 9), range('a', 'z'), range('A', 'Z'));

        $str = '';
        $arr_len = count($arr);
        for ($i = 0; $i < $length; $i++) {
            $rand = mt_rand(0, $arr_len - 1);
            $str .= $arr[$rand];
        }

        return $str;
    }
}

if (!function_exists('qrCode')) {
    function qrCode($logo, $size, $path, $url, $absolute = false)
    {
//         if (!file_exists(public_path($path))) {
//             mkdir(public_path($path));
//         }
        is_dir(public_path($path)) || mkdir(public_path($path), 0755, true);

        QrCode::format('png')
            ->size($size)
            ->merge($logo, .15, $absolute)
            ->generate($url, $path . '/qrcode.png');
    }
}

if (!function_exists('get_rnd_num')) {
    function get_rnd_num($len)
    {
        $str = '';
        for ($i = 0; $i < $len; $i++) {
            $str .= chr(mt_rand(48, 57));
        }
        return $str;
    }
}

if (!function_exists('xml_to_array')) {
    function xml_to_array($xml)
    {
        $reg = "/<(\w+)[^>]*>([\\x00-\\xFF]*)<\\/\\1>/";
        if (preg_match_all($reg, $xml, $matches)) {
            $count = count($matches[0]);
            for ($i = 0; $i < $count; $i++) {
                $subxml = $matches[2][$i];
                $key = $matches[1][$i];
                if (preg_match($reg, $subxml)) {
                    $arr[$key] = xml_to_array($subxml);
                } else {
                    $arr[$key] = $subxml;
                }
            }
        }
        return $arr;
    }
}

if (!function_exists('sendMsg')) {
    function sendMsg($param)
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>
                <root>
                    <username>' . $param['username'] . '</username>
                    <password>' . $param['password'] . '</password>
                    <veryCode>' . $param['veryCode'] . '</veryCode>
                    <mobile>' . $param['mobile'] . '</mobile>
                    <content>' . $param['content'] . '</content>
                    <msgtype>' . $param['msgtype'] . '</msgtype>
                    <tempid>' . $param['tempid'] . '</tempid>
                    <code>' . $param['code'] . '</code>
                </root>';
        return array('arg0' => $xml);
    }
}


if (!function_exists('sendSms')) {
    function sendSms($mobile, $message, $config)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $config['send_url']);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 30);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_HEADER, FALSE);

        curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        curl_setopt($ch, CURLOPT_USERPWD, 'api:key-' . $this->smsApiKey);

        curl_setopt($ch, CURLOPT_POST, TRUE);
        curl_setopt($ch, CURLOPT_POSTFIELDS, array('mobile' => $mobile, 'message' => $message . '【中普达科技】'));

        $res = curl_exec($ch);
        curl_close($ch);

        $res = json_decode($res, true);

        if ($res['error'] == 0 && $res['msg'] == 'ok') {
            return true;
        } else {
            return false;
        }
    }
}

/**
 * 获取随机数
 */
if (!function_exists('getRandom')) {
    function getRandom()
    {
        return rand(100000, 999999);
    }
}

/**
 * 选择下拉框组件
 *
 * @param array $arr
 * @param int or string $selected
 * @param string $show_field 支持多个字段显示 格式field_a,field_b
 * @param string $val_field
 * @return    string
 * @author    alan
 */
if (!function_exists('makeOption')) {
    function makeOption($arr, $selected = '', $show_field = '', $val_field = '')
    {
        $ret = '';
        $show_field_arr = explode(',', $show_field);
        if (is_array($arr)) {
            foreach ($arr as $k => $v) {
                $show_text = '';
                if (is_array($v)) {
                    foreach ($show_field_arr as $s) {
                        $show_text .= $v[$s] . ' ';
                    }
                    $show_text = substr($show_text, 0, -1);
                    $val_field && $k = $v[$val_field];
                } else {
                    $show_text = $v;
                }
                $sel = '';
                if ($selected && $k == $selected) {
                    $sel = 'selected="selected"';
                }
                $ret .= '<option value="' . $k . '" ' . $sel . '>' . $show_text . '</option>';
            }
        }
        return $ret;
    }
}

/**
 * 生成复选框checkbox
 *
 * @param array $arr
 * @param string $name
 * @param string or $checked_array
 * @param int $per_line
 * @param string $value_field
 * @param string $text_field
 * @return    string
 * @author    alan
 */
if (!function_exists('makeCheckbox')) {
    function makeCheckbox($arr, $name, $checked_array = [], $per_line = 1, $value_field = '', $text_field = '', $class = 'lay-skin="primary"', $label = '')
    {
        $ret = '';
        $i = 0;
        foreach ($arr as $k => $v) {
            $show_name = $name . '[]';
            $show_id = $name . '_' . $k;
            if ($i % $per_line == 0 && $label == '') {
                $ret .= '<div>';
            }
            if (is_array($v)) {
                $s_v = $v[$value_field];
                $s_t = $v[$text_field];
            } else {
                $s_v = $k;
                $s_t = $v;
            }
            $checked = '';
            if ($checked_array && in_array($s_v, $checked_array)) {
                $checked = 'checked="checked"';
            }
            $cls = '';
            if ($class) {
                $cls = $class;
            }
            if ($label) {
                $ret .= "<{$label}{$cls}>" . '<input type="checkbox" name="' . $show_name . '" id="' . $show_id . '" value="' . $s_v . '" ' . $checked . '><label for="' . $show_id . '">' . $s_t . '</label>' . "</{$label}>";
            } else {
                $ret .= '<input type="checkbox" name="' . $show_name . '" id="' . $show_id . '" value="' . $s_v . '" title="' . $s_t . '"' . $checked . $cls . '>';
            }
            $i++;
            if ($i % $per_line == 0 && $label == '') {
                $ret .= '</div>';
            }
        }
        //最后一个DIV 补全
        if ($i % $per_line != 0 && $label == '') {
            $ret .= '</div>';
        }
        return $ret;
    }
}


/**
 * 生成单选按钮radio
 *
 * @param array $arr
 * @param int or string $check
 * @param string $name
 * @param string $id
 * @param string $val
 * @param string $field
 * @param int $show_num
 * @return    string
 * @author    alan
 */
if (!function_exists('makeRadio')) {
    function makeRadio($arr, $check = '', $name = '', $id = '', $val = '', $field = '', $show_num = 10)
    {
        $ret = '';
        $m = 1;
        if (is_array($arr)) {
            foreach ($arr as $k => $v) {
                $show_name = $name;
                $show_id = $name . '_' . $k;
                if (is_array($v)) {
                    $show_val = $v[$val];
                    $show_field = $v[$field];
                } else {
                    $show_val = $k;
                    $show_field = $v;
                }
                $sel = '';
                if ($k == $check) {
                    $sel = 'checked="checked"';
                }
                $ret .= '<input type="radio" name="' . $show_name . '" id="' . $show_id . '" value="' . $show_val . '" ' . $sel . '" title="' . $show_field . '">';
                $ret .= $show_field;
                if ($m % $show_num == 0) {
                    $ret .= '<br>';
                }

                $m++;
            }
            $ret = rtrim($ret);
        }
        return $ret;
    }
}
/**
 * @author alan
 * @date 2017-05-12
 * 生成单号
 */
if (!function_exists('')) {
    function build_no($prex = '')
    {
        return $prex . date('Ymd') . substr(implode(NULL, array_map('ord', str_split(substr(uniqid(), 7, 13), 1))), 0, 8);
    }
}

/**
 * @author alan
 * @date 2017-05-15
 * 创建目录
 */
if (!function_exists('mkdirs')) {
    function mkdirs($path, $mode = 0777)
    {
        if (is_dir($path) || @mkdir($path, $mode)) return TRUE;
        if (!mkdirs(dirname($path), $mode)) return FALSE;
        return @mkdir($path, $mode);
    }
}

/**
 * 管理平台 视图化方法
 * @param string $name
 * @return mixed
 */
if (!function_exists('admin_view')) {
    function admin_view($name)
    {
        $args = func_get_args();
        $args[0] = 'backend.' . $name;

        return call_user_func_array('view', $args);
    }
}

if (!function_exists('is_weixin')) {
    function is_weixin()
    {
        if (strpos($_SERVER['HTTP_USER_AGENT'], 'MicroMessenger') !== false) {
            return true;
        }
        return false;
    }
}

/**
 * @author alan
 * @date 2017-11-29
 * curl GET
 */
if (!function_exists('curlGet')) {
    function curlGet($url)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        $data = curl_exec($ch);
        if (curl_errno($ch)) {
            return false;
        }
        curl_close($ch);
        return $data;
    }
}
/**
 * @author alan
 * @date 2017-11-29
 * curl Post
 */
if (!function_exists('curlPost')) {
    function curlPost($url, $curl_post = [])
    {
        $ch = curl_init(); //初始化
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_BINARYTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, 1);  //post提交方式
        curl_setopt($ch, CURLOPT_POSTFIELDS, $curl_post);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        $data = curl_exec($ch);
        if (curl_errno($ch)) {
            return false;
        }
        curl_close($ch);
        return $data;
    }
}

if (!function_exists('objToArr')) {
    function objToArr($array)
    {
        if (is_object($array)) {
            $array = (array)$array;
        }
        if (is_array($array)) {
            foreach ($array as $key => $value) {
                $array[$key] = objToArr($value);
            }
        }
        return $array;
    }
}

if (!function_exists('arrToObj')) {
    function arrToObj($array)
    {
        if (!is_array($array)) return;

        foreach ($array as $k => $v) {
            if (is_array($v) || is_object($v)) {
                $array[$k] = (object)arrToObj($v);
            }
        }
        return (object)$array;
    }
}

/**
 * 获取当前时间
 */
if (!function_exists('now')) {
    function now($tz = null)
    {
        return Carbon::now($tz);
    }
}

/**
 * 格式化时间戳
 */
if (!function_exists('formatTime')) {
    function formatTime($val)
    {
        return $val ? Carbon::createFromTimestamp($val)->toDateString() : '';
    }
}

/**
 * 返回日期格式
 */
if (!function_exists('formatDate')) {
    function formatDate($val)
    {
        return (strtotime($val) > 0) ? Carbon::parse($val)->toDateString() : '';
    }
}

/**
 * 返回当前随访组.
 *
 * @return mixed
 */
if (!function_exists('currentGroup')) {
    function currentGroup()
    {
        return app('group_service');
    }
}


/**
 * 判断用户是否是特殊角色.
 *
 * @return mixed
 */
if (!function_exists('isExceptRole')) {
    function isExceptRole($roles)
    {
        return str_contains(implode(',', $roles), ['超级管理员']);
    }
}


/**
 * 获取医院下的随访组数据
 * @return Hospital[]|\Illuminate\Database\Eloquent\Collection
 */
if (!function_exists('getGroupsByHospital')) {
    function getGroupsByHospital($hospital_id = '')
    {

        $group_ids = getGroupsByRole();
        $original_data = Hospital::query()
            ->with(['groups' => function ($query) use ($group_ids) {
                $query->when($group_ids, function ($query) use ($group_ids) {
                    return $query->whereIn('followup_group_id', $group_ids);
                });
            }])
            ->when($hospital_id, function ($query) use ($hospital_id) {
                $hospital_id = is_array($hospital_id) ? $hospital_id : [$hospital_id];
                return $query->whereIn('id', $hospital_id);
            })
            ->where('is_del', 0)
            ->get();

        return $original_data->pluck('groups')->collapse();

    }

}

/**
 * 获取科室下的随访组数据
 * @return Hospital[]|\Illuminate\Database\Eloquent\Collection
 */
if (!function_exists('getGroupsByDepartment')) {
    function getGroupsByDepartment($department_id = '')
    {
        $group_ids = getGroupsByRole();
        $original_data = Department::query()
            ->with(['groups' => function ($query) use ($group_ids) {
                $query->when($group_ids, function ($query) use ($group_ids) {
                    return $query->whereIn('followup_group_id', $group_ids);
                });
            }])
            ->when($department_id, function ($query) use ($department_id) {
                $department_id = is_array($department_id) ? $department_id : [$department_id];
                return $query->whereIn('depart_id', $department_id);
            })
            ->where('is_del', 0)
            ->get();

        return $original_data->pluck('groups')->collapse();

    }
}


/**
 * 获取当前用户下的随访组数据
 * @return Hospital[]|\Illuminate\Database\Eloquent\Collection
 */
if (!function_exists('getGroupsByRole')) {
    function getGroupsByRole()
    {
        $admin_user = Auth::guard('admin')->user();
        $admin_role = $admin_user->role->isNotEmpty() ? $admin_user->role->pluck('type', 'name')->toArray() : [];

        $group_ids = [];

        if( isExceptRole(array_keys($admin_role))){
            $group_ids = FollowupGroup::query()->where('is_del', 0)->pluck('id')->toArray();
        }else{

            if (in_array(Role::TYPE_HOSPITAL, $admin_role)) {
                //用户绑定的医院数据、科室数据、随访组数据
                $original_admin = Admin::query()->with('hospitals.groups')->find($admin_user->id);
                $group_ids = $original_admin->hospitals->pluck('groups')->collapse()->pluck('followup_group_id')->unique()->all();
            }

            if (in_array(Role::TYPE_GROUP, $admin_role)) {
                //用户绑定的随访组
                $group_ids = $admin_user->group->pluck('id')->toArray();
            }

        }
        
        return $group_ids;

    }
}


