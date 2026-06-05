<?php
date_default_timezone_set('Asia/Jakarta');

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

function sdhi($w0, $tbl, $region)
{
	$hasil_shi = 0;
	$a = $tbl->num_rows - 1;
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
		} elseif (substr($pt1['estate'], 0, 4) == $region) {
			$hasil_shi += $tg;
		} elseif ($pt1['estate'] == $region) {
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
	$a = $tbl->num_rows - 1;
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
		} elseif (substr($bfr2['estate'], 0, 4) == $region) {
			$hasil_sbi += $bl;
		} elseif ($bfr2['estate'] == $region) {
			$hasil_sbi += $bl;
		}
		if ($b == $a) {
			$sbi = $hasil_sbi;
		}
	}
	return $sbi;
}

$jam = date("H:i");
$category = 1;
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
	$db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate' AND status = 'Y' ORDER BY id_region");
	$where = "a.nama_provinsi>''";
	$field_harian = "b.tahun, b.periode, a.nama_provinsi as id_lokasi,a.cluster_region,a.class,a.nama_region as id_region,a.kelompok,a.status as status_region, b.estate, b.ket, b.id_detail, b.detail, b.status,b.tgl1,b.tgl2,b.tgl3,b.tgl4,b.tgl5,b.tgl6,b.tgl7,b.tgl8,b.tgl9,b.tgl10,b.tgl11,b.tgl12,b.tgl13,b.tgl14,b.tgl15,b.tgl16,b.tgl17,b.tgl18,b.tgl19,b.tgl20,b.tgl21,b.tgl22,b.tgl23,b.tgl24,b.tgl25,b.tgl26,b.tgl27,b.tgl28,b.tgl29,b.tgl30,b.tgl31,b.total";

	$field_bulanan = "b.tahun, a.nama_provinsi as id_lokasi,a.cluster_region,a.class,a.nama_region as id_region,a.kelompok,a.status as status_region, b.estate, b.ket, b.id_detail, b.detail, b.status,b.b1,b.b2,b.b3,b.b4,b.b5,b.b6,b.b7,b.b8,b.b9,b.b10,b.b11,b.b12";

	$data_reg = [];
	$data_class = [];
	$data_prov = [];
	$lastClass = [];
	$lastRegion = null;
	$lastProvinsi = [];
	while ($row = $db_unit->fetch_assoc()) {
		$provinsi = $row['nama_provinsi'];
		$class = $row['class'];
		$region = $row['nama_region'];

		if ($region !== $lastRegion) {
			$data_reg[] = ['nama_region' => $region];
			$lastRegion = $region;
		}
		if (!in_array($class, $lastClass)) {
			$data_class[] = ['nama_region' => $class];
			$lastClass[] = $class;
		}
		if (!in_array($provinsi, $lastProvinsi)) {
			$data_prov[] = ['nama_region' => $provinsi];
			$lastProvinsi[] = $provinsi;
		}
	}
	$data_unit = array_merge($data_reg, $data_class, $data_prov);
	array_push($data_unit, ['nama_region' => 'BGA']);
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
	foreach ($data_unit as $key => $val) {
		if (substr($val['nama_region'], 0, 3) == 'REG') {
			$data[$key] = str_replace('REG', 'R', $val);
		} else {
			$data[$key] = $val;
		}
		$region = $val['nama_region'];

		// HI
		$prhi = 0;
		$long = $tabel_produksi_harian_thi->num_rows - 1;
		foreach ($tabel_produksi_harian_thi as $kk => $l) {
			if ($region == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
				$prhi += (float)$l[$ptg1];
			} elseif ($l['id_lokasi'] == $region) {
				$prhi += (float)$l[$ptg1];
			} elseif ($l['class'] == $region) {
				$prhi += (float)$l[$ptg1];
			} elseif ($l['id_region'] == $region) {
				$prhi += (float)$l[$ptg1];
			} elseif (substr($l['estate'], 0, 4) == $region) {
				$prhi += (float)$l[$ptg1];
			} elseif ($l['estate'] == $region) {
				$prhi += (float)$l[$ptg1];
			}
			if ($kk === $long) {
				$data[$key] += ['hi' => $prhi];
			}
		}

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
	$message = "Selamat Pagi" . $en;
	$message .= "Berikut kami sampaikan laporan produksi" . $en;
	$message .= "*" . tgl_indo($pi) . "*";
	$message .= $en . $en;
	$message .= "Region: " . str_repeat($tb, 0) . "Hi/" . str_repeat($tb, 0) . "sdHi/" . str_repeat($tb, 0) . "sdBi" . str_repeat($tb, 0) . " (%Bgt)" . str_repeat($tb, 0) . " (%Grw)" . $en;

	// Loop untuk menambahkan data ke laporan
	foreach ($data as $key => $val) {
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
