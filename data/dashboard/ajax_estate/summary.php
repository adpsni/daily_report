<?php
include '../../conn.php';
include '../../fungsi_new.php';
include '../../api/oss.php';
date_default_timezone_set('Asia/Jakarta');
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
$pu0 = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE (nama_provinsi='$pu' or class='$pu' or nama_region='$pu' or LEFT(nama_unit,4)='$pu' or nama_unit='$pu') AND kelompok='Divisi'");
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
$date_month = date('m');
if (substr($date_month, 0, 1) == 0) {
  $month_now = substr($date_month, 1);
} else {
  $month_now = $date_month;
}

if (isset($_GET['show']) == '') {
  $show = 'week';
} else {
  $show = $_GET['show'];
}

// if ($w0 <= 7) {
//   $wa = 1;
//   $wb = 7;
// } else {
//   $wa = $w0 - 6;
//   $wb = $w0;
// }
// for ($ms = $wa; $ms <= $wb; $ms++) {
// }
if ($show === 'week') {
  if ($w0 <= 7) {
    $tgl_start = 1;
    $tgl_end = 7;
  } else {
    $tgl_start = $w0 - 6;
    $tgl_end = $w0;
  }
  $colspan_tgl = 7;
} else {
  $tgl_start = 1;
  $tgl_end = $w0;
  $colspan_tgl = $w0;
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
              <tr class="bg-primary text-white">
                <th class="text-white bg-primary subject" rowspan="2" colspan="2" style="width: 200px;">SUBJECT</th>
                <th class="text-white bg-primary sat" rowspan="2">SAT</th>
                <th class="bg-primary text-white" style="vertical-align:middle;text-align:center" colspan="<?= $bln1 - 1 ?>">HISTORIS BULANAN</th>
                <th class="bg-primary text-white" style="vertical-align:middle;text-align:center" colspan="<?= $colspan_tgl ?>">AKTUAL PRODUKSI HARIAN BULAN INI</th>
                <th class="bg-primary text-white" style="vertical-align:middle;text-align:center" rowspan="2">VAR</th>
                <th class="bg-primary text-white" style="vertical-align:middle;text-align:center" rowspan="2">HI-HL</th>
                <!-- <th style="vertical-align:middle;text-align:center" rowspan="2">RATA2<br>HARIAN</th> -->
                <th class="bg-primary text-white" style="vertical-align:middle;text-align:center" rowspan="2">SDHI</th>
                <th class="bg-primary text-white" style="vertical-align:middle;text-align:center" rowspan="2">SDBI</th>
              <tr class="bg-primary text-white" style="border: 1px solid black">
                <?php
                for ($b = 1; $b < $bln1; $b++) {
                ?>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $b) - 1] ?></th>
                <?php
                }


                for ($ms = $tgl_start; $ms <= $tgl_end; $ms++) {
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
              $kontaminasi = mysqli_query($conn, "SELECT 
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
              while ($std2 = mysqli_fetch_array($kontaminasi)) {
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

              $tahun_sekarang = date('Y');
              $where =  get_where($pu);

              $field = field('Estate');
              $field_harian = $field['hari'];
              $field_bulanan = $field['bulan'];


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

              $hke_bln = mysqli_query($conn, "SELECT count(tgl) as jml_hke_bln FROM db_tgl WHERE tahun='$thn1' and periode='$bln1'and ket NOT IN('M','L')");
              $hke_bln_pakai = mysqli_query($conn, "SELECT count(tgl) as jml_hke_terpakai FROM db_tgl WHERE tahun='$thn1' and periode='$bln1'and ket NOT IN('M','L') and tgl <= $w0");
              $hke_bulan = mysqli_fetch_assoc($hke_bln);
              $hke_bulan_terpakai = mysqli_fetch_assoc($hke_bln_pakai);
              $tbl_produksi_harian_thi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

              $tbl_produksi_harian_thl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

              $tbl_aktual_bln_thi = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

              $tbl_aktual_bln_thl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

              $tbl_budget_harian = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_budget_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Budget' and b.id_detail='PRDT' AND $where");

              $tbl_budget_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_budget_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' and b.id_detail='PRDT' AND $where");

              // $sensus_harian = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_budget_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Sensus' and b.id_detail='PRST' AND $where");

              $sensus_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_budget_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Sensus' and b.id_detail='PRST' AND $where");

              $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' ");
              $tbl_hke = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1'");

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

                for ($ms = $tgl_start; $ms <= $tgl_end; $ms++) {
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
                    $hi = get_sum_hi($tg, $tbl_produksi_harian_thl, $pu);
                    $hl = get_sum_hi($tg2, $tbl_produksi_harian_thl, $pu);

                    $data_production[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.')];
                  } elseif ($val['type'] == '2') {
                    $hi = get_sum_hi($tg, $tbl_produksi_harian_thi, $pu);
                    $hl = get_sum_hi($tg2, $tbl_produksi_harian_thi, $pu);

                    $data_production[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.')];
                  } elseif ($val['type'] == '3') {
                    $hk_efektif = sum_tgl($bln1, $tbl_hke);
                    $tg_sensus = get_sum_bl($bi, $sensus_bln, $pu);
                    // $tg_sensus = bbc($bln1, $sensus_bln, $pu);
                    $hi = $tg_sensus / $hk_efektif;
                    if ($ket_tgl == '') {
                      $data_production[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.')];
                    } else {
                      $data_production[$key]['data_tgl'][] = [];
                    }
                  } elseif ($val['type'] == '4') {
                    $budget = get_sum_hi($tg, $tbl_budget_harian, $pu);
                    if ($budget == 0) {
                      $hi = get_sum_hi($tg2, $tbl_budget_harian, $pu);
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
                    $actual = get_sum_hi($tg, $tbl_produksi_harian_thi, $pu);
                    $actual2 = get_sum_hi($tg2, $tbl_produksi_harian_thi, $pu);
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
                    $budget = get_sum_hi($tg, $tbl_budget_harian, $pu);
                    if ($budget == 0) {
                      $budget_hi = get_sum_hi($tg2, $tbl_budget_harian, $pu);
                    } else {
                      $budget_hi = $budget;
                    }

                    $actual = get_sum_hi($tg, $tbl_produksi_harian_thi, $pu);
                    $actual2 = get_sum_hi($tg2, $tbl_produksi_harian_thi, $pu);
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
                    $actual2023 = get_sum_hi($tg, $tbl_produksi_harian_thi, $pu);
                    $actual2022 = get_sum_hi($tg, $tbl_produksi_harian_thl, $pu);
                    $actual2023_2 = get_sum_hi($tg2, $tbl_produksi_harian_thi, $pu);
                    $actual2022_2 = get_sum_hi($tg2, $tbl_produksi_harian_thl, $pu);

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
                  $data_bulan_ac2 = [];
                  $bg = [];
                  $val = [];

                  for ($b = 1; $b < $bln1; $b++) {
                    $loopB = 'b' . $b;

                    // ambil data bulan
                    $sum_bulan = get_sum_bl($loopB, $tbl_aktual_bln_thl, $pu);
                    $data_bulan_ac2[] = $sum_bulan;

                    $bg[] = $loopB;
                  }

                  foreach ($bg as $i => $b) {
                    $bulan = preg_replace('/\D/', '', $b);

                    if ($bulan >= $month_now && $thn1 == $tahun_sekarang) {
                      $val[$i] = 0;
                    } else {
                      $val[$i] = $data_bulan_ac2[$i];
                    }
                  }

                  $data_bulan = [];
                  foreach ($val as $v) {
                    $data_bulan[] = $v == 0 ? '' : number_format($v, 0, ',', '.');
                  }

                  $hi = get_sum_hi($ptg1, $tbl_produksi_harian_thl, $pu);
                  $hl = get_sum_hi($ptg2, $tbl_produksi_harian_thl, $pu);

                  $bl_terpilih = get_sum_bi2($bi, $tbl_aktual_bln_thl, $pu);

                  $jumlah_bl = pembagian($bl_terpilih, $hke_bulan['jml_hke_bln']);
                  $sdhi = $jumlah_bl * $hke_bulan_terpakai['jml_hke_terpakai'];

                  // $sdhi = get_sum_tsdhi($w0, $tbl_produksi_harian_thl, $pu);
                  $bulan_ini = get_sum_sbi($bln1, $tbl_aktual_bln_thl, $pu);
                  $sdbi = $bulan_ini + $sdhi;
                  $hi_hl = $hi - $hl;
                  $rata2 = $sdhi / $w0;
                  $data_production[$key] += ['data_bulan' =>  $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                  // var_dump($data_bulan);
                } elseif ($val['type'] == '2') {
                  $data_bulan_ac2 = [];
                  $bg = [];
                  $val = [];
                  for ($b = 1; $b < $bln1; $b++) {
                    $loopB = 'b' . $b;
                    $sum_bulan = get_sum_bl($loopB, $tbl_aktual_bln_thi, $pu);
                    $data_bulan_ac2[] = $sum_bulan;

                    $bg[] = $loopB;
                  }

                  foreach ($bg as $i => $b) {
                    $bulan = preg_replace('/\D/', '', $b);

                    if ($bulan >= $month_now && $thn1 == $tahun_sekarang) {
                      $val[$i] = 0;
                    } else {
                      $val[$i] = $data_bulan_ac2[$i];
                    }
                  }

                  $data_bulan = [];
                  foreach ($val as $v) {
                    $data_bulan[] = $v == 0 ? '' : number_format($v, 0, ',', '.');
                  }

                  $hi = get_sum_hi($ptg1, $tbl_produksi_harian_thi, $pu);
                  $hl = get_sum_hi($ptg2, $tbl_produksi_harian_thi, $pu);
                  $sdhi = get_sum_tsdhi($w0, $tbl_produksi_harian_thi, $pu);
                  $bulan_ini = get_sum_sbi($bln1, $tbl_aktual_bln_thi, $pu);
                  $sdbi = $bulan_ini + $sdhi;
                  $hi_hl = $hi - $hl;
                  $rata2 = $sdhi / $w0;
                  $data_production[$key] += ['data_bulan' =>  $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } elseif ($val['type'] == '3') {
                  $data_bulan_sensus = [];
                  $bg = [];
                  $val = [];
                  for ($b = 1; $b < $bln1; $b++) {
                    $loopB = 'b' . $b;
                    $sum_bulan = get_sum_bl($loopB, $sensus_bln, $pu);
                    $data_bulan_sensus[] = $sum_bulan;

                    $bg[] = $loopB;
                  }

                  foreach ($bg as $i => $b) {
                    $bulan = preg_replace('/\D/', '', $b);

                    if ($bulan >= $month_now && $thn1 == $tahun_sekarang) {
                      $val[$i] = 0;
                    } else {
                      $val[$i] = $data_bulan_sensus[$i];
                    }
                  }

                  $data_bulan = [];
                  foreach ($val as $v) {
                    $data_bulan[] = $v == 0 ? '' : number_format($v, 0, ',', '.');
                  }
                  $sensus_bulan = bbc($bln1, $sensus_bln, $pu);
                  $bi_sensus = get_sum_bl($bi, $sensus_bln, $pu);
                  $hk_efektif = sum_tgl($bln1, $tbl_hke);
                  if ($bi_sensus == 0 || $hk_efektif == 0) {
                    $sensus_hi = '';
                  } else {
                    $sensus_hi = $bi_sensus / $hk_efektif;
                  }

                  $sensus_sdhi = $sensus_hi * $hk_efektif;
                  $rata2 = $sensus_hi;
                  $sensus_sdbi = $sensus_bulan;
                  $data_production[$key] += ['data_bulan' =>  $data_bulan, 'hi_hl' => '', 'sdhi' => number_format($sensus_sdhi, 0, ',', '.'), 'sdbi' => number_format($sensus_sdbi, 0, ',', '.')];
                } elseif ($val['type'] == '4') {
                  $data_bulan_bgt = [];
                  $bg = [];
                  $val = [];
                  for ($b = 1; $b < $bln1; $b++) {
                    $loopB = 'b' . $b;

                    // ambil data bulan
                    $sum_bulan = get_sum_bl($loopB, $tbl_budget_bln, $pu);
                    $data_bulan_bgt[] = $sum_bulan;

                    $bg[] = $loopB;
                  }

                  foreach ($bg as $i => $b) {
                    $bulan = preg_replace('/\D/', '', $b);

                    if ($bulan >= $month_now && $thn1 == $tahun_sekarang) {
                      $val[$i] = 0;
                    } else {
                      $val[$i] = $data_bulan_bgt[$i];
                    }
                  }
                  $data_bulan = [];
                  foreach ($val as $v) {
                    $data_bulan[] = $v == 0 ? '' : number_format($v, 0, ',', '.');
                  }

                  $hi = get_sum_hi($ptg1, $tbl_budget_harian, $pu);
                  $hl = get_sum_hi($ptg2, $tbl_budget_harian, $pu);
                  $sdhi = get_sum_tsdhi($w0, $tbl_budget_harian, $pu);
                  $bulan_ini = get_sum_sbi($bln1, $tbl_budget_bln, $pu);
                  $sdbi = $bulan_ini + $sdhi;
                  $hi_hl = $hi - $hl;
                  $rata2 = $hi;
                  $data_production[$key] += ['data_bulan' =>  $data_bulan, 'hi_hl' => '', 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } elseif ($val['type'] == '5') {
                  $data_bulan_ac = [];
                  $data_bulan_sensus = [];
                  $val = [];
                  $data_bulan = [];
                  $bg = [];

                  for ($b = 1; $b < $bln1; $b++) {
                    $loopB = 'b' . $b;

                    $sum_bulan_ac = get_sum_bl($loopB, $tbl_aktual_bln_thi, $pu);
                    $data_bulan_ac[] = $sum_bulan_ac;
                    $sum_bulan_sensus = get_sum_bl($loopB, $sensus_bln, $pu);
                    $data_bulan_sensus[] = $sum_bulan_sensus;

                    $bg[] = $loopB;
                  }

                  foreach ($bg as $i => $b) {
                    $bulan = preg_replace('/\D/', '', $b);

                    if ($bulan >= $month_now && $thn1 == $tahun_sekarang) {
                      $val[$i] = 0;
                    } else {
                      $val[$i] = bagi_kali_2v_100($data_bulan_ac[$i], $data_bulan_sensus[$i]);
                    }

                    $data_bulan[] = $val[$i] == 0 ? '' : number_format($val[$i], 2, ',', '.');
                  }


                  $actual_sdhi = get_sum_tsdhi($w0, $tbl_produksi_harian_thi, $pu);
                  // $bulan_ini = get_sum_sbi($bln1, $tbl_aktual_bln_thi, $pu);
                  $bulan_ini = bbc2($bln1, $tbl_aktual_bln_thi, $pu);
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

                  $actual_hi = get_sum_hi($ptg1, $tbl_produksi_harian_thi, $pu);
                  $actual_hl = get_sum_hi($ptg2, $tbl_produksi_harian_thi, $pu);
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
                  $data_bulan_ac = [];
                  $data_bulan_bgt = [];
                  $val = [];
                  $data_bulan = [];
                  $bg = [];

                  for ($b = 1; $b < $bln1; $b++) {
                    $loopB = 'b' . $b;

                    $sum_bulan_ac = get_sum_bl($loopB, $tbl_aktual_bln_thi, $pu);
                    $data_bulan_ac[] = $sum_bulan_ac;
                    $sum_bulan_sensus = get_sum_bl($loopB, $tbl_budget_bln, $pu);
                    $data_bulan_bgt[] = $sum_bulan_sensus;

                    $bg[] = $loopB;
                  }

                  foreach ($bg as $i => $b) {
                    $bulan = preg_replace('/\D/', '', $b);

                    if ($bulan >= $month_now && $thn1 == $tahun_sekarang) {
                      $val[$i] = 0;
                    } else {
                      $val[$i] = bagi_kali_2v_100($data_bulan_ac[$i], $data_bulan_bgt[$i]);
                    }

                    $data_bulan[] = $val[$i] == 0 ? '' : number_format($val[$i], 2, ',', '.');
                  }

                  $actual_sdhi = get_sum_tsdhi($w0, $tbl_produksi_harian_thi, $pu);
                  $actual_bulan = get_sum_sbi($bln1, $tbl_aktual_bln_thi, $pu);
                  $budget_sdhi = get_sum_tsdhi($w0, $tbl_budget_harian, $pu);
                  $budget_bulan = get_sum_sbi($bln1, $tbl_budget_bln, $pu);
                  $sdhi = ($actual_sdhi / $budget_sdhi) * 100;
                  $actual_sdbi =  $actual_bulan + $actual_sdhi;
                  $budget_sdbi =  $budget_bulan + $budget_sdhi;
                  $sdbi = ($actual_sdbi / $budget_sdbi) * 100;

                  $actual_rata2 = $actual_sdhi / $w0;
                  $budget_rata2 = get_sum_hi($ptg1, $tbl_budget_harian, $pu);

                  $rata2 =  ($actual_rata2 / $budget_rata2) * 100;

                  $actual = get_sum_hi($ptg1, $tbl_produksi_harian_thi, $pu);
                  $actual2 = get_sum_hi($ptg2, $tbl_produksi_harian_thi, $pu);

                  $budget = get_sum_hi($ptg1, $tbl_budget_harian, $pu);
                  if ($budget == 0) {
                    $budget_hi = get_sum_hi($ptg2, $tbl_budget_harian, $pu);
                  } else {
                    $budget_hi = $budget;
                  }

                  $hi_hl_actual = $actual - $actual2;

                  $hi_hl = ($hi_hl_actual / $budget_hi) * 100;
                  $data_production[$key] += ['data_bulan' =>  $data_bulan, 'hi_hl' => number_format($hi_hl, 2, ',', '.'), 'sdhi' => number_format($sdhi, 2, ',', '.'), 'sdbi' => number_format($sdbi, 2, ',', '.')];
                } elseif ($val['type'] == '7') {
                  $data_bulan_ac = [];
                  $data_bulan_ac2 = [];
                  $val = [];
                  $data_bulan = [];
                  $bg = [];

                  for ($b = 1; $b < $bln1; $b++) {
                    $loopB = 'b' . $b;

                    $sum_bulan_ac = get_sum_bl($loopB, $tbl_aktual_bln_thi, $pu);
                    $data_bulan_ac[] = $sum_bulan_ac;
                    $sum_bulan_ac2 = get_sum_bl($loopB, $tbl_aktual_bln_thl, $pu);
                    $data_bulan_ac2[] = $sum_bulan_ac2;

                    $bg[] = $loopB;
                  }

                  foreach ($bg as $i => $b) {
                    $bulan = preg_replace('/\D/', '', $b);

                    if ($bulan >= $month_now && $thn1 == $tahun_sekarang) {
                      $val[$i] = 0;
                    } else {
                      if ($data_bulan_ac[$i] == 0 || $data_bulan_ac2[$i] == 0) {
                        $val[$i] = '';
                      } else {
                        $val[$i] = (($data_bulan_ac[$i] - $data_bulan_ac2[$i]) / $data_bulan_ac2[$i]) * 100;
                      }
                    }

                    $data_bulan[] = $val[$i] == 0 ? '' : number_format($val[$i], 2, ',', '.');
                  }

                  $actual_sdhi2023 = get_sum_tsdhi($w0, $tbl_produksi_harian_thi, $pu);
                  $actual_bulan_ini2023 = get_sum_sbi($bln1, $tbl_aktual_bln_thi, $pu);
                  $actual_sdhi2022 = get_sum_tsdhi($w0, $tbl_produksi_harian_thl, $pu);
                  $actual_bulan_ini2022 = get_sum_sbi($bln1, $tbl_aktual_bln_thl, $pu);
                  $actual_sdbi2023 =  $actual_bulan_ini2023 + $actual_sdhi2023;
                  $actual_sdbi2022 =  $actual_bulan_ini2022 + $actual_sdhi2022;

                  $sdhi = (($actual_sdhi2023 -  $actual_sdhi2022) / $actual_sdhi2022) * 100;
                  $sdbi = (($actual_sdbi2023 -  $actual_sdbi2022) / $actual_sdbi2022) * 100;

                  $actual2023 = get_sum_hi($ptg1, $tbl_produksi_harian_thi, $pu);
                  $actual2022 = get_sum_hi($ptg1, $tbl_produksi_harian_thl, $pu);
                  $actual2023_2 = get_sum_hi($ptg2, $tbl_produksi_harian_thi, $pu);
                  $actual2022_2 = get_sum_hi($ptg2, $tbl_produksi_harian_thl, $pu);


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
                // ['type' => '4', 'url' => $url_harvesting . 'tbl_pn_hancak', 'subject' => 'Hancak Tdk Tuntas', 'sat' => 'Ha'],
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

              if ($thn1 == 2025 && $bln1 >= 10) {
                $tgl_hi = date("Y-m-d", strtotime($pi));
                $tgl_hl = date("Y-m-d", strtotime($pl));
                $array_data = luas_and_puspanen_oss($pu, $tgl_hi, $tgl_hl);
                $lspn =  $array_data['luas_panen_aktual'];
                $pus9 =  $array_data['pus_9'];
                $data_lhk = lhk_oss($pu, $tgl_hi, $tgl_hl);
                $tkpn_harian =  $data_lhk['tk_hadir'];
                $tbl_hke2 =  $data_lhk['tk_tersedia'];
                $rstn =  $data_lhk['restan_kg'];
                $data_taksasi = taksasi_oss($pu, $tgl_hi, $tgl_hl);
                $target_panen_harian = $data_taksasi['luas_panen_taksasi'];
                $target_panen_normal = $data_taksasi['luas_panen_normal'];
                $jjpn =  $data_lhk['janjang_panen'];
              } elseif ($thn1 > 2025) {
                $tgl_hi = date("Y-m-d", strtotime($pi));
                $tgl_hl = date("Y-m-d", strtotime($pl));
                $array_data = luas_and_puspanen_oss($pu, $tgl_hi, $tgl_hl);
                $lspn =  $array_data['luas_panen_aktual'];
                $pus9 =  $array_data['pus_9'];
                $data_lhk = lhk_oss($pu, $tgl_hi, $tgl_hl);
                $tkpn_harian =  $data_lhk['tk_hadir'];
                $tbl_hke2 =  $data_lhk['tk_tersedia'];
                $rstn =  $data_lhk['restan_kg'];
                $data_taksasi = taksasi_oss($pu, $tgl_hi, $tgl_hl);
                $target_panen_harian = $data_taksasi['luas_panen_taksasi'];
                $target_panen_normal = $data_taksasi['luas_panen_normal'];
                $jjpn =  $data_lhk['janjang_panen'];
              } else {
                $lspn = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='LSPN' AND $where");

                $pus9 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PUS9' AND $where");

                $tkpn_harian = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='TKPN' AND $where");

                $tbl_hke2 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='TKPS' AND $where");

                $jjpn = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='JJPN' AND $where");

                $rstn = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='RSTN' AND $where");

                $target_panen_harian = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='RNPN' AND $where");

                $htks = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='HTKS' AND $where");

                // $tgl_hi = date("Y-m-d", strtotime($pi));
                // $tgl_hl = date("Y-m-d", strtotime($pl));

                // $data_taksasi = taksasi_oss($pu, $tgl_hi, $tgl_hl);
                // $target_panen_normal = $data_taksasi['luas_panen_normal'];
              }

              $fields_atp = [];
              $fields_rtp = [];
              for ($i = 1; $i <= $bln1; $i++) {
                $fields_atp[] = "atp_rpt$i";
                $fields_rtp[] = "rtp_rpt$i";
              }
              $sum_atp = implode("+", $fields_atp);
              $sum_rtp = implode("+", $fields_rtp);

              $tgl_efektif = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and ket='' and tgl <=$w0 ");
              $countTgl = mysqli_num_rows($tgl_efektif);

              $tbl_lstm = mysqli_query($conn_monthly, "SELECT a.nama_provinsi AS id_lokasi, a.cluster_region, a.class, a.nama_region AS id_region, a.kelompok, a.status, a.nama_unit AS estate, IFNULL(sum_tsm,0) - IFNULL(b.sum_atp,0) AS actual, IFNULL(sum_tsm,0) - IFNULL(b.sum_rtp,0) AS rencana FROM master_data.master_unit_usaha a
                LEFT JOIN ( SELECT unit, tahun, SUM($bi) AS sum_tsm FROM db_monthly_report.tbl_monthly_estate WHERE tahun='$thn1' AND id_detail='ESTLSTM' GROUP BY unit, tahun) c ON c.unit = a.nama_unit AND c.tahun='$thn1'
                LEFT JOIN (SELECT unit, tahun, SUM($sum_atp) AS sum_atp, SUM($sum_rtp) AS sum_rtp FROM db_monthly_report.tbl_blok_replanting WHERE tahun='$thn1'GROUP BY unit, tahun) b ON b.unit = a.nama_unit AND b.tahun='$thn1' WHERE a.kelompok='Divisi'AND a.status='Y' AND a.tahun='$tahun_sekarang' AND $where ");

              $tbl_lstm2 = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='LSTM' AND $where");

              $tbl_produksi_harian = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

              $tbl_aktual_janjang_hi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PRDJ' AND $where");

              $tbl_aktual_janjang_bi = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='PRDJ' AND $where");



              // DEL
              $tkpn_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='TKPN' AND $where");

              $tbl_tkps_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='TKPS' AND $where");

              $htks_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='HTKS' AND $where");


              $tabel_pkkt = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='PKKT' AND $where");

              $rnpn_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='RNPN' AND $where");

              $lspn_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='LSPN' AND $where");

              $pus9_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='PUS9' AND $where");



              $jjpn_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='JJPN' AND $where");

              $rstn_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='RSTN' AND $where");

              $tbl_hke_akbk = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='AKBK' AND $where");

              $tbl_hke_abdb = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='ABDB' AND $where");

              $tbl_hke_abtd = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='ABTD' AND $where");

              $tbl_ancak_panen = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='MHCK' AND $where");




              $tbl_tgpn_bln = mysqli_query($conn, "SELECT b.tanggal_transaksi, a.nama_provinsi as id_lokasi,a.cluster_region,a.class,a.nama_region as id_region,a.kelompok,a.status as status_region, b.estate, b.divisi, b.luas_panen_normal  FROM master_data.master_unit_usaha a INNER JOIN oss.db_taksasi_panen b ON b.divisi = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND YEAR(b.tanggal_transaksi) = '$thn1'  AND $where");


              // $tbl_hkpn = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='HKPN' AND $where");

              $tgl_hi = date("Y-m-d", strtotime($pi));
              $hancak = mysqli_query($conn, "SELECT b.tanggal_transaksi, a.nama_provinsi as id_lokasi,a.cluster_region,a.class,a.nama_region as id_region,a.kelompok,a.status as status_region, b.estate, b.divisi, b.jumlah_ancak  FROM master_data.master_unit_usaha a INNER JOIN oss.db_taksasi_panen b ON b.divisi = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tanggal_transaksi='$tgl_hi'AND $where");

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

                for ($ms = $tgl_start; $ms <= $tgl_end; $ms++) {
                  $bi = 'b' . $bln1;
                  $tg = 'tgl' . $ms;
                  if ($ms == 1) {
                    $m = 1;
                  } else {
                    $m = $ms - 1;
                  }
                  $tg2 = 'tgl' . $m;

                  if ($val['type'] == '1') {
                    $hi = get_sum_hi($tg, $target_panen_normal, $pu);
                    $hl = get_sum_hi($tg2, $target_panen_normal, $pu);

                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.')];
                  } elseif ($val['type'] == '2') {
                    $hi = get_sum_hi($tg, $target_panen_harian, $pu);
                    $hl = get_sum_hi($tg2, $target_panen_harian, $pu);
                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.')];
                  } elseif ($val['type'] == '3') {
                    $hi = get_sum_hi($tg, $lspn, $pu);
                    $hl = get_sum_hi($tg2, $lspn, $pu);
                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.')];
                  } elseif ($val['type'] == '4') {
                    if ($thn1 == 2025 && $bln1 >= 10) {
                      $hi = get_sum_hi_3($tg, $target_panen_harian, $lspn, $pu);
                      $hl = get_sum_hi_3($tg2, $target_panen_harian, $lspn, $pu);
                    } elseif ($thn1 > 2025) {
                      $hi = get_sum_hi_3($tg, $target_panen_harian, $lspn, $pu);
                      $hl = get_sum_hi_3($tg2, $target_panen_harian, $lspn, $pu);
                    } else {
                      $hi = get_sum_hi($tg, $htks, $pu);
                      $hl = get_sum_hi($tg2, $htks, $pu);
                    }

                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.')];
                  } elseif ($val['type'] == '5') {
                    $hi = get_sum_hi($tg, $pus9, $pu);
                    $hl = get_sum_hi($tg2, $pus9, $pu);
                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.')];
                  } elseif ($val['type'] == '6') {
                    $pusingan = get_sum_hi($tg, $pus9, $pu);
                    $pusingan2 = get_sum_hi($tg2, $pus9, $pu);
                    $lstm = get_sum_bl('actual', $tbl_lstm, $pu);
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
                    // $ancak = get_tgpn_oss($hancak, $pu, 'jumlah_ancak');
                    $bi = 'b' . $bln1;
                    $ancak = get_sum_bi_ancak($bi, $tbl_ancak_panen, $pu);

                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($ancak, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.')];
                  } elseif ($val['type'] == '8') {
                    $hi = get_sum_hi($tg, $tkpn_harian, $pu);
                    $hl = get_sum_hi($tg2, $tkpn_harian, $pu);
                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.')];
                  } elseif ($val['type'] == '9') {
                    $tkpn_hi = get_sum_hi($tg, $tkpn_harian, $pu);
                    $tkpn_hl = get_sum_hi($tg2, $tkpn_harian, $pu);
                    // $ancak_hi = get_tgpn_oss($hancak, $pu, 'jumlah_ancak');
                    $bi = 'b' . $bln1;
                    $ancak_hi = get_sum_bi_ancak($bi, $tbl_ancak_panen, $pu);
                    $hi = $tkpn_hi - $ancak_hi;
                    $hl = $tkpn_hl - $ancak_hi;
                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.')];
                  } elseif ($val['type'] == '10') {
                    $ashi = get_sum_hi($tg, $tkpn_harian, $pu);
                    $tshi = get_sum_hi($tg, $tbl_hke2, $pu);

                    if ($ashi == 0 or $tshi == 0) {
                      $hi = 0;
                    } else {
                      $hi = ($ashi / $tshi) * 100;
                    }

                    $ashi2 = get_sum_hi($tg2, $tkpn_harian, $pu);
                    $tshi2 = get_sum_hi($tg2, $tbl_hke2, $pu);

                    if ($ashi2 == 0 or $tshi2 == 0) {
                      $hl = 0;
                    } else {
                      $hl = ($ashi2 / $tshi2) * 100;
                    }

                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($hi, 2, ',', '.'), 'hl' => number_format($hl, 2, ',', '.')];
                  } elseif ($val['type'] == '11') {
                    $hi = get_sum_hi($tg, $jjpn, $pu);
                    $hl = get_sum_hi($tg2, $jjpn, $pu);
                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.')];
                  } elseif ($val['type'] == '12') {
                    $hi = get_sum_hi($tg, $tbl_aktual_janjang_hi, $pu);
                    $hl = get_sum_hi($tg2, $tbl_aktual_janjang_hi, $pu);
                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.')];
                  } elseif ($val['type'] == '13') {
                    $hari_ini = get_sum_hi($tg, $rstn, $pu);
                    $hari_lalu = get_sum_hi($tg2, $rstn, $pu);
                    $hi = pembagian($hari_ini, 1000);
                    $hl = pembagian($hari_lalu, 1000);
                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.')];
                  } elseif ($val['type'] == '14') {

                    $data_harvesting[$key]['data_tgl'][] = [];
                  } elseif ($val['type'] == '15') {
                    $jjgi = get_sum_hi($tg, $jjpn, $pu);
                    $luas_panen = get_sum_hi($tg, $lspn, $pu);
                    $jjgi2 = get_sum_hi($tg2, $jjpn, $pu);
                    $luas_panen2 = get_sum_hi($tg2, $lspn, $pu);
                    $lstm = get_sum_bl('actual', $tbl_lstm, $pu);
                    $jpkk = get_sum_bi2($bi, $tabel_pkkt, $pu);
                    $spht = pembagian($jpkk, $lstm);

                    // $spht = get_sum_bi_avarage($bi, $sphti, $pu);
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
                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.')];
                  } elseif ($val['type'] == '16') {
                    $actual2023 = get_sum_hi($tg, $tbl_produksi_harian_thi, $pu);
                    $jjkirim = get_sum_hi($tg, $tbl_aktual_janjang_hi, $pu);
                    $actual20232 = get_sum_hi($tg2, $tbl_produksi_harian_thi, $pu);
                    $jjkirim2 = get_sum_hi($tg2, $tbl_aktual_janjang_hi, $pu);
                    $hi = bagi_kali_2v_1000($actual2023, $jjkirim);
                    $hl = bagi_kali_2v_1000($actual20232, $jjkirim2);
                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($hi, 2, ',', '.'), 'hl' => number_format($hl, 2, ',', '.')];
                  } elseif ($val['type'] == '17') {
                    $actual = get_sum_hi($tg, $tbl_produksi_harian_thi, $pu);
                    $tk_panen = get_sum_hi($tg, $tkpn_harian, $pu);
                    $actual2 = get_sum_hi($tg2, $tbl_produksi_harian_thi, $pu);
                    $tk_panen2 = get_sum_hi($tg2, $tkpn_harian, $pu);
                    round(($prd * 1000) / $tkp, 0);

                    if ($actual == 0 || $tk_panen == 0) {
                      $hi = 0;
                    } else {
                      $hi =  round(($actual * 1000) / $tk_panen, 0);
                    }
                    if ($actual2 == 0 || $tk_panen2 == 0) {
                      $hl = 0;
                    } else {
                      $hl = round(($actual2 * 1000) / $tk_panen2, 0);
                    }
                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.')];
                  } elseif ($val['type'] == '18') {
                    $hi_lspn = get_sum_hi($tg, $lspn, $pu);
                    $hi_tkpn = get_sum_hi($tg, $tkpn_harian, $pu);

                    $hi = pembagian($hi_lspn, $hi_tkpn);

                    $hl_lspn = get_sum_hl($tg2, $lspn, $pu);
                    $hl_tkpn = get_sum_hl($tg2, $tkpn_harian, $pu);
                    $hl = pembagian($hl_lspn, $hl_tkpn);

                    $data_harvesting[$key]['data_tgl'][] = ['hi' => number_format($hi, 2, ',', '.'), 'hl' => number_format($hl, 2, ',', '.')];
                  }
                }


                if ($val['type'] == '1') {
                  $hi = get_sum_hi($ptg1, $target_panen_normal, $pu);
                  $hl = get_sum_hi($ptg2, $target_panen_normal, $pu);
                  $var = $hi - $hl;

                  $sdhi = get_sum_tsdhi_avg($w0, $target_panen_normal, $pu);

                  $bi = 0;
                  $data_bulan_tgpn = [];
                  $bg = [];
                  $val = [];
                  $x = 31;
                  for ($b = 1; $b < $bln1; $b++) {
                    $loopB = 'b' . $b;
                    $sum_bulan = get_tgpn_bln_oss($thn1, $b, $x, $tbl_tgpn_bln, $pu);
                    $data_bulan_tgpn[] = $sum_bulan;
                    $bi += $sum_bulan;

                    $bg[] = $loopB;
                  }
                  $sdbi = $bi + $sdhi;
                  foreach ($bg as $i => $b) {
                    $bulan = preg_replace('/\D/', '', $b);

                    if ($bulan >= $month_now && $thn1 == $tahun_sekarang) {
                      $val[$i] = 0;
                    } else {
                      $val[$i] = $data_bulan_tgpn[$i];
                    }
                  }

                  $data_bulan = [];
                  foreach ($val as $v) {
                    $data_bulan[] = $v == 0 ? '' : number_format($v, 0, ',', '.');
                  }

                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' =>  number_format($var, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } elseif ($val['type'] == '2') {

                  $panen_normal = get_sum_hi($tg, $target_panen_harian, $pu);
                  $hi = get_sum_hi($ptg1, $target_panen_harian, $pu);
                  $hl = get_sum_hi($ptg2, $target_panen_harian, $pu);
                  // $shi = get_sum_tsdhi($w0, $target_panen_harian, $pu);
                  // $jshi = get_sdhi($w0, $target_panen_harian, $pu);
                  // $sdhi = pembagian($shi, $jshi);
                  $sdhi = get_sum_tsdhi_avg($w0, $target_panen_harian, $pu);

                  $bulan_ini = get_sum_sbi($bln1, $rnpn_bln, $pu);
                  $sdbi = ($bulan_ini + $sdhi) / $bln1;
                  $hi_hl = $hi - $hl;

                  $data_bulan_panen = [];
                  $bg = [];
                  $val = [];
                  for ($b = 1; $b < $bln1; $b++) {
                    $loopB = 'b' . $b;
                    $sum_bulan = get_sum_bl($loopB, $rnpn_bln, $pu);
                    $data_bulan_panen[] = $sum_bulan;

                    $bg[] = $loopB;
                  }

                  foreach ($bg as $i => $b) {
                    $bulan = preg_replace('/\D/', '', $b);

                    if ($bulan >= $month_now && $thn1 == $tahun_sekarang) {
                      $val[$i] = 0;
                    } else {
                      $val[$i] = $data_bulan_panen[$i];
                    }
                  }

                  $data_bulan = [];
                  foreach ($val as $v) {
                    $data_bulan[] = $v == 0 ? '' : number_format($v, 0, ',', '.');
                  }

                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } elseif ($val['type'] == '3') {

                  $hi = get_sum_hi($ptg1, $lspn, $pu);
                  $hl = get_sum_hi($ptg2, $lspn, $pu);
                  $nshi = get_sum_tsdhi_hke($tgl_efektif, $lspn, $pu);
                  $sdhi = pembagian($nshi, $countTgl);
                  // $sdhi = get_sum_tsdhi_avg($w0, $lspn, $pu);

                  $bulan_ini = get_sum_sbi($bln1, $lspn_bln, $pu);
                  $hi_hl = $hi - $hl;
                  $sdbi = ($bulan_ini + $sdhi) / $bln1;

                  $data_bulan_lspn = [];
                  $bg = [];
                  $val = [];
                  for ($b = 1; $b < $bln1; $b++) {
                    $loopB = 'b' . $b;
                    $sum_bulan = get_sum_bl($loopB, $lspn_bln, $pu);
                    $data_bulan_lspn[] = $sum_bulan;

                    $bg[] = $loopB;
                  }

                  foreach ($bg as $i => $b) {
                    $bulan = preg_replace('/\D/', '', $b);

                    if ($bulan >= $month_now && $thn1 == $tahun_sekarang) {
                      $val[$i] = 0;
                    } else {
                      $val[$i] = $data_bulan_lspn[$i];
                    }
                  }

                  $data_bulan = [];
                  foreach ($val as $v) {
                    $data_bulan[] = $v == 0 ? '' : number_format($v, 0, ',', '.');
                  }

                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } elseif ($val['type'] == '4') {
                  if ($thn1 == 2025 && $bln1 >= 10) {
                    $hi = get_sum_hi_3($ptg1, $target_panen_harian, $lspn, $pu);
                    $hl = get_sum_hi_3($ptg2, $target_panen_harian, $lspn, $pu);
                    $sdhi = get_sum_tsdhi3($w0, $target_panen_harian, $lspn, $pu);
                  } elseif ($thn1 > 2025) {
                    $hi = get_sum_hi_3($ptg1, $target_panen_harian, $lspn, $pu);
                    $hl = get_sum_hi_3($ptg2, $target_panen_harian, $lspn, $pu);
                    $sdhi = get_sum_tsdhi3($w0, $target_panen_harian, $lspn, $pu);
                  } else {
                    $hi = get_sum_hi($ptg1, $htks, $pu);
                    $hl = get_sum_hi($ptg2, $htks, $pu);

                    // $shi = get_sum_tsdhi($w0, $htks, $pu);
                    // $jshi = get_sdhi($w0, $htks, $pu);
                    // $sdhi = pembagian($shi, $jshi);
                    $sdhi = get_sum_tsdhi_avg($w0, $htks, $pu);
                  }
                  $hi_hl = $hi - $hl;

                  $bulan_ini = get_sum_sbi($bln1, $htks_bln, $pu);
                  $sdbi = ($bulan_ini + $sdhi) / $bln1;

                  $data_bulan_htks = [];
                  $bg = [];
                  $val = [];
                  for ($b = 1; $b < $bln1; $b++) {
                    $loopB = 'b' . $b;
                    $sum_bulan = get_sum_bl($loopB, $htks_bln, $pu);
                    $data_bulan_htks[] = $sum_bulan;

                    $bg[] = $loopB;
                  }

                  foreach ($bg as $i => $b) {
                    $bulan = preg_replace('/\D/', '', $b);

                    if ($bulan >= $month_now && $thn1 == $tahun_sekarang) {
                      $val[$i] = 0;
                    } else {
                      $val[$i] = $data_bulan_htks[$i];
                    }
                  }
                  $data_bulan = [];
                  foreach ($val as $v) {
                    $data_bulan[] = $v == 0 ? '' : number_format($v, 0, ',', '.');
                  }
                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } elseif ($val['type'] == '5') {

                  $hi = get_sum_hi($ptg1, $pus9, $pu);
                  $hl = get_sum_hi($ptg2, $pus9, $pu);
                  $nshi = get_sum_tsdhi_hke($tgl_efektif, $pus9, $pu);
                  $sdhi = pembagian($nshi, $countTgl);
                  // $sdhi = get_sum_tsdhi_avg($w0, $pus9, $pu);

                  $bulan_ini = get_sum_sbi($bln1, $pus9_bln, $pu);
                  $hi_hl = $hi - $hl;
                  $sdbi = ($bulan_ini + $sdhi) / $bln1;


                  $data_bulan_pus9 = [];
                  $bg = [];
                  $val = [];
                  for ($b = 1; $b < $bln1; $b++) {
                    $loopB = 'b' . $b;
                    $sum_bulan = get_sum_bl($loopB, $pus9_bln, $pu);
                    $data_bulan_pus9[] = $sum_bulan;

                    $bg[] = $loopB;
                  }

                  foreach ($bg as $i => $b) {
                    $bulan = preg_replace('/\D/', '', $b);

                    if ($bulan >= $month_now && $thn1 == $tahun_sekarang) {
                      $val[$i] = 0;
                    } else {
                      $val[$i] = $data_bulan_pus9[$i];
                    }
                  }
                  $data_bulan = [];
                  foreach ($val as $v) {
                    $data_bulan[] = $v == 0 ? '' : number_format($v, 0, ',', '.');
                  }
                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } elseif ($val['type'] == '6') {
                  $pusingan_hi = get_sum_hi($ptg1, $pus9, $pu);
                  $pusingan_hl = get_sum_hi($ptg2, $pus9, $pu);
                  $lstm = get_sum_bl('actual', $tbl_lstm, $pu);

                  $hi = bagi_kali_2v_100($pusingan_hi, $lstm);
                  $hl = bagi_kali_2v_100($pusingan_hl, $lstm);


                  $hi_hl = $hi - $hl;

                  // $jshi = get_sdhi($w0, $pus9, $pu);
                  // $shi_pus = get_sum_tsdhi($w0, $pus9, $pu);
                  // $sdhi_pus = pembagian($shi_pus, $jshi);
                  $sdhi_pus = get_sum_tsdhi_avg($w0, $pus9, $pu);

                  $bulan_ini_pus = get_sum_sbi($bln1, $pus9_bln, $pu);
                  $sdbi_pus = ($bulan_ini_pus + $sdhi_pus) / $bln1;
                  $sdhi = bagi_kali_2v_100($sdhi_pus, $lstm);
                  $sdbi = bagi_kali_2v_100($sdbi_pus, $lstm);


                  $data_bulan_pus9 = [];
                  $data_bulan_lstm = [];
                  $bg = [];
                  $val = [];
                  $x = 31;
                  for ($b = 1; $b < $bln1; $b++) {
                    $loopB = 'b' . $b;
                    $sum_bulan =  get_sum_bi2($loopB, $pus9_bln, $pu);
                    $data_bulan_pus9[] = $sum_bulan;
                    $sum_bulan2 = get_sum_bl('actual', $tbl_lstm, $pu);
                    $data_bulan_lstm[] = $sum_bulan2;
                    $bg[] = $loopB;
                  }

                  foreach ($bg as $i => $b) {
                    $bulan = preg_replace('/\D/', '', $b);
                    if ($bulan >= $month_now && $thn1 == $tahun_sekarang) {
                      $val[$i] = 0;
                    } else {
                      if ($data_bulan_pus9[$i] == 0 || $data_bulan_lstm[$i] == 0) {
                        $value = 0;
                      } else {
                        $value_pus9 = $data_bulan_pus9[$i];
                        $value = (($value_pus9 / $bulan) / $data_bulan_lstm[$i]) * 100;
                      }
                      $val[$i] = $value;
                    }
                  }
                  $data_bulan = [];
                  foreach ($val as $v) {
                    $data_bulan[] = $v == 0 ? '' : number_format($v, 2, ',', '.');
                  }

                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 2, ',', '.'), 'sdhi' => number_format($sdhi, 2, ',', '.'), 'sdbi' => number_format($sdbi, 2, ',', '.')];
                } elseif ($val['type'] == '7') {
                  $data_bulan_ancak = [];
                  $bg = [];
                  $val = [];
                  $x = 31;
                  for ($b = 1; $b < $bln1; $b++) {
                    $loopB = 'b' . $b;
                    $sum_bulan =  get_sum_bi_ancak($loopB, $tbl_ancak_panen, $pu);
                    $data_bulan_ancak[] = $sum_bulan;

                    $bg[] = $loopB;
                  }

                  foreach ($bg as $i => $b) {
                    $bulan = preg_replace('/\D/', '', $b);
                    if ($bulan >= $month_now && $thn1 == $tahun_sekarang) {
                      $val[$i] = 0;
                    } else {
                      $val[$i] = $data_bulan_ancak[$i];
                    }
                  }

                  $data_bulan = [];
                  foreach ($val as $v) {
                    $data_bulan[] = $v == 0 ? '' : number_format($v, 0, ',', '.');
                  }


                  $bi = 'b' . $bln1;
                  $hi = get_sum_bi_ancak($bi, $tbl_ancak_panen, $pu);

                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => '', 'sdhi' => number_format($hi, 0, ',', '.'), 'sdbi' => number_format($hi, 0, ',', '.')];
                } elseif ($val['type'] == '8') {

                  $hi = get_sum_hi($ptg1, $tkpn_harian, $pu);
                  $hl = get_sum_hi($ptg2, $tkpn_harian, $pu);
                  $nshi = get_sum_tsdhi_hke($tgl_efektif, $tkpn_harian, $pu);
                  $sdhi = pembagian($nshi, $countTgl);
                  // $sdhi = get_sum_tsdhi_avg($w0, $tkpn_harian, $pu);

                  $sbi = get_sum_sbi($bln1, $tkpn_bln, $pu);
                  $hi_hl = $hi - $hl;


                  $sdbi = ($sbi + $sdhi) / $bln1;


                  $data_bulan_tkpn = [];
                  $bg = [];
                  $val = [];
                  $x = 31;
                  for ($b = 1; $b < $bln1; $b++) {
                    $loopB = 'b' . $b;
                    $sum_bulan = get_sum_bl($loopB, $tkpn_bln, $pu);
                    $data_bulan_tkpn[] = $sum_bulan;

                    $bg[] = $loopB;
                  }

                  foreach ($bg as $i => $b) {
                    $bulan = preg_replace('/\D/', '', $b);

                    if ($bulan >= $month_now && $thn1 == $tahun_sekarang) {
                      $val[$i] = 0;
                    } else {
                      $val[$i] = $data_bulan_tkpn[$i];
                    }
                  }

                  $data_bulan = [];
                  foreach ($val as $v) {
                    $data_bulan[] = $v == 0 ? '' : number_format($v, 0, ',', '.');
                  }

                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } elseif ($val['type'] == '9') {
                  $hi_tkpn = get_sum_hi($ptg1, $tkpn_harian, $pu);
                  $hl_tkpn = get_sum_hi($ptg2, $tkpn_harian, $pu);
                  // $shi_tkpn = get_sum_tsdhi($w0, $tkpn_harian, $pu);
                  // $jshi = get_sdhi($w0, $tkpn_harian, $pu);
                  // $sdhi_tkpn = pembagian($shi_tkpn, $jshi);
                  $sdhi = get_sum_tsdhi_avg($w0, $tkpn_harian, $pu);

                  $sbi_tkpn = get_sum_sbi($bln1, $tkpn_bln, $pu);
                  // $ancak_hi = get_tgpn_oss($hancak, $pu, 'jumlah_ancak');
                  $bi = 'b' . $bln1;
                  $ancak_hi = get_sum_bi_ancak($bi, $tbl_ancak_panen, $pu);

                  $hi = $hi_tkpn - $ancak_hi;
                  $hl = $hl_tkpn - $ancak_hi;
                  $hi_hl = $hi - $hl;


                  $rata2 = $rata2_tkpn - $ancak_hi;
                  $sdhi = $sdhi_tkpn - $ancak_hi;
                  $sdbi_tkpn = ($sbi_tkpn + $sdhi_tkpn) / $bln1;
                  $sdbi = $sdbi_tkpn - $ancak_hi;

                  $data_bulan_tkpn = [];
                  $bg = [];
                  $val = [];
                  $x = 31;
                  for ($b = 1; $b < $bln1; $b++) {
                    $loopB = 'b' . $b;
                    $sum_bulan = get_sum_bl($loopB, $tkpn_bln, $pu);
                    $data_bulan_tkpn[] = $sum_bulan;

                    $bg[] = $loopB;
                  }

                  foreach ($bg as $i => $b) {
                    $bulan = preg_replace('/\D/', '', $b);

                    if ($bulan >= $month_now && $thn1 == $tahun_sekarang) {
                      $val[$i] = 0;
                    } else {
                      $hasil_tkpn = $data_bulan_tkpn[$i];
                      $hasil = $hasil_tkpn - $ancak_hi;
                      $val[$i] = $hasil;
                    }
                  }

                  $data_bulan = [];
                  foreach ($val as $v) {
                    $data_bulan[] = $v == 0 ? '' : number_format($v, 0, ',', '.');
                  }



                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } elseif ($val['type'] == '10') {
                  $data_bulan_hke = [];
                  $bg = [];
                  $val = [];
                  $x = 31;
                  for ($b = 1; $b < $bln1; $b++) {
                    $loopB = 'b' . $b;
                    $sum_bulan_tkp = get_sum_bl($loopB, $tkpn_bln, $pu);
                    $sum_bulan_tks = get_sum_bl($loopB, $tbl_tkps_bln, $pu);
                    $data_bulan_hke[] = bagi_kali_2v_100($sum_bulan_tkp, $sum_bulan_tks);

                    $bg[] = $loopB;
                  }

                  foreach ($bg as $i => $b) {
                    $bulan = preg_replace('/\D/', '', $b);

                    if ($bulan >= $month_now && $thn1 == $tahun_sekarang) {
                      $val[$i] = 0;
                    } else {
                      $val[$i] = $data_bulan_hke[$i];
                    }
                  }

                  $data_bulan = [];
                  foreach ($val as $v) {
                    $data_bulan[] = $v == 0 ? '' : number_format($v, 2, ',', '.');
                  }


                  $ashi_hi = get_sum_hi($ptg1, $tkpn_harian, $pu);
                  $tshi_hi = get_sum_hi($ptg1, $tbl_hke2, $pu);

                  $hi = bagi_kali_2v_100($ashi_hi, $tshi_hi);
                  $ashi_hl = get_sum_hi($ptg2, $tkpn_harian, $pu);
                  $tshi_hl = get_sum_hi($ptg2, $tbl_hke2, $pu);

                  $hl = bagi_kali_2v_100($ashi_hl, $tshi_hl);

                  $x = get_sum_tsdhi_hke($tgl_efektif, $tkpn_harian, $pu);
                  $ashi_tsdhi = pembagian($x, $countTgl);
                  $y = get_sum_tsdhi_hke($tgl_efektif, $tbl_hke2, $pu);
                  $tshi_tsdhi = pembagian($y, $countTgl);

                  // $ashi_tsdhi = get_sum_tsdhi($w0, $tkpn_harian, $pu);
                  // $tshi_tsdhi = get_sum_tsdhi($w0, $tbl_hke2, $pu);
                  $sdhi = bagi_kali_2v_100($ashi_tsdhi, $tshi_tsdhi);

                  $akbl = get_sum_sbi($bln1, $tbl_hke_akbk, $pu);
                  $adbl = get_sum_sbi($bln1, $tbl_hke_abdb, $pu);
                  $atbl = get_sum_sbi($bln1, $tbl_hke_abtd, $pu);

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
                  $hi_hl = $hi - $hl;


                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 2, ',', '.'), 'sdhi' => number_format($sdhi, 2, ',', '.'), 'sdbi' => number_format($sdbi, 2, ',', '.')];
                } elseif ($val['type'] == '11') {
                  $data_bulan_jjpn = [];
                  $bg = [];
                  $val = [];
                  $x = 31;
                  for ($b = 1; $b < $bln1; $b++) {
                    $loopB = 'b' . $b;
                    $sum_bulan = get_sum_bl($loopB, $jjpn_bln, $pu);
                    $data_bulan_jjpn[] = $sum_bulan;

                    $bg[] = $loopB;
                  }

                  foreach ($bg as $i => $b) {
                    $bulan = preg_replace('/\D/', '', $b);

                    if ($bulan >= $month_now && $thn1 == $tahun_sekarang) {
                      $val[$i] = 0;
                    } else {
                      $val[$i] = $data_bulan_jjpn[$i];
                    }
                  }

                  $data_bulan = [];
                  foreach ($val as $v) {
                    $data_bulan[] = $v == 0 ? '' : number_format($v, 0, ',', '.');
                  }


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
                  $data_bulan_jjkr = [];
                  $bg = [];
                  $val = [];
                  $x = 31;
                  for ($b = 1; $b < $bln1; $b++) {
                    $loopB = 'b' . $b;
                    $sum_bulan = get_sum_bl($loopB, $tbl_aktual_janjang_bi, $pu);
                    $data_bulan_jjkr[] = $sum_bulan;

                    $bg[] = $loopB;
                  }

                  foreach ($bg as $i => $b) {
                    $bulan = preg_replace('/\D/', '', $b);

                    if ($bulan >= $month_now && $thn1 == $tahun_sekarang) {
                      $val[$i] = 0;
                    } else {
                      $val[$i] = $data_bulan_jjkr[$i];
                    }
                  }

                  $data_bulan = [];
                  foreach ($val as $v) {
                    $data_bulan[] = $v == 0 ? '' : number_format($v, 0, ',', '.');
                  }

                  $hi = get_sum_hi($ptg1, $tbl_aktual_janjang_hi, $pu);
                  $hl = get_sum_hi($ptg2, $tbl_aktual_janjang_hi, $pu);
                  $sdhi = get_sum_tsdhi($w0, $tbl_aktual_janjang_hi, $pu);
                  $sbi = get_sum_sbi($bln1, $tbl_aktual_janjang_bi, $pu);
                  $sdbi = $sbi + $sdhi;
                  $hi_hl = $hi - $hl;
                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } elseif ($val['type'] == '13') {
                  $data_bulan_restan = [];
                  $bg = [];
                  $val = [];
                  $x = 31;
                  for ($b = 1; $b < $bln1; $b++) {
                    $loopB = 'b' . $b;
                    $sum_bulan = get_sum_bl($loopB, $rstn_bln, $pu);
                    $data_bulan_restan[] = $sum_bulan;

                    $bg[] = $loopB;
                  }

                  foreach ($bg as $i => $b) {
                    $bulan = preg_replace('/\D/', '', $b);

                    if ($bulan >= $month_now && $thn1 == $tahun_sekarang) {
                      $val[$i] = 0;
                    } else {
                      $val[$i] = $data_bulan_restan[$i];
                    }
                  }

                  $data_bulan = [];
                  foreach ($val as $v) {
                    $data_bulan[] = $v == 0 ? '' : number_format($v, 0, ',', '.');
                  }

                  $hari_ini = get_sum_hi($ptg1, $rstn, $pu);
                  $hari_lalu = get_sum_hi($ptg2, $rstn, $pu);
                  $hi = pembagian($hari_ini, 1000);
                  $hl = pembagian($hari_lalu, 1000);
                  // $shi_rstn = get_sum_tsdhi($w0, $rstn, $pu);
                  // $shi = pembagian($shi_rstn, 1000);
                  // $jshi = get_sdhi($w0, $rstn, $pu);
                  // $sdhi =  pembagian($shi, $jshi);

                  $shi = get_sum_tsdhi_avg($w0, $rstn, $pu);
                  $sdhi = pembagian($shi, 1000);

                  $bulan_ini = get_sum_sbi($bln1, $rstn_bln, $pu);
                  $sdbi = ($bulan_ini + $sdhi) / $bln1;
                  // $sdbi = ($bulan_ini + $sdhi);
                  $hi_hl = $hi - $hl;
                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } elseif ($val['type'] == '14') {
                  $data_bulan = ['', '', '', ''];
                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => '', 'sdhi' => '', 'sdbi' => ''];
                } elseif ($val['type'] == '15') {
                  $data_bulan_akp = [];
                  $bg = [];
                  $val = [];
                  $x = 31;
                  for ($b = 1; $b < $bln1; $b++) {
                    $loopB = 'b' . $b;
                    $hke_bi = $data_hke_setahun[$loopB];
                    $sum_bulan_lstm = get_sum_bl('actual', $tbl_lstm, $pu);
                    $sum_bulan_jpkk = get_sum_bl($loopB, $tabel_pkkt, $pu);
                    $sum_bulan_jjpn = get_sum_bl($loopB, $jjpn_bln, $pu);
                    $data_lspn = get_sum_bl($loopB, $lspn_bln, $pu);
                    $data_lspn =  $data_lspn * $hke_bi;
                    // $data_lspn = get_sum_sdbi_total($b, $lspn_bln2, $pu);
                    $spht = pembagian($sum_bulan_jpkk, $sum_bulan_lstm);
                    $hasil = bagi_kali_3v_100($sum_bulan_jjpn, $data_lspn, $spht);
                    $data_bulan_akp[] = $hasil;

                    $bg[] = $loopB;
                  }

                  foreach ($bg as $i => $b) {
                    $bulan = preg_replace('/\D/', '', $b);

                    if ($bulan >= $month_now && $thn1 == $tahun_sekarang) {
                      $val[$i] = 0;
                    } else {
                      $val[$i] = $data_bulan_akp[$i];
                    }
                  }

                  $data_bulan = [];
                  foreach ($val as $v) {
                    $data_bulan[] = $v == 0 ? '' : number_format($v, 0, ',', '.');
                  }

                  $jjgi = get_sum_hi($ptg1, $jjpn, $pu);
                  $luas_panen = get_sum_hi($ptg1, $lspn, $pu);
                  $jjgi2 = get_sum_hi($ptg2, $jjpn, $pu);
                  $luas_panen2 = get_sum_hi($ptg2, $lspn, $pu);

                  $lstm = get_sum_bl('actual', $tbl_lstm, $pu);
                  $jpkk = get_sum_bi2($bi, $tabel_pkkt, $pu);
                  $spht = pembagian($jpkk, $lstm);

                  $bulan_lstm = get_mbsum_sbi($bln1, $tbl_lstm2, $pu);
                  $bulan_jpkk = get_mbsum_sbi($bln1, $tabel_pkkt, $pu);
                  $spht_bulan = pembagian($bulan_jpkk, $bulan_lstm);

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
                  if ($jjgi == 0 || $luas_panen == 0 || $spht == 0) {
                    $sdhi = 0;
                  } else {
                    $sdhi = ($jjgi / ($luas_panen * $spht)) * 100;
                  }

                  $jjgi = get_sum_sbi($bln1, $jjpn_bln, $pu);
                  $luas_panen = 0;
                  for ($i = 1; $i < $bln1; $i++) {
                    $varB = 'b' . $i;
                    $x = get_sum_bl($varB, $lspn_bln, $pu);
                    // $x = get_sum_sdbi_total($i, $lspn_bln2, $pu);
                    $luas_panen += $x;
                  }
                  // $luas_panen = get_sum_sbi($bln1, $lspn_bln, $pu);
                  // $data_lspn_0 = get_sum_sdbi_total($bln1, $lspn_bln2, $pu);
                  if ($jjgi == 0 or $luas_panen == 0 or $spht_bulan == 0) {
                    $sbi = 0;
                  } else {
                    $sbi = ($jjgi / ($luas_panen * $spht_bulan)) * 100;
                  }
                  $sdbi = $sbi + $sdhi;
                  $hi_hl = $hi - $hl;
                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } elseif ($val['type'] == '16') {
                  $data_bulan_bjr = [];
                  $bg = [];
                  $val = [];
                  $x = 31;
                  for ($b = 1; $b < $bln1; $b++) {
                    $loopB = 'b' . $b;

                    $sum_bulan_act = get_sum_bl($loopB, $tbl_aktual_bln_thi, $pu);
                    $sum_bulan_jjkr = get_sum_bl($loopB, $tbl_aktual_janjang_bi, $pu);
                    $hasil = bagi_kali_2v_1000($sum_bulan_act, $sum_bulan_jjkr);
                    $data_bulan_bjr[] = $hasil;

                    $bg[] = $loopB;
                  }

                  foreach ($bg as $i => $b) {
                    $bulan = preg_replace('/\D/', '', $b);

                    if ($bulan >= $month_now && $thn1 == $tahun_sekarang) {
                      $val[$i] = 0;
                    } else {
                      $val[$i] = $data_bulan_bjr[$i];
                    }
                  }

                  $data_bulan = [];
                  foreach ($val as $v) {
                    $data_bulan[] = $v == 0 ? '' : number_format($v, 2, ',', '.');
                  }


                  $act_hi = get_sum_hi($ptg1, $tbl_produksi_harian_thi, $pu);
                  $act_hl = get_sum_hi($ptg2, $tbl_produksi_harian_thi, $pu);
                  $act_sdhi = get_sum_tsdhi($w0, $tbl_produksi_harian_thi, $pu);
                  $act_bulan_ini = get_sum_sbi($bln1, $tbl_aktual_bln_thi, $pu);
                  $act_sdbi = $act_bulan_ini + $act_sdhi;
                  $act_rata2 = $act_sdhi / $w0;

                  $jjkirim_hi = get_sum_hi($ptg1, $tbl_aktual_janjang_hi, $pu);
                  $jjkirim_hl = get_sum_hi($ptg2, $tbl_aktual_janjang_hi, $pu);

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

                  $jjkr_sdhi = get_sum_tsdhi($w0, $tbl_aktual_janjang_hi, $pu);
                  $jjkr_sbi = get_sum_sbi($bln1, $tbl_aktual_janjang_bi, $pu);
                  $jjkr_rata2 = $jjkr_sdhi / $w0;
                  $jjkr_sdbi = $jjkr_sbi + $jjkr_sdhi;
                  $sdhi = bagi_kali_2v_1000($act_sdhi, $jjkr_sdhi);
                  $sdbi = bagi_kali_2v_1000($act_sdbi, $jjkr_sdbi);


                  $rata2 = ($act_rata2 / $jjkr_rata2) * 1000;
                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 2, ',', '.'), 'sdhi' => number_format($sdhi, 2, ',', '.'), 'sdbi' => number_format($sdbi, 2, ',', '.')];
                } elseif ($val['type'] == '17') {
                  $actual = get_sum_hi($ptg1, $tbl_produksi_harian_thi, $pu);
                  $tk_panen = get_sum_hi($ptg1, $tkpn_harian, $pu);

                  $actual2 = get_sum_hi($ptg2, $tbl_produksi_harian_thi, $pu);
                  $tk_panen2 = get_sum_hi($ptg2, $tkpn_harian, $pu);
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


                  $data_bulan_outputPanen = [];
                  $bg = [];
                  $val = [];
                  $x = 31;
                  for ($b = 1; $b < $bln1; $b++) {
                    $loopB = 'b' . $b;
                    // $sum_bulan_act1 = get_sum_tsdhi_estate($x, $b, $tbl_produksi_harian, $pu);
                    // $sum_bulan_tkp1 = get_sum_tsdhi_estate($x, $b, $tbl_tkpn_bln2, $pu);
                    $hkeX = $data_hke_setahun[$loopB];
                    $sum_bulan_act = get_sum_bl($loopB, $tbl_aktual_bln_thi, $pu);
                    $sum_bulan_tkp = get_sum_bl($loopB, $tkpn_bln, $pu);
                    $ptshi = $sum_bulan_act * 1000;
                    $tk_inti = $sum_bulan_tkp * $hkeX;
                    $hasil = pembagian($ptshi, $tk_inti);
                    $data_bulan_outputPanen[] = $hasil;


                    $bg[] = $loopB;
                  }

                  foreach ($bg as $i => $b) {
                    $bulan = preg_replace('/\D/', '', $b);

                    if ($bulan >= $month_now && $thn1 == $tahun_sekarang) {
                      $val[$i] = 0;
                    } else {
                      $val[$i] = $data_bulan_outputPanen[$i];
                    }
                  }

                  $data_bulan = [];
                  foreach ($val as $v) {
                    $data_bulan[] = $v == 0 ? '' : number_format($v, 0, ',', '.');
                  }

                  $ptshi = get_sum_tsdhi_hke($tgl_efektif, $tbl_produksi_harian_thi, $pu);
                  $tshi = get_sum_tsdhi_hke($tgl_efektif, $tkpn_harian, $pu);
                  // $ptshi = get_sum_tsdhi($w0, $tbl_produksi_harian_thi, $pu);
                  // $tshi = get_sum_tsdhi($w0, $tkpn_harian, $pu);
                  $ptshi = $ptshi * 1000;
                  if ($ptshi == 0 or $tshi == 0) {
                    $sdhi = 0;
                  } else {
                    $sdhi = ($ptshi / $tshi);
                  }

                  $psbl = get_sum_sbi($bln1, $tbl_aktual_bln_thi, $pu);
                  // $tsbl = get_sum_sbi($bln1, $tbl_hkpn, $pu);
                  $psbl = $psbl * 1000;
                  for ($i = 1; $i < $bln1; $i++) {
                    $bx = 'b' . $i;
                    $hkebX = $data_hke_setahun[$bx];
                    $tkB = get_sum_bl($bx, $tkpn_bln, $pu);
                    $jmlh_hkpanen += $tkB * $hkebX;
                    // $jmlh_hkpanen += get_sum_tsdhi_estate(31, $i, $tbl_tkpn_bln2, $pu);
                  }
                  if (($psbl + $ptshi) == 0 or ($jmlh_hkpanen + $tshi) == 0) {
                    $sdbi = 0;
                  } else {
                    $sdbi = (($psbl + $ptshi) / ($jmlh_hkpanen + $tshi));
                  }
                  if ($bln1 == 1) {
                    $sdbi = $sdhi;
                  } else {
                    $sdbi = $sdbi;
                  }

                  $data_harvesting[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } elseif ($val['type'] == '18') {
                  $data_bulan_haCover = [];
                  $bg = [];
                  $val = [];
                  $x = 31;
                  for ($b = 1; $b < $bln1; $b++) {
                    $loopB = 'b' . $b;

                    $sum_bulan_lspn = get_sum_bl($loopB, $lspn_bln, $pu);
                    $sum_bulan_tkpn = get_sum_bl($loopB, $tkpn_bln, $pu);
                    $hasil = pembagian($sum_bulan_lspn, $sum_bulan_tkpn);
                    $data_bulan_haCover[] = $hasil;

                    $bg[] = $loopB;
                  }

                  foreach ($bg as $i => $b) {
                    $bulan = preg_replace('/\D/', '', $b);

                    if ($bulan >= $month_now && $thn1 == $tahun_sekarang) {
                      $val[$i] = 0;
                    } else {
                      $val[$i] = $data_bulan_haCover[$i];
                    }
                  }

                  $data_bulan = [];
                  foreach ($val as $v) {
                    $data_bulan[] = $v == 0 ? '' : number_format($v, 2, ',', '.');
                  }

                  $hi_lspn = get_sum_hi($ptg1, $lspn, $pu);
                  $hi_tkpn = get_sum_hi($ptg1, $tkpn_harian, $pu);

                  $hi = pembagian($hi_lspn, $hi_tkpn);


                  $hl_lspn = get_sum_hl($ptg2, $lspn, $pu);
                  $hl_tkpn = get_sum_hl($ptg2, $tkpn_harian, $pu);

                  $hl = pembagian($hl_lspn, $hl_tkpn);
                  $hi_hl = $hi - $hl;


                  // $shi_lspn = get_sum_tsdhi($w0, $lspn, $pu);
                  // $jshi_lspn = get_sdhi($w0, $lspn, $pu);
                  // $sdhi_lspn = pembagian($shi_lspn, $jshi_lspn);
                  $sdhi_lspn = get_sum_tsdhi_avg($w0, $lspn, $pu);

                  $sbi_lspn = get_sum_sbi($bln1, $lspn_bln, $pu);

                  $sdbi_lspn = ($sbi_lspn + $sdhi_lspn) / $bln1;

                  // $shi_tkpn = get_sum_tsdhi($w0, $tkpn_harian, $pu);
                  // $jshi_tkpn = get_sdhi($w0, $tkpn_harian, $pu);
                  // $sdhi_tkpn = pembagian($shi_tkpn, $jshi_tkpn);
                  $sdhi_tkpn = get_sum_tsdhi_avg($w0, $tkpn_harian, $pu);

                  $sbi_tkpn = get_sum_sbi($bln1, $tkpn_bln, $pu);
                  $sdbi_tkpn = ($sbi_tkpn + $sdhi_tkpn) / $bln1;


                  $sdhi = pembagian($sdhi_lspn, $sdhi_tkpn);
                  $sdbi = pembagian($sdbi_lspn, $sdbi_tkpn);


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
              $tbl_hke = mysqli_query($conn, "SELECT count(tgl) as hke FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and ket ='' and tgl<=$w0");
              $hke = mysqli_fetch_assoc($tbl_hke);
              $tbl_ripe = mysqli_query($conn, "SELECT * FROM db_mutubuah WHERE tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='RPNS'");

              // $tbl_ripe = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='RPNS' AND $where");

              $tbl_unripe = mysqli_query($conn, "SELECT * FROM db_mutubuah WHERE tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='UNRP'");

              $tbl_brondol = mysqli_query($conn, "SELECT * FROM db_mutubuah WHERE tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='LOSE'");

              $tbl_kontaminasi = mysqli_query($conn, "SELECT * FROM db_mutubuah WHERE tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='KONT'");

              $tbl_ripe_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='RPNS' AND $where");

              $tbl_unripe_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='UNRP' AND $where");

              $tbl_brondol_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='LOSE' AND $where");

              $tbl_kontaminasi_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='KONT' AND $where");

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

                for ($ms = $tgl_start; $ms <= $tgl_end; $ms++) {

                  $tg = 'tgl' . $ms;
                  if ($ms == 1) {
                    $m = 1;
                  } else {
                    $m = $ms - 1;
                  }
                  $tg2 = 'tgl' . $m;
                  if ($val['type'] == '1') {
                    $hi = get_sum_hi_estate($tg, $tbl_ripe, $pu);
                    // $hi = get_esum_hi_avg_mutubuah($tg, $tbl_ripe, $tbl_produksi_harian, $pu);
                    // $hi = get_esum_hi_avg($tg, $tbl_ripe, $pu);
                    $data_quality[$key]['data_tgl'][] = ['hi' => $hi];
                  } elseif ($val['type'] == '2') {
                    $hi = get_sum_hi_estate($tg, $tbl_unripe, $pu);
                    // $hi = get_esum_hi_avg($tg, $tbl_unripe, $pu);
                    $data_quality[$key]['data_tgl'][] = ['hi' => $hi];
                  } elseif ($val['type'] == '3') {
                    $hi = get_sum_hi_estate($tg, $tbl_brondol, $pu);
                    // $hi = get_esum_hi_avg($tg, $tbl_brondol, $pu);
                    $data_quality[$key]['data_tgl'][] = ['hi' => $hi];
                  } elseif ($val['type'] == '4') {
                    $hi = get_sum_hi_estate($tg, $tbl_kontaminasi, $pu);
                    // $hi = get_esum_hi_avg($tg, $tbl_kontaminasi, $pu);
                    $data_quality[$key]['data_tgl'][] = ['hi' => $hi];
                  }
                }
                if ($val['type'] == '1') {
                  $data_bulan_ripe = [];
                  $bg = [];
                  $val = [];
                  $x = 31;
                  for ($b = 1; $b < $bln1; $b++) {
                    $loopB = 'b' . $b;
                    $sum_bulan = get_sum_bi_avarage($loopB, $tbl_ripe_bln, $pu);
                    $data_bulan_ripe[] = $sum_bulan;

                    $bg[] = $loopB;
                  }

                  foreach ($bg as $i => $b) {
                    $bulan = preg_replace('/\D/', '', $b);

                    if ($bulan >= $month_now && $thn1 == $tahun_sekarang) {
                      $val[$i] = 0;
                    } else {
                      $val[$i] = $data_bulan_ripe[$i];
                    }
                  }
                  $data_bulan = [];
                  foreach ($val as $v) {
                    $data_bulan[] = $v == 0 ? '' : $v;
                  }
                  $hi = get_sum_hi_estate($ptg1, $tbl_ripe, $pu);
                  $hl = get_sum_hi_estate($ptg2, $tbl_ripe, $pu);
                  $nshi = get_sum_tsdhi_est($w0, $tbl_ripe, $pu);
                  $sdhi = pembagian($nshi, $hke['hke']);

                  $arr_sdbi = $val;
                  $arr_sdbi[] = $sdhi;
                  $sum_sdbi = 0;
                  $cnt_sdbi = 0;
                  foreach ($arr_sdbi as $v) {
                    if ($v > 0) {
                      $sum_sdbi += $v;
                      $cnt_sdbi++;
                    }
                  }
                  $sdbi = $cnt_sdbi > 0 ? $sum_sdbi / $cnt_sdbi : 0;

                  $hi_hl = $hi - $hl;

                  $data_quality[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => $hi_hl, 'sdhi' => $sdhi, 'sdbi' => $sdbi];
                } elseif ($val['type'] == '2') {
                  $data_bulan_unripe = [];
                  $bg = [];
                  $val = [];
                  $x = 31;
                  for ($b = 1; $b < $bln1; $b++) {
                    $loopB = 'b' . $b;
                    $sum_bulan = get_sum_bi_avarage($loopB, $tbl_unripe_bln, $pu);
                    $data_bulan_unripe[] = $sum_bulan;

                    $bg[] = $loopB;
                  }

                  foreach ($bg as $i => $b) {
                    $bulan = preg_replace('/\D/', '', $b);

                    if ($bulan >= $month_now && $thn1 == $tahun_sekarang) {
                      $val[$i] = 0;
                    } else {
                      $val[$i] = $data_bulan_unripe[$i];
                    }
                  }

                  $data_bulan = [];
                  foreach ($val as $v) {
                    $data_bulan[] = $v == 0 ? '' : $v;
                  }

                  $hi = get_sum_hi_estate($ptg1, $tbl_unripe, $pu);
                  $hl = get_sum_hi_estate($ptg2, $tbl_unripe, $pu);
                  $nshi = get_sum_tsdhi_est($w0, $tbl_unripe, $pu);
                  $sdhi = pembagian($nshi, $hke['hke']);
                  $arr_sdbi = $val;
                  $arr_sdbi[] = $sdhi;
                  $sum_sdbi = 0;
                  $cnt_sdbi = 0;
                  foreach ($arr_sdbi as $v) {
                    if ($v > 0) {
                      $sum_sdbi += $v;
                      $cnt_sdbi++;
                    }
                  }
                  $sdbi = $cnt_sdbi > 0 ? $sum_sdbi / $cnt_sdbi : 0;

                  $hi_hl = $hi - $hl;

                  $data_quality[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => $hi_hl, 'sdhi' => $sdhi, 'sdbi' => $sdbi];
                } elseif ($val['type'] == '3') {
                  $data_bulan_brondol = [];
                  $bg = [];
                  $val = [];
                  $x = 31;
                  for ($b = 1; $b < $bln1; $b++) {
                    $loopB = 'b' . $b;
                    $sum_bulan = get_sum_bi_avarage($loopB, $tbl_brondol_bln, $pu);
                    $data_bulan_brondol[] = $sum_bulan;

                    $bg[] = $loopB;
                  }

                  foreach ($bg as $i => $b) {
                    $bulan = preg_replace('/\D/', '', $b);

                    if ($bulan >= $month_now && $thn1 == $tahun_sekarang) {
                      $val[$i] = 0;
                    } else {
                      $val[$i] = $data_bulan_brondol[$i];
                    }
                  }

                  $data_bulan = [];
                  foreach ($val as $v) {
                    $data_bulan[] = $v == 0 ? '' : $v;
                  }


                  $hi = get_sum_hi_estate($ptg1, $tbl_brondol, $pu);
                  $hl = get_sum_hi_estate($ptg2, $tbl_brondol, $pu);
                  $nshi = get_sum_tsdhi_est($w0, $tbl_brondol, $pu);
                  $sdhi = pembagian($nshi, $hke['hke']);
                  $arr_sdbi = $val;
                  $arr_sdbi[] = $sdhi;
                  $sum_sdbi = 0;
                  $cnt_sdbi = 0;
                  foreach ($arr_sdbi as $v) {
                    if ($v > 0) {
                      $sum_sdbi += $v;
                      $cnt_sdbi++;
                    }
                  }
                  $sdbi = $cnt_sdbi > 0 ? $sum_sdbi / $cnt_sdbi : 0;

                  $hi_hl = $hi - $hl;

                  $data_quality[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => $hi_hl, 'sdhi' => $sdhi, 'sdbi' => $sdbi];
                } elseif ($val['type'] == '4') {
                  $data_bulan_kont = [];
                  $bg = [];
                  $val = [];
                  $x = 31;
                  for ($b = 1; $b < $bln1; $b++) {
                    $loopB = 'b' . $b;
                    $sum_bulan = get_sum_bi_avarage($loopB, $tbl_kontaminasi_bln, $pu);
                    $data_bulan_kont[] = $sum_bulan;
                    $bg[] = $loopB;
                  }

                  foreach ($bg as $i => $b) {
                    $bulan = preg_replace('/\D/', '', $b);

                    if ($bulan >= $month_now && $thn1 == $tahun_sekarang) {
                      $val[$i] = 0;
                    } else {
                      $val[$i] = $data_bulan_kont[$i];
                    }
                  }

                  $data_bulan = [];
                  foreach ($val as $v) {
                    $data_bulan[] = $v == 0 ? '' : $v;
                  }

                  $hi = get_sum_hi_estate($ptg1, $tbl_kontaminasi, $pu);
                  $hl = get_sum_hi_estate($ptg2, $tbl_kontaminasi, $pu);
                  $nshi = get_sum_tsdhi_est($w0, $tbl_kontaminasi, $pu);
                  $sdhi = pembagian($nshi, $hke['hke']);
                  $arr_sdbi = $val;
                  $arr_sdbi[] = $sdhi;
                  $sum_sdbi = 0;
                  $cnt_sdbi = 0;
                  foreach ($arr_sdbi as $v) {
                    if ($v > 0) {
                      $sum_sdbi += $v;
                      $cnt_sdbi++;
                    }
                  }
                  $sdbi = $cnt_sdbi > 0 ? $sum_sdbi / $cnt_sdbi : 0;

                  $hi_hl = $hi - $hl;

                  $data_quality[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => $hi_hl, 'sdhi' => $sdhi, 'sdbi' => $sdbi];
                }
              }
              ?>

              <tr class="fw-bold" style="border: 1px solid black">
                <td class="td" style="vertical-align:middle;text-align:left;background-color:#FFC" colspan="<?= $colspan_tgl + $bln1 + 6 ?>">FFB PRODUCTION</td>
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
                      // } else {
                      //   if (($val - $row2['hl']) < 0) {
                      //     $text_color_val = '#F00';
                      //     $color_val = $bg;
                      //   } else {
                      //     $text_color_val = '#000';
                      //     $color_val = $bg;
                      //   }
                    }
                  ?>
                    <td style="vertical-align:middle;text-align:right;background-color:<?= $color_val ?>;color:<?= $text_color_val ?>"><?= $val  ?></td>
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
                  <td style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ? $bg_color : $bg ?>;color:<?= $text_color ?>"><?= $row['hi_hl'] == '0' || $row['hi_hl'] == '0,00' ? '' : $row['hi_hl'] ?></td>

                  <td style="vertical-align:middle;text-align:right;background-color:<?= $sdhi_color ? $sdhi_color : $bg ?>;color:<?= $text_color_sdhi ?>"><?= $row['sdhi'] == '0' || $row['sdhi'] == '0,00' ? '' : $row['sdhi'] ?></td>
                  <td style="vertical-align:middle;text-align:right;background-color:<?= $sdbi_color ? $sdbi_color : $bg ?>;color:<?= $text_color_sdbi ?>"><?= $row['sdbi'] == '0' || $row['sdbi'] == '0,00' ? '' : $row['sdbi'] ?></td>
                </tr>
              <?php
              } ?>

              <tr class="fw-bold" style="border: 1px solid black">
                <td class="td" style="vertical-align:middle;text-align:left;background-color:#FFC" colspan="<?= $colspan_tgl + $bln1 + 6 ?>">HARVESTING MANAGEMENT</td>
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
                    <td style="vertical-align:middle;text-align:right;background-color:<?= $bg ?>;color:<?= $color ?>"><?= $row2['hi'] == '0' || $row2['hi'] == '0,00' ? '' : $row2['hi'] ?></td>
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
                  <td style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ? $bg_color : $bg ?>;color:<?= $text_color ?>"><?= $row['hi_hl'] == '0' || $row['hi_hl'] == '0,00' ? '' : $row['hi_hl'] ?></td>

                  <td style="vertical-align:middle;text-align:right;background-color:<?= $bg ?>;color:<?= $text_color_sdhi ?>"><?= $row['sdhi'] == '0' || $row['sdhi'] == '0,00' ? '' : $row['sdhi'] ?></td>
                  <td style="vertical-align:middle;text-align:right;background-color:<?= $bg ?>;color:<?= $text_color_sdbi ?>"><?= $row['sdbi'] == '0' || $row['sdbi'] == '0,00' ? '' : $row['sdbi'] ?></td>
                </tr>
              <?php
              } ?>

              <tr class="fw-bold" style="border: 1px solid black">
                <td class="td" style="vertical-align:middle;text-align:left;background-color:#FFC" colspan="<?= $colspan_tgl + $bln1 + 6 ?>">FFB QUALITY</td>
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
                    <td style="vertical-align:middle;text-align:right;color:<?= $color ?>;background-color: <?= $bg_color ?>;"><?= $val == '0' || $val == '0,00' ? '' : number_format($val, 2,  ',', '.') ?></td>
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
                    <td style="vertical-align:middle;text-align:right;color:<?= $color ?>;background-color: <?= $bg_color ?>;"><?= $row2['hi'] == 0 ? '' : number_format($row2['hi'], 2,  ',', '.') ?></td>
                  <?php } ?>
                  <?php
                  if ($row['type'] == '1' || $row['type'] == '3') {
                    if ($row['hi_hl'] < 0) {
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
                    if ($row['hi_hl'] > 0) {
                      $color = '#F00';
                      $var = '▼';
                      $bg_color = '#F00';
                      $text_color = '#fff';
                    } elseif ($row['hi_hl'] == 0) {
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
                  <td style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ? $bg_color : '' ?>;color:<?= $text_color ?>"><?= $row['hi_hl'] == '0' || $row['hi_hl'] == '0,00' ? '' : number_format($row['hi_hl'], 2,  ',', '.')  ?></td>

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

                  <td style="vertical-align:middle;text-align:right;background-color:<?= $bg_color_sdhi ?>;color:<?= $color_sdhi ?>"><?= $row['sdhi'] == '0' || $row['sdhi'] == '0,00' ? '' : number_format($row['sdhi'], 2,  ',', '.') ?></td>
                  <td style="vertical-align:middle;text-align:right;background-color:<?= $bg_color_sdbi ?>;color:<?= $color_sdbi ?>"><?= $row['sdbi'] == '0' || $row['sdbi'] == '0,00' ? '' : number_format($row['sdbi'], 2,  ',', '.') ?></td>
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