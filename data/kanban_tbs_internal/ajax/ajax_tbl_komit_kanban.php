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

if (isset($_GET['target']) == '') {
  $target_selected = 'kanban';
} else {
  $target_selected = $_GET['target'];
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
// $pu = 'GMKM';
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
            <h1>KANBAN PENGIRIMAN TBS INTERNAL DI PKS - <?= strtoupper($tanggal_format) ?></h1>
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
                  <th class="text-white tph" style="background-color:#0f8a88;vertical-align:middle;text-align:center;" rowspan="3">TPH /<br> RUT</th>
                  <th class="text-white jarak" style="background-color:#0f8a88;vertical-align:middle;text-align:center;" rowspan="3">JARAK <br>RATA2 <br> PKS</th>
                  <th class="text-white" style="background-color:#0f8a88;vertical-align:middle;text-align:center;" colspan="3">TARGET HARIAN (TON)</th>
                  <th class="text-white" style="background-color:#0f8a88;vertical-align:middle;text-align:center;" colspan="19">KOMPOSISI AKTUAL PENERIMAAN TBS DI PKS PER JAM (TON)</th>
                  <th class="text-white" style="background-color:#0f8a88;vertical-align:middle;text-align:center;color:white" colspan="8">% JAM PENERIMAAN</th>
                <tr>
                  <th class="text-white" style="background-color:#0f8a88;vertical-align:middle;text-align:center;" rowspan="2">BUDGET</th>
                  <th class="text-white" style="background-color:#0f8a88;vertical-align:middle;text-align:center;" rowspan="2">TAKSASI</th>
                  <th class="text-white" style="background-color:#0f8a88;vertical-align:middle;text-align:center;" rowspan="2">KANBAN</th>
                  <th class="text-white" style="background-color:#0f8a88;vertical-align:middle;text-align:center;" rowspan="2">URAIAN</th>
                  <?php
                  $n = 0;
                  foreach ($jam_detail as $key => $val) {

                    $n++;
                    if ($n > 13) {
                      $wn = 'red';
                    } else {
                      $wn = 'white';
                    }
                    echo '<th class="bg-info" style="vertical-align:middle;color:' . $wn . ';text-align:center;" rowspan="2">' . $val['shw'] . '</th>';
                  }
                  ?>
                  <th class="text-white" style="background-color:#0f8a88;vertical-align:middle;text-align:center;color:white" rowspan="2">TOTAL</th>
                  <th class="text-white" style="background-color:#0f8a88;vertical-align:middle;text-align:center; background-color:#13d44a" colspan="2">Awal Terima<br>
                    < 10:00 </th>
                  <th class="text-white" style="background-color:#0f8a88;vertical-align:middle;text-align:center; background-color:#19d1bf" colspan="2">Jam Efektif<br>10:00 - 17:00</th>
                  <th class="text-white" style="background-color:#0f8a88;vertical-align:middle;text-align:center; background-color:#d1d636" colspan="2">Terlambat<br>17:00 - 19:00</th>
                  <th class="text-white" style="background-color:#0f8a88;vertical-align:middle;text-align:center; background-color:red" colspan="2">Jam Lalai<br>
                    > 19:00</th>
                <tr>
                  <th class="text-white" style="background-color:#0f8a88;vertical-align:middle;text-align:center; background-color:#13d44a">Ton</th>
                  <th class="text-white" style="background-color:#0f8a88;vertical-align:middle;text-align:center; background-color:#13d44a">%</th>
                  <th class="text-white" style="background-color:#0f8a88;vertical-align:middle;text-align:center; background-color:#19d1bf">Ton</th>
                  <th class="text-white" style="background-color:#0f8a88;vertical-align:middle;text-align:center; background-color:#19d1bf">%</th>
                  <th class="text-white" style="background-color:#0f8a88;vertical-align:middle;text-align:center; background-color:#d1d636">Ton</th>
                  <th class="text-white" style="background-color:#0f8a88;vertical-align:middle;text-align:center; background-color:#d1d636">%</th>
                  <th class="text-white" style="background-color:#0f8a88;vertical-align:middle;text-align:center; background-color:red">Ton</th>
                  <th class="text-white" style="background-color:#0f8a88;vertical-align:middle;text-align:center; background-color:red">%</th>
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
                $tbl_budget_mill = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Budget' AND b.id_detail='TBSI' AND $where");

                $bgt_tpht = mysqli_query($conn, "SELECT  $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Budget' AND b.id_detail='TPHT' ");

                $tbl_kom_kanban = mysqli_query($conn_master, "SELECT $field_kom_kanban FROM master_data.master_unit_usaha a INNER JOIN kanban.komitmen_kanban_sistem b ON b.pks = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$periode' AND $where");

                $tbl_taksasi = mysqli_query($conn, "SELECT b.tanggal_transaksi, a.nama_provinsi as id_lokasi,a.cluster_region,a.class,a.nama_region as id_region,a.kelompok,a.status as status_region, b.estate, b.divisi, b.produksi  FROM master_data.master_unit_usaha a INNER JOIN oss.db_taksasi_panen b ON b.divisi = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND MONTH(b.tanggal_transaksi) = '$bln1' AND YEAR(b.tanggal_transaksi) = '$thn1'");

                if ($pu == 'BGA') {
                  $get_mill_list = mysqli_query($conn, "SELECT $field_btech FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_btec b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND $date ORDER BY b.estate");
                } else {
                  $field = field('Estate');
                  $field_bulanan = $field['bulan'];
                  $field_harian = $field['hari'];

                  $tabel_produksi_budget_harian = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_budget_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Budget' and b.id_detail='PRDT'");
                  $tbl_rut = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='RUTT' ");


                  // $get_mill_list = mysqli_query($conn, "SELECT a.nama_provinsi as id_lokasi, a.cluster_region, a.class, a.nama_region as id_region, a.nama_unit as estate, a.kelompok, a.status as status_region, b.ticket, b.nospb, b.transaksi, b.datein, b.dateout, b.mill, b.traksi, b.status, b.kendaraan, b.driver, b.jjg, b.wei1st, b.wei2nd, b.netto, b.int_ext, b.jam, b.status_wb FROM master_data.master_unit_usaha a LEFT JOIN doc_dashboard.db_produksi_btec b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun ='$tahun_sekarang' AND $date ORDER BY a.nama_unit ");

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
                // // ========================================================================================================END
                // // GET DATA
                $data = [];
                foreach ($data_unit as $key => $tp) {
                  $data[$key] = ['unit' => $tp['unit']];
                  $unit = $tp['unit'];
                  $tgl_hi = $thn1 . '-' . $xb0 . '-' . $w0;
                  $kanban = get_sum_hi_mill_var('target_harian', $tbl_kom_kanban, $unit);
                  $jarak_pks = get_sum_hi_mill_var_avg('jarak_pks', $tbl_kom_kanban, $unit);
                  if (substr($unit, 3, 1) == 'E') {
                    $get_taksasi = get_tgpn_oss2($tbl_taksasi, $tgl_hi, $unit, 'produksi');
                    $budget = get_sum_hi($ptg1, $tabel_produksi_budget_harian, $unit);
                    $tpht_rut = get_sum_bi_avarage('b1', $tbl_rut, $unit);
                    $tpht_rut = number_format($tpht_rut, 2, ',', '.');
                  } else {
                    $budget = get_sum_hi_mill($ptg1, $tbl_budget_mill, $unit);
                    $tpht_rut = get_sum_bgt_mill($bgt_tpht, $unit);
                    $tpht_rut = number_format($tpht_rut, 0, ',', '.');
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
                    'tpht' => $tpht_rut,
                    'budget' => $budget,
                    'kanban' => $kanban,
                    'taksasi' => $taksasi,
                    'jarak_pks' => $jarak_pks,
                  ];

                  // KANBAN
                  if ($target_selected == 'kanban') {
                    $total_filter = 0;
                    $rit_intn_sd = 0;
                    $prsn1 = 0;
                    $prsn2 = 0;
                    $prsn3 = 0;
                    $prsn4 = 0;
                    foreach ($tgl as $kunci => $r) {
                      $hasil = get_komit_kanban($r['jamb'], $tbl_kom_kanban, $tp['unit']);
                      // }
                      $filter_jam = $hasil['ton_intn'];
                      $total_filter += $hasil['ton_intn'];

                      $prsn1 = $hasil['p1']; // * 1000;
                      $prsn2 = $hasil['p2'];
                      $prsn3 = $hasil['p3']; // * 1000;
                      $prsn4 = $hasil['p4'];
                      $filter_persen1 = bagi_kali_2v_100($prsn1, $total_filter);
                      $filter_persen2 = bagi_kali_2v_100($prsn2, $total_filter);
                      $filter_persen3 = bagi_kali_2v_100($prsn3, $total_filter);
                      $filter_persen4 = bagi_kali_2v_100($prsn4, $total_filter);
                      $data[$key]['filter_ton1'] = $prsn1;
                      $data[$key]['filter_ton2'] = $prsn2;
                      $data[$key]['filter_ton3'] = $prsn3;
                      $data[$key]['filter_ton4'] = $prsn4;
                      $data[$key]['filter_persen1'] = number_format($filter_persen1);
                      $data[$key]['filter_persen2'] = number_format($filter_persen2);
                      $data[$key]['filter_persen3'] = number_format($filter_persen3);
                      $data[$key]['filter_persen4'] = number_format($filter_persen4);
                      $data[$key]['total_filter'] = $total_filter;
                      $data[$key]['detail_filter'][$kunci]['filter_jam'] = $filter_jam;
                    }
                  } elseif ($target_selected == 'taksasi') {
                    $total_filter = 0;
                    $total = 0;
                    $rit_intn_sd = 0;
                    $prsn1 = 0;
                    $prsn2 = 0;
                    $prsn3 = 0;
                    $prsn4 = 0;
                    foreach ($tgl as $kunci => $r) {
                      $hasil = get_komit_kanban($r['jamb'], $tbl_kom_kanban, $tp['unit']);
                      $total += $hasil['ton_intn'];
                    }
                    foreach ($tgl as $kunci => $r) {
                      $hasil = get_komit_kanban($r['jamb'], $tbl_kom_kanban, $tp['unit']);
                      $filter_jam = $hasil['ton_intn'];
                      $prsn = bagi_kali_2v_100($filter_jam, $total);

                      if ($taksasi == 0 || $prsn == 0) {
                        $taks = 0;
                      } else {
                        $taks = ($taksasi * $prsn) / 100;
                      }
                      $total_filter += $taks;

                      if ($kunci == 0 || $kunci <= 3) {
                        $prsn1 +=  $taks;
                      } elseif ($kunci == 4 || $kunci <= 10) {
                        $prsn2 +=  $taks;
                      } elseif ($kunci == 11 || $kunci <= 12) {
                        $prsn3 +=  $taks;
                      } elseif ($kunci == 13 || $kunci <= 16) {
                        $prsn4 +=  $taks;
                      }
                      $filter_persen1 = bagi_kali_2v_100($prsn1, $total_filter);
                      $filter_persen2 = bagi_kali_2v_100($prsn2, $total_filter);
                      $filter_persen3 = bagi_kali_2v_100($prsn3, $total_filter);
                      $filter_persen4 = bagi_kali_2v_100($prsn4, $total_filter);

                      $data[$key]['filter_ton1'] = $prsn1;
                      $data[$key]['filter_ton2'] = $prsn2;
                      $data[$key]['filter_ton3'] = $prsn3;
                      $data[$key]['filter_ton4'] = $prsn4;
                      $data[$key]['filter_persen1'] = number_format($filter_persen1);
                      $data[$key]['filter_persen2'] = number_format($filter_persen2);
                      $data[$key]['filter_persen3'] = number_format($filter_persen3);
                      $data[$key]['filter_persen4'] = number_format($filter_persen4);

                      $data[$key]['total_filter'] = $total_filter;
                      $data[$key]['detail_filter'][$kunci]['filter_jam'] = $taks;
                    }
                  } else {
                    $total_filter = 0;
                    $total = 0;
                    $rit_intn_sd = 0;
                    $prsn1 = 0;
                    $prsn2 = 0;
                    $prsn3 = 0;
                    $prsn4 = 0;
                    foreach ($tgl as $kunci => $r) {
                      $hasil = get_komit_kanban($r['jamb'], $tbl_kom_kanban, $tp['unit']);
                      $total += $hasil['ton_intn'];
                    }
                    foreach ($tgl as $kunci => $r) {
                      $hasil = get_komit_kanban($r['jamb'], $tbl_kom_kanban, $tp['unit']);
                      $filter_jam = $hasil['ton_intn'];
                      $prsn = bagi_kali_2v_100($filter_jam, $total);

                      if ($budget == 0 || $prsn == 0) {
                        $taks = 0;
                      } else {
                        $taks = ($budget * $prsn) / 100;
                      }
                      $total_filter += $taks;

                      if ($kunci == 0 || $kunci <= 3) {
                        $prsn1 +=  $taks;
                      } elseif ($kunci == 4 || $kunci <= 10) {
                        $prsn2 +=  $taks;
                      } elseif ($kunci == 11 || $kunci <= 12) {
                        $prsn3 +=  $taks;
                      } elseif ($kunci == 13 || $kunci <= 16) {
                        $prsn4 +=  $taks;
                      }
                      $filter_persen1 = bagi_kali_2v_100($prsn1, $total_filter);
                      $filter_persen2 = bagi_kali_2v_100($prsn2, $total_filter);
                      $filter_persen3 = bagi_kali_2v_100($prsn3, $total_filter);
                      $filter_persen4 = bagi_kali_2v_100($prsn4, $total_filter);

                      $data[$key]['filter_ton1'] = $prsn1;
                      $data[$key]['filter_ton2'] = $prsn2;
                      $data[$key]['filter_ton3'] = $prsn3;
                      $data[$key]['filter_ton4'] = $prsn4;
                      $data[$key]['filter_persen1'] = number_format($filter_persen1);
                      $data[$key]['filter_persen2'] = number_format($filter_persen2);
                      $data[$key]['filter_persen3'] = number_format($filter_persen3);
                      $data[$key]['filter_persen4'] = number_format($filter_persen4);

                      $data[$key]['total_filter'] = $total_filter;
                      $data[$key]['detail_filter'][$kunci]['filter_jam'] = $taks;
                    }
                  }


                  // AKTUAL
                  $total_actual = 0;
                  $rit_intn_sd = 0;
                  $prsn1 = 0;
                  $prsn2 = 0;
                  $prsn3 = 0;
                  $prsn4 = 0;

                  foreach ($tgl as $kunci => $r) {
                    $hasil = get_btec_estate_mill_v3($r['ril'], $r['jama'], $r['jamb'], $get_mill_list, $tp['unit']);
                    $act_jam = $hasil['ton_intn'];
                    $rtint = $hasil['rit_intn'];

                    $total_actual += $hasil['ton_intn'];  // * 1000;
                    $rit_intn_sd += $hasil['rit_intn'];
                    $prsn1 += $hasil['p1']; // * 1000;
                    $prsn2 += $hasil['p2'];
                    $prsn3 += $hasil['p3']; // * 1000;
                    $prsn4 += $hasil['p4'];

                    $act_persen1 = bagi_kali_2v_100($prsn1, $total_actual);
                    $act_persen2 = bagi_kali_2v_100($prsn2, $total_actual);
                    $act_persen3 = bagi_kali_2v_100($prsn3, $total_actual);
                    $act_persen4 = bagi_kali_2v_100($prsn4, $total_actual);

                    $data[$key]['act_ton1'] = $prsn1;
                    $data[$key]['act_ton2'] = $prsn2;
                    $data[$key]['act_ton3'] = $prsn3;
                    $data[$key]['act_ton4'] = $prsn4;
                    $data[$key]['act_persen1'] = number_format($act_persen1);
                    $data[$key]['act_persen2'] = number_format($act_persen2);
                    $data[$key]['act_persen3'] = number_format($act_persen3);
                    $data[$key]['act_persen4'] = number_format($act_persen4);
                    $data[$key]['total_actual'] = $total_actual;
                    $data[$key]['rit_intn_sd'] = $rit_intn_sd;
                    $data[$key]['detail_aktual'][$kunci]['act_jam'] = $act_jam;
                    $data[$key]['detail_aktual'][$kunci]['rtint'] = $rtint;
                  }

                  $prsn1 = 0;
                  $prsn2 = 0;
                  $prsn3 = 0;
                  $prsn4 = 0;
                  foreach ($tgl as $kunci => $r) {
                    $act_jam = $data[$key]['detail_aktual'][$kunci]['act_jam'];
                    $filter_jam = $data[$key]['detail_filter'][$kunci]['filter_jam'];

                    $act_total = $data[$key]['total_actual'];
                    $filter_total = $data[$key]['total_filter'];

                    $total_var = bagi_kali_2v_100($act_total, $filter_total);
                    $var_jam = bagi_kali_2v_100($act_jam, $filter_jam);
                    $prsn1 = bagi_kali_2v_100($data[$key]['act_ton1'], $data[$key]['filter_ton1']);
                    $prsn2 = bagi_kali_2v_100($data[$key]['act_ton2'], $data[$key]['filter_ton2']);
                    $prsn3 = bagi_kali_2v_100($data[$key]['act_ton3'], $data[$key]['filter_ton3']);
                    $prsn4 = bagi_kali_2v_100($data[$key]['act_ton4'], $data[$key]['filter_ton4']);

                    $var_persen1 = $data[$key]['act_persen1'] - $data[$key]['filter_persen1'];
                    $var_persen2 = $data[$key]['act_persen2'] - $data[$key]['filter_persen2'];
                    $var_persen3 = $data[$key]['act_persen3'] - $data[$key]['filter_persen3'];
                    $var_persen4 = $data[$key]['act_persen4'] - $data[$key]['filter_persen4'];

                    $data[$key]['var_ton1'] = $prsn1;
                    $data[$key]['var_ton2'] = $prsn2;
                    $data[$key]['var_ton3'] = $prsn3;
                    $data[$key]['var_ton4'] = $prsn4;
                    $data[$key]['var_persen1'] = number_format($var_persen1);
                    $data[$key]['var_persen2'] = number_format($var_persen2);
                    $data[$key]['var_persen3'] = number_format($var_persen3);
                    $data[$key]['var_persen4'] = number_format($var_persen4);
                    $data[$key]['total_var'] = $total_var;
                    $data[$key]['detail_var'][$kunci]['var_jam'] = $var_jam;
                  }

                  $style = strukturColor($key, $tp['unit'], $pu, 'bold');
                  $bb = $style['bb'];
                  $tebal = $style['tebal'];
                  $data[$key]['bgr'] = $bb;
                  $data[$key]['bold'] = $tebal;
                }
                // print_r($data_unit);
                foreach ($data as $key => $row) {
                ?>
                  <tr style="border: 1px solid black">
                    <td rowspan="3" class="td1" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center; background-color:<?= $row['bgr'] ?>;font-weight:<?= $row['bold'] ?>"><?= uk($row['unit']) ?></td>
                    <td rowspan="3" class="td2" style="vertical-align:middle;text-align:center; background-color:<?= $row['bgr'] ?>;font-weight:<?= $row['bold'] ?>"><?= $row['tpht'] == 0 ? '' : $row['tpht']; ?></td>
                    <td rowspan="3" class="td3" style="vertical-align:middle;text-align:center; background-color:<?= $row['bgr'] ?>;font-weight:<?= $row['bold'] ?>"><?= $row['jarak_pks'] == 0 ? '' : number_format($row['jarak_pks'], 0, ',', '.'); ?></td>
                    <td rowspan="3" class="td" style="vertical-align:middle;text-align:center; background-color:<?= $row['bgr'] ?>;font-weight:<?= $row['bold'] ?>"><?= $row['budget'] == 0 ? '' : number_format($row['budget'], 0, ',', '.'); ?></td>
                    <td rowspan="3" class="td" style="vertical-align:middle;text-align:center;background-color:<?= $row['bgr'] ?>;font-weight:<?= $row['bold'] ?>"><?= $row['taksasi'] == 0 ? '' : number_format($row['taksasi'], 0, ',', '.'); ?></td>
                    <td rowspan="3" class="td" style="vertical-align:middle;text-align:center; background-color:<?= $row['bgr'] ?>;font-weight:<?= $row['bold'] ?>"><?= $row['kanban'] == 0 ? '' : number_format($row['kanban'], 0, ',', '.'); ?></td>

                    <td class="td" style="vertical-align:middle;text-align:center;background-color:<?= $row['bgr'] ?>"><?= ucwords($target_selected) ?></td>
                    <?php $n = 0;
                    foreach ($row['detail_filter'] as $y) {
                      $n++;
                      if ($n > 13) {
                        $wn = 'red';
                      } else {
                        $wn = 'black';
                      } ?>
                      <td class="td" style="vertical-align:middle;text-align:right;color:<?= $wn ?>;background-color:<?= $row['bgr'] ?>"><?= $y['filter_jam'] == 0 ? '' : number_format($y['filter_jam'], 0, ',', '.'); ?></td>
                    <?php
                    } ?>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $row['bgr'] ?>;font-weight:bold">
                      <?= $row['total_filter'] == 0 ? '' : number_format($row['total_filter'], 0, ',', '.'); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $row['bgr'] ?>;">
                      <?= $row['filter_ton1'] == 0 ? '' : number_format($row['filter_ton1'], 0, ',', '.') ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $row['bgr'] ?>;font-weight:bold;"><?= $row['filter_persen1'] == 0 ? '' : number_format($row['filter_persen1'], 0, ',', '.') ?></td>

                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $row['bgr'] ?>;">
                      <?= $row['filter_ton2'] == 0 ? '' : number_format($row['filter_ton2'], 0, ',', '.') ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $row['bgr'] ?>;font-weight:bold;"><?= $row['filter_persen2'] == 0 ? '' : number_format($row['filter_persen2'], 0, ',', '.') ?></td>

                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $row['bgr'] ?>;">
                      <?= $row['filter_ton3'] == 0 ? '' : number_format($row['filter_ton3'], 0, ',', '.') ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $row['bgr'] ?>;font-weight:bold;"><?= $row['filter_persen3'] == 0 ? '' : number_format($row['filter_persen3'], 0, ',', '.') ?></td>

                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $row['bgr'] ?>;color:red">
                      <?= $row['filter_ton4'] == 0 ? '' : number_format($row['filter_ton4'], 0, ',', '.') ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $row['bgr'] ?>;font-weight:bold;color:red"><?= $row['filter_persen4'] == 0 ? '' : number_format($row['filter_persen4'], 0, ',', '.') ?></td>


                  <tr>

                    <td class="td" style="left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?= $row['bgr'] ?>">Aktual</td>
                    <?php $n = 0;
                    foreach ($row['detail_aktual'] as $y) {
                      $n++;
                      if ($n > 13) {
                        $wn = 'red';
                      } else {
                        $wn = 'black';
                      } ?>
                      <td class="td" style="vertical-align:middle;text-align:right;color:<?= $wn ?>;background-color:<?= $row['bgr'] ?>"><?= $y['act_jam'] == 0 ? '' : number_format($y['act_jam'], 0, ',', '.'); ?></td>
                    <?php
                    } ?>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $row['bgr'] ?>;font-weight:bold">
                      <?= $row['total_actual'] == 0 ? '' : number_format($row['total_actual'], 0, ',', '.'); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $row['bgr'] ?>;">
                      <?= $row['act_ton1'] == 0 ? '' : number_format($row['act_ton1'], 0, ',', '.') ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $row['bgr'] ?>;font-weight:bold;"><?= $row['act_persen1'] == 0 ? '' : number_format($row['act_persen1'], 0, ',', '.') ?></td>

                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $row['bgr'] ?>;">
                      <?= $row['act_ton2'] == 0 ? '' : number_format($row['act_ton2'], 0, ',', '.') ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $row['bgr'] ?>;font-weight:bold;"><?= $row['act_persen2'] == 0 ? '' : number_format($row['act_persen2'], 0, ',', '.') ?></td>

                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $row['bgr'] ?>;">
                      <?= $row['act_ton3'] == 0 ? '' : number_format($row['act_ton3'], 0, ',', '.') ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $row['bgr'] ?>;font-weight:bold;"><?= $row['act_persen3'] == 0 ? '' : number_format($row['act_persen3'], 0, ',', '.') ?></td>

                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $row['bgr'] ?>;color:red">
                      <?= $row['act_ton4'] == 0 ? '' : number_format($row['act_ton4'], 0, ',', '.') ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $row['bgr'] ?>;font-weight:bold;color:red"><?= $row['act_persen4'] == 0 ? '' : number_format($row['act_persen4'], 0, ',', '.') ?></td>


                  </tr>
                  <tr>

                    <td class="td" style="font-weight:bold;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:#d6fcd4">Varian</td>
                    <?php $n = 0;
                    foreach ($row['detail_var'] as $y) {
                      $n++;
                      if ($n > 13) {
                        $wn = 'red';
                      } else {
                        $wn = 'black';
                      } ?>
                      <td class="td" style="font-weight:bold;vertical-align:middle;text-align:right;color:<?= $wn ?>;background-color:#d6fcd4"><?= $y['var_jam'] == 0 ? '' : number_format($y['var_jam'], 0, ',', '.') . '%'; ?></td>
                    <?php
                    } ?>
                    <td class="td" style="font-weight:bold;vertical-align:middle;text-align:right;background-color:#d6fcd4;font-weight:bold">
                      <?= $row['total_var'] == 0 ? '' : number_format($row['total_var'], 0, ',', '.') . '%'; ?></td>
                    <td class="td" style="font-weight:bold;vertical-align:middle;text-align:right;background-color:#d6fcd4;">
                      <?= $row['var_ton1'] == 0 ? '' : number_format($row['var_ton1'], 0, ',', '.') . '%' ?></td>
                    <td class="td" style="font-weight:bold;vertical-align:middle;text-align:right;background-color:#d6fcd4;font-weight:bold;"><?= $row['var_persen1'] == 0 ? '' : number_format($row['var_persen1'], 0, ',', '.') ?></td>

                    <td class="td" style="font-weight:bold;vertical-align:middle;text-align:right;background-color:#d6fcd4;">
                      <?= $row['var_ton2'] == 0 ? '' : number_format($row['var_ton2'], 0, ',', '.') . '%' ?></td>
                    <td class="td" style="font-weight:bold;vertical-align:middle;text-align:right;background-color:#d6fcd4;font-weight:bold;"><?= $row['var_persen2'] == 0 ? '' : number_format($row['var_persen2'], 0, ',', '.') ?></td>

                    <td class="td" style="font-weight:bold;vertical-align:middle;text-align:right;background-color:#d6fcd4;">
                      <?= $row['var_ton3'] == 0 ? '' : number_format($row['var_ton3'], 0, ',', '.') . '%' ?></td>
                    <td class="td" style="font-weight:bold;vertical-align:middle;text-align:right;background-color:#d6fcd4;font-weight:bold;"><?= $row['var_persen3'] == 0 ? '' : number_format($row['var_persen3'], 0, ',', '.') ?></td>

                    <td class="td" style="font-weight:bold;vertical-align:middle;text-align:right;background-color:#d6fcd4;color:red">
                      <?= $row['var_ton4'] == 0 ? '' : number_format($row['var_ton4'], 0, ',', '.') . '%' ?></td>
                    <td class="td" style="font-weight:bold;vertical-align:middle;text-align:right;background-color:#d6fcd4;font-weight:bold;color:red"><?= $row['var_persen4'] == 0 ? '' : number_format($row['var_persen4'], 0, ',', '.') ?></td>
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
    const col2Width = document.querySelector('.tph').offsetWidth;
    const col3Width = document.querySelector('.jarak').offsetWidth;
    const td1Width = document.querySelector('.td1').offsetWidth;
    const td2Width = document.querySelector('.td2').offsetWidth;
    const td3Width = document.querySelector('.td3').offsetWidth;
    document.documentElement.style.setProperty('--col1-width', `${col1Width}px`);
    document.documentElement.style.setProperty('--col2-width', `${col2Width}px`);
    document.documentElement.style.setProperty('--col3-width', `${col3Width}px`);
    document.documentElement.style.setProperty('--td1-width', `${td1Width}px`);
    document.documentElement.style.setProperty('--td2-width', `${td2Width}px`);
    document.documentElement.style.setProperty('--td3-width', `${td3Width}px`);
    // }
  }

  $(document).ready(handleResize);
  $(window).resize(handleResize);
</script>