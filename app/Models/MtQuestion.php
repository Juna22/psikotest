<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MtQuestion extends Model
{
    use HasFactory;

    protected $table = 'mt_questions';
    protected $fillable = ['question', 'score', 'mt_category_id', 'bipolar'];

    public function mtCategory()
    {
        return $this->belongsTo(MtCategories::class);
    }

    public function mtDetails()
    {
        return $this->hasMany(MtQuestionDetail::class, 'mt_question_id', 'id');
    }
}
