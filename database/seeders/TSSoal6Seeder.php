<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TSSoal6Seeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::insert(

            "INSERT INTO ts_soal6s (pilihan_1, pilihan_2, pilihan_3, pilihan_4, is_question, is_active) VALUES 
                ('Mudah bergaul, ramah','Percaya kepada orang lain','Petualang, Mengambil resiko','Toleran, Menghormati','N','Y'),
                ('Mudah bergaul, ramah','Percaya kepada orang lain','Petualang, Mengambil resiko','Toleran, Menghormati','Y','Y'),
                ('Lembut, Pendiam','Optimis, Pengkhayal','Pusat Perhatian, Mudah bersosialisasi','Pembuat perdamai, Harmoni','Y','Y'),
                ('Mendorong orang lain','Berjuang demoi kesempurnaan','Bagian dari tim','Ingin mencapai tujuan','Y','Y'),
                ('Menjadi frustrasi','Memendam perasaan dalam hati','Menceritakan sisi kehidupan','Berpihak pada oposisi','Y','Y'),
                ('Hidup, Cerewet.','Bergerak dengan cepat, Tekun','Usaha menjaga keseimbangan','Usaha mengikuti aturan','Y','Y'),
                ('Kelola waktu secara efisien','Sering terburu-buru, Merasa tertekan','Masalah sosial itu penting','Menyelesaikan apa yang saya mulai','Y','Y'),
                ('Tolak perubahan mendadak','Cenderung janji berlebihan','Menyadari jika dibawah tekanan','Tidak takut bertempur','Y','Y'),
                ('Penyemangat yang baik','Pendengar yang baik','Penganalisa yang baik','Delegator yang baik','Y','Y'),
                ('Hasil adalah penting','Lakukan dengan benar, Akurasi penting','Dibuat menyenangkan','Mari kerjakan bersama','Y','Y'),
                ('Akan berjalan terus tanpa kontrol diri','Akan membeli sesuai dorongan hati','Akan menunggu, Tanpa tekanan','Akan membelanjakan yang diinginkan','Y','Y'),
                ('Ramah, Mudah bergabung','Unik, Bosan rutinitas','Aktif mengubah sesuatu','Ingin hal-hal yang pasti','Y','Y'),
                ('Non-konfrontasi, Menyerah','Dipenuhi hal detail','Perubahan pada menit terakhir','Menuntut, Kasar','Y','Y'),
                ('Ingin kemajuan','Puas dengan segalanya, Mudah puas','Terbuka memperlihatkan perasaan','Rendah hati, Sederhana','Y','Y'),
                ('Tenang, Pendiam','Bahagia, Riang','Menyenangkan, Baik hati','Tak gentar, Berani','Y','Y'),
                ('Menggunakan waktu berkualitas dgn teman','Rencanakan masa depan, Bersiap','Bepergian demi petualangan baru','Menerima ganjaran atas tujuan yg dicapai','Y','Y'),
                ('Aturan perlu dipertanyakan','Aturan membuat adil','Aturan membuat bosan','Aturan membuat aman','Y','Y'),
                ('Pendidikan, Kebudayaan','Prestasi, Ganjaran','Keselamatan, keamanan','Sosial, Perkumpulan kelompok','Y','Y'),
                ('Memimpin, Pendekatan langsung','Suka bergaul, Antusias','Dapat diramal, Konsisten','Waspada, Hati-hati','Y','Y'),
                ('Tidak mudah dikalahkan','Kerjakan sesuai perintah, Ikut pimpinan','Mudah terangsang, Riang','Ingin segalanya teratur, Rapi','Y','Y'),
                ('Saya akan pimpin mereka','Saya akan mengikuti','Saya akan meyakinkan mereka','Saya dapatkan fakta','Y','Y'),
                ('Memikirkan orang dahulu','Kompetitif, Suka tantangan','Optimis, Positif','Pemikir logis, Sistematik','Y','Y'),
                ('Menyenangkan orang, Mudah setuju','Tertawa lepas, Hidup','Berani, Tak gentar','Tenang, Pendiam','Y','Y'),
                ('Ingin otoritas lebih','Ingin kesempatan baru','Menghindari konflik','Ingin petunjuk yang jelas','Y','Y'),
                ('Dapat diandalkan, Dapata dipercaya','Kreatif, Unik','Garis dasar, Orientasi hasil','Jalankan standar yang tinggi, Akurat','Y','Y')
            ;
        "
        );
    }
}