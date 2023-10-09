<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TSSoal1Seeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::insert("INSERT INTO ts_soal1s (soal,kunci_jawaban,is_question,is_active) VALUES
                ('Berapakah jumlah 47 dan 9 orang ?','56','Y','Y'),
                ('Kalau 6 orang harus membagi 480 rupiah, berapa rupiah yang diperoleh masing-masing ?','80','Y','Y'),
                ('Berapa Jam yang akan ditempuh oleh sebuah kereta api dengan kecepatan 70 kilometer per jam dan panjang jalan itu 350 km ?','5','Y','Y'),
                ('Kalau saya berjalan ke muka 8 meter dan mundur lagi 4 meter berapa jauh saya dari titik semula ?','4','Y','Y'),
                ('Berapa batang rokok dapat Saudara beli dengan uang 160 rupiah kalau dengan uang 40 rupiah Saudara mendapat 3 batang ?','12','Y','Y'),
                ('Kalau seseorang mendapat uang Rp. 250,- dalam satu jam, berapa rupiah dalam 7 jam ?','1750','Y','Y'),
                ('Amat mempunyai Rp. 19.000,- Ia menerima lagi Rp. 7.500,- dan mengeluarkan Rp. 13.000,- Berapakah uang Amat sekarang ?','13500','Y','Y'),
                ('Sebuah bak persegi panjang, panjangnya 4 m dan lebarnya 3 m. Isi bak itu 40 meterkubik. Berapakah dalamnya bak itu ?','3.33','Y','Y'),
                ('Seorang petani membeli beberapa ekor anak kambing dengan harga Rp. 6.000,- Ia jual dengan harga Rp. 7.500,- dan mendapat keuntungan 300 rupiah untuk tiap ekor anak kambing. Berapa ekor anak kambing yang Ia beli ?','5','Y','Y'),
                ('Seorang pengendara sepeda motor menempuh jarak 500 km dalam 5 hari, Hari pertama ia menempuh jarak 90 km, Hari ke dua 75 km, Hari ke tiga 120 km dan Hari ke empat 30 km. Berapa kilometer yang di tempuh pada hari kelima ?','185','Y','Y'),
                ('Saya membeli tiga butir telur dengan harga Rp. 15,- sebutirnya dan 1kg gula seharga Rp. 120,-. Berapakah uang kembaliannya bila uang saya ada Rp. 1.000,- ?','835','Y','Y'),
                ('Empat orang menggali sekolam air selama 7 hari. Berapa orang yang diperlukan untuk menggali sekolam itu dalam setengah hari ?','56','Y','Y'),
                ('Kalau tujuh setengah kg gula merah harga Rp. 900,-. Berapa harga dua setengah kg gula merah itu ?','300','Y','Y'),
                ('Seorang membelanjakan sepersembilan dari uangnya untuk membeli kertas tulis dan lima kali dari padanya itu untuk membeli perangko sisanya ada Rp. 450,- Berapakah uang semula ?','1350','Y','Y'),
                ('Ibu membeli satu setengah kg mentega seharga Rp. 1.350,-. Berapa banyak ibu mendapat mentega dengan uang Rp. 3.000,- ? ','33','Y','Y'),
                ('Saya memberikan sepertujuh dari uang saya dan si A dan tiga kali sebanyak itu pada B. Sisa uang saya sekarang 900 rupiah. Jadi berapa uang saya semula ?','2100','Y','Y'),
                ('Sebuah mobil berjalan dengan kecepatan rata-rata 30 km/jam dalam cuaca yang berkabut, dan di hari terang cuaca rata-rata 60 km/jam. Berapa lama waktu yang dibutuhkan untuk jarak sepanjang 210 km kalau dua pertujuh dari perjalanan itu ditempat kabut ?','4.5','Y','Y'),
                ('Suatu pintu air di suatu tempat mempunyai 532 cabang saluran, dalam satu minggu terpakai 8390 liter air. Berapa liter air rata-rata yang dipakai oleh tiap-tiap keluarga dalam waktu itu ?','17','Y','Y'),
                ('Seorang tukang untuk membuat jalan harus memasang ubin yang panjang nya 6 dm (desimeter) dan lebarnya 40 cm (centimeter). Ia membutuhkan 600 buah ubin. Berapa meter persegikah luas jalan itu ?','144','Y','Y'),
                ('Pada suatu tempat ada 1365 pemuda yang memenuhi syarat untuk dinas militer. Sembilan persen tidak memenuhi syarta. Berapa orangkah yang datang dalam pemeriksaan itu ?','1500','Y','Y'),
                ('Berapakah 1 + 1 = ?','2','N','Y')
            ;
        ");
    }
}