<?php
/**
 * Created by PhpStorm.
 * User: alan
 * Date: 17/5/2
 * Time: 上午9:34
 */
namespace App\Http\Logic;


class BaseLogic
{
    public $model;

    /**
     * 成功返回消息
     * @author alan
     * @param string $code
     * @param string $msg
     * @param string $data
     * @return array
     */
    public function success($msg = '操作成功',$code = '200', $data= '',$id = 0){
        return $msg = [
            'code' => $code,
            'msg'  => $msg,
            'data' => $data,
            'url'  => '',
            'id'   => $id,
        ];
    }
    /**
     * 失败返回消息
     * @author alan
     * @param string $code
     * @param string $msg
     * @param string $data
     * @return array
     */
    public function fail($msg = '操作失败',$code = '100' ,$data= '',$id = 0){
        return $msg = [
            'code' => $code,
            'msg'  => $msg,
            'data' => $data,
            'url'  => '',
            'id'   => $id,
        ];
    }

    /**
     * 编辑、添加
     * @author alan
     * @param $data
     * @param int $adminId
     */
    public function edit($data){
        if(empty($data)) return false ; //如果data为空,则直接返回false
        //删除不必要的参数
        if(isset($data['_token']))
            unset($data['_token']);
        if(isset($data['_url']))
            unset($data['_url']);

        $id = $data['id'];
        if($id == 0){ //添加
            unset($data['id']);
            $this->model->created_at = date('Y-m-d H:i:s',time());
        }else{ //编辑
            $this->model = $this->model->find($id);
            $this->model->updated_at = date('Y-m-d H:i:s',time());
        }
        foreach($data as $key=> $value){
            if($value == null) $value = '';
            $this->model->$key = $value ;
        }
        $rs = $this->model->save();
        if($rs){
            return $this->success('保存成功',200,'', $this->model->id);
        }else{
            return $this->fail('保存失败');
        }
    }

    /**
     * 根据Ids软删除
     * @param $ids
     * @return array
     */
    public function drop($ids){
        if(empty($ids)){
            return $this->fail('Ids不存在');
        }
        $rs = $this->model->doDrop($ids);
        if($rs){
            return $this->success('删除成功');
        }else{
            return $this->fail('删除失败,请重试');
        }
    }

    /**
     *
     */
    public function getInfo($id){
        return $this->model->getInfo($id);
    }

    public function getById($id,$with = '')
    {
        if($with)
            return $this->model->with($with)->find($id);
        else
            return $this->model->find($id);
    }

    public function getOne($where){
        return $this->model->where($where)->first();
    }
}