<?php

namespace App\Http\Models;


class FollowupQuestion extends Base
{
    protected $table = 'followup_question';

    protected $primarykey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'followup_id',
        'question_id',
        'sort',
        'is_del'
    ];

    public function question(){
        return $this->hasOne(Question::class,'id','question_id');
    }

}