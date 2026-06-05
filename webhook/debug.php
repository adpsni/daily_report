<?php

use Google\Service\CloudHealthcare\Message;

date_default_timezone_set('Asia/Jakarta');
include 'function.php';
include 'db.php';

$time_sekarang = time();
$tanggal_input = '02-06-2025';
$pu = $lokasi_input ?? 'BGA';  // default BGA jika tidak dikirim
$pi = date("d-m-Y", strtotime($tanggal_input)) ?? date("d-m-Y", strtotime("-1 days", $time_sekarang));
$w0 = substr($pi, 0, 2);
$xb0 = substr($pi, 3, 2);
$thn1 = substr($pi, 6, 4);
$jam = date("H:i:s");
if (substr($w0, 0, 1) == 0) {
  $ptg1 = 'tgl' . substr($w0, 1);
} else {
  $ptg1 = 'tgl' . $w0;
}

if (substr($w0, 0, 1) == 0) {
  $thl_hi = substr($w0, 1);
} else {
  $thl_hi = $w0;
}
if (substr($xb0, 0, 1) == 0) {
  $bln1 = substr($xb0, 1);
} else {
  $bln1 = $xb0;
}

$bln = date('m', strtotime('-1 month', strtotime($pi)));
if (substr($bln, 0, 1) == 0) {
  $bln2 = substr($bln, 1);
} else {
  $bln2 = $bln;
}
$thn2 = date('Y', strtotime('-1 year', strtotime($pi)));

$ril = $thn1 . '-' . $xb0 . '-' . $w0;
$jam_detail = array();
$jam_detail = [];
for ($ms = 1; $ms <= 17; $ms++) {
  $jama = 6 + $ms;
  $jamb = $jama + 1;
  $shw = $jama . '-' . $jamb;

  array_push($jam_detail, array('jama' => "$jama", 'jamb' => "$jamb", "ril" => "$ril", 'jam' => $shw));
}
$jam_detail2 = array();
for ($ms = 1; $ms <= 4; $ms++) {

  if ($ms == 1) {
    $jama = 7;
    $jamb = 12;
    $shw = '0' . $jama . ':00 - ' . $jamb . ':00';
  } elseif ($ms == 2) {
    $jama = 12;
    $jamb = 17;
    $shw = $jama . ':01 - ' . $jamb . ':00';
  } elseif ($ms == 3) {
    $jama = 17;
    $jamb = 19;
    $shw = $jama . ':01 - ' . $jamb . ':00';
  } elseif ($ms == 4) {
    $jama = 19;
    $jamb = 24;
    $shw = $jama . ':00 - ' . $jamb . ':00';
  }

  array_push($jam_detail2, array('jama' => "$jama", 'jamb' => "$jamb", "ril" => "$ril", 'jam' => $shw));
}
$tgl = [];
foreach ($jam_detail as $r) {
  $tgl[] = ['jama' => $r['jama'], 'jamb' => $r['jamb'], 'ril' => $r['ril'], 'jam' => $r['jam']];
}
$tgl2 = [];
foreach ($jam_detail2 as $r) {
  $tgl2[] = ['type' => 'tgl', 'jama' => $r['jama'], 'jamb' => $r['jamb'], 'ril' => $r['ril'], 'jam' => $r['jam']];
}


$date = "(hour(dateout) >= '" . $jam_detail[0]['jama'] . "' AND hour(dateout) < '" . $jam_detail[16]['jamb'] . "' AND left(dateout, 10) = '" . $jam_detail[0]['ril'] . "')";

$tgl2 = [];
foreach ($jam_detail2 as $r) {
  $tgl2[] = ['jama' => $r['jama'], 'jamb' => $r['jamb'], 'ril' => $r['ril'], 'jam' => $r['jam']];
}



$tb = ""; //"\n"; chr(32);
$en = "\n";
$no = 0;
$data = array();
$tahun_sekarang = date('Y');

$data_reg = get_estate($pu);
$rg = $data_reg['data_region'];
$where = $data_reg['where'];
$field = field('Estate');
$field_btech = $field['field_btech'];
$field_harian = $field['hari'];
$field_kom_kanban = $field['kom_kanban'];
$periode = 'CW1';
$query = mysqli_query($conn, "SELECT TIME(last_update) AS jam FROM db_produksi_btec ORDER BY last_update DESC LIMIT 1");

$data = mysqli_fetch_assoc($query);
$jam = $data['jam'];

$tbl_kom_kanban = mysqli_query($conn_master, "SELECT $field_kom_kanban FROM master_data.master_unit_usaha a INNER JOIN kanban.komitmen_kanban_sistem b ON LEFT(a.nama_unit, 4) = b.estate AND RIGHT(a.nama_unit, 1) = b.divisi WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$periode' AND $where");
$db_produksi_btec = mysqli_query($conn, "SELECT $field_btech FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_btec b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND $date AND $where");

$tbl_taksasi = mysqli_query($conn, "SELECT b.tanggal_transaksi, a.nama_provinsi as id_lokasi,a.cluster_region,a.class,a.nama_region as id_region,a.kelompok,a.status as status_region, b.estate, b.divisi, b.produksi  FROM master_data.master_unit_usaha a INNER JOIN oss.db_taksasi_panen b ON b.divisi = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND MONTH(b.tanggal_transaksi) = '$bln1' AND YEAR(b.tanggal_transaksi) = '$thn1'");
$get_mill_list = mysqli_query($conn, "SELECT $field_btech FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_btec b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND $date ORDER BY b.estate");
$data = [];
// NAMA UNIT

