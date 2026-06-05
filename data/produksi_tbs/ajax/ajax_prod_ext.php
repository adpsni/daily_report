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
if (date('d', strtotime($pi)) == '31') {
  $bln = date('m', strtotime('-31 days', strtotime($pi)));
} else {
  $bln = date('m', strtotime('-1 month', strtotime($pi)));
}
if (substr($bln, 0, 1) == 0) {
  $bln2 = substr($bln, 1);
} else {
  $bln2 = $bln;
}
$thn2 = date('Y', strtotime('-1 year', strtotime($pi)));

$bl = 'b' . $bln2;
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
                <tr class="text-white" style="border: 1px solid black">
                  <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">UNIT</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="3">TPH</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">AKTUAL</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">BUDGET</th>
                  <th style="vertical-align:middle;text-align:center" colspan="12">PRODUKSI <?php echo $thn1 ?></th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">GROWTH (%)</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">ACH (%)</th>
                <tr class="text-white bg-primary" style="border: 1px solid black">
                  <th style="vertical-align:middle;text-align:center" colspan="3"><?php echo $thn2 ?></th>
                  <th style="vertical-align:middle;text-align:center" colspan="2"><?php echo $thn1 ?></th>
                  <th style="vertical-align:middle;text-align:center" colspan="9">AKTUAL BULAN INI PERTANGGAL</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">TOTAL</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2"><?php echo $thn2 ?></th>
                  <th style="vertical-align:middle;text-align:center"><?php echo $thn1 ?></th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">vs BGT</th>
                <tr class="text-white bg-primary" style="border: 1px solid black">
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">sdBL</th>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                  <?php
                  if ($w0 <= 5) {
                    $wa = 1;
                    $wb = 5;
                  } else {
                    $wa = $w0 - 4;
                    $wb = $w0;
                  }
                  for ($ms = $wa; $ms <= $wb; $ms++) {
                    $hari = $thn1 . '-' . $bln1 . '-' . $ms;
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
                    echo '<th style="vertical-align:middle;color:' . $tm . ';background:' . $tm2 . ';text-align:center">' . hari($hari) . '<br><strong>' . $ms . '</strong></th>';
                  } ?>

                  <th style="vertical-align:middle;text-align:center">Hi</th>
                  <th style="vertical-align:middle;text-align:center">HL</th>
                  <th style="vertical-align:middle;text-align:center">Var</th>
                  <th style="vertical-align:middle;text-align:center">Hi-HL</th>
                  <th style="vertical-align:middle;text-align:center">BL</th>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                  <th style="vertical-align:middle;text-align:center">Bi-BL</th>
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
                $field_harian_ext = $field['hari_tbl_external'];
                $field_mill_bgt = $field['field_mill_bgt'];


                $tabel_mill_bulanan = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='TBSE' AND $where");

                $tabel_mill_bulanan_thl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='TBSE' AND $where");

                $tabel_mill_budget_bulanan = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' and b.id_detail='TBSE' AND $where");

                $tabel_prod_btect_harian = mysqli_query($conn, "SELECT $field_harian_ext FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_btec_eksternal_harian b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND $where");

                $tabel_prod_btect_harian_thl = mysqli_query($conn, "SELECT $field_harian_ext FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_btec_eksternal_harian b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' AND $where");

                $tabel_mill_sistem_harian = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Budget' AND b.id_detail='TBSE' AND $where");

                $tabel_mill_budget = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Budget' AND b.id_detail='TPHT' AND $where");


                $data = [];
                // NAMA UNIT
                foreach ($rg as $key => $val) {
                  $data[$key] = $val;
                  $region = $val['nama_region'];
                  $no++;

                  $tph = get_sum_bgt_mill($tabel_mill_budget, $region);
                  $data[$key] += ['tph' => $tph];
                  $hi_hl = get_sum_hi_mill_2($ptg1, $ptg2, $tabel_prod_btect_harian, $region);
                  $hi =  $hi_hl['hi'];
                  $hl =  $hi_hl['hl'];

                  $bll = get_bi_bl($bl, $tabel_mill_bulanan, $region);
                  $atlsdhi = get_sum_tsdhi_mill($w0, $tabel_prod_btect_harian_thl, $region);
                  $atisdhi = get_sum_tsdhi_mill($w0, $tabel_prod_btect_harian, $region);
                  $btisdhi = get_sum_tsdhi_mill($w0, $tabel_mill_sistem_harian, $region);
                  $atlsdbl = get_sum_sbi_mill($bln1, $tabel_mill_bulanan_thl, $region);
                  $atisdbl = get_sum_sbi_mill($bln1, $tabel_mill_bulanan, $region);
                  $btisdbl = get_sum_sbi_mill($bln1, $tabel_mill_budget_bulanan, $region);

                  $data[$key] += ['hi' => $hi, 'hl' => $hl, 'bll' => $bll, 'atlsdhi' => $atlsdhi, 'atisdhi' => $atisdhi, 'btisdhi' => $btisdhi, 'atlsdbl' => $atlsdbl, 'atisdbl' => $atisdbl, 'btisdbl' => $btisdbl];

                  if ($w0 <= 5) {
                    $wa = 1;
                    $wb = 5;
                  } else {
                    $wa = $w0 - 4;
                    $wb = $w0;
                  }
                  for ($ms = $wa; $ms <= $wb; $ms++) {
                    $prd = 'tgl' . $ms;
                    $prd0 = get_sum_hi_mill($prd, $tabel_prod_btect_harian, $region);
                    $prd2 = $prd0;
                    $data[$key]['data_aktual'][] = ['prd2' => $prd2];
                  }
                  $atlsdbi = $atlsdbl + $atlsdhi;
                  $atisdbi = $atisdbl + $atisdhi;
                  $btisdbi = $btisdbl + $btisdhi;

                  if ($hi == 0 or $hl == 0) {
                    $kurang = 0;
                  } else {
                    $kurang = round(($hi - $hl), 2);
                  }
                  if ($atlsdhi == 0 or $atisdhi == 0) {
                    $persdhi = 0;
                  } else {
                    $persdhi = round(($atisdhi / $atlsdhi) * 100, 2);
                  }
                  if ($atlsdbi == 0 or $atisdbi == 0) {
                    $persdbi = 0;
                  } else {
                    $persdbi = round(($atisdbi / $atlsdbi) * 100, 2);
                  }
                  if ($atisdhi == 0 or $bll == 0) {
                    $bibl = 0;
                  } else {
                    $bibl = round(($atisdhi / $bll) * 100, 2);
                  }
                  if ($btisdhi == 0 or $atisdhi == 0) {
                    $persdhib = 0;
                  } else {
                    $persdhib = round(($atisdhi / $btisdhi) * 100, 2);
                  }
                  if ($btisdbi == 0 or $atisdbi == 0) {
                    $persdbib = 0;
                  } else {
                    $persdbib = round(($atisdbi / $btisdbi) * 100, 2);
                  }
                  $data[$key] += [
                    'kurang' => $kurang,
                    'persdhi' => $persdhi,
                    'persdbi' => $persdbi,
                    'bibl' => $bibl,
                    'gpersdhi' => $gpersdhi,
                    'gpersdbi' => $gpersdbi,
                    'gbibl' => $gbibl,
                    'persdhib' => $persdhib,
                    'persdbib' => $persdbib,
                    'atlsdbi' => $atlsdbi,
                    'atisdbi' => $atisdbi,
                    'btisdbi' => $btisdbi,
                  ];
                }

                foreach ($data as $key => $row) {
                  $style = strukturColor($key, $row['nama_region'], $pu, 'strong');
                  $bb = $style['bb'];
                  $tebal = $style['tebal'];

                  if ($row['persdhi'] > 0 and $row['persdhi'] <= 90) {
                    $fp1 = '#FFF';
                    $wp1 = '#F00';
                  } elseif ($row['persdhi'] > 90 and $row['persdhi'] <= 100) {
                    $fp1 = '#000';
                    $wp1 = '#FF0';
                  } elseif ($row['persdhi'] > 100) {
                    $fp1 = '#000';
                    $wp1 = '#0F0';
                  } else {
                    $fp1 = '#FFF';
                    $wp1 = '';
                  }
                  if ($row['persdbi'] > 0 and $row['persdbi'] <= 90) {
                    $fp2 = '#FFF';
                    $wp2 = '#F00';
                  } elseif ($row['persdbi'] > 90 and $row['persdbi'] <= 100) {
                    $fp2 = '#000';
                    $wp2 = '#FF0';
                  } elseif ($row['persdbi'] > 100) {
                    $fp2 = '#000';
                    $wp2 = '#0F0';
                  } else {
                    $fp2 = '#FFF';
                    $wp2 = '';
                  }
                  if ($row['persdhib'] > 0 and $row['persdhib'] <= 90) {
                    $fp3 = '#FFF';
                    $wp3 = '#F00';
                  } elseif ($row['persdhib'] > 90 and $row['persdhib'] <= 100) {
                    $fp3 = '#000';
                    $wp3 = '#FF0';
                  } elseif ($row['persdhib'] > 100) {
                    $fp3 = '#000';
                    $wp3 = '#0F0';
                  } else {
                    $fp3 = '#FFF';
                    $wp3 = '';
                  }
                  if ($row['persdbib'] > 0 and $row['persdbib'] <= 90) {
                    $fp4 = '#FFF';
                    $wp4 = '#F00';
                  } elseif ($row['persdbib'] > 90 and $row['persdbib'] <= 100) {
                    $fp4 = '#000';
                    $wp4 = '#FF0';
                  } elseif ($row['persdbib'] > 100) {
                    $fp4 = '#000';
                    $wp4 = '#0F0';
                  } else {
                    $fp4 = '#FFF';
                    $wp4 = '';
                  }
                  if ($row['bibl'] > 0 and $row['bibl'] <= 90) {
                    $fp5 = '#FFF';
                    $wp5 = '#F00';
                  } elseif ($row['bibl'] > 90 and $row['bibl'] <= 100) {
                    $fp5 = '#000';
                    $wp5 = '#FF0';
                  } elseif ($row['bibl'] > 100) {
                    $fp5 = '#000';
                    $wp5 = '#0F0';
                  } else {
                    $fp5 = '#FFF';
                    $wp5 = '';
                  }
                  if ($row['kurang'] < 0) {
                    $fp0 = '#FFF';
                    $wp0 = '#F00';
                  } elseif ($row['kurang'] > 0) {
                    $fp0 = '#000';
                    $wp0 = '#0F0';
                  } else {
                    $fp0 = '#FFF';
                    $wp0 = '';
                  }


                ?>
                  <tr class="<?php echo $tebal ?>" style="border: 1px solid black">
                    <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo uk($row['nama_region']); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?= $row['tph'] == 0 ? '' : number_format($row['tph'], 0, ",", ".") ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:
                      <?php echo $bb ?>">
                      <?php if ($row['atlsdbl'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['atlsdbl'], 0), 0, ",", ".");
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['atlsdhi'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['atlsdhi'], 0), 0, ",", ".");
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['atlsdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['atlsdbi'], 0), 0, ",", ".");
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['btisdhi'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['btisdhi'], 0), 0, ",", ".");
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['btisdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['btisdbi'], 0), 0, ",", ".");
                      } ?></td>
                    <?php
                    foreach ($row['data_aktual'] as $r) {

                    ?>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                        <?php if ($r['prd2'] == 0) {
                          echo '';
                        } else {
                          echo number_format(round($r['prd2'], 0), 0, ",", ".");
                        } ?></td>
                    <?php } ?>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['hi'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['hi'], 0), 0, ",", ".");
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['hl'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['hl'], 0), 0, ",", ".");
                      } ?></td>
                    <td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:
                      <?php if ($row['kurang'] > 0) {
                        echo '#0F0';
                      } else {
                        echo '#F00';
                      } ?>">
                      <?php if ($row['kurang'] > 0) {
                        echo '▲';
                      } elseif ($row['kurang'] < 0) {
                        echo '▼';
                      } else {
                        echo '';
                      }   ?></td>
                    <td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp0 ?>;color:<?php echo $fp0 ?>">
                      <?php if ($row['kurang'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['kurang'], 2), 0, ",", ".");
                      } ?></td>

                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['bll'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['bll'], 0), 0, ",", ".");
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['atisdhi'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['atisdhi'], 0), 0, ",", ".");
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['atisdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['atisdbi'], 0), 0, ",", ".");
                      } ?></td>

                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp1 ?>;color:<?php echo $fp1 ?>">
                      <?php if ($row['persdhi'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['persdhi'], 0), 0, ",", ".");
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp2 ?>;color:<?php echo $fp2 ?>">
                      <?php if ($row['persdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['persdbi'], 0), 0, ",", ".");
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp5 ?>;color:<?php echo $fp5 ?>">
                      <?php if ($row['bibl'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['bibl'], 0), 0, ",", ".");
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp3 ?>;color:<?php echo $fp3 ?>">
                      <?php if ($row['persdhib'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['persdhib'], 0), 0, ",", ".");
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp4 ?>;color:<?php echo $fp4 ?>">
                      <?php if ($row['persdbib'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['persdbib'], 0), 0, ",", ".");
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

<script type="text/javascript">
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
    //var $table = $('.table');
    //var $fixedColumn = $table.clone().insertBefore($table).addClass('fixed-column');

    //$fixedColumn.find('th:not(:first-child),td:not(:first-child)').remove();

    //$fixedColumn.find('tr').each(function (i, elem) {
    //    $(this).height($table.find('tr:eq(' + i + ')').height());
    //});
    //--------------------------------------------------------
  });
</script>