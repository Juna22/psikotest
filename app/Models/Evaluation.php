<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    use HasFactory;

    protected $table = 'evaluations'; 
    
    public function detail()
    {
        return $this->hasMany(EvaluationDetail::class, 'evaluation_id', 'id');
    } 

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function trainer()
    {
        return $this->belongsTo(User::class, 'review_id', 'id');
    }

    public function schedule()
    {
        return $this->belongsTo(EvaluationSchedule::class, 'evaluation_schedule_id', 'id');
    }
}
