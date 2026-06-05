<?php
date_default_timezone_set('Asia/Jakarta');
include 'lhpp_api.php';
$conn = mysqli_connect('localhost', 'root', '', 'doc_dashboard');
$conn_master = mysqli_connect('localhost', 'root', '', 'master_data');

$time_sekarang = time();

$pu = 'BGA';
$pi = date("d-m-Y", strtotime("-1 days", $time_sekarang));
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

function tgl_indo($date)
{
	$date = date('Y-m-d', strtotime($date));
	if ($date == '0000-00-00')
		return 'Tanggal Kosong';
	$tgl = substr($date, 8, 2);
	$bln = substr($date, 5, 2);
	$thn = substr($date, 0, 4);
	switch ($bln) {
		case 1: {
				$bln = 'Januari';
			}
			break;
		case 2: {
				$bln = 'Februari';
			}
			break;
		case 3: {
				$bln = 'Maret';
			}
			break;
		case 4: {
				$bln = 'April';
			}
			break;
		case 5: {
				$bln = 'Mei';
			}
			break;
		case 6: {
				$bln = "Juni";
			}
			break;
		case 7: {
				$bln = 'Juli';
			}
			break;
		case 8: {
				$bln = 'Agustus';
			}
			break;
		case 9: {
				$bln = 'September';
			}
			break;
		case 10: {
				$bln = 'Oktober';
			}
			break;
		case 11: {
				$bln = 'November';
			}
			break;
		case 12: {
				$bln = 'Desember';
			}
			break;
		default: {
				$bln = 'UnKnown';
			}
			break;
	}
	$hari = date('N', strtotime($date));
	switch ($hari) {
		case 1: {
				$hari = 'Senin';
			}
			break;
		case 2: {
				$hari = 'Selasa';
			}
			break;
		case 3: {
				$hari = 'Rabu';
			}
			break;
		case 4: {
				$hari = 'Kamis';
			}
			break;
		case 5: {
				$hari = "Jum'at";
			}
			break;
		case 6: {
				$hari = 'Sabtu';
			}
			break;
		case 7: {
				$hari = 'Minggu';
			}
			break;
		default: {
				$hari = 'UnKnown';
			}
			break;
	}
	$tanggalIndonesia = $hari . " | " . $tgl . " " . $bln . " " . $thn;
	return $tanggalIndonesia;
}
function growth_lap_wa($a, $b)
{
	if ($a == 0 || $b == 0) {
		$growth =  0;
	} else {
		$growth = (($a - $b) / $b) * 100;
	}
	return $growth;
}
function pembagian($a, $b)
{

	if ($a == 0 || $b == 0) {
		$hasil = 0;
	} else {
		$hasil = $a / $b;
	}
	return $hasil;
}
function bagi_kali_100($a, $b)
{

	if ($a == 0 || $b == 0) {
		$ach = 0;
	} else {
		$ach = ($a / $b) * 100;
	}
	return $ach;
}
function sdhi($w0, $tbl, $region)
{
	$hasil_shi = 0;
	if (is_array($tbl)) {
		$a = count($tbl) - 1;
	} elseif (is_object($tbl) && property_exists($tbl, 'num_rows')) {
		$a = $tbl->num_rows - 1;
	} else {
		$a = 0;
	}
	foreach ($tbl as $b => $pt1) {
		if ($w0 == '01') {
			$tg = (float)$pt1['tgl1'];
		} elseif ($w0 == '02') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'];
		} elseif ($w0 == '03') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'];
		} elseif ($w0 == '04') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'];
		} elseif ($w0 == '05') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'];
		} elseif ($w0 == '06') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'];
		} elseif ($w0 == '07') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'];
		} elseif ($w0 == '08') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'];
		} elseif ($w0 == '09') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'];
		} elseif ($w0 == '10') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'];
		} elseif ($w0 == '11') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'];
		} elseif ($w0 == '12') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'];
		} elseif ($w0 == '13') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'];
		} elseif ($w0 == '14') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'];
		} elseif ($w0 == '15') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'];
		} elseif ($w0 == '16') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'];
		} elseif ($w0 == '17') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'];
		} elseif ($w0 == '18') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'];
		} elseif ($w0 == '19') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'];
		} elseif ($w0 == '20') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'];
		} elseif ($w0 == '21') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'];
		} elseif ($w0 == '22') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'];
		} elseif ($w0 == '23') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'];
		} elseif ($w0 == '24') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'];
		} elseif ($w0 == '25') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'];
		} elseif ($w0 == '26') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'];
		} elseif ($w0 == '27') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'];
		} elseif ($w0 == '28') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'];
		} elseif ($w0 == '29') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'];
		} elseif ($w0 == '30') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'];
		} elseif ($w0 == '31') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'] + (float)$pt1['tgl31'];
		}
		if ($region == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
			$hasil_shi += $tg;
		} elseif ($pt1['id_lokasi'] == $region) {
			$hasil_shi += $tg;
		} elseif ($pt1['class'] == $region) {
			$hasil_shi += $tg;
		} elseif ($pt1['id_region'] == $region) {
			$hasil_shi += $tg;
		} elseif ($pt1['mill'] == $region) {
			$hasil_shi += $tg;
		}
		if ($b == $a) {
			$shi = $hasil_shi;
		}
	}
	return $shi;
}

