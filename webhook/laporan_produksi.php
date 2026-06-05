<?php
date_default_timezone_set('Asia/Jakarta');
include 'function.php';
include 'db.php';

$time_sekarang = time();
$tgl_hari_ini = date("d-m-Y", $time_sekarang);
$pu = $lokasi_input ?? 'BGA';  // default BGA jika tidak dikirim
$pi = $tanggal_input ?? $tgl_hari_ini;

$query = mysqli_query($conn, "SELECT TIME(last_update) AS jam FROM db_produksi_btec ORDER BY last_update DESC LIMIT 1");

$data = mysqli_fetch_assoc($query);

if (strtotime($pi) < strtotime($tgl_hari_ini)) {
	$jam = '23:59:59'; // format waktu yang valid
} else {
	$jam = $data['jam'];
}

$pl = date("d-m-Y", strtotime("-2 days", $time_sekarang));

$w0 = substr($pi, 0, 2);
$w1 = substr($pl, 0, 2);
$xb0 = substr($pi, 3, 2);
$xb1 = substr($pl, 3, 2);
$thn1 = substr($pi, 6, 4);
$thn2 = $thn1 - 1; //$thn2 = substr($pl,0,4);
if (substr($w0, 0, 1) == 0) {
	$ptg1 = 'tgl' . substr($w0, 1);
} else {
	$ptg1 = 'tgl' . $w0;
}
if (substr($w1, 0, 1) == 0) {
	$ptg2 = 'tgl' . substr($w1, 1);
} else {
	$ptg2 = 'tgl' . $w1;
}
if (substr($xb0, 0, 1) == 0) {
	$bln1 = substr($xb0, 1);
} else {
	$bln1 = $xb0;
}
$tgl_terpilih = date('Y-m-d', strtotime($pi));
$tgl_awal = date('Y-m-01', strtotime($pi));
$pta = str_replace("tgl", "", $ptg1);
$bln2 = $bln1 - 1;


$tahun_sekarang = date('Y');

$tb = ""; //"\n"; chr(32);
$en = "\n";
$no = 0;
$data = array();
$tahun_sekarang = date('Y');

$data_reg = get_estate_produksi($pu);
$rg = $data_reg['data_region'];
$where = $data_reg['where'];
$field = field('Estate');
$field_harian = $field['hari'];
$field_bulanan = $field['bulan'];


// TAHUN INI
$tabel_produksi_harian_thi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

$tabel_produksi_bulanan_thi = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

$tabel_produksi_budget_bulanan = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_budget_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' and b.id_detail='PRDT' AND $where");

$tabel_produksi_budget_harian = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_budget_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Budget' and b.id_detail='PRDT' AND $where");


// TAHUN LALU
$tabel_produksi_bulanan_thl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

$tabel_produksi_harian_thl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");


$tbl_hke = mysqli_query($conn, "SELECT count(tgl) as jumlah_hke_bi FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' AND ket='' ");
$tbl_hke2 = mysqli_query($conn, "SELECT COUNT(tgl) AS jumlah_hke_sdhi FROM db_tgl WHERE tahun = '$thn1' AND periode = '$bln1' AND ket = '' AND DAY(strtotime) <= $w0;");

$val_bi = mysqli_fetch_assoc($tbl_hke);
$hke_bi = $val_bi['jumlah_hke_bi'];
$val_sdhi = mysqli_fetch_assoc($tbl_hke2);
$hke_sdhi = $val_sdhi['jumlah_hke_sdhi'];


$data = [];
// NAMA UNIT
foreach ($rg as $key => $val) {
	if (substr($val['nama_region'], 0, 3) == 'REG') {
		$data[$key] = str_replace('REG', 'R', $val);
	} else {
		$data[$key] = $val;
	}
	$region = $val['nama_region'];

	// HI
	$hi = hi($ptg1, $tabel_produksi_harian_thi, $region);
	$data[$key] += ['hi' => $hi];
	// TAHUN INI
	$sdhi = sdhi($w0, $tabel_produksi_harian_thi, $region);
	$sbi = sdbi($bln1, $tabel_produksi_bulanan_thi, $region);
	$sdbi = $sbi + $sdhi;

	$budget_sdhi = sdhi($w0, $tabel_produksi_budget_harian, $region);
	$budget_sbi = sdbi($bln1, $tabel_produksi_budget_bulanan, $region);
	$budget = $budget_sdhi + $budget_sbi;

	if ($sdbi == 0 or $budget == 0) {
		$persen_bgt = 0;
	} else {
		$persen_bgt = ($sdbi / $budget) * 100;
	}
	// ======

	// TAHUN LALU
	$sdhi_thl = sdhi('31', $tabel_produksi_harian_thl, $region);
	$sdhi_bagi_hke = ($sdhi_thl / $hke_bi) * $hke_sdhi;
	$sbi_thl = sdbi($bln1, $tabel_produksi_bulanan_thl, $region);
	$sdbi_thl = $sdhi_bagi_hke + $sbi_thl;

	if ($region == 'BGA') {
		$growth = growth_lap_wa($sdbi, $sdbi_thl);
	} else {
		$growth = growth_lap_wa($sdbi, $sdbi_thl);
	}



	$data[$key] += ['sdhi' => $sdhi, 'sdbi' => $sdbi, 'persen_bgt' => $persen_bgt, 'growth' => $growth];
}

