<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TSSoal9Seeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::insert("INSERT INTO ts_soal9s (soal,kunci_jawaban,is_question,is_active) VALUES
                ('file_test/cfit2/0001.jpg', NULL,'Y','Y'),
                ('file_test/cfit2/0002.jpg', NULL,'Y','Y'),
                ('file_test/cfit2/0003.jpg', NULL,'Y','Y'),
                ('file_test/cfit2/0004.jpg', NULL,'Y','Y'),
                ('file_test/cfit2/0005.jpg', NULL,'Y','Y'),
                ('file_test/cfit2/0006.jpg', NULL,'Y','Y'),
                ('file_test/cfit2/0007.jpg', NULL,'Y','Y'),
                ('file_test/cfit2/0008.jpg', NULL,'Y','Y'),
                ('file_test/cfit2/0009.jpg', NULL,'Y','Y'),
                ('file_test/cfit2/0010.jpg', NULL,'Y','Y'),
                ('file_test/cfit2/0011.jpg', NULL,'Y','Y'),
                ('file_test/cfit2/0012.jpg', NULL,'Y','Y'),
                ('file_test/cfit2/0013.jpg', NULL,'Y','Y'),
                ('file_test/cfit2/0014.jpg', NULL,'Y','Y'),
                ('file_test/cfit2/contoh-0001.jpg', 'B,D','N','Y');

        ");
    }
}