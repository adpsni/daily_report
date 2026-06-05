<?php
include '../../conn.php';
include '../../fungsi.php';
$group = $_GET['group'];

$tahun_sekarang = date('Y');
if ($pu == 'BGA') {
} elseif ($pu == 'KALTENG' or $pu == 'KALBAR'  or $pu == 'RIAU') {
} elseif (substr($pu, 0, 3) == 'REG') {
} elseif (substr($pu, 0, 3) <> 'BGA' or substr($pu, 0, 3) <> 'REG' or substr($pu, 0, 3) <> 'Are' or substr($pu, 0, 3) <> 'KAL' or substr($pu, 0, 3) <> 'RIA') {
}

if ($group == 'BGA') {
  $rg = mysqli_query($conn_master, "SELECT nama_unit as nama_region  FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate'  AND status = 'Y'");
} elseif ($group == 'KALTENG' or $group == 'KALBAR' or $group == 'RIAU') {
  $rg = mysqli_query($conn_master, "SELECT nama_unit as nama_region  FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND nama_provinsi='$group' AND kelompok='Estate'  AND status = 'Y'");
} elseif (substr($group, 0, 3) == 'REG') {
  $rg = mysqli_query($conn_master, "SELECT nama_unit as nama_region  FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND nama_region='$group' AND kelompok='Estate' AND status = 'Y'");
} elseif (substr($group, 0, 3) == 'MDO') {
  $rg = mysqli_query($conn_master, "SELECT nama_unit as nama_region  FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND class='$group' AND kelompok='Estate' AND status = 'Y'");
  // } elseif (substr($group, 0, 4) == 'Area') {
  //   $rg = mysqli_query($conn, "SELECT * FROM db_region where ar='$group' and rank='ESTATE'");
} elseif (substr($group, 0, 3) <> 'BGA' or substr($group, 0, 3) <> 'REG' or substr($group, 0, 3) <> 'Are' or substr($group, 0, 3) <> 'KAL' or substr($group, 0, 3) <> 'RIA') {
  $rg = mysqli_query($conn_master, "SELECT nama_unit as nama_region  FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND LEFT(nama_unit, 4) = '$group' AND kelompok='Estate' AND status = 'Y'");
}


foreach ($rg as $k => $r) {
  if ($k == 0) {
    $f = 'selected';
  } else {
    $f = '';
  }
  echo "<option value=" . $r['nama_region'] . " data-subtext=" . $r['nama_region'] . " $f>" . uk($r['nama_region']) . "</option>";
}
