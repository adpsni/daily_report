<?php
$conn_oss = mysqli_connect('localhost', 'root', '', 'oss');
$pu = $_GET['pu'];
$tgl = date('Y-m-d', strtotime($_GET['pi']));
$bln = (int)date('m', strtotime($_GET['pi']));
$thn = (int)date('Y', strtotime($_GET['pi']));
$awal_tahun = date('Y-m-d', strtotime($thn.'-01-01'));

// if ($bln == 1 || $bln == 2 || $bln == 3) {
//     $bg1 = 1;
//     $bg2 = 2;
//     $bg3 = 3;
//   }else{
//     $bg1 = $bln-2;
//     $bg2 = $bln-1;
//     $bg3 = $bln;
//   }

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

$response = array();
$q2 = mysqli_query($conn_oss, "SELECT * from db_transaksi_perawatan 
where tanggal between '$awal_tahun' and '$tgl' and kode_aktivitas='$_GET[activity]' 
group by id_detail_pekerjaan order by id_detail_pekerjaan ");

// echo
//   '<label class="btn btn-outline-warning border-0 text-start text-left">
//   <input type="checkbox" id="selectAllCheckbox" class="btn-check"> Select All</label>';
// echo
//   "<input type='checkbox' class='btn-check individual-checkbox' name='ket[]' id='ket0' autocomplete='off' value=''>
//   <label class='btn btn-outline-success border-0 text-start' for='ket0'>" . $_GET['activity'] . "</label>";


$no = 0;
while ($r = mysqli_fetch_array($q2)) {
  if($r['id_detail_pekerjaan'] != ''){
    $no++;
    // echo
    // "<input type='checkbox' class='btn-check individual-checkbox' name='ket[]' id='ket" . $no . "' autocomplete='off' value='" . str_replace(' ','_',$r['detail_pekerjaan']) . "'>
    // <label class='btn btn-outline-info border-0 text-start' for='ket" . $no . "'>" . $r['detail_pekerjaan'] . "</label>";

    array_push($response, array('no' => $no, 'id' => $r['id_detail_pekerjaan'] , 'nama' => $r['detail_pekerjaan'] ));
  }
}
echo json_encode($response);
?>