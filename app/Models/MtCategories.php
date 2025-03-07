<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MtCategories extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'duration', 'instruction', 'ordering'];
    protected $table = 'mt_categories';
    
}
