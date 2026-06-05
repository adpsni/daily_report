<?php
include '../../conn.php';
include '../../fungsi_new.php';
if (isset($_GET['lap_mill'])) {
	$pu = $_GET["pu"];
	$pi = $_GET["pi"];
	$pl = date("d-m-Y", strtotime('-1 day', strtotime($pi)));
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
	// $bln = date('m', strtotime('-1 month', strtotime($pi)));
	// if (substr($bln, 0, 1) == 0) {
	// 	$bln2 = substr($bln, 1);
	// } else {
	// 	$bln2 = $bln;
	// }
	if ($bln1 == '01') {
		$bln2 = '12';
	} else {
		$bln2 = $bln1 - 1;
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

	$rg2 = mysqli_query($conn_master, "SELECT nama_unit, nama_provinsi,nama_region,class FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok = 'Mill' AND status = 'Y'");


	$tbl_budget_oer = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Budget' AND b.id_detail='OER1'  AND $where");

	$tbl_budget_throughput = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Budget' AND b.id_detail='TPHT'  AND $where");

	$bgt_tpha = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Budget' AND b.id_detail='TPHA'  AND $where");


	$tbl_budget_ker = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.id_detail='KER1'  AND $where");

	$tbl_budget_cpo = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Budget' AND b.id_detail='CPOK' AND $where");

	$tbl_budget_kernel = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Budget' AND b.id_detail='KRNL' AND $where");

	$tbl_budget_tbs_terima = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Budget' AND b.id_detail='TBSM' AND $where");

	$tbl_budget_tbs_olah = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Budget' AND b.id_detail='TOLH' AND $where");

	$tbl_aktual_cpo_bi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='CPOK' AND $where");

	$tbl_tbo_bi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='TOLH' AND $where");

	$tbl_aktual_ker_bi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='KRNL' AND $where");

	$tbl_tbs_terima = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='TBSM' AND $where");

	$tbl_tbs_olah = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='TOLH' AND $where");

	$tbl_throughput = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='TPHD' AND $where");

	$tbl_hrol = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='HROL' AND $where");

	$tbl_restan_olah = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='RSOL' AND $where");

	$br = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='CPOK' AND $where");

	$tbl_ffa = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='CPDF' AND $where");

	$tbl_oil_loses = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='CDTT' AND $where");

	$tbl_pk_loses = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='KDTT' AND $where");

	$tbl_cpo_outspace = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='SOTT' AND $where");

	$tbl_cpo_inspace = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='SINT' AND $where");

	$ary3 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='KSTT' AND $where");

	$tbl_aktual_cpo_bl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='CPOK' AND $where");

	$tbl_tbo_bl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='TOLH' AND $where");

	$tbl_aktual_ker_bl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='KRNL' AND $where");


	$bc = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='CPOK' AND $where");

	$lap_mill = $_GET['lap_mill'];
	if ($lap_mill == 'oer') {
		$budget = get_sum_bgt_mill_avarage($tbl_budget_oer, $pu);
		$cpo_bi = get_sum_tsdhi_mill($w0, $tbl_aktual_cpo_bi, $pu);
		$tbo_bi = get_sum_tsdhi_mill($w0, $tbl_tbo_bi, $pu);
		$cpo_bl = get_sum_tsdhi_mill($w0, $tbl_aktual_cpo_bl, $pu);
		$tbo_bl = get_sum_tsdhi_mill($w0, $tbl_tbo_bl, $pu);

		if ($cpo_bi == 0 or $tbo_bi == 0) {
			$aktual_bi = 0;
		} else {
			$aktual_bi = ($cpo_bi / $tbo_bi) * 100;
		}

		if ($cpo_bl == 0 or $tbo_bl == 0) {
			$aktual_bl = 0;
		} else {
			$aktual_bl = ($cpo_bl / $tbo_bl) * 100;
		}
		$ach_budget = ($aktual_bi / $budget) * 100;

		if ($aktual_bl == 0) {
			$growt_bl = 0;
		} else {
			$growt_bl = (($aktual_bi - $aktual_bl) / $aktual_bl) * 100;
		}
		$budget =  number_format($budget, 2, ',', '.') . ' %';
		$aktual_bi = number_format($aktual_bi, 2, ',', '.') . ' %';
		$aktual_bl = number_format($aktual_bl, 2, ',', '.') . ' %';
		$link = 'tbl_mill_oer';
	} elseif ($lap_mill == 'ker') {
		$budget = get_sum_bgt_mill_avarage($tbl_budget_ker, $pu);
		$ker_bi = get_sum_tsdhi_mill($w0, $tbl_aktual_ker_bi, $pu);
		$tbo_bi = get_sum_tsdhi_mill($w0, $tbl_tbo_bi, $pu);
		$ker_bl = get_sum_tsdhi_mill($w0, $tbl_aktual_ker_bl, $pu);
		$tbo_bl = get_sum_tsdhi_mill($w0, $tbl_tbo_bl, $pu);


		if ($ker_bi == 0 or $tbo_bi == 0) {
			$aktual_bi = 0;
		} else {
			$aktual_bi = ($ker_bi / $tbo_bi) * 100;
		}

		if ($ker_bl == 0 or $tbo_bl == 0) {
			$aktual_bl = 0;
		} else {
			$aktual_bl = ($ker_bl / $tbo_bl) * 100;
		}
		$ach_budget = ($aktual_bi / $budget) * 100;
		if ($aktual_bl == 0) {
			$growt_bl = 0;
		} else {
			$growt_bl = (($aktual_bi - $aktual_bl) / $aktual_bl) * 100;
		}
		$budget =  number_format($budget, 2, ',', '.') . ' %';
		$aktual_bi = number_format($aktual_bi, 2, ',', '.') . ' %';
		$aktual_bl = number_format($aktual_bl, 2, ',', '.') . ' %';
		$link = 'tbl_mill_ker';
	} elseif ($lap_mill == 'cpo') {
		$budget = get_sum_tsdhi_mill($w0, $tbl_budget_cpo, $pu);
		$aktual_bi = get_sum_tsdhi_mill($w0, $tbl_aktual_cpo_bi, $pu);
		$aktual_bl = get_sum_tsdhi_mill($w0, $tbl_aktual_cpo_bl, $pu);
		$ach_budget = ($aktual_bi / $budget) * 100;
		if ($aktual_bl == 0) {
			$growt_bl = 0;
		} else {
			$growt_bl = (($aktual_bi - $aktual_bl) / $aktual_bl) * 100;
		}
		$budget = str_replace(',', '.', number_format($budget, 0)) . ' Ton';
		$aktual_bi = str_replace(',', '.', number_format($aktual_bi, 0)) . ' Ton';
		$aktual_bl = str_replace(',', '.', number_format($aktual_bl, 0)) . ' Ton';
		$link = 'tbl_mill_palmproduct';
	} else {

		$budget = get_sum_tsdhi_mill($w0, $tbl_budget_kernel, $pu);
		$aktual_bi = get_sum_tsdhi_mill($w0, $tbl_aktual_ker_bi, $pu);
		$aktual_bl = get_sum_tsdhi_mill($w0, $tbl_aktual_ker_bl, $pu);
		$ach_budget = ($aktual_bi / $budget) * 100;
		if ($aktual_bl == 0) {
			$growt_bl = 0;
		} else {
			$growt_bl = (($aktual_bi - $aktual_bl) / $aktual_bl) * 100;
		}
		$budget = str_replace(',', '.', number_format($budget, 0)) . ' Ton';
		$aktual_bi = str_replace(',', '.', number_format($aktual_bi, 0)) . ' Ton';
		$aktual_bl = str_replace(',', '.', number_format($aktual_bl, 0)) . ' Ton';
		$link = 'tbl_mill_palmproduct';
	}

	$list = [['type' => 1, 'list' => '▶ Ekstraction'], ['type' => 2, 'list' => '▶ Palm Product'], ['type' => 3, 'list' => '▶ Mill Capacity'], ['type' => 4, 'list' => '▶ Mill Quality'], ['type' => 5, 'list' => '▶ Stock']];
	$data_list = [];
	foreach ($list as $key => $val) {
		$data_list[$key] = ['list' => $val['list']];
		if ($val['type'] == 1) {
			$budget_oer = get_sum_bgt_mill_avarage($tbl_budget_oer, $pu);
			$cpo_bi = get_sum_tsdhi_mill($w0, $tbl_aktual_cpo_bi, $pu);
			$tbo_bi = get_sum_tsdhi_mill($w0, $tbl_tbo_bi, $pu);

			if ($cpo_bi == 0 or $tbo_bi == 0) {
				$aktual_oer_bi = 0;
			} else {
				$aktual_oer_bi = ($cpo_bi / $tbo_bi) * 100;
			}
			$ach_budget_oer = ($aktual_oer_bi / $budget_oer) * 100;

			$budget_ker = get_sum_bgt_mill_avarage($tbl_budget_ker, $pu);
			$ker_bi = get_sum_tsdhi_mill($w0, $tbl_aktual_ker_bi, $pu);

			if ($ker_bi == 0 or $tbo_bi == 0) {
				$aktual_ker_bi = 0;
			} else {
				$aktual_ker_bi = ($ker_bi / $tbo_bi) * 100;
			}
			$ach_budget_ker = ($aktual_ker_bi / $budget_ker) * 100;

			if ($ach_budget_oer < 90) {
				$bg_color_oer = 'red';
				$text_color_oer = 'white';
			} elseif ($ach_budget_oer > 99) {
				$bg_color_oer = 'lime';
				$text_color_oer = 'black';
			} else {
				$bg_color_oer = 'yellow';
				$text_color_oer = 'black';
			}
			if ($ach_budget_ker < 90) {
				$bg_color_ker = 'red';
				$text_color_ker = 'white';
			} elseif ($ach_budget_ker > 99) {
				$bg_color_ker = 'lime';
				$text_color_ker = 'black';
			} else {
				$bg_color_ker = 'yellow';
				$text_color_ker = 'black';
			}
			$url_pengolahan = 'pengolahan_pks_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
			$data_list[$key] += ['detail_list' => [
				[
					'nama' => 'OER',
					'sat' => '%',
					'url' => $url_pengolahan . 'tbl_mill_oer',
					'budget' => number_format($budget_oer, 2, ',', '.'),
					'actual' => number_format($aktual_oer_bi, 2, ',', '.'),
					'ach' => number_format($ach_budget_oer, 2, ',', '.'),
					'bgcolor' => $bg_color_oer,
					'color' => $text_color_oer
				],
				[
					'nama' => 'KER',
					'sat' => '%',
					'url' => $url_pengolahan . 'tbl_mill_ker',
					'budget' => number_format($budget_ker, 2, ',', '.'),
					'actual' => number_format($aktual_ker_bi, 2, ',', '.'),
					'ach' => number_format($ach_budget_ker, 2, ',', '.'),
					'bgcolor' => $bg_color_ker,
					'color' => $text_color_ker
				]
			]];
		} elseif ($val['type'] == 2) {
			$budget_cpo = get_sum_tsdhi_mill($w0, $tbl_budget_cpo, $pu);
			$aktual_cpo_bi = get_sum_tsdhi_mill($w0, $tbl_aktual_cpo_bi, $pu);
			$ach_budget_cpo = ($aktual_bi / $budget) * 100;

			$budget_kernel = get_sum_tsdhi_mill($w0, $tbl_budget_kernel, $pu);
			$aktual_kernel_bi = get_sum_tsdhi_mill($w0, $tbl_aktual_ker_bi, $pu);
			$ach_budget_kernel = ($aktual_kernel_bi / $budget_kernel) * 100;

			if ($ach_budget_cpo < 90) {
				$bg_color_cpo = 'red';
				$text_color_cpo = 'white';
			} elseif ($ach_budget_cpo > 99) {
				$bg_color_cpo = 'lime';
				$text_color_cpo = 'black';
			} else {
				$bg_color_cpo = 'yellow';
				$text_color_cpo = 'black';
			}
			if ($ach_budget_kernel < 90) {
				$bg_color_kernel = 'red';
				$text_color_kernel = 'white';
			} elseif ($ach_budget_kernel > 99) {
				$bg_color_kernel = 'lime';
				$text_color_kernel = 'black';
			} else {
				$bg_color_kernel = 'yellow';
				$text_color_kernel = 'black';
			}

			$url_pengolahan = 'pengolahan_pks_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
			$data_list[$key] += ['detail_list' => [
				[
					'nama' => 'CPO',
					'sat' => 'Ton',
					'url' => $url_pengolahan . 'tbl_mill_palmproduct',
					'budget' => number_format($budget_cpo, 0, ',', '.'),
					'actual' => number_format($aktual_cpo_bi, 0, ',', '.'),
					'ach' => number_format($ach_budget_cpo, 2, ',', '.'),
					'bgcolor' => $bg_color_cpo,
					'color' => $text_color_cpo
				],
				[
					'nama' => 'Kernel',
					'sat' => 'Ton',
					'url' => $url_pengolahan . 'tbl_mill_palmproduct',
					'budget' => number_format($budget_kernel, 0, ',', '.'),
					'actual' => number_format($aktual_kernel_bi, 0, ',', '.'),
					'ach' => number_format($ach_budget_kernel, 2, ',', '.'),
					'bgcolor' => $bg_color_kernel,
					'color' => $text_color_kernel
				]
			]];
		} elseif ($val['type'] == 3) {
			if (substr($pu, 0, 3) == 'BGA' or substr($pu, 0, 3) == 'REG' or substr($pu, 0, 3) == 'Are' or substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') {
				$hrt = hol_mill($pu);
			} else {
				$hrt = 1;
			}

			$stot = stot2($rg2, $pu);
			$budget_throughput = get_sum_bgt_mill($tbl_budget_throughput, $pu);
			$budget_avg = get_sum_bgt_mill_avarage($tbl_budget_throughput, $pu);
			$actual_througput = 0;
			$u1 = 0;
			$h1 = 0;
			foreach ($stot as $atot) {
				$mill = $atot['nama_region'];
				$th = get_esum_hi_mill($ptg1, $tbl_throughput, $mill);
				$actual_througput += $th;
			}



			$utl_sdhi = get_sum_tsdhi_mill_avg($w0, $tbl_tbs_olah, $pu);
			$hrol_sdhi = get_sum_tsdhi_mill_avg($w0, $tbl_hrol, $pu);

			if ($utl_sdhi == 0 or $hrol_sdhi == 0 or $budget_avg == 0) {
				$actual_utilitas = 0;
			} else {
				$actual_utilitas = ($utl_sdhi / (20 * $hrol_sdhi * $budget_avg)) * 100;
			}


			$ach_budget_throughput = ($actual_througput / $budget_throughput) * 100;

			$actual_tbs_terima = get_sum_tsdhi_mill($w0, $tbl_tbs_terima, $pu);
			$budget_tbs_terima = get_sum_tsdhi_mill($w0, $tbl_budget_tbs_terima, $pu);
			$ach_budget_tbs_terima = ($actual_tbs_terima / $budget_tbs_terima) * 100;

			$actual_tbs_olah = get_sum_tsdhi_mill($w0, $tbl_tbs_olah, $pu);
			$budget_tbs_olah = get_sum_tsdhi_mill($w0, $tbl_budget_tbs_olah, $pu);
			$ach_budget_tbs_olah = ach($actual_tbs_olah, $budget_tbs_olah);

			// $actual_utilitas = get_esum_hi_mill($ptg1, $tbl_utilitas, $pu);

			$budget_utilitas = get_sum_bgt_mill_avarage($bgt_tpha, $pu);
			$ach_budget_utilitas = ach($actual_utilitas, $budget_utilitas);

			$actual_restan_olah = get_sum_tsdhi_mill($w0, $tbl_restan_olah, $pu);
			$budget_restan = $budget_throughput * 5;
			$ach_restan = ach($actual_restan_olah, $budget_restan);

			if ($ach_budget_tbs_terima < 90) {
				$bg_color_tbs_terima = 'red';
				$text_color_tbs_terima = 'white';
			} elseif ($ach_budget_tbs_terima > 99) {
				$bg_color_tbs_terima = 'lime';
				$text_color_tbs_terima = 'black';
			} else {
				$bg_color_tbs_terima = 'yellow';
				$text_color_tbs_terima = 'black';
			}
			if ($ach_budget_tbs_olah < 90) {
				$bg_color_tbs_olah = 'red';
				$text_color_tbs_olah = 'white';
			} elseif ($ach_budget_tbs_olah > 99) {
				$bg_color_tbs_olah = 'lime';
				$text_color_tbs_olah = 'black';
			} else {
				$bg_color_tbs_olah = 'yellow';
				$text_color_tbs_olah = 'black';
			}
			if ($ach_budget_throughput < 90) {
				$bg_color_throughput = 'red';
				$text_color_throughput = 'white';
			} elseif ($ach_budget_throughput > 99) {
				$bg_color_throughput = 'lime';
				$text_color_throughput = 'black';
			} else {
				$bg_color_throughput = 'yellow';
				$text_color_throughput = 'black';
			}
			if ($ach_budget_utilitas < 90) {
				$bg_color_utilitas = 'red';
				$text_color_utilitas = 'white';
			} elseif ($ach_budget_utilitas > 99) {
				$bg_color_utilitas = 'lime';
				$text_color_utilitas = 'black';
			} else {
				$bg_color_utilitas = 'yellow';
				$text_color_utilitas = 'black';
			}

			if ($ach_restan < 90) {
				$bg_color_restan = 'red';
				$text_color_restan = 'white';
			} elseif ($ach_restan > 99) {
				$bg_color_restan = 'lime';
				$text_color_restan = 'black';
			} else {
				$bg_color_restan = 'yellow';
				$text_color_restan = 'black';
			}
			$url_pengolahan = 'pengolahan_pks_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
			$data_list[$key] += ['detail_list' => [
				[
					'nama' => 'TBS Terima',
					'sat' => 'Ton',
					'url' => $url_pengolahan . 'mill_process1',
					'budget' => number_format($budget_tbs_terima, 0, ',', '.'),
					'actual' => number_format($actual_tbs_terima, 0, ',', '.'),
					'ach' => number_format($ach_budget_tbs_terima, 2, ',', '.'),
					'bgcolor' => $bg_color_tbs_terima,
					'color' => $text_color_tbs_terima
				],
				[
					'nama' => 'TBS Olah',
					'sat' => 'Ton',
					'url' => $url_pengolahan . 'mill_process1',
					'budget' => number_format($budget_tbs_olah, 0, ',', '.'),
					'actual' => number_format($actual_tbs_olah, 0, ',', '.'),
					'ach' => number_format($ach_budget_tbs_olah, 2, ',', '.'),
					'bgcolor' => $bg_color_tbs_olah,
					'color' => $text_color_tbs_olah
				],
				[
					'nama' => 'Throughput',
					'sat' => 'Tph',
					'url' => $url_pengolahan . 'tbl_mill_process',
					'budget' => number_format($budget_throughput, 0, ',', '.'),
					'actual' => number_format($actual_througput, 0, ',', '.'),
					'ach' => number_format($ach_budget_throughput, 2, ',', '.'),
					'bgcolor' => $bg_color_throughput,
					'color' => $text_color_throughput
				],
				[
					'nama' => 'Utilitas',
					'sat' => '%',
					'url' => $url_pengolahan . 'tbl_mill_process',
					'budget' => number_format($budget_utilitas, 2, ',', '.'),
					'actual' => number_format($actual_utilitas, 2, ',', '.'),
					'ach' => number_format($ach_budget_utilitas, 2, ',', '.'),
					'bgcolor' => $bg_color_utilitas,
					'color' => $text_color_utilitas
				],
				[
					'nama' => 'Restan Olah',
					'sat' => 'Ton',
					'url' => $url_pengolahan . 'mill_process1',
					'budget' => number_format($budget_restan, 0, ',', '.'), //tph * 5
					'actual' => number_format($actual_restan_olah, 0, ',', '.'),
					'ach' => number_format($ach_restan, 0, ',', '.'),
					'bgcolor' => $bg_color_restan,
					'color' => $text_color_restan
				],
			]];
		} elseif ($val['type'] == 4) {
			$budget_ffa = 3.5;
			$budget_oil_losses = 1.3;
			$budget_kernel_losses = 0.2;

			$length = count($stot) - 1;
			foreach ($stot as $long => $atot) {
				$mill = $atot['nama_region'];
				$cposd = get_sum_tsdhi_mill($w0, $br, $mill);
				$cposl = get_sum_sbi_mill($bln1, $bc, $mill);

				$a = get_sum_hi_mill($ptg1, $tbl_ffa, $mill);
				$x1 += ($cposd + $cposl) * $a;

				// $b = get_sum_hi_mill($ptg1, $tbl_oil_loses, $mill);
				// $x2 += ($cposd + $cposl) * $b;

				$c = get_sum_hi_mill($ptg1, $tbl_pk_loses, $mill);
				$x3 += ($cposd + $cposl) * $c;
			}
			$cposd = get_sum_tsdhi_mill($w0, $br, $pu);
			$cposl = get_sum_sbi_mill($bln1, $bc, $pu);

			$cpsumb = $cposd + $cposl;
			if ($x1 == 0 or $cpsumb == 0) {
				$ffa_actual = 0;
			} else {
				$ffa_actual = $x1 / $cpsumb;
			}
			$oil_loses_actual = get_esum_hi_mill_avg($ptg1, $tbl_oil_loses, $pu);
			// if ($x2 == 0 or $cpsumb == 0) {
			// 	$oil_loses_actual = 0;
			// } else {
			// 	$oil_loses_actual = $x2 / $cpsumb; //CDTT  sdbi CBTT
			// }

			if ($x3 == 0 or $cpsumb == 0) {
				$pk_loses_actual = 0;
			} else {
				$pk_loses_actual = $x3 / $cpsumb;
			}
			$ach_budget_ffa = ($ffa_actual / $budget_ffa) * 100;
			$ach_budget_oil_losses = ($oil_loses_actual / $budget_oil_losses) * 100;
			$ach_budget_kernel_losses = ($pk_loses_actual / $budget_kernel_losses) * 100;

			if ($ach_budget_ffa < 90) {
				$bg_color_ffa = 'lime';
				$text_color_ffa = 'black';
			} elseif ($ach_budget_ffa > 99) {
				$bg_color_ffa = 'red';
				$text_color_ffa = 'white';
			} else {
				$bg_color_ffa = 'yellow';
				$text_color_ffa = 'black';
			}
			if ($ach_budget_oil_losses < 90) {
				$bg_color_oil_losses = 'lime';
				$text_color_oil_losses = 'black';
			} elseif ($ach_budget_oil_losses > 99) {
				$bg_color_oil_losses = 'red';
				$text_color_oil_losses = 'white';
			} else {
				$bg_color_oil_losses = 'yellow';
				$text_color_oil_losses = 'black';
			}
			if ($ach_budget_kernel_losses < 90) {
				$bg_color_kernel_losses = 'lime';
				$text_color_kernel_losses = 'black';
			} elseif ($ach_budget_kernel_losses > 99) {
				$bg_color_kernel_losses = 'red';
				$text_color_kernel_losses = 'white';
			} else {
				$bg_color_kernel_losses = 'yellow';
				$text_color_kernel_losses = 'black';
			}

			$url_pengolahan = 'pengolahan_pks_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
			$data_list[$key] += ['detail_list' => [
				[
					'nama' => 'FFA',
					'sat' => '%',
					'url' => $url_pengolahan . 'tbl_mill_ffa',
					'budget' => number_format($budget_ffa, 2, ',', '.'),
					'actual' => number_format($ffa_actual, 2, ',', '.'),
					'ach' => number_format($ach_budget_ffa, 2, ',', '.'),
					'bgcolor' => $bg_color_ffa,
					'color' => $text_color_ffa
				],
				[
					'nama' => 'Oil Losses',
					'sat' => '%',
					'url' => $url_pengolahan . 'tbl_mill_cpolosess',
					'budget' => number_format($budget_oil_losses, 2, ',', '.'),
					'actual' => number_format($oil_loses_actual, 2, ',', '.'),
					'ach' => number_format($ach_budget_oil_losses, 2, ',', '.'),
					'bgcolor' => $bg_color_oil_losses,
					'color' => $text_color_oil_losses
				],
				[
					'nama' => 'Kernel Losses',
					'sat' => '%',
					'url' => $url_pengolahan . 'tbl_mill_kerlosess',
					'budget' => number_format($budget_kernel_losses, 2, ',', '.'),
					'actual' => number_format($pk_loses_actual, 2, ',', '.'),
					'ach' => number_format($ach_budget_kernel_losses, 2, ',', '.'),
					'bgcolor' => $bg_color_kernel_losses,
					'color' => $text_color_kernel_losses
				],
			]];
		} elseif ($val['type'] == 5) {
			$cpo_outspace = get_sum_hi_mill($ptg1, $tbl_cpo_outspace, $pu);
			$cpo_inspace = get_sum_hi_mill($ptg1, $tbl_cpo_inspace, $pu);
			$stock_cpo_actual = $cpo_inspace + $cpo_outspace;
			$kernel_actual = get_sum_hi_mill($ptg1, $ary3, $pu);


			$url_pengolahan = 'pengolahan_pks_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
			$data_list[$key] += ['detail_list' => [
				[
					'nama' => 'CPO',
					'sat' => 'Ton',
					'url' => $url_pengolahan . 'tbl_mill_stock',
					'budget' => '',
					'actual' => number_format($stock_cpo_actual, 0, ',', '.'),
					'ach' => '',
					'bgcolor' => $bg_color_stock_cpo,
					'color' => $text_color_stock_cpo
				],
				[
					'nama' => 'CPO Outspace',
					'sat' => 'Ton',
					'url' => $url_pengolahan . 'tbl_mill_stock',
					'budget' => '',
					'actual' => number_format($cpo_outspace, 0, ',', '.'),
					'ach' => '',
					'bgcolor' => $bg_color_outspace,
					'color' => $text_color_outspace
				],
				[
					'nama' => 'Kernel',
					'sat' => 'Ton',
					'url' => $url_pengolahan . 'tbl_mill_stock',
					'budget' => '',
					'actual' => number_format($kernel_actual, 0, ',', '.'),
					'ach' => '',
					'bgcolor' => $bg_color_stock_kernel,
					'color' => $text_color_stock_kernel
				],
			]];
		}
	}

	if ($ach_budget < 90) {
		$ach_color = 'red';
		$text_color_ach = 'white';
	} elseif ($ach_budget > 99) {
		$ach_color = 'lime';
		$text_color_ach = 'black';
	} else {
		$ach_color = 'yellow';
		$text_color_ach = 'black';
	}
	if ($growt_bl < -10) {
		$growt_color = 'red';
		$text_color_growt = 'white';
	} elseif ($growt_bl > 0) {
		$growt_color = 'lime';
		$text_color_growt = 'black';
	} else {
		$growt_color = 'yellow';
		$text_color_growt = 'black';
	}
	$url_pengolahan = 'pengolahan_pks_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
?>


	<div class="card-body pt-0 bg-white"> <!-- #008B8B -->
		<div class="row">
			<div class="col-md-12">
				<div id="grafik_mill2"></div>
			</div>
		</div>
		<div class="row condensed">
			<div class="col-md-6 text-center mb-3">
				<div class="chart-item fw-bold">
					<div style="flex:1;text-align:left;">Budget</div><span><span class="dot">: <?= $budget ?></span></span>
				</div>
				<div class="chart-item fw-bold">
					<a target="_blank" href="<?= $url_pengolahan . $link ?>" style="flex:1;text-align:left;">Aktual BI</a><span><span class="dot">: <?= $aktual_bi; ?></span></span>
				</div>
				<div class="chart-item fw-bold">
					<div style="flex:1;text-align:left;">Aktual BL</div><span><span class="dot">: <?= $aktual_bl; ?></span></span>
				</div>
			</div>

			<div class="col-md-6">
				<span>Performance sdHI Bulan ini</span>
				<div class="d-flex justify-content-between text-center mt-2 mb-2 row">
					<div class="col-6">
						<h4 class="fw-bold p-1" style="background-color:<?= $ach_color ?>;color:<?= $text_color_ach ?>"><?= number_format($ach_budget, 1, ',', '.'); ?>%</h4>
						<span>Ach Budget</span>
					</div>
					<div class="col-6">
						<h4 class="fw-bold p-1" style="background-color:<?= $growt_color ?>;color:<?= $text_color_growt ?>"><?= number_format($growt_bl, 1, ',', '.'); ?>%</h4>
						<span>Growth BL</span>
					</div>
				</div>
			</div>
		</div>
		<div class="row">
			<span class="fw-bold text-primary" style="font-size: 18px;">Performance sd Hari ini</span>
			<div class="table-responsive">
				<table id="example" class="table-hover table-bordered" width="100%">
					<thead style="background-color:#ab4bdb;">
						<tr class="text-white">
							<th class="py-3" style="vertical-align:middle;text-align:center">Uraian</th>
							<th class="" style="vertical-align:middle;text-align:center">Sat</th>
							<th style="vertical-align:middle;text-align:center">Budget</th>
							<th style="vertical-align:middle;text-align:center">Aktual</th>
							<th style="vertical-align:middle;text-align:center">Ach</th>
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
									<td style="background-color:<?= $bg_color_hl ?>;color:<?= $color_hl ?>;vertical-align:middle;text-align:right;"><?= $r['budget'] ?></td>
									<td style="background-color:<?= $bg_color_hi ?>;color:<?= $color_hi ?>;vertical-align:middle;text-align:right;"><?= $r['actual'] ?></td>
									<td class="fw-bold" style="vertical-align:middle;text-align:right;color:<?= $r['color'] ?>;background-color:<?= $r['bgcolor'] ?>"><?= $r['ach'] ?></td>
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


	<?php

	$lap_mill = $_GET['lap_mill'];
	if ($lap_mill == 'oer') {
		$tbl_budget = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Budget' AND b.id_detail='OER1'  AND $where");
		$tbl_aktual_bi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='CPOK' AND $where");

		$tbl_tbo_bi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='TOLH' AND $where");
	} elseif ($lap_mill == 'ker') {
		$tbl_budget = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Budget' AND b.id_detail='KER1'  AND $where");
		$tbl_aktual_bi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='KRNL' AND $where");

		$tbl_tbo_bi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='TOLH' AND $where");
	} elseif ($lap_mill == 'cpo') {
		$tbl_aktual_bi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='CPOK' AND $where");

		$tbl_budget = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Budget' AND b.id_detail='CPOK' AND $where");
	} else {
		$tbl_aktual_bi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='KRNL' AND $where");

		$tbl_budget = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Budget' AND b.id_detail='KRNL' AND $where");
	}




	$mill = array();
	// $mg = date('Y-m-d', strtotime('-31 day', strtotime($pi)));
	$mg = date('Y-m-01', strtotime($pi));
	$tgl_awal = date('Y-m-d', strtotime($mg));
	$tgl_ahir = date('Y-m-d', strtotime($pi));

	$period = new DatePeriod(new DateTime($tgl_awal), new DateInterval('P1D'), new DateTime($tgl_ahir . '+1 day'));
	foreach ($period as $date) {
		$tgl = $date->format("d");
		$bln = $date->format("m");
		$th1 = $date->format("Y");
		if (substr($tgl, 0, 1) == 0) {
			$tg1 = 'tgl' . substr($tgl, 1);
			$tg2 = substr($tgl, 1);
		} else {
			$tg1 = 'tgl' . $tgl;
			$tg2 = $tgl;
		}
		if (substr($bln, 0, 1) == 0) {
			$bl1 = substr($bln, 1);
			$bi = 'b' . $bl1;
		} else {
			$bl1 = $bln;
		}


		$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$th1' and periode='$bl1' and tgl='$tg2' ");
		while ($r = mysqli_fetch_array($fr0)) {
			$ml = $r['ket'];
		}


		// var_dump(mysqli_num_rows($tbl_tbo_bi));
		if ($lap_mill == 'oer' || $lap_mill == 'ker') {
			$budget = get_sum_bgt_mill_avarage($tbl_budget, $pu);
			$cpo_bi = get_sum_hi_mill($tg1, $tbl_aktual_bi, $pu);
			$tbo_bi = get_sum_hi_mill($tg1, $tbl_tbo_bi, $pu);
			if ($cpo_bi == 0 or $tbo_bi == 0) {
				$act = 0;
			} else {
				$act = ($cpo_bi / $tbo_bi) * 100;
			}

			$bgtint = round($budget, 2);
			$actint = round($act, 2);
			// var_dump(' bgtint = ' . $bgtint, ' actint = ' . $actint);
		} else {

			$budget = get_sum_hi_mill($tg1, $tbl_budget, $pu);
			$act = get_sum_hi_mill($tg1, $tbl_aktual_bi, $pu);
			$bgtint = round($budget, 0);
			$actint = round($act, 0);
		}



		if ($ml == '') {
			array_push($mill, array('tgl' => $tg2, 'bgt' => $bgtint, 'act' => $actint));
		}
	}

	?>


	<script>
		var options = {
			series: [{
				name: 'Budget',
				data: [<?php foreach ($mill as $key => $v) {
									echo $v['bgt'] . ',';
								} ?>],
			}, {
				name: 'Aktual',
				data: [<?php foreach ($mill as $key => $v) {
									echo $v['act'] . ',';
								} ?>]
			}],
			chart: {
				height: 300,
				type: 'area'
			},
			display: false,
			markers: {
				size: 0
			},
			colors: ['#000', '#F00'],
			grid: {
				show: false
			},
			legend: {
				show: true
			},
			yaxis: {
				show: true
			},
			fill: {
				type: "gradient",
				gradient: {
					shadeIntensity: 1,
					opacityFrom: 0.3,
					opacityTo: 0.4,
					stops: [0, 90, 100]
				}
			},
			dataLabels: {
				enabled: false
			},
			stroke: {
				curve: 'straight',
				width: 2
			},
			xaxis: {
				// type: 'datetime',
				categories: [<?php foreach ($mill as $key => $v) {
												echo $v['tgl'] . ',';
											} ?>]
			},
			tooltip: {
				x: {
					format: 'dd'
				},
			},
		};
		var chart = new ApexCharts(document.querySelector("#grafik_mill2"), options);
		chart.render();
	</script>

<?php
}
?>