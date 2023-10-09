<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TsGroupTestHeaderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::insert("INSERT INTO ts_grouptest_headers (gth_kode, gth_nama,gth_seq) VALUES
            ('001', 'MANAGER 001',1),
            ('002', 'KABAG 001',2),
            ('003', 'KASUBSIE 001',3),
            ('004', 'KARU 001',4),
            ('005', 'STAFF 001',5),
            ('006', 'OPERATOR 001',6);
        ");
    }
}