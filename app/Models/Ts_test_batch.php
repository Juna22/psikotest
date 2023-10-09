<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ts_test_batch extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    protected $with = ['group_test', 'user_batch'];

    public function group_test()
    {
        return $this->belongsTo(Ts_grouptest_header::class, 'group_kode', 'gth_kode');
    }

    public function user_batch()
    {
        return $this->belongsTo(Ts_test_header::class, 'kode_batch', 'kode_batch');
    }
}