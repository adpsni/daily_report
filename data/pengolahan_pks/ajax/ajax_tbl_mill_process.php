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
?>


<section>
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
                <tr class="text-white bg-primary" style="border: 1px solid black">
                  <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">UNIT</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="3">TPH</th>
                  <th style="vertical-align:middle;text-align:center" colspan="6">TBS OLAH (Ton)</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">PERFORM (%)</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">THROUGHPUT (TPH)</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">PERFORM (%)</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">UTILITAS (%)</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">PERFORM (%)</th>
                <tr class="text-white bg-primary" style="border: 1px solid black">
                  <th style="vertical-align:middle;text-align:center" colspan="2">AKT <?php echo $thn2 ?></th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">AKT <?php echo $thn1 ?></th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">BGT <?php echo $thn1 ?></th>
                  <th style="vertical-align:middle;text-align:center" rowspan="2">GRW<br>sdBi</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">ACH (%)</th>
                  <th style="vertical-align:middle;text-align:center" rowspan="2">Akt<br><?php echo $thn2 ?><br>sdBi</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">AKT <?php echo $thn1 ?></th>
                  <th style="vertical-align:middle;text-align:center" rowspan="2">GRW<br>sdBi</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">ACH (%)</th>
                  <th style="vertical-align:middle;text-align:center" rowspan="2">Akt<br><?php echo $thn2 ?><br>sdBi</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">AKT <?php echo $thn1 ?></th>
                  <th style="vertical-align:middle;text-align:center" rowspan="2">GRW<br>sdBi</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">ACH (%)</th>
                <tr class="text-white bg-primary" style="border: 1px solid black">
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                </tr>
              </thead>
              <tbody>
                <?php $no = 0;
                $tahun_sekarang = date('Y');
                $data_reg = get_mill($pu);
                $rg = $data_reg['data_region'];
                $where = $data_reg['where'];

                $field = field('Mill');
                $field_harian = $field['hari'];
                $field_bulanan = $field['bulan'];
                $field_mill_bgt = $field['field_mill_bgt'];

                $rg2 = mysqli_query($conn_master, "SELECT nama_unit, nama_provinsi,nama_region,class FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok = 'Mill' AND status = 'Y'");


                $bgt_tpha = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Budget' AND b.id_detail='TPHA' AND $where");

                $bgt_tpht = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Budget' AND b.id_detail='TPHT'  AND $where");

                $tbo1 = get_lhpp_actual('TOLH', $thn1, $xb0, $w0);
                $tbo2 = get_lhpp_actual('TOLH', $thn2, $xb0, $w0);
                $hrol1 = get_lhpp_actual('HROL', $thn1, $xb0, $w0);
                $hrol2 = get_lhpp_actual('HROL', $thn2, $xb0, $w0);
                $jamo1 = get_lhpp_actual('JAMO', $thn1, $xb0, $w0);
                $jamo2 = get_lhpp_actual('JAMO', $thn2, $xb0, $w0);
                $budget1 = get_lhpp_budget('TOLH', $thn1, $xb0, $w0);

                $dsl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun in ('$thn1','$thn2') and b.ket in ('Budget','Aktual') and b.id_detail in ('TOLH','HROL','JAMO') AND $where");

                foreach ($rg as $key => $val) {
                  $data[$key] = $val;
                  $region = $val['nama_region'];
                  $no++;

                  $hrt = hol_mill($region);

                  $tpha = get_sum_bgt_mill_avarage($bgt_tpha, $region);
                  $tpht = get_sum_bgt_mill($bgt_tpht, $region);
                  $data[$key] += ['tpht' => $tpht, 'tpha' => $tpha];
                  $stot = stot2($rg2, $region);
                  $tpha = number_format($tpha);
                  $Atphtlsdbi = $Atphtisdhi = $Atphtisdbi = $Ttbsbtisdbl = $Ttbsbtisdhi = 0;
                  $Thriatlsdbl = $Thriatlsdhi = $Thriatisdbl = $Thriatisdhi = 0;
                  $Tjamatlsdbl = $Tjamatlsdhi = $Tjamatisdbl = $Tjamatisdhi = 0;
                  $Ttbsatlsdbl = 0;
                  $Ttbsatlsdhi = 0;
                  $Ttbsatisdbl = 0;
                  $Ttbsatisdhi = 0;

                  $data_ak_sd = array();
                  $data_ak_sb = array();
                  $length = count($stot) - 1;
                  foreach ($stot as $long => $atot) {
                    $mill = $atot['nama_region']; //$msum = msum($region);
                    $tb_olah1 = sum_tsdhi_mill($w0, $tbo1, $mill);
                    $tb_olah2 = sum_tsdhi_mill($w0, $tbo2, $mill);
                    $tbsatisdhi = $tb_olah1;
                    $tbsatlsdhi = $tb_olah2;

                    $tb_hrol1 = sum_tsdhi_mill($w0, $hrol1, $mill);
                    $tb_hrol2 = sum_tsdhi_mill($w0, $hrol2, $mill);
                    $hriatisdhi = $tb_hrol1;
                    $hriatlsdhi = $tb_hrol2;

                    $tb_jamo1 = sum_tsdhi_mill($w0, $jamo1, $mill);
                    $tb_jamo2 = sum_tsdhi_mill($w0, $jamo2, $mill);
                    $jamatisdhi = $tb_jamo1;
                    $jamatlsdhi = $tb_jamo2;

                    $budget = sum_tsdhi_mill($w0, $budget1, $mill);
                    $tbsbtisdhi = $budget;

                    $tbo = get_sum_sbi_id_ket($bln1, $thn1, $thn2, $dsl, 'TOLH', 'Aktual', $mill);
                    $tbsatlsdbl = $tbo['sdbl'];
                    $tbsatisdbl = $tbo['sdbi'];

                    $hrol = get_sum_sbi_id_ket($bln1, $thn1, $thn2, $dsl, 'HROL', 'Aktual', $mill);
                    $hriatlsdbl = $hrol['sdbl'];
                    $hriatisdbl = $hrol['sdbi'];

                    $jamo = get_sum_sbi_id_ket($bln1, $thn1, $thn2, $dsl, 'JAMO', 'Aktual', $mill);
                    $jamatlsdbl = $jamo['sdbl'];
                    $jamatisdbl = $jamo['sdbi'];

                    $budget = get_sum_sbi_id_ket($bln1, $thn1, $thn2, $dsl, 'TOLH', 'Budget', $mill);
                    $tbsbtisdbl = $budget['sdbi'];




                    if ($hriatlsdbl == 0) {
                      $Thriatlsdbl = $Thriatlsdbl;
                    } else {
                      $Thriatlsdbl += $hriatlsdbl;
                    }
                    if ($hriatlsdhi == 0) {
                      $Thriatlsdhi = $Thriatlsdhi;
                    } else {
                      $Thriatlsdhi += $hriatlsdhi;
                    }
                    if ($hriatisdbl == 0) {
                      $Thriatisdbl = $Thriatisdbl;
                    } else {
                      $Thriatisdbl += $hriatisdbl;
                    }
                    if ($hriatisdhi == 0) {
                      $Thriatisdhi = $Thriatisdhi;
                    } else {
                      $Thriatisdhi += $hriatisdhi;
                    }

                    if ($jamatlsdbl == 0) {
                      $Tjamatlsdbl = $Tjamatlsdbl;
                    } else {
                      $Tjamatlsdbl += $jamatlsdbl;
                    }
                    if ($jamatlsdhi == 0) {
                      $Tjamatlsdhi = $Tjamatlsdhi;
                    } else {
                      $Tjamatlsdhi += $jamatlsdhi;
                    }
                    if ($jamatisdbl == 0) {
                      $Tjamatisdbl = $Tjamatisdbl;
                    } else {
                      $Tjamatisdbl += $jamatisdbl;
                    }
                    if ($jamatisdhi == 0) {
                      $Tjamatisdhi = $Tjamatisdhi;
                    } else {
                      $Tjamatisdhi += $jamatisdhi;
                    }

                    if ($tbsatlsdbl == 0) {
                      $Ttbsatlsdbl = $Ttbsatlsdbl;
                    } else {
                      $Ttbsatlsdbl += $tbsatlsdbl;
                    }
                    if ($tbsatlsdhi == 0) {
                      $Ttbsatlsdhi = $Ttbsatlsdhi;
                    } else {
                      $Ttbsatlsdhi += $tbsatlsdhi;
                    }
                    if ($tbsatisdbl == 0) {
                      $Ttbsatisdbl = $Ttbsatisdbl;
                    } else {
                      $Ttbsatisdbl += $tbsatisdbl;
                    }
                    if ($tbsatisdhi == 0) {
                      $Ttbsatisdhi = $Ttbsatisdhi;
                    } else {
                      $Ttbsatisdhi += $tbsatisdhi;
                    }

                    if ($tbsbtisdbl == 0) {
                      $Ttbsbtisdbl = $Ttbsbtisdbl;
                    } else {
                      $Ttbsbtisdbl += $tbsbtisdbl;
                    }
                    if ($tbsbtisdhi == 0) {
                      $Ttbsbtisdhi = $Ttbsbtisdhi;
                    } else {
                      $Ttbsbtisdhi += $tbsbtisdhi;
                    }

                    $hriatlsdbi = $Thriatlsdbl + $Thriatlsdhi;
                    $hriatisdbi = $Thriatisdbl + $Thriatisdhi;
                    $jamatlsdbi = $Tjamatlsdbl + $Tjamatlsdhi;
                    $jamatisdbi = $Tjamatisdbl + $Tjamatisdhi;
                    $tbsatlsdbi = $Ttbsatlsdbl + $Ttbsatlsdhi;
                    $tbsatisdbi = $Ttbsatisdbl + $Ttbsatisdhi;
                    $tbsbtisdbi = $Ttbsbtisdbl + $Ttbsbtisdhi;



                    if ($tbsatlsdbi == 0 or $jamatlsdbi == 0) {
                      $Atphtlsdbi = $Atphtlsdbi;
                    } else {
                      $Atphtlsdbi += ($tbsatlsdbi / $jamatlsdbi);
                    }
                    if ($tbsatisdhi == 0 or $jamatisdhi == 0) {
                      $Atphtisdhi = $Atphtisdhi;
                    } else {
                      $Atphtisdhi += ($tbsatisdhi / $jamatisdhi);
                    }
                    if ($tbsatisdbi == 0 or $jamatisdbi == 0) {
                      $Atphtisdbi = $Atphtisdbi;
                    } else {
                      $Atphtisdbi += ($tbsatisdbi / $jamatisdbi);
                    }


                    if ($long == $length) {
                      $data[$key] += [
                        'Thriatlsdbl' => $Thriatlsdbl,
                        'Thriatlsdhi' => $Thriatlsdhi,
                        'Ttbsatlsdhi' => $Ttbsatlsdhi,
                        'Thriatisdbl' => $Thriatisdbl,
                        'Thriatisdhi' => $Thriatisdhi,
                        'Tjamatlsdbl' => $Tjamatlsdbl,
                        'Tjamatlsdhi' => $Tjamatlsdhi,
                        'Tjamatisdbl' => $Tjamatisdbl,
                        'Tjamatisdhi' => $Tjamatisdhi,
                        'Ttbsatlsdbl' => $Ttbsatlsdbl,
                        'Ttbsatisdbl' => $Ttbsatisdbl,
                        // 'Atphtlsdbi2' => $Atphtlsdbi2,
                        'Ttbsatisdhi' => $Ttbsatisdhi,
                        'Atphtlsdbi' => $Atphtlsdbi,
                        'Ttbsbtisdbl' => $Ttbsbtisdbl,
                        'Ttbsbtisdhi' => $Ttbsbtisdhi,
                        // 'Atphtisdbi2' => $Atphtisdbi2,
                        // 'Atphtisdhi2' => $Atphtisdhi2,
                        'Atphtisdbi' => $Atphtisdbi,
                        'Atphtisdhi' => $Atphtisdhi,
                        'hriatlsdbi' => $hriatlsdbi,
                        'hriatisdbi' => $hriatisdbi,
                        'jamatlsdbi' => $jamatlsdbi,
                        'jamatisdbi' => $jamatisdbi,
                        'tbsatlsdbi' => $tbsatlsdbi,
                        'tbsatisdbi' => $tbsatisdbi,
                        'tbsbtisdbi' => $tbsbtisdbi,
                      ];
                      array_push($data_ak_sd, array('tempat' => $region, 'hasil' => $Atphtisdhi));
                      array_push($data_ak_sb, array('tempat' => $region, 'hasil' => $Atphtisdbi));
                    }
                  }

                  $hasil_sd = 0;
                  foreach ($data_ak_sd as $v) {
                    if ($v['tempat'] == $region) {
                      $hasil_sd += $v['hasil'];
                    }
                  }
                  $hasil_sb = 0;
                  foreach ($data_ak_sb as $v) {
                    if ($v['tempat'] == $region) {
                      $hasil_sb += $v['hasil'];
                    }
                  }
                  $data[$key] += ['hasil_sd' => $hasil_sd];
                  $data[$key] += ['hasil_sb' => $hasil_sb];
                  $haritl_sdbi = $hriatlsdbi / $hrt;
                  $hariti_sdhi = $Thriatisdhi / $hrt;
                  $hariti_sdbi = $hriatisdbi / $hrt;

                  if ($tbsatlsdbi == 0 or $haritl_sdbi == 0 or $tpht == 0) {
                    $utlsdbi = 0;
                    $data[$key] += ['utlsdbi' => $utlsdbi];
                  } else {
                    $utlsdbi = ($tbsatlsdbi / (20 * $haritl_sdbi * $tpht)) * 100;
                    $data[$key] += ['utlsdbi' => $utlsdbi];
                  }
                  if ($Ttbsatisdhi == 0 or $hariti_sdhi == 0 or $tpht == 0) {
                    $utisdhi = 0;
                    $data[$key] += ['utisdhi' => $utisdhi];
                  } else {
                    $utisdhi = ($Ttbsatisdhi / (20 * $hariti_sdhi * $tpht)) * 100;
                    $data[$key] += ['utisdhi' => $utisdhi];
                  }
                  if ($tbsatisdbi == 0 or $hariti_sdbi == 0 or $tpht == 0) {
                    $utisdbi = 0;
                    $data[$key] += ['utisdbi' => $utisdbi];
                  } else {
                    $utisdbi = ($tbsatisdbi / (20 * $hariti_sdbi * $tpht)) * 100;
                    $data[$key] += ['utisdbi' => $utisdbi];
                  }


                  if ($tbsatisdbi == 0 or $tbsatlsdbi == 0) {
                    $g_tbsolah = 0;
                    $data[$key] += ['g_tbsolah' => $g_tbsolah];
                  } else {
                    $g_tbsolah = ($tbsatisdbi / $tbsatlsdbi) * 100;
                    $data[$key] += ['g_tbsolah' => $g_tbsolah];
                  }
                  if ($tbsatlsdhi == 0 or $tbsatisdhi == 0) {
                    $g_tbsolahsdhi = 0;
                    $data[$key] += ['g_tbsolahsdhi' => $g_tbsolahsdhi];
                  } else {
                    $g_tbsolahsdhi = ($tbsatisdhi / $tbsbtisdhi) * 100;
                    $data[$key] += ['g_tbsolahsdhi' => $g_tbsolahsdhi];
                  }
                  if ($tbsatisdbi == 0 or $tbsbtisdbi == 0) {
                    $g_tbsolahsdbi = 0;
                    $data[$key] += ['g_tbsolahsdbi' => $g_tbsolahsdbi];
                  } else {
                    $g_tbsolahsdbi = ($tbsatisdbi / $tbsbtisdbi) * 100;
                    $data[$key] += ['g_tbsolahsdbi' => $g_tbsolahsdbi];
                  }
                  //THROUGHPUT %
                  if ($Atphtlsdbi == 0 or $Atphtisdbi == 0) {
                    $g_tph1 = 0;
                    $data[$key] += ['g_tph1' => $g_tph1];
                  } else {
                    $g_tph1 = ($Atphtisdbi / $Atphtlsdbi) * 100;
                    $data[$key] += ['g_tph1' => $g_tph1];
                  }
                  if ($hriatisdhi == 0 or $tpht == 0) {
                    $g_tph2 = 0;
                    $data[$key] += ['g_tph2' => $g_tph2];
                  } else {
                    $g_tph2 = ($Atphtisdhi / $tpht) * 100;
                    $data[$key] += ['g_tph2' => $g_tph2];
                  }
                  if ($hriatisdbi == 0 or $tpht == 0) {
                    $g_tph3 = 0;
                    $data[$key] += ['g_tph3' => $g_tph3];
                  } else {
                    $g_tph3 = ($Atphtisdbi / $tpht) * 100;
                    $data[$key] += ['g_tph3' => $g_tph3];
                  }
                  //UTILITAS %
                  if ($utlsdbi == 0 or $utisdbi == 0) {
                    $g_utl1 = 0;
                    $data[$key] += ['g_utl1' => $g_utl1];
                  } else {
                    $g_utl1 = ($utlsdbi / $utisdbi) * 100;
                    $data[$key] += ['g_utl1' => $g_utl1];
                  }
                  if ($utisdhi == 0 or $tpha == 0) {
                    $g_utl2 = 0;
                    $data[$key] += ['g_utl2' => $g_utl2];
                  } else {
                    $g_utl2 = ($utisdhi / $tpha) * 100;
                    $data[$key] += ['g_utl2' => $g_utl2];
                  }
                  if ($utisdbi == 0 or $tpha == 0) {
                    $g_utl3 = 0;
                    $data[$key] += ['g_utl3' => $g_utl3];
                  } else {
                    $g_utl3 = ($utisdbi / $tpha) * 100;
                    $data[$key] += ['g_utl3' => $g_utl3];
                  }
                }


                foreach ($data as $key => $row) {
                  $style = strukturColor($key, $row['nama_region'], $pu, 'strong');
                  $bb = $style['bb'];
                  $tebal = $style['tebal'];
                ?>
                  <tr class="<?php echo $tebal ?>" style="border: 1px solid black">
                    <td class="td" style="position:sticky;left:0;z-index: 2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo uk($row['nama_region']); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['tpht'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['tpht'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['Ttbsatlsdhi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['Ttbsatlsdhi'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['tbsatlsdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['tbsatlsdbi'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['Ttbsatisdhi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['Ttbsatisdhi'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['tbsatisdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['tbsatisdbi'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['Ttbsbtisdhi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['Ttbsbtisdhi'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['tbsbtisdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['tbsbtisdbi'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['g_tbsolah']) ?>;color:<?php echo fn_font($row['g_tbsolah']) ?>">
                      <?php if ($row['g_tbsolah'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['g_tbsolah'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['g_tbsolahsdhi']) ?>;color:<?php echo fn_font($row['g_tbsolahsdhi']) ?>">
                      <?php if ($row['g_tbsolahsdhi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['g_tbsolahsdhi'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['g_tbsolahsdbi']) ?>;color:<?php echo fn_font($row['g_tbsolahsdbi']) ?>">
                      <?php if ($row['g_tbsolahsdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['g_tbsolahsdbi'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['Atphtlsdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['Atphtlsdbi'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['hasil_sd'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['hasil_sd'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['hasil_sb'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['hasil_sb'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['g_tph1']) ?>;color:<?php echo fn_font($row['g_tph1']) ?>">
                      <?php if ($row['g_tph1'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['g_tph1'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['g_tph2']) ?>;color:<?php echo fn_font($row['g_tph2']) ?>">
                      <?php if ($row['g_tph2'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['g_tph2'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['g_tph3']) ?>;color:<?php echo fn_font($row['g_tph3']) ?>">
                      <?php if ($row['g_tph3'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['g_tph3'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['utlsdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['utlsdbi'], 1);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['utisdhi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['utisdhi'], 1);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['utisdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['utisdbi'], 1);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['g_utl1']) ?>;color:<?php echo fn_font($row['g_utl1']) ?>">
                      <?php if ($row['g_utl1'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['g_utl1'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['g_utl2']) ?>;color:<?php echo fn_font($row['g_utl2']) ?>">
                      <?php if ($row['g_utl2'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['g_utl2'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['g_utl3']) ?>;color:<?php echo fn_font($row['g_utl3']) ?>">
                      <?php if ($row['g_utl3'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['g_utl3'], 0);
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
      // fixedHeader: {
      //   header: true,
      //   footer: true
      // }
    });
    //=================================================	
    var table = $('.content-table').DataTable({
      //scrollY: '70vh',
      //scrollCollapse: true,
      //scrollX: true,
      //bSort: false,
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