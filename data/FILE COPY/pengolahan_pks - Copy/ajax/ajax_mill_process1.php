<?php
include '../../conn.php';
include '../../fungsi_new.php';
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
$pu0 = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE (nama_provinsi='$pu' or class='$pu' or nama_region='$pu' or nama_unit='$pu') AND kelompok='Mill'");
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

$abl_int = $abi_int = $abl_ext = $abi_ext = $ahl_rst = $ahi_rst = 0;
$tahun_sekarang = date('Y');
if ($pu == 'BGA') {
  $stot = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Mill'  AND status = 'Y'");
} elseif ($pu == 'KALTENG' or $pu == 'KALBAR'  or $pu == 'RIAU') {
  $stot = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND nama_provinsi='$pu' AND kelompok='Mill'  AND status = 'Y'");
} elseif (substr($pu, 0, 3) == 'REG') {
  $stot = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND nama_region='$pu' AND kelompok='Mill' AND status = 'Y'");
} elseif (substr($pu, 0, 3) <> 'BGA' or substr($pu, 0, 3) <> 'REG' or substr($pu, 0, 3) <> 'Are' or substr($pu, 0, 3) <> 'KAL' or substr($pu, 0, 3) <> 'RIA') {
  $stot = mysqli_query($conn_master, "SELECT* FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND LEFT(nama_unit, 4) = '$pu' AND kelompok='Mill' AND status = 'Y'");
}


while ($atot = mysqli_fetch_array($stot)) {
  $mill = $atot['nama_unit'];
  $bl = 'b' . $bln2;
  $v1 = mysqli_query($conn, "SELECT sum($bl) as abl FROM db_mill_bln where tahun='$thn1' and mill='$mill' and ket='Aktual' and id_detail='TOLH' ");
  while ($hp1 = mysqli_fetch_array($v1)) {
    $abl_int += $hp1['abl'];
  }
  $v2 = mysqli_query($conn, "SELECT 
							SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='TOLH' THEN $tsdhi ELSE 0 END) AS abi,
							SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='RSOL' THEN $ptg1 ELSE 0 END) AS ahi,
							SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='RSOL' THEN $ptg2 ELSE 0 END) AS ahl FROM db_mill_sistem ");
  while ($hp2 = mysqli_fetch_array($v2)) {
    $abi_int += $hp2['abi'];
    $ahi_rst += $hp2['ahi'];
    $ahl_rst += $hp2['ahl'];
  }

  if ($abl_int == 0 or $abi_int == 0) {
    $var_int = 0;
  } else {
    //$var_int = round((($abi_int-$abl_int)/$abl_int)*100,2);
    $var_int = $abi_int - $abl_int;
  }
  if ($ahi_rst == 0 or $ahl_rst == 0) {
    $var_rst = 0;
  } else {
    $var_rst = round(($ahi_rst - $ahl_rst), 0);
  }


  $v3 = mysqli_query($conn, "SELECT 
							SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='TPHD' THEN $ptg1 ELSE 0 END) AS abi,
							SUM(CASE WHEN tahun='$thn1' and periode='$bln2' and mill='$mill' and ket='Aktual' and id_detail='TPHD' THEN tgl31 ELSE 0 END) AS abl FROM db_mill_sistem ");
  while ($hp3 = mysqli_fetch_array($v3)) {
    $abl_ext += $hp3['abl'];
    $abi_ext += $hp3['abi'];
  }
  if ($abl_ext == 0 or $abi_ext == 0) {
    $var_ext = 0;
  } else {
    //$var_ext = round((($abi_ext-$abl_ext)/$abl_ext)*100,2);
    $var_ext = $abi_ext - $abl_ext;
  }
} ?>


