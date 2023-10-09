<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ts_test_header extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    protected $with = ['level_jabatan', 'user', 'group_test'];


    public function level_jabatan()
    {
        return $this->belongsTo(Ts_leveljab::class, 'lvl_kode', 'lvl_kode');
    }

    public function group_test()
    {
        return $this->belongsTo(Ts_grouptest_header::class, 'group_kode', 'gth_kode');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'no_ktp', 'no_ktp');
    }
}
