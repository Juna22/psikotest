<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MtTestDetail extends Model
{
    use HasFactory;

    protected $guarded = ['id'];


    public function soal_info()
    {
        return $this->belongsTo(MtCategories::class, 'kode_soal');
    }
}
