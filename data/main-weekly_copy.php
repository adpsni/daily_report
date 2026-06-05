<?php include 'index.php';
include 'fungsi.php'; //include 'footer.php';
//echo '	<script type="text/javascript">
//		var currURL = window.location.href;
//		var url = (currURL.split(window.location.host)[1]).split("?")[0];
//		window.history.pushState({}, document.title, url);
//    	</script  ';
$time_sekarang = time();
if ($user_name == 'Administrator' or $user_name == 'Admin') {
  $balik = 'BGA';
} elseif (substr($user_name, 0, 3) == 'REG' or substr($user_name, 0, 3) == 'Are' or substr($user_name, 0, 3) == 'KAL' or substr($user_name, 0, 3) == 'RIA') {
  $balik = $user_name;
} else {
  $balik = '';
}
if (isset($_GET['pu']) == '') {
  $pu = $balik;
} else {
  $pu = $_GET['pu'];
}
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' ");
if (mysqli_num_rows($pu0) == 0) {
  $pu = 'BGA';
} else {
  $pu = $pu;
}

if (isset($_GET['rsm_link']) == '') {
  $pst_rsm = '1';
} else {
  $pst_rsm = $_GET['rsm_link'];
}
if (!isset($_GET['pi']) || $_GET['pi'] == '') {
  $pi = date("Y-m-d", strtotime("-1 days", $time_sekarang));
} else {
  $pi = $_GET['pi'];
}
if (!isset($_GET['pl']) || $_GET['pl'] == '') {
  $pl = date("Y-m-d", strtotime("-2 days", $time_sekarang));
} else {
  $pl = $_GET['pl'];
}
if ($pi == '') {
  $pi = date("Y-m-d", strtotime("-1 days", $time_sekarang));
} else {
  $pi = $pi;
}
if ($pl == '') {
  $pl = date("Y-m-d", strtotime("-2 days", $time_sekarang));
} else {
  $pl = $pl;
}
$w0 = substr($pi, 8, 2);
$w1 = substr($pl, 8, 2);
$xb0 = substr($pi, 5, 2);
$xb1 = substr($pl, 5, 2);
$thn1 = substr($pi, 0, 4);
$thn2 = $thn1 - 1;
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

$tgl = str_replace('tgl', '', $ptg1);
$tsdhi = sdhi($w0);
$sbl = sdbl($bln1);
$sthn = 'b1+b2+b3+b4+b5+b6+b7+b8+b9+b10+b11+b12';

$mg = mysqli_query($conn, "SELECT $ptg1 as minggu_ke FROM db_mingguan_detail where tahun='$thn1' and periode='$bln1' ");
while ($m = mysqli_fetch_array($mg)) {
  $mg_ini = $m['minggu_ke'];
}
if ($mg_ini == 'M1') {
  $mg_lalu = '';
} elseif ($mg_ini == 'M2') {
  $mg_lalu = 'M1';
} elseif ($mg_ini == 'M3') {
  $mg_lalu = 'M2';
} elseif ($mg_ini == 'M4') {
  $mg_lalu = 'M3';
} elseif ($mg_ini == 'M5') {
  $mg_lalu = 'M4';
}
$mg1 = mysqli_query($conn, "SELECT * FROM db_mingguan where tahun='$thn1' and periode='$bln1' and minggu_ke='$mg_ini' ");
while ($m1 = mysqli_fetch_array($mg1)) {
  $sum_mg_ini = $m1['fungsi'];
}
$mg2 = mysqli_query($conn, "SELECT * FROM db_mingguan where tahun='$thn1' and periode='$bln1' and minggu_ke='$mg_lalu' ");
while ($m2 = mysqli_fetch_array($mg2)) {
  $sum_mg_lalu = $m2['fungsi'];
}

$nama_region = array();
if ($pu == 'BGA') {
  $rg = mysqli_query($conn, "SELECT * FROM db_region where em='BGA' or rank='REG' ");
} elseif ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU') {
  $rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' ) order by data_order,kelompok ");
} elseif (substr($pu, 0, 3) == 'REG') {
  $rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or (rank='ESTATE' and reg='$pu') order by data_order,kelompok ");
} elseif (substr($pu, 0, 4) == 'Area') {
  $rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (ar='$pu' and em='ESTATE') or (ar='$pu' and em='DIVISI' and kkr='AKTIF') order by ar ");
} elseif (substr($pu, 0, 3) <> 'BGA' or substr($pu, 0, 3) <> 'REG' or substr($pu, 0, 3) <> 'Are' or substr($pu, 0, 3) <> 'KAL' or substr($pu, 0, 3) <> 'RIA') {
  $rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");
}

while ($tp = mysqli_fetch_array($rg)) {
  array_push($nama_region, array('region' =>  $tp['nama_region']));
}
?>

