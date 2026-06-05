<?php
include '../../conn.php';
include '../../fungsi_new.php';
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

$tahun_sekarang = date('Y');
$data_reg = get_estate($pu);
$rg = $data_reg['data_region'];
$where = $data_reg['where'];

$field = field('Estate');
$field_harian = $field['hari'];
$field_bulanan = $field['bulan'];

$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' ");
// BUDGET AKTUAL
$tbl_aktual = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

$tbl_budget = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_budget_harian b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Budget' and b.id_detail='PRDT' AND $where");

$bg_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_budget_bulanan b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' and b.id_detail='PRDT' AND $where");

$tbl_aktual_bl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_bulanan b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

// MANAGEMENT PANEN
$rnpn = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='RNPN' AND $where");

$tbl_rstn = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='RSTN' AND $where");

$jjpn = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='JJPN' AND $where");

$tbl_luas_panen = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun='$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='LSPN' AND $where");

$lspn_total = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun='$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='LSPN' AND $where");
$tbl_hancak = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='HTKS' AND $where");

$tbl_pus = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PUS9' AND $where");

$tbl_tkpanen = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='TKPN' AND $where");

$tbl_output = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='TKPN' AND $where");

$tbl_hke = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='TKPN' AND $where");

$tbl_hke2 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='TKPS' AND $where");

$tbl_rstn_bl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln2' and b.ket='Aktual' and b.id_detail='RSTN' AND $where");

$tbl_luas_panen_bl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln2' and b.ket='Aktual' and b.id_detail='LSPN' AND $where");

$tbl_hancak_bl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln2' and b.ket='Aktual' and b.id_detail='HTKS' AND $where");

$tbl_pus_bl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln2' and b.ket='Aktual' and b.id_detail='PUS9' AND $where");

$tbl_tkpanen_bl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln2' and b.ket='Aktual' and b.id_detail='TKPN' AND $where");

$tbl_hke_bl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln2' and b.ket='Aktual' and b.id_detail='TKPN' AND $where");

$tbl_hke2_bl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln2' and b.ket='Aktual' and b.id_detail='TKPS' AND $where");

$tbl_output_bl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln2' and b.ket='Aktual' and b.id_detail='TKPN' AND $where");

$tbl_tgpn_bi = mysqli_query($conn, "SELECT b.tanggal_transaksi, a.nama_provinsi as id_lokasi,a.cluster_region,a.class,a.nama_region as id_region,a.kelompok,a.status as status_region, b.estate, b.divisi, b.luas_panen_normal  FROM master_data.master_unit_usaha a INNER JOIN oss.db_taksasi_panen b ON b.divisi = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND YEAR(b.tanggal_transaksi) = '$thn1'  AND $where");


$rnpn_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='RNPN' AND $where");

$tbl_lstm = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='LSTM' AND $where");

$tabel_pkkt = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='PKKT' AND $where");

$sphti = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='SPHT' AND $where");

$jjpn_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='JJPN' AND $where");

$tbl_hkpn = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='HKPN' AND $where");

$tbl_hke_akbk = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='AKBK' AND $where");

$tbl_hke_abdb = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='ABDB' AND $where");

$tbl_hke_abtd = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='ABTD' AND $where");

$tbl_tkpanen_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='TKPN' AND $where");

$tbl_produksi_harian = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

$tbl_produksi_harian_bl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln2' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");


// MUTU BUAH
$tbl_ripe = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='RPNS' AND $where");

$tbl_unripe = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='UNRP' AND $where");

$tbl_undripe = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='UNDR' AND $where");

$tbl_overipe = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='OVER' AND $where");

$tbl_brondol = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='LOSE' AND $where");

$tbl_kontaminasi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='KONT' AND $where");

$rpns_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah_bln b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='RPNS' AND $where");

$unrp_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah_bln b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='UNRP' AND $where");

$underipe_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah_bln b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='UNDR' AND $where");

$lose_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah_bln b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='LOSE' AND $where");

$kont_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah_bln b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='KONT' AND $where");

$over_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah_bln b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='OVER' AND $where");


