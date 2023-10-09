<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TsInfoforuserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // $informations = '<p align="justify">Selamat datang di Portal Online Tes </p><h1 align="justify"><b>PT Arwana Citramulia tbk</b></h1><p align="justify"><br></p><p align="justify">Kepada seluruh perserta tes diharapkan mengisi Data Diri dan Curriculum Vitae dengan lengkap, agar memudahkan kami dalam proses pendataan.</p><p align="justify">Kerjakan soal ujian dengan sebaik-baik mungkin, agar mendapatkan hasil yang maksimal dan bisa lanjut ke tahap selanjutnya.</p><p align="justify"><br></p><p align="justify"><b>Note :</b> Kami tidak akan memberikan toleransi terhadap segala bentuk kecurangan, kami akan memberikan saksi yang tegas jika dikemudian hari ditemukan indikasi kecurangan.</p><p align="center"><br></p>';

        $informations = '<p align="justify">Selamat datang di Portal Online Tes </p><h1 align="justify"><b>PT Arwana Citramulia tbk</b></h1><p align="justify">Kerjakan soal ujian dengan sebaik-baik mungkin, agar mendapatkan hasil yang maksimal dan bisa lanjut ke tahap selanjutnya.</p><p align="justify"><br></p><p align="justify"><b>Note :</b> Kami tidak akan memberikan toleransi terhadap segala bentuk kecurangan, kami akan memberikan saksi yang tegas jika dikemudian hari ditemukan indikasi kecurangan.</p><p align="center"><br></p>';

        DB::insert("INSERT INTO ts_infoforusers (informations) VALUES ('$informations'); ");
    }
}
