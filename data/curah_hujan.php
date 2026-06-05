<?php if (isset($_GET['c']) == 1) {
  include 'conn.php';
} else {
  include 'index.php';
}
include 'fungsi.php';
include 'include.php';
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
$pu = 'BGA';
?>
<main id="main" class="main">
  <div id="zoom_content">
    <?php

    $url = 'main-dashboard?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl;

    ?>
    <div class="text-end" style="margin-top: -10px;">
      <a href="<?= $url ?> " class="btn btn-danger">Back Dashboard</a>
    </div>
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
                <span class="input-group-text" id="inputGroupPrepend2">Unit Kerja</span>
                <select name="pu" id="pu" class="form-control bg-light" aria-describedby="inputGroupPrepend2" readonly>
                  <option value="BGA" selected>BGA</option>
                  <!-- <option value="<?php echo $pu ?>" selected><?php
                                                                  // if ($pu == 'BGA' or substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') {
                                                                  //                                               echo $pu;
                                                                  //                                             } else {
                                                                  //                                               echo uk($pu2);
                                                                  //                                             } 
                                                                  ?></option>
                <?php
                // $q2 = mysqli_query($conn, "select * from db_region where (rank='AREA' and left(ar_ch,4)='Area') or rank='LOK' ");
                // while ($data = mysqli_fetch_array($q2)) {
                //   if ($pu == str_replace('Area_', '', $data['ar_ch'])) {
                //     $f = 'disabled';
                //   } else {
                //     $f = '';
                //   }
                //   echo "<option value=" . str_replace('Area_', '', $data['ar_ch']) . " $f>" . uk($data['ar_ch']) . "</option>";
                // }
                ?> -->
                </select>
              </div>
            </div>

            <div class="col-md-2">
              <div class="input-group">
                <span class="input-group-text" id="inputGroupPrepend2">Tanggal Laporan</span>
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
                    $rkp_chjn = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and id_detail='CHJN' ");
                    $rkp_hhjn = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and ket='Area' and id_detail='HHJN' ");

                    for ($msb = 1; $msb <= $bln1; $msb++) {
                      $btg = 'b' . $msb;
                      if ($msb == $bln1) {
                        $ta = (int)$w0;
                      } else {
                        $ta = 31;
                      }
                      $rk1 = 0;
                      $total_hhsdi = 0;
                      foreach ($rkp_chjn as $dd => $pt1) {
                        if ($pt1['estate'] == $pu && $pt1['periode'] == $msb) {
                          for ($w = 1; $w <= $ta; $w++) {
                            $rk1 += (float)$pt1['tgl' . $w];
                            if ($pt1['tgl' . $w] == 0) {
                              $total_hhsdi = $total_hhsdi;
                            } else {
                              $total_hhsdi++;
                            }
                          }
                        }
                      }

                      $total_chsdi = $rk1;



                      // $rkp1 = mysqli_query($conn, "SELECT 
                      // SUM(CASE WHEN tahun='$thn1' and periode='$msb' and ket='Area' and id_detail='HHJN' THEN $ta ELSE 0 END) AS hh FROM db_curah_hujan ");
                      // while ($rk1 = mysqli_fetch_array($rkp1)) {
                      //   $total_hhsdi = $rk1['hh'] / 13;
                      // }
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
                        $ta = (int)$w0;
                      } else {
                        $ta = 31;
                      }
                      $rk1 = 0;
                      $rhh2 = 0;
                      foreach ($rkp_chjn as $dd => $pt1) {
                        if ($pt1['estate'] == $pu && $pt1['periode'] == $msb) {
                          for ($w = 1; $w <= $ta; $w++) {
                            $rk1 += (float)$pt1['tgl' . $w];
                            if ($pt1['tgl' . $w] == 0) {
                              $rhh2 = $total_hhsdi;
                            } else {
                              $rhh2++;
                            }
                          }
                        }
                      }
                      $rch2 = $rk1;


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
                    <td style="vertical-align:middle;text-align:right;width:40"><?php echo number_format($hi, 2, ",", ".") ?></td>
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
                    <th style="vertical-align:middle;text-align:center" colspan="10">Curah Hujan Harian (mm)</th>
                    <th style="vertical-align:middle;text-align:center" colspan="3">Rekapitulasi</th>
                  <tr class="text-white" style="border: 1px solid black">
                    <?php
                    if ($w0 <= 10) {
                      $wa = 1;
                      $wb = 10;
                    } else {
                      $wa = $w0 - 9;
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
                    $rs1 = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and id_detail='CHJN' ");
                  } elseif (substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') {
                    $rg = mysqli_query($conn, "SELECT * from db_region where (rank='AREA' and left(ar_ch,4)='Area' and lokasi='$pu') or nama_region='$pu' ");
                    $rs1 = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and id_detail='CHJN' ");
                  } else {
                    $rg = mysqli_query($conn, "SELECT * from db_region where ar_ch='$pu2' and (rank='AREA' and left(ar_ch,4)='Area') ");
                    $rs1 = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and id_detail='CHJN' ");
                  }

                  while ($tp = mysqli_fetch_array($rg)) {
                    $region = str_replace('Area_', '', $tp['ar_ch']);
                    $hr = 0;
                    $dry = 0;
                    $dry2 = array();
                    for ($d = 1; $d <= $sd; $d++) {
                      $jhr = 'tgl' . $d;
                      $jh = mysqli_query($conn, "SELECT $jhr as jhr FROM db_curah_hujan where tahun='$thn1' and periode='$bln1' and estate='$region' and id_detail='CHJN' ");
                      while ($tjh = mysqli_fetch_array($jh)) {
                        if ($tjh['jhr'] == 0) {
                          $hr = $hr;
                          $dry = $dry + 1;
                        } else {
                          $hr++;
                          $dry = 0;
                        }
                        $dry2[] = array('dta' => $dry);
                      }
                    }

                    sort($dry2);
                    foreach ($dry2 as $key => $val) {
                      $data = $val['dta'];
                    }
                  ?>
                    <tr style="border: 1px solid black">
                      <td style="vertical-align:middle;text-align:center;width:10;border-bottom:<?php echo $bb ?>"><?php echo $region; ?></td>
                      <?php
                      for ($msb = 1; $msb <= $bln1; $msb++) {
                        $btg = 'b' . $msb;
                        if ($msb == $bln1) {
                          $ta = (int)$w0;
                        } else {
                          $ta = 31;
                        }
                        $rk1 = 0;
                        foreach ($rkp_chjn as $dd => $pt1) {
                          if ($pt1['estate'] == $pu && $pt1['periode'] == $msb) {
                            for ($w = 1; $w <= $ta; $w++) {
                              $rk1 += (float)$pt1['tgl' . $w];
                            }
                          }
                        }
                        $total_sdhi = $rk1;
                      }

                      if ($w0 <= 10) {
                        $wa = 1;
                        $wb = 10;
                      } else {
                        $wa = $w0 - 9;
                        $wb = $w0;
                      }
                      for ($ms = $wa; $ms <= $wb; $ms++) {
                        $tgl = 'tgl' . $ms;
                        $fr0 = mysqli_query($conn, "SELECT sum($tgl) as tgl,sum($tsdhi) as sdhi FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln1' and estate='$region' and id_detail='CHJN' ");
                        while ($fr = mysqli_fetch_array($fr0)) {
                          if ($ms > $w0) {
                            $hi = '';
                          } else {
                            $hi = $fr['tgl'];
                          }

                          $area_sdhi = $fr['sdhi'];
                          if ($hi == 0) {
                            $wi = '#FFF';
                          } else {
                            $wi = '';
                          }
                          if ($hi > 0.5 and $hi <= 20) {
                            $fp0 = '#000';
                            $wp0 = '#4CFF4C';
                          } //Pink
                          elseif ($hi > 20 and $hi <= 50) {
                            $fp0 = '#000';
                            $wp0 = '#ffff66';
                          } //Hijau
                          elseif ($hi > 50 and $hi <= 100) {
                            $fp0 = '#000';
                            $wp0 = '#FF69B4';
                          } //Kuning
                          elseif ($hi > 100 and $hi <= 150) {
                            $fp0 = '#FFF';
                            $wp0 = '#f10b0b';
                          } //Merah
                          else {
                            $fp0 = '#FFF';
                            $wp0 = '';
                          }



                      ?>
                          <td style="vertical-align:middle;color:<?php echo $fp0 ?>;background-color:<?php echo $wp0 ?>;text-align:right"><?php echo number_format($hi, 2, ",", ".") ?></td>
                      <?php }
                      }

                      if ($region == 'BGA') {
                        $sdhi = $total_sdhi;
                      } else {
                        $sdhi = $area_sdhi;
                      }
                      ?>
                      <td style="vertical-align:middle;text-align:right;width:60"><?php if ($sdhi == 0) {
                                                                                    echo '';
                                                                                  } else {
                                                                                    echo number_format(round($sdhi, 0), 0, ",", ".");
                                                                                  } ?></td>
                      <td style="vertical-align:middle;text-align:center;width:60"><?php if ($hr == 0) {
                                                                                      echo '';
                                                                                    } else {
                                                                                      echo $hr;
                                                                                    } ?></td>
                      <td style="vertical-align:middle;text-align:center;width:60"><?php if ($data == 0) {
                                                                                      echo '';
                                                                                    } else {
                                                                                      echo $data;
                                                                                    } ?></td>
                    </tr>
                  <?php
                  } ?>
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
                    $rkp = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and id_detail='CHJN' ");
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
                      $rk2 = 0;
                      foreach ($rkp as $dd => $pt1) {
                        if ($pt1['estate'] == $pu && $pt1['periode'] == $msb) {
                          for ($w = 1; $w <= $tgl; $w++) {
                            $rk2 += (float)$pt1['tgl' . $w];
                          }
                        }
                      }
                      $sdhjn += $rk2;
                      $tchsd = 0;
                      for ($mst = 1; $mst <= $tgl; $mst++) {
                        $tgl2 = 'tgl' . $mst;
                        $chj2 = mysqli_query($conn, "SELECT sum($tgl2) as tgl2 FROM db_curah_hujan where tahun='$thn1' and periode='$msb' and estate='$pu' and id_detail='CHJN' ");
                        while ($tp2 = mysqli_fetch_array($chj2)) {
                          $tchsd += $tp2['tgl2'];
                        }
                      }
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
                      $rs1 = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and id_detail='CHJN' ");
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
                        $hari = 0;
                        foreach ($rs1 as $dd => $pt1) {
                          if ($pt1['estate'] == $pu && $pt1['periode'] == $msb) {
                            for ($w = 1; $w <= $tgl; $w++) {
                              if ($pt1['tgl' . $w] == 0) {
                                $hari = $hari;
                              } else {
                                $hari++;
                              }
                            }
                          }
                        }
                        $sdhjn += $hari;
                        $tchsd = 0;
                        for ($mst = 1; $mst <= $tgl; $mst++) {
                          $tgl2 = 'tgl' . $mst;
                          $chj2 = mysqli_query($conn, "SELECT sum($tgl2) as tgl2 FROM db_curah_hujan where tahun='$thn1' and periode='$msb' and estate='$pu' and id_detail='HHJN' ");
                          while ($tp2 = mysqli_fetch_array($chj2)) {
                            $tchsd += $tp2['tgl2'];
                          }
                        }
                        $thjn += $chsd;
                        if ($pu == 'BGA') {
                          $chsd = $hari;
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
                      $rs1 = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and id_detail='CHJN' ");
                    } elseif (substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') {
                      $rg = mysqli_query($conn, "SELECT * from db_region where (rank='AREA' and left(ar_ch,4)='Area' and lokasi='$pu') or nama_region='$pu' ");
                      $rs1 = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and ket='Area' ");
                    } else {
                      $rg = mysqli_query($conn, "SELECT * from db_region where ar_ch='$pu2' and (rank='AREA' and left(ar_ch,4)='Area') ");
                      $rs1 = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and ket='Area' ");
                    }

                    while ($tp = mysqli_fetch_array($rg)) {
                      $region = str_replace('Area_', '', $tp['ar_ch']); ?>
                      <tr style="border: 1px solid black">
                        <td style="vertical-align:middle;text-align:center;width:10;border-bottom:<?php echo $bb ?>"><?php echo $region; ?></td>
                        <?php

                        $data_ch_sd = 0;
                        for ($msb = 1; $msb <= $bln1; $msb++) {
                          $btg = 'b' . $msb;
                          // if ($msb == $bln1) {
                          //   $ta = (int)$w0;
                          // } else {
                          //   $ta = 31;
                          // }
                          // $data_ch = 0;
                          foreach ($rs1 as $dd => $pt1) {
                            $tdhi = 0;
                            if ($pt1['estate'] == $region && $pt1['id_detail'] == 'CHJN' && $pt1['periode'] == $msb) {
                              // for ($w = 1; $w <= $ta; $w++) {
                                $data_ch = (float)$pt1['total'];
                              // }
                            }
                          }
                          $data_ch_sd += $data_ch;
                          if ($data_ch > 0 and $data_ch <= 100) {
                            $fp0 = '#000';
                            $wp0 = '#FF69B4';
                          } //Pink
                          elseif ($data_ch > 100 and $data_ch <= 300) {
                            $fp0 = '#000';
                            $wp0 = '#4CFF4C';
                          } //Hijau
                          elseif ($data_ch > 300 and $data_ch <= 500) {
                            $fp0 = '#000';
                            $wp0 = '#ffff66';
                          } //Kuning
                          elseif ($data_ch > 500) {
                            $fp0 = '#FFF';
                            $wp0 = '#f10b0b';
                          } //Merah
                          else {
                            $fp0 = '#FFF';
                            $wp0 = '';
                          }
                          echo '<td style="vertical-align:middle;text-align:right;background:' . $wp0 . ';color:' . $fp0 . '">' . round($data_ch, 0) . '</td>';
                        }
                        echo '<td style="vertical-align:middle;text-align:right;font-weight:bold">' . number_format($data_ch_sd, 0) . '</td>';
                        ?>

                        <?php
                        $total_hari = 0;
                        for ($msb = 1; $msb <= $bln1; $msb++) {
                          $btg = 'b' . $msb;
                          if ($msb == $bln1) {
                            $ta = (int)$w0;
                          } else {
                            $ta = 31;
                          }
                          $hari = 0;
                          foreach ($rs1 as $dd => $pt1) {
                            if ($pt1['estate'] == $region && $pt1['periode'] == $msb) {
                              for ($w = 1; $w <= $ta; $w++) {
                                if ($pt1['tgl' . $w] == 0) {
                                  $hari = $hari;
                                } else {
                                  $hari++;
                                }
                              }
                            }
                          }
                          if ($msb > $bln1) {
                            $hari = '';
                          } else {
                            $hari = $hari;
                          }
                          $total_hari += $hari;
                          echo '<td style="vertical-align:middle;text-align:right">' . number_format($hari, 0) . '</td>';
                        }
                        echo '<td style="vertical-align:middle;text-align:right;font-weight:bold">' . number_format($total_hari, 0) . '</td>';
                        ?>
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
  </div>
  </section>

  <?php
  $fr1 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln2'");
  while ($fg1 = mysqli_fetch_array($fr1)) {
    $result1[] = $fg1;
  }
  for ($ms = 1; $ms <= $w0; $ms++) {
    $fr2 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms'  ");
    while ($fg2 = mysqli_fetch_array($fr2)) {
      $result2[] = $fg2;
    }
  }

  for ($ms = 1; $ms <= $bln1; $ms++) {
    $fr3 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$ms' ");
    while ($fg3 = mysqli_fetch_array($fr3)) {
      $result3[] = $fg3;
    }
  }
  ?>
  </div>
</main>
<script>
  if ($("#Curah_hujan1X").length) {
    var ctx = document.getElementById("Curah_hujan1").getContext("2d");
    var myChart = new Chart(ctx, {
      type: "bar",
      data: {
        labels: [<?php
                  foreach ($result1 as $a1) {
                    $act1 = 'tgl' . $a1['tgl'];
                    $ac1 = mysqli_query($conn, "SELECT sum($act1) as act1 FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln2' and estate='$pu' and id_detail='CHJN' ");
                    while ($nb1 = mysqli_fetch_array($ac1)) {
                      if ($nb1['act1'] > 0) {
                        echo str_replace("tgl", "", $act1) . ',';
                      }
                    }
                  }
                  foreach ($result2 as $a2) {
                    $act2 = 'tgl' . $a2['tgl'];
                    $ac2 = mysqli_query($conn, "SELECT sum($act2) as act2 FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln1' and estate='$pu' and id_detail='CHJN' ");
                    while ($nb2 = mysqli_fetch_array($ac2)) {
                      if ($nb2['act2'] > 0) {
                        echo str_replace("tgl", "", $act2) . ',';
                      }
                    }
                  }
                  ?>],
        datasets: [{
            label: "Standar",
            type: "line",
            data: [<?php
                    foreach ($result1 as $a3) {
                      $act3 = 'tgl' . $a3['tgl'];
                      $ac3 = mysqli_query($conn, "SELECT sum($act3) as act3 FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln2' and estate='$pu' and id_detail='CHJN' ");
                      while ($nb3 = mysqli_fetch_array($ac3)) {
                        if ($nb3['act3'] > 0) {
                          echo '20,';
                        }
                      }
                    }
                    foreach ($result2 as $a4) {
                      $act4 = 'tgl' . $a4['tgl'];
                      $ac4 = mysqli_query($conn, "SELECT sum($act4) as act4 FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln1' and estate='$pu' and id_detail='CHJN' ");
                      while ($nb4 = mysqli_fetch_array($ac4)) {
                        if ($nb4['act4'] > 0) {
                          echo '20,';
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
                    foreach ($result1 as $a5) {
                      $act5 = 'tgl' . $a5['tgl'];
                      $ac5 = mysqli_query($conn, "SELECT sum($act5) as act5 FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln2' and estate='$pu' and id_detail='CHJN' ");
                      while ($nb5 = mysqli_fetch_array($ac5)) {
                        if ($nb5['act5'] > 0) {
                          echo round($nb5['act5'], 2) . ',';
                        }
                      }
                    }
                    foreach ($result2 as $a6) {
                      $act6 = 'tgl' . $a6['tgl'];
                      $ac6 = mysqli_query($conn, "SELECT sum($act6) as act6 FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln1' and estate='$pu' and id_detail='CHJN' ");
                      while ($nb6 = mysqli_fetch_array($ac6)) {
                        if ($nb6['act6'] > 0) {
                          echo round($nb6['act6'], 2) . ',';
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
              foreach ($result1 as $a3) {
                $act3 = 'tgl' . $a3['tgl'];
                $ac3 = mysqli_query($conn, "SELECT sum($act3) as act3 FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln2' and estate='$pu' and id_detail='CHJN' ");
                while ($nb3 = mysqli_fetch_array($ac3)) {
                  if ($nb3['act3'] > 0) {
                    echo '20,';
                  }
                }
              }
              foreach ($result2 as $a4) {
                $act4 = 'tgl' . $a4['tgl'];
                $ac4 = mysqli_query($conn, "SELECT sum($act4) as act4 FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln1' and estate='$pu' and id_detail='CHJN' ");
                while ($nb4 = mysqli_fetch_array($ac4)) {
                  if ($nb4['act4'] > 0) {
                    echo '20,';
                  }
                }
              }
              ?>]
    }, {
      name: 'Aktual',
      type: 'column',
      data: [<?php
              foreach ($result1 as $a5) {
                $act5 = 'tgl' . $a5['tgl'];
                $ac5 = mysqli_query($conn, "SELECT sum($act5) as act5 FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln2' and estate='$pu' and id_detail='CHJN' ");
                while ($nb5 = mysqli_fetch_array($ac5)) {
                  if ($nb5['act5'] > 0) {
                    echo round($nb5['act5'], 2) . ',';
                  }
                }
              }
              foreach ($result2 as $a6) {
                $act6 = 'tgl' . $a6['tgl'];
                $ac6 = mysqli_query($conn, "SELECT sum($act6) as act6 FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln1' and estate='$pu' and id_detail='CHJN' ");
                while ($nb6 = mysqli_fetch_array($ac6)) {
                  if ($nb6['act6'] > 0) {
                    echo round($nb6['act6'], 2) . ',';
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
                    foreach ($result1 as $a1) {
                      $act1 = 'tgl' . $a1['tgl'];
                      $ac1 = mysqli_query($conn, "SELECT sum($act1) as act1 FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln2' and estate='$pu' and id_detail='CHJN' ");
                      while ($nb1 = mysqli_fetch_array($ac1)) {
                        if ($nb1['act1'] > 0) {
                          echo str_replace("tgl", "", $act1) . ',';
                        }
                      }
                    }
                    foreach ($result2 as $a2) {
                      $act2 = 'tgl' . $a2['tgl'];
                      $ac2 = mysqli_query($conn, "SELECT sum($act2) as act2 FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln1' and estate='$pu' and id_detail='CHJN' ");
                      while ($nb2 = mysqli_fetch_array($ac2)) {
                        if ($nb2['act2'] > 0) {
                          echo str_replace("tgl", "", $act2) . ',';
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
        <?php foreach ($result3 as $a4) {
          $act4 = 'tgl' . $a4['tgl'];
          $bl4 = $a4['periode'];
          $ac4 = mysqli_query($conn, "SELECT sum($act4) as act4 FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bl4' and estate='$pu' and id_detail='CHJN' ");
          while ($nb4 = mysqli_fetch_array($ac4)) {
            if ($nb4['act4'] > 0) {
              echo '20,';
            }
          }
        } ?>
      ]
    }, {
      name: ' Aktual',
      type: 'line',
      data: [
        <?php foreach ($result3 as $a6) {
          $act6 = 'tgl' . $a6['tgl'];
          $bl6 = $a6['periode'];
          $ac6 = mysqli_query($conn, "SELECT sum($act6) as act6 FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bl6' and estate='$pu' and id_detail='CHJN' ");
          while ($nb6 = mysqli_fetch_array($ac6)) {
            if ($nb6['act6'] > 0) {
              echo round($nb6['act6'], 2) . ',';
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
      <?php foreach ($result3 as $a2) {
        $act2 = 'tgl' . $a2['tgl'];
        $bl2 = $a2['periode'];
        $ac2 = mysqli_query($conn, "SELECT sum($act2) as act2 FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bl2' and estate='$pu' and id_detail='CHJN' ");
        while ($nb2 = mysqli_fetch_array($ac2)) {
          if ($nb2['act2'] > 0) {
            echo str_replace("tgl", "", $act2) . ',';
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
      info: false,
      searching: false,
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
      info: false,
      searching: false,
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