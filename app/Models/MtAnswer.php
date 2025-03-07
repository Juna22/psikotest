<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MtAnswer extends Model
{
    use HasFactory;
    protected $table = 'mt_answers';
    protected $with = ['mtAnswerComment'];
    
    public function MtHeader()
    {
        return $this->belongsTo(MtTestHeader::class, 'mt_test_header_id', 'id');
    }

    public function MtCategory()
    {
        return $this->belongsTo(MtCategories::class, 'mt_category_id', 'id');
    }

    public function mtAnswerEsay()
    {
        return $this->hasMany(MtAnswerEsay::class, 'mt_answer_id', 'id');
    }

    public function mtAnswerComment()
    {
        return $this->hasMany(MtAnswerComment::class, 'mt_answer_id', 'id');
    }
   
}
