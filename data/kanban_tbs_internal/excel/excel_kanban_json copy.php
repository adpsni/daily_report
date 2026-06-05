<?php
include '../../conn.php';
include '../../comp_ip.php';
include '../../fungsi_new.php';
$time_sekarang = time();

if (!isset($_GET['pi']) || $_GET['pi'] == '') {
	$pi = date("d-m-Y", strtotime("-1 days", $time_sekarang));
} else {
	$pi = $_GET['pi'];
}
if ($pi == '') {
	$pi = date("d-m-Y", strtotime("-1 days", $time_sekarang));
} else {
	$pi = date("d-m-Y", strtotime($pi));
}


$w0 = substr($pi, 0, 2);
$xb0 = substr($pi, 3, 2);
$thn1 = substr($pi, 6, 4);
if (substr($w0, 0, 1) == 0) {
	$ptg1 = 'tgl' . substr($w0, 1);
} else {
	$ptg1 = 'tgl' . $w0;
}
if (substr($xb0, 0, 1) == 0) {
	$bln1 = substr($xb0, 1);
} else {
	$bln1 = $xb0;
}

// date("Y-m-d h:i:s");


$jam_detail = [];

for ($jam = 0; $jam < 24; $jam++) {
    $jama = $jam;
    $jamb = $jam + 1;

    $jam_detail[] = [
        'jama' => $jama,
        'jamb' => $jamb,
    ];
}


$tahun_sekarang = date('Y');
$rg = mysqli_query($conn_master, "SELECT* FROM master_unit_usaha WHERE tahun ='$tahun_sekarang' AND kelompok='DIVISI' AND status = 'Y'");

$field_btech = "a.nama_provinsi as id_lokasi,a.cluster_region, a.class, a.nama_region as id_region, a.kelompok, a.status as status_region, b.ticket, b.nospb, b.transaksi, b.datein, b.dateout, b.mill, b.traksi, b.estate, b.status, b.kendaraan, b.driver, b.jjg, b.wei1st,b.wei2nd,b.netto,b.int_ext,b.jam,b.status_wb";


$conn_monthly = mysqli_connect('localhost', 'root', '', 'db_monthly_report');

$tgl_awal = date("Y-m-01", strtotime("$thn1-$xb0-01"));
$tgl_akhir = date("Y-m-t", strtotime("$thn1-$xb0-01"));
// $tgl_awal = '2025-10-01';
// $tgl_akhir = '2025-10-02';
// $xb0='10';

$db_produksi_btec = mysqli_query($conn, "SELECT $field_btech 
    FROM master_data.master_unit_usaha a 
    INNER JOIN doc_dashboard.db_produksi_btec b 
        ON b.estate = a.nama_unit 
    WHERE a.kelompok='Divisi' 
        AND a.status='Y' 
        AND a.tahun = '$tahun_sekarang' 
        AND b.transaksi BETWEEN '$tgl_awal' AND '$tgl_akhir'
");
$dataBtech = [];
while ($row = mysqli_fetch_assoc($db_produksi_btec)) {
	$tgl_key = $row['transaksi']; 
	$dataBtech[$tgl_key][] = $row;
}

$data = [];
for ($i = 1; $i <= 31; $i++) {
	$tgl_i = str_pad($i, 2, '0', STR_PAD_LEFT);
	$ril = "$thn1-$xb0-$tgl_i";

	$data[$i] = ['tgl' => $i];
	$rows_tanggal = $dataBtech[$ril] ?? []; 

	foreach ($rg as $key2 => $tp) {
		$region = $tp['nama_unit'];
		$data[$i]['data_unit'][$key2] = [
			'nama_unit' => $region,
			'detail' => [],
		];
		foreach ($jam_detail as $r) {
			$hasil = get_btec_estate_mill_v2_fast($rows_tanggal, $ril, $r['jama'], $r['jamb'], $region);
			$data[$i]['data_unit'][$key2]['detail'][] = $hasil['ton_intn'];
		}
	}
}

echo json_encode($data);