$list = [['type' => 1, 'list' => ''], ['type' => 2, 'list' => '▶ Rata2 Management Panen Harian'], ['type' => 3, 'list' => '▶ Mutu Buah']];
$data_list = [];
foreach ($list as $key => $val) {
	$data_list[$key] = ['type' => $val['type'], 'list' => $val['list']];
	if ($val['type'] == 1) {
		$budget_sdhi = get_sum_tsdhi($w0, $tbl_budget, $pu);

		if ($bln1 == '1') {
			$budget_bl = '';
		} else {
			$budget_bl = get_sum_bl($bl, $bg_bln, $pu);
		}
		$budget_var = $budget_sdhi - $budget_bl;
		$budget_sdhi = number_format($budget_sdhi, 0, ',', '.');
		$budget_bl = number_format($budget_bl, 0, ',', '.');
		$budget_var = number_format($budget_var, 0, ',', '.');
		if ($budget_var > 0) {
			$color_budget = 'text-dark';
		} elseif ($budget_var < 0) {
			$color_budget = 'text-danger';
		} else {
			$color_budget = 'text-white';
		}

		$aktual_sdhi = get_sum_tsdhi($w0, $tbl_aktual, $pu);
		$aktual_bl = get_sum_bl($bl, $tbl_aktual_bl, $pu);
		$aktual_var = 	$aktual_sdhi - $aktual_bl;
		$aktual_sdhi = number_format($aktual_sdhi, 0, ',', '.');
		$aktual_bl = number_format($aktual_bl, 0, ',', '.');
		$aktual_var = number_format($aktual_var, 0, ',', '.');
		if ($aktual_var > 0) {
			$color_aktual = 'text-dark';
		} elseif ($aktual_var < 0) {
			$color_aktual = 'text-danger';
		} else {
			$color_aktual = 'text-white';
		}

		if ($aktual_sdhi == 0 || $budget_sdhi == 0) {
			$ach_budget_sdhi = '';
		} else {
			$ach_budget_sdhi = $aktual_sdhi / $budget_sdhi * 100;
		}
		if ($aktual_bl == 0 || $budget_bl == 0) {
			$ach_budget_bl = '';
		} else {
			$ach_budget_bl = $aktual_bl / $budget_bl * 100;
		}

		$ach_budget_var = $ach_budget_sdhi - $ach_budget_bl;

		if ($ach_budget_var < 90) {
			$ach_color = 'text-danger';
			$bgColor = '#dbdbdb';
			$bold = 'bold';
			$padding = 'py-4';
		} elseif ($ach_budget_var > 99) {
			$ach_color = 'text-dark';
			$bgColor = '#dbdbdb';
			$bold = 'bold';
			$padding = 'py-4';
		}
		$data_list[$key] += ['detail_list' => [
			['nama' => 'Budget Produksi', 'sat' => 'Ton', 'sdhi' => $budget_sdhi, 'bl' => $budget_bl, 'var' => $budget_var, 'bgColor' => '', 'bold' => '', 'padding' => '', 'color' => $color_budget],
			['nama' => 'Aktual Produksi', 'sat' => 'Ton', 'url' => 'produksi_tbs_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=tbl_prod_int', 'sdhi' => $aktual_sdhi, 'bl' => $aktual_bl, 'var' => $aktual_var, 'bgColor' => '', 'bold' => '', 'padding' => '', 'color' => $color_aktual],
			['nama' => 'Ach Budget', 'sat' => '%', 'sdhi' => $ach_budget_sdhi, 'bl' => $ach_budget_bl, 'var' => $ach_budget_var, 'color' => $ach_color, 'bgColor' => $bgColor, 'bold' => $bold, 'padding' => $padding]
		]];
	} elseif ($val['type'] == 2) {

		$hasil_restan = get_sum_tsdhi($w0, $tbl_rstn, $pu);
		$jshi_restan = get_sdhi($w0, $tbl_rstn, $pu);
		if ($hasil_restan == 0 or $jshi_restan == 0) {
			$restan_sdhi = 0;
		} else {
			$restan_sdhi = $hasil_restan / $jshi_restan;
		}

		$hasil_restan_bl = get_sum_tsdhi('31', $tbl_rstn_bl, $pu);
		$jshi_restan_bl = sum_tgl($bln2, $fr0);

		if ($bln1 == '1') {
			$restan_bl = 0;
		} elseif ($hasil_restan_bl == 0 or $jshi_restan_bl == 0) {
			$restan_bl = 0;
		} else {
			$restan_bl = $hasil_restan_bl / $jshi_restan_bl;
		}
		$restan_var = $restan_sdhi - $restan_bl;
		$restan_sdhi = number_format($restan_sdhi, 0, ',', '.');
		$restan_bl = number_format($restan_bl, 0, ',', '.');
		$restan_var = number_format($restan_var, 0, ',', '.');
		if ($restan_var > 0) {
			$color_restan = 'text-dark';
		} elseif ($restan_var < 0) {
			$color_restan = 'text-danger';
		} else {
			$color_restan = 'text-white';
		}

		// ===============
		$lstm = get_sum_bl($bi, $tbl_lstm, $pu);
		$jpkk = get_sum_bi2($bi, $tabel_pkkt, $pu);
		$spht = pembagian($jpkk, $lstm);

		// $spht = get_sum_bi_est_avg($bi, $sphti, $pu);
		$jjgi = get_sum_tsdhi($w0, $jjpn, $pu);
		$luas_panen = get_sum_tsdhi($w0, $tbl_luas_panen, $pu);
		if ($jjgi == 0 || $luas_panen == 0 || $spht == 0) {
			$akpi_sdhi = 0;
		} else {
			$akpi_sdhi = ($jjgi / ($luas_panen * $spht)) * 100;
		}

		$data_bulan_jjpn = get_sum_bl($bl, $jjpn_bln, $pu);
		$data_lspn = get_sum_sdbi_total($bln2, $lspn_total, $pu);

		$lstm = get_sum_bl($bl, $tbl_lstm, $pu);
		$jpkk = get_sum_bi2($bl, $tabel_pkkt, $pu);
		$data_bulan_spht = pembagian($jpkk, $lstm);

		// $data_bulan_spht = get_sum_bi_est_avg($bl, $sphti, $pu);
		if ($bln1 == '1') {
			$akpi_bl = 0;
		} elseif ($data_bulan_jjpn == 0 || $data_lspn == 0 || $data_bulan_spht == 0) {
			$akpi_bl = 0;
		} else {
			$akpi_bl = (($data_bulan_jjpn / ($data_lspn * $data_bulan_spht)) * 100);
		}

		$akpi_var = $akpi_sdhi - $akpi_bl;
		$akpi_sdhi = number_format($akpi_sdhi, 0, ',', '.');
		$akpi_bl = number_format($akpi_bl, 0, ',', '.');
		$akpi_var = number_format($akpi_var, 0, ',', '.');
		if ($akpi_var > 0) {
			$color_akpi = 'text-dark';
		} elseif ($akpi_var < 0) {
			$color_akpi = 'text-danger';
		} else {
			$color_akpi = 'text-white';
		}

		// =====================
		$sdhi = get_tgpn_bln_oss($thn1, $bln1, $w0, $tbl_tgpn_bi, $pu);
		$bl = get_tgpn_bln_oss($thn1, $bln2, '31', $tbl_tgpn_bi, $pu);
		$tgpn_sdhi = number_format($sdhi, 0, ',', '.');
		$tgpn_bl = number_format($bl, 0, ',', '.');
		$var = $tgpn_sdhi - $tgpn_bl;
		if ($bln1 == '1') {
			$tgpn_bl = 0;
		}


		$tgpn_var = number_format($var, 0, ',', '.');
		if ($tgpn_var > 0) {
			$color_tgpn = 'text-dark';
		} elseif ($tgpn_var < 0) {
			$color_tgpn = 'text-danger';
		} else {
			$color_tgpn = 'text-white';
		}
		// ============
		$hasil_luaspanen = get_sum_tsdhi($w0, $tbl_luas_panen, $pu);
		$jshi_luaspanen = get_sdhi($w0, $tbl_luas_panen, $pu);
		if ($hasil_luaspanen == 0 or $jshi_luaspanen == 0) {
			$luas_panen_sdhi = 0;
		} else {
			$luas_panen_sdhi = $hasil_luaspanen / $jshi_luaspanen;
		}

		$hasil_luaspanen_bl = get_sum_tsdhi('31', $tbl_luas_panen_bl, $pu);
		$jshi_luaspanen_bl = sum_tgl($bln2, $fr0);
		if ($bln1 == '1') {
			$luas_panen_bl = 0;
		} elseif ($hasil_luaspanen_bl == 0 or $jshi_luaspanen_bl == 0) {
			$luas_panen_bl = 0;
		} else {
			$luas_panen_bl = $hasil_luaspanen_bl / $jshi_luaspanen_bl;
		}

		// $val1 =  get_sum_tsdhi(31, $tbl_luas_panen_bl, $pu);
		// $sum_tgl = sum_tgl($bln2, $fr0);
		// $luas_panen_bl = $val1 / $sum_tgl;

		$luas_panen_var = $luas_panen_sdhi - $luas_panen_bl;
		$luas_panen_sdhi = number_format($luas_panen_sdhi, 0, ',', '.');
		$luas_panen_bl = number_format($luas_panen_bl, 0, ',', '.');
		$luas_panen_var = number_format($luas_panen_var, 0, ',', '.');
		if ($luas_panen_var > 0) {
			$color_panen = 'text-dark';
		} elseif ($luas_panen_var < 0) {
			$color_panen = 'text-danger';
		} else {
			$color_panen = 'text-white';
		}

		$hasil_hancak = get_sum_tsdhi($w0, $tbl_hancak, $pu);
		$jshi_hancak = get_sdhi($w0, $tbl_hancak, $pu);
		if ($hasil_hancak == 0 or $jshi_hancak == 0) {
			$hancak_sdhi = 0;
		} else {
			$hancak_sdhi = $hasil_hancak / $jshi_hancak;
		}


		$hasil_hancak_bl = get_sum_tsdhi('31', $tbl_hancak_bl, $pu);
		$jshi_hancak_bl = sum_tgl($bln2, $fr0);
		if ($bln1 == '1') {
			$hancak_bl = 0;
		} elseif ($hasil_hancak_bl == 0 or $jshi_hancak_bl == 0) {
			$hancak_bl = 0;
		} else {
			$hancak_bl = $hasil_hancak_bl / $jshi_hancak_bl;
		}

		// $val1 =  get_sum_tsdhi(31, $tbl_hancak_bl, $pu);
		// $sum_tgl = sum_tgl($bln2, $fr0);
		// $hancak_bl = $val1 / $sum_tgl;
		$hancak_var = $hancak_sdhi - $hancak_bl;
		$hancak_sdhi = number_format($hancak_sdhi, 0, ',', '.');
		$hancak_bl = number_format($hancak_bl, 0, ',', '.');
		$hancak_var = number_format($hancak_var, 0, ',', '.');
		if ($hancak_var > 0) {
			$color_hancak = 'text-danger';
		} elseif ($hancak_var < 0) {
			$color_hancak = 'text-dark';
		} else {
			$color_hancak = 'text-white';
		}

		$hasil_pusingan = get_sum_tsdhi($w0, $tbl_pus, $pu);
		$jshipus = get_sdhi($w0, $tbl_pus, $pu);

		if ($hasil_pusingan == 0 or $jshipus == 0) {
			$pusingan_sdhi = 0;
		} else {
			$pusingan_sdhi = $hasil_pusingan / $jshipus;
		}

		$hasil_pusingan_bl = get_sum_tsdhi('31', $tbl_pus_bl, $pu);
		$jshipus_bl = sum_tgl($bln2, $fr0);
		if ($bln1 == '1') {
			$pusingan_bl = 0;
		} elseif ($hasil_pusingan_bl == 0 or $jshipus_bl == 0) {
			$pusingan_bl = 0;
		} else {
			$pusingan_bl = $hasil_pusingan_bl / $jshipus_bl;
		}


		$pusingan_var = $pusingan_sdhi - $pusingan_bl;
		$pusingan_sdhi = number_format($pusingan_sdhi, 0, ',', '.');
		$pusingan_bl = number_format($pusingan_bl, 0, ',', '.');
		$pusingan_var = number_format($pusingan_var, 0, ',', '.');
		if ($pusingan_var > 0) {
			$color_pusingan = 'text-danger';
		} elseif ($pusingan_var < 0) {
			$color_pusingan = 'text-dark';
		} else {
			$color_pusingan = 'text-white';
		}

		$hasil_tk_panen = get_sum_tsdhi($w0, $tbl_tkpanen, $pu);
		$jshi_tk_panen = get_sdhi($w0, $tbl_tkpanen, $pu);
		if ($hasil_tk_panen == 0 or $jshi_tk_panen == 0) {
			$tk_panen_sdhi = 0;
		} else {
			$tk_panen_sdhi = pembagian($hasil_tk_panen, $jshi_tk_panen);
		}

		$hasil_tk_panen_bl = get_sum_tsdhi('31', $tbl_tkpanen_bl, $pu);
		$jshi_tk_panen_bl = sum_tgl($bln2, $fr0);
		if ($bln1 == '1') {
			$tk_panen_bl = 0;
		} elseif ($hasil_tk_panen_bl == 0 or $jshi_tk_panen_bl == 0) {
			$tk_panen_bl = 0;
		} else {
			$tk_panen_bl =  pembagian($hasil_tk_panen_bl, $jshi_tk_panen_bl);
		}

		$tk_panen_var = $tk_panen_sdhi - $tk_panen_bl;
		$tk_panen_sdhi = number_format($tk_panen_sdhi, 0, ',', '.');
		$tk_panen_bl = number_format($tk_panen_bl, 0, ',', '.');
		$tk_panen_var = number_format($tk_panen_var, 0, ',', '.');
		if ($tk_panen_var > 0) {
			$color_tk_panen = 'text-dark';
		} elseif ($tk_panen_var < 0) {
			$color_tk_panen = 'text-danger';
		} else {
			$color_tk_panen = 'text-white';
		}

		$hasil_ouputpanen = get_sum_tsdhi($w0, $tbl_output, $pu);
		$hasil_produksi = get_sum_tsdhi($w0, $tbl_produksi_harian, $pu);
		$produksi = $hasil_produksi * 1000;
		if ($hasil_ouputpanen == 0 or $produksi == 0) {
			$output_panen_sdhi = 0;
		} else {
			$output_panen_sdhi = pembagian($produksi, $hasil_ouputpanen);
		}

		$hasil_ouputpanen_bl = get_sum_tsdhi('31', $tbl_output_bl, $pu);
		$hasil_produksi_bl = get_sum_tsdhi('31', $tbl_produksi_harian_bl, $pu);
		$produksi_bl = $hasil_produksi_bl * 1000;
		if ($bln1 == '1') {
			$output_panen_bl = 0;
		} elseif ($hasil_ouputpanen_bl == 0 or $produksi_bl == 0) {
			$output_panen_bl = 0;
		} else {
			$output_panen_bl = pembagian($produksi_bl, $hasil_ouputpanen_bl);
		}

		$output_panen_var = $output_panen_sdhi - $output_panen_bl;
		$output_panen_sdhi = number_format($output_panen_sdhi, 0, ',', '.');
		$output_panen_bl = number_format($output_panen_bl, 0, ',', '.');
		$output_panen_var = number_format($output_panen_var, 0, ',', '.');
		if ($output_panen_var > 0) {
			$color_output_panen = 'text-dark';
		} elseif ($output_panen_var < 0) {
			$color_output_panen = 'text-danger';
		} else {
			$color_output_panen = 'text-white';
		}

		$ashi = get_sum_tsdhi($w0, $tbl_hke, $pu);
		$tshi = get_sum_tsdhi($w0, $tbl_hke2, $pu);
		if ($ashi == 0 or $tshi == 0) {
			$hke_sdhi = 0;
		} else {
			$hke_sdhi = bagi_kali_2v_100($ashi, $tshi);
		}

		$ashi_bl = get_sum_tsdhi('30', $tbl_hke_bl, $pu);
		$tshi_bl = get_sum_tsdhi('30', $tbl_hke2_bl, $pu);
		if ($bln1 == '1') {
			$hke_bl = 0;
		} elseif ($ashi_bl == 0 or $tshi_bl == 0) {
			$hke_bl = 0;
		} else {
			$hke_bl = bagi_kali_2v_100($ashi_bl, $tshi_bl);
		}

		// $hke_akbk = get_sum_bl($bl, $tbl_hke_akbk, $pu);
		// $hke_abdb = get_sum_bl($bl, $tbl_hke_abdb, $pu);
		// $hke_abtd = get_sum_bl($bl, $tbl_hke_abtd, $pu);
		// $sum_hke = $hke_akbk + $hke_abdb + $hke_abtd;
		// if ($hke_akbk == 0 || $sum_hke == 0) {
		// 	$hke_bl = 0;
		// } else {
		// 	$hke_bl = ($hke_akbk / $sum_hke) * 100;
		// }

		$hke_var = $hke_sdhi - $hke_bl;
		$hke_sdhi = number_format($hke_sdhi, 0, ',', '.');
		$hke_bl = number_format($hke_bl, 0, ',', '.');
		$hke_var = number_format($hke_var, 0, ',', '.');
		if ($hke_var > 0) {
			$color_hke = 'text-dark';
		} elseif ($hke_var < 0) {
			$color_hke = 'text-danger';
		} else {
			$color_hke = 'text-white';
		}

		$url_produksi = 'produksi_tbs_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
		$url_harvesting = 'harvesting_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';

		$data_list[$key] += ['detail_list' => [
			['nama' => 'Restan', 'sat' => 'Ton', 'url' => $url_produksi . 'tbl_restan', 'sdhi' => $restan_sdhi, 'bl' => $restan_bl, 'var' => $restan_var, 'bgColor' => '', 'bold' => '', 'padding' => '', 'color' => $color_restan],
			['nama' => 'AKP', 'sat' => '%', 'url' => $url_produksi . 'tbl_pn_analisa_harian', 'sdhi' => $akpi_sdhi, 'bl' => $akpi_bl, 'var' => $akpi_var, 'bgColor' => '', 'bold' => '', 'padding' => '', 'color' => $color_akpi],
			['nama' => 'Target Panen Normal', 'sat' => 'Ha', 'url' => $url_harvesting . 'tbl_pn_luaspanen', 'sdhi' => $tgpn_sdhi, 'bl' => $tgpn_bl, 'var' => $tgpn_var, 'bgColor' => '', 'bold' => '', 'padding' => '', 'color' => $color_tgpn],
			['nama' => 'Aktual Panen', 'sat' => 'Ha', 'url' => $url_harvesting . 'tbl_pn_luaspanen', 'sdhi' => $luas_panen_sdhi, 'bl' => $luas_panen_bl, 'var' => $luas_panen_var, 'bgColor' => '', 'bold' => '', 'padding' => '', 'color' => $color_panen],
			['nama' => 'Tdk Tuntas', 'sat' => 'Ha', 'url' => $url_harvesting . 'tbl_pn_hancak', 'sdhi' => $hancak_sdhi, 'bl' => $hancak_bl, 'var' => $hancak_var, 'bgColor' => '', 'bold' => '', 'padding' => '', 'color' => $color_hancak],
			['nama' => 'Pus. > 9 Hari', 'sat' => 'Ha', 'url' => $url_harvesting . 'tbl_pn_pus', 'sdhi' => $pusingan_sdhi, 'bl' => $pusingan_bl, 'var' => $pusingan_var, 'bgColor' => '', 'bold' => '', 'padding' => '', 'color' => $color_pusingan],
			['nama' => 'TK Panen Inti', 'sat' => 'Org', 'url' => $url_harvesting . 'tbl_pn_tkpanen', 'sdhi' => $tk_panen_sdhi, 'bl' => $tk_panen_bl, 'var' => $tk_panen_var, 'bgColor' => '', 'bold' => '', 'padding' => '', 'color' => $color_tk_panen],
			['nama' => 'Output Panen', 'sat' => 'Kg/Tk', 'url' => $url_harvesting . 'tbl_pn_putpanen', 'sdhi' => $output_panen_sdhi, 'bl' => $output_panen_bl, 'var' => $output_panen_var, 'bgColor' => '', 'bold' => '', 'padding' => '', 'color' => $color_output_panen],
			['nama' => 'HKE', 'sat' => '%', 'url' => $url_harvesting . 'tbl_pn_hkepanen', 'sdhi' => $hke_sdhi, 'bl' => $hke_bl, 'var' => $hke_var, 'bgColor' => '', 'bold' => '', 'padding' => '', 'color' => $color_hke]
		]];
	} else {
		$nol = 0;
		$hasil_ripe = get_esum_tsdhi_sbi_avg($pu, $w0, $tbl_ripe, $bln1, $rpns_bln);
		$hasil_unripe = get_esum_tsdhi_sbi_avg($pu, $w0, $tbl_unripe, $bln1, $unrp_bln);
		$hasil_underipe = get_esum_tsdhi_sbi_avg($pu, $w0, $tbl_undripe, $bln1, $underipe_bln);
		$hasil_overipe = get_esum_tsdhi_sbi_avg($pu, $w0, $tbl_overipe, $bln1, $over_bln);
		$hasil_brondol = get_esum_tsdhi_sbi_avg($pu, $w0, $tbl_brondol, $bln1, $lose_bln);
		$hasil_kontaminasi = get_esum_tsdhi_sbi_avg($pu, $w0, $tbl_kontaminasi, $bln1, $kont_bln);


		$ripe_sdhi = $hasil_ripe['shi'];
		$ripe_bl = get_sum_bi_est_avg($bl, $rpns_bln, $pu);
		$ripe_var = $ripe_sdhi - $ripe_bl;
		if ($ripe_var > $nol) {
			$color_ripe = 'text-dark';
		} elseif ($ripe_var < $nol) {
			$color_ripe = 'text-danger';
		} else {
			$color_ripe = 'text-white';
		}

		$unripe_sdhi = $hasil_unripe['shi'];
		$unripe_bl = get_sum_bi_est_avg($bl, $unrp_bln, $pu);
		$unripe_var = $unripe_sdhi - $unripe_bl;
		if ($unripe_var > $nol) {
			$color_unripe = 'text-danger';
		} elseif ($unripe_var < $nol) {
			$color_unripe = 'text-dark';
		} else {
			$color_unripe = 'text-white';
		}

		$underipe_sdhi = $hasil_underipe['shi'];
		$underipe_bl = get_sum_bi_est_avg($bl, $underipe_bln, $pu);
		$underipe_var = $underipe_sdhi - $underipe_bl;
		if ($underipe_var > $nol) {
			$color_underipe = 'text-danger';
		} elseif ($underipe_var < $nol) {
			$color_underipe = 'text-dark';
		} else {
			$color_underipe = 'text-white';
		}

		$overipe_sdhi = $hasil_overipe['shi'];
		$overipe_bl = get_sum_bi_est_avg($bl, $over_bln, $pu);
		$overipe_var = $overipe_sdhi - $overipe_bl;
		if ($overipe_var > $nol) {
			$color_overipe = 'text-dark';
		} elseif ($overipe_var < $nol) {
			$color_overipe = 'text-danger';
		} else {
			$color_overipe = 'text-white';
		}

		$brondol_sdhi = $hasil_brondol['shi'];
		$brondol_bl = get_sum_bi_est_avg($bl, $lose_bln, $pu);
		$brondol_var = $brondol_sdhi - $brondol_bl;
		if ($brondol_var > $nol) {
			$color_brondol = 'text-dark';
		} elseif ($brondol_var < $nol) {
			$color_brondol = 'text-danger';
		} else {
			$color_brondol = 'text-white';
		}

		$kontaminasi_sdhi = $hasil_kontaminasi['shi'];
		$kontaminasi_bl = get_sum_bi_est_avg($bl, $kont_bln, $pu);
		$kontaminasi_var = $kontaminasi_sdhi - $kontaminasi_bl;
		if ($kontaminasi_var > $nol) {
			$color_kontaminasi = 'text-danger';
		} elseif ($kontaminasi_var < $nol) {
			$color_kontaminasi = 'text-dark';
		} else {
			$color_kontaminasi = 'text-white';
		}

		$url_mutubuah = 'mutu_buah_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';

		$data_list[$key] += ['detail_list' => [
			['nama' => 'Ripe', 'sat' => '%', 'url' => $url_mutubuah . 'tbl_mb_ripeness', 'sdhi' => $ripe_sdhi, 'bl' => $ripe_bl, 'var' => $ripe_var, 'bgColor' => '', 'bold' => '', 'padding' => '', 'color' => $color_ripe],
			['nama' => 'Unripe', 'sat' => '%', 'url' => $url_mutubuah . 'tbl_mb_unripe', 'sdhi' => $unripe_sdhi, 'bl' => $unripe_bl, 'var' => $unripe_var, 'bgColor' => '', 'bold' => '', 'padding' => '', 'color' => $color_unripe],
			['nama' => 'Underripe', 'sat' => '%', 'url' => $url_mutubuah . 'tbl_mb_underripe', 'sdhi' => $underipe_sdhi, 'bl' => $underipe_bl, 'var' => $underipe_var, 'bgColor' => '', 'bold' => '', 'padding' => '', 'color' => $color_underipe],
			['nama' => 'Overripe', 'sat' => '%', 'url' => $url_mutubuah . 'tbl_mb_overripe', 'sdhi' => $overipe_sdhi, 'bl' => $overipe_bl, 'var' => $overipe_var, 'bgColor' => '', 'bold' => '', 'padding' => '', 'color' => $color_overipe],
			['nama' => '% Brondol', 'sat' => '%', 'url' => $url_mutubuah . 'tbl_mb_brondolan', 'sdhi' => $brondol_sdhi, 'bl' => $brondol_bl, 'var' => $brondol_var, 'bgColor' => '', 'bold' => '', 'padding' => '', 'color' => $color_brondol],
			['nama' => 'Kontaminasi', 'sat' => '%', 'url' => $url_mutubuah . 'tbl_mb_kontaminasi', 'sdhi' => $kontaminasi_sdhi, 'bl' => $kontaminasi_bl, 'var' => $kontaminasi_var, 'bgColor' => '', 'bold' => '', 'padding' => '', 'color' => $color_kontaminasi]
		]];
	}
}





