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
//$pta = str_replace("tgl","",$ptg1);
//$bln2=$bln1-1;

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
$pu0 = mysqli_query($conn, "SELECT * from db_region where (rank='AREA' and left(ar_ch,4)='Area') or rank='LOK'  ");
if (mysqli_num_rows($pu0) == 0) {
  if ($user_name == 'Administrator' or $user_name == 'Admin') {
    $pu = 'BGA';
  } else {
    $pu = 'BGA';
  }
}

$pu2 = 'Area_' . $pu;

$tsdhi = sdhi($w0);
$sbi = sdbi($bln1);
$sbl = sdbl($bln1);

?>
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

          <div class="col-md-2">
            <div class="input-group">
              <span class="input-group-text" id="inputGroupPrepend2">Unit </span>
              <select name="pu" id="pu" class="form-select" aria-describedby="inputGroupPrepend2">
                <option value="<?php echo $pu ?>" selected><?php if ($pu == 'BGA' or substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') {
                                                              echo $pu;
                                                            } else {
                                                              echo uk($pu2);
                                                            } ?></option>
                <?php $q2 = mysqli_query($conn, "select * from db_region where (rank='AREA' and left(ar_ch,4)='Area') or rank='LOK' ");
                while ($data = mysqli_fetch_array($q2)) {
                  if ($pu == str_replace('Area_', '', $data['ar_ch'])) {
                    $f = 'disabled';
                  } else {
                    $f = '';
                  }
                  echo "<option value=" . str_replace('Area_', '', $data['ar_ch']) . " $f>" . uk($data['ar_ch']) . "</option>";
                } ?>
              </select>
            </div>
          </div>

          <div class="col-md-2">
            <div class="input-group">
              <span class="input-group-text" id="inputGroupPrepend2">Tgl Hi</span>
              <input type="text" name="pi" id="pi" class="form-select" value="<?php echo $pi ?>" maxlength="10" readonly />
            </div>
          </div>

          <div class="col-2">
            <button type="submit" class="btn btn-primary">Kalkulasi</button>
          </div>

          <div class="col-md-3">
            <div class="input-group">
              <span class="input-group-text" id="inputGroupPrepend2">Export</span>
              <select id="export" class="form-select" aria-describedby="inputGroupPrepend2">
                <option value="" selected>--</option>
                <option value="1">Excel Indonesia</option>
                <option value="2">Excel English</option>
              </select>
              <span class="input-group-text" id="inputGroupPrepend2">

                <a id="download" name="download"><img src="../img/download.png" class="fa-align-center" style="cursor:pointer; width:20px; height:20px"></a>
              </span>
            </div>
          </div>

        </form>
      </div>
    </div>
  <?php } ?>
  <link rel="stylesheet" type="text/css" href="DataTables/datatables.min.css" />
  <script type="text/javascript" src="DataTables/datatables.min.js"></script>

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
      <div class="col-lg-6">
        <div class="card">
          <div class="card-body">
            <h5><u>Histroris Curah Hujan Bulan ini (<?php echo uk($pu) ?>)</u> </h5>
            <div id="Curah_hujan1"></div>
            <br>
            <table id="example1" class="element table-bordered" width="100%">
              <thead class="bg-primary">
                <tr class="text-white" style="border: 1px solid black">
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Ket</th>
                  <th style="vertical-align:middle;text-align:center;width:100px">Hari ini</th>
                  <th style="vertical-align:middle;text-align:center;width:100px">sd Hari ini</th>
                  <th style="vertical-align:middle;text-align:center;width:100px">sd Bulan ini</th>
                  <th style="vertical-align:middle;text-align:center">Keterangan</th>
                </tr>
              </thead>
              <tbody>
                <tr style="border: 1px solid black">
                  <?php
                  $rkp1 = mysqli_query($conn, "SELECT 
		SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ket='Area' and id_detail='CHJN' THEN $tsdhi ELSE 0 END) as ch,
		SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ket='Area' and id_detail='HHJN' THEN $tsdhi ELSE 0 END) as hh
		from db_curah_hujan  ");
                  while ($rk1 = mysqli_fetch_array($rkp1)) {
                    $total_chsdi = $rk1['ch'] / 13;
                    $total_hhsdi = $rk1['hh'] / 13;
                  }
                  $rkp2 = mysqli_query($conn, "SELECT 
		SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$pu' and id_detail='CHJN' THEN $tsdhi ELSE 0 END) as ch,
		SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$pu' and id_detail='HHJN' THEN $tsdhi ELSE 0 END) as hh
		FROM db_curah_hujan ");
                  while ($rk2 = mysqli_fetch_array($rkp2)) {
                    $area_chsdi = $rk2['ch'];
                    $area_hhsdi = $rk2['hh'];
                  }
                  if ($pu == 'BGA') {
                    $chsdi = $total_chsdi;
                    $hhsdi = $total_hhsdi;
                  } else {
                    $chsdi = $area_chsdi;
                    $hhsdi = $area_hhsdi;
                  }
                  //sd bulan ini
                  $tchhjn = $thhhjn = $sdchhjn = $sdhhhjn = 0;
                  for ($msb = 1; $msb <= $bln1; $msb++) {
                    $btg = 'b' . $msb;
                    if ($msb == $bln1) {
                      $tgl = $w0;
                      $sd = sdhi($w0);
                    } else {
                      $tgl = 31;
                      $sd = sbln($tgl);
                    }
                    $rkp = mysqli_query($conn, "SELECT 
		SUM(CASE WHEN tahun='$thn1' and periode='$msb' and ket='Area' and id_detail='CHJN' THEN $sd ELSE 0 END) AS ch,
		SUM(CASE WHEN tahun='$thn1' and periode='$msb' and ket='Area' and id_detail='HHJN' THEN $sd ELSE 0 END) AS hh FROM db_curah_hujan ");
                    while ($rk = mysqli_fetch_array($rkp)) {
                      $rch2 = $rk['ch'] / 13;
                      $rhh2 = $rk['hh'] / 13;
                    }
                    $sdchhjn += $rch2;
                    $sdhhhjn += $rhh2;
                    $chsd = 0;
                    $hhsd = 0;
                    for ($mst = 1; $mst <= $tgl; $mst++) {
                      $tgl2 = 'tgl' . $mst;
                      $chj2 = mysqli_query($conn, "SELECT 
		SUM(CASE WHEN tahun='$thn1' and periode='$msb' and estate='$pu' and id_detail='CHJN' THEN $tgl2 ELSE 0 END) AS ch,
		SUM(CASE WHEN tahun='$thn1' and periode='$msb' and estate='$pu' and id_detail='HHJN' THEN $tgl2 ELSE 0 END) AS hh FROM db_curah_hujan ");
                      while ($tp2 = mysqli_fetch_array($chj2)) {
                        $chsd += $tp2['ch'];
                        $hhsd += $tp2['hh'];
                      }
                    }
                  }
                  $tchhjn += $chsd;
                  $thhhjn += $hhsd;
                  if ($pu == 'BGA') {
                    $chsbi = $sdchhjn;
                    $hhsbi = $sdhhhjn;
                  } else {
                    $chsbi = $tchhjn;
                    $hhsbi = $thhhjn;
                  }

                  $hrn2 = mysqli_query($conn, "SELECT sum($ptg1) as ptg1 FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln1' and estate='$pu' and id_detail='CHJN' ");
                  while ($hr2 = mysqli_fetch_array($hrn2)) {
                    $hi = $hr2['ptg1'];
                  }
                  ?>
                  <td style="vertical-align:middle;text-align:center;width:40">(Mm)</td>
                  <td style="vertical-align:middle;text-align:right;width:40"><?php echo number_format($hi, 0, ",", ".") ?></td>
                  <td style="vertical-align:middle;text-align:right;width:40"><?php echo number_format($chsdi, 0, ",", ".") ?></td>
                  <td style="vertical-align:middle;text-align:right;width:40"><?php echo number_format($chsbi, 0, ",", ".") ?></td>
                  <td style="vertical-align:middle;text-align:right;width:320"></td>
                <tr style="border: 1px solid black">
                  <td style="vertical-align:middle;text-align:center;width:40">(Hari)</td>
                  <td style="vertical-align:middle;text-align:right;width:40"></td>
                  <td style="vertical-align:middle;text-align:right;width:40"><?php echo round($hhsdi, 0) ?></td>
                  <td style="vertical-align:middle;text-align:right;width:40"><?php echo round($hhsbi, 0) ?></td>
                  <td style="vertical-align:middle;text-align:right;width:320"></td>
                </tr>
              </tbody>
            </table>

            <br>
            <table id="example2" class="element table-bordered" width="100%">
              <thead class="bg-primary">
                <tr class="text-white" style="border: 1px solid black">
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
                  <th style="vertical-align:middle;text-align:center" colspan="7">Curah Hujan Harian (mm)</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">Rekapitulasi</th>
                <tr class="text-white" style="border: 1px solid black">
                  <?php
                  if ($w0 <= 7) {
                    $wa = 1;
                    $wb = 7;
                  } else {
                    $wa = $w0 - 6;
                    $wb = $w0;
                  }
                  for ($ms = $wa; $ms <= $wb; $ms++) {
                    $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");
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
                    echo '<th style="vertical-align:middle;color:' . $tm . ';background:' . $tm2 . ';text-align:center"><strong>Tgl<br>' . $ms . '</strong></th>';
                  } ?>
                  <th style="vertical-align:middle;text-align:center">Total<br>sdhi<br>(mm)</th>
                  <th style="vertical-align:middle;text-align:center">Hari<br>hujan<br>(day)</th>
                  <th style="vertical-align:middle;text-align:center">Dry<br>Spell<br>Day(s)</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $sd = str_replace("tgl", "", $ptg1);
                if ($pu == 'BGA') {
                  $rg = mysqli_query($conn, "SELECT * from db_region where (rank='AREA' and left(ar_ch,4)='Area') or rank='LOK' ");
                  $jh = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and periode='$bln1' and id_detail='CHJN' ");
                  $rkp = mysqli_query($conn, "SELECT sum($tsdhi) as sd FROM db_curah_hujan where tahun='$thn1' and periode='$bln1' and ket='Area' and id_detail='CHJN' ");
                  $fr0 = mysqli_query($conn, "SELECT * FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln1' and id_detail='CHJN' ");
                } elseif (substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') {
                  $rg = mysqli_query($conn, "SELECT * from db_region where (rank='AREA' and left(ar_ch,4)='Area' and lokasi='$pu') or nama_region='$pu' ");
                  $jh = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and periode='$bln1' and id_detail='CHJN' ");
                  $rkp = mysqli_query($conn, "SELECT sum($tsdhi) as sd FROM db_curah_hujan where tahun='$thn1' and periode='$bln1' and ket='Area' and id_detail='CHJN' ");
                  $fr0 = mysqli_query($conn, "SELECT * FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln1' and id_detail='CHJN' ");
                } else {
                  $rg = mysqli_query($conn, "SELECT * from db_region where ar_ch='$pu2' and (rank='AREA' and left(ar_ch,4)='Area') ");
                  $jh = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and periode='$bln1' and id_detail='CHJN' ");
                  $rkp = mysqli_query($conn, "SELECT sum($tsdhi) as sd FROM db_curah_hujan where tahun='$thn1' and periode='$bln1' and ket='Area' and id_detail='CHJN' ");
                  $fr0 = mysqli_query($conn, "SELECT * FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln1' and id_detail='CHJN' ");
                }

                $data = [];
                // NAMA REGION
                foreach ($rg as $key => $tp) {
                  // while ($tp = mysqli_fetch_array($rg)) {
                  $region = str_replace('Area_', '', $tp['ar_ch']);
                  $data[$key] = ['nama_region' => $region];
                  $hr = 0;
                  $dry = 0;
                  $dry2 = array();
                  for ($d = 1; $d <= $sd; $d++) {
                    $jhr = 'tgl' . $d;
                    foreach ($jh as $pt1) {
                      if ($pt1['estate'] == $region) {
                        $nilai = $pt1[$jhr];
                      }
                    }
                    if ($nilai == 0) {
                      $hr = $hr;
                      $dry = $dry + 1;
                    } else {
                      $hr++;
                      $dry = 0;
                    }
                    $dry2[] = array('dta' => $dry);
                  }
                  // BUAT TOTAL PER BGA|KALTENG|KALBAR|RIAU
                  sort($dry2);
                  foreach ($dry2 as $val) {
                    $datadry2 = $val['dta'];
                  }
                  $data[$key] += ['hr' => $hr, 'data_dry' => $datadry2];

                  while ($rk = mysqli_fetch_array($rkp)) {
                    $total_sdhi = $rk['sd'] / 13;
                  }

                  if ($w0 <= 7) {
                    $wa = 1;
                    $wb = 7;
                  } else {
                    $wa = $w0 - 6;
                    $wb = $w0;
                  }
                  for ($ms = $wa; $ms <= $wb; $ms++) {
                    $tgl = 'tgl' . $ms;

                    $xtg = 0;
                    $sdhi = 0;
                    $a = $fr0->num_rows - 1;
                    foreach ($fr0 as $b => $pt2) {
                      if ($w0 == '01') {
                        $tsdhi = (float)$pt2['tgl1'];
                      } elseif ($w0 == '02') {
                        $tsdhi = (float)$pt2['tgl1'] + (float)$pt2['tgl2'];
                      } elseif ($w0 == '03') {
                        $tsdhi = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'];
                      } elseif ($w0 == '04') {
                        $tsdhi = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'];
                      } elseif ($w0 == '05') {
                        $tsdhi = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'];
                      } elseif ($w0 == '06') {
                        $tsdhi = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'];
                      } elseif ($w0 == '07') {
                        $tsdhi = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'];
                      } elseif ($w0 == '08') {
                        $tsdhi = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'];
                      } elseif ($w0 == '09') {
                        $tsdhi = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'];
                      } elseif ($w0 == '10') {
                        $tsdhi = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'];
                      } elseif ($w0 == '11') {
                        $tsdhi = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'];
                      } elseif ($w0 == '12') {
                        $tsdhi = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'];
                      } elseif ($w0 == '13') {
                        $tsdhi = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'];
                      } elseif ($w0 == '14') {
                        $tsdhi = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'];
                      } elseif ($w0 == '15') {
                        $tsdhi = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'];
                      } elseif ($w0 == '16') {
                        $tsdhi = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'];
                      } elseif ($w0 == '17') {
                        $tsdhi = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'];
                      } elseif ($w0 == '18') {
                        $tsdhi = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'];
                      } elseif ($w0 == '19') {
                        $tsdhi = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'];
                      } elseif ($w0 == '20') {
                        $tsdhi = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'];
                      } elseif ($w0 == '21') {
                        $tsdhi = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'];
                      } elseif ($w0 == '22') {
                        $tsdhi = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'] + (float)$pt2['tgl22'];
                      } elseif ($w0 == '23') {
                        $tsdhi = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'] + (float)$pt2['tgl22'] + (float)$pt2['tgl23'];
                      } elseif ($w0 == '24') {
                        $tsdhi = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'] + (float)$pt2['tgl22'] + (float)$pt2['tgl23'] + (float)$pt2['tgl24'];
                      } elseif ($w0 == '25') {
                        $tsdhi = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'] + (float)$pt2['tgl22'] + (float)$pt2['tgl23'] + (float)$pt2['tgl24'] + (float)$pt2['tgl25'];
                      } elseif ($w0 == '26') {
                        $tsdhi = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'] + (float)$pt2['tgl22'] + (float)$pt2['tgl23'] + (float)$pt2['tgl24'] + (float)$pt2['tgl25'] + (float)$pt2['tgl26'];
                      } elseif ($w0 == '27') {
                        $tsdhi = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'] + (float)$pt2['tgl22'] + (float)$pt2['tgl23'] + (float)$pt2['tgl24'] + (float)$pt2['tgl25'] + (float)$pt2['tgl26'] + (float)$pt2['tgl27'];
                      } elseif ($w0 == '28') {
                        $tsdhi = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'] + (float)$pt2['tgl22'] + (float)$pt2['tgl23'] + (float)$pt2['tgl24'] + (float)$pt2['tgl25'] + (float)$pt2['tgl26'] + (float)$pt2['tgl27'] + (float)$pt2['tgl28'];
                      } elseif ($w0 == '29') {
                        $tsdhi = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'] + (float)$pt2['tgl22'] + (float)$pt2['tgl23'] + (float)$pt2['tgl24'] + (float)$pt2['tgl25'] + (float)$pt2['tgl26'] + (float)$pt2['tgl27'] + (float)$pt2['tgl28'] + (float)$pt2['tgl29'];
                      } elseif ($w0 == '30') {
                        $tsdhi = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'] + (float)$pt2['tgl22'] + (float)$pt2['tgl23'] + (float)$pt2['tgl24'] + (float)$pt2['tgl25'] + (float)$pt2['tgl26'] + (float)$pt2['tgl27'] + (float)$pt2['tgl28'] + (float)$pt2['tgl29'] + (float)$pt2['tgl30'];
                      } elseif ($w0 == '31') {
                        $tsdhi = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'] + (float)$pt2['tgl22'] + (float)$pt2['tgl23'] + (float)$pt2['tgl24'] + (float)$pt2['tgl25'] + (float)$pt2['tgl26'] + (float)$pt2['tgl27'] + (float)$pt2['tgl28'] + (float)$pt2['tgl29'] + (float)$pt2['tgl30'] + (float)$pt2['tgl31'];
                      }
                      if ($pt2['estate'] == $region) {
                        $xtg += (float)$pt2[$tgl];
                        $sdhi += $tsdhi;
                      }
                      if ($b == $a) {
                        $hi = $xtg;
                        $area_sdhi = $sdhi;
                        $data[$key]['data_tgl'][] = ['hi' => $hi];
                      }
                    }
                  }

                  if ($region == 'BGA') {
                    $sdhi = $total_sdhi;
                    $data[$key] += ['sdhi' => $sdhi];
                  } else {
                    $sdhi = $area_sdhi;
                    $data[$key] += ['sdhi' => $sdhi];
                  }
                }
                foreach ($data as $key => $row) {
                ?>
                  <tr style="border: 1px solid black">
                    <td style="vertical-align:middle;text-align:center;width:10;border-bottom:<?php echo $bb ?>"><?php echo $row['nama_region']; ?></td>
                    <?php

                    foreach ($row['data_tgl'] as $row2) {

                      if ($row2['hi'] == 0) {
                        $wi = '#FFF';
                      } else {
                        $wi = '';
                      } ?>
                      <td style="vertical-align:middle;color:<?php echo $wi ?>;text-align:right"><?php echo round($row2['hi'], 0) ?></td>
                    <?php }
                    ?>
                    <td style="vertical-align:middle;text-align:right;width:60">
                      <?php if ($row['sdhi'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['sdhi'], 0), 0, ",", ".");
                      } ?></td>
                    <td style="vertical-align:middle;text-align:center;width:60">
                      <?php if ($row['hr'] == 0) {
                        echo '';
                      } else {
                        echo $row['hr'];
                      } ?></td>
                    <td style="vertical-align:middle;text-align:center;width:60">
                      <?php if ($row['data_dry'] == 0) {
                        echo '';
                      } else {
                        echo $row['data_dry'];
                      } ?></td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="card">
          <div class="card-body">
            <h5><u>Historis Curah Hujan Setahun (<?php echo ch($pu) ?>)</u> </h5>
            <div id="Curah_hujan2"></div>
            <br>
            <div class="table-responsive">
              <table id="example3" class="element table-bordered" width="100%">
                <thead class="bg-primary">
                  <tr class="text-white" style="border: 1px solid black">
                    <th style="vertical-align:middle;text-align:center"></th>
                    <?php for ($msb = 1; $msb <= $bln1; $msb++) {
                      if ($msb == 10) {
                        $bln = 'OKT';
                      } elseif ($msb == 11) {
                        $bln = 'NOV';
                      } elseif ($msb == 12) {
                        $bln = 'DEC';
                      } else {
                        $bln = ba($msb);
                      }
                    ?>
                      <th style="vertical-align:middle;text-align:center"><?php echo ucwords($bln) ?></th>
                    <?php } ?>
                  </tr>
                </thead>
                <tbody>
                  <td style="vertical-align:middle;text-align:center;width:40">(Mm)</td>
                  <?php
                  $thjn = 0;
                  $sdhjn = 0;

                  $rkp = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and ket='Area' and id_detail in ('CHJN','HHJN') ");
                  $chj2 = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and id_detail in ('CHJN','HHJN') ");
                  for ($msb = 1; $msb <= $bln1; $msb++) {
                    $btg = 'b' . $msb;
                    if ($msb == $bln1) {
                      $tgl = $w0;
                      $sd = sdhi($w0);
                    } else {
                      $tgl = 31;
                      $sd = sbln($tgl);
                    }
                    // $rkp = mysqli_query($conn, "SELECT sum($sd) as sd FROM db_curah_hujan where tahun='$thn1' and periode='$msb' and ket='Area' and id_detail='CHJN' ");
                    $a = $rkp->num_rows - 1;
                    $rkx = 0;
                    foreach ($rkp as $b => $pt1) {
                      if ($msb == $bln1) {
                        if ($w0 == '01') {
                          $tsdhi = (float)$pt1['tgl1'];
                        } elseif ($w0 == '02') {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'];
                        } elseif ($w0 == '03') {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'];
                        } elseif ($w0 == '04') {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'];
                        } elseif ($w0 == '05') {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'];
                        } elseif ($w0 == '06') {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'];
                        } elseif ($w0 == '07') {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'];
                        } elseif ($w0 == '08') {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'];
                        } elseif ($w0 == '09') {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'];
                        } elseif ($w0 == '10') {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'];
                        } elseif ($w0 == '11') {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'];
                        } elseif ($w0 == '12') {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'];
                        } elseif ($w0 == '13') {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'];
                        } elseif ($w0 == '14') {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'];
                        } elseif ($w0 == '15') {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'];
                        } elseif ($w0 == '16') {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'];
                        } elseif ($w0 == '17') {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'];
                        } elseif ($w0 == '18') {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'];
                        } elseif ($w0 == '19') {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'];
                        } elseif ($w0 == '20') {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'];
                        } elseif ($w0 == '21') {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'];
                        } elseif ($w0 == '22') {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'];
                        } elseif ($w0 == '23') {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'];
                        } elseif ($w0 == '24') {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'];
                        } elseif ($w0 == '25') {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'];
                        } elseif ($w0 == '26') {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'];
                        } elseif ($w0 == '27') {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'];
                        } elseif ($w0 == '28') {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'];
                        } elseif ($w0 == '29') {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'];
                        } elseif ($w0 == '30') {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'];
                        } elseif ($w0 == '31') {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'] + (float)$pt1['tgl31'];
                        }
                      } else {
                        $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'] + (float)$pt1['tgl31'];
                      }
                      if ($pt1['periode'] == $msb && $pt1['id_detail'] == 'CHJN') {
                        $rkx += $tsdhi;
                      }
                      if ($b == $a) {
                        $rk2 = $rkx / 13;
                      }
                    }
                    // while ($rk = mysqli_fetch_array($rkp)) {
                    //   $rk2 = $rk['sd'] / 13;
                    // }
                    $sdhjn += $rk2;
                    $tchsd = 0;
                    for ($mst = 1; $mst <= $tgl; $mst++) {
                      $tgl2 = 'tgl' . $mst;
                      $x = 0;
                      $c = $chj2->num_rows - 1;
                      foreach ($chj2 as $d => $pt2) {
                        if ($pt2['estate'] == $pu && $pt2['periode'] == $msb && $pt2['id_detail'] == 'CHJN') {
                          $x += $pt2[$tgl2];
                        }
                        if ($c == $d) {
                          $y += $x;
                        }
                      }
                    }
                    $chsd = $y;
                    $thjn += $chsd;
                    if ($pu == 'BGA') {
                      $chsd = $rk2;
                    } else {
                      $chsd = $tchsd;
                    } ?>
                    <td style="vertical-align:middle;text-align:right;width:40"><?php echo number_format($chsd, 0, ",", ".") ?></td>
                  <?php } ?>
                  <tr style="border: 1px solid black">
                    <td style="vertical-align:middle;text-align:center;width:40">(Hari)</td>
                    <?php
                    $thjn = 0;
                    $sdhjn = 0;
                    for ($msb = 1; $msb <= $bln1; $msb++) {
                      $btg = 'b' . $msb;
                      if ($msb == $bln1) {
                        $tgl = $w0;
                        $sd = sdhi($w0);
                      } else {
                        $tgl = 31;
                        $sd = sbln($tgl);
                      }
                      $a = $rkp->num_rows - 1;
                      $rkx = 0;
                      foreach ($rkp as $b => $pt1) {
                        if ($msb == $bln1) {
                          if ($w0 == '01') {
                            $tsdhi = (float)$pt1['tgl1'];
                          } elseif ($w0 == '02') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'];
                          } elseif ($w0 == '03') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'];
                          } elseif ($w0 == '04') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'];
                          } elseif ($w0 == '05') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'];
                          } elseif ($w0 == '06') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'];
                          } elseif ($w0 == '07') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'];
                          } elseif ($w0 == '08') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'];
                          } elseif ($w0 == '09') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'];
                          } elseif ($w0 == '10') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'];
                          } elseif ($w0 == '11') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'];
                          } elseif ($w0 == '12') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'];
                          } elseif ($w0 == '13') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'];
                          } elseif ($w0 == '14') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'];
                          } elseif ($w0 == '15') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'];
                          } elseif ($w0 == '16') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'];
                          } elseif ($w0 == '17') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'];
                          } elseif ($w0 == '18') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'];
                          } elseif ($w0 == '19') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'];
                          } elseif ($w0 == '20') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'];
                          } elseif ($w0 == '21') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'];
                          } elseif ($w0 == '22') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'];
                          } elseif ($w0 == '23') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'];
                          } elseif ($w0 == '24') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'];
                          } elseif ($w0 == '25') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'];
                          } elseif ($w0 == '26') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'];
                          } elseif ($w0 == '27') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'];
                          } elseif ($w0 == '28') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'];
                          } elseif ($w0 == '29') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'];
                          } elseif ($w0 == '30') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'];
                          } elseif ($w0 == '31') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'] + (float)$pt1['tgl31'];
                          }
                        } else {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'] + (float)$pt1['tgl31'];
                        }
                        if ($pt1['periode'] == $msb && $pt1['id_detail'] == 'HHJN') {
                          $rkx += $tsdhi;
                        }
                        if ($b == $a) {
                          $rk2 = $rkx / 13;
                        }
                      }
                      $sdhjn += $rk2;
                      $tchsd = 0;
                      for ($mst = 1; $mst <= $tgl; $mst++) {
                        $tgl2 = 'tgl' . $mst;
                        $x = 0;
                        $c = $chj2->num_rows - 1;
                        foreach ($chj2 as $d => $pt2) {
                          if ($pt2['estate'] == $pu && $pt2['periode'] == $msb && $pt2['id_detail'] == 'HHJN') {
                            $x += $pt2[$tgl2];
                          }
                          if ($c == $d) {
                            $y += $x;
                          }
                        }
                      }
                      $chsd = $y;
                      $thjn += $chsd;
                      if ($pu == 'BGA') {
                        $chsd = $rk2;
                      } else {
                        $chsd = $tchsd;
                      } ?>
                      <td style="vertical-align:middle;text-align:right;width:40"><?php echo number_format($chsd, 0, ",", ".") ?></td>
                    <?php } ?>
                  </tr>
                </tbody>
              </table>
            </div>
            <br>
            <div class="table-responsive">
              <table id="example4" class="element table-bordered" width="100%">
                <thead class="bg-primary">
                  <tr class="text-white" style="border: 1px solid black">
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
                    <th style="vertical-align:middle;text-align:center" colspan="<?php echo $bln1 + 1 ?>">Rainfall (mm)</th>
                    <th style="vertical-align:middle;text-align:center" colspan="<?php echo $bln1 + 1 ?>">Rainday</th>
                  <tr class="text-white" style="border: 1px solid black">
                    <?php for ($ms = 1; $ms <= $bln1; $ms++) {
                      $bg = 'b' . $ms;
                      if ($ms == 10) {
                        $bln = 'OKT';
                      } elseif ($ms == 11) {
                        $bln = 'NOV';
                      } elseif ($ms == 12) {
                        $bln = 'DEC';
                      } else {
                        $bln = ba($ms);
                      }
                      echo '<th style="vertical-align:middle;text-align:center">' . $bln . '</th>';
                    } ?>
                    <th style="vertical-align:middle;text-align:center"><br>sd.Bi<br><br></th>
                    <?php for ($ms = 1; $ms <= $bln1; $ms++) {
                      $bg = 'b' . $ms;
                      if ($ms == 10) {
                        $bln = 'OKT';
                      } elseif ($ms == 11) {
                        $bln = 'NOV';
                      } elseif ($ms == 12) {
                        $bln = 'DEC';
                      } else {
                        $bln = ba($ms);
                      }
                      echo '<th style="vertical-align:middle;text-align:center">' . $bln . '</th>';
                    } ?>
                    <th style="vertical-align:middle;text-align:center"><br>sd.Bi<br><br></th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  if ($pu == 'BGA') {
                    $rg = mysqli_query($conn, "SELECT * from db_region where (rank='AREA' and left(ar_ch,4)='Area') or rank='LOK' ");
                    $rkp = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and ket='Area' and id_detail='CHJN' ");
                    $chj2 = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and id_detail in ('CHJN','HHJN') ");
                  } elseif (substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') {
                    $rg = mysqli_query($conn, "SELECT * from db_region where (rank='AREA' and left(ar_ch,4)='Area' and lokasi='$pu') or nama_region='$pu' ");
                    $rkp = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and ket='Area' and id_detail='CHJN' ");
                    $chj2 = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and id_detail in ('CHJN','HHJN') ");
                  } else {
                    $rg = mysqli_query($conn, "SELECT * from db_region where ar_ch='$pu2' and (rank='AREA' and left(ar_ch,4)='Area') ");
                    $rkp = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and ket='Area' and id_detail='CHJN' ");
                    $chj2 = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and id_detail in ('CHJN','HHJN') ");
                  }


                  $data = [];
                  // NAMA REGION
                  foreach ($rg as $key => $tp) {
                    // while ($tp = mysqli_fetch_array($rg)) {
                    $region = str_replace('Area_', '', $tp['ar_ch']);
                    $data[$key] = ['nama_region' => $region];
                    $msum = msum($region);
                    if ($region == 'KALTENG' or $region == 'KALBAR' or $region == 'RIAU' or substr($region, 0, 3) == 'REG') {
                      $sket = 'Region';
                    } else {
                      $sket = 'Area';
                    }
                    $bagi_hh = hh_ch($region);
                    $thjn = 0;
                    $sdhjn = 0;
                    for ($msb = 1; $msb <= $bln1; $msb++) {

                      $btg = 'b' . $msb;
                      $rkx = 0;
                      $a = $rkp->num_rows - 1;
                      foreach ($rkp as $b => $pt1) {
                        if ($msb == $bln1) {
                          if ($w0 == '01') {
                            $tsdhi = (float)$pt1['tgl1'];
                          } elseif ($w0 == '02') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'];
                          } elseif ($w0 == '03') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'];
                          } elseif ($w0 == '04') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'];
                          } elseif ($w0 == '05') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'];
                          } elseif ($w0 == '06') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'];
                          } elseif ($w0 == '07') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'];
                          } elseif ($w0 == '08') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'];
                          } elseif ($w0 == '09') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'];
                          } elseif ($w0 == '10') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'];
                          } elseif ($w0 == '11') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'];
                          } elseif ($w0 == '12') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'];
                          } elseif ($w0 == '13') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'];
                          } elseif ($w0 == '14') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'];
                          } elseif ($w0 == '15') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'];
                          } elseif ($w0 == '16') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'];
                          } elseif ($w0 == '17') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'];
                          } elseif ($w0 == '18') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'];
                          } elseif ($w0 == '19') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'];
                          } elseif ($w0 == '20') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'];
                          } elseif ($w0 == '21') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'];
                          } elseif ($w0 == '22') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'];
                          } elseif ($w0 == '23') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'];
                          } elseif ($w0 == '24') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'];
                          } elseif ($w0 == '25') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'];
                          } elseif ($w0 == '26') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'];
                          } elseif ($w0 == '27') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'];
                          } elseif ($w0 == '28') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'];
                          } elseif ($w0 == '29') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'];
                          } elseif ($w0 == '30') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'];
                          } elseif ($w0 == '31') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'] + (float)$pt1['tgl31'];
                          }
                        } else {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'] + (float)$pt1['tgl31'];
                        }
                        if ($pt1['periode'] == $msb) {
                          $rkx += $tsdhi;
                        }
                        if ($b == $a) {
                          $rk2 = $rkx / $bagi_hh;
                        }
                      }

                      if ($msb == $bln1) {
                        $tgl = $w0;
                      } else {
                        $tgl = 31;
                      }
                      $sdhjn += $rk2;
                      $chsd = 0;
                      $y = 0;
                      for ($mst = 1; $mst <= $tgl; $mst++) {
                        $tgl2 = 'tgl' . $mst;
                        $x = 0;
                        $c = $chj2->num_rows - 1;
                        foreach ($chj2 as $d => $pt2) {
                          if ($pt2['estate'] == $region && $pt2['periode'] == $msb && $pt2['id_detail'] == 'CHJN') {
                            $x += $pt2[$tgl2];
                          }
                          if ($c == $d) {
                            $y += $x;
                          }
                        }
                      }
                      $chsd = $y;
                      $thjn += $chsd;
                      $data[$key] += ['chsd' => $chsd];

                      if ($region == 'BGA') {
                        $curah_hujan = $rk2;
                      } else {
                        $curah_hujan = $chsd;
                      }
                      $data[$key]['rainfall'][] = ['curah_hujan' => $curah_hujan];
                    }
                    if ($region == 'BGA') {
                      $sd_hujan = $sdhjn;
                    } else {
                      $sd_hujan = $thjn;
                    }
                    $data[$key] += ['sd_hujan' => $sd_hujan];


                    $thjn = 0;
                    $sdhjn = 0;
                    for ($msb = 1; $msb <= $bln1; $msb++) {
                      $btg = 'b' . $msb;

                      $tgs = 0;
                      $e = $rkp->num_rows - 1;
                      foreach ($rkp as $f => $pt3) {
                        if ($msb == $bln1) {
                          if ($w0 == '01') {
                            $tsdhi = (float)$pt1['tgl1'];
                          } elseif ($w0 == '02') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'];
                          } elseif ($w0 == '03') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'];
                          } elseif ($w0 == '04') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'];
                          } elseif ($w0 == '05') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'];
                          } elseif ($w0 == '06') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'];
                          } elseif ($w0 == '07') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'];
                          } elseif ($w0 == '08') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'];
                          } elseif ($w0 == '09') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'];
                          } elseif ($w0 == '10') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'];
                          } elseif ($w0 == '11') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'];
                          } elseif ($w0 == '12') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'];
                          } elseif ($w0 == '13') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'];
                          } elseif ($w0 == '14') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'];
                          } elseif ($w0 == '15') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'];
                          } elseif ($w0 == '16') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'];
                          } elseif ($w0 == '17') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'];
                          } elseif ($w0 == '18') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'];
                          } elseif ($w0 == '19') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'];
                          } elseif ($w0 == '20') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'];
                          } elseif ($w0 == '21') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'];
                          } elseif ($w0 == '22') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'];
                          } elseif ($w0 == '23') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'];
                          } elseif ($w0 == '24') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'];
                          } elseif ($w0 == '25') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'];
                          } elseif ($w0 == '26') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'];
                          } elseif ($w0 == '27') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'];
                          } elseif ($w0 == '28') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'];
                          } elseif ($w0 == '29') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'];
                          } elseif ($w0 == '30') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'];
                          } elseif ($w0 == '31') {
                            $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'] + (float)$pt1['tgl31'];
                          }
                        } else {
                          $tsdhi = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'] + (float)$pt1['tgl31'];
                        }
                        if ($pt3['periode'] == $msb && $region == 'BGA' && ($pt3['id_lokasi'] == 'KALTENG' || $pt3['id_lokasi'] == 'KALBAR' || $pt3['id_lokasi'] == 'RIAU')) {
                          $tgs += $tsdhi;
                        } elseif ($pt3['periode'] == $msb && $pt3['id_lokasi'] == $region) {
                          $tgs += $tsdhi;
                        } elseif ($pt3['periode'] == $msb && $pt3['id_region'] == $region) {
                          $tgs += $tsdhi;
                        } elseif ($pt3['periode'] == $msb && $pt3['id_area'] == $region) {
                          $tgs += $tsdhi;
                        } elseif ($pt3['periode'] == $msb && $pt3['mill'] == $region) {
                          $tgs += $tsdhi;
                        }
                        if ($f == $e) {
                          $rk2 = $tgs / $bagi_hh;
                        }
                      }
                      if ($msb == $bln1) {
                        $tgl = $w0;
                      } else {
                        $tgl = 31;
                      }
                      $sdhjn += $rk2;
                      $chsd = 0;
                      $y = 0;
                      for ($mst = 1; $mst <= $tgl; $mst++) {
                        $tgl2 = 'tgl' . $mst;
                        $x = 0;
                        $c = $chj2->num_rows - 1;
                        foreach ($chj2 as $d => $pt2) {
                          if ($pt2['estate'] == $region && $pt2['periode'] == $msb && $pt2['id_detail'] == 'HHJN') {
                            $x += $pt2[$tgl2];
                          }
                          if ($c == $d) {
                            $y += $x;
                          }
                        }
                      }
                      $chsd = $y;
                      $thjn += $chsd;

                      if ($region == 'BGA' or $region == 'KALTENG' or $region == 'KALBAR' or $region == 'RIAU') {
                        $hari_hujan = $rk2;
                      } else {
                        $hari_hujan = $chsd;
                      }
                      $data[$key]['rainday'][] = ['hari_hujan' => $hari_hujan];
                    }
                    if ($region == 'BGA' or $region == 'KALTENG' or $region == 'KALBAR' or $region == 'RIAU') {
                      $sd_hh = $sdhjn;
                    } else {
                      $sd_hh = $thjn;
                    }
                    $data[$key] += ['sd_hh' => $sd_hh];
                  }
                  foreach ($data as $key => $row) {
                    if ($row['chsd'] > 0 and $row['chsd'] <= 100) {
                      $fp0 = '#000';
                      $wp0 = '#FF0';
                    } //kuning
                    elseif ($row['chsd'] > 100 and $row['chsd'] <= 300) {
                      $fp0 = '#000';
                      $wp0 = '#0F0';
                    } //biru
                    elseif ($row['chsd'] > 300 and $row['chsd'] <= 500) {
                      $fp0 = '#FFF';
                      $wp0 = '#F36';
                    } //merah
                    elseif ($row['chsd'] > 500) {
                      $fp0 = '#FFF';
                      $wp0 = '#F00';
                    } //Merah tua
                    else {
                      $fp0 = '#FFF';
                      $wp0 = '';
                    }
                  ?>

                    <tr style="border: 1px solid black">
                      <td style="vertical-align:middle;text-align:center;width:10;border-bottom:<?php echo $bb ?>"><?php echo $row['nama_region']; ?></td>
                      <?php
                      foreach ($row['rainfall'] as $r) {
                      ?>
                        <td style="vertical-align:middle;text-align:right;background:<?= $wp0 ?>;color:<?= $fp0 ?>"><?= number_format($r['curah_hujan'], 0) ?></td>
                      <?php } ?>

                      <td style="vertical-align:middle;text-align:right"><?= number_format($row['sd_hujan'], 0) ?></td>

                      <?php
                      foreach ($row['rainday'] as $r2) {
                      ?>
                        <td style="vertical-align:middle;text-align:right"><?= number_format($r2['hari_hujan'], 0) ?></td>
                      <?php } ?>
                      <td style="vertical-align:middle;text-align:right"><?= number_format($row['sd_hh'], 0) ?></td>
                    </tr>
                  <?php  } ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
    </div>
  </section>

  <?php
  $fr1 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln2' and ket<>'M' and ket<>'L' ");
  while ($fg1 = mysqli_fetch_array($fr1)) {
    $result1[] = $fg1;
  }
  $fr2 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and ket<>'M' and ket<>'L'  ");
  for ($ms = 1; $ms <= $w0; $ms++) {
    foreach ($fr2 as $fg2) {
      if ($fg2['tgl'] == $ms) {
        $result2[] = $fg2;
      }
    }
  }
  $fr3 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and ket<>'M' and ket<>'L'  ");
  for ($ms = 1; $ms <= $bln1; $ms++) {
    foreach ($fr3 as $fg3) {
      if ($fg3['periode'] == $ms) {
        $result3[] = $fg3;
      }
    }
  }
  ?>
  <script>
    if ($("#Curah_hujan1X").length) {
      var ctx = document.getElementById("Curah_hujan1").getContext("2d");
      var myChart = new Chart(ctx, {
        type: "bar",
        data: {
          labels: [<?php
                    $ac1 = mysqli_query($conn, "SELECT * FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln2' and estate='$pu' and id_detail='CHJN' ");
                    foreach ($result1 as $a1) {
                      $act1 = 'tgl' . $a1['tgl'];
                      $a = $ac1->num_rows - 1;
                      $x = 0;
                      foreach ($ac1 as $b => $nb1) {
                        $x += (float)$nb1[$act1];
                        if ($b == $a) {
                          if ($x > 0) {
                            echo str_replace("tgl", "", $act1) . ',';
                          }
                        }
                      }
                    }
                    $ac2 = mysqli_query($conn, "SELECT * FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln1' and estate='$pu' and id_detail='CHJN' ");
                    foreach ($result2 as $a2) {
                      $act2 = 'tgl' . $a2['tgl'];
                      $a = $ac2->num_rows - 1;
                      $x = 0;
                      foreach ($ac2 as $b => $nb2) {
                        $x += (float)$nb2[$act2];
                        if ($b == $a) {
                          if ($x > 0) {
                            echo str_replace("tgl", "", $act2) . ',';
                          }
                        }
                      }
                    }
                    ?>],
          datasets: [{
              label: "Standar",
              type: "line",
              data: [<?php
                      $ac3 = mysqli_query($conn, "SELECT * FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln2' and estate='$pu' and id_detail='CHJN' ");
                      foreach ($result1 as $a3) {
                        $act3 = 'tgl' . $a3['tgl'];
                        $a = $ac3->num_rows - 1;
                        $x = 0;
                        foreach ($ac3 as $b => $nb3) {
                          $x += (float)$nb3[$act3];
                          if ($b == $a) {
                            if ($x > 0) {
                              echo '20,';
                            }
                          }
                        }
                      }
                      $ac4 = mysqli_query($conn, "SELECT * FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln1' and estate='$pu' and id_detail='CHJN' ");
                      foreach ($result2 as $a4) {
                        $act4 = 'tgl' . $a4['tgl'];
                        $a = $ac4->num_rows - 1;
                        $x = 0;
                        foreach ($ac4 as $b => $nb4) {
                          $x += (float)$nb4[$act4];
                          if ($b == $a) {
                            if ($x > 0) {
                              echo '20,';
                            }
                          }
                        }
                      }
                      ?>],
              backgroundColor: "rgba(255, 64, 123,0)",
              borderColor: "rgba(255, 64, 123,1)",
              pointRadius: 0,
              borderWidth: 6
            },
            {
              label: "Aktual",
              type: "bar",
              data: [<?php
                      $ac5 = mysqli_query($conn, "SELECT * FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln2' and estate='$pu' and id_detail='CHJN' ");
                      foreach ($result1 as $a5) {
                        $act5 = 'tgl' . $a5['tgl'];

                        $a = $ac5->num_rows - 1;
                        $x = 0;
                        foreach ($ac5 as $b => $nb5) {
                          $x += (float)$nb5[$act5];
                          if ($b == $a) {
                            if ($x > 0) {
                              echo round($x, 2) . ',';
                            }
                          }
                        }
                      }
                      $ac6 = mysqli_query($conn, "SELECT * FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln1' and estate='$pu' and id_detail='CHJN' ");
                      foreach ($result2 as $a6) {
                        $act6 = 'tgl' . $a6['tgl'];

                        $a = $ac6->num_rows - 1;
                        $x = 0;
                        foreach ($ac6 as $b => $nb6) {
                          $x += (float)$nb6[$act6];
                          if ($b == $a) {
                            if ($x > 0) {
                              echo round($x, 2) . ',';
                            }
                          }
                        }
                      }
                      ?>],
              backgroundColor: "rgba(89, 105, 255,1)",
              borderColor: "rgba(89, 105, 255,1)",
              borderWidth: 1
            }
          ]
        },
        options: {
          responsive: true,
          tooltips: {
            mode: 'index',
            intersect: false,
            //callbacks: {label: function(tooltipItem, data) {return currency(tooltipItem.yLabel,'.');}} 
          },
          hover: {
            mode: 'nearest',
            intersect: false
          },
          legend: {
            display: true,
            position: "top",
          }
        }

      });
    }
    //----------------------------------------------------------
    var options = {
      series: [{
        name: 'Standar',
        type: 'line',
        data: [<?php
                $ac3 = mysqli_query($conn, "SELECT * FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln2' and estate='$pu' and id_detail='CHJN' ");
                foreach ($result1 as $a3) {
                  $act3 = 'tgl' . $a3['tgl'];

                  $a = $ac3->num_rows - 1;
                  $x = 0;
                  foreach ($ac3 as $b => $nb3) {
                    $x += (float)$nb3[$act3];
                    if ($b == $a) {
                      if ($x > 0) {
                        echo '20,';
                      }
                    }
                  }
                }
                $ac4 = mysqli_query($conn, "SELECT * FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln1' and estate='$pu' and id_detail='CHJN' ");
                foreach ($result2 as $a4) {
                  $act4 = 'tgl' . $a4['tgl'];

                  $a = $ac4->num_rows - 1;
                  $x = 0;
                  foreach ($ac4 as $b => $nb4) {
                    $x += (float)$nb4[$act4];
                    if ($b == $a) {
                      if ($x > 0) {
                        echo '20,';
                      }
                    }
                  }
                }
                ?>]
      }, {
        name: 'Aktual',
        type: 'column',
        data: [<?php
                $ac5 = mysqli_query($conn, "SELECT * FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln2' and estate='$pu' and id_detail='CHJN' ");
                foreach ($result1 as $a5) {
                  $act5 = 'tgl' . $a5['tgl'];

                  $a = $ac5->num_rows - 1;
                  $x = 0;
                  foreach ($ac5 as $b => $nb5) {
                    $x += (float)$nb5[$act5];
                    if ($b == $a) {
                      if ($x > 0) {
                        echo round($x, 2) . ',';
                      }
                    }
                  }
                }
                $ac6 = mysqli_query($conn, "SELECT * FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln1' and estate='$pu' and id_detail='CHJN' ");
                foreach ($result2 as $a6) {
                  $act6 = 'tgl' . $a6['tgl'];

                  $a = $ac6->num_rows - 1;
                  $x = 0;
                  foreach ($ac6 as $b => $nb6) {
                    $x += (float)$nb6[$act6];
                    if ($b == $a) {
                      if ($x > 0) {
                        echo round($x, 2) . ',';
                      }
                    }
                  }
                }
                ?>]
      }],
      chart: {
        height: 300,
        type: 'line',
        stacked: false
      },
      toolbar: {
        show: false
      },
      dataLabels: {
        enabled: false
      },
      stroke: {
        width: [3, 0],
        curve: 'smooth'
      },
      colors: ['#FF0000', '#008FFB'], //#2eca6a
      //title: { text: 'Pemakain BBM Solar', align: 'left', offsetX: 110 },
      xaxis: {
        categories: [<?php
                      $ac1 = mysqli_query($conn, "SELECT * FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln2' and estate='$pu' and id_detail='CHJN' ");
                      foreach ($result1 as $a1) {
                        $act1 = 'tgl' . $a1['tgl'];

                        $a = $ac1->num_rows - 1;
                        $x = 0;
                        foreach ($ac1 as $b => $nb1) {
                          $x += (float)$nb1[$act1];
                          if ($b == $a) {
                            if ($x > 0) {
                              echo str_replace("tgl", "", $act1) . ',';
                            }
                          }
                        }
                      }
                      $ac2 = mysqli_query($conn, "SELECT * FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln1' and estate='$pu' and id_detail='CHJN' ");
                      foreach ($result2 as $a2) {
                        $act2 = 'tgl' . $a2['tgl'];

                        $a = $ac2->num_rows - 1;
                        $x = 0;
                        foreach ($ac2 as $b => $nb2) {
                          $x += (float)$nb2[$act2];
                          if ($b == $a) {
                            if ($x > 0) {
                              echo str_replace("tgl", "", $act2) . ',';
                            }
                          }
                        }
                      }
                      ?>],
      },
      yaxis: [{
          axisTicks: {
            show: true,
          },
          axisBorder: {
            show: true,
            color: '#008FFB'
          },
          labels: {
            style: {
              colors: '#008FFB',
            }
          },
          title: {
            text: "Curah Hujan (mm)",
            style: {
              color: '#008FFB',
            }
          },
          tooltip: {
            enabled: true
          }
        } //,
        //{
        //  seriesName: 'Income', opposite: true, axisTicks: { show: true, },
        //  axisBorder: { show: true, color: '#00E396' },
        //  labels: { style: {colors: '#00E396', } },
        //  title: { text: "Rasio", style: { color: '#00E396', } },
        //},
      ],
      // topRight, topLeft, bottomRight, bottomLeft
      //tooltip: { fixed: {   enabled: true,  position: 'topLeft',  offsetY: 30,  offsetX: 60 }, },
      legend: {
        position: 'top',
        horizontalAlign: 'left',
        offsetX: 40
      },
      grid: {
        yaxis: {
          lines: {
            show: false,
          }
        },
        xaxis: {
          lines: {
            show: false,
          }
        }
      },
      fill: {
        opacity: [0.85, 0.25, 1],
        gradient: {
          inverseColors: false,
          shade: 'light',
          type: "vertical",
          opacityFrom: 0.85,
          opacityTo: 0.55,
          stops: [0, 100, 100, 100]
        }
      },

      plotOptions: {
        bar: {
          dataLabels: {
            orientation: 'vertical',
            position: 'top'
          }
        }
      },
      dataLabels: {
        position: 'top',
        enabled: true,
        enabledOnSeries: [1],
        background: {
          enabled: false
        },
        style: {
          fontSize: '11pt',
          colors: ['#000']
        }, //, colors: ['#000']
        horizontal: true,
        dropShadow: {
          enabled: false
        }
      },
    };

    var chart = new ApexCharts(document.querySelector("#Curah_hujan1"), options);
    chart.render();
    //============================	
    var options = {
      series: [{
        name: ' Standar',
        type: 'line',
        data: [
          <?php
          $ac4 = mysqli_query($conn, "SELECT * FROM db_curah_hujan WHERE tahun='$thn1' and estate='$pu' and id_detail='CHJN' ");
          foreach ($result3 as $a4) {
            $act4 = 'tgl' . $a4['tgl'];
            $bl4 = $a4['periode'];
            $a = $ac4->num_rows - 1;
            $x = 0;
            foreach ($ac4 as $b => $nb4) {
              if ($nb4['periode'] == $bl4)
                $x += (float)$nb4[$act4];
              if ($b == $a) {
                if ($x > 0) {
                  echo '20,';
                }
              }
            }
          } ?>
        ]
      }, {
        name: ' Aktual',
        type: 'line',
        data: [
          <?php $ac6 = mysqli_query($conn, "SELECT * FROM db_curah_hujan WHERE tahun='$thn1' and estate='$pu' and id_detail='CHJN' ");
          foreach ($result3 as $a6) {
            $act6 = 'tgl' . $a6['tgl'];
            $bl6 = $a6['periode'];

            $a = $ac6->num_rows - 1;
            $x = 0;
            foreach ($ac6 as $b => $nb6) {
              if ($nb6['periode'] == $bl6)
                $x += (float)$nb6[$act6];
              if ($b == $a) {
                if ($x > 0) {
                  echo round($x, 2) . ',';
                }
              }
            }
          }  ?>
        ]
      }],
      chart: {
        height: 300,
        type: 'line',
        stacked: false,
      },
      toolbar: {
        show: false
      },
      colors: ['#FF0000', '#00E396'],
      grid: {
        yaxis: {
          lines: {
            show: false,
          }
        },
        xaxis: {
          lines: {
            show: false,
          }
        }
      },
      stroke: {
        width: [4, 2],
        curve: 'smooth'
      },
      legend: {
        position: 'top',
        horizontalAlign: 'left'
      },
      plotOptions: {
        bar: {
          dataLabels: {
            orientation: 'vertical',
            position: 'top'
          }
        }
      },
      dataLabels: {
        position: 'top',
        enabled: false,
        enabledOnSeries: [1],
        background: {
          enabled: false
        },
        style: {
          fontSize: '10pt',
          colors: ['#000']
        }, //
        horizontal: true,
        dropShadow: {
          enabled: false
        }
      },
      fill: {
        opacity: 1
      },
      labels: [
        <?php
        $ac2 = mysqli_query($conn, "SELECT * FROM db_curah_hujan WHERE tahun='$thn1' and estate='$pu' and id_detail='CHJN' ");
        foreach ($result3 as $a2) {
          $act2 = 'tgl' . $a2['tgl'];
          $bl2 = $a2['periode'];

          $a = $ac2->num_rows - 1;
          $x = 0;
          foreach ($ac2 as $b => $nb2) {
            if ($nb2['periode'] == $bl2)
              $x += (float)$nb2[$act2];
            if ($b == $a) {
              if ($x > 0) {
                echo str_replace("tgl", "", $act2) . ',';
              }
            }
          }
        } ?>
      ],
      markers: {
        fillColors: ['#800000', '#775DD0']
      }, //#00E396   #775DD0
      markers: {
        size: 0
      },
      //xaxis: {type: 'date', },
      xaxis: {
        type: 'date',
        lines: {
          show: false
        },
        labels: {
          show: false
        }
      },
      yaxis: {
        title: {
          text: ' Curah Hujan (mm)',
        }
      }, // , max: 10
      tooltip: {
        shared: true,
        intersect: false,
        y: {
          formatter: function(y) {
            if (typeof y !== "undefined") {
              return y + " mm";
            }
            return y;
          }
        }
      }
    };

    var chart = new ApexCharts(document.querySelector("#Curah_hujan2"), options);
    chart.render();
  </script>
  </script>
  <script type="text/javascript">
    //---------------------------------------------------
    $(document).ready(function() {
      $('#download').click(function() {
        f = document.getElementById('export').value;
        if (f == '') {
          document.getElementById('export').focus();
        } else {
          var url = "../Excel/excel_curahhujan_xlsx?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>&ep=" + f;
          window.location.href = url;
        }
      });

    });
  </script>
  <script type="text/javascript">
    //---------------------------------------------------
    $(document).ready(function() {
      var table = $('#example4').DataTable({
        paging: false,
        bSort: false,
        fixedColumns: {
          left: 1
        },
        fixedHeader: {
          header: true,
          footer: true
        }
      });


      var table = $('#example2').DataTable({
        paging: false,
        bSort: false,
        fixedColumns: {
          left: 1
        },
        fixedHeader: {
          header: true,
          footer: true
        }
      });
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
    //$(document).ready(function(){ $("#pi, #pl").datepicker({buttonImageOnly: true, changeMonth: true, changeYear: true, dateFormat: "dd-mm-yy"});	})
    $(document).ready(function() {
      $("#pi").datepicker({
        dateFormat: "dd-mm-yy",
        changeMonth: true,
        changeYear: true,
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
      });
    });
  </script>