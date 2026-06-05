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
for ($ms = 1; $ms <= 17; $ms++) {
  if ($ms == 1) {
    $jama = 0;
    $jamb = 7;
    $shw = '<<br>' . $jamb . '.00';
  } elseif ($ms == 2) {
    $jama = 7;
    $jamb = 8;
    $shw = $jama . '.00<br>' . $jamb . '.00';
  } elseif ($ms == 3) {
    $jama = 8;
    $jamb = 9;
    $shw = $jama . '.00<br>' . $jamb . '.00';
  } elseif ($ms == 4) {
    $jama = 9;
    $jamb = 10;
    $shw = $jama . '.00<br>' . $jamb . '.00';
  } elseif ($ms == 5) {
    $jama = 10;
    $jamb = 11;
    $shw = $jama . '.00<br>' . $jamb . '.00';
  } elseif ($ms == 6) {
    $jama = 11;
    $jamb = 12;
    $shw = $jama . '.00<br>' . $jamb . '.00';
  } elseif ($ms == 7) {
    $jama = 12;
    $jamb = 13;
    $shw = $jama . '.00<br>' . $jamb . '.00';
  } elseif ($ms == 8) {
    $jama = 13;
    $jamb = 14;
    $shw = $jama . '.00<br>' . $jamb . '.00';
  } elseif ($ms == 9) {
    $jama = 14;
    $jamb = 15;
    $shw = $jama . '.00<br>' . $jamb . '.00';
  } elseif ($ms == 10) {
    $jama = 15;
    $jamb = 16;
    $shw = $jama . '.00<br>' . $jamb . '.00';
  } elseif ($ms == 11) {
    $jama = 16;
    $jamb = 17;
    $shw = $jama . '.00<br>' . $jamb . '.00';
  } elseif ($ms == 12) {
    $jama = 17;
    $jamb = 18;
    $shw = $jama . '.00<br>' . $jamb . '.00';
  } elseif ($ms == 13) {
    $jama = 18;
    $jamb = 19;
    $shw = $jama . '.00<br>' . $jamb . '.00';
  } elseif ($ms == 14) {
    $jama = 19;
    $jamb = 20;
    $shw = $jama . '.00<br>' . $jamb . '.00';
  } elseif ($ms == 15) {
    $jama = 20;
    $jamb = 21;
    $shw = $jama . '.00<br>' . $jamb . '.00';
  } elseif ($ms == 16) {
    $jama = 21;
    $jamb = 22;
    $shw = $jama . '.00<br>' . $jamb . '.00';
  } elseif ($ms == 17) {
    $jama = 22;
    $jamb = 24;
    $shw = $jama . '.00<br>' . $jamb . '.00';
  }

  array_push($jam_detail, array('jama' => "$jama", 'jamb' => "$jamb", "ril" => "$ril", 'shw' => $shw));
}

$tanggal_format = string_tgl_indo($pi);
$poin = [0, 20, 15, 15, 10, 10, 10, 10, 5, 5, 0, 0];
?>
<style>
  .dataTables_length {
    display: none;
  }