$item = 'RPNS';
$ripeness = mysqli_query($conn, "SELECT
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Excellent' THEN sub1 ELSE 0 END) AS exce1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Excellent' THEN sub2 ELSE 0 END) AS exce2,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Good' THEN sub1 ELSE 0 END) AS good1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Good' THEN sub2 ELSE 0 END) AS good2,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS sati1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS sati2,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Fair' THEN sub1 ELSE 0 END) AS fair1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Fair' THEN sub2 ELSE 0 END) AS fair2,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Poor' THEN sub1 ELSE 0 END) AS poor1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Poor' THEN sub2 ELSE 0 END) AS poor2				
                                     FROM db_mutubuah_std  ");
while ($std2 = mysqli_fetch_array($ripeness)) {
	$good_ripe1 = $std2['good1'];
	$good_ripe2 = $std2['good2'];
	$sati_ripe1 = $std2['sati1'];
	$sati_ripe2 = $std2['sati2'];
	$fair_ripe1 = $std2['fair1'];
	$fair_ripe2 = $std2['fair2'];
	$poor_ripe1 = $std2['poor1'];
	$poor_ripe2 = $std2['poor2'];
}
$item = 'UNRP'; //Unripe
$unr = mysqli_query($conn, "SELECT 
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Excellent' THEN sub1 ELSE 0 END) AS exce1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Excellent' THEN sub2 ELSE 0 END) AS exce2,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Good' THEN sub1 ELSE 0 END) AS good1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Good' THEN sub2 ELSE 0 END) AS good2,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS sati1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS sati2,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Fair' THEN sub1 ELSE 0 END) AS fair1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Fair' THEN sub2 ELSE 0 END) AS fair2,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Poor' THEN sub1 ELSE 0 END) AS poor1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Poor' THEN sub2 ELSE 0 END) AS poor2				
  FROM db_mutubuah_std  ");
