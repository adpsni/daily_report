<?php
header('Content-Type: application/json');
include '../../conn.php';

$time_sekarang = time();
$tahun_sekarang = date('Y');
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


$tgl_awal = date("Y-m-01", strtotime("$thn1-$xb0-01"));
$tgl_akhir = date("Y-m-t", strtotime("$thn1-$xb0-01"));

$query = mysqli_query($conn, "
  SELECT b.transaksi, b.estate, b.netto, b.int_ext, HOUR(b.dateout) AS jam
  FROM master_data.master_unit_usaha a
  INNER JOIN doc_dashboard.db_produksi_btec b ON b.estate = a.nama_unit
  WHERE a.kelompok='Divisi'
    AND a.status='Y'
    AND a.tahun='$tahun_sekarang'
    AND b.transaksi BETWEEN '$tgl_awal' AND '$tgl_akhir'
  ORDER BY a.nama_unit
");



$data = [];
while ($row = mysqli_fetch_assoc($query)) {
	$data[] = $row;
}

echo json_encode(['status' => 'ok', 'data' => $data]);
