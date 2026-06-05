<style>
	/* .custom-box {
		border: 1px solid black;
		padding: 10px;
		text-align: center;
	} */

	/* PROGRESS CIRCLE */
	.circular-progress1 {
		position: relative;
		width: 50%;
		padding-bottom: 50%;
		border-radius: 50%;
		background: conic-gradient(#4507f0 3.6deg, #ededed 0deg);
		display: flex;
		align-items: center;
		justify-content: center;
	}

	.circular-progress1::before {
		content: "";
		position: absolute;
		top: 5%;
		left: 5%;
		height: 90%;
		width: 90%;
		border-radius: 50%;
		background-color: #fff;
	}


	.progress-value1 {
		position: absolute;
		top: 50%;
		left: 50%;
		transform: translate(-50%, -50%);
		font-size: 20px;
		font-weight: 600;
		color: #4507f0;
	}

	.circular-progress2 {
		position: relative;
		width: 50%;
		padding-bottom: 50%;
		border-radius: 50%;
		background: conic-gradient(#4507f0 3.6deg, #ededed 0deg);
		display: flex;
		align-items: center;
		justify-content: center;
	}

	.circular-progress2::before {
		content: "";
		position: absolute;
		top: 5%;
		left: 5%;
		height: 90%;
		width: 90%;
		border-radius: 50%;
		background-color: #fff;
	}

	.progress-value2 {
		position: absolute;
		top: 50%;
		left: 50%;
		transform: translate(-50%, -50%);
		font-size: 20px;
		font-weight: 600;
		color: #4507f0;
	}

	.circular-progress3 {
		position: relative;
		width: 50%;
		padding-bottom: 50%;
		border-radius: 50%;
		background: conic-gradient(#4507f0 3.6deg, #ededed 0deg);
		display: flex;
		align-items: center;
		justify-content: center;
	}

	.circular-progress3::before {
		content: "";
		position: absolute;
		top: 5%;
		left: 5%;
		height: 90%;
		width: 90%;
		border-radius: 50%;
		background-color: #fff;
	}

	.progress-value3 {
		position: absolute;
		top: 50%;
		left: 50%;
		transform: translate(-50%, -50%);
		font-size: 20px;
		font-weight: 600;
		color: #4507f0;
	}

	.circular-progress4 {
		position: relative;
		width: 50%;
		padding-bottom: 50%;
		border-radius: 50%;
		background: conic-gradient(#4507f0 3.6deg, #ededed 0deg);
		display: flex;
		align-items: center;
		justify-content: center;
	}

	.circular-progress4::before {
		content: "";
		position: absolute;
		top: 5%;
		left: 5%;
		height: 90%;
		width: 90%;
		border-radius: 50%;
		background-color: #fff;
	}

	.progress-value4 {
		position: absolute;
		top: 50%;
		left: 50%;
		transform: translate(-50%, -50%);
		font-size: 20px;
		font-weight: 600;
		color: #4507f0;
	}
</style>
<?php
include '../../conn.php';
include '../../fungsi_new.php';
$pu = $_GET["pu"];
$pi = $_GET["pi"];
$pl = date("d-m-Y", strtotime('-1 day', strtotime($pi)));
$pst_prd = $_GET["prd_link"];


$w0 = substr($pi, 0, 2);
$w1 = substr($pl, 0, 2);
$xb0 = substr($pi, 3, 2);
$xb1 = substr($pl, 3, 2);
$thn1 = substr($pi, 6, 4);
$thkt = substr($pl, 6, 4);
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
if (substr($xb1, 0, 1) == 0) {
	$blkt = substr($xb1, 1);
} else {
	$blkt = $xb1;
}
$bln = date('m', strtotime('-1 month', strtotime($pi)));
if (substr($bln, 0, 1) == 0) {
	$bln2 = substr($bln, 1);
} else {
	$bln2 = $bln;
}
$thn2 = date('Y', strtotime('-1 year', strtotime($pi)));

$tsdhi = sdhi($w0);
$bl = 'b' . $bln2;
$bi = 'b' . $bln1;
$sbl = sdbl($bln1);
$sebulan = sbln($bln1);
$eshow = esum($pu);
$mshow = msum($pu);

// OER

$tahun_sekarang = date('Y');
if ($pu == 'BGA') {
	$where = "a.nama_provinsi>''";
} elseif ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU') {
	$where = "a.nama_provinsi='$pu'";
} elseif (substr($pu, 0, 3) == 'MDO') {
	$where = "a.class='$pu'";
} elseif (substr($pu, 0, 3) == 'REG') {
	$where = "a.nama_region='$pu'";
} elseif (substr($pu, 0, 3) <> 'BGA' or substr($pu, 0, 3) <> 'REG' or substr($pu, 0, 3) <> 'Are' or substr($pu, 0, 3) <> 'KAL' or substr($pu, 0, 3) <> 'RIA') {
	$where = "LEFT(nama_unit,4)='$pu'";
}

$field = field('Mill');
$field_harian = $field['hari'];
$field_bulanan = $field['bulan'];
$field_mill_bgt = $field['field_mill_bgt'];
$field_tbl_external = $field['hari_tbl_external'];


$tbl_budget_oer = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.id_detail='OER1'  AND $where");

$tbl_oer = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='CPOK' AND $where");

$tbl_tbo = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='TOLH' AND $where");

$tbl_budget_ker = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.id_detail='KER1'  AND $where");

$tbl_ker = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='KRNL' AND $where");

$budget_oer = get_sum_bgt_mill_avarage($tbl_budget_oer, $pu);
$cpo = get_sum_hi_mill($ptg1, $tbl_oer, $pu);
$tbo = get_sum_hi_mill($ptg1, $tbl_tbo, $pu);

if ($cpo == 0 or $tbo == 0) {
	$aktual_oer = 0;
} else {
	$aktual_oer = ($cpo / $tbo) * 100;
}

if ($aktual_oer == 0 or $budget_oer == 0) {
	$persentase = 0;
} else {
	$persentase = ($aktual_oer / $budget_oer) * 100;
}

// KER
$budget_ker = get_sum_bgt_mill_avarage($tbl_budget_ker, $pu);
$ker = get_sum_hi_mill($ptg1, $tbl_ker, $pu);


if ($ker == 0 or $tbo == 0) {
	$aktual_ker = 0;
} else {
	$aktual_ker = ($ker / $tbo) * 100;
}
if ($aktual_ker == 0 or $budget_ker == 0) {
	$persentase2 = 0;
} else {
	$persentase2 = ($aktual_ker / $budget_ker) * 100;
}

// MILL CAPACITY
$rg2 = mysqli_query($conn_master, "SELECT nama_unit, nama_provinsi,nama_region,class FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok = 'Mill' AND status = 'Y'");

$tbl_tbs_terima = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='TBSM' AND $where");

$tbl_tbs_olah = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='TOLH' AND $where");

$tbl_throughput = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='TPHI' AND $where");

$tbl_utilitas = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='UTLI' AND $where");

$tbl_restan_olah = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='RSOL' AND $where");

$br = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='CPOK' AND $where");

$tbl_ffa = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='CPIF' AND $where");

$tbl_oil_loses = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='CITT' AND $where");

$tbl_pk_loses = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='KITT' AND $where");

$tbl_cpo_outspace = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='SOTT' AND $where");

$tbl_cpo_inspace = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='SINT' AND $where");

$ary3 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='KSTT' AND $where");


$bc = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='CPOK' AND $where");
// DATA TABLE
$list = [['type' => 1, 'list' => '▶ Ekstraction'], ['type' => 2, 'list' => '▶ Palm Product'], ['type' => 3, 'list' => '▶ Mill Capacity'], ['type' => 4, 'list' => '▶ Mill Quality'], ['type' => 5, 'list' => '▶ Stock']];
$data_list = [];
foreach ($list as $key => $val) {
	$data_list[$key] = ['list' => $val['list']];
	if ($val['type'] == 1) {
		$cpo = get_sum_hi_mill($ptg1, $tbl_oer, $pu);
		$cpo2 = get_sum_hi_mill($ptg2, $tbl_oer, $pu);
		$tbo = get_sum_hi_mill($ptg1, $tbl_tbo, $pu);
		$tbo2 = get_sum_hi_mill($ptg2, $tbl_tbo, $pu);

		if ($cpo == 0 or $tbo == 0) {
			$aktual_oer_hi = 0;
		} else {
			$aktual_oer_hi = ($cpo / $tbo) * 100;
		}
		if ($cpo2 == 0 or $tbo2 == 0) {
			$aktual_oer_hl = 0;
		} else {
			$aktual_oer_hl = ($cpo2 / $tbo2) * 100;
		}
		$oer_var = $aktual_oer_hi - $aktual_oer_hl;
		if ($oer_var > 0) {
			$color_oer = 'text-primary';
		} elseif ($oer_var < 0) {
			$color_oer = 'text-danger';
		} else {
			$color_oer = 'text-white';
		}

		$ker = get_sum_hi_mill($ptg1, $tbl_ker, $pu);
		$ker2 = get_sum_hi_mill($ptg2, $tbl_ker, $pu);
		if ($ker == 0 or $tbo == 0) {
			$aktual_ker_hi = 0;
		} else {
			$aktual_ker_hi = ($ker / $tbo) * 100;
		}

		if ($ker2 == 0 or $tbo2 == 0) {
			$aktual_ker_hl = 0;
		} else {
			$aktual_ker_hl = ($ker2 / $tbo2) * 100;
		}

		$ker_var = $aktual_ker_hi - $aktual_ker_hl;
		if ($ker_var > 0) {
			$color_ker = 'text-primary';
		} elseif ($ker_var < 0) {
			$color_ker = 'text-danger';
		} else {
			$color_ker = 'text-white';
		}
		$url_pengolahan = 'pengolahan_pks_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
		$data_list[$key] += ['detail_list' => [
			[
				'nama' => 'OER',
				'sat' => '%',
				'url' => $url_pengolahan . 'tbl_mill_oer',
				'hi' => number_format($aktual_oer_hi, 2, ',', '.'),
				'hl' => number_format($aktual_oer_hl, 2, ',', '.'),
				'var' => number_format($oer_var, 2, ',', '.'),
				'color' => $color_oer
			],
			[
				'nama' => 'KER',
				'sat' => '%',
				'url' => $url_pengolahan . 'tbl_mill_ker',
				'hi' => number_format($aktual_ker_hi, 2, ',', '.'),
				'hl' => number_format($aktual_ker_hl, 2, ',', '.'),
				'var' => number_format($ker_var, 2, ',', '.'),
				'color' => $color_ker
			]
		]];
	} elseif ($val['type'] == 2) {

		$cpo_hi = get_sum_hi_mill($ptg1, $tbl_oer, $pu);
		$cpo_hl = get_sum_hi_mill($ptg2, $tbl_oer, $pu);
		$cpo_var = $cpo_hi - $cpo_hl;
		$kernel_hi = get_sum_hi_mill($ptg1, $tbl_ker, $pu);
		$kernel_hl = get_sum_hi_mill($ptg2, $tbl_ker, $pu);
		$kernel_var = $kernel_hi - $kernel_hl;
		if ($cpo_var > 0) {
			$color_cpo = 'text-primary';
		} elseif ($cpo_var < 0) {
			$color_cpo = 'text-danger';
		} else {
			$color_cpo = 'text-white';
		}
		if ($kernel_var > 0) {
			$color_kernel = 'text-primary';
		} elseif ($kernel_var < 0) {
			$color_kernel = 'text-danger';
		} else {
			$color_kernel = 'text-white';
		}
		$url_pengolahan = 'pengolahan_pks_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
		$data_list[$key] += ['detail_list' => [
			[
				'nama' => 'CPO',
				'sat' => 'Ton',
				'url' => $url_pengolahan . 'tbl_mill_palmproduct',
				'hi' => number_format($cpo_hi, 0, ',', '.'),
				'hl' => number_format($cpo_hl, 0, ',', '.'),
				'var' => number_format($cpo_var, 0, ',', '.'),
				'color' => $color_cpo
			],
			[
				'nama' => 'Kernel',
				'sat' => 'Ton',
				'url' => $url_pengolahan . 'tbl_mill_palmproduct',
				'hi' => number_format($kernel_hi, 0, ',', '.'),
				'hl' => number_format($kernel_hl, 0, ',', '.'),
				'var' => number_format($kernel_var, 0, ',', '.'),
				'color' => $color_kernel
			]
		]];
	} elseif ($val['type'] == 3) {
		$stot = stot2($rg2, $pu);
		$througput_hi = 0;
		$througput_hl = 0;
		foreach ($stot as $atot) {
			$mill = $atot['nama_region'];
			$th = get_esum_hi_mill($ptg1, $tbl_throughput, $mill);
			$th2 = get_esum_hi_mill($ptg2, $tbl_throughput, $mill);
			$througput_hi += $th;
			$througput_hl += $th2;
		}
		$througput_var = $througput_hi - $througput_hl;
		$tbs_terima_hi = get_sum_hi_mill($ptg1, $tbl_tbs_terima, $pu);
		$tbs_terima_hl = get_sum_hi_mill($ptg2, $tbl_tbs_terima, $pu);
		$tbs_terima_var = $tbs_terima_hi - $tbs_terima_hl;
		$tbs_olah_hi = get_sum_hi_mill($ptg1, $tbl_tbs_olah, $pu);
		$tbs_olah_hl = get_sum_hi_mill($ptg2, $tbl_tbs_olah, $pu);
		$tbs_olah_var = $tbs_olah_hi - $tbs_olah_hl;
		$utilitas_hi = get_esum_hi_mill_avg($ptg1, $tbl_utilitas, $pu);
		$utilitas_hl = get_esum_hi_mill_avg($ptg2, $tbl_utilitas, $pu);
		$utilitas_var = $utilitas_hi - $utilitas_hl;
		$restan_olah_hi = get_sum_hi_mill($ptg1, $tbl_restan_olah, $pu);
		$restan_olah_hl = get_sum_hi_mill($ptg2, $tbl_restan_olah, $pu);
		$restan_olah_var = $restan_olah_hi - $restan_olah_hl;
		if ($througput_var > 0) {
			$color_througput = 'text-primary';
		} elseif ($througput_var < 0) {
			$color_througput = 'text-danger';
		} else {
			$color_througput = 'text-white';
		}
		if ($tbs_terima_var > 0) {
			$color_tbs_terima = 'text-primary';
		} elseif ($tbs_terima_var < 0) {
			$color_tbs_terima = 'text-danger';
		} else {
			$color_tbs_terima = 'text-white';
		}
		if ($tbs_olah_var > 0) {
			$color_tbs_olah = 'text-primary';
		} elseif ($tbs_olah_var < 0) {
			$color_tbs_olah = 'text-danger';
		} else {
			$color_tbs_olah = 'text-white';
		}
		if ($utilitas_var > 0) {
			$color_utilitas = 'text-primary';
		} elseif ($utilitas_var < 0) {
			$color_utilitas = 'text-danger';
		} else {
			$color_utilitas = 'text-white';
		}
		if ($restan_olah_var > 0) {
			$color_restan_olah = 'text-primary';
		} elseif ($restan_olah_var < 0) {
			$color_restan_olah = 'text-danger';
		} else {
			$color_restan_olah = 'text-white';
		}

		$url_pengolahan = 'pengolahan_pks_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
		$data_list[$key] += ['detail_list' => [
			[
				'nama' => 'TBS Terima',
				'sat' => 'Ton',
				'url' => $url_pengolahan . 'mill_process1',
				'hi' => number_format($tbs_terima_hi, 0, ',', '.'),
				'hl' => number_format($tbs_terima_hl, 0, ',', '.'),
				'var' => number_format($tbs_terima_var, 0, ',', '.'),
				'color' => $color_tbs_terima
			],
			[
				'nama' => 'TBS Olah',
				'sat' => 'Ton',
				'url' => $url_pengolahan . 'mill_process1',
				'hi' => number_format($tbs_olah_hi, 0, ',', '.'),
				'hl' => number_format($tbs_olah_hl, 0, ',', '.'),
				'var' => number_format($tbs_olah_var, 0, ',', '.'),
				'color' => $color_tbs_olah
			],
			[
				'nama' => 'Throughput',
				'sat' => 'Tph',
				'url' => $url_pengolahan . 'tbl_mill_process',
				'hi' => number_format($througput_hi, 0, ',', '.'),
				'hl' => number_format($througput_hl, 0, ',', '.'),
				'var' => number_format($througput_var, 0, ',', '.'),
				'color' => $color_througput
			],
			[
				'nama' => 'Utilitas',
				'sat' => '%',
				'url' => $url_pengolahan . 'tbl_mill_process',
				'hi' => number_format($utilitas_hi, 2, ',', '.'),
				'hl' => number_format($utilitas_hl, 2, ',', '.'),
				'var' => number_format($utilitas_var, 2, ',', '.'),
				'color' => $color_utilitas
			],
			[
				'nama' => 'Restan Olah',
				'sat' => 'Ton',
				'url' => $url_pengolahan . 'mill_process1',
				'hi' => number_format($restan_olah_hi, 0, ',', '.'),
				'hl' => number_format($restan_olah_hl, 0, ',', '.'),
				'var' => number_format($restan_olah_var, 0, ',', '.'),
				'color' => $color_restan_olah
			],
		]];
	} elseif ($val['type'] == 4) {
		foreach ($stot as $long => $atot) {
			$mill = $atot['nama_region'];
			$cposd = get_sum_tsdhi_mill($w0, $br, $mill);
			$cposd2 = get_sum_tsdhi_mill($w1, $br, $mill);
			$cposl = get_sum_sbi_mill($bln1, $bc, $mill);

			$a = get_sum_hi_mill($ptg1, $tbl_ffa, $mill);
			$a2 = get_sum_hi_mill($ptg2, $tbl_ffa, $mill);
			$x1 += ($cposd + $cposl) * $a;
			$xx1 += ($cposd2 + $cposl) * $a2;

			// $b = get_sum_hi_mill($ptg1, $tbl_oil_loses, $mill);
			// $b2 = get_sum_hi_mill($ptg2, $tbl_oil_loses, $mill);
			// $x2 += ($cposd + $cposl) * $b;
			// $xx2 += ($cposd2 + $cposl) * $b2;

			$c = get_sum_hi_mill($ptg1, $tbl_pk_loses, $mill);
			$c2 = get_sum_hi_mill($ptg2, $tbl_pk_loses, $mill);
			$x3 += ($cposd + $cposl) * $c;
			$xx3 += ($cposd2 + $cposl) * $c2;
		}
		$cposd = get_sum_tsdhi_mill($w0, $br, $pu);
		$cposd2 = get_sum_tsdhi_mill($w1, $br, $pu);
		$cposl = get_sum_sbi_mill($bln1, $bc, $pu);
		$cpsumb = $cposd + $cposl;
		$cpsumb2 = $cposd2 + $cposl;
		$ffa_hi = $x1 / $cpsumb;
		$ffa_hl = $xx1 / $cpsumb2;
		$ffa_var = $ffa_hi - $ffa_hl;
		// $oil_loses_hi = $x2 / $cpsumb;
		// $oil_loses_hl = $xx2 / $cpsumb2;
		$oil_loses_hi = get_esum_hi_mill_avg($ptg1, $tbl_oil_loses, $pu);
		$oil_loses_hl = get_esum_hi_mill_avg($ptg2, $tbl_oil_loses, $pu);

		$oil_loses_var = $oil_loses_hi - $oil_loses_hl;
		$pk_loses_hi = $x3 / $cpsumb;
		$pk_loses_hl = $xx3 / $cpsumb2;
		$pk_loses_var = $pk_loses_hi - $pk_loses_hl;

		if ($ffa_var > 0) {
			$color_ffa = 'text-primary';
		} elseif ($ffa_var < 0) {
			$color_ffa = 'text-danger';
		} else {
			$color_ffa = 'text-white';
		}
		if ($oil_loses_var > 0) {
			$color_oil_loses = 'text-primary';
		} elseif ($oil_loses_var < 0) {
			$color_oil_loses = 'text-danger';
		} else {
			$color_oil_loses = 'text-white';
		}
		if ($pk_loses_var > 0) {
			$color_pk_loses = 'text-primary';
		} elseif ($pk_loses_var < 0) {
			$color_pk_loses = 'text-danger';
		} else {
			$color_pk_loses = 'text-white';
		}
		$url_pengolahan = 'pengolahan_pks_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
		$data_list[$key] += ['detail_list' => [
			[
				'nama' => 'FFA',
				'sat' => '%',
				'url' => $url_pengolahan . 'tbl_mill_ffa',
				'hi' => number_format($ffa_hi, 2, ',', '.'),
				'hl' => number_format($ffa_hl, 2, ',', '.'),
				'var' => number_format($ffa_var, 2, ',', '.'),
				'color' => $color_ffa
			],
			[
				'nama' => 'Oil Losses',
				'sat' => '%',
				'url' => $url_pengolahan . 'tbl_mill_cpolosess',
				'hi' => number_format($oil_loses_hi, 2, ',', '.'),
				'hl' => number_format($oil_loses_hl, 2, ',', '.'),
				'var' => number_format($oil_loses_var, 2, ',', '.'),
				'color' => $color_oil_loses
			],
			[
				'nama' => 'Kernel Losses',
				'sat' => '%',
				'url' => $url_pengolahan . 'tbl_mill_kerlosess',
				'hi' => number_format($pk_loses_hi, 2, ',', '.'),
				'hl' => number_format($pk_loses_hl, 2, ',', '.'),
				'var' => number_format($pk_loses_var, 2, ',', '.'),
				'color' => $color_pk_loses
			],
		]];
	} elseif ($val['type'] == 5) {
		$outspace_hi = get_sum_hi_mill($ptg1, $tbl_cpo_outspace, $pu);
		$outspace_hl = get_sum_hi_mill($ptg2, $tbl_cpo_outspace, $pu);
		$inspace_hi = get_sum_hi_mill($ptg1, $tbl_cpo_inspace, $pu);
		$inspace_hl = get_sum_hi_mill($ptg2, $tbl_cpo_inspace, $pu);
		$outspace_var = $outspace_hi - $outspace_hl;
		$stock_cpo_hi = $inspace_hi + $outspace_hi;
		$stock_cpo_hl = $inspace_hl + $outspace_hl;
		$stock_cpo_var = $stock_cpo_hi - $stock_cpo_hl;
		$kernel_hi = get_sum_hi_mill($ptg1, $ary3, $pu);
		$kernel_hl = get_sum_hi_mill($ptg2, $ary3, $pu);
		$kernel_var = $kernel_hi - $kernel_hl;

		if ($outspace_var > 0) {
			$color_outspace = 'text-primary';
		} elseif ($outspace_var < 0) {
			$color_outspace = 'text-danger';
		} else {
			$color_outspace = 'text-white';
		}
		if ($stock_cpo_var > 0) {
			$color_stock_cpo = 'text-primary';
		} elseif ($stock_cpo_var < 0) {
			$color_stock_cpo = 'text-danger';
		} else {
			$color_stock_cpo = 'text-white';
		}
		if ($kernel_var > 0) {
			$color_kernel = 'text-primary';
		} elseif ($kernel_var < 0) {
			$color_kernel = 'text-danger';
		} else {
			$color_kernel = 'text-white';
		}
		$url_pengolahan = 'pengolahan_pks_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
		$data_list[$key] += ['detail_list' => [
			[
				'nama' => 'CPO',
				'sat' => 'Ton',
				'url' => $url_pengolahan . 'tbl_mill_stock',
				'hi' => number_format($stock_cpo_hi, 0, ',', '.'),
				'hl' => number_format($stock_cpo_hl, 0, ',', '.'),
				'var' => number_format($stock_cpo_var, 0, ',', '.'),
				'color' => $color_stock_cpo
			],
			[
				'nama' => 'CPO Outspace',
				'sat' => 'Ton',
				'url' => $url_pengolahan . 'tbl_mill_stock',
				'hi' => number_format($outspace_hi, 0, ',', '.'),
				'hl' => number_format($outspace_hl, 0, ',', '.'),
				'var' => number_format($outspace_var, 0, ',', '.'),
				'color' => $color_outspace
			],
			[
				'nama' => 'Kernel',
				'sat' => 'Ton',
				'url' => $url_pengolahan . 'tbl_mill_stock',
				'hi' => number_format($kernel_hi, 0, ',', '.'),
				'hl' => number_format($kernel_hl, 0, ',', '.'),
				'var' => number_format($kernel_var, 0, ',', '.'),
				'color' => $color_kernel
			],
		]];
	}
}


?>

<?php

$url_pengolahan = 'pengolahan_pks_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
?>
<div class="card-body pt-0 bg-white mt-5"> <!-- #008B8B -->
	<div class="row mb-5">
		<div class="col-md-6 d-flex flex-column justify-content-center mt-3">
			<h5 class="text-center fw-bold">OER</h5>
			<div class="d-flex justify-content-center mb-5">
				<div class="kotak-mill">
					<div class="circular-progress-mill condensed">
						<span class="progress-value-mill">0%</span>
						<div class="ach-budget-mill">Ach Budget</div>
					</div>
				</div>
			</div>
			<div class="text-center">
				<div class="chart-item condensed fw-bold">
					<a class="condensed" target="_blank" href="<?= $url_pengolahan . 'tbl_mill_oer' ?>">Budget</a><span><span class="dot">: <?= number_format($budget_oer, 2, ',', '.'); ?></span> %</span>
				</div>
				<div class="chart-item condensed fw-bold">
					<a class="condensed" target="_blank" href="<?= $url_pengolahan . 'tbl_mill_oer' ?>">Aktual</a><span><span class="dot">: <?= number_format($aktual_oer, 2, ',', '.'); ?></span> %</span>
				</div>
			</div>
		</div>
		<div class="col-md-6 d-flex flex-column justify-content-center mt-3">
			<h5 class="text-center fw-bold">KER</h5>
			<div class="d-flex justify-content-center mb-5">
				<div class="kotak-mill">
					<div class="circular-progress-mill2 condensed">
						<span class="progress-value-mill2">0%</span>
						<div class="ach-budget-mill">Ach Budget</div>
					</div>
				</div>
			</div>
			<div class="text-center">
				<div class="chart-item condensed fw-bold">
					<a class="condensed" target="_blank" href="<?= $url_pengolahan . 'tbl_mill_ker' ?>">Budget</a><span><span class="dot">: <?= number_format($budget_ker, 2, ',', '.'); ?></span> %</span>
				</div>
				<div class="chart-item condensed fw-bold">
					<a class="condensed" target="_blank" href="<?= $url_pengolahan . 'tbl_mill_ker' ?>">Aktual</a><span><span class="dot">: <?= number_format($aktual_ker, 2, ',', '.'); ?></span> %</span>
				</div>
			</div>
		</div>
	</div>
	<div class="row">
		<span class="fw-bold text-primary" style="font-size: 18px;">Performance Hari ini</span>
		<div class="table-responsive">
			<table id="example" class="table-hover table-bordered" width="100%">
				<thead style="background-color:#ab4bdb;">
					<tr class="text-white">
						<th class="py-3" style="vertical-align:middle;text-align:center">Uraian</th>
						<th class="" style="vertical-align:middle;text-align:center">Sat</th>
						<th style="vertical-align:middle;text-align:center">Hari Lalu</th>
						<th style="vertical-align:middle;text-align:center">Hari Ini</th>
						<th style="vertical-align:middle;text-align:center">Var</th>
					</tr>
				</thead>
				<tbody>
					<?php
					foreach ($data_list as $row) {
					?>
						<tr>
							<td class="fw-bold" style="vertical-align:middle;text-align:left;" colspan="5"><span><?= $row['list'] ?>
							</td>
						</tr>
						<?php
						$color_hi = '';
						$color_hl = '';
						$bg_color_hi = '';
						$bg_color_hl = '';
						foreach ($row['detail_list'] as $r) {
						?>
							<tr>
								<td class="<?= $r['padding'] ?>" style="vertical-align:middle;text-align:left;background-color:<?= $r['bgColor'] ?>;font-weight:<?= $r['bold'] ?>">
									<?php if ($r['url']) {
									?>
										<a target="_blank" href="<?= $r['url'] ?>"><?= $r['nama'] ?></a>
									<?php } else { ?>
										<span><?= $r['nama'] ?></span>
									<?php } ?>
								</td>
								<td style="vertical-align:middle;text-align:center;background-color:<?= $r['bgColor'] ?>;font-weight:<?= $r['bold'] ?>"><?= $r['sat'] ?></td>
								<td style="background-color:<?= $bg_color_hl ?>;color:<?= $color_hl ?>;vertical-align:middle;text-align:right;"><?= $r['hl'] ?></td>
								<td style="background-color:<?= $bg_color_hi ?>;color:<?= $color_hi ?>;vertical-align:middle;text-align:right;"><?= $r['hi'] ?></td>
								<td class="<?= $r['color'] ?> fw-bold" style="vertical-align:middle;text-align:right;"><?= $r['var'] ?></td>
							</tr>
					<?php
						}
					}
					?>


				</tbody>
			</table>
		</div>
	</div>
</div>

</div>
<script>
	let circularProgress = document.querySelector(".circular-progress-mill"),
		progressValue = document.querySelector(".progress-value-mill");

	let progressStartValue = 0,
		progressEndValue = <?php echo ($persentase == 0) ? 0 : number_format($persentase, 0); ?>;
	speed = 10;
	if (progressEndValue === 0) {
		progressValue.innerHTML = "0%";
	} else {
		let progress = setInterval(() => {
			progressStartValue++;
			progressValue.textContent = `${progressStartValue}%`
			circularProgress.style.background = `conic-gradient(#7d2ae8 ${progressStartValue * 3.6}deg, #ededed 0deg)`
			if (progressStartValue == progressEndValue) {
				clearInterval(progress);
			}
		}, speed);
	}

	let circularProgress2 = document.querySelector(".circular-progress-mill2"),
		progressValue2 = document.querySelector(".progress-value-mill2");
	let progressStartValue2 = 0,
		progressEndValue2 = <?php echo ($persentase2 == 0) ? 0 : number_format($persentase2, 0); ?>;
	speed = 10;
	if (progressEndValue2 === 0) {
		progressValue2.innerHTML = "0%";
	} else {
		let progress = setInterval(() => {
			progressStartValue2++;
			progressValue2.textContent = `${progressStartValue2}%`
			circularProgress2.style.background = `conic-gradient(#7d2ae8 ${progressStartValue2 * 3.6}deg, #ededed 0deg)`
			if (progressStartValue2 == progressEndValue2) {
				clearInterval(progress);
			}
		}, speed);
	}
</script>