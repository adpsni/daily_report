<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['ambil'])) {

  include '../../conn.php';
  require('../../../Excel/spreadsheet-reader-master/php-excel-reader/excel_reader2.php');
  require('../../../Excel/spreadsheet-reader-master/SpreadsheetReader.php');

  $target_dir = "../../../temp/" . basename($_FILES['ambil']['name']);
  move_uploaded_file($_FILES['ambil']['tmp_name'], $target_dir);
  $Reader = new SpreadsheetReader($target_dir);
  $tahun = $_POST['tahun'];
  $nama_unit = $_POST['nama_unit'];
  $total_rows = $_POST['row'];
  // $namaUnitArray = explode(', ', $nama_unit);

  // foreach ($namaUnitArray as $nama_unit) {
  //   mysqli_query($conn_master, "DELETE FROM master_unit_usaha where tahun='$tahun' AND nama_unit='$nama_unit'");
  // }

  $inserted = 0;
  foreach ($Reader as $Key => $r) {
    if ($Key < 2) continue; // skip header

    $tahun             = $r[0];
    $id_provinsi       = $r[1];
    $nama_provinsi     = $r[2];
    $class             = $r[3];
    $id_region         = $r[4];
    $region            = $r[5];
    $cluster_region    = $r[6];
    $nama_unit         = $r[7];
    $kelompok          = $r[8];
    $status            = $r[9];

    // mysqli_query($conn_master, "INSERT INTO master_unit_usaha SET 
    //   tahun='$tahun', id_provinsi='$id_provinsi', nama_provinsi='$nama_provinsi',
    //   class='$class', id_region='$id_region', nama_region='$region', cluster_region='$cluster_region',
    //   nama_unit='$nama_unit', kelompok='$kelompok', status='$status'");
    mysqli_query($conn_master, "INSERT INTO master_unit_usaha SET 
  tahun='$tahun', 
  id_provinsi='$id_provinsi', 
  nama_provinsi='$nama_provinsi',
  class='$class', 
  id_region='$id_region', 
  nama_region='$region', 
  cluster_region='$cluster_region',
  nama_unit='$nama_unit', 
  kelompok='$kelompok', 
  status='$status'
ON DUPLICATE KEY UPDATE 
  id_provinsi=VALUES(id_provinsi), 
  nama_provinsi=VALUES(nama_provinsi),
  class=VALUES(class), 
  id_region=VALUES(id_region), 
  nama_region=VALUES(nama_region), 
  cluster_region=VALUES(cluster_region),
  kelompok=VALUES(kelompok), 
  status=VALUES(status)");


    $inserted++;
  }

  echo json_encode([
    "status" => "success",
    "total" => $total_rows - 1,
    "inserted" => $inserted,
  ]);
}
