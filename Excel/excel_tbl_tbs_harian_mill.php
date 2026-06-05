
<?php
include '../data/conn.php'; 
include '../data/comp_ip.php'; 
include '../data/fungsi.php';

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
if ($pi == '') {
  $pi = date('d-m-Y', strtotime('-1 days', $time_sekarang));
} else {
  $pi = date('d-m-Y', strtotime($pi));
}
if ($pl == '') {
  $pl = date('d-m-Y', strtotime('-2 days', $time_sekarang));
} else {
  $pl = date('d-m-Y', strtotime($pl));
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

  array_push($jam_detail, array('jama' => $jama, 'jamb' => $jamb, "ril" => $ril, 'shw' => $jama . '.01<br>' . $jamb . '.00'));
}


header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=TBS Per Mill.xls");
?>
<h1>Laporan Penerimaan TBS Internal Harian per Jam (Ton)</h1>             
Periode : <?php echo date('d-m-Y', strtotime($ril)); ?>
                                                                                                               
<table cellpadding="0" cellspacing="0" border="1" class="display" id="example">
<thead class="bg-primary">
                  <tr class="text-white bg-primary" style="border: 1px solid black; background: green">
                    <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Unit</th>
                    <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center;" rowspan="2">TPH</th>
                    <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center;" rowspan="2">Ket</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="14">Penerimaan TBS Per Jam</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;color:white" colspan="2">Total Hi</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;color:white" colspan="2">Persen Jam<br>Pengiriman</th>
                  <tr style="border: 1px solid black; background: green">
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

                    $date = "(hour(dateout) >= '" . $jam_detail[0]['jama'] . "' AND hour(dateout) < '" . $jam_detail[0]['jamb'] . "' AND left(dateout, 10) = '" . $jam_detail[0]['ril'] . "')
                      OR (hour(dateout) >= '" . $jam_detail[1]['jama'] . "' AND hour(dateout) < '" . $jam_detail[1]['jamb'] . "' AND left(dateout, 10) = '" . $jam_detail[1]['ril'] . "')
                      OR (hour(dateout) >= '" . $jam_detail[2]['jama'] . "' AND hour(dateout) < '" . $jam_detail[2]['jamb'] . "' AND left(dateout, 10) = '" . $jam_detail[2]['ril'] . "')
                      OR (hour(dateout) >= '" . $jam_detail[3]['jama'] . "' AND hour(dateout) < '" . $jam_detail[3]['jamb'] . "' AND left(dateout, 10) = '" . $jam_detail[3]['ril'] . "')
                      OR (hour(dateout) >= '" . $jam_detail[4]['jama'] . "' AND hour(dateout) < '" . $jam_detail[4]['jamb'] . "' AND left(dateout, 10) = '" . $jam_detail[4]['ril'] . "')
                      OR (hour(dateout) >= '" . $jam_detail[5]['jama'] . "' AND hour(dateout) < '" . $jam_detail[5]['jamb'] . "' AND left(dateout, 10) = '" . $jam_detail[5]['ril'] . "')
                      OR (hour(dateout) >= '" . $jam_detail[6]['jama'] . "' AND hour(dateout) < '" . $jam_detail[6]['jamb'] . "' AND left(dateout, 10) = '" . $jam_detail[6]['ril'] . "')
                      OR (hour(dateout) >= '" . $jam_detail[7]['jama'] . "' AND hour(dateout) < '" . $jam_detail[7]['jamb'] . "' AND left(dateout, 10) = '" . $jam_detail[7]['ril'] . "')
                      OR (hour(dateout) >= '" . $jam_detail[8]['jama'] . "' AND hour(dateout) < '" . $jam_detail[8]['jamb'] . "' AND left(dateout, 10) = '" . $jam_detail[8]['ril'] . "')
                      OR (hour(dateout) >= '" . $jam_detail[9]['jama'] . "' AND hour(dateout) < '" . $jam_detail[9]['jamb'] . "' AND left(dateout, 10) = '" . $jam_detail[9]['ril'] . "')
                      OR (hour(dateout) >= '" . $jam_detail[10]['jama'] . "' AND hour(dateout) < '" . $jam_detail[10]['jamb'] . "' AND left(dateout, 10) = '" . $jam_detail[10]['ril'] . "')
                      OR (hour(dateout) >= '" . $jam_detail[11]['jama'] . "' AND hour(dateout) < '" . $jam_detail[11]['jamb'] . "' AND left(dateout, 10) = '" . $jam_detail[11]['ril'] . "')
                      OR (hour(dateout) >= '" . $jam_detail[12]['jama'] . "' AND hour(dateout) < '" . $jam_detail[12]['jamb'] . "' AND left(dateout, 10) = '" . $jam_detail[12]['ril'] . "')
                      OR (hour(dateout) >= '" . $jam_detail[13]['jama'] . "' AND hour(dateout) < '" . $jam_detail[13]['jamb'] . "' AND left(dateout, 10) = '" . $jam_detail[13]['ril'] . "') ";
                  }

                  //if (isset($_GET['submit'])) {
                    if ($pu == 'BGA') {
                      $rg = mysqli_query($conn, "SELECT nama_region FROM db_region where em='BGA' or em='MILL'  order by rg ");
                      $get_mill_list = mysqli_query($conn, "SELECT * FROM db_produksi_btec WHERE $date ");
                      $tph = mysqli_query($conn, "SELECT * FROM db_mill_bgt WHERE tahun='$thn1' and id_detail='TPHT' ");
                    } elseif (substr($pu, 0, 3) == 'REG') {
                      $get_pu = " id_region='$pu' order by id_area";
                      $get_mill_list = mysqli_query($conn, "SELECT * FROM db_produksi_btec WHERE $date order by id_area");
                      $tph = mysqli_query($conn, "SELECT * FROM db_mill_bgt WHERE tahun='$thn1' and id_detail='TPHT' ");
                    } 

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
                        $p1 = 0;
                        $p2 = 0;
                        $y1 = 0;
                        $y2 = 0;
                        $hrint = 0;
                        $rtint = 0;
                        $ton_intn = 0;
                        $rit_intn = 0;
                        $long = $get_mill_list->num_rows - 1;
                        foreach($get_mill_list as $k => $val){
                          if ((date('G', strtotime($val['dateout'])) >= $r['jama'] && 
                          date('G', strtotime($val['dateout'])) < $r['jamb']) && 
                          substr($val['dateout'], 0, 10) == $r['ril']) {
                            if ($unt == 'BGA' && ($val['id_lokasi'] == 'KALTENG' || $val['id_lokasi'] == 'KALBAR' || $val['id_lokasi'] == 'RIAU')) {
                              $ton_intn += (float) $val['netto'];
                              $rit_intn += 1;
                              if (substr($val['dateout'], 11, 2) < 19) {
                                $p1 += (float) $val['netto'];
                                $y1 += 1;
                              } else {
                                $p2 += (float) $val['netto'];
                                $y2 += 1;
                              }
                            } elseif ($val['id_lokasi'] == $unt) {
                              $ton_intn += (float) $val['netto'];
                              $rit_intn += 1;
                              if (substr($val['dateout'], 11, 2) < 19) {
                                $p1 += (float) $val['netto'];
                                $y1 += 1;
                              } else {
                                $p2 += (float) $val['netto'];
                                $y2 += 1;
                              }
                            } elseif ($val['id_region'] == $unt) {
                              $ton_intn += (float) $val['netto'];
                              $rit_intn += 1;
                              if (substr($val['dateout'], 11, 2) < 19) {
                                $p1 += (float) $val['netto'];
                                $y1 += 1;
                              } else {
                                $p2 += (float) $val['netto'];
                                $y2 += 1;
                              }
                            } elseif ($val['id_area'] == $unt) {
                              $ton_intn += (float) $val['netto'];
                              $rit_intn += 1;
                              if (substr($val['dateout'], 11, 2) < 19) {
                                $p1 += (float) $val['netto'];
                                $y1 += 1;
                              } else {
                                $p2 += (float) $val['netto'];
                                $y2 += 1;
                              }
                            } elseif (substr($val['estate'], 0, 4) === $unt) {
                              $ton_intn += (float) $val['netto'];
                              $rit_intn += 1;
                              if (substr($val['dateout'], 11, 2) < 19) {
                                $p1 += (float) $val['netto'];
                                $y1 += 1;
                              } else {
                                $p2 += (float) $val['netto'];
                                $y2 += 1;
                              }
                            } elseif ($val['estate'] === $unt) {
                              $ton_intn += (float) $val['netto'];
                              $rit_intn += 1;
                              if (substr($val['dateout'], 11, 2) < 19) {
                                $p1 += (float) $val['netto'];
                                $y1 += 1;
                              } else {
                                $p2 += (float) $val['netto'];
                                $y2 += 1;
                              }
                            } elseif ($val['mill'] === $unt) {
                              $ton_intn += (float) $val['netto'];
                              $rit_intn += 1;
                              if (substr($val['dateout'], 11, 2) < 19) {
                                $p1 += (float) $val['netto'];
                                $y1 += 1;
                              } else {
                                $p2 += (float) $val['netto'];
                                $y2 += 1;
                              }
                            }
                          }
                          if ($k === $long) {
                            $hrint = $ton_intn; // * 1000;
                            $rtint = $rit_intn;

                            $ton_intn_sd += $ton_intn; // * 1000;
                            $rit_intn_sd += $rit_intn;

                            $prsn1 += $p1; // * 1000;
                            $prsn2 += $p2; // * 1000;
                            $xx1 += $y1;
                            $xx2 += $y2;

                            if ($prsn1 == 0 || $ton_intn_sd == 0) {
                              $persen1 = '';
                            } else {
                              $persen1 = number_format(($prsn1 / $ton_intn_sd) * 100);
                            }
                            if ($prsn2 == 0 || $ton_intn_sd == 0) {
                              $persen2 = '';
                            } else {
                              $persen2 = number_format(($prsn2 / $ton_intn_sd) * 100);
                            }

                            $data2[$key]['persen1'] = $persen1;
                            $data2[$key]['persen2'] = $persen2;
                            $data2[$key]['ton_intn_sd'] = $ton_intn_sd;
                            $data2[$key]['rit_intn_sd'] = $rit_intn_sd;
                            $data2[$key]['detail'][$kunci]['hrint'] = $hrint;
                            $data2[$key]['detail'][$kunci]['rtint'] = $rtint;
                          }
                        }
                      }
                      foreach ($tph as $rw) {
                        if ($rw['mill'] == $tp['nama_region']) {
                          $tpha = $rw['budget'];
                          break;
                        } else {
                          $tpha = '';
                        }
                      }
                      $data2[$key]['tpha'] = $tpha;
                      if ($key == 0) {
                          $bb = '#96CBCB';
                          $tebal = 'strong';
                        } elseif ($pu == 'BGA' and ($tp['nama_region'] == 'KALTENG' or $tp['nama_region'] == 'KALBAR' or $tp['nama_region'] == 'RIAU')) {
                          $bb = '#CFF';
                          $tebal = 'strong';
                        } elseif (substr($tp['nama_region'], 0, 4) == 'Area' and ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU' or substr($pu, 0, 3) == 'REG')) {
                          $bb = '#FFC';
                          $tebal = 'strong';
                        } elseif (substr($tp['nama_region'], 0, 3) == 'REG' and ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU' or substr($pu, 0, 3) == 'REG')) {
                          $bb = '#CFF';
                          $tebal = 'strong';
                        } elseif (substr($tp['nama_region'], 0, 3) == 'REG' and substr($pu, 0, 3) == 'BGA') {
                          $bb = '#FFC';
                          $tebal = 'strong';
                        } elseif (substr($tp['nama_region'], 0, 2) == 'Ar' and substr($pu, 0, 4) == 'Area') {
                          $bb = '#FFC';
                          $tebal = 'strong';
                          $bold = 'bold';
                        } elseif (strlen($tp['nama_region']) == 4 and substr($pu, 0, 4) == 'Area') {
                          $bb = '#FFC';
                          $tebal = 'strong';
                        } else {
                          $bb = '#FFF';
                          $tebal = '';
                        }
                        $data2[$key]['bgr'] = $bb;
                        $data2[$key]['bld'] = $tebal;
                    }

                    // LIST PILIHAN REGION
                    $list_data = array();
                    while ($r = mysqli_fetch_array($get_mill_list)) {
                      if($r['id_region']==$pu){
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
                  //}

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
                        $p1 = 0;
                        $p2 = 0;
                        $y1 = 0;
                        $y2 = 0;
                        $hrint = 0;
                        $rtint = 0;
                        $ton_intn = 0;
                        $rit_intn = 0;
                        $long = $get_mill_list->num_rows - 1;
                        foreach ($get_mill_list as $k => $val) {
                          if ((date('G', strtotime($val['dateout'])) >= $r['jama'] && date('G', strtotime($val['dateout'])) < $r['jamb']) &&
                            substr($val['dateout'], 0, 10) == $r['ril']) {
                            if ($mill == 'BGA' && ($val['id_lokasi'] == 'KALTENG' || $val['id_lokasi'] == 'KALBAR' || $val['id_lokasi'] == 'RIAU')) {
                              $ton_intn += (float) $val['netto'];
                              $rit_intn += 1;
                              if (substr($val['dateout'], 11, 2) < 19) {
                                $p1 += (float) $val['netto'];
                                $y1 += 1;
                              } else {
                                $p2 += (float) $val['netto'];
                                $y2 += 1;
                              }
                            } elseif ($val['id_lokasi'] == $mill) {
                              $ton_intn += (float) $val['netto'];
                              $rit_intn += 1;
                              if (substr($val['dateout'], 11, 2) < 19) {
                                $p1 += (float) $val['netto'];
                                $y1 += 1;
                              } else {
                                $p2 += (float) $val['netto'];
                                $y2 += 1;
                              }
                            } elseif ($val['id_region'] == $mill) {
                              $ton_intn += (float) $val['netto'];
                              $rit_intn += 1;
                              if (substr($val['dateout'], 11, 2) < 19) {
                                $p1 += (float) $val['netto'];
                                $y1 += 1;
                              } else {
                                $p2 += (float) $val['netto'];
                                $y2 += 1;
                              }
                            } elseif ($val['id_area'] == $mill) {
                              $ton_intn += (float) $val['netto'];
                              $rit_intn += 1;
                              if (substr($val['dateout'], 11, 2) < 19) {
                                $p1 += (float) $val['netto'];
                                $y1 += 1;
                              } else {
                                $p2 += (float) $val['netto'];
                                $y2 += 1;
                              }
                            } elseif (substr($val['estate'], 0, 4) === $mill) {
                              $ton_intn += (float) $val['netto'];
                              $rit_intn += 1;
                              if (substr($val['dateout'], 11, 2) < 19) {
                                $p1 += (float) $val['netto'];
                                $y1 += 1;
                              } else {
                                $p2 += (float) $val['netto'];
                                $y2 += 1;
                              }
                            } elseif ($val['estate'] === $mill) {
                              $ton_intn += (float) $val['netto'];
                              $rit_intn += 1;
                              if (substr($val['dateout'], 11, 2) < 19) {
                                $p1 += (float) $val['netto'];
                                $y1 += 1;
                              } else {
                                $p2 += (float) $val['netto'];
                                $y2 += 1;
                              }
                            } elseif ($val['mill'] === $mill) {
                              $ton_intn += (float) $val['netto'];
                              $rit_intn += 1;
                              if (substr($val['dateout'], 11, 2) < 19) {
                                $p1 += (float) $val['netto'];
                                $y1 += 1;
                              } else {
                                $p2 += (float) $val['netto'];
                                $y2 += 1;
                              }
                            }
                          }

                          if ($k === $long) {

                            $hrint = $ton_intn; // * 1000;
                            $rtint = $rit_intn;

                            $ton_intn_sd += $ton_intn; // * 1000;
                            $rit_intn_sd += $rit_intn;

                            $prsn1 += $p1; // * 1000;
                            $prsn2 += $p2; // * 1000;
                            $xx1 += $y1;
                            $xx2 += $y2;

                            if ($prsn1 == 0 || $ton_intn_sd == 0) {
                              $persen1 = '';
                            } else {
                              $persen1 = number_format(($prsn1 / $ton_intn_sd) * 100);
                            }
                            if ($prsn2 == 0 || $ton_intn_sd == 0) {
                              $persen2 = '';
                            } else {
                              $persen2 = number_format(($prsn2 / $ton_intn_sd) * 100);
                            }

                            $data[$key]['persen1'] = $persen1;
                            $data[$key]['persen2'] = $persen2;
                            $data[$key]['ton_intn_sd'] = $ton_intn_sd;
                            $data[$key]['rit_intn_sd'] = $rit_intn_sd;
                            $data[$key]['detail'][$kunci]['hrint'] = $hrint;
                            $data[$key]['detail'][$kunci]['rtint'] = $rtint;
                          }
                        }
                      }


                      foreach ($tph as $rw) {
                        if ($rw['mill'] == $row['mill']) {
                          $tpha = $rw['budget'];
                          break;
                        } else {
                          $tpha = '';
                        }
                      }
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
                          $p1 = 0;
                          $p2 = 0;
                          $y1 = 0;
                          $y2 = 0;
                          $hrint = 0;
                          $rtint = 0;
                          $ton_intn = 0;
                          $rit_intn = 0;
                          $long = $get_mill_list->num_rows - 1;
                          foreach ($get_mill_list as $k => $val) {
                            if ((date('G', strtotime($val['dateout'])) >= $r['jama'] && date('G', strtotime($val['dateout'])) < $r['jamb']) && substr($val['dateout'], 0, 10) == $r['ril']) {
                              if ($estate == 'BGA' && ($val['id_lokasi'] == 'KALTENG' || $val['id_lokasi'] == 'KALBAR' || $val['id_lokasi'] == 'RIAU')) {
                                $ton_intn += (float) $val['netto'];
                                $rit_intn += 1;
                                if (substr($val['dateout'], 11, 2) < 19) {
                                  $p1 += (float) $val['netto'];
                                  $y1 += 1;
                                } else {
                                  $p2 += (float) $val['netto'];
                                  $y2 += 1;
                                }
                              } elseif ($val['id_lokasi'] == $estate) {
                                $ton_intn += (float) $val['netto'];
                                $rit_intn += 1;
                              } elseif ($val['id_region'] == $estate) {
                                $ton_intn += (float) $val['netto'];
                                $rit_intn += 1;
                                if (substr($val['dateout'], 11, 2) < 19) {
                                  $p1 += (float) $val['netto'];
                                  $y1 += 1;
                                } else {
                                  $p2 += (float) $val['netto'];
                                  $y2 += 1;
                                }
                              } elseif ($val['id_area'] == $estate) {
                                $ton_intn += (float) $val['netto'];
                                $rit_intn += 1;
                              } elseif (substr($val['estate'], 0, 4) === $estate) {
                                $ton_intn += (float) $val['netto'];
                                $rit_intn += 1;
                                if (substr($val['dateout'], 11, 2) < 19) {
                                  $p1 += (float) $val['netto'];
                                  $y1 += 1;
                                } else {
                                  $p2 += (float) $val['netto'];
                                  $y2 += 1;
                                }
                              } elseif ($val['estate'] === $estate) {
                                $ton_intn += (float) $val['netto'];
                                $rit_intn += 1;
                                if (substr($val['dateout'], 11, 2) < 19) {
                                  $p1 += (float) $val['netto'];
                                  $y1 += 1;
                                } else {
                                  $p2 += (float) $val['netto'];
                                  $y2 += 1;
                                }
                              } elseif ($val['mill'] === $estate) {
                                $ton_intn += (float) $val['netto'];
                                $rit_intn += 1;
                                if (substr($val['dateout'], 11, 2) < 19) {
                                  $p1 += (float) $val['netto'];
                                  $y1 += 1;
                                } else {
                                  $p2 += (float) $val['netto'];
                                  $y2 += 1;
                                }
                              }
                            }
                            if ($k === $long) {
                              $hrint = $ton_intn; // * 1000;
                              $rtint = $rit_intn;
                              $ton_intn_sd += $ton_intn; // * 1000;
                              $rit_intn_sd += $rit_intn;
                              $prsn1 += $p1; // * 1000;
                              $prsn2 += $p2; // * 1000;
                              $xx1 += $y1;
                              $xx2 += $y2;

                              if ($prsn1 == 0 || $ton_intn_sd == 0) {
                                $persen1 = '';
                              } else {
                                $persen1 = number_format(($prsn1 / $ton_intn_sd) * 100);
                              }
                              if ($prsn2 == 0 || $ton_intn_sd == 0) {
                                $persen2 = '';
                              } else {
                                $persen2 = number_format(($prsn2 / $ton_intn_sd) * 100);
                              }
                              $data[$key]['data_estate'][$a]['persen1'] = $persen1;
                              $data[$key]['data_estate'][$a]['persen2'] = $persen2;
                              $data[$key]['data_estate'][$a]['ton_intn_sd'] = $ton_intn_sd;
                              $data[$key]['data_estate'][$a]['rit_intn_sd'] = $rit_intn_sd;
                              $data[$key]['data_estate'][$a]['detail'][$kunci]['hrint'] = $hrint;
                              $data[$key]['data_estate'][$a]['detail'][$kunci]['rtint'] = $rtint;
                            }
                          }
                        }
                      }
                    } 


                  if($pu == 'BGA'){
                    foreach ($data2 as $key => $row) {?>
                      <tr style="border: 1px solid black">
                        <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center; background-color:<?php echo $row['bgr'] ?>"><?= uk($row['unit']) ?></td>
                        <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center; background-color:<?php echo $row['bgr'] ?>">
                          <?php
                          if ($row['tpha'] == '') {
                            echo '';
                          } else {
                            echo $row['tpha'];
                          }
                          ?></td>
                        <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $row['bgr'] ?>">Ton</td>
                        <?php $n = 0;
                        foreach ($row['detail'] as $y) {
                          $n++;
                          if ($n > 12) {
                            $wn = 'red';
                          } else {
                            $wn = 'black';
                          } ?>
                          <td class="td" style="vertical-align:middle;text-align:right;color:<?php echo $wn ?>;background-color:<?php echo $row['bgr'] ?>">
                            <?php if ($y['hrint'] == 0) {
                              echo '';
                            } else {
                              echo $y['hrint'];
                            } ?></td>
                          <?php 
                        } ?>
                        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $row['bgr'] ?>;font-weight:bold">
                          <?php if ($row['ton_intn_sd'] == 0) {
                            echo '';
                          } else {
                            echo $row['ton_intn_sd'];
                          } ?></td>
                        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $row['bgr'] ?>">
                          <?php if ($row['rit_intn_sd'] == 0) {
                            echo '';
                          } else {
                            echo $row['rit_intn_sd'];
                          } ?></td>

                        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $row['bgr'] ?>">
                          <?php echo $row['persen1']; ?></td>

                        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $row['bgr'] ?>">
                          <?php echo $row['persen2']; ?></td>
                      </tr>
                        <?php
                    }
                  }else{ 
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
                        $ston = $srit = 0; $n = 0;
                        foreach ($row['detail'] as $key2 => $y) { 
                          $n++;
                          
                          $ston += $y['hrint'];
                          $srit += $y['rtint'];
                          if($n > 12){
                            $sum2 += $y['hrint'];
                          } 
                          if($n <= 12){
                            $sum1 += $y['hrint'];
                          }
                          array_push($dtl, array($n => $y['hrint']));                     
                        }
                        
                        $hasil_ton += $ston;                        
                        $hasil_rit += $srit;
                      }
                      if($hasil_ton == 0 || $sum1 == 0){
                        $per1 = 0;
                      }else{
                        $per1 = ($sum1/$hasil_ton)*100;
                      }
                      if($hasil_ton == 0 || $sum2 == 0){
                        $per2 = 0;
                      }else{
                        $per2 = ($sum2/$hasil_ton)*100;
                      }

                      for ($u = 1; $u<=14; $u++) {
                        $sum = array_sum(array_column($dtl,$u));
                        ?>
                        <td class="td" style="vertical-align:middle;text-align:right;background-color:aquamarine"><?php echo $sum ?></td>
                        <?php $sum = 0;
                      } ?>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:aquamarine;font-weight:bold"><?php echo $hasil_ton ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:aquamarine"><?php echo $hasil_rit ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:aquamarine"><?php echo $per1 ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:aquamarine"><?php echo $per2 ?></td>
                    </tr>

                    <?php 
                    foreach ($data as $key => $row) {?>
                      <tr style="border: 1px solid black">
                        <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center; background-color:beige"><?= uk($row['mill']) ?></td>
                        <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center; background-color:beige">
                          <?php
                          if ($row['tpha'] == '') {
                            echo '';
                          } else {
                            echo $row['tpha'];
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
                              echo $y['hrint'];
                            } ?></td>
                          <?php 
                        } ?>
                        <td class="td" style="vertical-align:middle;text-align:right;background-color:beige;font-weight:bold">
                          <?php if ($row['ton_intn_sd'] == 0) {
                            echo '';
                          } else {
                            echo $row['ton_intn_sd'];
                          } ?></td>
                        <td class="td" style="vertical-align:middle;text-align:right;background-color:beige">
                          <?php if ($row['rit_intn_sd'] == 0) {
                            echo '';
                          } else {
                            echo $row['rit_intn_sd'];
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
                                echo $y['hrint'];
                              } ?></td>
                              <?php 
                          } ?>
                          <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;font-weight:bold">
                            <?php if ($r['ton_intn_sd'] == 0) {
                              echo '';
                            } else {
                              echo $r['ton_intn_sd'];
                            } ?></td>
                          <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                            <?php if ($r['rit_intn_sd'] == 0) {
                              echo '';
                            } else {
                              echo $r['rit_intn_sd'];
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
<br>Print date : <?php echo date('d-m-Y H:i:s'); ?>