<section>
  <div class="row">
    <div class="col-lg-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title"><strong>TBS OLAH (TON)</strong></h5>
          Akt BL :<span style="margin-left:10px"><?php echo number_format($abl_int, 0) ?></span>
          <strong>|</strong> Akt Bi :<span style="margin-left:10px"><?php echo number_format($abi_int, 0) ?></span>
          <strong>|</strong> Var :<span style="margin-left:5px;color:<?php if ($var_int > 0) {
                                                                        echo '#0F0';
                                                                      } else {
                                                                        echo '#F00';
                                                                      } ?>">
            <?php if ($var_int > 0) {
              echo '▲';
            } elseif ($var_int < 0) {
              echo '▼';
            } ?> </span>
          <span style="color:<?php if ($var_int > 0) {
                                echo '#00F';
                              } else {
                                echo '#F00';
                              } ?>"><?php echo number_format($var_int, 0) ?></span>
          <div id="tbs_olah"></div>

          <div class="table-responsive">
            <!--<table id="example" class=" compact table-bordered" width="100%"> -->
            <table id="example" class="table-bordered table-hover" width="100%">
              <thead class="bg-primary">
                <tr class="text-white" style="border: 1px solid black">
                  <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
                  <th style="vertical-align:middle;text-align:center" rowspan="2">sdBi<br><?php echo $thn2 ?></th>
                  <th style="vertical-align:middle;text-align:center" colspan="4">BULAN INI</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">TOTAL <?php echo $thn1 ?></th>
                  <th style="vertical-align:middle;text-align:center" rowspan="2">GRW<br><?php echo $thn2 ?><br>sdBi<br>(%)</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">ACH (%)</th>
                <tr class="text-white" style="border: 1px solid black">
                  <th style="vertical-align:middle;text-align:center">HL</th>
                  <th style="vertical-align:middle;text-align:center">Hi</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">Hi-HL</th>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>

                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                </tr>
              </thead>
              <tbody>
                <?php $no = 0; //------------------------------------- TBS OLAH	
                $tahun_sekarang = date('Y');
                $data_reg = get_mill($pu);
                $rg = $data_reg['data_region'];
                $where = $data_reg['where'];

                $field = field('Mill');
                $field_harian = $field['hari'];
                $field_bulanan = $field['bulan'];
                $field_mill_bgt = $field['field_mill_bgt'];

                $rg2 = mysqli_query($conn_master, "SELECT nama_unit, nama_provinsi,nama_region,class FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok = 'Mill' AND status = 'Y'");

                $tbo1 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun ='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='TOLH' AND $where");

                $tbo2 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun ='$thn2' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='TOLH' AND $where");

                $budget1 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun ='$thn1' AND b.periode='$bln1' AND b.ket='Budget' AND b.id_detail='TOLH' AND $where");

                $tbo_bln_thi = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='TOLH' AND $where");

                $tbo_bln_thl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='TOLH' AND $where");

                $budget_bln_thi = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' and b.id_detail='TOLH' AND $where");

                $data = [];
                // NAMA UNIT
                foreach ($rg as $key => $val) {
                  $data[$key] = $val;
                  $region = $val['nama_region'];
                  $no++;
                  $stot = stot2($rg2, $region);

                  $hi = 0;
                  $hl = 0;
                  $atlsdhi = 0;
                  $atisdhi = 0;
                  $btisdhi = 0;
                  $atlsdbl = 0;
                  $atisdbl = 0;
                  $btisdbl = 0;
                  foreach ($stot as $atot) {
                    $mill = $atot['nama_region'];
                    $hi += get_hi_mill($ptg1, $tbo1, $mill);
                    $hl += get_hi_mill($ptg2, $tbo1, $mill);
                    $atisdhi += sum_tsdhi_mill($w0, $tbo1, $mill);
                    $atlsdhi += sum_tsdhi_mill($w0, $tbo2, $mill);
                    $btisdhi += sum_tsdhi_mill($w0, $budget1, $mill);

                    $atlsdbl += sum_sbi_mill($bln1, $tbo_bln_thl, $mill);
                    $atisdbl += sum_sbi_mill($bln1, $tbo_bln_thi, $mill);
                    $btisdbl += sum_sbi_mill($bln1, $budget_bln_thi, $mill);
                    $atlsdbi = $atlsdbl + $atlsdhi;
                    $atisdbi = $atisdbl + $atisdhi;
                    $btisdbi = $btisdbl + $btisdhi;
                  }

                  if ($hi > 0 and $hl > 0) {
                    $hivshl = round($hi - $hl, 0);
                  } else {
                    $hivshl = 0;
                  }

                  if ($atisdbi == 0 or $atlsdbi == 0) {
                    $persentl = 0;
                  } else {
                    $persentl = round(($atisdbi / $atlsdbi) * 100, 0);
                  }
                  if ($atisdhi == 0 or $btisdhi == 0) {
                    $persensdhi = 0;
                  } else {
                    $persensdhi = round(($atisdhi / $btisdhi) * 100, 0);
                  }
                  if ($atisdbi == 0 or $btisdbi == 0) {
                    $persensdbi = 0;
                  } else {
                    $persensdbi = round(($atisdbi / $btisdbi) * 100, 0);
                  }
                  $data[$key] += [
                    'hi' => $hi,
                    'hl' => $hl,
                    'atisdhi' => $atisdhi,
                    'hivshl' => $hivshl,
                    'persentl' => $persentl,
                    'persensdhi' => $persensdhi,
                    'persensdbi' => $persensdbi,
                    'atlsdbi' => $atlsdbi,
                    'atisdbi' => $atisdbi,
                    'btisdbi' => $btisdbi,
                  ];
                }
                foreach ($data as $key => $row) {
                  if ($row['hivshl'] < 0) {
                    $fn = '#FFF';
                    $wn = '#F00';
                  } elseif ($row['hivshl'] > 0) {
                    $fn = '#000';
                    $wn = '#0F0';
                  } elseif ($row['hivshl'] == 0) {
                    $fn = '#FFF';
                    $wn = '';
                  }
                  $style = strukturColor($key, $row['nama_region'], $pu, 'strong');
                  $bb = $style['bb'];
                  $tebal = $style['tebal'];
                ?>
                  <tr class="<?php echo $tebal ?>" style="border: 1px solid black">
                    <td style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo str_replace("rea ", "R", uk($row['nama_region'])); ?></td>
                    <td style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['atlsdbi'] > 0) {
                        echo '';
                      } else {
                        echo '#FFF';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['atlsdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['atlsdbi'], 0), 0, ",", ".");
                      } ?></td>
                    <td style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['hl'] > 0) {
                        echo '';
                      } else {
                        echo '#FFF';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['hl'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['hl'], 0), 0, ",", ".");
                      } ?></td>
                    <td style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['hi'] > 0) {
                        echo '';
                      } else {
                        echo '#FFF';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['hi'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['hi'], 0), 0, ",", ".");
                      } ?></td>
                    <td style="vertical-align:middle;text-align:center;background-color:
                      <?php echo $bb ?>;color:
                      <?php if ($row['hivshl'] > 0) {
                        echo '#0F0';
                      } else {
                        echo '#F00';
                      } ?>">
                      <?php if ($row['hivshl'] > 0) {
                        echo '▲';
                      } elseif ($row['hivshl'] < 0) {
                        echo '▼';
                      } else {
                        echo '';
                      }   ?></td>
                    <td style="vertical-align:middle;text-align:right;width:50;background-color:<?php echo $bb ?>;background:<?php echo $wn ?>;color:<?php echo $fn ?>">
                      <?php if ($row['hivshl'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['hivshl'], 0, ",", ".");
                      }   ?></td>
                    <td style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['atisdhi'] > 0) {
                        echo '';
                      } else {
                        echo '#FFF';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['atisdhi'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['atisdhi'], 0), 0, ",", ".");
                      } ?></td>
                    <td style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['atisdbi'] > 0) {
                        echo '';
                      } else {
                        echo '#FFF';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['atisdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['atisdbi'], 0), 0, ",", ".");
                      } ?></td>
                    <td style="vertical-align:middle;text-align:center;width:30;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['persentl']) ?>;color:<?php echo fn_font($row['persentl']) ?>">
                      <?php if ($row['persentl'] == 0) {
                        echo '';
                      } else {
                        echo $row['persentl'];
                      } ?></td>
                    <td style="vertical-align:middle;text-align:center;width:30;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['persensdhi']) ?>;color:<?php echo fn_font($row['persensdhi']) ?>">
                      <?php if ($row['persensdhi'] == 0) {
                        echo '';
                      } else {
                        echo $row['persensdhi'];
                      } ?></td>
                    <td style="vertical-align:middle;text-align:center;width:30;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['persensdbi']) ?>;color:<?php echo fn_font($row['persensdbi']) ?>">
                      <?php if ($row['persensdbi'] == 0) {
                        echo '';
                      } else {
                        echo $row['persensdbi'];
                      }  ?></td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title"><strong>THROUGHPUT (TPH)</strong></h5>
          Akt BL :<span style="margin-left:10px"><?php echo number_format($abl_ext, 0) ?></span>
          <strong>|</strong> Akt Bi :<span style="margin-left:10px"><?php echo number_format($abi_ext, 0) ?></span>
          <strong>|</strong> Var :<span style="margin-left:5px;color:<?php if ($var_ext > 0) {
                                                                        echo '#0F0';
                                                                      } else {
                                                                        echo '#F00';
                                                                      } ?>">
            <?php if ($var_ext > 0) {
              echo '▲';
            } elseif ($var_ext < 0) {
              echo '▼';
            } ?> </span>
          <span style="color:<?php if ($var_ext > 0) {
                                echo '#00F';
                              } else {
                                echo '#F00';
                              } ?>"><?php echo number_format($var_ext, 0) ?></span>
          <div id="throughput"></div>

          <div class="table-responsive">
            <!--<table id="example2" class=" compact table-bordered" width="100%"> -->
            <table id="example2" class="table-bordered table-hover" width="100%">
              <thead class="bg-primary">
                <tr class="text-white" style="border: 1px solid black">
                  <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
                  <th style="vertical-align:middle;text-align:center" rowspan="2">sdBi<br><?php echo $thn2 ?></th>
                  <th style="vertical-align:middle;text-align:center" colspan="4">BULAN INI</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">TOTAL <?php echo $thn1 ?></th>
                  <th style="vertical-align:middle;text-align:center" rowspan="2">GRW<br><?php echo $thn2 ?><br>sdBi<br>(%)</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">ACH (%)</th>
                <tr class="text-white" style="border: 1px solid black">
                  <th style="vertical-align:middle;text-align:center">HL</th>
                  <th style="vertical-align:middle;text-align:center">Hi</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">Hi-HL</th>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                </tr>
              </thead>
              <tbody>
                <?php $no = 0; //------------------------------------- THROUGHPUT					


                $tphi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='TPHI' AND $where");

                $tphd = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='TPHD' AND $where");

                $tphb1 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='TPHB' AND $where");

                $tphb2 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='TPHB' AND $where");

                $budget = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Budget' AND b.id_detail='TPHT' AND $where");

                $data = [];
                // NAMA UNIT
                foreach ($rg as $key => $val) {
                  $data[$key] = $val;
                  $region = $val['nama_region'];
                  $no++;
                  $stot = stot2($rg2, $region);

                  //------------------------------------------
                  $Bhi = $Bhl = $Batlsdhi = $Batisdhi = $Bbtisdhi = $Batlsdbi = $Batisdbi = $Bbtisdbi = 0;

                  foreach ($stot as $atot) {
                    $mill = $atot['nama_region'];

                    $Bhi += get_hi_mill($ptg1, $tphi, $mill);
                    $Bhl += get_hi_mill($ptg2, $tphi, $mill);
                    $Batisdhi += get_hi_mill($ptg1, $tphd, $mill);
                    $Batisdbi += get_hi_mill($ptg1, $tphb1, $mill);
                    $Batlsdbi += get_hi_mill($ptg1, $tphb2, $mill);
                    $Bbtisdbi += get_esum_bgt_mill($budget, $mill);
                    $Bbtisdhi += get_esum_bgt_mill($budget, $mill);
                  }

                  if ($Bhi <> '' and $Bhl <> '') {
                    $Bhivshl = round($Bhi - $Bhl, 0);
                  } else {
                    $Bhivshl = 0;
                  }

                  if ($Batisdbi == 0 or $Batlsdbi == 0) {
                    $Bpersentl = 0;
                  } else {
                    $Bpersentl = round(($Batisdbi / $Batlsdbi) * 100, 0);
                  }
                  if ($Batisdhi == 0 or $Bbtisdhi == 0) {
                    $Bpersensdhi = 0;
                  } else {
                    $Bpersensdhi = round(($Batisdhi / $Bbtisdhi) * 100, 0);
                  }
                  if ($Batisdbi == 0 or $Bbtisdbi == 0) {
                    $Bpersensdbi = 0;
                  } else {
                    $Bpersensdbi = round(($Batisdbi / $Bbtisdbi) * 100, 0);
                  }
                  $data[$key] += [
                    'Bhi' => $Bhi,
                    'Bhl' => $Bhl,
                    'Batlsdbi' => $Batlsdbi,
                    'Batisdhi' => $Batisdhi,
                    'Batisdbi' => $Batisdbi,
                    'Bhivshl' => $Bhivshl,
                    'Bpersentl' => $Bpersentl,
                    'Bpersensdhi' => $Bpersensdhi,
                    'Bpersensdbi' => $Bpersensdbi,
                  ];
                }

                foreach ($data as $key => $row) {
                  if (round($row['Bhi'] - $row['Bhl'], 0) < 0) {
                    $Bfn = '#FFF';
                    $Bwn = '#F00';
                  } elseif (round($row['Bhi'] - $row['Bhl'], 0) > 0) {
                    $Bfn = '#000';
                    $Bwn = '#0F0';
                  } else {
                    $Bfn = '#fff';
                    $Bwn = '';
                  }
                  $style = strukturColor($key, $row['nama_region'], $pu, 'strong');
                  $bb = $style['bb'];
                  $tebal = $style['tebal'];
                ?>
                  <tr class="<?php echo $tebal ?>" style="border: 1px solid black">
                    <td style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo str_replace("rea ", "R", uk($row['nama_region'])); ?></td>
                    <td style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['Batlsdbi'] > 0) {
                        echo '';
                      } else {
                        echo '#fff';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['Batlsdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['Batlsdbi'], 0), 0, ",", ".");
                      } ?></td>
                    <td style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['Bhl'] > 0) {
                        echo '';
                      } else {
                        echo '#fff';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['Bhl'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['Bhl'], 0), 0, ",", ".");
                      } ?></td>
                    <td style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['Bhi'] > 0) {
                        echo '';
                      } else {
                        echo '#fff';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['Bhi'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['Bhi'], 0), 0, ",", ".");
                      } ?></td>
                    <td style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:
                      <?php if ($row['Bhivshl'] > 0) {
                        echo '#0F0';
                      } else {
                        echo '#F00';
                      } ?>">
                      <?php if ($row['Bhivshl'] > 0) {
                        echo '▲';
                      } elseif ($row['Bhivshl'] < 0) {
                        echo '▼';
                      } else {
                        echo '';
                      } ?></td>
                    <td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $Bwn ?>;color:<?php echo $Bfn ?>">
                      <?php if (($row['Bhi'] - $row['Bhl']) == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['Bhi'] - $row['Bhl'], 0), 0, ",", ".");
                      } ?></td>
                    <td style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['Batisdhi'] > 0) {
                        echo '';
                      } else {
                        echo '#fff';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['Batisdhi'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['Batisdhi'], 0), 0, ",", ".");
                      } ?></td>
                    <td style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['Batisdbi'] > 0) {
                        echo '';
                      } else {
                        echo '#fff';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['Batisdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['Batisdbi'], 0), 0, ",", ".");
                      } ?></td>
                    <td style="vertical-align:middle;text-align:center;width:30;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['Bpersentl']) ?>;color:<?php echo fn_font($row['Bpersentl']) ?>">
                      <?php if ($row['Bpersentl'] == 0) {
                        echo '';
                      } else {
                        echo $row['Bpersentl'];
                      } ?></td>
                    <td style="vertical-align:middle;text-align:center;width:30;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['Bpersensdhi']) ?>;color:<?php echo fn_font($row['Bpersensdhi']) ?>">
                      <?php if ($row['Bpersensdhi'] == 0) {
                        echo '';
                      } else {
                        echo $row['Bpersensdhi'];
                      } ?></td>
                    <td style="vertical-align:middle;text-align:center;width:30;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['Bpersensdbi']) ?>;color:<?php echo fn_font($row['Bpersensdbi']) ?>">
                      <?php if ($row['Bpersensdbi'] == 0) {
                        echo '';
                      } else {
                        echo $row['Bpersensdbi'];
                      }  ?></td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title"><strong>RESTAN OLAH (TON)</strong></h5>
          Hari lalu :<span style="margin-left:10px"><?php echo number_format($ahl_rst, 0) ?></span>
          <strong>|</strong> Hari ini :<span style="margin-left:10px"><?php echo number_format($ahi_rst, 0) ?> </span>
          <strong>|</strong> Var :<span style="margin-left:5px;color:
            <?php if ($var_rst < 0) {
              echo '#0F0';
            } else {
              echo '#F00';
            } ?>">
            <?php if ($var_rst < 0) {
              echo '▼';
            } elseif ($var_rst > 0) {
              echo '▲';
            } ?> </span>
          <span style="color:<?php if ($var_rst < 0) {
                                echo '#00F';
                              } else {
                                echo '#F00';
                              } ?>"><?php echo number_format($var_rst, 0, ",", ".") ?></span>
          <div id="restan_tbs"></div>

          <div class="table-responsive">
            <!--<table id="example3" class=" compact table-bordered" width="100%"> -->
            <table id="example3" class="table-bordered table-hover" width="100%">
              <thead class="bg-primary">
                <tr class="text-white" style="border: 1px solid black">
                  <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
                  <th style="vertical-align:middle;text-align:center" rowspan="2">TBS<br>OLAH<br>(HI)</th>
                  <th style="vertical-align:middle;text-align:center" colspan="5">RESTAN TBS HARIAN</th>
                  <th style="vertical-align:middle;text-align:center" rowspan="2"><br>Persen<br><br>(%)<br></th>
                <tr class="text-white" style="border: 1px solid black">
                  <?php
                  if ($w0 <= 4) {
                    $wa = 1;
                    $wb = 5;
                  } else {
                    $wa = $w0 - 4;
                    $wb = $w0;
                  }
                  for ($ms = $wa; $ms <= $wb; $ms++) {
                    $hari = $thn1 . '-' . $bln1 . '-' . $ms;
                    $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE periode='$bln1' and tgl='$ms' ");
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
                    echo '<th class="bg-primary" style="vertical-align:middle;color:' . $tm . ';background:' . $tm2 . ';text-align:center;">' . hari($hari) . '<br><strong>' . $ms . '</strong></th>';
                  } ?>
                </tr>
              </thead>
              <tbody>
                <?php $no = 0; //------------------------------------- RESTAN OLAH HARIAN (TON)

                $rsol = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='RSOL' AND $where");

                $tbo = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='TOLH' AND $where");

                $data = [];
                // NAMA UNIT
                foreach ($rg as $key => $val) {
                  $data[$key] = $val;
                  $region = $val['nama_region'];
                  $no++;


                  $stot = stot2($rg2, $region);

                  $Chi = $Cpi = 0;
                  foreach ($stot as $atot) {
                    $mill = $atot['nama_region'];
                    $Chi += get_hi_mill($ptg1, $rsol, $mill);
                    $Cpi += get_hi_mill($ptg1, $tbo, $mill);
                  }
                  $data[$key] += ['Chi' => $Chi, 'Cpi' => $Cpi];

                  if ($w0 <= 4) {
                    $wa = 1;
                    $wb = 5;
                  } else {
                    $wa = $w0 - 4;
                    $wb = $w0;
                  }
                  for ($ms = $wa; $ms <= $wb; $ms++) {
                    $restan = 'tgl' . $ms;
                    $rstn += get_hi_mill($restan, $rsol, $mill);
                    $data[$key]['data_restan'][] = ['restan' => $rstn];
                  }
                }

                foreach ($data as $key => $row) {

                  if ($row['Chi'] == 0 or $row['Cpi'] == 0) {
                    $Cfn = '#FFF';
                    $Cwn = '#F00';
                    $Cpersentl = '';
                  } else {
                    $Cfn = '#000';
                    $Cwn = '#0F0';
                    $Cpersentl = round(($row['Chi'] / $row['Cpi']) * 100, 0);
                  }
                  $style = strukturColor($key, $row['nama_region'], $pu, 'strong');
                  $bb = $style['bb'];
                  $tebal = $style['tebal'];
                ?>
                  <tr class="<?php echo $tebal ?>" style="border: 1px solid black">
                    <td style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo str_replace("rea ", "R", uk($row['nama_region'])); ?></td>
                    <td style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['Cpi'] > 0) {
                        echo '';
                      } else {
                        echo '#fff';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['Cpi'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['Cpi'], 0), 0, ",", ".");
                      } ?></td>
                    <?php
                    foreach ($row['data_restan'] as $r2) {
                      if ($r2['restan'] > 0) {
                        $clr = '';
                      } else {
                        $clr = '#FFF';
                      }
                    ?>
                      <td style="vertical-align:middle;text-align:right;color:<?php echo $clr ?>;background-color:<?php echo $bb ?>">
                        <?php if ($r2['restan'] == 0) {
                          echo '';
                        } else {
                          echo number_format($r2['restan'], 0);
                        } ?></td>
                    <?php } ?>
                    <td style="vertical-align:middle;text-align:right;color:
                      <?php if ($Cpersentl > 0) {
                        echo '';
                      } else {
                        echo '#fff';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($Cpersentl == 0) {
                        echo '';
                      } else {
                        echo $Cpersentl . '%';
                      } ?></td>
                  </tr>
                <?php }  ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
