<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TSSoal4Seeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::insert("INSERT INTO ts_soal4s (soal,pilihan_a,pilihan_b,pilihan_c,pilihan_d,pilihan_e,gambar,kunci_jawaban,is_question,is_active) VALUES
                ('Demosi ><', 'Mosi', 'Turun', 'Pindah', 'Tidak percaya', 'Promosi', NULL, 'E','Y','Y'),
                ('Nomadik ><', 'Tak Teratur', 'Anomali', 'Sesuai Warna', 'Mapan', 'Menetap', NULL, 'E','Y','Y'),
                ('Antipati ><', 'Melawan', 'Setuju', 'Lekas Mati', 'Simpati', 'Bertahan Hidup', NULL, 'D','Y','Y'),
                ('Khas ><', 'Khusus', 'Wabul Khusus', 'Inklusif', 'Ekslusif', 'Umum', NULL, 'E','Y','Y'),
                ('Ibu ><', 'Anak', 'Putri', 'Nenek', 'Kakek', 'Cucu', NULL, 'A','Y','Y'),
                ('Muskil ><', 'Mustahil', 'Mungkin', 'Jahil', 'Hal', 'Andil', NULL, 'B','Y','Y'),
                ('Vokal ><', 'Patuh', 'Oval', 'Pendiam', 'Konsonan', 'Fokus', NULL, 'D','Y','Y'),
                ('Sporadis ><', 'Jarang', 'Kerap', 'Laten', 'Seperti', 'Berhenti', NULL, 'B','Y','Y'),
                ('Sekuler ><', 'Keagamaan', 'Serikat', 'Pemberian', 'Duniawi', 'Kedua', NULL, 'A','Y','Y'),
                ('Amatir ><', 'Kuatir', 'Kampiun', 'Jago', 'Profesor', 'Teknologi', NULL, 'C','Y','Y'),
                ('Rawan ><', 'Lazim', 'Awam', 'Rahasia', 'Aman', 'Nyaman', NULL, 'D','N','Y');
        ");
    }
}