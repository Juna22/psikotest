<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluationScheduleDetail extends Model
{
    use HasFactory;

    protected $table = 'evaluation_schedule_details';
    protected $guarded = [];   
    protected $with = ['user'];

    // public function user()
    // {
    //     return $this->belongsTo(User::class, 'user_id', 'id');
    // }
    public function user()
    {
        return $this->belongsTo(ExternalUser::class, 'user_id', 'id');
    }

    public function schedule()
    {
        return $this->belongsTo(EvaluationSchedule::class, 'evaluation_schedule_id', 'id');
    }
}
