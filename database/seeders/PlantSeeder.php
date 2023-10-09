<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::insert("INSERT INTO plants (plant_code, plant) VALUES
            (0, 'HEAD OFFICE'),
            (1,'PT. ARWANA CITRAMULIA TBK'),
            (2, 'PT ARWANA NUANSAKERAMIK'),
            (3, 'PT SINAR KARYA DUTA ABADI'),
            (4, 'PT ARWANA ANUGERAH KERAMIK'),
            (5, 'PT SINAR KARYA DUTA ABADI (P5)');
        ");
    }
}
