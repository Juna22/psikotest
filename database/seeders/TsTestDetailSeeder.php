<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TsTestDetailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $datefrom = date('Y-m-d H:i:s');
        $dateto   = date('Y-m-d 23:59:59');
        DB::insert("INSERT INTO ts_test_details (id_header,seq,kode_soal,waktu) VALUES
            (1,1,1,5),
            (1,2,2,5),
            (1,3,3,5),
            (1,4,4,5),
            (1,5,5,5),
            (1,6,6,5),
            (1,7,7,5),
            (1,8,8,5),
            (1,9,9,5),
            (1,10,10,5),
            (1,11,11,5),
            (1,12,12,5)
        ;
        ");
    }
}