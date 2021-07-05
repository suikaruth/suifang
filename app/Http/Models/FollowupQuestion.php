<?php
/**
 * Created by PhpStorm.
 * User: 葛灬先生
 * Date: 2018/11/26
 * Time: 11:34
 */

namespace App\Http\Models;


class FollowupQuestion extends Base
{
    protected $table = 'followup_question';

    protected $primarykey = 'id';

    public function question(){
        return $this->hasOne(Question::class,'id','question_id');
    }

}