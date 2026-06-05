<?php
include '../../conn.php';
include '../../fungsi_new.php';
include '../../api/oss.php';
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
if ($bln1 == '1') {
	$bln2 = '0';
} else {
	$bln2 = $bln1 - 1;
}
$thn2 = $thn1 - 1;


$tsdhi = sdhi($w0);
$bl = 'b' . $bln2;
$bi = 'b' . $bln1;
$sbl = sdbl($bln1);
$sebulan = sbln($bln1);
$eshow = esum($pu);
$mshow = msum($pu);
if ($bln1 == '1') {
	$bg1 = 'b1';
	$bg2 = 'b2';
	$bg3 = 'b3';
	$bg4 = 'b4';
} elseif ($bln1 == '2') {
	$bg1 = 'b1';
	$bg2 = 'b2';
	$bg3 = 'b3';
	$bg4 = 'b4';
} elseif ($bln1 == '3') {
	$bg1 = 'b1';
	$bg2 = 'b2';
	$bg3 = 'b3';
	$bg4 = 'b4';
} elseif ($bln1 == '4') {
	$bg1 = 'b2';
	$bg2 = 'b3';
	$bg3 = 'b4';
	$bg4 = 'b5';
} elseif ($bln1 == '5') {
	$bg1 = 'b3';
	$bg2 = 'b4';
	$bg3 = 'b5';
	$bg4 = 'b6';
} elseif ($bln1 == '6') {
	$bg1 = 'b4';
	$bg2 = 'b5';
	$bg3 = 'b6';
	$bg4 = 'b7';
} elseif ($bln1 == '7') {
	$bg1 = 'b5';
	$bg2 = 'b6';
	$bg3 = 'b7';
	$bg4 = 'b8';
} elseif ($bln1 == '8') {
	$bg1 = 'b6';
	$bg2 = 'b7';
	$bg3 = 'b8';
	$bg4 = 'b9';
} elseif ($bln1 == '9') {
	$bg1 = 'b7';
	$bg2 = 'b8';
	$bg3 = 'b9';
	$bg4 = 'b10';
} elseif ($bln1 == '10') {
	$bg1 = 'b8';
	$bg2 = 'b9';
	$bg3 = 'b10';
	$bg4 = 'b11';
} elseif ($bln1 == '11') {
	$bg1 = 'b9';
	$bg2 = 'b10';
	$bg3 = 'b11';
	$bg4 = 'b12';
} elseif ($bln1 == '12') {
	$bg1 = 'b10';
	$bg2 = 'b11';
	$bg3 = 'b12';
	$bg4 = 'b12';
}

$tahun_sekarang = date('Y');
$data_reg = get_estate($pu);
$rg = $data_reg['data_region'];
$where = $data_reg['where'];

$field = field('Estate');
$field_harian = $field['hari'];
$field_bulanan = $field['bulan'];

