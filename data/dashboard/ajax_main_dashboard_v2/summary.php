<?php
include '../../conn.php';
include '../../fungsi.php';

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
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='ESTATE')  ");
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
if ($pi == '') {
  $pi = date("d-m-Y", strtotime("-1 days", $time_sekarang));
} else {
  $pi = date("d-m-Y", strtotime($pi));
}
if ($pl == '') {
  $pl = date("d-m-Y", strtotime("-2 days", $time_sekarang));
} else {
  $pl = date("d-m-Y", strtotime($pl));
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
  $bg1 = 'b2';
  $bg2 = 'b3';
  $bg3 = 'b4';
  $bg4 = 'b5';
  $bg5 = 'b6';
} elseif ($bln1 == '7') {
  $bg1 = 'b3';
  $bg2 = 'b4';
  $bg3 = 'b5';
  $bg4 = 'b6';
  $bg5 = 'b7';
} elseif ($bln1 == '8') {
  $bg1 = 'b4';
  $bg2 = 'b5';
  $bg3 = 'b6';
  $bg4 = 'b7';
  $bg5 = 'b8';
} elseif ($bln1 == '9') {
  $bg1 = 'b5';
  $bg2 = 'b6';
  $bg3 = 'b7';
  $bg4 = 'b8';
  $bg5 = 'b9';
} elseif ($bln1 == '10') {
  $bg1 = 'b6';
  $bg2 = 'b7';
  $bg3 = 'b8';
  $bg4 = 'b9';
  $bg5 = 'b10';
} elseif ($bln1 == '11') {
  $bg1 = 'b7';
  $bg2 = 'b8';
  $bg3 = 'b9';
  $bg4 = 'b10';
  $bg5 = 'b11';
} elseif ($bln1 == '12') {
  $bg1 = 'b8';
  $bg2 = 'b9';
  $bg3 = 'b10';
  $bg4 = 'b11';
  $bg5 = 'b12';
}
?>
<?php $bb = array('JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGT', 'SEP', 'OKT', 'NOV', 'DES'); ?>