function sdbi($bln1, $tbl, $region)
{
	$hasil_sbi = 0;
	if (is_array($tbl)) {
		$a = count($tbl) - 1;
	} elseif (is_object($tbl) && property_exists($tbl, 'num_rows')) {
		$a = $tbl->num_rows - 1;
	} else {
		$a = 0;
	}
	foreach ($tbl as $b => $bfr2) {
		if ($bln1 == '1') {
			$bl = '';
		} elseif ($bln1 == '2') {
			$bl = (float)$bfr2['b1'];
		} elseif ($bln1 == '3') {
			$bl = (float)$bfr2['b1'] + (float)$bfr2['b2'];
		} elseif ($bln1 == '4') {
			$bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'];
		} elseif ($bln1 == '5') {
			$bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'];
		} elseif ($bln1 == '6') {
			$bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'];
		} elseif ($bln1 == '7') {
			$bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'];
		} elseif ($bln1 == '8') {
			$bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'];
		} elseif ($bln1 == '9') {
			$bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'];
		} elseif ($bln1 == '10') {
			$bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'];
		} elseif ($bln1 == '11') {
			$bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'] + (float)$bfr2['b10'];
		} elseif ($bln1 == '12') {
			$bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'] + (float)$bfr2['b10'] + (float)$bfr2['b11'];
		}
		if ($region == 'BGA' && ($bfr2['id_lokasi'] == 'KALTENG' || $bfr2['id_lokasi'] == 'KALBAR' || $bfr2['id_lokasi'] == 'RIAU')) {
			$hasil_sbi += $bl;
		} elseif ($bfr2['id_lokasi'] == $region) {
			$hasil_sbi += $bl;
		} elseif ($bfr2['class'] == $region) {
			$hasil_sbi += $bl;
		} elseif ($bfr2['id_region'] == $region) {
			$hasil_sbi += $bl;
		} elseif ($bfr2['mill'] == $region) {
			$hasil_sbi += $bl;
		}
		if ($b == $a) {
			$sbi = $hasil_sbi;
		}
	}
	return $sbi;
}

