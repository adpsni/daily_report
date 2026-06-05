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
$pu0 = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE (nama_provinsi='$pu' or nama_region='$pu' or nama_unit='$pu') AND kelompok='Mill'");
if (mysqli_num_rows($pu0) == 0) {
  $pu = 'BGA';
} else {
  $pu = $pu;
}
if (isset($_GET['shw']) == '') {
  $shw = 'Tanggal';
} else {
  $shw = $_GET['shw'];
}

if (!isset($_GET['pi']) || $_GET['pi'] == '') {
  $pi = date('d-m-Y', strtotime('-1 days', $time_sekarang));
} else {
  $pi = $_GET['pi'];
}
if (!isset($_GET['pl']) || $_GET['pl'] == '') {
  $pl = date('d-m-Y', strtotime('-2 days', $time_sekarang));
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
if ($w0 <= 10) {
  $wa = 1;
  $wb = 10;
} else {
  $wa = 1;
  $wb = $w0;
}

$ril = $thn1 . '-' . $xb0 . '-' . $w0;
$jam_detail = array();
for ($ms = 1; $ms <= 14; $ms++) {
  if ($ms == 1) {
    $jama = 0;
    $jamb = 7;
  } elseif ($ms == 2) {
    $jama = 7;
    $jamb = 9;
  } elseif ($ms == 3) {
    $jama = 9;
    $jamb = 10;
  } elseif ($ms == 4) {
    $jama = 10;
    $jamb = 11;
  } elseif ($ms == 5) {
    $jama = 11;
    $jamb = 12;
  } elseif ($ms == 6) {
    $jama = 12;
    $jamb = 13;
  } elseif ($ms == 7) {
    $jama = 13;
    $jamb = 14;
  } elseif ($ms == 8) {
    $jama = 14;
    $jamb = 15;
  } elseif ($ms == 9) {
    $jama = 15;
    $jamb = 16;
  } elseif ($ms == 10) {
    $jama = 16;
    $jamb = 17;
  } elseif ($ms == 11) {
    $jama = 17;
    $jamb = 18;
  } elseif ($ms == 12) {
    $jama = 18;
    $jamb = 19;
  } elseif ($ms == 13) {
    $jama = 19;
    $jamb = 20;
  } elseif ($ms == 14) {
    $jama = 20;
    $jamb = 24;
  }

  array_push($jam_detail, array('jama' => "$jama", 'jamb' => "$jamb", "ril" => "$ril", 'shw' => $jama . '.01<br>' . $jamb . '.00'));
}
?>
<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="table-responsive">
            <table id="example" class="table-hover table-bordered" width="100%">
              <thead class="bg-primary">
                <tr class="text-white bg-primary" style="border: 1px solid black">
                  <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Unit</th>
                  <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center;" rowspan="2">TPH</th>
                  <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center;" rowspan="2">Ket</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="14">Penerimaan TBS Per Jam</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;color:white" colspan="2">Total Hi</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;color:white" colspan="2">Persen Jam<br>Pengiriman</th>
                <tr>
                  <?php
                  $n = 0;
                  foreach ($jam_detail as $key => $val) {
                    $n++;
                    if ($n > 12) {
                      $wn = 'red';
                    } else {
                      $wn = 'white';
                    }
                    echo '<th class="bg-primary" style="vertical-align:middle;color:' . $wn . ';text-align:center;">' . $val['shw'] . '</th>';
                  }
                  ?>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Ton</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Rit</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">00 sd 19</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">> 19</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $no = 0;
                $tgl = [];
                foreach ($jam_detail as $r) {
                  $tgl[] = ['jama' => $r['jama'], 'jamb' => $r['jamb'], 'ril' => $r['ril']];
                }
                $date = "(hour(dateout) >= '" . $jam_detail[0]['jama'] . "' AND hour(dateout) < '" . $jam_detail[13]['jamb'] . "' AND left(dateout, 10) = '" . $jam_detail[0]['ril'] . "')";

                $tahun_sekarang = date('Y');
                $data_reg = get_mill($pu);
                $rg = $data_reg['data_region'];
                $where = $data_reg['where'];
                $field = field('Mill');
                $field_harian = $field['hari'];
                $field_bulanan = $field['bulan'];
                $field_btech = $field['field_btech'];
                $field_mill_bgt = $field['field_mill_bgt'];

                $tahun_sekarang = date('Y');
                if ($pu == 'BGA') {
                  $get_mill_list = mysqli_query($conn, "SELECT $field_btech FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_btec b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND $date");
                } elseif (substr($pu, 0, 3) == 'REG') {
                  $get_mill_list = mysqli_query($conn, "SELECT $field_btech FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_btec b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND $date order by b.estate");
                }

                $tph = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Budget' AND b.id_detail='TPHT' ");

                // $tph = mysqli_query($conn, "SELECT * FROM db_mill_bgt WHERE tahun='$thn1' and id_detail='TPHT' ");
                $data2 = [];
                foreach ($rg as $key => $tp) {
                  $data2[$key] = ['unit' => $tp['nama_region']];
                  $unt = $tp['nama_region'];
                  $ton_intn_sd = 0;
                  $rit_intn_sd = 0;
                  $prsn1 = 0;
                  $prsn2 = 0;
                  $xx1 = 0;
                  $xx2 = 0;
                  foreach ($tgl as $kunci => $r) {

                    $hasil = get_btec_estate_mill_v2($r['ril'], $r['jama'], $r['jamb'], $get_mill_list, $tp['nama_region']);
                    $hrint = $hasil['ton_intn'];
                    $rtint = $hasil['rit_intn'];

                    $ton_intn_sd += $hasil['ton_intn'];  // * 1000;
                    $rit_intn_sd += $hasil['rit_intn'];
                    $prsn1 +=  $hasil['p1']; // * 1000;
                    $prsn2 +=  $hasil['p2'];

                    $persen1 = bagi_kali_2v_100($prsn1, $ton_intn_sd);
                    $persen2 = bagi_kali_2v_100($prsn2, $ton_intn_sd);

                    // $data[$key]['ton1'] = $prsn1;
                    // $data[$key]['ton2'] = $prsn2;
                    $data2[$key]['persen1'] = number_format($persen1);
                    $data2[$key]['persen2'] = number_format($persen2);
                    $data2[$key]['ton_intn_sd'] = $ton_intn_sd;
                    $data2[$key]['rit_intn_sd'] = $rit_intn_sd;
                    $data2[$key]['detail'][$kunci]['hrint'] = $hrint;
                    $data2[$key]['detail'][$kunci]['rtint'] = $rtint;
                  }
                  $tpha = get_sum_bgt_mill($tph, $tp['nama_region']);

                  $data2[$key]['tpha'] = $tpha;

                  $style = strukturColor($key, $tp['nama_region'], $pu, 'bold');
                  $bb = $style['bb'];
                  $tebal = $style['tebal'];
                  $data2[$key]['bgr'] = $bb;
                  $data2[$key]['bold'] = $tebal;
                }

                // LIST PILIHAN REGION
                $list_data = array();
                while ($r = mysqli_fetch_array($get_mill_list)) {
                  if ($r['id_region'] == $pu) {
                    if (substr($r['dateout'], 11, 2) == 00) {
                      $dateout = date('Y-m-d ', strtotime($r['dateout'])) . '24:' . date('i:s', strtotime($r['dateout']));
                    } else {
                      $dateout = $r['dateout'];
                    }
                    array_push($list_data, array(
                      'dateout' => $dateout,
                      'mill' => $r['mill'],
                      'estate' => $r['estate'],
                      'id_area' => $r['id_area'],
                    ));
                  }
                }

                $group = [];
                foreach ($list_data as $key => $item) {
                  $id_area = $item['id_area'];
                  $mill = $item['mill'];
                  $estate = substr($item['estate'], 0, 4);

                  if (!isset($group[$mill])) {
                    $group[$mill] = ['mill' => $mill, 'data_estate' => []];
                  }

                  if (!isset($group[$mill]['data_estate'][$estate])) {
                    $group[$mill]['data_estate'][$estate] = ['estate' => $estate];
                  }
                }


                $data = [];
                foreach ($group as $key => $row) {
                  $data[$key] = ['mill' => $row['mill']];
                  $mill = $row['mill'];

                  $ton_intn_sd = 0;
                  $rit_intn_sd = 0;
                  $prsn1 = 0;
                  $prsn2 = 0;
                  $xx1 = 0;
                  $xx2 = 0;
                  foreach ($tgl as $kunci => $r) {
                    $hasil = get_btec_estate_mill_v2($r['ril'], $r['jama'], $r['jamb'], $get_mill_list, $mill);
                    $hrint = $hasil['ton_intn'];
                    $rtint = $hasil['rit_intn'];

                    $ton_intn_sd += $hasil['ton_intn'];  // * 1000;
                    $rit_intn_sd += $hasil['rit_intn'];
                    $prsn1 +=  $hasil['p1']; // * 1000;
                    $prsn2 +=  $hasil['p2'];

                    $persen1 = bagi_kali_2v_100($prsn1, $ton_intn_sd);
                    $persen2 = bagi_kali_2v_100($prsn2, $ton_intn_sd);

                    $data[$key]['persen1'] = number_format($persen1);
                    $data[$key]['persen2'] = number_format($persen2);
                    $data[$key]['ton_intn_sd'] = $ton_intn_sd;
                    $data[$key]['rit_intn_sd'] = $rit_intn_sd;
                    $data[$key]['detail'][$kunci]['hrint'] = $hrint;
                    $data[$key]['detail'][$kunci]['rtint'] = $rtint;
                  }

                  $tpha = get_sum_bgt_mill($tph, $row['mill']);
                  $data[$key]['tpha'] = $tpha;


                  foreach ($row['data_estate'] as $a => $r) {
                    $data[$key]['data_estate'][$a]['estate'] = $r['estate'];
                    $estate = $r['estate'];

                    $ton_intn_sd = 0;
                    $rit_intn_sd = 0;
                    $prsn1 = 0;
                    $prsn2 = 0;
                    $xx1 = 0;
                    $xx2 = 0;
                    foreach ($tgl as $kunci => $r) {
                      $hasil = get_btec_estate_mill_v2($r['ril'], $r['jama'], $r['jamb'], $get_mill_list, $mill);
                      $hrint = $hasil['ton_intn'];
                      $rtint = $hasil['rit_intn'];

                      $ton_intn_sd += $hasil['ton_intn'];  // * 1000;
                      $rit_intn_sd += $hasil['rit_intn'];
                      $prsn1 +=  $hasil['p1']; // * 1000;
                      $prsn2 +=  $hasil['p2'];

                      $persen1 = bagi_kali_2v_100($prsn1, $ton_intn_sd);
                      $persen2 = bagi_kali_2v_100($prsn2, $ton_intn_sd);
                      $data[$key]['data_estate'][$a]['persen1'] = number_format($persen1);
                      $data[$key]['data_estate'][$a]['persen2'] = number_format($persen2);
                      $data[$key]['data_estate'][$a]['ton_intn_sd'] = $ton_intn_sd;
                      $data[$key]['data_estate'][$a]['rit_intn_sd'] = $rit_intn_sd;
                      $data[$key]['data_estate'][$a]['detail'][$kunci]['hrint'] = $hrint;
                      $data[$key]['data_estate'][$a]['detail'][$kunci]['rtint'] = $rtint;
                    }
                  }
                }

                // function calculate_sum_detail($mill_data) {
                //   $sum_detail = 0;                  
                //   foreach ($mill_data['detail'] as $detail) {
                //       $sum_detail += $detail['hrint'];
                //   }                  
                //   return $sum_detail;
                // }                
                // echo calculate_sum_detail($data);


                if ($pu == 'BGA') {
                  foreach ($data2 as $key => $row) { ?>
                    <tr style="border: 1px solid black;">
                      <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center; background-color:<?= $row['bgr'] ?>;font-weight:<?= $row['bold'] ?>"><?= uk($row['unit']) ?></td>
                      <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center; background-color:<?= $row['bgr'] ?>;font-weight:<?= $row['bold'] ?>">
                        <?php
                        if ($row['tpha'] == '') {
                          echo '';
                        } else {
                          echo number_format($row['tpha'], 0, ',', '.');
                        }
                        ?></td>
                      <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?= $row['bgr'] ?>;font-weight:<?= $row['bold'] ?>">Ton</td>
                      <?php $n = 0;
                      foreach ($row['detail'] as $y) {
                        $n++;
                        if ($n > 12) {
                          $wn = 'red';
                        } else {
                          $wn = 'black';
                        } ?>
                        <td class="td" style="vertical-align:middle;text-align:right;color:<?php echo $wn ?>;background-color:<?= $row['bgr'] ?>;font-weight:<?= $row['bold'] ?>">
                          <?php if ($y['hrint'] == 0) {
                            echo '';
                          } else {
                            echo number_format($y['hrint'], 0, ',', '.');
                          } ?></td>
                      <?php
                      } ?>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $row['bgr'] ?>;font-weight:<?= $row['bld'] ?>;font-weight:bold">
                        <?php if ($row['ton_intn_sd'] == 0) {
                          echo '';
                        } else {
                          echo number_format($row['ton_intn_sd'], 0, ',', '.');
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $row['bgr'] ?>;font-weight:<?= $row['bold'] ?>">
                        <?php if ($row['rit_intn_sd'] == 0) {
                          echo '';
                        } else {
                          echo number_format($row['rit_intn_sd'], 0, ',', '.');
                        } ?></td>

                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $row['bgr'] ?>;font-weight:<?= $row['bold'] ?>">
                        <?php echo $row['persen1']; ?></td>

                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $row['bgr'] ?>;font-weight:<?= $row['bold'] ?>">
                        <?php echo $row['persen2']; ?></td>
                    </tr>
                  <?php
                  }
                } else {
                  $stpha = 0;
                  foreach ($data as $key => $row) {
                    $stpha += $row['tpha'];
                  }
                  ?>
                  <tr style="border: 1px solid black">
                    <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center; background-color:aquamarine"><?= uk($pu) ?></td>
                    <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center; background-color:aquamarine"><?php echo $stpha ?></td>
                    <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:aquamarine">Ton</td>
                    <?php
                    $dtl = array();
                    $hasil_ton = $hasil_rit = $sum1 = $sum2 = 0;
                    foreach ($data as $key => $row) {
                      $ston = $srit = 0;
                      $n = 0;
                      foreach ($row['detail'] as $key2 => $y) {
                        $n++;

                        $ston += $y['hrint'];
                        $srit += $y['rtint'];
                        if ($n > 12) {
                          $sum2 += $y['hrint'];
                        }
                        if ($n <= 12) {
                          $sum1 += $y['hrint'];
                        }
                        array_push($dtl, array($n => $y['hrint']));
                      }

                      $hasil_ton += $ston;
                      $hasil_rit += $srit;
                    }
                    if ($hasil_ton == 0 || $sum1 == 0) {
                      $per1 = 0;
                    } else {
                      $per1 = ($sum1 / $hasil_ton) * 100;
                    }
                    if ($hasil_ton == 0 || $sum2 == 0) {
                      $per2 = 0;
                    } else {
                      $per2 = ($sum2 / $hasil_ton) * 100;
                    }

                    for ($u = 1; $u <= 14; $u++) {
                      $sum = array_sum(array_column($dtl, $u));
                    ?>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:aquamarine"><?php echo number_format($sum) ?></td>
                    <?php $sum = 0;
                    } ?>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:aquamarine;font-weight:bold"><?php echo number_format($hasil_ton) ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:aquamarine"><?php echo number_format($hasil_rit) ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:aquamarine"><?php echo number_format($per1) ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:aquamarine"><?php echo number_format($per2) ?></td>
                  </tr>

                  <?php
                  foreach ($data as $key => $row) { ?>
                    <tr style="border: 1px solid black">
                      <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center; background-color:beige"><?= uk($row['mill']) ?></td>
                      <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center; background-color:beige">
                        <?php
                        if ($row['tpha'] == '') {
                          echo '';
                        } else {
                          echo number_format($row['tpha'], 0, ',', '.');
                        }
                        ?></td>
                      <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:beige">Ton</td>
                      <?php $n = 0;
                      foreach ($row['detail'] as $y) {
                        $n++;
                        if ($n > 12) {
                          $wn = 'red';
                        } else {
                          $wn = 'black';
                        } ?>
                        <td class="td" style="vertical-align:middle;text-align:right;color:<?php echo $wn ?>;background-color:beige">
                          <?php if ($y['hrint'] == 0) {
                            echo '';
                          } else {
                            echo number_format($y['hrint'], 0, ',', '.');
                          } ?></td>
                      <?php
                      } ?>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:beige;font-weight:bold">
                        <?php if ($row['ton_intn_sd'] == 0) {
                          echo '';
                        } else {
                          echo number_format($row['ton_intn_sd'], 0, ',', '.');
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:beige">
                        <?php if ($row['rit_intn_sd'] == 0) {
                          echo '';
                        } else {
                          echo number_format($row['rit_intn_sd'], 0, ',', '.');
                        } ?></td>

                      <td class="td" style="vertical-align:middle;text-align:right;background-color:beige">
                        <?php echo $row['persen1']; ?></td>

                      <td class="td" style="vertical-align:middle;text-align:right;background-color:beige">
                        <?php echo $row['persen2']; ?></td>
                    </tr>


                    <?php
                    foreach ($row['data_estate'] as $r) { ?>
                      <tr style="border: 1px solid black">
                        <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center; background-color:<?php echo $bb ?>"><?= uk($r['estate']) ?></td>
                        <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center; "></td>

                        <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">Ton</td>
                        <?php $n = 0;
                        foreach ($r['detail'] as $y) {
                          $n++;
                          if ($n > 12) {
                            $wn = 'red';
                          } else {
                            $wn = 'black';
                          } ?>
                          <td class="td" style="vertical-align:middle;text-align:right;color:<?php echo $wn ?>;background-color:<?php echo $bb ?>">
                            <?php if ($y['hrint'] == 0) {
                              echo '';
                            } else {
                              echo number_format($y['hrint'], 0, ',', '.');
                            } ?></td>
                        <?php
                        } ?>
                        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;font-weight:bold">
                          <?php if ($r['ton_intn_sd'] == 0) {
                            echo '';
                          } else {
                            echo number_format($r['ton_intn_sd'], 0, ',', '.');
                          } ?></td>
                        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                          <?php if ($r['rit_intn_sd'] == 0) {
                            echo '';
                          } else {
                            echo number_format($r['rit_intn_sd'], 0, ',', '.');
                          } ?></td>

                        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                          <?php echo $r['persen1']; ?></td>

                        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                          <?php echo $r['persen2']; ?></td>
                      </tr>

                <?php
                    }
                  }
                }
                ?>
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
      "iDisplayLength": -1,
      "processing": true,
      bSort: false,
      fixedColumns: true,
      fixedColumns: {
        left: 3
      },
    });
  });
</script>