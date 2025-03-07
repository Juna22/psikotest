<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class UserHelper
{
    static function checkMenuAccess($uri)
    {
        return DB::table('user_accesses')->leftJoin('menus', 'user_accesses.menuid', 'menus.id')
            ->where('link_menu', $uri)
            ->where('username', Auth::user()->username)
            ->first();
    }

    static function checkPlantAccess()
    {
        $query = DB::table('user_access_plants')->where('username', Auth::user()->username)->get();

        $out = [];
        if (!empty($query)) {
            foreach ($query as $ak) {
                $out[] = $ak->plant;
            }
        }

        return $out;
    }

    static function checkDurasi($mulai, $selesai)
    {
        $out = '';
        if (!empty($mulai)) {
            $selesai = !empty($selesai) ? $selesai : date('Y-m-d H:i:s');

            $waktu_awal = strtotime($mulai);
            $waktu_akhir = strtotime($selesai);

            $diff = $waktu_akhir - $waktu_awal;

            $jam = floor($diff / (60 * 60));
            $menit = floor($diff / 60);
            $detik = $diff - floor($menit * 60);

            $out = $menit . 'm ' . $detik . 's';

        } else {
            $out = '';
        }



        return $out;
    }

    static function calcA_MSDT($arrays, $rows)
    {
        $x = 0;
        if (!empty($arrays)) {
            for ($i = ((($rows - 1) * 8) + 1); $i <= ($rows * 8); $i++) {
                if ((!empty($arrays[$i])) && ($arrays[$i] === "A")) {
                    $x++;
                }
            }
        }
        return $x;
    }
    static function calcB_MSDT($arrays, $rows)
    {
        $x = 0;
        if (!empty($arrays)) {
            for ($i = ((($rows - 1) * 8) + 1); $i <= ($rows * 8); $i++) {
                if ((!empty($arrays[$i])) && ($arrays[$i] === "B")) {
                    $x++;
                }
            }
        }
        return $x;
    }


    static function checkScoreMSDT($kolom1, $kolom2, $kolom3)
    {
        $out = '';

        $batas = 34;

        if ($kolom1 > $batas) {
            if ($kolom2 > $batas) {
                if ($kolom3 > $batas) {
                    $out = 'Executive';
                } else {
                    $out = 'Compromiser';
                }
            } else {
                if ($kolom3 > $batas) {
                    $out = 'Benevolent Autocrat';
                } else {
                    $out = 'Autocrat';
                }
            }
        } else {
            if ($kolom2 > $batas) {
                if ($kolom3 > $batas) {
                    $out = 'Developer';
                } else {
                    $out = 'Missionary';
                }
            } else {
                if ($kolom3 > $batas) {
                    $out = 'Bureaucrat';
                } else {
                    $out = 'Deserter';
                }
            }
        }




        return $out;
    }

    static public function get_index_options($val)
    {
        $arr = array('A' => '1', 'B' => '2', 'C' => '3', 'D' => '4', 'E' => '5', 'F' => '6', 'G' => '7');
        return $arr[$val];
    }


    static function ScoreMSDT($table, $iddetail)
    {
        $hasillist = DB::table($table)->where('id_detail', '=', $iddetail)->orderBy('id')->get();
        $nomor = 1;
        $answer = array();
        foreach ($hasillist as $f) {
            $answer[$nomor] = $f->opsi;
            $nomor++;
        }


        $const = array(1 => '+1', 2 => '+2', 3 => '+1', 4 => '+0', 5 => '+3', 6 => '-1', 7 => '+0', 8 => '-4');
        $MSDT = array();
        $MSDT['A'] = array();
        $MSDT['B'] = array();
        for ($x = 1; $x <= 8; $x++):
            $MSDT['A'][$x] = UserHelper::calcA_MSDT($answer, $x);
            $MSDT['B'][$x] = UserHelper::calcB_MSDT($answer, $x);
            $MSDT['totalAB'][$x] = $MSDT['A'][$x] + $MSDT['B'][$x] + (int) ($const[$x]);
        endfor;
        $MSDT['Ds'] = $MSDT['totalAB'][1];
        $MSDT['Mi'] = $MSDT['totalAB'][2];
        $MSDT['Au'] = $MSDT['totalAB'][3];
        $MSDT['Co'] = $MSDT['totalAB'][4];
        $MSDT['Bu'] = $MSDT['totalAB'][5];
        $MSDT['Dv'] = $MSDT['totalAB'][6];
        $MSDT['Ba'] = $MSDT['totalAB'][7];
        $MSDT['EH'] = $MSDT['totalAB'][8];

        $MSDT['TO'] = ($MSDT['Au'] + $MSDT['Co'] + $MSDT['Ba'] + $MSDT['EH']);
        $MSDT['RO'] = ($MSDT['Mi'] + $MSDT['Co'] + $MSDT['Dv'] + $MSDT['EH']);
        $MSDT['E'] = ($MSDT['Bu'] + $MSDT['Dv'] + $MSDT['Ba'] + $MSDT['EH']);
        $MSDT['O'] = ($MSDT['Ds']);

        $scoremsdt = UserHelper::checkScoreMSDT($MSDT['TO'], $MSDT['RO'], $MSDT['E']);

        DB::statement("UPDATE ts_test_details SET score = '$scoremsdt' WHERE id = $iddetail;");

        return array('answer' => $answer, 'MSDT' => $MSDT, 'const' => $const, 'score' => $scoremsdt);

    }
    static public function get_data_EPPS($table, $iddetail)
    {
        $hasillist = DB::table($table)->where('id_detail', '=', $iddetail)->orderBy('id')->get();
        $nomor = 1;
        $answer = array();
        foreach ($hasillist as $f) {
            $answer[$nomor] = $f->opsi;
            $nomor++;
        }

        $arr_klas = array('Ach', 'Def', 'Ord', 'Exh', 'Aut', 'Aff', 'Int', 'Suc', 'Dom', 'Aba', 'Nur', 'Chg', 'End', 'Het', 'Agg');
        $arr_klasnum = array('Ach' => 1, 'Def' => 2, 'Ord' => 3, 'Exh' => 4, 'Aut' => 5, 'Aff' => 76, 'Int' => 77, 'Suc' => 78, 'Dom' => 79, 'Aba' => 80, 'Nur' => 151, 'Chg' => 152, 'End' => 153, 'Het' => 154, 'Agg' => 155);
        $arr_res = array('O', 'R', 'C', 'S', 'N');
        $arr_klaskons = array('Ach' => array(1, 151), 'Def' => array(7, 157), 'Ord' => array(13, 163), 'Exh' => array(19, 169), 'Aut' => array(25, 175), 'Aff' => array(26, 101), 'Int' => array(32, 107), 'Suc' => array(38, 113), 'Dom' => array(44, 119), 'Aba' => array(50, 125), 'Nur' => array(51, 201), 'Chg' => array(57, 207), 'End' => array(63, 213), 'Het' => array(69, 219), 'Agg' => array(75, 225));

        $arr_table = array();

        $arr_result_consistency = array();
        foreach ($arr_klaskons as $ky1 => $a_val) {

            $jawab1 = !empty($answer[$a_val[0]]) ? $answer[$a_val[0]] : '';
            $jawab2 = !empty($answer[$a_val[1]]) ? $answer[$a_val[1]] : '';

            if (!empty($jawab1) && !empty($jawab2)) {
                $arr_result_consistency[$ky1] = $jawab1 == $jawab2 ? 'Y' : 'N';
            } else {
                $arr_result_consistency[$ky1] = 'N';
            }

        }


        $arr_result_horizontal = array();
        $arr_result_horizontal_byopsi = array();
        $arr_result_vertical = array();
        $arr_result_vertical_byopsi = array();
        foreach ($arr_klasnum as $ky => $knum) {

            $knum2 = $knum;

            foreach ($arr_klas as $ky2 => $kval2) {

                $opsi = !empty($answer[$knum2]) ? $answer[$knum2] : '';
                $arr_table[$ky][$kval2] = array('no' => $knum2, 'jawaban' => $opsi);

                $arr_result_vertical[$kval2][$knum2] = $opsi;
                $arr_result_horizontal[$ky][$knum2] = $opsi;

                if (!empty($arr_result_horizontal_byopsi[$ky][$opsi])) {
                    $arr_result_horizontal_byopsi[$ky][$opsi] += 1;
                } else {
                    $arr_result_horizontal_byopsi[$ky][$opsi] = 1;
                }

                if (!empty($arr_result_vertical_byopsi[$kval2][$opsi])) {
                    $arr_result_vertical_byopsi[$kval2][$opsi] += 1;
                } else {
                    $arr_result_vertical_byopsi[$kval2][$opsi] = 1;
                }
                $knum2 += 5;
            }
        }

        return array(
            'arr_result_horizontal' => $arr_result_horizontal,
            'arr_result_vertical' => $arr_result_vertical,
            'arr_result_horizontal_byopsi' => $arr_result_horizontal_byopsi,
            'arr_result_vertical_byopsi' => $arr_result_vertical_byopsi,
            'arr_result_consistency' => $arr_result_consistency,
            'arr_table' => $arr_table,
            'arr_res' => $arr_res,
            'arr_klas' => $arr_klas
        );

    }

    static function ScoreEPPS($table, $iddetail)
    {
        $data = UserHelper::get_data_EPPS($table, $iddetail);


        $users = DB::table('ts_test_details')
            ->select('users.jns_kelamin')
            ->leftJoin('ts_test_headers', 'ts_test_details.id_header', 'ts_test_headers.id')
            ->leftJoin('users', 'ts_test_headers.no_ktp', 'users.no_ktp')
            ->where('ts_test_details.id', $iddetail)
            ->first();


        $out = '<table class="adaborder" style="width:100%;">';

        $out .= '<tr style="background-color:#fffd65;">';
        foreach ($data['arr_table'] as $baris => $a_kolom) {
            $out .= '<td align="center" style="width:5%;"><b>' . $baris . '</b></td>';
        }
        foreach ($data['arr_res'] as $res) {
            $out .= '<td align="center" style="width:5%;"><b>' . $res . '</b></td>';
        }
        $out .= '</tr>';

        $notr = 1;
        foreach ($data['arr_table'] as $baris => $a_kolom) {
            $out .= '<tr>';
            foreach ($a_kolom as $kolom => $a_isi) {
                $out .= '<td align="left">' . $a_isi['no'] . '. ' . $a_isi['jawaban'] . '</td>';
            }


            $count_A = !empty($data['arr_result_horizontal_byopsi'][$baris]['A']) ? $data['arr_result_horizontal_byopsi'][$baris]['A'] : 0;
            $count_B = !empty($data['arr_result_vertical_byopsi'][$baris]['B']) ? $data['arr_result_vertical_byopsi'][$baris]['B'] : 0;
            $count_AB = $count_A + $count_B;

            $norma = DB::table('ts_soal13s_normas')
                ->where('n_gender', '=', $users->jns_kelamin)
                ->where('n_group', '=', $baris)
                ->whereRaw('? BETWEEN n_range1 AND n_range2', [$count_AB])
                ->first();

            if ($norma) {
                $n_result = $norma->n_result;
            } else {
                $n_result = '??';
            }

            $out .= '<td align="center"><b>' . $baris . '</b></td>';
            $out .= '<td align="center">' . $count_A . '</td>';
            $out .= '<td align="center">' . $count_B . '</td>';
            $out .= '<td align="center"><b>' . $count_AB . '</b></td>';
            $out .= '<td align="center"><b>' . $n_result . '</b></td>';

            $out .= '</tr>';

            $notr++;

            if ($notr % 6 == 0) {
                $out .= '<tr>';
                $out .= '<td colspan=' . (count($data['arr_klas']) + count($data['arr_res'])) . '>&nbsp;</td>';
                $out .= '</tr>';
                $notr = 1;
            }
        }

        $a_cons = array();
        $out .= '<tr>';
        foreach ($data['arr_result_consistency'] as $col2 => $cons) {
            $a_cons[$cons][] = 1;

            $color = $cons == 'Y' ? '#4ec84e' : '#dc3545';

            $out .= '<td align="center" style="background-color:' . $color . '">' . $cons . '</td>';
        }

        $count_Y = !empty($a_cons['Y']) ? count($a_cons['Y']) : 0;

        $out .= '<td  align="center" colspan="4"><b>CONSISTENCY</b></td>';
        $out .= '<td  align="center"><b>' . $count_Y . '</b></td>';
        $out .= '</tr>';


        $out .= '</table>';


        return array(
            'arr_table' => $out
        );
    }


    static public function get_genders($val = '')
    {
        $arr = array('L' => 'LAKI - LAKI', 'P' => 'PEREMPUAN');
        return $val == '' ? $arr : $arr[$val];

    }

    static public function get_gender_employee($val = '')
    {
        $arr = array('M' => 'LAKI - LAKI', 'F' => 'PEREMPUAN');
        return $val == '' ? $arr : $arr[$val];
    }

    static function date_ft($tanggal)
    {
        if ($tanggal != '') {
            list($day, $month, $year) = explode("/", $tanggal);
            return $year . "-" . $month . "-" . $day;
        } else {
            return "0000-00-00";
        }
    }


    static public function check_test_not_finish_by_admin($id)
    {
        date_default_timezone_set('Asia/Jakarta');

        $data = DB::table('ts_test_details')
            ->join('ts_test_headers', 'ts_test_details.id_header', '=', 'ts_test_headers.id')
            ->where('ts_test_details.id_header', $id)
            ->whereNotNull('start_at')
            ->whereNull('finish_at')
            ->orderBy('id')
            ->get('ts_test_details.*');

        if (!empty($data)) {
            foreach ($data as $f) {

                $endtime = date('Y-m-d H:i:s', strtotime("+" . $f->waktu . " minutes", strtotime($f->start_at)));

                if (strtotime($endtime) > strtotime(date('Y-m-d H:i:s'))) {
                    $endtime = date('Y-m-d H:i:s');
                }

                DB::statement("UPDATE ts_test_details SET finish_at='$endtime' WHERE id = $f->id;");

            }
        }
    }


    static function ScoreBenarSalah($table, $iddetail, $jenis = 1)
    {
        $hasillist = DB::table($table)->where('id_detail', '=', $iddetail)->orderBy('id')->get();

        if ($jenis == 2) {
            $benar = DB::table($table)->where('id_detail', '=', $iddetail)->whereColumn('kunci_jawaban1', '=', 'jawaban1')->whereColumn('kunci_jawaban2', '=', 'jawaban2')->get();
        } else {
            $benar = DB::table($table)->where('id_detail', '=', $iddetail)->whereColumn('kunci_jawaban', '=', 'jawaban')->get();
        }

        $jml_soal = count($hasillist);
        $jml_benar = count($benar);

        $benarsalah = $jml_benar . '/' . $jml_soal;

        // $persen = ($jml_benar / $jml_soal) * 100;
        $persen = !$jml_benar && !$jml_soal ? 0 : ($jml_benar / $jml_soal) * 100;
        $persentase = $persen . '%';

        DB::statement("UPDATE ts_test_details SET score = '$persentase' WHERE id = $iddetail;");

        return array('benarsalah' => $benarsalah, 'score' => $persentase);

    }

    static function ScoreSummary($table, $iddetail)
    {
        $score = DB::table($table)->where('id_detail', '=', $iddetail)->sum('score');

        DB::statement("UPDATE ts_test_details SET score = '$score' WHERE id = $iddetail;");

        return array('score' => $score);

    }

    static public function nom2Dec($number)
    {
        if (empty($number)) {
            $number = 0;
        } else {
            $number = str_replace(".", "", $number);
            $number = str_replace(",", ".", $number);
        }
        return $number;
    }

}