while ($std2 = mysqli_fetch_array($unr)) {
	$exce_unripe1 = $std2['exce1'];
	$exce_unripe2 = $std2['exce2'];
	$good_unripe1 = $std2['good1'];
	$good_unripe2 = $std2['good2'];
	$sati_unripe1 = $std2['sati1'];
	$sati_unripe2 = $std2['sati2'];
	$fair_unripe1 = $std2['fair1'];
	$fair_unripe2 = $std2['fair2'];
	$poor_unripe1 = $std2['poor1'];
	$poor_unripe2 = $std2['poor2'];
}
$item = 'OVER'; //Overripe
$over = mysqli_query($conn, "SELECT 
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Excellent' THEN sub1 ELSE 0 END) AS exce1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Excellent' THEN sub2 ELSE 0 END) AS exce2,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Good' THEN sub1 ELSE 0 END) AS good1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Good' THEN sub2 ELSE 0 END) AS good2,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS sati1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS sati2,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Fair' THEN sub1 ELSE 0 END) AS fair1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Fair' THEN sub2 ELSE 0 END) AS fair2,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Poor' THEN sub1 ELSE 0 END) AS poor1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Poor' THEN sub2 ELSE 0 END) AS poor2				
                                     FROM db_mutubuah_std  ");
while ($std2 = mysqli_fetch_array($over)) {
	$exce_overipe1 = $std2['exce1'];
	$exce_overipe2 = $std2['exce2'];
	$good_overipe1 = $std2['good1'];
	$good_overipe2 = $std2['good2'];
	$sati_overipe1 = $std2['sati1'];
	$sati_overipe2 = $std2['sati2'];
	$fair_overipe1 = $std2['fair1'];
	$fair_overipe2 = $std2['fair2'];
	$poor_overipe1 = $std2['poor1'];
	$poor_overipe2 = $std2['poor2'];
}
$item = 'UNDR'; //Underripe
$under = mysqli_query($conn, "SELECT 
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Excellent' THEN sub1 ELSE 0 END) AS exce1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Excellent' THEN sub2 ELSE 0 END) AS exce2,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Good' THEN sub1 ELSE 0 END) AS good1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Good' THEN sub2 ELSE 0 END) AS good2,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS sati1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS sati2,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Fair' THEN sub1 ELSE 0 END) AS fair1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Fair' THEN sub2 ELSE 0 END) AS fair2,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Poor' THEN sub1 ELSE 0 END) AS poor1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Poor' THEN sub2 ELSE 0 END) AS poor2				
                                     FROM db_mutubuah_std  ");
