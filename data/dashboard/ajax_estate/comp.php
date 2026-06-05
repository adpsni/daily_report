<?php
include '../../conn.php';
include '../../fungsi_new.php';


$time_sekarang = time();
if ($user_name == 'Administrator' or $user_name == 'Admin') {
  $balik = 'BGA';
} elseif (substr($user_name, 0, 3) == 'REG' or substr($user_name, 0, 3) == 'Are' or substr($user_name, 0, 3) == 'KAL' or substr($user_name, 0, 3) == 'RIA') {
  $balik = $user_name;
} else {
  $balik = '';
}
if (!isset($_GET['pu']) || $_GET['pu'] == '') {
  $pu = $balik;
} else {
  $pu = $_GET['pu'];
}
if (isset($_GET['type']) == '') {
  $type = 'hi';
} else {
  $type = $_GET['type'];
}
$pu0 = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE (nama_provinsi='$pu' or class='$pu' or nama_region='$pu' or nama_unit='$pu') AND kelompok='Estate'");
if (mysqli_num_rows($pu0) == 0) {
  $pu = 'BGA';
} else {
  $pu = $pu;
}


if (!isset($_GET['pi']) || $_GET['pi'] == '') {
  $pi = date("d-m-Y", strtotime("-1 days", $time_sekarang));
} else {
  $pi = $_GET['pi'];
}
if (!isset($_GET['pl']) || $_GET['pl'] == '') {
  $pl = date("d-m-Y", strtotime("-2 days", $time_sekarang));
} else {
  $pl = $_GET['pl'];
}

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
$sbl = sdbl($bln1);
$bi = 'b' . $bln1;
if ($bln1 == '1') {
  $bg1 = 'b1';
  $bg2 = 'b2';
  $bg3 = 'b3';
  $bg4 = 'b4';
  $bg5 = 'b5';
} elseif ($bln1 == '2') {
  $bg1 = 'b1';
  $bg2 = 'b2';
  $bg3 = 'b3';
  $bg4 = 'b4';
  $bg5 = 'b5';
} elseif ($bln1 == '3') {
  $bg1 = 'b1';
  $bg2 = 'b2';
  $bg3 = 'b3';
  $bg4 = 'b4';
  $bg5 = 'b5';
} elseif ($bln1 == '4') {
  $bg1 = 'b1';
  $bg2 = 'b2';
  $bg3 = 'b3';
  $bg4 = 'b4';
  $bg5 = 'b5';
} elseif ($bln1 == '5') {
  $bg1 = 'b1';
  $bg2 = 'b2';
  $bg3 = 'b3';
  $bg4 = 'b4';
  $bg5 = 'b5';
} elseif ($bln1 == '6') {
  $bg1 = 'b1';
  $bg2 = 'b2';
  $bg3 = 'b3';
  $bg4 = 'b4';
  $bg5 = 'b5';
} elseif ($bln1 == '7') {
  $bg1 = 'b2';
  $bg2 = 'b3';
  $bg3 = 'b4';
  $bg4 = 'b5';
  $bg5 = 'b6';
} elseif ($bln1 == '8') {
  $bg1 = 'b3';
  $bg2 = 'b4';
  $bg3 = 'b5';
  $bg4 = 'b6';
  $bg5 = 'b7';
} elseif ($bln1 == '9') {
  $bg1 = 'b4';
  $bg2 = 'b5';
  $bg3 = 'b6';
  $bg4 = 'b7';
  $bg5 = 'b8';
} elseif ($bln1 == '10') {
  $bg1 = 'b5';
  $bg2 = 'b6';
  $bg3 = 'b7';
  $bg4 = 'b8';
  $bg5 = 'b9';
} elseif ($bln1 == '11') {
  $bg1 = 'b6';
  $bg2 = 'b7';
  $bg3 = 'b8';
  $bg4 = 'b9';
  $bg5 = 'b10';
} elseif ($bln1 == '12') {
  $bg1 = 'b7';
  $bg2 = 'b8';
  $bg3 = 'b9';
  $bg4 = 'b10';
  $bg5 = 'b11';
}

if ($type == 'sdbi') {
  $cols = '2';
  $cols_head = '3';
} else {
  $cols = '';
  $cols_head = '2';
}

$tgl_hi = date("Y-m-d", strtotime($pi));
?>



