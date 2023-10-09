<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TskategoritestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $var_desc1 = '<p align="justify">- Test berikut adalah test hitungan.</p><p align="justify">- Tugas Anda mudah Anda hanya tinggal mengerjakan
        soal hitungan tersebut.</p><p align="justify">- Anda tidak diperkenankan untuk mengunakan alat bantu hitung digital
        seperti kalkulator, Hp dll.&nbsp; </p><p align="justify">- Gunakan tanda titik <b>( . )</b> untuk bilangan desimal.</p><p align="justify">- Kerjakan secepat dan semaksimal
        mungkin sebelum waktunya selesai.</p>';

        $var_desc2 = '<p align="justify">- Test berikut adalah soal hubungan kata.Tugas anda adalah mencari kata keempat yang hilang. </p><p align="justify">- Caranya Anda harus menemukan dulu hubungan kata pertama dan kata kedua. </p><p align="justify">- Kerjakan secepat dan semaksimal mungkin sebelum waktunya selesai.</p>';

        $var_desc3 = '<p align="justify">- Test berikut adalah meneruskan deret angka yang
        ada.</p><p align="justify">- Caranya Anda harus menemukan dulu pola yang terbentuk dari angka - angka sebelumnya.</p><p align="justify">- Anda tidak diperkenankan untuk mengunakan alat bantu hitung digital
        seperti kalkulator, Hp dll.&nbsp; </p><p align="justify">- Gunakan tanda titik <b>( . )</b> untuk bilangan desimal.</p><p align="justify">- Kerjakan secepat dan semaksimal
        mungkin sebelum waktunya selesai.</p>';

        $var_desc4 = '<p align="justify">- Test berikut adalah soal lawan kata.</p><p align="justify">- Tugas anda adalah mencari lawan kata. </p><p align="justify">- Kerjakan secepat dan semaksimal mungkin sebelum waktunya selesai.</p>';

        $var_desc5 = '<p align="justify">- Test berikut adalah soal Bahasa Inggris.</p><p align="justify">- Kerjakan secepat dan semaksimal mungkin sebelum waktunya selesai.</p>';

        $var_desc6 = '<p align="justify"><b>Setiap nomor di bawah ini memuat 4 (empat) kalimat. Tugas anda adalah : </b></p>
        <p align="justify">- Pilih salah satu pada kolom di bawah huruf [P] di samping kalimat yang PALING menggambarkan diri anda.</p>
        <p align="justify">- Pilih salah satu pada kolom di bawah huruf [K] di samping kalimat yang TIDAK PALING menggambarkan diri anda.</p>
        <p align="justify">- Setiap nomor hanya bisa pilih 1 kalimat untuk [P] dan 1 kalimat untuk [K].</p>
        <p align="justify">- Kerjakan secepat dan semaksimal mungkin sebelum waktunya selesai.</p>';

        $var_desc7 = '<p align="justify">- Pilih salah satu pernyataan yang menurut anda sesuai dengan kepribadian anda.</p>
        <p align="justify">- Kerjakan secepat dan semaksimal mungkin sebelum waktunya selesai.</p>';

        $var_desc8 = '<p align="justify">- Di bagian atas ada 4 buah kotak, tapi di kotak keempat itu kosong.</p><p align="justify">- Di bawahnya ada 6 kotak yang menjadi pilihan jawaban.</p><p align="justify">- Pilihlah dari 6 kotak pilihan jawaban, mana
        pilihan yang tepat untuk mengisi kotak keempat.</p>
        <p align="justify">- Kerjakan secepat dan semaksimal mungkin sebelum waktunya selesai.</p>';

        $var_desc9 = '<p align="justify">- Dari 5 gambar yang terdapat dalam kotak, pilihlah 2 gambar yang paling berbeda dari lainnya dan kerjakan secepat-cepatnya.</p><p align="justify">- Kerjakan secepat dan semaksimal mungkin sebelum waktunya selesai.</p>';

        $var_desc10 = '<p align="justify">- Di dalam soal ini, ada 4 buah kotak, setiap kotak ini memiliki pola-pola tertentu.</p><p align="justify">- Tugas anda adalah mencari pola pada setiap kotak, kemudian tentukan jawaban yang paling tepat berdasarkan pola yang terbentuk dan kerjakan secapat-cepatnya.</p><p align="justify">- Kerjakan secepat dan semaksimal mungkin sebelum waktunya selesai.</p>';

        $var_desc11 = '<p align="justify">- Di dalam setiap kotak soal terdapat sebuah titik.</p><p align="justify">- Tugas anda adalah mencari titik dan mencari perinsip dari titik tersebut dan kerjakan secepat-cepatnya.</p><p align="justify">- Kerjakan secepat dan semaksimal mungkin sebelum waktunya selesai.</p>';

        $var_desc12 = '<p align="justify">- Pilih salah satu pernyataan yang menurut anda sesuai dengan kepribadian anda.</p>
        <p align="justify">- Kerjakan secepat dan semaksimal mungkin sebelum waktunya selesai.</p>';

        $var_desc13 = '<p align="justify">- Pilih salah satu pernyataan yang menurut anda sesuai dengan kepribadian anda.</p>
        <p align="justify">- Kerjakan secepat dan semaksimal mungkin sebelum waktunya selesai.</p>';

        DB::insert("INSERT INTO ts_kategori_tests (id, kat_nama,kat_times,kat_desc,kat_tabel,kat_tabel_jawab,kat_seq) VALUES
        (1, 'Matematika Dasar',10,'$var_desc1','ts_soal1s','ts_jawab_soal1s',1),
        (2, 'Hubungkan Kata',10,'$var_desc2','ts_soal2s','ts_jawab_soal2s',2),
        (3, 'Deret Angka',10,'$var_desc3','ts_soal3s','ts_jawab_soal3s',3),
        (4, 'Lawan Kata',10,'$var_desc4','ts_soal4s','ts_jawab_soal4s',4),
        (5, 'Bahasa Inggris',5,'$var_desc5','ts_soal5s','ts_jawab_soal5s',5),
        (6, 'DISC',10,'$var_desc6','ts_soal6s','ts_jawab_soal6s',6),
        (7, 'PAPIKOSTIK',10,'$var_desc7','ts_soal7s','ts_jawab_soal7s',7),
        (8, 'CFIT - SUBTEST 1',10,'$var_desc8','ts_soal8s','ts_jawab_soal8s',8),
        (9, 'CFIT - SUBTEST 2',10,'$var_desc9','ts_soal9s','ts_jawab_soal9s',9),
        (10, 'CFIT - SUBTEST 3',10,'$var_desc10','ts_soal10s','ts_jawab_soal10s',10),
        (11, 'CFIT - SUBTEST 4',10,'$var_desc11','ts_soal11s','ts_jawab_soal11s',11),
        (12, 'MSDT',10,'$var_desc12','ts_soal12s','ts_jawab_soal12s',12);
        (12, 'MSDT',40,'$var_desc13','ts_soal13s','ts_jawab_soal13s',13);
        ");
    }
}