while ($std2 = mysqli_fetch_array($under)) {
	$exce_underipe1 = $std2['exce1'];
	$exce_underipe2 = $std2['exce2'];
	$good_underipe1 = $std2['good1'];
	$good_underipe2 = $std2['good2'];
	$sati_underipe1 = $std2['sati1'];
	$sati_underipe2 = $std2['sati2'];
	$fair_underipe1 = $std2['fair1'];
	$fair_underipe2 = $std2['fair2'];
	$poor_underipe1 = $std2['poor1'];
	$poor_underipe2 = $std2['poor2'];
}

$item = 'LOSE'; //Ripeness
$brndl = mysqli_query($conn, "SELECT 
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Excellent' THEN sub1 ELSE 0 END) AS exce1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Excellent' THEN sub2 ELSE 0 END) AS exce2,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Good' THEN sub1 ELSE 0 END) AS good1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Good' THEN sub2 ELSE 0 END) AS good2,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS sati1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS sati2,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Fair' THEN sub1 ELSE 0 END) AS fair1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Fair' THEN sub2 ELSE 0 END) AS fair2,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Poor' THEN sub1 ELSE 0 END) AS poor1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Poor' THEN sub2 ELSE 0 END) AS poor2				
                                     FROM db_mutubuah_std  ");
