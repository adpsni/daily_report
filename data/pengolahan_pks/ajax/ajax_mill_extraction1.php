<?php
include '../../conn.php';
include '../../fungsi_new.php';
include '../../function/get_lhpp.php';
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

$bl = 'b' . $bln2;
$cposumbi = $cposumbl = $tcpobi = $tcpobl = 0;
$cpobl = $kerbl = $tbobl = $cpobi = $kerbi = $tbobi =  0;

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
  $bla = mysqli_query($conn, "SELECT 
            SUM(CASE WHEN tahun='$thn1' and mill='$mill' and ket='Aktual' and id_detail='TOLH' THEN $bl ELSE 0 END) AS tbobl,
            SUM(CASE WHEN tahun='$thn1' and mill='$mill' and ket='Aktual' and id_detail='CPOK' THEN $bl ELSE 0 END) AS cpobl,
            SUM(CASE WHEN tahun='$thn1' and mill='$mill' and ket='Aktual' and id_detail='KRNL' THEN $bl ELSE 0 END) AS kerbl                                            
                        FROM db_mill_bln  ");
  $bia = mysqli_query($conn, "SELECT 
            SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='TOLH' THEN $tsdhi ELSE 0 END) AS tbobi,
            SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPOK' THEN $tsdhi ELSE 0 END) AS cpobi,  
            SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='KRNL' THEN $tsdhi ELSE 0 END) AS kerbi,
            SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CITT' THEN $ptg1 ELSE 0 END) AS oilbi                                            
                        FROM  db_mill_sistem ");
  while ($bl1 = mysqli_fetch_array($bla)) {
    $ocpobl = $bl1['cpobl'];
    $cpobl += $bl1['cpobl'];
    $kerbl += $bl1['kerbl'];
    $tbobl += $bl1['tbobl'];
  }
  while ($bi1 = mysqli_fetch_array($bia)) {
    $ocpobi = $bi1['cpobi'];
    $cpobi += $bi1['cpobi'];
    $kerbi += $bi1['kerbi'];
    $tbobi += $bi1['tbobi'];
  }
  $abl_int = bagi_kali_2v_100($cpobl, $tbobl);
  $abi_int = bagi_kali_2v_100($cpobi, $tbobi);
  $abl_ext = bagi_kali_2v_100($kerbl, $tbobl);
  $abi_ext = bagi_kali_2v_100($kerbi, $tbobi);
  if ($abl_int == 0 or $abi_int == 0) {
    $var_int = 0;
  } else {
    //$var_int = round((($abi_int-$abl_int)/$abl_int)*100,2);
    $var_int = $abi_int - $abl_int;
  }
  if ($abl_ext == 0 or $abi_ext == 0) {
    $var_ext = 0;
  } else {
    //$var_ext = round((($abi_ext-$abl_ext)/$abl_ext)*100,2);
    $var_ext = $abi_ext - $abl_ext;
  }

  //BUAT RUMUS OIL LOSESS
  $cpbi = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CDTT' THEN $ptg1 ELSE 0 END) AS cdttbi,
SUM(CASE WHEN tahun='$thn1' and periode='$bln2' and mill='$mill' and ket='Aktual' and id_detail='CDTT' THEN tgl31 ELSE 0 END) AS cdttbl FROM  db_mill_sistem ");
  while ($pbi = mysqli_fetch_array($cpbi)) {
    $cdttbi = $pbi['cdttbi'];
    $cdttbl = $pbi['cdttbl'];
  }

  $cposumbi += $ocpobi;
  $cposumbl += $ocpobl;
  $tcpobi += $ocpobi * $cdttbi;
  if ($tcpobi == 0 or $cposumbi == 0) {
    $abi_rst = 0;
  } else {
    $abi_rst = $tcpobi / $cposumbi;
  }
  $tcpobl += $ocpobl * $cdttbl;
  if ($tcpobl == 0 or $cposumbl == 0) {
    $abl_rst = 0;
  } else {
    $abl_rst = $tcpobl / $cposumbl;
  }

  if ($abl_rst == 0 or $abi_rst == 0) {
    $var_rst = 0;
  } else {
    //$var_rst = round((($abi_rst-$abl_rst)/$abl_rst)*100,2);
    $var_rst = $abi_rst - $abl_rst;
  }
} ?>

