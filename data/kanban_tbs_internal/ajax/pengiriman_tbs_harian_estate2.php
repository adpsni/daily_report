<?php
include '../../conn.php';
include '../../fungsi_new.php';
include '../../api/oss.php';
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
$pu0 = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE (nama_provinsi='$pu' or class='$pu' or nama_region='$pu' or nama_unit='$pu') AND kelompok='Estate'");
if (mysqli_num_rows($pu0) == 0) {
  $pu = 'BGA';
} else {
  $pu = $pu;
}

$shw = 'Jam';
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
if ($w0 <= 10) {
  $wa = 1;
  $wb = 10;
} else {
  $wa = 1;
  $wb = $w0;
}
$bi = 'b' . $bln1;
// date("Y-m-d h:i:s");

$ril = $thn1 . '-' . $xb0 . '-' . $w0;
$jam_detail = array();
for ($ms = 1; $ms <= 10; $ms++) {
  if ($ms == 1) {
    $jama = 0;
    $jamb = 6;
    $shw = '00.01<br>06.00';
  } elseif ($ms == 2) {
    $jama = 6;
    $jamb = 8;
    $shw = '06.01<br>08.00';
  } elseif ($ms == 3) {
    $jama = 8;
    $jamb = 10;
    $shw = '08.01<br>10.00';
  } elseif ($ms == 4) {
    $jama = 10;
    $jamb = 12;
    $shw = '10.01<br>12.00';
  } elseif ($ms == 5) {
    $jama = 12;
    $jamb = 14;
    $shw = '12.01<br>14.00';
  } elseif ($ms == 6) {
    $jama = 14;
    $jamb = 16;
    $shw = '14.01<br>16.00';
  } elseif ($ms == 7) {
    $jama = 16;
    $jamb = 18;
    $shw = '16.01<br>18.00';
  } elseif ($ms == 8) {
    $jama = 18;
    $jamb = 20;
    $shw = '18.01<br>20.00';
  } elseif ($ms == 9) {
    $jama = 20;
    $jamb = 22;
    $shw = '20.01<br>22.00';
  } elseif ($ms == 10) {
    $jama = 22;
    $jamb = 24;
    $shw = '22.01<br>24.00';
  }

  array_push($jam_detail, array('jama' => "$jama", 'jamb' => "$jamb", "ril" => "$ril", 'shw' => $shw));
}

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
          <!-- <div class="text-white text-center fw-bold" style="background-color:#0f8a88; display: flex; justify-content: center; align-items: center;">

            <h2 style="letter-spacing: 5px;padding-top:5px">KANBAN PENGIRIMAN TBS INTERNAL DI PKS - <?= strtoupper(string_tgl_indo($pi)) ?></h2>
          </div> -->
          <div class="table-responsive">
            <table id="kanbanEstate2" class="table-hover table-bordered" width="100%">
              <thead class="bg-primary">
                <tr class="text-white bg-primary" style="border: 1px solid black">
                  <th class="text-white" style="background-color:#0f8a88;position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">UNIT</th>
                  <th class="text-white" style="background-color:#0f8a88;position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">RUT</th>
                  <th class="text-white" style="background-color:#0f8a88;vertical-align:middle;text-align:center" rowspan="3">LUAS<br>TSM</th>
                  <th class="text-white" style="background-color:#0f8a88;vertical-align:middle;text-align:center;" width="100" rowspan="3">JARAK<br>PKS<br>(Km)</th>
                  <th class="text-white" style="background-color:#0f8a88;vertical-align:middle;text-align:center;" width="100" rowspan="3">BGT<br>HARIAN<br>(Ton)</th>
                  <th class="text-white p-2" style="background-color:#0f8a88;vertical-align:middle;text-align:center;" colspan="10">KOMPOSISI JAM PENGIRIMAN TBS (Ton)</th>

                  <th class="text-white" style="background-color:#0f8a88;vertical-align:middle;text-align:center;color:white" colspan="3">TOTAL</th>
                  <th class="text-white" style="background-color:#0f8a88;vertical-align:middle;text-align:center;color:white" colspan="6">% JAM KIRIM</th>
                </tr>
                <tr>
                  <?php
                  $n = 0;
                  foreach ($jam_detail as $key => $val) {
                    $n++;
                    if ($n > 7) {
                      $wn = 'red';
                    } else {
                      $wn = 'white';
                    }
                    echo '<th class="bg-info" style="vertical-align:middle;color:' . $wn . ';text-align:center;" rowspan="2">' . $val['shw'] . '</th>';
                  }
                  ?>
                  <th class="text-white" style="background-color:#0f8a88;vertical-align:middle;text-align:center;" rowspan="2">Ton</th>
                  <th class="text-white" style="background-color:#0f8a88;vertical-align:middle;text-align:center;" rowspan="2">Rit</th>
                  <th class="text-white" style="background-color:#0f8a88;vertical-align:middle;text-align:center;" rowspan="2">Ach</th>
                  <th class="text-white" style="vertical-align:middle;text-align:center; background-color:#7f7f7f" colspan="2">00:01 - 08:00</th>
                  <th class="text-white" style="vertical-align:middle;text-align:center; background-color:#4472c4" colspan="2">08:01 - 18:00</th>
                  <th class="text-white" style="vertical-align:middle;text-align:center; background-color:red" colspan="2">&gt; 18:01</th>
                </tr>
                <tr>
                  <th class="text-white" style="vertical-align:middle;text-align:center; background-color:#7f7f7f">Ton</th>
                  <th class="text-white" style="vertical-align:middle;text-align:center; background-color:#7f7f7f">%</th>
                  <th class="text-white" style="vertical-align:middle;text-align:center; background-color:#4472c4">Ton</th>
                  <th class="text-white" style="vertical-align:middle;text-align:center; background-color:#4472c4">%</th>
                  <th class="text-white" style="vertical-align:middle;text-align:center; background-color:red">Ton</th>
                  <th class="text-white" style="vertical-align:middle;text-align:center; background-color:red">%</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $tgl = [];
                foreach ($jam_detail as $r) {
                  $tgl[] = ['jama' => $r['jama'], 'jamb' => $r['jamb'], 'ril' => $r['ril']];
                }

                $date = "(hour(b.dateout) >= '" . $jam_detail[0]['jama'] . "' AND hour(b.dateout) < '" . $jam_detail[9]['jamb'] . "' AND left(b.dateout, 10) = '" . $jam_detail[0]['ril'] . "')";

                $tahun_sekarang = date('Y');
                $data_reg = get_estate($pu);
                $rg = $data_reg['data_region'];
                $where = $data_reg['where'];
                $field = field('Estate');
                $field_btech = $field['field_btech'];
                $field_harian = $field['hari'];
                $field_bulanan = $field['bulan'];
                $field_monthly_target = $field['field_monthly_target'];
                $field_kom_kanban = $field['kom_kanban'];

                $field_btech = "a.nama_provinsi as id_lokasi,a.cluster_region, a.class, a.nama_region as id_region, a.kelompok, a.status as status_region, b.ticket, b.nospb, b.transaksi, b.datein, b.dateout, b.mill, b.traksi, b.estate, b.status, b.kendaraan, b.driver, b.jjg, b.wei1st,b.wei2nd,b.netto,b.int_ext,b.jam,b.status_wb";

                $field_harian = "b.tahun, b.periode, a.nama_provinsi as id_lokasi,a.cluster_region, a.class, a.nama_region as id_region,a.kelompok,a.status as status_region, b.estate, b.ket, b.id_detail, b.detail, b.status,b.tgl1,b.tgl2,b.tgl3,b.tgl4,b.tgl5,b.tgl6,b.tgl7,b.tgl8,b.tgl9,b.tgl10,b.tgl11,b.tgl12,b.tgl13,b.tgl14,b.tgl15,b.tgl16,b.tgl17,b.tgl18,b.tgl19,b.tgl20,b.tgl21,b.tgl22,b.tgl23,b.tgl24,b.tgl25,b.tgl26,b.tgl27,b.tgl28,b.tgl29,b.tgl30,b.tgl31,b.total";

                $field_bulanan = "b.tahun, a.nama_provinsi as id_lokasi,a.cluster_region, a.class, a.nama_region as id_region,a.kelompok,a.status as status_region, b.estate, b.ket, b.id_detail, b.detail, b.status,b.b1,b.b2,b.b3,b.b4,b.b5,b.b6,b.b7,b.b8,b.b9,b.b10,b.b11,b.b12,b.total";

                $field_monthly_target = "b.tahun, a.nama_provinsi as id_lokasi,a.cluster_region, a.class, a.nama_region as id_region,a.kelompok,a.status as status_region, b.unit, b.keterangan, b.id_detail, b.detail, b.areal, b.sat, b.b1,b.b2,b.b3,b.b4,b.b5,b.b6,b.b7,b.b8,b.b9,b.b10,b.b11,b.b12,b.total";

                $periode = 'CW1';
                $q_thn_kanban = mysqli_query($conn_master, "SELECT MAX(tahun) AS max_tahun FROM kanban.komitmen_kanban_sistem");
                $r_thn_kanban = mysqli_fetch_assoc($q_thn_kanban);
                $thn_kanban = !empty($r_thn_kanban['max_tahun']) ? $r_thn_kanban['max_tahun'] : $thn1;

                $tbl_kom_kanban = mysqli_query($conn_master, "SELECT $field_kom_kanban FROM master_data.master_unit_usaha a INNER JOIN kanban.komitmen_kanban_sistem b ON b.pks = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn_kanban' AND b.periode='$periode' AND $where");

                $tbl_budget_harian = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_budget_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Budget' and b.id_detail='PRDT' AND $where");

                $fields_atp = [];
                $fields_rtp = [];
                for ($i = 1; $i <= $bln1; $i++) {
                  $fields_atp[] = "atp_rpt$i";
                  $fields_rtp[] = "rtp_rpt$i";
                }
                $sum_atp = implode("+", $fields_atp);
                $sum_rtp = implode("+", $fields_rtp);

                $tbl_est_ha_tsm_thi = mysqli_query($conn_monthly, "SELECT a.nama_provinsi AS id_lokasi, a.cluster_region, a.class, a.nama_region AS id_region, a.kelompok, a.status, a.nama_unit AS estate, IFNULL(sum_tsm,0) - IFNULL(b.sum_atp,0) AS actual, IFNULL(sum_tsm,0) - IFNULL(b.sum_rtp,0) AS rencana FROM master_data.master_unit_usaha a
                LEFT JOIN ( SELECT unit, tahun, SUM($bi) AS sum_tsm FROM db_monthly_report.tbl_monthly_estate WHERE tahun='$thn1' AND id_detail='ESTLSTM' GROUP BY unit, tahun) c ON c.unit = a.nama_unit AND c.tahun='$thn1'
                LEFT JOIN (SELECT unit, tahun, SUM($sum_atp) AS sum_atp, SUM($sum_rtp) AS sum_rtp FROM db_monthly_report.tbl_blok_replanting WHERE tahun='$thn1'GROUP BY unit, tahun) b ON b.unit = a.nama_unit AND b.tahun='$thn1' WHERE a.kelompok='Divisi'AND a.status='Y' AND a.tahun='$tahun_sekarang' AND $where ");

                $data_rut = sph_rut_oss($thn1, 'RUT');

                $db_produksi_btec = mysqli_query($conn, "SELECT $field_btech FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_btec b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND $date AND $where");


                $data = [];
                foreach ($rg as $key => $tp) {
                  $data[$key] = $tp;
                  $region = $tp['nama_region'];
                  $no++;

                  $luas_tsm = get_sum_bi2('actual', $tbl_est_ha_tsm_thi, $region);
                  $rut = get_sum_bi_avarage('rut_tsm', $data_rut, $region);
                  $data[$key] += ['rut' => $rut, 'luas_tsm' => $luas_tsm];

                  $datas = [];

                  $ton_intn_sd = 0;
                  $rit_intn_sd = 0;
                  $ton_group1 = 0;
                  $ton_group2 = 0;
                  $ton_group3 = 0;
                  foreach ($tgl as $kunci => $r) {
                    $hasil = get_btec_estate_mill_v2($r['ril'], $r['jama'], $r['jamb'], $db_produksi_btec,  $region);
                    $hrint = $hasil['ton_intn'];
                    $rtint = $hasil['rit_intn'];

                    $ton_intn_sd += $hasil['ton_intn'];  // * 1000;
                    $rit_intn_sd += $hasil['rit_intn'];
                    
                    if ($kunci == 0 || $kunci == 1) {
                      $ton_group1 += $hasil['ton_intn'];
                    } elseif ($kunci >= 2 && $kunci <= 6) {
                      $ton_group2 += $hasil['ton_intn'];
                    } else {
                      $ton_group3 += $hasil['ton_intn'];
                    }

                    $data[$key]['ton_intn_sd'] = $ton_intn_sd;
                    $data[$key]['rit_intn_sd'] = $rit_intn_sd;
                    $data[$key]['detail'][$kunci]['hrint'] = $hrint;
                    $data[$key]['detail'][$kunci]['rtint'] = $rtint;
                  }

                  $persen_group1 = bagi_kali_2v_100($ton_group1, $ton_intn_sd);
                  $persen_group2 = bagi_kali_2v_100($ton_group2, $ton_intn_sd);
                  $persen_group3 = bagi_kali_2v_100($ton_group3, $ton_intn_sd);

                  $data[$key]['ton_group1'] = $ton_group1;
                  $data[$key]['persen_group1'] = $persen_group1;
                  $data[$key]['ton_group2'] = $ton_group2;
                  $data[$key]['persen_group2'] = $persen_group2;
                  $data[$key]['ton_group3'] = $ton_group3;
                  $data[$key]['persen_group3'] = $persen_group3;
                  $jarak_pks = get_sum_hi_mill_var_avg('jarak_pks', $tbl_kom_kanban, $region);
                  $target = get_sum_hi($ptg1, $tbl_budget_harian, $region);
                  $ach = ach($ton_intn_sd, $target);
                  $data[$key]['jarak_pks'] = $jarak_pks;
                  $data[$key]['target_harian'] = $target;
                  $data[$key]['ach'] = $ach;
                }

                foreach ($data as $key => $row) {
                  $style = strukturColor($key, $row['nama_region'], $pu, 'strong');
                  $bb = $style['bb'];
                  $tebal = $style['tebal'];
                ?>

                  <tr style="border: 1px solid black">
                    <td style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?= $bb ?>" nowrap><?= uk($row['nama_region']) ?></td>
                    <td style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:right;background-color:<?= $bb ?>"><?= number_format($row['rut'], 2, ',', '.') ?></td>
                    <td style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>"><?= number_format($row['luas_tsm'], 0, ',', '.') ?></td>
                    <td style="vertical-align:middle;text-align:center;background-color:<?= $bb ?>"><?= $row['jarak_pks'] == 0 ? '' : number_format($row['jarak_pks'], 0, ',', '.') ?></td>
                    <td style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>"><?= $row['target_harian'] == 0 ? '' : number_format($row['target_harian'], 0, ',', '.') ?></td>
                    <?php

                    $n = 0;
                    foreach ($row['detail'] as $y) {
                      $n++;
                      if ($n > 7) {
                        $wn = 'red';
                      } else {
                        $wn = 'black';
                      }
                    ?>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>;color:<?= $wn ?>">
                        <?= ($y['hrint'] == 0) ? '' : number_format($y['hrint'], 0, ',', '.'); ?>
                      </td>
                    <?php } ?>

                    <td class="td" style="font-weight:bold;vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
                      <?= ($row['ton_intn_sd'] == 0) ? '' : number_format($row['ton_intn_sd'], 0, ',', '.'); ?>
                    </td>

                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
                      <?= ($row['rit_intn_sd'] == 0) ? '' : number_format($row['rit_intn_sd'], 0, ',', '.'); ?>
                    </td>
                    <td class="td" style="font-weight:bold;vertical-align:middle;text-align:right;background-color:<?php echo bg_grwn($row['ach']) ?>;color:<?php echo fn_font($row['ach']) ?>">
                      <?= ($row['ach'] == 0) ? '' : number_format($row['ach'], 0, ',', '.'); ?>
                    </td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
                      <?= ($row['ton_group1'] == 0) ? '' : number_format($row['ton_group1'], 0, ',', '.'); ?>
                    </td>
                    <td class="td" style="font-weight:bold;vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
                      <?= ($row['persen_group1'] == 0) ? '' : number_format($row['persen_group1'], 0, ',', '.'); ?>
                    </td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
                      <?= ($row['ton_group2'] == 0) ? '' : number_format($row['ton_group2'], 0, ',', '.'); ?>
                    </td>
                    <td class="td" style="font-weight:bold;vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
                      <?= ($row['persen_group2'] == 0) ? '' : number_format($row['persen_group2'], 0, ',', '.'); ?>
                    </td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>;color:red">
                      <?= ($row['ton_group3'] == 0) ? '' : number_format($row['ton_group3'], 0, ',', '.'); ?>
                    </td>
                    <td class="td" style="font-weight:bold;vertical-align:middle;text-align:right;background-color:<?= $bb ?>;color:red">
                      <?= ($row['persen_group3'] == 0) ? '' : number_format($row['persen_group3'], 0, ',', '.'); ?>
                    </td>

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
  $(document).ready(function() {
    var table = $('#kanbanEstate2').DataTable({
      // "lengthMenu": [],
      "searching": false,
      "dom": 'lrtip',
      "iDisplayLength": -1,
      "processing": true,
      bSort: false,
      fixedColumns: true,
      fixedColumns: {
        left: 2
      },
    });
  });
</script>