while ($std2 = mysqli_fetch_array($brndl)) {
	$exce_brondol1 = $std2['exce1'];
	$exce_brondol2 = $std2['exce2'];
	$good_brondol1 = $std2['good1'];
	$good_brondol2 = $std2['good2'];
	$sati_brondol1 = $std2['sati1'];
	$sati_brondol2 = $std2['sati2'];
	$fair_brondol1 = $std2['fair1'];
	$fair_brondol2 = $std2['fair2'];
	$poor_brondol1 = $std2['poor1'];
	$poor_brondol2 = $std2['poor2'];
}
$item = 'KONT'; //Kontaminasi
$kont = mysqli_query($conn, "SELECT 
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Excellent' THEN sub1 ELSE 0 END) AS exce1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Excellent' THEN sub2 ELSE 0 END) AS exce2,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Good' THEN sub1 ELSE 0 END) AS good1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Good' THEN sub2 ELSE 0 END) AS good2,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS sati1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS sati2,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Fair' THEN sub1 ELSE 0 END) AS fair1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Fair' THEN sub2 ELSE 0 END) AS fair2,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Poor' THEN sub1 ELSE 0 END) AS poor1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Poor' THEN sub2 ELSE 0 END) AS poor2				
                                     FROM db_mutubuah_std  ");
while ($std2 = mysqli_fetch_array($kont)) {
	//$exce1 = $std2['exce1'];$exce2 = $std2['exce2'];
	$good_kontaminasi1 = $std2['good1'];
	$good_kontaminasi2 = $std2['good2'];
	$sati_kontaminasi1 = $std2['sati1'];
	$sati_kontaminasi2 = $std2['sati2'];
	$fair_kontaminasi1 = $std2['fair1'];
	$fair_kontaminasi2 = $std2['fair2'];
	$poor_kontaminasi1 = $std2['poor1'];
	$poor_kontaminasi2 = $std2['poor2'];
}

$ar = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE nama_region LIKE 'REG%' AND kelompok = 'ESTATE' AND status='Y';");

$count_area = notif_dashboard_management_panen($ar, $tbl_luas_panen, $ptg1, $pu);