<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-body">
        <div class="table-responsive">
          <!--<table id="example" class="table table-hover table-bordered" width="100%"> -->
          <table id="example" class="table-hover table-bordered" width="100%">
            <thead class="bg-primary">
              <?php

              $tahun_sekarang = date('Y');
              $data_reg = get_estate2($pu);
              $rg = $data_reg['data_region'];
              $kelompok_unit = $data_reg['kelompok_unit'];
              $where = $data_reg['where'];
              $count_rows = count($rg);
              $count_rows = count($rg);
              $data = [];
              foreach ($kelompok_unit as $row) {
                $data[] = ['kelompok' => $row['kelompok'], 'nama_region' => $row['nama_region']];
              }

              $hasil = [];

              foreach ($data as $item) {
                if (isset($hasil[$item['kelompok']])) {
                  $hasil[$item['kelompok']]['data_region'][] = $item['nama_region'];
                } else {
                  $hasil[$item['kelompok']] = [
                    'kelompok' => $item['kelompok'],
                    'data_region' => [$item['nama_region']]
                  ];
                }
              }

              $hasil = array_values($hasil);
              foreach ($hasil as $k => $val) {
                if ($pu == 'BGA') {
                  if ($val['kelompok'] == 'BGA') {
                    $kelompok = $val['kelompok'];
                    $id_kelompok = $val['kelompok'];
                    $rowCount = count($val['data_region']) + 1;
                  } elseif (substr($val['kelompok'], 0, 3) == 'MDO') {
                    $kelompok = $val['kelompok'];
                    $id_kelompok = $val['kelompok'];
                    $rowCount = count($val['data_region']) + 1;
                  } else {
                    if ($k == 1) {
                      continue;
                    } else {
                      $kelompok = $val['kelompok'];
                      $id_kelompok = $val['kelompok'];
                      $rowCount = count($val['data_region']) + 1;
                    }
                  }
                } elseif (substr($pu, 0, 3) == 'KAL' || substr($pu, 0, 3) == 'RIA') {
                  if (substr($val['kelompok'], 0, 3) == 'KAL') {
                    $kelompok = strtoupper($pu);
                    $id_kelompok = $pu;
                    $rowCount = count($val['data_region']);
                  } elseif (substr($val['kelompok'], 0, 3) == 'MDO') {
                    continue;
                  } else {
                    $kelompok = strtoupper(uk($val['kelompok']));
                    $id_kelompok = $val['kelompok'];
                    $rowCount = count($val['data_region']) + 1;
                  }
                } elseif (substr($pu, 0, 3) == 'MDO') {
                  if ($val['kelompok'] == 'BGA') {
                    continue;
                  } elseif (substr($val['kelompok'], 0, 3) == 'MDO') {
                    continue;
                  } else {
                    $kelompok = strtoupper(uk($val['kelompok']));
                    $id_kelompok = $val['kelompok'];
                    $rowCount = count($val['data_region']) + 1;
                  }
                } elseif (substr($pu, 0, 3) == 'REG') {
                  if ($val['kelompok'] == 'BGA') {
                    continue;
                  } elseif (substr($val['kelompok'], 0, 3) == 'REG') {
                    continue;
                  } else {
                    $kelompok = strtoupper(uk($val['kelompok']));
                    $id_kelompok = $val['kelompok'];
                    $rowCount = count($val['data_region']) + 1;
                  }
                } elseif (substr($pu, 0, 3) == 'Are') {
                  if (substr($val['kelompok'], 0, 3) == 'REG') {
                    continue;
                  } elseif (substr($val['kelompok'], 0, 3) == 'Are') {
                    continue;
                  } else {
                    $kelompok = strtoupper(uk($val['kelompok']));
                    $id_kelompok = $val['kelompok'];
                    $rowCount = count($val['data_region']) + 1;
                  }
                } elseif (substr($pu, 3, 1) == 'E') {
                  if (substr($val['kelompok'], 0, 3) == 'Are') {
                    continue;
                  } else {
                    $kelompok = strtoupper(uk($val['kelompok']));
                    $id_kelompok = $val['kelompok'];
                    $rowCount = count($val['data_region']) + 1;
                  }
                }

              ?>

                <input id="<?= $id_kelompok ?>" value="<?= $rowCount ?>" type="hidden">
              <?php }
              ?>
              <tr class="text-white bg-primary" style="border: 1px solid black">
                <th class="text-white bg-primary subject" rowspan="2" colspan="<?= $cols_head ?>" nowrap>SUBJECT</th>
                <th class="text-white bg-primary sat" rowspan="2">SAT</th>
                <th style="vertical-align:middle;text-align:center" colspan="<?= $count_rows ?>">KINERJA ESTATE</th>

              <tr class="text-white" style="border: 1px solid black">
                <?php
                foreach ($rg as $key => $row) {

                  if (substr($pu, 0, 3) == 'BGA' && (substr($row['nama_region'], 0, 3) == 'BGA' || substr($row['nama_region'], 0, 3) == 'MDO')) {
                    $bgColor = '#FFC';
                    $textColor = 'black';
                    $nama_region = strtoupper(uk($row['nama_region']));
                    $parents = $row['nama_region'];
                    $child = $row['nama_region'];
                    $pointer = 'pointer';
                  } elseif (substr($pu, 0, 3) == 'KAL' && (substr($row['nama_region'], 0, 3) == 'KAL' || substr($row['nama_region'], 0, 3) == 'REG')) {
                    $bgColor = '#FFC';
                    $textColor = 'black';
                    $nama_region = strtoupper(uk($row['nama_region']));
                    $parents = $row['nama_region'];
                    $child = $row['nama_region'];
                    $pointer = 'pointer';
                  } elseif (substr($pu, 0, 3) == 'RIA' && (substr($row['nama_region'], 0, 3) == 'RIA' || substr($row['nama_region'], 0, 3) == 'REG')) {
                    $bgColor = '#FFC';
                    $textColor = 'black';
                    $nama_region = strtoupper(uk($row['nama_region']));
                    $parents = $row['nama_region'];
                    $child = $row['nama_region'];
                    $pointer = 'pointer';
                  } elseif (substr($pu, 0, 3) == 'MDO' && substr($row['nama_region'], 0, 3) == 'MDO') {
                    $bgColor = '#CFF';
                    $textColor = '#000';
                    $nama_region = strtoupper(uk($row['nama_region']));
                    $parents = $row['nama_region'];
                    $child = $row['nama_region'];
                    $pointer = '';
                  } elseif (substr($pu, 0, 3) == 'MDO' && (substr($row['nama_region'], 0, 3) == 'MDO' || substr($row['nama_region'], 0, 3) == 'REG')) {
                    $bgColor = '#FFC';
                    $textColor = 'black';
                    $nama_region = strtoupper(uk($row['nama_region']));
                    $parents = $row['nama_region'];
                    $child = $row['nama_region'];
                    $pointer = 'pointer';
                  } elseif (substr($pu, 0, 3) == 'REG' && substr($row['nama_region'], 0, 3) == 'REG') {
                    $bgColor = '#CFF';
                    $textColor = '#000';
                    $nama_region = strtoupper(uk($row['nama_region']));
                    $parents = $row['nama_region'];
                    $child = $row['nama_region'];
                    $pointer = '';
                  } elseif (substr($pu, 0, 3) == 'REG' && strlen($row['nama_region']) == '4') {
                    $bgColor = '#FFC';
                    $textColor = 'black';
                    $nama_region = strtoupper(uk($row['nama_region']));
                    $parents = $row['nama_region'];
                    $child = $row['nama_region'];
                    $pointer = 'pointer';
                    // } elseif (substr($pu, 0, 3) == 'Are'  && substr($row['nama_region'], 0, 3) == 'Are') {
                    //   $bgColor = '#CFF';
                    //   $textColor = '#000';
                    //   $nama_region = strtoupper(uk($row['nama_region']));
                    //   $parents = $row['nama_region'];
                    //   $child = $row['nama_region'];
                    //   $pointer = '';
                    // } elseif (substr($pu, 0, 3) == 'Are' && ((strlen($row['nama_region']) == '4'))) {
                    //   $bgColor = '#FFC';
                    //   $textColor = 'black';
                    //   $nama_region = strtoupper(uk($row['nama_region']));
                    //   $parents = $row['nama_region'];
                    //   $child = $row['nama_region'];
                    //   $pointer = 'pointer';
                  } elseif (substr($pu, 3, 1) == 'E' && (strlen($row['nama_region']) == '4')) {
                    $bgColor = '#FFC';
                    $textColor = 'black';
                    $nama_region = strtoupper(uk($row['nama_region']));
                    $parents = $row['nama_region'];
                    $child = $row['nama_region'];
                    $pointer = 'pointer';
                  } else {
                    $bgColor = '#0d6efd';
                    $textColor = 'white';
                    $nama_region = strtoupper(uk($row['nama_region']));
                    $parents = '';
                    $pointer = '';
                  }


                ?>
                  <th onclick="group('<?= $parents ?>')" class="fw-bold <?= $parents ? '' : $child ?>" style="vertical-align:middle;text-align:center; white-space: nowrap;background-color:<?= $bgColor ?>;color:<?= $textColor ?>;cursor:<?= $pointer ?>"><?= $nama_region ?></th>
                <?php
                }
                ?>

              </tr>

            </thead>
            <tbody>

              <?php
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

              if ($bln1 == 1 or $bln1 == 2 or $bln1 == 3 or $bln1 == 4) {
                $sbbc = 'BBC1';
                $tb1 = 'JAN';
                $tb2 = 'FEB';
                $tb3 = 'MAR';
                $tb4 = 'APR';
                $tbbc = 'b1+b2+b3+b4';
                $cw1 = 1;
                $cw2 = 2;
                $cw3 = 3;
                $cw4 = 4;
              }
              if ($bln1 == 5 or $bln1 == 6 or $bln1 == 7 or $bln1 == 8) {
                $sbbc = 'BBC2';
                $tb1 = 'MEI';
                $tb2 = 'JUN';
                $tb3 = 'JUL';
                $tb4 = 'AGT';
                $tbbc = 'b5+b6+b7+b8';
                $cw1 = 5;
                $cw2 = 6;
                $cw3 = 7;
                $cw4 = 8;
              }
              if ($bln1 == 9 or $bln1 == 10 or $bln1 == 11 or $bln1 == 12) {
                $sbbc = 'BBC3';
                $tb1 = 'SEP';
                $tb2 = 'OKT';
                $tb3 = 'NOV';
                $tb4 = 'DES';
                $tbbc = 'b9+b10+b11+b12';
                $cw1 = 9;
                $cw2 = 10;
                $cw3 = 11;
                $cw4 = 12;
              }
              $url_produksi = 'produksi_tbs_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
              $subject1 = [
                ['type' => '1', 'url' => $url_produksi . 'tbl_prod_vs_sensus', 'subject' => 'Luas TSM', 'sat' => 'Ha', 'keterangan' => []],
                ['type' => '2', 'url' => $url_produksi . 'tbl_prod_vs_sensus', 'subject' => 'RUT', 'sat' => 'Thn', 'keterangan' => []],
                ['type' => '3', 'url' => $url_produksi . 'tbl_prod_int', 'subject' => 'Aktual Produksi ' . $thn2, 'keterangan' => [['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => 'Ton'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => 'Ton']]],
                ['type' => '4', 'url' => $url_produksi . 'tbl_prod_int', 'subject' => 'Aktual Produksi ' . $thn1, 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => 'Ton'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => 'Ton'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => 'Ton']]],
                ['type' => '5', 'url' => $url_produksi . 'tbl_prod_vs_sensus', 'subject' => 'Target Sensus ' . $thn1, 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => 'Ton'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => 'Ton'], ['type' => 'sdbi', 'ket' => str_replace('C', 'C ', $sbbc), 'sat' => 'Ton']]],
                ['type' => '6', 'url' => $url_produksi . 'tbl_prod_int', 'subject' => 'Budget Produksi ' . $thn1, 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => 'Ton'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => 'Ton'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => 'Ton']]],
                ['type' => '7', 'subject' => 'Pencapaian Sensus', 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => '%'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => '%'], ['type' => 'sdbi', 'ket' => str_replace('C', 'C ', $sbbc), 'sat' => '%']]],
                ['type' => '8', 'subject' => 'Pencapaian Budget', 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => '%'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => '%'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => '%']]],
                ['type' => '9', 'subject' => 'Growth Produksi', 'keterangan' => [['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => '%'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => '%']]],
                ['type' => '10', 'subject' => 'Yield sdBi', 'sat' => 'Ha', 'keterangan' => [['type' => 'sdbi', 'ket' => $thn2, 'sat' => 'Ton/Ha'], ['type' => 'sdbi2', 'ket' => $thn1, 'sat' => 'Ton/Ha'], ['type' => 'sdbi3', 'ket' => 'Growth', 'sat' => '%']]],

              ];

              $tahun_sekarang = date('Y');
              $where =  get_where($pu);

              $field = field('Estate');
              $field_harian = $field['hari'];
              $field_bulanan = $field['bulan'];

              $tbl_produksi_harian_thi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

              $tbl_produksi_harian_thl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

              $tbl_aktual_bln_thi = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

              $tbl_aktual_bln_thl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

              $tbl_budget_harian = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_budget_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Budget' and b.id_detail='PRDT' AND $where");

              $tbl_budget_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_budget_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' and b.id_detail='PRDT' AND $where");

              $sensus_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_budget_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Sensus' and b.id_detail='PRST' AND $where");

              $tbl_rut = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='RUTT' AND $where");

              $tbl_ltsm = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='LSTM' AND $where");

              $sebulan = $ml = 0;
              for ($pb = $cw1; $pb <= $cw4; $pb++) {
                $sbln = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$pb' ");
                $hml = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$pb' and (ket='M' or ket='L') ");
                while ($ttl = mysqli_fetch_array($sbln)) {
                  $sebulan += $ttl['tgl'];
                }
                while ($ttl = mysqli_fetch_array($hml)) {
                  $ml += $ttl['tgl'];
                }
              }

              $hke = $sebulan - $ml;
              $data_production = [];
              foreach ($subject1 as $key => $val) {
                $data_production[$key] = ['type' => $val['type'], 'url' => $val['url'], 'subject' => $val['subject'], 'satuan' => $val['sat']];

                $count = count($val['keterangan']);
                if ($count == 0) {
                  foreach ($rg as $row) {
                    $region = $row['nama_region'];
                    if ($val['type'] == '1') {
                      $hi = get_sum_bl($bi, $tbl_ltsm, $region);
                      $data_production[$key]['data_hi'][] = ['nama_region' => $region, 'hi' => number_format($hi, 0, ',', '.')];
                    } elseif ($val['type'] == '2') {
                      $hi = get_sum_bi_avarage('b1', $tbl_rut, $region);
                      $data_production[$key]['data_hi'][] = ['nama_region' => $region, 'hi' => number_format($hi, 2, ',', '.')];
                    }
                  }
                } else {
                  foreach ($val['keterangan'] as $k => $val2) {
                    if ($type == 'all') {
                      $data_production[$key]['keterangan'][$k] = ['type' => $val2['type'], 'ket' => $val2['ket'], 'satuan' => $val2['sat']];
                    } elseif (substr($val2['type'], 0, 4) == $type) {
                      $data_production[$key]['keterangan'][$k] = ['type' => $val2['type'], 'ket' => $val2['ket'], 'satuan' => $val2['sat']];
                    } else {
                      $data_production[$key]['keterangan'][$k] = [];
                    }

                    $hi - 0;
                    $sdhi = 0;
                    $sdbi = 0;
                    foreach ($rg as $row) {
                      $region = $row['nama_region'];
                      if ($val['type'] == '3') {
                        $sdhi = get_sum_tsdhi($w0, $tbl_produksi_harian_thl, $region);
                        $sbi = get_sum_sbi($bln1, $tbl_aktual_bln_thl, $region);
                        $sdbi = $sbi + $sdhi;


                        if ($type == 'sdhi') {
                          $data_production[$key]['keterangan'][$k]['data_sdhi'][] = ['nama_region' => $region, 'sdhi' => number_format($sdhi, 0, ',', '.')];
                        } elseif ($type == 'sdbi') {
                          $data_production[$key]['keterangan'][$k]['data_sdbi'][] = ['nama_region' => $region, 'sdbi' => number_format($sdbi, 0, ',', '.')];
                        } else {
                          $data_production[$key]['keterangan'] = [];
                        }
                      } elseif ($val['type'] == '4') {
                        $hi = get_sum_hi($ptg1, $tbl_produksi_harian_thi, $region);
                        $sdhi = get_sum_tsdhi($w0, $tbl_produksi_harian_thi, $region);
                        $sbi = get_sum_sbi($bln1, $tbl_aktual_bln_thi, $region);
                        $sdbi = $sbi + $sdhi;

                        if ($type == 'hi') {
                          $data_production[$key]['keterangan'][$k]['data_hi'][] = ['nama_region' => $region, 'hi' => number_format($hi, 0, ',', '.')];
                        } elseif ($type == 'sdhi') {
                          $data_production[$key]['keterangan'][$k]['data_sdhi'][] = ['nama_region' => $region, 'sdhi' => number_format($sdhi, 0, ',', '.')];
                        } elseif ($type == 'sdbi') {
                          $data_production[$key]['keterangan'][$k]['data_sdbi'][] = ['nama_region' => $region, 'sdbi' => number_format($sdbi, 0, ',', '.')];
                        } else {
                          $data_production[$key]['keterangan'] = [];
                        }
                      } elseif ($val['type'] == '5') {
                        $tg_sensus = bbc($bln1, $sensus_bln, $region);
                        if ($tg_sensus == 0 || $hke == 0) {
                          $hi = 0;
                        } else {
                          $hi = $tg_sensus / $hke;
                        }
                        if ($hi == 0) {
                          $sdhi = 0;
                        } else {
                          $sdhi = $hi * $w0;
                        }
                        if ($tg_sensus == 0) {
                          $sdbi = 0;
                        } else {
                          $sdbi = $tg_sensus;
                        }


                        if ($type == 'hi') {
                          $data_production[$key]['keterangan'][$k]['data_hi'][] = ['nama_region' => $region, 'hi' => number_format($hi, 0, ',', '.')];
                        } elseif ($type == 'sdhi') {
                          $data_production[$key]['keterangan'][$k]['data_sdhi'][] = ['nama_region' => $region, 'sdhi' => number_format($sdhi, 0, ',', '.')];
                        } elseif ($type == 'sdbi') {
                          $data_production[$key]['keterangan'][$k]['data_sdbi'][] = ['nama_region' => $region, 'sdbi' => number_format($sdbi, 0, ',', '.')];
                        } else {
                          $data_production[$key]['keterangan'] = [];
                        }
                      } elseif ($val['type'] == '6') {
                        $hi = get_sum_hi($ptg1, $tbl_budget_harian, $region);
                        $sdhi = get_sum_tsdhi($w0, $tbl_budget_harian, $region);
                        $bulan_ini = get_sum_sbi($bln1, $tbl_budget_bln, $region);
                        $sdbi = $bulan_ini + $sdhi;
                        if ($type == 'hi') {
                          $data_production[$key]['keterangan'][$k]['data_hi'][] = ['nama_region' => $region, 'hi' => number_format($hi, 0, ',', '.')];
                        } elseif ($type == 'sdhi') {
                          $data_production[$key]['keterangan'][$k]['data_sdhi'][] = ['nama_region' => $region, 'sdhi' => number_format($sdhi, 0, ',', '.')];
                        } elseif ($type == 'sdbi') {
                          $data_production[$key]['keterangan'][$k]['data_sdbi'][] = ['nama_region' => $region, 'sdbi' => number_format($sdbi, 0, ',', '.')];
                        } else {
                          $data_production[$key]['keterangan'] = [];
                        }
                      } elseif ($val['type'] == '7') {
                        $tg_sensus = bbc($bln1, $sensus_bln, $region);

                        if ($tg_sensus == 0 || $hke == 0) {
                          $sensus_hi = '';
                        } else {
                          $sensus_hi = $tg_sensus / $hke;
                        }
                        $actual = get_sum_hi($ptg1, $tbl_produksi_harian_thi, $region);
                        if ($actual == 0 || $sensus_hi == 0) {
                          $hi = 0;
                        } else {
                          $hi = ($actual / $sensus_hi) * 100;
                        }

                        $actual_sdhi = get_sum_tsdhi($w0, $tbl_produksi_harian_thi, $region);
                        $bulan_ini = bbc2($bln1, $tbl_aktual_bln_thi, $region);
                        $sensus_bulan = bbc($bln1, $sensus_bln, $region);
                        if ($sensus_bulan == 0 || $hke == 0) {
                          $sensus_hi = '';
                        } else {
                          $sensus_hi = $sensus_bulan / $hke;
                        }
                        if ($sensus_hi == 0) {
                          $sensus_sdhi = '';
                        } else {
                          $sensus_sdhi = $sensus_hi * $w0;
                        }
                        if ($actual_sdhi == 0 || $sensus_sdhi == 0) {
                          $sdhi = 0;
                        } else {
                          $sdhi = ($actual_sdhi / $sensus_sdhi) * 100;
                        }

                        $actual_sdbi = $bulan_ini + $actual_sdhi;
                        if ($actual_sdbi == 0 || $tg_sensus == 0) {
                          $sdbi = 0;
                        } else {
                          $sdbi =  ($actual_sdbi / $tg_sensus) * 100;
                        }

                        if ($type == 'hi') {
                          $data_production[$key]['keterangan'][$k]['data_hi'][] = ['nama_region' => $region, 'hi' => number_format($hi, 2, ',', '.')];
                        } elseif ($type == 'sdhi') {
                          $data_production[$key]['keterangan'][$k]['data_sdhi'][] = ['nama_region' => $region, 'sdhi' => number_format($sdhi, 2, ',', '.')];
                        } elseif ($type == 'sdbi') {
                          $data_production[$key]['keterangan'][$k]['data_sdbi'][] = ['nama_region' => $region, 'sdbi' => number_format($sdbi, 2, ',', '.')];
                        } else {
                          $data_production[$key]['keterangan'] = [];
                        }
                      } elseif ($val['type'] == '8') {
                        $actual = get_sum_hi($ptg1, $tbl_produksi_harian_thi, $region);
                        $budget = get_sum_hi($ptg1, $tbl_budget_harian, $region);

                        if ($actual == 0 || $budget == 0) {
                          $hi = 0;
                        } else {
                          $hi = ($actual / $budget) * 100;
                        }

                        $actual_sdhi = get_sum_tsdhi($w0, $tbl_produksi_harian_thi, $region);
                        $actual_bulan = get_sum_sbi($bln1, $tbl_aktual_bln_thi, $region);
                        $budget_sdhi = get_sum_tsdhi($w0, $tbl_budget_harian, $region);
                        $budget_bulan = get_sum_sbi($bln1, $tbl_budget_bln, $region);

                        if ($actual_sdhi == 0 || $budget_sdhi == 0) {
                          $sdhi = 0;
                        } else {
                          $sdhi = ($actual_sdhi / $budget_sdhi) * 100;
                        }

                        $actual_sdbi =  $actual_bulan + $actual_sdhi;
                        $budget_sdbi =  $budget_bulan + $budget_sdhi;

                        if ($actual_sdbi == 0 || $budget_sdbi == 0) {
                          $sdbi = 0;
                        } else {
                          $sdbi = ($actual_sdbi / $budget_sdbi) * 100;
                        }
                        if ($type == 'hi') {
                          $data_production[$key]['keterangan'][$k]['data_hi'][] = ['nama_region' => $region, 'hi' => number_format($hi, 2, ',', '.')];
                        } elseif ($type == 'sdhi') {
                          $data_production[$key]['keterangan'][$k]['data_sdhi'][] = ['nama_region' => $region, 'sdhi' => number_format($sdhi, 2, ',', '.')];
                        } elseif ($type == 'sdbi') {
                          $data_production[$key]['keterangan'][$k]['data_sdbi'][] = ['nama_region' => $region, 'sdbi' => number_format($sdbi, 2, ',', '.')];
                        } else {
                          $data_production[$key]['keterangan'] = [];
                        }
                      } elseif ($val['type'] == '9') {
                        $actual_sdhi2023 = get_sum_tsdhi($w0, $tbl_produksi_harian_thi, $region);
                        $actual_bulan_ini2023 = get_sum_sbi($bln1, $tbl_aktual_bln_thi, $region);
                        $actual_sdhi2022 = get_sum_tsdhi($w0, $tbl_produksi_harian_thl, $region);
                        $actual_bulan_ini2022 = get_sum_sbi($bln1, $tbl_aktual_bln_thl, $region);
                        $actual_sdbi2023 =  $actual_bulan_ini2023 + $actual_sdhi2023;
                        $actual_sdbi2022 =  $actual_bulan_ini2022 + $actual_sdhi2022;

                        $sdhi = (($actual_sdhi2023 -  $actual_sdhi2022) / $actual_sdhi2022) * 100;
                        $sdbi = (($actual_sdbi2023 -  $actual_sdbi2022) / $actual_sdbi2022) * 100;

                        if ($type == 'sdhi') {
                          $data_production[$key]['keterangan'][$k]['data_sdhi'][] = ['nama_region' => $region, 'sdhi' => number_format($sdhi, 2, ',', '.')];
                        } elseif ($type == 'sdbi') {
                          $data_production[$key]['keterangan'][$k]['data_sdbi'][] = ['nama_region' => $region, 'sdbi' => number_format($sdbi, 2, ',', '.')];
                        } else {
                          $data_production[$key]['keterangan'] = [];
                        }
                      } elseif ($val['type'] == '10') {
                        $luas_tm = get_sum_bl('b1', $tbl_ltsm, $region);

                        $sdhix = get_sum_tsdhi($w0, $tbl_produksi_harian_thl, $region);
                        $sbix = get_sum_sbi($bln1, $tbl_aktual_bln_thl, $region);
                        $sdbix = $sbix + $sdhix;

                        $sdhiy = get_sum_tsdhi($w0, $tbl_produksi_harian_thi, $region);
                        $sbiy = get_sum_sbi($bln1, $tbl_aktual_bln_thi, $region);
                        $sdbiy = $sbiy + $sdhiy;
                        if ($sdbix == 0 || $luas_tm == 0) {
                          $thnx = '';
                        } else {
                          $thnx = $sdbix / $luas_tm;
                        }
                        if ($sdbiy == 0 || $luas_tm == 0) {
                          $thny = '';
                        } else {
                          $thny = $sdbiy / $luas_tm;
                        }
                        if ($thny == 0 || $thnx == 0) {
                          $growth = '';
                        } else {
                          $growth = (($thny -  $thnx) / $thnx) * 100;
                        }
                        if ($type == 'sdbi') {
                          $data_production[$key]['keterangan'][$k]['data_sdbi'][] = ['nama_region' => $region, 'sdbi' => number_format($thnx, 2, ',', '.')];
                          $data_production[$key]['keterangan'][$k]['data_sdbi2'][] = ['nama_region' => $region, 'sdbi2' => number_format($thny, 2, ',', '.')];
                          $data_production[$key]['keterangan'][$k]['data_sdbi3'][] = ['nama_region' => $region, 'sdbi3' => number_format($growth, 2, ',', '.')];
                        } else {
                          $data_production[$key]['keterangan'] = [];
                        }
                      }
                    }
                  }
                }
              }
              $url_harvesting = 'harvesting_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
              $url_produksi_tbs = 'produksi_tbs_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
              $subject2 = [
                ['type' => '1', 'url' => $url_harvesting . 'harvesting1', 'subject' => 'Target Panen Normal', 'sat' => 'Ha', 'keterangan' => []],
                ['type' => '2', 'url' => $url_harvesting . 'tbl_pn_luaspanen', 'subject' => 'Luas Panen Aktual',  'sat' => 'Ha', 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => 'Ha'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => 'Ha'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => 'Ha']]],
                ['type' => '3', 'url' => $url_harvesting . 'tbl_pn_hancak', 'subject' => 'Hancak Tdk Tuntas',  'sat' => 'Ha', 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => 'Ha'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => 'Ha'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => 'Ha']]],
                ['type' => '4', 'url' => $url_harvesting . 'tbl_pn_pus', 'subject' => 'Pusingan >9 Hari',  'sat' => 'Ha', 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => 'Ha'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => 'Ha'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => 'Ha']]],
                ['type' => '5', 'subject' => '% Pus. Panen > 9 Hari', 'sat' => '%', 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => '%'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => '%'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => '%']]],
                ['type' => '6', 'url' => $url_harvesting . 'tbl_pn_tkpanen', 'subject' => 'Jumlah Ancak Panen',  'sat' => 'Org', 'keterangan' => []],
                ['type' => '7', 'url' => $url_harvesting . 'tbl_pn_tkpanen', 'subject' => 'TK Panen Inti',  'sat' => 'Org', 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => 'Org'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => 'Org'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => 'Org']]],
                ['type' => '8', 'url' => $url_harvesting . 'tbl_pn_tkpanen', 'subject' => 'Varian Tanaga Kerja',  'sat' => 'Org', 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => 'Org'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => 'Org'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => 'Org']]],
                ['type' => '9', 'url' => $url_harvesting . 'tbl_pn_hkepanen', 'subject' => 'HKE', 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => '%'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => '%'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => '%']]],
                ['type' => '10', 'subject' => 'Janjang Panen', 'sat' => 'Jjg', 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => 'Jjg'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => 'Jjg'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => 'Jjg']]],
                ['type' => '11', 'subject' => 'Janjang Kirim', 'sat' => 'Jjg', 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => 'Jjg'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => 'Jjg'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => 'Jjg']]],
                ['type' => '12', 'url' => $url_produksi_tbs . 'tbl_restan', 'subject' => 'Restan', 'sat' => 'Ton', 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => 'Ton'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => 'Ton'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => 'Ton']]],
                // ['type' => '13', 'subject' => 'MRS',  'sat' => 'Btr', 'keterangan' => []],
                ['type' => '13', 'subject' => 'AKP',  'sat' => '%', 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => '%'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => '%'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => '%']]],
                ['type' => '14', 'subject' => 'BJR', 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => 'Kg/Jjg'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => 'Kg/Jjg'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => 'Kg/Jjg']]],
                ['type' => '15', 'url' => $url_harvesting . 'tbl_pn_putpanen', 'subject' => 'Output Panen', 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => 'Kg/Hk'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => 'Kg/Hk'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => 'Kg/Hk']]],

              ];
              $tbl_aktual_janjang_hi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PRDJ' AND $where");

              $tbl_aktual_janjang_bi = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='PRDJ' AND $where");

              $rnpn = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='RNPN' AND $where");

              $lspn = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='LSPN' AND $where");

              $htks = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='HTKS' AND $where");

              $pus9 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PUS9' AND $where");

              $tkpn_harian = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='TKPN' AND $where");

              $jjpn = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='JJPN' AND $where");

              $rstn = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='RSTN' AND $where");

              $tbl_hke1 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='TKPN' AND $where");

              $tbl_hke2 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='TKPS' AND $where");

              $lspn_total = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='LSPN' AND $where");

              $tbl_ltsm = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='LSTM' AND $where");

              $htks_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='HTKS' AND $where");

              $rnpn_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='RNPN' AND $where");

              $lspn_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='LSPN' AND $where");

              $pus9_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='PUS9' AND $where");

              $tkpn_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='TKPN' AND $where");

              $jjpn_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='JJPN' AND $where");

              $rstn_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='RSTN' AND $where");

              $tbl_hke_akbk = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='AKBK' AND $where");

              $tbl_hke_abdb = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='ABDB' AND $where");

              $tbl_hke_abtd = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='ABTD' AND $where");

              $tbl_ancak_panen = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='MHCK' AND $where");

              $tbl_tgpn = mysqli_query($conn, "SELECT b.tanggal_transaksi, a.nama_provinsi as id_lokasi,a.cluster_region,a.class,a.nama_region as id_region,a.kelompok,a.status as status_region, b.estate, b.divisi, b.luas_panen_normal  FROM master_data.master_unit_usaha a INNER JOIN oss.db_taksasi_panen b ON b.divisi = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND MONTH(b.tanggal_transaksi) = '$bln1' AND YEAR(b.tanggal_transaksi) = '$thn1' AND $where");

              $tbl_lstm = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='LSTM' AND $where");

              $tabel_pkkt = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='PKKT' AND $where");

              $sphti = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='SPHT' AND $where");

              $tbl_hkpn = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='HKPN' AND $where");

              $data_harvesting = [];
              foreach ($subject2 as $key => $val) {
                $data_harvesting[$key] = ['type' => $val['type'], 'url' => $val['url'], 'subject' => $val['subject'], 'satuan' => $val['sat']];
                $count = count($val['keterangan']);
                if ($count == 0) {
                  foreach ($rg as $row) {
                    $region = $row['nama_region'];
                    if ($val['type'] == '1') {
                      $hi = get_tgpn_oss2($tbl_tgpn, $tgl_hi, $region, 'luas_panen_normal');
                      $data_harvesting[$key]['data_hi'][] = ['nama_region' => $region, 'hi' => number_format($hi, 0, ',', '.')];
                    } elseif ($val['type'] == '6') {
                      $bi = 'b' . $bln1;
                      $hi = get_sum_bi_ancak($bi, $tbl_ancak_panen, $region);
                      $data_harvesting[$key]['data_hi'][] = ['nama_region' => $region, 'hi' => number_format($hi, 0, ',', '.')];
                    }
                  }
                } else {
                  foreach ($val['keterangan'] as $k => $val2) {
                    if ($type == 'all') {
                      $data_harvesting[$key]['keterangan'][$k] = ['type' => $val2['type'], 'ket' => $val2['ket'], 'satuan' => $val2['sat']];
                    } elseif ($val2['type'] == $type) {
                      $data_harvesting[$key]['keterangan'][$k] = ['type' => $val2['type'], 'ket' => $val2['ket'], 'satuan' => $val2['sat']];
                    } else {
                      $data_harvesting[$key]['keterangan'][$k] = [];
                    }
                    $hi - 0;
                    $sdhi = 0;
                    $sdbi = 0;
                    foreach ($rg as $row) {
                      $region = $row['nama_region'];
                      if ($val['type'] == '2') {
                        $hi = get_sum_hi($ptg1, $lspn, $region);
                        $nshi = get_sum_tsdhi($w0, $lspn, $region);
                        $jshi = get_sdhi($w0, $lspn, $region);

                        $sdhi = pembagian($nshi, $jshi);
                        $sbln = get_sum_sbi($bln1, $lspn_bln, $region);


                        if ($sbln == 0) {
                          $sdbi = 0;
                        } else {
                          $sdbi = ($sbln + $sdhi) / $bln1;
                        }
                        if ($bln1 == 1) {
                          $sdbi = $sdhi;
                        } else {
                          $sdbi = $sdbi;
                        }

                        if ($type == 'hi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_hi'][] = ['nama_region' => $region, 'hi' => number_format($hi, 0, ',', '.')];
                        } elseif ($type == 'sdhi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_sdhi'][] = ['nama_region' => $region, 'sdhi' => number_format($sdhi, 0, ',', '.')];
                        } elseif ($type == 'sdbi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_sdbi'][] = ['nama_region' => $region, 'sdbi' => number_format($sdbi, 0, ',', '.')];
                        }
                      } elseif ($val['type'] == '3') {
                        $hi = get_sum_hi($ptg1, $htks, $region);
                        $nshi = get_sum_tsdhi($w0, $htks, $region);
                        $jshi = get_sdhi($w0, $htks, $region);

                        $sdhi = pembagian($nshi, $jshi);
                        $sbln = get_sum_sbi($bln1, $htks_bln, $region);

                        if ($sbln == 0) {
                          $sdbi = 0;
                        } else {
                          $sdbi = ($sbln + $sdhi) / $bln1;
                        }
                        if ($bln1 == 1) {
                          $sdbi = $sdhi;
                        } else {
                          $sdbi = $sdbi;
                        }
                        if ($type == 'hi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_hi'][] = ['nama_region' => $region, 'hi' => number_format($hi, 0, ',', '.')];
                        } elseif ($type == 'sdhi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_sdhi'][] = ['nama_region' => $region, 'sdhi' => number_format($sdhi, 0, ',', '.')];
                        } elseif ($type == 'sdbi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_sdbi'][] = ['nama_region' => $region, 'sdbi' => number_format($sdbi, 0, ',', '.')];
                        }
                      } elseif ($val['type'] == '4') {
                        $hi = get_sum_hi($ptg1, $pus9, $region);
                        $nshi = get_sum_tsdhi($w0, $pus9, $region);
                        $jshi = get_sdhi($w0, $pus9, $region);

                        $sdhi = pembagian($nshi, $jshi);
                        $sbln = get_sum_sbi($bln1, $pus9_bln, $region);

                        if ($sbln == 0) {
                          $sdbi = 0;
                        } else {
                          $sdbi = ($sbln + $sdhi) / $bln1;
                        }
                        if ($bln1 == 1) {
                          $sdbi = $sdhi;
                        } else {
                          $sdbi = $sdbi;
                        }
                        if ($type == 'hi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_hi'][] = ['nama_region' => $region, 'hi' => number_format($hi, 0, ',', '.')];
                        } elseif ($type == 'sdhi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_sdhi'][] = ['nama_region' => $region, 'sdhi' => number_format($sdhi, 0, ',', '.')];
                        } elseif ($type == 'sdbi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_sdbi'][] = ['nama_region' => $region, 'sdbi' => number_format($sdbi, 0, ',', '.')];
                        }
                      } elseif ($val['type'] == '5') {
                        $pusingan = get_sum_hi($ptg1, $pus9, $region);
                        $lstm = get_sum_bl($bi, $tbl_ltsm, $region);

                        $hi = bagi_kali_2v_100($pusingan, $lstm);

                        $nshi = get_sum_tsdhi($w0, $pus9, $region);
                        $jshi = get_sdhi($w0, $pus9, $region);

                        $sdhi = pembagian($nshi, $jshi);

                        $sbln = get_sum_sbi($bln1, $pus9_bln, $region);


                        if ($sbln == 0) {
                          $sdbi = 0;
                        } else {
                          $sdbi = ($sbln + $sdhi) / $bln1;
                        }
                        if ($bln1 == 1) {
                          $sdbi = $sdhi;
                        } else {
                          $sdbi = $sdbi;
                        }
                        $sdhi = bagi_kali_2v_100($sdhi, $lstm);
                        $sdbi = bagi_kali_2v_100($sdbi, $lstm);
                        if ($type == 'hi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_hi'][] = ['nama_region' => $region, 'hi' => number_format($hi, 2, ',', '.')];
                        } elseif ($type == 'sdhi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_sdhi'][] = ['nama_region' => $region, 'sdhi' => number_format($sdhi, 2, ',', '.')];
                        } elseif ($type == 'sdbi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_sdbi'][] = ['nama_region' => $region, 'sdbi' => number_format($sdbi, 2, ',', '.')];
                        }
                      } elseif ($val['type'] == '7') {
                        $hi = get_sum_hi($ptg1, $tkpn_harian, $region);
                        $nshi = get_sum_tsdhi($w0, $tkpn_harian, $region);
                        $jshi = get_sdhi($w0, $tkpn_harian, $region);

                        $sdhi = pembagian($nshi, $jshi);
                        $sbln = get_sum_sbi($bln1, $tkpn_bln, $region);

                        if ($sbln == 0) {
                          $sdbi = 0;
                        } else {
                          $sdbi = ($sbln + $sdhi) / $bln1;
                        }
                        if ($bln1 == 1) {
                          $sdbi = $sdhi;
                        } else {
                          $sdbi = $sdbi;
                        }

                        if ($type == 'hi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_hi'][] = ['nama_region' => $region, 'hi' => number_format($hi, 0, ',', '.')];
                        } elseif ($type == 'sdhi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_sdhi'][] = ['nama_region' => $region, 'sdhi' => number_format($sdhi, 0, ',', '.')];
                        } elseif ($type == 'sdbi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_sdbi'][] = ['nama_region' => $region, 'sdbi' => number_format($sdbi, 0, ',', '.')];
                        }
                      } elseif ($val['type'] == '8') {
                        $tkpn_hi = get_sum_hi($ptg1, $tkpn_harian, $region);
                        $bi = 'b' . $bln1;
                        $hi = get_sum_bi_ancak($bi, $tbl_ancak_panen, $region);
                        $nshi = get_sum_tsdhi($w0, $tkpn_harian, $region);
                        $jshi = get_sdhi($w0, $tkpn_harian, $region);

                        $tkpn_sdhi = pembagian($nshi, $jshi);
                        $sbln = get_sum_sbi($bln1, $tkpn_bln, $region);

                        if ($sbln == 0) {
                          $tkpn_sdbi = 0;
                        } else {
                          $tkpn_sdbi = ($sbln + $sdhi) / $bln1;
                        }
                        if ($bln1 == 1) {
                          $tkpn_sdbi = $tkpn_sdhi;
                        } else {
                          $tkpn_sdbi = $tkpn_sdbi;
                        }
                        $hi = $tkpn_hi - $ancak_hi;
                        $sdhi = $tkpn_sdhi - $ancak_hi;
                        $sdbi = $tkpn_sdbi - $ancak_hi;


                        if ($type == 'hi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_hi'][] = ['nama_region' => $region, 'hi' => number_format($hi, 0, ',', '.')];
                        } elseif ($type == 'sdhi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_sdhi'][] = ['nama_region' => $region, 'sdhi' => number_format($sdhi, 0, ',', '.')];
                        } elseif ($type == 'sdbi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_sdbi'][] = ['nama_region' => $region, 'sdbi' => number_format($sdbi, 0, ',', '.')];
                        }
                      } elseif ($val['type'] == '9') {
                        $ashi = get_sum_hi($ptg1, $tbl_hke1, $region);
                        $tshi = get_sum_hi($ptg1, $tbl_hke2, $region);

                        if ($ashi == 0 or $tshi == 0) {
                          $hi = 0;
                        } else {
                          $hi = ($ashi / $tshi) * 100;
                        }

                        $ashi_tsdhi = get_sum_tsdhi($w0, $tbl_hke1, $region);
                        $tshi_tsdhi = get_sum_tsdhi($w0, $tbl_hke2, $region);

                        if ($ashi_tsdhi == 0 or $tshi_tsdhi == 0) {
                          $sdhi = 0;
                        } else {
                          $sdhi = ($ashi_tsdhi / $tshi_tsdhi) * 100;
                        }
                        $akbl = get_sum_sbi($bln1, $tbl_hke_akbk, $region);
                        $adbl = get_sum_sbi($bln1, $tbl_hke_abdb, $region);
                        $atbl = get_sum_sbi($bln1, $tbl_hke_abtd, $region);

                        if (($akbl + $ashi_tsdhi) == 0 or ($adbl + $atbl + $tshi_tsdhi) == 0) {
                          $sdbi = 0;
                        } else {
                          $sdbi = (($akbl + $ashi_tsdhi) / ($akbl + $adbl + $atbl + $tshi_tsdhi)) * 100;
                        }
                        if ($bln1 == 1) {
                          $sdbi = $sdhi;
                        } else {
                          $sdbi = $sdbi;
                        }

                        if ($type == 'hi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_hi'][] = ['nama_region' => $region, 'hi' => number_format($hi, 2, ',', '.')];
                        } elseif ($type == 'sdhi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_sdhi'][] = ['nama_region' => $region, 'sdhi' => number_format($sdhi, 2, ',', '.')];
                        } elseif ($type == 'sdbi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_sdbi'][] = ['nama_region' => $region, 'sdbi' => number_format($sdbi, 2, ',', '.')];
                        }
                      } elseif ($val['type'] == '10') {
                        $hi = get_sum_hi($ptg1, $jjpn, $region);
                        $sdhi = get_sum_tsdhi($w0, $jjpn, $region);
                        $sbln = get_sum_sbi($bln1, $jjpn_bln, $region);

                        if ($sbln == 0) {
                          $sdbi = 0;
                        } else {
                          $sdbi = ($sbln + $sdhi);
                        }
                        if ($bln1 == 1) {
                          $sdbi = $sdhi;
                        } else {
                          $sdbi = $sdbi;
                        }

                        if ($type == 'hi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_hi'][] = ['nama_region' => $region, 'hi' => number_format($hi, 0, ',', '.')];
                        } elseif ($type == 'sdhi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_sdhi'][] = ['nama_region' => $region, 'sdhi' => number_format($sdhi, 0, ',', '.')];
                        } elseif ($type == 'sdbi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_sdbi'][] = ['nama_region' => $region, 'sdbi' => number_format($sdbi, 0, ',', '.')];
                        }
                      } elseif ($val['type'] == '11') {
                        $hi = get_sum_hi($ptg1, $tbl_aktual_janjang_hi, $region);
                        $sdhi = get_sum_tsdhi($w0, $tbl_aktual_janjang_hi, $region);

                        $sbln = get_sum_sbi($bln1, $tbl_aktual_janjang_bi, $region);

                        if ($sbln == 0) {
                          $sdbi = 0;
                        } else {
                          $sdbi = ($sbln + $sdhi);
                        }
                        if ($bln1 == 1) {
                          $sdbi = $sdhi;
                        } else {
                          $sdbi = $sdbi;
                        }
                        if ($type == 'hi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_hi'][] = ['nama_region' => $region, 'hi' => number_format($hi, 0, ',', '.')];
                        } elseif ($type == 'sdhi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_sdhi'][] = ['nama_region' => $region, 'sdhi' => number_format($sdhi, 0, ',', '.')];
                        } elseif ($type == 'sdbi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_sdbi'][] = ['nama_region' => $region, 'sdbi' => number_format($sdbi, 0, ',', '.')];
                        }
                      } elseif ($val['type'] == '12') {
                        $hi = get_sum_hi($ptg1, $rstn, $region);
                        $nshi = get_sum_tsdhi($w0, $rstn, $region);
                        $jshi = get_sdhi($w0, $rstn, $region);

                        $sdhi = pembagian($nshi, $jshi);
                        $sbln = get_sum_sbi($bln1, $rstn_bln, $region);

                        if ($sbln == 0) {
                          $sdbi = 0;
                        } else {
                          $sdbi = ($sbln + $sdhi) / $bln1;
                        }
                        if ($bln1 == 1) {
                          $sdbi = $sdhi;
                        } else {
                          $sdbi = $sdbi;
                        }

                        if ($type == 'hi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_hi'][] = ['nama_region' => $region, 'hi' => number_format($hi, 0, ',', '.')];
                        } elseif ($type == 'sdhi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_sdhi'][] = ['nama_region' => $region, 'sdhi' => number_format($sdhi, 0, ',', '.')];
                        } elseif ($type == 'sdbi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_sdbi'][] = ['nama_region' => $region, 'sdbi' => number_format($sdbi, 0, ',', '.')];
                        }
                      } elseif ($val['type'] == '13') {
                        $jjgi = get_sum_hi($ptg1, $jjpn, $region);
                        $luas_panen = get_sum_hi($ptg1, $lspn, $region);
                        $lstm = get_sum_bl($bi, $tbl_lstm, $region);
                        $jpkk = get_sum_bi2($bi, $tabel_pkkt, $region);
                        $spht = pembagian($jpkk, $lstm);

                        $bulan_lstm = get_mbsum_sbi($bln1, $tbl_lstm, $pu);
                        $bulan_jpkk = get_mbsum_sbi($bln1, $tabel_pkkt, $pu);
                        $spht_bulan = pembagian($bulan_jpkk, $bulan_lstm);

                        // $spht_bulan = get_mbsum_sbi_avg($bln1, $sphti, $region);
                        if ($jjgi == 0 or $luas_panen == 0 or $spht == 0) {
                          $hi = 0;
                        } else {
                          $hi = ($jjgi / ($luas_panen * $spht)) * 100;
                        }
                        $jjgi = get_sum_tsdhi($w0, $jjpn, $region);
                        $luas_panen = get_sum_tsdhi($w0, $lspn, $region);


                        if ($jjgi == 0 or $luas_panen == 0 or $spht == 0) {
                          $sdhi = 0;
                        } else {
                          $sdhi = ($jjgi / ($luas_panen * $spht)) * 100;
                        }

                        $jjgi = get_sum_sbi($bln1, $jjpn_bln, $region);
                        $luas_panen = 0;
                        for ($i = 1; $i < $bln1; $i++) {
                          $x = get_sum_sdbi_total($i, $lspn_total, $region);
                          $luas_panen += $x;
                        }

                        if ($jjgi == 0 or $luas_panen == 0 or $spht_bulan == 0) {
                          $sbi = 0;
                        } else {
                          $sbi = ($jjgi / ($luas_panen * $spht_bulan)) * 100;
                        }
                        $sdbi = $sbi + $sdhi;

                        if ($type == 'hi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_hi'][] = ['nama_region' => $region, 'hi' => number_format($hi, 0, ',', '.')];
                        } elseif ($type == 'sdhi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_sdhi'][] = ['nama_region' => $region, 'sdhi' => number_format($sdhi, 0, ',', '.')];
                        } elseif ($type == 'sdbi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_sdbi'][] = ['nama_region' => $region, 'sdbi' => number_format($sdbi, 0, ',', '.')];
                        }
                      } elseif ($val['type'] == '14') {
                        $actual = get_sum_hi($ptg1, $tbl_produksi_harian_thi, $region);
                        $jjkirim = get_sum_hi($ptg1, $tbl_aktual_janjang_hi, $region);
                        $hi = bagi_kali_2v_1000($actual, $jjkirim);

                        $act_sdhi = get_sum_tsdhi($w0, $tbl_produksi_harian_thi, $region);
                        $act_bulan_ini = get_sum_sbi($bln1, $tbl_aktual_bln_thi, $region);
                        $act_sdbi = $act_bulan_ini + $act_sdhi;
                        $jjkr_sdhi = get_sum_tsdhi($w0, $tbl_aktual_janjang_hi, $region);
                        $jjkr_sbi = get_sum_sbi($bln1, $tbl_aktual_janjang_bi, $region);
                        $jjkr_sdbi = $jjkr_sbi + $jjkr_sdhi;
                        $sdhi = bagi_kali_2v_1000($act_sdhi, $jjkr_sdhi);
                        $sdbi = bagi_kali_2v_1000($act_sdbi, $jjkr_sdbi);

                        if ($type == 'hi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_hi'][] = ['nama_region' => $region, 'hi' => number_format($hi, 2, ',', '.')];
                        } elseif ($type == 'sdhi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_sdhi'][] = ['nama_region' => $region, 'sdhi' => number_format($sdhi, 2, ',', '.')];
                        } elseif ($type == 'sdbi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_sdbi'][] = ['nama_region' => $region, 'sdbi' => number_format($sdbi, 2, ',', '.')];
                        }
                      } elseif ($val['type'] == '15') {
                        $actual = get_sum_hi($ptg1, $tbl_produksi_harian_thi, $region);
                        $tk_panen = get_sum_hi($ptg1, $tkpn_harian, $region);
                        if ($actual == 0 || $tk_panen == 0) {
                          $hi =  0;
                        } else {
                          $hi =  round(($actual * 1000) / $tk_panen, 0);
                        }


                        $ptshi = get_sum_tsdhi($w0, $tbl_produksi_harian_thi, $region);
                        $tshi = get_sum_tsdhi($w0, $tkpn_harian, $region);
                        $ptshi = $ptshi * 1000;
                        $sdhi = pembagian($ptshi, $tshi);

                        $psbl = get_sum_sbi($bln1, $tbl_aktual_bln_thi, $region);
                        $tsbl = get_sum_sbi($bln1, $tbl_hkpn, $region);
                        $psbl = $psbl * 1000;
                        $x = $psbl + $ptshi;
                        $y = $tsbl + $tshi;
                        $sdbi = pembagian($x, $y);
                        if ($bln1 == 1) {
                          $sdbi = $sdhi;
                        } else {
                          $sdbi = $sdbi;
                        }

                        if ($type == 'hi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_hi'][] = ['nama_region' => $region, 'hi' => number_format($hi, 0, ',', '.')];
                        } elseif ($type == 'sdhi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_sdhi'][] = ['nama_region' => $region, 'sdhi' => number_format($sdhi, 0, ',', '.')];
                        } elseif ($type == 'sdbi') {
                          $data_harvesting[$key]['keterangan'][$k]['data_sdbi'][] = ['nama_region' => $region, 'sdbi' => number_format($sdbi, 0, ',', '.')];
                        }
                      }
                    }
                  }
                }
              }
              $url_mutubuah = 'mutu_buah_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
              $subject3 = [
                ['type' => 'hi', 'ket' => 'Hi', 'keterangan' => [['type' => 'ripe', 'url' =>  $url_mutubuah . 'tbl_mb_ripeness', 'name' => 'Ripe', 'sat' => '%'], ['type' => 'unripe', 'url' =>  $url_mutubuah . 'tbl_mb_unripe', 'name' => 'Unripe', 'sat' => '%'], ['type' => 'loose', 'url' =>  $url_mutubuah . 'tbl_mb_brondolan', 'name' => 'Loose Fruit', 'sat' => '%'], ['type' => 'kont', 'name' => 'Kontaminasi', 'sat' => '%']]],
                ['type' => 'sdhi', 'ket' => 'sdHi', 'keterangan' => [['type' => 'ripe', 'url' =>  $url_mutubuah . 'tbl_mb_ripeness', 'name' => 'Ripe', 'sat' => '%'], ['type' => 'unripe', 'url' =>  $url_mutubuah . 'tbl_mb_unripe', 'name' => 'Unripe', 'sat' => '%'], ['type' => 'loose', 'url' =>  $url_mutubuah . 'tbl_mb_brondolan', 'name' => 'Loose Fruit', 'sat' => '%'], ['type' => 'kont', 'name' => 'Kontaminasi', 'sat' => '%']]],
                ['type' => 'sdbi', 'ket' => 'sdBi', 'keterangan' => [['type' => 'ripe', 'url' =>  $url_mutubuah . 'tbl_mb_ripeness', 'name' => 'Ripe', 'sat' => '%'], ['type' => 'unripe', 'name' => 'Unripe', 'url' =>  $url_mutubuah . 'tbl_mb_unripe', 'sat' => '%'], ['type' => 'loose', 'url' =>  $url_mutubuah . 'tbl_mb_brondolan', 'name' => 'Loose Fruit', 'sat' => '%'], ['type' => 'kont', 'url' =>  $url_mutubuah . 'tbl_mb_kontaminasi', 'name' => 'Kontaminasi', 'sat' => '%']]],
              ];

              $tbl_ripe = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='RPNS' AND $where");

              $tbl_unripe = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='UNRP' AND $where");

              $tbl_brondol = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='LOSE' AND $where");

              $tbl_kontaminasi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='KONT' AND $where");

              $tbl_ripe_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='RPNS' AND $where");

              $tbl_unripe_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='UNRP' AND $where");

              $tbl_brondol_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='LOSE' AND $where");

              $tbl_kontaminasi_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='KONT' AND $where");

              $data_quality = [];
              foreach ($subject3 as $key => $val) {
                if ($type == 'all') {
                  $data_quality[$key] = ['type' => $val['type'], 'ket' => $val['ket']];
                } else if ($type == $val['type']) {
                  $data_quality[$key] = ['type' => $val['type'], 'ket' => $val['ket']];
                } else {
                  $data_quality[$key] = [];
                }


                foreach ($val['keterangan'] as $k => $val2) {
                  if ($type == 'all') {
                    $data_quality[$key]['keterangan'][$k] = ['type' => $val2['type'], 'url' => $val2['url'], 'name' => $val2['name'], 'satuan' => $val2['sat']];
                  } else if ($type == $val['type']) {
                    $data_quality[$key]['keterangan'][$k] = ['type' => $val2['type'], 'url' => $val2['url'], 'name' => $val2['name'], 'satuan' => $val2['sat']];
                  } else {
                    $data_quality[$key]['keterangan'][$k] = [];
                  }


                  $hi - 0;
                  $sdhi = 0;
                  $sdbi = 0;
                  foreach ($rg as $row) {
                    $region = $row['nama_region'];
                    if ($val['type'] == 'hi') {
                      $ripe_hi = get_esum_hi_avg($ptg1, $tbl_ripe, $region);
                      $unripe_hi = get_esum_hi_avg($ptg1, $tbl_unripe, $region);
                      $loose_hi = get_esum_hi_avg($ptg1, $tbl_brondol, $region);
                      $kont_hi = get_esum_hi_avg($ptg1, $tbl_kontaminasi, $region);
                      $data_quality[$key]['keterangan'][$k]['ripe_hi'][] = ['nama_region' => $region, 'ripe' => $ripe_hi];
                      $data_quality[$key]['keterangan'][$k]['unripe_hi'][] = ['nama_region' => $region, 'unripe' => $unripe_hi];
                      $data_quality[$key]['keterangan'][$k]['loose_hi'][] = ['nama_region' => $region, 'loose' => $loose_hi];
                      $data_quality[$key]['keterangan'][$k]['kont_hi'][] = ['nama_region' => $region, 'kont' => $kont_hi];
                    } elseif ($val['type'] == 'sdhi') {
                      $hasil_ripe = get_esum_tsdhi_sbi_avg($region, $w0, $tbl_ripe, $bln1, $tbl_ripe_bln);
                      $ripe_sdhi = $hasil_ripe['shi'];

                      $hasil_unripe = get_esum_tsdhi_sbi_avg($region, $w0, $tbl_unripe, $bln1, $tbl_unripe_bln);
                      $unripe_sdhi = $hasil_unripe['shi'];

                      $hasil_lose = get_esum_tsdhi_sbi_avg($region, $w0, $tbl_brondol, $bln1, $tbl_brondol_bln);
                      $loose_sdhi = $hasil_lose['shi'];
                      $hasil_kont = get_esum_tsdhi_sbi_avg($region, $w0, $tbl_kontaminasi, $bln1, $tbl_kontaminasi_bln);
                      $kont_sdhi = $hasil_kont['shi'];

                      $data_quality[$key]['keterangan'][$k]['ripe_sdhi'][] = ['nama_region' => $region, 'ripe' => $ripe_sdhi];
                      $data_quality[$key]['keterangan'][$k]['unripe_sdhi'][] = ['nama_region' => $region, 'unripe' => $unripe_sdhi];
                      $data_quality[$key]['keterangan'][$k]['loose_sdhi'][] = ['nama_region' => $region, 'loose' => $loose_sdhi];
                      $data_quality[$key]['keterangan'][$k]['kont_sdhi'][] = ['nama_region' => $region, 'kont' => $kont_sdhi];
                    } elseif ($val['type'] == 'sdbi') {
                      $hasil_ripe = get_esum_tsdhi_sbi_avg($region, $w0, $tbl_ripe, $bln1, $tbl_ripe_bln);
                      $ripe_sdbi = $hasil_ripe['sbi'];

                      $hasil_unripe = get_esum_tsdhi_sbi_avg($region, $w0, $tbl_unripe, $bln1, $tbl_unripe_bln);
                      $unripe_sdbi = $hasil_unripe['sbi'];

                      $hasil_loose = get_esum_tsdhi_sbi_avg($region, $w0, $tbl_brondol, $bln1, $tbl_brondol_bln);
                      $loose_sdbi = $hasil_loose['sbi'];

                      $hasil_kont = get_esum_tsdhi_sbi_avg($region, $w0, $tbl_kontaminasi, $bln1, $tbl_kontaminasi_bln);
                      $kont_sdbi = $hasil_kont['sbi'];

                      $data_quality[$key]['keterangan'][$k]['ripe_sdbi'][] = ['nama_region' => $region, 'ripe' => $ripe_sdbi];
                      $data_quality[$key]['keterangan'][$k]['unripe_sdbi'][] = ['nama_region' => $region, 'unripe' => $unripe_sdbi];
                      $data_quality[$key]['keterangan'][$k]['loose_sdbi'][] = ['nama_region' => $region, 'loose' => $loose_sdbi];
                      $data_quality[$key]['keterangan'][$k]['kont_sdbi'][] = ['nama_region' => $region, 'kont' => $kont_sdbi];
                    }
                  }
                }
              }

              ?>

              <tr class="fw-bold" style="border: 1px solid black">
                <td class="td" style=" vertical-align:middle;text-align:left;background-color:#FFC" colspan="<?= $count_rows + 4 ?>">FFB PRODUCTION</td>
              </tr>

              <?php
              foreach ($data_production as $k => $row) {
                // if (is_array($row['keterangan'])) {
                $count = count($row['keterangan']);
                // }

                if ($count == 0 && ($row['type'] == '1' || $row['type'] == '2')) { ?>
                  <tr class="">
                    <td class="td1_est" rowspan="<?= $count + 1 ?>"><?= $k + 1 ?></td>
                    <td nowrap class="td2_est" style="vertical-align:middle;text-align:left;" colspan="<?= $cols ?>"><a target="_blank" href="<?= $row['url']  ?>"><?= $row['subject'] ?>
                      </a>
                    </td>
                    <td class="td3_est" style="vertical-align:middle;text-align:center;"><?= $row['satuan'] ?></td>
                    <?php
                    foreach ($row['data_hi'] as $val) {
                      $region = $val['nama_region'];
                      if (substr($pu, 0, 3) == 'BGA' && (substr($region, 0, 3) == 'BGA' || substr($region, 0, 3) == 'MDO')) {
                        $bg_color = '#FFC';
                        $text_color = '#000';
                        $parents = $region;
                        $child = $region;
                      } elseif (substr($pu, 0, 3) == 'KAL' && (substr($region, 0, 3) == 'KAL' || substr($region, 0, 3) == 'REG')) {
                        $bg_color = '#FFC';
                        $text_color = '#000';
                        $parents = $region;
                        $child = $region;
                      } elseif (substr($pu, 0, 3) == 'RIA' && (substr($region, 0, 3) == 'RIA' || substr($region, 0, 3) == 'REG')) {
                        $bg_color = '#FFC';
                        $text_color = '#000';
                        $parents = $region;
                        $child = $region;
                      } elseif (substr($pu, 0, 3) == 'MDO' && substr($region, 0, 3) == 'MDO') {
                        $bg_color = '#CFF';
                        $text_color = '#000';
                        $parents = $region;
                        $child = $region;
                      } elseif (substr($pu, 0, 3) == 'MDO' && (substr($region, 0, 3) == 'MDO' || substr($region, 0, 3) == 'REG')) {
                        $bg_color = '#FFC';
                        $text_color = '#000';
                        $parents = $region;
                        $child = $region;
                      } elseif (substr($pu, 0, 3) == 'REG' && substr($region, 0, 3) == 'REG') {
                        $bg_color = '#CFF';
                        $text_color = '#000';
                        $parents = $region;
                        $child = $region;
                      } elseif (substr($pu, 0, 3) == 'REG' && (substr($region, 0, 3) == 'REG' || strlen($region) == '4')) {
                        $bg_color = '#FFC';
                        $text_color = '#000';
                        $parents = $region;
                        $child = $region;
                      } elseif (substr($pu, 3, 1) == 'E' && (strlen($region) == '4')) {
                        $bg_color = '#FFC';
                        $text_color = '#000';
                        $parents = $region;
                        $child = $region;
                      } else {
                        $bg_color = '';
                        $text_color = '';
                        $parents = '';
                      }

                    ?>
                      <td class="<?= $parents ? '' : $child ?>" style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ? $bg_color : '' ?>;color:<?= $text_color ?>"><?= $val['hi'] == '0' || $val['hi'] == '0,00' ? '' : $val['hi'] ?></td>
                    <?php } ?>
                  </tr>


                  <?php
                } else {
                  if ($count != 0) {
                    if ($row['type'] == '7' || $row['type'] == '8' || $row['type'] == '9' || $row['type'] == '10') {
                      $bg = '#CFF';
                      $text_bold = 'bold';
                    } else {
                      $text_bold = '';
                      $bg = '';
                    }
                    if ($count != 0 && $type == 'hi') {
                      $number = $k;
                    } else {
                      $number = $k + 1;
                    }

                  ?>
                    <tr style="background-color:<?= $bg ?>;font-weight:<?= $text_bold ?>">
                      <?php if ($row['type'] === '10') {
                      ?>
                        <td class="td1_x" rowspan="<?= $count + 1 ?>"><?= $number ?></td>
                        <td nowrap class="td2_x" style="vertical-align:middle;text-align:left;background-color:<?= $bg ?>;font-weight:<?= $text_bold ?>" rowspan="<?= $count + 1 ?>"><a target="_blank" href="<?= $row['url']  ?>"><?= $row['subject'] ?>
                          </a>
                        </td>
                      <?php } elseif ($row['url'] != '') {
                      ?>
                        <td class="td1_comp" rowspan="<?= $count + 1 ?>"><?= $number ?></td>
                        <td nowrap class="td2_comp" style="vertical-align:middle;text-align:left;background-color:<?= $bg ?>;font-weight:<?= $text_bold ?>" rowspan="<?= $count + 1 ?>" colspan="<?= $cols ?>"><a target="_blank" href="<?= $row['url']  ?>"><?= $row['subject'] ?>
                          </a>
                        </td>
                      <?php
                      } else {
                      ?>
                        <td class="td1_comp" rowspan="<?= $count + 1 ?>"><?= $number ?></td>
                        <td nowrap class="td2_comp" style="vertical-align:middle;text-align:left;background-color:<?= $bg ?>;font-weight:<?= $text_bold ?>" rowspan="<?= $count + 1 ?>" colspan="<?= $cols ?>"><?= $row['subject'] ?></td>
                      <?php
                      }

                      foreach ($row['keterangan'] as $row2) {

                      ?>
                    <tr style="background-color:<?= $bg ?>;font-weight:<?= $text_bold ?>">
                      <?php if ($row2['type'] !== NULL) {
                          if ($row['type'] === '10') {
                      ?>
                          <td class="td3_x text-right" style="background-color:<?= $bg ?>;font-weight:<?= $text_bold ?>;font-weight:<?= $text_bold ?>"><?= $row2['ket'] ?></td>
                          <td class="text-center td4_x" style="background-color:<?= $bg ?>;font-weight:<?= $text_bold ?>;font-weight:<?= $text_bold ?>"><?= $row2['satuan'] ?></td>
                        <?php } else { ?>
                          <td class="text-center td3_comp" style="background-color:<?= $bg ?>;font-weight:<?= $text_bold ?>;font-weight:<?= $text_bold ?>"><?= $row2['satuan'] ?></td>
                        <?php }
                        }
                        if ($row2['type'] == 'hi') {
                          foreach ($row2['data_hi'] as $val) {
                            $region = $val['nama_region'];
                            if (substr($pu, 0, 3) == 'BGA' && (substr($region, 0, 3) == 'BGA' || substr($region, 0, 3) == 'MDO')) {
                              $bg_color = '#FFC';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 0, 3) == 'KAL' && (substr($region, 0, 3) == 'KAL' || substr($region, 0, 3) == 'REG')) {
                              $bg_color = '#FFC';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 0, 3) == 'RIA' && (substr($region, 0, 3) == 'RIA' || substr($region, 0, 3) == 'REG')) {
                              $bg_color = '#FFC';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 0, 3) == 'MDO' && substr($region, 0, 3) == 'MDO') {
                              $bg_color = '#CFF';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 0, 3) == 'MDO' && (substr($region, 0, 3) == 'MDO' || substr($region, 0, 3) == 'REG')) {
                              $bg_color = '#FFC';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 0, 3) == 'REG' && substr($region, 0, 3) == 'REG') {
                              $bg_color = '#CFF';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 0, 3) == 'REG' && (substr($region, 0, 3) == 'REG' || strlen($region) == '4')) {
                              $bg_color = '#FFC';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 3, 1) == 'E' && (strlen($region) == '4')) {
                              $bg_color = '#FFC';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } else {
                              $bg_color = '';
                              $text_color = '';
                              $parents = '';
                            }
                            if ($row['type'] == '7' || $row['type'] == '8') {
                              if ($val['hi'] == '') {
                                $bg_color = $bg_color;
                                $text_color_hi = $text_color;
                              } elseif ($val['hi'] < 90) {
                                $bg_color = 'red';
                                $text_color_hi = 'white';
                              } elseif ($val['hi'] > 99) {
                                $bg_color = 'lime';
                                $text_color_hi = 'black';
                              } else {
                                $bg_color = 'yellow';
                                $text_color_hi = 'black';
                              }
                            } elseif ($row['type'] == '9') {
                              if ($val['hi'] == '') {
                                $bg_color = $bg_color;
                                $text_color_hi = $text_color;
                              } elseif ($val['hi'] < -10) {
                                $bg_color = 'red';
                                $text_color_hi = 'white';
                              } elseif ($val['hi'] > 0) {
                                $bg_color = 'lime';
                                $text_color_hi = 'black';
                              } else {
                                $bg_color = 'yellow';
                                $text_color_hi = 'black';
                              }
                            } else {
                              $bg_color = $bg_color;
                              $text_color_hi = $text_color;
                            }
                        ?>
                          <td class="<?= $parents ? '' : $child ?>" style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ?>;color:<?= $text_color_hi ?>"><?= $val['hi'] == '0' || $val['hi'] == '0,00' ? '' : $val['hi'] ?></td>
                        <?php }
                        }
                        if ($row2['type'] == 'sdhi') {
                          foreach ($row2['data_sdhi'] as $val) {
                            $region = $val['nama_region'];
                            if (substr($pu, 0, 3) == 'BGA' && (substr($region, 0, 3) == 'BGA' || substr($region, 0, 3) == 'MDO')) {
                              $bg_color = '#FFC';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 0, 3) == 'KAL' && (substr($region, 0, 3) == 'KAL' || substr($region, 0, 3) == 'REG')) {
                              $bg_color = '#FFC';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 0, 3) == 'RIA' && (substr($region, 0, 3) == 'RIA' || substr($region, 0, 3) == 'REG')) {
                              $bg_color = '#FFC';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 0, 3) == 'MDO' && substr($region, 0, 3) == 'MDO') {
                              $bg_color = '#CFF';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 0, 3) == 'MDO' && (substr($region, 0, 3) == 'MDO' || substr($region, 0, 3) == 'REG')) {
                              $bg_color = '#FFC';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 0, 3) == 'REG' && substr($region, 0, 3) == 'REG') {
                              $bg_color = '#CFF';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 0, 3) == 'REG' && (substr($region, 0, 3) == 'REG' || strlen($region) == '4')) {
                              $bg_color = '#FFC';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 3, 1) == 'E' && (strlen($region) == '4')) {
                              $bg_color = '#FFC';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } else {
                              $bg_color = '';
                              $text_color = '';
                              $parents = '';
                            }

                            if ($row['type'] == '7' || $row['type'] == '8') {
                              if ($val['sdhi'] == '') {
                                $bg_color = $bg_color;
                                $text_color_sdhi = $text_color;
                              } elseif ($val['sdhi'] < 90) {
                                $bg_color = 'red';
                                $text_color_sdhi = 'white';
                              } elseif ($val['sdhi'] > 99) {
                                $bg_color = 'lime';
                                $text_color_sdhi = 'black';
                              } else {
                                $bg_color = 'yellow';
                                $text_color_sdhi = 'black';
                              }
                            } elseif ($row['type'] == '9') {
                              if ($val['sdhi'] == '') {
                                $bg_color = $bg_color;
                                $text_color_sdhi = $text_color;
                              } elseif ($val['sdhi'] < -5) {
                                $bg_color = 'red';
                                $text_color_sdhi = 'white';
                              } elseif ($val['sdhi'] > 0) {
                                $bg_color = 'lime';
                                $text_color_sdhi = 'black';
                              } else {
                                $bg_color = 'yellow';
                                $text_color_sdhi = 'black';
                              }
                            } else {
                              $bg_color = $bg_color;
                              $text_color_sdhi = $text_color;
                            }
                        ?>
                          <td class="<?= $parents ? '' : $child ?>" style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ?>;color:<?= $text_color_sdhi ?>"><?= $val['sdhi'] == '0' || $val['sdhi'] == '0,00' ? '' : $val['sdhi'] ?></td>
                        <?php }
                        }
                        if ($row2['type'] == 'sdbi') {
                          foreach ($row2['data_sdbi'] as $val) {
                            $region = $val['nama_region'];
                            if (substr($pu, 0, 3) == 'BGA' && (substr($region, 0, 3) == 'BGA' || substr($region, 0, 3) == 'MDO')) {
                              $bg_color = '#FFC';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 0, 3) == 'KAL' && (substr($region, 0, 3) == 'KAL' || substr($region, 0, 3) == 'REG')) {
                              $bg_color = '#FFC';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 0, 3) == 'RIA' && (substr($region, 0, 3) == 'RIA' || substr($region, 0, 3) == 'REG')) {
                              $bg_color = '#FFC';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 0, 3) == 'MDO' && substr($region, 0, 3) == 'MDO') {
                              $bg_color = '#CFF';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 0, 3) == 'MDO' && (substr($region, 0, 3) == 'MDO' || substr($region, 0, 3) == 'REG')) {
                              $bg_color = '#FFC';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 0, 3) == 'REG' && substr($region, 0, 3) == 'REG') {
                              $bg_color = '#CFF';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 0, 3) == 'REG' && (substr($region, 0, 3) == 'REG' || strlen($region) == '4')) {
                              $bg_color = '#FFC';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 3, 1) == 'E' && (strlen($region) == '4')) {
                              $bg_color = '#FFC';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } else {
                              $bg_color = '';
                              $text_color = '';
                              $parents = '';
                            }

                            if ($row['type'] == '7' || $row['type'] == '8') {
                              if ($val['sdbi'] == '') {
                                $bg_colr = $bg_color;
                                $text_color_sdbi = $text_color;
                              } elseif ($val['sdbi'] < 90) {
                                $bg_colr = 'red';
                                $text_color_sdbi = 'white';
                              } elseif ($val['sdbi'] > 99) {
                                $bg_colr = 'lime';
                                $text_color_sdbi = 'black';
                              } else {
                                $bg_colr = 'yellow';
                                $text_color_sdbi = 'black';
                              }
                            } elseif ($row['type'] == '9') {
                              if ($val['sdbi'] == '') {
                                $bg_colr = $bg_color;
                                $text_color_sdbi = $text_color;
                              } elseif ($val['sdbi'] < -5) {
                                $bg_colr = 'red';
                                $text_color_sdbi = 'white';
                              } elseif ($val['sdbi'] > 0) {
                                $bg_colr = 'lime';
                                $text_color_sdbi = 'black';
                              } else {
                                $bg_colr = 'yellow';
                                $text_color_sdbi = 'black';
                              }
                            } else {
                              $bg_colr = $bg_color;
                              $text_color_sdbi = $text_color;
                            }
                        ?>
                          <td class="<?= $parents ? '' : $child ?>" style="vertical-align:middle;text-align:right;background-color:<?= $bg_colr ?>;color:<?= $text_color_sdbi ?>"><?= $val['sdbi'] == '0' || $val['sdbi'] == '0,00' ? '' : $val['sdbi'] ?></td>
                        <?php }
                        }
                        if ($row2['type'] == 'sdbi2') {
                          foreach ($row2['data_sdbi2'] as $val) {

                            $region = $val['nama_region'];
                            if (substr($pu, 0, 3) == 'BGA' && (substr($region, 0, 3) == 'BGA' || substr($region, 0, 3) == 'MDO')) {
                              $bg_color = '#FFC';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 0, 3) == 'KAL' && (substr($region, 0, 3) == 'KAL' || substr($region, 0, 3) == 'REG')) {
                              $bg_color = '#FFC';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 0, 3) == 'RIA' && (substr($region, 0, 3) == 'RIA' || substr($region, 0, 3) == 'REG')) {
                              $bg_color = '#FFC';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 0, 3) == 'MDO' && substr($region, 0, 3) == 'MDO') {
                              $bg_color = '#CFF';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 0, 3) == 'MDO' && (substr($region, 0, 3) == 'MDO' || substr($region, 0, 3) == 'REG')) {
                              $bg_color = '#FFC';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 0, 3) == 'REG' && substr($region, 0, 3) == 'REG') {
                              $bg_color = '#CFF';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 0, 3) == 'REG' && (substr($region, 0, 3) == 'REG' || strlen($region) == '4')) {
                              $bg_color = '#FFC';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 3, 1) == 'E' && (strlen($region) == '4')) {
                              $bg_color = '#FFC';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } else {
                              $bg_color = '';
                              $text_color = '';
                              $parents = '';
                            }

                        ?>
                          <td class="<?= $parents ? '' : $child ?>" style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ?>;color:<?= $text_color_sdbi2 ?>"><?= $val['sdbi2'] == '0' || $val['sdbi2'] == '0,00' ? '' : $val['sdbi2'] ?></td>
                        <?php }
                        }
                        if ($row2['type'] == 'sdbi3') {
                          foreach ($row2['data_sdbi3'] as $val) {
                            $region = $val['nama_region'];
                            if (substr($pu, 0, 3) == 'BGA' && (substr($region, 0, 3) == 'BGA' || substr($region, 0, 3) == 'MDO')) {
                              $bg_color = '#FFC';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 0, 3) == 'KAL' && (substr($region, 0, 3) == 'KAL' || substr($region, 0, 3) == 'REG')) {
                              $bg_color = '#FFC';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 0, 3) == 'RIA' && (substr($region, 0, 3) == 'RIA' || substr($region, 0, 3) == 'REG')) {
                              $bg_color = '#FFC';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 0, 3) == 'MDO' && substr($region, 0, 3) == 'MDO') {
                              $bg_color = '#CFF';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 0, 3) == 'MDO' && (substr($region, 0, 3) == 'MDO' || substr($region, 0, 3) == 'REG')) {
                              $bg_color = '#FFC';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 0, 3) == 'REG' && substr($region, 0, 3) == 'REG') {
                              $bg_color = '#CFF';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 0, 3) == 'REG' && (substr($region, 0, 3) == 'REG' || strlen($region) == '4')) {
                              $bg_color = '#FFC';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } elseif (substr($pu, 3, 1) == 'E' && (strlen($region) == '4')) {
                              $bg_color = '#FFC';
                              $text_color = '#000';
                              $parents = $region;
                              $child = $region;
                            } else {
                              $bg_color = '';
                              $text_color = '';
                              $parents = '';
                            }
                            if ($val['sdbi3'] == '') {
                              $sdbi3_color =  $bg_color;
                              $text_color_sdbi3 = $text_color;
                            } elseif ($val['sdbi3'] < -5) {
                              $sdbi3_color = 'red';
                              $text_color_sdbi3 = 'white';
                            } elseif ($val['sdbi3'] > 0) {
                              $sdbi3_color = 'lime';
                              $text_color_sdbi3 = 'black';
                            } else {
                              $sdbi3_color = 'yellow';
                              $text_color_sdbi3 = 'black';
                            }

                        ?>
                          <td class="<?= $parents ? '' : $child ?>" style="vertical-align:middle;text-align:right;background-color:<?= $sdbi3_color ?>;color:<?= $text_color_sdbi3 ?>"><?= $val['sdbi3'] == '0' || $val['sdbi3'] == '0,00' ? '' : $val['sdbi3'] ?></td>
                      <?php }
                        } ?>
                    </tr>
                  <?php } ?>
                  </tr>
            <?php
                  }
                }
              } ?>



            <tr class="fw-bold" style="border: 1px solid black">
              <td class="td" style="vertical-align:middle;text-align:left;background-color:#FFC" colspan="<?= $count_rows + 4 ?>">HARVESTING MANAGEMENT</td>
            </tr>
            <?php
            foreach ($data_harvesting as $k => $row) {
              // if (is_array($row['keterangan'])) {
              $count = count($row['keterangan']);
              // }

              if ($row['type'] == '5' || $row['type'] == '14') {
                $bold = 'bold';
                $bg = '#CFF';
              } else {
                $bold = 'normal';
                $bg = '#fff';
              }
              if ($count == 0) {
            ?>
                <tr style="background-color:<?= $bg ?>;font-weight:<?= $bold ?>">
                  <td class="td1_est"><?= $k + 1 ?></td>
                  <?php if ($row['url'] != '') {
                  ?>
                    <td nowrap class="td2_est" style="vertical-align:middle;text-align:left;background-color:<?= $bg ?>;font-weight:<?= $bold ?>" colspan="<?= $cols ?>"><a target="_blank" href="<?= $row['url']  ?>"><?= $row['subject'] ?>
                      </a>
                    </td>
                  <?php
                  } else {
                  ?>
                    <td nowrap class="td2_est" style="vertical-align:middle;text-align:left;background-color:<?= $bg ?>;font-weight:<?= $bold ?>" colspan="<?= $cols ?>"><?= $row['subject'] ?></td>
                  <?php
                  }
                  ?>
                  <td class="td3_est" style="vertical-align:middle;text-align:center;background-color:<?= $bg ?>;font-weight:<?= $bold ?>"><?= $row['satuan'] ?></td>
                  <?php
                  foreach ($row['data_hi'] as $val) {

                    $region = $val['nama_region'];
                    if (substr($pu, 0, 3) == 'BGA' && (substr($region, 0, 3) == 'BGA' || substr($region, 0, 3) == 'MDO')) {
                      $bg_color = '#FFC';
                      $text_color = '#000';
                      $parents = $region;
                      $child = $region;
                    } elseif (substr($pu, 0, 3) == 'KAL' && (substr($region, 0, 3) == 'KAL' || substr($region, 0, 3) == 'REG')) {
                      $bg_color = '#FFC';
                      $text_color = '#000';
                      $parents = $region;
                      $child = $region;
                    } elseif (substr($pu, 0, 3) == 'RIA' && (substr($region, 0, 3) == 'RIA' || substr($region, 0, 3) == 'REG')) {
                      $bg_color = '#FFC';
                      $text_color = '#000';
                      $parents = $region;
                      $child = $region;
                    } elseif (substr($pu, 0, 3) == 'MDO' && substr($region, 0, 3) == 'MDO') {
                      $bg_color = '#CFF';
                      $text_color = '#000';
                      $parents = $region;
                      $child = $region;
                    } elseif (substr($pu, 0, 3) == 'MDO' && (substr($region, 0, 3) == 'MDO' || substr($region, 0, 3) == 'REG')) {
                      $bg_color = '#FFC';
                      $text_color = '#000';
                      $parents = $region;
                      $child = $region;
                    } elseif (substr($pu, 0, 3) == 'REG' && substr($region, 0, 3) == 'REG') {
                      $bg_color = '#CFF';
                      $text_color = '#000';
                      $parents = $region;
                      $child = $region;
                    } elseif (substr($pu, 0, 3) == 'REG' && (substr($region, 0, 3) == 'REG' || strlen($region) == '4')) {
                      $bg_color = '#FFC';
                      $text_color = '#000';
                      $parents = $region;
                      $child = $region;
                    } elseif (substr($pu, 3, 1) == 'E' && (strlen($region) == '4')) {
                      $bg_color = '#FFC';
                      $text_color = '#000';
                      $parents = $region;
                      $child = $region;
                    } else {
                      $bg_color = '';
                      $text_color = '';
                      $parents = '';
                    }

                  ?>
                    <td class="<?= $parents ? '' : $child ?>" style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ?>;color:<?= $text_color ?>;font-weight:<?= $bold ?>"><?= $val['hi'] == '0' || $val['hi'] == '0,00' ? '' : $val['hi'] ?></td>
                  <?php } ?>
                </tr>
              <?php } else {



              ?>
                <tr style="background-color:<?= $bg ?>;font-weight:<?= $bold ?>">
                  <td class="td1_comp" style="vertical-align:middle;text-align:left;background-color:<?= $bg ?>;font-weight:<?= $bold ?>" rowspan="<?= $count + 1 ?>"><?= $k + 1 ?></td>
                  <?php if ($row['url'] != '') {
                  ?>
                    <td nowrap class="td2_comp" style="vertical-align:middle;text-align:left;background-color:<?= $bg ?>;font-weight:<?= $bold ?>" rowspan="<?= $count + 1 ?>" colspan="<?= $cols ?>" nowrap><a target="_blank" href="<?= $row['url']  ?>"><?= $row['subject'] ?>
                      </a>
                    </td>
                  <?php
                  } else {
                  ?>
                    <td nowrap class="td2_comp" style="vertical-align:middle;text-align:left;background-color:<?= $bg ?>;font-weight:<?= $bold ?>" rowspan="<?= $count + 1 ?>" colspan="<?= $cols ?>" nowrap><?= $row['subject'] ?></td>
                  <?php
                  }

                  foreach ($row['keterangan'] as $row2) {

                  ?>
                <tr style="background-color:<?= $bg ?>;font-weight:<?= $bold ?>">
                  <?php if ($row2['type'] !== NULL) { ?>
                    <!-- <td class="td3_comp text-right" style="background-color:<?= $bg ?>"><?= $row2['ket'] ?></td> -->
                    <td class="text-center td3_comp" style="background-color:<?= $bg ?>"><?= $row2['satuan'] ?></td>
                    <?php }
                    if ($row2['type'] == 'hi') {
                      foreach ($row2['data_hi'] as $val) {
                        if ($row['type'] == '3' || $row['type'] == '12') {
                          if ($val['hi'] > 0) {
                            $color = '#F00';
                          } else {
                            $color = '#000';
                          }
                        } elseif ($row['type'] == '8') {
                          if ($val['hi'] < 0) {
                            $color = '#F00';
                          } else {
                            $color = '#000';
                          }
                        } else {
                          $color = '#000';
                        }
                        $region = $val['nama_region'];
                        if (substr($pu, 0, 3) == 'BGA' && (substr($region, 0, 3) == 'BGA' || substr($region, 0, 3) == 'MDO')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'KAL' && (substr($region, 0, 3) == 'KAL' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'RIA' && (substr($region, 0, 3) == 'RIA' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'MDO' && substr($region, 0, 3) == 'MDO') {
                          $bg_color = '#CFF';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'MDO' && (substr($region, 0, 3) == 'MDO' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'REG' && substr($region, 0, 3) == 'REG') {
                          $bg_color = '#CFF';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'REG' && (substr($region, 0, 3) == 'REG' || strlen($region) == '4')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 3, 1) == 'E' && (strlen($region) == '4')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } else {
                          $bg_color = '';
                          $text_color = '';
                          $parents = '';
                        }
                        if ($val['hi'] < 0) {
                          $text_color = 'red';
                        } else {
                          $text_color = $text_color;
                        }
                    ?>
                      <td class="<?= $parents ? '' : $child ?>" style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ?>;color:<?= $text_color ?>"><?= $val['hi'] == '0' || $val['hi'] == '0,00' ? '' : $val['hi'] ?></td>
                    <?php }
                    }
                    if ($row2['type'] == 'sdhi') {
                      foreach ($row2['data_sdhi'] as $val) {
                        if ($row['type'] == '3' || $row['type'] == '12') {
                          if ($val['sdhi'] > 0) {
                            $color = '#F00';
                          } else {
                            $color = '#000';
                          }
                        } elseif ($row['type'] == '8') {
                          if ($val['sdhi'] < 0) {
                            $color = '#F00';
                          } else {
                            $color = '#000';
                          }
                        } else {
                          $color = '#000';
                        }
                        $region = $val['nama_region'];
                        if (substr($pu, 0, 3) == 'BGA' && (substr($region, 0, 3) == 'BGA' || substr($region, 0, 3) == 'MDO')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'KAL' && (substr($region, 0, 3) == 'KAL' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'RIA' && (substr($region, 0, 3) == 'RIA' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'MDO' && substr($region, 0, 3) == 'MDO') {
                          $bg_color = '#CFF';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'MDO' && (substr($region, 0, 3) == 'MDO' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'REG' && substr($region, 0, 3) == 'REG') {
                          $bg_color = '#CFF';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'REG' && (substr($region, 0, 3) == 'REG' || strlen($region) == '4')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 3, 1) == 'E' && (strlen($region) == '4')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } else {
                          $bg_color = '';
                          $text_color = '';
                          $parents = '';
                        }
                    ?>
                      <td class="<?= $parents ? '' : $child ?>" style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ?>;color:<?= $text_color ?>"><?= $val['sdhi'] == '0' || $val['sdhi'] == '0,00' ? '' : $val['sdhi'] ?></td>
                    <?php }
                    }
                    if ($row2['type'] == 'sdbi') {
                      foreach ($row2['data_sdbi'] as $val) {
                        if ($row['type'] == '3' || $row['type'] == '12') {
                          if ($val['sdbi'] > 0) {
                            $color = '#F00';
                          } else {
                            $color = '#000';
                          }
                        } elseif ($row['type'] == '8') {
                          if ($val['sdbi'] < 0) {
                            $color = '#F00';
                          } else {
                            $color = '#000';
                          }
                        } else {
                          $color = '#000';
                        }
                        $region = $val['nama_region'];
                        if (substr($pu, 0, 3) == 'BGA' && (substr($region, 0, 3) == 'BGA' || substr($region, 0, 3) == 'MDO')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'KAL' && (substr($region, 0, 3) == 'KAL' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'RIA' && (substr($region, 0, 3) == 'RIA' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'MDO' && substr($region, 0, 3) == 'MDO') {
                          $bg_color = '#CFF';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'MDO' && (substr($region, 0, 3) == 'MDO' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'REG' && substr($region, 0, 3) == 'REG') {
                          $bg_color = '#CFF';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'REG' && (substr($region, 0, 3) == 'REG' || strlen($region) == '4')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 3, 1) == 'E' && (strlen($region) == '4')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } else {
                          $bg_color = '';
                          $text_color = '';
                          $parents = '';
                        }
                    ?>
                      <td class="<?= $parents ? '' : $child ?>" style="vertical-align:middle;text-align:right;background-color:<?= $bg_colr ?>;color:<?= $text_color ?>"><?= $val['sdbi'] == '0' || $val['sdbi'] == '0,00' ? '' : $val['sdbi'] ?></td>
                  <?php }
                    } ?>
                </tr>

          <?php
                  }
                }
              } ?>

          <tr class="fw-bold" style="border: 1px solid black">
            <td class="td" style="vertical-align:middle;text-align:left;background-color:#FFC" colspan="<?= $count_rows + 4 ?>">FFB QUALITY</td>
          </tr>
          <?php
          foreach ($data_quality as $k => $row) {
            $count = count($row['keterangan']);
            if ($row['type'] !== NULL) {

          ?>
              <!-- <tr class="fw-bold">
                <td class="fw-bold td1_comp" rowspan="<?= $count + 1 ?>"><?= $k + 1 ?></td> -->
              <!-- <td class="fw-bold td2_comp" style="vertical-align:middle;text-align:center;" rowspan="<?= $count + 1 ?>"><?= $row['ket'] ?></td> -->

              <?php foreach ($row['keterangan'] as $key => $row2) {

              ?>
                <tr>
                  <td class="td1_comp"><?= $key + 1 ?></td>
                  <td class="td2_comp" colspan="<?= $cols ?>" nowrap><a target="_blank" href="<?= $row2['url']  ?>"><?= $row2['name'] ?>
                    </a>
                  </td>
                  <td class="text-center td3_comp"><?= $row2['satuan'] ?></td>
                  <?php
                  if ($row['type'] == 'hi') {
                    if ($row2['type'] == 'ripe') {
                      foreach ($row2['ripe_hi'] as $val) {
                        $region = $val['nama_region'];
                        if (substr($pu, 0, 3) == 'BGA' && (substr($region, 0, 3) == 'BGA' || substr($region, 0, 3) == 'MDO')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'KAL' && (substr($region, 0, 3) == 'KAL' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'RIA' && (substr($region, 0, 3) == 'RIA' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'MDO' && substr($region, 0, 3) == 'MDO') {
                          $bg_color = '#CFF';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'MDO' && (substr($region, 0, 3) == 'MDO' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'REG' && substr($region, 0, 3) == 'REG') {
                          $bg_color = '#CFF';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'REG' && (substr($region, 0, 3) == 'REG' || strlen($region) == '4')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 3, 1) == 'E' && (strlen($region) == '4')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } else {
                          $bg_color = '';
                          $text_color = '';
                          $parents = '';
                        }

                        if ($val['ripe'] > $poor_ripe1 and $val['ripe'] <= $poor_ripe2) {
                          $color = '#FFF';
                          $bg_color = $merah;
                        } elseif ($val['ripe'] > $sati_ripe1 and $val['ripe'] <= $sati_ripe2) {
                          $color = '#000';
                          $bg_color = $lime;
                        } elseif ($val['ripe'] > $fair_ripe1 and $val['ripe'] <= $fair_ripe2) {
                          $color = '#000';
                          $bg_color = $kuning;
                        } elseif ($val['ripe'] > $good_ripe1 and $val['ripe'] <= $good_ripe2) {
                          $color = '#000';
                          $bg_color = $hijau;
                        } else {
                          $color = $text_color;
                          $bg_color = $bg_color;
                        }
                  ?>
                        <td class="<?= $parents ? '' : $child ?>" style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ?>;color:<?= $color ?>"><?= $val['ripe'] == 0 ? '' : number_format($val['ripe'], 2, ',', '.') ?></td>
                    <?php }
                    }
                    ?>
                    <?php
                    if ($row2['type'] == 'unripe') {
                      foreach ($row2['unripe_hi'] as $val) {
                        $region = $val['nama_region'];
                        if (substr($pu, 0, 3) == 'BGA' && (substr($region, 0, 3) == 'BGA' || substr($region, 0, 3) == 'MDO')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'KAL' && (substr($region, 0, 3) == 'KAL' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'RIA' && (substr($region, 0, 3) == 'RIA' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'MDO' && substr($region, 0, 3) == 'MDO') {
                          $bg_color = '#CFF';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'MDO' && (substr($region, 0, 3) == 'MDO' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'REG' && substr($region, 0, 3) == 'REG') {
                          $bg_color = '#CFF';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'REG' && (substr($region, 0, 3) == 'REG' || strlen($region) == '4')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 3, 1) == 'E' && (strlen($region) == '4')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } else {
                          $bg_color = '';
                          $text_color = '';
                          $parents = '';
                        }
                        if ($val['unripe'] > $poor_unripe1 and $val['unripe'] <= $poor_unripe2) {
                          $color = '#FFF';
                          $bg_color = $merah;
                        } elseif ($val['unripe'] > $sati_unripe1 and $val['unripe'] <= $sati_unripe2) {
                          $color = '#000';
                          $bg_color = $lime;
                        } elseif ($val['unripe'] > $fair_unripe1 and $val['unripe'] <= $fair_unripe2) {
                          $color = '#000';
                          $bg_color = $kuning;
                        } elseif ($val['unripe'] > $good_unripe1 and $val['unripe'] <= $good_unripe2) {
                          $color = '#000';
                          $bg_color = $hijau;
                        } else {
                          $color = $text_color;
                          $bg_color = $bg_color;
                        }
                    ?>
                        <td class="<?= $parents ? '' : $child ?>" style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ?>;color:<?= $color ?>"><?= $val['unripe'] == 0 ? '' : number_format($val['unripe'], 2, ',', '.') ?></td>
                    <?php }
                    }
                    ?>
                    <?php
                    if ($row2['type'] == 'loose') {
                      foreach ($row2['loose_hi'] as $val) {
                        $region = $val['nama_region'];
                        if (substr($pu, 0, 3) == 'BGA' && (substr($region, 0, 3) == 'BGA' || substr($region, 0, 3) == 'MDO')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'KAL' && (substr($region, 0, 3) == 'KAL' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'RIA' && (substr($region, 0, 3) == 'RIA' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'MDO' && substr($region, 0, 3) == 'MDO') {
                          $bg_color = '#CFF';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'MDO' && (substr($region, 0, 3) == 'MDO' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'REG' && substr($region, 0, 3) == 'REG') {
                          $bg_color = '#CFF';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'REG' && (substr($region, 0, 3) == 'REG' || strlen($region) == '4')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 3, 1) == 'E' && (strlen($region) == '4')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } else {
                          $bg_color = '';
                          $text_color = '';
                          $parents = '';
                        }
                        if ($val['loose'] > $poor_brondol1 and $val['loose'] <= $poor_brondol2) {
                          $color = '#FFF';
                          $bg_color = $merah;
                        } elseif ($val['loose'] > $sati_brondol1 and $val['loose'] <= $sati_brondol2) {
                          $color = '#000';
                          $bg_color = $lime;
                        } elseif ($val['loose'] > $fair_brondol1 and $val['loose'] <= $fair_brondol2) {
                          $color = '#000';
                          $bg_color = $kuning;
                        } elseif ($val['loose'] > $good_brondol1 and $val['loose'] <= $good_brondol2) {
                          $color = '#000';
                          $bg_color = $hijau;
                        } else {
                          $color = $text_color;
                          $bg_color = $bg_color;
                        }
                    ?>
                        <td class="<?= $parents ? '' : $child ?>" style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ?>;color:<?= $color ?>"><?= $val['loose'] == 0 ? '' : number_format($val['loose'], 2, ',', '.') ?></td>
                    <?php }
                    }
                    ?>

                    <?php
                    if ($row2['type'] == 'kont') {
                      foreach ($row2['kont_hi'] as $val) {
                        $region = $val['nama_region'];
                        if (substr($pu, 0, 3) == 'BGA' && (substr($region, 0, 3) == 'BGA' || substr($region, 0, 3) == 'MDO')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'KAL' && (substr($region, 0, 3) == 'KAL' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'RIA' && (substr($region, 0, 3) == 'RIA' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'MDO' && substr($region, 0, 3) == 'MDO') {
                          $bg_color = '#CFF';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'MDO' && (substr($region, 0, 3) == 'MDO' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'REG' && substr($region, 0, 3) == 'REG') {
                          $bg_color = '#CFF';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'REG' && (substr($region, 0, 3) == 'REG' || strlen($region) == '4')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 3, 1) == 'E' && (strlen($region) == '4')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } else {
                          $bg_color = '';
                          $text_color = '';
                          $parents = '';
                        }
                        if ($val['kont'] > $poor_kontaminasi1 and $val['kont'] <= $poor_kontaminasi2) {
                          $color = '#FFF';
                          $bg_color = $merah;
                        } elseif ($val['kont'] > $sati_kontaminasi1 and $val['kont'] <= $sati_kontaminasi2) {
                          $color = '#000';
                          $bg_color = $lime;
                        } elseif ($val['kont'] > $fair_kontaminasi1 and $val['kont'] <= $fair_kontaminasi2) {
                          $color = '#000';
                          $bg_color = $kuning;
                        } elseif ($val['kont'] > $good_kontaminasi1 and $val['kont'] <= $good_kontaminasi2) {
                          $color = '#000';
                          $bg_color = $hijau;
                        } else {
                          $color = $text_color;
                          $bg_color = $bg_color;
                        }
                    ?>
                        <td class="<?= $parents ? '' : $child ?>" style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ?>;color:<?= $color ?>"><?= $val['kont'] == 0 ? '' : number_format($val['kont'], 2, ',', '.') ?></td>
                      <?php }
                    }
                  } elseif ($row['type'] == 'sdhi') {

                    if ($row2['type'] == 'ripe') {
                      foreach ($row2['ripe_sdhi'] as $val) {
                        $region = $val['nama_region'];
                        if (substr($pu, 0, 3) == 'BGA' && (substr($region, 0, 3) == 'BGA' || substr($region, 0, 3) == 'MDO')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'KAL' && (substr($region, 0, 3) == 'KAL' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'RIA' && (substr($region, 0, 3) == 'RIA' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'MDO' && substr($region, 0, 3) == 'MDO') {
                          $bg_color = '#CFF';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'MDO' && (substr($region, 0, 3) == 'MDO' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'REG' && substr($region, 0, 3) == 'REG') {
                          $bg_color = '#CFF';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'REG' && (substr($region, 0, 3) == 'REG' || strlen($region) == '4')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 3, 1) == 'E' && (strlen($region) == '4')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } else {
                          $bg_color = '';
                          $text_color = '';
                          $parents = '';
                        }
                        if ($val['ripe'] > $poor_ripe1 and $val['ripe'] <= $poor_ripe2) {
                          $color = '#FFF';
                          $bg_color = $merah;
                        } elseif ($val['ripe'] > $sati_ripe1 and $val['ripe'] <= $sati_ripe2) {
                          $color = '#000';
                          $bg_color = $lime;
                        } elseif ($val['ripe'] > $fair_ripe1 and $val['ripe'] <= $fair_ripe2) {
                          $color = '#000';
                          $bg_color = $kuning;
                        } elseif ($val['ripe'] > $good_ripe1 and $val['ripe'] <= $good_ripe2) {
                          $color = '#000';
                          $bg_color = $hijau;
                        } else {
                          $color = $text_color;
                          $bg_color = $bg_color;
                        }
                      ?>
                        <td class="<?= $parents ? '' : $child ?>" style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ?>;color:<?= $color ?>"><?= $val['ripe'] == 0 ? '' : number_format($val['ripe'], 2, ',', '.') ?></td>
                      <?php }
                    }
                    if ($row2['type'] == 'unripe') {
                      foreach ($row2['unripe_sdhi'] as $val) {
                        $region = $val['nama_region'];
                        if (substr($pu, 0, 3) == 'BGA' && (substr($region, 0, 3) == 'BGA' || substr($region, 0, 3) == 'MDO')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'KAL' && (substr($region, 0, 3) == 'KAL' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'RIA' && (substr($region, 0, 3) == 'RIA' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'MDO' && substr($region, 0, 3) == 'MDO') {
                          $bg_color = '#CFF';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'MDO' && (substr($region, 0, 3) == 'MDO' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'REG' && substr($region, 0, 3) == 'REG') {
                          $bg_color = '#CFF';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'REG' && (substr($region, 0, 3) == 'REG' || strlen($region) == '4')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 3, 1) == 'E' && (strlen($region) == '4')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } else {
                          $bg_color = '';
                          $text_color = '';
                          $parents = '';
                        }
                        if ($val['unripe'] > $poor_unripe1 and $val['unripe'] <= $poor_unripe2) {
                          $color = '#FFF';
                          $bg_color = $merah;
                        } elseif ($val['unripe'] > $sati_unripe1 and $val['unripe'] <= $sati_unripe2) {
                          $color = '#000';
                          $bg_color = $lime;
                        } elseif ($val['unripe'] > $fair_unripe1 and $val['unripe'] <= $fair_unripe2) {
                          $color = '#000';
                          $bg_color = $kuning;
                        } elseif ($val['unripe'] > $good_unripe1 and $val['unripe'] <= $good_unripe2) {
                          $color = '#000';
                          $bg_color = $hijau;
                        } else {
                          $color = $text_color;
                          $bg_color = $bg_color;
                        }
                      ?>
                        <td class="<?= $parents ? '' : $child ?>" style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ?>;color:<?= $color ?>"><?= $val['unripe'] == 0 ? '' : number_format($val['unripe'], 2, ',', '.') ?></td>
                      <?php }
                    }
                    if ($row2['type'] == 'loose') {
                      foreach ($row2['loose_sdhi'] as $val) {
                        $region = $val['nama_region'];
                        if (substr($pu, 0, 3) == 'BGA' && (substr($region, 0, 3) == 'BGA' || substr($region, 0, 3) == 'MDO')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'KAL' && (substr($region, 0, 3) == 'KAL' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'RIA' && (substr($region, 0, 3) == 'RIA' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'MDO' && substr($region, 0, 3) == 'MDO') {
                          $bg_color = '#CFF';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'MDO' && (substr($region, 0, 3) == 'MDO' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'REG' && substr($region, 0, 3) == 'REG') {
                          $bg_color = '#CFF';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'REG' && (substr($region, 0, 3) == 'REG' || strlen($region) == '4')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 3, 1) == 'E' && (strlen($region) == '4')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } else {
                          $bg_color = '';
                          $text_color = '';
                          $parents = '';
                        }
                        if ($val['loose'] > $poor_brondol1 and $val['loose'] <= $poor_brondol2) {
                          $color = '#FFF';
                          $bg_color = $merah;
                        } elseif ($val['loose'] > $sati_brondol1 and $val['loose'] <= $sati_brondol2) {
                          $color = '#000';
                          $bg_color = $lime;
                        } elseif ($val['loose'] > $fair_brondol1 and $val['loose'] <= $fair_brondol2) {
                          $color = '#000';
                          $bg_color = $kuning;
                        } elseif ($val['loose'] > $good_brondol1 and $val['loose'] <= $good_brondol2) {
                          $color = '#000';
                          $bg_color = $hijau;
                        } else {
                          $color = $text_color;
                          $bg_color = $bg_color;
                        }
                      ?>
                        <td class="<?= $parents ? '' : $child ?>" style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ?>;color:<?= $color ?>"><?= $val['loose'] == 0 ? '' : number_format($val['loose'], 2, ',', '.') ?></td>
                      <?php }
                    }
                    if ($row2['type'] == 'kont') {
                      foreach ($row2['kont_sdhi'] as $val) {
                        $region = $val['nama_region'];
                        if (substr($pu, 0, 3) == 'BGA' && (substr($region, 0, 3) == 'BGA' || substr($region, 0, 3) == 'MDO')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'KAL' && (substr($region, 0, 3) == 'KAL' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'RIA' && (substr($region, 0, 3) == 'RIA' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'MDO' && substr($region, 0, 3) == 'MDO') {
                          $bg_color = '#CFF';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'MDO' && (substr($region, 0, 3) == 'MDO' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'REG' && substr($region, 0, 3) == 'REG') {
                          $bg_color = '#CFF';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'REG' && (substr($region, 0, 3) == 'REG' || strlen($region) == '4')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 3, 1) == 'E' && (strlen($region) == '4')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } else {
                          $bg_color = '';
                          $text_color = '';
                          $parents = '';
                        }
                        if ($val['kont'] > $poor_kontaminasi1 and $val['kont'] <= $poor_kontaminasi2) {
                          $color = '#FFF';
                          $bg_color = $merah;
                        } elseif ($val['kont'] > $sati_kontaminasi1 and $val['kont'] <= $sati_kontaminasi2) {
                          $color = '#000';
                          $bg_color = $lime;
                        } elseif ($val['kont'] > $fair_kontaminasi1 and $val['kont'] <= $fair_kontaminasi2) {
                          $color = '#000';
                          $bg_color = $kuning;
                        } elseif ($val['kont'] > $good_kontaminasi1 and $val['kont'] <= $good_kontaminasi2) {
                          $color = '#000';
                          $bg_color = $hijau;
                        } else {
                          $color = $text_color;
                          $bg_color = $bg_color;
                        }
                      ?>
                        <td class="<?= $parents ? '' : $child ?>" style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ?>;color:<?= $color ?>"><?= $val['kont'] == 0 ? '' : number_format($val['kont'], 2, ',', '.') ?></td>
                      <?php }
                    }
                  } elseif ($row['type'] == 'sdbi') {

                    if ($row2['type'] == 'ripe') {
                      foreach ($row2['ripe_sdbi'] as $val) {
                        $region = $val['nama_region'];
                        if (substr($pu, 0, 3) == 'BGA' && (substr($region, 0, 3) == 'BGA' || substr($region, 0, 3) == 'MDO')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'KAL' && (substr($region, 0, 3) == 'KAL' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'RIA' && (substr($region, 0, 3) == 'RIA' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'MDO' && substr($region, 0, 3) == 'MDO') {
                          $bg_color = '#CFF';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'MDO' && (substr($region, 0, 3) == 'MDO' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'REG' && substr($region, 0, 3) == 'REG') {
                          $bg_color = '#CFF';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'REG' && (substr($region, 0, 3) == 'REG' || strlen($region) == '4')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 3, 1) == 'E' && (strlen($region) == '4')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } else {
                          $bg_color = '';
                          $text_color = '';
                          $parents = '';
                        }
                        if ($val['ripe'] > $poor_ripe1 and $val['ripe'] <= $poor_ripe2) {
                          $color = '#FFF';
                          $bg_color = $merah;
                        } elseif ($val['ripe'] > $sati_ripe1 and $val['ripe'] <= $sati_ripe2) {
                          $color = '#000';
                          $bg_color = $lime;
                        } elseif ($val['ripe'] > $fair_ripe1 and $val['ripe'] <= $fair_ripe2) {
                          $color = '#000';
                          $bg_color = $kuning;
                        } elseif ($val['ripe'] > $good_ripe1 and $val['ripe'] <= $good_ripe2) {
                          $color = '#000';
                          $bg_color = $hijau;
                        } else {
                          $color = $text_color;
                          $bg_color = $bg_color;
                        }
                      ?>
                        <td class="<?= $parents ? '' : $child ?>" style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ?>;color:<?= $color ?>"><?= $val['ripe'] == 0 ? '' : number_format($val['ripe'], 2, ',', '.') ?></td>
                      <?php }
                    }
                    if ($row2['type'] == 'unripe') {
                      foreach ($row2['unripe_sdbi'] as $val) {
                        $region = $val['nama_region'];
                        if (substr($pu, 0, 3) == 'BGA' && (substr($region, 0, 3) == 'BGA' || substr($region, 0, 3) == 'MDO')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'KAL' && (substr($region, 0, 3) == 'KAL' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'RIA' && (substr($region, 0, 3) == 'RIA' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'MDO' && substr($region, 0, 3) == 'MDO') {
                          $bg_color = '#CFF';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'MDO' && (substr($region, 0, 3) == 'MDO' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'REG' && substr($region, 0, 3) == 'REG') {
                          $bg_color = '#CFF';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'REG' && (substr($region, 0, 3) == 'REG' || strlen($region) == '4')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 3, 1) == 'E' && (strlen($region) == '4')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } else {
                          $bg_color = '';
                          $text_color = '';
                          $parents = '';
                        }
                        if ($val['unripe'] > $poor_unripe1 and $val['unripe'] <= $poor_unripe2) {
                          $color = '#FFF';
                          $bg_color = $merah;
                        } elseif ($val['unripe'] > $sati_unripe1 and $val['unripe'] <= $sati_unripe2) {
                          $color = '#000';
                          $bg_color = $lime;
                        } elseif ($val['unripe'] > $fair_unripe1 and $val['unripe'] <= $fair_unripe2) {
                          $color = '#000';
                          $bg_color = $kuning;
                        } elseif ($val['unripe'] > $good_unripe1 and $val['unripe'] <= $good_unripe2) {
                          $color = '#000';
                          $bg_color = $hijau;
                        } else {
                          $color = $text_color;
                          $bg_color = $bg_color;
                        }
                      ?>
                        <td class="<?= $parents ? '' : $child ?>" style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ?>;color:<?= $color ?>"><?= $val['unripe'] == 0 ? '' : number_format($val['unripe'], 2, ',', '.') ?></td>
                      <?php }
                    }
                    if ($row2['type'] == 'loose') {
                      foreach ($row2['loose_sdbi'] as $val) {
                        $region = $val['nama_region'];
                        if (substr($pu, 0, 3) == 'BGA' && (substr($region, 0, 3) == 'BGA' || substr($region, 0, 3) == 'MDO')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'KAL' && (substr($region, 0, 3) == 'KAL' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'RIA' && (substr($region, 0, 3) == 'RIA' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'MDO' && substr($region, 0, 3) == 'MDO') {
                          $bg_color = '#CFF';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'MDO' && (substr($region, 0, 3) == 'MDO' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'REG' && substr($region, 0, 3) == 'REG') {
                          $bg_color = '#CFF';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'REG' && (substr($region, 0, 3) == 'REG' || strlen($region) == '4')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 3, 1) == 'E' && (strlen($region) == '4')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } else {
                          $bg_color = '';
                          $text_color = '';
                          $parents = '';
                        }
                        if ($val['loose'] > $poor_brondol1 and $val['loose'] <= $poor_brondol2) {
                          $color = '#FFF';
                          $bg_color = $merah;
                        } elseif ($val['loose'] > $sati_brondol1 and $val['loose'] <= $sati_brondol2) {
                          $color = '#000';
                          $bg_color = $lime;
                        } elseif ($val['loose'] > $fair_brondol1 and $val['loose'] <= $fair_brondol2) {
                          $color = '#000';
                          $bg_color = $kuning;
                        } elseif ($val['loose'] > $good_brondol1 and $val['loose'] <= $good_brondol2) {
                          $color = '#000';
                          $bg_color = $hijau;
                        } else {
                          $color = $text_color;
                          $bg_color = $bg_color;
                        }
                      ?>
                        <td class="<?= $parents ? '' : $child ?>" style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ?>;color:<?= $color ?>"><?= $val['loose'] == 0 ? '' : number_format($val['loose'], 2, ',', '.') ?></td>
                      <?php }
                    }
                    if ($row2['type'] == 'kont') {
                      foreach ($row2['kont_sdbi'] as $val) {
                        $region = $val['nama_region'];
                        if (substr($pu, 0, 3) == 'BGA' && (substr($region, 0, 3) == 'BGA' || substr($region, 0, 3) == 'MDO')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'KAL' && (substr($region, 0, 3) == 'KAL' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'RIA' && (substr($region, 0, 3) == 'RIA' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'MDO' && substr($region, 0, 3) == 'MDO') {
                          $bg_color = '#CFF';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'MDO' && (substr($region, 0, 3) == 'MDO' || substr($region, 0, 3) == 'REG')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'REG' && substr($region, 0, 3) == 'REG') {
                          $bg_color = '#CFF';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 0, 3) == 'REG' && (substr($region, 0, 3) == 'REG' || strlen($region) == '4')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } elseif (substr($pu, 3, 1) == 'E' && (strlen($region) == '4')) {
                          $bg_color = '#FFC';
                          $text_color = '#000';
                          $parents = $region;
                          $child = $region;
                        } else {
                          $bg_color = '';
                          $text_color = '';
                          $parents = '';
                        }
                        if ($val['kont'] > $poor_kontaminasi1 and $val['kont'] <= $poor_kontaminasi2) {
                          $color = '#FFF';
                          $bg_color = $merah;
                        } elseif ($val['kont'] > $sati_kontaminasi1 and $val['kont'] <= $sati_kontaminasi2) {
                          $color = '#000';
                          $bg_color = $lime;
                        } elseif ($val['kont'] > $fair_kontaminasi1 and $val['kont'] <= $fair_kontaminasi2) {
                          $color = '#000';
                          $bg_color = $kuning;
                        } elseif ($val['kont'] > $good_kontaminasi1 and $val['kont'] <= $good_kontaminasi2) {
                          $color = '#000';
                          $bg_color = $hijau;
                        } else {
                          $color = $text_color;
                          $bg_color = $bg_color;
                        }
                      ?>
                        <td class="<?= $parents ? '' : $child ?>" style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ?>;color:<?= $color ?>"><?= $val['kont'] == 0 ? '' : number_format($val['kont'], 2, ',', '.') ?></td>
                  <?php }
                    }
                  }
                  ?>


                </tr>
              <?php } ?>
              <!-- </tr> -->
          <?php
            }
          } ?>


            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
  function group(id) {
    var colspan = $('#' + id).val()
    console.log('colspan', colspan);
    var newColspan = $('#' + id).attr('colspan')
    if (newColspan == '') {
      $('#' + id).attr('colspan', colspan)
      $('.' + id).show()
    } else {
      $('#' + id).attr('colspan', '')
      $('.' + id).hide()
    }
  }
</script>
<script>
  const tableContainer = document.querySelector('.table-responsive');
  const dataTable = document.getElementById('example');
  const tableHead = dataTable.querySelector('thead');
  console.log(tableContainer)
  tableContainer.addEventListener('scroll', () => {
    const scrollTop = tableContainer.scrollTop;
    console.log(scrollTop)
    if (scrollTop > 0) {
      tableHead.classList.add('fixed-header');
    } else {
      tableHead.classList.remove('fixed-header');
    }
  });
</script>
<script>
  function handleResize() {

    var type = $('.nav-item .gradient2').attr('id');
    console.log('TYPE', type);
    if (type == 'sdbi') {
      const col1 = document.querySelector('.subject').offsetWidth;
      const col2 = document.querySelector('.sat').offsetWidth;
      const td1_est = document.querySelector('.td1_est').offsetWidth;
      const td2_est = document.querySelector('.td2_est').offsetWidth;
      const td3_est = document.querySelector('.td3_est').offsetWidth;
      const td1_x = document.querySelector('.td1_x').offsetWidth;
      const td2_x = document.querySelector('.td2_x').offsetWidth;
      const td3_x = document.querySelector('.td3_x').offsetWidth;
      const td4_x = document.querySelector('.td4_x').offsetWidth;
      const td1_comp = document.querySelector('.td1_comp').offsetWidth;
      const td2_comp = document.querySelector('.td2_comp').offsetWidth;
      const td3_comp = document.querySelector('.td3_comp').offsetWidth;

      document.documentElement.style.setProperty('--col1-width', `${col1}px`);
      document.documentElement.style.setProperty('--col2-width', `${col2}px`);
      document.documentElement.style.setProperty('--td1_x-width', `${td1_x}px`);
      document.documentElement.style.setProperty('--td2_x-width', `${td2_x}px`);
      document.documentElement.style.setProperty('--td3_x-width', `${td3_x}px`);
      document.documentElement.style.setProperty('--td4_x-width', `${td4_x}px`);
      document.documentElement.style.setProperty('--td1_est-width', `${td1_est}px`);
      document.documentElement.style.setProperty('--td2_est-width', `${td2_est}px`);
      document.documentElement.style.setProperty('--td3_est-width', `${td3_est}px`);
      document.documentElement.style.setProperty('--td1_comp-width', `${td1_comp}px`);
      document.documentElement.style.setProperty('--td2_comp-width', `${td2_comp}px`);
      document.documentElement.style.setProperty('--td3_comp-width', `${td3_comp}px`);
    } else {
      const col1 = document.querySelector('.subject').offsetWidth;
      const col2 = document.querySelector('.sat').offsetWidth;
      const td1_est = document.querySelector('.td1_est').offsetWidth;
      const td2_est = document.querySelector('.td2_est').offsetWidth;
      const td3_est = document.querySelector('.td3_est').offsetWidth;
      const td1_comp = document.querySelector('.td1_comp').offsetWidth;
      const td2_comp = document.querySelector('.td2_comp').offsetWidth;
      const td3_comp = document.querySelector('.td3_comp').offsetWidth;

      document.documentElement.style.setProperty('--col1-width', `${col1}px`);
      document.documentElement.style.setProperty('--col2-width', `${col2}px`);
      document.documentElement.style.setProperty('--td1_est-width', `${td1_est}px`);
      document.documentElement.style.setProperty('--td2_est-width', `${td2_est}px`);
      document.documentElement.style.setProperty('--td3_est-width', `${td3_est}px`);
      document.documentElement.style.setProperty('--td1_comp-width', `${td1_comp}px`);
      document.documentElement.style.setProperty('--td2_comp-width', `${td2_comp}px`);
      document.documentElement.style.setProperty('--td3_comp-width', `${td3_comp}px`);
    }




  }

  $(document).ready(handleResize);
  $(window).resize(handleResize);
</script>