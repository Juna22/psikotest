<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ts_grouptest_detail extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $with = ['kategori_test'];


    public function kategori_test()
    {
        return $this->hasMany(Ts_kategori_test::class, 'id', 'gtd_kat');
    }
}