$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$w0' ");
while ($fr = mysqli_fetch_array($fr0)) {
	$ml = $fr['ket'];
}
if ($ml == 'M' or $ml == 'L') {
	$count_area = 0;
} else {
	$count_area = $count_area;
}
$url_mutubuah = 'mutu_buah_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
$url_harvesting = 'harvesting_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
?>
<div class="card-body pt-0 bg-white"> <!-- #008B8B -->
	<div class="row">
		<div class="col-md-12">
			<div id="grafik_tbs_internal2"></div>
		</div>
	</div>
	<div class="row mt-1">
		<span class="fw-bold text-primary" style="font-size: 18px;">Performance sd Hari ini</span>
		<div class="table-responsive">
			<table id="example" class="table-hover table-bordered" width="100%">
				<thead style="background-color:#ab4bdb;">
					<tr class="text-white">
						<th class="py-3" style="vertical-align:middle;text-align:center">Uraian</th>
						<th class="" style="vertical-align:middle;text-align:center">Sat</th>
						<th style="vertical-align:middle;text-align:center">Bulan Lalu<br>(Sebulan)</th>
						<th style="vertical-align:middle;text-align:center">Bulan Ini<br>(sdHi)</th>
						<th style="vertical-align:middle;text-align:center">Var</th>
					</tr>
				</thead>
				<tbody>
					<?php

					foreach ($data_list as $row) {
						$rowspan = count($row['detail_list']);

						if ($row['type'] != 1) {
					?>
							<tr>
								<td class="fw-bold" style="vertical-align:middle;text-align:left;" colspan="5"><span><?= $row['list'] ?>
										<?php if ($row['type'] == 2) { ?>
									</span><?= $count_area == 0 ? '' : ' || ' ?><span class="text-danger fw-bold"><i><?= $count_area == 0 ? '' : 'Note: Data belum final' ?> </i></span>
								<?php } ?>
								</td>
							</tr>
						<?php
						}
						$color_sdhi = '';
						$color_bll = '';
						$bg_color_sdhi = '';
						$bg_color_bl = '';
						foreach ($row['detail_list'] as $r) {
							if ($r['nama'] == 'Ripe') {
								if ($r['bl'] == 0) {
									$bl = '';
								} else {
									$bl = number_format($r['bl'], 2, ',', '.');
								}
								if ($r['sdhi'] == 0) {
									$sdhi = '';
								} else {
									$sdhi = number_format($r['sdhi'], 2, ',', '.');
								}
								if ($r['var'] == 0) {
									$var = '';
								} else {
									$var = number_format($r['var'], 2, ',', '.');
								}
								if ($r['sdhi'] > $poor_ripe1 && $r['sdhi'] <= $poor_ripe2) {
									$color_sdhi = '#FFF';
									$bg_color_sdhi = $merah;
								} elseif ($r['sdhi'] > $sati_ripe1 && $r['sdhi'] <= $sati_ripe2) {
									$color_sdhi = '#000';
									$bg_color_sdhi = $lime;
								} elseif ($r['sdhi'] > $fair_ripe1 && $r['sdhi'] <= $fair_ripe2) {
									$color_sdhi = '#000';
									$bg_color_sdhi = $kuning;
								} elseif ($r['sdhi'] > $good_ripe1 && $r['sdhi'] <= $good_ripe2) {
									$color_sdhi = '#000';
									$bg_color_sdhi = $hijau;
								} else {
									$color_sdhi = '#000';
									$bg_color_sdhi = '';
								}
								if ($r['bl'] > $poor_ripe1 && $r['bl'] <= $poor_ripe2) {
									$color_bl = '#FFF';
									$bg_color_bl = $merah;
								} elseif ($r['bl'] > $sati_ripe1 && $r['bl'] <= $sati_ripe2) {
									$color_bl = '#000';
									$bg_color_bl = $lime;
								} elseif ($r['bl'] > $fair_ripe1 && $r['bl'] <= $fair_ripe2) {
									$color_bl = '#000';
									$bg_color_bl = $kuning;
								} elseif ($r['bl'] > $good_ripe1 && $r['bl'] <= $good_ripe2) {
									$color_bl = '#000';
									$bg_color_bl = $hijau;
								} else {
									$color_bl = '#000';
									$bg_color_bl = '';
								}
							} elseif ($r['nama'] == 'Unripe') {
								if ($r['bl'] == 0) {
									$bl = '';
								} else {
									$bl = number_format($r['bl'], 2, ',', '.');
								}
								if ($r['sdhi'] == 0) {
									$sdhi = '';
								} else {
									$sdhi = number_format($r['sdhi'], 2, ',', '.');
								}
								if ($r['var'] == 0) {
									$var = '';
								} else {
									$var = number_format($r['var'], 2, ',', '.');
								}
								if ($r['sdhi'] > $poor_unripe1 && $r['sdhi'] <= $poor_unripe2) {
									$color_sdhi = '#FFF';
									$bg_color_sdhi = $merah;
								} elseif ($r['sdhi'] > $sati_unripe1 && $r['sdhi'] <= $sati_unripe2) {
									$color_sdhi = '#000';
									$bg_color_sdhi = $lime;
								} elseif ($r['sdhi'] > $fair_unripe1 && $r['sdhi'] <= $fair_unripe2) {
									$color_sdhi = '#000';
									$bg_color_sdhi = $kuning;
								} elseif ($r['sdhi'] > $good_unripe1 && $r['sdhi'] <= $good_unripe2) {
									$color_sdhi = '#000';
									$bg_color_sdhi = $hijau;
								} else {
									$color_sdhi = '#000';
									$bg_color_sdhi = '';
								}

								if ($r['bl'] > $poor_unripe1 && $r['bl'] <= $poor_unripe2) {
									$color_bl = '#FFF';
									$bg_color_bl = $merah;
								} elseif ($r['bl'] > $sati_unripe1 && $r['bl'] <= $sati_unripe2) {
									$color_bl = '#000';
									$bg_color_bl = $lime;
								} elseif ($r['bl'] > $fair_unripe1 && $r['bl'] <= $fair_unripe2) {
									$color_bl = '#000';
									$bg_color_bl = $kuning;
								} elseif ($r['bl'] > $good_unripe1 && $r['bl'] <= $good_unripe2) {
									$color_bl = '#000';
									$bg_color_bl = $hijau;
								} else {
									$color_bl = '#000';
									$bg_color_bl = '';
								}
							} elseif ($r['nama'] == 'Underripe') {
								if ($r['bl'] == 0) {
									$bl = '';
								} else {
									$bl = number_format($r['bl'], 2, ',', '.');
								}
								if ($r['sdhi'] == 0) {
									$sdhi = '';
								} else {
									$sdhi = number_format($r['sdhi'], 2, ',', '.');
								}
								if ($r['var'] == 0) {
									$var = '';
								} else {
									$var = number_format($r['var'], 2, ',', '.');
								}
								if ($r['sdhi'] > $poor_underipe1 && $r['sdhi'] <= $poor_underipe2) {
									$color_sdhi = '#FFF';
									$bg_color_sdhi = $merah;
								} elseif ($r['sdhi'] > $sati_underipe1 && $r['sdhi'] <= $sati_underipe2) {
									$color_sdhi = '#000';
									$bg_color_sdhi = $lime;
								} elseif ($r['sdhi'] > $fair_underipe1 && $r['sdhi'] <= $fair_underipe2) {
									$color_sdhi = '#000';
									$bg_color_sdhi = $kuning;
								} elseif ($r['sdhi'] > $good_underipe1 && $r['sdhi'] <= $good_underipe2) {
									$color_sdhi = '#000';
									$bg_color_sdhi = $hijau;
								} else {
									$color_sdhi = '#000';
									$bg_color_sdhi = '';
								}
								if ($r['bl'] > $poor_underipe1 && $r['bl'] <= $poor_underipe2) {
									$color_bl = '#FFF';
									$bg_color_bl = $merah;
								} elseif ($r['bl'] > $sati_underipe1 && $r['bl'] <= $sati_underipe2) {
									$color_bl = '#000';
									$bg_color_bl = $lime;
								} elseif ($r['bl'] > $fair_underipe1 && $r['bl'] <= $fair_underipe2) {
									$color_bl = '#000';
									$bg_color_bl = $kuning;
								} elseif ($r['bl'] > $good_underipe1 && $r['bl'] <= $good_underipe2) {
									$color_bl = '#000';
									$bg_color_bl = $hijau;
								} else {
									$color_bl = '#000';
									$bg_color_bl = '';
								}
							} elseif ($r['nama'] == 'Overripe') {
								if ($r['bl'] == 0) {
									$bl = '';
								} else {
									$bl = number_format($r['bl'], 2, ',', '.');
								}
								if ($r['sdhi'] == 0) {
									$sdhi = '';
								} else {
									$sdhi = number_format($r['sdhi'], 2, ',', '.');
								}
								if ($r['var'] == 0) {
									$var = '';
								} else {
									$var = number_format($r['var'], 2, ',', '.');
								}
								if ($r['sdhi'] > $poor_overipe1 && $r['sdhi'] <= $poor_overipe2) {
									$color_sdhi = '#FFF';
									$bg_color_sdhi = $merah;
								} elseif ($r['sdhi'] > $sati_overipe1 && $r['sdhi'] <= $sati_overipe2) {
									$color_sdhi = '#000';
									$bg_color_sdhi = $lime;
								} elseif ($r['sdhi'] > $fair_overipe1 && $r['sdhi'] <= $fair_overipe2) {
									$color_sdhi = '#000';
									$bg_color_sdhi = $kuning;
								} elseif ($r['sdhi'] > $good_overipe1 && $r['sdhi'] <= $good_overipe2) {
									$color_sdhi = '#000';
									$bg_color_sdhi = $hijau;
								} else {
									$color_sdhi = '#000';
									$bg_color_sdhi = '';
								}
								if ($r['bl'] > $poor_overipe1 && $r['bl'] <= $poor_overipe2) {
									$color_bl = '#FFF';
									$bg_color_bl = $merah;
								} elseif ($r['bl'] > $sati_overipe1 && $r['bl'] <= $sati_overipe2) {
									$color_bl = '#000';
									$bg_color_bl = $lime;
								} elseif ($r['bl'] > $fair_overipe1 && $r['bl'] <= $fair_overipe2) {
									$color_bl = '#000';
									$bg_color_bl = $kuning;
								} elseif ($r['bl'] > $good_overipe1 && $r['bl'] <= $good_overipe2) {
									$color_bl = '#000';
									$bg_color_bl = $hijau;
								} else {
									$color_bl = '#000';
									$bg_color_bl = '';
								}
							} elseif ($r['nama'] == '% Brondol') {
								if ($r['bl'] == 0) {
									$bl = '';
								} else {
									$bl = number_format($r['bl'], 2, ',', '.');
								}
								if ($r['sdhi'] == 0) {
									$sdhi = '';
								} else {
									$sdhi = number_format($r['sdhi'], 2, ',', '.');
								}
								if ($r['var'] == 0) {
									$var = '';
								} else {
									$var = number_format($r['var'], 2, ',', '.');
								}
								if ($r['sdhi'] > $poor_brondol1 && $r['sdhi'] <= $poor_brondol2) {
									$color_sdhi = '#FFF';
									$bg_color_sdhi = $merah;
								} elseif ($r['sdhi'] > $sati_brondol1 && $r['sdhi'] <= $sati_brondol2) {
									$color_sdhi = '#000';
									$bg_color_sdhi = $lime;
								} elseif ($r['sdhi'] > $fair_brondol1 && $r['sdhi'] <= $fair_brondol2) {
									$color_sdhi = '#000';
									$bg_color_sdhi = $kuning;
								} elseif ($r['sdhi'] > $good_brondol1 && $r['sdhi'] <= $good_brondol2) {
									$color_sdhi = '#000';
									$bg_color_sdhi = $hijau;
								} else {
									$color_sdhi = '#000';
									$bg_color_sdhi = '';
								}
								if ($r['bl'] > $poor_brondol1 && $r['bl'] <= $poor_brondol2) {
									$color_bl = '#FFF';
									$bg_color_bl = $merah;
								} elseif ($r['bl'] > $sati_brondol1 && $r['bl'] <= $sati_brondol2) {
									$color_bl = '#000';
									$bg_color_bl = $lime;
								} elseif ($r['bl'] > $fair_brondol1 && $r['bl'] <= $fair_brondol2) {
									$color_bl = '#000';
									$bg_color_bl = $kuning;
								} elseif ($r['bl'] > $good_brondol1 && $r['bl'] <= $good_brondol2) {
									$color_bl = '#000';
									$bg_color_bl = $hijau;
								} else {
									$color_bl = '#000';
									$bg_color_bl = '';
								}
							} elseif ($r['nama'] == 'Kontaminasi') {
								if ($r['bl'] == 0) {
									$bl = '';
								} else {
									$bl = number_format($r['bl'], 2, ',', '.');
								}
								if ($r['sdhi'] == 0) {
									$sdhi = '';
								} else {
									$sdhi = number_format($r['sdhi'], 2, ',', '.');
								}
								if ($r['var'] == 0) {
									$var = '';
								} else {
									$var = number_format($r['var'], 2, ',', '.');
								}

								if ($r['sdhi'] > $poor_kontaminasi1 && $r['sdhi'] <= $poor_kontaminasi2) {
									$color_sdhi = '#FFF';
									$bg_color_sdhi = $merah;
								} elseif ($r['sdhi'] > $sati_kontaminasi1 && $r['sdhi'] <= $sati_kontaminasi2) {
									$color_sdhi = '#000';
									$bg_color_sdhi = $lime;
								} elseif ($r['sdhi'] > $fair_kontaminasi1 && $r['sdhi'] <= $fair_kontaminasi2) {
									$color_sdhi = '#000';
									$bg_color_sdhi = $kuning;
								} elseif ($r['sdhi'] > $good_kontaminasi1 && $r['sdhi'] <= $good_kontaminasi2) {
									$color_sdhi = '#000';
									$bg_color_sdhi = $hijau;
								} else {
									$color_sdhi = '#000';
									$bg_color_sdhi = '';
								}
								if ($r['bl'] > $poor_kontaminasi1 && $r['bl'] <= $poor_kontaminasi2) {
									$color_bl = '#FFF';
									$bg_color_bl = $merah;
								} elseif ($r['bl'] > $sati_kontaminasi1 && $r['bl'] <= $sati_kontaminasi2) {
									$color_bl = '#000';
									$bg_color_bl = $lime;
								} elseif ($r['bl'] > $fair_kontaminasi1 && $r['bl'] <= $fair_kontaminasi2) {
									$color_bl = '#000';
									$bg_color_bl = $kuning;
								} elseif ($r['bl'] > $good_kontaminasi1 && $r['bl'] <= $good_kontaminasi2) {
									$color_bl = '#000';
									$bg_color_bl = $hijau;
								} else {
									$color_bl = '#000';
									$bg_color_bl = '';
								}
							} elseif ($r['nama'] == 'Ach Budget') {

								if ($r['bl'] == 0) {
									$bl = '';
								} else {
									$bl = number_format($r['bl'], 2, ',', '.');
								}
								if ($r['sdhi'] == 0) {
									$sdhi = '';
								} else {
									$sdhi = number_format($r['sdhi'], 2, ',', '.');
								}
								if ($r['var'] == 0) {
									$var = '';
								} else {
									$var = number_format($r['var'], 2, ',', '.');
								}

								if ($r['sdhi'] < 90) {
									$bg_color_sdhi = 'red';
									$color_sdhi = 'white';
								} elseif ($r['sdhi'] > 99) {
									$bg_color_sdhi = 'lime';
									$color_sdhi = 'black';
								} else {
									$bg_color_sdhi = 'yellow';
									$color_sdhi = 'black';
								}
								if ($r['bl'] < 90) {
									$bg_color_bl = 'red';
									$color_bl = 'white';
								} elseif ($r['bl'] > 99) {
									$bg_color_bl = 'lime';
									$color_bl = 'black';
								} else {
									$bg_color_bl = 'yellow';
									$color_bl = 'black';
								}
							} else {
								if ($r['bl'] == 0) {
									$bl = '';
								} else {
									$bl = $r['bl'];
								}
								if ($r['sdhi'] == 0) {
									$sdhi = '';
								} else {
									$sdhi = $r['sdhi'];
								}
								if ($r['var'] == 0) {
									$var = '';
								} else {
									$var = $r['var'];
								}

								$bg_color_bl = '';
								$color_bl = '';
							}


						?>
							<tr>
								<td class="<?= $r['padding'] ?>" style="vertical-align:middle;text-align:left;background-color:<?= $r['bgColor'] ?>;font-weight:<?= $r['bold'] ?>">
									<?php if (isset($r['url'])) {
									?>
										<a target="_blank" href="<?= $r['url'] ?>"><?= $r['nama'] ?></a>
									<?php } else { ?>
										<span><?= $r['nama'] ?></span>
									<?php } ?>
								</td>
								<td style="vertical-align:middle;text-align:center;background-color:<?= $r['bgColor'] ?>;font-weight:<?= $r['bold'] ?>"><?= $r['sat'] ?></td>
								<td style="background-color:<?= $bg_color_bl ?>;color:<?= $color_bl ?>;vertical-align:middle;text-align:right;font-weight:<?= $r['bold'] ?>"><?= $bl ?></td>
								<td style="background-color:<?= $bg_color_sdhi ?>;color:<?= $color_sdhi ?>;vertical-align:middle;text-align:right;font-weight:<?= $r['bold'] ?>"><?= $sdhi ?></td>
								<td class="<?= $r['color'] ?> fw-bold" style="vertical-align:middle;text-align:right;background-color:<?= $r['bgColor'] ?>"><?= $var ?></td>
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

$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' ");

$internal = array();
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
	} else {
		$bl1 = $bln;
	}

	// $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$th1' and periode='$bl1' and tgl='$tg2' ");
	// while ($r = mysqli_fetch_array($fr0)) {
	// 	$ml = $r['ket'];
	// }
	foreach ($fr0 as $r) {
		if ($r['tgl'] == $tg2) {
			$ml = $r['ket'];
		}
	}
	$budget = get_sum_hi($tg1, $tbl_budget, $pu);
	if ($budget == 0) {
		$tgx = 'tgl' . ($tg2 - 1);
		$bgtint = get_sum_hi($tgx, $tbl_budget, $pu);
	} else {
		$bgtint = $budget;
	}

	$act = get_sum_hi_est_id($tbl_aktual, $pu, $th1, $bl1, 'PRDT', $tg1);
	$actint = $act;
	if ($ml == '') {
		array_push($internal, array('tgl' => $tg2, 'bgt' => round($bgtint), 'act' => round($actint)));
	}
}
// var_dump($internal);
?>
<script>
	var options = {
		series: [{
			name: 'Budget',
			data: [<?php foreach ($internal as $key => $v) {
								echo $v['bgt'] . ',';
							} ?>],
		}, {
			name: 'Aktual',
			data: [<?php foreach ($internal as $key => $v) {
								echo $v['act'] . ',';
							} ?>]
		}],
		chart: {
			height: 350,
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
			categories: [<?php foreach ($internal as $key => $v) {
											echo $v['tgl'] . ',';
										} ?>]
		},
		tooltip: {
			x: {
				format: 'dd'
			},
		},

	};
	var chart = new ApexCharts(document.querySelector("#grafik_tbs_internal2"), options);
	chart.render();
</script>