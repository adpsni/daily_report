<?php
$conn_oss = mysqli_connect('localhost', 'root', '', 'oss');
$pu = $_GET['pu'];
$tgl = date('Y-m-d', strtotime($_GET['pi']));
$bln = (int)date('m', strtotime($_GET['pi']));
$thn = (int)date('Y', strtotime($_GET['pi']));
$awal_tahun = date('Y-m-d', strtotime($thn.'-01-01'));

if ($pu == 'BGA') {
    $whr_oss = " all_lokasi='' ";
  } elseif ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU') {
    $whr_oss = " lokasi='$pu' ";
  } elseif (substr($pu, 0, 3) == 'REG') {
    if($pu == 'REG1'){
      $whr_oss = " region='Mentaya' ";
    }else if($pu == 'REG2'){
      $whr_oss = " region='Pundu' ";
    }else if($pu == 'REG3'){
      $whr_oss = " region='Kotawaringin' ";
    }else if($pu == 'REG4A'){
      $whr_oss = " region='Kendawangan' ";
    }else if($pu == 'REG4B'){
      $whr_oss = " region='Sei Rasau' ";
    }else if($pu == 'REG5'){
      $whr_oss = " region='Nanga Tayap' ";
    }else if($pu == 'REG6'){
      $whr_oss = " region='Rokan Hulu' ";
    }else if($pu == 'REG7'){
      $whr_oss = " region='Sei Melayu' ";
    }
  } elseif (substr($pu, 0, 4) == 'Area') {
    $whr_oss = " area='".str_replace('_',' ',$pu)."' ";
  }else{
    $whr_oss = " estate='$pu' ";
  }

  $q2 = mysqli_query($conn_oss, "SELECT kode_aktivitas, nama_pekerjaan  from db_transaksi_perawatan where tanggal between '$awal_tahun' and '$tgl' and $whr_oss
        and tenaga_kerja >0 
        group by kode_aktivitas, nama_pekerjaan order by kode_aktivitas ");

  echo "<option value='' selected>-Pilih-</option>";
  while ($r = mysqli_fetch_array($q2)) {
    echo "<option value=" . $r['kode_aktivitas'] . " >" . $r['kode_aktivitas'] .' - '. $r['nama_pekerjaan'] . "</option>";
  }
?>