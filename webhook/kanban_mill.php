<?php
date_default_timezone_set('Asia/Jakarta');
include 'function.php';
include 'db.php';

$time_sekarang = time();
$tgl_hari_ini = date("d-m-Y", $time_sekarang);
// $tanggal_input = '13-06-2025';
$pu = $lokasi_input ?? 'BGA';  // default BGA jika tidak dikirim
$pi = date("d-m-Y", strtotime($tanggal_input)) ?? $tgl_hari_ini;
$w0 = substr($pi, 0, 2);
$xb0 = substr($pi, 3, 2);
$thn1 = substr($pi, 6, 4);

$query = mysqli_query($conn, "SELECT TIME(last_update) AS jam FROM db_produksi_btec ORDER BY last_update DESC LIMIT 1");
$data = mysqli_fetch_assoc($query);

if (strtotime($pi) < strtotime($tgl_hari_ini)) {
	$jam = '23:59:59'; // format waktu yang valid
} else {
	$jam = $data['jam'];
}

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
for ($ms = 1; $ms <= 9; $ms++) {
	if ($ms == 1) {
		$jama = 0;
		$jamb = 7;
	} elseif ($ms == 2) {
		$jama = 7;
		$jamb = 9;
	} elseif ($ms == 3) {
		$jama = 9;
		$jamb = 11;
	} elseif ($ms == 4) {
		$jama = 11;
		$jamb = 13;
	} elseif ($ms == 5) {
		$jama = 13;
		$jamb = 15;
	} elseif ($ms == 6) {
		$jama = 15;
		$jamb = 17;
	} elseif ($ms == 7) {
		$jama = 17;
		$jamb = 19;
	} elseif ($ms == 8) {
		$jama = 19;
		$jamb = 21;
	} elseif ($ms == 9) {
		$jama = 21;
		$jamb = 24;
	}

	array_push($jam_detail, array('jama' => "$jama", 'jamb' => "$jamb", "ril" => "$ril", 'shw' => $jama . '.01<br>' . $jamb . '.00'));
}

