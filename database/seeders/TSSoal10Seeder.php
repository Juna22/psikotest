<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TSSoal10Seeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::insert("INSERT INTO ts_soal10s (soal,kunci_jawaban,is_question,is_active) VALUES
                ('file_test/cfit3/0001.jpg', NULL,'Y','Y'),
                ('file_test/cfit3/0002.jpg', NULL,'Y','Y'),
                ('file_test/cfit3/0003.jpg', NULL,'Y','Y'),
                ('file_test/cfit3/0004.jpg', NULL,'Y','Y'),
                ('file_test/cfit3/0005.jpg', NULL,'Y','Y'),
                ('file_test/cfit3/0006.jpg', NULL,'Y','Y'),
                ('file_test/cfit3/0007.jpg', NULL,'Y','Y'),
                ('file_test/cfit3/0008.jpg', NULL,'Y','Y'),
                ('file_test/cfit3/0009.jpg', NULL,'Y','Y'),
                ('file_test/cfit3/0010.jpg', NULL,'Y','Y'),
                ('file_test/cfit3/0011.jpg', NULL,'Y','Y'),
                ('file_test/cfit3/0012.jpg', NULL,'Y','Y'),
                ('file_test/cfit3/0013.jpg', NULL,'Y','Y'),
                ('file_test/cfit3/contoh-0001.jpg', 'B','N','Y');

        ");
    }
}