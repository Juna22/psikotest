<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TSSoal7Seeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::insert("INSERT INTO ts_soal7s (pilihan_a,pilihan_b,is_question,is_active) VALUES
                ('Saya Seorang pekerja keras', 'Saya bukan seorang pemurung','Y','Y'),
                ('Saya suka bekerja lebih baik dari yang lain', 'Saya suka menekuni pekerjaan yang saya lakukan samapi selesai','Y','Y'),
                ('Saya suka memberi petunjuk kepada orang bagaimana melakukan sesuatu', 'saya ingin melakukan sesuatu sabik mungkin','Y','Y'),
                ('Saya suka melakukan hal-hal yang lucu', 'Saya senang memberi tahu orang apa yang harus di kerjakan','Y','Y'),
                ('Saya suka bergabung dengan kelompok', 'saya senang di perhatikan oleh kelompok','Y','Y'),
                ('saya suka membina suatu hubungan persahabatan antar pribadi', 'Saya suka berteman dengan suatu kelompok','Y','Y'),
                ('Saya cepat berubah jika saya rasa hal itu diperlukan', 'saya berusaha membina hubungan yang akrab dengan teman saya','Y','Y'),
                ('saya suka membalas jika disakiti', 'Saya suka melakukan hal-hal yang baru dan berbeda','Y','Y'),
                ('Saya ingin atasan saya menyukai saya', 'Saya suka memberi tahu orang jika mereka salah','Y','Y'),
                ('Saya suka mengikuti petunjuk-petunjuk yang di berikan kepada saya', 'Saya suka mendukung pendapat atasan saya','Y','Y'),
                ('Saya berusaha sangat keras', 'Saya seorang teratur, saya menaruh semua barang pada tempatnya','Y','Y'),
                ('Saya dapat membuat orang mau bekerja keras', 'Saya tidak mudah marah','Y','Y'),
                ('Saya suka memberi tahu kelompok apa yang harus dikerjakan', 'Saya selalu menekuni suatu pekerjaan sampai selesai ','Y','Y'),
                ('Saya ingin tampil menarik dan menakjubkan', 'saya ingin menjadi orang yang berhasil','Y','Y'),
                ('saya ingin sesuai dan di terima dalam kelompok', 'saya suka membantu orang dalam mengambil sikap','Y','Y'),
                ('Saya cemas jika seseorang tidak menyukai saya ', 'Saya suka orang memperhatikan saya','Y','Y'),
                ('Saya suka mencoba hal-hal baru', 'Saya lebih suka bekerja bersama orang lain daripada sendiri','Y','Y'),
                ('saya kadang-kadang  menyalahkan oranng lain jika terjadi kesalahan ', 'saya merasa tenrganggu jika ada yang tidak menyukai saya','Y','Y'),
                ('saya suka mendukung pendapat atasan saya ', 'saya suka mencoba pekerjaan-pekerjaan yang baru dan berbeda','Y','Y'),
                ('Saya menyukai petunjuk terperinci  dalam menyelesaikan permasalahan', 'saya suka memberi tahu bila orang membuat saya kesal','Y','Y'),
                ('Saya selalu berusaha keras', 'Saya suka Melaksanakan setiap langka dengan hati-hati','Y','Y'),
                ('Saya seorang pemimpin yang baik', 'Saya dapat mengorganisir suatu pekerjaan dengan baik','Y','Y'),
                ('Saya mudah tersinggung', 'Saya lambat dalam mengambil keputusan','Y','Y'),
                ('Dalam suatu kelompok saya lebih suka diam ', 'Saya suka mengerjakan beberapa pekerjaan sekaligus','Y','Y'),
                ('Saya sangat suka bila saya diundang ', 'Saya ingin lebih baik dari yang lain dalam mengerjakan sesuatu','Y','Y'),
                ('Saya suka membina hubungan yang akrab dengan teman-teman saya', 'Saya suka menasehati orang lain','Y','Y'),
                ('Saya suka melakukan hal-hal yang baru dan berbeda', 'Saya suka menceritakan bagaimana saya berhasil melakukan sesuatu','Y','Y'),
                ('Bila saya betul, saya suka mempertahankannya', 'saya ingin di terima dan diakui  dalam suatu kelompok','Y','Y'),
                ('Saya berusaha untuk tidak menjadi seseorang yang berbeda', 'Saya berusaha untuk dekat sekali dengan orang lain','Y','Y'),
                ('Saya senang di beri tahu bagaimana melakukan suatu pekerjaaan', 'Saya mudah bosan','Y','Y'),
                ('Saya bekerja keras', 'Saya banyak berfikir dan membuat rencana','Y','Y'),
                ('saya memimpin kelompok ', 'Detail (hal-hal kecil) menarik bagi saya','Y','Y'),
                ('Saya mengambil keputusan secara mudah dan cepat', 'Saya menyimpan barang-barang saya secara rapih dan teratur','Y','Y'),
                ('Biasanya saya bekerja dengan tergesa-gesa', 'Saya jarang marah atau bersedih','Y','Y'),
                ('Saya ingin menjadi bagian dari kelompok', 'Saya ingin melakukan satu pekerjaan pada satu saat','Y','Y'),
                ('Saya berusaha berteman secara akrab', 'Saya berusaha sangat keras untuk menjadi yang terbaik','Y','Y'),
                ('Saya ingin menjadi bagian dari suatu kelompok', 'Saya berusaha menjadi yang terbaik','Y','Y'),
                ('Saya menyukai perdebatan', 'Saya suka mendapatkan perhatian','Y','Y'),
                ('Saya suka mendukung orang-orang yang menjadi atasan saya', 'Saya tertarik menjadi bagian dari kelompok','Y','Y'),
                ('Saya suka mengikuti peraturan dengan hati-hati', 'Saya suka orang mengenal saya dengan baik','Y','Y'),
                ('Saya berusaha keras sekali', 'Saya sangat ramah','Y','Y'),
                ('Orang menilai saya seorang pemimpin yang baik', 'Saya berfikir panjang dan hati-hati','Y','Y'),
                ('Saya sering mengambil resiko/coba-coba', 'Saya sering mengurus hal-hal kecil/detail','Y','Y'),
                ('Orang berpendapat bahwa saya bekerja cepat', 'Saya sering mengurus hal-hal kecil/detail','Y','Y'),
                ('Saya senang mengikuti pertandingan dan olahraga', 'Saya mempunyai pribadi yang menyenangkan','Y','Y'),
                ('Saya senang jika orang dekat', 'Saya mempunyai pribadi yang menyenangkan ','Y','Y'),
                ('Saya senang bereksperimen dan mencoba hal-hal baru', 'Saya suka melaksanakan suatu pekerjaan sulit dengan baik','Y','Y'),
                ('Saya suka di perlakukan secara adil', 'Saya suka memberi tahu orang lain bagaimana melaksanakan suatu pekerjaan ','Y','Y'),
                ('Saya suka melakukan apa yang diharapkan oleh saya', 'Saya suka memperoleh memperoleh perhatian','Y','Y'),
                ('Saya suka petunjuk-petunjuk terperinci untuk melaksanakan suatu tugas', 'Saya senang berada bersama orang lain','Y','Y'),
                ('Saya selalu berusaha menyelesaikan pekerjaan secara sempurna', 'Orang mengatakan bahwa saya tidak mengenal lelah','Y','Y'),
                ('Saya tipe pemimpin', 'Saya mudah berteman','Y','Y'),
                ('Saya selalu berspekulasi ', 'Saya banyak sekali berfikir','Y','Y'),
                ('Saya bekerja dengan kecepatan teratur dan tetap', 'Saya senang bekerja dengan hal-hal kecil/terperinci','Y','Y'),
                ('Saya bersemangat untuk mengikuti berbagai pertandingan dalam olahraga', 'Saya suka mengatur dan menyimpan barang-barang secara rapi dan teratur','Y','Y'),
                ('Saya dapat bergaul secara baik dengan semua orang', 'Saya adalah seseorang yang mempunyai pembawaan tenang','Y','Y'),
                ('Saya ingin bertemu dengan orang-orang baru dan melakukan hal-hal baru', 'Saya selalu ingin menyelesaikan pekerjaan yang telah saya mulai','Y','Y'),
                ('Saya biasanya mempertahankan pendapat yang saya yakini', 'Sayaa biasanya suka bekerja keras','Y','Y'),
                ('Saya suka saran-saran dari orang yang saya kagumi', 'Saya senang diserahi tanggung jawab atas kelompok orang','Y','Y'),
                ('Saya biarkan diri saya banyak di pengaruhi orang lain', 'Saya suka jika mendapat banyak perhatian','Y','Y'),
                ('Saya berusaha bekerja keras', 'Ssaya mengerjalan sesuatu secara cepat','Y','Y'),
                ('Apabila saya bicara, kelompok mendengarkan', 'Saya terampil dalam menggunakan perkakas atau (alat-alat)','Y','Y'),
                ('Saya lambat dalam membina hubungan', 'Saya lambat dalam mengambil keputusam','Y','Y'),
                ('Saya biasanya makan secara cepat', 'Saya suka membaca','Y','Y'),
                ('Saya suka pekerjaan dimana saya banyak bergerak', 'Saya suka pekerjaan yang harus dilakukan secara hati-hati','Y','Y'),
                ('Saya mencarai teman sebanyak mungkin', 'Apa yang sudah saya simpan, akan mudah saya temukan kembali','Y','Y'),
                ('Saya merencanakan jauh-jauh berikutnya', 'Saya selalu menyenangkan','Y','Y'),
                ('Saya mempertahankan nama baik saya dengan bangga', 'Saya terus menekuni suatu masalah samapai selesai','Y','Y'),
                ('Saya suka mendukung orang-orang yang saya kagumi', 'Saya ingin sukses','Y','Y'),
                ('Saya suka orang lain yang memutuskan untuk kelompok', 'Saya suka membuat keputusan untuk kelompok','Y','Y'),
                ('Saya selalu berusaha bekerja keras', 'Saya mengambil keputusan secara cepat dan mudah','Y','Y'),
                ('Kelompok biasanya melakukan apa yang saya inginkan ', 'Saya biasa teerburu-buru','Y','Y'),
                ('Saya sering merasa lelah', 'Saya lambat dalam menentukan sikap','Y','Y'),
                ('saya bekerja cepat', 'Saya mudah berteman','Y','Y'),
                ('Saya biasanya mempunyai semangat dan tenaga', 'Saya banyak menghabiskan waktu dengan berfikir','Y','Y'),
                ('Saya sangat ramah terhadap orang', 'Saya suka pekerjaan yang memerlukan ketelitian','Y','Y'),
                ('Saya banyak berfikir dan merencanakan', 'Saya menyimpan segala sesuatu pada tempatnya','Y','Y'),
                ('Saya suka pekerjaan yang harus memperhatikan hal-hal kecil (detail)', 'Saya tidak mudah marah','Y','Y'),
                ('Saya suka mengikuti orang yang saya kagumi', 'Saya selalu menyelesaikan pekerjaan yang telah saya mulai','Y','Y'),
                ('Saya suka petunjuk-petunjuk yang jelas', 'Saya suka bekerja keras','Y','Y'),
                ('Saya mengejar apa yang saya inginkan', 'Saya seorang pemimpin yang baik','Y','Y'),
                ('Saya dapat membuat orang lain bekerja sesuai dengan yang saya inginkan', 'Saya seorang yang tergolong santai dan beruntung','Y','Y'),
                ('Saya mengambil keputusan secara mudah dan amat cepat', 'Saya bicara secara cepat','Y','Y'),
                ('Saya biasanya bekerja cepat', 'Saya pemimpin yang baik','Y','Y'),
                ('Saya tidak suka bertemu dengan orang ', 'Saya cepat merasa lelah','Y','Y'),
                ('Saya mempunyai banyak sekali teman', 'Saya banyak menghabiskan waktu dengan berfikir','Y','Y'),
                ('Saya suka berjalan dengan teori', 'Saya suka bekerja dengan hal-hal yang terperinci','Y','Y'),
                ('Saya menikmati pekerjaan yang melibatkan hal-hal kecil(detail)', 'Saya suka mengorganisir pekerjaan saya','Y','Y'),
                ('Saya menaruh barang pada tempatnya', 'Saya selalu menyenangkan','Y','Y'),
                ('Saya suka diberi tahu tentang apa yang perlu di lakukan', 'Saya harus menyelesaikan apa yang saya mulai','Y','Y'),
                ('Saya seorang pekerja keras', 'Saya bukan seorang pemurung','N','Y')
            ;
        ");
    }
}