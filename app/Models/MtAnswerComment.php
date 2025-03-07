<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MtAnswerComment extends Model
{
    use HasFactory;
    protected $fillable = ['mt_answer_id', 'is_comment', 'comment', 'date_comment'];
    protected $table = 'mt_answer_comments';

    protected $with = ['user'];
    
    public function mtAnswer()
    {
        return $this->belongsTo(MtAnswer::class, 'mt_answer_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'is_comment', 'id');
    }
}
