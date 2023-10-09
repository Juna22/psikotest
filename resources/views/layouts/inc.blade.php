<?php

function str_date($tgl){
	list($year,$month,$day) =explode("-",$tgl);
	
	$tgl = date($day);
	$bln = date($month);
	$thn = date($year);
	echo $tgl."/".$bln."/".$thn;  
}

function umur($tgl){
	// tanggal lahir
	$tanggal = new DateTime($tgl);
	// tanggal hari ini
	$today = new DateTime('today');
	// tahun
	$y = $today->diff($tanggal)->y;
	// bulan
	$m = $today->diff($tanggal)->m;
	// hari
	$d = $today->diff($tanggal)->d;
	//echo "Umur: " . $y . " tahun " . $m . " bulan " . $d . " hari";
	echo $y;
}

function name_date($tgl){

	list($year,$month,$day) =explode("-",$tgl);
	
	$tgl = date($day);
	$bln = date($month);
	$thn = date($year);

    switch ($bln){
     case 1:
      return $tgl." Januari ".$thn;
      break;
     case 2:
      return $tgl." Februari ".$thn;
      break;
     case 3:
      return $tgl." Maret ".$thn;
      break;
     case 4:
      return $tgl." April ".$thn;
      break;
     case 5:
      return $tgl." Mei ".$thn;
      break;
     case 6:
      return $tgl." Juni ".$thn;
      break;
     case 7:
      return $tgl." Juli ".$thn;
      break;
     case 8:
      return $tgl." Agustus ".$thn;
      break;
     case 9:
      return $tgl." September ".$thn;
      break;
     case 10:
      return $tgl." Oktober ".$thn;
      break;
     case 11:
      return $tgl." November ".$thn;
      break;
     case 12:
      return $tgl." Desember ".$thn;
      break;
    }
}

  function penyebut($nilai) {
    $nilai = abs($nilai);
    $huruf = array("", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas");
    $temp = "";
    if ($nilai < 12) {
      $temp = " ". $huruf[$nilai];
    } else if ($nilai <20) {
      $temp = penyebut($nilai - 10). " Belas";
    } else if ($nilai < 100) {
      $temp = penyebut($nilai/10)." Puluh". penyebut($nilai % 10);
    } else if ($nilai < 200) {
      $temp = " Seratus" . penyebut($nilai - 100);
    } else if ($nilai < 1000) {
      $temp = penyebut($nilai/100) . " Ratus" . penyebut($nilai % 100);
    } else if ($nilai < 2000) {
      $temp = " Seribu" . penyebut($nilai - 1000);
    } else if ($nilai < 1000000) {
      $temp = penyebut($nilai/1000) . " Ribu" . penyebut($nilai % 1000);
    } else if ($nilai < 1000000000) {
      $temp = penyebut($nilai/1000000) . " Juta" . penyebut($nilai % 1000000);
    } else if ($nilai < 1000000000000) {
      $temp = penyebut($nilai/1000000000) . " Milyar" . penyebut(fmod($nilai,1000000000));
    } else if ($nilai < 1000000000000000) {
      $temp = penyebut($nilai/1000000000000) . " Trilyun" . penyebut(fmod($nilai,1000000000000));
    }     
    return $temp;
  }
 
  function terbilang($nilai) {
    if($nilai<0) {
      $hasil = "Minus ". trim(penyebut($nilai));
    } else {
      $hasil = trim(penyebut($nilai))." Rupiah";
    }         
    return $hasil;
  }

  function awalbulan(){
    $tgl = date('01/m/Y');
    return $tgl; 
  }

  function akhirbulan(){
  $hari_ini = date("Y-m-d");
  $tgl = date('t/m/Y', strtotime($hari_ini));
    return $tgl; 
  }

function mounth_date($tgl){

  list($year,$month,$day) =explode("-",$tgl);
  
  $tgl = date($day);
  $bln = date($month);
  $thn = date($year);

    switch ($bln){
     case 1:
      return "Januari";
      break;
     case 2:
      return "Februari ";
      break;
     case 3:
      return "Maret";
      break;
     case 4:
      return "April";
      break;
     case 5:
      return "Mei";
      break;
     case 6:
      return "Juni";
      break;
     case 7:
      return "Juli";
      break;
     case 8:
      return "Agustus";
      break;
     case 9:
      return "September";
      break;
     case 10:
      return "Oktober";
      break;
     case 11:
      return "November";
      break;
     case 12:
      return "Desember";
      break;
    }
}  

function date_name($tanggal){
  if($tanggal != ''){
    $bln = substr($tanggal, 5, 2);
    $thn = substr($tanggal, 0, 4);
    // return $thn; 

    // $tgl_akhir = date('Y-m-t', strtotime($tgl)); 
      switch ($bln){
       case '01':
        return "Jan ".$thn;
        break;
       case '02':
        return "Feb ".$thn;
        break;
       case '03':
        return "Mar ".$thn;
        break;
       case '04':
        return "Apr ".$thn;
        break;
       case '05':
        return "May ".$thn;
        break;
       case '06':
        return "Jun ".$thn;
        break;
       case '07':
        return "Jul ".$thn;
        break;
       case '08':
        return "Aug ".$thn;
        break;
       case '09':
        return "Sep ".$thn;
        break;
       case '10':
        return "Oct ".$thn;
        break;
       case '11':
        return "Nov ".$thn;
        break;
       case '12':
        return "Dec ".$thn;
        break;
      }     
  }else{
    return "0000-00-00";
  }
}

?>
