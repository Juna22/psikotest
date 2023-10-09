<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TsLeveljabSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::insert("INSERT INTO ts_leveljabs (lvl_kode, lvl_nama,lvl_seq) VALUES
            ('01', 'MANAGER',1),
            ('02', 'KABAG',2),
            ('03', 'KASUBSIE',3),
            ('04', 'KARU',4),
            ('05', 'STAFF',5),
            ('06', 'OPERATOR',6);
        ");
    }
}