function get_hi($ptg1, $tbl, $pu)
{
	if (is_array($tbl)) {
		$long = count($tbl) - 1;
	} elseif (is_object($tbl) && property_exists($tbl, 'num_rows')) {
		$long = $tbl->num_rows - 1;
	} else {
		$long = 0;
	}
	$prhi = 0;
	foreach ($tbl as $kk => $l) {
		if ($pu == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
			$prhi = (float)$l[$ptg1];
		} elseif ($l['id_lokasi'] == $pu) {
			$prhi = (float)$l[$ptg1];
		} elseif ($l['class'] == $pu) {
			$prhi = (float)$l[$ptg1];
		} elseif ($l['id_region'] == $pu) {
			$prhi = (float)$l[$ptg1];
		} elseif ($l['mill'] == $pu) {
			$prhi = (float)$l[$ptg1];
		}
		if ($kk === $long) {
			$hi = $prhi;
		}
	}
	return $hi;
}
function get_sum_hi_avg($var, $tbl, $pu)
{
	$prhi = 0;
	$n = 0;
	if (is_array($tbl)) {
		$long = count($tbl) - 1;
	} elseif (is_object($tbl) && property_exists($tbl, 'num_rows')) {
		$long = $tbl->num_rows - 1;
	} else {
		$long = 0;
	}
	foreach ($tbl as $kk => $l) {
		$value = (float)$l[$var];
		if ($value > 0) {
			if ($pu == 'BGA' && $l['mill'] != '') {
				$prhi += $value;
				$n++;
			}
		}
		if ($kk === $long) {
			$hi = pembagian($prhi, $n);
		}
	}
	return $hi;
}
function get_sum_value_mill_var($var, $tbl, $pu)
{
	if (is_array($tbl)) {
		$long = count($tbl) - 1;
	} elseif (is_object($tbl) && property_exists($tbl, 'num_rows')) {
		$long = $tbl->num_rows - 1;
	} else {
		$long = 0;
	}
	$prhi = 0;

	foreach ($tbl as $kk => $pt1) {
		if ($pt1['mill'] == strtoupper($pu)) {
			$prhi += (float)$pt1[$var];
		}
		if ($kk === $long) {
			$hi = $prhi;
		}
	}
	return $hi;
}

$jam = date("H:i");
$category = 2;

$db_user_target = mysqli_query($conn, "SELECT * FROM db_user_notification WHERE send_time='$jam' and category_report=$category and status='Aktif'");

