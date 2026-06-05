<?php if (isset($_GET['c']) == 1) {
  include 'conn.php';
} else {
  include 'index.php';
}
include 'fungsi.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
    </script>  ';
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
?>

<main id="main" class="main">
  <nav class="navbar bg-body-tertiary" style="padding-left :0; margin-left:0;">
    <form class="justify-content-start">
      <?php
      $directoryURI = $_SERVER['REQUEST_URI'];
      $path = parse_url($directoryURI, PHP_URL_PATH);
      $components = explode('/', $path);
      $first_part = $components[3];
      if (
        $first_part == "harvesting1"
      ) {
        $active = 'active';
      }

      $cekmenu = mysqli_query($conn, "SELECT * FROM db_otoritas WHERE fullname='$fullname' and sub1='1D' group by file_link,fullname order by sub1,order1 ");
      if (mysqli_num_rows($cekmenu) > 0) {
        $kb2 = mysqli_query($conn, "SELECT * FROM db_menu WHERE sub1='1D'");
        while ($fn2 = mysqli_fetch_array($kb2)) {
          $link = $fn2['file_link'];
          $url = $link . '?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl;


      ?>
          <!-- <button class="btn btn-outline-success me-2" type="button">Main button</button> -->
          <a href="<?= $url ?>" class="btn btn-outline-primary me-2 mt-2 <?= $first_part == $link ? 'active' : '' ?>" type="button"><?= $fn2['group3']; ?></a>
      <?php }
      } ?>
    </form>
    <?php if (isset($_GET['mn'])) {
    ?>
      <div class="d-flex">
        <!-- <a onclick="window.history.go(-1);" class="btn btn-danger">Back Dashboard</a> -->
        <a href="<?= $dashboardPart . '?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl; ?> " class="btn btn-danger">Back Dashboard</a>
      </div>
    <?php }
    ?>
  </nav>
  <div class="pagetitle">
    <?php
    $nf = str_replace("/daily_report/data/", "", $_SERVER['PHP_SELF']);
    $nf2 = str_replace(".php", "", $nf);
    $sld = mysqli_query($conn, "SELECT * FROM db_menu where file_link='$nf2' ");
    while ($sl = mysqli_fetch_array($sld)) {
      $hrdku = $sl['head'];
    }
    if (isset($_GET['c']) == 1) {
      include 'slide_war_room.php';
      echo ' 
<h1 style="font-family:Bernard MT Condensed; text-align:center">
<button class="btn btn-info" onclick="plus()"><i class="bi bi-zoom-in"></i> +</button>
 ' . $hrdku . '
<button class="btn btn-info" onclick="minus()"><i class="bi bi-zoom-out"></i> --</button> </h1>';
    } else {
      echo '<h1>' . $hrdku . '</h1>';
    } ?>
  </div>

  <?php if (isset($_GET['c']) == 1) {
  } else { ?>
    <div class="row">
      <div class="col-lg-12">
        <!-- Browser Default Validation -->
        <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get">

          <div class="col-md-2">
            <div class="input-group-prepend">
              <span class=" input-group-text">Unit </span>
              <select name="pu" id="pu" class="form-control select2bs4" style="width:100%" required>
                <option value="<?php echo $pu ?>"><?php echo uk($pu) ?></option>
                <option value="BGA">BGA</option>
                <?php
                echo '<optgroup label="LOKASI" >';
                $q2 = mysqli_query($conn, "select * from db_region where rank='LOK' and nama_region<>'BGA' ");
                while ($r = mysqli_fetch_array($q2)) {
                  if ($pu == $r['nama_region']) {
                    $f = 'disabled';
                  } else {
                    $f = '';
                  }
                  echo "<option value=" . $r['nama_region'] . " data-subtext=" . $r['nama_region'] . " $f>" . uk($r['nama_region']) . "</option>";
                }
                echo '</optgroup>';
                echo '<optgroup label="REGION" >';
                $q2 = mysqli_query($conn, "select * from db_region where rank='REG' ");
                while ($r = mysqli_fetch_array($q2)) {
                  if ($pu == $r['nama_region']) {
                    $f = 'disabled';
                  } else {
                    $f = '';
                  }
                  echo "<option value=" . $r['nama_region'] . " data-subtext=" . $r['nama_region'] . " $f>" . uk($r['nama_region']) . "</option>";
                }
                echo '</optgroup>';
                echo '<optgroup label="AREA" >';
                $q2 = mysqli_query($conn, "select * from db_region where rank='AREA' ");
                while ($r = mysqli_fetch_array($q2)) {
                  if ($pu == $r['nama_region']) {
                    $f = 'disabled';
                  } else {
                    $f = '';
                  }
                  echo "<option value=" . $r['nama_region'] . " data-subtext=" . $r['nama_region'] . " $f>" . uk($r['nama_region']) . "</option>";
                }
                echo '</optgroup>';
                echo '<optgroup label="ESTATE" >';
                $q2 = mysqli_query($conn, "select * from db_region where rank='ESTATE' ");
                while ($r = mysqli_fetch_array($q2)) {
                  if ($pu == $r['nama_region']) {
                    $f = 'disabled';
                  } else {
                    $f = '';
                  }
                  echo "<option value=" . $r['nama_region'] . " data-subtext=" . $r['nama_region'] . " $f>" . uk($r['nama_region']) . "</option>";
                }
                echo '</optgroup>';
                ?>
              </select>
            </div>
          </div>

          <div class="col-md-3">
            <div class="input-group">
              <span class="input-group-text" id="inputGroupPrepend2">Tgl Hi</span>
              <input type="text" name="pi" id="pi" class="form-select" value="<?php echo $pi ?>" maxlength="10" readonly />
              <span class="input-group-text" id="inputGroupPrepend2">Tgl HL</span>
              <input type="text" name="pl" id="pl" class="form-select" value="<?php echo $pl ?>" maxlength="10" readonly />
            </div>
          </div>

          <div class="col-2">
            <button type="submit" class="btn btn-primary">Kalkulasi</button>
          </div>

          <div class="col-md-3">
            <div class="input-group-prepend">
              <span class="input-group-text">Export</span>
              <select id="export" class="form-control select2bs4" style="width:100%">
                <option value="" selected>--</option>
                <option value="1">Excel Indonesia</option>
                <option value="2">Excel English</option>
              </select>
              <span class="input-group-text" id="inputGroupPrepend2">
                <a id="download" name="download"><img src="../img/download.png" class="fa-align-center" style="cursor:pointer; width:20px; height:20px"></a></span>
            </div>
          </div>

        </form>
      </div>
    </div>
  <?php } ?>

  <?php $bb = array('JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGT', 'SEP', 'OKT', 'NOV', 'DES'); ?>
  <section class="section">
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
            <div class="table-responsive">
              <!--<table id="example" class="table table-hover table-bordered" width="100%"> -->
              <table id="<?php if (isset($_GET['c']) == 1) {
                            echo 'no';
                          } else {
                            echo 'example';
                          } ?>" class="table-hover table-bordered" width="100%">
                <thead class="bg-primary">
                  <tr class="text-white" style="border: 1px solid black">
                    <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
                    <th style="vertical-align:middle;text-align:center" colspan="5">HISTORIS BULANAN</th>
                    <th style="vertical-align:middle;text-align:center" colspan="12">Historis Per Tanggal Bulan ini</th>
                    <th style="vertical-align:middle;text-align:center" colspan="2">REKAP</th>
                  <tr class="text-white" style="border: 1px solid black">
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg1) - 1] ?></th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg2) - 1] ?></th>
                    <th style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg3) - 1] ?></th>
                    <th style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg4) - 1] ?></th>
                    <th style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg5) - 1] ?></th>
                    <?php
                    if ($w0 <= 10) {
                      $wa = 1;
                      $wb = 10;
                    } else {
                      $wa = $w0 - 9;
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
                    <th style="vertical-align:middle;text-align:center">Var</th>
                    <th style="vertical-align:middle;text-align:center">Hi-HL</th>
                    <th style="vertical-align:middle;text-align:center">sdHi</th>
                    <th style="vertical-align:middle;text-align:center">sdBi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $no = 0;
                  if ($pu == 'BGA') {
                    $rg = mysqli_query($conn, "SELECT nama_region FROM db_region where em='BGA' or em='REGION' order by bg ");
                    $Fatila = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_bulanan WHERE tahun='$thn1' and ket='Aktual' and id_detail='PRDT'");
                    $Fatilb = mysqli_query($conn, "SELECT * FROM db_panen_bln WHERE tahun='$thn1' and ket='Aktual' and id_detail='HKPN'");
                    $t1 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='PRDT' ");
                    $t2 = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='TKPN' ");
                  } elseif ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU') {
                    $rg = mysqli_query($conn, "SELECT nama_region FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='ESTATE') order by data_order,kelompok ");
                    $Fatila = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_bulanan WHERE tahun='$thn1' and ket='Aktual' and id_detail='PRDT'");
                    $Fatilb = mysqli_query($conn, "SELECT * FROM db_panen_bln WHERE tahun='$thn1' and ket='Aktual' and id_detail='HKPN'");
                    $t1 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='PRDT' ");
                    $t2 = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='TKPN' ");
                  } elseif (substr($pu, 0, 3) == 'REG') {
                    $rg = mysqli_query($conn, "SELECT nama_region FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or (rank='ESTATE' and reg='$pu') order by data_order,kelompok ");
                    $Fatila = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_bulanan WHERE tahun='$thn1' and ket='Aktual' and id_detail='PRDT'");
                    $Fatilb = mysqli_query($conn, "SELECT * FROM db_panen_bln WHERE tahun='$thn1' and ket='Aktual' and id_detail='HKPN'");
                    $t1 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='PRDT' ");
                    $t2 = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='TKPN' ");
                  } elseif (substr($pu, 0, 4) == 'Area') {
                    $rg = mysqli_query($conn, "SELECT nama_region FROM db_region where nama_region='$pu' or (ar='$pu' and em='ESTATE') or (ar='$pu' and em='DIVISI' and kkr='AKTIF') order by ar ");
                    $Fatila = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_bulanan WHERE tahun='$thn1' and ket='Aktual' and id_detail='PRDT'");
                    $Fatilb = mysqli_query($conn, "SELECT * FROM db_panen_bln WHERE tahun='$thn1' and ket='Aktual' and id_detail='HKPN'");
                    $t1 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='PRDT' ");
                    $t2 = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='TKPN' ");
                  } elseif (substr($pu, 0, 3) <> 'BGA' or substr($pu, 0, 3) <> 'REG' or substr($pu, 0, 3) <> 'Are' or substr($pu, 0, 3) <> 'KAL' or substr($pu, 0, 3) <> 'RIA') {
                    $rg = mysqli_query($conn, "SELECT nama_region FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");
                    $Fatila = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_bulanan WHERE tahun='$thn1' and ket='Aktual' and id_detail='PRDT'");
                    $Fatilb = mysqli_query($conn, "SELECT * FROM db_panen_bln WHERE tahun='$thn1' and ket='Aktual' and id_detail='HKPN'");
                    $t1 = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='PRDT' ");
                    $t2 = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='TKPN' ");
                  }


                  $data = [];
                  foreach ($rg as $key => $tp) {
                    $data[$key] = $tp;
                    $region = $tp['nama_region'];
                    $no++;

                    //----------------------------------------------------------------- Tk yang dijumlah Output = (Ton/TK)
                    $pbg1 = 0;
                    $pbg2 = 0;
                    $pbg3 = 0;
                    $pbg4 = 0;
                    $pbg5 = 0;
                    $psbl = 0;
                    $j = $Fatila->num_rows - 1;
                    foreach ($Fatila as $k => $v) {
                      if ($bln1 == '1') {
                        $bl = '';
                      } elseif ($bln1 == '2') {
                        $bl = (float)$v['b1'];
                      } elseif ($bln1 == '3') {
                        $bl = (float)$v['b1'] + (float)$v['b2'];
                      } elseif ($bln1 == '4') {
                        $bl = (float)$v['b1'] + (float)$v['b2'] + (float)$v['b3'];
                      } elseif ($bln1 == '5') {
                        $bl = (float)$v['b1'] + (float)$v['b2'] + (float)$v['b3'] + (float)$v['b4'];
                      } elseif ($bln1 == '6') {
                        $bl = (float)$v['b1'] + (float)$v['b2'] + (float)$v['b3'] + (float)$v['b4'] + (float)$v['b5'];
                      } elseif ($bln1 == '7') {
                        $bl = (float)$v['b1'] + (float)$v['b2'] + (float)$v['b3'] + (float)$v['b4'] + (float)$v['b5'] + (float)$v['b6'];
                      } elseif ($bln1 == '8') {
                        $bl = (float)$v['b1'] + (float)$v['b2'] + (float)$v['b3'] + (float)$v['b4'] + (float)$v['b5'] + (float)$v['b6'] + (float)$v['b7'];
                      } elseif ($bln1 == '9') {
                        $bl = (float)$v['b1'] + (float)$v['b2'] + (float)$v['b3'] + (float)$v['b4'] + (float)$v['b5'] + (float)$v['b6'] + (float)$v['b7'] + (float)$v['b8'];
                      } elseif ($bln1 == '10') {
                        $bl = (float)$v['b1'] + (float)$v['b2'] + (float)$v['b3'] + (float)$v['b4'] + (float)$v['b5'] + (float)$v['b6'] + (float)$v['b7'] + (float)$v['b8'] + (float)$v['b9'];
                      } elseif ($bln1 == '11') {
                        $bl = (float)$v['b1'] + (float)$v['b2'] + (float)$v['b3'] + (float)$v['b4'] + (float)$v['b5'] + (float)$v['b6'] + (float)$v['b7'] + (float)$v['b8'] + (float)$v['b9'] + (float)$v['b10'];
                      } elseif ($bln1 == '12') {
                        $bl = (float)$v['b1'] + (float)$v['b2'] + (float)$v['b3'] + (float)$v['b4'] + (float)$v['b5'] + (float)$v['b6'] + (float)$v['b7'] + (float)$v['b8'] + (float)$v['b9'] + (float)$v['b10'] + (float)$v['b11'];
                      }
                      if ($region == 'BGA' && ($v['id_lokasi'] == 'KALTENG' || $v['id_lokasi'] == 'KALBAR' || $v['id_lokasi'] == 'RIAU')) {
                        $pbg1 += (float)$v[$bg1];
                        $pbg2 += (float)$v[$bg2];
                        $pbg3 += (float)$v[$bg3];
                        $pbg4 += (float)$v[$bg4];
                        $pbg5 += (float)$v[$bg5];
                        $psbl += $bl;
                      } elseif ($v['id_lokasi'] == $region) {
                        $pbg1 += (float)$v[$bg1];
                        $pbg2 += (float)$v[$bg2];
                        $pbg3 += (float)$v[$bg3];
                        $pbg4 += (float)$v[$bg4];
                        $pbg5 += (float)$v[$bg5];
                        $psbl += $bl;
                      } elseif ($v['id_region'] == $region) {
                        $pbg1 += (float)$v[$bg1];
                        $pbg2 += (float)$v[$bg2];
                        $pbg3 += (float)$v[$bg3];
                        $pbg4 += (float)$v[$bg4];
                        $pbg5 += (float)$v[$bg5];
                        $psbl += $bl;
                      } elseif ($v['id_area'] == $region) {
                        $pbg1 += (float)$v[$bg1];
                        $pbg2 += (float)$v[$bg2];
                        $pbg3 += (float)$v[$bg3];
                        $pbg4 += (float)$v[$bg4];
                        $pbg5 += (float)$v[$bg5];
                        $psbl += $bl;
                      } elseif (substr($v['estate'], 0, 4) == $region) {
                        $pbg1 += (float)$v[$bg1];
                        $pbg2 += (float)$v[$bg2];
                        $pbg3 += (float)$v[$bg3];
                        $pbg4 += (float)$v[$bg4];
                        $pbg5 += (float)$v[$bg5];
                        $psbl += $bl;
                      } elseif ($v['estate'] == $region) {
                        $pbg1 += (float)$v[$bg1];
                        $pbg2 += (float)$v[$bg2];
                        $pbg3 += (float)$v[$bg3];
                        $pbg4 += (float)$v[$bg4];
                        $pbg5 += (float)$v[$bg5];
                        $psbl += $bl;
                      }
                      if ($k === $j) {
                        $pbg1 = $pbg1 * 1000;
                        $pbg2 = $pbg2 * 1000;
                        $pbg3 = $pbg3 * 1000;
                        $pbg4 = $pbg4 * 1000;
                        $pbg5 = $pbg5 * 1000;
                        $psbl = $psbl * 1000;
                      }
                    }

                    $tbg1 = 0;
                    $tbg2 = 0;
                    $tbg3 = 0;
                    $tbg4 = 0;
                    $tbg5 = 0;
                    $tsbl = 0;
                    $jj = $Fatilb->num_rows - 1;
                    foreach ($Fatilb as $kk => $vv) {
                      if ($bln1 == '1') {
                        $bl = '';
                      } elseif ($bln1 == '2') {
                        $bl = (float)$vv['b1'];
                      } elseif ($bln1 == '3') {
                        $bl = (float)$vv['b1'] + (float)$vv['b2'];
                      } elseif ($bln1 == '4') {
                        $bl = (float)$vv['b1'] + (float)$vv['b2'] + (float)$vv['b3'];
                      } elseif ($bln1 == '5') {
                        $bl = (float)$vv['b1'] + (float)$vv['b2'] + (float)$vv['b3'] + (float)$vv['b4'];
                      } elseif ($bln1 == '6') {
                        $bl = (float)$vv['b1'] + (float)$vv['b2'] + (float)$vv['b3'] + (float)$vv['b4'] + (float)$vv['b5'];
                      } elseif ($bln1 == '7') {
                        $bl = (float)$vv['b1'] + (float)$vv['b2'] + (float)$vv['b3'] + (float)$vv['b4'] + (float)$vv['b5'] + (float)$vv['b6'];
                      } elseif ($bln1 == '8') {
                        $bl = (float)$vv['b1'] + (float)$vv['b2'] + (float)$vv['b3'] + (float)$vv['b4'] + (float)$vv['b5'] + (float)$vv['b6'] + (float)$vv['b7'];
                      } elseif ($bln1 == '9') {
                        $bl = (float)$vv['b1'] + (float)$vv['b2'] + (float)$vv['b3'] + (float)$vv['b4'] + (float)$vv['b5'] + (float)$vv['b6'] + (float)$vv['b7'] + (float)$vv['b8'];
                      } elseif ($bln1 == '10') {
                        $bl = (float)$vv['b1'] + (float)$vv['b2'] + (float)$vv['b3'] + (float)$vv['b4'] + (float)$vv['b5'] + (float)$vv['b6'] + (float)$vv['b7'] + (float)$vv['b8'] + (float)$vv['b9'];
                      } elseif ($bln1 == '11') {
                        $bl = (float)$vv['b1'] + (float)$vv['b2'] + (float)$vv['b3'] + (float)$vv['b4'] + (float)$vv['b5'] + (float)$vv['b6'] + (float)$vv['b7'] + (float)$vv['b8'] + (float)$vv['b9'] + (float)$vv['b10'];
                      } elseif ($bln1 == '12') {
                        $bl = (float)$vv['b1'] + (float)$vv['b2'] + (float)$vv['b3'] + (float)$vv['b4'] + (float)$vv['b5'] + (float)$vv['b6'] + (float)$vv['b7'] + (float)$vv['b8'] + (float)$vv['b9'] + (float)$vv['b10'] + (float)$vv['b11'];
                      }
                      if ($region == 'BGA' && ($vv['id_lokasi'] == 'KALTENG' || $vv['id_lokasi'] == 'KALBAR' || $vv['id_lokasi'] == 'RIAU')) {
                        $tbg1 += (float)$vv[$bg1];
                        $tbg2 += (float)$vv[$bg2];
                        $tbg3 += (float)$vv[$bg3];
                        $tbg4 += (float)$vv[$bg4];
                        $tbg5 += (float)$vv[$bg5];
                        $tsbl += $bl;
                      } elseif ($vv['id_lokasi'] == $region) {
                        $tbg1 += (float)$vv[$bg1];
                        $tbg2 += (float)$vv[$bg2];
                        $tbg3 += (float)$vv[$bg3];
                        $tbg4 += (float)$vv[$bg4];
                        $tbg5 += (float)$vv[$bg5];
                        $tsbl += $bl;
                      } elseif ($vv['id_region'] == $region) {
                        $tbg1 += (float)$vv[$bg1];
                        $tbg2 += (float)$vv[$bg2];
                        $tbg3 += (float)$vv[$bg3];
                        $tbg4 += (float)$vv[$bg4];
                        $tbg5 += (float)$vv[$bg5];
                        $tsbl += $bl;
                      } elseif ($vv['id_area'] == $region) {
                        $tbg1 += (float)$vv[$bg1];
                        $tbg2 += (float)$vv[$bg2];
                        $tbg3 += (float)$vv[$bg3];
                        $tbg4 += (float)$vv[$bg4];
                        $tbg5 += (float)$vv[$bg5];
                        $tsbl += $bl;
                      } elseif (substr($vv['estate'], 0, 4) == $region) {
                        $tbg1 += (float)$vv[$bg1];
                        $tbg2 += (float)$vv[$bg2];
                        $tbg3 += (float)$vv[$bg3];
                        $tbg4 += (float)$vv[$bg4];
                        $tbg5 += (float)$vv[$bg5];
                        $tsbl += $bl;
                      } elseif ($vv['estate'] == $region) {
                        $tbg1 += (float)$vv[$bg1];
                        $tbg2 += (float)$vv[$bg2];
                        $tbg3 += (float)$vv[$bg3];
                        $tbg4 += (float)$vv[$bg4];
                        $tbg5 += (float)$vv[$bg5];
                        $tsbl += $bl;
                      }
                      if ($kk === $jj) {
                        $tbg1 = $tbg1;
                        $tbg2 = $tbg2;
                        $tbg3 = $tbg3;
                        $tbg4 = $tbg4;
                        $tbg5 = $tbg5;
                        $tsbl = $tsbl;
                      }
                    }

                    if ($pbg1 == 0 or $tbg1 == 0) {
                      $data[$key] += ['hbg1' => 0];
                    } else {
                      $hbg1 = $pbg1 / $tbg1;
                      $data[$key] += ['hbg1' => $hbg1];
                    }
                    if ($pbg2 == 0 or $tbg2 == 0) {
                      $data[$key] += ['hbg2' => 0];
                    } else {
                      $hbg2 = $pbg2 / $tbg2;
                      $data[$key] += ['hbg2' => $hbg2];
                    }
                    if ($pbg3 == 0 or $tbg3 == 0) {
                      $data[$key] += ['hbg3' => 0];
                    } else {
                      $hbg3 = $pbg3 / $tbg3;
                      $hbg32 = '=' . $pbg3 . '/' . $tbg3;
                    }
                    if ($pbg4 == 0 or $tbg4 == 0) {
                      $data[$key] += ['hbg4' => 0];
                    } else {
                      $hbg4 = $pbg4 / $tbg4;
                      $data[$key] += ['hbg4' => $hbg4];
                    }
                    if ($pbg5 == 0 or $tbg5 == 0) {
                      $data[$key] += ['hbg5' => 0];
                    } else {
                      $hbg5 = $pbg5 / $tbg5;
                      $data[$key] += ['hbg5' => $hbg5];
                    }

                    $phi = 0;
                    $phl = 0;
                    $ptshi = 0;
                    $m = $t1->num_rows - 1;
                    foreach ($t1 as $n => $pt1) {
                      if ($w0 == '01') {
                        $tg = (float)$pt1['tgl1'];
                      } elseif ($w0 == '02') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'];
                      } elseif ($w0 == '03') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'];
                      } elseif ($w0 == '04') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'];
                      } elseif ($w0 == '05') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'];
                      } elseif ($w0 == '06') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'];
                      } elseif ($w0 == '07') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'];
                      } elseif ($w0 == '08') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'];
                      } elseif ($w0 == '09') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'];
                      } elseif ($w0 == '10') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'];
                      } elseif ($w0 == '11') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'];
                      } elseif ($w0 == '12') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'];
                      } elseif ($w0 == '13') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'];
                      } elseif ($w0 == '14') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'];
                      } elseif ($w0 == '15') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'];
                      } elseif ($w0 == '16') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'];
                      } elseif ($w0 == '17') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'];
                      } elseif ($w0 == '18') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'];
                      } elseif ($w0 == '19') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'];
                      } elseif ($w0 == '20') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'];
                      } elseif ($w0 == '21') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'];
                      } elseif ($w0 == '22') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'];
                      } elseif ($w0 == '23') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'];
                      } elseif ($w0 == '24') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'];
                      } elseif ($w0 == '25') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'];
                      } elseif ($w0 == '26') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'];
                      } elseif ($w0 == '27') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'];
                      } elseif ($w0 == '28') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'];
                      } elseif ($w0 == '29') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'];
                      } elseif ($w0 == '30') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'];
                      } elseif ($w0 == '31') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'] + (float)$pt1['tgl31'];
                      }
                      if ($region == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
                        $phi += (float)$pt1[$ptg1];
                        $phl += (float)$pt1[$ptg2];
                        $ptshi += $tg;
                      } elseif ($pt1['id_lokasi'] == $region) {
                        $phi += (float)$pt1[$ptg1];
                        $phl += (float)$pt1[$ptg2];
                        $ptshi += $tg;
                      } elseif ($pt1['id_region'] == $region) {
                        $phi += (float)$pt1[$ptg1];
                        $phl += (float)$pt1[$ptg2];
                        $ptshi += $tg;
                      } elseif ($pt1['id_area'] == $region) {
                        $phi += (float)$pt1[$ptg1];
                        $phl += (float)$pt1[$ptg2];
                        $ptshi += $tg;
                      } elseif (substr($pt1['estate'], 0, 4) == $region) {
                        $phi += (float)$pt1[$ptg1];
                        $phl += (float)$pt1[$ptg2];
                        $ptshi += $tg;
                      } elseif ($pt1['estate'] == $region) {
                        $phi += (float)$pt1[$ptg1];
                        $phl += (float)$pt1[$ptg2];
                        $ptshi += $tg;
                      }
                      if ($n === $m) {
                        $phi = $phi * 1000;
                        $phl = $phl * 1000;
                        $ptshi = $ptshi * 1000;
                      }
                    }

                    $thi = 0;
                    $thl = 0;
                    $tshi = 0;
                    $mm = $t2->num_rows - 1;
                    foreach ($t2 as $nn => $pt2) {
                      if ($w0 == '01') {
                        $tg = (float)$pt2['tgl1'];
                      } elseif ($w0 == '02') {
                        $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'];
                      } elseif ($w0 == '03') {
                        $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'];
                      } elseif ($w0 == '04') {
                        $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'];
                      } elseif ($w0 == '05') {
                        $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'];
                      } elseif ($w0 == '06') {
                        $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'];
                      } elseif ($w0 == '07') {
                        $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'];
                      } elseif ($w0 == '08') {
                        $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'];
                      } elseif ($w0 == '09') {
                        $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'];
                      } elseif ($w0 == '10') {
                        $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'];
                      } elseif ($w0 == '11') {
                        $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'];
                      } elseif ($w0 == '12') {
                        $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'];
                      } elseif ($w0 == '13') {
                        $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'];
                      } elseif ($w0 == '14') {
                        $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'];
                      } elseif ($w0 == '15') {
                        $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'];
                      } elseif ($w0 == '16') {
                        $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'];
                      } elseif ($w0 == '17') {
                        $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'];
                      } elseif ($w0 == '18') {
                        $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'];
                      } elseif ($w0 == '19') {
                        $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'];
                      } elseif ($w0 == '20') {
                        $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'];
                      } elseif ($w0 == '21') {
                        $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'];
                      } elseif ($w0 == '22') {
                        $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'] + (float)$pt2['tgl22'];
                      } elseif ($w0 == '23') {
                        $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'] + (float)$pt2['tgl22'] + (float)$pt2['tgl23'];
                      } elseif ($w0 == '24') {
                        $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'] + (float)$pt2['tgl22'] + (float)$pt2['tgl23'] + (float)$pt2['tgl24'];
                      } elseif ($w0 == '25') {
                        $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'] + (float)$pt2['tgl22'] + (float)$pt2['tgl23'] + (float)$pt2['tgl24'] + (float)$pt2['tgl25'];
                      } elseif ($w0 == '26') {
                        $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'] + (float)$pt2['tgl22'] + (float)$pt2['tgl23'] + (float)$pt2['tgl24'] + (float)$pt2['tgl25'] + (float)$pt2['tgl26'];
                      } elseif ($w0 == '27') {
                        $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'] + (float)$pt2['tgl22'] + (float)$pt2['tgl23'] + (float)$pt2['tgl24'] + (float)$pt2['tgl25'] + (float)$pt2['tgl26'] + (float)$pt2['tgl27'];
                      } elseif ($w0 == '28') {
                        $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'] + (float)$pt2['tgl22'] + (float)$pt2['tgl23'] + (float)$pt2['tgl24'] + (float)$pt2['tgl25'] + (float)$pt2['tgl26'] + (float)$pt2['tgl27'] + (float)$pt2['tgl28'];
                      } elseif ($w0 == '29') {
                        $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'] + (float)$pt2['tgl22'] + (float)$pt2['tgl23'] + (float)$pt2['tgl24'] + (float)$pt2['tgl25'] + (float)$pt2['tgl26'] + (float)$pt2['tgl27'] + (float)$pt2['tgl28'] + (float)$pt2['tgl29'];
                      } elseif ($w0 == '30') {
                        $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'] + (float)$pt2['tgl22'] + (float)$pt2['tgl23'] + (float)$pt2['tgl24'] + (float)$pt2['tgl25'] + (float)$pt2['tgl26'] + (float)$pt2['tgl27'] + (float)$pt2['tgl28'] + (float)$pt2['tgl29'] + (float)$pt2['tgl30'];
                      } elseif ($w0 == '31') {
                        $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'] + (float)$pt2['tgl22'] + (float)$pt2['tgl23'] + (float)$pt2['tgl24'] + (float)$pt2['tgl25'] + (float)$pt2['tgl26'] + (float)$pt2['tgl27'] + (float)$pt2['tgl28'] + (float)$pt2['tgl29'] + (float)$pt2['tgl30'] + (float)$pt2['tgl31'];
                      }
                      if ($region == 'BGA' && ($pt2['id_lokasi'] == 'KALTENG' || $pt2['id_lokasi'] == 'KALBAR' || $pt2['id_lokasi'] == 'RIAU')) {
                        $thi += (float)$pt2[$ptg1];
                        $thl += (float)$pt2[$ptg2];
                        $tshi += $tg;
                      } elseif ($pt2['id_lokasi'] == $region) {
                        $thi += (float)$pt2[$ptg1];
                        $thl += (float)$pt2[$ptg2];
                        $tshi += $tg;
                      } elseif ($pt2['id_region'] == $region) {
                        $thi += (float)$pt2[$ptg1];
                        $thl += (float)$pt2[$ptg2];
                        $tshi += $tg;
                      } elseif ($pt2['id_area'] == $region) {
                        $thi += (float)$pt2[$ptg1];
                        $thl += (float)$pt2[$ptg2];
                        $tshi += $tg;
                      } elseif (substr($pt2['estate'], 0, 4) == $region) {
                        $thi += (float)$pt2[$ptg1];
                        $thl += (float)$pt2[$ptg2];
                        $tshi += $tg;
                      } elseif ($pt2['estate'] == $region) {
                        $thi += (float)$pt2[$ptg1];
                        $thl += (float)$pt2[$ptg2];
                        $tshi += $tg;
                      }
                      if ($nn === $mm) {
                        $thi = $thi;
                        $thl = $thl;
                        $tshi = $tshi;
                      }
                    }
                    if ($phi == 0 or $thi == 0) {
                      $hi = 0;
                    } else {
                      $hi = ($phi / $thi);
                    }
                    if ($phl == 0 or $thl == 0) {
                      $hl = 0;
                    } else {
                      $hl = ($phl / $thl);
                    }
                    if ($ptshi == 0 or $tshi == 0) {
                      $shi = 0;
                      $data[$key] += ['shi' => $shi];
                    } else {
                      $shi = ($ptshi / $tshi);
                      $data[$key] += ['shi' => $shi];
                    }
                    if (($psbl + $ptshi) == 0 or ($tsbl + $tshi) == 0) {
                      $sbi = 0;
                      // $data[$key] += ['sbi' => $sbi];
                    } else {
                      $sbi = (($psbl + $ptshi) / ($tsbl + $tshi));
                      // $data[$key] += ['sbi' => $sbi];
                    }
                    if ($bln1 == 1) {
                      $sbi = $ptshi / $tshi;
                      $data[$key] += ['sbi' => $sbi, 'psbl' => $psbl, 'ptshi' => $ptshi, 'tsbl' => $tsbl, 'tshi' => $tshi];
                    } else {
                      $sbi = $sbi;
                      $data[$key] += ['sbi' => $sbi, 'psbl' => $psbl, 'ptshi' => $ptshi, 'tsbl' => $tsbl, 'tshi' => $tshi];
                    }

                    if ($hi == 0 or $hl == 0) {
                      $kurang = 0;
                      $data[$key] += ['kurang' => $kurang];
                    } else {
                      $kurang = (($phi / $thi) - ($phl / $thl));
                      $data[$key] += ['kurang' => $kurang];
                    }

                    if ($w0 <= 10) {
                      $wa = 1;
                      $wb = 10;
                    } else {
                      $wa = $w0 - 9;
                      $wb = $w0;
                    }
                    for ($ms = $wa; $ms <= $wb; $ms++) {
                      $pus = 'tgl' . $ms;

                      $pjg = $t2->num_rows - 1;
                      $tkp = 0;
                      foreach ($t2 as $kc => $cr) {
                        if ($region == 'BGA' && ($cr['id_lokasi'] == 'KALTENG' || $cr['id_lokasi'] == 'KALBAR' || $cr['id_lokasi'] == 'RIAU')) {
                          $tkp += (float)$cr[$pus];
                        } elseif ($cr['id_lokasi'] == $region) {
                          $tkp += (float)$cr[$pus];
                        } elseif ($cr['id_region'] == $region) {
                          $tkp += (float)$cr[$pus];
                        } elseif ($cr['id_area'] == $region) {
                          $tkp += (float)$cr[$pus];
                        } elseif (substr($cr['estate'], 0, 4) == $region) {
                          $tkp += (float)$cr[$pus];
                        } elseif ($cr['estate'] == $region) {
                          $tkp += (float)$cr[$pus];
                        }

                        if ($kc === $pjg) {
                          $tkp = $tkp;
                        }
                      }
                      $pjng = $t1->num_rows - 1;
                      $prd = 0;
                      foreach ($t1 as $kcc => $cr2) {
                        if ($region == 'BGA' && ($cr2['id_lokasi'] == 'KALTENG' || $cr2['id_lokasi'] == 'KALBAR' || $cr2['id_lokasi'] == 'RIAU')) {
                          $prd += (float) $cr2[$pus];
                        } elseif ($cr2['id_lokasi'] == $region) {
                          $prd += (float) $cr2[$pus];
                        } elseif ($cr2['id_region'] == $region) {
                          $prd += (float) $cr2[$pus];
                        } elseif ($cr2['id_area'] == $region) {
                          $prd += (float) $cr2[$pus];
                        } elseif (substr($cr2['estate'], 0, 4) == $region) {
                          $prd += (float) $cr2[$pus];
                        } elseif ($cr2['estate'] == $region) {
                          $prd += (float) $cr2[$pus];
                        }

                        if ($kcc === $pjng) {
                          $prd = $prd;
                        }
                      }
                      // print_r([$prd]);
                      if ($prd == 0 or $tkp == 0) {
                        $opt = 0;
                        array_push($data[$key], ['opt' => $opt]);
                      } else {
                        $opt = round(($prd * 1000) / $tkp, 0);
                        array_push($data[$key], ['opt' => $opt]);
                      }
                    }
                  }

                  foreach ($data as $key => $row) {
                    // print_r($row);
                    if ($key == 0) {
                      $bb = '#96CBCB';
                      $tebal = 'strong';
                    } elseif ($pu == 'BGA' and ($row['nama_region'] == 'KALTENG' or $row['nama_region'] == 'KALBAR' or $row['nama_region'] == 'RIAU')) {
                      $bb = '#CFF';
                      $tebal = 'strong';
                    } elseif (substr($row['nama_region'], 0, 4) == 'Area' and ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU' or substr($pu, 0, 3) == 'REG')) {
                      $bb = '#FFC';
                      $tebal = 'strong';
                    } elseif (substr($row['nama_region'], 0, 3) == 'REG' and ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU' or substr($pu, 0, 3) == 'REG')) {
                      $bb = '#CFF';
                      $tebal = 'strong';
                    } elseif (substr($row['nama_region'], 0, 3) == 'REG' and substr($pu, 0, 3) == 'BGA') {
                      $bb = '#FFC';
                      $tebal = 'strong';
                    } elseif (substr($row['nama_region'], 0, 2) == 'Ar' and substr($pu, 0, 4) == 'Area') {
                      $bb = '#FFC';
                      $tebal = 'strong';
                    } elseif (strlen($row['nama_region']) == 4 and substr($pu, 0, 4) == 'Area') {
                      $bb = '#FFC';
                      $tebal = 'strong';
                    } else {
                      $bb = '#FFF';
                      $tebal = '';
                    }

                    if ($row['kurang'] < 0) {
                      $fp0 = '#FFF';
                      $wp0 = '#F00';
                    } elseif ($row['kurang'] > 0) {
                      $fp0 = '#000';
                      $wp0 = '#0F0';
                    } //biru
                    else {
                      $fp0 = '#FFF';
                      $wp0 = '';
                    }
                  ?>
                    <tr class="<?php echo $tebal ?>" style="border: 1px solid black">
                      <td class="td" style="position:sticky; left: 0; z-index: 2; vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo uk($row['nama_region']); ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>"><?= $row['hbg1'] == 0 ? '' : number_format($row['hbg1'], 0); ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>"><?= $row['hbg2'] == 0 ? '' : number_format($row['hbg2'], 0); ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>"><?= $row['hbg3'] == 0 ? '' : number_format($row['hbg3'], 0); ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>"><?= $row['hbg4'] == 0 ? '' : number_format($row['hbg4'], 0); ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>"><?= $row['hbg5'] == 0 ? '' : number_format($row['hbg5'], 0); ?></td>

                      <td class="td" style="vertical-align:middle;text-align:right;color:<?= $row[0]['opt'] == 0 ? '#FFF' : ''; ?>;background-color:<?= $bb ?>">
                        <?= $row[0]['opt'] == 0 ? '' : number_format($row[0]['opt'], 0); ?>
                      </td>

                      <td class="td" style="vertical-align:middle;text-align:right;color:<?= $row[1]['opt'] == 0 ? '#FFF' : ''; ?>;background-color:<?= $bb ?>">
                        <?= $row[1]['opt'] == 0 ? '' : number_format($row[1]['opt'], 0); ?>
                      </td>
                      <td class="td" style="vertical-align:middle;text-align:right;color:<?= $row[2]['opt'] == 0 ? '#FFF' : ''; ?>;background-color:<?= $bb ?>">
                        <?= $row[2]['opt'] == 0 ? '' : number_format($row[2]['opt'], 0); ?>
                      </td>
                      <td class="td" style="vertical-align:middle;text-align:right;color:<?= $row[3]['opt'] == 0 ? '#FFF' : ''; ?>;background-color:<?= $bb ?>">
                        <?= $row[3]['opt'] == 0 ? '' : number_format($row[3]['opt'], 0); ?>
                      </td>
                      <td class="td" style="vertical-align:middle;text-align:right;color:<?= $row[4]['opt'] == 0 ? '#FFF' : ''; ?>;background-color:<?= $bb ?>">
                        <?= $row[4]['opt'] == 0 ? '' : number_format($row[4]['opt'], 0); ?>
                      </td>
                      <td class="td" style="vertical-align:middle;text-align:right;color:<?= $row[5]['opt'] == 0 ? '#FFF' : ''; ?>;background-color:<?= $bb ?>">
                        <?= $row[5]['opt'] == 0 ? '' : number_format($row[5]['opt'], 0); ?>
                      </td>
                      <td class="td" style="vertical-align:middle;text-align:right;color:<?= $row[6]['opt'] == 0 ? '#FFF' : ''; ?>;background-color:<?= $bb ?>">
                        <?= $row[6]['opt'] == 0 ? '' : number_format($row[6]['opt'], 0); ?>
                      </td>
                      <td class="td" style="vertical-align:middle;text-align:right;color:<?= $row[7]['opt'] == 0 ? '#FFF' : ''; ?>;background-color:<?= $bb ?>">
                        <?= $row[7]['opt'] == 0 ? '' : number_format($row[7]['opt'], 0); ?>
                      </td>
                      <td class="td" style="vertical-align:middle;text-align:right;color:<?= $row[8]['opt'] == 0 ? '#FFF' : ''; ?>;background-color:<?= $bb ?>">
                        <?= $row[8]['opt'] == 0 ? '' : number_format($row[8]['opt'], 0); ?>
                      </td>
                      <td class="td" style="vertical-align:middle;text-align:right;color:<?= $row[9]['opt'] == 0 ? '#FFF' : ''; ?>;background-color:<?= $bb ?>">
                        <?= $row[9]['opt'] == 0 ? '' : number_format($row[9]['opt'], 0); ?>
                      </td>
                      <td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?= $bb ?>;color:
                    <?php if ($row['kurang'] > 0) {
                      echo '#0F0';
                    } else {
                      echo '#F00';
                    } ?>">
                        <?php
                        if ($row['kurang'] > 0) {
                          echo '▲';
                        } elseif ($row['kurang'] < 0) {
                          echo '▼';
                        } else {
                          echo '';
                        }
                        ?>
                      </td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>;background-color:<?= $wp0 ?>;color:<?= $fp0 ?>">
                        <?php
                        if ($row['kurang']  == 0) {
                          echo '';
                        } else {
                          echo number_format($row['kurang'], 0);
                        }
                        ?>
                      </td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
                        <?= '(' . $row['ptshi'] . ' / ' . $row['tshi'] . ')'; ?>
                      </td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
                        <?= '((' . $row['psbl'] . ' + ' . $row['ptshi'] . ') / (' . $row['tsbl'] . ' + ' . $row['tshi'] . '))'; //number_format($row['sbi2'], 0); 
                        ?></td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <script type="text/javascript">
    //---------------------------------------------------
    $(document).ready(function() {
      $('#download').click(function() {
        f = document.getElementById('export').value;
        if (f == '') {
          alert('Pilih versi Download');
        } else {
          var url = "../Excel/excel_tbl_pn_putpanen?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>&ep=" + f;
          window.location.href = url;
        }
      });
    });
  </script>
  <script>
    $(document).ready(function() {
      var table = $('#example').DataTable({
        "aLengthMenu": [
          [10, 25, 50, 100, -1],
          [10, 25, 50, 100, "All"]
        ],
        "iDisplayLength": 50,
        //responsive: true,
        //paging: false,	   		
        bSort: false,
        fixedColumns: true,
        fixedColumns: {
          left: 1
        },
        fixedHeader: {
          header: true,
          footer: true
        }
      });
      //=================================================	
    });
  </script>
  <link href="../JQuery/smoothness/jquery-ui-1.10.3.custom.css" rel="stylesheet">
  <script src="../JQuery/jquery-ui-1.10.3.custom.js"></script>
  <style type="text/css">
    div.ui-datepicker {
      font-size: 16px;
      text-align: center;
    }
  </style>
  <script type="text/javascript">
    $(document).ready(function() {
      $("#pi").datepicker({
        dateFormat: "dd-mm-yy",
        changeMonth: true,
        changeYear: true,
        beforeShowDay: function(date) {
          if (date.getFullYear() <= 2023) {
            return [true, ''];
          } else {
            return [false, '', 'Unavailable'];
          }
        },
        onClose: function() {
          var date2 = $('#pi').datepicker('getDate');
          date2.setDate(date2.getDate() - 1)
          $("#pl").datepicker("setDate", date2);
        }
      });
      $("#pl").datepicker({
        dateFormat: "dd-mm-yy",
        changeMonth: true,
        changeYear: true,
        beforeShowDay: function(date) {
          if (date.getFullYear() <= 2023) {
            return [true, ''];
          } else {
            return [false, '', 'Unavailable'];
          }
        },
      });
    });
  </script>
  <?php include 'include.php'; ?>