<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-body">
        <div class="table-responsive">
          <!--<table id="example" class="table table-hover table-bordered" width="100%"> -->
          <table id="example" class="table-hover table-bordered" width="100%">
            <?php
            // if ($w0 < 7) {
            //   $col = $w0;
            // } else {
            //   $col = 7;
            // }
            ?>
            <thead class="bg-primary">
              <tr class="text-white">
                <th class="text-white bg-primary subject" rowspan="2" colspan="2" style="width: 200px;">SUBJECT</th>
                <th class="text-white bg-primary sat" rowspan="2">SAT</th>
                <th style="vertical-align:middle;text-align:center" colspan="4">HISTORIS BULANAN</th>
                <th style="vertical-align:middle;text-align:center" colspan="7">AKTUAL PRODUKSI HARIAN BULAN INI</th>
                <th style="vertical-align:middle;text-align:center" rowspan="2">VAR</th>
                <th style="vertical-align:middle;text-align:center" rowspan="2">HI-HL</th>
                <!-- <th style="vertical-align:middle;text-align:center" rowspan="2">RATA2<br>HARIAN</th> -->
                <th style="vertical-align:middle;text-align:center" rowspan="2">SDHI</th>
                <th style="vertical-align:middle;text-align:center" rowspan="2">SDBI</th>
              <tr class="text-white" style="border: 1px solid black">
                <th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg1) - 1] ?></th>
                <th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg2) - 1] ?></th>
                <th style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg3) - 1] ?></th>
                <th style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg4) - 1] ?></th>
                <?php
                if ($w0 <= 7) {
                  $wa = 1;
                  $wb = 7;
                } else {
                  $wa = $w0 - 6;
                  $wb = $w0;
                }
                for ($ms = $wa; $ms <= $wb; $ms++) {
                  $hari = $thn1 . '-' . $bln1 . '-' . $ms;
                  $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");
                  while ($fr = mysqli_fetch_array($fr0)) {
                    $ml = $fr['ket'];
                  }
                  if ($ml == 'M' or $ml == 'L') {
                    $tm = '#F00';
                    $tm2 = '#FFF';
                  } else {
                    $tm = '#FFF';
                    $tm2 = '#FFF';
                  }
                  echo '<th class="bg-primary" style="vertical-align:middle;color:' . $tm . ';background:' . $tm2 . ';text-align:center">' . hari($hari) . '<br><strong>' . $ms . '</strong></th>';
                } ?>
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

              $thn2 = $thn1 - 1;
              $url_produksi = 'produksi_tbs_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
              $subject1 = [
                ['type' => '1', 'url' => $url_produksi . 'tbl_prod_int', 'subject' => 'Aktual Produksi ' . $thn2, 'sat' => 'Ton'],
                ['type' => '2', 'url' => $url_produksi . 'tbl_prod_int', 'subject' => 'Aktual Produksi ' . $thn1, 'sat' => 'Ton'],
                ['type' => '3', 'url' => $url_produksi . 'tbl_prod_vs_sensus', 'subject' => 'Sensus ' . str_replace('C', 'C ', $sbbc), 'sat' => 'Ton'],
                ['type' => '4', 'url' => $url_produksi . 'tbl_prod_int', 'subject' => 'Budget Produksi ' . $thn1, 'sat' => 'Ton'],
                ['type' => '5', 'subject' => 'Pencapaian Sensus', 'sat' => '%'],
                ['type' => '6', 'subject' => 'Pencapaian Budget', 'sat' => '%'],
                ['type' => '7', 'subject' => 'Produksi ' . $thn1 . ' vs ' . $thn2, 'sat' => '%'],
              ];
              // if ($bg1 == $bi) {
              //   $bg1 = 'b0';
              //   $bg2 = 'b0';
              //   $bg3 = 'b0';
              //   $bg4 = 'b0';
              // } elseif ($bg2 == $bi) {
              //   $bg1 = $bg1;
              //   $bg2 = 'b0';
              //   $bg3 = 'b0';
              //   $bg4 = 'b0';
              // } elseif ($bg3 == $bi) {
              //   $bg1 = $bg1;
              //   $bg2 = $bg2;
              //   $bg3 = 'b0';
              //   $bg4 = 'b0';
              // } elseif ($bg4 == $bi) {
              //   $bg1 = $bg1;
              //   $bg2 = $bg2;
              //   $bg3 = $bg3;
              //   $bg4 = 'b0';
              // }

              $ac2022 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian WHERE tahun='$thn2' and periode=$bln1 and ket='Aktual' and id_detail='PRDT' ");
              $ac2022_bln = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_bulanan WHERE tahun='$thn2' and ket='Aktual' and id_detail='PRDT' ");
              $ac2023 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian WHERE tahun='$thn1' and periode=$bln1 and ket='Aktual' and id_detail='PRDT' ");
              $ac2023_bln = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_bulanan WHERE tahun='$thn1' and ket='Aktual' and id_detail='PRDT' ");
              $prdt = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$thn1' and ket='Aktual' and id_detail='PRDT' ");


              $bg = mysqli_query($conn, "SELECT * FROM db_produksi_budget_harian WHERE tahun='$thn1' and periode='$bln1' and ket='Budget' and id_detail='PRDT' ");
              $bg_bln = mysqli_query($conn, "SELECT * FROM db_produksi_budget_bulanan WHERE tahun='$thn1' and ket='Budget' and id_detail='PRDT' ");
              $sensus_bln = mysqli_query($conn, "SELECT * FROM db_produksi_budget_bulanan WHERE tahun='$thn1' and ket='Sensus' and id_detail='PRST' ");
              $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' ");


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
                if ($val['type'] == '5' || $val['type'] == '6') {
                  foreach ($fr0 as $r) {
                    if (substr($w0, 0, 1) == 0) {
                      $x = substr($w0, 1);
                    } else {
                      $x = $w0;
                    }
                    if (substr($w1, 0, 1) == 0) {
                      $y = substr($w1, 1);
                    } else {
                      $y = $w1;
                    }

                    if ($r['tgl'] == $x && ($r['ket'] == 'M' || $r['ket'] == 'L')) {
                      $tgl1 = $r['tgl'] - 1;
                      $tgl2 = $r['tgl'] - 2;
                      $ptg1 = 'tgl' . $tgl1;
                      $ptg2 = 'tgl' . $tgl2;
                    } elseif ($r['tgl'] == $y && ($r['ket'] == 'M' || $r['ket'] == 'L')) {
                      $tgl1 = $r['tgl'] + 1;
                      $tgl2 = $r['tgl'] - 1;
                      $ptg1 = 'tgl' . $tgl1;
                      $ptg2 = 'tgl' . $tgl2;
                    }
                  }
                } else {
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
                }

                if ($w0 <= 7) {
                  $wa = 1;
                  $wb = 7;
                } else {
                  $wa = $w0 - 6;
                  $wb = $w0;
                }

                $wb2 = $wb - 1;

                for ($ms = $wa; $ms <= $wb; $ms++) {
                  foreach ($fr0 as $r) {
                    if ($r['tgl'] == $ms) {
                      $ket_tgl = $r['ket'];
                    }
                  }

                  $tg = 'tgl' . $ms;
                  if ($ms == 1) {
                    $m = 1;
                  } else {
                    $m = $ms - 1;
                  }

                  $tg2 = 'tgl' . $m;

                  if ($val['type'] == '1') {
                    $hi = get_sum_hi($tg, $ac2022, $pu);
                    $hl = get_sum_hi($tg2, $ac2022, $pu);

                    $data_production[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.')];
                  } elseif ($val['type'] == '2') {
                    $hi = get_sum_hi($tg, $ac2023, $pu);
                    $hl = get_sum_hi($tg2, $ac2023, $pu);

                    $data_production[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.')];
                  } elseif ($val['type'] == '3') {
                    $tg_sensus = bbc($bln1, $sensus_bln, $pu);
                    $hi = $tg_sensus / $hke;
                    if ($ket_tgl == '') {
                      $data_production[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.')];
                    } else {
                      $data_production[$key]['data_tgl'][] = [];
                    }
                  } elseif ($val['type'] == '4') {
                    $budget = get_sum_hi($tg, $bg, $pu);
                    if ($budget == 0) {
                      $hi = get_sum_hi($tg2, $bg, $pu);
                    } else {
                      $hi = $budget;
                    }
                    if ($ket_tgl == '') {
                      $data_production[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.')];
                    } else {
                      $data_production[$key]['data_tgl'][] = ['hi' => 'inf'];
                    }
                  } elseif ($val['type'] == '5') {
                    $tg_sensus = bbc($bln1, $sensus_bln, $pu);
                    $sensus_hi = $tg_sensus / $hke;
                    $actual = get_sum_hi($tg, $ac2023, $pu);
                    $actual2 = get_sum_hi($tg2, $ac2023, $pu);
                    if ($actual == 0 || $sensus_hi == 0) {
                      $hi = '';
                    } else {
                      $hi = ($actual / $sensus_hi) * 100;
                    }
                    if ($actual2 == 0 || $sensus_hi == 0) {
                      $hl = '';
                    } else {
                      $hl = ($actual2 / $sensus_hi) * 100;
                    }


                    if ($ket_tgl == '') {
                      $data_production[$key]['data_tgl'][] = ['hi' => number_format($hi, 2, ',', '.'), 'hl' => number_format($hl, 2, ',', '.')];
                    } else {
                      $data_production[$key]['data_tgl'][] = ['hi' => 'inf'];
                    }
                  } elseif ($val['type'] == '6') {
                    $budget = get_sum_hi($tg, $bg, $pu);
                    if ($budget == 0) {
                      $budget_hi = get_sum_hi($tg2, $bg, $pu);
                    } else {
                      $budget_hi = $budget;
                    }

                    $actual = get_sum_hi($tg, $ac2023, $pu);
                    $actual2 = get_sum_hi($tg2, $ac2023, $pu);
                    if ($actual == 0 || $budget_hi == 0) {
                      $hi = '';
                    } else {
                      $hi = ($actual / $budget_hi) * 100;
                    }
                    if ($actual2 == 0 || $budget_hi == 0) {
                      $hl = '';
                    } else {
                      $hl = ($actual2 / $budget_hi) * 100;
                    }

                    if ($ket_tgl == '') {
                      $data_production[$key]['data_tgl'][] = ['hi' => number_format($hi, 2, ',', '.'), 'hl' => number_format($hl, 2, ',', '.')];
                    } else {
                      $data_production[$key]['data_tgl'][] = ['hi' => 'inf'];;
                    }
                  } elseif ($val['type'] == '7') {
                    $actual2023 = get_sum_hi($tg, $ac2023, $pu);
                    $actual2022 = get_sum_hi($tg, $ac2022, $pu);
                    $actual2023_2 = get_sum_hi($tg2, $ac2023, $pu);
                    $actual2022_2 = get_sum_hi($tg2, $ac2022, $pu);

                    if ($actual2023 == 0 || $actual2022 == 0) {
                      $hi = '';
                    } else {
                      $hi = (($actual2023 - $actual2022) / $actual2022) * 100;
                    }
                    if ($actual2023_2 == 0 || $actual2022_2 == 0) {
                      $hl = '';
                    } else {
                      $hl = (($actual2023_2 - $actual2022_2) / $actual2022_2) * 100;
                    }


                    $data_production[$key]['data_tgl'][] = ['hi' => number_format($hi, 2, ',', '.'), 'hl' => number_format($hl, 2, ',', '.')];
                  }
                }

                if ($val['type'] == '1') {
                  $data_bulan_ac2 = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $ac2022_bln, $pu);
                  $data_bulan = [
                    number_format($data_bulan_ac2[0], 0, ',', '.',),
                    number_format($data_bulan_ac2[1], 0, ',', '.',),
                    number_format($data_bulan_ac2[2], 0, ',', '.',),
                    number_format($data_bulan_ac2[3], 0, ',', '.',),
                  ];
                  $hi = get_sum_hi($ptg1, $ac2022, $pu);
                  $hl = get_sum_hi($ptg2, $ac2022, $pu);
                  $sdhi = get_sum_tsdhi($w0, $ac2022, $pu);
                  $bulan_ini = get_sum_sbi($bln1, $ac2022_bln, $pu);
                  $sdbi = $bulan_ini + $sdhi;
                  $hi_hl = $hi - $hl;
                  $rata2 = $sdhi / $w0;
                  $data_production[$key] += ['data_bulan' =>  $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                  // var_dump($data_bulan);
                } elseif ($val['type'] == '2') {
                  $data_bulan_ac1 = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $ac2023_bln, $pu);
                  $data_bulan = [
                    number_format($data_bulan_ac1[0], 0, ',', '.',),
                    number_format($data_bulan_ac1[1], 0, ',', '.',),
                    number_format($data_bulan_ac1[2], 0, ',', '.',),
                    number_format($data_bulan_ac1[3], 0, ',', '.',),
                  ];
                  $hi = get_sum_hi($ptg1, $ac2023, $pu);
                  $hl = get_sum_hi($ptg2, $ac2023, $pu);
                  $sdhi = get_sum_tsdhi($w0, $ac2023, $pu);
                  $bulan_ini = get_sum_sbi($bln1, $ac2023_bln, $pu);
                  $sdbi = $bulan_ini + $sdhi;
                  $hi_hl = $hi - $hl;
                  $rata2 = $sdhi / $w0;
                  $data_production[$key] += ['data_bulan' =>  $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } elseif ($val['type'] == '3') {
                  $data_bulan_sensus = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $sensus_bln, $pu);
                  $data_bulan = [
                    number_format($data_bulan_sensus[0], 0, ',', '.',),
                    number_format($data_bulan_sensus[1], 0, ',', '.',),
                    number_format($data_bulan_sensus[2], 0, ',', '.',),
                    number_format($data_bulan_sensus[3], 0, ',', '.',),
                  ];
                  $sensus_bulan = bbc($bln1, $sensus_bln, $pu);
                  if ($sensus_bulan == 0 || $hke == 0) {
                    $sensus_hi = '';
                  } else {
                    $sensus_hi = $sensus_bulan / $hke;
                  }

                  $sensus_sdhi = $sensus_hi * $w0;
                  $rata2 = $sensus_hi;
                  $sensus_sdbi = $sensus_bulan;
                  $data_production[$key] += ['data_bulan' =>  $data_bulan, 'hi_hl' => '', 'sdhi' => number_format($sensus_sdhi, 0, ',', '.'), 'sdbi' => number_format($sensus_sdbi, 0, ',', '.')];
                } elseif ($val['type'] == '4') {
                  $data_bulan_bg = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $bg_bln, $pu);
                  $data_bulan = [
                    number_format($data_bulan_bg[0], 0, ',', '.',),
                    number_format($data_bulan_bg[1], 0, ',', '.',),
                    number_format($data_bulan_bg[2], 0, ',', '.',),
                    number_format($data_bulan_bg[3], 0, ',', '.',),
                  ];
                  $hi = get_sum_hi($ptg1, $bg, $pu);
                  $hl = get_sum_hi($ptg2, $bg, $pu);
                  $sdhi = get_sum_tsdhi($w0, $bg, $pu);
                  $bulan_ini = get_sum_sbi($bln1, $bg_bln, $pu);
                  $sdbi = $bulan_ini + $sdhi;
                  $hi_hl = $hi - $hl;
                  $rata2 = $hi;
                  $data_production[$key] += ['data_bulan' =>  $data_bulan, 'hi_hl' => '', 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } elseif ($val['type'] == '5') {
                  $data_bulan_ac = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $ac2023_bln, $pu);
                  $data_bulan_sensus = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $sensus_bln, $pu);
                  if ($data_bulan_ac[0] == 0 || $data_bulan_sensus[0] == 0) {
                    $x0 = '';
                  } else {
                    $x0 = ($data_bulan_ac[0] / $data_bulan_sensus[0]) * 100;
                  }
                  if ($data_bulan_ac[1] == 0 || $data_bulan_sensus[1] == 0) {
                    $x1 = '';
                  } else {
                    $x1 = ($data_bulan_ac[1] / $data_bulan_sensus[1]) * 100;
                  }
                  if ($data_bulan_ac[2] == 0 || $data_bulan_sensus[2] == 0) {
                    $x2 = '';
                  } else {
                    $x2 = ($data_bulan_ac[2] / $data_bulan_sensus[2]) * 100;
                  }
                  if ($data_bulan_ac[3] == 0 || $data_bulan_sensus[3] == 0) {
                    $x3 = '';
                  } else {
                    $x3 = ($data_bulan_ac[3] / $data_bulan_sensus[3]) * 100;
                  }

                  $data_bulan = [
                    number_format($x0, 2, ',', '.'),
                    number_format($x1, 2, ',', '.'),
                    number_format($x2, 2, ',', '.'),
                    number_format($x3, 2, ',', '.'),
                  ];
                  $actual_sdhi = get_sum_tsdhi($w0, $ac2023, $pu);
                  // $bulan_ini = get_sum_sbi($bln1, $ac2023_bln, $pu);
                  $bulan_ini = bbc($bln1, $ac2023_bln, $pu);
                  $sensus_bulan = bbc($bln1, $sensus_bln, $pu);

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
                    $sdhi = '';
                  } else {
                    $sdhi = ($actual_sdhi / $sensus_sdhi) * 100;
                  }

                  $actual_sdbi = $bulan_ini + $actual_sdhi;
                  if ($actual_sdbi == 0 || $sensus_bulan == 0) {
                    $sdbi = '';
                  } else {
                    $sdbi =  ($actual_sdbi / $sensus_bulan) * 100;
                  }

                  $tg_sensus = bbc($bln1, $sensus_bln, $pu);
                  if ($tg_sensus == 0 || $hke == 0) {
                    $sensus_hi = '';
                  } else {
                    $sensus_hi = $tg_sensus / $hke;
                  }

                  $actual_hi = get_sum_hi($ptg1, $ac2023, $pu);
                  $actual_hl = get_sum_hi($ptg2, $ac2023, $pu);
                  if ($actual_hi == 0 || $sensus_hi == 0) {
                    $hi = '';
                  } else {
                    $hi = ($actual_hi / $sensus_hi) * 100;
                  }
                  if ($actual_hl == 0 || $sensus_hi == 0) {
                    $hl = '';
                  } else {
                    $hl = ($actual_hl / $sensus_hi) * 100;
                  }

                  if ($hi == 0 || $hl == 0) {
                    $hi_hl = '';
                  } else {
                    $hi_hl = $hi - $hl;
                  }

                  $data_production[$key] += ['data_bulan' =>  $data_bulan, 'hi_hl' => number_format($hi_hl, 2, ',', '.'), 'sdhi' => number_format($sdhi, 2, ',', '.'), 'sdbi' => number_format($sdbi, 2, ',', '.')];
                } elseif ($val['type'] == '6') {
                  $data_bulan_ac = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $ac2023_bln, $pu);
                  $data_bulan_bg = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $bg_bln, $pu);
                  if ($data_bulan_ac[0] == 0 || $data_bulan_bg[0] == 0) {
                    $x0 = '';
                  } else {
                    $x0 = ($data_bulan_ac[0] / $data_bulan_bg[0]) * 100;
                  }
                  if ($data_bulan_ac[1] == 0 || $data_bulan_bg[1] == 0) {
                    $x1 = '';
                  } else {
                    $x1 = ($data_bulan_ac[1] / $data_bulan_bg[1]) * 100;
                  }
                  if ($data_bulan_ac[2] == 0 || $data_bulan_bg[2] == 0) {
                    $x2 = '';
                  } else {
                    $x2 = ($data_bulan_ac[2] / $data_bulan_bg[2]) * 100;
                  }
                  if ($data_bulan_ac[3] == 0 || $data_bulan_bg[3] == 0) {
                    $x3 = '';
                  } else {
                    $x3 = ($data_bulan_ac[3] / $data_bulan_bg[3]) * 100;
                  }
                  $data_bulan = [
                    number_format($x0, 2, ',', '.'),
                    number_format($x1, 2, ',', '.'),
                    number_format($x2, 2, ',', '.'),
                    number_format($x3, 2, ',', '.'),
                  ];

                  $actual_sdhi = get_sum_tsdhi($w0, $ac2023, $pu);
                  $actual_bulan = get_sum_sbi($bln1, $ac2023_bln, $pu);
                  $budget_sdhi = get_sum_tsdhi($w0, $bg, $pu);
                  $budget_bulan = get_sum_sbi($bln1, $bg_bln, $pu);
                  $sdhi = ($actual_sdhi / $budget_sdhi) * 100;
                  $actual_sdbi =  $actual_bulan + $actual_sdhi;
                  $budget_sdbi =  $budget_bulan + $budget_sdhi;
                  $sdbi = ($actual_sdbi / $budget_sdbi) * 100;

                  $actual_rata2 = $actual_sdhi / $w0;
                  $budget_rata2 = get_sum_hi($ptg1, $bg, $pu);

                  $rata2 =  ($actual_rata2 / $budget_rata2) * 100;

                  $actual = get_sum_hi($ptg1, $ac2023, $pu);
                  $actual2 = get_sum_hi($ptg2, $ac2023, $pu);

                  $budget = get_sum_hi($ptg1, $bg, $pu);
                  if ($budget == 0) {
                    $budget_hi = get_sum_hi($ptg2, $bg, $pu);
                  } else {
                    $budget_hi = $budget;
                  }

                  $hi_hl_actual = $actual - $actual2;

                  $hi_hl = ($hi_hl_actual / $budget_hi) * 100;
                  $data_production[$key] += ['data_bulan' =>  $data_bulan, 'hi_hl' => number_format($hi_hl, 2, ',', '.'), 'sdhi' => number_format($sdhi, 2, ',', '.'), 'sdbi' => number_format($sdbi, 2, ',', '.')];
                } elseif ($val['type'] == '7') {
                  $data_bulan_ac = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $ac2023_bln, $pu);
                  $data_bulan_ac2 = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $ac2022_bln, $pu);
                  if ($data_bulan_ac[0] == 0 || $data_bulan_ac2[0] == 0) {
                    $x0 = '';
                  } else {
                    $x0 = (($data_bulan_ac[0] - $data_bulan_ac2[0]) / $data_bulan_ac2[0]) * 100;
                  }
                  if ($data_bulan_ac[1] == 0 || $data_bulan_ac2[1] == 0) {
                    $x1 = '';
                  } else {
                    $x1 = (($data_bulan_ac[1] - $data_bulan_ac2[1]) / $data_bulan_ac2[1]) * 100;
                  }
                  if ($data_bulan_ac[2] == 0 || $data_bulan_ac2[2] == 0) {
                    $x2 = '';
                  } else {
                    $x2 = (($data_bulan_ac[2] - $data_bulan_ac2[2]) / $data_bulan_ac2[2]) * 100;
                  }
                  if ($data_bulan_ac[3] == 0 || $data_bulan_ac2[3] == 0) {
                    $x3 = '';
                  } else {
                    $x3 = (($data_bulan_ac[3] - $data_bulan_ac2[3]) / $data_bulan_ac2[3]) * 100;
                  }


                  $data_bulan = [
                    number_format($x0, 2, ',', '.'),
                    number_format($x1, 2, ',', '.'),
                    number_format($x2, 2, ',', '.'),
                    number_format($x3, 2, ',', '.'),
                  ];

                  $actual_sdhi2023 = get_sum_tsdhi($w0, $ac2023, $pu);
                  $actual_bulan_ini2023 = get_sum_sbi($bln1, $ac2023_bln, $pu);
                  $actual_sdhi2022 = get_sum_tsdhi($w0, $ac2022, $pu);
                  $actual_bulan_ini2022 = get_sum_sbi($bln1, $ac2022_bln, $pu);
                  $actual_sdbi2023 =  $actual_bulan_ini2023 + $actual_sdhi2023;
                  $actual_sdbi2022 =  $actual_bulan_ini2022 + $actual_sdhi2022;

                  $sdhi = (($actual_sdhi2023 -  $actual_sdhi2022) / $actual_sdhi2022) * 100;
                  $sdbi = (($actual_sdbi2023 -  $actual_sdbi2022) / $actual_sdbi2022) * 100;

                  $actual2023 = get_sum_hi($ptg1, $ac2023, $pu);
                  $actual2022 = get_sum_hi($ptg1, $ac2022, $pu);
                  $actual2023_2 = get_sum_hi($ptg2, $ac2023, $pu);
                  $actual2022_2 = get_sum_hi($ptg2, $ac2022, $pu);


                  if ($actual2023 == 0 || $actual2022 == 0) {
                    $hi = '';
                  } else {
                    $hi = (($actual2023 - $actual2022) / $actual2022) * 100;
                  }
                  if ($actual2023_2 == 0 || $actual2022_2 == 0) {
                    $hl = '';
                  } else {
                    $hl = (($actual2023_2 - $actual2022_2) / $actual2022_2) * 100;
                  }
                  $hi_hl = $hi - $hl;

                  $data_production[$key] += ['data_bulan' =>  $data_bulan, 'hi_hl' => number_format($hi_hl, 2, ',', '.'), 'sdhi' => number_format($sdhi, 2, ',', '.'), 'sdbi' => number_format($sdbi, 2, ',', '.')];
                }
              }
              $url_harvesting = 'harvesting_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
              $url_produksi_tbs = 'produksi_tbs_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
              $subject2 = [
                ['type' => '1', 'url' => $url_harvesting . 'harvesting1', 'subject' => 'Target Panen Normal', 'sat' => 'Ha'],
                ['type' => '2', 'url' => $url_harvesting . 'harvesting1', 'subject' => 'Target Panen Harian', 'sat' => 'Ha'],
                ['type' => '3', 'url' => $url_harvesting . 'tbl_pn_luaspanen', 'subject' => 'Luas Panen Aktual', 'sat' => 'Ha'],
                ['type' => '4', 'url' => $url_harvesting . 'tbl_pn_hancak', 'subject' => 'Hancak Tdk Tuntas', 'sat' => 'Ha'],
                ['type' => '5', 'url' => $url_harvesting . 'tbl_pn_pus', 'subject' => 'Pusingan >9 Hari', 'sat' => 'Ha'],
                ['type' => '6', 'url' => '', 'subject' => '% Pus. Panen > 9 Hari', 'sat' => '%'],
                ['type' => '7', 'url' => $url_harvesting . 'tbl_pn_tkpanen', 'subject' => 'Jumlah Ancak Panen', 'sat' => 'Org'],
                ['type' => '8', 'url' => $url_harvesting . 'tbl_pn_tkpanen', 'subject' => 'TK Panen Inti', 'sat' => 'Org'],
                ['type' => '9', 'url' => $url_harvesting . 'tbl_pn_tkpanen', 'subject' => 'Varian Tanaga Kerja', 'sat' => 'Org'],
                ['type' => '10', 'url' => $url_harvesting . 'tbl_pn_hkepanen', 'subject' => 'HKE', 'sat' => '%'],
                ['type' => '11', 'url' => '', 'subject' => 'Janjang Panen', 'sat' => 'Jjg'],
                ['type' => '12', 'url' => '', 'subject' => 'Janjang Kirim', 'sat' => 'Jjg'],
                ['type' => '13', 'url' => $url_produksi_tbs . 'tbl_restan', 'subject' => 'Rata2 Restan', 'sat' => 'Ton'],
                // ['type' => '14', 'url' => '', 'subject' => 'MRS', 'sat' => 'Btr'],
                ['type' => '15', 'url' => '', 'subject' => 'AKP', 'sat' => '%'],
                ['type' => '16', 'url' => '', 'subject' => 'BJR', 'sat' => 'Kg/Jjg'],
                ['type' => '17', 'url' => $url_harvesting . 'tbl_pn_putpanen', 'subject' => 'Output Panen', 'sat' => 'Kg/Hk'],
                ['type' => '18', 'url' => '', 'subject' => 'Ha Cover', 'sat' => 'Ha/Hk'],
              ];

              $rnpn = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='RNPN' ");
              $lspn = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='LSPN' ");
              $lspn_total = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$thn1' and ket='Aktual' and id_detail='LSPN' ");
              $htks = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='HTKS' ");
              $pus9 = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='PUS9' ");
              $tbl_lstm = mysqli_query($conn, "SELECT * FROM db_panen_bln where tahun='$thn1' and ket='Aktual' and id_detail='LSTM' ");
              $tkpn = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='TKPN' ");
              $jjpn = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='JJPN' ");
              // $jjkr = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='JJKR' ");
              $jjkr = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='PRDJ' ");
              $rstn = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='RSTN' ");

              $rnpn_bln = mysqli_query($conn, "SELECT * FROM db_panen_bln where tahun='$thn1' and ket='Aktual' and id_detail='RNPN' ");
              $lspn_bln = mysqli_query($conn, "SELECT * FROM db_panen_bln where tahun='$thn1' and ket='Aktual' and id_detail='LSPN' ");
              $lspn_bln2 = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$thn1' and ket='Aktual' and id_detail='LSPN' ");
              $htks_bln = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$thn1' and ket='Aktual' and id_detail='HTKS' ");
              $htks_sdbi = mysqli_query($conn, "SELECT * FROM db_panen_bln where tahun='$thn1' and ket='Aktual' and id_detail='HTKS' ");
              $pus9_bln = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$thn1' and ket='Aktual' and id_detail='PUS9' ");
              $pus9_sdbi = mysqli_query($conn, "SELECT * FROM db_panen_bln where tahun='$thn1' and ket='Aktual' and id_detail='PUS9' ");
              $tkpn_bln = mysqli_query($conn, "SELECT * FROM db_panen_bln where tahun='$thn1' and ket='Aktual' and id_detail='TKPN' ");
              $tkpn_bi = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$thn1' and ket='Aktual' and id_detail='TKPN' ");
              $jjpn_bln = mysqli_query($conn, "SELECT * FROM db_panen_bln where tahun='$thn1' and ket='Aktual' and id_detail='JJPN' ");
              $jjkr_bln = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_bulanan where tahun='$thn1' and ket='Aktual' and id_detail='PRDJ' ");
              $rstn_bln = mysqli_query($conn, "SELECT * FROM db_panen_bln where tahun='$thn1' and ket='Aktual' and id_detail='RSTN' ");
              $tbl_hke1 = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail ='TKPN'");
              $tbl_hke2 = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail ='TKPS'");
              $tbl_hke_akbk = mysqli_query($conn, "SELECT * FROM db_panen_bln WHERE tahun='$thn1' and ket='Aktual' and id_detail = 'AKBK'");
              $tbl_hke_abdb = mysqli_query($conn, "SELECT * FROM db_panen_bln WHERE tahun='$thn1' and ket='Aktual' and id_detail='ABDB'");
              $tbl_hke_abtd = mysqli_query($conn, "SELECT * FROM db_panen_bln WHERE tahun='$thn1' and ket='Aktual' and id_detail = 'ABTD'");
              $tbl_tkpn_bln = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$thn1' and ket='Aktual' and id_detail='TKPN'");
              $tbl_tkps_bln = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$thn1' and ket='Aktual' and id_detail ='TKPS'");

              $tbl_ancak_panen = mysqli_query($conn, "SELECT * FROM db_panen_bln WHERE tahun='$thn1' and ket='Aktual' and id_detail='MHCK'");
              $tbl_tgpn_harian = mysqli_query($conn, "SELECT * FROM db_panen_bln WHERE tahun='$thn1' and ket='Aktual' and id_detail='LTGP'");
              $sphti = mysqli_query($conn, "SELECT * FROM db_panen_bln where tahun='$thn1' and ket='Aktual' and id_detail ='SPHT'");
              $tbl_hkpn = mysqli_query($conn, "SELECT * FROM db_panen_bln WHERE tahun='$thn1' and ket='Aktual' and id_detail='HKPN'");
              $fr1 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' ");
              $data_harvesting = [];
              foreach ($subject2 as $key => $val) {
                $data_harvesting[$key] = ['type' => $val['type'], 'url' => $val['url'], 'subject' => $val['subject'], 'satuan' => $val['sat']];

                if ($w0 <= 7) {
                  $wa = 1;
                  $wb = 7;
                } else {
                  $wa = $w0 - 6;
                  $wb = $w0;
                }

                for ($ms = $wa; $ms <= $wb; $ms++) {

                  $tg = 'tgl' . $ms;
                  if ($ms == 1) {
                    $m = 1;
                  } else {
                    $m = $ms - 1;
                  }
                  $tg2 = 'tgl' . $m;

                  if ($val['type'] == '1') {
                    $hi = get_sum_bl($bi, $tbl_tgpn_harian, $pu);
                    if ($hi == 0) {
                      $hi = '';
                    } else {
                      $hi = $hi;
                    }
                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.')];
                  } elseif ($val['type'] == '2') {
                    $hi = get_sum_hi($tg, $rnpn, $pu);
                    $hl = get_sum_hi($tg2, $rnpn, $pu);
                    if ($hi == 0) {
                      $hi = '';
                    } else {
                      $hi = $hi;
                    }
                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.')];
                  } elseif ($val['type'] == '3') {
                    $hi = get_sum_hi($tg, $lspn, $pu);
                    $hl = get_sum_hi($tg2, $lspn, $pu);
                    if ($hi == 0) {
                      $hi = '';
                    } else {
                      $hi = $hi;
                    }
                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.')];
                  } elseif ($val['type'] == '4') {
                    $hi = get_sum_hi($tg, $htks, $pu);
                    $hl = get_sum_hi($tg2, $htks, $pu);
                    if ($hi == 0) {
                      $hi = '';
                    } else {
                      $hi = $hi;
                    }
                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.')];
                  } elseif ($val['type'] == '5') {
                    $hi = get_sum_hi($tg, $pus9, $pu);
                    $hl = get_sum_hi($tg2, $pus9, $pu);
                    if ($hi == 0) {
                      $hi = '';
                    } else {
                      $hi = $hi;
                    }
                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.')];
                  } elseif ($val['type'] == '6') {
                    $pusingan = get_sum_hi($tg, $pus9, $pu);
                    $pusingan2 = get_sum_hi($tg2, $pus9, $pu);
                    $lstm = get_sum_bl($bi, $tbl_lstm, $pu);
                    $hi = ($pusingan / $lstm) * 100;

                    if ($pusingan == 0 || $lstm == 0) {
                      $hi = '';
                    } else {
                      $hi = ($pusingan / $lstm) * 100;
                    }
                    if ($pusingan2 == 0 || $lstm == 0) {
                      $hl = '';
                    } else {
                      $hl = ($pusingan2 / $lstm) * 100;
                    }

                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($hi, 2, ',', '.'), 'hl' => number_format($hl, 2, ',', '.')];
                  } elseif ($val['type'] == '7') {
                    $ancak = get_sum_bi_ancak('b1', $tbl_ancak_panen, $pu);
                    if ($hi == 0) {
                      $hi = '';
                    } else {
                      $hi = $hi;
                    }
                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($ancak, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.')];
                  } elseif ($val['type'] == '8') {
                    $hi = get_sum_hi($tg, $tkpn, $pu);
                    $hl = get_sum_hi($tg2, $tkpn, $pu);
                    if ($hi == 0) {
                      $hi = '';
                    } else {
                      $hi = $hi;
                    }
                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.')];
                  } elseif ($val['type'] == '9') {
                    $tkpn_hi = get_sum_hi($tg, $tkpn, $pu);
                    $tkpn_hl = get_sum_hi($tg2, $tkpn, $pu);
                    $ancak_hi = get_sum_bi_ancak('b1', $tbl_ancak_panen, $pu);
                    $hi = $tkpn_hi - $ancak_hi;
                    $hl = $tkpn_hl - $ancak_hi;
                    if ($hi == 0) {
                      $hi = '';
                    } else {
                      $hi = $hi;
                    }
                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.')];
                  } elseif ($val['type'] == '10') {
                    $ashi = get_sum_hi($tg, $tbl_hke1, $pu);
                    $tshi = get_sum_hi($tg, $tbl_hke2, $pu);

                    if ($ashi == 0 or $tshi == 0) {
                      $hi = '';
                    } else {
                      $hi = ($ashi / $tshi) * 100;
                    }

                    $ashi2 = get_sum_hi($tg2, $tbl_hke1, $pu);
                    $tshi2 = get_sum_hi($tg2, $tbl_hke2, $pu);

                    if ($ashi2 == 0 or $tshi2 == 0) {
                      $hl = '';
                    } else {
                      $hl = ($ashi2 / $tshi2) * 100;
                    }

                    if ($hi == 0) {
                      $hi = '';
                    } else {
                      $hi = $hi;
                    }
                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($hi, 2, ',', '.'), 'hl' => number_format($hl, 2, ',', '.')];
                  } elseif ($val['type'] == '11') {
                    $hi = get_sum_hi($tg, $jjpn, $pu);
                    $hl = get_sum_hi($tg2, $jjpn, $pu);
                    if ($hi == 0) {
                      $hi = '';
                    } else {
                      $hi = $hi;
                    }
                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.')];
                  } elseif ($val['type'] == '12') {
                    $hi = get_sum_hi($tg, $jjkr, $pu);
                    $hl = get_sum_hi($tg2, $jjkr, $pu);
                    if ($hi == 0) {
                      $hi = '';
                    } else {
                      $hi = $hi;
                    }
                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.')];
                  } elseif ($val['type'] == '13') {
                    $hi = get_sum_hi($tg, $rstn, $pu);
                    $hl = get_sum_hi($tg2, $rstn, $pu);
                    if ($hi == 0) {
                      $hi = '';
                    } else {
                      $hi = $hi;
                    }
                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.')];
                  } elseif ($val['type'] == '14') {

                    $data_harvesting[$key]['data_tgl'][] = [];
                  } elseif ($val['type'] == '15') {
                    $jjgi = get_sum_hi($tg, $jjpn, $pu);
                    $luas_panen = get_sum_hi($tg, $lspn, $pu);
                    $jjgi2 = get_sum_hi($tg2, $jjpn, $pu);
                    $luas_panen2 = get_sum_hi($tg2, $lspn, $pu);
                    $spht = get_sum_bi($bi, $sphti, $pu);
                    if ($jjgi == 0 or $luas_panen == 0 or $spht == 0) {
                      $hi = '';
                    } else {
                      $hi = ($jjgi / ($luas_panen * $spht)) * 100;
                    }
                    if ($jjgi2 == 0 or $luas_panen2 == 0 or $spht == 0) {
                      $hl = '';
                    } else {
                      $hl = ($jjgi2 / ($luas_panen2 * $spht)) * 100;
                    }
                    if ($hi == 0) {
                      $hi = '';
                    } else {
                      $hi = $hi;
                    }
                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.')];
                  } elseif ($val['type'] == '16') {
                    $actual2023 = get_sum_hi($tg, $ac2023, $pu);
                    $jjkirim = get_sum_hi($tg, $jjkr, $pu);
                    $actual20232 = get_sum_hi($tg2, $ac2023, $pu);
                    $jjkirim2 = get_sum_hi($tg2, $jjkr, $pu);
                    $hi = ($actual2023 / $jjkirim) * 1000;
                    $hl = ($actual20232 / $jjkirim2) * 1000;

                    if (is_nan($hi)) {
                      $hi = '';
                    } else {
                      $hi = $hi;
                    }
                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($hi, 2, ',', '.'), 'hl' => number_format($hl, 2, ',', '.')];
                  } elseif ($val['type'] == '17') {
                    $actual = get_sum_hi($tg, $ac2023, $pu);
                    $tk_panen = get_sum_hi($tg, $tkpn, $pu);
                    $actual2 = get_sum_hi($tg2, $ac2023, $pu);
                    $tk_panen2 = get_sum_hi($tg2, $tkpn, $pu);
                    round(($prd * 1000) / $tkp, 0);


                    if ($actual == 0 || $tk_panen == 0) {
                      $hi = '';
                    } else {
                      $hi =  round(($actual * 1000) / $tk_panen, 0);
                    }
                    if ($actual2 == 0 || $tk_panen2 == 0) {
                      $hl = '';
                    } else {
                      $hl = round(($actual2 * 1000) / $tk_panen2, 0);
                    }
                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.')];
                  } elseif ($val['type'] == '18') {
                    $hi_lspn = get_sum_hi($tg, $lspn, $pu);
                    $hi_tkpn = get_sum_hi($tg, $tkpn, $pu);

                    if ($hi_lspn == 0 || $hi_tkpn == 0) {
                      $hi = '';
                    } else {
                      $hi = $hi_lspn / $hi_tkpn;
                    }
                    $hl_lspn = get_sum_hl($tg2, $lspn, $pu);
                    $hl_tkpn = get_sum_hl($tg2, $tkpn, $pu);

                    if ($hl_lspn == 0 || $hl_tkpn == 0) {
                      $hl = '';
                    } else {
                      $hl = $hl_lspn / $hl_tkpn;
                    }

                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($hi, 2, ',', '.'), 'hl' => number_format($hl, 2, ',', '.')];
                  }
                }


                if ($val['type'] == '1') {
                  $data_bulan_panen_normal = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $tbl_tgpn_harian, $pu);
                  $data_bulan = [
                    $data_bulan_panen_normal[0] == 0 ? '' : number_format($data_bulan_panen_normal[0], 0, ',', '.',),
                    $data_bulan_panen_normal[1] == 0 ? '' : number_format($data_bulan_panen_normal[1], 0, ',', '.',),
                    $data_bulan_panen_normal[2] == 0 ? '' : number_format($data_bulan_panen_normal[2], 0, ',', '.',),
                    $data_bulan_panen_normal[3] == 0 ? '' : number_format($data_bulan_panen_normal[3], 0, ',', '.',),
                  ];
                  $hi = get_sum_bl($bi, $tbl_tgpn_harian, $pu);

                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => '', 'sdhi' => number_format($hi, 0, ',', '.'), 'sdbi' => number_format($hi, 0, ',', '.')];
                } elseif ($val['type'] == '2') {
                  $data_bulan_panen_harian = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $rnpn_bln, $pu);
                  $data_bulan = [
                    $data_bulan_panen_harian[0] == 0 ? '' : number_format($data_bulan_panen_harian[0], 0, ',', '.',),
                    $data_bulan_panen_harian[1] == 0 ? '' : number_format($data_bulan_panen_harian[1], 0, ',', '.',),
                    $data_bulan_panen_harian[2] == 0 ? '' : number_format($data_bulan_panen_harian[2], 0, ',', '.',),
                    $data_bulan_panen_harian[3] == 0 ? '' : number_format($data_bulan_panen_harian[3], 0, ',', '.',),
                  ];
                  $panen_normal = get_sum_hi($tg, $rnpn, $pu);
                  $hi = get_sum_hi($ptg1, $rnpn, $pu);
                  $hl = get_sum_hi($ptg2, $rnpn, $pu);
                  $shi = get_sum_tsdhi($w0, $rnpn, $pu);
                  $jshi = get_sdhi($w0, $rnpn, $pu);

                  $sdhi = pembagian($shi, $jshi);
                  $bulan_ini = get_sum_sbi($bln1, $rnpn_bln, $pu);
                  $sdbi = ($bulan_ini + $sdhi) / $bln1;
                  $hi_hl = $hi - $hl;
                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } elseif ($val['type'] == '3') {

                  $hi = get_sum_hi($ptg1, $lspn, $pu);
                  $hl = get_sum_hi($ptg2, $lspn, $pu);
                  $shi = get_sum_tsdhi($w0, $lspn, $pu);
                  $jshi = get_sdhi($w0, $lspn, $pu);
                  $bulan_ini = get_sum_sbi($bln1, $lspn_bln, $pu);
                  $sdhi = pembagian($shi, $jshi);

                  $sdbi = ($bulan_ini + $sdhi) / $bln1;
                  $x = 31;
                  $b1 = preg_replace('/\D/', '', $bg1);
                  $b2 = preg_replace('/\D/', '', $bg2);
                  $b3 = preg_replace('/\D/', '', $bg3);
                  $b4 = preg_replace('/\D/', '', $bg4);
                  $b5 = preg_replace('/\D/', '', $bg5);
                  if ($bln1 == $b1) {
                    $val1 = $sdhi;
                  } else {
                    $val1 = get_sum_tsdhi_estate($x, $b1, $lspn_bln2, $pu);
                    $sum_tgl1 = sum_tgl($b1, $fr1);
                    $val1 = pembagian($val1, $sum_tgl1);
                  }
                  if ($bln1 == $b2) {
                    $val2 = $sdhi;
                  } else {
                    $val2 = get_sum_tsdhi_estate($x, $b2,  $lspn_bln2, $pu);
                    $sum_tgl2 = sum_tgl($b2, $fr1);
                    $val2 = pembagian($val2, $sum_tgl2);
                  }
                  if ($bln1 == $b3) {
                    $val3 = $sdhi;
                  } else {
                    $val3 = get_sum_tsdhi_estate($x, $b3,  $lspn_bln2, $pu);
                    $sum_tgl3 = sum_tgl($b3, $fr1);
                    $val3 = pembagian($val3, $sum_tgl3);
                  }
                  if ($bln1 == $b4) {
                    $val4 = $sdhi;
                  } else {
                    $val4 = get_sum_tsdhi_estate($x, $b4,  $lspn_bln2, $pu);
                    $sum_tgl4 = sum_tgl($b4, $fr1);
                    $val4 = pembagian($val4, $sum_tgl4);
                  }
                  $data_bulan = [
                    $val1 == 0 ? '' : number_format($val1, 0, ',', '.',),
                    $val2 == 0 ? '' : number_format($val2, 0, ',', '.',),
                    $val3 == 0 ? '' : number_format($val3, 0, ',', '.',),
                    $val4 == 0 ? '' : number_format($val4, 0, ',', '.',),
                  ];
                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } elseif ($val['type'] == '4') {

                  $hi = get_sum_hi($ptg1, $htks, $pu);
                  $hl = get_sum_hi($ptg2, $htks, $pu);
                  $shi = get_sum_tsdhi($w0, $htks, $pu);
                  $jshi = get_sdhi($w0, $htks, $pu);
                  $bulan_ini = get_sum_sbi($bln1, $htks_sdbi, $pu);
                  $hi_hl = $hi - $hl;
                  $sdhi = pembagian($shi, $jshi);

                  $sdbi = ($bulan_ini + $sdhi) / $bln1;

                  $x = 31;
                  $b1 = preg_replace('/\D/', '', $bg1);
                  $b2 = preg_replace('/\D/', '', $bg2);
                  $b3 = preg_replace('/\D/', '', $bg3);
                  $b4 = preg_replace('/\D/', '', $bg4);
                  $b5 = preg_replace('/\D/', '', $bg5);
                  if ($bln1 == $b1) {
                    $val1 = $sdhi;
                  } else {
                    $val1 = get_sum_tsdhi_estate($x, $b1, $htks_bln, $pu);
                    $sum_tgl1 = sum_tgl($b1, $fr1);
                    $val1 = pembagian($val1, $sum_tgl1);
                  }
                  if ($bln1 == $b2) {
                    $val2 = $sdhi;
                  } else {
                    $val2 = get_sum_tsdhi_estate($x, $b2, $htks_bln, $pu);
                    $sum_tgl2 = sum_tgl($b2, $fr1);
                    $val2 = pembagian($val2, $sum_tgl2);
                  }
                  if ($bln1 == $b3) {
                    $val3 = $sdhi;
                  } else {
                    $val3 = get_sum_tsdhi_estate($x, $b3, $htks_bln, $pu);
                    $sum_tgl3 = sum_tgl($b3, $fr1);
                    $val3 = pembagian($val3, $sum_tgl3);
                  }
                  if ($bln1 == $b4) {
                    $val4 = $sdhi;
                  } else {
                    $val4 = get_sum_tsdhi_estate($x, $b4, $htks_bln, $pu);
                    $sum_tgl4 = sum_tgl($b4, $fr1);
                    $val4 = pembagian($val4, $sum_tgl4);
                  }
                  $data_bulan = [
                    $val1 == 0 ? '' : number_format($val1, 0, ',', '.',),
                    $val2 == 0 ? '' : number_format($val2, 0, ',', '.',),
                    $val3 == 0 ? '' : number_format($val3, 0, ',', '.',),
                    $val4 == 0 ? '' : number_format($val4, 0, ',', '.',),
                  ];

                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } elseif ($val['type'] == '5') {

                  $hi = get_sum_hi($ptg1, $pus9, $pu);
                  $hl = get_sum_hi($ptg2, $pus9, $pu);
                  $shi = get_sum_tsdhi($w0, $pus9, $pu);
                  $jshi = get_sdhi($w0, $pus9, $pu);
                  $bulan_ini = get_sum_sbi($bln1, $pus9_sdbi, $pu);
                  $hi_hl = $hi - $hl;
                  $sdhi = pembagian($shi, $jshi);
                  $sdbi = ($bulan_ini + $sdhi) / $bln1;
                  $x = 31;
                  $b1 = preg_replace('/\D/', '', $bg1);
                  $b2 = preg_replace('/\D/', '', $bg2);
                  $b3 = preg_replace('/\D/', '', $bg3);
                  $b4 = preg_replace('/\D/', '', $bg4);
                  $b5 = preg_replace('/\D/', '', $bg5);
                  if ($bln1 == $b1) {
                    $val1 = $sdhi;
                  } else {
                    $val1 = get_sum_tsdhi_estate($x, $b1, $pus9_bln, $pu);
                    $sum_tgl1 = sum_tgl($b1, $fr1);
                    $val1 = pembagian($val1, $sum_tgl1);
                  }
                  if ($bln1 == $b2) {
                    $val2 = $sdhi;
                  } else {
                    $val2 = get_sum_tsdhi_estate($x, $b2,  $pus9_bln, $pu);
                    $sum_tgl2 = sum_tgl($b2, $fr1);
                    $val2 = pembagian($val2, $sum_tgl2);
                  }
                  if ($bln1 == $b3) {
                    $val3 = $sdhi;
                  } else {
                    $val3 = get_sum_tsdhi_estate($x, $b3,  $pus9_bln, $pu);
                    $sum_tgl3 = sum_tgl($b3, $fr1);
                    $val3 = pembagian($val3, $sum_tgl3);
                  }
                  if ($bln1 == $b4) {
                    $val4 = $sdhi;
                  } else {
                    $val4 = get_sum_tsdhi_estate($x, $b4,  $pus9_bln, $pu);
                    $sum_tgl4 = sum_tgl($b4, $fr1);
                    $val4 = pembagian($val4, $sum_tgl4);
                  }
                  $data_bulan = [
                    $val1 == 0 ? '' : number_format($val1, 0, ',', '.',),
                    $val2 == 0 ? '' : number_format($val2, 0, ',', '.',),
                    $val3 == 0 ? '' : number_format($val3, 0, ',', '.',),
                    $val4 == 0 ? '' : number_format($val4, 0, ',', '.',),
                  ];
                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } elseif ($val['type'] == '6') {
                  $x = 31;
                  $b1 = preg_replace('/\D/', '', $bg1);
                  $b2 = preg_replace('/\D/', '', $bg2);
                  $b3 = preg_replace('/\D/', '', $bg3);
                  $b4 = preg_replace('/\D/', '', $bg4);
                  $b5 = preg_replace('/\D/', '', $bg5);
                  if ($bln1 == $b1) {
                    $val1 = $sdhi;
                  } else {
                    $val1 = get_sum_tsdhi_estate($x, $b1, $pus9_bln, $pu);
                    $sum_tgl1 = sum_tgl($b1, $fr1);
                    $val1 = pembagian($val1, $sum_tgl1);
                  }
                  if ($bln1 == $b2) {
                    $val2 = $sdhi;
                  } else {
                    $val2 = get_sum_tsdhi_estate($x, $b2,  $pus9_bln, $pu);
                    $sum_tgl2 = sum_tgl($b2, $fr1);
                    $val2 = pembagian($val2, $sum_tgl2);
                  }
                  if ($bln1 == $b3) {
                    $val3 = $sdhi;
                  } else {
                    $val3 = get_sum_tsdhi_estate($x, $b3,  $pus9_bln, $pu);
                    $sum_tgl3 = sum_tgl($b3, $fr1);
                    $val3 = pembagian($val3, $sum_tgl3);
                  }
                  if ($bln1 == $b4) {
                    $val4 = $sdhi;
                  } else {
                    $val4 = get_sum_tsdhi_estate($x, $b4,  $pus9_bln, $pu);
                    $sum_tgl4 = sum_tgl($b4, $fr1);
                    $val4 = pembagian($val4, $sum_tgl4);
                  }
                  $data_bulan_lstm = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $tbl_lstm, $pu);
                  $b0 = (int)substr($bg1, 1);
                  $b1 = (int)substr($bg2, 1);
                  $b2 = (int)substr($bg3, 1);
                  $b3 = (int)substr($bg4, 1);

                  if ($val1 == 0 || $data_bulan_lstm[0] == 0) {
                    $x0 = 0;
                  } else {
                    $x0 = (($val1 / $b0) / $data_bulan_lstm[0]) * 100;
                  }
                  if ($val2 == 0 || $data_bulan_lstm[1] == 0) {
                    $x1 = 0;
                  } else {
                    $x1 = (($val2 / $b1) / $data_bulan_lstm[1]) * 100;
                  }
                  if ($val3 == 0 || $data_bulan_lstm[2] == 0) {
                    $x2 = 0;
                  } else {
                    $x2 = (($val3 / $b2) / $data_bulan_lstm[2]) * 100;
                  }
                  if ($val4 == 0 || $data_bulan_lstm[3] == 0) {
                    $x3 = 0;
                  } else {
                    $x3 = (($val4 / $b3) / $data_bulan_lstm[3]) * 100;
                  }

                  $data_bulan = [
                    $x0 == 0 ? '' : number_format($x0, 2, ',', '.',),
                    $x1 == 0 ? '' : number_format($x1, 2, ',', '.',),
                    $x2 == 0 ? '' : number_format($x2, 2, ',', '.',),
                    $x3 == 0 ? '' : number_format($x3, 2, ',', '.',),
                  ];


                  $pusingan_hi = get_sum_hi($ptg1, $pus9, $pu);
                  $pusingan_hl = get_sum_hi($ptg2, $pus9, $pu);
                  $lstm = get_sum_bl($bi, $tbl_lstm, $pu);
                  if ($pusingan_hi == 0 || $lstm == 0) {
                    $hi = 0;
                  } else {
                    $hi = ($pusingan_hi / $lstm) * 100;
                  }
                  if ($pusingan_hl == 0 || $lstm == 0) {
                    $hl = 0;
                  } else {
                    $hl = ($pusingan_hl / $lstm) * 100;
                  }
                  $hi_hl = $hi - $hl;

                  $jshi = get_sdhi($w0, $pus9, $pu);
                  $shi_pus = get_sum_tsdhi($w0, $pus9, $pu);
                  if ($shi_pus == 0 or $jshi == 0) {
                    $sdhi_pus =  0;
                  } else {
                    $sdhi_pus = $shi_pus / $jshi;
                  }

                  $bulan_ini_pus = get_sum_sbi($bln1, $pus9_sdbi, $pu);
                  $sdbi_pus = ($bulan_ini_pus + $sdhi_pus) / $bln1;
                  if ($sdhi_pus == 0 or $lstm == 0) {
                    $sdhi = 0;
                  } else {
                    $sdhi = ($sdhi_pus / $lstm) * 100;
                  }
                  if ($sdbi_pus == 0 or $lstm == 0) {
                    $sdhi_pus = 0;
                  } else {
                    $sdbi = ($sdbi_pus / $lstm) * 100;
                  }

                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 2, ',', '.'), 'sdhi' => number_format($sdhi, 2, ',', '.'), 'sdbi' => number_format($sdbi, 2, ',', '.')];
                } elseif ($val['type'] == '7') {
                  $hi = get_sum_bi_ancak('b1', $tbl_ancak_panen, $pu);
                  if ($bg1 == 'b0') {
                    $a = 0;
                  } else {
                    $a = $hi;
                  }
                  if ($bg2 == 'b0') {
                    $b = 0;
                  } else {
                    $b = $hi;
                  }
                  if ($bg3 == 'b0') {
                    $c = 0;
                  } else {
                    $c = $hi;
                  }
                  if ($bg4 == 'b0') {
                    $d = 0;
                  } else {
                    $d = $hi;
                  }
                  // var_dump($bg1, $bg2, $bg3, $bg4);
                  // $data_bulan_ancak = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $tbl_ancak_panen, $pu);
                  $data_bulan = [
                    $a == 0 ? '' : number_format($a, 0, ',', '.',),
                    $b == 0 ? '' : number_format($b, 0, ',', '.',),
                    $c == 0 ? '' : number_format($c, 0, ',', '.',),
                    $d == 0 ? '' : number_format($d, 0, ',', '.',),
                  ];
                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => '', 'sdhi' => number_format($hi, 0, ',', '.'), 'sdbi' => number_format($hi, 0, ',', '.')];
                } elseif ($val['type'] == '8') {
                  $x = 31;
                  $b1 = preg_replace('/\D/', '', $bg1);
                  $b2 = preg_replace('/\D/', '', $bg2);
                  $b3 = preg_replace('/\D/', '', $bg3);
                  $b4 = preg_replace('/\D/', '', $bg4);
                  $b5 = preg_replace('/\D/', '', $bg5);
                  if ($bln1 == $b1) {
                    $val1 = $shi;
                  } else {
                    $val1 = get_sum_tsdhi_estate($x, $b1, $tkpn_bi, $pu);
                    $sum_tgl1 = sum_tgl($b1, $fr1);
                    $val1 = $val1 / $sum_tgl1;
                  }
                  if ($bln1 == $b2) {
                    $val2 = $shi;
                  } else {
                    $val2 = get_sum_tsdhi_estate($x, $b2, $tkpn_bi, $pu);
                    $sum_tgl2 = sum_tgl($b2, $fr1);
                    $val2 = $val2 / $sum_tgl2;
                  }
                  if ($bln1 == $b3) {
                    $val3 = $shi;
                  } else {
                    $val3 = get_sum_tsdhi_estate($x, $b3, $tkpn_bi, $pu);
                    $sum_tgl3 = sum_tgl($b3, $fr1);
                    $val3 = $val3 / $sum_tgl3;
                  }
                  if ($bln1 == $b4) {
                    $val4 = $shi;
                  } else {
                    $val4 = get_sum_tsdhi_estate($x, $b4, $tkpn_bi, $pu);
                    $sum_tgl4 = sum_tgl($b4, $fr1);
                    $val4 = $val4 / $sum_tgl4;
                  }

                  // $data_bulan_tkpn = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $tkpn_bln, $pu);
                  $data_bulan = [
                    $val1 == 0 ? '' : number_format($val1, 0, ',', '.',),
                    $val2 == 0 ? '' : number_format($val2, 0, ',', '.',),
                    $val3 == 0 ? '' : number_format($val3, 0, ',', '.',),
                    $val4 == 0 ? '' : number_format($val4, 0, ',', '.',),
                  ];
                  $hi = get_sum_hi($ptg1, $tkpn, $pu);
                  $hl = get_sum_hi($ptg2, $tkpn, $pu);
                  $shi = get_sum_tsdhi($w0, $tkpn, $pu);
                  $jshi = get_sdhi($w0, $tkpn, $pu);
                  $sbi = get_sum_sbi($bln1, $tkpn_bln, $pu);
                  $hi_hl = $hi - $hl;
                  if ($shi == 0 or $jshi == 0) {
                    $rata2 = '';
                    $sdhi = 0;
                  } else {
                    $rata2 = $shi / $jshi;
                    $sdhi =  $shi / $jshi;
                  }
                  $sdbi = ($sbi + $sdhi) / $bln1;
                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } elseif ($val['type'] == '9') {
                  $x = 31;
                  $b1 = preg_replace('/\D/', '', $bg1);
                  $b2 = preg_replace('/\D/', '', $bg2);
                  $b3 = preg_replace('/\D/', '', $bg3);
                  $b4 = preg_replace('/\D/', '', $bg4);
                  $b5 = preg_replace('/\D/', '', $bg5);
                  if ($bln1 == $b1) {
                    $val1 = $shi;
                  } else {
                    $val1 = get_sum_tsdhi_estate($x, $b1, $tkpn_bi, $pu);
                    $sum_tgl1 = sum_tgl($b1, $fr1);
                    $val1 = $val1 / $sum_tgl1;
                  }
                  if ($bln1 == $b2) {
                    $val2 = $shi;
                  } else {
                    $val2 = get_sum_tsdhi_estate($x, $b2, $tkpn_bi, $pu);
                    $sum_tgl2 = sum_tgl($b2, $fr1);
                    $val2 = $val2 / $sum_tgl2;
                  }
                  if ($bln1 == $b3) {
                    $val3 = $shi;
                  } else {
                    $val3 = get_sum_tsdhi_estate($x, $b3, $tkpn_bi, $pu);
                    $sum_tgl3 = sum_tgl($b3, $fr1);
                    $val3 = $val3 / $sum_tgl3;
                  }
                  if ($bln1 == $b4) {
                    $val4 = $shi;
                  } else {
                    $val4 = get_sum_tsdhi_estate($x, $b4, $tkpn_bi, $pu);
                    $sum_tgl4 = sum_tgl($b4, $fr1);
                    $val4 = $val4 / $sum_tgl4;
                  }
                  $hi_ancak  = get_sum_bi_ancak('b1', $tbl_ancak_panen, $pu);

                  $a = $val1 - $hi_ancak;
                  $b = $val2 - $hi_ancak;
                  $c = $val3 - $hi_ancak;
                  $d = $val4 - $hi_ancak;

                  $data_bulan = [
                    $a == 0 ? '' : number_format($a, 0, ',', '.',),
                    $b == 0 ? '' : number_format($b, 0, ',', '.',),
                    $c == 0 ? '' : number_format($c, 0, ',', '.',),
                    $d == 0 ? '' : number_format($d, 0, ',', '.',),
                  ];

                  $hi_tkpn = get_sum_hi($ptg1, $tkpn, $pu);
                  $hl_tkpn = get_sum_hi($ptg2, $tkpn, $pu);
                  $shi_tkpn = get_sum_tsdhi($w0, $tkpn, $pu);
                  $sbi_tkpn = get_sum_sbi($bln1, $tkpn_bln, $pu);
                  $jshi = get_sdhi($w0, $tkpn, $pu);

                  $ancak_hi = get_sum_bi_ancak('b1', $tbl_ancak_panen, $pu);

                  $hi = $hi_tkpn - $ancak_hi;
                  $hl = $hl_tkpn - $ancak_hi;
                  $hi_hl = $hi - $hl;
                  $sdhi_tkpn = pembagian($shi_tkpn, $jshi);


                  $rata2 = $rata2_tkpn - $ancak_hi;
                  $sdhi = $sdhi_tkpn - $ancak_hi;
                  $sdbi_tkpn = ($sbi_tkpn + $sdhi_tkpn) / $bln1;
                  $sdbi = $sdbi_tkpn - $ancak_hi;
                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } elseif ($val['type'] == '10') {
                  $x = 31;
                  $b1 = preg_replace('/\D/', '', $bg1);
                  $b2 = preg_replace('/\D/', '', $bg2);
                  $b3 = preg_replace('/\D/', '', $bg3);
                  $b4 = preg_replace('/\D/', '', $bg4);
                  $b5 = preg_replace('/\D/', '', $bg5);
                  if ($bln1 == $b1) {
                    $val1 = $shi;
                  } else {
                    $sdhi = get_sum_tsdhi_estate($x, $b1, $tbl_tkpn_bln, $pu);
                    $sdhi2 = get_sum_tsdhi_estate($x, $b1, $tbl_tkps_bln, $pu);
                    $val1 = bagi_kali_2v_100($sdhi, $sdhi2);
                  }
                  if ($bln1 == $b2) {
                    $val2 = $shi;
                  } else {
                    $sdhi = get_sum_tsdhi_estate($x, $b2, $tbl_tkpn_bln, $pu);
                    $sdhi2 = get_sum_tsdhi_estate($x, $b2, $tbl_tkps_bln, $pu);
                    $val2 = bagi_kali_2v_100($sdhi, $sdhi2);
                  }
                  if ($bln1 == $b3) {
                    $val3 = $shi;
                  } else {
                    $sdhi = get_sum_tsdhi_estate($x, $b3, $tbl_tkpn_bln, $pu);
                    $sdhi2 = get_sum_tsdhi_estate($x, $b3, $tbl_tkps_bln, $pu);
                    $val3 = bagi_kali_2v_100($sdhi, $sdhi2);
                  }
                  if ($bln1 == $b4) {
                    $val4 = $shi;
                  } else {
                    $sdhi = get_sum_tsdhi_estate($x, $b4, $tbl_tkpn_bln, $pu);
                    $sdhi2 = get_sum_tsdhi_estate($x, $b4, $tbl_tkps_bln, $pu);
                    $val4 = bagi_kali_2v_100($sdhi, $sdhi2);
                  }

                  $data_bulan = [
                    $val1 == 0 ? '' : number_format($val1, 2, ',', '.',),
                    $val2 == 0 ? '' : number_format($val2, 2, ',', '.',),
                    $val3 == 0 ? '' : number_format($val3, 2, ',', '.',),
                    $val4 == 0 ? '' : number_format($val4, 2, ',', '.',),
                  ];


                  $ashi_hi = get_sum_hi($ptg1, $tbl_hke1, $pu);
                  $tshi_hi = get_sum_hi($ptg1, $tbl_hke2, $pu);

                  if ($ashi_hi == 0 or $tshi_hi == 0) {
                    $hi = 0;
                  } else {
                    $hi = ($ashi_hi / $tshi_hi) * 100;
                  }
                  $ashi_hl = get_sum_hi($ptg2, $tbl_hke1, $pu);
                  $tshi_hl = get_sum_hi($ptg2, $tbl_hke2, $pu);

                  if ($ashi_hl == 0 or $tshi_hl == 0) {
                    $hl = 0;
                  } else {
                    $hl = ($ashi_hl / $tshi_hl) * 100;
                  }

                  $ashi_tsdhi = get_sum_tsdhi($w0, $tbl_hke1, $pu);
                  $tshi_tsdhi = get_sum_tsdhi($w0, $tbl_hke2, $pu);
                  if ($ashi_tsdhi == 0 or $tshi_tsdhi == 0) {
                    $sdhi = 0;
                  } else {
                    $sdhi = ($ashi_tsdhi / $tshi_tsdhi) * 100;
                  }

                  $akbl = get_sum_sbi($bln1, $tbl_hke_akbk, $pu);
                  $adbl = get_sum_sbi($bln1, $tbl_hke_abdb, $pu);
                  $atbl = get_sum_sbi($bln1, $tbl_hke_abtd, $pu);

                  $ashi = get_sum_tsdhi($w0, $tbl_hke1, $pu);
                  $tshi = get_sum_tsdhi($w0, $tbl_hke2, $pu);

                  if (($akbl + $ashi) == 0 or ($adbl + $atbl + $tshi) == 0) {
                    $sdbi = 0;
                  } else {
                    $sdbi = (($akbl + $ashi) / ($akbl + $adbl + $atbl + $tshi)) * 100;
                  }
                  if ($bln1 == 1) {
                    $sdbi = $sdhi;
                  } else {
                    $sdbi = $sdbi;
                  }
                  $hi_hl = $hi - $hl;
                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 2, ',', '.'), 'sdhi' => number_format($sdhi, 2, ',', '.'), 'sdbi' => number_format($sdbi, 2, ',', '.')];
                } elseif ($val['type'] == '11') {
                  $data_bulan_jjpn = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $jjpn_bln, $pu);
                  $data_bulan = [
                    $data_bulan_jjpn[0] == 0 ? '' : number_format($data_bulan_jjpn[0], 0, ',', '.',),
                    $data_bulan_jjpn[1] == 0 ? '' : number_format($data_bulan_jjpn[1], 0, ',', '.',),
                    $data_bulan_jjpn[2] == 0 ? '' : number_format($data_bulan_jjpn[2], 0, ',', '.',),
                    $data_bulan_jjpn[3] == 0 ? '' : number_format($data_bulan_jjpn[3], 0, ',', '.',),
                  ];
                  $hi = get_sum_hi($ptg1, $jjpn, $pu);
                  $hl = get_sum_hi($ptg2, $jjpn, $pu);
                  $sdhi = get_sum_tsdhi($w0, $jjpn, $pu);
                  // $sdbi = bbc($bln1, $jjpn_bln, $pu);
                  $bulan_ini = get_sum_sbi($bln1, $jjpn_bln, $pu);
                  // $sbi = $bulan_ini * $bln1;
                  $sdbi = $bulan_ini + $sdhi;
                  // $sdbi = $sbi + $sdhi;
                  $hi_hl = $hi - $hl;
                  $rata2 = $sdhi / $w0;
                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } elseif ($val['type'] == '12') {
                  $data_bulan_jjkr = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $jjkr_bln, $pu);
                  $data_bulan = [
                    $data_bulan_jjkr[0] == 0 ? '' : number_format($data_bulan_jjkr[0], 0, ',', '.',),
                    $data_bulan_jjkr[1] == 0 ? '' : number_format($data_bulan_jjkr[1], 0, ',', '.',),
                    $data_bulan_jjkr[2] == 0 ? '' : number_format($data_bulan_jjkr[2], 0, ',', '.',),
                    $data_bulan_jjkr[3] == 0 ? '' : number_format($data_bulan_jjkr[3], 0, ',', '.',),
                  ];
                  $hi = get_sum_hi($ptg1, $jjkr, $pu);
                  $hl = get_sum_hi($ptg2, $jjkr, $pu);
                  $sdhi = get_sum_tsdhi($w0, $jjkr, $pu);
                  $sbi = get_sum_sbi($bln1, $jjkr_bln, $pu);
                  $sdbi = $sbi + $sdhi;
                  $hi_hl = $hi - $hl;
                  $rata2 = $sdhi / $w0;
                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } elseif ($val['type'] == '13') {
                  $data_bulan_rstan = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $rstn_bln, $pu);
                  $data_bulan = [
                    $data_bulan_rstan[0] == 0 ? '' : number_format($data_bulan_rstan[0], 0, ',', '.',),
                    $data_bulan_rstan[1] == 0 ? '' : number_format($data_bulan_rstan[1], 0, ',', '.',),
                    $data_bulan_rstan[2] == 0 ? '' : number_format($data_bulan_rstan[2], 0, ',', '.',),
                    $data_bulan_rstan[3] == 0 ? '' : number_format($data_bulan_rstan[3], 0, ',', '.',),
                  ];
                  $hi = get_sum_hi($ptg1, $rstn, $pu);
                  $hl = get_sum_hi($ptg2, $rstn, $pu);
                  $shi = get_sum_tsdhi($w0, $rstn, $pu);
                  $bulan_ini = get_sum_sbi($bln1, $rstn_bln, $pu);
                  $jshi = get_sdhi($w0, $rstn, $pu);
                  if ($shi == 0 or $jshi == 0) {

                    $sdhi = 0;
                  } else {

                    $sdhi =  $shi / $jshi;
                  }
                  $sdbi = ($bulan_ini + $sdhi) / $bln1;
                  // $sdbi = ($bulan_ini + $sdhi);
                  $hi_hl = $hi - $hl;
                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } elseif ($val['type'] == '14') {
                  $data_bulan = ['', '', '', ''];
                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => '', 'sdhi' => '', 'sdbi' => ''];
                } elseif ($val['type'] == '15') {
                  $b0 = (int)substr($bg1, 1);
                  $b1 = (int)substr($bg2, 1);
                  $b2 = (int)substr($bg3, 1);
                  $b3 = (int)substr($bg4, 1);
                  $data_bulan_jjpn = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $jjpn_bln, $pu);
                  $data_lspn_0 = get_sum_sdbi_total($b0, $lspn_total, $pu);
                  $data_lspn_1 = get_sum_sdbi_total($b1, $lspn_total, $pu);
                  $data_lspn_2 = get_sum_sdbi_total($b2, $lspn_total, $pu);
                  $data_lspn_3 = get_sum_sdbi_total($b3, $lspn_total, $pu);
                  $data_bulan_spht = get_sum_sdbi_est($bg1, $bg2, $bg3, $bg4, $sphti, $pu);

                  if ($data_bulan_jjpn[0] == 0 || $data_lspn_0 == 0 || $data_bulan_spht[0] == 0) {
                    $x0 = 0;
                  } else {
                    $x0 = ($data_bulan_jjpn[0] / ($data_lspn_0 * $data_bulan_spht[0])) * 100;
                  }
                  if ($data_bulan_jjpn[1] == 0 || $data_lspn_1 == 0 || $data_bulan_spht[1] == 0) {
                    $x1 = 0;
                  } else {
                    $x1 = ($data_bulan_jjpn[1] / ($data_lspn_1 * $data_bulan_spht[1])) * 100;
                  }
                  if ($data_bulan_jjpn[2] == 0 || $data_lspn_2 == 0 || $data_bulan_spht[2] == 0) {
                    $x2 = 0;
                  } else {
                    $x2 = ($data_bulan_jjpn[2] / ($data_lspn_2 * $data_bulan_spht[2])) * 100;
                  }
                  if ($data_bulan_jjpn[3] == 0 || $data_lspn_3 == 0 || $data_bulan_spht[3] == 0) {
                    $x3 = 0;
                  } else {
                    $x3 = ($data_bulan_jjpn[3] / ($data_lspn_3 * $data_bulan_spht[3])) * 100;
                  }

                  $data_bulan = [
                    $x0 == 0 ? '' : number_format($x0, 0, ',', '.'),
                    $x1 == 0 ? '' : number_format($x1, 0, ',', '.'),
                    $x2 == 0 ? '' : number_format($x2, 0, ',', '.'),
                    $x3 == 0 ? '' : number_format($x3, 0, ',', '.'),
                  ];

                  $jjgi = get_sum_hi($ptg1, $jjpn, $pu);
                  $luas_panen = get_sum_hi($ptg1, $lspn, $pu);
                  $jjgi2 = get_sum_hi($ptg2, $jjpn, $pu);
                  $luas_panen2 = get_sum_hi($ptg2, $lspn, $pu);
                  $spht = get_sum_bi($bi, $sphti, $pu);
                  $spht_bulan = get_mbsum_sbi($bln1, $sphti, $pu);

                  if ($jjgi == 0 or $luas_panen == 0 or $spht == 0) {
                    $hi = 0;
                  } else {
                    $hi = ($jjgi / ($luas_panen * $spht)) * 100;
                  }
                  if ($jjgi2 == 0 or $luas_panen2 == 0 or $spht == 0) {
                    $hl = 0;
                  } else {
                    $hl = ($jjgi2 / ($luas_panen2 * $spht)) * 100;
                  }

                  $jjgi = get_sum_tsdhi($w0, $jjpn, $pu);
                  $luas_panen = get_sum_tsdhi($w0, $lspn, $pu);


                  if ($jjgi == 0 or $luas_panen == 0 or $spht == 0) {
                    $sdhi = 0;
                  } else {
                    $sdhi = ($jjgi / ($luas_panen * $spht)) * 100;
                  }

                  $jjgi = get_sum_sbi($bln1, $jjpn_bln, $pu);
                  $luas_panen = 0;
                  for ($i = 1; $i < $bln1; $i++) {
                    $x = get_sum_sdbi_total($i, $lspn_total, $pu);
                    $luas_panen += $x;
                  }
                  // $luas_panen = get_sum_sbi($bln1, $lspn_bln, $pu);
                  // $data_lspn_0 = get_sum_sdbi_total($bln1, $lspn_total, $pu);
                  if ($jjgi == 0 or $luas_panen == 0 or $spht_bulan == 0) {
                    $sbi = 0;
                  } else {
                    $sbi = ($jjgi / ($luas_panen * $spht_bulan)) * 100;
                  }
                  $sdbi = $sbi + $sdhi;
                  $hi_hl = $hi - $hl;
                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } elseif ($val['type'] == '16') {
                  $data_bulan_actual = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $ac2023_bln, $pu);
                  $data_bulan_jjkr = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $jjkr_bln, $pu);

                  if ($data_bulan_actual[0] == 0 || $data_bulan_jjkr[0] == 0) {
                    $x0 = 0;
                  } else {
                    $x0 = ($data_bulan_actual[0] / $data_bulan_jjkr[0]) * 1000;
                  }
                  if ($data_bulan_actual[1] == 0 || $data_bulan_jjkr[1] == 0) {
                    $x1 = 0;
                  } else {
                    $x1 = ($data_bulan_actual[1] / $data_bulan_jjkr[1]) * 1000;
                  }
                  if ($data_bulan_actual[2] == 0 || $data_bulan_jjkr[2] == 0) {
                    $x2 = 0;
                  } else {
                    $x2 = ($data_bulan_actual[2] / $data_bulan_jjkr[2]) * 1000;
                  }
                  if ($data_bulan_actual[3] == 0 || $data_bulan_jjkr[3] == 0) {
                    $x3 = 0;
                  } else {
                    $x3 = ($data_bulan_actual[3] / $data_bulan_jjkr[3]) * 1000;
                  }

                  $data_bulan = [
                    $x0 == 0 ? '' : number_format($x0, 2, ',', '.'),
                    $x1 == 0 ? '' : number_format($x1, 2, ',', '.'),
                    $x2 == 0 ? '' : number_format($x2, 2, ',', '.'),
                    $x3 == 0 ? '' : number_format($x3, 2, ',', '.'),
                  ];

                  $act_hi = get_sum_hi($ptg1, $ac2023, $pu);
                  $act_hl = get_sum_hi($ptg2, $ac2023, $pu);
                  $act_sdhi = get_sum_tsdhi($w0, $ac2023, $pu);
                  $act_bulan_ini = get_sum_sbi($bln1, $ac2023_bln, $pu);
                  $act_sdbi = $act_bulan_ini + $act_sdhi;
                  $act_rata2 = $act_sdhi / $w0;

                  $jjkirim_hi = get_sum_hi($ptg1, $jjkr, $pu);
                  $jjkirim_hl = get_sum_hi($ptg2, $jjkr, $pu);

                  if ($act_hi == 0 or $jjkirim_hi == 0) {
                    $hi = 0;
                  } else {
                    $hi = ($act_hi / $jjkirim_hi) * 1000;
                  }
                  if ($act_hl == 0 or $jjkirim_hl == 0) {
                    $hl = 0;
                  } else {
                    $hl = ($act_hl / $jjkirim_hl) * 1000;
                  }
                  $hi_hl = $hi - $hl;

                  $jjkr_sdhi = get_sum_tsdhi($w0, $jjkr, $pu);
                  $jjkr_sbi = get_sum_sbi($bln1, $jjkr_bln, $pu);
                  $jjkr_rata2 = $jjkr_sdhi / $w0;
                  $jjkr_sdbi = $jjkr_sbi + $jjkr_sdhi;

                  $sdhi = ($act_sdhi / $jjkr_sdhi) * 1000;
                  $sdbi = ($act_sdbi / $jjkr_sdbi) * 1000;

                  $rata2 = ($act_rata2 / $jjkr_rata2) * 1000;
                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 2, ',', '.'), 'sdhi' => number_format($sdhi, 2, ',', '.'), 'sdbi' => number_format($sdbi, 2, ',', '.')];
                } elseif ($val['type'] == '17') {
                  $x = 31;
                  $b1 = preg_replace('/\D/', '', $bg1);
                  $b2 = preg_replace('/\D/', '', $bg2);
                  $b3 = preg_replace('/\D/', '', $bg3);
                  $b4 = preg_replace('/\D/', '', $bg4);
                  $b5 = preg_replace('/\D/', '', $bg5);
                  if ($bln1 == $b1) {
                    $val1 = $shi;
                  } else {
                    $sdhi = get_sum_tsdhi_estate($x, $b1, $prdt, $pu);
                    $sdhi2 = get_sum_tsdhi_estate($x, $b1, $tkpn_bi, $pu);
                    $ptshi = $sdhi * 1000;
                    $val1 = pembagian($ptshi, $sdhi2);
                  }
                  if ($bln1 == $b2) {
                    $val2 = $shi;
                  } else {
                    $sdhi = get_sum_tsdhi_estate($x, $b2, $prdt, $pu);
                    $sdhi2 = get_sum_tsdhi_estate($x, $b2, $tkpn_bi, $pu);
                    $ptshi = $sdhi * 1000;
                    $val2 = pembagian($ptshi, $sdhi2);
                  }
                  if ($bln1 == $b3) {
                    $val3 = $shi;
                  } else {
                    $sdhi = get_sum_tsdhi_estate($x, $b3, $prdt, $pu);
                    $sdhi2 = get_sum_tsdhi_estate($x, $b3, $tkpn_bi, $pu);
                    $ptshi = $sdhi * 1000;
                    $val3 = pembagian($ptshi, $sdhi2);
                  }
                  if ($bln1 == $b4) {
                    $val4 = $shi;
                  } else {
                    $sdhi = get_sum_tsdhi_estate($x, $b4, $prdt, $pu);
                    $sdhi2 = get_sum_tsdhi_estate($x, $b4, $tkpn_bi, $pu);
                    $ptshi = $sdhi * 1000;
                    $val4 = pembagian($ptshi, $sdhi2);
                  }

                  $data_bulan = [
                    $val1 == 0 ? '' : number_format($val1, 0, ',', '.'),
                    $val2 == 0 ? '' : number_format($val2, 0, ',', '.'),
                    $val3 == 0 ? '' : number_format($val3, 0, ',', '.'),
                    $val4 == 0 ? '' : number_format($val4, 0, ',', '.'),
                  ];

                  $actual = get_sum_hi($ptg1, $ac2023, $pu);
                  $tk_panen = get_sum_hi($ptg1, $tkpn, $pu);

                  $actual2 = get_sum_hi($ptg2, $ac2023, $pu);
                  $tk_panen2 = get_sum_hi($ptg2, $tkpn, $pu);
                  round(($prd * 1000) / $tkp, 0);


                  if ($actual == 0 or $tk_panen == 0) {
                    $hi = 0;
                  } else {
                    $hi = round(($actual * 1000) / $tk_panen, 0);
                  }

                  if ($actual2 == 0 or $tk_panen2 == 0) {
                    $hl = 0;
                  } else {
                    $hl = round(($actual2 * 1000) / $tk_panen2, 0);
                  }
                  $hi_hl = $hi - $hl;
                  $ptshi = get_sum_tsdhi($w0, $ac2023, $pu);
                  $tshi = get_sum_tsdhi($w0, $tkpn, $pu);
                  $ptshi = $ptshi * 1000;
                  if ($ptshi == 0 or $tshi == 0) {
                    $sdhi = 0;
                  } else {
                    $sdhi = ($ptshi / $tshi);
                  }

                  $psbl = get_sum_sbi($bln1, $ac2023_bln, $pu);
                  $tsbl = get_sum_sbi($bln1, $tbl_hkpn, $pu);
                  $psbl = $psbl * 1000;
                  if (($psbl + $ptshi) == 0 or ($tsbl + $tshi) == 0) {
                    $sdbi = 0;
                  } else {
                    $sdbi = (($psbl + $ptshi) / ($tsbl + $tshi));
                  }
                  if ($bln1 == 1) {
                    $sdbi = $sdhi;
                  } else {
                    $sdbi = $sdbi;
                  }
                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } elseif ($val['type'] == '18') {
                  $data_bulan_lspn = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $lspn_bln, $pu);
                  $data_bulan_tkpn = get_sum_sdbi_estate($bg1, $bg2, $bg3, $bg4, $tkpn_bln, $pu);

                  if ($data_bulan_lspn[0] == 0 || $data_bulan_tkpn[0] == 0) {
                    $x0 = 0;
                  } else {
                    $x0 = $data_bulan_lspn[0] / $data_bulan_tkpn[0];
                  }
                  if ($data_bulan_lspn[1] == 0 || $data_bulan_tkpn[1] == 0) {
                    $x1 = 0;
                  } else {
                    $x1 = $data_bulan_lspn[1] / $data_bulan_tkpn[1];
                  }
                  if ($data_bulan_lspn[2] == 0 || $data_bulan_tkpn[2] == 0) {
                    $x2 = 0;
                  } else {
                    $x2 = $data_bulan_lspn[2] / $data_bulan_tkpn[2];
                  }
                  if ($data_bulan_lspn[3] == 0 || $data_bulan_tkpn[3] == 0) {
                    $x3 = 0;
                  } else {
                    $x3 = $data_bulan_lspn[3] / $data_bulan_tkpn[3];
                  }

                  $data_bulan = [
                    number_format($x0, 2, ',', '.'),
                    number_format($x1, 2, ',', '.'),
                    number_format($x2, 2, ',', '.'),
                    number_format($x3, 2, ',', '.'),
                  ];

                  $hi_lspn = get_sum_hi($ptg1, $lspn, $pu);
                  $hi_tkpn = get_sum_hi($ptg1, $tkpn, $pu);
                  if ($hi_lspn == 0 or $hi_tkpn == 0) {
                    $hi =  0;
                  } else {
                    $hi = $hi_lspn / $hi_tkpn;
                  }

                  $hl_lspn = get_sum_hl($ptg2, $lspn, $pu);
                  $hl_tkpn = get_sum_hl($ptg2, $tkpn, $pu);

                  if ($hl_lspn == 0 or $hl_tkpn == 0) {
                    $hl =  0;
                  } else {
                    $hl = $hl_lspn / $hl_tkpn;
                  }
                  $hi_hl = $hi - $hl;


                  $shi_lspn = get_sum_tsdhi($w0, $lspn, $pu);
                  $jshi_lspn = get_sdhi($w0, $lspn, $pu);
                  $sbi_lspn = get_sum_sbi($bln1, $lspn_bln, $pu);
                  if ($shi_lspn == 0 or $jshi_lspn == 0) {
                    $sdhi_lspn = 0;
                  } else {
                    $sdhi_lspn = $shi_lspn / $jshi_lspn;
                  }

                  $sdbi_lspn = ($sbi_lspn + $sdhi_lspn) / $bln1;

                  $shi_tkpn = get_sum_tsdhi($w0, $tkpn, $pu);
                  $jshi_tkpn = get_sdhi($w0, $tkpn, $pu);
                  $sbi_tkpn = get_sum_sbi($bln1, $tkpn_bln, $pu);
                  if ($shi_tkpn == 0 or $jshi_tkpn == 0) {
                    $sdhi_tkpn = 0;
                  } else {
                    $sdhi_tkpn = $shi_tkpn / $jshi_tkpn;
                  }
                  $sdbi_tkpn = ($sbi_tkpn + $sdhi_tkpn) / $bln1;

                  if ($sdhi_lspn == 0 or $sdhi_tkpn == 0) {
                    $sdhi = 0;
                  } else {
                    $sdhi = $sdhi_lspn / $sdhi_tkpn;
                  }

                  if ($sdbi_lspn == 0 or $sdbi_tkpn == 0) {
                    $sdbi = 0;
                  } else {
                    $sdbi = $sdbi_lspn / $sdbi_tkpn;
                  }


                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 2, ',', '.'), 'sdhi' => number_format($sdhi, 2, ',', '.'), 'sdbi' => number_format($sdbi, 2, ',', '.')];
                }
              }
              $url_mutubuah = 'mutu_buah_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
              $subject3 = [
                ['type' => '1', 'url' => $url_mutubuah . 'tbl_mb_ripeness', 'subject' => 'Ripeness', 'sat' => '%'],
                ['type' => '2', 'url' => $url_mutubuah . 'tbl_mb_unripe', 'subject' => 'Unripe (A0)', 'sat' => '%'],
                ['type' => '3', 'url' => $url_mutubuah . 'tbl_mb_brondolan', 'subject' => 'Loose Fruit', 'sat' => '%'],
                ['type' => '4', 'url' => $url_mutubuah . 'tbl_mb_kontaminasi', 'subject' => 'Kontaminasi', 'sat' => '%'],
              ];

              $rpns = mysqli_query($conn, "SELECT * FROM db_mutubuah where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='RPNS'");
              $unrp = mysqli_query($conn, "SELECT * FROM db_mutubuah where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='UNRP'");
              $lose = mysqli_query($conn, "SELECT * FROM db_mutubuah where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='LOSE'");
              $kont = mysqli_query($conn, "SELECT * FROM db_mutubuah where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='KONT'");

              $rpns_bln = mysqli_query($conn, "SELECT * FROM db_mutubuah_bln where tahun='$thn1' and ket='Aktual' and id_detail='RPNS'");
              $unrp_bln = mysqli_query($conn, "SELECT * FROM db_mutubuah_bln where tahun='$thn1' and ket='Aktual' and id_detail='UNRP'");
              $lose_bln = mysqli_query($conn, "SELECT * FROM db_mutubuah_bln where tahun='$thn1' and ket='Aktual' and id_detail='LOSE'");
              $kont_bln = mysqli_query($conn, "SELECT * FROM db_mutubuah_bln where tahun='$thn1' and ket='Aktual' and id_detail='KONT'");

              $data_quality = [];
              foreach ($subject3 as $key => $val) {
                $data_quality[$key] = ['type' => $val['type'], 'url' => $val['url'], 'subject' => $val['subject'], 'satuan' => $val['sat']];

                if ($w0 <= 7) {
                  $wa = 1;
                  $wb = 7;
                } else {
                  $wa = $w0 - 6;
                  $wb = $w0;
                }
                for ($ms = $wa; $ms <= $wb; $ms++) {

                  $tg = 'tgl' . $ms;
                  if ($ms == 1) {
                    $m = 1;
                  } else {
                    $m = $ms - 1;
                  }
                  $tg2 = 'tgl' . $m;
                  if ($val['type'] == '1') {
                    $hi = get_esum_hi($tg, $rpns, $pu);
                    if ($hi == 0) {
                      $hi =  '';
                    } else {
                      $hi = $hi;
                    }
                    $data_quality[$key]['data_tgl'][] = ['hi' => $hi];
                  } elseif ($val['type'] == '2') {
                    $hi = get_esum_hi($tg, $unrp, $pu);
                    if ($hi == 0) {
                      $hi =  '';
                    } else {
                      $hi = $hi;
                    }
                    $data_quality[$key]['data_tgl'][] = ['hi' => $hi];
                  } elseif ($val['type'] == '3') {
                    $hi = get_esum_hi($tg, $lose, $pu);
                    if ($hi == 0) {
                      $hi =  '';
                    } else {
                      $hi = $hi;
                    }
                    $data_quality[$key]['data_tgl'][] = ['hi' => $hi];
                  } elseif ($val['type'] == '4') {
                    $hi = get_esum_hi($tg, $kont, $pu);
                    if ($hi == 0) {
                      $hi =  '';
                    } else {
                      $hi = $hi;
                    }
                    $data_quality[$key]['data_tgl'][] = ['hi' => $hi];
                  }
                }
                if ($val['type'] == '1') {
                  $data_bulan = get_sdbi_est($bg1, $bg2, $bg3, $bg4, $rpns_bln, $pu);
                  $hi = get_esum_hi($ptg1, $rpns, $pu);
                  $hl = get_esum_hi($ptg2, $rpns, $pu);
                  $hasil_ripe = get_esum_tsdhi_sbi($pu, $w0, $rpns, $bln1, $rpns_bln);
                  $sdhi = $hasil_ripe['shi'];
                  $sdbi = $hasil_ripe['sbi'];
                  $hi_hl = $hi - $hl;
                  if ($sdhi == 0) {
                    $sdhi =  '';
                  } else {
                    $sdhi = $sdhi;
                  }
                  if ($sdbi == 0) {
                    $sdbi =  '';
                  } else {
                    $sdbi = $sdbi;
                  }
                  if ($hi_hl == 0) {
                    $hi_hl =  '';
                  } else {
                    $hi_hl = $hi_hl;
                  }
                  if ($data_bulan == NULL) {
                    $data_bulan = [
                      '',
                      '',
                      '',
                      ''
                    ];
                  } else {
                    $data_bulan = $data_bulan;
                  }
                  $data_quality[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 2,  ',', '.'), 'sdhi' => $sdhi, 'sdbi' => $sdbi];
                } elseif ($val['type'] == '2') {
                  $data_bulan = get_sdbi_est($bg1, $bg2, $bg3, $bg4, $unrp_bln, $pu);
                  $hi = get_esum_hi($ptg1, $unrp, $pu);
                  $hl = get_esum_hi($ptg2, $unrp, $pu);
                  $hasil_ripe = get_esum_tsdhi_sbi($pu, $w0, $unrp, $bln1, $unrp_bln);
                  $sdhi = $hasil_ripe['shi'];
                  $sdbi = $hasil_ripe['sbi'];
                  $hi_hl = $hi - $hl;
                  if ($sdhi == 0) {
                    $sdhi =  '';
                  } else {
                    $sdhi = $sdhi;
                  }
                  if ($sdbi == 0) {
                    $sdbi =  '';
                  } else {
                    $sdbi = $sdbi;
                  }
                  if ($hi_hl == 0) {
                    $hi_hl =  '';
                  } else {
                    $hi_hl = $hi_hl;
                  }
                  if ($data_bulan == NULL) {
                    $data_bulan = [
                      '',
                      '',
                      '',
                      ''
                    ];
                  } else {
                    $data_bulan = $data_bulan;
                  }
                  $data_quality[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 2,  ',', '.'), 'sdhi' => $sdhi, 'sdbi' => $sdbi];
                } elseif ($val['type'] == '3') {
                  $data_bulan = get_sdbi_est($bg1, $bg2, $bg3, $bg4, $lose_bln, $pu);
                  $hi = get_esum_hi($ptg1, $lose, $pu);
                  $hl = get_esum_hi($ptg2, $lose, $pu);
                  $hasil_ripe = get_esum_tsdhi_sbi($pu, $w0, $lose, $bln1, $lose_bln);
                  $sdhi = $hasil_ripe['shi'];
                  $sdbi = $hasil_ripe['sbi'];
                  $hi_hl = $hi - $hl;
                  if ($sdhi == 0) {
                    $sdhi =  '';
                  } else {
                    $sdhi = $sdhi;
                  }
                  if ($sdbi == 0) {
                    $sdbi =  '';
                  } else {
                    $sdbi = $sdbi;
                  }
                  if ($hi_hl == 0) {
                    $hi_hl =  '';
                  } else {
                    $hi_hl = $hi_hl;
                  }
                  if ($data_bulan == NULL) {
                    $data_bulan = [
                      '',
                      '',
                      '',
                      ''
                    ];
                  } else {
                    $data_bulan = $data_bulan;
                  }
                  $data_quality[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 2,  ',', '.'), 'sdhi' => $sdhi, 'sdbi' => $sdbi];
                } elseif ($val['type'] == '4') {
                  $data_bulan = get_sdbi_est($bg1, $bg2, $bg3, $bg4, $kont_bln, $pu);
                  $hi = get_esum_hi($ptg1, $kont, $pu);
                  $hl = get_esum_hi($ptg2, $kont, $pu);
                  $hasil_ripe = get_esum_tsdhi_sbi($pu, $w0, $kont, $bln1, $kont_bln);
                  $sdhi = $hasil_ripe['shi'];
                  $sdbi = $hasil_ripe['sbi'];
                  $hi_hl = $hi - $hl;
                  if ($sdhi == 0) {
                    $sdhi =  '';
                  } else {
                    $sdhi = $sdhi;
                  }
                  if ($sdbi == 0) {
                    $sdbi =  '';
                  } else {
                    $sdbi = $sdbi;
                  }
                  if ($hi_hl == 0) {
                    $hi_hl =  '';
                  } else {
                    $hi_hl = $hi_hl;
                  }
                  if ($data_bulan == NULL) {
                    $data_bulan = [
                      '',
                      '',
                      '',
                      ''
                    ];
                  } else {
                    $data_bulan = $data_bulan;
                  }
                  $data_quality[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 2,  ',', '.'), 'sdhi' => $sdhi, 'sdbi' => $sdbi];
                }
              }
              ?>

              <tr class="fw-bold" style="border: 1px solid black">
                <td class="td" style="vertical-align:middle;text-align:left;background-color:#FFC" colspan="18">FFB PRODUCTION</td>
              </tr>

              <?php
              foreach ($data_production as $k => $row) {
                if ($row['type'] == '5' || $row['type'] == '6' || $row['type'] == '7') {
                  $bg = '#CFF';
                } else {
                  $bg = '';
                }

              ?>
                <tr class="fw-bold">
                  <td class="td1 fw-bold" style="vertical-align:middle;text-align:left;"><?= $k + 1 ?></td>
                  <?php
                  if ($row['url'] != '') {
                  ?>
                    <td class="td2 fw-bold" style="vertical-align:middle;text-align:left;background-color:<?= $bg ?>">
                      <a target="_blank" href="<?= $row['url'] ?>"><?= $row['subject'] ?>
                      </a>
                    </td>
                  <?php
                  } else {
                  ?>
                    <td class="td2 fw-bold" style="vertical-align:middle;text-align:left;background-color:<?= $bg ?>"><?= $row['subject'] ?></td>
                  <?php
                  }
                  ?>

                  <td class="td3 fw-bold" style="vertical-align:middle;text-align:center;background-color:<?= $bg ?>"><?= $row['satuan'] ?></td>

                  <?php
                  foreach ($row['data_bulan'] as $val) {
                    if ($row['type'] == '5' || $row['type'] == '6') {
                      if ($val == '') {
                        $color_val = $bg;
                        $text_color_val = '';
                      } elseif ($val < 90) {
                        $color_val = 'red';
                        $text_color_val = 'white';
                      } elseif ($val > 99) {
                        $color_val = 'lime';
                        $text_color_val = 'black';
                      } else {
                        $color_val = 'yellow';
                        $text_color_val = 'black';
                      }
                    } elseif ($row['type'] == '7') {
                      if ($val == '') {
                        $color_val = $bg;
                        $text_color_val = '';
                      } elseif ($val < -10) {
                        $color_val = 'red';
                        $text_color_val = 'white';
                      } elseif ($val > 0) {
                        $color_val = 'lime';
                        $text_color_val = 'black';
                      } else {
                        $color_val = 'yellow';
                        $text_color_val = 'black';
                      }
                    } else {
                      if (($val - $row2['hl']) < 0) {
                        $text_color_val = '#F00';
                        $color_val = $bg;
                      } else {
                        $text_color_val = '#000';
                        $color_val = $bg;
                      }
                    }
                  ?>
                    <td style="vertical-align:middle;text-align:right;background-color:<?= $color_val ?>;color:<?= $text_color_val ?>"><?= $val == 0 || $val == '0,00' ? '' : $val  ?></td>
                  <?php } ?>


                  <?php foreach ($row['data_tgl'] as $row2) {
                    if ($row2['hi'] === 'inf') {
                      $hi_color = '';
                      $text_color_hi = '';
                    } elseif ($row['type'] == '5' || $row['type'] == '6') {
                      if ($row2['hi'] == '') {
                        $hi_color = $bg;
                        $text_color_hi = '';
                      } elseif ($row2['hi'] < 90) {
                        $hi_color = 'red';
                        $text_color_hi = 'white';
                      } elseif ($row2['hi'] > 99) {
                        $hi_color = 'lime';
                        $text_color_hi = 'black';
                      } else {
                        $hi_color = 'yellow';
                        $text_color_hi = 'black';
                      }
                    } elseif ($row['type'] == '7') {
                      if ($row2['hi'] == '') {
                        $hi_color = $bg;
                        $text_color_hi = '';
                      } elseif ($row2['hi'] < -10) {
                        $hi_color = 'red';
                        $text_color_hi = 'white';
                      } elseif ($row2['hi'] > 0) {
                        $hi_color = 'lime';
                        $text_color_hi = 'black';
                      } else {
                        $hi_color = 'yellow';
                        $text_color_hi = 'black';
                      }
                    } else {

                      if (($row2['hi'] - $row2['hl']) < 0) {
                        $text_color_hi = '#F00';
                        $hi_color = '';
                      } else {
                        $text_color_hi = '#000';
                        $hi_color = '';
                      }
                    }
                  ?>
                    <td style="vertical-align:middle;text-align:right;background-color:<?= $hi_color ? $hi_color : $bg ?>;color:<?= $text_color_hi ?>"><?= ($row2['hi'] === 'inf' || $row2['hi'] == 0) ? '' : $row2['hi'] ?></td>
                  <?php }
                  if ($row['hi_hl'] > 0) {
                    $color = '#0F0';
                    $var = '▲';
                    $bg_color = '#0F0';
                    $text_color = '000';
                  } elseif ($row['hi_hl'] == '') {
                    $color = '';
                    $var = '';
                    $bg_color = '';
                    $text_color = '';
                  } else {
                    $color = '#F00';
                    $var = '▼';
                    $bg_color = '#F00';
                    $text_color = '#fff';
                  }
                  if ($row['type'] == '5' || $row['type'] == '6') {

                    if ($row['sdhi'] == '') {
                      $sdhi_color = $bg;
                      $text_color_sdhi = '';
                    } elseif ($row['sdhi'] < 90) {
                      $sdhi_color = 'red';
                      $text_color_sdhi = 'white';
                    } elseif ($row['sdhi'] > 99) {
                      $sdhi_color = 'lime';
                      $text_color_sdhi = 'black';
                    } else {
                      $sdhi_color = 'yellow';
                      $text_color_sdhi = 'black';
                    }
                    if ($row['sdbi'] == '') {
                      $sdbi_color = $bg;
                      $text_color_sdbi = '';
                    } elseif ($row['sdbi'] < 90) {
                      $sdbi_color = 'red';
                      $text_color_sdbi = 'white';
                    } elseif ($row['sdbi'] > 99) {
                      $sdbi_color = 'lime';
                      $text_color_sdbi = 'black';
                    } else {
                      $sdbi_color = 'yellow';
                      $text_color_sdbi = 'black';
                    }
                  } elseif ($row['type'] == '7') {

                    if ($row['sdhi'] == '') {
                      $sdhi_color = $bg;
                      $text_color_sdhi = '';
                    } elseif ($row['sdhi'] < -10) {
                      $sdhi_color = 'red';
                      $text_color_sdhi = 'white';
                    } elseif ($row['sdhi'] > 0) {
                      $sdhi_color = 'lime';
                      $text_color_sdhi = 'black';
                    } else {
                      $sdhi_color = 'yellow';
                      $text_color_sdhi = 'black';
                    }
                    if ($row['sdbi'] == '') {
                      $sdbi_color = $bg;
                      $text_color_sdbi = '';
                    } elseif ($row['sdbi'] < -10) {
                      $sdbi_color = 'red';
                      $text_color_sdbi = 'white';
                    } elseif ($row['sdbi'] > 0) {
                      $sdbi_color = 'lime';
                      $text_color_sdbi = 'black';
                    } else {
                      $sdbi_color = 'yellow';
                      $text_color_sdbi = 'black';
                    }
                  }


                  ?>
                  <td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?= $bg ?>;color:<?= $color ?>"><?= $var ?></td>
                  <td style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ? $bg_color : $bg ?>;color:<?= $text_color ?>"><?= $row['hi_hl'] ?></td>

                  <td style="vertical-align:middle;text-align:right;background-color:<?= $sdhi_color ? $sdhi_color : $bg ?>;color:<?= $text_color_sdhi ?>"><?= $row['sdhi'] ?></td>
                  <td style="vertical-align:middle;text-align:right;background-color:<?= $sdbi_color ? $sdbi_color : $bg ?>;color:<?= $text_color_sdbi ?>"><?= $row['sdbi'] ?></td>
                </tr>
              <?php
              } ?>

              <tr class="fw-bold" style="border: 1px solid black">
                <td class="td" style="vertical-align:middle;text-align:left;background-color:#FFC" colspan="18">HARVESTING MANAGEMENT</td>
              </tr>
              <?php
              foreach ($data_harvesting as $k => $row) {
                if ($row['type'] == '4') {
                  $text = 'red';
                  $bg = '#CFF';
                } elseif ($row['type'] == '6' || $row['type'] == '9' || $row['type'] == '10' || $row['type'] == '15' || $row['type'] == '16' || $row['subject'] == '17' || $row['type'] == '18') {
                  $text = '#000';
                  $bg = '#CFF';
                } else {
                  $text = '';
                  $bg = '';
                }
              ?>
                <tr class="fw-bold">
                  <td class="fw-bold td1" style="vertical-align:middle;text-align:left;"><?= $k + 1 ?></td>
                  <?php
                  if ($row['url'] != '') {
                  ?>
                    <td class="fw-bold td2" style="vertical-align:middle;text-align:left;color:<?= $text ?>;background-color:<?= $bg ?>">
                      <a target="_blank" href="<?= $row['url'] ?>"><?= $row['subject'] ?>
                      </a>
                    </td>
                  <?php
                  } else {
                  ?>
                    <td class="fw-bold td2" style="vertical-align:middle;text-align:left;color:<?= $text ?>;background-color:<?= $bg ?>"><?= $row['subject'] ?></td>
                  <?php
                  }
                  ?>

                  <td class="fw-bold td3" style="vertical-align:middle;text-align:center;color:<?= $text ?>;background-color:<?= $bg ?>"><?= $row['satuan'] ?></td>

                  <?php
                  foreach ($row['data_bulan'] as $val) {
                    if ($row['type'] == '9' && $val < 0) {
                      $text_color_val = '#F00';
                    } elseif ($row['type'] == '4' && $val > 0) {
                      $text_color_val = '#F00';
                    } else {
                      $text_color_val = '#000';
                    }
                  ?>
                    <td class="fw-bold" style="vertical-align:middle;text-align:right;color:<?= $text_color_val ?>;background-color:<?= $bg ?>"><?= $val == '0,00' ? '' : $val ?></td>
                  <?php } ?>

                  <?php

                  foreach ($row['data_tgl'] as $row2) {
                    if ($row['type'] == '2' || $row['type'] == '3' || $row['type'] == '7' || $row['type'] == '8' || $row['type'] == '10' || $row['type'] == '11' || $row['type'] == '12' || $row['type'] == '15' || $row['type'] == '16' || $row['type'] == '17') {
                      if (($row2['hi'] - $row2['hl']) < 0) {
                        $color = '#F00';
                      } else {
                        $color = '';
                      }
                    } elseif ($row['type'] == '5' || $row['type'] == '6' || $row['type'] == '13') {
                      if (($row2['hi'] - $row2['hl']) > 0) {
                        $color = '#F00';
                      } else {
                        $color = '';
                      }
                    } elseif ($row['type'] == '4') {

                      if ($row2['hi'] > 0) {
                        $color = '#F00';
                      } else {
                        $color = '';
                      }
                    } elseif ($row['type'] == '9') {
                      if ($row2['hi'] < 0) {
                        $color = '#F00';
                      } else {
                        $color = '';
                      }
                    } elseif ($row['type'] == '18') {
                      if ($row2['hi'] < $row2['hl']) {
                        $color = '#F00';
                      } else {
                        $color = '';
                      }
                    } else {
                      $color = '';
                    }
                  ?>
                    <td style="vertical-align:middle;text-align:right;background-color:<?= $bg ?>;color:<?= $color ?>"><?= $row2['hi'] == '0,00' ? '' : $row2['hi'] ?></td>
                  <?php
                  } ?>

                  <?php

                  if ($row['type'] == '1' || $row['type'] == '2' || $row['type'] == '3' || $row['type'] == '7' || $row['type'] == '8' || $row['type'] == '9' || $row['type'] == '11' || $row['type'] == '12' || $row['type'] == '15') {
                    if ($row['hi_hl'] < 0) {
                      $color = '#F00';
                      $var = '▼';
                      $bg_color = '#F00';
                      $text_color = '#fff';
                    } elseif ($row['hi_hl'] == '' || $row['hi_hl'] == NULL || $row['hi_hl'] == 0) {

                      $color = '';
                      $var = '';
                      $bg_color = '';
                      $text_color = '';
                    } else {
                      $color = '#0F0';
                      $var = '▲';
                      $bg_color = '#0F0';
                      $text_color = '000';
                    }
                  } elseif ($row['type'] == '10' || $row['type'] == '16' || $row['type'] == '17' || $row['type'] == '18') {
                    if ($row['hi_hl'] < number_format(0, 2,  ',', '.')) {
                      $color = '#F00';
                      $var = '▼';
                      $bg_color = '#F00';
                      $text_color = '#fff';
                    } elseif ($row['hi_hl'] == '' || $row['hi_hl'] == NULL || $row['hi_hl'] == number_format(0, 2,  ',', '.')) {

                      $color = '';
                      $var = '';
                      $bg_color = '';
                      $text_color = '';
                    } else {
                      $color = '#0F0';
                      $var = '▲';
                      $bg_color = '#0F0';
                      $text_color = '000';
                    }
                  } elseif ($row['type'] == '4' || $row['type'] == '5' || $row['type'] == '6' || $row['type'] == '13') {
                    if ($row['hi_hl'] > number_format(0, 2,  ',', '.')) {
                      $color = '#F00';
                      $var = '▼';
                      $bg_color = '#F00';
                      $text_color = '#fff';
                    } elseif ($row['hi_hl'] == '' || $row['hi_hl'] == number_format(0, 2,  ',', '.')) {
                      $color = '';
                      $var = '';
                      $bg_color = '';
                      $text_color = '';
                    } else {
                      $color = '#0F0';
                      $var = '▲';
                      $bg_color = '#0F0';
                      $text_color = '000';
                    }
                  } else {
                    $color = '';
                    $var = '';
                    $bg_color = '';
                    $text_color = '';
                  }



                  if ($row['type'] == '9') {
                    if ($row['sdhi'] < 0) {
                      $text_color_sdhi = '#F00';
                    } else {
                      $text_color_sdhi = '#000';
                    }
                    if ($row['sdbi'] < 0) {
                      $text_color_sdbi = '#F00';
                    } else {
                      $text_color_sdbi = '#000';
                    }
                  } elseif ($row['type'] == '4') {
                    if ($row['sdhi'] > 0) {
                      $text_color_sdhi = '#F00';
                    } else {
                      $text_color_sdhi = '#000';
                    }
                    if ($row['sdbi'] > 0) {
                      $text_color_sdbi = '#F00';
                    } else {
                      $text_color_sdbi = '#000';
                    }
                  } else {
                    $text_color_sdhi = '#000';
                    $text_color_sdbi = '#000';
                  }


                  ?>

                  <td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?= $bg ?>;color:<?= $color ?>"><?= $var ?></td>
                  <td style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ? $bg_color : $bg ?>;color:<?= $text_color ?>"><?= $row['hi_hl'] ? $row['hi_hl'] : '' ?></td>
                  <!-- <td style="vertical-align:middle;text-align:right;background-color:<?= $bg ?>"><?= $row['rata2'] ?></td> -->
                  <td style="vertical-align:middle;text-align:right;background-color:<?= $bg ?>;color:<?= $text_color_sdhi ?>"><?= $row['sdhi'] ?></td>
                  <td style="vertical-align:middle;text-align:right;background-color:<?= $bg ?>;color:<?= $text_color_sdbi ?>"><?= $row['sdbi'] ?></td>
                </tr>
              <?php
              } ?>

              <tr class="fw-bold" style="border: 1px solid black">
                <td class="td" style="vertical-align:middle;text-align:left;background-color:#FFC" colspan="18">FFB QUALITY</td>
              </tr>
              <?php
              foreach ($data_quality as $k => $row) {

              ?>
                <tr class="fw-bold">
                  <td class="fw-bold td1" style="vertical-align:middle;text-align:left;"><?= $k + 1 ?></td>
                  <?php
                  if ($row['url'] != '') {
                  ?>
                    <td class="fw-bold td2" style="vertical-align:middle;text-align:left;">
                      <a target="_blank" href="<?= $row['url'] ?>"><?= $row['subject'] ?>
                      </a>
                    </td>
                  <?php
                  } else {
                  ?>
                    <td class="fw-bold td2" style="vertical-align:middle;text-align:left;"><?= $row['subject'] ?></td>
                  <?php
                  }
                  ?>
                  <td class="fw-bold td3" style="vertical-align:middle;text-align:center;"><?= $row['satuan'] ?></td>

                  <?php
                  foreach ($row['data_bulan'] as $val) {
                    if ($row['type'] == '1') {
                      if ($val > $poor_ripe1 and $val <= $poor_ripe2) {
                        $color = '#FFF';
                        $bg_color = $merah;
                      } elseif ($val > $sati_ripe1 and $val <= $sati_ripe2) {
                        $color = '#000';
                        $bg_color = $lime;
                      } elseif ($val > $fair_ripe1 and $val <= $fair_ripe2) {
                        $color = '#000';
                        $bg_color = $kuning;
                      } elseif ($val > $good_ripe1 and $val <= $good_ripe2) {
                        $color = '#000';
                        $bg_color = $hijau;
                      } else {
                        $color = '#000';
                        $bg_color = '';
                      }
                    } elseif ($row['type'] == '2') {
                      if ($val > $poor_unripe1 and $val <= $poor_unripe2) {
                        $color = '#FFF';
                        $bg_color = $merah;
                      } elseif ($val > $sati_unripe1 and $val <= $sati_unripe2) {
                        $color = '#000';
                        $bg_color = $lime;
                      } elseif ($val > $fair_unripe1 and $val <= $fair_unripe2) {
                        $color = '#000';
                        $bg_color = $kuning;
                      } elseif ($val > $good_unripe1 and $val <= $good_unripe2) {
                        $color = '#000';
                        $bg_color = $hijau;
                      } else {
                        $color = '#000';
                        $bg_color = '';
                      }
                    } elseif ($row['type'] == '3') {

                      if ($val > $poor_brondol1 and $val <= $poor_brondol2) {
                        $color = '#FFF';
                        $bg_color = $merah;
                      } elseif ($val > $sati_brondol1 and $val <= $sati_brondol2) {
                        $color = '#000';
                        $bg_color = $lime;
                      } elseif ($val > $fair_brondol1 and $val <= $fair_brondol2) {
                        $color = '#000';
                        $bg_color = $kuning;
                      } elseif ($val > $good_brondol1 and $val <= $good_brondol2) {
                        $color = '#000';
                        $bg_color = $hijau;
                      } else {
                        $color = '#000';
                        $bg_color = '';
                      }
                    } elseif ($row['type'] == '4') {
                      if ($val > $poor_kontaminasi1 and $val <= $poor_kontaminasi2) {
                        $color = '#FFF';
                        $bg_color = $merah;
                      } elseif ($val > $sati_kontaminasi1 and $val <= $sati_kontaminasi2) {
                        $color = '#000';
                        $bg_color = $lime;
                      } elseif ($val > $fair_kontaminasi1 and $val <= $fair_kontaminasi2) {
                        $color = '#000';
                        $bg_color = $kuning;
                      } elseif ($val > $good_kontaminasi1 and $val <= $good_kontaminasi2) {
                        $color = '#000';
                        $bg_color = $hijau;
                      } else {
                        $color = '#000';
                        $bg_color = '';
                      }
                    }

                  ?>
                    <td style="vertical-align:middle;text-align:right;color:<?= $color ?>;background-color: <?= $bg_color ?>;"><?= $val == 0 || $val == '0,00' ? '' : number_format($val, 2,  ',', '.') ?></td>
                  <?php
                  }
                  ?>


                  <?php foreach ($row['data_tgl'] as $row2) {
                    if ($row['type'] == '1') {
                      if ($row2['hi'] > $poor_ripe1 and $row2['hi'] <= $poor_ripe2) {
                        $color = '#FFF';
                        $bg_color = $merah;
                      } elseif ($row2['hi'] > $sati_ripe1 and $row2['hi'] <= $sati_ripe2) {
                        $color = '#000';
                        $bg_color = $lime;
                      } elseif ($row2['hi'] > $fair_ripe1 and $row2['hi'] <= $fair_ripe2) {
                        $color = '#000';
                        $bg_color = $kuning;
                      } elseif ($row2['hi'] > $good_ripe1 and $row2['hi'] <= $good_ripe2) {
                        $color = '#000';
                        $bg_color = $hijau;
                      } else {
                        $color = '#000';
                        $bg_color = '';
                      }
                    } elseif ($row['type'] == '2') {
                      if ($row2['hi'] > $poor_unripe1 and $row2['hi'] <= $poor_unripe2) {
                        $color = '#FFF';
                        $bg_color = $merah;
                      } elseif ($row2['hi'] > $sati_unripe1 and $row2['hi'] <= $sati_unripe2) {
                        $color = '#000';
                        $bg_color = $lime;
                      } elseif ($row2['hi'] > $fair_unripe1 and $row2['hi'] <= $fair_unripe2) {
                        $color = '#000';
                        $bg_color = $kuning;
                      } elseif ($row2['hi'] > $good_unripe1 and $row2['hi'] <= $good_unripe2) {
                        $color = '#000';
                        $bg_color = $hijau;
                      } else {
                        $color = '#000';
                        $bg_color = '';
                      }
                    } elseif ($row['type'] == '3') {

                      if ($row2['hi'] > $poor_brondol1 and $row2['hi'] <= $poor_brondol2) {
                        $color = '#FFF';
                        $bg_color = $merah;
                      } elseif ($row2['hi'] > $sati_brondol1 and $row2['hi'] <= $sati_brondol2) {
                        $color = '#000';
                        $bg_color = $lime;
                      } elseif ($row2['hi'] > $fair_brondol1 and $row2['hi'] <= $fair_brondol2) {
                        $color = '#000';
                        $bg_color = $kuning;
                      } elseif ($row2['hi'] > $good_brondol1 and $row2['hi'] <= $good_brondol2) {
                        $color = '#000';
                        $bg_color = $hijau;
                      } else {
                        $color = '#000';
                        $bg_color = '';
                      }
                    } elseif ($row['type'] == '4') {
                      if ($row2['hi'] > $poor_kontaminasi1 and $row2['hi'] <= $poor_kontaminasi2) {
                        $color = '#FFF';
                        $bg_color = $merah;
                      } elseif ($row2['hi'] > $sati_kontaminasi1 and $row2['hi'] <= $sati_kontaminasi2) {
                        $color = '#000';
                        $bg_color = $lime;
                      } elseif ($row2['hi'] > $fair_kontaminasi1 and $row2['hi'] <= $fair_kontaminasi2) {
                        $color = '#000';
                        $bg_color = $kuning;
                      } elseif ($row2['hi'] > $good_kontaminasi1 and $row2['hi'] <= $good_kontaminasi2) {
                        $color = '#000';
                        $bg_color = $hijau;
                      } else {
                        $color = '#000';
                        $bg_color = '';
                      }
                    }
                  ?>
                    <td style="vertical-align:middle;text-align:right;color:<?= $color ?>;background-color: <?= $bg_color ?>;"><?= number_format($row2['hi'], 2,  ',', '.') ?></td>
                  <?php } ?>
                  <?php
                  if ($row['type'] == '1' || $row['type'] == '3') {
                    if ($row['hi_hl'] < number_format(0, 2,  ',', '.')) {
                      $color = '#F00';
                      $var = '▼';
                      $bg_color = '#F00';
                      $text_color = '#fff';
                    } elseif ($row['hi_hl'] == '') {
                      $color = '';
                      $var = '';
                      $bg_color = '';
                      $text_color = '';
                    } else {
                      $color = '#0F0';
                      $var = '▲';
                      $bg_color = '#0F0';
                      $text_color = '000';
                    }
                  } elseif ($row['type'] == '2' || $row['type'] == '4') {
                    if ($row['hi_hl'] > number_format(0, 2, ',', '.')) {
                      $color = '#F00';
                      $var = '▼';
                      $bg_color = '#F00';
                      $text_color = '#fff';
                    } elseif ($row['hi_hl'] == number_format(0, 2,  ',', '.') || $row['hi_hl'] == '' || $row['hi_hl'] == NULL) {
                      $color = '';
                      $var = '';
                      $bg_color = '';
                      $text_color = '';
                    } else {
                      $color = '#0F0';
                      $var = '▲';
                      $bg_color = '#0F0';
                      $text_color = '000';
                    }
                  }
                  ?>
                  <td class="td" style="font-size:20px;vertical-align:middle;text-align:center;color:<?= $color ?>"><?= $var ?></td>
                  <td style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ? $bg_color : '' ?>;color:<?= $text_color ?>"><?= $row['hi_hl'] ?></td>

                  <?php
                  if ($row['type'] == '1') {
                    if ($row['rata2'] > $poor_ripe1 and $row['rata2'] <= $poor_ripe2) {
                      $color_rata2 = '#FFF';
                      $bg_color_rata2 = $merah;
                    } elseif ($row['rata2'] > $sati_ripe1 and $row['rata2'] <= $sati_ripe2) {
                      $color_rata2 = '#000';
                      $bg_color_rata2 = $lime;
                    } elseif ($row['rata2'] > $fair_ripe1 and $row['rata2'] <= $fair_ripe2) {
                      $color_rata2 = '#000';
                      $bg_color_rata2 = $kuning;
                    } elseif ($row['rata2'] > $good_ripe1 and $row['rata2'] <= $good_ripe2) {
                      $color_rata2 = '#000';
                      $bg_color_rata2 = $hijau;
                    } else {
                      $color_rata2 = '#000';
                      $bg_color_rata2 = '';
                    }

                    if ($row['sdhi'] > $poor_ripe1 and $row['sdhi'] <= $poor_ripe2) {
                      $color_sdhi = '#FFF';
                      $bg_color_sdhi = $merah;
                    } elseif ($row['sdhi'] > $sati_ripe1 and $row['sdhi'] <= $sati_ripe2) {
                      $color_sdhi = '#000';
                      $bg_color_sdhi = $lime;
                    } elseif ($row['sdhi'] > $fair_ripe1 and $row['sdhi'] <= $fair_ripe2) {
                      $color_sdhi = '#000';
                      $bg_color_sdhi = $kuning;
                    } elseif ($row['sdhi'] > $good_ripe1 and $row['sdhi'] <= $good_ripe2) {
                      $color_sdhi = '#000';
                      $bg_color_sdhi = $hijau;
                    } else {
                      $color_sdhi = '#000';
                      $bg_color_sdhi = '';
                    }

                    if ($row['sdbi'] > $poor_ripe1 and $row['sdbi'] <= $poor_ripe2) {
                      $color_sdbi = '#FFF';
                      $bg_color_sdbi = $merah;
                    } elseif ($row['sdbi'] > $sati_ripe1 and $row['sdbi'] <= $sati_ripe2) {
                      $color_sdbi = '#000';
                      $bg_color_sdbi = $lime;
                    } elseif ($row['sdbi'] > $fair_ripe1 and $row['sdbi'] <= $fair_ripe2) {
                      $color_sdbi = '#000';
                      $bg_color_sdbi = $kuning;
                    } elseif ($row['sdbi'] > $good_ripe1 and $row['sdbi'] <= $good_ripe2) {
                      $color_sdbi = '#000';
                      $bg_color_sdbi = $hijau;
                    } else {
                      $color_sdbi = '#000';
                      $bg_color_sdbi = '';
                    }
                  } elseif ($row['type'] == '2') {
                    if ($row['rata2'] > $poor_unripe1 and $row['rata2'] <= $poor_unripe2) {
                      $color_rata2 = '#FFF';
                      $bg_color_rata2 = $merah;
                    } elseif ($row['rata2'] > $sati_unripe1 and $row['rata2'] <= $sati_unripe2) {
                      $color_rata2 = '#000';
                      $bg_color_rata2 = $lime;
                    } elseif ($row['rata2'] > $fair_unripe1 and $row['rata2'] <= $fair_unripe2) {
                      $color_rata2 = '#000';
                      $bg_color_rata2 = $kuning;
                    } elseif ($row['rata2'] > $good_unripe1 and $row['rata2'] <= $good_unripe2) {
                      $color_rata2 = '#000';
                      $bg_color_rata2 = $hijau;
                    } else {
                      $color_rata2 = '#000';
                      $bg_color_rata2 = '';
                    }

                    if ($row['sdhi'] > $poor_unripe1 and $row['sdhi'] <= $poor_unripe2) {
                      $color_sdhi = '#FFF';
                      $bg_color_sdhi = $merah;
                    } elseif ($row['sdhi'] > $sati_unripe1 and $row['sdhi'] <= $sati_unripe2) {
                      $color_sdhi = '#000';
                      $bg_color_sdhi = $lime;
                    } elseif ($row['sdhi'] > $fair_unripe1 and $row['sdhi'] <= $fair_unripe2) {
                      $color_sdhi = '#000';
                      $bg_color_sdhi = $kuning;
                    } elseif ($row['sdhi'] > $good_unripe1 and $row['sdhi'] <= $good_unripe2) {
                      $color_sdhi = '#000';
                      $bg_color_sdhi = $hijau;
                    } else {
                      $color_sdhi = '#000';
                      $bg_color_sdhi = '';
                    }
                    if ($row['sdbi'] > $poor_unripe1 and $row['sdbi'] <= $poor_unripe2) {
                      $color_sdbi = '#FFF';
                      $bg_color_sdbi = $merah;
                    } elseif ($row['sdbi'] > $sati_unripe1 and $row['sdbi'] <= $sati_unripe2) {
                      $color_sdbi = '#000';
                      $bg_color_sdbi = $lime;
                    } elseif ($row['sdbi'] > $fair_unripe1 and $row['sdbi'] <= $fair_unripe2) {
                      $color_sdbi = '#000';
                      $bg_color_sdbi = $kuning;
                    } elseif ($row['sdbi'] > $good_unripe1 and $row['sdbi'] <= $good_unripe2) {
                      $color_sdbi = '#000';
                      $bg_color_sdbi = $hijau;
                    } else {
                      $color_sdbi = '#000';
                      $bg_color_sdbi = '';
                    }
                  } elseif ($row['type'] == '3') {

                    if ($row['rata2'] > $poor_brondol1 and $row['rata2'] <= $poor_brondol2) {
                      $color_rata2 = '#FFF';
                      $bg_color_rata2 = $merah;
                    } elseif ($row['rata2'] > $sati_brondol1 and $row['rata2'] <= $sati_brondol2) {
                      $color_rata2 = '#000';
                      $bg_color_rata2 = $lime;
                    } elseif ($row['rata2'] > $fair_brondol1 and $row['rata2'] <= $fair_brondol2) {
                      $color_rata2 = '#000';
                      $bg_color_rata2 = $kuning;
                    } elseif ($row['rata2'] > $good_brondol1 and $row['rata2'] <= $good_brondol2) {
                      $color_rata2 = '#000';
                      $bg_color_rata2 = $hijau;
                    } else {
                      $color_rata2 = '#000';
                      $bg_color_rata2 = '';
                    }
                    if ($row['sdhi'] > $poor_brondol1 and $row['sdhi'] <= $poor_brondol2) {
                      $color_sdhi = '#FFF';
                      $bg_color_sdhi = $merah;
                    } elseif ($row['sdhi'] > $sati_brondol1 and $row['sdhi'] <= $sati_brondol2) {
                      $color_sdhi = '#000';
                      $bg_color_sdhi = $lime;
                    } elseif ($row['sdhi'] > $fair_brondol1 and $row['sdhi'] <= $fair_brondol2) {
                      $color_sdhi = '#000';
                      $bg_color_sdhi = $kuning;
                    } elseif ($row['sdhi'] > $good_brondol1 and $row['sdhi'] <= $good_brondol2) {
                      $color_sdhi = '#000';
                      $bg_color_sdhi = $hijau;
                    } else {
                      $color_sdhi = '#000';
                      $bg_color_sdhi = '';
                    }
                    if ($row['sdbi'] > $poor_brondol1 and $row['sdbi'] <= $poor_brondol2) {
                      $color_sdbi = '#FFF';
                      $bg_color_sdbi = $merah;
                    } elseif ($row['sdbi'] > $sati_brondol1 and $row['sdbi'] <= $sati_brondol2) {
                      $color_sdbi = '#000';
                      $bg_color_sdbi = $lime;
                    } elseif ($row['sdbi'] > $fair_brondol1 and $row['sdbi'] <= $fair_brondol2) {
                      $color_sdbi = '#000';
                      $bg_color_sdbi = $kuning;
                    } elseif ($row['sdbi'] > $good_brondol1 and $row['sdbi'] <= $good_brondol2) {
                      $color_sdbi = '#000';
                      $bg_color_sdbi = $hijau;
                    } else {
                      $color_sdbi = '#000';
                      $bg_color_sdbi = '';
                    }
                  } elseif ($row['type'] == '4') {
                    if ($row['rata2'] > $poor_kontaminasi1 and $row['rata2'] <= $poor_kontaminasi2) {
                      $color_rata2 = '#FFF';
                      $bg_color_rata2 = $merah;
                    } elseif ($row['rata2'] > $sati_kontaminasi1 and $row['rata2'] <= $sati_kontaminasi2) {
                      $color_rata2 = '#000';
                      $bg_color_rata2 = $lime;
                    } elseif ($row['rata2'] > $fair_kontaminasi1 and $row['rata2'] <= $fair_kontaminasi2) {
                      $color_rata2 = '#000';
                      $bg_color_rata2 = $kuning;
                    } elseif ($row['rata2'] > $good_kontaminasi1 and $row['rata2'] <= $good_kontaminasi2) {
                      $color_rata2 = '#000';
                      $bg_color_rata2 = $hijau;
                    } else {
                      $color_rata2 = '#000';
                      $bg_color_rata2 = '';
                    }
                    if ($row['sdhi'] > $poor_kontaminasi1 and $row['sdhi'] <= $poor_kontaminasi2) {
                      $color_sdhi = '#FFF';
                      $bg_color_sdhi = $merah;
                    } elseif ($row['sdhi'] > $sati_kontaminasi1 and $row['sdhi'] <= $sati_kontaminasi2) {
                      $color_sdhi = '#000';
                      $bg_color_sdhi = $lime;
                    } elseif ($row['sdhi'] > $fair_kontaminasi1 and $row['sdhi'] <= $fair_kontaminasi2) {
                      $color_sdhi = '#000';
                      $bg_color_sdhi = $kuning;
                    } elseif ($row['sdhi'] > $good_kontaminasi1 and $row['sdhi'] <= $good_kontaminasi2) {
                      $color_sdhi = '#000';
                      $bg_color_sdhi = $hijau;
                    } else {
                      $color_sdhi = '#000';
                      $bg_color_sdhi = '';
                    }
                    if ($row['sdbi'] > $poor_kontaminasi1 and $row['sdbi'] <= $poor_kontaminasi2) {
                      $color_sdbi = '#FFF';
                      $bg_color_sdbi = $merah;
                    } elseif ($row['sdbi'] > $sati_kontaminasi1 and $row['sdbi'] <= $sati_kontaminasi2) {
                      $color_sdbi = '#000';
                      $bg_color_sdbi = $lime;
                    } elseif ($row['sdbi'] > $fair_kontaminasi1 and $row['sdbi'] <= $fair_kontaminasi2) {
                      $color_sdbi = '#000';
                      $bg_color_sdbi = $kuning;
                    } elseif ($row['sdbi'] > $good_kontaminasi1 and $row['sdbi'] <= $good_kontaminasi2) {
                      $color_sdbi = '#000';
                      $bg_color_sdbi = $hijau;
                    } else {
                      $color_sdbi = '#000';
                      $bg_color_sdbi = '';
                    }
                  }
                  ?>

                  <td style="vertical-align:middle;text-align:right;background-color:<?= $bg_color_sdhi ?>;color:<?= $color_sdhi ?>"><?= number_format($row['sdhi'], 2,  ',', '.') ?></td>
                  <td style="vertical-align:middle;text-align:right;background-color:<?= $bg_color_sdbi ?>;color:<?= $color_sdbi ?>"><?= number_format($row['sdbi'], 2,  ',', '.') ?></td>
                </tr>
              <?php
              } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
  // Fungsi yang akan dijalankan saat ukuran layar berubah
  function handleResize() {
    const col1Width = document.querySelector('.subject').offsetWidth;
    const col2Width = document.querySelector('.sat').offsetWidth;
    const td1Width = document.querySelector('.td1').offsetWidth;
    const td2Width = document.querySelector('.td2').offsetWidth;
    const td3Width = document.querySelector('.td3').offsetWidth;
    document.documentElement.style.setProperty('--col1-width', `${col1Width}px`);
    document.documentElement.style.setProperty('--col2-width', `${col2Width}px`);
    document.documentElement.style.setProperty('--td1-width', `${td1Width}px`);
    document.documentElement.style.setProperty('--td2-width', `${td2Width}px`);
    document.documentElement.style.setProperty('--td3-width', `${td3Width}px`);
    // }
  }

  $(document).ready(handleResize);
  $(window).resize(handleResize);
</script>

<!-- <link href="../JQuery/smoothness/jquery-ui-1.10.3.custom.css" rel="stylesheet">
<script src="../JQuery/jquery-ui-1.10.3.custom.js"></script>
<style type="text/css">
  div.ui-datepicker {
    font-size: 16px;
    text-align: center;
  }
</style> -->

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