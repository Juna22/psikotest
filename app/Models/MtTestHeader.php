<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MtTestHeader extends Model
{
    use HasFactory;

    protected $table = 'mt_test_headers';
    protected $guarded = ['id'];
    // protected $with = [ 'user'];

    public function group_test()
    {
        return $this->belongsTo(MtCategories::class, 'group_kode', 'id');
    }

    // public function user()
    // {
    //     return $this->belongsTo(ExternalUser::class, 'no_ktp', 'employee_code');
    // }

    public function mtAnswer()
    {
        return $this->belongsTo(MtAnswer::class, 'id', 'mt_test_header_id');
    }
}
