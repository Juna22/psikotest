<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ts_test_detail extends Model
{
    use HasFactory;

    protected $guarded = ['id'];


    public function soal_info()
    {
        return $this->belongsTo(Ts_kategori_test::class, 'kode_soal');
    }
}