if ($pu == 'BGA' || substr($pu, 3, 1) == 'M' && strlen($pu) == 4) {

	$tanggal_format = tgl_indo($pi);

	$tb = ""; //"\n"; chr(32);
	$en = "\n";
	$no = 0;
	$data = array();
	$tahun_sekarang = date('Y');

	$tahun_sekarang = date('Y');
	$data_reg = get_mill($pu);
	$rg = $data_reg['data_region'];
	$where = $data_reg['where'];
	$field = field('Mill');
	$field_harian = $field['hari'];
	$field_bulanan = $field['bulan'];
	$field_btech = $field['field_btech'];
	$field_mill_bgt = $field['field_mill_bgt'];

	$tgl = [];
	foreach ($jam_detail as $r) {
		$tgl[] = ['jama' => $r['jama'], 'jamb' => $r['jamb'], 'ril' => $r['ril']];
	}
	$date = "(hour(dateout) >= '" . $jam_detail[0]['jama'] . "' AND hour(dateout) < '" . $jam_detail[8]['jamb'] . "' AND left(dateout, 10) = '" . $jam_detail[0]['ril'] . "')";

	if ($pu == 'BGA') {
		$get_mill_list = mysqli_query($conn, "SELECT $field_btech FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_btec b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND $date");
	} else {
		$get_mill_list = mysqli_query($conn, "SELECT $field_btech FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_btec b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun ='$tahun_sekarang' AND b.mill='$pu' AND $date ORDER BY b.estate");
	}

	// ==================== UNIT ============================
	$data_unit = [];
	foreach ($rg as $key => $tp) {
		$data_unit[$key] = ['unit' => $tp['nama_region']];
	}
	$list_data = array();
	foreach ($get_mill_list as $r) {
		if ($r['mill'] == $pu) {
			array_push($list_data, array(
				'mill' => $r['mill'],
				'estate' => $r['estate'],
			));
		} elseif ($pu == 'BGA') {
			foreach ($data_unit as $row) {
				if ($row['unit'] == $r['mill']) {
					array_push($list_data, array(
						'mill' => $r['mill'],
						'estate' => $r['estate'],
					));
				}
			}
		}
	}

	$group = [];
	foreach ($list_data as $key => $item) {
		$mill = $item['mill'];
		$estate = substr($item['estate'], 0, 4);
		$divisi = $item['estate'];

		if (!isset($group[$mill])) {
			$group[$mill] = ['mill' => $mill, 'data_estate' => []];
		}

		if (!isset($group[$mill])) {
			$group[$mill] = ['mill' => $mill, 'data_divisi' => []];
		}

		if (!isset($group[$mill]['data_estate'][$estate])) {
			$group[$mill]['data_estate'][$estate] = ['estate' => $estate];
			$unit2 = ['unit' =>  $estate];
			if ($pu != 'BGA') {
				array_push($data_unit, $unit2);
			}
		}
		if (!isset($group[$mill]['data_divisi'][$divisi])) {
			$group[$mill]['data_divisi'][$divisi] = ['divisi' => $divisi];
			$unit3 = ['unit' =>  $divisi];
			if ($pu != 'BGA') {
				array_push($data_unit, $unit3);
			}
		}
	}
	// DATA MILL
	$data = [];
	foreach ($data_unit as $key => $row) {
		$data[$key] = ['unit' => $row['unit']];
		$mill = $row['unit'];
		$ton_intn_sd = 0;
		$rit_intn_sd = 0;
		$prsn1 = 0;
		$prsn2 = 0;
		$xx1 = 0;
		$xx2 = 0;
		foreach ($tgl as $kunci => $r) {

			$hasil = get_btec_estate_mill_v2($r['ril'], $r['jama'], $r['jamb'], $get_mill_list, $mill);

			$hrint = $hasil['ton_intn'] * 1000;
			$rtint = $hasil['rit_intn'];

			$ton_intn_sd += $hasil['ton_intn'] * 1000;  // * 1000;
			$rit_intn_sd += $hasil['rit_intn'];
			$prsn1 += $hasil['p1']; // * 1000;
			$prsn2 += $hasil['p2'];

			$persen1 = bagi_kali_2v_100($prsn1, $ton_intn_sd);
			$persen2 = bagi_kali_2v_100($prsn2, $ton_intn_sd);

			$data[$key]['ton1'] = $prsn1;
			$data[$key]['ton2'] = $prsn2;
			$data[$key]['persen1'] = number_format($persen1);
			$data[$key]['persen2'] = number_format($persen2);
			$data[$key]['ton_intn_sd'] = number_format($ton_intn_sd, 0, ',', '.');
			$data[$key]['rit_intn_sd'] = $rit_intn_sd;
			$data[$key]['detail'][$kunci]['hrint'] = $hrint;
			$data[$key]['detail'][$kunci]['rtint'] = $rtint;
		}
	}

	// print_r($data);
	$nama_unit = str_replace("_", " ", $pu);
	$message = '';
	$en = PHP_EOL;
	$message = "Berikut kami sampaikan laporan TBS Internal di " . "*" . $nama_unit . "*" . $en;
	$message .= "*" . tgl_indo($pi) . " | " . $jam . "*";
	$message .= $en . $en;

	$no = 1;
	$prev_main_unit = '';
	$last_total = '';
	$last_main_unit = '';

	foreach ($data as $key => $row) {
		$is_main = false;
		$unit = $row['unit'];
		if ($key == 0) {
			$master_unit = $unit;
			$master_total = $en . '*Total ' . $master_unit . '* : ' . $row['ton_intn_sd'] . ' Kg (' . $row['rit_intn_sd'] . ' Rit)' . $en;
			continue;
		} else {
			// if ($key == 0) continue;

			if ($pu == 'BGA') {
				if ($unit == 'KALTENG' or $unit == 'KALBAR' or $unit == 'RIAU') {
					$main_unit = $unit;
					$is_main = true;
				}
			} else {
				if (strlen($unit) == 4 and strlen($unit) == 4 and substr($unit, 0, 3) !== 'MDO') {
					$main_unit = substr($unit, 0, 4);
					$is_main = true;
				}
			}

			if ($pu == 'BGA') {
				if ($is_main) {
					$message .= '*' . ($no++) . '. ' . $unit . '*: ' . $row['ton_intn_sd'] . ' Kg (' . $row['rit_intn_sd'] . ' Rit)' . $en;
					$last_main_unit = $main_unit;
				} else {
					$message .= '  *● ' . $unit . '* : ' . $row['ton_intn_sd'] . ' Kg (' . $row['rit_intn_sd'] . ' Rit)' . $en;
				}
			} else {


				if ($is_main) {
					if ($last_total) {
						$message .= $last_total . $en;
						$last_total = '';
					}

					$message .= '*' . ($no++) . '. ' . $unit . '*' . $en;

					$last_total = '*Total ' . $unit . '* : ' . $row['ton_intn_sd'] . ' Kg (' . $row['rit_intn_sd'] . ' Rit)' . $en;
					$last_main_unit = $main_unit;
				} else {
					if ($last_main_unit && $main_unit != $last_main_unit) {
						$message .= $last_total . $en;
						$last_total = '';
					}

					$message .= '  *● ' . $unit . '* : ' . $row['ton_intn_sd'] . ' Kg (' . $row['rit_intn_sd'] . ' Rit)' . $en;
					$last_main_unit = $main_unit;
				}
			}
		}
	}

	if ($pu !== 'BGA' && $last_total) {
		$message .= $last_total . $en;
	}
	if ($master_unit) {
		$message .= $master_total;
	}
	$message .= $en;
	$message .= "_Sumber : Daily Productivity Dashboard_";
	$message .= $en;
	$message .= "https://dashboard.bumitama.co.id/daily_report";
	$message .= $en;
	$message .= $en;
	$message .= "*99. Back* \n\n atau ketik *Menu* untuk kembali ke menu utama.";
} else {
	$message = "⚠️ Data tidak tersedia";
}
// echo $message;
