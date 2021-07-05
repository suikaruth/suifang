<?php
/**
 * Created by PhpStorm.
 * User: alan
 * Date: 17/5/2
 * Time: 上午9:34
 */
namespace App\Http\Logic;


class FileLogic extends BaseLogic{


    public function upload($file){
        $file_name = $file->getClientOriginalName();
        $file_ex = $file->getClientOriginalExtension();
        $newname = md5(uniqid().'-'.$file_name).'.'.$file_ex;
        $upload_path = public_path().'/followup/uploads/'.date('Y-m-d').'/';
        $file->move($upload_path, $newname);
        $last_index = strpos($file_name, '.');
        $original_name_id = substr($file_name,0, $last_index);
        return ['msg' => '上传成功', 'code' => '200', 'data' => env('APP_URL').'/followup/uploads/' . date('Y-m-d') . '/' . $newname, 'name' => $newname, 'original_name_id' => $original_name_id];
    }

}