$arraytgl = array();
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl");
$mg = date('Y-m-d', strtotime('-1 month', strtotime($pi)));
$tgl_awal = date('Y-m-d', strtotime($mg));
$tgl_ahir = date('Y-m-d', strtotime($pi));
$period = new DatePeriod(new DateTime($tgl_awal), new DateInterval('P1D'), new DateTime($tgl_ahir . '+1 day'));
foreach ($period as $date) {
  $tgl = $date->format("d");
  $bln = $date->format("m");
  $th1 = $date->format("Y");
  if (substr($tgl, 0, 1) == 0) {
    $tg1 = 'tgl' . substr($tgl, 1);
    $tg2 = substr($tgl, 1);
  } else {
    $tg1 = 'tgl' . $tgl;
    $tg2 = $tgl;
  }
  if (substr($bln, 0, 1) == 0) {
    $bl1 = substr($bln, 1);
  } else {
    $bl1 = $bln;
  }

  foreach ($fr0 as $r) {
    if ($r['tgl'] == $tg2 && $r['tahun'] == $th1 && $r['periode'] == $bl1) {
      $ml = $r['ket'];
    }
  }
  if ($ml == '') {
    array_push($arraytgl, array('tgl' => $tg2, 'stgl' => $tg1, 'bln' => $bl1, 'thn' => $th1));
  }
}

