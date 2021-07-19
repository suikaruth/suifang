<?php
/**
 * Created by PhpStorm.
 * User: alan
 * Date: 17/5/2
 * Time: 上午11:26
 */
namespace App\Http\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Redis;

class Base extends Model{
    /**
     * 该模型是否被自动维护时间戳
     * @var bool
     */
    public $timestamps = true;
    public $redis;

    public $enableCache = false ;
    public $tableCache = false;


    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        //设置表前缀
        $tablePrefix = env('DB_PREFIX');
        $this->setTable($tablePrefix.$this->getTable());
        $this->redis = Redis::connection('default');
    }
    /**
     * 统计数量
     *
     */
    public function getCount($where=[]){
        if(empty($where)) return false;
        $where['is_del'] = 0;

        return self::where($where)->count();
    }
    /**
     * 分页处理类
     * @author alan
     * @param $where
     * @param $field
     * @param string $limit
     * @param string $order_by
     * @param string $group_by
     */
    public function pageData($where=[], $field='*' ,$orderBy=['created_at'=>'desc'],$limit='500',$groupBy='',$orWheres=[]){
        $where['is_del'] = 0 ;
        $query = self::where($where)->select($field);
        if(!empty($orWheres)){
            $query->where(function ($query) use($orWheres){
                foreach ($orWheres as $orWhere) {
                    $or = [];
                    $or[] = $orWhere;
                    $query->orWhere($or);
                }
            });
        }
        if(!empty($orderBy)){
            foreach($orderBy as $key => $value){
                $query->orderBy($key,$value);
            }
        }
        $rs = $query->paginate($limit);
        return $rs;
    }
    /**
     * 选择
     * @author alan
     * @date 2017-05-05
     * @param $where
     */
    public function selectData($where=[],$orders=[],$offset = 0,$limit = 0){
        $where['is_del'] = 0 ;
        $query = self::where($where);
        if(!empty($orders)){
            foreach($orders as $key => $value){
                $query->orderBy($key,$value);
            }
        }
        if($offset>0){
            $query->skip($offset);
        }
        if($limit > 0){
            $query->take($limit);
        }
        return $query->get();
    }
    /**
     * 根据Id获取一条数据
     * @param $id
     * @return bool
     */
    public function getInfo($id){
        if($id == 0) return false;

        $where['id'] = $id;
        $where['is_del'] = 0;
        $data = self::where($where)->first();
        $data = $this->format($data);

        return $data ;
    }

    /**
     * 查询格式化
     */
    private function format( $data ){
//        if(isset($data['created_at']) && $data['created_at'] > 0){
//            $data['format_created_at'] = date("Y-m-d H:i:s", $data['created_at']);
//        }
//
//        if(isset($data['updated_at']) && $data['updated_at'] > 0){
//            $data['format_updated_at'] = date("Y-m-d H:i:s", $data['updated_at']);
//        }
        return $data;
    }
    /**
     * @author alan
     * @date 2017-05-04
     * @param $where
     * @return array
     */
    public function selectOne($where, $orders=[]){
        if(empty($where)) return false;
        $where['is_del'] = 0; //软删除标记
        $query = self::where($where);
        if(!empty($orders)){
            foreach($orders as $key => $value){
                $query->orderBy($key,$value);
            }
        }
        $data = $query->first();
        $data = $this->format($data);
        return $data;
    }
    /**
     * @author alan
     * @date 2017-05-04
     * @return array
     */
    public function getAll($pk ='id'){
        $where['is_del'] = 0;
        $rs = self::where($where)->get();
        $list = [];
        foreach($rs as &$item){
            $list[$item[$pk]] = $item ;
        }

        return $list;
    }
    /**
     * 删除
     * @author alan
     * @date 2015-05-05
     */
    public function doDrop($ids){
        if(is_string($ids)){
            $ids = explode(',',$ids);
        }elseif(is_numeric($ids)){
            $ids = [$ids];
        }
        $rs = self::whereIn('id', $ids)->update(['is_del'=>1]);
        if($rs){
            return true;
        }
        return false;
    }

    /**
     * 物理删除
     * @author alan
     * @date 2015-05-05
     */
    public function doDelete($where){
        if(empty($where)) return false;
        return self::where($where)->delete();
    }


    public function getByAttr($attr)
    {
        return self::where($attr)->get();
    }
}