<main id="main" class="main">
  <div class="pagetitle">
    <h1>PRODUCTIVITY AND YIELD RECOVERY</h1>
    <nav>
      <ol class="breadcrumb">
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <div class="row">
    <div class="col-lg-12">
      <!-- Browser Default Validation -->
      <form class="row g-2">

        <div class="col-md-2">
          <div class="input-group">
            <span class="input-group-text" id="inputGroupPrepend2">Unit </span>
            <select name="pu" id="pu" class="form-control" aria-describedby="inputGroupPrepend2">
              <option value="<?php echo $pu ?>" selected><?php echo uk($pu) ?></option>
              <?php $q2 = mysqli_query($conn, "select * from db_region where em='BGA' or em='REGION' or em='ESTATE' ");
              while ($data = mysqli_fetch_array($q2)) {
                if ($pu == $data['nama_region']) {
                  $f = 'disabled';
                } else {
                  $f = '';
                }
                echo "<option value=" . $data['nama_region'] . " $f>" . uk($data['nama_region']) . "</option>";
              } ?>
            </select>
          </div>
        </div>

        <div class="col-md-2">
          <div class="input-group">
            <span class="input-group-text" id="inputGroupPrepend2">Tgl Hi </span>
            <input type="date" name="pi" id="pi" value="<?php echo $pi ?>" class="form-control" aria-describedby="inputGroupPrepend2">
            <input type="hidden" name="pl2" id="pl2" value="<?php echo $pl ?>" class="form-control" aria-describedby="inputGroupPrepend2">
            <input type="hidden" name="pl" id="pl" value="<?php echo $pl ?>" class="form-control" aria-describedby="inputGroupPrepend2">
          </div>
        </div>

        <div class="col-2">
          <button id="ganti" class="btn btn-primary">Kalkulasi</button>
        </div>

      </form>
    </div>
  </div>
  <style>
    .table-responsive>.fixed-column {
      position: absolute;
      display: inline-block;
      width: auto;
      border-right: 1px solid #ddd;
      background: #FFF;
    }

    @media(min-width:768px) {
      .table-responsive>.fixed-column {
        display: none;
      }
    }
  </style>

  <br>

  <section class="section">
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-body">

            <div class="table-responsive">
              <table cellpadding="0" cellspacing="0" border="0" class="display" id="example" width="100%">
                <thead class="bg-primary">
                  <tr class="text-white" style="border: 1px solid black">
                    <th class="text th" style="position: sticky;text-align:center;color:#FFF;background-color:#00F;" colspan="4">URAIAN</th>
                    <th class="text th" style="text-align:center;color:#FFF;background-color:#00F;">STD</th>
                    <?php foreach ($nama_region as $key => $val) { ?>
                      <th class="text th" style="text-align:center;color:#FFF;background-color:#00F;"><?php echo uk($val['region']); ?></th>
                    <?php } ?>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td class="td" style="vertical-align:middle;text-align:left" colspan="5">I. PRODUCTIVITY & YIELD RECOVERY</td>
                    <?php
                    foreach ($nama_region as $key => $val) { ?>
                      <td class="td"><?php echo '' ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center">1</td>
                    <td class="td" colspan="2">Produksi <?php echo $thn2 ?></td>
                    <td class="td" style="vertical-align:middle;text-align:center">Setahun</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Ton</td>
                    <?php foreach ($nama_region as $key => $val) {
                      $region = $val['region'];
                      $dta = mysqli_query($conn, "SELECT sum($sthn) as setahun FROM db_produksi_aktual_bulanan where 
tahun='$thn2' and " . esum($region) . " and ket='Aktual' and id_detail='PRDT' ");
                      while ($d = mysqli_fetch_array($dta)) {
                        $bgtsthn = $d['setahun'];
                      } ?>
                      <td class="td" style="text-align:right"><?php echo number_format($bgtsthn, 0) ?></td>
                    <?php } ?>
                  <tr>
                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Hi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Ton</td>
                    <?php foreach ($nama_region as $key => $val) {
                      $region = $val['region'];
                      $dta = mysqli_query($conn, "SELECT sum($tsdhi) as bgtsdhi FROM db_produksi_aktual_harian where 
tahun='$thn2' and periode='$bln1' and " . esum($region) . " and ket='Aktual' and id_detail='PRDT' ");
                      while ($d = mysqli_fetch_array($dta)) {
                        $bgtsdhi = $d['bgtsdhi'];
                      } ?>
                      <td class="td" style="text-align:right"><?php echo number_format($bgtsdhi, 0) ?></td>
                    <?php } ?>
                  <tr>
                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Bi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Ton</td>
                    <?php foreach ($nama_region as $key => $val) {
                      $region = $val['region'];
                      $dta1 = mysqli_query($conn, "SELECT sum($sbl) as bgtsdbl FROM db_produksi_aktual_bulanan where 
tahun='$thn2' and " . esum($region) . " and ket='Aktual' and id_detail='PRDT' ");
                      while ($d1 = mysqli_fetch_array($dta1)) {
                        $bgtsdbl = $d1['bgtsdbl'];
                      }
                      $dta2 = mysqli_query($conn, "SELECT sum($tsdhi) as bgtsdhi FROM db_produksi_aktual_harian where 
tahun='$thn2' and periode='$bln1' and " . esum($region) . " and ket='Aktual' and id_detail='PRDT' ");
                      while ($d2 = mysqli_fetch_array($dta2)) {
                        $bgtsdhi = $d2['bgtsdhi'];
                      } ?>
                      <td class="td" style="text-align:right"><?php echo number_format($bgtsdhi + $bgtsdbl, 0) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center">2</td>
                    <td class="td" colspan="2">Budget <?php echo $thn1 ?></td>
                    <td class="td" style="vertical-align:middle;text-align:center">Setahun</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Ton</td>
                    <?php foreach ($nama_region as $key => $val) {
                      $region = $val['region'];
                      $dta = mysqli_query($conn, "SELECT sum($sthn) as setahun FROM db_produksi_budget_bulanan where 
tahun='$thn1' and " . esum($region) . " and ket='Budget' and id_detail='PRDT' ");
                      while ($d = mysqli_fetch_array($dta)) {
                        $bgtsthn = $d['setahun'];
                      } ?>
                      <td class="td" style="text-align:right"><?php echo number_format($bgtsthn, 0) ?></td>
                    <?php } ?>
                  <tr>
                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Hi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Ton</td>

                    <?php foreach ($nama_region as $key => $val) {
                      $region = $val['region'];
                      $dta = mysqli_query($conn, "SELECT sum($tsdhi) as bgtsdhi FROM db_produksi_budget_harian where 
tahun='$thn1' and periode='$bln1' and " . esum($region) . " and ket='Budget' and id_detail='PRDT' ");
                      while ($d = mysqli_fetch_array($dta)) {
                        $bgtsdhi = $d['bgtsdhi'];
                      } ?>
                      <td class="td" style="text-align:right"><?php echo number_format($bgtsdhi, 0) ?></td>
                    <?php } ?>
                  <tr>
                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Bi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Ton</td>
                    <?php foreach ($nama_region as $key => $val) {
                      $region = $val['region'];
                      $dta1 = mysqli_query($conn, "SELECT sum($sbl) as bgtsdbl FROM db_produksi_budget_bulanan where 
tahun='$thn1' and " . esum($region) . " and ket='Budget' and id_detail='PRDT' ");
                      while ($d1 = mysqli_fetch_array($dta1)) {
                        $bgtsdbl = $d1['bgtsdbl'];
                      }
                      $dta2 = mysqli_query($conn, "SELECT sum($tsdhi) as bgtsdhi FROM db_produksi_budget_harian where 
tahun='$thn1' and periode='$bln1' and " . esum($region) . " and ket='Budget' and id_detail='PRDT' ");
                      while ($d2 = mysqli_fetch_array($dta2)) {
                        $bgtsdhi = $d2['bgtsdhi'];
                      } ?>
                      <td class="td" style="text-align:right"><?php echo number_format($bgtsdhi + $bgtsdbl, 0) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center">3</td>
                    <td class="td" colspan="2">Sensus <?php echo $thn1 ?></td>
                    <td class="td" style="vertical-align:middle;text-align:center">Setahun</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Ton</td>
                    <?php foreach ($nama_region as $key => $val) {
                      $region = $val['region'];
                      $dta = mysqli_query($conn, "SELECT sum($sthn) as setahun FROM db_produksi_budget_bulanan where 
tahun='$thn1' and " . esum($region) . " and ket='Sensus' and id_detail='PRST' ");
                      while ($d = mysqli_fetch_array($dta)) {
                        $snssthn = $d['setahun'];
                      } ?>
                      <td class="td" style="text-align:right"><?php echo number_format($snssthn, 0) ?></td>
                    <?php } ?>
                  <tr>
                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Hi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Ton</td>
                    <?php foreach ($nama_region as $key => $val) {
                      $region = $val['region'];
                      $dta = mysqli_query($conn, "SELECT sum($tsdhi) as snssdhi FROM db_produksi_budget_harian where 
tahun='$thn1' and periode='$bln1' and " . esum($region) . " and ket='Sensus' and id_detail='PRST' ");
                      while ($d = mysqli_fetch_array($dta)) {
                        $snssdhi = $d['snssdhi'];
                      } ?>
                      <td class="td" style="text-align:right"><?php echo number_format($snssdhi, 0) ?></td>
                    <?php } ?>
                  <tr>
                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Bi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Ton</td>
                    <?php foreach ($nama_region as $key => $val) {
                      $region = $val['region'];
                      $dta1 = mysqli_query($conn, "SELECT sum($sbl) as snssdbl FROM db_produksi_budget_bulanan where 
tahun='$thn1' and " . esum($region) . " and ket='Sensus' and id_detail='PRST' ");
                      while ($d1 = mysqli_fetch_array($dta1)) {
                        $snssdbl = $d1['snssdbl'];
                      }
                      $dta2 = mysqli_query($conn, "SELECT sum($tsdhi) as snssdhi FROM db_produksi_budget_harian where 
tahun='$thn1' and periode='$bln1' and " . esum($region) . " and ket='Sensus' and id_detail='PRST' ");
                      while ($d2 = mysqli_fetch_array($dta2)) {
                        $snssdhi = $d2['snssdhi'];
                      } ?>
                      <td class="td" style="text-align:right"><?php echo number_format($snssdhi + $snssdbl, 0) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center">4</td>
                    <td class="td" colspan="2">Aktual <?php echo $thn1 ?></td>
                    <td class="td" style="vertical-align:middle;text-align:center">Hi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Ton</td>
                    <?php foreach ($nama_region as $key => $val) {
                      $region = $val['region'];
                      $dta = mysqli_query($conn, "SELECT sum($ptg1) as akthi FROM db_produksi_aktual_harian where 
tahun='$thn1' and periode='$bln1' and " . esum($region) . " and ket='Aktual' and id_detail='PRDT' ");
                      while ($d = mysqli_fetch_array($dta)) {
                        $akthi = $d['akthi'];
                      } ?>
                      <td class="td" style="text-align:right"><?php echo number_format($akthi, 0) ?></td>
                    <?php } ?>
                  <tr>
                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Hi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Ton</td>
                    <?php foreach ($nama_region as $key => $val) {
                      $region = $val['region'];
                      $dta = mysqli_query($conn, "SELECT sum($tsdhi) as aktsdhi FROM db_produksi_aktual_harian where 
tahun='$thn1' and periode='$bln1' and " . esum($region) . " and ket='Aktual' and id_detail='PRDT' ");
                      while ($d = mysqli_fetch_array($dta)) {
                        $aktsdhi = $d['aktsdhi'];
                      } ?>
                      <td class="td" style="text-align:right"><?php echo number_format($aktsdhi, 0) ?></td>
                    <?php } ?>
                  <tr>
                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Bi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Ton</td>
                    <?php foreach ($nama_region as $key => $val) {
                      $region = $val['region'];
                      $dta1 = mysqli_query($conn, "SELECT sum($sbl) as aktsdbl FROM db_produksi_aktual_bulanan where 
tahun='$thn1' and " . esum($region) . " and ket='Aktual' and id_detail='PRDT' ");
                      while ($d1 = mysqli_fetch_array($dta1)) {
                        $aktsdbl = $d1['aktsdbl'];
                      }
                      $dta2 = mysqli_query($conn, "SELECT sum($tsdhi) as aktsdhi FROM db_produksi_aktual_harian where 
tahun='$thn1' and periode='$bln1' and " . esum($region) . " and ket='Aktual' and id_detail='PRDT' ");
                      while ($d2 = mysqli_fetch_array($dta2)) {
                        $aktsdhi = $d2['aktsdhi'];
                      } ?>
                      <td class="td" style="text-align:right"><?php echo number_format($aktsdhi + $aktsdbl, 0) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center">5</td>
                    <td class="td" colspan="2">Pencapaian Budget</td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Hi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">%</td>
                    <?php foreach ($nama_region as $key => $val) {
                      $region = $val['region'];
                      $dta1 = mysqli_query($conn, "SELECT sum($tsdhi) as bgtsdhi FROM db_produksi_budget_harian where 
tahun='$thn1' and " . esum($region) . " and ket='Budget' and id_detail='PRDT' ");
                      while ($d1 = mysqli_fetch_array($dta1)) {
                        $bgtsdhi = $d1['bgtsdhi'];
                      }
                      $dta2 = mysqli_query($conn, "SELECT sum($tsdhi) as aktsdhi FROM db_produksi_aktual_harian where 
tahun='$thn1' and periode='$bln1' and " . esum($region) . " and ket='Aktual' and id_detail='PRDT' ");
                      while ($d2 = mysqli_fetch_array($dta2)) {
                        $aktsdhi = $d2['aktsdhi'];
                      } ?>
                      <td class="td" style="text-align:right"><?php echo number_format(($aktsdhi / $bgtsdhi) * 100, 2) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Bi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">%</td>
                    <?php foreach ($nama_region as $key => $val) {
                      $region = $val['region'];
                      $dta1 = mysqli_query($conn, "SELECT sum($sbl) as bgtsdbl FROM db_produksi_budget_bulanan where 
tahun='$thn1' and " . esum($region) . " and ket='Budget' and id_detail='PRDT' ");
                      while ($d1 = mysqli_fetch_array($dta1)) {
                        $bgtsdbl = $d1['bgtsdbl'];
                      }
                      $dta2 = mysqli_query($conn, "SELECT sum($tsdhi) as bgtsdhi FROM db_produksi_budget_harian where 
tahun='$thn1' and periode='$bln1' and " . esum($region) . " and ket='Budget' and id_detail='PRDT' ");
                      while ($d2 = mysqli_fetch_array($dta2)) {
                        $bgtsdhi = $d2['bgtsdhi'];
                      }

                      $dta3 = mysqli_query($conn, "SELECT sum($sbl) as aktsdbl FROM db_produksi_aktual_bulanan where 
tahun='$thn1' and " . esum($region) . " and ket='Aktual' and id_detail='PRDT' ");
                      while ($d3 = mysqli_fetch_array($dta3)) {
                        $aktsdbl = $d3['aktsdbl'];
                      }
                      $dta4 = mysqli_query($conn, "SELECT sum($tsdhi) as aktsdhi FROM db_produksi_aktual_harian where 
tahun='$thn1' and periode='$bln1' and " . esum($region) . " and ket='Aktual' and id_detail='PRDT' ");
                      while ($d4 = mysqli_fetch_array($dta4)) {
                        $aktsdhi = $d4['aktsdhi'];
                      }
                    ?>
                      <td class="td" style="text-align:right"><?php echo number_format((($aktsdbl + $aktsdhi) / ($bgtsdbl + $bgtsdhi)) * 100, 2) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center">6</td>
                    <td class="td" colspan="2">Pencapaian Sensus</td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Hi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">%</td>
                    <?php foreach ($nama_region as $key => $val) {
                      $region = $val['region'];
                      $dta1 = mysqli_query($conn, "SELECT sum($tsdhi) as bgtsdhi FROM db_produksi_budget_harian where 
tahun='$thn1' and " . esum($region) . " and ket='Sensus' and id_detail='PRST' ");
                      while ($d1 = mysqli_fetch_array($dta1)) {
                        $bgtsdhi = $d1['bgtsdhi'];
                      }
                      $dta2 = mysqli_query($conn, "SELECT sum($tsdhi) as aktsdhi FROM db_produksi_aktual_harian where 
tahun='$thn1' and periode='$bln1' and " . esum($region) . " and ket='Aktual' and id_detail='PRDT' ");
                      while ($d2 = mysqli_fetch_array($dta2)) {
                        $aktsdhi = $d2['aktsdhi'];
                      } ?>
                      <td class="td" style="text-align:right"><?php echo number_format(($aktsdhi / $bgtsdhi) * 100, 2) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Bi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">%</td>
                    <?php foreach ($nama_region as $key => $val) {
                      $region = $val['region'];
                      $dta1 = mysqli_query($conn, "SELECT sum($sbl) as bgtsdbl FROM db_produksi_budget_bulanan where 
tahun='$thn1' and " . esum($region) . " and ket='Sensus' and id_detail='PRST' ");
                      while ($d1 = mysqli_fetch_array($dta1)) {
                        $bgtsdbl = $d1['bgtsdbl'];
                      }
                      $dta2 = mysqli_query($conn, "SELECT sum($tsdhi) as bgtsdhi FROM db_produksi_budget_harian where 
tahun='$thn1' and periode='$bln1' and " . esum($region) . " and ket='Budget' and id_detail='PRST' ");
                      while ($d2 = mysqli_fetch_array($dta2)) {
                        $bgtsdhi = $d2['bgtsdhi'];
                      }

                      $dta3 = mysqli_query($conn, "SELECT sum($sbl) as aktsdbl FROM db_produksi_aktual_bulanan where 
tahun='$thn1' and " . esum($region) . " and ket='Aktual' and id_detail='PRDT' ");
                      while ($d3 = mysqli_fetch_array($dta3)) {
                        $aktsdbl = $d3['aktsdbl'];
                      }
                      $dta4 = mysqli_query($conn, "SELECT sum($tsdhi) as aktsdhi FROM db_produksi_aktual_harian where 
tahun='$thn1' and periode='$bln1' and " . esum($region) . " and ket='Aktual' and id_detail='PRDT' ");
                      while ($d4 = mysqli_fetch_array($dta4)) {
                        $aktsdhi = $d4['aktsdhi'];
                      }
                    ?>
                      <td class="td" style="text-align:right"><?php echo number_format((($aktsdbl + $aktsdhi) / ($bgtsdbl + $bgtsdhi)) * 100, 2) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center">7</td>
                    <td class="td" colspan="2">Growth Produksi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Bi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">%</td>
                    <?php foreach ($nama_region as $key => $val) {
                      $region = $val['region'];
                      $dta1 = mysqli_query($conn, "SELECT sum($sbl) as aktlsdbl FROM db_produksi_aktual_bulanan where 
tahun='$thn2' and " . esum($region) . " and ket='Aktual' and id_detail='PRDT' ");
                      while ($d1 = mysqli_fetch_array($dta1)) {
                        $aktlsdbl = $d1['aktlsdbl'];
                      }
                      $dta2 = mysqli_query($conn, "SELECT sum($tsdhi) as aktlsdhi FROM db_produksi_aktual_harian where 
tahun='$thn2' and periode='$bln1' and " . esum($region) . " and ket='Aktual' and id_detail='PRDT' ");
                      while ($d2 = mysqli_fetch_array($dta2)) {
                        $aktlsdhi = $d2['aktlsdhi'];
                      }

                      $dta3 = mysqli_query($conn, "SELECT sum($sbl) as aktisdbl FROM db_produksi_aktual_bulanan where 
tahun='$thn1' and " . esum($region) . " and ket='Aktual' and id_detail='PRDT' ");
                      while ($d3 = mysqli_fetch_array($dta3)) {
                        $aktisdbl = $d3['aktisdbl'];
                      }
                      $dta4 = mysqli_query($conn, "SELECT sum($tsdhi) as aktisdhi FROM db_produksi_aktual_harian where 
tahun='$thn1' and periode='$bln1' and " . esum($region) . " and ket='Aktual' and id_detail='PRDT' ");
                      while ($d4 = mysqli_fetch_array($dta4)) {
                        $aktisdhi = $d4['aktisdhi'];
                      }
                    ?>
                      <td class="td" style="text-align:right"><?php echo number_format((($aktisdbl + $aktisdhi) / ($aktlsdbl + $aktlsdhi)) * 100, 2) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center">8</td>
                    <td class="td" colspan="2">BJR Sensus</td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Bi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Kg/Jjg</td>
                    <?php foreach ($nama_region as $key => $val) {
                      $region = $val['region'];
                      $dta1 = mysqli_query($conn, "SELECT sum($sbl) as jjgsdbl FROM db_produksi_budget_bulanan where 
tahun='$thn1' and " . esum($region) . " and ket='Sensus' and id_detail='PRSJ' ");
                      while ($d1 = mysqli_fetch_array($dta1)) {
                        $jjgsdbl = $d1['jjgsdbl'];
                      }
                      $dta2 = mysqli_query($conn, "SELECT sum($tsdhi) as jjgsdhi FROM db_produksi_budget_harian where 
tahun='$thn1' and periode='$bln1' and " . esum($region) . " and ket='Sensus' and id_detail='PRSJ' ");
                      while ($d2 = mysqli_fetch_array($dta2)) {
                        $jjgsdhi = $d2['jjgsdhi'];
                      }

                      $dta3 = mysqli_query($conn, "SELECT sum($sbl) as tonsdbl FROM db_produksi_budget_bulanan where 
tahun='$thn1' and " . esum($region) . " and ket='Sensus' and id_detail='PRST' ");
                      while ($d3 = mysqli_fetch_array($dta3)) {
                        $tonsdbl = $d3['tonsdbl'];
                      }
                      $dta4 = mysqli_query($conn, "SELECT sum($tsdhi) as tonsdhi FROM db_produksi_budget_harian where 
tahun='$thn1' and periode='$bln1' and " . esum($region) . " and ket='Sensus' and id_detail='PRST' ");
                      while ($d4 = mysqli_fetch_array($dta4)) {
                        $tonsdhi = $d4['tonsdhi'];
                      }  ?>
                      <td class="td" style="text-align:right"><?php echo number_format((($tonsdbl + $tonsdhi) / ($jjgsdbl + $jjgsdhi)) * 1000, 2) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2">BJR Aktual</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Minggu Lalu</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Kg/Jjg</td>
                    <?php foreach ($nama_region as $key => $val) {
                      $region = $val['region'];
                      $dta1 = mysqli_query($conn, "SELECT sum($sum_mg_lalu) as jjg FROM db_panen where 
tahun='$thn1' and " . esum($region) . " and ket='Aktual' and id_detail='JJKR' ");
                      while ($d1 = mysqli_fetch_array($dta1)) {
                        $jjg = $d1['jjg'];
                      }
                      $dta2 = mysqli_query($conn, "SELECT sum($sum_mg_lalu) as ton FROM db_produksi_aktual_harian where 
tahun='$thn1' and periode='$bln1' and " . esum($region) . " and ket='Aktual' and id_detail='PRDT' ");
                      while ($d2 = mysqli_fetch_array($dta2)) {
                        $ton = $d2['ton'];
                      }  ?>
                      <td class="td" style="text-align:right"><?php echo number_format(($ton / $jjg) * 1000, 2) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">Minggu Ini</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Kg/Jjg</td>
                    <?php foreach ($nama_region as $key => $val) {
                      $region = $val['region'];
                      $dta1 = mysqli_query($conn, "SELECT sum($sum_mg_ini) as jjg FROM db_panen where 
tahun='$thn1' and " . esum($region) . " and ket='Aktual' and id_detail='JJKR' ");
                      while ($d1 = mysqli_fetch_array($dta1)) {
                        $jjg = $d1['jjg'];
                      }
                      $dta2 = mysqli_query($conn, "SELECT sum($sum_mg_ini) as ton FROM db_produksi_aktual_harian where 
tahun='$thn1' and periode='$bln1' and " . esum($region) . " and ket='Aktual' and id_detail='PRDT' ");
                      while ($d2 = mysqli_fetch_array($dta2)) {
                        $ton = $d2['ton'];
                      }  ?>
                      <td class="td" style="text-align:right"><?php echo number_format(($ton / $jjg) * 1000, 2) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Bi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Kg/Jjg</td>
                    <?php foreach ($nama_region as $key => $val) {
                      $region = $val['region'];
                      $dta1 = mysqli_query($conn, "SELECT sum($sbl) as jkrsdbl FROM db_panen_bln where 
tahun='$thn1' and " . esum($region) . " and ket='Aktual' and id_detail='JJKR' ");
                      while ($d1 = mysqli_fetch_array($dta1)) {
                        $jkrsdbl = $d1['jkrsdbl'];
                      }
                      $dta2 = mysqli_query($conn, "SELECT sum($tsdhi) as jkrsdhi FROM db_panen where 
tahun='$thn1' and periode='$bln1' and " . esum($region) . " and ket='Aktual' and id_detail='JJKR' ");
                      while ($d2 = mysqli_fetch_array($dta2)) {
                        $jkrsdhi = $d2['jkrsdhi'];
                      }

                      $dta3 = mysqli_query($conn, "SELECT sum($sbl) as aktsdbl FROM db_produksi_aktual_bulanan where 
tahun='$thn1' and " . esum($region) . " and ket='Aktual' and id_detail='PRDT' ");
                      while ($d3 = mysqli_fetch_array($dta3)) {
                        $aktsdbl = $d3['aktsdbl'];
                      }
                      $dta4 = mysqli_query($conn, "SELECT sum($tsdhi) as aktsdhi FROM db_produksi_aktual_harian where 
tahun='$thn1' and periode='$bln1' and " . esum($region) . " and ket='Aktual' and id_detail='PRDT' ");
                      while ($d4 = mysqli_fetch_array($dta4)) {
                        $aktsdhi = $d4['aktsdhi'];
                      }
                    ?>
                      <td class="td" style="text-align:right"><?php echo number_format((($aktsdbl + $aktsdhi) / ($jkrsdbl + $jkrsdhi)) * 100, 2) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2">- BJR Act vs Sensus</td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Bi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">%</td>
                    <td class="td"></td>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center">9</td>
                    <td class="td" colspan="2">Pusingan >9 Hari</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Hi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Ha</td>
                    <?php foreach ($nama_region as $key => $val) {
                      $region = $val['region'];
                      $dta1 = mysqli_query($conn, "SELECT sum($ptg1) as hi FROM db_panen where 
tahun='$thn1' and periode='$bln1' and " . esum($region) . " and ket='Aktual' and id_detail='PUS9' ");
                      while ($d1 = mysqli_fetch_array($dta1)) {
                        $pushi = $d1['hi'];
                      } ?>
                      <td class="td" style="text-align:right"><?php echo number_format($pushi, 0) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center">10</td>
                    <td class="td" colspan="2">Hancak Tidak Tuntas</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Hi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Ha</td>
                    <?php foreach ($nama_region as $key => $val) {
                      $region = $val['region'];
                      $dta1 = mysqli_query($conn, "SELECT sum($ptg1) as hi FROM db_panen where 
tahun='$thn1' and periode='$bln1' and " . esum($region) . " and ket='Aktual' and id_detail='HTKS' ");
                      while ($d1 = mysqli_fetch_array($dta1)) {
                        $hckhi = $d1['hi'];
                      } ?>
                      <td class="td" style="text-align:right"><?php echo number_format($hckhi, 0) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center">11</td>
                    <td class="td" colspan="2">Restan</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Hi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Ton</td>
                    <?php foreach ($nama_region as $key => $val) {
                      $region = $val['region'];
                      $dta1 = mysqli_query($conn, "SELECT sum($ptg1) as hi FROM db_panen where 
tahun='$thn1' and periode='$bln1' and " . esum($region) . " and ket='Aktual' and id_detail='RSTN' ");
                      while ($d1 = mysqli_fetch_array($dta1)) {
                        $rsthi = $d1['hi'];
                      } ?>
                      <td class="td" style="text-align:right"><?php echo number_format($rsthi, 0) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center">12</td>
                    <td class="td" colspan="2">Ripeness</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Minggu Lalu</td>
                    <td class="td" style="vertical-align:middle;text-align:center">%</td>
                    <td class="td"></td>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">Minggu Ini</td>
                    <td class="td" style="vertical-align:middle;text-align:center">%</td>
                    <td class="td"></td>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Hi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">%</td>
                    <?php foreach ($nama_region as $key => $val) {
                      $region = $val['region'];
                      $t1 = mysqli_query($conn, "SELECT sum($tsdhi) as shi FROM 
db_mutubuah where tahun='$thn1' and periode='$bln1' and " . mbsum($region) . " and ket='Aktual' and id_detail='RPNS' ");
                      while ($pt1 = mysqli_fetch_array($t1)) {
                        $nshi = $pt1['shi'];
                      }
                      $jshi = 0;
                      for ($ns = 1; $ns <= $w0; $ns++) {
                        $tgl = 'tgl' . $ns;
                        $bfr0 = mysqli_query($conn, "SELECT sum($tgl) as tgl FROM db_mutubuah WHERE tahun='$thn1' and periode='$bln1' and " . mbsum($region) . " and ket='Aktual' and id_detail='RPNS' ");
                        while ($bfr = mysqli_fetch_array($bfr0)) {
                          $n0 = $bfr['tgl'];
                          if ($bfr['tgl'] == 0) {
                            $jshi = $jshi;
                          } else {
                            $jshi++;
                          }
                        }
                      }
                      if ($nshi == 0 or $jshi == 0) {
                        $shi = 0;
                      } else {
                        $shi = $nshi / $jshi;
                      } ?>
                      <td class="td" style="text-align:right"><?php echo number_format($shi, 2) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Bi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">%</td>
                    <?php foreach ($nama_region as $key => $val) {
                      $region = $val['region'];
                      $t1 = mysqli_query($conn, "SELECT sum($tsdhi) as shi FROM 
db_mutubuah where tahun='$thn1' and periode='$bln1' and " . mbsum($region) . " and ket='Aktual' and id_detail='RPNS' ");
                      while ($pt1 = mysqli_fetch_array($t1)) {
                        $nshi = $pt1['shi'];
                      }
                      $jshi = 0;
                      for ($ns = 1; $ns <= $w0; $ns++) {
                        $tgl = 'tgl' . $ns;
                        $bfr0 = mysqli_query($conn, "SELECT sum($tgl) as tgl FROM db_mutubuah WHERE tahun='$thn1' and periode='$bln1' and " . mbsum($region) . " and ket='Aktual' and id_detail='RPNS' ");
                        while ($bfr = mysqli_fetch_array($bfr0)) {
                          $n0 = $bfr['tgl'];
                          if ($bfr['tgl'] == 0) {
                            $jshi = $jshi;
                          } else {
                            $jshi++;
                          }
                        }
                      }
                      if ($nshi == 0 or $jshi == 0) {
                        $shi = 0;
                      } else {
                        $shi = $nshi / $jshi;
                      }

                      $bfr1 = mysqli_query($conn, "SELECT sum($sbl) as sbl  FROM db_mutubuah_bln WHERE tahun='$thn1' and " . mbsum($region) . " and ket='Aktual' and id_detail='RPNS' ");
                      while ($bfr2 = mysqli_fetch_array($bfr1)) {
                        if ($bfr2['sbl'] == 0) {
                          $sbl = 0;
                        } else {
                          $sbl = $bfr2['sbl'];
                        }
                      }
                      if ($sbl == 0 or $shi == 0) {
                        $sbi = 0;
                      } else {
                        $sbi = ($sbl + $shi) / $bln1;
                      } ?>
                      <td class="td" style="text-align:right"><?php echo number_format($sbi, 2) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center">13</td>
                    <td class="td" colspan="2">Kontaminasi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Minggu Lalu</td>
                    <td class="td" style="vertical-align:middle;text-align:center">%</td>
                    <td class="td"></td>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">Minggu Ini</td>
                    <td class="td" style="vertical-align:middle;text-align:center">%</td>
                    <td class="td"></td>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Hi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">%</td>
                    <?php foreach ($nama_region as $key => $val) {
                      $region = $val['region'];
                      $t1 = mysqli_query($conn, "SELECT sum($tsdhi) as shi FROM 
db_mutubuah where tahun='$thn1' and periode='$bln1' and " . mbsum($region) . " and ket='Aktual' and id_detail='KONT' ");
                      while ($pt1 = mysqli_fetch_array($t1)) {
                        $nshi = $pt1['shi'];
                      }
                      $jshi = 0;
                      for ($ns = 1; $ns <= $w0; $ns++) {
                        $tgl = 'tgl' . $ns;
                        $bfr0 = mysqli_query($conn, "SELECT sum($tgl) as tgl FROM db_mutubuah WHERE tahun='$thn1' and 
periode='$bln1' and " . mbsum($region) . " and ket='Aktual' and id_detail='KONT' ");
                        while ($bfr = mysqli_fetch_array($bfr0)) {
                          $n0 = $bfr['tgl'];
                          if ($bfr['tgl'] == 0) {
                            $jshi = $jshi;
                          } else {
                            $jshi++;
                          }
                        }
                      }
                      if ($nshi == 0 or $jshi == 0) {
                        $shi = 0;
                      } else {
                        $shi = $nshi / $jshi;
                      } ?>
                      <td class="td" style="text-align:right"><?php echo number_format($shi, 2) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Bi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">%</td>
                    <?php foreach ($nama_region as $key => $val) {
                      $region = $val['region'];
                      $t1 = mysqli_query($conn, "SELECT sum($tsdhi) as shi FROM 
db_mutubuah where tahun='$thn1' and periode='$bln1' and " . mbsum($region) . " and ket='Aktual' and id_detail='KONT' ");
                      while ($pt1 = mysqli_fetch_array($t1)) {
                        $nshi = $pt1['shi'];
                      }
                      $jshi = 0;
                      for ($ns = 1; $ns <= $w0; $ns++) {
                        $tgl = 'tgl' . $ns;
                        $bfr0 = mysqli_query($conn, "SELECT sum($tgl) as tgl FROM db_mutubuah WHERE tahun='$thn1' and 
periode='$bln1' and " . mbsum($region) . " and ket='Aktual' and id_detail='KONT' ");
                        while ($bfr = mysqli_fetch_array($bfr0)) {
                          $n0 = $bfr['tgl'];
                          if ($bfr['tgl'] == 0) {
                            $jshi = $jshi;
                          } else {
                            $jshi++;
                          }
                        }
                      }
                      if ($nshi == 0 or $jshi == 0) {
                        $shi = 0;
                      } else {
                        $shi = $nshi / $jshi;
                      }

                      $bfr1 = mysqli_query($conn, "SELECT sum($sbl) as sbl  FROM db_mutubuah_bln WHERE tahun='$thn1' 
and " . mbsum($region) . " and ket='Aktual' and id_detail='KONT' ");
                      while ($bfr2 = mysqli_fetch_array($bfr1)) {
                        if ($bfr2['sbl'] == 0) {
                          $sbl = 0;
                        } else {
                          $sbl = $bfr2['sbl'];
                        }
                      }
                      if ($sbl == 0 or $shi == 0) {
                        $sbi = 0;
                      } else {
                        $sbi = ($sbl + $shi) / $bln1;
                      } ?>
                      <td class="td" style="text-align:right"><?php echo number_format($sbi, 2) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" height="23" style="vertical-align:middle;text-align:center">14</td>
                    <td class="td" colspan="2">Harvesting Quality</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Bi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Score</td>
                    <td class="td"></td>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Bi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Score</td>
                    <td class="td"></td>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center">15</td>
                    <td class="td" colspan="2">% Losses (Netto)</td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Bi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">%</td>
                    <td class="td"></td>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2">Cluster Level Divisi </td>
                    <td class="td" style="vertical-align:middle;text-align:center">
                      < 0.5 %</td>
                    <td class="td" style="vertical-align:middle;text-align:center">∑ Div</td>
                    <td class="td"></td>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">0.5 - 1 %</td>
                    <td class="td" style="vertical-align:middle;text-align:center">∑ Div</td>
                    <td class="td"></td>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">1 - 2 %</td>
                    <td class="td" style="vertical-align:middle;text-align:center">∑ Div</td>
                    <td class="td"></td>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">> 2 %</td>
                    <td class="td" style="vertical-align:middle;text-align:center">∑ Div</td>
                    <td class="td"></td>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center">16</td>
                    <td class="td">Areal belum di Panen</td>
                    <td class="td">- Areal Klaim</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Minggu Lalu</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Ha</td>
                    <td class="td"></td>
                  <tr>
                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td"></td>
                    <td class="td"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">Minggu Ini</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Ha</td>
                    <td class="td"></td>
                  <tr>

                    <td class="td"></td>
                    <td class="td"></td>
                    <td class="td">- Areal Banjir</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Minggu Lalu</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Ha</td>
                    <td class="td"></td>
                  <tr>
                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td"></td>
                    <td class="td"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">Minggu Ini</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Ha</td>
                    <td></td>
                  <tr>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

      </div>
    </div>
    </div>
    </div>
  </section>

  <script type="text/javascript" src="link/jquery.min.js"></script>
  <script type="text/javascript">
    $(document).ready(function() {

      //var oTable = $('#example').dataTable( {
      //	"sScrollY": "660px",
      //	"bPaginate": false,
      //	"sScrollX": "90%", 
      //	"bScrollCollapse": true,
      //	"bFilter": false,"bSort": false,"bInfo": false } );	
      //new FixedColumns( oTable );	
      //---------------------------------------------------
      $(window).bind("load", function() {
        ol_rsm();
      });
      //---------------------------------------------------		
      function ol_rsm() {
        var pu = $("#pu").val();
        var pi = document.getElementById("pi").value;
        var pl = document.getElementById("pl").value;
        $.ajax({
          type: 'get',
          url: 'link/resume_link.php',
          data: 'pu=' + pu + '&pi=' + pi + '&pl=' + pl + '&rsm_link=1',
          success: function(data) {
            $('.tbel-rsm-show').html(data);
          }
        });

      };

      //---------------------------------------------------		
      $("#ganti").change(function() {
        ol_rsm();
      });
      //---------------------------------------------------	
      $("#pi").change(function() {
        document.getElementById('pl2').disabled = false;
        var t = $(this).val();
        thn = t.substr(0, 4);
        bln = t.substr(5, 2);
        tgl = t.substr(8, 2) - 1;
        if (tgl == 0) {
          tgl = '01';
        } else {
          if (tgl <= 9) {
            tgl = '0' + tgl;
          } else {
            tgl = tgl;
          }
        }

        $("#pl2").val(thn + '-' + bln + '-' + tgl);
        $("#pl").val(thn + '-' + bln + '-' + tgl);
        $("#pu").val(document.getElementById('pu').val())
      });
      //--------------------------------------------------------
      $("#pl2").change(function() {
        var t = $(this).val();
        $("#pl").val(t);
      });
      //--------------------------------------------------------	
    });
    //---------------------------------------------------
  </script>