<section>
  <div class="row">
    <div class="col-lg-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title"><strong>OER (%)</strong></h5>
          Akt BL :<span style="margin-left:10px"><?php echo round($abl_int, 2) ?> %</span>
          <strong>|</strong> Akt Bi :<span style="margin-left:10px"><?php echo round($abi_int, 2) ?> %</span>
          <strong>|</strong> Var :<span style="margin-left:5px;color:
            <?php if ($var_int > 0) {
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
                              } ?>"><?php echo number_format($var_int, 2) ?></span>
          <div id="oer"></div>
          <div class="table-responsive">
            <!--<table id="example" class=" compact table-bordered" width="100%"> -->
            <table id="example" class="table-bordered table-hover" width="100%">
              <thead class="bg-primary">
                <tr class="text-white" style="border: 1px solid black">
                  <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
                  <th style="vertical-align:middle;text-align:center" rowspan="2">sdBi<br><?php echo $thn2 ?></th>
                  <th style="vertical-align:middle;text-align:center" colspan="4">BULAN INI</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">TOTAL<br><?php echo $thn1 ?></th>
                  <th style="vertical-align:middle;text-align:center" rowspan="2">GRW<br><?php echo $thn2 ?><br>sdBi<br>%</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">ACH (%)</th>
                <tr class="text-white" style="border: 1px solid black">
                  <th style="vertical-align:middle;text-align:center">HL</th>
                  <th style="vertical-align:middle;text-align:center">Hi</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">Var</th>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                </tr>
              </thead>
              <tbody>
                <?php $no = 0; //------------------------------------- OER                
                $tahun_sekarang = date('Y');
                $data_reg = get_mill($pu);
                $rg = $data_reg['data_region'];
                $where = $data_reg['where'];

                $field = field('Mill');
                $field_harian = $field['hari'];
                $field_bulanan = $field['bulan'];

                $rg2 = mysqli_query($conn_master, "SELECT nama_unit, nama_provinsi,nama_region,class FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok = 'Mill' AND status = 'Y'");
                $tbo1 = get_lhpp_actual('TOLH', $thn1, $xb0, $w0);
                $tbo2 = get_lhpp_actual('TOLH', $thn2, $xb0, $w0);
                $budget_tbo1 = get_lhpp_budget('TOLH', $thn1, $xb0, $w0);
                $budget_tbo2 = get_lhpp_budget('TOLH', $thn2, $xb0, $w0);

                $cpok1 = get_lhpp_actual('CPOK', $thn1, $xb0, $w0);
                $cpok2 = get_lhpp_actual('CPOK', $thn2, $xb0, $w0);
                $budget_cpok1 = get_lhpp_budget2('CPOK', $thn1, $xb0, $w0);
                $budget_cpok2 = get_lhpp_budget2('CPOK', $thn2, $xb0, $w0);

                $tbl_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun in ('$thn1','$thn2') and b.ket in ('Budget','Aktual') and b.id_detail in ('CPOK','TOLH') AND $where");

                $data = [];
                foreach ($rg as $key => $val) {
                  $data[$key] = $val;
                  $region = $val['nama_region'];
                  $no++;

                  $stot = stot2($rg2, $region);


                  $cpo_hi = 0;
                  $cpo_hl = 0;
                  $tbo_hi = 0;
                  $tbo_hl = 0;
                  $cpo_sdhi = 0;
                  $tbo_sdhi = 0;
                  $cpo_sdhl = 0;
                  $tbo_sdhl = 0;
                  $bgt_cpo_sdhi = 0;
                  $bgt_cpo_sdhl = 0;
                  $bgt_tbo_sdhi = 0;
                  $bgt_tbo_sdhl = 0;
                  $cpo_sdbi = 0;
                  $tbo_sdbi = 0;
                  $cpo_sdbl = 0;
                  $tbo_sdbl = 0;
                  $bgt_cpo_sdbi = 0;
                  $bgt_cpo_sdbl = 0;
                  $bgt_tbo_sdbi = 0;
                  $bgt_tbo_sdbl = 0;
                  $length = count($stot) - 1;
                  foreach ($stot as $long => $atot) {
                    $mill = $atot['nama_region'];

                    $cpo_hi += get_hi_mill($ptg1, $cpok1, $mill);
                    $cpo_hl += get_hi_mill($ptg2, $cpok1, $mill);
                    $cpo_sdhi += sum_tsdhi_mill($w0, $cpok1, $mill);
                    $cpo_sdhl += sum_tsdhi_mill($w0, $cpok2, $mill);
                    $bgt_cpo_sdhi += sum_tsdhi_mill($w0, $budget_cpok1, $mill);
                    $bgt_cpo_sdhl += sum_tsdhi_mill($w0, $budget_cpok2, $mill);


                    $tbo_hi += get_hi_mill($ptg1, $tbo1, $mill);
                    $tbo_hl += get_hi_mill($ptg2, $tbo1, $mill);
                    $tbo_sdhi += sum_tsdhi_mill($w0, $tbo1, $mill);
                    $tbo_sdhl += sum_tsdhi_mill($w0, $tbo2, $mill);
                    $bgt_tbo_sdhi += sum_tsdhi_mill($w0, $budget_tbo1, $mill);
                    $bgt_tbo_sdhl += sum_tsdhi_mill($w0, $budget_tbo2, $mill);

                    $cpo_bln = get_sum_sbi_id_ket($bln1, $thn1, $thn2, $tbl_bln, 'CPOK', 'Aktual', $mill);
                    $cpo_sdbi += $cpo_bln['sdbi'];
                    $cpo_sdbl += $cpo_bln['sdbl'];

                    $tbo_bln = get_sum_sbi_id_ket($bln1, $thn1, $thn2, $tbl_bln, 'TOLH', 'Aktual', $mill);
                    $tbo_sdbi += $tbo_bln['sdbi'];
                    $tbo_sdbl += $tbo_bln['sdbl'];

                    $budget_bln = get_sum_sbi_id_ket($bln1, $thn1, $thn2, $tbl_bln, 'CPOK', 'Budget', $mill);
                    $bgt_cpo_sdbi += $budget_bln['sdbi'];
                    $bgt_cpo_sdbl += $budget_bln['sdbl'];

                    $budget_bln = get_sum_sbi_id_ket($bln1, $thn1, $thn2, $tbl_bln, 'TOLH', 'Budget', $mill);
                    $bgt_tbo_sdbi += $budget_bln['sdbi'];
                    $bgt_tbo_sdbl += $budget_bln['sdbl'];


                    if ($long == $length) {
                      if ($cpo_hi == 0 or $tbo_hi == 0) {
                        $hi = 0;
                      } else {
                        $hi = round(($cpo_hi / $tbo_hi) * 100, 2);
                      }
                      if ($cpo_hl == 0 or $tbo_hl == 0) {
                        $hl = 0;
                      } else {
                        $hl = round(($cpo_hl / $tbo_hl) * 100, 2);
                      }
                      if ($cpo_sdhi == 0 or $tbo_sdhi == 0) {
                        $sdhi = 0;
                      } else {
                        $sdhi = ($cpo_sdhi / $tbo_sdhi) * 100;
                      }
                      if ($bgt_cpo_sdhi == 0 or $bgt_tbo_sdhi == 0) {
                        $btisdhi = 0;
                      } else {
                        $btisdhi = ($bgt_cpo_sdhi / $bgt_tbo_sdhi) * 100;
                      }

                      if ($cpo_sdbi == 0 or $tbo_sdbi == 0) {
                        $atisdbl = 0;
                      } else {
                        $atisdbl = ($cpo_sdbi / $tbo_sdbi) * 100;
                      }
                      if ($bgt_cpo_sdbi == 0 or $bgt_tbo_sdbi == 0) {
                        $btisdbl = 0;
                      } else {
                        $btisdbl = ($bgt_cpo_sdbi / $bgt_tbo_sdbi) * 100;
                      }



                      if (($cpo_sdbl + $cpo_sdhl) == 0 or ($tbo_sdbl + $tbo_sdhl) == 0) {
                        $sdbi_thl = 0;
                      } else {
                        $sdbi_thl = (($cpo_sdbl + $cpo_sdhl) / ($tbo_sdbl + $tbo_sdhl)) * 100;
                      }
                      if (($cpo_sdbi + $cpo_sdhi) == 0 or ($tbo_sdbi + $tbo_sdhi) == 0) {
                        $sdbi = 0;
                      } else {
                        $sdbi = (($cpo_sdbi + $cpo_sdhi) / ($tbo_sdbi + $tbo_sdhi)) * 100;
                      }
                      if (($bgt_cpo_sdbi + $bgt_cpo_sdhi) == 0 or ($bgt_tbo_sdbi + $bgt_tbo_sdhi) == 0) {
                        $btisdbi = 0;
                      } else {
                        $btisdbi = (($bgt_cpo_sdbi + $bgt_cpo_sdhi) / ($bgt_tbo_sdbi + $bgt_tbo_sdhi)) * 100;
                      }

                      if ($hi <> '' and $hl <> '') {
                        $cpo_var = round($hi - $hl, 2);
                      } else {
                        $cpo_var = 0;
                      }

                      if ($sdbi == 0 or $sdbi_thl == 0) {
                        $growth = 0;
                      } else {
                        $growth = ($sdbi / $sdbi_thl) * 100;
                      }
                      if ($sdhi == 0 or $btisdbi == 0) {
                        $ach_sdhi = 0;
                      } else {
                        $ach_sdhi = ($sdhi / $btisdbi) * 100;
                      }
                      if ($sdbi == 0 or $btisdbi == 0) {
                        $ach_sdbi = 0;
                      } else {
                        $ach_sdbi = ($sdbi / $btisdbi) * 100;
                      }
                      $data[$key] += [
                        'sdbi_thl_cpo' => $sdbi_thl,
                        'hi' => $hi,
                        'hl' => $hl,
                        'var_cpo' => $cpo_var,
                        'sdhi_cpo' => $sdhi,
                        'sdbi_cpo' => $sdbi,
                        'growth_cpo' => $growth,
                        'ach_cpo_sdhi' => $ach_sdhi,
                        'ach_cpo_sdbi' => $ach_sdbi,
                        'btisdhi' => $btisdhi,
                        'btisdbi' => $btisdbi,
                      ];
                    }
                  }
                }

                // print_r($data);
                foreach ($data as $key => $row) {

                  if ($row['var_cpo'] < 0) {
                    $fn = '#FFF';
                    $wn = '#F00';
                  } elseif ($row['var_cpo'] > 0.0001) {
                    $fn = '#000';
                    $wn = '#0F0';
                  } elseif ($row['var_cpo'] == 0) {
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
                      <?php if ($row['sdbi_thl_cpo'] > 0) {
                        echo '';
                      } else {
                        echo '#FFF';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['sdbi_thl_cpo'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['sdbi_thl_cpo'], 2);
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
                        echo number_format($row['hl'], 2);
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
                        echo number_format($row['hi'], 2);
                      } ?></td>
                    <td style="vertical-align:middle;text-align:center;background-color:
                      <?php echo $bb ?>;color:
                      <?php if ($row['var_cpo'] > 0) {
                        echo '#0F0';
                      } else {
                        echo '#F00';
                      } ?>">
                      <?php if ($row['var_cpo'] > 0) {
                        echo '▲';
                      } elseif ($row['var_cpo'] < 0) {
                        echo '▼';
                      } else {
                        echo '';
                      }   ?></td>
                    <td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wn ?>;color:<?php echo $fn ?>">
                      <?php if ($row['var_cpo'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['var_cpo'], 2);
                      } ?></td>
                    <td style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['sdhi_cpo'] > 0) {
                        echo '';
                      } else {
                        echo '#FFF';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['sdhi_cpo'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['sdhi_cpo'], 2);
                      } ?></td>
                    <td style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['sdbi_cpo'] > 0) {
                        echo '';
                      } else {
                        echo '#FFF';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['sdbi_cpo'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['sdbi_cpo'], 2);
                      } ?></td>
                    <td style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['growth_cpo']) ?>;color:<?php echo fn_font($row['growth_cpo']) ?>">
                      <?php if ($row['growth_cpo'] == 0) {
                        echo '';
                      } else {
                        echo round($row['growth_cpo'], 0);
                      } ?></td>
                    <td style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['ach_cpo_sdhi']) ?>;color:<?php echo fn_font($row['ach_cpo_sdhi']) ?>">
                      <?php if ($row['ach_cpo_sdhi'] == 0) {
                        echo '';
                      } else {
                        echo round($row['ach_cpo_sdhi'], 0);
                      } ?></td>
                    <td style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['ach_cpo_sdbi']) ?>;color:<?php echo fn_font($row['ach_cpo_sdbi']) ?>">
                      <?php if ($row['ach_cpo_sdbi'] == 0) {
                        echo '';
                      } else {
                        echo round($row['ach_cpo_sdbi'], 0);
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
          <h5 class="card-title"><strong>KER (%)</strong></h5>
          Akt BL :<span style="margin-left:10px"><?php echo round($abl_ext, 2) ?> %</span>
          <strong>|</strong> Akt Bi :<span style="margin-left:10px"><?php echo round($abi_ext, 2) ?> % </span>
          <strong>|</strong> Var :<span style="margin-left:5px;color:
            <?php if ($var_ext > 0) {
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
                              } ?>"><?php echo number_format($var_ext, 2) ?></span>
          <div id="ker"></div>
          <div class="table-responsive">
            <!--<table id="example2" class=" compact table-bordered" width="100%"> -->
            <table id="example2" class="table-bordered table-hover" width="100%">
              <thead class="bg-primary">
                <tr class="text-white" style="border: 1px solid black">
                  <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
                  <th style="vertical-align:middle;text-align:center" rowspan="2">sdBi<br><?php echo $thn2 ?></th>
                  <th style="vertical-align:middle;text-align:center" colspan="4">BULAN INI</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">TOTAL<br><?php echo $thn1 ?></th>
                  <th style="vertical-align:middle;text-align:center" rowspan="2">GRW<br><?php echo $thn2 ?><br>sdBi<br>%</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">ACH (%)</th>
                <tr class="text-white" style="border: 1px solid black">
                  <th style="vertical-align:middle;text-align:center">HL</th>
                  <th style="vertical-align:middle;text-align:center">Hi</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">Var</th>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                </tr>
              </thead>
              <tbody>
                <?php $no = 0; //------------------------------------- KER    
                $tbo1 = get_lhpp_actual('TOLH', $thn1, $xb0, $w0);
                $tbo2 = get_lhpp_actual('TOLH', $thn2, $xb0, $w0);
                $budget_tbo1 = get_lhpp_budget('TOLH', $thn1, $xb0, $w0);
                $budget_tbo2 = get_lhpp_budget('TOLH', $thn2, $xb0, $w0);

                $kernel1 = get_lhpp_actual('KRNL', $thn1, $xb0, $w0);
                $kernel2 = get_lhpp_actual('KRNL', $thn2, $xb0, $w0);
                $budget_kernel1 = get_lhpp_budget2('KRNL', $thn1, $xb0, $w0);
                $budget_kernel2 = get_lhpp_budget2('KRNL', $thn2, $xb0, $w0);

                $tbl_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun in ('$thn1','$thn2') and b.ket in ('Budget','Aktual') and b.id_detail in ('KRNL','TOLH')");

                $data2 = [];
                foreach ($rg as $key => $val) {
                  $data2[$key] = $val;
                  $region = $val['nama_region'];
                  $no++;
                  $stot = stot2($rg2, $region);

                  $kernel_hi = 0;
                  $kernel_hl = 0;
                  $tbo_hi = 0;
                  $tbo_hl = 0;
                  $kernel_sdhi = 0;
                  $tbo_sdhi = 0;
                  $kernel_sdhl = 0;
                  $tbo_sdhl = 0;
                  $budget_kernel_sdhi = 0;
                  $budget_kernel_sdhl = 0;
                  $budget_tbo_sdhi = 0;
                  $budget_tbo_sdhl = 0;
                  $kernel_sdbi = 0;
                  $tbo_sdbi = 0;
                  $kernel_sdbl = 0;
                  $tbo_sdbl = 0;
                  $bgt_ker_sdbi = 0;
                  $bgt_ker_sdbl = 0;
                  $bgt_tbo_sdbi = 0;
                  $bgt_tbo_sdbl = 0;
                  $length = count($stot) - 1;
                  foreach ($stot as $long => $atot) {
                    $mill = $atot['nama_region'];

                    $kernel_hi += get_hi_mill($ptg1, $kernel1, $mill);
                    $kernel_hl += get_hi_mill($ptg2, $kernel1, $mill);
                    $kernel_sdhi += sum_tsdhi_mill($w0, $kernel1, $mill);
                    $kernel_sdhl += sum_tsdhi_mill($w0, $kernel2, $mill);
                    $budget_kernel_sdhi += sum_tsdhi_mill($w0, $budget_kernel1, $mill);
                    $budget_kernel_sdhl += sum_tsdhi_mill($w0, $budget_kernel2, $mill);


                    $tbo_hi += get_hi_mill($ptg1, $tbo1, $mill);
                    $tbo_hl += get_hi_mill($ptg2, $tbo1, $mill);
                    $tbo_sdhi += sum_tsdhi_mill($w0, $tbo1, $mill);
                    $tbo_sdhl += sum_tsdhi_mill($w0, $tbo2, $mill);
                    $budget_tbo_sdhi += sum_tsdhi_mill($w0, $budget_tbo1, $mill);
                    $budget_tbo_sdhl += sum_tsdhi_mill($w0, $budget_tbo2, $mill);

                    $kernel_bln = get_sum_sbi_id_ket($bln1, $thn1, $thn2, $tbl_bln, 'KRNL', 'Aktual', $mill);
                    $kernel_sdbi += $kernel_bln['sdbi'];
                    $kernel_sdbl += $kernel_bln['sdbl'];

                    $tbo_bln = get_sum_sbi_id_ket($bln1, $thn1, $thn2, $tbl_bln, 'TOLH', 'Aktual', $mill);
                    $tbo_sdbi += $tbo_bln['sdbi'];
                    $tbo_sdbl += $tbo_bln['sdbl'];

                    $budget_bln = get_sum_sbi_id_ket($bln1, $thn1, $thn2, $tbl_bln, 'KRNL', 'Budget', $mill);
                    $bgt_ker_sdbi += $budget_bln['sdbi'];
                    $bgt_ker_sdbl += $budget_bln['sdbl'];

                    $budget_bln = get_sum_sbi_id_ket($bln1, $thn1, $thn2, $tbl_bln, 'TOLH', 'Budget', $mill);
                    $bgt_tbo_sdbi += $budget_bln['sdbi'];
                    $bgt_tbo_sdbl += $budget_bln['sdbl'];

                    if ($long == $length) {

                      if ($kernel_hi == 0 or $tbo_hi == 0) {
                        $hi_ker = 0;
                      } else {
                        $hi_ker = round(($kernel_hi / $tbo_hi) * 100, 2);
                      }
                      if ($kernel_hl == 0 or $tbo_hl == 0) {
                        $hl_ker = 0;
                      } else {
                        $hl_ker = round(($kernel_hl / $tbo_hl) * 100, 2);
                      }
                      if ($kernel_sdhi == 0 or $tbo_sdhi == 0) {
                        $sdhi = 0;
                      } else {
                        $sdhi = ($kernel_sdhi / $tbo_sdhi) * 100;
                      }
                      if ($budget_kernel_sdhi == 0 or $budget_tbo_sdhi == 0) {
                        $budget_sdhi = 0;
                      } else {
                        $budget_sdhi = ($budget_kernel_sdhi / $budget_tbo_sdhi) * 100;
                      }


                      if ($kernel_sdbi == 0 or $tbo_sdbi == 0) {
                        $Batisdbl = 0;
                      } else {
                        $Batisdbl = ($kernel_sdbi / $tbo_sdbi) * 100;
                      }
                      if ($bgt_ker_sdbi == 0 or $bgt_tbo_sdbi == 0) {
                        $Bbtisdbl = 0;
                      } else {
                        $Bbtisdbl = ($bgt_ker_sdbi / $bgt_tbo_sdbi) * 100;
                      }


                      if (($kernel_sdbl + $kernel_sdhl) == 0 or ($tbo_sdbl + $tbo_sdhl) == 0) {
                        $sdbi_thl = 0;
                      } else {
                        $sdbi_thl = (($kernel_sdbl + $kernel_sdhl) / ($tbo_sdbl + $tbo_sdhl)) * 100;
                      }
                      if (($kernel_sdbi + $kernel_sdhi) == 0 or ($tbo_sdbi + $tbo_sdhi) == 0) {
                        $sdbi = 0;
                      } else {
                        $sdbi = (($kernel_sdbi + $kernel_sdhi) / ($tbo_sdbi + $tbo_sdhi)) * 100;
                      }
                      if (($bgt_ker_sdbi + $budget_kernel_sdhi) == 0 or ($bgt_tbo_sdbi + $budget_tbo_sdhi) == 0) {
                        $budget_sdbi = 0;
                      } else {
                        $budget_sdbi = (($bgt_ker_sdbi + $budget_kernel_sdhi) / ($bgt_tbo_sdbi + $budget_tbo_sdhi)) * 100;
                      }

                      if ($hi_ker == 0 and $hl_ker == 0) {
                        $var = 0;
                      } else {
                        $var = round($hi_ker - $hl_ker, 2);
                      }
                      if ($sdbi == 0 or $sdbi_thl == 0) {
                        $growth = 0;
                      } else {
                        $growth = ($sdbi / $sdbi_thl) * 100;
                      }
                      if ($sdhi == 0 or $budget_sdhi == 0) {
                        $ach_sdhi = 0;
                      } else {
                        $ach_sdhi = ($sdhi / $budget_sdhi) * 100;
                      }
                      if ($sdbi == 0 or $budget_sdbi == 0) {
                        $ach_sdbi = 0;
                      } else {
                        $ach_sdbi = ($sdbi / $budget_sdbi) * 100;
                      }
                      $data2[$key] += [
                        'hi_ker' => $hi_ker,
                        'hl_ker' => $hl_ker,
                        'sdbi_ker_thl' => $sdbi_thl,
                        'var_ker' => $var,
                        'sdhi_ker' => $sdhi,
                        'sdbi_ker' => $sdbi,
                        'growth_ker' => $growth,
                        'ach_sdhi_ker' => $ach_sdhi,
                        'ach_sdbi_ker' => $ach_sdbi,
                      ];
                    }
                  }
                }

                // print_r($data2);
                foreach ($data2 as $key => $row) {

                  if ($row['var_ker'] < 0) {
                    $Bfn = '#FFF';
                    $Bwn = '#F00';
                  } elseif ($row['var_ker'] > 0.0001) {
                    $Bfn = '#000';
                    $Bwn = '#0F0';
                  } elseif ($row['var_ker'] == 0) {
                    $Bfn = '#FFF';
                    $Bwn = '';
                  }

                  $style = strukturColor($key, $row['nama_region'], $pu, 'strong');
                  $bb = $style['bb'];
                  $tebal = $style['tebal'];
                ?>
                  <tr class="<?php echo $tebal ?>" style="border: 1px solid black">
                    <td style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo str_replace("rea ", "R", uk($row['nama_region'])); ?></td>
                    <td style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['sdbi_ker_thl'] > 0) {
                        echo '';
                      } else {
                        echo '#FFF';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['sdbi_ker_thl'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['sdbi_ker_thl'], 2);
                      } ?></td>
                    <td style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['hl_ker'] > 0) {
                        echo '';
                      } else {
                        echo '#FFF';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['hl_ker'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['hl_ker'], 2);
                      } ?></td>
                    <td style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['hi_ker'] > 0) {
                        echo '';
                      } else {
                        echo '#FFF';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['hi_ker'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['hi_ker'], 2);
                      } ?></td>
                    <td style="vertical-align:middle;text-align:center;background-color:
                      <?php echo $bb ?>;color:
                      <?php if ($row['var_ker'] > 0) {
                        echo '#0F0';
                      } else {
                        echo '#F00';
                      } ?>">
                      <?php if ($row['var_ker'] > 0) {
                        echo '▲';
                      } elseif ($row['var_ker'] < 0) {
                        echo '▼';
                      } else {
                        echo '';
                      }   ?></td>
                    <td style="vertical-align:middle;text-align:right;background-color:
                      <?php echo $bb ?>;background:<?php echo $Bwn ?>;color:<?php echo $Bfn ?>">
                      <?php if ($row['var_ker'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['var_ker'], 2);
                      } ?></td>
                    <td style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['sdhi_ker'] > 0) {
                        echo '';
                      } else {
                        echo '#FFF';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['sdhi_ker'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['sdhi_ker'], 2);
                      } ?></td>
                    <td style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['sdbi_ker'] > 0) {
                        echo '';
                      } else {
                        echo '#FFF';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['sdbi_ker'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['sdbi_ker'], 2);
                      } ?></td>
                    <td style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['growth_ker']) ?>;color:
                      <?php echo fn_font($row['growth_ker']) ?>">
                      <?php if ($row['growth_ker'] == 0) {
                        echo '';
                      } else {
                        echo round($row['growth_ker'], 0);
                      } ?></td>
                    <td style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['ach_sdhi_ker']) ?>;color:<?php echo fn_font($row['ach_sdhi_ker']) ?>">
                      <?php if ($row['ach_sdhi_ker'] == 0) {
                        echo '';
                      } else {
                        echo round($row['ach_sdhi_ker'], 0);
                      } ?></td>
                    <td style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['ach_sdbi_ker']) ?>;color:<?php echo fn_font($row['ach_sdbi_ker']) ?>">
                      <?php if ($row['ach_sdbi_ker'] == 0) {
                        echo '';
                      } else {
                        echo round($row['ach_sdbi_ker'], 0);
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
          <h5 class="card-title"><strong>OIL LOSESS (%)</strong></h5>
          Akt BL :<span style="margin-left:10px"><?php echo round($abl_rst, 2) ?> %</span>
          <strong>|</strong> Akt Bi :<span style="margin-left:10px"><?php echo round($abi_rst, 2) ?> % </span>
          <strong>|</strong> Var :<span style="margin-left:5px;color:<?php if ($var_rst < 0) {
                                                                        echo '#0F0';
                                                                      } else {
                                                                        echo '#F00';
                                                                      } ?>">
            <?php if ($var_rst > 0) {
              echo '▲';
            } elseif ($var_rst < 0) {
              echo '▼';
            } ?> </span>
          <span style="color:<?php if ($var_rst < 0) {
                                echo '#00F';
                              } else {
                                echo '#F00';
                              } ?>"><?php echo number_format($var_rst, 2) ?></span>
          <div id="oil"></div>
          <div class="table-responsive">
            <!--<table id="example3" class=" compact table-bordered" width="100%"> -->
            <table id="example3" class="table-bordered table-hover" width="100%">
              <thead class="bg-primary">
                <tr class="text-white" style="border: 1px solid black">
                  <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
                  <th style="vertical-align:middle;text-align:center" rowspan="2">sdBi<br><?php echo $thn2 ?></th>
                  <th style="vertical-align:middle;text-align:center" colspan="4">BULAN INI</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">TOTAL<br><?php echo $thn1 ?></th>
                  <th style="vertical-align:middle;text-align:center" rowspan="2">GRW<br><?php echo $thn2 ?><br>sdBi<br>%</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">ACH (%)</th>
                <tr class="text-white" style="border: 1px solid black">
                  <th style="vertical-align:middle;text-align:center">HL</th>
                  <th style="vertical-align:middle;text-align:center">Hi</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">Var</th>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                </tr>
              </thead>
              <tbody>
                <?php $no = 0; //------------------------------------- OIL LOSESS               

                $ary2 = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun in ('$thn1','$thn2') and b.ket='Aktual' and b.id_detail='CPOK'");

                $data_losses1 = get_lhpp_losses(['CITT', 'CDTT', 'CBTT'], $thn1, $bln1, $w0);
                $data_losses2 = get_lhpp_losses(['CITT', 'CDTT', 'CBTT'], $thn2, $bln1, $w0);

                $data3 = [];
                foreach ($rg as $key => $val) {
                  $data3[$key] = $val;
                  $region = $val['nama_region'];
                  $no++;
                  $stot = stot2($rg2, $region);

                  $Cbtisdhi = 1.3;
                  $Cbtisdbi = 1.3;
                  $cposumhl = 0;
                  $cposumhi = 0;
                  $cposumtlsd = 0;
                  $cposumtisd = 0;
                  $cposumtlsl = 0;
                  $cposumtisl = 0;
                  $cposumtlsb = 0;
                  $cposumtisb = 0;
                  $tcpohl = 0;
                  $tcpohi = 0;
                  $tatisdhi = 0;
                  $tatlsdbi = 0;
                  $tatisdbi = 0;


                  $length = count($stot) - 1;
                  foreach ($stot as $long => $atot) {
                    $mill = $atot['nama_region'];
                    $cpohi = get_hi_mill($ptg1, $cpok1, $mill);
                    $cpohl = get_hi_mill($ptg2, $cpok1, $mill);
                    $cpotisd = sum_tsdhi_mill($w0, $cpok1, $mill);
                    $cpotlsd = sum_tsdhi_mill($w0, $cpok2, $mill);

                    $cpo_bln = get_sum_sbi_id_ket($bln1, $thn1, $thn2, $ary2, 'CPOK', 'Aktual', $mill);
                    $cpotisl = $cpo_bln['sdbi'];
                    $cpotlsl = $cpo_bln['sdbl'];

                    foreach ($data_losses1 as $value) {
                      if (isset($value['CITT']) && is_array($value['CITT'])) {
                        $ohi = get_hi_mill_id_2($value['CITT'], 'CITT', $mill, $ptg1);
                      }
                      if (isset($value['CDTT']) && is_array($value['CDTT'])) {
                        $osdti = get_hi_mill_id_2($value['CDTT'], 'CDTT', $mill, $ptg1);
                      }
                      if (isset($value['CBTT']) && is_array($value['CBTT'])) {
                        $osbti = get_hi_mill_id_2($value['CBTT'], 'CBTT', $mill, $ptg1);
                      }
                    }
                    foreach ($data_losses2 as $value) {
                      if (isset($value['CITT']) && is_array($value['CITT'])) {
                        $ohl = get_hi_mill_id_2($value['CITT'], 'CITT', $mill, $ptg1);
                      }
                      if (isset($value['CDTT']) && is_array($value['CDTT'])) {
                        $osbtl = get_hi_mill_id_2($value['CDTT'], 'CDTT', $mill, $ptg1);
                      }
                    }

                    $cposumhl += $cpohl;
                    $cposumhi += $cpohi;


                    $cposumtlsd += $cpotlsd;
                    $cposumtisd += $cpotisd;
                    $cposumtlsl += $cpotlsl;
                    $cposumtisl += $cpotisl;

                    $tcpohl += $cpohl * $ohl;
                    $tcpohi += $cpohi * $ohi;
                    $tatisdhi += $cpotisd * $osdti;

                    $tatlsdbi += ($cpotlsd + $cpotlsl) * $osbtl;
                    $tatisdbi += ($cpotisd + $cpotisl) * $osbti;

                    if ($long == $length) {
                      $cposumtlsb = $cposumtlsd + $cposumtlsl;
                      $cposumtisb = $cposumtisd + $cposumtisl;

                      if ($cposumtlsd == 0) {
                        $Catisdhi = 0;
                      } else {
                        $Catisdhi = $tatisdhi / $cposumtisd;
                      }

                      if ($cposumtlsb == 0) {
                        $Catlsdbi = 0;
                      } else {
                        $Catlsdbi = $tatlsdbi / $cposumtlsb;
                      }

                      if ($cposumtisb == 0) {
                        $Catisdbi = 0;
                      } else {
                        $Catisdbi = $tatisdbi / $cposumtisb;
                      }

                      if ($tcpohl == 0 or $cposumhl == 0) {
                        $hl = 0;
                      } else {
                        $hl = $tcpohl / $cposumhl;
                      }

                      if ($tcpohi == 0 or $cposumhi == 0) {
                        $hi = 0;
                      } else {
                        $hi = $tcpohi / $cposumhi;
                      }


                      $data3[$key] += [
                        'hi' => $hi,
                        'hl' => $hl,
                        'Catlsdbi' => $Catlsdbi,
                        'Catisdhi' => $Catisdhi,
                        'Catisdbi' => $Catisdbi,
                      ];
                    }
                  }


                  if ($hi == 0 or $hl == 0) {
                    $cpo_var = 0;
                  } else {
                    $cpo_var = round($hi - $hl, 2);
                  }
                  if ($Catisdbi == 0 or $Catlsdbi == 0) {
                    $Cpersentl = 0;
                  } else {
                    $Cpersentl = ($Catisdbi / $Catlsdbi) * 100;
                  }
                  if ($Catisdhi == 0 or $Cbtisdhi == 0) {
                    $Cpersensdhi = 0;
                  } else {
                    $Cpersensdhi = ($Catisdhi / $Cbtisdhi) * 100;
                  }
                  if ($Catisdbi == 0 or $Cbtisdbi == 0) {
                    $Cpersensdbi = 0;
                  } else {
                    $Cpersensdbi = ($Catisdbi / $Cbtisdbi) * 100;
                  }

                  $data3[$key] += [

                    'var_cpo' => $cpo_var,
                    'Cpersentl' => $Cpersentl,
                    'Cpersensdhi' => $Cpersensdhi,
                    'Cpersensdbi' => $Cpersensdbi,
                  ];
                }

                // print_r($data3);
                foreach ($data3 as $key => $row) {
                  if ($row['var_cpo'] > 0) {
                    $Cfn = '#FFF';
                    $Cwn = '#F00';
                  } elseif ($row['var_cpo'] < 0) {
                    $Cfn = '#000';
                    $Cwn = '#0F0';
                  } elseif ($row['var_cpo'] == 0) {
                    $Cfp3 = '#000';
                    $Cwp3 = '';
                  }

                  $style = strukturColor($key, $row['nama_region'], $pu, 'strong');
                  $bb = $style['bb'];
                  $tebal = $style['tebal'];
                ?>
                  <tr class="<?php echo $tebal ?>" style="border: 1px solid black">
                    <td style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo str_replace("rea ", "R", uk($row['nama_region'])); ?></td>
                    <td style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['Catlsdbi'] > 0) {
                        echo '';
                      } else {
                        echo '#FFF';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['Catlsdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['Catlsdbi'], 2);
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
                        echo number_format($row['hl'], 2);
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
                        echo number_format($row['hi'], 2);
                      } ?></td>
                    <td style="vertical-align:middle;text-align:center;background-color:
                      <?php echo $bb ?>;color:
                      <?php if ($row['var_cpo'] < 0) {
                        echo '#0F0';
                      } else {
                        echo '#F00';
                      } ?>">
                      <?php if ($row['var_cpo'] > 0) {
                        echo '▲';
                      } elseif ($row['var_cpo'] < 0) {
                        echo '▼';
                      } else {
                        echo '';
                      }   ?></td>
                    <td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $Cwn ?>;color:<?php echo $Cfn ?>">
                      <?php if ($row['var_cpo'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['var_cpo'], 2);
                      } ?></td>
                    <td style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['Catisdhi'] > 0) {
                        echo '';
                      } else {
                        echo '#FFF';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['Catisdhi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['Catisdhi'], 2);
                      } ?></td>
                    <td style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['Catisdbi'] > 0) {
                        echo '';
                      } else {
                        echo '#FFF';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['Catisdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['Catisdbi'], 2);
                      } ?></td>
                    <td style="vertical-align:middle;text-align:center;background-color:
                      <?php echo $bb ?>;background:
                      <?php if ($row['Cpersentl'] > 0 and $row['Cpersentl'] <= 100) {
                        echo $hijau;
                      } elseif ($row['Cpersentl'] > 100) {
                        echo $merah;
                      } ?>;
color:<?php if ($row['Cpersentl'] > 0 and $row['Cpersentl'] <= 100) {
                    echo $hitam;
                  } elseif ($row['Cpersentl'] > 100) {
                    echo $putih;
                  } ?>">
                      <?php if ($row['Cpersentl'] == 0) {
                        echo '';
                      } else {
                        echo round($row['Cpersentl'], 0);
                      } ?></td>
                    <td style="vertical-align:middle;text-align:center;width:40;background-color:<?php echo $bb ?>;background:
                      <?php if ($row['Cpersensdhi'] > 0 and $row['Cpersensdhi'] <= 100) {
                        echo $hijau;
                      } elseif ($row['Cpersensdhi'] > 100) {
                        echo $merah;
                      } ?>;
color:<?php if ($row['Cpersensdhi'] > 0 and $row['Cpersensdhi'] <= 100) {
                    echo $hitam;
                  } elseif ($row['Cpersensdhi'] > 100) {
                    echo $putih;
                  } ?>">
                      <?php if ($row['Cpersensdhi'] == 0) {
                        echo '';
                      } else {
                        echo round($row['Cpersensdhi'], 0);
                      } ?></td>
                    <td style="vertical-align:middle;text-align:center;width:40;background-color:<?php echo $bb ?>;background:
                      <?php if ($row['Cpersensdbi'] > 0 and $row['Cpersensdbi'] <= 100) {
                        echo $hijau;
                      } elseif ($row['Cpersensdbi'] > 100) {
                        echo $merah;
                      } ?>;color:<?php if ($row['Cpersensdbi'] > 0 and $row['Cpersensdbi'] <= 100) {
                                    echo $hitam;
                                  } elseif ($row['Cpersensdbi'] > 100) {
                                    echo $putih;
                                  } ?>">
                      <?php if ($row['Cpersensdbi'] == 0) {
                        echo '';
                      } else {
                        echo round($row['Cpersensdbi'], 0);
                      }  ?></td>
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

<?php
$vcp0 = mysqli_query($conn, "SELECT 
SUM(CASE WHEN b.tahun = '$thn1' AND " . msum_SQL($pu) . " AND b.ket = 'Budget' AND b.id_detail = 'TOLH' THEN total ELSE 0 END) AS tbo,
SUM(CASE WHEN b.tahun = '$thn1' AND " . msum_SQL($pu) . " AND b.ket = 'Budget' AND b.id_detail = 'CPOK' THEN total ELSE 0 END) AS cpo,
SUM(CASE WHEN b.tahun = '$thn1' AND " . msum_SQL($pu) . " AND b.ket = 'Budget' AND b.id_detail = 'KRNL' THEN total ELSE 0 END) AS ker
FROM 
master_data.master_unit_usaha a 
INNER JOIN 
doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit
WHERE 
a.kelompok = 'Mill' 
AND a.status = 'Y' 
AND a.tahun = '$tahun_sekarang'");

while ($r = mysqli_fetch_array($vcp0)) {
  $bgtoer = round(($r['cpo'] / $r['tbo']) * 100, 2);
  $bgtker = round(($r['ker'] / $r['tbo']) * 100, 2);
}
$bgtoil = 1.3;

$arraytgl = array();
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun in ('$thn1','$thn2') and periode in ('$bln1','$bln2')");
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
$fr1 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun in ('$thn1','$thn2') and periode in ('$bln1','$bln2')");

$ary1 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun in ('$thn1','$thn2') AND b.periode in ('$bln1','$bln2') AND b.ket='Aktual' AND b.id_detail in ('CPOK','TOLH', 'KRNL') ");

$ary2 = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun in ('$thn1','$thn2') and b.ket='Budget' and b.id_detail in('CPOK','TOLH', 'KRNL')");

$ary3 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun in ('$thn1','$thn2') AND b.periode in ('$bln1','$bln2') AND b.ket='Aktual' AND b.id_detail in('CPOK','CITT')");

$tahun_sekarang = date('Y');
if ($pu == 'BGA') {
  $stot = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Mill'  AND status = 'Y'");
} elseif ($pu == 'KALTENG' or $pu == 'KALBAR'  or $pu == 'RIAU') {
  $stot = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND nama_provinsi='$pu' AND kelompok='Mill'  AND status = 'Y'");
} elseif (substr($pu, 0, 3) == 'MDO') {
  $stot = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND class='$pu' AND kelompok='Mill' AND status = 'Y'");
} elseif (substr($pu, 0, 3) == 'REG') {
  $stot = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND nama_region='$pu' AND kelompok='Mill' AND status = 'Y'");
} elseif (substr($pu, 0, 3) <> 'BGA' or substr($pu, 0, 3) <> 'REG' or substr($pu, 0, 3) <> 'Are' or substr($pu, 0, 3) <> 'KAL' or substr($pu, 0, 3) <> 'RIA') {
  $stot = mysqli_query($conn_master, "SELECT* FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND LEFT(nama_unit, 4) = '$pu' AND kelompok='Mill' AND status = 'Y'");
}

$data2 = array();
$mg = date('Y-m-d', strtotime('-1 month', strtotime($pi)));
$tgl_awal = date('Y-m-d', strtotime($mg));
$tgl_ahir = date('Y-m-d', strtotime($pi));
$period = new DatePeriod(new DateTime($tgl_awal), new DateInterval('P1D'), new DateTime($tgl_ahir . '+1 day'));
foreach ($period as $date) {
  $tg1 = 'tgl' . (int)$date->format("d");
  $tg2 = (int)$date->format("d");
  $bl1 = (int)$date->format("m");
  $th1 = $date->format("Y");


  foreach ($fr1 as $r) {
    if ($r['tgl'] == $tg2 && $r['tahun'] == $th1 && $r['periode'] == $bl1) {
      $ml = $r['ket'];
    }
  }


  //=============================================================
  $cpo = get_hi_mill_id($ary1, $pu, $th1, $bl1, 'CPOK', $tg1);
  $tbo = get_hi_mill_id($ary1, $pu, $th1, $bl1, 'TOLH', $tg1);
  $ker = get_hi_mill_id($ary1, $pu, $th1, $bl1, 'KRNL', $tg1);
  $c = $cpo;
  $t = $tbo;
  $k = $ker;
  $actoer = round((($c / $t) * 100), 2);
  $actker = round((($k / $t) * 100), 2);

  $cposumhi = $tcpohi = 0;

  foreach ($stot as $key => $value) {
    $mill2 = $value['nama_unit'];
    $cpolos = get_hi_mill_id($ary3, $mill2, $th1, $bl1, 'CPOK', $tg1);
    $ohilos = get_hi_mill_id($ary3, $mill2, $th1, $bl1, 'CITT', $tg1);

    $cposumhi += $cpolos;
    $tcpohi += $cpolos * $ohilos;
    if ($tcpohi == 0 or $cposumhi == 0) {
      $actoil = 0;
    } else {
      $actoil = round($tcpohi / $cposumhi, 2);
    }
  }

  if ($ml == '') {
    array_push($data2, array(
      'tgl' => $tg2,
      'bgtoer' => $bgtoer,
      'actoer' => $actoer,
      'bgtker' => $bgtker,
      'actker' => $actker,
      'bgtoil' => $bgtoil,
      'actoil' => $actoil
    ));
  }
}

?>
<script>
  var options = {
    series: [{
      name: ' Budget',
      data: [<?php foreach ($data2 as $key => $v) {
                echo $v['bgtoer'] . ',';
              } ?>],
    }, {
      name: ' Aktual',
      data: [<?php foreach ($data2 as $key => $v) {
                echo $v['actoer'] . ',';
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
  var chart = new ApexCharts(document.querySelector("#oer"), options);
  chart.render();
  //----------------------------------------------------------  
  var options = {
    series: [{
      name: ' Budget',
      data: [<?php foreach ($data2 as $key => $v) {
                echo $v['bgtker'] . ',';
              } ?>],
    }, {
      name: ' Aktual',
      data: [<?php foreach ($data2 as $key => $v) {
                echo $v['actker'] . ',';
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
  var chart = new ApexCharts(document.querySelector("#ker"), options);
  chart.render();
  //----------------------------------------------------------  
  var options = {
    series: [{
      name: ' Budget',
      data: [<?php foreach ($data2 as $key => $v) {
                echo $v['bgtoil'] . ',';
              } ?>],
    }, {
      name: ' Aktual',
      data: [<?php foreach ($data2 as $key => $v) {
                echo $v['actoil'] . ',';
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
  var chart = new ApexCharts(document.querySelector("#oil"), options);
  chart.render();
  //----------------------------------------------------------  
</script>
<!-- <link href="../JQuery/smoothness/jquery-ui-1.10.3.custom.css" rel="stylesheet">
  <script src="../JQuery/jquery-ui-1.10.3.custom.js"></script>
  <style type="text/css">
    div.ui-datepicker {
      font-size: 16px;
      text-align: center;
    }
  </style> -->