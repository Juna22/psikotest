<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $with = ['nationality'];

    public function user()
    {
        return $this->hasOne(User::class,'employee_code','code');
    }

    public function getFullNameAttribute($value)
    {
        return strtoupper($value);
    }
    public function setFullNameAttribute($value)
    {
        $this->attributes['full_name'] = strtoupper($value);
    }

    public function nationality()
    {
        return $this->belongsTo(Nationality::class);
    }

    public function religion()
    {
        return $this->belongsTo(Religion::class);
    }

    public function province()
    {
        return $this->belongsTo(Province::class, 'province_id', 'id');
    }

    public function currentProvince()
    {
        return $this->belongsTo(Province::class, 'province_id_current', 'id');
    }

    public function currentCity()
    {
        return $this->belongsTo(City::class, 'city_id_current', 'id');
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id', 'id');
    }

    public function employee_files()
    {
        return $this->hasMany(EmployeeFile::class, 'employee_code', 'code');
    }

    public function employee_educations()
    {
        return $this->hasMany(EmployeeEducation::class, 'employee_code', 'nik');
    }

    public function employee_emergency_calls()
    {
        return $this->hasMany(EmployeeEmergencyCall::class, 'employee_code', 'nik');
    }

    public function employee_experiences()
    {
        return $this->hasMany(EmployeeExperience::class, 'employee_code', 'nik');
    }

    public function employee_languages()
    {
        return $this->hasMany(EmployeeLanguage::class, 'employee_code', 'nik');
    }

    public function employee_relations()
    {
        return $this->hasMany(EmployeeRelation::class, 'employee_code', 'nik');
    }

    public function employee_questions()
    {
        return $this->hasMany(EmployeeQuestionForm::class, 'employee_code', 'nik');
    }
    
}
