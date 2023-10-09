<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ts_grouptest_header extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $with = ['group_detail'];


    public function group_detail()
    {
        return $this->hasMany(Ts_grouptest_detail::class, 'gtd_kode', 'gth_kode');
    }
}