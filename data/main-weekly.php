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
$bln1 = (int)date('m', strtotime($pi));
if ($bln1 == 1) {
	$bln2 = 12;
} else {
	$bln2 = (int)date('m', strtotime($pi))-1;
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
                  <?php
                  $dta_produksi_bln = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_bulanan where 
                   tahun='$thn2' and  ket='Aktual' and id_detail='PRDT' ");
                  $dta_produksi_hr = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$thn2' and periode='$bln1' and ket='Aktual' and id_detail='PRDT' ");

                  $dta_aktual_bln = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_bulanan where tahun='$thn1' and ket='Aktual' and id_detail='PRDT' ");
                  $dta_aktual_hr = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='PRDT' ");

                  $dta_budget_bln = mysqli_query($conn, "SELECT * FROM db_produksi_budget_bulanan where tahun='$thn1' and ket='Budget' and id_detail='PRDT' ");
                  $dta_budget_hr = mysqli_query($conn, "SELECT * FROM db_produksi_budget_harian where 
                  tahun='$thn1' and periode='$bln1' and ket='Budget' and id_detail='PRDT' ");

                  $dta_sensus_bln = mysqli_query($conn, "SELECT * FROM db_produksi_budget_bulanan where tahun='$thn1' and ket='Sensus' and id_detail='PRST' ");
                  $dta_sensus_hr = mysqli_query($conn, "SELECT * FROM db_produksi_budget_harian where 
                  tahun='$thn1' and periode='$bln1' and ket='Sensus' and id_detail='PRST' ");

                  $dta_budget_hr_prst = mysqli_query($conn, "SELECT * FROM db_produksi_budget_harian where tahun='$thn1' and periode='$bln1'  and ket='Budget' and id_detail='PRST' ");

                  $dta_bjr_sensus_bln = mysqli_query($conn, "SELECT * FROM db_produksi_budget_bulanan where tahun='$thn1' and ket='Sensus' and id_detail='PRSJ' ");
                  $dta_bjr_sensus_hr = mysqli_query($conn, "SELECT * FROM db_produksi_budget_harian where 
                  tahun='$thn1' and periode='$bln1' and ket='Sensus' and id_detail='PRSJ' ");

                  $aktual_panen_bln = mysqli_query($conn, "SELECT * FROM db_panen_bln where tahun='$thn1' and ket='Aktual' and id_detail='JJKR' ");
                  $aktual_panen_hr = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='JJKR' ");

                  $dta_pusingan = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='PUS9' ");
                  $dta_hancak = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='HTKS' ");
                  $dta_restan = mysqli_query($conn, "SELECT * FROM db_panen where 
                  tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='RSTN' ");
                  $t1 = mysqli_query($conn, "SELECT * FROM db_mutubuah where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='RPNS' ");
                  $bfr1 = mysqli_query($conn, "SELECT *  FROM db_mutubuah_bln WHERE tahun='$thn1' and ket='Aktual' and id_detail='RPNS' ");
                  $t2 = mysqli_query($conn, "SELECT * FROM db_mutubuah where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='KONT' ");
                  $bfr2 = mysqli_query($conn, "SELECT *  FROM db_mutubuah_bln WHERE tahun='$thn1' and ket='Aktual' and id_detail='KONT' ");

                  $produksi = [];
                  $budget = [];
                  $sensus = [];
                  $aktual = [];
                  $penc_budget = [];
                  $penc_sensus = [];
                  $growth = [];
                  $bjr_sensus = [];
                  $bjr_aktual = [];
                  $pusingan = [];
                  $hancak = [];
                  $restan = [];
                  $ripenes = [];
                  $kontaminasi = [];
                  foreach ($nama_region as $key => $val) {
                    $region = $val['region'];

                    $produksi_sthn = get_sum_setahun($dta_produksi_bln, $region);
                    $produksi_sdbl = get_sum_sbi($bln1, $dta_produksi_bln, $region);
                    $produksi_sdhi = get_sum_tsdhi($w0, $dta_produksi_hr, $region);
                    $produksi[$key] = ['produksi_sthn' => $produksi_sthn, 'produksi_sdbl' => $produksi_sdbl, 'produksi_sdhi' => $produksi_sdhi];

                    $bgt_sthn = get_sum_setahun($dta_budget_bln, $region);
                    $bgt_sdbl = get_sum_sbi($bln1, $dta_budget_bln, $region);
                    $bgt_sdhi = get_sum_tsdhi($w0, $dta_budget_hr, $region);
                    $bgt_sdhi_psrt = get_sum_tsdhi($w0, $dta_budget_hr_prst, $region);
                    $bgt_sdbl_psrt = get_sum_sbi($bln1, $dta_sensus_bln, $region);
                    $budget[$key] = ['bgt_sthn' => $bgt_sthn, 'bgt_sdbl' => $bgt_sdbl, 'bgt_sdhi' => $bgt_sdhi];

                    $sensus_sthn = get_sum_setahun($dta_sensus_bln, $region);
                    $sensus_sdbl = get_sum_sbi($bln1, $dta_sensus_bln, $region);
                    $sensus_sdhi = get_sum_tsdhi($w0, $dta_sensus_hr, $region);
                    $sensus[$key] = ['sensus_sthn' => $sensus_sthn, 'sensus_sdbl' => $sensus_sdbl, 'sensus_sdhi' => $sensus_sdhi];


                    $aktual_sdbl = get_sum_sbi($bln1, $dta_aktual_bln, $region);
                    $aktual_hi = get_sum_hi($ptg1, $dta_aktual_hr, $region);
                    $aktual_sdhi = get_sum_tsdhi($w0, $dta_aktual_hr, $region);
                    $aktual[$key] = ['aktual_hi' => $aktual_hi, 'aktual_sdhi' => $aktual_sdhi, 'aktual_sdbl' => $aktual_sdbl];

                    $penc_budget[$key] = ['penc_bgt_sdhi' => $bgt_sdhi, 'penc_bgt_sdbl' => $bgt_sdbl, 'penc_aktual_sdhi' => $aktual_sdhi, 'penc_aktual_sdbl' => $aktual_sdbl];

                    $penc_sensus[$key] = ['penc_sensus_sdhi' => $sensus_sdhi, 'penc_sensus_sdbl_psrt' => $bgt_sdbl_psrt, 'penc_sensus_sdhi_psrt' => $bgt_sdhi_psrt, 'penc_aktual_sdhi' => $aktual_sdhi, 'penc_aktual_sdbl' => $aktual_sdbl];

                    $growth[$key] = ['growth_aktual_sdbl2' => $produksi_sdbl, 'growth_aktual_sdhi2' => $produksi_sdhi, 'growth_aktual_sdbl' => $aktual_sdbl, 'growth_aktual_sdhi' => $aktual_sdhi];


                    $bjr_sensus_sdbl = get_sum_sbi($bln1, $dta_bjr_sensus_bln, $region);
                    $bjr_sensus_sdhi = get_sum_tsdhi($w0, $dta_bjr_sensus_hr, $region);

                    $bjr_sensus[$key] = ['bjr_sensus_sdbl' => $bjr_sensus_sdbl, 'bjr_sensus_sdhi' => $bjr_sensus_sdhi, 'sensus_sdbl' => $sensus_sdbl, 'sensus_sdhi' => $sensus_sdhi];

                    $bjr_aktual_sdbl = get_sum_sbi($bln1, $aktual_panen_bln, $region);
                    $bjr_aktual_sdhi = get_sum_tsdhi($w0, $aktual_panen_hr, $region);

                    $bjr_aktual[$key] = ['bjr_aktual_sdbl' => $bjr_aktual_sdbl, 'bjr_aktual_sdhi' => $bjr_aktual_sdhi, 'aktual_sdbl' => $aktual_sdbl, 'aktual_sdhi' => $aktual_sdhi];

                    $pusingan_hi = get_sum_hi($ptg1, $dta_pusingan, $region);
                    $pusingan[$key] = ['pusingan_hi' => $pusingan_hi];
                    $hancak_hi = get_sum_hi($ptg1, $dta_hancak, $region);
                    $hancak[$key] = ['hancak_hi' => $hancak_hi];
                    $restan_hi = get_sum_hi($ptg1, $dta_restan, $region);
                    $restan[$key] = ['restan_hi' => $restan_hi];



                    // RIPENES
                    $nshi = get_mbsum_tsdhi($w0, $t1, $region);
                    $sbl = get_mbsum_sbi($bln1, $bfr1, $region);
                    $jshi = 0;
                    for ($ns = 1; $ns <= $w0; $ns++) {
                      $tgl = 'tgl' . $ns;
                      $long = $t1->num_rows - 1;
                      $prhi = 0;
                      foreach ($t1 as $kk => $pt1) {
                        if ($pt1['estate'] == $region) {
                          $prhi += $pt1[$tgl];
                        }
                        if ($kk == $long) {
                          $tgl_hi = $prhi;
                        }
                      }

                      if ($tgl_hi == 0) {
                        $jshi = $jshi;
                      } else {
                        $jshi++;
                      }
                    }
                    if ($nshi == 0 or $jshi == 0) {
                      $shi = 0;
                    } else {
                      $shi = $nshi / $jshi;
                    }
                    if ($sbl == 0 or $shi == 0) {
                      $sbi = 0;
                    } else {
                      $sbi = ($sbl + $shi) / $bln1;
                    }
                    $ripenes[$key] = ['shi' => $shi, 'sbi' => $sbi];

                    // KONTAMINASI
                    $nshi2 = get_mbsum_tsdhi($w0, $t2, $region);
                    $sbl2 = get_mbsum_sbi($bln1, $bfr2, $region);
                    $jshi = 0;
                    for ($ns = 1; $ns <= $w0; $ns++) {
                      $tgl = 'tgl' . $ns;
                      $long = $t2->num_rows - 1;
                      $prhi = 0;
                      foreach ($t2 as $kk => $pt1) {
                        if ($pt1['estate'] == $region) {
                          $prhi += $pt1[$tgl];
                        }
                        if ($kk == $long) {
                          $tgl_hi = $prhi;
                        }
                      }

                      if ($tgl_hi == 0) {
                        $jshi = $jshi;
                      } else {
                        $jshi++;
                      }
                    }
                    if ($nshi2 == 0 or $jshi == 0) {
                      $shi = 0;
                    } else {
                      $shi = $nshi2 / $jshi;
                    }
                    if ($sbl2 == 0 or $shi == 0) {
                      $sbi = 0;
                    } else {
                      $sbi = ($sbl2 + $shi) / $bln1;
                    }
                    $kontaminasi[$key] = ['shi' => $shi, 'sbi' => $sbi];
                  }
                  // var_dump('bjr_sensus_sdbl =>' . $bjr_sensus_sdbl, 'bjr_sensus_sdhi =>' . $bjr_sensus_sdhi, 'sensus_sdbl => ' . $sensus_sdbl, 'sensus_sdhi =>' . $sensus_sdhi)

                  ?>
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
                    <?php foreach ($produksi as $key => $val) {
                    ?>
                      <td class="td" style="text-align:right"><?php echo number_format($val['produksi_sthn'], 0) ?></td>
                    <?php } ?>
                  <tr>
                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Hi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Ton</td>
                    <?php foreach ($produksi as $key => $val) {
                    ?>
                      <td class="td" style="text-align:right"><?php echo number_format($val['produksi_sdhi'], 0) ?></td>
                    <?php } ?>
                  <tr>
                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Bi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Ton</td>
                    <?php foreach ($produksi as $key => $val) {
                    ?>
                      <td class="td" style="text-align:right"><?php echo number_format($val['produksi_sdhi'] + $val['produksi_sdbl'], 0) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center">2</td>
                    <td class="td" colspan="2">Budget <?php echo $thn1 ?></td>
                    <td class="td" style="vertical-align:middle;text-align:center">Setahun</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Ton</td>
                    <?php foreach ($budget as $key => $val) {

                    ?>
                      <td class="td" style="text-align:right"><?php echo number_format($val['bgt_sthn'], 0) ?></td>
                    <?php } ?>
                  <tr>
                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Hi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Ton</td>

                    <?php foreach ($budget as $key => $val) {
                    ?>
                      <td class="td" style="text-align:right"><?php echo number_format($val['bgt_sdhi'], 0) ?></td>
                    <?php } ?>
                  <tr>
                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Bi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Ton</td>
                    <?php foreach ($budget as $key => $val) {
                    ?>
                      <td class="td" style="text-align:right"><?php echo number_format($val['bgt_sdhi'] + $val['bgt_sdbl'], 0) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center">3</td>
                    <td class="td" colspan="2">Sensus <?php echo $thn1 ?></td>
                    <td class="td" style="vertical-align:middle;text-align:center">Setahun</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Ton</td>
                    <?php foreach ($sensus as $key => $val) {
                    ?>
                      <td class="td" style="text-align:right"><?php echo number_format($val['sensus_sthn'], 0) ?></td>
                    <?php } ?>
                  <tr>
                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Hi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Ton</td>
                    <?php foreach ($sensus as $key => $val) {
                    ?>
                      <td class="td" style="text-align:right"><?php echo number_format($val['sensus_sdhi'], 0) ?></td>
                    <?php } ?>
                  <tr>
                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Bi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Ton</td>
                    <?php foreach ($sensus as $key => $val) {
                    ?>
                      <td class="td" style="text-align:right"><?php echo number_format($val['sensus_sdhi'] + $val['sensus_sdbl'], 0) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center">4</td>
                    <td class="td" colspan="2">Aktual <?php echo $thn1 ?></td>
                    <td class="td" style="vertical-align:middle;text-align:center">Hi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Ton</td>
                    <?php foreach ($aktual as $key => $val) {
                    ?>
                      <td class="td" style="text-align:right"><?php echo number_format($aktual['aktual_hi'], 0) ?></td>
                    <?php } ?>
                  <tr>
                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Hi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Ton</td>
                    <?php foreach ($aktual as $key => $val) {
                    ?>
                      <td class="td" style="text-align:right"><?php echo number_format($val['aktual_sdhi'], 0) ?></td>
                    <?php } ?>
                  <tr>
                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Bi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Ton</td>
                    <?php foreach ($aktual as $key => $val) {
                    ?>
                      <td class="td" style="text-align:right"><?php echo number_format($val['aktual_sdhi'] + $val['aktual_sdbl'], 0) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center">5</td>
                    <td class="td" colspan="2">Pencapaian Budget</td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Hi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">%</td>
                    <?php foreach ($penc_budget as $key => $val) {
                    ?>
                      <td class="td" style="text-align:right"><?php echo number_format(($val['penc_aktual_sdhi'] / $val['penc_bgt_sdhi']) * 100, 2) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Bi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">%</td>
                    <?php foreach ($penc_budget as $key => $val) {
                    ?>
                      <td class="td" style="text-align:right"><?php echo number_format((($val['penc_aktual_sdbl'] + $val['penc_aktual_sdhi']) / ($val['penc_bgt_sdbl'] + $val['penc_bgt_sdhi'])) * 100, 2) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center">6</td>
                    <td class="td" colspan="2">Pencapaian Sensus</td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Hi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">%</td>
                    <?php foreach ($penc_sensus as $key => $val) {

                    ?>
                      <td class="td" style="text-align:right"><?php echo number_format(($val['penc_aktual_sdhi'] / $val['penc_sensus_sdhi']) * 100, 2) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Bi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">%</td>
                    <?php foreach ($penc_sensus as $key => $val) {
                    ?>
                      <td class="td" style="text-align:right"><?php echo number_format((($val['penc_aktual_sdbl'] + $val['penc_aktual_sdhi']) / ($val['penc_sensus_sdbl_psrt']  + $val['penc_sensus_sdhi_psrt'])) * 100, 2) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center">7</td>
                    <td class="td" colspan="2">Growth Produksi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Bi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">%</td>
                    <?php foreach ($growth as $key => $val) {

                    ?>
                      <td class="td" style="text-align:right"><?php echo number_format((($val['growth_aktual_sdbl'] + $val['growth_aktual_sdhi']) / ($val['growth_aktual_sdbl2'] + $val['growth_aktual_sdhi2'])) * 100, 2) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center">8</td>
                    <td class="td" colspan="2">BJR Sensus</td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Bi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Kg/Jjg</td>
                    <?php foreach ($bjr_sensus as $key => $val) {
                      $bjr_sensus[$key] = ['bjr_sensus_sdbl' => $bjr_sensus_sdbl, 'bjr_sensus_sdhi' => $bjr_sensus_sdhi, 'sensus_sdbl' => $sensus_sdbl, 'sensus_sdhi' => $sensus_sdhi];
                    ?>
                      <td class="td" style="text-align:right"><?php echo number_format((($val['sensus_sdbl'] + $val['sensus_sdhi']) / ($val['bjr_sensus_sdbl'] + $val['bjr_sensus_sdhi'])) * 1000, 2) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2">BJR Aktual</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Minggu Lalu</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Kg/Jjg</td>
                    <?php foreach ($nama_region as $key => $val) {
                      //                       $region = $val['region'];
                      //                       $dta1 = mysqli_query($conn, "SELECT sum($sum_mg_lalu) as jjg FROM db_panen where 
                      // tahun='$thn1' and " . esum($region) . " and ket='Aktual' and id_detail='JJKR' ");
                      //                       while ($d1 = mysqli_fetch_array($dta1)) {
                      //                         $jjg = $d1['jjg'];
                      //                       }
                      //                       $dta2 = mysqli_query($conn, "SELECT sum($sum_mg_lalu) as ton FROM db_produksi_aktual_harian where 
                      // tahun='$thn1' and periode='$bln1' and " . esum($region) . " and ket='Aktual' and id_detail='PRDT' ");
                      //                       while ($d2 = mysqli_fetch_array($dta2)) {
                      //                         $ton = $d2['ton'];
                      //                       }  
                    ?>
                      <td class="td" style="text-align:right"><?php echo number_format(($ton / $jjg) * 1000, 2) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">Minggu Ini</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Kg/Jjg</td>
                    <?php foreach ($nama_region as $key => $val) {
                      //                       $region = $val['region'];
                      //                       $dta1 = mysqli_query($conn, "SELECT sum($sum_mg_ini) as jjg FROM db_panen where 
                      // tahun='$thn1' and " . esum($region) . " and ket='Aktual' and id_detail='JJKR' ");
                      //                       while ($d1 = mysqli_fetch_array($dta1)) {
                      //                         $jjg = $d1['jjg'];
                      //                       }
                      //                       $dta2 = mysqli_query($conn, "SELECT sum($sum_mg_ini) as ton FROM db_produksi_aktual_harian where 
                      // tahun='$thn1' and periode='$bln1' and " . esum($region) . " and ket='Aktual' and id_detail='PRDT' ");
                      //                       while ($d2 = mysqli_fetch_array($dta2)) {
                      //                         $ton = $d2['ton'];
                      //                       }  
                    ?>
                      <td class="td" style="text-align:right"><?php echo number_format(($ton / $jjg) * 1000, 2) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Bi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Kg/Jjg</td>
                    <?php foreach ($bjr_aktual as $key => $val) {

                    ?>
                      <td class="td" style="text-align:right"><?php echo number_format((($val['aktual_sdbl'] + $val['aktual_sdhi']) / ($val['bjr_aktual_sdbl'] + $val['bjr_aktual_sdhi'])) * 100, 2) ?></td>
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
                    <?php foreach ($pusingan as $key => $val) {
                    ?>
                      <td class="td" style="text-align:right"><?php echo number_format($val['pusingan_hi'], 0) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center">10</td>
                    <td class="td" colspan="2">Hancak Tidak Tuntas</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Hi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Ha</td>
                    <?php foreach ($hancak as $key => $val) {
                    ?>
                      <td class="td" style="text-align:right"><?php echo number_format($val['hancak_hi'], 0) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center">11</td>
                    <td class="td" colspan="2">Restan</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Hi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">Ton</td>
                    <?php foreach ($restan as $key => $val) {

                    ?>
                      <td class="td" style="text-align:right"><?php echo number_format($val['restan_hi'], 0) ?></td>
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
                    <?php foreach ($ripenes as $key => $val) {
                    ?>
                      <td class="td" style="text-align:right"><?php echo number_format($val['shi'], 2) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Bi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">%</td>
                    <?php foreach ($ripenes as $key => $val) {
                    ?>
                      <td class="td" style="text-align:right"><?php echo number_format($val['sbi'], 2) ?></td>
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
                    <?php foreach ($kontaminasi as $key => $val) {
                      //                      
                    ?>
                      <td class="td" style="text-align:right"><?php echo number_format($val['shi'], 2) ?></td>
                    <?php } ?>
                  <tr>

                    <td class="td" style="vertical-align:middle;text-align:center"></td>
                    <td class="td" colspan="2"></td>
                    <td class="td" style="vertical-align:middle;text-align:center">sd Bi</td>
                    <td class="td" style="vertical-align:middle;text-align:center">%</td>
                    <?php
                    foreach ($kontaminasi as $key => $val) {
                      //                   
                    ?>
                      <td class="td" style="text-align:right"><?php echo number_format($val['sbi'], 2) ?></td>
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