$query_hke = mysqli_query($conn, "SELECT tahun,
              SUM(CASE WHEN periode = '1' THEN 1 ELSE 0 END) AS b1,
              SUM(CASE WHEN periode = '2' THEN 1 ELSE 0 END) AS b2,
              SUM(CASE WHEN periode = '3' THEN 1 ELSE 0 END) AS b3,
              SUM(CASE WHEN periode = '4' THEN 1 ELSE 0 END) AS b4,
              SUM(CASE WHEN periode = '5' THEN 1 ELSE 0 END) AS b5,
              SUM(CASE WHEN periode = '6' THEN 1 ELSE 0 END) AS b6,
              SUM(CASE WHEN periode = '7' THEN 1 ELSE 0 END) AS b7,
              SUM(CASE WHEN periode = '8' THEN 1 ELSE 0 END) AS b8,
              SUM(CASE WHEN periode = '9' THEN 1 ELSE 0 END) AS b9,
              SUM(CASE WHEN periode = '10' THEN 1 ELSE 0 END) AS b10,
              SUM(CASE WHEN periode = '11' THEN 1 ELSE 0 END) AS b11,
              SUM(CASE WHEN periode = '12' THEN 1 ELSE 0 END) AS b12
              FROM db_tgl WHERE tahun = '$thn1' AND ket NOT IN ('M','L')");

$data_hke_setahun = mysqli_fetch_assoc($query_hke);


$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' ");
$hke_bln = mysqli_query($conn, "SELECT count(tgl) as jml_hke_bln FROM db_tgl WHERE tahun='$thn1' and periode='$bln1'and ket NOT IN('M','L')");
$hke_bln_pakai = mysqli_query($conn, "SELECT count(tgl) as jml_hke_terpakai FROM db_tgl WHERE tahun='$thn1' and periode='$bln1'and ket NOT IN('M','L') and tgl <= $w0");
$hke_bulan = mysqli_fetch_assoc($hke_bln);
$hke_bulan_terpakai = mysqli_fetch_assoc($hke_bln_pakai);

$fields_atp = [];
$fields_rtp = [];
for ($i = 1; $i <= $bln1; $i++) {
	$fields_atp[] = "atp_rpt$i";
	$fields_rtp[] = "rtp_rpt$i";
}
$sum_atp = implode("+", $fields_atp);
$sum_rtp = implode("+", $fields_rtp);


$tbl_lstm = mysqli_query($conn_monthly, "SELECT a.nama_provinsi AS id_lokasi, a.cluster_region, a.class, a.nama_region AS id_region, a.kelompok, a.status, a.nama_unit AS estate, IFNULL(sum_tsm,0) - IFNULL(b.sum_atp,0) AS actual, IFNULL(sum_tsm,0) - IFNULL(b.sum_rtp,0) AS rencana FROM master_data.master_unit_usaha a
                LEFT JOIN ( SELECT unit, tahun, SUM($bi) AS sum_tsm FROM db_monthly_report.tbl_monthly_estate WHERE tahun='$thn1' AND id_detail='ESTLSTM' GROUP BY unit, tahun) c ON c.unit = a.nama_unit AND c.tahun='$thn1'
                LEFT JOIN (SELECT unit, tahun, SUM($sum_atp) AS sum_atp, SUM($sum_rtp) AS sum_rtp FROM db_monthly_report.tbl_blok_replanting WHERE tahun='$thn1'GROUP BY unit, tahun) b ON b.unit = a.nama_unit AND b.tahun='$thn1' WHERE a.kelompok='Divisi'AND a.status='Y' AND a.tahun='$tahun_sekarang' AND $where ");
if ($thn1 == 2025 && $bln1 >= 10) {
	$tgl_hi = date("Y-m-d", strtotime($pi));
	$tgl_hl = date("Y-m-d", strtotime($pl));
	$array_data = luas_and_puspanen_oss($pu, $tgl_hi, $tgl_hl);
	$tbl_luas_panen =  $array_data['luas_panen_aktual'];
	$tbl_pus =  $array_data['pus_9'];

	$data_lhk = lhk_oss($pu, $tgl_hi, $tgl_hl);
	$tbl_tkpanen =  $data_lhk['tk_hadir'];
	$tbl_tkps =  $data_lhk['tk_tersedia'];
	$rstn =  $data_lhk['restan_kg'];
	$jjpn =  $data_lhk['janjang_panen'];
	$data_taksasi = taksasi_oss($pu, $tgl_hi, $tgl_hl);
	$tbl_luas_panen_taksasi = $data_taksasi['luas_panen_taksasi'];
	$target_panen_normal = $data_taksasi['luas_panen_normal'];
} elseif ($thn1 > 2025) {
	$tgl_hi = date("Y-m-d", strtotime($pi));
	$tgl_hl = date("Y-m-d", strtotime($pl));
	$array_data = luas_and_puspanen_oss($pu, $tgl_hi, $tgl_hl);
	$tbl_luas_panen =  $array_data['luas_panen_aktual'];
	$tbl_pus =  $array_data['pus_9'];

	$data_lhk = lhk_oss($pu, $tgl_hi, $tgl_hl);
	$tbl_tkpanen =  $data_lhk['tk_hadir'];
	$tbl_tkps =  $data_lhk['tk_tersedia'];
	$rstn =  $data_lhk['restan_kg'];
	$jjpn =  $data_lhk['janjang_panen'];
	$data_taksasi = taksasi_oss($pu, $tgl_hi, $tgl_hl);
	$tbl_luas_panen_taksasi = $data_taksasi['luas_panen_taksasi'];
	$target_panen_normal = $data_taksasi['luas_panen_normal'];
} else {
	$tbl_luas_panen = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='LSPN' AND $where");

	$tbl_pus = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PUS9' AND $where");
	$tbl_tkpanen = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='TKPN' AND $where");

	$tbl_tkps = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='TKPS' AND $where");

	$rstn = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='RSTN' AND $where");

	$jjpn = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='JJPN' AND $where");

	$tbl_hancak2 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='HTKS' AND $where");

	$tgl_hi = date("Y-m-d", strtotime($pi));
	$tgl_hl = date("Y-m-d", strtotime($pl));
	$data_taksasi = taksasi_oss($pu, $tgl_hi, $tgl_hl);
	$target_panen_normal = $data_taksasi['luas_panen_normal'];
}
$tbl_tgpn_bln = mysqli_query($conn, "SELECT b.tanggal_transaksi, a.nama_provinsi as id_lokasi,a.cluster_region,a.class,a.nama_region as id_region,a.kelompok,a.status as status_region, b.estate, b.divisi, b.luas_panen_normal  FROM master_data.master_unit_usaha a INNER JOIN oss.db_taksasi_panen b ON b.divisi = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND YEAR(b.tanggal_transaksi) = '$thn1' AND $where");

// BUDGET
$tbl_budget_hr = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_budget_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Budget' and b.id_detail='PRDT' AND $where");

$tbl_budget_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_budget_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' and b.id_detail='PRDT' AND $where");

// Aktual
$tbl_aktual_hi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

$tbl_aktual_bi = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");


$tbl_aktual_bl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");


// Management panen
$tbl_tkps_bl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='TKPS' AND $where");


$rstn_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='RSTN' AND $where");

// $sphti = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='SPHT' AND $where");

$tbl_lstm2 = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='LSTM' AND $where");

$tabel_pkkt = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='PKKT' AND $where");

$jjpn_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='JJPN' AND $where");


$tbl_luas_panen_bulan = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='LSPN' AND $where");

$tbl_hke_abtd = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='ABTD' AND $where");

$tbl_hke_abdb = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='ABDB' AND $where");

$tbl_hke_akbk = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='AKBK' AND $where");

$tbl_tkpanen_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='TKPN' AND $where");

$tbl_pus_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='PUS9' AND $where");

// $tbl_output_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='HKPN' AND $where");

$tbl_hancak_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='HTKS' AND $where");

// MUTUBUAH
$tbl_ripe = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='RPNS' AND $where");

$tbl_unripe = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='UNRP' AND $where");

$tbl_undripe = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='UNDR' AND $where");

$tbl_overipe = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='OVER' AND $where");

$tbl_brondol = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='LOSE' AND $where");

$tbl_kontaminasi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='KONT' AND $where");

$tbl_ripe_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='RPNS' AND $where");

$tbl_unripe_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='UNRP' AND $where");

$tbl_undripe_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='UNDR' AND $where");

$tbl_brondol_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='LOSE' AND $where");

$tbl_kontaminasi_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='KONT' AND $where");

$tbl_overipe_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='OVER' AND $where");

$list = [['type' => 1, 'list' => ''], ['type' => 2, 'list' => '▶ Rata2 Management Panen Harian'], ['type' => 3, 'list' => '▶ Mutu Buah']];
$data_list = [];
foreach ($list as $key => $val) {
	$data_list[$key] = ['type' => $val['type'], 'list' => $val['list']];
	if ($val['type'] == 1) {
		// AKTUAL TAHUN LALU
		$bl_terpilih = get_sum_bi2($bi, $tbl_aktual_bl, $pu);

		$jumlah_bl = pembagian($bl_terpilih, $hke_bulan['jml_hke_bln']);
		$aktual_hl = $jumlah_bl * $hke_bulan_terpakai['jml_hke_terpakai'];


		$aktual_bl = get_sum_sbi($bln1, $tbl_aktual_bl, $pu);
		$aktual_thl = $aktual_bl + $aktual_hl;
		$data_aktual2 = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $tbl_aktual_bl, $pu);
		if ($bln1 == '1') {
			$data_bulan_aktual_thl = [
				number_format($aktual_hl, 0, ',', '.',),
				0,
				0
			];
		} elseif ($bln1 == '2') {
			$data_bulan_aktual_thl = [
				number_format($data_aktual2[0], 0, ',', '.',),
				number_format($aktual_hl, 0, ',', '.',),
				0
			];
		} else {
			$data_bulan_aktual_thl = [
				number_format($data_aktual2[0], 0, ',', '.',),
				number_format($data_aktual2[1], 0, ',', '.',),
				number_format($aktual_hl, 0, ',', '.',),
			];
		}


		// AKTUAL TAHUN INI
		$aktual_hi = get_sum_tsdhi($w0, $tbl_aktual_hi, $pu);
		$aktual_bi = get_sum_sbi($bln1, $tbl_aktual_bi, $pu);
		$aktual_thi = $aktual_bi + $aktual_hi;
		$data_bulan_aktual1 = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $tbl_aktual_bi, $pu);

		if ($bln1 == '1') {
			$data_bulan_aktual_thi = [
				number_format($aktual_hi, 0, ',', '.',),
				0,
				0
			];
		} elseif ($bln1 == '2') {
			$data_bulan_aktual_thi = [
				number_format($data_bulan_aktual1[0], 0, ',', '.',),
				number_format($aktual_hi, 0, ',', '.',),
				0
			];
		} else {
			$data_bulan_aktual_thi = [
				number_format($data_bulan_aktual1[0], 0, ',', '.',),
				number_format($data_bulan_aktual1[1], 0, ',', '.',),
				number_format($aktual_hi, 0, ',', '.',),
			];
		}

		// BUDGET
		$hasil_budget_shi = get_sum_tsdhi($w0, $tbl_budget_hr, $pu);
		$hasil_budget_sbi = get_sum_sbi($bln1, $tbl_budget_bln, $pu);
		$budget_sdbi = $hasil_budget_shi + $hasil_budget_sbi;
		$data_bulan_bg = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $tbl_budget_bln, $pu);
		if ($bln1 == '1') {
			$data_bulan_budget = [
				number_format($hasil_budget_shi, 0, ',', '.',),
				0,
				0
			];
		} elseif ($bln1 == '2') {
			$data_bulan_budget = [
				number_format($data_bulan_bg[0], 0, ',', '.',),
				number_format($hasil_budget_shi, 0, ',', '.',),
				0
			];
		} else {
			$data_bulan_budget = [
				number_format($data_bulan_bg[0], 0, ',', '.',),
				number_format($data_bulan_bg[1], 0, ',', '.',),
				number_format($hasil_budget_shi, 0, ',', '.',),
			];
		}

		$ach_budget_sdhi = ach($aktual_hi, $hasil_budget_shi);
		$ach_budget_sdbi = ach($aktual_thi, $budget_sdbi);

		if ($bln1 == '1') {
			$data_bulan_ach_budget = [
				$ach_budget_sdhi,
				0,
				0
			];
		} elseif ($bln1 == '2') {
			$data_bulan_ach_budget = [
				(($data_bulan_aktual1[0] / $data_bulan_bg[0]) * 100),
				$ach_budget_sdhi,
				0
			];
		} else {
			$data_bulan_ach_budget = [
				(($data_bulan_aktual1[0] / $data_bulan_bg[0]) * 100),
				(($data_bulan_aktual1[1] / $data_bulan_bg[1]) * 100),
				$ach_budget_sdhi,
			];
		}

		$growt_sdbi = growth($aktual_thi, $aktual_thl);
		$growt_sdhi = growth($aktual_hi, $aktual_hl);

		if ($bln1 == '1') {
			$data_bulan_growth = [
				$growt_sdhi,
				0,
				0
			];
		} elseif ($bln1 == '2') {
			$data_bulan_growth = [
				((($data_bulan_aktual1[0] - $data_aktual2[0]) / $data_aktual2[0]) * 100),
				$growt_sdhi,
				0
			];
		} else {
			$data_bulan_growth = [
				((($data_bulan_aktual1[0] - $data_aktual2[0]) / $data_aktual2[0]) * 100),
				((($data_bulan_aktual1[1] - $data_aktual2[1]) / $data_aktual2[1]) * 100),
				$growt_sdhi,
			];
		}


		// number_format
		$aktual_thl = number_format($aktual_thl, 0, ',', '.',);
		$aktual_thi = number_format($aktual_thi, 0, ',', '.',);
		$budget_sdbi = number_format($budget_sdbi, 0, ',', '.',);
		$ach_budget_sdbi = number_format($ach_budget_sdbi, 2, ',', '.',);
		$growt_sdbi = number_format($growt_sdbi, 2, ',', '.',);

		$bgColor = '#dbdbdb';
		$bold = 'bold';

		$data_list[$key] += ['detail_list' => [
			['nama' => 'Aktual Produksi ' . $thn2, 'sat' => 'Ton', 'data_bulan' => $data_bulan_aktual_thl, 'sdbi' => $aktual_thl, 'bgColor' => '', 'bold' => '', 'padding' => '',],
			['nama' => 'Aktual Produksi ' . $thn1, 'sat' => 'Ton', 'url' => 'produksi_tbs_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=tbl_prod_int', 'data_bulan' => $data_bulan_aktual_thi, 'sdbi' => $aktual_thi, 'bgColor' => '', 'bold' => '', 'padding' => '',],
			['nama' => 'Budget Produksi ' . $thn1, 'sat' => 'Ton', 'data_bulan' => $data_bulan_budget, 'sdbi' => $budget_sdbi, 'bgColor' => '', 'bold' => '', 'padding' => ''],
			['nama' => 'Ach Budget', 'sat' => '%', 'data_bulan' => $data_bulan_ach_budget, 'sdbi' => $ach_budget_sdbi, 'bgColor' => $bgColor, 'bold' => $bold],
			['nama' => 'Growth Produksi', 'sat' => '%', 'data_bulan' => $data_bulan_growth, 'sdbi' =>	$growt_sdbi, 'bgColor' => $bgColor, 'bold' => $bold]
		]];
	} elseif ($val['type'] == 2) {
		// Restan
		$value_shi = get_sum_tsdhi($w0, $rstn, $pu);
		$shi = pembagian($value_shi, 1000);
		$bulan_ini = get_sum_sbi($bln1, $rstn_bln, $pu);
		$jshi = get_sdhi($w0, $rstn, $pu);
		$sdhi = pembagian($shi, $jshi);

		$restan_sdbi = number_format((($bulan_ini + $sdhi) / $bln1), 0, ',', '.');

		$x = 31;
		$b1 = preg_replace('/\D/', '', $bg1);
		$b2 = preg_replace('/\D/', '', $bg2);
		$b3 = preg_replace('/\D/', '', $bg3);
		$b4 = preg_replace('/\D/', '', $bg4);
		$restanBulan = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $rstn_bln, $pu);
		if ($bln1 == '1') {
			$data_bulan_restan = [
				number_format($sdhi, 0, ',', '.',),
				0,
				0
			];
		} elseif ($bln1 == '2') {
			$val1 = $restanBulan[0];

			$data_bulan_restan = [
				number_format($val1, 0, ',', '.',),
				number_format($sdhi, 0, ',', '.',),
				0
			];
		} else {
			$val1 = $restanBulan[0];
			$val2 = $restanBulan[1];
			$data_bulan_restan = [
				number_format($val1, 0, ',', '.',),
				number_format($val2, 0, ',', '.',),
				number_format($sdhi, 0, ',', '.',),
			];
		}



		//  AKP
		$lstm = get_sum_bl('actual', $tbl_lstm, $pu);
		$jpkk = get_sum_bi2($bi, $tabel_pkkt, $pu);
		$spht = pembagian($jpkk, $lstm);
		// $spht = get_sum_bi_est_avg($bi, $sphti, $pu);
		$jjgi = get_sum_tsdhi($w0, $jjpn, $pu);
		$luas_panen = get_sum_tsdhi($w0, $tbl_luas_panen, $pu);
		$sdhi = bagi_kali_3v_100($jjgi, $luas_panen, $spht);

		$bulan_lstm = get_mbsum_sbi($bln1, $tbl_lstm2, $pu);
		$bulan_jpkk = get_mbsum_sbi($bln1, $tabel_pkkt, $pu);
		$spht_bulan = pembagian($bulan_jpkk, $bulan_lstm);

		// $spht_bulan = get_mbsum_sbi_avg($bln1, $sphti, $pu);
		$jjgi = get_sum_sbi($bln1, $jjpn_bln, $pu);
		$luas_panen = 0;
		for ($i = 1; $i < $bln1; $i++) {
			$bx = 'b' . $i;
			$x = get_sum_bl($bx, $tbl_luas_panen_bulan, $pu);
			$luas_panen += $x;
		}
		$sbi = bagi_kali_3v_100($jjgi, $luas_panen, $spht_bulan);
		$akp_sdbi = number_format(($sbi + $sdhi), 0, ',', '.');

		$b0 = (int)substr($bg1, 1);
		$b1 = (int)substr($bg2, 1);
		$b2 = (int)substr($bg3, 1);
		$data_bulan_jjpn = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $jjpn_bln, $pu);
		$data_lspn_0 = get_sum_bl($bg1, $tbl_luas_panen_bulan, $pu);
		$data_lspn_1 = get_sum_bl($bg2, $tbl_luas_panen_bulan, $pu);
		$data_lspn_2 = get_sum_bl($bg3, $tbl_luas_panen_bulan, $pu);

		$data_bulan_lstm = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $tbl_lstm2, $pu);
		$data_bulan_jpkk = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $tabel_pkkt, $pu);
		$spht0 = pembagian($data_bulan_jpkk[0], $data_bulan_lstm[0]);
		$spht1 = pembagian($data_bulan_jpkk[1], $data_bulan_lstm[1]);
		$spht2 = pembagian($data_bulan_jpkk[2], $data_bulan_lstm[2]);
		$spht3 = pembagian($data_bulan_jpkk[3], $data_bulan_lstm[3]);

		$data_bulan_spht = get_bi4_est_avg($bg1, $bg2, $bg3, $bg4, $sphti, $pu);
		if ($bln1 == '1') {
			$data_bulan_akp = [
				number_format($sdhi, 0, ',', '.'),
				0,
				0
			];
		} elseif ($bln1 == '2') {
			$lspn_spht = ($data_lspn_0 * $data_hke_setahun[$bg1]) * $spht0;
			$akpbln = bagi_kali_2v_100($data_bulan_jjpn[0], $lspn_spht);
			$data_bulan_akp = [
				number_format($akpbln, 0, ',', '.'),
				number_format($sdhi, 0, ',', '.'),
				0
			];
		} else {
			$lspn_spht = ($data_lspn_0 * $data_hke_setahun[$bg1]) * $spht0;
			$akpbln0 = bagi_kali_2v_100($data_bulan_jjpn[0], $lspn_spht);
			$lspn_spht1 = ($data_lspn_1 * $data_hke_setahun[$bg2]) * $spht1;
			$akpbln1 = bagi_kali_2v_100($data_bulan_jjpn[1], $lspn_spht1);
			$data_bulan_akp = [
				number_format($akpbln0, 0, ',', '.'),
				number_format($akpbln1, 0, ',', '.'),
				number_format($sdhi, 0, ',', '.'),
			];
		}

		// TARGET PANEN
		$sdhi = get_sum_tsdhi_avg($w0, $target_panen_normal, $pu);
		$b1 = preg_replace('/\D/', '', $bg1);
		$b2 = preg_replace('/\D/', '', $bg2);
		$b3 = preg_replace('/\D/', '', $bg3);
		$b4 = preg_replace('/\D/', '', $bg4);
		$x = 31;
		if ($bln1 == $b1) {
			$val1 = $sdhi;
		} else {
			$val1 = get_tgpn_bln_oss($thn1, $b1, $x, $tbl_tgpn_bln, $pu);
		}
		if ($bln1 == $b2) {
			$val2 = $sdhi;
		} else {
			$val2 = get_tgpn_bln_oss($thn1, $b2, $x, $tbl_tgpn_bln, $pu);
		}


		if ($bln1 == '1') {
			$data_bulan_tgpn = [
				number_format($sdhi, 0, ',', '.',),
				0,
				0
			];
		} elseif ($bln1 == '2') {
			$data_bulan_tgpn = [
				number_format($val1, 0, ',', '.',),
				number_format($sdhi, 0, ',', '.',),
				0
			];
		} else {
			$data_bulan_tgpn = [
				number_format($val1, 0, ',', '.',),
				number_format($val2, 0, ',', '.',),
				number_format($sdhi, 0, ',', '.',),
			];
		}

		$bi = 0;
		for ($i = 1; $i < $bln1; $i++) {
			$bi += get_tgpn_bln_oss($thn1, $i, 31, $tbl_tgpn_bln, $pu);
		}

		$sdhi = get_sum_tsdhi_avg($w0, $target_panen_normal, $pu);

		$sdbi = $bi + $sdhi;
		$target_panen_sdbi = number_format($sdbi, 0, ',', '.');



		// LUAS PANEN
		$tsdhi_lp = get_sum_tsdhi($w0, $tbl_luas_panen, $pu);
		$jshi_lp = get_sdhi($w0, $tbl_luas_panen, $pu);
		$sbi_lp = get_sum_sbi($bln1, $tbl_luas_panen_bulan, $pu);

		$shi_lp = pembagian($tsdhi_lp, $jshi_lp);

		if ($sbi_lp == 0) {
			$luas_panen_sdbi = 0;
		} else {
			$luas_panen_sdbi = number_format((($sbi_lp + $shi_lp) / $bln1), 0, ',', '.');
		}
		if ($bln1 == 1) {
			$luas_panen_sdbi = number_format($shi_lp, 0, ',', '.');
		} else {
			$luas_panen_sdbi = $luas_panen_sdbi;
		}

		$x = 31;
		$b1 = preg_replace('/\D/', '', $bg1);
		$b2 = preg_replace('/\D/', '', $bg2);
		$b3 = preg_replace('/\D/', '', $bg3);
		$b4 = preg_replace('/\D/', '', $bg4);

		$dataB = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $tbl_luas_panen_bulan, $pu);
		if ($bln1 == '1') {
			$data_bulan_aktual_panen = [
				number_format($sdhi, 0, ',', '.',),
				0,
				0
			];
		} elseif ($bln1 == '2') {
			$val1 = $dataB[0];

			$data_bulan_aktual_panen = [
				number_format($val1, 0, ',', '.',),
				number_format($sdhi, 0, ',', '.',),
				0
			];
		} else {
			$val1 = $dataB[0];
			$val2 = $dataB[1];
			$data_bulan_aktual_panen = [
				number_format($val1, 0, ',', '.',),
				number_format($val2, 0, ',', '.',),
				number_format($sdhi, 0, ',', '.',),
			];
		}



		// HANCAK TDK TUNTAS
		if ($thn1 == 2025 && $bln1 >= 10) {
			$shi_hancak = get_sum_tsdhi3($w0, $tbl_luas_panen_taksasi, $tbl_luas_panen, $pu);
		} elseif ($thn1 > 2025) {
			$shi_hancak = get_sum_tsdhi3($w0, $tbl_luas_panen_taksasi, $tbl_luas_panen, $pu);
		} else {
			$tsdhi_hancak = get_sum_tsdhi($w0, $tbl_hancak2, $pu);
			$jshi_hancak = get_sdhi($w0, $tbl_hancak2, $pu);
			$shi_hancak = pembagian($tsdhi_hancak, $jshi_hancak);
		}
		$sbi_hancak = get_sum_sbi($bln1, $tbl_hancak_bln, $pu);


		if ($sbi_hancak == 0) {
			$hancak_sdbi = 0;
		} else {
			$hancak_sdbi = number_format((($sbi_hancak + $shi_hancak) / $bln1), 0, ',', '.');
		}
		if ($bln1 == 1) {
			$hancak_sdbi = number_format($shi_hancak, 0, ',', '.');
		} else {
			$hancak_sdbi = $hancak_sdbi;
		}

		$x = 31;
		$b1 = preg_replace('/\D/', '', $bg1);
		$b2 = preg_replace('/\D/', '', $bg2);
		$b3 = preg_replace('/\D/', '', $bg3);
		$b4 = preg_replace('/\D/', '', $bg4);

		$dataB = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $tbl_hancak_bln, $pu);
		if ($bln1 == '1') {
			$data_bulan_hancak = [
				number_format($sdhi, 0, ',', '.',),
				0,
				0
			];
		} elseif ($bln1 == '2') {
			$val1 = $dataB[0];

			$data_bulan_hancak = [
				number_format($val1, 0, ',', '.',),
				number_format($sdhi, 0, ',', '.',),
				0
			];
		} else {
			$val1 = $dataB[0];
			$val2 = $dataB[1];
			$data_bulan_hancak = [
				number_format($val1, 0, ',', '.',),
				number_format($val2, 0, ',', '.',),
				number_format($sdhi, 0, ',', '.',),
			];
		}


		// PUS > 9 HARI
		$tsdhi_pus = get_sum_tsdhi($w0, $tbl_pus, $pu);
		$jshi_pus = get_sdhi($w0, $tbl_pus, $pu);
		$sbi_pus = get_sum_sbi($bln1, $tbl_pus_bln, $pu);

		$shi_pus = pembagian($tsdhi_pus, $jshi_pus);


		if ($sbi_pus == 0) {
			$pusingan_sdbi = 0;
		} else {
			$pusingan_sdbi = number_format((($sbi_pus + $shi_pus) / $bln1), 0, ',', '.');
		}
		if ($bln1 == 1) {
			$pusingan_sdbi = number_format($shi_pus, 0, ',', '.');
		} else {
			$pusingan_sdbi = $pusingan_sdbi;
		}

		$x = 31;
		$b1 = preg_replace('/\D/', '', $bg1);
		$b2 = preg_replace('/\D/', '', $bg2);
		$b3 = preg_replace('/\D/', '', $bg3);
		$b4 = preg_replace('/\D/', '', $bg4);

		$dataB = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $tbl_pus_bln, $pu);
		if ($bln1 == '1') {
			$data_bulan_pusingan = [
				number_format($sdhi, 0, ',', '.',),
				0,
				0
			];
		} elseif ($bln1 == '2') {
			$val1 = $dataB[0];

			$data_bulan_pusingan = [
				number_format($val1, 0, ',', '.',),
				number_format($sdhi, 0, ',', '.',),
				0
			];
		} else {
			$val1 = $dataB[0];
			$val2 = $dataB[1];
			$data_bulan_pusingan = [
				number_format($val1, 0, ',', '.',),
				number_format($val2, 0, ',', '.',),
				number_format($sdhi, 0, ',', '.',),
			];
		}

		// TK PANEN
		$tsdhi_tkpanen = get_sum_tsdhi($w0, $tbl_tkpanen, $pu);
		$jshi_tkpanen = get_sdhi($w0, $tbl_tkpanen, $pu);
		$sbi_tkpanen = get_sum_sbi($bln1, $tbl_tkpanen_bln, $pu);

		$shi_tkpanen = pembagian($tsdhi_tkpanen, $jshi_tkpanen);


		if ($sbi_tkpanen == 0) {
			$tk_panen_sdbi = 0;
		} else {
			$tk_panen_sdbi = number_format((($sbi_tkpanen + $shi_tkpanen) / $bln1), 0, ',', '.');
		}
		if ($bln1 == 1) {
			$tk_panen_sdbi = number_format($shi_tkpanen, 0, ',', '.');
		} else {
			$tk_panen_sdbi = $tk_panen_sdbi;
		}

		$x = 31;
		$b1 = preg_replace('/\D/', '', $bg1);
		$b2 = preg_replace('/\D/', '', $bg2);
		$b3 = preg_replace('/\D/', '', $bg3);
		$b4 = preg_replace('/\D/', '', $bg4);


		if ($bln1 == '1') {
			$data_bulan_tk_panen = [
				number_format($shi_tkpanen, 0, ',', '.',),
				0,
				0
			];
		} elseif ($bln1 == '2') {
			$val1 = get_sum_bl($bg1, $tbl_tkpanen_bln, $pu);
			$data_bulan_tk_panen = [
				number_format($val1, 0, ',', '.',),
				number_format($shi_tkpanen, 0, ',', '.',),
				0
			];
		} else {
			$val1 = get_sum_bl($bg1, $tbl_tkpanen_bln, $pu);
			$val2 = get_sum_bl($bg2, $tbl_tkpanen_bln, $pu);
			$data_bulan_tk_panen = [
				number_format($val1, 0, ',', '.',),
				number_format($val2, 0, ',', '.',),
				number_format($shi_tkpanen, 0, ',', '.',),
			];
		}
		// OUTPUT PANEN
		$tsdhi_outputpanen = get_sum_tsdhi($w0, $tbl_tkpanen, $pu);
		$produksi_hr = get_sum_tsdhi($w0, $tbl_aktual_hi, $pu);
		// $sbi_ouputpanen = get_sum_sbi($bln1, $tbl_output_bln, $pu);
		$tkPanen_bln = get_sum_sbi($bln1, $tbl_tkpanen_bln, $pu);
		$produksi_bln = get_sum_sbi($bln1, $tbl_aktual_bi, $pu);
		$produksi_harian = $produksi_hr * 1000;
		$produksi_bulan = $produksi_bln * 1000;
		$jmlh_hkpanen = 0;
		for ($i = 1; $i < $bln1; $i++) {
			$bx = 'b' . $i;
			$x = get_sum_bl($bx, $tbl_tkpanen_bln, $pu);
			$jmlh_hkpanen += $x * $data_hke_setahun[$bx];
		}
		if (($produksi_bulan + $produksi_harian) == 0 or ($jmlh_hkpanen + $tsdhi_outputpanen) == 0) {
			$output_panen_sdbi = 0;
		} else {
			$output_panen_sdbi = number_format((($produksi_bulan + $produksi_harian) / ($jmlh_hkpanen + $tsdhi_outputpanen)), 0, ',', '.');
		}

		$sdhi_output = pembagian($produksi_harian, $tsdhi_outputpanen);
		$x = 31;
		$b1 = preg_replace('/\D/', '', $bg1);
		$b2 = preg_replace('/\D/', '', $bg2);
		$b3 = preg_replace('/\D/', '', $bg3);
		$b4 = preg_replace('/\D/', '', $bg4);

		$dataA = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $tbl_aktual_bi, $pu);
		$dataB = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $tbl_tkpanen_bln, $pu);
		if ($bln1 == $b1) {
			$val1 = $shi;
		} else {
			$sdhi = $dataA[0];
			$sdhi2 = $dataB[0] * $data_hke_setahun[$bg1];
			$ptshi = $sdhi * 1000;
			$val1 = pembagian($ptshi, $sdhi2);
		}
		if ($bln1 == $b2) {
			$val2 = $shi;
		} else {
			$sdhi = $dataA[1];
			$sdhi2 = $dataB[1] * $data_hke_setahun[$bg2];
			$ptshi = $sdhi * 1000;
			$val2 = pembagian($ptshi, $sdhi2);
		}

		if ($bln1 == '1') {
			$data_bulan_output = [
				number_format($sdhi_output, 0, ',', '.',),
				0,
				0
			];
		} elseif ($bln1 == '2') {
			$data_bulan_output = [
				number_format($val1, 0, ',', '.',),
				number_format($sdhi_output, 0, ',', '.',),
				0
			];
		} else {
			$data_bulan_output = [
				number_format($val1, 0, ',', '.',),
				number_format($val2, 0, ',', '.',),
				number_format($sdhi_output, 0, ',', '.',),
			];
		}


		// HKE
		$akbl = get_sum_sbi($bln1, $tbl_hke_akbk, $pu);
		$adbl = get_sum_sbi($bln1, $tbl_hke_abdb, $pu);
		$atbl = get_sum_sbi($bln1, $tbl_hke_abtd, $pu);

		$ashi = get_sum_tsdhi($w0, $tbl_tkpanen, $pu);
		$tshi = get_sum_tsdhi($w0, $tbl_tkps, $pu);

		if (($akbl + $ashi) == 0 or ($adbl + $atbl + $tshi) == 0) {
			$hke_sdbi = 0;
		} else {
			$hke_sdbi = ((($akbl + $ashi) / ($akbl + $adbl + $atbl + $tshi)) * 100);
		}
		if ($bln1 == 1) {
			$sdbi = bagi_kali_2v_100($ashi, $tshi);
			$hke_sdbi = number_format($sdbi, 0, ',', '.');
		} else {
			$hke_sdbi = number_format($hke_sdbi, 0, ',', '.');
		}
		$sdhi_hke = bagi_kali_2v_100($ashi, $tshi);

		$x = 31;
		$b1 = preg_replace('/\D/', '', $bg1);
		$b2 = preg_replace('/\D/', '', $bg2);
		$b3 = preg_replace('/\D/', '', $bg3);
		$b4 = preg_replace('/\D/', '', $bg4);
		if ($bln1 == $b1) {
			$val1 = $shi;
		} else {
			$sdhi = get_sum_bl($bg1, $tbl_tkpanen_bln, $pu);
			$sdhi2 =  get_sum_bl($bg1, $tbl_tkps_bl, $pu);
			$val1 = bagi_kali_2v_100($sdhi, $sdhi2);
		}
		if ($bln1 == $b2) {
			$val2 = $shi;
		} else {
			$sdhi = get_sum_bl($bg2, $tbl_tkpanen_bln, $pu);
			$sdhi2 =  get_sum_bl($bg2, $tbl_tkps_bl, $pu);
			$val2 = bagi_kali_2v_100($sdhi, $sdhi2);
		}

		if ($bln1 == '1') {
			$data_bulan_hke = [
				number_format($sdhi_hke, 0, ',', '.',),
				0,
				0
			];
		} elseif ($bln1 == '2') {
			$data_bulan_hke = [
				number_format($val1, 0, ',', '.',),
				number_format($sdhi_hke, 0, ',', '.',),
				0
			];
		} else {
			$data_bulan_hke = [
				number_format($val1, 0, ',', '.',),
				number_format($val2, 0, ',', '.',),
				number_format($sdhi_hke, 0, ',', '.',),
			];
		}
		// ========
		$url_produksi = 'produksi_tbs_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
		$url_harvesting = 'harvesting_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';

		$data_list[$key] += ['detail_list' => [
			['nama' => 'Restan', 'sat' => 'Ton', 'url' => $url_produksi . 'tbl_restan', 'data_bulan' => $data_bulan_restan, 'sdbi' => $restan_sdbi == 0 ? '' : $restan_sdbi, 'bgColor' => '', 'bold' => '', 'padding' => ''],
			['nama' => 'AKP', 'sat' => '%', 'url' => $url_produksi . 'tbl_pn_analisa_harian', 'data_bulan' => $data_bulan_akp, 'sdbi' => $akp_sdbi == 0 ? '' : $akp_sdbi, 'bgColor' => '', 'bold' => '', 'padding' => ''],
			['nama' => 'Target Panen Normal', 'sat' => 'Ha', 'url' => $url_harvesting . 'tbl_pn_luaspanen', 'data_bulan' => $data_bulan_tgpn, 'sdbi' =>  $target_panen_sdbi == 0 ? '' : $target_panen_sdbi, 'bgColor' => '', 'bold' => '', 'padding' => ''],
			['nama' => 'Aktual Panen', 'sat' => 'Ha', 'url' => $url_harvesting . 'tbl_pn_luaspanen', 'data_bulan' => $data_bulan_aktual_panen, 'sdbi' => $luas_panen_sdbi == 0 ? '' : $luas_panen_sdbi, 'bgColor' => '', 'bold' => '', 'padding' => ''],
			['nama' => 'Tdk Tuntas', 'sat' => 'Ha', 'url' => $url_harvesting . 'tbl_pn_hancak', 'data_bulan' => $data_bulan_hancak, 'sdbi' => $hancak_sdbi == 0 ? '' : $hancak_sdbi, 'bgColor' => '', 'bold' => '', 'padding' => ''],
			['nama' => 'Pus. > 9 Hari', 'sat' => 'Ha', 'url' => $url_harvesting . 'tbl_pn_pus', 'data_bulan' => $data_bulan_pusingan, 'sdbi' => $pusingan_sdbi == 0 ? '' : $pusingan_sdbi, 'bgColor' => '', 'bold' => '', 'padding' => ''],
			['nama' => 'TK Panen Inti', 'sat' => 'Org', 'url' => $url_harvesting . 'tbl_pn_tkpanen', 'data_bulan' => $data_bulan_tk_panen, 'sdbi' => $tk_panen_sdbi == 0 ? '' : $tk_panen_sdbi, 'bgColor' => '', 'bold' => '', 'padding' => ''],
			['nama' => 'Output Panen', 'sat' => 'Kg/Tk', 'url' => $url_harvesting . 'tbl_pn_putpanen', 'data_bulan' => $data_bulan_output, 'sdbi' => $output_panen_sdbi == 0 ? '' : $output_panen_sdbi, 'bgColor' => '', 'bold' => '', 'padding' => ''],
			['nama' => 'HKE', 'sat' => '%', 'url' => $url_harvesting . 'tbl_pn_hkepanen', 'data_bulan' => $data_bulan_hke, 'sdbi' => $hke_sdbi == 0 ? '' : $hke_sdbi]
		]];
	} else {
		// ripeness
		//  $hasil_ripe = get_esum_sdhi_sdbi_avg_mutubuah($w0, $tbl_ripe, $tbl_aktual_hi, $pu, $bln1, $tbl_ripe_bln);
		$hasil_ripe = get_esum_tsdhi_sbi_avg($pu, $w0, $tbl_ripe, $bln1, $tbl_ripe_bln);
		$ripe_sdbi = $hasil_ripe['sbi'];
		$sdhi = $hasil_ripe['shi'];
		$data_bulan_rpns = get_bi4_est_avg($bg1, $bg2, $bg3, $bg4, $tbl_ripe_bln, $pu);
		if ($bln1 == '1') {
			$data_bulan_ripe = [
				$sdhi,
				0,
				0
			];
		} elseif ($bln1 == '2') {
			$data_bulan_ripe = [
				$data_bulan_rpns[0],
				$sdhi,
				0
			];
		} else {
			$data_bulan_ripe = [
				$data_bulan_rpns[0],
				$data_bulan_rpns[1],
				$sdhi,
			];
		}


		// unripe
		//  $hasil_unripe = get_esum_sdhi_sdbi_avg_mutubuah($w0, $tbl_unripe, $tbl_aktual_hi, $pu, $bln1, $tbl_unripe_bln);
		$hasil_unripe = get_esum_tsdhi_sbi_avg($pu, $w0, $tbl_unripe, $bln1, $tbl_unripe_bln);
		$sdhi = $hasil_unripe['shi'];
		$unripe_sdbi = $hasil_unripe['sbi'];
		$data_bulan_unr = get_bi4_est_avg($bg1, $bg2, $bg3, $bg4, $tbl_unripe_bln, $pu);
		if ($bln1 == '1') {
			$data_bulan_unripe = [
				$sdhi,
				0,
				0
			];
		} elseif ($bln1 == '2') {
			$data_bulan_unripe = [
				$data_bulan_unr[0],
				$sdhi,
				0
			];
		} else {
			$data_bulan_unripe = [
				$data_bulan_unr[0],
				$data_bulan_unr[1],
				$sdhi,
			];
		}


		// underipe
		// $hasil_undripe = get_esum_sdhi_sdbi_avg_mutubuah($w0, $tbl_undripe, $tbl_aktual_hi, $pu, $bln1, $tbl_undripe_bln);
		$hasil_undripe = get_esum_tsdhi_sbi_avg($pu, $w0, $tbl_undripe, $bln1, $tbl_undripe_bln);
		$underipe_sdbi = $hasil_undripe['sbi'];
		$sdhi = $hasil_undripe['shi'];

		$data_bulan_under = get_bi4_est_avg($bg1, $bg2, $bg3, $bg4, $tbl_undripe_bln, $pu);
		if ($bln1 == '1') {
			$data_bulan_underipe = [
				$sdhi,
				0,
				0
			];
		} elseif ($bln1 == '2') {
			$data_bulan_underipe = [
				$data_bulan_under[0],
				$sdhi,
				0
			];
		} else {
			$data_bulan_underipe = [
				$data_bulan_under[0],
				$data_bulan_under[1],
				$sdhi,
			];
		}


		// overipe
		// $hasil_overipe = get_esum_sdhi_sdbi_avg_mutubuah($w0, $tbl_overipe, $tbl_aktual_hi, $pu, $bln1, $tbl_overipe_bln);
		$hasil_overipe = get_esum_tsdhi_sbi_avg($pu, $w0, $tbl_overipe, $bln1, $tbl_overipe_bln);
		$overipe_sdbi = $hasil_overipe['sbi'];
		$sdhi = $hasil_overipe['shi'];
		$data_bulan_over = get_bi4_est_avg($bg1, $bg2, $bg3, $bg4, $tbl_overipe_bln, $pu);
		if ($bln1 == '1') {
			$data_bulan_overipe = [
				$sdhi,
				0,
				0
			];
		} elseif ($bln1 == '2') {
			$data_bulan_overipe = [
				$data_bulan_over[0],
				$sdhi,
				0
			];
		} else {
			$data_bulan_overipe = [
				$data_bulan_over[0],
				$data_bulan_over[1],
				$sdhi,
			];
		}


		// brondol
		// $hasil_brondol = get_esum_sdhi_sdbi_avg_mutubuah($w0, $tbl_brondol, $tbl_aktual_hi, $pu, $bln1, $tbl_brondol_bln);
		$hasil_brondol = get_esum_tsdhi_sbi_avg($pu, $w0, $tbl_brondol, $bln1, $tbl_brondol_bln);
		$brondol_sdbi = $hasil_brondol['sbi'];
		$sdhi = $hasil_brondol['shi'];
		$data_bulan_lose = get_bi4_est_avg($bg1, $bg2, $bg3, $bg4, $tbl_brondol_bln, $pu);
		if ($bln1 == '1') {
			$data_bulan_brondol = [
				$sdhi,
				0,
				0
			];
		} elseif ($bln1 == '2') {
			$data_bulan_brondol = [
				$data_bulan_lose[0],
				$sdhi,
				0
			];
		} else {
			$data_bulan_brondol = [
				$data_bulan_lose[0],
				$data_bulan_lose[1],
				$sdhi,
			];
		}

		// kontaminasi
		// $hasil_kontaminasi = get_esum_sdhi_sdbi_avg_mutubuah($w0, $tbl_kontaminasi, $tbl_aktual_hi, $pu, $bln1, $tbl_kontaminasi_bln);

		$hasil_kontaminasi = get_esum_tsdhi_sbi_avg($pu, $w0, $tbl_kontaminasi, $bln1, $tbl_kontaminasi_bln);
		$kontaminasi_sdbi = $hasil_kontaminasi['sbi'];
		$sdhi = $hasil_kontaminasi['shi'];
		$data_bulan_kont = get_bi4_est_avg($bg1, $bg2, $bg3, $bg4, $tbl_kontaminasi_bln, $pu);
		if ($bln1 == '1') {
			$data_bulan_kontaminasi = [
				$sdhi,
				0,
				0
			];
		} elseif ($bln1 == '2') {
			$data_bulan_kontaminasi = [
				$data_bulan_kont[0],
				$sdhi,
				0
			];
		} else {
			$data_bulan_kontaminasi = [
				$data_bulan_kont[0],
				$data_bulan_kont[1],
				$sdhi,
			];
		}



		$url_mutubuah = 'mutu_buah_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';

		$data_list[$key] += ['detail_list' => [
			['nama' => 'Ripe', 'sat' => '%', 'url' => $url_mutubuah . 'tbl_mb_ripeness', 'data_bulan' => $data_bulan_ripe, 'sdbi' => $ripe_sdbi, 'bgColor' => '', 'bold' => '', 'padding' => ''],
			['nama' => 'Unripe', 'sat' => '%', 'url' => $url_mutubuah . 'tbl_mb_unripe', 'data_bulan' => $data_bulan_unripe, 'sdbi' => $unripe_sdbi, 'bgColor' => '', 'bold' => '', 'padding' => ''],
			['nama' => 'Underripe', 'sat' => '%', 'url' => $url_mutubuah . 'tbl_mb_underripe', 'data_bulan' => $data_bulan_underipe, 'sdbi' => $underipe_sdbi, 'bgColor' => '', 'bold' => '', 'padding' => ''],
			['nama' => 'Overripe', 'sat' => '%', 'url' => $url_mutubuah . 'tbl_mb_overripe', 'data_bulan' => $data_bulan_overipe, 'sdbi' => $overipe_sdbi, 'bgColor' => '', 'bold' => '', 'padding' => ''],
			['nama' => '% Brondol', 'sat' => '%', 'url' => $url_mutubuah . 'tbl_mb_brondolan', 'data_bulan' => $data_bulan_brondol, 'sdbi' => $brondol_sdbi, 'bgColor' => '', 'bold' => '', 'padding' => ''],
			['nama' => 'Kontaminasi', 'sat' => '%', 'url' => $url_mutubuah . 'tbl_mb_kontaminasi', 'data_bulan' => $data_bulan_kontaminasi, 'sdbi' => $kontaminasi_sdbi]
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
$bb = array('Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des');
?>
<div class="card-body pt-0 bg-white"> <!-- #008B8B -->
	<div class="row">
		<div class="col-md-12">
			<div id="grafik_tbs_internal3"></div>
		</div>
	</div>
	<div class="row mt-1">
		<span class="fw-bold text-primary" style="font-size: 18px;">Performance sd Bulan ini</span>
		<div class="table-responsive">
			<table id="example" class="table-hover table-bordered" width="100%">
				<thead style="background-color:#ab4bdb;">
					<tr class="text-white">
						<th class="py-3" style="vertical-align:middle;text-align:center">Uraian</th>
						<th class="" style="vertical-align:middle;text-align:center">Sat</th>
						<th style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg1) - 1] ?></th>
						<th style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg2) - 1] ?></th>
						<th style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg3) - 1] ?></th>
						<th style="vertical-align:middle;text-align:center">sdBi</th>
					</tr>
				</thead>
				<tbody>
					<?php

					foreach ($data_list as $row) {
						$rowspan = count($row['detail_list']);
						if ($row['type'] != 1) {
					?>
							<tr>
								<td class="fw-bold" style="vertical-align:middle;text-align:left;" colspan="6"><span><?= $row['list'] ?>
										<?php if ($row['type'] == 2) { ?>
									</span> <?= $count_area == 0 ? '' : ' || ' ?> <span class="text-danger fw-bold"><i><?= $count_area == 0 ? '' : 'Note: Data belum final' ?> </i></span>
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
								$sdbi = number_format($r['sdbi'], 2, ',', '.');
								if ($r['sdbi'] > $poor_ripe1 && $r['sdbi'] <= $poor_ripe2) {
									$color_sdbi = '#FFF';
									$bg_color_sdbi = $merah;
								} elseif ($r['sdbi'] > $sati_ripe1 && $r['sdbi'] <= $sati_ripe2) {
									$color_sdbi = '#000';
									$bg_color_sdbi = $lime;
								} elseif ($r['sdbi'] > $fair_ripe1 && $r['sdbi'] <= $fair_ripe2) {
									$color_sdbi = '#000';
									$bg_color_sdbi = $kuning;
								} elseif ($r['sdbi'] > $good_ripe1 && $r['sdbi'] <= $good_ripe2) {
									$color_sdbi = '#000';
									$bg_color_sdbi = $hijau;
								} else {
									$color_sdbi = '#000';
									$bg_color_sdbi = '';
								}
							} elseif ($r['nama'] == 'Unripe') {
								$sdbi = number_format($r['sdbi'], 2, ',', '.');
								if ($r['sdbi'] > $poor_unripe1 && $r['sdbi'] <= $poor_unripe2) {
									$color_sdbi = '#FFF';
									$bg_color_sdbi = $merah;
								} elseif ($r['sdbi'] > $sati_unripe1 && $r['sdbi'] <= $sati_unripe2) {
									$color_sdbi = '#000';
									$bg_color_sdbi = $lime;
								} elseif ($r['sdbi'] > $fair_unripe1 && $r['sdbi'] <= $fair_unripe2) {
									$color_sdbi = '#000';
									$bg_color_sdbi = $kuning;
								} elseif ($r['sdbi'] > $good_unripe1 && $r['sdbi'] <= $good_unripe2) {
									$color_sdbi = '#000';
									$bg_color_sdbi = $hijau;
								} else {
									$color_sdbi = '#000';
									$bg_color_sdbi = '';
								}
							} elseif ($r['nama'] == 'Underripe') {
								$sdbi = number_format($r['sdbi'], 2, ',', '.');
								if ($r['sdbi'] > $poor_underipe1 && $r['sdbi'] <= $poor_underipe2) {
									$color_sdbi = '#FFF';
									$bg_color_sdbi = $merah;
								} elseif ($r['sdbi'] > $sati_underipe1 && $r['sdbi'] <= $sati_underipe2) {
									$color_sdbi = '#000';
									$bg_color_sdbi = $lime;
								} elseif ($r['sdbi'] > $fair_underipe1 && $r['sdbi'] <= $fair_underipe2) {
									$color_sdbi = '#000';
									$bg_color_sdbi = $kuning;
								} elseif ($r['sdbi'] > $good_underipe1 && $r['sdbi'] <= $good_underipe2) {
									$color_sdbi = '#000';
									$bg_color_sdbi = $hijau;
								} else {
									$color_sdbi = '#000';
									$bg_color_sdbi = '';
								}
							} elseif ($r['nama'] == 'Overripe') {
								$sdbi = number_format($r['sdbi'], 2, ',', '.');
								if ($r['sdbi'] > $poor_overipe1 && $r['sdbi'] <= $poor_overipe2) {
									$color_sdbi = '#FFF';
									$bg_color_sdbi = $merah;
								} elseif ($r['sdbi'] > $sati_overipe1 && $r['sdbi'] <= $sati_overipe2) {
									$color_sdbi = '#000';
									$bg_color_sdbi = $lime;
								} elseif ($r['sdbi'] > $fair_overipe1 && $r['sdbi'] <= $fair_overipe2) {
									$color_sdbi = '#000';
									$bg_color_sdbi = $kuning;
								} elseif ($r['sdbi'] > $good_overipe1 && $r['sdbi'] <= $good_overipe2) {
									$color_sdbi = '#000';
									$bg_color_sdbi = $hijau;
								} else {
									$color_sdbi = '#000';
									$bg_color_sdbi = '';
								}
							} elseif ($r['nama'] == '% Brondol') {
								$sdbi = number_format($r['sdbi'], 2, ',', '.');
								if ($r['sdbi'] > $poor_brondol1 && $r['sdbi'] <= $poor_brondol2) {
									$color_sdbi = '#FFF';
									$bg_color_sdbi = $merah;
								} elseif ($r['sdbi'] > $sati_brondol1 && $r['sdbi'] <= $sati_brondol2) {
									$color_sdbi = '#000';
									$bg_color_sdbi = $lime;
								} elseif ($r['sdbi'] > $fair_brondol1 && $r['sdbi'] <= $fair_brondol2) {
									$color_sdbi = '#000';
									$bg_color_sdbi = $kuning;
								} elseif ($r['sdbi'] > $good_brondol1 && $r['sdbi'] <= $good_brondol2) {
									$color_sdbi = '#000';
									$bg_color_sdbi = $hijau;
								} else {
									$color_sdbi = '#000';
									$bg_color_sdbi = '';
								}
							} elseif ($r['nama'] == 'Kontaminasi') {
								$sdbi = number_format($r['sdbi'], 2, ',', '.');
								if ($r['sdbi'] > $poor_kontaminasi1 && $r['sdbi'] <= $poor_kontaminasi2) {
									$color_sdbi = '#FFF';
									$bg_color_sdbi = $merah;
								} elseif ($r['sdbi'] > $sati_kontaminasi1 && $r['sdbi'] <= $sati_kontaminasi2) {
									$color_sdbi = '#000';
									$bg_color_sdbi = $lime;
								} elseif ($r['sdbi'] > $fair_kontaminasi1 && $r['sdbi'] <= $fair_kontaminasi2) {
									$color_sdbi = '#000';
									$bg_color_sdbi = $kuning;
								} elseif ($r['sdbi'] > $good_kontaminasi1 && $r['sdbi'] <= $good_kontaminasi2) {
									$color_sdbi = '#000';
									$bg_color_sdbi = $hijau;
								} else {
									$color_sdbi = '#000';
									$bg_color_sdbi = '';
								}
							} elseif ($r['nama'] == 'Ach Budget') {
								$sdbi = $r['sdbi'];
								if ($r['sdbi'] < 90) {
									$color_sdbi = 'white';
									$bg_color_sdbi = 'red';
								} elseif ($r['sdbi'] > 99) {
									$color_sdbi = 'black';
									$bg_color_sdbi = 'lime';
								} else {
									$color_sdbi = 'black';
									$bg_color_sdbi = 'yellow';
								}
							} elseif ($r['nama'] == 'Growth Produksi') {
								$sdbi = $r['sdbi'];
								if ($r['sdbi'] < -10) {
									$color_sdbi = 'white';
									$bg_color_sdbi = 'red';
								} elseif ($r['sdbi'] > 0) {
									$color_sdbi = 'black';
									$bg_color_sdbi = 'lime';
								} else {
									$color_sdbi = 'black';
									$bg_color_sdbi = 'yellow';
								}
							} else {
								$color_sdbi = '';
								$bg_color_sdbi = '';
								$sdbi = $r['sdbi'];
							}


						?>
							<tr>
								<td style="vertical-align:middle;text-align:left;background-color:<?= $r['bgColor'] ?>;font-weight:<?= $r['bold'] ?>">
									<?php if (isset($r['url'])) {
									?>
										<a target="_blank" href="<?= $r['url'] ?>"><?= $r['nama'] ?></a>
									<?php } else { ?>
										<span><?= $r['nama'] ?></span>
									<?php } ?>
								</td>
								<td style="vertical-align:middle;text-align:center;background-color:<?= $r['bgColor'] ?>;font-weight:<?= $r['bold'] ?>"><?= $r['sat'] ?></td>
								<?php
								foreach ($r['data_bulan'] as $val) {
									if ($r['nama'] == 'Ripe') {
										if ($val == 0) {
											$value = '';
										} else {
											$value = number_format($val, 2, ',', '.');
										}

										if ($val > $poor_ripe1 && $val <= $poor_ripe2) {
											$color_bln = '#FFF';
											$bg_color_bln = $merah;
										} elseif ($val > $sati_ripe1 && $val <= $sati_ripe2) {
											$color_bln = '#000';
											$bg_color_bln = $lime;
										} elseif ($val > $fair_ripe1 && $val <= $fair_ripe2) {
											$color_bln = '#000';
											$bg_color_bln = $kuning;
										} elseif ($val > $good_ripe1 && $val <= $good_ripe2) {
											$color_bln = '#000';
											$bg_color_bln = $hijau;
										} else {
											$color_bln = '#000';
											$bg_color_bln = '';
										}
									} elseif ($r['nama'] == 'Unripe') {
										if ($val == 0) {
											$value = '';
										} else {
											$value = number_format($val, 2, ',', '.');
										}
										if ($val > $poor_unripe1 && $val <= $poor_unripe2) {
											$color_bln = '#FFF';
											$bg_color_bln = $merah;
										} elseif ($val > $sati_unripe1 && $val <= $sati_unripe2) {
											$color_bln = '#000';
											$bg_color_bln = $lime;
										} elseif ($val > $fair_unripe1 && $val <= $fair_unripe2) {
											$color_bln = '#000';
											$bg_color_bln = $kuning;
										} elseif ($val > $good_unripe1 && $val <= $good_unripe2) {
											$color_bln = '#000';
											$bg_color_bln = $hijau;
										} else {
											$color_bln = '#000';
											$bg_color_bln = '';
										}
									} elseif ($r['nama'] == 'Underripe') {
										if ($val == 0) {
											$value = '';
										} else {
											$value = number_format($val, 2, ',', '.');
										}
										if ($val > $poor_underipe1 && $val <= $poor_underipe2) {
											$color_bln = '#FFF';
											$bg_color_bln = $merah;
										} elseif ($val > $sati_underipe1 && $val <= $sati_underipe2) {
											$color_bln = '#000';
											$bg_color_bln = $lime;
										} elseif ($val > $fair_underipe1 && $val <= $fair_underipe2) {
											$color_bln = '#000';
											$bg_color_bln = $kuning;
										} elseif ($val > $good_underipe1 && $val <= $good_underipe2) {
											$color_bln = '#000';
											$bg_color_bln = $hijau;
										} else {
											$color_bln = '#000';
											$bg_color_bln = '';
										}
									} elseif ($r['nama'] == 'Overripe') {
										if ($val == 0) {
											$value = '';
										} else {
											$value = number_format($val, 2, ',', '.');
										}
										if ($val > $poor_overipe1 && $val <= $poor_overipe2) {
											$color_bln = '#FFF';
											$bg_color_bln = $merah;
										} elseif ($val > $sati_overipe1 && $val <= $sati_overipe2) {
											$color_bln = '#000';
											$bg_color_bln = $lime;
										} elseif ($val > $fair_overipe1 && $val <= $fair_overipe2) {
											$color_bln = '#000';
											$bg_color_bln = $kuning;
										} elseif ($val > $good_overipe1 && $val <= $good_overipe2) {
											$color_bln = '#000';
											$bg_color_bln = $hijau;
										} else {
											$color_bln = '#000';
											$bg_color_bln = '';
										}
									} elseif ($r['nama'] == '% Brondol') {
										if ($val == 0) {
											$value = '';
										} else {
											$value = number_format($val, 2, ',', '.');
										}
										if ($val > $poor_brondol1 && $val <= $poor_brondol2) {
											$color_bln = '#FFF';
											$bg_color_bln = $merah;
										} elseif ($val > $sati_brondol1 && $val <= $sati_brondol2) {
											$color_bln = '#000';
											$bg_color_bln = $lime;
										} elseif ($val > $fair_brondol1 && $val <= $fair_brondol2) {
											$color_bln = '#000';
											$bg_color_bln = $kuning;
										} elseif ($val > $good_brondol1 && $val <= $good_brondol2) {
											$color_bln = '#000';
											$bg_color_bln = $hijau;
										} else {
											$color_bln = '#000';
											$bg_color_bln = '';
										}
									} elseif ($r['nama'] == 'Kontaminasi') {
										if ($val == 0) {
											$value = '';
										} else {
											$value = number_format($val, 2, ',', '.');
										}
										if ($val > $poor_kontaminasi1 && $val <= $poor_kontaminasi2) {
											$color_bln = '#FFF';
											$bg_color_bln = $merah;
										} elseif ($val > $sati_kontaminasi1 && $val <= $sati_kontaminasi2) {
											$color_bln = '#000';
											$bg_color_bln = $lime;
										} elseif ($val > $fair_kontaminasi1 && $val <= $fair_kontaminasi2) {
											$color_bln = '#000';
											$bg_color_bln = $kuning;
										} elseif ($val > $good_kontaminasi1 && $val <= $good_kontaminasi2) {
											$color_bln = '#000';
											$bg_color_bln = $hijau;
										} else {
											$color_bln = '#000';
											$bg_color_bln = '';
										}
									} elseif ($r['nama'] == 'Ach Budget') {
										if ($val == 0) {
											$value = '';
										} else {
											$value = number_format($val, 2, ',', '.');
										}
										if ($val < 90) {
											$color_bln = 'white';
											$bg_color_bln = 'red';
										} elseif ($val > 99) {
											$color_bln = 'black';
											$bg_color_bln = 'lime';
										} else {
											$color_bln = 'black';
											$bg_color_bln = 'yellow';
										}
									} elseif ($r['nama'] == 'Growth Produksi') {
										if ($val == 0) {
											$value = '';
										} else {
											$value = number_format($val, 2, ',', '.');
										}
										if ($val < -10) {
											$color_bln = 'white';
											$bg_color_bln = 'red';
										} elseif ($val > 0) {
											$color_bln = 'black';
											$bg_color_bln = 'lime';
										} else {
											$color_bln = 'black';
											$bg_color_bln = 'yellow';
										}
									} else {
										if ($val == 0) {
											$value = '';
										} else {
											$value = $val;
										}

										$color_bln = '';
										$bg_color_bln = '';
									}

								?>
									<td style="background-color:<?= $bg_color_bln ?>;color:<?= $color_bln ?>;vertical-align:middle;text-align:right;font-weight:<?= $r['bold'] ?>"><?= $value ?></td>
								<?php } ?>
								<td style="background-color:<?= $bg_color_sdbi ?>;color:<?= $color_sdbi ?>;vertical-align:middle;text-align:right;font-weight:<?= $r['bold'] ?>"><?= $sdbi ?></td>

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
// var_dump($month);
$interval = DateInterval::createFromDateString('1 month'); // Interval 1 bulan
$period = new DatePeriod(new DateTime($tgl_awal), $interval, new DateTime($tgl_ahir));

// Aktual
$ac = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun in ('$thn1','$thn2')  and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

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

	$bgtint = get_sum_bi_est_tid($tbl_budget_bln, $pu, $th1, $bi, 'PRDT');


	if ($key + 1 == $bulan_aktiv) {
		$actint = get_sum_tsdhi($w0, $tbl_aktual_hi, $pu);
	} else {
		$actint = get_sum_bi_est_tid($ac, $pu, $th1, $bi, 'PRDT');
	}

	$actint2 = get_sum_bi_est_tid($ac, $pu, $th2, $bi, 'PRDT');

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

	if ((int)$key < $bulan_aktiv) {
		array_push($internal, array('bln' => $bb, 'bgt' => round($bgtint), 'act' => round($actint), 'act2' => round($actint2)));
	} else {
		array_push($internal, array('bln' => $bb, 'bgt' => round($bgtint), 'act' => null, 'act2' => round($actint2)));
	}
	// array_push($internal, array('bln' => $bb, 'bgt' => round($bgtint), 'act' => round($actint), 'act2' => round($actint2)));
}

// var_dump($internal);
// foreach($internal as $ff => $n){
// 	echo 'bln => '.$n['bln'].' act => '. $n['act'].'<br>';
// }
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
			height: 350,
			type: 'line'
		},
		colors: ['#000', '#F00', '#a3e657'],
		dataLabels: {
			enabled: false
		},

		stroke: {
			curve: 'straight',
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
	var chart = new ApexCharts(document.querySelector("#grafik_tbs_internal3"), options);
	chart.render();
</script>