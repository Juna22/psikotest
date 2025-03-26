<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class   EvaluationSchedule extends Model
{
    use HasFactory;

    protected $table = 'evaluation_schedules';
    protected $guarded = [];  
    protected $with = ['mtCategory', 'trainer'] ;

    public function scheduleDetail()
    {
        return $this->hasMany(EvaluationScheduleDetail::class, 'evaluation_schedule_id', 'id');
    } 

    public function trainer()
    {
        return $this->belongsTo(User::class, 'trainer_id', 'id');
    }

    public function mtCategory()
    {
        return $this->belongsTo(MtCategories::class, 'mt_category_id', 'id');
    }
}
