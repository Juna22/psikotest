<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TSSoal11Seeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::insert("INSERT INTO ts_soal11s (soal,kunci_jawaban,is_question,is_active) VALUES
                ('file_test/cfit4/0001.jpg', NULL,'Y','Y'),
                ('file_test/cfit4/0002.jpg', NULL,'Y','Y'),
                ('file_test/cfit4/0003.jpg', NULL,'Y','Y'),
                ('file_test/cfit4/0004.jpg', NULL,'Y','Y'),
                ('file_test/cfit4/0005.jpg', NULL,'Y','Y'),
                ('file_test/cfit4/0006.jpg', NULL,'Y','Y'),
                ('file_test/cfit4/0007.jpg', NULL,'Y','Y'),
                ('file_test/cfit4/0008.jpg', NULL,'Y','Y'),
                ('file_test/cfit4/0009.jpg', NULL,'Y','Y'),
                ('file_test/cfit4/0010.jpg', NULL,'Y','Y'),
                ('file_test/cfit4/contoh-0001.jpg', 'C','N','Y');

        ");
    }
}