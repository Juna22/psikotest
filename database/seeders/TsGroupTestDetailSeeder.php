<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TsGroupTestDetailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::insert("INSERT INTO ts_grouptest_details (gtd_kode, gtd_kat,gtd_times,gtd_seq) VALUES
            ('001',1,10,1),
            ('001',2,5,2),
            ('001',3,20,3),
            ('001',4,15,4),
            ('001',12,15,5),

            ('002',1,10,1),
            ('002',2,5,2),
            ('002',3,20,3),
            ('002',4,15,4),
            ('002',5,15,5),

            ('003',1,10,1),
            ('003',2,5,2),
            ('003',3,20,3),
            ('003',4,15,4),
            ('003',5,15,5),

            ('004',1,10,1),
            ('004',2,5,2),
            ('004',3,20,3),
            ('004',4,15,4),
            ('004',5,15,5),
            
            ('005',1,10,1),
            ('005',2,5,2),
            ('005',3,20,3),
            ('005',4,15,4),
            ('005',5,15,5),
            
            ('006',1,10,1),
            ('006',2,5,2),
            ('006',3,20,3),
            ('006',4,15,4),
            ('006',5,15,5);
        ");
    }
}