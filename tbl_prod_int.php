<?php if (isset($_GET['c']) == 1) {
  include 'conn.php';
} else {
  include 'index.php';
}
include 'fungsi.php'; //include 'footer.php';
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
$bl = 'b' . $bln2;
$sbl = sdbl($bln1);
?>
<script src="../select2/jquery.min.js"></script>
<link rel="stylesheet" href="../select2/select2.min.css">
<script src="../select2/select2.min.js"></script>
<main id="main" class="main">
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
          <?php if (isset($_GET['mn'])) { ?>
            <div class="col-2">
              <a onclick="window.history.go(-1);" class="btn btn-danger">Back Dashboard</a>
            </div>
          <?php } else { ?>
            <div class="col-md-2">
              <div class="input-group">
                <span class="input-group-text" id="inunit">Unit </span>
                <select name="pu" id="pu" class="form-select" style="width:75%">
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
              <button id="ganti" class="btn btn-primary">Kalkulasi</button>
            </div>

            <div class="col-1">
              <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#keterangan">HKE</button>
            </div>

            <div class="col-md-2">
              <div class="input-group">
                <span class="input-group-text" id="indown">Export</span>
                <select id="export" class="form-select" aria-describedby="indown">
                  <option value="" selected>--</option>
                  <option value="1">Excel Indonesia</option>
                  <option value="2">Excel English</option>
                </select>
                <span class="input-group-text">
                  <a id="download" name="download"><img src="../img/download.png" class="fa-align-center" style="cursor:pointer; width:20px; height:20px"></a></span>
              </div>
            </div>

            <div class="col-md-1">
              <div class="input-group">
                <span class="input-group-text" id="indown">Detail</span>
                <span class="input-group-text">
                  <a id="download2" name="download2"><img src="../img/excel-icon.png" class="fa-align-center" style="cursor:pointer; width:20px; height:20px"></a></span>
              </div>
            </div>
          <?php } ?>
        </form>
      </div>
    </div>
  <?php } ?>

  <!-- smallModal = modal-sm | large = modal-lg | Ekstra = modal-xl | Fullscreen = modal-fullscreen -->
  <div class="modal fade" id="keterangan" tabindex="-1">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Hari Kerja Efektif Tahun <?php echo $thn1 ?>
            <span style="margin-left:20px">
              <a id="download_hke" name="download_hke"><img src="../img/excel-icon.png" class="fa-align-center" style="cursor:pointer; width:20px; height:20px"></a>
            </span>
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="table-responsive">
            <table id="ss" class="table-hover table-bordered" width="100%">
              <thead>
                <tr>
                  <th style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center;background:#CCCCCC">Periode</th>
                  <th style="vertical-align:middle;text-align:center;background:#CCCCCC">Hari<br>Sebulan</th>
                  <th style="vertical-align:middle;text-align:center;background:#CCCCCC">Hari<br>Efektif<br>Sebulan</th>
                  <th style="vertical-align:middle;text-align:center;background:#CCCCCC">Minggu<br><?php echo '&' ?><br>Libur</th>
                  <?php for ($i = 1; $i <= 31; $i++) { ?>
                    <th style="vertical-align:middle;text-align:center;background:
                    <?php if ($i == str_replace('tgl', '', $ptg1)) {
                      echo '#0F9';
                    } else {
                      echo '#CCCCCC';
                    } ?>"><?php echo $i ?></th>
                  <?php } ?>
                </tr>
              </thead>
              <tr>
                <?php
                $m = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' ");
                $x = mysqli_num_rows($m);
                $minggu_libur = $terpakai_hke_bi = $sisa_hke = 0;
                for ($i = 1; $i <= $x; $i++) {
                  $hml = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and (ket='M' or ket='L') ");
                  while ($ta = mysqli_fetch_array($hml)) {
                    $mlsb += $ta['tgl'];
                  }
                }

                for ($i = 1; $i <= $w0; $i++) {
                  $hmi = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$i' ");
                  while ($m = mysqli_fetch_array($hmi)) {
                    if ($m['ket'] == !'M' or $m['ket'] == !'L') {
                      $terpakai_hke_bi++;
                    } else {
                      $terpakai_hke_bi = $terpakai_hke_bi;
                    }
                  }
                }

                for ($i = 31; $i >= $w0 + 1; $i--) {
                  $hms = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$i' ");
                  while ($m = mysqli_fetch_array($hms)) {
                    if ($m['ket'] == !'M' or $m['ket'] == !'L') {
                      $sisa_hke_bi++;
                    } else {
                      $sisa_hke_bi = $sisa_hke_bi;
                    }
                  }
                }

                for ($i = 1; $i <= $x; $i++) {
                  $hml = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$i' ");
                  while ($y = mysqli_fetch_array($hml)) {
                    if ($y['ket'] == 'M' or $y['ket'] == 'L') {
                      $minggu_libur = $minggu_libur + 1;
                    } else {
                      $minggu_libur = $minggu_libur;
                    }
                  }
                }
                $hke_bi = $x - $minggu_libur;
                //=======================================================================================
                $hke_sbl = $tw = $the = $tlm = 0;
                for ($i = 1; $i <= 12; $i++) {
                  if ($i == 10) {
                    $nb = 'OKTOBER';
                  } elseif ($i == 11) {
                    $nb = 'NOVEMBER';
                  } elseif ($i == 12) {
                    $nb = 'DESEMBER';
                  } else {
                    $nb = bulan_angka($i);
                  }
                  $lm = 0;
                  for ($s = 1; $s <= $x; $s++) {
                    $sl = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$i' ");
                    $w = mysqli_num_rows($sl);
                    $bd = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$i' and tgl='$s' ");
                    while ($y = mysqli_fetch_array($bd)) {
                      if ($y['ket'] == 'M' or $y['ket'] == 'L') {
                        $lm = $lm + 1;
                      } else {
                        $lm = $lm;
                      }
                    }
                  }
                  $he = $w - $lm;
                  $tw += $w;
                  $the += $he;
                  $tlm += $lm;
                  if ($i <= ($bln1 - 1)) {
                    $hke_sbl += $he;
                  } else {
                    $hke_sbl = $hke_sbl;
                  }
                  if ($i == $bln1) {
                    $bg = '#0F9';
                  } else {
                    $bg = '#FFF';
                  }
                ?>
                  <td class="td" style="position:sticky;left:0;z-index:2;text-align:left; background:<?php echo $bg ?>"><?php echo $nb ?></td>
                  <td class="td" style="text-align:center; background:<?php echo $bg ?>"><?php echo $w ?></td>
                  <td class="td" style="text-align:center; background:<?php echo $bg ?>"><?php echo $he ?></td>
                  <td class="td" style="text-align:center; background:<?php echo $bg ?>"><?php echo $lm ?></td>
                  <?php $sh = 0;
                  for ($it = 1; $it <= 31; $it++) {
                    $bd = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$i' and tgl='$it' ");
                    if (mysqli_num_rows($bd) == 0) {
                      $it1 = '';
                    } else {
                      while ($y = mysqli_fetch_array($bd)) {
                        $it1 = $y['ket'];
                        if ($y['ket'] == '') {
                          $sh = $sh;
                        } else {
                          $sh = $sh + 1;
                        }
                      }
                    }

                    if ($i == $bln1 and $it <= str_replace('tgl', '', $ptg1) and ($it1 == !'M' or $it1 == !'L')) {
                      $bg2 = '#0F9';
                      $sh = $sh + 1;
                    } elseif ($it1 == 'M' or $it1 == 'L') {
                      $bg2 = '#FC6';
                      $sh = $sh - 1;
                    } else {
                      $bg2 = '';
                      $sh = $sh;
                    }

                    if ($it1 == '' and $i == $bln1 and $it <= str_replace('tgl', '', $ptg1)) {
                      $sh1 = $sh;
                    } else {
                      $sh1 = $it1;
                    }
                  ?>
                    <td style="text-align:center; background:<?php echo $bg2 ?>"><?php echo $sh1 ?></td>
                  <?php } ?>
              <tr>
              <?php } ?>
              <td class="td" align="center" style="position:sticky;left:0;z-index:2;background:#FF9">Total Setahun</td>
              <td class="td" align="center" style="background:#FF9"><?php echo $tw ?></td>
              <td class="td" align="center" style="background:#FF9"><?php echo $the ?></td>
              <td class="td" align="center" style="background:#FF9"><?php echo $tlm ?></td>
              <td class="td" align="center" style="background:#FF9" colspan="31"></td>
              <tr>
                <td class="td" align="center" colspan="2">Sisa HKE Bi</td>
                <td class="td" align="center" colspan="2"><?php echo $hke_bi . ' - ' . $terpakai_hke_bi . ' = ' . ($hke_bi - $terpakai_hke_bi) . ' hari'; ?></td>
                <td class="td" align="center" colspan="31"></td>
              <tr>
                <td class="td" align="center" colspan="2">Sisa HKE sdBi</td>
                <td class="td" align="center" colspan="2"><?php echo $the . ' - ' . ($hke_sbl + $terpakai_hke_bi) . ' = ' . ($the - ($hke_sbl + $terpakai_hke_bi)) . ' hari'; ?></td>
                <td class="td" align="center" colspan="31"></td>

              </tr>
            </table>
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div><!-- End Disabled Backdrop Modal-->

  <?php if (isset($_GET['c']) == '') { ?>
    <link rel="stylesheet" type="text/css" href="DataTables/datatables.min.css" />
    <script type="text/javascript" src="DataTables/datatables.min.js"></script>
  <?php } ?>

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
                    <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">UNIT</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="3">LUAS<br><?php echo $thn1 ?></th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="2">AKTUAL</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="2">BUDGET</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="12">PRODUKSI <?php echo $thn1 ?></th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="3">GROWTH (%)</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="2">ACH (%)</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="3">YIELD<br><?php echo $thn1 ?><br>sdBi</th>
                  </tr>
                  <tr style="border: 1px solid black">
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="2"><?php echo $thn2 ?></th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="2"><?php echo $thn1 ?></th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="9">AKTUAL BULAN INI PERTANGGAL</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="3">TOTAL</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="2"><?php echo $thn2 ?></th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;"><?php echo $thn1 ?></th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="2">vs BGT</th>
                  </tr>
                  <tr style="border: 1px solid black">
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">sdHi</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">sdBi</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">sdHi</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">sdBi</th>
                    <?php
                    if ($w0 <= 5) {
                      $wa = 1;
                      $wb = 5;
                    } else {
                      $wa = $w0 - 4;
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

                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Hi</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">HL</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Var</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Hi-HL</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">BL</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">sdHi</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">sdBi</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">sdHi</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">sdBi</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Bi-BL</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">sdHi</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">sdBi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $no = 0;
                  if ($pu == 'BGA') {
                    $rg = mysqli_query($conn, "SELECT nama_region FROM db_region where em='BGA' or em='REGION' order by bg ");
                    $luas_panen = mysqli_query($conn, "SELECT * FROM db_panen_bln where tahun='$thn1' and id_detail='LSTM'");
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
                  } elseif ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU') {
                    $rg = mysqli_query($conn, "SELECT nama_region FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='ESTATE') order by data_order,kelompok ");
                    $luas_panen = mysqli_query($conn, "SELECT * FROM db_panen_bln where tahun='$thn1' and id_detail='LSTM' ");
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
                  } elseif (substr($pu, 0, 3) == 'REG') {
                    $rg = mysqli_query($conn, "SELECT nama_region FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or (rank='ESTATE' and reg='$pu') order by data_order,kelompok ");
                    $luas_panen = mysqli_query($conn, "SELECT * FROM db_panen_bln where tahun='$thn1' and id_detail='LSTM' ");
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
                  } elseif (substr($pu, 0, 4) == 'Area') {
                    $rg = mysqli_query($conn, "SELECT nama_region FROM db_region where nama_region='$pu' or (ar='$pu' and em='ESTATE') or (ar='$pu' and em='DIVISI' and kkr='AKTIF') order by ar ");
                    $luas_panen = mysqli_query($conn, "SELECT * FROM db_panen_bln where tahun='$thn1' and id_detail='LSTM' ");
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
                  } elseif (substr($pu, 0, 3) <> 'BGA' or substr($pu, 0, 3) <> 'REG' or substr($pu, 0, 3) <> 'Are' or substr($pu, 0, 3) <> 'KAL' or substr($pu, 0, 3) <> 'RIA') {
                    $rg = mysqli_query($conn, "SELECT nama_region FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");
                    $luas_panen = mysqli_query($conn, "SELECT * FROM db_panen_bln where tahun='$thn1' and id_detail='LSTM' ");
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
                        $ls += (float)$l['b1'];
                      } elseif ($l['id_lokasi'] == $region) {
                        $ls += (float)$l['b1'];
                      } elseif ($l['id_region'] == $region) {
                        $ls += (float)$l['b1'];
                      } elseif ($l['id_area'] == $region) {
                        $ls += (float)$l['b1'];
                      } elseif (substr($l['estate'], 0, 4) == $region && substr($region, 0, 3) !== 'REG' && substr($region, 0, 3) !== 'KAL' && substr($region, 0, 3) !== 'RIA' && substr($region, 0, 3) !== 'BGA') {
                        $ls += (float)$l['b1'];
                      } elseif ($l['estate'] ==  $region && substr($region, 0, 3) !== 'REG' && substr($region, 0, 3) !== 'KAL' && substr($region, 0, 3) !== 'RIA' && substr($region, 0, 3) !== 'BGA') {
                        $ls += (float)$l['b1'];
                      }
                      if ($b == $a) {
                        $luas = $ls;
                        $data[$key] += ['luas' => $luas];
                      }
                    }






                    $tg1 = 0;
                    $tg2 = 0;
                    $c = $vpt1->num_rows - 1;
                    foreach ($vpt1 as $d => $pt1) {
                      if ($region == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
                        $tg1 += (float)$pt1[$ptg1];
                        $tg2 += (float)$pt1[$ptg2];
                      } elseif ($pt1['id_lokasi'] == $region) {
                        $tg1 += (float)$pt1[$ptg1];
                        $tg2 += (float)$pt1[$ptg2];
                      } elseif ($pt1['id_region'] == $region) {
                        $tg1 += (float)$pt1[$ptg1];
                        $tg2 += (float)$pt1[$ptg2];
                      } elseif ($pt1['id_area'] == $region) {
                        $tg1 += (float)$pt1[$ptg1];
                        $tg2 += (float)$pt1[$ptg2];
                      } elseif (substr($pt1['estate'], 0, 4) == $region) {
                        $tg1 += (float)$pt1[$ptg1];
                        $tg2 += (float)$pt1[$ptg2];
                      } elseif ($pt1['estate'] ==  $region) {
                        $tg1 += (float)$pt1[$ptg1];
                        $tg2 += (float)$pt1[$ptg2];
                      }
                      if ($d == $c) {
                        $hi =  $tg1;
                        $hl =  $tg2;
                        $data[$key] += ['hi' => $hi, 'hl' => $hl];
                      }
                    }

                    $bti = 0;
                    $e = $vpt8->num_rows - 1;
                    foreach ($vpt8 as $f => $pt2) {
                      if ($region == 'BGA' && ($pt2['id_lokasi'] == 'KALTENG' || $pt2['id_lokasi'] == 'KALBAR' || $pt2['id_lokasi'] == 'RIAU')) {
                        $bti += (float)$pt2[$bl];
                      } elseif ($pt2['id_lokasi'] == $region) {
                        $bti += (float)$pt2[$bl];
                      } elseif ($pt2['id_region'] == $region) {
                        $bti += (float)$pt2[$bl];
                      } elseif ($pt2['id_area'] == $region) {
                        $bti += (float)$pt2[$bl];
                      } elseif (substr($pt2['estate'], 0, 4) == $region) {
                        $bti += (float)$pt2[$bl];
                      } elseif ($pt2['estate'] ==  $region) {
                        $bti += (float)$pt2[$bl];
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
                        $hb += (float)$pt3[$bl];
                      } elseif ($pt3['id_lokasi'] == $region) {
                        $hb += (float)$pt3[$bl];
                      } elseif ($pt3['id_region'] == $region) {
                        $hb += (float)$pt3[$bl];
                      } elseif ($pt3['id_area'] == $region) {
                        $hb += (float)$pt3[$bl];
                      } elseif (substr($pt3['estate'], 0, 4) == $region) {
                        $hb += (float)$pt3[$bl];
                      } elseif ($pt3['estate'] ==  $region) {
                        $hb += (float)$pt3[$bl];
                      }
                      if ($f == $e) {
                        $hbl = $hb;
                        $data[$key] += ['hbl' => $hbl];
                      }
                    }



                    $atlsdh = 0;
                    $i = $vpt2->num_rows - 1;
                    foreach ($vpt2 as $j => $pt22) {
                      if ($w0 == '01') {
                        $tsdhi = (float)$pt22['tgl1'];
                      } elseif ($w0 == '02') {
                        $tsdhi = (float)$pt22['tgl1'] + (float)$pt22['tgl2'];
                      } elseif ($w0 == '03') {
                        $tsdhi = (float)$pt22['tgl1'] + (float)$pt22['tgl2'] + (float)$pt22['tgl3'];
                      } elseif ($w0 == '04') {
                        $tsdhi = (float)$pt22['tgl1'] + (float)$pt22['tgl2'] + (float)$pt22['tgl3'] + (float)$pt22['tgl4'];
                      } elseif ($w0 == '05') {
                        $tsdhi = (float)$pt22['tgl1'] + (float)$pt22['tgl2'] + (float)$pt22['tgl3'] + (float)$pt22['tgl4'] + (float)$pt22['tgl5'];
                      } elseif ($w0 == '06') {
                        $tsdhi = (float)$pt22['tgl1'] + (float)$pt22['tgl2'] + (float)$pt22['tgl3'] + (float)$pt22['tgl4'] + (float)$pt22['tgl5'] + (float)$pt22['tgl6'];
                      } elseif ($w0 == '07') {
                        $tsdhi = (float)$pt22['tgl1'] + (float)$pt22['tgl2'] + (float)$pt22['tgl3'] + (float)$pt22['tgl4'] + (float)$pt22['tgl5'] + (float)$pt22['tgl6'] + (float)$pt22['tgl7'];
                      } elseif ($w0 == '08') {
                        $tsdhi = (float)$pt22['tgl1'] + (float)$pt22['tgl2'] + (float)$pt22['tgl3'] + (float)$pt22['tgl4'] + (float)$pt22['tgl5'] + (float)$pt22['tgl6'] + (float)$pt22['tgl7'] + (float)$pt22['tgl8'];
                      } elseif ($w0 == '09') {
                        $tsdhi = (float)$pt22['tgl1'] + (float)$pt22['tgl2'] + (float)$pt22['tgl3'] + (float)$pt22['tgl4'] + (float)$pt22['tgl5'] + (float)$pt22['tgl6'] + (float)$pt22['tgl7'] + (float)$pt22['tgl8'] + (float)$pt22['tgl9'];
                      } elseif ($w0 == '10') {
                        $tsdhi = (float)$pt22['tgl1'] + (float)$pt22['tgl2'] + (float)$pt22['tgl3'] + (float)$pt22['tgl4'] + (float)$pt22['tgl5'] + (float)$pt22['tgl6'] + (float)$pt22['tgl7'] + (float)$pt22['tgl8'] + (float)$pt22['tgl9'] + (float)$pt22['tgl10'];
                      } elseif ($w0 == '11') {
                        $tsdhi = (float)$pt22['tgl1'] + (float)$pt22['tgl2'] + (float)$pt22['tgl3'] + (float)$pt22['tgl4'] + (float)$pt22['tgl5'] + (float)$pt22['tgl6'] + (float)$pt22['tgl7'] + (float)$pt22['tgl8'] + (float)$pt22['tgl9'] + (float)$pt22['tgl10'] + (float)$pt22['tgl11'];
                      } elseif ($w0 == '12') {
                        $tsdhi = (float)$pt22['tgl1'] + (float)$pt22['tgl2'] + (float)$pt22['tgl3'] + (float)$pt22['tgl4'] + (float)$pt22['tgl5'] + (float)$pt22['tgl6'] + (float)$pt22['tgl7'] + (float)$pt22['tgl8'] + (float)$pt22['tgl9'] + (float)$pt22['tgl10'] + (float)$pt22['tgl11'] + (float)$pt22['tgl12'];
                      } elseif ($w0 == '13') {
                        $tsdhi = (float)$pt22['tgl1'] + (float)$pt22['tgl2'] + (float)$pt22['tgl3'] + (float)$pt22['tgl4'] + (float)$pt22['tgl5'] + (float)$pt22['tgl6'] + (float)$pt22['tgl7'] + (float)$pt22['tgl8'] + (float)$pt22['tgl9'] + (float)$pt22['tgl10'] + (float)$pt22['tgl11'] + (float)$pt22['tgl12'] + (float)$pt22['tgl13'];
                      } elseif ($w0 == '14') {
                        $tsdhi = (float)$pt22['tgl1'] + (float)$pt22['tgl2'] + (float)$pt22['tgl3'] + (float)$pt22['tgl4'] + (float)$pt22['tgl5'] + (float)$pt22['tgl6'] + (float)$pt22['tgl7'] + (float)$pt22['tgl8'] + (float)$pt22['tgl9'] + (float)$pt22['tgl10'] + (float)$pt22['tgl11'] + (float)$pt22['tgl12'] + (float)$pt22['tgl13'] + (float)$pt22['tgl14'];
                      } elseif ($w0 == '15') {
                        $tsdhi = (float)$pt22['tgl1'] + (float)$pt22['tgl2'] + (float)$pt22['tgl3'] + (float)$pt22['tgl4'] + (float)$pt22['tgl5'] + (float)$pt22['tgl6'] + (float)$pt22['tgl7'] + (float)$pt22['tgl8'] + (float)$pt22['tgl9'] + (float)$pt22['tgl10'] + (float)$pt22['tgl11'] + (float)$pt22['tgl12'] + (float)$pt22['tgl13'] + (float)$pt22['tgl14'] + (float)$pt22['tgl15'];
                      } elseif ($w0 == '16') {
                        $tsdhi = (float)$pt22['tgl1'] + (float)$pt22['tgl2'] + (float)$pt22['tgl3'] + (float)$pt22['tgl4'] + (float)$pt22['tgl5'] + (float)$pt22['tgl6'] + (float)$pt22['tgl7'] + (float)$pt22['tgl8'] + (float)$pt22['tgl9'] + (float)$pt22['tgl10'] + (float)$pt22['tgl11'] + (float)$pt22['tgl12'] + (float)$pt22['tgl13'] + (float)$pt22['tgl14'] + (float)$pt22['tgl15'] + (float)$pt22['tgl16'];
                      } elseif ($w0 == '17') {
                        $tsdhi = (float)$pt22['tgl1'] + (float)$pt22['tgl2'] + (float)$pt22['tgl3'] + (float)$pt22['tgl4'] + (float)$pt22['tgl5'] + (float)$pt22['tgl6'] + (float)$pt22['tgl7'] + (float)$pt22['tgl8'] + (float)$pt22['tgl9'] + (float)$pt22['tgl10'] + (float)$pt22['tgl11'] + (float)$pt22['tgl12'] + (float)$pt22['tgl13'] + (float)$pt22['tgl14'] + (float)$pt22['tgl15'] + (float)$pt22['tgl16'] + (float)$pt22['tgl17'];
                      } elseif ($w0 == '18') {
                        $tsdhi = (float)$pt22['tgl1'] + (float)$pt22['tgl2'] + (float)$pt22['tgl3'] + (float)$pt22['tgl4'] + (float)$pt22['tgl5'] + (float)$pt22['tgl6'] + (float)$pt22['tgl7'] + (float)$pt22['tgl8'] + (float)$pt22['tgl9'] + (float)$pt22['tgl10'] + (float)$pt22['tgl11'] + (float)$pt22['tgl12'] + (float)$pt22['tgl13'] + (float)$pt22['tgl14'] + (float)$pt22['tgl15'] + (float)$pt22['tgl16'] + (float)$pt22['tgl17'] + (float)$pt22['tgl18'];
                      } elseif ($w0 == '19') {
                        $tsdhi = (float)$pt22['tgl1'] + (float)$pt22['tgl2'] + (float)$pt22['tgl3'] + (float)$pt22['tgl4'] + (float)$pt22['tgl5'] + (float)$pt22['tgl6'] + (float)$pt22['tgl7'] + (float)$pt22['tgl8'] + (float)$pt22['tgl9'] + (float)$pt22['tgl10'] + (float)$pt22['tgl11'] + (float)$pt22['tgl12'] + (float)$pt22['tgl13'] + (float)$pt22['tgl14'] + (float)$pt22['tgl15'] + (float)$pt22['tgl16'] + (float)$pt22['tgl17'] + (float)$pt22['tgl18'] + (float)$pt22['tgl19'];
                      } elseif ($w0 == '20') {
                        $tsdhi = (float)$pt22['tgl1'] + (float)$pt22['tgl2'] + (float)$pt22['tgl3'] + (float)$pt22['tgl4'] + (float)$pt22['tgl5'] + (float)$pt22['tgl6'] + (float)$pt22['tgl7'] + (float)$pt22['tgl8'] + (float)$pt22['tgl9'] + (float)$pt22['tgl10'] + (float)$pt22['tgl11'] + (float)$pt22['tgl12'] + (float)$pt22['tgl13'] + (float)$pt22['tgl14'] + (float)$pt22['tgl15'] + (float)$pt22['tgl16'] + (float)$pt22['tgl17'] + (float)$pt22['tgl18'] + (float)$pt22['tgl19'] + (float)$pt22['tgl20'];
                      } elseif ($w0 == '21') {
                        $tsdhi = (float)$pt22['tgl1'] + (float)$pt22['tgl2'] + (float)$pt22['tgl3'] + (float)$pt22['tgl4'] + (float)$pt22['tgl5'] + (float)$pt22['tgl6'] + (float)$pt22['tgl7'] + (float)$pt22['tgl8'] + (float)$pt22['tgl9'] + (float)$pt22['tgl10'] + (float)$pt22['tgl11'] + (float)$pt22['tgl12'] + (float)$pt22['tgl13'] + (float)$pt22['tgl14'] + (float)$pt22['tgl15'] + (float)$pt22['tgl16'] + (float)$pt22['tgl17'] + (float)$pt22['tgl18'] + (float)$pt22['tgl19'] + (float)$pt22['tgl20'] + (float)$pt22['tgl21'];
                      } elseif ($w0 == '22') {
                        $tsdhi = (float)$pt22['tgl1'] + (float)$pt22['tgl2'] + (float)$pt22['tgl3'] + (float)$pt22['tgl4'] + (float)$pt22['tgl5'] + (float)$pt22['tgl6'] + (float)$pt22['tgl7'] + (float)$pt22['tgl8'] + (float)$pt22['tgl9'] + (float)$pt22['tgl10'] + (float)$pt22['tgl11'] + (float)$pt22['tgl12'] + (float)$pt22['tgl13'] + (float)$pt22['tgl14'] + (float)$pt22['tgl15'] + (float)$pt22['tgl16'] + (float)$pt22['tgl17'] + (float)$pt22['tgl18'] + (float)$pt22['tgl19'] + (float)$pt22['tgl20'] + (float)$pt22['tgl21'] + (float)$pt22['tgl22'];
                      } elseif ($w0 == '23') {
                        $tsdhi = (float)$pt22['tgl1'] + (float)$pt22['tgl2'] + (float)$pt22['tgl3'] + (float)$pt22['tgl4'] + (float)$pt22['tgl5'] + (float)$pt22['tgl6'] + (float)$pt22['tgl7'] + (float)$pt22['tgl8'] + (float)$pt22['tgl9'] + (float)$pt22['tgl10'] + (float)$pt22['tgl11'] + (float)$pt22['tgl12'] + (float)$pt22['tgl13'] + (float)$pt22['tgl14'] + (float)$pt22['tgl15'] + (float)$pt22['tgl16'] + (float)$pt22['tgl17'] + (float)$pt22['tgl18'] + (float)$pt22['tgl19'] + (float)$pt22['tgl20'] + (float)$pt22['tgl21'] + (float)$pt22['tgl22'] + (float)$pt22['tgl23'];
                      } elseif ($w0 == '24') {
                        $tsdhi = (float)$pt22['tgl1'] + (float)$pt22['tgl2'] + (float)$pt22['tgl3'] + (float)$pt22['tgl4'] + (float)$pt22['tgl5'] + (float)$pt22['tgl6'] + (float)$pt22['tgl7'] + (float)$pt22['tgl8'] + (float)$pt22['tgl9'] + (float)$pt22['tgl10'] + (float)$pt22['tgl11'] + (float)$pt22['tgl12'] + (float)$pt22['tgl13'] + (float)$pt22['tgl14'] + (float)$pt22['tgl15'] + (float)$pt22['tgl16'] + (float)$pt22['tgl17'] + (float)$pt22['tgl18'] + (float)$pt22['tgl19'] + (float)$pt22['tgl20'] + (float)$pt22['tgl21'] + (float)$pt22['tgl22'] + (float)$pt22['tgl23'] + (float)$pt22['tgl24'];
                      } elseif ($w0 == '25') {
                        $tsdhi = (float)$pt22['tgl1'] + (float)$pt22['tgl2'] + (float)$pt22['tgl3'] + (float)$pt22['tgl4'] + (float)$pt22['tgl5'] + (float)$pt22['tgl6'] + (float)$pt22['tgl7'] + (float)$pt22['tgl8'] + (float)$pt22['tgl9'] + (float)$pt22['tgl10'] + (float)$pt22['tgl11'] + (float)$pt22['tgl12'] + (float)$pt22['tgl13'] + (float)$pt22['tgl14'] + (float)$pt22['tgl15'] + (float)$pt22['tgl16'] + (float)$pt22['tgl17'] + (float)$pt22['tgl18'] + (float)$pt22['tgl19'] + (float)$pt22['tgl20'] + (float)$pt22['tgl21'] + (float)$pt22['tgl22'] + (float)$pt22['tgl23'] + (float)$pt22['tgl24'] + (float)$pt22['tgl25'];
                      } elseif ($w0 == '26') {
                        $tsdhi = (float)$pt22['tgl1'] + (float)$pt22['tgl2'] + (float)$pt22['tgl3'] + (float)$pt22['tgl4'] + (float)$pt22['tgl5'] + (float)$pt22['tgl6'] + (float)$pt22['tgl7'] + (float)$pt22['tgl8'] + (float)$pt22['tgl9'] + (float)$pt22['tgl10'] + (float)$pt22['tgl11'] + (float)$pt22['tgl12'] + (float)$pt22['tgl13'] + (float)$pt22['tgl14'] + (float)$pt22['tgl15'] + (float)$pt22['tgl16'] + (float)$pt22['tgl17'] + (float)$pt22['tgl18'] + (float)$pt22['tgl19'] + (float)$pt22['tgl20'] + (float)$pt22['tgl21'] + (float)$pt22['tgl22'] + (float)$pt22['tgl23'] + (float)$pt22['tgl24'] + (float)$pt22['tgl25'] + (float)$pt22['tgl26'];
                      } elseif ($w0 == '27') {
                        $tsdhi = (float)$pt22['tgl1'] + (float)$pt22['tgl2'] + (float)$pt22['tgl3'] + (float)$pt22['tgl4'] + (float)$pt22['tgl5'] + (float)$pt22['tgl6'] + (float)$pt22['tgl7'] + (float)$pt22['tgl8'] + (float)$pt22['tgl9'] + (float)$pt22['tgl10'] + (float)$pt22['tgl11'] + (float)$pt22['tgl12'] + (float)$pt22['tgl13'] + (float)$pt22['tgl14'] + (float)$pt22['tgl15'] + (float)$pt22['tgl16'] + (float)$pt22['tgl17'] + (float)$pt22['tgl18'] + (float)$pt22['tgl19'] + (float)$pt22['tgl20'] + (float)$pt22['tgl21'] + (float)$pt22['tgl22'] + (float)$pt22['tgl23'] + (float)$pt22['tgl24'] + (float)$pt22['tgl25'] + (float)$pt22['tgl26'] + (float)$pt22['tgl27'];
                      } elseif ($w0 == '28') {
                        $tsdhi = (float)$pt22['tgl1'] + (float)$pt22['tgl2'] + (float)$pt22['tgl3'] + (float)$pt22['tgl4'] + (float)$pt22['tgl5'] + (float)$pt22['tgl6'] + (float)$pt22['tgl7'] + (float)$pt22['tgl8'] + (float)$pt22['tgl9'] + (float)$pt22['tgl10'] + (float)$pt22['tgl11'] + (float)$pt22['tgl12'] + (float)$pt22['tgl13'] + (float)$pt22['tgl14'] + (float)$pt22['tgl15'] + (float)$pt22['tgl16'] + (float)$pt22['tgl17'] + (float)$pt22['tgl18'] + (float)$pt22['tgl19'] + (float)$pt22['tgl20'] + (float)$pt22['tgl21'] + (float)$pt22['tgl22'] + (float)$pt22['tgl23'] + (float)$pt22['tgl24'] + (float)$pt22['tgl25'] + (float)$pt22['tgl26'] + (float)$pt22['tgl27'] + (float)$pt22['tgl28'];
                      } elseif ($w0 == '29') {
                        $tsdhi = (float)$pt22['tgl1'] + (float)$pt22['tgl2'] + (float)$pt22['tgl3'] + (float)$pt22['tgl4'] + (float)$pt22['tgl5'] + (float)$pt22['tgl6'] + (float)$pt22['tgl7'] + (float)$pt22['tgl8'] + (float)$pt22['tgl9'] + (float)$pt22['tgl10'] + (float)$pt22['tgl11'] + (float)$pt22['tgl12'] + (float)$pt22['tgl13'] + (float)$pt22['tgl14'] + (float)$pt22['tgl15'] + (float)$pt22['tgl16'] + (float)$pt22['tgl17'] + (float)$pt22['tgl18'] + (float)$pt22['tgl19'] + (float)$pt22['tgl20'] + (float)$pt22['tgl21'] + (float)$pt22['tgl22'] + (float)$pt22['tgl23'] + (float)$pt22['tgl24'] + (float)$pt22['tgl25'] + (float)$pt22['tgl26'] + (float)$pt22['tgl27'] + (float)$pt22['tgl28'] + (float)$pt22['tgl29'];
                      } elseif ($w0 == '30') {
                        $tsdhi = (float)$pt22['tgl1'] + (float)$pt22['tgl2'] + (float)$pt22['tgl3'] + (float)$pt22['tgl4'] + (float)$pt22['tgl5'] + (float)$pt22['tgl6'] + (float)$pt22['tgl7'] + (float)$pt22['tgl8'] + (float)$pt22['tgl9'] + (float)$pt22['tgl10'] + (float)$pt22['tgl11'] + (float)$pt22['tgl12'] + (float)$pt22['tgl13'] + (float)$pt22['tgl14'] + (float)$pt22['tgl15'] + (float)$pt22['tgl16'] + (float)$pt22['tgl17'] + (float)$pt22['tgl18'] + (float)$pt22['tgl19'] + (float)$pt22['tgl20'] + (float)$pt22['tgl21'] + (float)$pt22['tgl22'] + (float)$pt22['tgl23'] + (float)$pt22['tgl24'] + (float)$pt22['tgl25'] + (float)$pt22['tgl26'] + (float)$pt22['tgl27'] + (float)$pt22['tgl28'] + (float)$pt22['tgl29'] + (float)$pt22['tgl30'];
                      } elseif ($w0 == '31') {
                        $tsdhi = (float)$pt22['tgl1'] + (float)$pt22['tgl2'] + (float)$pt22['tgl3'] + (float)$pt22['tgl4'] + (float)$pt22['tgl5'] + (float)$pt22['tgl6'] + (float)$pt22['tgl7'] + (float)$pt22['tgl8'] + (float)$pt22['tgl9'] + (float)$pt22['tgl10'] + (float)$pt22['tgl11'] + (float)$pt22['tgl12'] + (float)$pt22['tgl13'] + (float)$pt22['tgl14'] + (float)$pt22['tgl15'] + (float)$pt22['tgl16'] + (float)$pt22['tgl17'] + (float)$pt22['tgl18'] + (float)$pt22['tgl19'] + (float)$pt22['tgl20'] + (float)$pt22['tgl21'] + (float)$pt22['tgl22'] + (float)$pt22['tgl23'] + (float)$pt22['tgl24'] + (float)$pt22['tgl25'] + (float)$pt22['tgl26'] + (float)$pt22['tgl27'] + (float)$pt22['tgl28'] + (float)$pt22['tgl29'] + (float)$pt22['tgl30'] + (float)$pt22['tgl31'];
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
                      } elseif ($pt22['estate'] ==  $region) {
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
                        $tsdhi = (float)$pt23['tgl1'];
                      } elseif ($w0 == '02') {
                        $tsdhi = (float)$pt23['tgl1'] + (float)$pt23['tgl2'];
                      } elseif ($w0 == '03') {
                        $tsdhi = (float)$pt23['tgl1'] + (float)$pt23['tgl2'] + (float)$pt23['tgl3'];
                      } elseif ($w0 == '04') {
                        $tsdhi = (float)$pt23['tgl1'] + (float)$pt23['tgl2'] + (float)$pt23['tgl3'] + (float)$pt23['tgl4'];
                      } elseif ($w0 == '05') {
                        $tsdhi = (float)$pt23['tgl1'] + (float)$pt23['tgl2'] + (float)$pt23['tgl3'] + (float)$pt23['tgl4'] + (float)$pt23['tgl5'];
                      } elseif ($w0 == '06') {
                        $tsdhi = (float)$pt23['tgl1'] + (float)$pt23['tgl2'] + (float)$pt23['tgl3'] + (float)$pt23['tgl4'] + (float)$pt23['tgl5'] + (float)$pt23['tgl6'];
                      } elseif ($w0 == '07') {
                        $tsdhi = (float)$pt23['tgl1'] + (float)$pt23['tgl2'] + (float)$pt23['tgl3'] + (float)$pt23['tgl4'] + (float)$pt23['tgl5'] + (float)$pt23['tgl6'] + (float)$pt23['tgl7'];
                      } elseif ($w0 == '08') {
                        $tsdhi = (float)$pt23['tgl1'] + (float)$pt23['tgl2'] + (float)$pt23['tgl3'] + (float)$pt23['tgl4'] + (float)$pt23['tgl5'] + (float)$pt23['tgl6'] + (float)$pt23['tgl7'] + (float)$pt23['tgl8'];
                      } elseif ($w0 == '09') {
                        $tsdhi = (float)$pt23['tgl1'] + (float)$pt23['tgl2'] + (float)$pt23['tgl3'] + (float)$pt23['tgl4'] + (float)$pt23['tgl5'] + (float)$pt23['tgl6'] + (float)$pt23['tgl7'] + (float)$pt23['tgl8'] + (float)$pt23['tgl9'];
                      } elseif ($w0 == '10') {
                        $tsdhi = (float)$pt23['tgl1'] + (float)$pt23['tgl2'] + (float)$pt23['tgl3'] + (float)$pt23['tgl4'] + (float)$pt23['tgl5'] + (float)$pt23['tgl6'] + (float)$pt23['tgl7'] + (float)$pt23['tgl8'] + (float)$pt23['tgl9'] + (float)$pt23['tgl10'];
                      } elseif ($w0 == '11') {
                        $tsdhi = (float)$pt23['tgl1'] + (float)$pt23['tgl2'] + (float)$pt23['tgl3'] + (float)$pt23['tgl4'] + (float)$pt23['tgl5'] + (float)$pt23['tgl6'] + (float)$pt23['tgl7'] + (float)$pt23['tgl8'] + (float)$pt23['tgl9'] + (float)$pt23['tgl10'] + (float)$pt23['tgl11'];
                      } elseif ($w0 == '12') {
                        $tsdhi = (float)$pt23['tgl1'] + (float)$pt23['tgl2'] + (float)$pt23['tgl3'] + (float)$pt23['tgl4'] + (float)$pt23['tgl5'] + (float)$pt23['tgl6'] + (float)$pt23['tgl7'] + (float)$pt23['tgl8'] + (float)$pt23['tgl9'] + (float)$pt23['tgl10'] + (float)$pt23['tgl11'] + (float)$pt23['tgl12'];
                      } elseif ($w0 == '13') {
                        $tsdhi = (float)$pt23['tgl1'] + (float)$pt23['tgl2'] + (float)$pt23['tgl3'] + (float)$pt23['tgl4'] + (float)$pt23['tgl5'] + (float)$pt23['tgl6'] + (float)$pt23['tgl7'] + (float)$pt23['tgl8'] + (float)$pt23['tgl9'] + (float)$pt23['tgl10'] + (float)$pt23['tgl11'] + (float)$pt23['tgl12'] + (float)$pt23['tgl13'];
                      } elseif ($w0 == '14') {
                        $tsdhi = (float)$pt23['tgl1'] + (float)$pt23['tgl2'] + (float)$pt23['tgl3'] + (float)$pt23['tgl4'] + (float)$pt23['tgl5'] + (float)$pt23['tgl6'] + (float)$pt23['tgl7'] + (float)$pt23['tgl8'] + (float)$pt23['tgl9'] + (float)$pt23['tgl10'] + (float)$pt23['tgl11'] + (float)$pt23['tgl12'] + (float)$pt23['tgl13'] + (float)$pt23['tgl14'];
                      } elseif ($w0 == '15') {
                        $tsdhi = (float)$pt23['tgl1'] + (float)$pt23['tgl2'] + (float)$pt23['tgl3'] + (float)$pt23['tgl4'] + (float)$pt23['tgl5'] + (float)$pt23['tgl6'] + (float)$pt23['tgl7'] + (float)$pt23['tgl8'] + (float)$pt23['tgl9'] + (float)$pt23['tgl10'] + (float)$pt23['tgl11'] + (float)$pt23['tgl12'] + (float)$pt23['tgl13'] + (float)$pt23['tgl14'] + (float)$pt23['tgl15'];
                      } elseif ($w0 == '16') {
                        $tsdhi = (float)$pt23['tgl1'] + (float)$pt23['tgl2'] + (float)$pt23['tgl3'] + (float)$pt23['tgl4'] + (float)$pt23['tgl5'] + (float)$pt23['tgl6'] + (float)$pt23['tgl7'] + (float)$pt23['tgl8'] + (float)$pt23['tgl9'] + (float)$pt23['tgl10'] + (float)$pt23['tgl11'] + (float)$pt23['tgl12'] + (float)$pt23['tgl13'] + (float)$pt23['tgl14'] + (float)$pt23['tgl15'] + (float)$pt23['tgl16'];
                      } elseif ($w0 == '17') {
                        $tsdhi = (float)$pt23['tgl1'] + (float)$pt23['tgl2'] + (float)$pt23['tgl3'] + (float)$pt23['tgl4'] + (float)$pt23['tgl5'] + (float)$pt23['tgl6'] + (float)$pt23['tgl7'] + (float)$pt23['tgl8'] + (float)$pt23['tgl9'] + (float)$pt23['tgl10'] + (float)$pt23['tgl11'] + (float)$pt23['tgl12'] + (float)$pt23['tgl13'] + (float)$pt23['tgl14'] + (float)$pt23['tgl15'] + (float)$pt23['tgl16'] + (float)$pt23['tgl17'];
                      } elseif ($w0 == '18') {
                        $tsdhi = (float)$pt23['tgl1'] + (float)$pt23['tgl2'] + (float)$pt23['tgl3'] + (float)$pt23['tgl4'] + (float)$pt23['tgl5'] + (float)$pt23['tgl6'] + (float)$pt23['tgl7'] + (float)$pt23['tgl8'] + (float)$pt23['tgl9'] + (float)$pt23['tgl10'] + (float)$pt23['tgl11'] + (float)$pt23['tgl12'] + (float)$pt23['tgl13'] + (float)$pt23['tgl14'] + (float)$pt23['tgl15'] + (float)$pt23['tgl16'] + (float)$pt23['tgl17'] + (float)$pt23['tgl18'];
                      } elseif ($w0 == '19') {
                        $tsdhi = (float)$pt23['tgl1'] + (float)$pt23['tgl2'] + (float)$pt23['tgl3'] + (float)$pt23['tgl4'] + (float)$pt23['tgl5'] + (float)$pt23['tgl6'] + (float)$pt23['tgl7'] + (float)$pt23['tgl8'] + (float)$pt23['tgl9'] + (float)$pt23['tgl10'] + (float)$pt23['tgl11'] + (float)$pt23['tgl12'] + (float)$pt23['tgl13'] + (float)$pt23['tgl14'] + (float)$pt23['tgl15'] + (float)$pt23['tgl16'] + (float)$pt23['tgl17'] + (float)$pt23['tgl18'] + (float)$pt23['tgl19'];
                      } elseif ($w0 == '20') {
                        $tsdhi = (float)$pt23['tgl1'] + (float)$pt23['tgl2'] + (float)$pt23['tgl3'] + (float)$pt23['tgl4'] + (float)$pt23['tgl5'] + (float)$pt23['tgl6'] + (float)$pt23['tgl7'] + (float)$pt23['tgl8'] + (float)$pt23['tgl9'] + (float)$pt23['tgl10'] + (float)$pt23['tgl11'] + (float)$pt23['tgl12'] + (float)$pt23['tgl13'] + (float)$pt23['tgl14'] + (float)$pt23['tgl15'] + (float)$pt23['tgl16'] + (float)$pt23['tgl17'] + (float)$pt23['tgl18'] + (float)$pt23['tgl19'] + (float)$pt23['tgl20'];
                      } elseif ($w0 == '21') {
                        $tsdhi = (float)$pt23['tgl1'] + (float)$pt23['tgl2'] + (float)$pt23['tgl3'] + (float)$pt23['tgl4'] + (float)$pt23['tgl5'] + (float)$pt23['tgl6'] + (float)$pt23['tgl7'] + (float)$pt23['tgl8'] + (float)$pt23['tgl9'] + (float)$pt23['tgl10'] + (float)$pt23['tgl11'] + (float)$pt23['tgl12'] + (float)$pt23['tgl13'] + (float)$pt23['tgl14'] + (float)$pt23['tgl15'] + (float)$pt23['tgl16'] + (float)$pt23['tgl17'] + (float)$pt23['tgl18'] + (float)$pt23['tgl19'] + (float)$pt23['tgl20'] + (float)$pt23['tgl21'];
                      } elseif ($w0 == '22') {
                        $tsdhi = (float)$pt23['tgl1'] + (float)$pt23['tgl2'] + (float)$pt23['tgl3'] + (float)$pt23['tgl4'] + (float)$pt23['tgl5'] + (float)$pt23['tgl6'] + (float)$pt23['tgl7'] + (float)$pt23['tgl8'] + (float)$pt23['tgl9'] + (float)$pt23['tgl10'] + (float)$pt23['tgl11'] + (float)$pt23['tgl12'] + (float)$pt23['tgl13'] + (float)$pt23['tgl14'] + (float)$pt23['tgl15'] + (float)$pt23['tgl16'] + (float)$pt23['tgl17'] + (float)$pt23['tgl18'] + (float)$pt23['tgl19'] + (float)$pt23['tgl20'] + (float)$pt23['tgl21'] + (float)$pt23['tgl22'];
                      } elseif ($w0 == '23') {
                        $tsdhi = (float)$pt23['tgl1'] + (float)$pt23['tgl2'] + (float)$pt23['tgl3'] + (float)$pt23['tgl4'] + (float)$pt23['tgl5'] + (float)$pt23['tgl6'] + (float)$pt23['tgl7'] + (float)$pt23['tgl8'] + (float)$pt23['tgl9'] + (float)$pt23['tgl10'] + (float)$pt23['tgl11'] + (float)$pt23['tgl12'] + (float)$pt23['tgl13'] + (float)$pt23['tgl14'] + (float)$pt23['tgl15'] + (float)$pt23['tgl16'] + (float)$pt23['tgl17'] + (float)$pt23['tgl18'] + (float)$pt23['tgl19'] + (float)$pt23['tgl20'] + (float)$pt23['tgl21'] + (float)$pt23['tgl22'] + (float)$pt23['tgl23'];
                      } elseif ($w0 == '24') {
                        $tsdhi = (float)$pt23['tgl1'] + (float)$pt23['tgl2'] + (float)$pt23['tgl3'] + (float)$pt23['tgl4'] + (float)$pt23['tgl5'] + (float)$pt23['tgl6'] + (float)$pt23['tgl7'] + (float)$pt23['tgl8'] + (float)$pt23['tgl9'] + (float)$pt23['tgl10'] + (float)$pt23['tgl11'] + (float)$pt23['tgl12'] + (float)$pt23['tgl13'] + (float)$pt23['tgl14'] + (float)$pt23['tgl15'] + (float)$pt23['tgl16'] + (float)$pt23['tgl17'] + (float)$pt23['tgl18'] + (float)$pt23['tgl19'] + (float)$pt23['tgl20'] + (float)$pt23['tgl21'] + (float)$pt23['tgl22'] + (float)$pt23['tgl23'] + (float)$pt23['tgl24'];
                      } elseif ($w0 == '25') {
                        $tsdhi = (float)$pt23['tgl1'] + (float)$pt23['tgl2'] + (float)$pt23['tgl3'] + (float)$pt23['tgl4'] + (float)$pt23['tgl5'] + (float)$pt23['tgl6'] + (float)$pt23['tgl7'] + (float)$pt23['tgl8'] + (float)$pt23['tgl9'] + (float)$pt23['tgl10'] + (float)$pt23['tgl11'] + (float)$pt23['tgl12'] + (float)$pt23['tgl13'] + (float)$pt23['tgl14'] + (float)$pt23['tgl15'] + (float)$pt23['tgl16'] + (float)$pt23['tgl17'] + (float)$pt23['tgl18'] + (float)$pt23['tgl19'] + (float)$pt23['tgl20'] + (float)$pt23['tgl21'] + (float)$pt23['tgl22'] + (float)$pt23['tgl23'] + (float)$pt23['tgl24'] + (float)$pt23['tgl25'];
                      } elseif ($w0 == '26') {
                        $tsdhi = (float)$pt23['tgl1'] + (float)$pt23['tgl2'] + (float)$pt23['tgl3'] + (float)$pt23['tgl4'] + (float)$pt23['tgl5'] + (float)$pt23['tgl6'] + (float)$pt23['tgl7'] + (float)$pt23['tgl8'] + (float)$pt23['tgl9'] + (float)$pt23['tgl10'] + (float)$pt23['tgl11'] + (float)$pt23['tgl12'] + (float)$pt23['tgl13'] + (float)$pt23['tgl14'] + (float)$pt23['tgl15'] + (float)$pt23['tgl16'] + (float)$pt23['tgl17'] + (float)$pt23['tgl18'] + (float)$pt23['tgl19'] + (float)$pt23['tgl20'] + (float)$pt23['tgl21'] + (float)$pt23['tgl22'] + (float)$pt23['tgl23'] + (float)$pt23['tgl24'] + (float)$pt23['tgl25'] + (float)$pt23['tgl26'];
                      } elseif ($w0 == '27') {
                        $tsdhi = (float)$pt23['tgl1'] + (float)$pt23['tgl2'] + (float)$pt23['tgl3'] + (float)$pt23['tgl4'] + (float)$pt23['tgl5'] + (float)$pt23['tgl6'] + (float)$pt23['tgl7'] + (float)$pt23['tgl8'] + (float)$pt23['tgl9'] + (float)$pt23['tgl10'] + (float)$pt23['tgl11'] + (float)$pt23['tgl12'] + (float)$pt23['tgl13'] + (float)$pt23['tgl14'] + (float)$pt23['tgl15'] + (float)$pt23['tgl16'] + (float)$pt23['tgl17'] + (float)$pt23['tgl18'] + (float)$pt23['tgl19'] + (float)$pt23['tgl20'] + (float)$pt23['tgl21'] + (float)$pt23['tgl22'] + (float)$pt23['tgl23'] + (float)$pt23['tgl24'] + (float)$pt23['tgl25'] + (float)$pt23['tgl26'] + (float)$pt23['tgl27'];
                      } elseif ($w0 == '28') {
                        $tsdhi = (float)$pt23['tgl1'] + (float)$pt23['tgl2'] + (float)$pt23['tgl3'] + (float)$pt23['tgl4'] + (float)$pt23['tgl5'] + (float)$pt23['tgl6'] + (float)$pt23['tgl7'] + (float)$pt23['tgl8'] + (float)$pt23['tgl9'] + (float)$pt23['tgl10'] + (float)$pt23['tgl11'] + (float)$pt23['tgl12'] + (float)$pt23['tgl13'] + (float)$pt23['tgl14'] + (float)$pt23['tgl15'] + (float)$pt23['tgl16'] + (float)$pt23['tgl17'] + (float)$pt23['tgl18'] + (float)$pt23['tgl19'] + (float)$pt23['tgl20'] + (float)$pt23['tgl21'] + (float)$pt23['tgl22'] + (float)$pt23['tgl23'] + (float)$pt23['tgl24'] + (float)$pt23['tgl25'] + (float)$pt23['tgl26'] + (float)$pt23['tgl27'] + (float)$pt23['tgl28'];
                      } elseif ($w0 == '29') {
                        $tsdhi = (float)$pt23['tgl1'] + (float)$pt23['tgl2'] + (float)$pt23['tgl3'] + (float)$pt23['tgl4'] + (float)$pt23['tgl5'] + (float)$pt23['tgl6'] + (float)$pt23['tgl7'] + (float)$pt23['tgl8'] + (float)$pt23['tgl9'] + (float)$pt23['tgl10'] + (float)$pt23['tgl11'] + (float)$pt23['tgl12'] + (float)$pt23['tgl13'] + (float)$pt23['tgl14'] + (float)$pt23['tgl15'] + (float)$pt23['tgl16'] + (float)$pt23['tgl17'] + (float)$pt23['tgl18'] + (float)$pt23['tgl19'] + (float)$pt23['tgl20'] + (float)$pt23['tgl21'] + (float)$pt23['tgl22'] + (float)$pt23['tgl23'] + (float)$pt23['tgl24'] + (float)$pt23['tgl25'] + (float)$pt23['tgl26'] + (float)$pt23['tgl27'] + (float)$pt23['tgl28'] + (float)$pt23['tgl29'];
                      } elseif ($w0 == '30') {
                        $tsdhi = (float)$pt23['tgl1'] + (float)$pt23['tgl2'] + (float)$pt23['tgl3'] + (float)$pt23['tgl4'] + (float)$pt23['tgl5'] + (float)$pt23['tgl6'] + (float)$pt23['tgl7'] + (float)$pt23['tgl8'] + (float)$pt23['tgl9'] + (float)$pt23['tgl10'] + (float)$pt23['tgl11'] + (float)$pt23['tgl12'] + (float)$pt23['tgl13'] + (float)$pt23['tgl14'] + (float)$pt23['tgl15'] + (float)$pt23['tgl16'] + (float)$pt23['tgl17'] + (float)$pt23['tgl18'] + (float)$pt23['tgl19'] + (float)$pt23['tgl20'] + (float)$pt23['tgl21'] + (float)$pt23['tgl22'] + (float)$pt23['tgl23'] + (float)$pt23['tgl24'] + (float)$pt23['tgl25'] + (float)$pt23['tgl26'] + (float)$pt23['tgl27'] + (float)$pt23['tgl28'] + (float)$pt23['tgl29'] + (float)$pt23['tgl30'];
                      } elseif ($w0 == '31') {
                        $tsdhi = (float)$pt23['tgl1'] + (float)$pt23['tgl2'] + (float)$pt23['tgl3'] + (float)$pt23['tgl4'] + (float)$pt23['tgl5'] + (float)$pt23['tgl6'] + (float)$pt23['tgl7'] + (float)$pt23['tgl8'] + (float)$pt23['tgl9'] + (float)$pt23['tgl10'] + (float)$pt23['tgl11'] + (float)$pt23['tgl12'] + (float)$pt23['tgl13'] + (float)$pt23['tgl14'] + (float)$pt23['tgl15'] + (float)$pt23['tgl16'] + (float)$pt23['tgl17'] + (float)$pt23['tgl18'] + (float)$pt23['tgl19'] + (float)$pt23['tgl20'] + (float)$pt23['tgl21'] + (float)$pt23['tgl22'] + (float)$pt23['tgl23'] + (float)$pt23['tgl24'] + (float)$pt23['tgl25'] + (float)$pt23['tgl26'] + (float)$pt23['tgl27'] + (float)$pt23['tgl28'] + (float)$pt23['tgl29'] + (float)$pt23['tgl30'] + (float)$pt23['tgl31'];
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
                      } elseif ($pt23['estate'] ==  $region) {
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
                        $tsdhi = (float)$pt5['tgl1'];
                      } elseif ($w0 == '02') {
                        $tsdhi = (float)$pt5['tgl1'] + (float)$pt5['tgl2'];
                      } elseif ($w0 == '03') {
                        $tsdhi = (float)$pt5['tgl1'] + (float)$pt5['tgl2'] + (float)$pt5['tgl3'];
                      } elseif ($w0 == '04') {
                        $tsdhi = (float)$pt5['tgl1'] + (float)$pt5['tgl2'] + (float)$pt5['tgl3'] + (float)$pt5['tgl4'];
                      } elseif ($w0 == '05') {
                        $tsdhi = (float)$pt5['tgl1'] + (float)$pt5['tgl2'] + (float)$pt5['tgl3'] + (float)$pt5['tgl4'] + (float)$pt5['tgl5'];
                      } elseif ($w0 == '06') {
                        $tsdhi = (float)$pt5['tgl1'] + (float)$pt5['tgl2'] + (float)$pt5['tgl3'] + (float)$pt5['tgl4'] + (float)$pt5['tgl5'] + (float)$pt5['tgl6'];
                      } elseif ($w0 == '07') {
                        $tsdhi = (float)$pt5['tgl1'] + (float)$pt5['tgl2'] + (float)$pt5['tgl3'] + (float)$pt5['tgl4'] + (float)$pt5['tgl5'] + (float)$pt5['tgl6'] + (float)$pt5['tgl7'];
                      } elseif ($w0 == '08') {
                        $tsdhi = (float)$pt5['tgl1'] + (float)$pt5['tgl2'] + (float)$pt5['tgl3'] + (float)$pt5['tgl4'] + (float)$pt5['tgl5'] + (float)$pt5['tgl6'] + (float)$pt5['tgl7'] + (float)$pt5['tgl8'];
                      } elseif ($w0 == '09') {
                        $tsdhi = (float)$pt5['tgl1'] + (float)$pt5['tgl2'] + (float)$pt5['tgl3'] + (float)$pt5['tgl4'] + (float)$pt5['tgl5'] + (float)$pt5['tgl6'] + (float)$pt5['tgl7'] + (float)$pt5['tgl8'] + (float)$pt5['tgl9'];
                      } elseif ($w0 == '10') {
                        $tsdhi = (float)$pt5['tgl1'] + (float)$pt5['tgl2'] + (float)$pt5['tgl3'] + (float)$pt5['tgl4'] + (float)$pt5['tgl5'] + (float)$pt5['tgl6'] + (float)$pt5['tgl7'] + (float)$pt5['tgl8'] + (float)$pt5['tgl9'] + (float)$pt5['tgl10'];
                      } elseif ($w0 == '11') {
                        $tsdhi = (float)$pt5['tgl1'] + (float)$pt5['tgl2'] + (float)$pt5['tgl3'] + (float)$pt5['tgl4'] + (float)$pt5['tgl5'] + (float)$pt5['tgl6'] + (float)$pt5['tgl7'] + (float)$pt5['tgl8'] + (float)$pt5['tgl9'] + (float)$pt5['tgl10'] + (float)$pt5['tgl11'];
                      } elseif ($w0 == '12') {
                        $tsdhi = (float)$pt5['tgl1'] + (float)$pt5['tgl2'] + (float)$pt5['tgl3'] + (float)$pt5['tgl4'] + (float)$pt5['tgl5'] + (float)$pt5['tgl6'] + (float)$pt5['tgl7'] + (float)$pt5['tgl8'] + (float)$pt5['tgl9'] + (float)$pt5['tgl10'] + (float)$pt5['tgl11'] + (float)$pt5['tgl12'];
                      } elseif ($w0 == '13') {
                        $tsdhi = (float)$pt5['tgl1'] + (float)$pt5['tgl2'] + (float)$pt5['tgl3'] + (float)$pt5['tgl4'] + (float)$pt5['tgl5'] + (float)$pt5['tgl6'] + (float)$pt5['tgl7'] + (float)$pt5['tgl8'] + (float)$pt5['tgl9'] + (float)$pt5['tgl10'] + (float)$pt5['tgl11'] + (float)$pt5['tgl12'] + (float)$pt5['tgl13'];
                      } elseif ($w0 == '14') {
                        $tsdhi = (float)$pt5['tgl1'] + (float)$pt5['tgl2'] + (float)$pt5['tgl3'] + (float)$pt5['tgl4'] + (float)$pt5['tgl5'] + (float)$pt5['tgl6'] + (float)$pt5['tgl7'] + (float)$pt5['tgl8'] + (float)$pt5['tgl9'] + (float)$pt5['tgl10'] + (float)$pt5['tgl11'] + (float)$pt5['tgl12'] + (float)$pt5['tgl13'] + (float)$pt5['tgl14'];
                      } elseif ($w0 == '15') {
                        $tsdhi = (float)$pt5['tgl1'] + (float)$pt5['tgl2'] + (float)$pt5['tgl3'] + (float)$pt5['tgl4'] + (float)$pt5['tgl5'] + (float)$pt5['tgl6'] + (float)$pt5['tgl7'] + (float)$pt5['tgl8'] + (float)$pt5['tgl9'] + (float)$pt5['tgl10'] + (float)$pt5['tgl11'] + (float)$pt5['tgl12'] + (float)$pt5['tgl13'] + (float)$pt5['tgl14'] + (float)$pt5['tgl15'];
                      } elseif ($w0 == '16') {
                        $tsdhi = (float)$pt5['tgl1'] + (float)$pt5['tgl2'] + (float)$pt5['tgl3'] + (float)$pt5['tgl4'] + (float)$pt5['tgl5'] + (float)$pt5['tgl6'] + (float)$pt5['tgl7'] + (float)$pt5['tgl8'] + (float)$pt5['tgl9'] + (float)$pt5['tgl10'] + (float)$pt5['tgl11'] + (float)$pt5['tgl12'] + (float)$pt5['tgl13'] + (float)$pt5['tgl14'] + (float)$pt5['tgl15'] + (float)$pt5['tgl16'];
                      } elseif ($w0 == '17') {
                        $tsdhi = (float)$pt5['tgl1'] + (float)$pt5['tgl2'] + (float)$pt5['tgl3'] + (float)$pt5['tgl4'] + (float)$pt5['tgl5'] + (float)$pt5['tgl6'] + (float)$pt5['tgl7'] + (float)$pt5['tgl8'] + (float)$pt5['tgl9'] + (float)$pt5['tgl10'] + (float)$pt5['tgl11'] + (float)$pt5['tgl12'] + (float)$pt5['tgl13'] + (float)$pt5['tgl14'] + (float)$pt5['tgl15'] + (float)$pt5['tgl16'] + (float)$pt5['tgl17'];
                      } elseif ($w0 == '18') {
                        $tsdhi = (float)$pt5['tgl1'] + (float)$pt5['tgl2'] + (float)$pt5['tgl3'] + (float)$pt5['tgl4'] + (float)$pt5['tgl5'] + (float)$pt5['tgl6'] + (float)$pt5['tgl7'] + (float)$pt5['tgl8'] + (float)$pt5['tgl9'] + (float)$pt5['tgl10'] + (float)$pt5['tgl11'] + (float)$pt5['tgl12'] + (float)$pt5['tgl13'] + (float)$pt5['tgl14'] + (float)$pt5['tgl15'] + (float)$pt5['tgl16'] + (float)$pt5['tgl17'] + (float)$pt5['tgl18'];
                      } elseif ($w0 == '19') {
                        $tsdhi = (float)$pt5['tgl1'] + (float)$pt5['tgl2'] + (float)$pt5['tgl3'] + (float)$pt5['tgl4'] + (float)$pt5['tgl5'] + (float)$pt5['tgl6'] + (float)$pt5['tgl7'] + (float)$pt5['tgl8'] + (float)$pt5['tgl9'] + (float)$pt5['tgl10'] + (float)$pt5['tgl11'] + (float)$pt5['tgl12'] + (float)$pt5['tgl13'] + (float)$pt5['tgl14'] + (float)$pt5['tgl15'] + (float)$pt5['tgl16'] + (float)$pt5['tgl17'] + (float)$pt5['tgl18'] + (float)$pt5['tgl19'];
                      } elseif ($w0 == '20') {
                        $tsdhi = (float)$pt5['tgl1'] + (float)$pt5['tgl2'] + (float)$pt5['tgl3'] + (float)$pt5['tgl4'] + (float)$pt5['tgl5'] + (float)$pt5['tgl6'] + (float)$pt5['tgl7'] + (float)$pt5['tgl8'] + (float)$pt5['tgl9'] + (float)$pt5['tgl10'] + (float)$pt5['tgl11'] + (float)$pt5['tgl12'] + (float)$pt5['tgl13'] + (float)$pt5['tgl14'] + (float)$pt5['tgl15'] + (float)$pt5['tgl16'] + (float)$pt5['tgl17'] + (float)$pt5['tgl18'] + (float)$pt5['tgl19'] + (float)$pt5['tgl20'];
                      } elseif ($w0 == '21') {
                        $tsdhi = (float)$pt5['tgl1'] + (float)$pt5['tgl2'] + (float)$pt5['tgl3'] + (float)$pt5['tgl4'] + (float)$pt5['tgl5'] + (float)$pt5['tgl6'] + (float)$pt5['tgl7'] + (float)$pt5['tgl8'] + (float)$pt5['tgl9'] + (float)$pt5['tgl10'] + (float)$pt5['tgl11'] + (float)$pt5['tgl12'] + (float)$pt5['tgl13'] + (float)$pt5['tgl14'] + (float)$pt5['tgl15'] + (float)$pt5['tgl16'] + (float)$pt5['tgl17'] + (float)$pt5['tgl18'] + (float)$pt5['tgl19'] + (float)$pt5['tgl20'] + (float)$pt5['tgl21'];
                      } elseif ($w0 == '22') {
                        $tsdhi = (float)$pt5['tgl1'] + (float)$pt5['tgl2'] + (float)$pt5['tgl3'] + (float)$pt5['tgl4'] + (float)$pt5['tgl5'] + (float)$pt5['tgl6'] + (float)$pt5['tgl7'] + (float)$pt5['tgl8'] + (float)$pt5['tgl9'] + (float)$pt5['tgl10'] + (float)$pt5['tgl11'] + (float)$pt5['tgl12'] + (float)$pt5['tgl13'] + (float)$pt5['tgl14'] + (float)$pt5['tgl15'] + (float)$pt5['tgl16'] + (float)$pt5['tgl17'] + (float)$pt5['tgl18'] + (float)$pt5['tgl19'] + (float)$pt5['tgl20'] + (float)$pt5['tgl21'] + (float)$pt5['tgl22'];
                      } elseif ($w0 == '23') {
                        $tsdhi = (float)$pt5['tgl1'] + (float)$pt5['tgl2'] + (float)$pt5['tgl3'] + (float)$pt5['tgl4'] + (float)$pt5['tgl5'] + (float)$pt5['tgl6'] + (float)$pt5['tgl7'] + (float)$pt5['tgl8'] + (float)$pt5['tgl9'] + (float)$pt5['tgl10'] + (float)$pt5['tgl11'] + (float)$pt5['tgl12'] + (float)$pt5['tgl13'] + (float)$pt5['tgl14'] + (float)$pt5['tgl15'] + (float)$pt5['tgl16'] + (float)$pt5['tgl17'] + (float)$pt5['tgl18'] + (float)$pt5['tgl19'] + (float)$pt5['tgl20'] + (float)$pt5['tgl21'] + (float)$pt5['tgl22'] + (float)$pt5['tgl23'];
                      } elseif ($w0 == '24') {
                        $tsdhi = (float)$pt5['tgl1'] + (float)$pt5['tgl2'] + (float)$pt5['tgl3'] + (float)$pt5['tgl4'] + (float)$pt5['tgl5'] + (float)$pt5['tgl6'] + (float)$pt5['tgl7'] + (float)$pt5['tgl8'] + (float)$pt5['tgl9'] + (float)$pt5['tgl10'] + (float)$pt5['tgl11'] + (float)$pt5['tgl12'] + (float)$pt5['tgl13'] + (float)$pt5['tgl14'] + (float)$pt5['tgl15'] + (float)$pt5['tgl16'] + (float)$pt5['tgl17'] + (float)$pt5['tgl18'] + (float)$pt5['tgl19'] + (float)$pt5['tgl20'] + (float)$pt5['tgl21'] + (float)$pt5['tgl22'] + (float)$pt5['tgl23'] + (float)$pt5['tgl24'];
                      } elseif ($w0 == '25') {
                        $tsdhi = (float)$pt5['tgl1'] + (float)$pt5['tgl2'] + (float)$pt5['tgl3'] + (float)$pt5['tgl4'] + (float)$pt5['tgl5'] + (float)$pt5['tgl6'] + (float)$pt5['tgl7'] + (float)$pt5['tgl8'] + (float)$pt5['tgl9'] + (float)$pt5['tgl10'] + (float)$pt5['tgl11'] + (float)$pt5['tgl12'] + (float)$pt5['tgl13'] + (float)$pt5['tgl14'] + (float)$pt5['tgl15'] + (float)$pt5['tgl16'] + (float)$pt5['tgl17'] + (float)$pt5['tgl18'] + (float)$pt5['tgl19'] + (float)$pt5['tgl20'] + (float)$pt5['tgl21'] + (float)$pt5['tgl22'] + (float)$pt5['tgl23'] + (float)$pt5['tgl24'] + (float)$pt5['tgl25'];
                      } elseif ($w0 == '26') {
                        $tsdhi = (float)$pt5['tgl1'] + (float)$pt5['tgl2'] + (float)$pt5['tgl3'] + (float)$pt5['tgl4'] + (float)$pt5['tgl5'] + (float)$pt5['tgl6'] + (float)$pt5['tgl7'] + (float)$pt5['tgl8'] + (float)$pt5['tgl9'] + (float)$pt5['tgl10'] + (float)$pt5['tgl11'] + (float)$pt5['tgl12'] + (float)$pt5['tgl13'] + (float)$pt5['tgl14'] + (float)$pt5['tgl15'] + (float)$pt5['tgl16'] + (float)$pt5['tgl17'] + (float)$pt5['tgl18'] + (float)$pt5['tgl19'] + (float)$pt5['tgl20'] + (float)$pt5['tgl21'] + (float)$pt5['tgl22'] + (float)$pt5['tgl23'] + (float)$pt5['tgl24'] + (float)$pt5['tgl25'] + (float)$pt5['tgl26'];
                      } elseif ($w0 == '27') {
                        $tsdhi = (float)$pt5['tgl1'] + (float)$pt5['tgl2'] + (float)$pt5['tgl3'] + (float)$pt5['tgl4'] + (float)$pt5['tgl5'] + (float)$pt5['tgl6'] + (float)$pt5['tgl7'] + (float)$pt5['tgl8'] + (float)$pt5['tgl9'] + (float)$pt5['tgl10'] + (float)$pt5['tgl11'] + (float)$pt5['tgl12'] + (float)$pt5['tgl13'] + (float)$pt5['tgl14'] + (float)$pt5['tgl15'] + (float)$pt5['tgl16'] + (float)$pt5['tgl17'] + (float)$pt5['tgl18'] + (float)$pt5['tgl19'] + (float)$pt5['tgl20'] + (float)$pt5['tgl21'] + (float)$pt5['tgl22'] + (float)$pt5['tgl23'] + (float)$pt5['tgl24'] + (float)$pt5['tgl25'] + (float)$pt5['tgl26'] + (float)$pt5['tgl27'];
                      } elseif ($w0 == '28') {
                        $tsdhi = (float)$pt5['tgl1'] + (float)$pt5['tgl2'] + (float)$pt5['tgl3'] + (float)$pt5['tgl4'] + (float)$pt5['tgl5'] + (float)$pt5['tgl6'] + (float)$pt5['tgl7'] + (float)$pt5['tgl8'] + (float)$pt5['tgl9'] + (float)$pt5['tgl10'] + (float)$pt5['tgl11'] + (float)$pt5['tgl12'] + (float)$pt5['tgl13'] + (float)$pt5['tgl14'] + (float)$pt5['tgl15'] + (float)$pt5['tgl16'] + (float)$pt5['tgl17'] + (float)$pt5['tgl18'] + (float)$pt5['tgl19'] + (float)$pt5['tgl20'] + (float)$pt5['tgl21'] + (float)$pt5['tgl22'] + (float)$pt5['tgl23'] + (float)$pt5['tgl24'] + (float)$pt5['tgl25'] + (float)$pt5['tgl26'] + (float)$pt5['tgl27'] + (float)$pt5['tgl28'];
                      } elseif ($w0 == '29') {
                        $tsdhi = (float)$pt5['tgl1'] + (float)$pt5['tgl2'] + (float)$pt5['tgl3'] + (float)$pt5['tgl4'] + (float)$pt5['tgl5'] + (float)$pt5['tgl6'] + (float)$pt5['tgl7'] + (float)$pt5['tgl8'] + (float)$pt5['tgl9'] + (float)$pt5['tgl10'] + (float)$pt5['tgl11'] + (float)$pt5['tgl12'] + (float)$pt5['tgl13'] + (float)$pt5['tgl14'] + (float)$pt5['tgl15'] + (float)$pt5['tgl16'] + (float)$pt5['tgl17'] + (float)$pt5['tgl18'] + (float)$pt5['tgl19'] + (float)$pt5['tgl20'] + (float)$pt5['tgl21'] + (float)$pt5['tgl22'] + (float)$pt5['tgl23'] + (float)$pt5['tgl24'] + (float)$pt5['tgl25'] + (float)$pt5['tgl26'] + (float)$pt5['tgl27'] + (float)$pt5['tgl28'] + (float)$pt5['tgl29'];
                      } elseif ($w0 == '30') {
                        $tsdhi = (float)$pt5['tgl1'] + (float)$pt5['tgl2'] + (float)$pt5['tgl3'] + (float)$pt5['tgl4'] + (float)$pt5['tgl5'] + (float)$pt5['tgl6'] + (float)$pt5['tgl7'] + (float)$pt5['tgl8'] + (float)$pt5['tgl9'] + (float)$pt5['tgl10'] + (float)$pt5['tgl11'] + (float)$pt5['tgl12'] + (float)$pt5['tgl13'] + (float)$pt5['tgl14'] + (float)$pt5['tgl15'] + (float)$pt5['tgl16'] + (float)$pt5['tgl17'] + (float)$pt5['tgl18'] + (float)$pt5['tgl19'] + (float)$pt5['tgl20'] + (float)$pt5['tgl21'] + (float)$pt5['tgl22'] + (float)$pt5['tgl23'] + (float)$pt5['tgl24'] + (float)$pt5['tgl25'] + (float)$pt5['tgl26'] + (float)$pt5['tgl27'] + (float)$pt5['tgl28'] + (float)$pt5['tgl29'] + (float)$pt5['tgl30'];
                      } elseif ($w0 == '31') {
                        $tsdhi = (float)$pt5['tgl1'] + (float)$pt5['tgl2'] + (float)$pt5['tgl3'] + (float)$pt5['tgl4'] + (float)$pt5['tgl5'] + (float)$pt5['tgl6'] + (float)$pt5['tgl7'] + (float)$pt5['tgl8'] + (float)$pt5['tgl9'] + (float)$pt5['tgl10'] + (float)$pt5['tgl11'] + (float)$pt5['tgl12'] + (float)$pt5['tgl13'] + (float)$pt5['tgl14'] + (float)$pt5['tgl15'] + (float)$pt5['tgl16'] + (float)$pt5['tgl17'] + (float)$pt5['tgl18'] + (float)$pt5['tgl19'] + (float)$pt5['tgl20'] + (float)$pt5['tgl21'] + (float)$pt5['tgl22'] + (float)$pt5['tgl23'] + (float)$pt5['tgl24'] + (float)$pt5['tgl25'] + (float)$pt5['tgl26'] + (float)$pt5['tgl27'] + (float)$pt5['tgl28'] + (float)$pt5['tgl29'] + (float)$pt5['tgl30'] + (float)$pt5['tgl31'];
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
                      } elseif ($pt5['estate'] ==  $region && substr($region, 0, 3) !== 'REG' && substr($region, 0, 3) !== 'KAL' && substr($region, 0, 3) !== 'RIA' && substr($region, 0, 3) !== 'BGA') {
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
                        $sbl = (float)$pt55['b1'];
                      } elseif ($bln1 == '3') {
                        $sbl = (float)$pt55['b1'] + (float)$pt55['b2'];
                      } elseif ($bln1 == '4') {
                        $sbl = (float)$pt55['b1'] + (float)$pt55['b2'] + (float)$pt55['b3'];
                      } elseif ($bln1 == '5') {
                        $sbl = (float)$pt55['b1'] + (float)$pt55['b2'] + (float)$pt55['b3'] + (float)$pt55['b4'];
                      } elseif ($bln1 == '6') {
                        $sbl = (float)$pt55['b1'] + (float)$pt55['b2'] + (float)$pt55['b3'] + (float)$pt55['b4'] + (float)$pt55['b5'];
                      } elseif ($bln1 == '7') {
                        $sbl = (float)$pt55['b1'] + (float)$pt55['b2'] + (float)$pt55['b3'] + (float)$pt55['b4'] + (float)$pt55['b5'] + (float)$pt55['b6'];
                      } elseif ($bln1 == '8') {
                        $sbl = (float)$pt55['b1'] + (float)$pt55['b2'] + (float)$pt55['b3'] + (float)$pt55['b4'] + (float)$pt55['b5'] + (float)$pt55['b6'] + (float)$pt55['b7'];
                      } elseif ($bln1 == '9') {
                        $sbl = (float)$pt55['b1'] + (float)$pt55['b2'] + (float)$pt55['b3'] + (float)$pt55['b4'] + (float)$pt55['b5'] + (float)$pt55['b6'] + (float)$pt55['b7'] + (float)$pt55['b8'];
                      } elseif ($bln1 == '10') {
                        $sbl = (float)$pt55['b1'] + (float)$pt55['b2'] + (float)$pt55['b3'] + (float)$pt55['b4'] + (float)$pt55['b5'] + (float)$pt55['b6'] + (float)$pt55['b7'] + (float)$pt55['b8'] + (float)$pt55['b9'];
                      } elseif ($bln1 == '11') {
                        $sbl = (float)$pt55['b1'] + (float)$pt55['b2'] + (float)$pt55['b3'] + (float)$pt55['b4'] + (float)$pt55['b5'] + (float)$pt55['b6'] + (float)$pt55['b7'] + (float)$pt55['b8'] + (float)$pt55['b9'] + (float)$pt55['b10'];
                      } elseif ($bln1 == '12') {
                        $sbl = (float)$pt55['b1'] + (float)$pt55['b2'] + (float)$pt55['b3'] + (float)$pt55['b4'] + (float)$pt55['b5'] + (float)$pt55['b6'] + (float)$pt55['b7'] + (float)$pt55['b8'] + (float)$pt55['b9'] + (float)$pt55['b10'] + (float)$pt55['b11'];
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
                      } elseif ($pt55['estate'] ==  $region) {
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
                        $sbl = (float)$pt56['b1'];
                      } elseif ($bln1 == '3') {
                        $sbl = (float)$pt56['b1'] + (float)$pt56['b2'];
                      } elseif ($bln1 == '4') {
                        $sbl = (float)$pt56['b1'] + (float)$pt56['b2'] + (float)$pt56['b3'];
                      } elseif ($bln1 == '5') {
                        $sbl = (float)$pt56['b1'] + (float)$pt56['b2'] + (float)$pt56['b3'] + (float)$pt56['b4'];
                      } elseif ($bln1 == '6') {
                        $sbl = (float)$pt56['b1'] + (float)$pt56['b2'] + (float)$pt56['b3'] + (float)$pt56['b4'] + (float)$pt56['b5'];
                      } elseif ($bln1 == '7') {
                        $sbl = (float)$pt56['b1'] + (float)$pt56['b2'] + (float)$pt56['b3'] + (float)$pt56['b4'] + (float)$pt56['b5'] + (float)$pt56['b6'];
                      } elseif ($bln1 == '8') {
                        $sbl = (float)$pt56['b1'] + (float)$pt56['b2'] + (float)$pt56['b3'] + (float)$pt56['b4'] + (float)$pt56['b5'] + (float)$pt56['b6'] + (float)$pt56['b7'];
                      } elseif ($bln1 == '9') {
                        $sbl = (float)$pt56['b1'] + (float)$pt56['b2'] + (float)$pt56['b3'] + (float)$pt56['b4'] + (float)$pt56['b5'] + (float)$pt56['b6'] + (float)$pt56['b7'] + (float)$pt56['b8'];
                      } elseif ($bln1 == '10') {
                        $sbl = (float)$pt56['b1'] + (float)$pt56['b2'] + (float)$pt56['b3'] + (float)$pt56['b4'] + (float)$pt56['b5'] + (float)$pt56['b6'] + (float)$pt56['b7'] + (float)$pt56['b8'] + (float)$pt56['b9'];
                      } elseif ($bln1 == '11') {
                        $sbl = (float)$pt56['b1'] + (float)$pt56['b2'] + (float)$pt56['b3'] + (float)$pt56['b4'] + (float)$pt56['b5'] + (float)$pt56['b6'] + (float)$pt56['b7'] + (float)$pt56['b8'] + (float)$pt56['b9'] + (float)$pt56['b10'];
                      } elseif ($bln1 == '12') {
                        $sbl = (float)$pt56['b1'] + (float)$pt56['b2'] + (float)$pt56['b3'] + (float)$pt56['b4'] + (float)$pt56['b5'] + (float)$pt56['b6'] + (float)$pt56['b7'] + (float)$pt56['b8'] + (float)$pt56['b9'] + (float)$pt56['b10'] + (float)$pt56['b11'];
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
                      } elseif ($pt56['estate'] ==  $region) {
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
                        $sbl = (float)$pt7['b1'];
                      } elseif ($bln1 == '3') {
                        $sbl = (float)$pt7['b1'] + (float)$pt7['b2'];
                      } elseif ($bln1 == '4') {
                        $sbl = (float)$pt7['b1'] + (float)$pt7['b2'] + (float)$pt7['b3'];
                      } elseif ($bln1 == '5') {
                        $sbl = (float)$pt7['b1'] + (float)$pt7['b2'] + (float)$pt7['b3'] + (float)$pt7['b4'];
                      } elseif ($bln1 == '6') {
                        $sbl = (float)$pt7['b1'] + (float)$pt7['b2'] + (float)$pt7['b3'] + (float)$pt7['b4'] + (float)$pt7['b5'];
                      } elseif ($bln1 == '7') {
                        $sbl = (float)$pt7['b1'] + (float)$pt7['b2'] + (float)$pt7['b3'] + (float)$pt7['b4'] + (float)$pt7['b5'] + (float)$pt7['b6'];
                      } elseif ($bln1 == '8') {
                        $sbl = (float)$pt7['b1'] + (float)$pt7['b2'] + (float)$pt7['b3'] + (float)$pt7['b4'] + (float)$pt7['b5'] + (float)$pt7['b6'] + (float)$pt7['b7'];
                      } elseif ($bln1 == '9') {
                        $sbl = (float)$pt7['b1'] + (float)$pt7['b2'] + (float)$pt7['b3'] + (float)$pt7['b4'] + (float)$pt7['b5'] + (float)$pt7['b6'] + (float)$pt7['b7'] + (float)$pt7['b8'];
                      } elseif ($bln1 == '10') {
                        $sbl = (float)$pt7['b1'] + (float)$pt7['b2'] + (float)$pt7['b3'] + (float)$pt7['b4'] + (float)$pt7['b5'] + (float)$pt7['b6'] + (float)$pt7['b7'] + (float)$pt7['b8'] + (float)$pt7['b9'];
                      } elseif ($bln1 == '11') {
                        $sbl = (float)$pt7['b1'] + (float)$pt7['b2'] + (float)$pt7['b3'] + (float)$pt7['b4'] + (float)$pt7['b5'] + (float)$pt7['b6'] + (float)$pt7['b7'] + (float)$pt7['b8'] + (float)$pt7['b9'] + (float)$pt7['b10'];
                      } elseif ($bln1 == '12') {
                        $sbl = (float)$pt7['b1'] + (float)$pt7['b2'] + (float)$pt7['b3'] + (float)$pt7['b4'] + (float)$pt7['b5'] + (float)$pt7['b6'] + (float)$pt7['b7'] + (float)$pt7['b8'] + (float)$pt7['b9'] + (float)$pt7['b10'] + (float)$pt7['b11'];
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
                      } elseif ($pt7['estate'] ==  $region && substr($region, 0, 3) !== 'REG' && substr($region, 0, 3) !== 'KAL' && substr($region, 0, 3) !== 'RIA' && substr($region, 0, 3) !== 'BGA') {
                        $btisdb += $sbl;
                      }
                      if ($p == $o) {
                        $btisdbl = $btisdb;
                        $data[$key] += ['btisdbl' => $btisdbl];
                      }
                    }

                    if ($w0 <= 5) {
                      $wa = 1;
                      $wb = 5;
                    } else {
                      $wa = $w0 - 4;
                      $wb = $w0;
                    }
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
                          $prd0 += (float)$cr1[$prd];
                          $prd1 += (float)$cr1[$prds];
                        } elseif ($cr1['id_lokasi'] == $region) {
                          $prd0 += (float)$cr1[$prd];
                          $prd1 += (float)$cr1[$prds];
                        } elseif ($cr1['id_region'] == $region) {
                          $prd0 += (float)$cr1[$prd];
                          $prd1 += (float)$cr1[$prds];
                        } elseif ($cr1['id_area'] == $region) {
                          $prd0 += (float)$cr1[$prd];
                          $prd1 += (float)$cr1[$prds];
                        } elseif (substr($cr1['estate'], 0, 4) == $region) {
                          $prd0 += (float)$cr1[$prd];
                          $prd1 += (float)$cr1[$prds];
                        } elseif ($cr1['estate'] ==  $region) {
                          $prd0 += (float)$cr1[$prd];
                          $prd1 += (float)$cr1[$prds];
                        }

                        if ($s == $r) {
                          $prd2 = $prd0;
                          $prd3 = $prd1;
                          $data[$key]['data_aktual'][] = ['prd2' => $prd2, 'prd3' => $prd3];
                        }
                      }
                    }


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

                  ?>
                    <tr class="<?php echo $tebal ?>" style="border: 1px solid black">
                      <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo uk($row['nama_region']); ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                        <?php if ($row['luas'] == 0) {
                          echo '';
                        } else {
                          echo number_format($row['luas'], 0);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                        <?php if ($row['atlsdhi'] == 0) {
                          echo '';
                        } else {
                          echo number_format($row['atlsdhi'], 0);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                        <?php if ($row['atlsdbi'] == 0) {
                          echo '';
                        } else {
                          echo number_format($row['atlsdbi'], 0);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                        <?php if ($row['btisdhi'] == 0) {
                          echo '';
                        } else {
                          echo number_format($row['btisdhi'], 0);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                        <?php if ($row['btisdbi'] == 0) {
                          echo '';
                        } else {
                          echo number_format($row['btisdbi'], 0);
                        } ?></td>
                      <?php
                      foreach ($row['data_aktual'] as $r) {

                        if ($r['prd2'] < $r['prd3'] and $r['prd2'] <> 0) {
                          $merah = '#F00';
                        } elseif ($r['prd2'] == 0) {
                          $merah = '#FFF';
                        } else {
                          $merah = '';
                        } ?>
                        <td class="td" style="vertical-align:middle;text-align:right;color:<?php echo $merah ?>;background-color:<?php echo $bb ?>">
                          <?php if ($r['prd2'] == 0) {
                            echo '';
                          } else {
                            echo number_format($r['prd2'], 0);
                          } ?></td>
                      <?php } ?>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                        <?php if ($row['hi'] == 0) {
                          echo '';
                        } else {
                          echo number_format($row['hi'], 0);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                        <?php if ($row['hl']  == 0) {
                          echo '';
                        } else {
                          echo number_format($row['hl'], 0);
                        } ?></td>
                      <td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:
                      <?php echo $bb ?>;color:
                      <?php if ($row['kurang']  > 0) {
                        echo '#0F0';
                      } else {
                        echo '#F00';
                      } ?>">
                        <?php if ($row['kurang']  > 0) {
                          echo '▲';
                        } elseif ($row['kurang']  < 0) {
                          echo '▼';
                        } else {
                          echo '';
                        }   ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp0 ?>;color:<?php echo $fp0 ?>">
                        <?php if ($row['kurang']  == 0) {
                          echo '';
                        } else {
                          echo number_format($row['kurang'], 0);
                        } ?></td>

                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                        <?php if ($row['hbl']  == 0) {
                          echo '';
                        } else {
                          echo number_format($row['hbl'], 0);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                        <?php if ($row['atisdhi']  == 0) {
                          echo '';
                        } else {
                          echo number_format($row['atisdhi'], 0);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                        <?php if ($row['atisdbi'] == 0) {
                          echo '';
                        } else {
                          echo number_format($row['atisdbi'], 0);
                        } ?></td>

                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['persdhi']) ?>;color:<?php echo fn_font($row['persdhi']) ?>">
                        <?php echo round($row['gpersdhi'], 2) ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['persdbi']) ?>;color:<?php echo fn_font($row['persdbi']) ?>">
                        <?php echo round($row['gpersdbi'], 2) ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['bibl']) ?>;color:<?php echo fn_font($row['bibl']) ?>">
                        <?php echo round($row['gbibl'], 2) ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['persdhib']) ?>;color:<?php echo fn_font($row['persdhib']) ?>">
                        <?php echo number_format($row['persdhib'], 0) ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['persdbib']) ?>;color:<?php echo fn_font($row['persdbib']) ?>">
                        <?php echo number_format($row['persdbib'], 0) ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                        <?php if ($row['luas'] == 0 or $row['atisdbi'] == 0) {
                          echo '';
                        } else {
                          echo number_format($row['atisdbi'] / $row['luas'], 2);
                        } ?></td>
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
    $(document).ready(function() {
      $('#download').click(function() {
        f = document.getElementById('export').value;
        if (f == '') {
          document.getElementById('export').focus();
        } else {
          var url = "../Excel/excel_tbl_prod_int?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>&ep=" + f;
          window.location.href = url;
        }
      });

      $('#download2').click(function() {
        f = document.getElementById('export').value;
        if (f == '') {
          document.getElementById('export').focus();
        } else {
          var url = "../Excel/excel_tbl_prod_int_detail?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>&ep=" + f;
          window.location.href = url;
        }
      });

      $('#download_hke').click(function() {
        var url = "../Excel/excel_tbl_prod_int_hke?pi=<?php echo $pi ?>";
        window.location.href = url;
      });

    });
  </script>

  <script>
    $(document).ready(function() { //position:"fixed",top:0
      var table = $('#example').DataTable({
        "aLengthMenu": [
          [10, 25, 50, 100, -1],
          [10, 25, 50, 100, "All"]
        ],
        "iDisplayLength": 50,
        bSort: false,
        fixedColumns: true,
        fixedColumns: {
          left: 2
        },
        fixedHeader: {
          header: true,
          footer: true
        }
      });
      var table = $('#example1').DataTable({
        "aLengthMenu": [
          [10, 25, 50, 100, -1],
          [10, 25, 50, 100, "All"]
        ],
        "iDisplayLength": 50,
        bSort: false,
        fixedColumns: true,
        fixedColumns: {
          left: 2
        },
        fixedHeader: {
          header: true,
          footer: true
        }
      });
      var table = $('#example2').DataTable({
        "aLengthMenu": [
          [10, 25, 50, 100, -1],
          [10, 25, 50, 100, "All"]
        ],
        "iDisplayLength": 50,
        bSort: false,
        fixedColumns: true,
        fixedColumns: {
          left: 2
        },
        fixedHeader: {
          header: true,
          footer: true
        }
      });
      var table = $('#example3').DataTable({
        "aLengthMenu": [
          [10, 25, 50, 100, -1],
          [10, 25, 50, 100, "All"]
        ],
        "iDisplayLength": 50,
        bSort: false,
        fixedColumns: true,
        fixedColumns: {
          left: 2
        },
        fixedHeader: {
          header: true,
          footer: true
        }
      });
      var table = $('#example4').DataTable({
        "aLengthMenu": [
          [10, 25, 50, 100, -1],
          [10, 25, 50, 100, "All"]
        ],
        "iDisplayLength": 50,
        bSort: false,
        fixedColumns: true,
        fixedColumns: {
          left: 2
        },
        fixedHeader: {
          header: true,
          footer: true
        }
      });
      var table = $('#example5').DataTable({
        "aLengthMenu": [
          [10, 25, 50, 100, -1],
          [10, 25, 50, 100, "All"]
        ],
        "iDisplayLength": 50,
        bSort: false,
        fixedColumns: true,
        fixedColumns: {
          left: 2
        },
        fixedHeader: {
          header: true,
          footer: true
        }
      });
      //var oTable = $('#example').dataTable();
      //new FixedHeader( oTable, { "bottom": true } );

      //var oTable2 = $('#example2').dataTable();
      //new FixedHeader( oTable2, { "bottom": true } );

      //=================================================	
      var table = $('.content-table').DataTable({
        scrollY: '70vh',
        scrollCollapse: true,
        scrollX: true,
        bSort: false,
        //  autoWidth: false,

        columnDefs: [{
          targets: [0, 1],
          width: '100px'
        }, ],
        initComplete: function() {
          this.api().columns().every(function() {
            var that = this;
            $('input', this.footer()).on('keyup change clear', function() {
              if (that.search() !== this.value) {
                that
                  .search(this.value)
                  .draw();
              }
            });
          });
        }
      });

      $('a.toggle-vis').on('click', function(e) {
        e.preventDefault();
        var column = table.column($(this).attr('data-column'));
        column.visible(!column.visible());
      });
      //--------------------------------------------------------
      //var $table = $('.table');
      //var $fixedColumn = $table.clone().insertBefore($table).addClass('fixed-column');

      //$fixedColumn.find('th:not(:first-child),td:not(:first-child)').remove();

      //$fixedColumn.find('tr').each(function (i, elem) {
      //    $(this).height($table.find('tr:eq(' + i + ')').height());
      //});
      //--------------------------------------------------------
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
    $("#pu").select2();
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