</style>
<section>
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="pagetitle mb-3 text-center">
            <!-- <h1>KANBAN PENGIRIMAN TBS INTERNAL DI PKS - <?php //strtoupper($tanggal_format) 
                                                              ?></h1> -->
          </div><!-- End Page Title -->

          <!-- <div class="text-white text-center fw-bold" style="background-color:#0f8a88; display: flex; justify-content: center; align-items: center;">
            <h2 style="letter-spacing: 5px;padding-top:5px">KANBAN PENERIMAAN TBS INTERNAL DI PKS - <?= strtoupper($tanggal_format) ?></h2>
          </div>
          <br> -->
          <div class="table-responsive">
            <table id="example" class="table-hover table-bordered" width="100%">
              <thead class="bg-info">
                <tr class="text-white" style="background-color:#0f8a88;border: 1px solid black">
                  <th class="text-white subject" style="background-color:#0f8a88;position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">UNIT</th>

                  <th class="text-white jarak" style="background-color:#0f8a88;vertical-align:middle;text-align:center;" rowspan="3">JARAK <br>RATA2 <br> PKS</th>
                  <th class="text-white" style="background-color:#0f8a88;vertical-align:middle;text-align:center;" rowspan="2">URAIAN</th>
                  <th class="text-white" style="background-color:#0f8a88;vertical-align:middle;text-align:center;" rowspan="2">SAT</th>
                  <th class="text-white" style="background-color:#0f8a88;vertical-align:middle;text-align:center;" colspan="17">POIN & KOMPOSISI PENERIMAAN TBS DI PKS PER JAM</th>
                  <th class="text-white" style="background-color:#0f8a88;vertical-align:middle;text-align:center;color:white" rowspan="2">TOTAL</th>
                <tr>
                  <?php
                  $n = 0;
                  foreach ($jam_detail as $key => $val) {

                    $n++;
                    if ($n > 13) {
                      $wn = 'red';
                    } else {
                      $wn = 'white';
                    }
                    echo '<th class="bg-info" style="vertical-align:middle;color:' . $wn . ';text-align:center;" >' . $val['shw'] . '</th>';
                  }
                  ?>

                <tr>
                  <th style="background-color:#8ededa;vertical-align:middle;text-align:center;font-style:italic">BOBOT</th>
                  <th style="background-color:#8ededa;vertical-align:middle;text-align:center;font-style:italic">POIN</th>
                  <?php
                  foreach ($poin as $key => $val) {
                    if ($key == 0) {
                      $colspan = 1;
                      $text = 'black';
                      $bg_color = 'yellow';
                    } elseif ($key == 1) {
                      $colspan = 3;
                      $text = 'black';
                      $bg_color = '#8ededa';
                    } elseif ($key == 11) {
                      $colspan = 4;
                      $text = 'red';
                      $bg_color = '#8ededa';
                    } else {
                      $colspan = 1;
                      $text = 'black';
                      $bg_color = '#8ededa';
                    }

                    $label = ($key == 11) ? 'Poin Pengurang' : $val . '.00';

                    echo '<th colspan="' . $colspan . '" style="background-color:' . $bg_color . ';color:' . $text . ';vertical-align:middle;text-align:center;font-style:italic">' . $label . '</th>';
                  }
                  ?>
                  <th style="background-color:#8ededa;vertical-align:middle;text-align:center;font-style:italic">100</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $no = 0;
                $tgl = [];
                foreach ($jam_detail as $r) {
                  $tgl[] = ['jama' => $r['jama'], 'jamb' => $r['jamb'], 'ril' => $r['ril']];
                }
                $date = "(hour(dateout) >= '" . $jam_detail[0]['jama'] . "' AND hour(dateout) < '" . $jam_detail[16]['jamb'] . "' AND left(dateout, 10) = '" . $jam_detail[0]['ril'] . "')";

                $tahun_sekarang = date('Y');
                $data_reg = get_mill($pu);
                $rg = $data_reg['data_region'];
                $where = $data_reg['where'];
                $field = field('Mill');
                $field_harian = $field['hari'];
                $field_kom_kanban = $field['kom_kanban'];
                $field_bulanan = $field['bulan'];
                $field_btech = $field['field_btech'];
                $field_mill_bgt = $field['field_mill_bgt'];
                $periode = 'CW1';

                $tbl_kom_kanban = mysqli_query($conn_master, "SELECT $field_kom_kanban FROM master_data.master_unit_usaha a INNER JOIN kanban.komitmen_kanban_sistem b ON b.pks = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$periode' AND $where");

                $tbl_taksasi = mysqli_query($conn, "SELECT b.tanggal_transaksi, a.nama_provinsi as id_lokasi,a.cluster_region,a.class,a.nama_region as id_region,a.kelompok,a.status as status_region, b.estate, b.divisi, b.produksi  FROM master_data.master_unit_usaha a INNER JOIN oss.db_taksasi_panen b ON b.divisi = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND MONTH(b.tanggal_transaksi) = '$bln1' AND YEAR(b.tanggal_transaksi) = '$thn1'");

                if ($pu == 'BGA') {
                  $get_mill_list = mysqli_query($conn, "SELECT $field_btech FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_btec b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND $date ORDER BY b.estate");
                } else {
                  $get_mill_list = mysqli_query($conn, "SELECT $field_btech FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_btec b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND $date ORDER BY b.estate");
                }

                // ==================== UNIT ============================
                $data_unit = [];
                foreach ($rg as $key => $tp) {
                  $data_unit[$key] = ['unit' => $tp['nama_region']];
                }
                $list_data = array();
                foreach ($get_mill_list as $r) {
                  if ($r['mill'] == $pu) {
                    array_push($list_data, array(
                      'mill' => $r['mill'],
                      'estate' => $r['estate'],
                    ));
                  } elseif ($pu == 'BGA') {
                    foreach ($data_unit as $row) {
                      if ($row['unit'] == $r['mill']) {
                        array_push($list_data, array(
                          'mill' => $r['mill'],
                          'estate' => $r['estate'],
                        ));
                      }
                    }
                  }
                }

                $group = [];
                foreach ($list_data as $key => $item) {
                  $mill = $item['mill'];
                  $estate = substr($item['estate'], 0, 4);
                  $divisi = $item['estate'];

                  if (!isset($group[$mill])) {
                    $group[$mill] = ['mill' => $mill, 'data_estate' => []];
                  }

                  if (!isset($group[$mill])) {
                    $group[$mill] = ['mill' => $mill, 'data_divisi' => []];
                  }

                  if (!isset($group[$mill]['data_estate'][$estate])) {
                    $group[$mill]['data_estate'][$estate] = ['estate' => $estate];
                    $unit2 = ['unit' =>  $estate];
                    if ($pu != 'BGA') {
                      array_push($data_unit, $unit2);
                    }
                  }
                  if (!isset($group[$mill]['data_divisi'][$divisi])) {
                    $group[$mill]['data_divisi'][$divisi] = ['divisi' => $divisi];
                    $unit3 = ['unit' =>  $divisi];
                    if ($pu != 'BGA') {
                      array_push($data_unit, $unit3);
                    }
                  }
                }
                // // ==================
                $data = [];
                foreach ($data_unit as $key => $tp) {
                  $data[$key] = ['unit' => $tp['unit']];
                  $unit = $tp['unit'];
                  $tgl_hi = $thn1 . '-' . $xb0 . '-' . $w0;
                  $kanban = get_sum_hi_mill_var('target_harian', $tbl_kom_kanban, $unit);
                  $jarak_pks = get_sum_hi_mill_var_avg('jarak_pks', $tbl_kom_kanban, $unit);
                  if (substr($unit, 3, 1) == 'E') {
                    $get_taksasi = get_tgpn_oss2($tbl_taksasi, $tgl_hi, $unit, 'produksi');
                  } else {
                    $get_taksasi = 0;
                    if ($unit == 'BGA' || (substr($unit, 0, 3) == 'KAL' || substr($unit, 0, 3) == 'RIA')) {
                      $get_taksasi = get_tgpn_oss2($tbl_taksasi, $tgl_hi, $unit, 'produksi');
                    } else {
                      foreach ($group as $x => $row) {
                        if ($row['mill'] == $unit) {
                          foreach ($row['data_estate'] as $y => $row2) {
                            $hasil = get_tgpn_oss2($tbl_taksasi, $tgl_hi, $row2['estate'], 'produksi');
                            $get_taksasi += $hasil;
                          }
                        }
                      }
                    }
                  }
                  $taksasi = pembagian($get_taksasi, 1000);
                  $data[$key] += [
                    'jarak_pks' => $jarak_pks,
                  ];


                  $total_target = 0;
                  $total = 0;
                  $total_rit = 0;
                  $prsn1 = 0;
                  $prsn2 = 0;
                  $prsn3 = 0;
                  $prsn4 = 0;
                  foreach ($tgl as $kunci => $r) {
                    $hasil = get_komit_kanban($r['jamb'], $tbl_kom_kanban, $unit);
                    $total += $hasil['ton_intn'];
                  }
                  foreach ($tgl as $kunci => $r) {
                    $hasil = get_komit_kanban($r['jamb'], $tbl_kom_kanban, $unit);
                    $target_jam = $hasil['ton_intn'];
                    $prsn = bagi_kali_2v_100($target_jam, $total);

                    if ($taksasi == 0 || $prsn == 0) {
                      $taks = 0;
                    } else {
                      $taks = ($taksasi * $prsn) / 100;
                    }
                    $total_target += $taks;

                    $data[$key]['total_target'] = $total_target;
                    $data[$key]['detail_target'][$kunci]['target_jam'] = $taks;
                  }

                  // AKTUAL
                  $total_actual = 0;
                  $total_rit = 0;
                  $prsn1 = 0;
                  $prsn2 = 0;
                  $prsn3 = 0;
                  $prsn4 = 0;

                  foreach ($tgl as $kunci => $r) {
                    $hasil = get_btec_estate_mill_v3($r['ril'], $r['jama'], $r['jamb'], $get_mill_list, $unit);
                    $act_jam = $hasil['ton_intn'];
                    $rit = $hasil['rit_intn'];

                    $total_actual += $hasil['ton_intn'];  // * 1000;
                    $total_rit += $hasil['rit_intn'];

                    $data[$key]['total_actual'] = $total_actual;
                    $data[$key]['total_rit'] = $total_rit;
                    $data[$key]['detail_aktual'][$kunci]['act_jam'] = $act_jam;
                    $data[$key]['detail_aktual'][$kunci]['rit'] = $rit;
                  }


                  $sumAct = 0;
                  $sumTarget = 0;
                  $count_tgl = count($tgl);
                  // var_dump($count_tgl);
                  foreach ($tgl as $kunci => $r) {
                    $act_jam = $data[$key]['detail_aktual'][$kunci]['act_jam'];
                    $target_jam = $data[$key]['detail_target'][$kunci]['target_jam'];

                    $act_total = $data[$key]['total_actual'];
                    $target_total = $data[$key]['total_target'];

                    $total_var = bagi_kali_2v_100($act_total, $target_total);
                    if ($kunci == 0) {
                      $sumAct = 0;
                      $sumTarget = 0;
                    } elseif ($kunci <= 3) {
                      $sumAct += $act_jam;
                      $sumTarget += $target_jam;
                    } elseif ($kunci > 13) {
                      $sumAct += $act_jam;
                      $sumTarget += $target_jam;
                    } else {
                      $sumAct = $act_jam;
                      $sumTarget = $target_jam;
                    }

                    $data[$key]['total_var'] = $total_var;
                    if ($kunci == 0) {
                      $var_jam = bagi_kali_2v_100($sumAct, $sumTarget);
                      $data[$key]['detail_var'][$kunci]['var_jam'] = $var_jam;
                    } elseif ($kunci == 3) {
                      $var_jam = bagi_kali_2v_100($sumAct, $sumTarget);
                      $data[$key]['detail_var'][$kunci - 2]['var_jam'] = $var_jam;
                    } elseif ($kunci == 16) {
                      $var_jam = bagi_kali_2v_100($sumAct, $act_total);
                      $data[$key]['detail_var'][$kunci - 5]['var_jam'] = $var_jam;
                    } elseif ($kunci > 3 && $kunci < 13) {
                      $var_jam = bagi_kali_2v_100($sumAct, $sumTarget);
                      $data[$key]['detail_var'][$kunci - 2]['var_jam'] = $var_jam;
                    }
                  }


                  $style = strukturColor($key, $unit, $pu, 'bold');
                  $bb = $style['bb'];
                  $tebal = $style['tebal'];
                  // $data[$key]['bgr'] = $bb;
                  $data[$key]['bold'] = $tebal;
                }
                foreach ($data as $key => $row) {
                ?>
                  <tr style="border: 1px solid black">

                    <!-- TARGET -->
                    <td rowspan="5" class="td1" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center; background-color:<?= $row['bgr'] ?>;font-weight:<?= $row['bold'] ?>"><?= uk($row['unit']) ?></td>

                    <td rowspan="5" class="td2" style="vertical-align:middle;text-align:center; background-color:<?= $row['bgr'] ?>;font-weight:<?= $row['bold'] ?>"><?= $row['jarak_pks'] == 0 ? '' : number_format($row['jarak_pks'], 0, ',', '.'); ?></td>

                    <td class="td" style="vertical-align:middle;text-align:center;background-color:<?= $row['bgr'] ?>">Taksasi</td>
                    <td class="td" style="vertical-align:middle;text-align:center;background-color:<?= $row['bgr'] ?>">Ton</td>
                    <?php $n = 0;
                    foreach ($row['detail_target'] as $y) {
                      $n++;
                      if ($n == 1) {
                        $wn = 'black';
                        $bg_target = 'yellow';
                      } elseif ($n > 13) {
                        $wn = 'red';
                        $bg_target = $row['bgr'];
                      } else {
                        $wn = 'black';
                        $bg_target = $row['bgr'];
                      } ?>
                      <td class="td" style="vertical-align:middle;text-align:right;color:<?= $wn ?>;background-color:<?= $bg_target ?>"><?= $y['target_jam'] == 0 ? '' : number_format($y['target_jam'], 0, ',', '.'); ?></td>
                    <?php
                    } ?>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $row['bgr'] ?>;font-weight:bold">
                      <?= $row['total_target'] == 0 ? '' : number_format($row['total_target'], 0, ',', '.'); ?></td>


                    <!-- AKTUAL TON -->
                  <tr>
                    <td rowspan="2" class="td" style="left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?= $row['bgr'] ?>">Aktual</td>
                    <td class="td" style="vertical-align:middle;text-align:center;background-color:<?= $row['bgr'] ?>">Ton</td>
                    <?php $n = 0;
                    foreach ($row['detail_aktual'] as $y) {
                      $n++;
                      if ($n == 1) {
                        $wn = 'black';
                        $bg_actTon = 'yellow';
                      } elseif ($n > 13) {
                        $wn = 'red';
                        $bg_actTon = $row['bgr'];
                      } else {
                        $wn = 'black';
                        $bg_actTon = $row['bgr'];
                      } ?>
                      <td class="td" style="vertical-align:middle;text-align:right;color:<?= $wn ?>;background-color:<?= $bg_actTon ?>"><?= $y['act_jam'] == 0 ? '' : number_format($y['act_jam'], 0, ',', '.'); ?></td>
                    <?php
                    } ?>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $row['bgr'] ?>;font-weight:bold">
                      <?= $row['total_actual'] == 0 ? '' : number_format($row['total_actual'], 0, ',', '.'); ?></td>
                  </tr>

                  <!-- AKTUAL RIT -->
                  <tr>
                    <td class="td" style="vertical-align:middle;text-align:center;background-color:<?= $row['bgr'] ?>">Rit</td>
                    <?php $n = 0;
                    foreach ($row['detail_aktual'] as $y) {
                      $n++;
                      if ($n == 1) {
                        $wn = 'black';
                        $bg_actRit = 'yellow';
                      } elseif ($n > 13) {
                        $wn = 'red';
                        $bg_actRit = $row['bgr'];
                      } else {
                        $wn = 'black';
                        $bg_actRit = $row['bgr'];
                      } ?>
                      <td class="td" style="vertical-align:middle;text-align:right;color:<?= $wn ?>;background-color:<?= $bg_actRit ?>"><?= $y['rit'] == 0 ? '' : number_format($y['rit'], 0, ',', '.'); ?></td>
                    <?php
                    } ?>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $row['bgr'] ?>;font-weight:bold">
                      <?= $row['total_rit'] == 0 ? '' : number_format($row['total_rit'], 0, ',', '.'); ?></td>
                  </tr>
                  <!-- PENCAPAIAN -->
                  <tr>
                    <td class="td" style="font-weight:bold;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:#d6fcd4">Pencapaian</td>
                    <td class="td" style="vertical-align:middle;text-align:center;background-color:#d6fcd4">%</td>
                    <?php
                    foreach ($row['detail_var'] as $x => $y) {
                      if ($x == 0) {
                        $cols = 1;
                        $center = 'right';
                        $bg_pencapaian = 'yellow';
                      } elseif ($x == 1) {
                        $cols = 3;
                        $center = 'center';
                        $bg_pencapaian = '#d6fcd4';
                      } elseif ($x == 11) {
                        $cols = 4;
                        $center = 'center';
                        $bg_pencapaian = '#d6fcd4';
                      } else {
                        $cols = 1;
                        $center = 'right';
                        $bg_pencapaian = '#d6fcd4';
                      }
                      if ($x > 10) {
                        $wn = 'red';
                      } else {
                        $wn = 'black';
                      } ?>

                      <td colspan="<?= $cols ?>" class=" td" style="font-weight:bold;vertical-align:middle;text-align:<?= $center ?>;color:<?= $wn ?>;background-color:<?= $bg_pencapaian ?>"><?= $y['var_jam'] == 0 ? '' : number_format($y['var_jam'], 0, ',', '.') . '%'; ?></td>
                    <?php
                    } ?>
                    <td class="td" style="font-weight:bold;vertical-align:middle;text-align:right;background-color:#d6fcd4;font-weight:bold">
                      <?= $row['total_var'] == 0 ? '' : number_format($row['total_var'], 0, ',', '.') . '%'; ?></td>

                  </tr>
                  <!-- SKOR -->
                  <tr>
                    <td class="td" style="font-weight:bold;background-color:#8ededa;vertical-align:middle;text-align:center;font-style:italic">Skor</td>
                    <td class="td" style="font-weight:bold;background-color:#8ededa;vertical-align:middle;text-align:center;font-style:italic">Poin</td>
                    <?php
                    $skor = 0;
                    $jmlh_skor = 0;
                    foreach ($row['detail_var'] as $k => $y) {

                      if ($k == 0) {
                        $cols = 1;
                        $center = 'right';
                        $bg_skor = 'yellow';
                      } elseif ($k == 1) {
                        $cols = 3;
                        $center = 'center';
                        $bg_skor = '#8ededa';
                      } elseif ($k == 11) {
                        $cols = 4;
                        $center = 'center';
                        $bg_skor = '#8ededa';
                      } else {
                        $cols = 1;
                        $center = 'right';
                        $bg_skor = '#8ededa';
                      }
                      if ($k > 10) {
                        $wn = 'red';
                      } else {
                        $wn = 'black';
                      }

                      $pencapaian = number_format($y['var_jam']);
                      if ($pencapaian == 0) {
                        $skor = 0;
                      } elseif ($pencapaian != 0 && $k == 11) {
                        $skor = $pencapaian * (-1);
                      } else {
                        $skor = ($pencapaian * $poin[$k]) / 100;
                      }

                      if ($skor > $poin[$k]) {
                        $skor = $poin[$k];
                      } else {
                        $skor = $skor;
                      }
                      $jmlh_skor += $skor

                    ?>
                      <td colspan="<?= $cols ?>" class="td" style="font-weight:bold;background-color:<?= $bg_skor ?>;vertical-align:middle;text-align:center;font-style:italic;color:<?= $wn ?>;">
                        <?php

                        if ($skor == 0) {
                          echo '';
                        } else {
                          echo number_format($skor, 2);
                        }
                        ?></td>
                    <?php
                    } ?>
                    <td style="font-weight:bold;background-color:#8ededa;vertical-align:middle;text-align:right;font-style:italic;color:<?= $jmlh_skor < 0 ? 'red' : 'black' ?>"><?php echo number_format($jmlh_skor, 2) ?></td>

                  </tr>
                  </tr>

                <?php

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
  // Fungsi yang akan dijalankan saat ukuran layar berubah
  function handleResize() {
    const col1Width = document.querySelector('.subject').offsetWidth;
    const col2Width = document.querySelector('.jarak').offsetWidth;
    const td1Width = document.querySelector('.td1').offsetWidth;
    const td2Width = document.querySelector('.td2').offsetWidth;
    document.documentElement.style.setProperty('--col1-width', `${col1Width}px`);
    document.documentElement.style.setProperty('--col2-width', `${col2Width}px`);
    document.documentElement.style.setProperty('--td1-width', `${td1Width}px`);
    document.documentElement.style.setProperty('--td2-width', `${td2Width}px`);
    // }
  }

  $(document).ready(handleResize);
  $(window).resize(handleResize);
</script>