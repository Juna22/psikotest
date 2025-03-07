<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluationIndicator extends Model
{
    use HasFactory;
    protected $table = 'evaluation_indicators';

    public function indicatorDetail()
    {
        return $this->hasMany(EvaluationIndicatorDetail::class, 'evaluation_indicator_id', 'id');
    } 
}
