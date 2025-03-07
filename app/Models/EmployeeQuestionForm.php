<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeQuestionForm extends Model
{
    use HasFactory;

    protected $table = 'employee_question_forms';

    public function question_form()
    {
        return $this->belongsTo(QuestionForm::class, 'question_form_id', 'id');
    }
}