// print_r($data_sorted);
// $message = "Selamat Pagi" . $en;
$nama_unit = str_replace("_", " ", $pu);
$message = "Berikut kami sampaikan laporan produksi " . "*" . $nama_unit . "*" . $en;
// $message = "Berikut kami sampaikan laporan produksi" . $en;
$message .= "*" . tgl_indo($pi) . " | " . $jam . "* di " . "*" . $pu . "*" . $en . $en;
$message .= "Unit: " . str_repeat($tb, 0) . "Hi/" . str_repeat($tb, 0) . "sdHi/" . str_repeat($tb, 0) . "sdBi" . str_repeat($tb, 0) . " (%Bgt)" . str_repeat($tb, 0) . " (%Grw)" . $en;

// Loop untuk menambahkan data ke laporan
foreach ($data as $key => $val) {
	if ($val['sdbi'] > 0) {
		$unit = $val['nama_region'];


		if ($pu == 'BGA' and $unit == 'R10') {
			$bbl = '*';
		} elseif ($pu == 'KALTENG' and $unit == 'KALTENG') {
			$bbl = '*';
		} elseif ($pu == 'KALBAR' and $unit == 'KALBAR') {
			$bbl = '*';
		} elseif ($pu == 'RIAU' and $unit == 'RIAU') {
			$bbl = '*';
			$un = 'Riau';
		} elseif ((substr($pu, 0, 3) == 'REG' and substr($unit, 0, 1) == 'R') or (substr($pu, 0, 1) == 'R' and substr($unit, 3, 1) == 'E' and substr($unit, 4, 1) == 0)) {
			$bbl = '*';
		} elseif (substr($unit, 0, 1) == 'R' and substr($pu, 0, 3) == 'BGA') {
			$bbl = '*';
		} elseif (substr($unit, 0, 2) == 'Ar' and substr($pu, 0, 2) == 'Ar') {
			$bbl = '*';
		} elseif (strlen($unit) == 4 and substr($pu, 0, 4) == 'Area') {
			$bbl = '*';
		} else {
			$bbl = '';
		}
		if ($pu == 'BGA' and ($unit == 'MDO4' || $unit == 'R10')) {
			$ent = $en;
		} elseif ($pu == 'KALTENG' and ($unit == 'MDO3' || $unit == 'R5B')) {
			$ent = $en;
		} elseif ($pu == 'KALBAR' and ($unit == 'MDO3' || $unit == 'R10')) {
			$ent = $en;
		} elseif ($pu == 'RIAU' and ($unit == 'MDO1' || $unit == 'R9')) {
			$ent = $en;
		} elseif ((substr($pu, 0, 3) == 'REG') && (substr($unit, 0, 1) == 'R')) {
			$ent = $en;
		} else {
			$ent = '';
		}
		if ($pu == 'BGA' and $unit == 'KALTENG') {
			$un = 'Kalteng';
		} elseif ($pu == 'BGA' and $unit == 'KALBAR') {
			$un = 'Kalbar';
		} elseif ($pu == 'BGA' and $unit == 'RIAU') {
			$un = 'Riau';
		} else {
			$un = str_replace("_", " ", $unit);
		}
		if ($unit <> $pu and substr($pu, 0, 2) <> 'Ar') {
			$bc = '*';
			$bd = ' :* ';
		} elseif (substr($pu, 0, 2) == 'Ar' and substr($unit, 3, 1) == 'E' and substr($unit, 4, 1) == 0) {
			$bc = '';
			$bd = ' :* ';
		} else {
			$bc = '';
			$bd = ' : ';
		}
		if ($bbl == '*') {
			$bdp = ' : ';
			$bc = '';
		} else {
			$bdp = ' :* ';
			$bc = '*';
		}

		$message .= "*$un:* " . number_format($val['hi'], 0, ',', '.') . '/' . number_format($val['sdhi'], 0, ',', '.') . '/' . number_format($val['sdbi'], 0, ',', '.') . ' (' . number_format($val['persen_bgt'], 0) . '%)(' . number_format($val['growth'], 0) . '%)';
		$message .= $ent;
		$message .= $en;
	}
}

$message .= $en;
$message .= "_Sumber : Daily Productivity Dashboard_";
$message .= $en;
$message .= "https://dashboard.bumitama.co.id/daily_report";
$message .= $en;
$message .= $en;
$message .= "*99. Back*";
// }