if (mysqli_num_rows($db_user_target) > 0) {
	$number_array = [];
	foreach ($db_user_target as $row) {
		$number_array[] = $row['number'];
	}


	$tb = ""; //"\n"; chr(32);
	$en = "\n";
	$no = 0;
	$data = array();
	$pu == 'BGA';
	$db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Mill' AND status = 'Y' ORDER BY id_region");
	$where = "a.nama_provinsi>''";
	$field_harian = 'b.tahun, b.periode, a.nama_provinsi as id_lokasi, a.cluster_region, a.class, a.nama_region as id_region, a.kelompok, a.status as status_region, b.mill,b.ket, b.id_detail, b.detail,b.tgl1,b.tgl2,b.tgl3,b.tgl4,b.tgl5,b.tgl6,b.tgl7,b.tgl8,b.tgl9,b.tgl10,b.tgl11,b.tgl12,b.tgl13,b.tgl14,b.tgl15,b.tgl16,b.tgl17,b.tgl18,b.tgl19,b.tgl20,b.tgl21,b.tgl22,b.tgl23,b.tgl24,b.tgl25,b.tgl26,b.tgl27,b.tgl28,b.tgl29,b.tgl30,b.tgl31,b.total';

	$field_bulanan = "b.tahun, a.nama_provinsi as id_lokasi, a.cluster_region,a.class,a.nama_region as id_region,a.kelompok,a.status as status_region, b.mill, b.ket, b.id_detail, b.detail, b.b1,b.b2,b.b3,b.b4,b.b5,b.b6,b.b7,b.b8,b.b9,b.b10,b.b11,b.b12";


	$field_mill_bgt = 'b.tahun, a.nama_provinsi as id_lokasi, a.cluster_region, a.class, a.nama_region as id_region,a.kelompok,a.status as status_region, b.mill,b.ket, b.id_detail, b.detail,b.budget';
	$tbl_oer = get_lhpp_actual('CPOK', $thn1, $xb0, $w0);
	$tbl_ker = get_lhpp_actual('KRNL', $thn1, $xb0, $w0);
	$tbl_tbs_olah = get_lhpp_actual('TOLH', $thn1, $xb0, $w0);
	$tbs_int = get_lhpp_actual('TBSI', $thn1, $xb0, $w0);
	$tbs_ext = get_lhpp_actual('TBSE', $thn1, $xb0, $w0);

	$tbl_bgt_oer = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.id_detail='OER1'  AND $where");

	$tbl_bgt_ker = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.id_detail='KER1'  AND $where");

	$tbl_oer_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail ='CPOK' AND $where");

	$tbl_ker_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail ='KRNL' AND $where");
	$tbl_tbs_olah_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail ='TOLH' AND $where");

	$bgt_oer_ker = get_lhpp_budget_produksi($thn1, $xb0, $w0);
	$data = [];
	$total_tbs = 0;
	foreach ($db_unit as $key => $row) {
		$mill = $row['nama_unit'];
		$data[$key] = ['mill' => $mill];
		$oer = get_hi($ptg1, $tbl_oer, $mill);
		$ker = get_hi($ptg1, $tbl_ker, $mill);
		$tbo = get_hi($ptg1, $tbl_tbs_olah, $mill);
		$oer_hi = bagi_kali_100($oer, $tbo);
		$ker_hi = bagi_kali_100($ker, $tbo);
		$pp = $oer_hi + $ker_hi;

		$bgt_oer =	get_sum_value_mill_var('bgt_oer_setahun', $bgt_oer_ker, $mill);
		$bgt_ker =	get_sum_value_mill_var('bgt_ker_setahun', $bgt_oer_ker, $mill);

		// $bgt_oer = get_hi('budget', $tbl_bgt_oer, $mill);
		// $bgt_ker = get_hi('budget', $tbl_bgt_ker, $mill);
		$budget = $bgt_oer + $bgt_ker;
		$pp_to_budget = bagi_kali_100($pp, $budget);

		$int = get_hi($ptg1, $tbs_int, $mill);
		$ext = get_hi($ptg1, $tbs_ext, $mill);
		$total_tbs = $int + $ext;
		if ($total_tbs == 0 && $oer_hi == 0 && $ker_hi == 0 && $pp == 0 && $pp_to_budget == 0) {
			$data[$key] += ['type' => 'tidak_olah'];
		} else {
			$data[$key] += ['type' => 'olah', 'oer_hi' => $oer_hi, 'ker_hi' => $ker_hi, 'pp' => $pp, 'pp_to_budget' => $pp_to_budget];
		}
	}


	// HI
	$oer = get_sum_hi_avg($ptg1, $tbl_oer, 'BGA');
	$ker = get_sum_hi_avg($ptg1, $tbl_ker, 'BGA');
	$tbo = get_sum_hi_avg($ptg1, $tbl_tbs_olah, 'BGA');
	$oer_hi = bagi_kali_100($oer, $tbo);
	$ker_hi = bagi_kali_100($ker, $tbo);
	$pp = $oer_hi + $ker_hi;
	$bgt_oer =	get_sum_value_mill_var('bgt_oer_setahun', $bgt_oer_ker, 'BGA');
	$bgt_ker =	get_sum_value_mill_var('bgt_ker_setahun', $bgt_oer_ker, 'BGA');

	// $bgt_oer = get_sum_hi_avg('budget', $tbl_bgt_oer, 'BGA');
	// $bgt_ker = get_sum_hi_avg('budget', $tbl_bgt_ker, 'BGA');
	$budget = $bgt_oer + $bgt_ker;
	$pp_to_budget = bagi_kali_100($pp, $budget);
	// SDHI
	$oerSDHI = sdhi($w0, $tbl_oer, 'BGA');
	$kerSDHI = sdhi($w0, $tbl_ker, 'BGA');
	$tboSDHI = sdhi($w0, $tbl_tbs_olah, 'BGA');
	$oer_sdhi = bagi_kali_100($oerSDHI, $tboSDHI);
	$ker_sdhi = bagi_kali_100($kerSDHI, $tboSDHI);
	$pp_sdhi = $oer_sdhi + $ker_sdhi;
	$pp_to_budget_sdhi = bagi_kali_100($pp_sdhi, $budget);
	// SDBI

	$oerSDBI = sdbi($bln1, $tbl_oer_bln, 'BGA');
	$kerSDBI = sdbi($bln1, $tbl_ker_bln, 'BGA');
	$tboSDBI = sdbi($bln1, $tbl_tbs_olah_bln, 'BGA');

	$oer_sdBi = $oerSDBI + $oerSDHI;
	$ker_sdBi = $kerSDBI + $kerSDHI;
	$tbo_sdBi = $tboSDBI + $tboSDHI;

	$oer_sdbi = bagi_kali_100($oer_sdBi, $tbo_sdBi);
	$ker_sdbi = bagi_kali_100($ker_sdBi, $tbo_sdBi);

	$pp_sdbi = $oer_sdbi + $ker_sdbi;
	$pp_to_budget_sdbi = bagi_kali_100($pp_sdbi, $budget);

	$message = "*Berikut disampaikan Laporan Produksi Mill, " . tgl_indo($pi) . "*";
	$message .= $en . $en;
	$message .= "*MILL : " . str_repeat($tb, 0) . "OER / " . str_repeat($tb, 0) . "KER / " . str_repeat($tb, 0) . "PP*" . str_repeat($tb, 0) . " (%PP to Budget)" . $en . $en;

	// Loop untuk menambahkan data ke laporan
	foreach ($data as $key => $val) {
		$index = $key + 1;
		if ($val['type'] == 'olah') {
			$message .= '*' . $index . '. ' . $val['mill'] . ' :* ' . number_format($val['oer_hi'], 2, ',', '.') . '/' . number_format($val['ker_hi'], 2, ',', '.') . '/' . number_format($val['pp'], 2, ',', '.') . ' (' . number_format($val['pp_to_budget'], 0, ',', '.') . '%)';
		} else {
			$message .= '*' . $index . '. ' . $val['mill'] . ' : Data Kosong / Tidak Olah*';
		}
		$message .= $en;
	}
	$message .= $en;
	$message .= 'Total BGA' . $en;
	$message .= '*HI      : ' . number_format($oer_hi, 2, ',', '.') . '/' . number_format($ker_hi, 2, ',', '.') . '/' . number_format($pp, 2, ',', '.') . ' (' . number_format($pp_to_budget, 0, ',', '.') . '%)*' . $en;

	$message .= '*SDHI : ' . number_format($oer_sdhi, 2, ',', '.') . '/' . number_format($ker_sdhi, 2, ',', '.') . '/' . number_format($pp_sdhi, 2, ',', '.') . ' (' . number_format($pp_to_budget_sdhi, 0, ',', '.') . '%)*' . $en;

	$message .= '*SDBI : ' . number_format($oer_sdbi, 2, ',', '.') . '/' . number_format($ker_sdbi, 2, ',', '.') . '/' . number_format($pp_sdbi, 2, ',', '.') . ' (' . number_format($pp_to_budget_sdbi, 0, ',', '.') . '%)*' . $en;

	$message .= $en;
	$message .= "_Sumber : Daily Productivity Dashboard_";
	$message .= $en;
	$message .= "https://dashboard.bumitama.co.id/daily_report/";
	// }


	$target = implode(',', $number_array);
	$curl = curl_init();

	curl_setopt_array($curl, array(
		CURLOPT_URL => 'https://api.fonnte.com/send',
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 0,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'POST',
		CURLOPT_POSTFIELDS => array(
			// 'target' => '120363214071058736@g.us',
			'target' => $target,
			'message' => $message,
			// 'preview' => true
		),
		CURLOPT_HTTPHEADER => array(
			'Authorization: CyxggFjTyvUWTxieQ7Jh'
		),
	));

	$response = curl_exec($curl);
	if (curl_errno($curl)) {
		$error_msg = curl_error($curl);
	}
	curl_close($curl);

	if (isset($error_msg)) {
		echo $error_msg;
	}
	echo $response;
} else {
	echo 'Tidak ada number yang dikirim';
}