$tgl_hi = $thn1 . '-' . $xb0 . '-' . $w0;
$get_taksasi = get_tgpn_oss2($tbl_taksasi, $tgl_hi, $pu, 'produksi');

$taksasi = pembagian($get_taksasi, 1000);

$total_target = 0;
$total = 0;
$total_rit = 0;
$total_actual = 0;
foreach ($tgl as $kunci => $r) {
  $hasil = get_komit_kanban($r['jama'], $tbl_kom_kanban, $pu);
  $total += $hasil['ton_intn'];
}


foreach ($tgl as $kunci => $r) {
  $hasil = get_komit_kanban($r['jamb'], $tbl_kom_kanban, $pu);
  $target_jam = $hasil['ton_intn'];
  $prsn = bagi_kali_2v_100($target_jam, $total);
  $btech = get_btec_estate_mill_v3($r['ril'], $r['jama'], $r['jamb'], $get_mill_list, $pu);
  $act_jam = $btech['ton_intn'];
  $rit = $btech['rit_intn'];

  if ($taksasi == 0 || $prsn == 0) {
    $taks = 0;
  } else {
    $taks = ($taksasi * $prsn) / 100;
  }
  $total_target += $taks;
  $ach = bagi_kali_2v_100($act_jam, $taks);
  $data[0]['detail'][$kunci]['target'] = $taks;
  $data[0]['total_target'] = $total_target;

  $total_actual += $act_jam;  // * 1000;
  $total_rit += $rit;

  $data[0]['ton_intn_sd'] = $total_actual;

  $data[0]['rit_intn_sd'] = $total_rit;
  $data[0]['total_actual'] = $total_actual;
  $data[0]['total_rit'] = $total_rit;
  $data[0]['detail'][$kunci]['hrint'] = $act_jam;
  $data[0]['detail'][$kunci]['rtint'] = $rit;
  $data[0]['detail'][$kunci]['ach'] = $ach;
  $data[0]['detail'][$kunci]['jam'] = $r['jam'];
}

$ton_intn_sd2 = 0;
foreach ($tgl2 as $kunci => $r) {
  $btech = get_btec_estate_mill_v3($r['ril'], $r['jama'], $r['jamb'], $get_mill_list, $pu);
  $hrint = $btech['ton_intn'];

  $ton_intn_sd2 += $btech['ton_intn'];
  $data[1]['nama_region'] = $pu;

  $data[1]['ton_intn_sd'] = $ton_intn_sd2;
  $data[1]['detail'][$kunci]['hrint'] = $hrint;
  $data[1]['detail'][$kunci]['jam'] = $r['jam'];
}

// print_r($data);
$message = '';

$message = "Laporan Pengiriman TBS Internal" . $en;
$message .= "*" . tgl_indo($pi) . " | " . $jam . "* di " . "*" . $pu . "*" . $en . $en;
$message .= "*Jam   : Rit Akt - Ton Akt/Renc(Ach)*" . $en . $en;
foreach ($data as $key => $value) {
  if ($key == 0) {
    foreach ($value['detail'] as $val) {
      list($jam_awal, $jam_akhir) = explode("-", $val['jam']);
      $jam_awal = str_pad($jam_awal, 2, "0", STR_PAD_LEFT);
      $jam_akhir = str_pad($jam_akhir, 2, "0", STR_PAD_LEFT);
      if ($jam_awal === '11' ||  $jam_awal === '16' || $jam_awal === '18') {
        $ent = "\n";
      } else {
        $ent = '';
      }
      $jam_format = $jam_awal . "-" . $jam_akhir;
      $message .= '*' . $jam_format . ':* ' . number_format($val['rtint'], 0, ',', '.') . ' Rit - ' . number_format($val['hrint'], 0, ',', '.') . '/' . number_format($val['target'], 0, ',', '.') . '(' . number_format($val['ach'], 0, ',', '.') . '%)' . $en . $ent;
    }
    $message .= $en;
    $message .= "*Total TBS Internal Hari ini:*" . $en;
    $message .= "Akt  Ritase : " . number_format($value['rit_intn_sd'], 0, ',', '.') . " Rit" . $en;
    $message .= "Akt  Tonase : " . number_format($value['ton_intn_sd'], 0, ',', '.') . " Ton" . $en;
    $message .= "Renc Tonase : " . number_format($value['total_target'], 0, ',', '.') . " Ton" . $en;
    $ach = bagi_kali_2v_100($value['ton_intn_sd'], $value['total_target']);
    $message .= "Ach         : " . number_format($ach, 0, ',', '.') . "%" . $en;
  } else {
    $message .= $en;
    $message .= "*%Tase Komposisi Kanban:*" . $en;
    foreach ($value['detail'] as $val) {
      $persen = bagi_kali_2v_100($val['hrint'], $value['ton_intn_sd']);
      $message .= '*' . $val['jam'] . ' :* ' . number_format($val['hrint'], 0, ',', '.') . ' Ton (' . number_format($persen, 0, ',', '.') . '%)' . $en;
    }
  }
}

$message .= $en;
$message .= "_Sumber : Daily Productivity Dashboard_";
$message .= $en;
$message .= "https://dashboard.bumitama.co.id/daily_report";
$message .= $en;
$message .= $en;
$message .= "*99. Back* \n\n atau ketik *Menu* untuk kembali ke menu utama.";
echo $message;
