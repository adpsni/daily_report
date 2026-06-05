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
	// OER & KER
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

	$tbl_budget_ker = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Budget' AND b.id_detail='KER1' AND $where");

	$tbl_budget_cpo_sdhi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Budget' AND b.id_detail='CPOK' AND $where");

	$tbl_aktual_cpo_sdhl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='CPOK' AND $where");

	$tbl_budget_ker_sdhi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Budget' AND b.id_detail='KRNL' AND $where");

	$tbl_budget_cpo_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' and b.id_detail='CPOK' AND $where");

	$tbl_budget_ker_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' and b.id_detail='KRNL' AND $where");

	$tbl_tbo_sdhi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='TOLH' AND $where");

	$tbl_tbo_sdhl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='TOLH' AND $where");

	$tbl_aktual_cpo_sdhi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='CPOK' AND $where");

	$tbl_aktual_ker_sdhi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='KRNL' AND $where");

	$tbl_aktual_ker_sdhl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='KRNL' AND $where");

	$tbl_aktual_ker_bi = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='KRNL' AND $where");

	$tbl_aktual_ker_bl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='KRNL' AND $where");

	$tbl_aktual_cpo_bi = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='CPOK' AND $where");

	$tbl_aktual_cpo_bl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='CPOK' AND $where");

	$tbl_tbo_thi = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='TOLH' AND $where");

	$tbl_tbo_thl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='TOLH' AND $where");




	$lap_mill = $_GET['lap_mill'];
	if ($lap_mill == 'oer') {
		$cpo_sdhi = get_sum_tsdhi_mill($w0, $tbl_aktual_cpo_sdhi, $pu);
		$tbo_sdhi = get_sum_tsdhi_mill($w0, $tbl_tbo_sdhi, $pu);
		$budget = get_sum_bgt_mill_avarage($tbl_budget_oer, $pu);
		$cpo_bi = get_sum_sbi_mill($bln1, $tbl_aktual_cpo_bi, $pu);
		$tbo_bi = get_sum_sbi_mill($bln1, $tbl_tbo_thi, $pu);

		$cpo_bl = get_sum_sbi_mill($bln1, $tbl_aktual_cpo_bl, $pu);
		$tbo_bl = get_sum_sbi_mill($bln1, $tbl_tbo_thl, $pu);
		$cpo_sdhl = get_sum_tsdhi_mill($w0, $tbl_aktual_cpo_sdhl, $pu);
		$tbo_sdhl = get_sum_tsdhi_mill($w0, $tbl_tbo_sdhl, $pu);
		if ($cpo_sdhi == 0 or $tbo_sdhi == 0) {
			$aktual_oer_sdhi = 0;
		} else {
			$aktual_oer_sdhi = ($cpo_sdhi / $tbo_sdhi) * 100;
		}

		if ($cpo_bi == 0 or $tbo_bi == 0) {
			$aktual_bln = 0;
		} else {
			$aktual_bln = ($cpo_bi / $tbo_bi) * 100;
		}

		if (($cpo_sdhi + $cpo_bi) == 0 or ($tbo_sdhi + $tbo_bi) == 0) {
			$aktual_bi = 0;
		} else {
			$aktual_bi = (($cpo_sdhi + $cpo_bi) / ($tbo_sdhi + $tbo_bi)) * 100;
		}


		if ($cpo_sdhl == 0 or $tbo_sdhl == 0) {
			$aktual_oer_sdhl = 0;
		} else {
			$aktual_oer_sdhl = ($cpo_sdhl / $tbo_sdhl) * 100;
		}

		if ($cpo_bl == 0 or $tbo_bl == 0) {
			$aktual_bln_lalu = 0;
		} else {
			$aktual_bln_lalu = ($cpo_bl / $tbo_bl) * 100;
		}
		if (($cpo_sdhl + $cpo_bl) == 0 or ($tbo_sdhl + $tbo_bl) == 0) {
			$aktual_bl = 0;
		} else {
			$aktual_bl = (($cpo_sdhl + $cpo_bl) / ($tbo_sdhl + $tbo_bl)) * 100;
		}

		if ($aktual_bi == 0 or $budget == 0) {
			$ach_budget = 0;
		} else {
			$ach_budget = $aktual_bi / $budget * 100;
		}

		if ($aktual_bi == 0 or $aktual_bl == 0) {
			$growt_bl = 0;
		} else {
			$growt_bl = (($aktual_bi - $aktual_bl) / $aktual_bl) * 100;
		}

		$budget =  number_format($budget, 2, ',', '.') . ' %';
		$aktual_bi = number_format($aktual_bi, 2, ',', '.') . ' %';
		$aktual_bl = number_format($aktual_bl, 2, ',', '.') . ' %';
		$link = 'tbl_mill_oer';
	} elseif ($lap_mill == 'ker') {
		$ker_sdhi = get_sum_tsdhi_mill($w0, $tbl_aktual_ker_sdhi, $pu);
		$tbo_sdhi = get_sum_tsdhi_mill($w0, $tbl_tbo_sdhi, $pu);
		$ker_sdhl = get_sum_tsdhi_mill($w0, $tbl_aktual_ker_sdhl, $pu);
		$tbo_sdhl = get_sum_tsdhi_mill($w0, $tbl_tbo_sdhl, $pu);

		$budget = get_sum_bgt_mill_avarage($tbl_budget_ker, $pu);
		$ker_bi = get_sum_sbi_mill($bln1, $tbl_aktual_ker_bi, $pu);
		$tbo_bi = get_sum_sbi_mill($bln1, $tbl_tbo_thi, $pu);
		$ker_bl = get_sum_sbi_mill($bln1, $tbl_aktual_ker_bl, $pu);
		$tbo_bl = get_sum_sbi_mill($bln1, $tbl_tbo_thl, $pu);

		if ($ker_sdhi == 0 or $tbo_sdhi == 0) {
			$aktual_ker_sdhi = 0;
		} else {
			$aktual_ker_sdhi = ($ker_sdhi / $tbo_sdhi) * 100;
		}
		if ($ker_bi == 0 or $tbo_bi == 0) {
			$aktual_bln = 0;
		} else {
			$aktual_bln = ($ker_bi / $tbo_bi) * 100;
		}

		if (($ker_sdhi + $ker_bi) == 0 or ($tbo_sdhi + $tbo_bi) == 0) {
			$aktual_bi = 0;
		} else {
			$aktual_bi = (($ker_sdhi + $ker_bi) / ($tbo_sdhi + $tbo_bi)) * 100;
		}


		if ($ker_sdhl == 0 or $tbo_sdhl == 0) {
			$aktual_ker_sdhl = 0;
		} else {
			$aktual_ker_sdhl = ($ker_sdhl / $tbo_sdhl) * 100;
		}
		if ($ker_bl == 0 or $tbo_bl == 0) {
			$aktual_bln = 0;
		} else {
			$aktual_bln = ($ker_bl / $tbo_bl) * 100;
		}

		if (($ker_sdhl + $ker_bl) == 0 or ($tbo_sdhl + $tbo_bl) == 0) {
			$aktual_bl = 0;
		} else {
			$aktual_bl = (($ker_sdhl + $ker_bl) / ($tbo_sdhl + $tbo_bl)) * 100;
		}

		if ($aktual_bi == 0 or $budget == 0) {
			$ach_budget = 0;
		} else {
			$ach_budget = $aktual_bi / $budget * 100;
		}

		if ($aktual_bi == 0 or $aktual_bl == 0) {
			$growt_bl = 0;
		} else {
			$growt_bl = (($aktual_bi - $aktual_bl) / $aktual_bl) * 100;
		}
		$budget =  number_format($budget, 2, ',', '.') . ' %';
		$aktual_bi = number_format($aktual_bi, 2, ',', '.') . ' %';
		$aktual_bl = number_format($aktual_bl, 2, ',', '.') . ' %';
		$link = 'tbl_mill_ker';
	} elseif ($lap_mill == 'cpo') {
		$act_sdhi = get_sum_tsdhi_mill($w0, $tbl_aktual_cpo_sdhi, $pu);
		$act_sdhl = get_sum_tsdhi_mill($w0, $tbl_aktual_cpo_sdhl, $pu);
		$budget_sdhi = get_sum_tsdhi_mill($w0, $tbl_budget_cpo_sdhi, $pu);
		$budget_bi = get_sum_sbi_mill($bln1, $tbl_budget_cpo_bln, $pu);
		$budget = $budget_bi + $budget_sdhi;
		$act_bi = get_sum_sbi_mill($bln1, $tbl_aktual_cpo_bi, $pu);
		$act_bl = get_sum_sbi_mill($bln1, $tbl_aktual_cpo_bl, $pu);

		$aktual_bi = $act_bi + $act_sdhi;
		$aktual_bl = $act_bl + $act_sdhl;
		if ($aktual_bi == 0 or $budget == 0) {
			$ach_budget = 0;
		} else {
			$ach_budget = $aktual_bi / $budget * 100;
		}

		if ($aktual_bi == 0 or $aktual_bl == 0) {
			$growt_bl = 0;
		} else {
			$growt_bl = (($aktual_bi - $aktual_bl) / $aktual_bl) * 100;
		}
		$budget = str_replace(',', '.', number_format($budget, 0)) . ' Ton';
		$aktual_bi = str_replace(',', '.', number_format($aktual_bi, 0)) . ' Ton';
		$aktual_bl = str_replace(',', '.', number_format($aktual_bl, 0)) . ' Ton';
		$link = 'tbl_mill_palmproduct';
	} else {
		$budget_sdhi = get_sum_tsdhi_mill($w0, $tbl_budget_ker_sdhi, $pu);
		$budget_bi = get_sum_sbi_mill($bln1, $tbl_budget_ker_bln, $pu);
		$budget = $budget_bi + $budget_sdhi;
		$act_sdhi = get_sum_tsdhi_mill($w0, $tbl_aktual_ker_sdhi, $pu);
		$act_sdhl = get_sum_tsdhi_mill($w0, $tbl_aktual_ker_sdhl, $pu);
		$act_bi = get_sum_sbi_mill($bln1, $tbl_aktual_ker_bi, $pu);
		$act_bl = get_sum_sbi_mill($bln1, $tbl_aktual_ker_bl, $pu);
		$aktual_bi = $act_bi + $act_sdhi;
		$aktual_bl = $act_bl + $act_sdhl;
		if ($aktual_bi == 0 or $budget == 0) {
			$ach_budget = 0;
		} else {
			$ach_budget = $aktual_bi / $budget * 100;
		}

		if ($aktual_bi == 0 or $aktual_bl == 0) {
			$growt_bl = 0;
		} else {
			$growt_bl = (($aktual_bi - $aktual_bl) / $aktual_bl) * 100;
		}

		$budget = str_replace(',', '.', number_format($budget, 0)) . ' Ton';
		$aktual_bi = str_replace(',', '.', number_format($aktual_bi, 0)) . ' Ton';
		$aktual_bl = str_replace(',', '.', number_format($aktual_bl, 0)) . ' Ton';
		$link = 'tbl_mill_palmproduct';
	}

	// MILL CAPACITY
	$bgt_tpha = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Budget' AND b.id_detail='TPHA'  AND $where");

	$bgt = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Budget' AND b.id_detail='TPHT'  AND $where");

	$bgt_thl = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.ket='Budget' AND b.id_detail='TPHT'  AND $where");

	$tbl_budget_tbs_terima_sdhi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Budget' AND b.id_detail='TBSM' AND $where");

	$tbl_budget_tbs_terima_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' and b.id_detail='TBSM' AND $where");

	$tbl_tbs_terima_sdhi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='TBSM' AND $where");

	$tbl_tbs_terima = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='TBSM' AND $where");

	$tbl_tbs_terima_sdhi_thl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='TBSM' AND $where");

	$tbl_tbs_terima_thl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='TBSM' AND $where");

	$tbl_throughput_thi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='TPHB' AND $where");

	$tbl_throughput_thl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='TPHB' AND $where");

	$tbl_budget_tbs_olah_sdhi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Budget' AND b.id_detail='TOLH' AND $where");

	$tbl_budget_tbs_olah_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' and b.id_detail='TOLH' AND $where");

	$tbl_tbs_olah_sdhi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='TOLH' AND $where");

	$tbl_tbs_olah_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='TOLH' AND $where");

	$tbl_tbs_olah_sdhi_thl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='TOLH' AND $where");

	$tbl_tbs_olah_bln_thl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='TOLH' AND $where");

	$tbl_jam_olah = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='JAMO' AND $where");

	$tbl_jam_olah_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='JAMO' AND $where");

	$tbl_jam_olah_thl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='JAMO' AND $where");

	$tbl_jam_olah_bln_thl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='JAMO' AND $where");

	$tbl_hrol = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='HROL' AND $where");

	$tbl_hrol_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='HROL' AND $where");

	$tbl_hrol_thl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='HROL' AND $where");

	$tbl_hrol_bln_thl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='HROL' AND $where");

	$tbl_restan_olah = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='RSOL' AND $where");

	$tbl_restan_olah_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='RSOL' AND $where");

	$tbl_restan_olah_thl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='RSOL' AND $where");

	$tbl_restan_olah_bln_thl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='RSOL' AND $where");


	// MILL QUALITY

	$br = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='CPOK' AND $where");

	$tbl_ffa = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='CPSF' AND $where");

	$tbl_oil_loses = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='CBTT' AND $where");

	$tbl_pk_loses = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='KBTT' AND $where");

	$bc = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='CPOK' AND $where");


	$br_thl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='CPOK' AND $where");

	$tbl_ffa_thl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='CPSF' AND $where");

	$tbl_oil_loses_thl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='CBTT' AND $where");

	$tbl_pk_loses_thl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='KBTT' AND $where");

	$bc_thl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='CPOK' AND $where");


	$tbl_cpo_outspace = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='SOTT' AND $where");

	$tbl_cpo_inspace = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='SINT' AND $where");

	$tbl_kernel = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='KSTT' AND $where");

	$tbl_cpo_outspace_thl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='SOTT' AND $where");

	$tbl_cpo_inspace_thl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='SINT' AND $where");

	$tbl_kernel_thl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='KSTT' AND $where");





	$list = [['type' => 1, 'list' => '▶ Ekstraction'], ['type' => 2, 'list' => '▶ Palm Product'], ['type' => 3, 'list' => '▶ Mill Capacity'], ['type' => 4, 'list' => '▶ Mill Quality'], ['type' => 5, 'list' => '▶ Stock']];
	$data_list = [];
	foreach ($list as $key => $val) {
		$data_list[$key] = ['list' => $val['list']];
		if ($val['type'] == 1) {

			$cpo_sdhi = get_sum_tsdhi_mill($w0, $tbl_aktual_cpo_sdhi, $pu);
			$tbo_sdhi = get_sum_tsdhi_mill($w0, $tbl_tbo_sdhi, $pu);
			$cpo_sdhl = get_sum_tsdhi_mill($w0, $tbl_aktual_cpo_sdhl, $pu);
			$tbo_sdhl = get_sum_tsdhi_mill($w0, $tbl_tbo_sdhl, $pu);

			$ach_budget_oer = ($aktual_oer_bi / $budget_oer) * 100;
			$budget_oer = get_sum_bgt_mill_avarage($tbl_budget_oer, $pu);
			$cpo_thi = get_sum_sbi_mill($bln1, $tbl_aktual_cpo_bi, $pu);
			$tbo_thi = get_sum_sbi_mill($bln1, $tbl_tbo_thi, $pu);

			$cpo_thl = get_sum_sbi_mill($bln1, $tbl_aktual_cpo_bl, $pu);
			$tbo_thl = get_sum_sbi_mill($bln1, $tbl_tbo_thl, $pu);
			if ($cpo_sdhi == 0 or $tbo_sdhi == 0) {
				$aktual_oer_sdhi = 0;
			} else {
				$aktual_oer_sdhi = ($cpo_sdhi / $tbo_sdhi) * 100;
			}
			if ($cpo_thi == 0 or $tbo_thi == 0) {
				$aktual_oer_bi = 0;
			} else {
				$aktual_oer_bi = ($cpo_thi / $tbo_thi) * 100;
			}
			//==========================DIEDIT OLEH FAHRUL
			if (($cpo_sdhi + $cpo_thi) == 0 or ($tbo_sdhi + $tbo_thi) == 0) {
				$aktual_oer_thi = 0;
			} else {
				$aktual_oer_thi = (($cpo_sdhi + $cpo_thi) / ($tbo_sdhi + $tbo_thi)) * 100;
			}
			//$aktual_oer_thi = $aktual_oer_bi + $aktual_oer_sdhi;
			//==========================DIEDIT OLEH FAHRUL			

			if ($cpo_sdhl == 0 or $tbo_sdhl == 0) {
				$aktual_oer_sdhl = 0;
			} else {
				$aktual_oer_sdhl = ($cpo_sdhl / $tbo_sdhl) * 100;
			}
			if ($cpo_thl == 0 or $tbo_thl == 0) {
				$aktual_oer_bl = 0;
			} else {
				$aktual_oer_bl = ($cpo_thl / $tbo_thl) * 100;
			}
			//==========================DIEDIT OLEH FAHRUL
			if (($cpo_sdhl + $cpo_thl) == 0 or ($tbo_sdhl + $tbo_thl) == 0) {
				$aktual_oer_thl = 0;
			} else {
				$aktual_oer_thl = (($cpo_sdhl + $cpo_thl) / ($tbo_sdhl + $tbo_thl)) * 100;
			}
			//$aktual_oer_thl = $aktual_oer_bl + $aktual_oer_sdhl;
			//==========================DIEDIT OLEH FAHRUL

			if ($aktual_oer_thi == 0 or $budget_oer == 0) {
				$ach_oer = 0;
			} else {
				$ach_oer = $aktual_oer_thi / $budget_oer * 100;
			}

			if ($aktual_oer_thi == 0 or $aktual_oer_thl == 0) {
				$growth_oer = 0;
			} else {
				$growth_oer = (($aktual_oer_thi - $aktual_oer_thl) / $aktual_oer_thl) * 100;
			}

			$ker_sdhi = get_sum_tsdhi_mill($w0, $tbl_aktual_ker_sdhi, $pu);
			$tbo_sdhi = get_sum_tsdhi_mill($w0, $tbl_tbo_sdhi, $pu);
			$ker_sdhl = get_sum_tsdhi_mill($w0, $tbl_aktual_ker_sdhl, $pu);
			$tbo_sdhl = get_sum_tsdhi_mill($w0, $tbl_tbo_sdhl, $pu);


			$budget_ker = get_sum_bgt_mill_avarage($tbl_budget_ker, $pu);
			$ker_thi = get_sum_sbi_mill($bln1, $tbl_aktual_ker_bi, $pu);
			$tbo_thi = get_sum_sbi_mill($bln1, $tbl_tbo_thi, $pu);
			$ker_thl = get_sum_sbi_mill($bln1, $tbl_aktual_ker_bl, $pu);
			$tbo_thl = get_sum_sbi_mill($bln1, $tbl_tbo_thl, $pu);

			if ($ker_sdhi == 0 or $tbo_sdhi == 0) {
				$aktual_ker_sdhi = 0;
			} else {
				$aktual_ker_sdhi = ($ker_sdhi / $tbo_sdhi) * 100;
			}
			if ($ker_thi == 0 or $tbo_thi == 0) {
				$aktual_ker_bi = 0;
			} else {
				$aktual_ker_bi = ($ker_thi / $tbo_thi) * 100;
			}
			//==========================DIEDIT OLEH FAHRUL
			if (($ker_sdhi + $ker_thi) == 0 or ($tbo_sdhi + $tbo_thi) == 0) {
				$aktual_ker_thi = 0;
			} else {
				$aktual_ker_thi = (($ker_sdhi + $ker_thi) / ($tbo_sdhi + $tbo_thi)) * 100;
			}
			//$aktual_ker_thi = $aktual_ker_bi + $aktual_ker_sdhi;
			//==========================DIEDIT OLEH FAHRUL				

			if ($ker_sdhl == 0 or $tbo_sdhl == 0) {
				$aktual_ker_sdhl = 0;
			} else {
				$aktual_ker_sdhl = ($ker_sdhl / $tbo_sdhl) * 100;
			}
			if ($ker_thl == 0 or $tbo_thl == 0) {
				$aktual_ker_bl = 0;
			} else {
				$aktual_ker_bl = ($ker_thl / $tbo_thl) * 100;
			}
			//==========================DIEDIT OLEH FAHRUL
			if (($ker_sdhl + $ker_thl) == 0 or ($tbo_sdhl + $tbo_thl) == 0) {
				$aktual_ker_thl = 0;
			} else {
				$aktual_ker_thl = (($ker_sdhl + $ker_thl) / ($tbo_sdhl + $tbo_thl)) * 100;
			}
			//$aktual_ker_thl = $aktual_ker_bl + $aktual_ker_sdhl;
			//==========================DIEDIT OLEH FAHRUL

			if ($aktual_ker_thi == 0 or $budget_ker == 0) {
				$ach_ker = 0;
			} else {
				$ach_ker = $aktual_ker_thi / $budget_ker * 100;
			}

			if ($aktual_ker_thi == 0 or $aktual_ker_thl == 0) {
				$growth_ker = 0;
			} else {
				$growth_ker = (($aktual_ker_thi - $aktual_ker_thl) / $aktual_ker_thl) * 100;
			}
			if ($ach_oer < 90) {
				$ach_color_oer = 'red';
				$text_color_ach_oer = 'white';
			} elseif ($ach_oer > 99) {
				$ach_color_oer = 'lime';
				$text_color_ach_oer = 'black';
			} else {
				$ach_color_oer = 'yellow';
				$text_color_ach_oer = 'black';
			}
			if ($growth_oer < -10) {
				$growth_color_oer = 'red';
				$text_color_growth_oer = 'white';
			} elseif ($growth_oer > 0) {
				$growth_color_oer = 'lime';
				$text_color_growth_oer = 'black';
			} else {
				$growth_color_oer = 'yellow';
				$text_color_growth_oer = 'black';
			}
			if ($ach_ker < 90) {
				$ach_color_ker = 'red';
				$text_color_ach_ker = 'white';
			} elseif ($ach_ker > 99) {
				$ach_color_ker = 'lime';
				$text_color_ach_ker = 'black';
			} else {
				$ach_color_ker = 'yellow';
				$text_color_ach_ker = 'black';
			}
			if ($growth_ker < -10) {
				$growth_color_ker = 'red';
				$text_color_growth_ker = 'white';
			} elseif ($growth_ker > 0) {
				$growth_color_ker = 'lime';
				$text_color_growth_ker = 'black';
			} else {
				$growth_color_ker = 'yellow';
				$text_color_growth_ker = 'black';
			}
			$url_pengolahan = 'pengolahan_pks_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
			$data_list[$key] += ['detail_list' => [
				[
					'nama' => 'OER',
					'sat' => '%',
					'url' => $url_pengolahan . 'tbl_mill_oer',
					'actual1' => number_format($aktual_oer_thl, 2, ',', '.'),
					'actual2' => number_format($aktual_oer_thi, 2, ',', '.'),
					'budget' => number_format($budget_oer, 2, ',', '.'),
					'growth' => number_format($growth_oer, 2, ',', '.'),
					'ach' => number_format($ach_oer, 2, ',', '.'),
					'bgcolor_grw' => $growth_color_oer,
					'color_grw' => $text_color_growth_oer,
					'bgcolor_ach' => $ach_color_oer,
					'color_ach' => $text_color_ach_oer
				],
				[
					'nama' => 'KER',
					'sat' => '%',
					'url' => $url_pengolahan . 'tbl_mill_ker',
					'actual1' => number_format($aktual_ker_thl, 2, ',', '.'),
					'actual2' => number_format($aktual_ker_thi, 2, ',', '.'),
					'budget' => number_format($budget_ker, 2, ',', '.'),
					'growth' => number_format($growth_ker, 2, ',', '.'),
					'ach' => number_format($ach_ker, 2, ',', '.'),
					'bgcolor_grw' => $growth_color_ker,
					'color_grw' => $text_color_growth_ker,
					'bgcolor_ach' => $ach_color_ker,
					'color_ach' => $text_color_ach_ker
				]
			]];
		} elseif ($val['type'] == 2) {
			$act_cpo_sdhi = get_sum_tsdhi_mill($w0, $tbl_aktual_cpo_sdhi, $pu);
			$act_cpo_sdhl = get_sum_tsdhi_mill($w0, $tbl_aktual_cpo_sdhl, $pu);
			$budget_cpo_sdhi = get_sum_tsdhi_mill($w0, $tbl_budget_cpo_sdhi, $pu);
			$budget_cpo_bi = get_sum_sbi_mill($bln1, $tbl_budget_cpo_bln, $pu);
			$budget_cpo = $budget_cpo_bi + $budget_cpo_sdhi;
			$act_cpo_bi = get_sum_sbi_mill($bln1, $tbl_aktual_cpo_bi, $pu);
			$act_cpo_bl = get_sum_sbi_mill($bln1, $tbl_aktual_cpo_bl, $pu);

			$aktual_cpo_thi = $act_cpo_bi + $act_cpo_sdhi;
			$aktual_cpo_thl = $act_cpo_bl + $act_cpo_sdhl;
			if ($aktual_cpo_thi == 0 or $budget_cpo == 0) {
				$ach_cpo = 0;
			} else {
				$ach_cpo = $aktual_cpo_thi / $budget_cpo * 100;
			}

			if ($aktual_cpo_thi == 0 or $aktual_cpo_thl == 0) {
				$growth_cpo = 0;
			} else {
				$growth_cpo = (($aktual_cpo_thi - $aktual_cpo_thl) / $aktual_cpo_thl) * 100;
			}

			$budget_kernel_sdhi = get_sum_tsdhi_mill($w0, $tbl_budget_ker_sdhi, $pu);
			$budget_kernel_bi = get_sum_sbi_mill($bln1, $tbl_budget_ker_bln, $pu);
			$budget_kernel = $budget_kernel_bi + $budget_kernel_sdhi;
			$act_kernel_sdhi = get_sum_tsdhi_mill($w0, $tbl_aktual_ker_sdhi, $pu);
			$act_kernel_sdhl = get_sum_tsdhi_mill($w0, $tbl_aktual_ker_sdhl, $pu);
			$act_kernel_bi = get_sum_sbi_mill($bln1, $tbl_aktual_ker_bi, $pu);
			$act_kernel_bl = get_sum_sbi_mill($bln1, $tbl_aktual_ker_bl, $pu);
			$aktual_kernel_thi = $act_kernel_bi + $act_kernel_sdhi;
			$aktual_kernel_thl = $act_kernel_bl + $act_kernel_sdhl;
			if ($aktual_kernel_thi == 0 or $budget_kernel == 0) {
				$ach_kernel = 0;
			} else {
				$ach_kernel = $aktual_kernel_thi / $budget_kernel * 100;
			}

			if ($aktual_kernel_thi == 0 or $aktual_kernel_thl == 0) {
				$growth_kernel = 0;
			} else {
				$growth_kernel = (($aktual_kernel_thi - $aktual_kernel_thl) / $aktual_kernel_thl) * 100;
			}


			if ($ach_cpo < 90) {
				$ach_color_cpo = 'red';
				$text_color_ach_cpo = 'white';
			} elseif ($ach_cpo > 99) {
				$ach_color_cpo = 'lime';
				$text_color_ach_cpo = 'black';
			} else {
				$ach_color_cpo = 'yellow';
				$text_color_ach_cpo = 'black';
			}
			if ($growth_cpo < -10) {
				$growth_color_cpo = 'red';
				$text_color_growth_cpo = 'white';
			} elseif ($growth_cpo > 0) {
				$growth_color_cpo = 'lime';
				$text_color_growth_cpo = 'black';
			} else {
				$growth_color_cpo = 'yellow';
				$text_color_growth_cpo = 'black';
			}
			if ($ach_kernel < 90) {
				$ach_color_kernel = 'red';
				$text_color_ach_kernel = 'white';
			} elseif ($ach_kernel > 99) {
				$ach_color_kernel = 'lime';
				$text_color_ach_kernel = 'black';
			} else {
				$ach_color_kernel = 'yellow';
				$text_color_ach_kernel = 'black';
			}
			if ($growth_kernel < -10) {
				$growth_color_kernel = 'red';
				$text_color_growth_kernel = 'white';
			} elseif ($growth_kernel > 0) {
				$growth_color_kernel = 'lime';
				$text_color_growth_kernel = 'black';
			} else {
				$growth_color_kernel = 'yellow';
				$text_color_growth_kernel = 'black';
			}
			$url_pengolahan = 'pengolahan_pks_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
			$data_list[$key] += ['detail_list' => [
				[
					'nama' => 'CPO',
					'sat' => 'Ton',
					'url' => $url_pengolahan . 'tbl_mill_palmproduct',
					'actual1' => number_format($aktual_cpo_thl, 0, ',', '.'),
					'actual2' => number_format($aktual_cpo_thi, 0, ',', '.'),
					'budget' => number_format($budget_cpo, 0, ',', '.'),
					'growth' => number_format($growth_cpo, 2, ',', '.'),
					'ach' => number_format($ach_cpo, 2, ',', '.'),
					'bgcolor_grw' => $growth_color_cpo,
					'color_grw' => $text_color_growth_cpo,
					'bgcolor_ach' => $ach_color_cpo,
					'color_ach' => $text_color_ach_cpo
				],
				[
					'nama' => 'Kernel',
					'sat' => 'Ton',
					'url' => $url_pengolahan . 'tbl_mill_palmproduct',
					'actual1' => number_format($aktual_kernel_thl, 0, ',', '.'),
					'actual2' => number_format($aktual_kernel_thi, 0, ',', '.'),
					'budget' => number_format($budget_kernel, 0, ',', '.'),
					'growth' => number_format($growth_kernel, 2, ',', '.'),
					'ach' => number_format($ach_kernel, 2, ',', '.'),
					'bgcolor_grw' => $growth_color_kernel,
					'color_grw' => $text_color_growth_kernel,
					'bgcolor_ach' => $ach_color_kernel,
					'color_ach' => $text_color_ach_kernel
				]
			]];
		} elseif ($val['type'] == 3) {
			if (substr($pu, 0, 3) == 'BGA' or substr($pu, 0, 3) == 'REG' or substr($pu, 0, 3) == 'Are' or substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') {
				$hrt = hol_mill($pu);
			} else {
				$hrt = 1;
			}
			$budget_utilitas = get_sum_bgt_mill_avarage($bgt_tpha, $pu);
			$budget_troughput = get_sum_bgt_mill($bgt, $pu);
			$budget_tph_avg = get_sum_bgt_mill_avarage($bgt, $pu);
			$budget_tph_avg_thl = get_sum_bgt_mill_avarage($bgt_thl, $pu);
			$stot = stot2($rg2, $pu);
			$througput_thi = 0;
			$througput_thl = 0;
			$utilitas_thi = 0;
			$utilitas_thl = 0;


			$u1 = 0;
			$u2 = 0;
			$h1 = 0;
			$h2 = 0;
			$u1_thl = 0;
			$u2_thl = 0;
			$h1_thl = 0;
			$h2_thl = 0;
			foreach ($stot as $atot) {
				$mill = $atot['nama_region'];

				$bgt_tbs_olah_sdhi = get_sum_tsdhi_mill($w0, $tbl_budget_tbs_olah_sdhi, $mill);
				$bgt_tbs_olah_sbi = sum_sbi_mill($bln1, $tbl_budget_tbs_olah_bln, $mill);
				$budget_tbs_olah += $bgt_tbs_olah_sbi + $bgt_tbs_olah_sdhi;

				$tbs_olah_sdhi = get_sum_tsdhi_mill($w0, $tbl_tbs_olah_sdhi, $mill);
				$tbs_olah_sbi = sum_sbi_mill($bln1, $tbl_tbs_olah_bln, $mill);
				$tbs_olah_thi += $tbs_olah_sbi + $tbs_olah_sdhi;
				$tbs_olah_sdhi_thl = get_sum_tsdhi_mill($w0, $tbl_tbs_olah_sdhi_thl, $mill);
				$tbs_olah_sbi_thl = sum_sbi_mill($bln1, $tbl_tbs_olah_bln_thl, $mill);
				$tbs_olah_thl += $tbs_olah_sbi_thl + $tbs_olah_sdhi_thl;
				$th = get_esum_hi_mill($ptg1, $tbl_throughput_thi, $mill);
				$througput_thi += $th;
				$th2 = get_esum_hi_mill($ptg1, $tbl_throughput_thl, $mill);
				$througput_thl += $th2;
			}

			$utl_hi = get_sum_tsdhi_mill_avg($w0, $tbl_tbs_olah_sdhi, $pu);
			$utl_bln = get_sum_sbi_mill_avg($bln1, $tbl_tbs_olah_bln, $pu);
			$hrol_hi = get_sum_tsdhi_mill_avg($w0, $tbl_hrol, $pu);
			$hrol_bln = get_sum_sbi_mill_avg($bln1, $tbl_hrol_bln, $pu);

			$x = $utl_hi + $utl_bln;
			$y = $hrol_hi + $hrol_bln;
			if ($x == 0 or $y == 0 or $budget_tph_avg == 0) {
				$utilitas_thi = 0;
			} else {
				$utilitas_thi = ($x / (20 * $y * $budget_tph_avg)) * 100;
			}

			$utl_hi_thl = get_sum_tsdhi_mill_avg($w0, $tbl_tbs_olah_sdhi_thl, $pu);
			$utl_bln_thl = get_sum_sbi_mill_avg($bln1, $tbl_tbs_olah_bln_thl, $pu);
			$hrol_hi_thl = get_sum_tsdhi_mill_avg($w0, $tbl_hrol_thl, $pu);
			$hrol_bln_thl = get_sum_sbi_mill_avg($bln1, $tbl_hrol_bln_thl, $pu);

			$x = $utl_hi_thl + $utl_bln_thl;
			$y = $hrol_hi_thl + $hrol_bln_thl;
			if ($x == 0 or $y == 0 or $budget_tph_avg_thl == 0) {
				$utilitas_thl = 0;
			} else {
				$utilitas_thl = ($x / (20 * $y * $budget_tph_avg_thl)) * 100;
			}

			if ($througput_thi == 0 or $budget_troughput == 0) {
				$ach_througput = 0;
			} else {
				$ach_througput = $througput_thi / $budget_troughput * 100;
			}
			if ($througput_thi == 0 or $througput_thl == 0) {
				$growth_througput = 0;
			} else {
				$growth_througput = (($througput_thi - $througput_thl) / $througput_thl) * 100;
			}

			if ($utilitas_thi == 0 or $budget_utilitas == 0) {
				$ach_utilitas = 0;
			} else {
				$ach_utilitas = $utilitas_thi / $budget_utilitas * 100;
			}
			if ($utilitas_thi == 0 or $utilitas_thl == 0) {
				$growth_utilitas = 0;
			} else {
				$growth_utilitas = (($utilitas_thi - $utilitas_thl) / $utilitas_thl) * 100;
			}
			$bgt_tbs_terima_sdhi = get_sum_tsdhi_mill($w0, $tbl_budget_tbs_terima_sdhi, $pu);
			$bgt_tbs_terima_sbi = get_sum_sbi_mill($bln1, $tbl_budget_tbs_terima_bln, $pu);
			$budget_tbs_terima = $bgt_tbs_terima_sbi + $bgt_tbs_terima_sdhi;

			$tbs_terima_sdhi = get_sum_tsdhi_mill($w0, $tbl_tbs_terima_sdhi, $pu);
			$tbs_terima_sbi = get_sum_sbi_mill($bln1, $tbl_tbs_terima, $pu);
			$tbs_terima_sdhi_thl = get_sum_tsdhi_mill($w0, $tbl_tbs_terima_sdhi_thl, $pu);
			$tbs_terima_sbi_thl = get_sum_sbi_mill($bln1, $tbl_tbs_terima_thl, $pu);
			$tbs_terima_thi = $tbs_terima_sbi + $tbs_terima_sdhi;
			$tbs_terima_thl = $tbs_terima_sbi_thl + $tbs_terima_sdhi_thl;

			$ach_tbs_terima = ach($tbs_terima_thi, $budget_tbs_terima);
			$growth_tbs_terima = growth($tbs_terima_thi, $tbs_terima_thl);

			$ach_tbs_olah = ach($tbs_olah_thi, $budget_tbs_olah);
			$growth_tbs_olah = growth($tbs_olah_thi, $tbs_olah_thl);

			$restan_sdhi = get_sum_tsdhi_mill($w0, $tbl_restan_olah, $pu);
			$restan_sbi = get_sum_sbi_mill($bln1, $tbl_restan_olah_bln, $pu);
			$restan_olah_thi = $restan_sbi + $restan_sdhi;
			$restan_sdhi_thl = get_sum_tsdhi_mill($w0, $tbl_restan_olah_thl, $pu);
			$restan_sbi_thl = get_sum_sbi_mill($bln1, $tbl_restan_olah_bln_thl, $pu);
			$restan_olah_thl = $restan_sbi_thl + $restan_sdhi_thl;

			$budget_restan = $budget_troughput * 5;

			$ach_restan = ach($restan_olah_thi, $budget_restan);
			$growth_restan_olah = growth($restan_olah_thi, $restan_olah_thl);

			if ($ach_tbs_terima < 90) {
				$ach_color_tbs_terima = 'red';
				$text_color_ach_tbs_terima = 'white';
			} elseif ($ach_tbs_terima > 99) {
				$ach_color_tbs_terima = 'lime';
				$text_color_ach_tbs_terima = 'black';
			} else {
				$ach_color_tbs_terima = 'yellow';
				$text_color_ach_tbs_terima = 'black';
			}
			if ($growth_tbs_terima < -10) {
				$growth_color_tbs_terima = 'red';
				$text_color_growth_tbs_terima = 'white';
			} elseif ($growth_tbs_terima > 0) {
				$growth_color_tbs_terima = 'lime';
				$text_color_growth_tbs_terima = 'black';
			} else {
				$growth_color_tbs_terima = 'yellow';
				$text_color_growth_tbs_terima = 'black';
			}

			if ($ach_tbs_olah < 90) {
				$ach_color_tbs_olah = 'red';
				$text_color_ach_tbs_olah = 'white';
			} elseif ($ach_tbs_olah > 99) {
				$ach_color_tbs_olah = 'lime';
				$text_color_ach_tbs_olah = 'black';
			} else {
				$ach_color_tbs_olah = 'yellow';
				$text_color_ach_tbs_olah = 'black';
			}
			if ($growth_tbs_olah < -10) {
				$growth_color_tbs_olah = 'red';
				$text_color_growth_tbs_olah = 'white';
			} elseif ($growth_tbs_olah > 0) {
				$growth_color_tbs_olah = 'lime';
				$text_color_growth_tbs_olah = 'black';
			} else {
				$growth_color_tbs_olah = 'yellow';
				$text_color_growth_tbs_olah = 'black';
			}

			if ($ach_througput < 90) {
				$ach_color_througput = 'red';
				$text_color_ach_througput = 'white';
			} elseif ($ach_througput > 99) {
				$ach_color_througput = 'lime';
				$text_color_ach_througput = 'black';
			} else {
				$ach_color_througput = 'yellow';
				$text_color_ach_througput = 'black';
			}
			if ($growth_througput < -10) {
				$growth_color_througput = 'red';
				$text_color_growth_througput = 'white';
			} elseif ($growth_througput > 0) {
				$growth_color_througput = 'lime';
				$text_color_growth_througput = 'black';
			} else {
				$growth_color_througput = 'yellow';
				$text_color_growth_througput = 'black';
			}

			if ($ach_utilitas < 90) {
				$ach_color_utilitas = 'red';
				$text_color_ach_utilitas = 'white';
			} elseif ($ach_utilitas > 99) {
				$ach_color_utilitas = 'lime';
				$text_color_ach_utilitas = 'black';
			} else {
				$ach_color_utilitas = 'yellow';
				$text_color_ach_utilitas = 'black';
			}
			if ($growth_utilitas < -10) {
				$growth_color_utilitas = 'red';
				$text_color_growth_utilitas = 'white';
			} elseif ($growth_utilitas > 0) {
				$growth_color_utilitas = 'lime';
				$text_color_growth_utilitas = 'black';
			} else {
				$growth_color_utilitas = 'yellow';
				$text_color_growth_utilitas = 'black';
			}
			if ($ach_restan < 90) {
				$ach_color_restan = 'red';
				$text_color_ach_restan = 'white';
			} elseif ($ach_restan > 99) {
				$ach_color_restan = 'lime';
				$text_color_ach_restan = 'black';
			} else {
				$ach_color_restan = 'yellow';
				$text_color_ach_restan = 'black';
			}

			if ($growth_restan_olah < -10) {
				$growth_color_restan_olah = 'red';
				$text_color_growth_restan_olah = 'white';
			} elseif ($growth_restan_olah > 0) {
				$growth_color_restan_olah = 'lime';
				$text_color_growth_restan_olah = 'black';
			} else {
				$growth_color_restan_olah = 'yellow';
				$text_color_growth_restan_olah = 'black';
			}

			$url_pengolahan = 'pengolahan_pks_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
			$data_list[$key] += ['detail_list' => [
				[
					'nama' => 'TBS Terima',
					'sat' => 'Ton',
					'url' => $url_pengolahan . 'mill_process1',
					'actual1' => number_format($tbs_terima_thl, 0, ',', '.'),
					'actual2' => number_format($tbs_terima_thi, 0, ',', '.'),
					'budget' => number_format($budget_tbs_terima, 0, ',', '.'),
					'growth' => number_format($growth_tbs_terima, 2, ',', '.'),
					'ach' => number_format($ach_tbs_terima, 2, ',', '.'),
					'bgcolor_grw' => $growth_color_tbs_terima,
					'color_grw' => $text_color_growth_tbs_terima,
					'bgcolor_ach' => $ach_color_tbs_terima,
					'color_ach' => $text_color_ach_tbs_terima
				],
				[
					'nama' => 'TBS Olah',
					'sat' => 'Ton',
					'url' => $url_pengolahan . 'mill_process1',
					'actual1' => number_format($tbs_olah_thl, 0, ',', '.'),
					'actual2' => number_format($tbs_olah_thi, 0, ',', '.'),
					'budget' => number_format($budget_tbs_olah, 0, ',', '.'),
					'growth' => number_format($growth_tbs_olah, 2, ',', '.'),
					'ach' => number_format($ach_tbs_olah, 2, ',', '.'),
					'bgcolor_grw' => $growth_color_tbs_olah,
					'color_grw' => $text_color_growth_tbs_olah,
					'bgcolor_ach' => $ach_color_tbs_olah,
					'color_ach' => $text_color_ach_tbs_olah
				],
				[
					'nama' => 'Throughput',
					'sat' => 'Tph',
					'url' => $url_pengolahan . 'tbl_mill_process',
					'actual1' => number_format($througput_thl, 0, ',', '.'),
					'actual2' => number_format($througput_thi, 0, ',', '.'),
					'budget' => number_format($budget_troughput, 0, ',', '.'),
					'growth' => number_format($growth_througput, 2, ',', '.'),
					'ach' => number_format($ach_througput, 2, ',', '.'),
					'bgcolor_grw' => $growth_color_througput,
					'color_grw' => $text_color_growth_througput,
					'bgcolor_ach' => $ach_color_througput,
					'color_ach' => $text_color_ach_througput
				],
				[
					'nama' => 'Utilitas',
					'sat' => '%',
					'url' => $url_pengolahan . 'tbl_mill_process',
					'actual1' => number_format($utilitas_thl, 2, ',', '.'),
					'actual2' => number_format($utilitas_thi, 2, ',', '.'),
					'budget' => number_format($budget_utilitas, 2, ',', '.'),
					'growth' => number_format($growth_utilitas, 2, ',', '.'),
					'ach' => number_format($ach_utilitas, 2, ',', '.'),
					'bgcolor_grw' => $growth_color_utilitas,
					'color_grw' => $text_color_growth_utilitas,
					'bgcolor_ach' => $ach_color_utilitas,
					'color_ach' => $text_color_ach_utilitas
				],
				[
					'nama' => 'Restan Olah',
					'sat' => 'Ton',
					'url' => $url_pengolahan . 'mill_process1',
					'actual1' => number_format($restan_olah_thl, 0, ',', '.'),
					'actual2' => number_format($restan_olah_thi, 0, ',', '.'),
					'budget' => number_format($budget_restan, 0, ',', '.'),
					'growth' => number_format($growth_restan_olah, 2, ',', '.'),
					'ach' => number_format($ach_restan, 0, ',', '.'),
					'bgcolor_grw' => $growth_color_restan_olah,
					'color_grw' => $text_color_growth_restan_olah,
					'bgcolor_ach' => $ach_color_restan,
					'color_ach' => $text_color_ach_restan
				],
			]];
		} elseif ($val['type'] == 4) {
			$budget_ffa = 3.5;
			$budget_oil_loses = 1.3;
			$budget_pk_loses = 0.2;

			$length = count($stot) - 1;
			foreach ($stot as $long => $atot) {
				$mill = $atot['nama_region'];
				$cposd = sum_tsdhi_mill($w0, $br, $mill);
				$cposl = sum_sbi_mill($bln1, $bc, $mill);
				$cposd_thl = sum_tsdhi_mill($w0, $br_thl, $mill);
				$cposl_thl = sum_sbi_mill($bln1, $bc_thl, $mill);

				$a = get_sum_hi_mill($ptg1, $tbl_ffa, $mill);
				$x1 += ($cposd + $cposl) * $a;
				$a_thl = get_sum_hi_mill($ptg1, $tbl_ffa_thl, $mill);
				$x1_thl += ($cposd_thl + $cposl_thl) * $a_thl;

				// $b = get_sum_hi_mill($ptg1, $tbl_oil_loses, $mill);
				// $x2 += ($cposd + $cposl) * $b;
				// $b_thl = get_sum_hi_mill($ptg1, $tbl_oil_loses_thl, $mill);
				// $x2_thl += ($cposd_thl + $cposl_thl) * $b_thl;

				$c = get_sum_hi_mill($ptg1, $tbl_pk_loses, $mill);
				$x3 += ($cposd + $cposl) * $c;
				$c_thl = get_sum_hi_mill($ptg1, $tbl_pk_loses_thl, $mill);
				$x3_thl += ($cposd_thl + $cposl_thl) * $c_thl;
			}
			$cposd = get_sum_tsdhi_mill($w0, $br, $pu);
			$cposl = get_sum_sbi_mill($bln1, $bc, $pu);
			$cposd_thl = get_sum_tsdhi_mill($w0, $br_thl, $pu);
			$cposl_thl = get_sum_sbi_mill($bln1, $bc_thl, $pu);

			$cpsumb = $cposd + $cposl;


			$oil_loses_thi = get_esum_hi_mill_avg($ptg1, $tbl_oil_loses, $pu);
			$oil_loses_thl = get_esum_hi_mill_avg($ptg1, $tbl_oil_loses_thl, $pu);


			if ($x1 == 0 or $cpsumb == 0) {
				$ffa_thi = 0;
			} else {
				$ffa_thi = $x1 / $cpsumb;
			}
			// if ($x2 == 0 or $cpsumb == 0) {
			// 	$oil_loses_thi = 0;
			// } else {
			// 	$oil_loses_thi = $x2 / $cpsumb;
			// }
			if ($x3 == 0 or $cpsumb == 0) {
				$pk_loses_thi = 0;
			} else {
				$pk_loses_thi = $x3 / $cpsumb;
			}

			$cpsumb_thl = $cposd_thl + $cposl_thl;
			if ($x1_thl == 0 or $cpsumb_thl == 0) {
				$ffa_thl = 0;
			} else {
				$ffa_thl = $x1_thl / $cpsumb_thl;
			}
			// if ($x2_thl == 0 or $cpsumb_thl == 0) {
			// 	$oil_loses_thl = 0;
			// } else {
			// 	$oil_loses_thl = $x2_thl / $cpsumb_thl;
			// }
			if ($x3_thl == 0 or $cpsumb_thl == 0) {
				$pk_loses_thl = 0;
			} else {
				$pk_loses_thl = $x3_thl / $cpsumb_thl;
			}

			if ($ffa_thi == 0 or $budget_ffa == 0) {
				$ach_ffa = 0;
			} else {
				$ach_ffa = $ffa_thi / $budget_ffa * 100;
			}
			if ($ffa_thi == 0 or $ffa_thl == 0) {
				$growth_ffa = 0;
			} else {
				$growth_ffa = (($ffa_thi - $ffa_thl) / $ffa_thl) * 100;
			}

			if ($oil_loses_thi == 0 or $budget_oil_loses == 0) {
				$ach_oil_loses = 0;
			} else {
				$ach_oil_loses = $oil_loses_thi / $budget_oil_loses * 100;
			}
			if ($oil_loses_thi == 0 or $oil_loses_thl == 0) {
				$growth_oil_loses = 0;
			} else {
				$growth_oil_loses = (($oil_loses_thi - $oil_loses_thl) / $oil_loses_thl) * 100;
			}

			if ($pk_loses_thi == 0 or $budget_pk_loses == 0) {
				$ach_pk_loses = 0;
			} else {
				$ach_pk_loses = $pk_loses_thi / $budget_pk_loses * 100;
			}
			if ($pk_loses_thi == 0 or $pk_loses_thl == 0) {
				$growth_pk_loses = 0;
			} else {
				$growth_pk_loses = (($pk_loses_thi - $pk_loses_thl) / $pk_loses_thl) * 100;
			}

			if ($ach_ffa < 90) {
				$ach_color_ffa = 'lime';
				$text_color_ach_ffa = 'black';
			} elseif ($ach_ffa > 99) {
				$ach_color_ffa = 'red';
				$text_color_ach_ffa = 'white';
			} else {
				$ach_color_ffa = 'yellow';
				$text_color_ach_ffa = 'black';
			}
			if ($growth_ffa < -10) {
				$growth_color_ffa = 'lime';
				$text_color_growth_ffa = 'black';
			} elseif ($growth_ffa > 0) {
				$growth_color_ffa = 'red';
				$text_color_growth_ffa = 'white';
			} else {
				$growth_color_ffa = 'yellow';
				$text_color_growth_ffa = 'black';
			}

			if ($ach_oil_loses < 90) {
				$ach_color_oil_loses = 'lime';
				$text_color_ach_oil_loses = 'black';
			} elseif ($ach_oil_loses > 99) {
				$ach_color_oil_loses = 'red';
				$text_color_ach_oil_loses = 'white';
			} else {
				$ach_color_oil_loses = 'yellow';
				$text_color_ach_oil_loses = 'black';
			}
			if ($growth_oil_loses < -10) {
				$growth_color_oil_loses = 'lime';
				$text_color_growth_oil_loses = 'black';
			} elseif ($growth_oil_loses > 0) {
				$growth_color_oil_loses = 'red';
				$text_color_growth_oil_loses = 'white';
			} else {
				$growth_color_oil_loses = 'yellow';
				$text_color_growth_oil_loses = 'black';
			}

			if ($ach_pk_loses < 90) {
				$ach_color_pk_loses = 'lime';
				$text_color_ach_pk_loses = 'black';
			} elseif ($ach_pk_loses > 99) {
				$ach_color_pk_loses = 'red';
				$text_color_ach_pk_loses = 'white';
			} else {
				$ach_color_pk_loses = 'yellow';
				$text_color_ach_pk_loses = 'black';
			}
			if ($growth_pk_loses < -10) {
				$growth_color_pk_loses = 'lime';
				$text_color_growth_pk_loses = 'black';
			} elseif ($growth_pk_loses > 0) {
				$growth_color_pk_loses = 'red';
				$text_color_growth_pk_loses = 'white';
			} else {
				$growth_color_pk_loses = 'yellow';
				$text_color_growth_pk_loses = 'black';
			}

			$url_pengolahan = 'pengolahan_pks_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
			$data_list[$key] += ['detail_list' => [
				[
					'nama' => 'FFA',
					'sat' => '%',
					'url' => $url_pengolahan . 'tbl_mill_ffa',
					'actual1' => number_format($ffa_thl, 2, ',', '.'),
					'actual2' => number_format($ffa_thi, 2, ',', '.'),
					'budget' => number_format($budget_ffa, 2, ',', '.'),
					'growth' => number_format($growth_ffa, 2, ',', '.'),
					'ach' => number_format($ach_ffa, 2, ',', '.'),
					'bgcolor_grw' => $growth_color_ffa,
					'color_grw' => $text_color_growth_ffa,
					'bgcolor_ach' => $ach_color_ffa,
					'color_ach' => $text_color_ach_ffa
				],
				[
					'nama' => 'Oil Losses',
					'sat' => '%',
					'url' => $url_pengolahan . 'tbl_mill_cpolosess',
					'actual1' => number_format($oil_loses_thl, 2, ',', '.'),
					'actual2' => number_format($oil_loses_thi, 2, ',', '.'),
					'budget' => number_format($budget_oil_loses, 2, ',', '.'),
					'growth' => number_format($growth_oil_loses, 2, ',', '.'),
					'ach' => number_format($ach_oil_loses, 2, ',', '.'),
					'bgcolor_grw' => $growth_color_oil_loses,
					'color_grw' => $text_color_growth_oil_loses,
					'bgcolor_ach' => $ach_color_oil_loses,
					'color_ach' => $text_color_ach_oil_loses
				],
				[
					'nama' => 'Kernel Losses',
					'sat' => '%',
					'url' => $url_pengolahan . 'tbl_mill_kerlosess',
					'actual1' => number_format($pk_loses_thl, 2, ',', '.'),
					'actual2' => number_format($pk_loses_thi, 2, ',', '.'),
					'budget' => number_format($budget_pk_loses, 2, ',', '.'),
					'growth' => number_format($growth_pk_loses, 2, ',', '.'),
					'ach' => number_format($ach_pk_loses, 2, ',', '.'),
					'bgcolor_grw' => $growth_color_pk_loses,
					'color_grw' => $text_color_growth_pk_loses,
					'bgcolor_ach' => $ach_color_pk_loses,
					'color_ach' => $text_color_ach_pk_loses
				],
			]];
		} elseif ($val['type'] == 5) {
			$cpo_outspace_thi = get_sum_hi_mill($ptg1, $tbl_cpo_outspace, $pu);
			$cpo_inspace_thi = get_sum_hi_mill($ptg1, $tbl_cpo_inspace, $pu);
			$stock_cpo_thi = $cpo_inspace_thi + $cpo_outspace_thi;
			$stock_kernel_thi = get_sum_hi_mill($ptg1, $tbl_kernel, $pu);

			$cpo_outspace_thl = get_sum_hi_mill($ptg1, $tbl_cpo_outspace_thl, $pu);
			$cpo_inspace_thl = get_sum_hi_mill($ptg1, $tbl_cpo_inspace_thl, $pu);
			$stock_cpo_thl = $cpo_inspace_thl + $cpo_outspace_thl;
			$stock_kernel_thl = get_sum_hi_mill($ptg1, $tbl_kernel_thl, $pu);

			// if ($stock_cpo_thi == 0 or $stock_cpo_thl == 0) {
			// 	$growth_stock_cpo = 0;
			// } else {
			// 	$growth_stock_cpo = (($stock_cpo_thi - $stock_cpo_thl) / $stock_cpo_thl) * 100;
			// }
			// if ($cpo_outspace_thi == 0 or $cpo_outspace_thl == 0) {
			// 	$growth_outspace = 0;
			// } else {
			// 	$growth_outspace = (($cpo_outspace_thi - $cpo_outspace_thl) / $cpo_outspace_thl) * 100;
			// }
			// if ($stock_kernel_thi == 0 or $stock_kernel_thl == 0) {
			// 	$growth_stock_kernel = 0;
			// } else {
			// 	$growth_stock_kernel = (($stock_kernel_thi - $stock_kernel_thl) / $stock_kernel_thl) * 100;
			// }

			// if ($growth_stock_cpo < -10) {
			// 	$growth_color_stock_cpo = 'red';
			// 	$text_color_growth_stock_cpo = 'white';
			// } elseif ($growth_stock_cpo > 0) {
			// 	$growth_color_stock_cpo = 'lime';
			// 	$text_color_growth_stock_cpo = 'black';
			// } else {
			// 	$growth_color_stock_cpo = 'yellow';
			// 	$text_color_growth_stock_cpo = 'black';
			// }

			// if ($growth_outspace < -10) {
			// 	$growth_color_outspace = 'red';
			// 	$text_color_growth_outspace = 'white';
			// } elseif ($growth_outspace > 0) {
			// 	$growth_color_outspace = 'lime';
			// 	$text_color_growth_outspace = 'black';
			// } else {
			// 	$growth_color_outspace = 'yellow';
			// 	$text_color_growth_outspace = 'black';
			// }
			// if ($growth_stock_kernel < -10) {
			// 	$growth_color_stock_kernel = 'red';
			// 	$text_color_growth_stock_kernel = 'white';
			// } elseif ($growth_stock_kernel > 0) {
			// 	$growth_color_stock_kernel = 'lime';
			// 	$text_color_growth_stock_kernel = 'black';
			// } else {
			// 	$growth_color_stock_kernel = 'yellow';
			// 	$text_color_growth_stock_kernel = 'black';
			// }

			$url_pengolahan = 'pengolahan_pks_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
			$data_list[$key] += ['detail_list' => [
				[
					'nama' => 'CPO',
					'sat' => 'Ton',
					'url' => $url_pengolahan . 'tbl_mill_stock',
					// 'actual1' => number_format($stock_cpo_thl, 0, ',', '.'),
					'actual1' => '',
					'actual2' => number_format($stock_cpo_thi, 0, ',', '.'),
					'budget' => '',
					// 'growth' => number_format($growth_stock_cpo, 2, ',', '.'),
					'growth' => '',
					'ach' => '',
					'bgcolor_grw' => $growth_color_stock_cpo,
					'color_grw' => $text_color_growth_stock_cpo,
					'bgcolor_ach' => $ach_color_stock_cpo,
					'color_ach' => $text_color_ach_stock_cpo
				],
				[
					'nama' => 'CPO Outspace',
					'sat' => 'Ton',
					'url' => $url_pengolahan . 'tbl_mill_stock',
					// 'actual1' => number_format($cpo_outspace_thl, 0, ',', '.'),
					'actual1' => '',
					'actual2' => number_format($cpo_outspace_thi, 0, ',', '.'),
					'budget' => '',
					// 'growth' => number_format($growth_outspace, 2, ',', '.'),
					'growth' => '',
					'ach' => '',
					'bgcolor_grw' => $growth_color_outspace,
					'color_grw' => $text_color_growth_outspace,
					'bgcolor_ach' => $ach_color_outspace,
					'color_ach' => $text_color_ach_outspace
				],
				[
					'nama' => 'Kernel',
					'sat' => 'Ton',
					'url' => $url_pengolahan . 'tbl_mill_stock',
					// 'actual1' => number_format($stock_kernel_thl, 0, ',', '.'),
					'actual1' => '',
					'actual2' => number_format($stock_kernel_thi, 0, ',', '.'),
					'budget' => '',
					// 'growth' => number_format($growth_stock_kernel, 2, ',', '.'),
					'growth' => '',
					'ach' => '',
					'bgcolor_grw' => $growth_color_stock_kernel,
					'color_grw' => $text_color_growth_stock_kernel,
					'bgcolor_ach' => $ach_color_stock_kernel,
					'color_ach' => $text_color_ach_stock_kernel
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
				<div id="grafik_mill3"></div>
			</div>
		</div>
		<div class="row condensed">
			<div class="col-md-6 text-center mb-3">

				<div class="chart-item fw-bold">
					<div style="flex:1;text-align:left;">Budget <?= $thn1 ?></div><span><span class="dot">: <?= $budget ?></span></span>
				</div>
				<div class="chart-item fw-bold">
					<a target="_blank" href="<?= $url_pengolahan . $link ?>" style="flex:1;text-align:left;">Aktual <?= $thn1 ?></a><span><span class="dot">: <?= $aktual_bi ?></span></span>
				</div>
				<div class="chart-item fw-bold">
					<div style="flex:1;text-align:left;">Aktual <?= $thn1 - 1 ?></div><span><span class="dot">: <?= $aktual_bl ?></span></span>
				</div>
			</div>
			<div class="col-md-6">
				<span>Performance sd Bulan ini</span>
				<div class="d-flex justify-content-between text-center mt-2 mb-2 row">
					<div class="col-6">
						<h4 class="fw-bold p-1" style="background-color:<?= $ach_color ?>;color:<?= $text_color_ach ?>"><?= number_format($ach_budget, 1, ',', '.'); ?>%</h4>
						<span>Ach Budget</span>
					</div>
					<div class="col-6">
						<h4 class="fw-bold p-1" style="background-color:<?= $growt_color ?>;color:<?= $text_color_growt ?>"><?= number_format($growt_bl, 1, ',', '.'); ?>%</h4>
						<span>Growth TL</span>
					</div>
				</div>
			</div>
		</div>
		<div class="row">
			<span class="fw-bold text-primary" style="font-size: 18px;">Performance sd Bulan ini</span>
			<div class="table-responsive">
				<table id="example" class="table-hover table-bordered" width="100%">
					<thead style="background-color:#ab4bdb;">
						<tr class="text-white">
							<th class="py-3" style="vertical-align:middle;text-align:center">Uraian</th>
							<th class="" style="vertical-align:middle;text-align:center">Sat</th>
							<th style="vertical-align:middle;text-align:center">Aktual <br><?= $thn2 ?></th>
							<th style="vertical-align:middle;text-align:center">Aktual <br><?= $thn1 ?></th>
							<th style="vertical-align:middle;text-align:center">Budget <br><?= $thn1 ?></th>
							<th style="vertical-align:middle;text-align:center">Growth <br>(%)</th>
							<th style="vertical-align:middle;text-align:center">Ach <br>(%)</th>
						</tr>
					</thead>
					<tbody>
						<?php
						foreach ($data_list as $row) {
						?>
							<tr>
								<td class="fw-bold" style="vertical-align:middle;text-align:left;" colspan="7"><span><?= $row['list'] ?>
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
									<td style="vertical-align:middle;text-align:right;"><?= $r['actual1'] ?></td>
									<td style="vertical-align:middle;text-align:right;"><?= $r['actual2'] ?></td>
									<td style="vertical-align:middle;text-align:right;"><?= $r['budget'] ?></td>
									<td class="fw-bold" style="vertical-align:middle;text-align:right;color:<?= $r['color_grw'] ?>;background-color:<?= $r['bgcolor_grw'] ?>"><?= $r['growth'] ?></td>
									<td class="fw-bold" style="vertical-align:middle;text-align:right;color:<?= $r['color_ach'] ?>;background-color:<?= $r['bgcolor_ach'] ?>"><?= $r['ach'] ?></td>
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
	$mg = date('Y-01-01', strtotime($pi));
	$tgl_awal = date('Y-m-01', strtotime($mg));
	$tgl_ahir = date('Y-12-31', strtotime($pi));

	$month = date('m', strtotime($pi));
	if (substr($month, 0, 1) == 0) {
		$bulan_aktiv = substr($month, 1);
	} else {
		$bulan_aktiv = $month;
	}
	$interval = DateInterval::createFromDateString('1 month'); // Interval 1 bulan
	$period = new DatePeriod(new DateTime($tgl_awal), $interval, new DateTime($tgl_ahir));

	$lap_mill = $_GET['lap_mill'];
	if ($lap_mill == 'oer') {
		$tbl_budget = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Budget' AND b.id_detail='OER1'  AND $where");

		$tbl_aktual_sdhi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='CPOK' AND $where");
		$tbl_tbo_sdhi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='TOLH' AND $where");

		$tbl_aktual_bi = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='CPOK' AND $where");

		$tbl_tbo_bi = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='TOLH' AND $where");

		$tbl_aktual_bl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='CPOK' AND $where");

		$tbl_tbo_bl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='TOLH' AND $where");
	} elseif ($lap_mill == 'ker') {
		$tbl_budget = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Budget' AND b.id_detail='KER1'  AND $where");

		$tbl_aktual_sdhi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='KRNL' AND $where");

		$tbl_tbo_sdhi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='TOLH' AND $where");

		$tbl_aktual_bi = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='KRNL' AND $where");

		$tbl_tbo_bi = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='TOLH' AND $where");

		$tbl_aktual_bl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='KRNL' AND $where");

		$tbl_tbo_bl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='TOLH' AND $where");
	} elseif ($lap_mill == 'cpo') {
		$tbl_aktual_sdhi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='CPOK' AND $where");

		$tbl_aktual_bi = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='CPOK' AND $where");

		$tbl_aktual_bl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='CPOK' AND $where");

		$tbl_budget = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' and b.id_detail='CPOK' AND $where");
	} else {
		$tbl_aktual_sdhi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='KRNL' AND $where");

		$tbl_aktual_bi = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='KRNL' AND $where");

		$tbl_aktual_bl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='KRNL' AND $where");

		$tbl_budget = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' and b.id_detail='KRNL' AND $where");
	}

	$internal = array();
	$length = iterator_count($period) - 1;
	foreach ($period as $key => $date) {
		$tgl = $date->format("d");
		$bln = $date->format("m");
		$th1 = $date->format("Y");
		$th2 = $date->format("Y") - 1;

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
			$bi = 'b' . $bl1;
		}
		$bln2 = date('m', strtotime('-1 month', strtotime($pi)));
		if (substr($bln2, 0, 1) == 0) {
			$bl2 = substr($bln2, 1);
			$bl = 'b' . $bl2;
		} else {
			$bl2 = $bln2;
			$bl = 'b' . $bl2;
		}

		$lap_mill = $_GET['lap_mill'];
		if ($lap_mill == 'oer') {
			if ($key + 1 == $bulan_aktiv) {
				$cpo_sdhi = get_sum_tsdhi_mill($w0, $tbl_aktual_sdhi, $pu);
				$tbo_sdhi = get_sum_tsdhi_mill($w0, $tbl_tbo_sdhi, $pu);
				$budget = get_sum_bgt_mill_avarage($tbl_budget, $pu);
				$cpo_bl = get_bi_bl($bi, $tbl_aktual_bl, $pu);
				$tbo_bl = get_bi_bl($bi, $tbl_tbo_bl, $pu);
				if ($cpo_sdhi == 0 or $tbo_sdhi == 0) {
					$act = 0;
				} else {
					$act = ($cpo_sdhi / $tbo_sdhi) * 100;
				}
				if ($cpo_bl == 0 or $tbo_bl == 0) {
					$act2 = 0;
				} else {
					$act2 = ($cpo_bl / $tbo_bl) * 100;
				}
				$bgtint =  round($budget, 2);
				$actint = round($act, 2);
				$actint2 = round($act2, 2);
			} else {
				$budget = get_sum_bgt_mill_avarage($tbl_budget, $pu);
				$cpo_bi = get_bi_bl($bi, $tbl_aktual_bi, $pu);
				$tbo_bi = get_bi_bl($bi, $tbl_tbo_bi, $pu);

				$cpo_bl = get_bi_bl($bi, $tbl_aktual_bl, $pu);
				$tbo_bl = get_bi_bl($bi, $tbl_tbo_bl, $pu);

				if ($cpo_bi == 0 or $tbo_bi == 0) {
					$act = 0;
				} else {
					$act = ($cpo_bi / $tbo_bi) * 100;
				}

				if ($cpo_bl == 0 or $tbo_bl == 0) {
					$act2 = 0;
				} else {
					$act2 = ($cpo_bl / $tbo_bl) * 100;
				}
				$bgtint =  round($budget, 2);
				$actint = round($act, 2);
				$actint2 = round($act2, 2);
			}
		} elseif ($lap_mill == 'ker') {
			if ($key + 1 == $bulan_aktiv) {
				$cpo_sdhi = get_sum_tsdhi_mill($w0, $tbl_aktual_sdhi, $pu);
				$tbo_sdhi = get_sum_tsdhi_mill($w0, $tbl_tbo_sdhi, $pu);
				$cpo_bl = get_bi_bl($bi, $tbl_aktual_bl, $pu);
				$tbo_bl = get_bi_bl($bi, $tbl_tbo_bl, $pu);
				if ($cpo_bl == 0 or $tbo_bl == 0) {
					$act2 = 0;
				} else {
					$act2 = ($cpo_bl / $tbo_bl) * 100;
				}

				if ($cpo_sdhi == 0 or $tbo_sdhi == 0) {
					$act = 0;
				} else {
					$act = ($cpo_sdhi / $tbo_sdhi) * 100;
				}
				$bgtint =  round($budget, 2);
				$actint = round($act, 2);
				$actint2 = round($act2, 2);
			} else {
				$budget = get_sum_bgt_mill_avarage($tbl_budget, $pu);
				$cpo_bi = get_bi_bl($bi, $tbl_aktual_bi, $pu);
				$tbo_bi = get_bi_bl($bi, $tbl_tbo_bi, $pu);

				$cpo_bl = get_bi_bl($bi, $tbl_aktual_bl, $pu);
				$tbo_bl = get_bi_bl($bi, $tbl_tbo_bl, $pu);

				if ($cpo_bi == 0 or $tbo_bi == 0) {
					$act = 0;
				} else {
					$act = ($cpo_bi / $tbo_bi) * 100;
				}

				if ($cpo_bl == 0 or $tbo_bl == 0) {
					$act2 = 0;
				} else {
					$act2 = ($cpo_bl / $tbo_bl) * 100;
				}

				$bgtint =  round($budget, 2);
				$actint = round($act, 2);
				$actint2 = round($act2, 2);
			}
		} elseif ($lap_mill == 'cpo') {
			if ($key + 1 == $bulan_aktiv) {
				$act = get_sum_tsdhi_mill($w0, $tbl_aktual_sdhi, $pu);
				$budget = get_bi_bl($bi, $tbl_budget, $pu);
				$act2 = get_bi_bl($bi, $tbl_aktual_bl, $pu);
				$bgtint =  round($budget, 0);
				$actint = round($act, 0);
				$actint2 = round($act2, 0);
			} else {
				$budget = get_bi_bl($bi, $tbl_budget, $pu);
				$act = get_bi_bl($bi, $tbl_aktual_bi, $pu);
				$act2 = get_bi_bl($bi, $tbl_aktual_bl, $pu);
				$bgtint =  round($budget, 0);
				$actint = round($act, 0);
				$actint2 = round($act2, 0);
			}
		} else {
			if ($key + 1 == $bulan_aktiv) {
				$act = get_sum_tsdhi_mill($w0, $tbl_aktual_sdhi, $pu);
				$budget = get_bi_bl($bi, $tbl_budget, $pu);
				$act2 = get_bi_bl($bi, $tbl_aktual_bl, $pu);
				$bgtint =  round($budget, 0);
				$actint = round($act, 0);
				$actint2 = round($act2, 0);
			} else {
				$budget = get_bi_bl($bi, $tbl_budget, $pu);
				$act = get_bi_bl($bi, $tbl_aktual_bi, $pu);
				$act2 = get_bi_bl($bi, $tbl_aktual_bl, $pu);
				$bgtint =  round($budget, 0);
				$actint = round($act, 0);
				$actint2 = round($act2, 0);
			}
		}

		if ($bl1 == '1') {
			$bb = 'Jan';
		} elseif ($bl1 == '2') {
			$bb = 'Feb';
		} elseif ($bl1 == '3') {
			$bb = 'Mar';
		} elseif ($bl1 == '4') {
			$bb = 'Apr';
		} elseif ($bl1 == '5') {
			$bb = 'Mei';
		} elseif ($bl1 == '6') {
			$bb = 'Jun';
		} elseif ($bl1 == '7') {
			$bb = 'Jul';
		} elseif ($bl1 == '8') {
			$bb = 'Agt';
		} elseif ($bl1 == '9') {
			$bb = 'Sep';
		} elseif ($bl1 == '10') {
			$bb = 'Okt';
		} elseif ($bl1 == '11') {
			$bb = 'Nov';
		} elseif ($bl1 == '12') {
			$bb = 'Des';
		}
		if ($key < $bulan_aktiv) {
			array_push($internal, array('bln' => $bb, 'bgt' => $bgtint, 'act' => $actint, 'act2' => $actint2));
		} else {
			array_push($internal, array('bln' => $bb, 'bgt' => $bgtint, 'act' => null, 'act2' => $actint2));
		}
	}

	?>
	<script>
		var options = {
			series: [{
				name: 'Bgt <?= $thn1 ?>',
				data: [<?php foreach ($internal as $key => $v) {
									echo $v['bgt'] . ',';
								} ?>]

			}, {
				name: 'Akt <?= $thn1 ?>',
				data: [<?php foreach ($internal as $key => $v) {
									if ($v['act'] !== null) {
										echo $v['act'] . ',';
									}
								} ?>]
			}, {
				name: 'Akt <?= $thn1 - 1 ?>',
				data: [<?php foreach ($internal as $key => $v) {
									echo $v['act2'] . ',';
								} ?>]

			}],
			chart: {
				height: 300,
				type: 'line'
			},
			colors: ['#000', '#F00', '#a3e657'],
			dataLabels: {
				enabled: false
			},

			stroke: {
				curve: 'smooth',
				width: 2
			},
			xaxis: {
				categories: [
					<?php
					foreach ($internal as $key => $v) {
						$bulan = $v['bln'];
						echo "\"$bulan\",";
					}
					?>
				]
			},
			// tooltip: {
			// 	x: {
			// 		format: 'dd'
			// 	},
			// },
		};
		var chart = new ApexCharts(document.querySelector("#grafik_mill3"), options);
		chart.render();
	</script>

<?php
}
?>