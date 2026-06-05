<?php
include '../../conn.php';
include '../../comp_ip.php';
include '../../fungsi.php';
$time_sekarang = time();

if (isset($_GET['ep']) == '') {
  $ep = '';
} else {
  $ep = $_GET['ep'];
}
if ($ep == 1) {
  $tt = '.';
  $km = ',';
} elseif ($ep == 2) {
  $tt = '.';
  $km = '.';
}
if (!isset($_GET['pu']) || $_GET['pu'] == '') {
  $pu = 'BGA';
} else {
  $pu = $_GET['pu'];
}
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='ESTATE')  ");
if (mysqli_num_rows($pu0) == 0) {
  if ($user_name == 'Administrator' or $user_name == 'Admin') {
    $pu = 'BGA';
  } else {
    $pu = $user_name;
  }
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
$thn2 = $thn1 - 1; //$thn2 = substr($pl,0,4);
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
$pta = str_replace("tgl", "", $ptg1);
$bln2 = $bln1 - 1;
$tsdhi = sdhi($w0);
$bi = 'b' . $bln1;
$bl = 'b' . $bln2;
$sbl = sdbl($bln1);
if ($bln1 == 10) {
  $bln_text = 'OKTOBER';
} elseif ($bln1 == 11) {
  $bln_text = 'NOVEMBER';
} elseif ($bln1 == 12) {
  $bln_text = 'DESEMBER';
} else {
  $bln_text = bulan_angka($bln1);
}
$bb = array('JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGT', 'SEP', 'OKT', 'NOV', 'DES');
if ($w0 <= 10) {
  $wa = 1;
  $wb = 10;
} else {
  $wa = 1;
  $wb = $w0;
}

if ($bln1 == 1 or $bln1 == 2 or $bln1 == 3 or $bln1 == 4) {
  $bbc = 'BBC 1';
  $bbc_bln1 = 'b1';
  $bbc_bln2 = 'b2';
  $bbc_bln3 = 'b3';
  $bbc_bln4 = 'b4';
} else if ($bln1 == 5 or $bln1 == 6 or $bln1 == 7 or $bln1 == 8) {
  $bbc = 'BBC 2';
  $bbc_bln1 = 'b5';
  $bbc_bln2 = 'b6';
  $bbc_bln3 = 'b7';
  $bbc_bln4 = 'b8';
} else if ($bln1 == 9 or $bln1 == 10 or $bln1 == 11 or $bln1 == 12) {
  $bbc = 'BBC 3';
  $bbc_bln1 = 'b9';
  $bbc_bln2 = 'b10';
  $bbc_bln3 = 'b11';
  $bbc_bln4 = 'b12';
}
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Produksi Internal Kebun.xls");
?>
<h1>DETAIL PRODUKSI INTERNAL</h1>
Periode : <?php echo $bln_text . ' ' . $thn1; ?>

<table cellpadding="0" cellspacing="0" border="1" class="display" id="example" style="background:#ccff99">
  <thead class="bg-primary">
    <tr class="text-white" style="background:#ccff99">
      <th style="vertical-align:middle;text-align:center" rowspan="3">UNIT</th>
      <th style="vertical-align:middle;text-align:center" rowspan="3">LUAS<br><?php echo $thn1 ?></th>
      <th style="vertical-align:middle;text-align:center" rowspan="3">RUT</th>
      <th style="vertical-align:middle;text-align:center" colspan="3">AKTUAL</th>
      <th style="vertical-align:middle;text-align:center" colspan="3">BUDGET</th>
      <th style="vertical-align:middle;text-align:center" colspan="<?php echo $wb + 7 ?>">PRODUKSI <?php echo $thn1 ?></th>
      <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="3">SENSUS <?php echo $thn1 ?></th>
      <th style="vertical-align:middle;text-align:center" colspan="3">GROWTH (%)</th>
      <th style="vertical-align:middle;text-align:center" colspan="2">ACH (%)</th>
      <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="3">YIELD<br><?php echo $thn1 ?><br>sdBi</th>
    <tr style="background:#ccff99">
      <th style="vertical-align:middle;text-align:center" colspan="3"><?php echo $thn2 ?></th>
      <th style="vertical-align:middle;text-align:center" colspan="3"><?php echo $thn1 ?></th>
      <th style="vertical-align:middle;text-align:center" colspan="<?php echo $w0 + 4 ?>">AKTUAL BULAN INI PERTANGGAL</th>
      <th style="vertical-align:middle;text-align:center" colspan="3">TOTAL</th>
      <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="3"><?php echo $bbc ?></th>
      <th style="vertical-align:middle;text-align:center" colspan="2"><?php echo $thn2 ?></th>
      <th style="vertical-align:middle;text-align:center"><?php echo $thn1 ?></th>
      <th style="vertical-align:middle;text-align:center" colspan="2">vs BGT</th>
    <tr style="background:#ccff99">
      <th style="vertical-align:middle;text-align:center">sdBL</th>
      <th style="vertical-align:middle;text-align:center">sdHi</th>
      <th style="vertical-align:middle;text-align:center">sdBi</th>
      <th style="vertical-align:middle;text-align:center">BL</th>
      <th style="vertical-align:middle;text-align:center">sdHi</th>
      <th style="vertical-align:middle;text-align:center">sdBi</th>
      <?php
      //if($w0<=5){$wa = 1; $wb = 5;}else{$wa = $w0-4; $wb = $w0;}
      for ($ms = $wa; $ms <= $wb; $ms++) {
        $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE periode='$bln1' and tgl='$ms' ");
        while ($fr = mysqli_fetch_array($fr0)) {
          $ml = $fr['ket'];
        }
        if ($ml == 'M' or $ml == 'L') {
          $tm = '#F00';
          $tm2 = '';
        } else {
          $tm = '';
          $tm2 = '';
        }
        echo '<th style="vertical-align:middle;color:' . $tm . ';background:' . $tm2 . ';text-align:center">Tgl<br><strong>' . $ms . '</strong></th>';
      } ?>

      <th style="vertical-align:middle;text-align:center">Hi</th>
      <th style="vertical-align:middle;text-align:center">HL</th>
      <th style="vertical-align:middle;text-align:center">Var</th>
      <th style="vertical-align:middle;text-align:center">Hi-HL</th>
      <th style="vertical-align:middle;text-align:center">BL</th>
      <th style="vertical-align:middle;text-align:center">sdHi</th>
      <th style="vertical-align:middle;text-align:center">sdBi</th>

      <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Sensus</th>
      <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Aktual</th>
      <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Ach<br>(%)</th>

      <th style="vertical-align:middle;text-align:center">sdHi</th>
      <th style="vertical-align:middle;text-align:center">sdBi</th>
      <th style="vertical-align:middle;text-align:center">Bi-BL</th>
      <th style="vertical-align:middle;text-align:center">sdHi</th>
      <th style="vertical-align:middle;text-align:center">sdBi</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $no = 0;
    if ($pu == 'BGA') {
      $rg = mysqli_query($conn, "SELECT nama_region FROM db_region where em='BGA' or em='REGION' order by bg ");
      $luas_panen = mysqli_query($conn, "SELECT * FROM db_panen_bln where tahun='$thn1' and id_detail='LSTM'");
      $rut_tanaman = mysqli_query($conn, "SELECT * FROM db_panen_bln where tahun='$thn1' and id_detail='RUTT' ");
      $vpt0 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_bulanan where tahun='$thn1' and ket='Aktual' and id_detail='PRDT' ");
      $vpt1 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='PRDT' ");
      $vpt2 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun ='$thn2' and periode='$bln1' and ket='Aktual' and id_detail='PRDT' ");
      $vpt3 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='PRDT' ");
      $vpt4 = mysqli_query($conn, "SELECT * FROM db_produksi_budget_harian where tahun='$thn1' and periode='$bln1' and ket='Budget' and id_detail='PRDT' ");
      $vpt5 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_bulanan where tahun ='$thn2' and ket='Aktual' and id_detail='PRDT' ");
      $vpt6 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_bulanan where tahun = '$thn1' and ket='Aktual' and id_detail='PRDT' ");
      $vpt7 = mysqli_query($conn, "SELECT * FROM db_produksi_budget_bulanan where tahun='$thn1' and ket='Budget' and id_detail='PRDT' ");
      $vpt8 = mysqli_query($conn, "SELECT * FROM db_produksi_budget_bulanan where tahun='$thn1' and ket='Budget' and id_detail='PRDT' ");
      $Crh = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1'and ket='Aktual' and id_detail='PRDT' ");

      $tsnssbbc123 = mysqli_query($conn, "SELECT * FROM db_produksi_budget_bulanan where tahun='$thn1' and ket='Sensus' and id_detail='PRST' ");
      //$tsnssdbl = mysqli_query($conn, "SELECT * FROM db_produksi_budget_bulanan where tahun='$thn1' and ket='Sensus' and id_detail='PRST' ");
      //$tsnssdhi = mysqli_query($conn, "SELECT * FROM db_produksi_budget_harian where tahun='$thn1' and periode='$bln1' and ket='Budget' and id_detail='PRST' ");
      $asnssdbl = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_bulanan where tahun='$thn1' and ket='Aktual' and id_detail='PRDT' ");
      $asnssdhi = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='PRDT' ");
    } elseif ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU') {
      $rg = mysqli_query($conn, "SELECT nama_region FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='ESTATE') order by data_order,kelompok ");
      $luas_panen = mysqli_query($conn, "SELECT * FROM db_panen_bln where tahun='$thn1' and id_detail='LSTM' ");
      $rut_tanaman = mysqli_query($conn, "SELECT * FROM db_panen_bln where tahun='$thn1' and id_detail='RUTT' ");
      $vpt0 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_bulanan where tahun='$thn1' and ket='Aktual' and id_detail='PRDT' ");
      $vpt1 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='PRDT' ");
      $vpt2 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun ='$thn2' and periode='$bln1' and ket='Aktual' and id_detail='PRDT' ");
      $vpt3 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='PRDT' ");
      $vpt4 = mysqli_query($conn, "SELECT * FROM db_produksi_budget_harian where tahun='$thn1' and periode='$bln1' and ket='Budget' and id_detail='PRDT' ");
      $vpt5 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_bulanan where tahun ='$thn2' and ket='Aktual' and id_detail='PRDT' ");
      $vpt6 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_bulanan where tahun = '$thn1' and ket='Aktual' and id_detail='PRDT' ");
      $vpt7 = mysqli_query($conn, "SELECT * FROM db_produksi_budget_bulanan where tahun='$thn1' and ket='Budget' and id_detail='PRDT' ");
      $vpt8 = mysqli_query($conn, "SELECT * FROM db_produksi_budget_bulanan where tahun='$thn1' and ket='Budget' and id_detail='PRDT' ");
      $Crh = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1'and ket='Aktual' and id_detail='PRDT' ");

      $tsnssbbc123 = mysqli_query($conn, "SELECT * FROM db_produksi_budget_bulanan where tahun='$thn1' and ket='Sensus' and id_detail='PRST' ");
      //$tsnssdbl = mysqli_query($conn, "SELECT * FROM db_produksi_budget_bulanan where tahun='$thn1' and ket='Sensus' and id_detail='PRST' ");
      //$tsnssdhi = mysqli_query($conn, "SELECT * FROM db_produksi_budget_harian where tahun='$thn1' and periode='$bln1' and ket='Budget' and id_detail='PRST' ");
      $asnssdbl = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_bulanan where tahun='$thn1' and ket='Aktual' and id_detail='PRDT' ");
      $asnssdhi = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='PRDT' ");
    } elseif (substr($pu, 0, 3) == 'REG') {
      $rg = mysqli_query($conn, "SELECT nama_region FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or (rank='ESTATE' and reg='$pu') order by data_order,kelompok ");
      $luas_panen = mysqli_query($conn, "SELECT * FROM db_panen_bln where tahun='$thn1' and id_detail='LSTM' ");
      $rut_tanaman = mysqli_query($conn, "SELECT * FROM db_panen_bln where tahun='$thn1' and id_detail='RUTT' ");
      $vpt0 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_bulanan where tahun='$thn1' and ket='Aktual' and id_detail='PRDT' ");
      $vpt1 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='PRDT' ");
      $vpt2 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun ='$thn2' and periode='$bln1' and ket='Aktual' and id_detail='PRDT' ");
      $vpt3 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='PRDT' ");
      $vpt4 = mysqli_query($conn, "SELECT * FROM db_produksi_budget_harian where tahun='$thn1' and periode='$bln1' and ket='Budget' and id_detail='PRDT' ");
      $vpt5 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_bulanan where tahun ='$thn2' and ket='Aktual' and id_detail='PRDT' ");
      $vpt6 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_bulanan where tahun = '$thn1' and ket='Aktual' and id_detail='PRDT' ");
      $vpt7 = mysqli_query($conn, "SELECT * FROM db_produksi_budget_bulanan where tahun='$thn1' and ket='Budget' and id_detail='PRDT' ");
      $vpt8 = mysqli_query($conn, "SELECT * FROM db_produksi_budget_bulanan where tahun='$thn1' and ket='Budget' and id_detail='PRDT' ");
      $Crh = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1'and ket='Aktual' and id_detail='PRDT' ");

      $tsnssbbc123 = mysqli_query($conn, "SELECT * FROM db_produksi_budget_bulanan where tahun='$thn1' and ket='Sensus' and id_detail='PRST' ");
      //$tsnssdbl = mysqli_query($conn, "SELECT * FROM db_produksi_budget_bulanan where tahun='$thn1' and ket='Sensus' and id_detail='PRST' ");
      //$tsnssdhi = mysqli_query($conn, "SELECT * FROM db_produksi_budget_harian where tahun='$thn1' and periode='$bln1' and ket='Budget' and id_detail='PRST' ");
      $asnssdbl = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_bulanan where tahun='$thn1' and ket='Aktual' and id_detail='PRDT' ");
      $asnssdhi = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='PRDT' ");
    } elseif (substr($pu, 0, 4) == 'Area') {
      $rg = mysqli_query($conn, "SELECT nama_region FROM db_region where nama_region='$pu' or (ar='$pu' and em='ESTATE') or (ar='$pu' and em='DIVISI' and kkr='AKTIF') order by ar ");
      $luas_panen = mysqli_query($conn, "SELECT * FROM db_panen_bln where tahun='$thn1' and id_detail='LSTM' ");
      $rut_tanaman = mysqli_query($conn, "SELECT * FROM db_panen_bln where tahun='$thn1' and id_detail='RUTT' ");
      $vpt0 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_bulanan where tahun='$thn1' and ket='Aktual' and id_detail='PRDT' ");
      $vpt1 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='PRDT' ");
      $vpt2 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun ='$thn2' and periode='$bln1' and ket='Aktual' and id_detail='PRDT' ");
      $vpt3 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='PRDT' ");
      $vpt4 = mysqli_query($conn, "SELECT * FROM db_produksi_budget_harian where tahun='$thn1' and periode='$bln1' and ket='Budget' and id_detail='PRDT' ");
      $vpt5 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_bulanan where tahun ='$thn2' and ket='Aktual' and id_detail='PRDT' ");
      $vpt6 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_bulanan where tahun = '$thn1' and ket='Aktual' and id_detail='PRDT' ");
      $vpt7 = mysqli_query($conn, "SELECT * FROM db_produksi_budget_bulanan where tahun='$thn1' and ket='Budget' and id_detail='PRDT' ");
      $vpt8 = mysqli_query($conn, "SELECT * FROM db_produksi_budget_bulanan where tahun='$thn1' and ket='Budget' and id_detail='PRDT' ");
      $Crh = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1'and ket='Aktual' and id_detail='PRDT' ");

      $tsnssbbc123 = mysqli_query($conn, "SELECT * FROM db_produksi_budget_bulanan where tahun='$thn1' and ket='Sensus' and id_detail='PRST' ");
      //$tsnssdbl = mysqli_query($conn, "SELECT * FROM db_produksi_budget_bulanan where tahun='$thn1' and ket='Sensus' and id_detail='PRST' ");
      //$tsnssdhi = mysqli_query($conn, "SELECT * FROM db_produksi_budget_harian where tahun='$thn1' and periode='$bln1' and ket='Budget' and id_detail='PRST' ");
      $asnssdbl = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_bulanan where tahun='$thn1' and ket='Aktual' and id_detail='PRDT' ");
      $asnssdhi = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='PRDT' ");
    } elseif (substr($pu, 0, 3) <> 'BGA' or substr($pu, 0, 3) <> 'REG' or substr($pu, 0, 3) <> 'Are' or substr($pu, 0, 3) <> 'KAL' or substr($pu, 0, 3) <> 'RIA') {
      $rg = mysqli_query($conn, "SELECT nama_region FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");
      $luas_panen = mysqli_query($conn, "SELECT * FROM db_panen_bln where tahun='$thn1' and id_detail='LSTM' ");
      $rut_tanaman = mysqli_query($conn, "SELECT * FROM db_panen_bln where tahun='$thn1' and id_detail='RUTT' ");
      $vpt0 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_bulanan where tahun='$thn1' and ket='Aktual' and id_detail='PRDT' ");
      $vpt1 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='PRDT' ");
      $vpt2 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun ='$thn2' and periode='$bln1' and ket='Aktual' and id_detail='PRDT' ");
      $vpt3 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='PRDT' ");
      $vpt4 = mysqli_query($conn, "SELECT * FROM db_produksi_budget_harian where tahun='$thn1' and periode='$bln1' and ket='Budget' and id_detail='PRDT' ");
      $vpt5 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_bulanan where tahun ='$thn2' and ket='Aktual' and id_detail='PRDT' ");
      $vpt6 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_bulanan where tahun = '$thn1' and ket='Aktual' and id_detail='PRDT' ");
      $vpt7 = mysqli_query($conn, "SELECT * FROM db_produksi_budget_bulanan where tahun='$thn1' and ket='Budget' and id_detail='PRDT' ");
      $vpt8 = mysqli_query($conn, "SELECT * FROM db_produksi_budget_bulanan where tahun='$thn1' and ket='Budget' and id_detail='PRDT' ");
      $Crh = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1'and ket='Aktual' and id_detail='PRDT' ");

      $tsnssbbc123 = mysqli_query($conn, "SELECT * FROM db_produksi_budget_bulanan where tahun='$thn1' and ket='Sensus' and id_detail='PRST' ");
      //$tsnssdbl = mysqli_query($conn, "SELECT * FROM db_produksi_budget_bulanan where tahun='$thn1' and ket='Sensus' and id_detail='PRST' ");
      //$tsnssdhi = mysqli_query($conn, "SELECT * FROM db_produksi_budget_harian where tahun='$thn1' and periode='$bln1' and ket='Budget' and id_detail='PRST' ");
      $asnssdbl = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_bulanan where tahun='$thn1' and ket='Aktual' and id_detail='PRDT' ");
      $asnssdhi = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='PRDT' ");
    }

    $data = [];
    // NAMA UNIT
    foreach ($rg as $key => $val) {
      $data[$key] = $val;
      $region = $val['nama_region'];
      $no++;

      $ls = 0;
      $a = $luas_panen->num_rows - 1;
      foreach ($luas_panen as $b => $l) {
        if ($region == 'BGA' && $l['id_area'] !== '') {
          $ls += (float) $l['b1'];
        } elseif ($l['id_lokasi'] == $region) {
          $ls += (float) $l['b1'];
        } elseif ($l['id_region'] == $region) {
          $ls += (float) $l['b1'];
        } elseif ($l['id_area'] == $region) {
          $ls += (float) $l['b1'];
        } elseif (substr($l['estate'], 0, 4) == $region && substr($region, 0, 3) !== 'REG' && substr($region, 0, 3) !== 'KAL' && substr($region, 0, 3) !== 'RIA' && substr($region, 0, 3) !== 'BGA') {
          $ls += (float) $l['b1'];
        } elseif ($l['estate'] == $region && substr($region, 0, 3) !== 'REG' && substr($region, 0, 3) !== 'KAL' && substr($region, 0, 3) !== 'RIA' && substr($region, 0, 3) !== 'BGA') {
          $ls += (float) $l['b1'];
        }
        if ($b == $a) {
          $luas = $ls;
          $data[$key] += ['luas' => $luas];
        }
      }

      $rut = 0;
      foreach ($rut_tanaman as $r) {
        if ($r['estate'] == strtoupper($region)) {
          $rut = $r[$bi];
          $data[$key] += ['rutt' => $rut];
          // $data[$key] += ['rut' => $rut];
        }
      }

      $tbbc = 0;
      $m = $tsnssbbc123->num_rows - 1;
      foreach ($tsnssbbc123 as $n => $y) {
        if ($bln1 == '1' || $bln1 == '2' || $bln1 == '3' || $bln1 == '4') {
          $sbl = (float) $y['b1'] + (float) $y['b2'] + (float) $y['b3'] + (float) $y['b4'];
        } elseif ($bln1 == '5' || $bln1 == '6' || $bln1 == '7' || $bln1 == '8') {
          $sbl = (float) $y['b5'] + (float) $y['b6'] + (float) $y['b7'] + (float) $y['b8'];
        } elseif ($bln1 == '9' || $bln1 == '10' || $bln1 == '11' || $bln1 == '12') {
          $sbl = (float) $y['b9'] + (float) $y['b10'] + (float) $y['b11'] + (float) $y['b12'];
        }
        if ($region == 'BGA' && ($y['id_lokasi'] == 'KALTENG' || $y['id_lokasi'] == 'KALBAR' || $y['id_lokasi'] == 'RIAU')) {
          $tbbc += $sbl;
        } elseif ($y['id_lokasi'] == $region) {
          $tbbc += $sbl;
        } elseif ($y['id_region'] == $region) {
          $tbbc += $sbl;
        } elseif ($y['id_area'] == $region) {
          $tbbc += $sbl;
        } elseif (substr($y['estate'], 0, 4) == $region) {
          $tbbc += $sbl;
        } elseif ($y['estate'] == $region) {
          $tbbc += $sbl;
        }
        if ($n == $m) {
          $tsbbc = $tbbc;
          $data[$key] += ['tsnssbbc' => $tsbbc];
        }
      }
      $asbl1 = 0;
      $m = $asnssdbl->num_rows - 1;
      foreach ($asnssdbl as $n => $y) {
        if ($bln1 == '1') {
          $sbl = '';
        } elseif ($bln1 == '2') {
          $sbl = (float) $y['b1'];
        } elseif ($bln1 == '3') {
          $sbl = (float) $y['b1'] + (float) $y['b2'];
        } elseif ($bln1 == '4') {
          $sbl = (float) $y['b1'] + (float) $y['b2'] + (float) $y['b3'];
        } elseif ($bln1 == '5') {
          $sbl = '';
        } elseif ($bln1 == '6') {
          $sbl = (float) $y['b5'];
        } elseif ($bln1 == '7') {
          $sbl = (float) $y['b5'] + (float) $y['b6'];
        } elseif ($bln1 == '8') {
          $sbl = (float) $y['b5'] + (float) $y['b6'] + (float) $y['b7'];
        } elseif ($bln1 == '9') {
          $sbl = '';
        } elseif ($bln1 == '10') {
          $sbl = (float) $y['b9'];
        } elseif ($bln1 == '11') {
          $sbl = (float) $y['b9'] + (float) $y['b10'];
        } elseif ($bln1 == '12') {
          $sbl = (float) $y['b9'] + (float) $y['b10'] + (float) $y['b11'];
        }
        if ($region == 'BGA' && ($y['id_lokasi'] == 'KALTENG' || $y['id_lokasi'] == 'KALBAR' || $y['id_lokasi'] == 'RIAU')) {
          $asbl1 += $sbl;
        } elseif ($y['id_lokasi'] == $region) {
          $asbl1 += $sbl;
        } elseif ($y['id_region'] == $region) {
          $asbl1 += $sbl;
        } elseif ($y['id_area'] == $region) {
          $asbl1 += $sbl;
        } elseif (substr($y['estate'], 0, 4) == $region) {
          $asbl1 += $sbl;
        } elseif ($y['estate'] == $region) {
          $asbl1 += $sbl;
        }
        if ($n == $m) {
          $asbl = $asbl1;
          $data[$key] += ['asnssdbl' => $asbl];
        }
      }


      $ashi = 0;
      $i = $asnssdhi->num_rows - 1;
      foreach ($asnssdhi as $j => $pt22) {
        if ($w0 == '01') {
          $ashi1 = (float) $pt22['tgl1'];
        } elseif ($w0 == '02') {
          $ashi1 = (float) $pt22['tgl1'] + (float) $pt22['tgl2'];
        } elseif ($w0 == '03') {
          $ashi1 = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'];
        } elseif ($w0 == '04') {
          $ashi1 = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'];
        } elseif ($w0 == '05') {
          $ashi1 = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'];
        } elseif ($w0 == '06') {
          $ashi1 = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'];
        } elseif ($w0 == '07') {
          $ashi1 = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'];
        } elseif ($w0 == '08') {
          $ashi1 = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'];
        } elseif ($w0 == '09') {
          $ashi1 = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'];
        } elseif ($w0 == '10') {
          $ashi1 = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'];
        } elseif ($w0 == '11') {
          $ashi1 = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'];
        } elseif ($w0 == '12') {
          $ashi1 = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'];
        } elseif ($w0 == '13') {
          $ashi1 = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'];
        } elseif ($w0 == '14') {
          $ashi1 = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'];
        } elseif ($w0 == '15') {
          $ashi1 = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'];
        } elseif ($w0 == '16') {
          $ashi1 = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'] + (float) $pt22['tgl16'];
        } elseif ($w0 == '17') {
          $ashi1 = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'] + (float) $pt22['tgl16'] + (float) $pt22['tgl17'];
        } elseif ($w0 == '18') {
          $ashi1 = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'] + (float) $pt22['tgl16'] + (float) $pt22['tgl17'] + (float) $pt22['tgl18'];
        } elseif ($w0 == '19') {
          $ashi1 = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'] + (float) $pt22['tgl16'] + (float) $pt22['tgl17'] + (float) $pt22['tgl18'] + (float) $pt22['tgl19'];
        } elseif ($w0 == '20') {
          $ashi1 = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'] + (float) $pt22['tgl16'] + (float) $pt22['tgl17'] + (float) $pt22['tgl18'] + (float) $pt22['tgl19'] + (float) $pt22['tgl20'];
        } elseif ($w0 == '21') {
          $ashi1 = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'] + (float) $pt22['tgl16'] + (float) $pt22['tgl17'] + (float) $pt22['tgl18'] + (float) $pt22['tgl19'] + (float) $pt22['tgl20'] + (float) $pt22['tgl21'];
        } elseif ($w0 == '22') {
          $ashi1 = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'] + (float) $pt22['tgl16'] + (float) $pt22['tgl17'] + (float) $pt22['tgl18'] + (float) $pt22['tgl19'] + (float) $pt22['tgl20'] + (float) $pt22['tgl21'] + (float) $pt22['tgl22'];
        } elseif ($w0 == '23') {
          $ashi1 = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'] + (float) $pt22['tgl16'] + (float) $pt22['tgl17'] + (float) $pt22['tgl18'] + (float) $pt22['tgl19'] + (float) $pt22['tgl20'] + (float) $pt22['tgl21'] + (float) $pt22['tgl22'] + (float) $pt22['tgl23'];
        } elseif ($w0 == '24') {
          $ashi1 = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'] + (float) $pt22['tgl16'] + (float) $pt22['tgl17'] + (float) $pt22['tgl18'] + (float) $pt22['tgl19'] + (float) $pt22['tgl20'] + (float) $pt22['tgl21'] + (float) $pt22['tgl22'] + (float) $pt22['tgl23'] + (float) $pt22['tgl24'];
        } elseif ($w0 == '25') {
          $ashi1 = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'] + (float) $pt22['tgl16'] + (float) $pt22['tgl17'] + (float) $pt22['tgl18'] + (float) $pt22['tgl19'] + (float) $pt22['tgl20'] + (float) $pt22['tgl21'] + (float) $pt22['tgl22'] + (float) $pt22['tgl23'] + (float) $pt22['tgl24'] + (float) $pt22['tgl25'];
        } elseif ($w0 == '26') {
          $ashi1 = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'] + (float) $pt22['tgl16'] + (float) $pt22['tgl17'] + (float) $pt22['tgl18'] + (float) $pt22['tgl19'] + (float) $pt22['tgl20'] + (float) $pt22['tgl21'] + (float) $pt22['tgl22'] + (float) $pt22['tgl23'] + (float) $pt22['tgl24'] + (float) $pt22['tgl25'] + (float) $pt22['tgl26'];
        } elseif ($w0 == '27') {
          $ashi1 = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'] + (float) $pt22['tgl16'] + (float) $pt22['tgl17'] + (float) $pt22['tgl18'] + (float) $pt22['tgl19'] + (float) $pt22['tgl20'] + (float) $pt22['tgl21'] + (float) $pt22['tgl22'] + (float) $pt22['tgl23'] + (float) $pt22['tgl24'] + (float) $pt22['tgl25'] + (float) $pt22['tgl26'] + (float) $pt22['tgl27'];
        } elseif ($w0 == '28') {
          $ashi1 = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'] + (float) $pt22['tgl16'] + (float) $pt22['tgl17'] + (float) $pt22['tgl18'] + (float) $pt22['tgl19'] + (float) $pt22['tgl20'] + (float) $pt22['tgl21'] + (float) $pt22['tgl22'] + (float) $pt22['tgl23'] + (float) $pt22['tgl24'] + (float) $pt22['tgl25'] + (float) $pt22['tgl26'] + (float) $pt22['tgl27'] + (float) $pt22['tgl28'];
        } elseif ($w0 == '29') {
          $ashi1 = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'] + (float) $pt22['tgl16'] + (float) $pt22['tgl17'] + (float) $pt22['tgl18'] + (float) $pt22['tgl19'] + (float) $pt22['tgl20'] + (float) $pt22['tgl21'] + (float) $pt22['tgl22'] + (float) $pt22['tgl23'] + (float) $pt22['tgl24'] + (float) $pt22['tgl25'] + (float) $pt22['tgl26'] + (float) $pt22['tgl27'] + (float) $pt22['tgl28'] + (float) $pt22['tgl29'];
        } elseif ($w0 == '30') {
          $ashi1 = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'] + (float) $pt22['tgl16'] + (float) $pt22['tgl17'] + (float) $pt22['tgl18'] + (float) $pt22['tgl19'] + (float) $pt22['tgl20'] + (float) $pt22['tgl21'] + (float) $pt22['tgl22'] + (float) $pt22['tgl23'] + (float) $pt22['tgl24'] + (float) $pt22['tgl25'] + (float) $pt22['tgl26'] + (float) $pt22['tgl27'] + (float) $pt22['tgl28'] + (float) $pt22['tgl29'] + (float) $pt22['tgl30'];
        } elseif ($w0 == '31') {
          $ashi1 = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'] + (float) $pt22['tgl16'] + (float) $pt22['tgl17'] + (float) $pt22['tgl18'] + (float) $pt22['tgl19'] + (float) $pt22['tgl20'] + (float) $pt22['tgl21'] + (float) $pt22['tgl22'] + (float) $pt22['tgl23'] + (float) $pt22['tgl24'] + (float) $pt22['tgl25'] + (float) $pt22['tgl26'] + (float) $pt22['tgl27'] + (float) $pt22['tgl28'] + (float) $pt22['tgl29'] + (float) $pt22['tgl30'] + (float) $pt22['tgl31'];
        }

        if ($region == 'BGA' && ($pt22['id_lokasi'] == 'KALTENG' || $pt22['id_lokasi'] == 'KALBAR' || $pt22['id_lokasi'] == 'RIAU')) {
          $ashi += $ashi1;
        } elseif ($pt22['id_lokasi'] == $region) {
          $ashi += $ashi1;
        } elseif ($pt22['id_region'] == $region) {
          $ashi += $ashi1;
        } elseif ($pt22['id_area'] == $region) {
          $ashi += $ashi1;
        } elseif (substr($pt22['estate'], 0, 4) == $region) {
          $ashi += $ashi1;
        } elseif ($pt22['estate'] == $region) {
          $ashi += $ashi1;
        }

        if ($j == $i) {
          $asdhi = $ashi;
          $data[$key] += ['asnssdhi' => $asdhi];
        }
      }

      $tg1 = 0;
      $tg2 = 0;
      $c = $vpt1->num_rows - 1;
      foreach ($vpt1 as $d => $pt1) {
        if ($region == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
          $tg1 += (float) $pt1[$ptg1];
          $tg2 += (float) $pt1[$ptg2];
        } elseif ($pt1['id_lokasi'] == $region) {
          $tg1 += (float) $pt1[$ptg1];
          $tg2 += (float) $pt1[$ptg2];
        } elseif ($pt1['id_region'] == $region) {
          $tg1 += (float) $pt1[$ptg1];
          $tg2 += (float) $pt1[$ptg2];
        } elseif ($pt1['id_area'] == $region) {
          $tg1 += (float) $pt1[$ptg1];
          $tg2 += (float) $pt1[$ptg2];
        } elseif (substr($pt1['estate'], 0, 4) == $region) {
          $tg1 += (float) $pt1[$ptg1];
          $tg2 += (float) $pt1[$ptg2];
        } elseif ($pt1['estate'] == $region) {
          $tg1 += (float) $pt1[$ptg1];
          $tg2 += (float) $pt1[$ptg2];
        }
        if ($d == $c) {
          $hi = $tg1;
          $hl = $tg2;
          $data[$key] += ['hi' => $hi, 'hl' => $hl];
        }
      }

      $bti = 0;
      $e = $vpt8->num_rows - 1;
      foreach ($vpt8 as $f => $pt2) {
        if ($region == 'BGA' && ($pt2['id_lokasi'] == 'KALTENG' || $pt2['id_lokasi'] == 'KALBAR' || $pt2['id_lokasi'] == 'RIAU')) {
          $bti += (float) $pt2[$bl];
        } elseif ($pt2['id_lokasi'] == $region) {
          $bti += (float) $pt2[$bl];
        } elseif ($pt2['id_region'] == $region) {
          $bti += (float) $pt2[$bl];
        } elseif ($pt2['id_area'] == $region) {
          $bti += (float) $pt2[$bl];
        } elseif (substr($pt2['estate'], 0, 4) == $region) {
          $bti += (float) $pt2[$bl];
        } elseif ($pt2['estate'] == $region) {
          $bti += (float) $pt2[$bl];
        }
        if ($f == $e) {
          $btiBL = $bti;
          $data[$key] += ['btiBL' => $btiBL];
        }
      }

      $hb = 0;
      $g = $vpt0->num_rows - 1;
      foreach ($vpt0 as $h => $pt3) {
        if ($region == 'BGA' && ($pt3['id_lokasi'] == 'KALTENG' || $pt3['id_lokasi'] == 'KALBAR' || $pt3['id_lokasi'] == 'RIAU')) {
          $hb += (float) $pt3[$bl];
        } elseif ($pt3['id_lokasi'] == $region) {
          $hb += (float) $pt3[$bl];
        } elseif ($pt3['id_region'] == $region) {
          $hb += (float) $pt3[$bl];
        } elseif ($pt3['id_area'] == $region) {
          $hb += (float) $pt3[$bl];
        } elseif (substr($pt3['estate'], 0, 4) == $region) {
          $hb += (float) $pt3[$bl];
        } elseif ($pt3['estate'] == $region) {
          $hb += (float) $pt3[$bl];
        }
        if ($h == $g) {
          $hbl = $hb;
          $data[$key] += ['hbl' => $hbl];
        }
      }

      $atlsdh = 0;
      $i = $vpt2->num_rows - 1;
      foreach ($vpt2 as $j => $pt22) {
        if ($w0 == '01') {
          $tsdhi = (float) $pt22['tgl1'];
        } elseif ($w0 == '02') {
          $tsdhi = (float) $pt22['tgl1'] + (float) $pt22['tgl2'];
        } elseif ($w0 == '03') {
          $tsdhi = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'];
        } elseif ($w0 == '04') {
          $tsdhi = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'];
        } elseif ($w0 == '05') {
          $tsdhi = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'];
        } elseif ($w0 == '06') {
          $tsdhi = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'];
        } elseif ($w0 == '07') {
          $tsdhi = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'];
        } elseif ($w0 == '08') {
          $tsdhi = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'];
        } elseif ($w0 == '09') {
          $tsdhi = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'];
        } elseif ($w0 == '10') {
          $tsdhi = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'];
        } elseif ($w0 == '11') {
          $tsdhi = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'];
        } elseif ($w0 == '12') {
          $tsdhi = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'];
        } elseif ($w0 == '13') {
          $tsdhi = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'];
        } elseif ($w0 == '14') {
          $tsdhi = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'];
        } elseif ($w0 == '15') {
          $tsdhi = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'];
        } elseif ($w0 == '16') {
          $tsdhi = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'] + (float) $pt22['tgl16'];
        } elseif ($w0 == '17') {
          $tsdhi = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'] + (float) $pt22['tgl16'] + (float) $pt22['tgl17'];
        } elseif ($w0 == '18') {
          $tsdhi = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'] + (float) $pt22['tgl16'] + (float) $pt22['tgl17'] + (float) $pt22['tgl18'];
        } elseif ($w0 == '19') {
          $tsdhi = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'] + (float) $pt22['tgl16'] + (float) $pt22['tgl17'] + (float) $pt22['tgl18'] + (float) $pt22['tgl19'];
        } elseif ($w0 == '20') {
          $tsdhi = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'] + (float) $pt22['tgl16'] + (float) $pt22['tgl17'] + (float) $pt22['tgl18'] + (float) $pt22['tgl19'] + (float) $pt22['tgl20'];
        } elseif ($w0 == '21') {
          $tsdhi = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'] + (float) $pt22['tgl16'] + (float) $pt22['tgl17'] + (float) $pt22['tgl18'] + (float) $pt22['tgl19'] + (float) $pt22['tgl20'] + (float) $pt22['tgl21'];
        } elseif ($w0 == '22') {
          $tsdhi = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'] + (float) $pt22['tgl16'] + (float) $pt22['tgl17'] + (float) $pt22['tgl18'] + (float) $pt22['tgl19'] + (float) $pt22['tgl20'] + (float) $pt22['tgl21'] + (float) $pt22['tgl22'];
        } elseif ($w0 == '23') {
          $tsdhi = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'] + (float) $pt22['tgl16'] + (float) $pt22['tgl17'] + (float) $pt22['tgl18'] + (float) $pt22['tgl19'] + (float) $pt22['tgl20'] + (float) $pt22['tgl21'] + (float) $pt22['tgl22'] + (float) $pt22['tgl23'];
        } elseif ($w0 == '24') {
          $tsdhi = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'] + (float) $pt22['tgl16'] + (float) $pt22['tgl17'] + (float) $pt22['tgl18'] + (float) $pt22['tgl19'] + (float) $pt22['tgl20'] + (float) $pt22['tgl21'] + (float) $pt22['tgl22'] + (float) $pt22['tgl23'] + (float) $pt22['tgl24'];
        } elseif ($w0 == '25') {
          $tsdhi = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'] + (float) $pt22['tgl16'] + (float) $pt22['tgl17'] + (float) $pt22['tgl18'] + (float) $pt22['tgl19'] + (float) $pt22['tgl20'] + (float) $pt22['tgl21'] + (float) $pt22['tgl22'] + (float) $pt22['tgl23'] + (float) $pt22['tgl24'] + (float) $pt22['tgl25'];
        } elseif ($w0 == '26') {
          $tsdhi = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'] + (float) $pt22['tgl16'] + (float) $pt22['tgl17'] + (float) $pt22['tgl18'] + (float) $pt22['tgl19'] + (float) $pt22['tgl20'] + (float) $pt22['tgl21'] + (float) $pt22['tgl22'] + (float) $pt22['tgl23'] + (float) $pt22['tgl24'] + (float) $pt22['tgl25'] + (float) $pt22['tgl26'];
        } elseif ($w0 == '27') {
          $tsdhi = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'] + (float) $pt22['tgl16'] + (float) $pt22['tgl17'] + (float) $pt22['tgl18'] + (float) $pt22['tgl19'] + (float) $pt22['tgl20'] + (float) $pt22['tgl21'] + (float) $pt22['tgl22'] + (float) $pt22['tgl23'] + (float) $pt22['tgl24'] + (float) $pt22['tgl25'] + (float) $pt22['tgl26'] + (float) $pt22['tgl27'];
        } elseif ($w0 == '28') {
          $tsdhi = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'] + (float) $pt22['tgl16'] + (float) $pt22['tgl17'] + (float) $pt22['tgl18'] + (float) $pt22['tgl19'] + (float) $pt22['tgl20'] + (float) $pt22['tgl21'] + (float) $pt22['tgl22'] + (float) $pt22['tgl23'] + (float) $pt22['tgl24'] + (float) $pt22['tgl25'] + (float) $pt22['tgl26'] + (float) $pt22['tgl27'] + (float) $pt22['tgl28'];
        } elseif ($w0 == '29') {
          $tsdhi = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'] + (float) $pt22['tgl16'] + (float) $pt22['tgl17'] + (float) $pt22['tgl18'] + (float) $pt22['tgl19'] + (float) $pt22['tgl20'] + (float) $pt22['tgl21'] + (float) $pt22['tgl22'] + (float) $pt22['tgl23'] + (float) $pt22['tgl24'] + (float) $pt22['tgl25'] + (float) $pt22['tgl26'] + (float) $pt22['tgl27'] + (float) $pt22['tgl28'] + (float) $pt22['tgl29'];
        } elseif ($w0 == '30') {
          $tsdhi = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'] + (float) $pt22['tgl16'] + (float) $pt22['tgl17'] + (float) $pt22['tgl18'] + (float) $pt22['tgl19'] + (float) $pt22['tgl20'] + (float) $pt22['tgl21'] + (float) $pt22['tgl22'] + (float) $pt22['tgl23'] + (float) $pt22['tgl24'] + (float) $pt22['tgl25'] + (float) $pt22['tgl26'] + (float) $pt22['tgl27'] + (float) $pt22['tgl28'] + (float) $pt22['tgl29'] + (float) $pt22['tgl30'];
        } elseif ($w0 == '31') {
          $tsdhi = (float) $pt22['tgl1'] + (float) $pt22['tgl2'] + (float) $pt22['tgl3'] + (float) $pt22['tgl4'] + (float) $pt22['tgl5'] + (float) $pt22['tgl6'] + (float) $pt22['tgl7'] + (float) $pt22['tgl8'] + (float) $pt22['tgl9'] + (float) $pt22['tgl10'] + (float) $pt22['tgl11'] + (float) $pt22['tgl12'] + (float) $pt22['tgl13'] + (float) $pt22['tgl14'] + (float) $pt22['tgl15'] + (float) $pt22['tgl16'] + (float) $pt22['tgl17'] + (float) $pt22['tgl18'] + (float) $pt22['tgl19'] + (float) $pt22['tgl20'] + (float) $pt22['tgl21'] + (float) $pt22['tgl22'] + (float) $pt22['tgl23'] + (float) $pt22['tgl24'] + (float) $pt22['tgl25'] + (float) $pt22['tgl26'] + (float) $pt22['tgl27'] + (float) $pt22['tgl28'] + (float) $pt22['tgl29'] + (float) $pt22['tgl30'] + (float) $pt22['tgl31'];
        }

        if ($region == 'BGA' && ($pt22['id_lokasi'] == 'KALTENG' || $pt22['id_lokasi'] == 'KALBAR' || $pt22['id_lokasi'] == 'RIAU')) {
          $atlsdh += $tsdhi;
        } elseif ($pt22['id_lokasi'] == $region) {
          $atlsdh += $tsdhi;
        } elseif ($pt22['id_region'] == $region) {
          $atlsdh += $tsdhi;
        } elseif ($pt22['id_area'] == $region) {
          $atlsdh += $tsdhi;
        } elseif (substr($pt22['estate'], 0, 4) == $region) {
          $atlsdh += $tsdhi;
        } elseif ($pt22['estate'] == $region) {
          $atlsdh += $tsdhi;
        }

        if ($j == $i) {
          $atlsdhi = $atlsdh;
          $data[$key] += ['atlsdhi' => $atlsdhi];
        }
      }

      $atisdh = 0;
      $ii = $vpt3->num_rows - 1;

      foreach ($vpt3 as $jj => $pt23) {
        if ($w0 == '01') {
          $tsdhi = (float) $pt23['tgl1'];
        } elseif ($w0 == '02') {
          $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'];
        } elseif ($w0 == '03') {
          $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'];
        } elseif ($w0 == '04') {
          $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'];
        } elseif ($w0 == '05') {
          $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'];
        } elseif ($w0 == '06') {
          $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'];
        } elseif ($w0 == '07') {
          $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'];
        } elseif ($w0 == '08') {
          $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'];
        } elseif ($w0 == '09') {
          $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'];
        } elseif ($w0 == '10') {
          $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'];
        } elseif ($w0 == '11') {
          $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'];
        } elseif ($w0 == '12') {
          $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'];
        } elseif ($w0 == '13') {
          $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'];
        } elseif ($w0 == '14') {
          $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'];
        } elseif ($w0 == '15') {
          $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'];
        } elseif ($w0 == '16') {
          $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'] + (float) $pt23['tgl16'];
        } elseif ($w0 == '17') {
          $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'] + (float) $pt23['tgl16'] + (float) $pt23['tgl17'];
        } elseif ($w0 == '18') {
          $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'] + (float) $pt23['tgl16'] + (float) $pt23['tgl17'] + (float) $pt23['tgl18'];
        } elseif ($w0 == '19') {
          $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'] + (float) $pt23['tgl16'] + (float) $pt23['tgl17'] + (float) $pt23['tgl18'] + (float) $pt23['tgl19'];
        } elseif ($w0 == '20') {
          $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'] + (float) $pt23['tgl16'] + (float) $pt23['tgl17'] + (float) $pt23['tgl18'] + (float) $pt23['tgl19'] + (float) $pt23['tgl20'];
        } elseif ($w0 == '21') {
          $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'] + (float) $pt23['tgl16'] + (float) $pt23['tgl17'] + (float) $pt23['tgl18'] + (float) $pt23['tgl19'] + (float) $pt23['tgl20'] + (float) $pt23['tgl21'];
        } elseif ($w0 == '22') {
          $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'] + (float) $pt23['tgl16'] + (float) $pt23['tgl17'] + (float) $pt23['tgl18'] + (float) $pt23['tgl19'] + (float) $pt23['tgl20'] + (float) $pt23['tgl21'] + (float) $pt23['tgl22'];
        } elseif ($w0 == '23') {
          $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'] + (float) $pt23['tgl16'] + (float) $pt23['tgl17'] + (float) $pt23['tgl18'] + (float) $pt23['tgl19'] + (float) $pt23['tgl20'] + (float) $pt23['tgl21'] + (float) $pt23['tgl22'] + (float) $pt23['tgl23'];
        } elseif ($w0 == '24') {
          $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'] + (float) $pt23['tgl16'] + (float) $pt23['tgl17'] + (float) $pt23['tgl18'] + (float) $pt23['tgl19'] + (float) $pt23['tgl20'] + (float) $pt23['tgl21'] + (float) $pt23['tgl22'] + (float) $pt23['tgl23'] + (float) $pt23['tgl24'];
        } elseif ($w0 == '25') {
          $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'] + (float) $pt23['tgl16'] + (float) $pt23['tgl17'] + (float) $pt23['tgl18'] + (float) $pt23['tgl19'] + (float) $pt23['tgl20'] + (float) $pt23['tgl21'] + (float) $pt23['tgl22'] + (float) $pt23['tgl23'] + (float) $pt23['tgl24'] + (float) $pt23['tgl25'];
        } elseif ($w0 == '26') {
          $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'] + (float) $pt23['tgl16'] + (float) $pt23['tgl17'] + (float) $pt23['tgl18'] + (float) $pt23['tgl19'] + (float) $pt23['tgl20'] + (float) $pt23['tgl21'] + (float) $pt23['tgl22'] + (float) $pt23['tgl23'] + (float) $pt23['tgl24'] + (float) $pt23['tgl25'] + (float) $pt23['tgl26'];
        } elseif ($w0 == '27') {
          $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'] + (float) $pt23['tgl16'] + (float) $pt23['tgl17'] + (float) $pt23['tgl18'] + (float) $pt23['tgl19'] + (float) $pt23['tgl20'] + (float) $pt23['tgl21'] + (float) $pt23['tgl22'] + (float) $pt23['tgl23'] + (float) $pt23['tgl24'] + (float) $pt23['tgl25'] + (float) $pt23['tgl26'] + (float) $pt23['tgl27'];
        } elseif ($w0 == '28') {
          $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'] + (float) $pt23['tgl16'] + (float) $pt23['tgl17'] + (float) $pt23['tgl18'] + (float) $pt23['tgl19'] + (float) $pt23['tgl20'] + (float) $pt23['tgl21'] + (float) $pt23['tgl22'] + (float) $pt23['tgl23'] + (float) $pt23['tgl24'] + (float) $pt23['tgl25'] + (float) $pt23['tgl26'] + (float) $pt23['tgl27'] + (float) $pt23['tgl28'];
        } elseif ($w0 == '29') {
          $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'] + (float) $pt23['tgl16'] + (float) $pt23['tgl17'] + (float) $pt23['tgl18'] + (float) $pt23['tgl19'] + (float) $pt23['tgl20'] + (float) $pt23['tgl21'] + (float) $pt23['tgl22'] + (float) $pt23['tgl23'] + (float) $pt23['tgl24'] + (float) $pt23['tgl25'] + (float) $pt23['tgl26'] + (float) $pt23['tgl27'] + (float) $pt23['tgl28'] + (float) $pt23['tgl29'];
        } elseif ($w0 == '30') {
          $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'] + (float) $pt23['tgl16'] + (float) $pt23['tgl17'] + (float) $pt23['tgl18'] + (float) $pt23['tgl19'] + (float) $pt23['tgl20'] + (float) $pt23['tgl21'] + (float) $pt23['tgl22'] + (float) $pt23['tgl23'] + (float) $pt23['tgl24'] + (float) $pt23['tgl25'] + (float) $pt23['tgl26'] + (float) $pt23['tgl27'] + (float) $pt23['tgl28'] + (float) $pt23['tgl29'] + (float) $pt23['tgl30'];
        } elseif ($w0 == '31') {
          $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'] + (float) $pt23['tgl16'] + (float) $pt23['tgl17'] + (float) $pt23['tgl18'] + (float) $pt23['tgl19'] + (float) $pt23['tgl20'] + (float) $pt23['tgl21'] + (float) $pt23['tgl22'] + (float) $pt23['tgl23'] + (float) $pt23['tgl24'] + (float) $pt23['tgl25'] + (float) $pt23['tgl26'] + (float) $pt23['tgl27'] + (float) $pt23['tgl28'] + (float) $pt23['tgl29'] + (float) $pt23['tgl30'] + (float) $pt23['tgl31'];
        }

        if ($region == 'BGA' && ($pt23['id_lokasi'] == 'KALTENG' || $pt23['id_lokasi'] == 'KALBAR' || $pt23['id_lokasi'] == 'RIAU')) {
          $atisdh += $tsdhi;
        } elseif ($pt23['id_lokasi'] == $region) {
          $atisdh += $tsdhi;
        } elseif ($pt23['id_region'] == $region) {
          $atisdh += $tsdhi;
        } elseif ($pt23['id_area'] == $region) {
          $atisdh += $tsdhi;
        } elseif (substr($pt23['estate'], 0, 4) == $region) {
          $atisdh += $tsdhi;
        } elseif ($pt23['estate'] == $region) {
          $atisdh += $tsdhi;
        }

        if ($jj == $ii) {
          $atisdhi = $atisdh;
          $data[$key] += ['atisdhi' => $atisdhi];
        }
      }

      $btisdh = 0;
      $k = $vpt4->num_rows - 1;
      foreach ($vpt4 as $l => $pt5) {
        if ($w0 == '01') {
          $tsdhi = (float) $pt5['tgl1'];
        } elseif ($w0 == '02') {
          $tsdhi = (float) $pt5['tgl1'] + (float) $pt5['tgl2'];
        } elseif ($w0 == '03') {
          $tsdhi = (float) $pt5['tgl1'] + (float) $pt5['tgl2'] + (float) $pt5['tgl3'];
        } elseif ($w0 == '04') {
          $tsdhi = (float) $pt5['tgl1'] + (float) $pt5['tgl2'] + (float) $pt5['tgl3'] + (float) $pt5['tgl4'];
        } elseif ($w0 == '05') {
          $tsdhi = (float) $pt5['tgl1'] + (float) $pt5['tgl2'] + (float) $pt5['tgl3'] + (float) $pt5['tgl4'] + (float) $pt5['tgl5'];
        } elseif ($w0 == '06') {
          $tsdhi = (float) $pt5['tgl1'] + (float) $pt5['tgl2'] + (float) $pt5['tgl3'] + (float) $pt5['tgl4'] + (float) $pt5['tgl5'] + (float) $pt5['tgl6'];
        } elseif ($w0 == '07') {
          $tsdhi = (float) $pt5['tgl1'] + (float) $pt5['tgl2'] + (float) $pt5['tgl3'] + (float) $pt5['tgl4'] + (float) $pt5['tgl5'] + (float) $pt5['tgl6'] + (float) $pt5['tgl7'];
        } elseif ($w0 == '08') {
          $tsdhi = (float) $pt5['tgl1'] + (float) $pt5['tgl2'] + (float) $pt5['tgl3'] + (float) $pt5['tgl4'] + (float) $pt5['tgl5'] + (float) $pt5['tgl6'] + (float) $pt5['tgl7'] + (float) $pt5['tgl8'];
        } elseif ($w0 == '09') {
          $tsdhi = (float) $pt5['tgl1'] + (float) $pt5['tgl2'] + (float) $pt5['tgl3'] + (float) $pt5['tgl4'] + (float) $pt5['tgl5'] + (float) $pt5['tgl6'] + (float) $pt5['tgl7'] + (float) $pt5['tgl8'] + (float) $pt5['tgl9'];
        } elseif ($w0 == '10') {
          $tsdhi = (float) $pt5['tgl1'] + (float) $pt5['tgl2'] + (float) $pt5['tgl3'] + (float) $pt5['tgl4'] + (float) $pt5['tgl5'] + (float) $pt5['tgl6'] + (float) $pt5['tgl7'] + (float) $pt5['tgl8'] + (float) $pt5['tgl9'] + (float) $pt5['tgl10'];
        } elseif ($w0 == '11') {
          $tsdhi = (float) $pt5['tgl1'] + (float) $pt5['tgl2'] + (float) $pt5['tgl3'] + (float) $pt5['tgl4'] + (float) $pt5['tgl5'] + (float) $pt5['tgl6'] + (float) $pt5['tgl7'] + (float) $pt5['tgl8'] + (float) $pt5['tgl9'] + (float) $pt5['tgl10'] + (float) $pt5['tgl11'];
        } elseif ($w0 == '12') {
          $tsdhi = (float) $pt5['tgl1'] + (float) $pt5['tgl2'] + (float) $pt5['tgl3'] + (float) $pt5['tgl4'] + (float) $pt5['tgl5'] + (float) $pt5['tgl6'] + (float) $pt5['tgl7'] + (float) $pt5['tgl8'] + (float) $pt5['tgl9'] + (float) $pt5['tgl10'] + (float) $pt5['tgl11'] + (float) $pt5['tgl12'];
        } elseif ($w0 == '13') {
          $tsdhi = (float) $pt5['tgl1'] + (float) $pt5['tgl2'] + (float) $pt5['tgl3'] + (float) $pt5['tgl4'] + (float) $pt5['tgl5'] + (float) $pt5['tgl6'] + (float) $pt5['tgl7'] + (float) $pt5['tgl8'] + (float) $pt5['tgl9'] + (float) $pt5['tgl10'] + (float) $pt5['tgl11'] + (float) $pt5['tgl12'] + (float) $pt5['tgl13'];
        } elseif ($w0 == '14') {
          $tsdhi = (float) $pt5['tgl1'] + (float) $pt5['tgl2'] + (float) $pt5['tgl3'] + (float) $pt5['tgl4'] + (float) $pt5['tgl5'] + (float) $pt5['tgl6'] + (float) $pt5['tgl7'] + (float) $pt5['tgl8'] + (float) $pt5['tgl9'] + (float) $pt5['tgl10'] + (float) $pt5['tgl11'] + (float) $pt5['tgl12'] + (float) $pt5['tgl13'] + (float) $pt5['tgl14'];
        } elseif ($w0 == '15') {
          $tsdhi = (float) $pt5['tgl1'] + (float) $pt5['tgl2'] + (float) $pt5['tgl3'] + (float) $pt5['tgl4'] + (float) $pt5['tgl5'] + (float) $pt5['tgl6'] + (float) $pt5['tgl7'] + (float) $pt5['tgl8'] + (float) $pt5['tgl9'] + (float) $pt5['tgl10'] + (float) $pt5['tgl11'] + (float) $pt5['tgl12'] + (float) $pt5['tgl13'] + (float) $pt5['tgl14'] + (float) $pt5['tgl15'];
        } elseif ($w0 == '16') {
          $tsdhi = (float) $pt5['tgl1'] + (float) $pt5['tgl2'] + (float) $pt5['tgl3'] + (float) $pt5['tgl4'] + (float) $pt5['tgl5'] + (float) $pt5['tgl6'] + (float) $pt5['tgl7'] + (float) $pt5['tgl8'] + (float) $pt5['tgl9'] + (float) $pt5['tgl10'] + (float) $pt5['tgl11'] + (float) $pt5['tgl12'] + (float) $pt5['tgl13'] + (float) $pt5['tgl14'] + (float) $pt5['tgl15'] + (float) $pt5['tgl16'];
        } elseif ($w0 == '17') {
          $tsdhi = (float) $pt5['tgl1'] + (float) $pt5['tgl2'] + (float) $pt5['tgl3'] + (float) $pt5['tgl4'] + (float) $pt5['tgl5'] + (float) $pt5['tgl6'] + (float) $pt5['tgl7'] + (float) $pt5['tgl8'] + (float) $pt5['tgl9'] + (float) $pt5['tgl10'] + (float) $pt5['tgl11'] + (float) $pt5['tgl12'] + (float) $pt5['tgl13'] + (float) $pt5['tgl14'] + (float) $pt5['tgl15'] + (float) $pt5['tgl16'] + (float) $pt5['tgl17'];
        } elseif ($w0 == '18') {
          $tsdhi = (float) $pt5['tgl1'] + (float) $pt5['tgl2'] + (float) $pt5['tgl3'] + (float) $pt5['tgl4'] + (float) $pt5['tgl5'] + (float) $pt5['tgl6'] + (float) $pt5['tgl7'] + (float) $pt5['tgl8'] + (float) $pt5['tgl9'] + (float) $pt5['tgl10'] + (float) $pt5['tgl11'] + (float) $pt5['tgl12'] + (float) $pt5['tgl13'] + (float) $pt5['tgl14'] + (float) $pt5['tgl15'] + (float) $pt5['tgl16'] + (float) $pt5['tgl17'] + (float) $pt5['tgl18'];
        } elseif ($w0 == '19') {
          $tsdhi = (float) $pt5['tgl1'] + (float) $pt5['tgl2'] + (float) $pt5['tgl3'] + (float) $pt5['tgl4'] + (float) $pt5['tgl5'] + (float) $pt5['tgl6'] + (float) $pt5['tgl7'] + (float) $pt5['tgl8'] + (float) $pt5['tgl9'] + (float) $pt5['tgl10'] + (float) $pt5['tgl11'] + (float) $pt5['tgl12'] + (float) $pt5['tgl13'] + (float) $pt5['tgl14'] + (float) $pt5['tgl15'] + (float) $pt5['tgl16'] + (float) $pt5['tgl17'] + (float) $pt5['tgl18'] + (float) $pt5['tgl19'];
        } elseif ($w0 == '20') {
          $tsdhi = (float) $pt5['tgl1'] + (float) $pt5['tgl2'] + (float) $pt5['tgl3'] + (float) $pt5['tgl4'] + (float) $pt5['tgl5'] + (float) $pt5['tgl6'] + (float) $pt5['tgl7'] + (float) $pt5['tgl8'] + (float) $pt5['tgl9'] + (float) $pt5['tgl10'] + (float) $pt5['tgl11'] + (float) $pt5['tgl12'] + (float) $pt5['tgl13'] + (float) $pt5['tgl14'] + (float) $pt5['tgl15'] + (float) $pt5['tgl16'] + (float) $pt5['tgl17'] + (float) $pt5['tgl18'] + (float) $pt5['tgl19'] + (float) $pt5['tgl20'];
        } elseif ($w0 == '21') {
          $tsdhi = (float) $pt5['tgl1'] + (float) $pt5['tgl2'] + (float) $pt5['tgl3'] + (float) $pt5['tgl4'] + (float) $pt5['tgl5'] + (float) $pt5['tgl6'] + (float) $pt5['tgl7'] + (float) $pt5['tgl8'] + (float) $pt5['tgl9'] + (float) $pt5['tgl10'] + (float) $pt5['tgl11'] + (float) $pt5['tgl12'] + (float) $pt5['tgl13'] + (float) $pt5['tgl14'] + (float) $pt5['tgl15'] + (float) $pt5['tgl16'] + (float) $pt5['tgl17'] + (float) $pt5['tgl18'] + (float) $pt5['tgl19'] + (float) $pt5['tgl20'] + (float) $pt5['tgl21'];
        } elseif ($w0 == '22') {
          $tsdhi = (float) $pt5['tgl1'] + (float) $pt5['tgl2'] + (float) $pt5['tgl3'] + (float) $pt5['tgl4'] + (float) $pt5['tgl5'] + (float) $pt5['tgl6'] + (float) $pt5['tgl7'] + (float) $pt5['tgl8'] + (float) $pt5['tgl9'] + (float) $pt5['tgl10'] + (float) $pt5['tgl11'] + (float) $pt5['tgl12'] + (float) $pt5['tgl13'] + (float) $pt5['tgl14'] + (float) $pt5['tgl15'] + (float) $pt5['tgl16'] + (float) $pt5['tgl17'] + (float) $pt5['tgl18'] + (float) $pt5['tgl19'] + (float) $pt5['tgl20'] + (float) $pt5['tgl21'] + (float) $pt5['tgl22'];
        } elseif ($w0 == '23') {
          $tsdhi = (float) $pt5['tgl1'] + (float) $pt5['tgl2'] + (float) $pt5['tgl3'] + (float) $pt5['tgl4'] + (float) $pt5['tgl5'] + (float) $pt5['tgl6'] + (float) $pt5['tgl7'] + (float) $pt5['tgl8'] + (float) $pt5['tgl9'] + (float) $pt5['tgl10'] + (float) $pt5['tgl11'] + (float) $pt5['tgl12'] + (float) $pt5['tgl13'] + (float) $pt5['tgl14'] + (float) $pt5['tgl15'] + (float) $pt5['tgl16'] + (float) $pt5['tgl17'] + (float) $pt5['tgl18'] + (float) $pt5['tgl19'] + (float) $pt5['tgl20'] + (float) $pt5['tgl21'] + (float) $pt5['tgl22'] + (float) $pt5['tgl23'];
        } elseif ($w0 == '24') {
          $tsdhi = (float) $pt5['tgl1'] + (float) $pt5['tgl2'] + (float) $pt5['tgl3'] + (float) $pt5['tgl4'] + (float) $pt5['tgl5'] + (float) $pt5['tgl6'] + (float) $pt5['tgl7'] + (float) $pt5['tgl8'] + (float) $pt5['tgl9'] + (float) $pt5['tgl10'] + (float) $pt5['tgl11'] + (float) $pt5['tgl12'] + (float) $pt5['tgl13'] + (float) $pt5['tgl14'] + (float) $pt5['tgl15'] + (float) $pt5['tgl16'] + (float) $pt5['tgl17'] + (float) $pt5['tgl18'] + (float) $pt5['tgl19'] + (float) $pt5['tgl20'] + (float) $pt5['tgl21'] + (float) $pt5['tgl22'] + (float) $pt5['tgl23'] + (float) $pt5['tgl24'];
        } elseif ($w0 == '25') {
          $tsdhi = (float) $pt5['tgl1'] + (float) $pt5['tgl2'] + (float) $pt5['tgl3'] + (float) $pt5['tgl4'] + (float) $pt5['tgl5'] + (float) $pt5['tgl6'] + (float) $pt5['tgl7'] + (float) $pt5['tgl8'] + (float) $pt5['tgl9'] + (float) $pt5['tgl10'] + (float) $pt5['tgl11'] + (float) $pt5['tgl12'] + (float) $pt5['tgl13'] + (float) $pt5['tgl14'] + (float) $pt5['tgl15'] + (float) $pt5['tgl16'] + (float) $pt5['tgl17'] + (float) $pt5['tgl18'] + (float) $pt5['tgl19'] + (float) $pt5['tgl20'] + (float) $pt5['tgl21'] + (float) $pt5['tgl22'] + (float) $pt5['tgl23'] + (float) $pt5['tgl24'] + (float) $pt5['tgl25'];
        } elseif ($w0 == '26') {
          $tsdhi = (float) $pt5['tgl1'] + (float) $pt5['tgl2'] + (float) $pt5['tgl3'] + (float) $pt5['tgl4'] + (float) $pt5['tgl5'] + (float) $pt5['tgl6'] + (float) $pt5['tgl7'] + (float) $pt5['tgl8'] + (float) $pt5['tgl9'] + (float) $pt5['tgl10'] + (float) $pt5['tgl11'] + (float) $pt5['tgl12'] + (float) $pt5['tgl13'] + (float) $pt5['tgl14'] + (float) $pt5['tgl15'] + (float) $pt5['tgl16'] + (float) $pt5['tgl17'] + (float) $pt5['tgl18'] + (float) $pt5['tgl19'] + (float) $pt5['tgl20'] + (float) $pt5['tgl21'] + (float) $pt5['tgl22'] + (float) $pt5['tgl23'] + (float) $pt5['tgl24'] + (float) $pt5['tgl25'] + (float) $pt5['tgl26'];
        } elseif ($w0 == '27') {
          $tsdhi = (float) $pt5['tgl1'] + (float) $pt5['tgl2'] + (float) $pt5['tgl3'] + (float) $pt5['tgl4'] + (float) $pt5['tgl5'] + (float) $pt5['tgl6'] + (float) $pt5['tgl7'] + (float) $pt5['tgl8'] + (float) $pt5['tgl9'] + (float) $pt5['tgl10'] + (float) $pt5['tgl11'] + (float) $pt5['tgl12'] + (float) $pt5['tgl13'] + (float) $pt5['tgl14'] + (float) $pt5['tgl15'] + (float) $pt5['tgl16'] + (float) $pt5['tgl17'] + (float) $pt5['tgl18'] + (float) $pt5['tgl19'] + (float) $pt5['tgl20'] + (float) $pt5['tgl21'] + (float) $pt5['tgl22'] + (float) $pt5['tgl23'] + (float) $pt5['tgl24'] + (float) $pt5['tgl25'] + (float) $pt5['tgl26'] + (float) $pt5['tgl27'];
        } elseif ($w0 == '28') {
          $tsdhi = (float) $pt5['tgl1'] + (float) $pt5['tgl2'] + (float) $pt5['tgl3'] + (float) $pt5['tgl4'] + (float) $pt5['tgl5'] + (float) $pt5['tgl6'] + (float) $pt5['tgl7'] + (float) $pt5['tgl8'] + (float) $pt5['tgl9'] + (float) $pt5['tgl10'] + (float) $pt5['tgl11'] + (float) $pt5['tgl12'] + (float) $pt5['tgl13'] + (float) $pt5['tgl14'] + (float) $pt5['tgl15'] + (float) $pt5['tgl16'] + (float) $pt5['tgl17'] + (float) $pt5['tgl18'] + (float) $pt5['tgl19'] + (float) $pt5['tgl20'] + (float) $pt5['tgl21'] + (float) $pt5['tgl22'] + (float) $pt5['tgl23'] + (float) $pt5['tgl24'] + (float) $pt5['tgl25'] + (float) $pt5['tgl26'] + (float) $pt5['tgl27'] + (float) $pt5['tgl28'];
        } elseif ($w0 == '29') {
          $tsdhi = (float) $pt5['tgl1'] + (float) $pt5['tgl2'] + (float) $pt5['tgl3'] + (float) $pt5['tgl4'] + (float) $pt5['tgl5'] + (float) $pt5['tgl6'] + (float) $pt5['tgl7'] + (float) $pt5['tgl8'] + (float) $pt5['tgl9'] + (float) $pt5['tgl10'] + (float) $pt5['tgl11'] + (float) $pt5['tgl12'] + (float) $pt5['tgl13'] + (float) $pt5['tgl14'] + (float) $pt5['tgl15'] + (float) $pt5['tgl16'] + (float) $pt5['tgl17'] + (float) $pt5['tgl18'] + (float) $pt5['tgl19'] + (float) $pt5['tgl20'] + (float) $pt5['tgl21'] + (float) $pt5['tgl22'] + (float) $pt5['tgl23'] + (float) $pt5['tgl24'] + (float) $pt5['tgl25'] + (float) $pt5['tgl26'] + (float) $pt5['tgl27'] + (float) $pt5['tgl28'] + (float) $pt5['tgl29'];
        } elseif ($w0 == '30') {
          $tsdhi = (float) $pt5['tgl1'] + (float) $pt5['tgl2'] + (float) $pt5['tgl3'] + (float) $pt5['tgl4'] + (float) $pt5['tgl5'] + (float) $pt5['tgl6'] + (float) $pt5['tgl7'] + (float) $pt5['tgl8'] + (float) $pt5['tgl9'] + (float) $pt5['tgl10'] + (float) $pt5['tgl11'] + (float) $pt5['tgl12'] + (float) $pt5['tgl13'] + (float) $pt5['tgl14'] + (float) $pt5['tgl15'] + (float) $pt5['tgl16'] + (float) $pt5['tgl17'] + (float) $pt5['tgl18'] + (float) $pt5['tgl19'] + (float) $pt5['tgl20'] + (float) $pt5['tgl21'] + (float) $pt5['tgl22'] + (float) $pt5['tgl23'] + (float) $pt5['tgl24'] + (float) $pt5['tgl25'] + (float) $pt5['tgl26'] + (float) $pt5['tgl27'] + (float) $pt5['tgl28'] + (float) $pt5['tgl29'] + (float) $pt5['tgl30'];
        } elseif ($w0 == '31') {
          $tsdhi = (float) $pt5['tgl1'] + (float) $pt5['tgl2'] + (float) $pt5['tgl3'] + (float) $pt5['tgl4'] + (float) $pt5['tgl5'] + (float) $pt5['tgl6'] + (float) $pt5['tgl7'] + (float) $pt5['tgl8'] + (float) $pt5['tgl9'] + (float) $pt5['tgl10'] + (float) $pt5['tgl11'] + (float) $pt5['tgl12'] + (float) $pt5['tgl13'] + (float) $pt5['tgl14'] + (float) $pt5['tgl15'] + (float) $pt5['tgl16'] + (float) $pt5['tgl17'] + (float) $pt5['tgl18'] + (float) $pt5['tgl19'] + (float) $pt5['tgl20'] + (float) $pt5['tgl21'] + (float) $pt5['tgl22'] + (float) $pt5['tgl23'] + (float) $pt5['tgl24'] + (float) $pt5['tgl25'] + (float) $pt5['tgl26'] + (float) $pt5['tgl27'] + (float) $pt5['tgl28'] + (float) $pt5['tgl29'] + (float) $pt5['tgl30'] + (float) $pt5['tgl31'];
        }

        if ($region == 'BGA' && ($pt5['id_lokasi'] == 'KALTENG' || $pt5['id_lokasi'] == 'KALBAR' || $pt5['id_lokasi'] == 'RIAU')) {
          $btisdh += $tsdhi;
        } elseif ($pt5['id_lokasi'] == $region) {
          $btisdh += $tsdhi;
        } elseif ($pt5['id_region'] == $region) {
          $btisdh += $tsdhi;
        } elseif ($pt5['id_area'] == $region) {
          $btisdh += $tsdhi;
        } elseif (substr($pt5['estate'], 0, 4) == $region && substr($region, 0, 3) !== 'REG' && substr($region, 0, 3) !== 'KAL' && substr($region, 0, 3) !== 'RIA' && substr($region, 0, 3) !== 'BGA') {
          $btisdh += $tsdhi;
        } elseif ($pt5['estate'] == $region && substr($region, 0, 3) !== 'REG' && substr($region, 0, 3) !== 'KAL' && substr($region, 0, 3) !== 'RIA' && substr($region, 0, 3) !== 'BGA') {
          $btisdh += $tsdhi;
        }

        if ($l == $k) {
          $btisdhi = $btisdh;
          $data[$key] += ['btisdhi' => $btisdhi];
        }
      }

      $atlsdb = 0;
      $m = $vpt5->num_rows - 1;
      foreach ($vpt5 as $n => $pt55) {
        if ($bln1 == '1') {
          $sbl = '';
        } elseif ($bln1 == '2') {
          $sbl = (float) $pt55['b1'];
        } elseif ($bln1 == '3') {
          $sbl = (float) $pt55['b1'] + (float) $pt55['b2'];
        } elseif ($bln1 == '4') {
          $sbl = (float) $pt55['b1'] + (float) $pt55['b2'] + (float) $pt55['b3'];
        } elseif ($bln1 == '5') {
          $sbl = (float) $pt55['b1'] + (float) $pt55['b2'] + (float) $pt55['b3'] + (float) $pt55['b4'];
        } elseif ($bln1 == '6') {
          $sbl = (float) $pt55['b1'] + (float) $pt55['b2'] + (float) $pt55['b3'] + (float) $pt55['b4'] + (float) $pt55['b5'];
        } elseif ($bln1 == '7') {
          $sbl = (float) $pt55['b1'] + (float) $pt55['b2'] + (float) $pt55['b3'] + (float) $pt55['b4'] + (float) $pt55['b5'] + (float) $pt55['b6'];
        } elseif ($bln1 == '8') {
          $sbl = (float) $pt55['b1'] + (float) $pt55['b2'] + (float) $pt55['b3'] + (float) $pt55['b4'] + (float) $pt55['b5'] + (float) $pt55['b6'] + (float) $pt55['b7'];
        } elseif ($bln1 == '9') {
          $sbl = (float) $pt55['b1'] + (float) $pt55['b2'] + (float) $pt55['b3'] + (float) $pt55['b4'] + (float) $pt55['b5'] + (float) $pt55['b6'] + (float) $pt55['b7'] + (float) $pt55['b8'];
        } elseif ($bln1 == '10') {
          $sbl = (float) $pt55['b1'] + (float) $pt55['b2'] + (float) $pt55['b3'] + (float) $pt55['b4'] + (float) $pt55['b5'] + (float) $pt55['b6'] + (float) $pt55['b7'] + (float) $pt55['b8'] + (float) $pt55['b9'];
        } elseif ($bln1 == '11') {
          $sbl = (float) $pt55['b1'] + (float) $pt55['b2'] + (float) $pt55['b3'] + (float) $pt55['b4'] + (float) $pt55['b5'] + (float) $pt55['b6'] + (float) $pt55['b7'] + (float) $pt55['b8'] + (float) $pt55['b9'] + (float) $pt55['b10'];
        } elseif ($bln1 == '12') {
          $sbl = (float) $pt55['b1'] + (float) $pt55['b2'] + (float) $pt55['b3'] + (float) $pt55['b4'] + (float) $pt55['b5'] + (float) $pt55['b6'] + (float) $pt55['b7'] + (float) $pt55['b8'] + (float) $pt55['b9'] + (float) $pt55['b10'] + (float) $pt55['b11'];
        }
        if ($region == 'BGA' && ($pt55['id_lokasi'] == 'KALTENG' || $pt55['id_lokasi'] == 'KALBAR' || $pt55['id_lokasi'] == 'RIAU')) {
          $atlsdb += $sbl;
        } elseif ($pt55['id_lokasi'] == $region) {
          $atlsdb += $sbl;
        } elseif ($pt55['id_region'] == $region) {
          $atlsdb += $sbl;
        } elseif ($pt55['id_area'] == $region) {
          $atlsdb += $sbl;
        } elseif (substr($pt55['estate'], 0, 4) == $region) {
          $atlsdb += $sbl;
        } elseif ($pt55['estate'] == $region) {
          $atlsdb += $sbl;
        }

        if ($n == $m) {
          $atlsdbl = $atlsdb;
          $data[$key] += ['atlsdbl' => $atlsdbl];
        }
      }

      $atisdb = 0;
      $mm = $vpt6->num_rows - 1;
      foreach ($vpt6 as $nn => $pt56) {
        if ($bln1 == '1') {
          $sbl = '';
        } elseif ($bln1 == '2') {
          $sbl = (float) $pt56['b1'];
        } elseif ($bln1 == '3') {
          $sbl = (float) $pt56['b1'] + (float) $pt56['b2'];
        } elseif ($bln1 == '4') {
          $sbl = (float) $pt56['b1'] + (float) $pt56['b2'] + (float) $pt56['b3'];
        } elseif ($bln1 == '5') {
          $sbl = (float) $pt56['b1'] + (float) $pt56['b2'] + (float) $pt56['b3'] + (float) $pt56['b4'];
        } elseif ($bln1 == '6') {
          $sbl = (float) $pt56['b1'] + (float) $pt56['b2'] + (float) $pt56['b3'] + (float) $pt56['b4'] + (float) $pt56['b5'];
        } elseif ($bln1 == '7') {
          $sbl = (float) $pt56['b1'] + (float) $pt56['b2'] + (float) $pt56['b3'] + (float) $pt56['b4'] + (float) $pt56['b5'] + (float) $pt56['b6'];
        } elseif ($bln1 == '8') {
          $sbl = (float) $pt56['b1'] + (float) $pt56['b2'] + (float) $pt56['b3'] + (float) $pt56['b4'] + (float) $pt56['b5'] + (float) $pt56['b6'] + (float) $pt56['b7'];
        } elseif ($bln1 == '9') {
          $sbl = (float) $pt56['b1'] + (float) $pt56['b2'] + (float) $pt56['b3'] + (float) $pt56['b4'] + (float) $pt56['b5'] + (float) $pt56['b6'] + (float) $pt56['b7'] + (float) $pt56['b8'];
        } elseif ($bln1 == '10') {
          $sbl = (float) $pt56['b1'] + (float) $pt56['b2'] + (float) $pt56['b3'] + (float) $pt56['b4'] + (float) $pt56['b5'] + (float) $pt56['b6'] + (float) $pt56['b7'] + (float) $pt56['b8'] + (float) $pt56['b9'];
        } elseif ($bln1 == '11') {
          $sbl = (float) $pt56['b1'] + (float) $pt56['b2'] + (float) $pt56['b3'] + (float) $pt56['b4'] + (float) $pt56['b5'] + (float) $pt56['b6'] + (float) $pt56['b7'] + (float) $pt56['b8'] + (float) $pt56['b9'] + (float) $pt56['b10'];
        } elseif ($bln1 == '12') {
          $sbl = (float) $pt56['b1'] + (float) $pt56['b2'] + (float) $pt56['b3'] + (float) $pt56['b4'] + (float) $pt56['b5'] + (float) $pt56['b6'] + (float) $pt56['b7'] + (float) $pt56['b8'] + (float) $pt56['b9'] + (float) $pt56['b10'] + (float) $pt56['b11'];
        }

        if ($region == 'BGA' && ($pt56['id_lokasi'] == 'KALTENG' || $pt56['id_lokasi'] == 'KALBAR' || $pt56['id_lokasi'] == 'RIAU')) {
          $atisdb += $sbl;
        } elseif ($pt56['id_lokasi'] == $region) {
          $atisdb += $sbl;
        } elseif ($pt56['id_region'] == $region) {
          $atisdb += $sbl;
        } elseif ($pt56['id_area'] == $region) {
          $atisdb += $sbl;
        } elseif (substr($pt56['estate'], 0, 4) == $region) {
          $atisdb += $sbl;
        } elseif ($pt56['estate'] == $region) {
          $atisdb += $sbl;
        }
        if ($nn == $mm) {
          $atisdbl = $atisdb;
          $data[$key] += ['atisdbl' => $atisdbl];
        }
      }

      $btisdb = 0;
      $o = $vpt7->num_rows - 1;
      foreach ($vpt7 as $p => $pt7) {
        if ($bln1 == '1') {
          $sbl = '';
        } elseif ($bln1 == '2') {
          $sbl = (float) $pt7['b1'];
        } elseif ($bln1 == '3') {
          $sbl = (float) $pt7['b1'] + (float) $pt7['b2'];
        } elseif ($bln1 == '4') {
          $sbl = (float) $pt7['b1'] + (float) $pt7['b2'] + (float) $pt7['b3'];
        } elseif ($bln1 == '5') {
          $sbl = (float) $pt7['b1'] + (float) $pt7['b2'] + (float) $pt7['b3'] + (float) $pt7['b4'];
        } elseif ($bln1 == '6') {
          $sbl = (float) $pt7['b1'] + (float) $pt7['b2'] + (float) $pt7['b3'] + (float) $pt7['b4'] + (float) $pt7['b5'];
        } elseif ($bln1 == '7') {
          $sbl = (float) $pt7['b1'] + (float) $pt7['b2'] + (float) $pt7['b3'] + (float) $pt7['b4'] + (float) $pt7['b5'] + (float) $pt7['b6'];
        } elseif ($bln1 == '8') {
          $sbl = (float) $pt7['b1'] + (float) $pt7['b2'] + (float) $pt7['b3'] + (float) $pt7['b4'] + (float) $pt7['b5'] + (float) $pt7['b6'] + (float) $pt7['b7'];
        } elseif ($bln1 == '9') {
          $sbl = (float) $pt7['b1'] + (float) $pt7['b2'] + (float) $pt7['b3'] + (float) $pt7['b4'] + (float) $pt7['b5'] + (float) $pt7['b6'] + (float) $pt7['b7'] + (float) $pt7['b8'];
        } elseif ($bln1 == '10') {
          $sbl = (float) $pt7['b1'] + (float) $pt7['b2'] + (float) $pt7['b3'] + (float) $pt7['b4'] + (float) $pt7['b5'] + (float) $pt7['b6'] + (float) $pt7['b7'] + (float) $pt7['b8'] + (float) $pt7['b9'];
        } elseif ($bln1 == '11') {
          $sbl = (float) $pt7['b1'] + (float) $pt7['b2'] + (float) $pt7['b3'] + (float) $pt7['b4'] + (float) $pt7['b5'] + (float) $pt7['b6'] + (float) $pt7['b7'] + (float) $pt7['b8'] + (float) $pt7['b9'] + (float) $pt7['b10'];
        } elseif ($bln1 == '12') {
          $sbl = (float) $pt7['b1'] + (float) $pt7['b2'] + (float) $pt7['b3'] + (float) $pt7['b4'] + (float) $pt7['b5'] + (float) $pt7['b6'] + (float) $pt7['b7'] + (float) $pt7['b8'] + (float) $pt7['b9'] + (float) $pt7['b10'] + (float) $pt7['b11'];
        }

        if ($region == 'BGA' && ($pt7['id_lokasi'] == 'KALTENG' || $pt7['id_lokasi'] == 'KALBAR' || $pt7['id_lokasi'] == 'RIAU')) {
          $btisdb += $sbl;
        } elseif ($pt7['id_lokasi'] == $region) {
          $btisdb += $sbl;
        } elseif ($pt7['id_region'] == $region) {
          $btisdb += $sbl;
        } elseif ($pt7['id_area'] == $region) {
          $btisdb += $sbl;
        } elseif (substr($pt7['estate'], 0, 4) == $region && substr($region, 0, 3) !== 'REG' && substr($region, 0, 3) !== 'KAL' && substr($region, 0, 3) !== 'RIA' && substr($region, 0, 3) !== 'BGA') {
          $btisdb += $sbl;
        } elseif ($pt7['estate'] == $region && substr($region, 0, 3) !== 'REG' && substr($region, 0, 3) !== 'KAL' && substr($region, 0, 3) !== 'RIA' && substr($region, 0, 3) !== 'BGA') {
          $btisdb += $sbl;
        }
        if ($p == $o) {
          $btisdbl = $btisdb;
          $data[$key] += ['btisdbl' => $btisdbl];
        }
      }

      // if ($w0 <= 5) {
      //   $wa = 1;
      //   $wb = 5;
      // } else {
      //   $wa = $w0 - 4;
      //   $wb = $w0;
      // }
      for ($ms = $wa; $ms <= $wb; $ms++) {
        $prd = 'tgl' . $ms;
        if ($ms == 1) {
          $m = 1;
        } else {
          $m = $ms - 1;
        }
        $prds = 'tgl' . $m;

        $prd0 = 0;
        $prd1 = 0;
        $r = $Crh->num_rows - 1;
        foreach ($Crh as $s => $cr1) {
          if ($region == 'BGA' && ($cr1['id_lokasi'] == 'KALTENG' || $cr1['id_lokasi'] == 'KALBAR' || $cr1['id_lokasi'] == 'RIAU')) {
            $prd0 += (float) $cr1[$prd];
            $prd1 += (float) $cr1[$prds];
          } elseif ($cr1['id_lokasi'] == $region) {
            $prd0 += (float) $cr1[$prd];
            $prd1 += (float) $cr1[$prds];
          } elseif ($cr1['id_region'] == $region) {
            $prd0 += (float) $cr1[$prd];
            $prd1 += (float) $cr1[$prds];
          } elseif ($cr1['id_area'] == $region) {
            $prd0 += (float) $cr1[$prd];
            $prd1 += (float) $cr1[$prds];
          } elseif (substr($cr1['estate'], 0, 4) == $region) {
            $prd0 += (float) $cr1[$prd];
            $prd1 += (float) $cr1[$prds];
          } elseif ($cr1['estate'] == $region) {
            $prd0 += (float) $cr1[$prd];
            $prd1 += (float) $cr1[$prds];
          }

          if ($s == $r) {
            $prd2 = $prd0;
            $prd3 = $prd1;
            $data[$key]['data_aktual'][] = ['prd2' => $prd2, 'prd3' => $prd3];
          }
        }
      }

      //================================== SENSUS
      $asnssdbi = $asbl + $ashi;
      if ($tsnssbbc == 0 || $asnssdbi == 0) {
        $psnssdbi = 0;
      } else {
        $psnssdbi = ($asnssdbi / $tsnssbbc) * 100;
      }
      //==================================
      $atlsdbi = $atlsdbl + $atlsdhi;
      $atisdbi = $atisdbl + $atisdhi;
      $btisdbi = $btisdbl + $btisdhi;

      if ($hi == 0 or $hl == 0) {
        $kurang = 0;
      } else {
        $kurang = ($hi - $hl);
      }
      if ($atlsdhi == 0 or $atisdhi == 0) {
        $persdhi = 0;
      } else {
        $persdhi = ($atisdhi / $atlsdhi) * 100;
      }
      if ($atlsdbi == 0 or $atisdbi == 0) {
        $persdbi = 0;
      } else {
        $persdbi = ($atisdbi / $atlsdbi) * 100;
      }
      if ($atisdhi == 0 or $hbl == 0) {
        $bibl = 0;
      } else {
        $bibl = ($atisdhi / $hbl) * 100;
      }
      //--------------------------------------------------
      if ($persdhi > 100 and $persdhi == !'') {
        $gpersdhi = ($persdhi - 100) . '%';
      } elseif ($persdhi < 100 and $persdhi == !'') {
        $gpersdhi = '-' . (100 - $persdhi);
      } else {
        $gpersdhi = 0;
      }
      if ($persdbi > 100 and $persdbi == !'') {
        $gpersdbi = ($persdbi - 100) . '%';
      } elseif ($persdbi < 100 and $persdbi == !'') {
        $gpersdbi = '-' . (100 - $persdbi);
      } else {
        $gpersdbi = 0;
      }
      if ($bibl > 100 and $bibl == !'') {
        $gbibl = ($bibl - 100) . '%';
      } elseif ($bibl < 100 and $bibl == !'') {
        $gbibl = '-' . (100 - $bibl);
      } else {
        $gbibl = 0;
      }
      //--------------------------------------------------
      if ($btisdhi == 0 or $atisdhi == 0) {
        $persdhib = 0;
      } else {
        $persdhib = ($atisdhi / $btisdhi) * 100;
      }
      if ($btisdbi == 0 or $atisdbi == 0) {
        $persdbib = 0;
      } else {
        $persdbib = ($atisdbi / $btisdbi) * 100;
      }

      $data[$key] += [
        'kurang' => $kurang,
        'persdhi' => $persdhi,
        'persdbi' => $persdbi,
        'bibl' => $bibl,
        'gpersdhi' => $gpersdhi,
        'gpersdbi' => $gpersdbi,
        'gbibl' => $gbibl,
        'persdhib' => $persdhib,
        'persdbib' => $persdbib,
        'atlsdbi' => $atlsdbi,
        'atisdbi' => $atisdbi,
        'btisdbi' => $btisdbi,
        'tsnssbbc' => $tsnssbbc,
        'asnssdbi' => $asnssdbi,
        'psnssdbi' => $psnssdbi,
      ];
    }

    foreach ($data as $key => $row) {
      if ($row['kurang'] < 0) {
        $fp0 = '#FFF';
        $wp0 = '#F00';
      } elseif ($row['kurang'] > 0) {
        $fp0 = '#000';
        $wp0 = '#0F0';
      } else {
        $fp0 = '#000';
        $wp0 = '';
      }

      if ($key == 0) {
        $bb = '#96CBCB';
        $tebal = 'bold';
      } elseif ($pu == 'BGA' and ($row['nama_region'] == 'KALTENG' or $row['nama_region'] == 'KALBAR' or $row['nama_region'] == 'RIAU')) {
        $bb = '#CFF';
        $tebal = 'bold';
      } elseif (substr($row['nama_region'], 0, 4) == 'Area' and ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU' or substr($pu, 0, 3) == 'REG')) {
        $bb = '#FFC';
        $tebal = 'bold';
      } elseif (substr($row['nama_region'], 0, 3) == 'REG' and ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU' or substr($pu, 0, 3) == 'REG')) {
        $bb = '#CFF';
        $tebal = 'bold';
      } elseif (substr($row['nama_region'], 0, 3) == 'REG' and substr($pu, 0, 3) == 'BGA') {
        $bb = '#FFC';
        $tebal = 'bold';
      } elseif (substr($row['nama_region'], 0, 2) == 'Ar' and substr($pu, 0, 4) == 'Area') {
        $bb = '#FFC';
        $tebal = 'bold';
      } elseif (strlen($row['nama_region']) == 4 and substr($pu, 0, 4) == 'Area') {
        $bb = '#FFC';
        $tebal = 'bold';
      } else {
        $bb = '#FFF';
        $tebal = 'normal';
      }

    ?>
      <tr style="border: 1px solid black;font-weight:<?php echo $tebal ?>">
        <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo uk($row['nama_region']); ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
          <?php if ($row['luas'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['luas']);
          } ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
          <?php if ($row['rutt'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['rutt']);
          } ?></td>
        <td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;">
          <?php if ($row['atlsdbl'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['atlsdbl']);
          }
          ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
          <?php if ($row['atlsdhi'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['atlsdhi']);
          } ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
          <?php if ($row['atlsdbi'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['atlsdbi']);
          } ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
          <?php if ($row['btiBL'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['btiBL']);
          } ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
          <?php if ($row['btisdhi'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['btisdhi']);
          } ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
          <?php if ($row['btisdbi'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['btisdbi']);
          } ?></td>
        <?php
        foreach ($row['data_aktual'] as $r) {
          if ($r['prd2'] < $r['prd3'] and $r['prd2'] <> 0) {
            $merah = '#F00';
          } elseif ($r['prd2'] == 0) {
            $merah = '#FFF';
          } else {
            $merah = '';
          }
        ?>
          <td class="td" style="vertical-align:middle;text-align:right;color:<?php echo $merah ?>;background-color:<?php echo $bb ?>">
            <?php if ($r['prd2'] == 0) {
              echo '';
            } else {
              echo str_replace($tt, $km, $r['prd2']);
            } ?></td>
        <?php } ?>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
          <?php if ($row['hi'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['hi']);
          } ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
          <?php if ($row['hl'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['hl']);
          } ?></td>
        <td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:
                      <?php echo $bb ?>;color:
                      <?php if ($row['kurang'] > 0) {
                        echo '#0F0';
                      } else {
                        echo '#F00';
                      } ?>">
          <?php if ($row['kurang'] > 0) {
            echo '▲';
          } elseif ($row['kurang'] < 0) {
            echo '▼';
          } else {
            echo '';
          } ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp0 ?>;color:<?php echo $fp0 ?>">
          <?php if ($row['kurang'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['kurang']);
          } ?></td>

        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
          <?php if ($row['hbl'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['hbl']);
          } ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
          <?php if ($row['atisdhi'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['atisdhi']);
          } ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
          <?php if ($row['atisdbi'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['atisdbi']);
          } ?></td>

        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
          <?php if ($row['tsnssbbc'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['tsnssbbc']);
          } ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
          <?php if ($row['asnssdbi'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['asnssdbi']);
          } ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn(round(($row['asnssdbi'] / $row['tsnssbbc']) * 100, 0)) ?>;color:<?php echo fn_font(round(($row['asnssdbi'] / $row['tsnssbbc']) * 100, 0)) ?>">
          <?php echo str_replace($tt, $km, ($row['asnssdbi'] / $row['tsnssbbc']) * 100) ?></td>

        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['persdhi']) ?>;color:<?php echo fn_font($row['persdhi']) ?>">
          <?php echo str_replace($tt, $km, $row['gpersdhi']) ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['persdbi']) ?>;color:<?php echo fn_font($row['persdbi']) ?>">
          <?php echo str_replace($tt, $km, $row['gpersdbi']) ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['bibl']) ?>;color:<?php echo fn_font($row['bibl']) ?>">
          <?php echo str_replace($tt, $km, $row['gbibl']) ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['persdhib']) ?>;color:<?php echo fn_font($row['persdhib']) ?>">
          <?php echo str_replace($tt, $km, $row['persdhib']) ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['persdbib']) ?>;color:<?php echo fn_font($row['persdbib']) ?>">
          <?php echo str_replace($tt, $km, $row['persdbib']) ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
          <?php if ($row['luas'] == 0 or $row['atisdbi'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['atisdbi'] / $row['luas']);
          } ?></td>
      </tr>
    <?php } ?>
  </tbody>
</table>
<br>Print date : <?php echo date('d-m-Y H:i:s'); ?>