$bl1 = "";
$bln2 = "";
$thn1 = "";
$thn2 = "";
$length = count($arraytgl) - 1;
foreach ($arraytgl as $long => $v) {

  $tahun = $v['thn'];
  if ($long == $length) {
    if ($tahun == $arraytgl[0]['thn']) {
      $bln1 = $arraytgl[0]['bln'];
      $bln2 = $arraytgl[0]['bln'] + 1;
      $thn1 = $arraytgl[0]['thn'];
      $thn2 = $arraytgl[0]['thn'];
    } else {
      $bln1 = $arraytgl[0]['bln'];
      $bln2 = $v['bln'];
      $thn1 = $arraytgl[0]['thn'];
      $thn2 = $v['thn'];
    }
  }
}
$budget_tbo = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode IN ('$bln1','$bln2') AND b.ket='Budget' AND b.id_detail='TOLH' AND $where");

$tbo = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode IN ('$bln1','$bln2') AND b.ket='Aktual' AND b.id_detail='TOLH' AND $where");

$tphi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode IN ('$bln1','$bln2') AND b.ket='Aktual' AND b.id_detail='TPHI' AND $where");

$rsol = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode IN ('$bln1','$bln2') AND b.ket='Aktual' AND b.id_detail='RSOL' AND $where");

