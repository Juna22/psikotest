<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TSSoal2Seeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::insert("INSERT INTO ts_soal2s (soal,pilihan_a,pilihan_b,pilihan_c,pilihan_d,kunci_jawaban,is_question,is_active) VALUES
                ('Nuri : Burung = Sepat : ... ?', 'Mangkuk', 'Ikan', 'Aquarium', 'Merah', 'B','Y','Y'),
                ('Panas : Dingin = Suka : ... ?', 'Bekerja', 'Tawa ', 'Duka', 'Getir', 'C','Y','Y'),
                ('Putra : Putri = Dewa: ... ?', 'Bidadari', 'Kayangan', 'Dewi', 'Resi', 'C','Y','Y'),
                ('Kapten : Kapal = Pilot : ... ?', 'Udara', 'Cepat', 'Pemboman', 'Kapal Terbang', 'D','Y','Y'),
                ('Wanita : Kebaya = Pria : ... ?', 'Sepatu', 'Baju', 'Topi', 'Jas', 'D','Y','Y'),
                ('Makan : Gemuk = Kelaparan : ... ?', 'Makan', 'Kurus ', 'Mati', 'Dahaga', 'B','Y','Y'),
                ('Mobil : Bensin = kereta : ... ?', 'Perlahan-lahan', 'Kusir', 'Mengendarai', 'Kuda', 'D','Y','Y'),
                ('Gerobak : Roda = Kacamata : ... ?', 'Lensa', 'Hidung', 'Melihat', 'Teropong', 'A','Y','Y'),
                ('Siang : Matahari = Malam : ... ?', 'Gelap', 'Bintang', 'Jauh', 'Tidur', 'B','Y','Y'),
                ('Menjahit : Jarum = Menebang : ... ?', 'Pisau', 'Pohon', 'Rotan', 'Kampak', 'D','Y','Y'),
                ('Teman : Kenalan = Marah : ... ?', 'Ganas ', 'Bengis', 'Murka', 'Berbahaya', 'C','Y','Y'),
                ('Besar : Lebih Besar = Lebih Besar : ... ?', 'Raksasa', 'Besar', 'Lebih Besar', 'Paling besar', 'D','Y','Y'),
                ('Menggerutu : Memaki = Membohong : ... ?', 'Buruk', 'Menipu', 'Membual', 'Menghukum', 'C','Y','Y'),
                ('Es : Dingin = Air : ... ?', 'Basah', 'Minum ', 'Sungai', 'Kering', 'A','Y','Y'),
                ('Kuda : Cepat = Siput : ... ?', 'Merayap', 'Lambat', 'Berlendir', 'Berumah', 'B','Y','Y'),
                ('Beras : Padi = Kacang : ... ?', 'Hijau', 'Buah Polong-Polongan ', 'Tanah', 'Panjang', 'B','Y','Y'),
                ('Saya : Kami = Ia : ... ?', 'Kita ', 'Mereka', 'Kalian', 'Anda', 'B','Y','Y'),
                ('Minum : Dahaga = Bernapas : ... ?', 'Sesak', 'Paru-Paru', 'Udara', 'Jantung', 'A','Y','Y'),
                ('Enam : Delapanbelas = Dua : ... ?', 'Delapan', 'Empat', 'Dua', 'Enam', 'D','Y','Y'),
                ('Busur : Panah = Senapan : ... ?', 'Peluru', 'Laras', 'Tembakan', 'Letusan', 'A','Y','Y'),
                ('Bangau : Katak = Ular : ... ?', 'Reptil', 'Bisa', 'Tikus', 'Melingkar', 'C','Y','Y'),
                ('Gelas : Susu = Piring : ... ?', 'Batu', 'Bundar', 'Bubur', 'Makan', 'C','Y','Y'),
                ('Ayam : Berkokok = Kambing : ... ?', 'Memanggil', 'Mengembik', 'Padang Rumput', 'Domba', 'B','Y','Y'),
                ('Kutilang : Burung = Mujair : ... ?', 'Air', 'Hasil Penangkapan', 'Ikan', 'Umpan', 'C','Y','Y'),
                ('Kelakuan : Laku = Perjalanan : ... ?', 'Menjalankan ', 'Berjalan-jalan', 'Jalan', 'Berjalan', 'C','Y','Y'),
                ('Rumah : Batu = Tungku : ... ?', 'Pipa ', 'Panas', 'Cerobang', 'Besi', 'D','Y','Y'),
                ('Matahari : Bulat = Balok : ... ?', 'Panjang', 'Berat', 'Kayu', 'Bundar', 'A','Y','Y'),
                ('Cemara : Pohon = Putih : ... ?', 'Merah', 'Susu', 'Warna ', 'Bunga', 'C','Y','Y'),
                ('Menyakiti : Menyayangi = Melukai : ... ?', 'Sakit', 'Luka', 'Mencium ', 'Merawat', 'D','Y','Y'),
                ('Kenari : Burung = Kemarahan : ... ?', 'Kerusakan', 'Perasaan', 'Orang', 'Berang', 'B','Y','Y'),
                ('Bersalah : Hukuman = Jasa : ... ?', 'Tanda-tanda', 'Anugrah', 'Uang', 'Pekerjaan', 'B','Y','Y'),
                ('Es : Air = Air : ... ?', 'Mendidih ', 'Uap', 'Es', 'Basah', 'B','Y','Y'),
                ('Jam Tangan : Waktu = Termometer : ... ?', 'Iklim', 'Derajat', 'Suhu', 'Cuaca', 'C','Y','Y'),
                ('Kanvan : Melukis = Tanah Liat : ... ?', 'Patung', 'Kesenian', 'Membentuk', 'Estetika', 'C','Y','Y'),
                ('Imigran : Tiba = Imigrasi : ... ?', 'Pergi', 'Imigran', 'Asing', 'Penduduk', 'A','Y','Y'),
                ('Psikologi : Ilmu = Hukum : ... ?', 'Ahli Hukum', 'Pengadilan', 'Jabatan', 'Undang-undang', 'D','Y','Y'),
                ('Keuntungan : Penjualan = Kemasyuran : ... ?', 'Pembelian', 'Penipuan', 'Keberanian', 'Jendral', 'C','Y','Y'),
                ('Bulan : Bumi = Bumi :... ?', 'Mars', 'Bulam ', 'Orbit', 'Matahari', 'D','Y','Y'),
                ('Kesulitan : Kelalaian = Respon :... ?', 'Jawaban-jawaban', 'Stimulus', 'Dampak', 'Baik', 'B','Y','Y'),
                ('Kubus : Piramid = Empat Persegi : ... ?', 'Peti', 'Mesir', 'Petagon', 'Segitiga', 'A','Y','Y'),
                ('Mawar : Merah = Melati : ... ?', 'Putih', 'Hijau', 'Biru', 'Kuning', 'A','N','Y')
                ;
            ;
        ");
    }
}