<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TSSoal8Seeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::insert("INSERT INTO ts_soal8s (soal,kunci_jawaban,is_question,is_active) VALUES
                ('file_test/cfit1/0001.jpg', NULL,'Y','Y'),
                ('file_test/cfit1/0002.jpg', NULL,'Y','Y'),
                ('file_test/cfit1/0003.jpg', NULL,'Y','Y'),
                ('file_test/cfit1/0004.jpg', NULL,'Y','Y'),
                ('file_test/cfit1/0005.jpg', NULL,'Y','Y'),
                ('file_test/cfit1/0006.jpg', NULL,'Y','Y'),
                ('file_test/cfit1/0007.jpg', NULL,'Y','Y'),
                ('file_test/cfit1/0008.jpg', NULL,'Y','Y'),
                ('file_test/cfit1/0009.jpg', NULL,'Y','Y'),
                ('file_test/cfit1/0010.jpg', NULL,'Y','Y'),
                ('file_test/cfit1/0011.jpg', NULL,'Y','Y'),
                ('file_test/cfit1/0012.jpg', NULL,'Y','Y'),
                ('file_test/cfit1/0013.jpg', NULL,'Y','Y'),
                ('file_test/cfit1/contoh-0002.jpg', 'E','N','Y')
            ;
        ");
    }
}