$tpht1 = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Budget' AND b.id_detail='TPHT' AND $where");

$tpht2 = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun ='$thn2' AND b.ket='Budget' AND b.id_detail='TPHT' AND $where");

$fr1 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun in ('$thn1','$thn2') and periode in ('$bln1','$bln2')");
$data2 = array();
$mg = date('Y-m-d', strtotime('-1 month', strtotime($pi)));
$tgl_awal = date('Y-m-d', strtotime($mg));
$tgl_ahir = date('Y-m-d', strtotime($pi));
$period = new DatePeriod(new DateTime($tgl_awal), new DateInterval('P1D'), new DateTime($tgl_ahir . '+1 day'));
foreach ($period as $date) {
  $tgl = $date->format("d");
  $bln = $date->format("m");
  $th1 = $date->format("Y");
  if (substr($tgl, 0, 1) == 0) {
    $tg1 = 'tgl' . substr($tgl, 1);
    $tg2 = substr($tgl, 1);
  } else {
    $tg1 = 'tgl' . $tgl;
    $tg2 = $tgl;
  }
  if (substr($bln, 0, 1) == 0) {
    $bl1 = substr($bln, 1);
  } else {
    $bl1 = $bln;
  }

  foreach ($fr1 as $r) {
    if ($r['tgl'] == $tg2 && $r['tahun'] == $th1 && $r['periode'] == $bl1) {
      $ml = $r['ket'];
    }
  }

  if ($th1 == $thn1) {
    $bgttphi = get_sum_bgt_mill($tpht1, $pu);
  } else {
    $bgttphi = get_sum_bgt_mill($tpht2, $pu);
  }

  $bgttolh = get_sum_hi_mill_akhir($tg1, $bl1, $budget_tbo, $pu);
  $acttolh = get_sum_hi_mill_akhir($tg1, $bl1, $tbo, $pu);
  $acttphi = get_sum_hi_mill_akhir($tg1, $bl1, $tphi, $pu);
  $actrsol = get_sum_hi_mill_akhir($tg1, $bl1, $rsol, $pu);

  if ($ml == '') {
    array_push($data2, array(
      'tgl' => $tg2,
      'bgttolh' => round($bgttolh),
      'acttolh' => round($acttolh),
      'bgttphi' => round($bgttphi),
      'acttphi' => round($acttphi),
      'actrsol' => round($actrsol)
    ));
  }
}
?>
<script>
  var options = {
    series: [{
      name: ' Budget',
      data: [<?php foreach ($data2 as $key => $v) {
                echo $v['bgttolh'] . ',';
              } ?>],
    }, {
      name: ' Aktual',
      data: [<?php foreach ($data2 as $key => $v) {
                echo $v['acttolh'] . ',';
              } ?>]
    }],
    chart: {
      height: 250,
      type: 'area',
      toolbar: {
        show: false
      },
      zoom: {
        enabled: false
      }
    },
    display: false,
    markers: {
      size: 0
    },
    colors: ['#FF0000', '#00E396'],
    grid: {
      show: false
    },
    legend: {
      show: true
    },
    yaxis: {
      show: true
    },
    fill: {
      type: "gradient",
      gradient: {
        shadeIntensity: 1,
        opacityFrom: 0.3,
        opacityTo: 0.4,
        stops: [0, 90, 100]
      }
    },
    dataLabels: {
      enabled: false
    },
    stroke: {
      curve: 'smooth',
      width: 2
    },
    legend: {
      position: 'bottom',
      horizontalAlign: 'right',
      offsetX: 40
    },
    xaxis: {
      type: 'date',
      lines: {
        show: false
      },
      labels: {
        show: true
      },
      categories: [<?php foreach ($data2 as $key => $v) {
                      echo $v['tgl'] . ',';
                    } ?>]
    },
    tooltip: {
      shared: true,
      intersect: false,
      y: {
        formatter: function(y) {
          if (typeof y !== "undefined") {
            return y.toString() + " Ton";
          }
          return y.toString();
        }
      }
    }
  };
  var chart = new ApexCharts(document.querySelector("#tbs_olah"), options);
  chart.render();
  //----------------------------------------------------------	
  var options = {
    series: [{
      name: ' Budget',
      data: [<?php foreach ($data2 as $key => $v) {
                echo $v['bgttphi'] . ',';
              } ?>],
    }, {
      name: ' Aktual',
      data: [<?php foreach ($data2 as $key => $v) {
                echo $v['acttphi'] . ',';
              } ?>]
    }],
    chart: {
      height: 250,
      type: 'area',
      toolbar: {
        show: false
      },
      zoom: {
        enabled: false
      }
    },
    display: false,
    markers: {
      size: 0
    },
    colors: ['#FF0000', '#00E396'],
    grid: {
      show: false
    },
    legend: {
      show: true
    },
    yaxis: {
      show: true
    },
    fill: {
      type: "gradient",
      gradient: {
        shadeIntensity: 1,
        opacityFrom: 0.3,
        opacityTo: 0.4,
        stops: [0, 90, 100]
      }
    },
    dataLabels: {
      enabled: false
    },
    stroke: {
      curve: 'smooth',
      width: 2
    },
    legend: {
      position: 'bottom',
      horizontalAlign: 'right',
      offsetX: 40
    },
    xaxis: {
      type: 'date',
      lines: {
        show: false
      },
      labels: {
        show: true
      },
      categories: [<?php foreach ($data2 as $key => $v) {
                      echo $v['tgl'] . ',';
                    } ?>]
    },
    tooltip: {
      shared: true,
      intersect: false,
      y: {
        formatter: function(y) {
          if (typeof y !== "undefined") {
            return y.toString() + " Tph";
          }
          return y.toString();
        }
      }
    }
  };
  var chart = new ApexCharts(document.querySelector("#throughput"), options);
  chart.render();
  //----------------------------------------------------------			
  var options = {
    series: [{
      name: ' Restan Olah',
      data: [<?php foreach ($data2 as $key => $v) {
                echo $v['actrsol'] . ',';
              } ?>]
    }],
    chart: {
      height: 250,
      type: 'area',
      toolbar: {
        show: false
      },
      zoom: {
        enabled: false
      }
    },
    display: false,
    markers: {
      size: 0
    },
    colors: ['#FF0000', '#00E396'],
    grid: {
      show: false
    },
    legend: {
      show: true
    },
    yaxis: {
      show: true
    },
    fill: {
      type: "gradient",
      gradient: {
        shadeIntensity: 1,
        opacityFrom: 0.3,
        opacityTo: 0.4,
        stops: [0, 90, 100]
      }
    },
    dataLabels: {
      enabled: false
    },
    stroke: {
      curve: 'smooth',
      width: 2
    },
    legend: {
      position: 'bottom',
      horizontalAlign: 'right',
      offsetX: 40
    },
    xaxis: {
      type: 'date',
      lines: {
        show: false
      },
      labels: {
        show: true
      },
      categories: [<?php foreach ($data2 as $key => $v) {
                      echo $v['tgl'] . ',';
                    } ?>]
    },
    tooltip: {
      shared: true,
      intersect: false,
      y: {
        formatter: function(y) {
          if (typeof y !== "undefined") {
            return y.toString() + " Ton";
          }
          return y.toString();
        }
      }
    }
  };
  var chart = new ApexCharts(document.querySelector("#restan_tbs"), options);
  chart.render();
  //----------------------------------------------------------				
</script>