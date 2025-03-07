<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MtAnswerEsay extends Model
{
    use HasFactory;
    protected $table = 'mt_answer_esays';
    protected $with = ['mtEsay'];
    
    public function mtAnswer()
    {
        return $this->belongsTo(MtAnswer::class, 'mt_answer_id', 'id');
    }

    public function mtEsay()
    {
        return $this->belongsTo(MtQuestionEsay::class, 'mt_question_esay_id', 'id');
    }
}
