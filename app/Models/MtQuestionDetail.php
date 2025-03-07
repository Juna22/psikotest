<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MtQuestionDetail extends Model
{
    use HasFactory;
    protected $table = 'mt_question_details';

    public function mtQuestion()
    {
        return $this->belongsTo(MtQuestion::class, 'mt_question_id', 'id');
    }
}
