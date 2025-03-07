<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MtQuestionEsay extends Model
{
    use HasFactory;

    protected $table = 'mt_question_esays';
    protected $fillable = ['question', 'max_score', 'mt_category_id'];

    public function mtCategory()
    {
        return $this->belongsTo(MtCategories::class);
    }
}
