<?php
include '../fungsi.php';
date_default_timezone_set('Asia/Jakarta');

$conn = mysqli_connect('localhost', 'root', '', 'doc_dashboard');
$conn_master = mysqli_connect('localhost', 'root', '', 'master_data');

$time_sekarang = time();

$pu = 'BGA';
$pi = date("d-m-Y", strtotime("-1 days", $time_sekarang));

$pl = date("d-m-Y", strtotime("-2 days", $time_sekarang));

$tgl_hi = explode(', ', tgl_indo($pi))[1];
$nama_bulan = explode(' ', tgl_indo($pi))[2];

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
$tsdhi = sdhi($w0);
$sbl = sdbl($bln1);


$tahun_sekarang = date('Y');

function growth_lap_wa($a, $b)
{
	if ($a == 0 || $b == 0) {
		$growth =  0;
	} else {
		$growth = (($a - $b) / $b) * 100;
	}
	return $growth;
}

$jam = date("H:i");
$db_user_target = mysqli_query($conn, "SELECT * FROM db_user_notification WHERE send_time='$jam' and status='Aktif'");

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
	$name_filter = 'BGA';
	$grp_flt = 'id_lokasi';
	$rg = mysqli_query($conn_master, "SELECT a.tahun, a.id,a.nama_provinsi,b.nama_region, c.nama_estate FROM master_provinsi a INNER JOIN master_region b ON b.id_provinsi = a.id INNER JOIN master_estate c ON c.id_region = b.id WHERE a.tahun='$tahun_sekarang' ORDER BY b.id");



	$data_region = [];
	if (substr($pu, 3, 1) == 'E') {
		while ($tp = mysqli_fetch_array($rg)) {
			array_push($data_region, ['provinsi' => $tp['nama_provinsi'], 'region' => $tp['nama_region'], 'estate' => $tp['nama_region']]);
		}
	} else {
		while ($tp = mysqli_fetch_array($rg)) {
			array_push($data_region, ['provinsi' => $tp['nama_provinsi'], 'region' => $tp['nama_region'], 'estate' => $tp['nama_estate']]);
		}
	}
	if ($pu == 'BGA') {
		$new_data = [['provinsi' => '', 'region' => 'BGA', 'estate' => 'BGA']];
		$data_region = array_merge($data_region, $new_data);
		// } elseif ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU') {
		// 	$new_data = [['region' => $pu, 'estate' => $pu]];
		// 	$data_region = array_merge($data_region, $new_data);
	}


	foreach ($data_region as $k => $tp) {
		$provinsi = $tp['provinsi'];
		$region_head = $tp['region'];
		$estate = $tp['estate'];
		$no++;
		$esum = esum($estate);

		//-----------------------------------------------------------------
		$ak1 = mysqli_query($conn, "SELECT 
										SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and $esum and ket='Aktual' and id_detail='PRDT' THEN $ptg1 ELSE 0 END) AS akthi,
										SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and $esum and ket='Aktual' and id_detail='PRDT' THEN $tsdhi ELSE 0 END) AS aktsd FROM db_produksi_aktual_harian ");
		$ak2 = mysqli_query($conn, "SELECT 
										SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and $esum and ket='Budget' and id_detail='PRDT' THEN $tsdhi ELSE 0 END) AS bgtsd						
										FROM db_produksi_budget_harian ");
		$ak3 = mysqli_query($conn, "SELECT 
										SUM(CASE WHEN tahun='$thn1' and $esum and ket='Aktual' and id_detail='PRDT' THEN $sbl ELSE 0 END) AS aktsl						
										FROM db_produksi_aktual_bulanan ");
		$ak4 = mysqli_query($conn, "SELECT 
										SUM(CASE WHEN tahun='$thn1' and $esum and ket='Budget' and id_detail='PRDT' THEN $sbl ELSE 0 END) AS bgtsl						
										FROM db_produksi_budget_bulanan ");
		$ak5 = mysqli_query($conn, "SELECT 
										SUM(CASE WHEN tahun='$thn1' and $esum and ket='Budget' and id_detail='PRDT' THEN b1+b2+b3+b4+b5+b6+b7+b8+b9+b10+b11+b12 ELSE 0 END) AS bgtsthn						
										FROM db_produksi_budget_bulanan ");
		$hkesi = mysqli_num_rows(mysqli_query($conn, "SELECT * from db_tgl WHERE strtotime BETWEEN '$tgl_awal' AND '$tgl_terpilih' AND ket='' "));
		$hkesd = mysqli_num_rows(mysqli_query($conn, "SELECT * from db_tgl WHERE strtotime BETWEEN '2024-01-01' AND '$tgl_terpilih' AND ket='' "));
		$hkest = mysqli_num_rows(mysqli_query($conn, "SELECT * from db_tgl WHERE strtotime BETWEEN '2024-01-01' AND '2024-12-31' AND ket='' "));

		// TAHUN LALU
		$prod_bi_thl = mysqli_query($conn, "SELECT SUM(CASE WHEN tahun='$thn2' and $esum and ket='Aktual' and id_detail='PRDT' THEN $sbl ELSE 0 END) AS jumlah_sdbi_thl FROM db_produksi_aktual_bulanan ");
		$tbl_prod_thl = mysqli_query($conn, "SELECT SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and $esum and ket='Aktual' and id_detail='PRDT' THEN tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23+tgl24+tgl25+tgl26+tgl27+tgl28+tgl29+tgl30+tgl31 ELSE 0 END) AS prod_thl FROM db_produksi_aktual_harian ");

		$tbl_hke = mysqli_query($conn, "SELECT count(tgl) as jumlah_hke_bi FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' AND ket='' ");
		$tbl_hke2 = mysqli_query($conn, "SELECT COUNT(tgl) AS jumlah_hke_sdhi FROM db_tgl WHERE tahun = '$thn1' AND periode = '$bln1' AND ket = '' AND DAY(strtotime) <= $w0;");

		$val_bi = mysqli_fetch_assoc($tbl_hke);
		$hke_bi = $val_bi['jumlah_hke_bi'];
		$val_sdhi = mysqli_fetch_assoc($tbl_hke2);
		$hke_sdhi = $val_sdhi['jumlah_hke_sdhi'];
		foreach ($tbl_prod_thl as $val) {
			$value = $val['prod_thl'];
			$sdhi_thl = ($value / $hke_bi) * $hke_sdhi;
		}
		foreach ($prod_bi_thl as $key2 => $r) {
			$sdbi_thl = $r['jumlah_sdbi_thl'];
		}
		$jumlah_sdbi_thl = $sdhi_thl + $sdbi_thl;
		// END TAHUN LALU

		foreach ($ak1 as $key2 => $r) {
			$akthi = $r['akthi'];
			$aktsd = $r['aktsd'];
		}
		// while ($as2 = mysqli_fetch_array($ak2)) {
		foreach ($ak2 as $key2 => $r) {
			$bgtsd = $r['bgtsd'];
		}
		// while ($as3 = mysqli_fetch_array($ak3)) {
		foreach ($ak3 as $key2 => $r) {
			$aktsl = $r['aktsl'];
		}
		// while ($as4 = mysqli_fetch_array($ak4)) {
		foreach ($ak4 as $key2 => $r) {
			$bgtsl = $r['bgtsl'];
		}
		foreach ($ak5 as $key2 => $r) {
			$bgtsthn = $r['bgtsthn'];
		}

		if (($aktsd + $aktsl) == 0) {
			$aktsb = 0;
		} else {
			$aktsb = ($aktsd + $aktsl);
		}
		if (($bgtsd + $bgtsl) == 0) {
			$bgtsb = 0;
		} else {
			$bgtsb = ($bgtsd + $bgtsl);
		}
		if ($aktsb == 0 or $bgtsb == 0) {
			$penc = 0;
		} else {
			$penc = ($aktsb / $bgtsb) * 100;
		}

		if ($akthi > 1000) {
			$rhi = 0;
		} else {
			$rhi = 0;
		} // 3-2
		if ($aktsd > 1000) {
			$rsd = 6;
		} else {
			$rsd = 0;
		} // 6-5
		if ($aktsb < 1000000) {
			$rsb = 0;
		} else {
			$rsb = 0;
		} // 5-6

		// GROWTH
		$growth = growth_lap_wa($aktsb, $jumlah_sdbi_thl);

		if (substr($pu, 0, 3) == 'REG') {
			array_push($data, array(
				'region_head' => $estate,
				'dvs' => $estate,
				'phi' => round($akthi, 0),
				'psd' => round($aktsd, 0),
				'psb' => round($aktsb, 0),
				'sdbl' => $jumlah_sdbi_thl,
				'aktual' => $aktsb,
				'budget' => $bgtsb,
				'pen' => round($penc, 0),
				'growth' => round($growth, 0),
				'ldvs' => strlen($estate),
				'lphi' => strlen(round($akthi, 0)) + $rhi,
				'lpsd' => strlen(round($aktsd, 0)) + $rsd,
				'lpsb' => strlen(round($aktsb, 0)) + $rsb,
				'lpen' => strlen(round($penc, 0)) + 1
			));
		}

		if ($region_head) {

			if (!isset($data[$region_head])) {
				$data[$region_head] = [
					'phi' => 0,
					'psd' => 0,
					'psb' => 0,
					'sdbl' => 0,
					'aktual' => 0,
					'budget' => 0,
					'pen' => 0,
					'growth' => 0,
					'ldvs' => 0,
					'lphi' => 0,
					'lpsd' => 0,
					'lpsb' => 0,
					'lpen' => 0,
				];
			}
			$data[$region_head]['dvs'] = $region_head;
			$data[$region_head]['phi'] += $akthi;
			$data[$region_head]['psd'] += $aktsd;
			$data[$region_head]['psb'] += $aktsb;
			$data[$region_head]['sdbl'] += $jumlah_sdbi_thl;
			$data[$region_head]['aktual'] += $aktsb;
			$data[$region_head]['budget'] += $bgtsb;
			$data[$region_head]['pen'] += round($penc, 0);
			$data[$region_head]['growth'] += round($growth, 0);
			$data[$region_head]['ldvs'] =  strlen($region_head);
			$data[$region_head]['lphi'] += $lphi;
			$data[$region_head]['lpsd'] += $lpsd;
			$data[$region_head]['lpsb'] += $lpsb;
			$data[$region_head]['lpen'] += $lpen;
		}
		if (!empty($provinsi)) {
			if (!isset($data[$provinsi])) {
				$data[$provinsi] = [
					'phi' => 0,
					'psd' => 0,
					'psb' => 0,
					'sdbl' => 0,
					'aktual' => 0,
					'budget' => 0,
					'pen' => 0,
					'growth' => 0,
					'ldvs' => 0,
					'lphi' => 0,
					'lpsd' => 0,
					'lpsb' => 0,
					'lpen' => 0,
				];
			}
			$data[$provinsi]['dvs'] = $provinsi;
			$data[$provinsi]['phi'] += $akthi;
			$data[$provinsi]['psd'] += $aktsd;
			$data[$provinsi]['psb'] += $aktsb;
			$data[$provinsi]['sdbl'] += $jumlah_sdbi_thl;
			$data[$provinsi]['aktual'] += $aktsb;
			$data[$provinsi]['budget'] += $bgtsb;
			$data[$provinsi]['pen'] += round($penc, 0);
			$data[$provinsi]['growth'] += round($growth, 0);
			$data[$provinsi]['ldvs'] = strlen($provinsi);
			$data[$provinsi]['lphi'] += $lphi;
			$data[$provinsi]['lpsd'] += $lpsd;
			$data[$provinsi]['lpsb'] += $lpsb;
			$data[$provinsi]['lpen'] += $lpen;
		}
	}

	$ldvs = $lphi = $lpsd = $lpsb = $lpen = 0;
	foreach ($data as $key => $val) {
		if ($val['ldvs'] > $ldvs) {
			$ldvs = $val['ldvs'];
		}
		if ($val['lphi'] > $lphi) {
			$lphi = $val['lphi'];
		}
		if ($val['lpsd'] > $lpsd) {
			$lpsd = $val['lpsd'];
		}
		if ($val['lpsb'] > $lpsb) {
			$lpsb = $val['lpsb'];
		}
		if ($val['lpen'] > $lpen) {
			$lpen = $val['lpen'];
		}
	}
	if (substr($pu, 0, 3) != 'REG') {
		foreach ($data as $key => $val) {
			if ($val['dvs'] == 'REG1' || $val['dvs'] == 'REG2' || $val['dvs'] == 'REG9') {
				$data['MDO1']['dvs'] = 'MDO1';
				$data['MDO1']['phi'] += $val['phi'];
				$data['MDO1']['psd'] += $val['psd'];
				$data['MDO1']['psb'] += $val['psb'];
				$data['MDO1']['sdbl'] += $val['sdbl'];
				$data['MDO1']['aktual'] += $val['aktual'];
				$data['MDO1']['budget'] += $val['budget'];
				$data['MDO1']['pen'] += round($val['pen'], 0);
				$data['MDO1']['growth'] += round($val['growth'], 0);
				$data['MDO1']['ldvs'] =  'MDO1';
				$data['MDO1']['lphi'] += $val['lphi'];
				$data['MDO1']['lpsd'] += $val['lpsd'];
				$data['MDO1']['lpsb'] += $val['lpsb'];
				$data['MDO1']['lpen'] += $val['lpen'];
			}

			if ($val['dvs'] == 'REG3' || $val['dvs'] == 'REG4') {
				$data['MDO2']['dvs'] = 'MDO2';
				$data['MDO2']['phi'] += $val['phi'];
				$data['MDO2']['psd'] += $val['psd'];
				$data['MDO2']['psb'] += $val['psb'];
				$data['MDO2']['sdbl'] += $val['sdbl'];
				$data['MDO2']['aktual'] += $val['aktual'];
				$data['MDO2']['budget'] += $val['budget'];
				$data['MDO2']['pen'] += round($val['pen'], 0);
				$data['MDO2']['growth'] += round($val['growth'], 0);
				$data['MDO2']['ldvs'] =  'MDO2';
				$data['MDO2']['lphi'] += $val['lphi'];
				$data['MDO2']['lpsd'] += $val['lpsd'];
				$data['MDO2']['lpsb'] += $val['lpsb'];
				$data['MDO2']['lpen'] += $val['lpen'];
			}

			if ($val['dvs'] == 'REG5A' || $val['dvs'] == 'REG5B' || $val['dvs'] == 'REG7A' || $val['dvs'] == 'REG7B') {
				$data['MDO3']['dvs'] = 'MDO3';
				$data['MDO3']['phi'] += $val['phi'];
				$data['MDO3']['psd'] += $val['psd'];
				$data['MDO3']['psb'] += $val['psb'];
				$data['MDO3']['sdbl'] += $val['sdbl'];
				$data['MDO3']['aktual'] += $val['aktual'];
				$data['MDO3']['budget'] += $val['budget'];
				$data['MDO3']['pen'] += round($val['pen'], 0);
				$data['MDO3']['growth'] += round($val['growth'], 0);
				$data['MDO3']['ldvs'] =  'MDO3';
				$data['MDO3']['lphi'] += $val['lphi'];
				$data['MDO3']['lpsd'] += $val['lpsd'];
				$data['MDO3']['lpsb'] += $val['lpsb'];
				$data['MDO3']['lpen'] += $val['lpen'];
			}

			if ($val['dvs'] == 'REG6' || $val['dvs'] == 'REG8A' || $val['dvs'] == 'REG8B' || $val['dvs'] == 'REG10') {
				$data['MDO4']['dvs'] = 'MDO4';
				$data['MDO4']['phi'] += $val['phi'];
				$data['MDO4']['psd'] += $val['psd'];
				$data['MDO4']['psb'] += $val['psb'];
				$data['MDO4']['sdbl'] += $val['sdbl'];
				$data['MDO4']['aktual'] += $val['aktual'];
				$data['MDO4']['budget'] += $val['budget'];
				$data['MDO4']['pen'] += round($val['pen'], 0);
				$data['MDO4']['growth'] += round($val['growth'], 0);
				$data['MDO4']['ldvs'] =  'MDO4';
				$data['MDO4']['lphi'] += $val['lphi'];
				$data['MDO4']['lpsd'] += $val['lpsd'];
				$data['MDO4']['lpsb'] += $val['lpsb'];
				$data['MDO4']['lpen'] += $val['lpen'];
			}
		}
	}
	if ($pu === 'BGA' || substr($pu, 0, 3) === 'KAL' || substr($pu, 0, 3) === 'RIA') {
		$filtered = array_filter($data, function ($item) {
			return substr($item['dvs'], 0, 3) === 'KAL' ||  substr($item['dvs'], 0, 3) === 'RIA' || substr($item['dvs'], 0, 3) === 'BGA';
		});
		$remaining = array_filter($data, function ($item) {
			return !(substr($item['dvs'], 0, 3) === 'KAL' ||  substr($item['dvs'], 0, 3) === 'RIA' || substr($item['dvs'], 0, 3) === 'BGA');
		});
	} else {
		$filtered = array_filter($data, function ($item) {
			return substr($item['dvs'], 0, 3) === 'REG';
		});
		$remaining = array_filter($data, function ($item) {
			return !(substr($item['dvs'], 0, 3) === 'REG');
		});
	}

	$data_sorted = array_merge($remaining, $filtered);

	// print_r($data_sorted);
	$message = "Selamat Pagi" . $en;
	$message .= "Berikut kami sampaikan laporan produksi" . $en;
	$message .= "*" . tgl_indo($pi) . "*";
	$message .= $en . $en;
	$message .= "Region: " . str_repeat($tb, 0) . "Hi/" . str_repeat($tb, 0) . "sdHi/" . str_repeat($tb, 0) . "sdBi" . str_repeat($tb, 0) . " (%Bgt)" . str_repeat($tb, 0) . " (%Grw)" . $en;

	// Loop untuk menambahkan data ke laporan
	foreach ($data_sorted as $key => $val) {
		$rg = $val['dvs'];

		if (substr($val['dvs'], 0, 3) == 'REG') {
			$num = substr($val['dvs'], 3);
			$rg = 'R' .	$num;
		} else {
			$rg = $val['dvs'];
		}
		if ($pu == 'BGA' and $rg == 'REG10') {
			$bbl = '*';
		} elseif ($pu == 'KALTENG' and $rg == 'KALTENG') {
			$bbl = '*';
		} elseif ($pu == 'KALBAR' and $rg == 'KALBAR') {
			$bbl = '*';
		} elseif ($pu == 'RIAU' and $rg == 'RIAU') {
			$bbl = '*';
			$un = 'Riau';
		} elseif ((substr($pu, 0, 3) == 'REG' and substr($rg, 0, 3) == 'REG') or (substr($pu, 0, 3) == 'REG' and substr($rg, 3, 1) == 'E' and substr($rg, 4, 1) == 0)) {
			$bbl = '*';
		} elseif (substr($rg, 0, 3) == 'REG' and substr($pu, 0, 3) == 'BGA') {
			$bbl = '*';
		} elseif (substr($rg, 0, 2) == 'Ar' and substr($pu, 0, 2) == 'Ar') {
			$bbl = '*';
		} elseif (strlen($rg) == 4 and substr($pu, 0, 4) == 'Area') {
			$bbl = '*';
		} else {
			$bbl = '';
		}
		if ($pu == 'BGA' and ($rg == 'MDO4' || $rg == 'R10')) {
			$ent = $en;
		} elseif ($pu == 'KALTENG' and ($rg == 'MDO3' || $rg == 'R5B')) {
			$ent = $en;
		} elseif ($pu == 'KALBAR' and ($rg == 'MDO3' || $rg == 'R10')) {
			$ent = $en;
		} elseif ($pu == 'RIAU' and ($rg == 'MDO1' || $rg == 'R9')) {
			$ent = $en;
		} elseif ((substr($pu, 0, 3) == 'REG') && (substr($rg, 0, 1) == 'R')) {
			$ent = $en;
		} else {
			$ent = '';
		}
		if ($pu == 'BGA' and $rg == 'KALTENG') {
			$un = 'Kalteng';
		} elseif ($pu == 'BGA' and $rg == 'KALBAR') {
			$un = 'Kalbar';
		} elseif ($pu == 'BGA' and $rg == 'RIAU') {
			$un = 'Riau';
		} else {
			$un = uk($rg);
		}
		if ($rg <> $pu and substr($pu, 0, 2) <> 'Ar') {
			$bc = '*';
			$bd = ' :* ';
		} elseif (substr($pu, 0, 2) == 'Ar' and substr($rg, 3, 1) == 'E' and substr($rg, 4, 1) == 0) {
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
		if ($un == 'BGA') {
			$val['pen'] = $val['pen'];
			$growth = $val['growth'];
		} else {
			$val['pen'] = ($val['aktual'] / $val['budget']) * 100;
			$growth  = growth_lap_wa($val['aktual'], $val['sdbl']);
		}
	
		$message .= "*$un:* " . number_format($val['phi'], 0, ',', '.') . '/' . number_format($val['psd'], 0, ',', '.') . '/' . number_format($val['psb'], 0, ',', '.') . ' (' . number_format($val['pen'], 0) . '%)(' . number_format($growth, 0) . '%)';
		$message .= $ent;
		$message .= $en;
	}

	$message .= $en;
	$message .= "_Sumber : Daily Productivity Dashboard_";
	$message .= $en;
	$message .= "https://dashboard.bumitama.co.id/daily_report";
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
