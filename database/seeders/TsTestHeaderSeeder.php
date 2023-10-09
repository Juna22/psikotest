<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TsTestHeaderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        date_default_timezone_set('Asia/Jakarta');
        $datefrom = date('Y-m-d H:i:s');
        $dateto   = date('Y-m-d 23:59:59');
        DB::insert("INSERT INTO ts_test_headers (no_ktp,lvl_kode,group_kode,tgl_mulai,tgl_selesai,finish) VALUES
        ('01122567877','05','005','$datefrom','$dateto','N');
        ");
    }
}
