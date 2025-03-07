<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluationIndicatorDetail extends Model
{
    use HasFactory;

    protected $table = 'evaluation_indicator_details';
    protected $with = ['evaluationCategory'];

    public function indicator()
    {
        return $this->belongsTo(EvaluationIndicator::class, 'evaluation_indicator_id', 'id');
    }

    public function evaluationCategory()
    {
        return $this->belongsTo(EvaluationCategory::class, 'evaluation_category_id', 'id');
    }
}
