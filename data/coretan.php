<?php include 'index.php';
include 'fungsi.php'; //include 'style-table-respon.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
	    </script>  ';
$time_sekarang = time();

if (isset($_GET['pu']) == '') {
  $pu = '';
} else {
  $pu = $_GET['pu'];
}
if (isset($_GET['view']) == '') {
  $view = 'BGA';
} else {
  $view = $_GET['view'];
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
$bln2 = $bln1 - 1;
$tsdhi = sdhi($w0);
$bl = 'b' . $bln2;
$sbl = sdbl($bln1);

$div = array();
$tgl = array();
$rd = mysqli_query($conn, "SELECT * FROM db_region WHERE kelompok='$pu' and kkr='AKTIF'  ");
while ($d = mysqli_fetch_array($rd)) {
  array_push($div, array("div" => $d['nama_region']));
}

for ($ms = 1; $ms <= $w0; $ms++) {
  $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE periode='$bln1' and tgl='$ms' ");
  while ($fr = mysqli_fetch_array($fr0)) {
    $ml = $fr['ket'];
  }
  if ($ml == 'M' or $ml == 'L') {
    $mc = '#CFF';
  } else {
    $mc = '';
  }
  array_push($tgl, array("lnk_tgl" => 'tgl' . $ms, "plh_tgl" => $ms, "ml" => $ml));
}

$xsum = esum($pu);
$result = array();
$rg = mysqli_query($conn, "SELECT * FROM db_pusingan_blok where tahun='2022' and periode='8' and estate='TRYE1' group by tahun,periode,estate,kadvel,blok,id_detail ");
while ($f = mysqli_fetch_array($rg)) {
  array_push($result, array(
    'blok' => $f['blok'], 'kadvel' => $f['kadvel'], 'tt' => $f['tt'], 'luaspanen' => $f['luaspn'], 'id_detail' => $f['id_detail'],
    'tgl1' => $f['tgl1'], 'tgl2' => $f['tgl2'], 'tgl3' => $f['tgl3'], 'tgl4' => $f['tgl4'], 'tgl5' => $f['tgl5'], 'tgl6' => $f['tgl6'], 'tgl7' => $f['tgl7'], 'tgl8' => $f['tgl8'],
    'tgl9' => $f['tgl9'], 'tgl10' => $f['tgl10'], 'tgl11' => $f['tgl11'], 'tgl12' => $f['tgl12'], 'tgl13' => $f['tgl13'], 'tgl14' => $f['tgl14'], 'tgl15' => $f['tgl15'],
    'tgl16' => $f['tgl16'], 'tgl17' => $f['tgl17'], 'tgl18' => $f['tgl18'], 'tgl19' => $f['tgl19'], 'tgl20' => $f['tgl20'], 'tgl21' => $f['tgl21'], 'tgl22' => $f['tgl22'],
    'tgl23' => $f['tgl23'], 'tgl24' => $f['tgl24'], 'tgl25' => $f['tgl25'], 'tgl26' => $f['tgl26'], 'tgl27' => $f['tgl27'], 'tgl28' => $f['tgl28'], 'tgl29' => $f['tgl29'], 'tgl30' => $f['tgl30'],
    'tgl31' => $f['tgl31']
  ));
}
//echo json_encode($result);
?>

<main id="main" class="main">
  <div class="pagetitle">
    <h1>Pusingan Panen per Blok</h1>
  </div><!-- End Page Title -->

  <div class="row">
    <div class="col-lg-12">
      <!-- Browser Default Validation -->
      <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get">

        <div class="col-md-2">
          <div class="input-group">
            <span class="input-group-text" id="inunit">Unit </span>
            <input type="text" name="pu" id="pu" value="<?php echo $pu ?>" class="form-control" data-bs-toggle="modal" data-bs-target="#form_unit" style="text-align:center;font:bold" readonly>
          </div>
        </div>

        <div class="col-md-2">
          <div class="input-group">
            <span class="input-group-text" id="inputGroupPrepend2">Tgl Hi</span>
            <input type="text" name="pi" id="pi" class="form-select" value="<?php echo $pi ?>" maxlength="10" readonly />
          </div>
        </div>


        <div class="col-2">
          <button id="ganti" class="btn btn-primary">Kalkulasi</button>
        </div>


        <div class="col-md-2">
          <div class="input-group">
            <span class="input-group-text" id="inputGroupPrepend2">Group</span>
            <select name="view" id="view" class="form-select" aria-describedby="inputGroupPrepend2">
              <option value="<?php echo $view ?>" selected><?php echo uk($view) ?></option>
              <?php $q2 = mysqli_query($conn, "select * from db_region where em='BGA' or em='REGION' or em='ESTATE' or (em='DIVISI' and kkr='AKTIF') ");
              while ($data = mysqli_fetch_array($q2)) {
                if ($view == $data['nama_region']) {
                  $f = 'disabled';
                } else {
                  $f = '';
                }
                echo "<option value=" . $data['nama_region'] . " $f>" . uk($data['nama_region']) . "</option>";
              } ?>
            </select>
            <span class="input-group-text">
              <a id="download" name="download"><img src="../img/excel-icon.jpeg" class="fa-align-center" style="cursor:pointer; width:20px; height:20px"></a>
            </span>
          </div>
        </div>

      </form>
    </div>
  </div>

  <div class="modal fade" id="form_unit" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Pilih Unit</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

          <div style="padding-top: 3px;">
            <div class="table_wrapper2">
              <div class="tableFixHead2">
                <table class="table datatable">
                  <thead>
                    <th style="position: sticky;text-align:center; background-color:#FF8080;">No</th>
                    <th style="text-align:center; background-color:#FF8080;">Lokasi</th>
                    <th style="text-align:center; background-color:#FF8080;">Region</th>
                    <th style="text-align:center; background-color:#FF8080;">Area</th>
                    <th style="text-align:center; background-color:#FF8080;">Unit</th>
                  </thead>
                  <tbody>

                    <?php $n = 1;
                    $mn2 = mysqli_query($conn, "SELECT * FROM db_region WHERE rank='ESTATE' ");
                    while ($mn = mysqli_fetch_array($mn2)) {
                      if ($mn['lokasi'] == $user_name or $mn['rg'] == $user_name or $mn['ar'] == $user_name) {
                        $bgr = '#AFF';
                      } else {
                        $bgr = '';
                      }
                    ?>
                      <tr class="cari-unit" nama-unit="<?php echo $mn['nama_region'] ?>" style="cursor:pointer;height:10px">
                        <td scope="row" style="vertical-align:middle" align="center"><?php echo $n++; ?></td>
                        <td scope="row" style="vertical-align:middle" align="center"><?php echo $mn['lokasi']; ?></td>
                        <td scope="row" style="vertical-align:middle" align="center"><?php echo $mn['rg']; ?></td>
                        <td scope="row" style="vertical-align:middle" align="center"><?php echo uk($mn['ar']); ?></td>
                        <td scope="row" style="vertical-align:middle; background:<?php echo $bgr ?>" align="center"><?php echo $mn['nama_region']; ?></td>
                      </tr>
                    <?php } ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div><!-- End Disabled Backdrop Modal-->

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
      <div class="col-lg-12">
        <div class="card">
          <div class="card-body">

            <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
              <?php $n = 0;
              foreach ($div as $key => $val0) {
                $n++;
                if ($n == 1) {
                  $ac = 'active';
                } else {
                  $ac = '';
                } ?>
                <li class="nav-item" role="presentation">
                  <button class="nav-link <?php echo $ac ?>" id="pills-<?php echo $n ?>-tab" data-bs-toggle="pill" data-bs-target="#fill-<?php echo $n ?>" type="button" role="tab" aria-controls="pills-<?php echo $n ?>" aria-selected="true"><?php echo $val0['div'] ?></button>
                </li>
              <?php } ?>
            </ul>



            <div class="tab-content pt-1" id="myTabContent">
              <?php $nt = 0;

              $data = mysqli_query($conn, "SELECT * FROM db_pusingan_blok where tahun='$thn1' and periode='$bln1' and id_detail in ('PUSP','LUAS') ");
              // $rl = mysqli_query($conn, "SELECT * FROM db_pusingan_blok where tahun='$thn1' and periode='$bln1' and id_detail='LUAS' ");
              // $crk = mysqli_query($conn, "SELECT * FROM db_pusingan_blok WHERE tahun='$thn1' and periode='$bln1' order by kadvel ");

              foreach ($div as $key => $val1) {
                $nt++;
                if ($nt == 1) {
                  $ac = 'active';
                } else {
                  $ac = '';
                }
                $unit =  $val1['div'];
              ?>
                <div class="tab-pane fade show <?php echo $ac ?>" id="fill-<?php echo $nt ?>" role="tabpanel" aria-labelledby="<?php echo $nt ?>-tab">
                  <div class="table-responsive">
                    <table id="<?php if (isset($_GET['c']) == 1) {
                                  echo 'no';
                                } else {
                                  echo 'example';
                                } ?>" class="table-hover table-bordered" width="100%">
                      <thead class="bg-primary">
                        <tr class="text-white" style="border: 1px solid black">
                          <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center">Blok</th>
                          <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Kvl</th>
                          <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">TT</th>
                          <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Luas</th>
                          <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Ket</th>
                          <?php foreach ($tgl as $key => $val2) {
                            if ($val2['ml'] == 'M' or $val2['ml'] == 'L') {
                              $tm = '#F00';
                              $tm2 = '';
                            } else {
                              $tm = '';
                              $tm2 = '';
                            }
                            $hari = $thn1 . '-' . $bln1 . '-' . $val2['plh_tgl'];
                            echo '<th class="text-white bg-primary" style="vertical-align:middle;color:' . $tm . ';background:' . $tm2 . ';text-align:center">' . $val2['plh_tgl'] . '<br>' . hari($hari) . '</th>';
                          } ?>
                          <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Hari</th>
                          <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Max<br>hari<br>Panen</th>
                          <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">%Harv<br>Coverage</th>
                      </thead>
                      <tbody>
                        <tr>
                          <td class="td" style="vertical-align:middle;text-align:center;background:#cdffcf" colspan="3" rowspan="2"><?php echo $unit ?></td>

                          <?php
                          $a = $data->num_rows - 1;
                          $lttl = 0;
                          foreach ($data as $b => $v1) {
                            if ($v1['estate'] == $unit && $v1['id_detail'] == 'LUAS') {
                              $lttl += (float)$v1['luaspn'];
                            }
                            if ($b == $a) {
                              $luastotal = $lttl;
                            }
                          }
                          ?>
                          <td class="td" style="vertical-align:middle;text-align:right;background:#cdffcf" rowspan="2"><?php echo number_format($luastotal, 2) ?></td>
                          <td class="td" style="vertical-align:middle;text-align:center;background:#cdffcf">Rot</td>

                          <?php
                          $luasrt_sum2 = 0;
                          $max_mxt = array();
                          foreach ($tgl as $key => $vl) {

                            $maxValue = PHP_INT_MIN;
                            $c = $data->num_rows - 1;
                            $ttg = 0;
                            $ttg1 = 0;
                            foreach ($data as $d => $v2) {
                              if ($v2['estate'] == $unit && $v2['id_detail'] == 'PUSP') {
                                $ttg = (float)$v2[$vl['lnk_tgl']];
                                if ($ttg > $maxValue) {
                                  $maxValue = $ttg;
                                }
                              }
                              if ($v2['estate'] == $unit && $v2['id_detail'] == 'LUAS') {
                                $ttg1 += (float)$v2[$vl['lnk_tgl']];
                              }
                              if ($d == $c) {
                                array_push($max_mxt, array("mxt" => $maxValue));
                                if ($maxValue == 0) {
                                  $luasrt_sum2 = $luasrt_sum2;
                                  $ttg = '';
                                } else {
                                  $luasrt_sum2 += $ttg1;
                                  $ttg = number_format($maxValue, 0);
                                }
                              }

                              //if($ft2['ttg']>9){ $clr='';}else{ $clr='#FFF';} 
                            }
                            echo '<td class="td" style="vertical-align:middle;text-align:right;background:#cdffcf;color:' . $clr . '">' . $ttg . '</td>';
                          }
                          ?>
                          <td class="td" style="vertical-align:middle;text-align:right;background:#cdffcf">
                            <?php if ($luasrt_sum2 == 0 or $luastotal == 0) {
                              echo '';
                            } else {
                              echo number_format($luasrt_sum2 / $luastotal, 2);
                            } ?></td>
                          <td class="td" style="vertical-align:middle;text-align:center;background:#cdffcf"><?php echo max_Array($max_mxt, 'mxt'); ?></td>
                          <td class="td" style="vertical-align:middle;text-align:right;background:#cdffcf"><?php echo number_format(($luasrt_sum2 / ($luastotal * (40 / 12))), 2); ?></td>
                        </tr>
                        <tr>
                          <td class="td" style="vertical-align:middle;text-align:center;background:#cdffcf">Luas</td>
                          <?php
                          $luasrt_sum3 = 0;
                          foreach ($tgl as $key => $vl) {
                            $e = $data->num_rows - 1;
                            $ltt = 0;
                            foreach ($data as $f => $v3) {
                              if ($v3['estate'] == $unit && $v3['id_detail'] == 'LUAS') {
                                $ltt += (float)$v3[$vl['lnk_tgl']];
                              }
                              if ($f == $e) {
                                if ($ltt == 0) {
                                  $ltt = '';
                                  $luasrt_sum3 = $luasrt_sum3;
                                } else {
                                  $ltt = number_format($ltt, 2);
                                  $luasrt_sum3 += $ltt;
                                }
                              }
                            }

                            echo '<td class="td" style="vertical-align:middle;text-align:right;background:#cdffcf">' . $ltt . '</td>';
                          } ?>
                          <td class="td" style="vertical-align:middle;text-align:right;background:#cdffcf">
                            <?php if ($luasrt_sum3 == 0) {
                              echo '';
                            } else {
                              echo round($luasrt_sum3, 2);
                            } ?></td>
                          <td class="td" style="vertical-align:middle;text-align:right;background:#cdffcf"></td>
                          <td class="td" style="vertical-align:middle;text-align:right;background:#cdffcf"><?php echo number_format(($luastotal * (40 / 12)), 2); ?></td>
                        </tr>

                        <?php
                        $rkvl = array();
                        $crk = mysqli_query($conn, "SELECT * FROM db_pusingan_blok WHERE tahun='$thn1' and periode='$bln1' and estate='$unit' group by kadvel order by kadvel ");

                        while ($k = mysqli_fetch_array($crk)) {
                          array_push($rkvl, array("k" => $k['kadvel']));
                        }

                        foreach ($rkvl as $key => $vr) {
                          $g = $data->num_rows - 1;
                          $ls = 0;
                          foreach ($data as $h => $v4) {
                            if ($v4['estate'] == $unit && $v4['kadvel'] == $vr['k'] && $v4['id_detail'] == 'LUAS') {
                              $ls += (float)$v4['luaspn'];
                            }
                            if ($h == $g) {
                              $luasrl1 = $ls;
                            }
                          }
                        ?>
                          <tr>
                            <td class="td" style="vertical-align:middle;text-align:center;background:#fff2cc" colspan="3" rowspan="2">Kadvel <?php echo $vr['k'] ?></td>
                            <td class="td" style="vertical-align:middle;text-align:right;background:#fff2cc" rowspan="2"><?php echo number_format($luasrl1, 2) ?></td>
                            <td class="td" style="vertical-align:middle;text-align:center;background:#fff2cc">Rot</td>
                            <?php
                            $luasrl_sum2 = 0;
                            $max_mxv = array();
                            foreach ($tgl as $key => $vl) {

                              $max = PHP_INT_MIN;
                              $i = $data->num_rows - 1;
                              $ptg = 0;
                              $ptg1 = 0;
                              foreach ($data as $j => $v5) {
                                if ($v5['estate'] == $unit && $v5['kadvel'] == $vr['k'] && $v5['id_detail'] == 'PUSP') {
                                  $ptg = (float)$v5[$vl['lnk_tgl']];
                                  if ($ptg > $max) {
                                    $max = $ptg;
                                  }
                                }
                                if ($v5['estate'] == $unit && $v5['kadvel'] == $vr['k'] && $v5['id_detail'] == 'LUAS') {
                                  $ptg1 += (float)$v5[$vl['lnk_tgl']];
                                }
                                if ($j == $i) {
                                  array_push($max_mxv, array("mxv" => $max));
                                  if ($max == 0) {
                                    $luasrl_sum2 = $luasrl_sum2;
                                    $ptg = '';
                                  } else {
                                    $luasrl_sum2 += $ptg1;
                                    $ptg = number_format($max, 0);
                                  }
                                }

                                //if($ft2['ttg']>9){ $clr='';}else{ $clr='#FFF';} 
                              }
                              echo '<td class="td" style="vertical-align:middle;text-align:right;background:#fff2cc;">' . $ptg . '</td>';
                            } ?>
                            <td class="td" style="vertical-align:middle;text-align:right;background:#fff2cc">
                              <?php if ($luasrl_sum2 == 0 or $luasrl1 == 0) {
                                echo '';
                              } else {
                                echo number_format($luasrl_sum2 / $luasrl1, 2);
                              } ?></td>
                            <td class="td" style="vertical-align:middle;text-align:center;background:#fff2cc"><?php echo max_Array($max_mxv, 'mxv'); ?></td>
                            <td class="td" style="vertical-align:middle;text-align:right;background:#fff2cc"><?php echo number_format(($luasrl_sum2 / ($luasrl1 * (40 / 12))), 2); ?></td>
                          </tr>

                          <tr>
                            <td class="td" style="vertical-align:middle;text-align:center;background:#fff2cc">Luas</td>
                            <?php $luasrl_sum3 = 0;
                            foreach ($tgl as $key => $vl) {

                              $k = $data->num_rows - 1;
                              $ltg = 0;
                              foreach ($data as $l => $v6) {
                                if ($v6['estate'] == $unit && $v6['kadvel'] == $vr['k'] && $v6['id_detail'] == 'LUAS') {
                                  $ltg += (float)$v6[$vl['lnk_tgl']];
                                }
                                if ($l == $k) {
                                  if ($ltg == 0) {
                                    $ltg = '';
                                    $luasrl_sum3 = $luasrl_sum3;
                                  } else {
                                    $ltg = number_format($ltg, 2);
                                    $luasrl_sum3 += $ltg;
                                  }
                                }
                              }
                              echo '<td class="td" style="vertical-align:middle;text-align:right;background:#fff2cc">' . $ltg . '</td>';
                            } ?>
                            <td class="td" style="vertical-align:middle;text-align:right;background:#fff2cc">
                              <?php if ($luasrl_sum3 == 0) {
                                echo '';
                              } else {
                                echo round($luasrl_sum3, 2);
                              } ?></td>
                            <td class="td" style="vertical-align:middle;text-align:right;background:#fff2cc"></td>
                            <td class="td" style="vertical-align:middle;text-align:right;background:#fff2cc"><?php echo number_format(($luasrl1 * (40 / 12)), 2); ?></td>
                          </tr>
                        <?php } ?>

                        <?php
                        $result = array();
                        $rg = mysqli_query($conn, "SELECT sum(luaspn) as luaspn,blok,kadvel,tt FROM db_pusingan_blok where tahun='$thn1' and periode='$bln1' and estate='$unit' and id_detail='LUAS' group by estate,blok order by kadvel,tt  ");
                        while ($f = mysqli_fetch_array($rg)) {
                          array_push($result, array("blok" => $f['blok'], "luaspn" => $f['luaspn'], "kadvel" => $f['kadvel'], "tt" => $f['tt']));
                        }

                        foreach ($result as $key => $v) {
                          $blok = $v['blok'];
                          $luaspn = $v['luaspn'];
                          $kadvel = $v['kadvel'];
                          $tt = $v['tt'];
                          $hco1 = ($luaspn * (40 / 12)); ?>
                          <tr>
                            <td class="td" style="position:sticky; vertical-align:middle;text-align:center; background:#FFF" rowspan="2"><?php echo $blok; ?></td>
                            <td class="td" style="vertical-align:middle;text-align:center;" rowspan="2"><?php echo $kadvel ?></td>
                            <td class="td" style="vertical-align:middle;text-align:center;" rowspan="2"><?php echo $tt ?></td>
                            <td class="td" style="vertical-align:middle;text-align:right;" rowspan="2"><?php echo number_format($luaspn, 2) ?></td>
                            <td class="td" style="vertical-align:middle;text-align:center;">Rot</td>
                            <?php
                            $luas_sum3 = 0;
                            $max_pus = array();
                            foreach ($tgl as $key => $val3) {
                              $m = $data->num_rows - 1;
                              $r3 = 0;
                              $l3 = 0;
                              foreach ($data as $n => $v7) {
                                if ($v7['estate'] == $unit && $v7['blok'] == $blok && $v7['id_detail'] == 'PUSP') {
                                  $r3 += (float)$v7[$val3['lnk_tgl']];
                                }
                                if ($v7['estate'] == $unit && $v7['blok'] == $blok && $v7['id_detail'] == 'LUAS') {
                                  $l3 += (float)$v7[$val3['lnk_tgl']];
                                }
                                if ($n == $m) {
                                  $rot3 = $r3;
                                  $luas3 = $l3;
                                  array_push($max_pus, array("mx" => $rot3));
                                }
                              }

                              if ($rot3 == 1 and $luas3 > 0) {
                                $bgn = '#00F';
                                $clr = '#FFF';
                              } elseif ($rot3 > 1 and $luas3 > 0) {
                                $bgn = '#F00';
                                $clr = '#FFF';
                              }
                              //elseif($rot3>9 and $luas3==0){ $bgn='';  $clr='#FFF';}
                              else {
                                $bgn = 0;
                                $clr = 0;
                              }

                              if ($rot3 == 0) {
                                $rot3 = 0;
                                $luas_sum3 = $luas_sum3;
                              } else {
                                $rot3 = number_format($rot3, 0);
                                $luas_sum3 += $luas3;
                              }

                              echo '<td class="td" style="vertical-align:middle;text-align:right;background:' . $bgn . ';color:' . $clr . '">' . $rot3 . '</td>';
                            } ?>

                            <td class="td" style="vertical-align:middle;text-align:right;">
                              <?php if ($luas_sum3 == 0 or $luaspn == 0) {
                                echo '';
                              } else {
                                echo number_format($luas_sum3 / $luaspn, 2);
                              } ?></td>
                            <td class="td" style="vertical-align:middle;text-align:center;"><?php echo max_Array($max_pus, 'mx'); ?></td>
                            <td class="td" style="vertical-align:middle;text-align:right;"><?php echo number_format(($luas_sum3 / $hco1), 2); ?></td>
                          </tr>
                          <tr>
                            <td class="td" style="vertical-align:middle;text-align:center;">Luas</td>
                            <?php
                            $luas_sum4 = 0;
                            foreach ($tgl as $key => $val4) {

                              $o = $data->num_rows - 1;
                              $r4 = 0;
                              $l4 = 0;
                              foreach ($data as $p => $v8) {
                                if ($v8['estate'] == $unit && $v8['blok'] == $blok && $v8['id_detail'] == 'PUSP') {
                                  $r4 += (float)$v8[$val4['lnk_tgl']];
                                }
                                if ($v8['estate'] == $unit && $v8['blok'] == $blok && $v8['id_detail'] == 'LUAS') {
                                  $l4 += (float)$v8[$val4['lnk_tgl']];
                                }
                                if ($p == $o) {
                                  $rot4 = $r4;
                                  $luas4 = $l4;
                                  if ($luas4 == 0) {
                                    $luas4 = '';
                                    $bgn2 = '';
                                    $luas_sum4 = $luas_sum4;
                                  } else {
                                    $luas4 = number_format($luas4, 2);
                                    $bgn2 = '#FFC';
                                    $luas_sum4 += $luas4;
                                  }
                                }
                              }

                              echo '<td class="td" style="vertical-align:middle;text-align:right;background:' . $bgn2 . '">' . $luas4 . '</td>';
                            } ?>
                            <td class="td" style="vertical-align:middle;text-align:right;">
                              <?php if ($luas_sum4 == 0) {
                                echo '';
                              } else {
                                echo round($luas_sum4, 2);
                              } ?></td>
                            <td class="td" style="vertical-align:middle;text-align:right;"></td>
                            <td class="td" style="vertical-align:middle;text-align:right;"><?php echo number_format($hco1, 2); ?></td>
                          </tr>
                        <?php } ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              <?php } ?>
            </div><!-- End Pills Tabs -->

          </div>
        </div>
      </div>
    </div>
  </section>


  <?php
  function max_Array($array, $keyToSearch)
  {
    $currentMax = NULL;
    foreach ($array as $arr) {
      foreach ($arr as $key => $value) {
        if ($key == $keyToSearch && ($value >= $currentMax)) {
          $currentMax = $value;
        }
      }
    }

    return $currentMax;
  }
  ?>


  <script>
    $(document).on('click', '.cari-unit', function(e) {
      var lk = $(this).attr('nama-unit');
      $('#pu').val(lk);
      $('#pu').value = lk;
      $('#form_unit').modal('hide');
    })
  </script>

  <script type="text/javascript">
    $(document).ready(function() {
      $('#download').click(function() {
        pi = document.getElementById('pi').value;
        view = document.getElementById('view').value;

        var url = "../Excel/excel_tbl_pn_pusingan_blok_format_xlsx?view=" + view + "&pi=" + pi;
        window.location.href = url;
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
          left: 5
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