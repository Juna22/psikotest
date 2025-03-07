<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluationDetail extends Model
{
    use HasFactory;

    // protected $guarded = []; 
    protected $table = 'evaluation_details';  
    protected $with = ['indicator'];

    public function evaluation()
    {
        return $this->belongsTo(Evaluation::class, 'evaluation_id', 'id');
    }

    public function indicator()
    {
        return $this->belongsTo(EvaluationIndicatorDetail::class, 'evaluation_indicator_detail_id', 'id');
    }
}
