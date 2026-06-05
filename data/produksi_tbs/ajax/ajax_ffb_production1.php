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
$pu0 = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE (nama_provinsi='$pu' or class='$pu' or nama_region='$pu' or nama_unit='$pu') AND kelompok='Estate'");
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
if ($bln == 10) {
  $bln2 = 9;
} else {
  $bln2 = $bln;
}
$thn2 = date('Y', strtotime('-1 year', strtotime($pi)));

$tsdhi = sdhi($w0);
$bi = 'b' . $bln1;
$bl = 'b' . $bln2;
$sbl = sdbl($bln1);

$tahun_sekarang = date('Y');
$dsum = esum_SQL($pu);
$msum = msum_SQL($pu);
if ($bln1 == 1) {
  $v1 = mysqli_query($conn, "SELECT sum(b12) as abl FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND " . $dsum . "  AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='PRDT'");
} else {
  $v1 = mysqli_query($conn, "SELECT sum($bl) as abl FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND " . $dsum . "  AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='PRDT'");
}
while ($hp1 = mysqli_fetch_array($v1)) {
  $abl_int = $hp1['abl'];
}
$v2 = mysqli_query($conn, "SELECT sum($tsdhi) as abi FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND " . $dsum . "  AND b.tahun='$thn1' AND b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PRDT'");

while ($hp2 = mysqli_fetch_array($v2)) {
  $abi_int = $hp2['abi'];
}
if ($abl_int == 0 || $abi_int == 0) {
  $var_int = 0;
} else {
  $var_int = $abi_int - $abl_int;
}
$v3 = mysqli_query($conn, "SELECT sum($bl) as abl FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND " . $msum . "  AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='TBSE'");

while ($hp3 = mysqli_fetch_array($v3)) {
  $abl_ext = $hp3['abl'];
}
$v4 = mysqli_query($conn, "SELECT sum($tsdhi) as abi FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_btec_eksternal_harian b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND " . $msum . " AND b.tahun='$thn1' AND b.periode='$bln1' ");

while ($hp4 = mysqli_fetch_array($v4)) {
  $abi_ext = $hp4['abi'];
}
if ($abl_ext == 0 or $abi_ext == 0) {
  $var_ext = 0;
} else {
  //$var_ext = (($abi_ext-$abl_ext)/$abl_ext)*100;
  $var_ext = $abi_ext - $abl_ext;
}
$v5 = mysqli_query($conn, "SELECT sum($ptg1) as ahi, sum($ptg2) as ahl FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND " . $dsum . " AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='RSTN'");

while ($hp5 = mysqli_fetch_array($v5)) {
  $ahi_rst = $hp5['ahi'];
  $ahl_rst = $hp5['ahl'];
}
if ($ahi_rst == 0 or $ahl_rst == 0) {
  $var_rst = 0;
} else {
  $var_rst = ($ahi_rst - $ahl_rst);
} ?>


<section>
  <div class="row">
    <div class="col-lg-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title"><strong>PRODUKSI TBS INTERNAL (TON)</strong></h5>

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
                              } ?>"><?php echo number_format($var_int, 0, ",", ".") ?></span>
          <div id="ffb_prod_int"></div>

          <div class="table-responsive">
            <!--<table id="example" class=" compact table-bordered" width="100%"> -->
            <table id="example1" class="table-bordered table-hover" width="100%">
              <thead class="bg-primary">
                <tr class="text-white bg-primary" style="border: 1px solid black">
                  <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">sdBi<br><?php echo $thn2 ?></th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="4">BULAN INI</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="2">TOTAL <?php echo $thn1 ?></th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">GRW<br><?php echo $thn2 ?><br>sdBi<br>%</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="2">ACH (%)</th>
                <tr class="text-white bg-primary" style="border: 1px solid black">
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">HL</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Hi</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="2">Hi-HL</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">sdHi</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">sdBi</th>

                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">sdHi</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">sdBi</th>
                </tr>
              </thead>
              <tbody>
                <?php //------------------------------------- TBS INTERNAL                  
                $tahun_sekarang = date('Y');
                $data_reg = get_estate($pu);
                $rg = $data_reg['data_region'];
                $where = $data_reg['where'];
                $field = field('Estate');
                $field_harian = $field['hari'];
                $field_bulanan = $field['bulan'];

                $hke_bln = mysqli_query($conn, "SELECT count(tgl) as jml_hke_bln FROM db_tgl WHERE tahun='$thn1' and periode='$bln1'and ket NOT IN('M','L')");
                $hke_bln_pakai = mysqli_query($conn, "SELECT count(tgl) as jml_hke_terpakai FROM db_tgl WHERE tahun='$thn1' and periode='$bln1'and ket NOT IN('M','L') and tgl <= $w0");
                $hke_bulan = mysqli_fetch_assoc($hke_bln);
                $hke_bulan_terpakai = mysqli_fetch_assoc($hke_bln_pakai);

                $tabel_produksi_harian = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PRDT'AND $where");

                $tabel_produksi_harian_thl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun ='$thn2' AND b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PRDT'AND $where");

                $tabel_produksi_budget_harian = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_budget_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Budget' and b.id_detail='PRDT'AND $where");

                $tabel_produksi_budget_bulanan = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_budget_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' and b.id_detail='PRDT'AND $where");

                $tabel_produksi_bulanan_thi = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='PRDT'AND $where");

                $tabel_produksi_bulanan_thl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

                $data_internal = [];
                // NAMA UNIT
                foreach ($rg as $key => $val) {
                  $data_internal[$key] = $val;
                  $region = $val['nama_region'];
                  $no++;


                  $hi_hl = get_sum_hi_hl($ptg1, $ptg2, $tabel_produksi_harian, $region);
                  $hi = (float)$hi_hl['hi'];
                  $hl = (float)$hi_hl['hl'];
                  $data_internal[$key] += ['hi' => $hi, 'hl' => $hl];


                  $atisdh =  get_sum_tsdhi($w0, $tabel_produksi_harian, $region);
                  $atisdhi = $atisdh;

                  $bl_terpilih = get_sum_bi2($bi, $tabel_produksi_bulanan_thl, $region);
                  $jumlah_bl = pembagian($bl_terpilih, $hke_bulan['jml_hke_bln']);
                  $atlsdhi = $jumlah_bl * $hke_bulan_terpakai['jml_hke_terpakai'];

                  $data_internal[$key] += ['atlsdhi' => $atlsdhi, 'atisdhi' => $atisdhi];



                  $btisdh =  get_sum_tsdhi($w0, $tabel_produksi_budget_harian, $region);
                  $btisdhi = $btisdh;
                  $data_internal[$key] += ['btisdhi' => $btisdhi];

                  $atisdb = get_sum_sbi($bln1, $tabel_produksi_bulanan_thi, $region);
                  $atlsdb = get_sum_sbi($bln1, $tabel_produksi_bulanan_thl, $region);
                  $atlsdbl = $atlsdb;
                  $atisdbl = $atisdb;
                  $data_internal[$key] += ['atlsdbl' => $atlsdbl, 'atisdbl' => $atisdbl];

                  $btisdb = get_sum_sbi($bln1, $tabel_produksi_budget_bulanan, $region);

                  $btisdbl = $btisdb;
                  $data_internal[$key] += ['btisdbl' => $btisdbl];


                  $atlsdbi = $atlsdbl + $atlsdhi;
                  $atisdbi = $atisdbl + $atisdhi;
                  $btisdbi = $btisdbl + $btisdhi;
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
                  $data_internal[$key] += [
                    'atlsdbi' => $atlsdbi,
                    'atisdbi' => $atisdbi,
                    'btisdbi' => $btisdbi,
                    'hivshl' => $hivshl,
                    'persentl' => $persentl,
                    'persensdhi' => $persensdhi,
                    'persensdbi' => $persensdbi,
                  ];
                }

                foreach ($data_internal as $key => $row) {
                  if ($row['hivshl'] < 0) {
                    $fn = '#FFF';
                    $wn = '#F00';
                  } elseif ($row['hivshl'] > 0) {
                    $fn = '#000';
                    $wn = '#0F0';
                  } else {
                    $fn = '#FFF';
                    $wn = '';
                  }
                  $style = strukturColor($key, $row['nama_region'], $pu, 'strong');
                  $bb = $style['bb'];
                  $tebal = $style['tebal'];
                ?>
                  <tr class="<?php echo $tebal ?>" style="border: 1px solid black">
                    <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">
                      <?php echo str_replace("rea ", "R", uk($row['nama_region'])); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['atlsdbi'] > 0) {
                        echo '';
                      } else {
                        echo '#FFF';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['atlsdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['atlsdbi'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['hl'] > 0) {
                        echo '';
                      } else {
                        echo '#FFF';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['hl'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['hl'], 0);
                      }  ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['hi'] > 0) {
                        echo '';
                      } else {
                        echo '#FFF';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['hi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['hi'], 0);
                      }  ?></td>
                    <td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:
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
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wn ?>;color:<?php echo $fn ?>">
                      <?php if ($row['hivshl'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['hivshl'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['atisdhi'] > 0) {
                        echo '';
                      } else {
                        echo '#FFF';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['atisdhi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['atisdhi'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['atisdbi'] > 0) {
                        echo '';
                      } else {
                        echo '#FFF';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['atisdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['atisdbi'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['persentl']) ?>;color:<?php echo fn_font($row['persentl']) ?>">
                      <?php if ($row['persentl'] == 0) {
                        echo '';
                      } else {
                        echo $row['persentl'];
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['persensdhi']) ?>;color:<?php echo fn_font($row['persensdhi']) ?>">
                      <?php if ($row['persensdhi'] == 0) {
                        echo '';
                      } else {
                        echo $row['persensdhi'];
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['persensdbi']) ?>;color:<?php echo fn_font($row['persensdbi']) ?>">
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
          <h5 class="card-title"><strong>PRODUKSI TBS EKSTERNAL (TON)</strong></h5>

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
                              } ?>"><?php echo number_format($var_ext, 0, ",", ".") ?></span>
          <div id="ffb_prod_ext"></div>

          <div class="table-responsive">
            <!--<table id="example2" class=" compact table-bordered" width="100%"> -->
            <table id="example2" class="table-bordered table-hover" width="100%">
              <thead class="bg-primary">
                <tr class="text-white" style="border: 1px solid black">
                  <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
                  <th style="vertical-align:middle;text-align:center" rowspan="2">sdBi<br><?php echo $thn2 ?></th>
                  <th style="vertical-align:middle;text-align:center" colspan="4">BULAN INI</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">TOTAL <?php echo $thn1 ?></th>
                  <th style="vertical-align:middle;text-align:center" rowspan="2">GRW<br><?php echo $thn2 ?><br>sdBi<br>%</th>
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
                <?php //------------------------------------- TBS EKSTERNAL       
                $tahun_sekarang = date('Y');
                $data_reg = get_mill($pu);
                $rg = $data_reg['data_region'];
                $where = $data_reg['where'];
                $field = field('Mill');
                $field_harian = $field['hari'];
                $field_harian_mill_ext = $field['hari_tbl_external'];
                $field_bulanan = $field['bulan'];


                $tbl_aktual_thi = mysqli_query($conn, "SELECT $field_harian_mill_ext FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_btec_eksternal_harian b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND $where");

                $tbl_aktual_thl = mysqli_query($conn, "SELECT $field_harian_mill_ext FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_btec_eksternal_harian b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' AND $where");

                $tbl_budget_thi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Budget' AND b.id_detail='TBSE' AND $where");

                $tbl_budget_thl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' AND b.ket='Budget' AND b.id_detail='TBSE' AND $where");

                $Bvpt2 = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun in ('$thn2','$thn1') and b.ket in ('Aktual','Budget') and b.id_detail='TBSE' AND $where");

                $data_eksternal = [];
                // NAMA UNIT
                foreach ($rg as $key => $val) {
                  $data_eksternal[$key] = $val;
                  $region = $val['nama_region'];
                  $no++;

                  $Bhi = get_sum_hi_mill($ptg1, $tbl_aktual_thi, $region);
                  $Bhl = get_sum_hi_mill($ptg2, $tbl_aktual_thi, $region);
                  $data_eksternal[$key] += ['Bhi' => $Bhi, 'Bhl' => $Bhl];


                  $Batlsdhi = get_sum_tsdhi_mill($w0, $tbl_aktual_thl, $region);
                  $Batisdhi = get_sum_tsdhi_mill($w0, $tbl_aktual_thi, $region);
                  $Bbtisdhi = get_sum_tsdhi_mill($w0, $tbl_budget_thi, $region);
                  $data_eksternal[$key] += ['Batlsdhi' => $Batlsdhi, 'Batisdhi' => $Batisdhi, 'Bbtisdhi' => $Bbtisdhi];

                  $actual = get_sum_sbi_id_ket_2($bln1, $bi, $thn1, $thn2, $Bvpt2, 'TBSE', 'Aktual', $region);
                  $Batlsdbl = $actual['sdbl'];
                  $Batisdbl = $actual['sdbi'];
                  $budget = get_sum_sbi_id_ket_2($bln1, $bi, $thn1, $thn2, $Bvpt2, 'TBSE', 'Budget', $region);
                  $Bbtisdbl = $budget['sdbi'];


                  $Batlsdbi = $Batlsdbl + $Batlsdhi;
                  $Batisdbi = $Batisdbl + $Batisdhi;
                  $Bbtisdbi = $Bbtisdbl + $Bbtisdhi;
                  if ($Bhi == 0 or $Bhl == 0) {
                    $Bhivshl = 0;
                  } else {
                    $Bhivshl = round($Bhi - $Bhl, 0);
                  }

                  $Bpersentl = bagi_kali_2v_100($Batisdbi, $Batlsdbi);
                  $Bpersentl = round($Bpersentl, 0);

                  $Bpersensdhi = bagi_kali_2v_100($Batisdhi, $Bbtisdhi);
                  $Bpersensdhi = round($Bpersensdhi, 0);

                  $Bpersensdbi = bagi_kali_2v_100($Batisdbi, $Bbtisdbi);
                  $Bpersensdbi = round($Bpersensdbi, 0);


                  $data_eksternal[$key] += [
                    'Batlsdbi' => $Batlsdbi,
                    'Batisdbi' => $Batisdbi,
                    'Bbtisdbi' => $Bbtisdbi,
                    'Bhivshl' => $Bhivshl,
                    'Bpersentl' => $Bpersentl,
                    'Bpersensdhi' => $Bpersensdhi,
                    'Bpersensdbi' => $Bpersensdbi,
                  ];
                }

                foreach ($data_eksternal as $key => $row) {
                  if (round($row['Bhi'] - $row['Bhl'], 0) < 0) {
                    $Bfn = '#FFF';
                    $Bwn = '#F00';
                  } elseif (round($row['Bhi'] - $row['Bhl'], 0) > 0) {
                    $Bfn = '#000';
                    $Bwn = '#0F0';
                  } else {
                    $Bfn = '#FFF';
                    $Bwn = '';
                  }
                  $style = strukturColor($key, $row['nama_region'], $pu, 'strong');
                  $bb = $style['bb'];
                  $tebal = $style['tebal'];
                ?>
                  <tr class="<?php echo $tebal ?>" style="border: 1px solid black">
                    <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo str_replace("rea ", "R", uk($row['nama_region'])); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['Batlsdbi'] > 0) {
                        echo '';
                      } else {
                        echo '#FFF';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['Batlsdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['Batlsdbi'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['Bhl'] > 0) {
                        echo '';
                      } else {
                        echo '#FFF';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['Bhl'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['Bhl'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['Bhi'] > 0) {
                        echo '';
                      } else {
                        echo '#FFF';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['Bhi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['Bhi'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:center;background-color:
                      <?php echo $bb ?>;color:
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
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:
                      <?php echo $bb ?>;background:<?php echo $Bwn ?>;color:<?php echo $Bfn ?>">
                      <?php if (($row['Bhi'] - $row['Bhl']) == 0) {
                        echo '';
                      } else {
                        echo number_format(($row['Bhi'] - $row['Bhl']), 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['Batisdhi'] > 0) {
                        echo '';
                      } else {
                        echo '#FFF';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['Batisdhi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['Batisdhi'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['Batisdbi'] > 0) {
                        echo '';
                      } else {
                        echo '#FFF';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['Batisdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['Batisdbi'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['Bpersentl']) ?>;color:<?php echo fn_font($row['Bpersentl']) ?>">
                      <?php if ($row['Bpersentl'] == 0) {
                        echo '';
                      } else {
                        echo $row['Bpersentl'];
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['Bpersensdhi']) ?>;color:<?php echo fn_font($row['Bpersensdhi']) ?>">
                      <?php if ($row['Bpersensdhi'] == 0) {
                        echo '';
                      } else {
                        echo $row['Bpersensdhi'];
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['Bpersensdbi']) ?>;color:<?php echo fn_font($row['Bpersensdbi']) ?>">
                      <?php if ($row['Bpersensdbi'] == 0) {
                        echo '';
                      } else {
                        echo $row['Bpersensdbi'];
                      }  ?></td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>
            </table>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title"><strong>RESTAN KEBUN/ESTATE (TON)</strong></h5>

          Hari lalu :<span style="margin-left:10px"><?php echo number_format($ahl_rst, 0) ?></span>
          <strong>|</strong> Hari ini :<span style="margin-left:10px"><?php echo number_format($ahi_rst, 0) ?> </span>
          <strong>|</strong> Var :<span style="margin-left:5px;color:<?php if ($var_rst < 0) {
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
                  <th style="vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
                  <th style="vertical-align:middle;text-align:center" rowspan="2">Prod<br>TBS<br>Hari<br>ini</th>
                  <th style="vertical-align:middle;text-align:center" colspan="5">RESTAN TBS HARIAN</th>
                  <th style="vertical-align:middle;text-align:center" rowspan="2">Persen<br>(%)</th>
                <tr class="text-white" style="border: 1px solid black">
                  <?php
                  //if($w0<=7){$wa = 1; $wb = 8;}else{$wa = $w0-7; $wb = $w0;}
                  if ($w0 <= 5) {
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
                <?php $no = 0; //------------------------------------- RESTAN HARIAN (TON)
                $tahun_sekarang = date('Y');
                $data_reg = get_estate($pu);
                $rg = $data_reg['data_region'];
                $where = $data_reg['where'];
                $field = field('Estate');
                $field_harian = $field['hari'];
                $field_bulanan = $field['bulan'];


                $Cpt1 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='RSTN' AND $where");
                $Cpt2 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");
                $data_restan = [];

                foreach ($rg as $key => $tp) {
                  $data_restan[$key] = ['nama_region' => $tp['nama_region']];
                  $region = $tp['nama_region'];
                  $no++;
                  $Chi = get_sum_hi($ptg1, $Cpt1, $region);
                  $Cpi = get_sum_hi($ptg1, $Cpt2, $region);
                  $data_restan[$key] += ['Chi' => $Chi, 'Cpi' => $Cpi];

                  if ($w0 <= 4) {
                    $wa = 1;
                    $wb = 5;
                  } else {
                    $wa = $w0 - 4;
                    $wb = $w0;
                  }
                  for ($ms = $wa; $ms <= $wb; $ms++) {
                    $restan = 'tgl' . $ms;
                    $rest = get_sum_hi($restan, $Cpt1, $region);
                    $data_restan[$key]['data_restan'][] = ['rstn' => $rest];
                  }
                  if ($Chi == 0 or $Cpi == 0) {
                    $Cpersentl = '';
                  } else {
                    $Cpersentl = round(($Chi / $Cpi) * 100, 0);
                  }
                  $data_restan[$key] += ['Cpersentl' => $Cpersentl];
                }



                foreach ($data_restan as $key => $row) {
                  if ($row['Chi'] == 0 or $row['Cpi'] == 0) {
                    $Cfn = '#FFF';
                    $Cwn = '#F00';
                  } else {
                    $Cfn = '#000';
                    $Cwn = '#0F0';
                  }
                  $style = strukturColor($key, $row['nama_region'], $pu, 'strong');
                  $bb = $style['bb'];
                  $tebal = $style['tebal'];
                ?>
                  <tr class="<?php echo $tebal ?>" style="border: 1px solid black">
                    <td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo str_replace("rea ", "R", uk($row['nama_region'])); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['Cpi'] > 0) {
                        echo '';
                      } else {
                        echo '#FFF';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['Cpi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['Cpi'], 0);
                      } ?></td>
                    <?php
                    //if($w0<=7){$wa = 1; $wb = 8;}else{$wa = $w0-7; $wb = $w0;}
                    if ($w0 <= 4) {
                      $wa = 1;
                      $wb = 5;
                    } else {
                      $wa = $w0 - 4;
                      $wb = $w0;
                    }
                    foreach ($row['data_restan'] as $r) {

                      if ($r['rstn'] > 0) {
                        $clr = '';
                      } else {
                        $clr = '#FFF';
                      } ?>
                      <td class="td" style="vertical-align:middle;text-align:right;color:<?php echo $clr ?>;background-color:<?php echo $bb ?>">
                        <?php if ($r['rstn'] == 0) {
                          echo '';
                        } else {
                          echo number_format($r['rstn'], 0);
                        } ?></td>
                    <?php } ?>
                    <td class="td" style="vertical-align:middle;text-align:right;color:
                      <?php if ($row['Cpersentl'] > 0) {
                        echo '';
                      } else {
                        echo '#FFF';
                      } ?>;background-color:<?php echo $bb ?>">
                      <?php if ($row['Cpersentl'] == 0) {
                        echo '';
                      } else {
                        echo $row['Cpersentl'] . '%';
                      } ?></td>
                  </tr>
                <?php }  ?>
              </tbody>
            </table>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
$arraytgl = array();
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
  $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$th1' and periode='$bl1' and tgl='$tg2' ");
  while ($r = mysqli_fetch_array($fr0)) {
    $ml = $r['ket'];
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

$field = field('Estate');
$field_harian_est = $field['hari'];
$field_bulanan_est = $field['bulan'];

$field2 = field('Mill');
$field_harian_mill = $field2['hari'];
$field_harian_mill_ext = $field2['hari_tbl_external'];
$field_bulanan_mill = $field2['bulan'];

$bg = mysqli_query($conn, "SELECT $field_harian_est FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_budget_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun in ('$thn1','$thn2') and b.periode in ('$bln1','$bln2') and b.ket='Budget' and b.id_detail='PRDT' AND $where");

$ac = mysqli_query($conn, "SELECT $field_harian_est FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun in ('$thn1','$thn2') AND b.periode in ('$bln1','$bln2') and b.ket='Aktual' and b.id_detail='PRDT' AND $where");


$ext = mysqli_query($conn, "SELECT $field_harian_mill_ext FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_btec_eksternal_harian b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun= '$tahun_sekarang' AND b.tahun in ('$thn1','$thn2') AND b.periode IN ('$bln1','$bln2')  AND $where");


$ext_budget = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun IN ('$thn1','$thn2') AND b.periode IN ('$bln1','$bln2') AND b.ket='Budget' AND b.id_detail='TBSE'  AND $where");

$tb_restan = mysqli_query($conn, "SELECT $field_harian_est FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun in ('$thn1','$thn2') and b.periode in ('$bln1','$bln2') and b.ket='Aktual' and b.id_detail='RSTN' AND $where");


$internal = array();
$eksternal = array();
$restan = array();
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


  $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$th1' and periode='$bl1' and tgl='$tg2' ");
  while ($r = mysqli_fetch_array($fr0)) {
    $ml = $r['ket'];
  }
  $tgx = 'tgl' . ($tg2 - 1);
  $bgt = get_sum_hi_est_id($bg, $pu, $th1, $bl1, 'PRDT', $tg1);
  $bgt2 = get_sum_hi_est_id($bg, $pu, $th1, $bl1, 'PRDT', $tgx);
  if ($bgt == 0) {
    $bgtint = $bgt2;
  } else {
    $bgtint = $bgt;
  }
  $actint = get_sum_hi_est_id($ac, $pu, $th1, $bl1, 'PRDT', $tg1);

  $actext = get_sum_hi_mill_thn_periode($ext, $pu, $th1, $bl1, $tg1);

  $bgtext = get_sum_hi_mill_thn_periode($ext_budget, $pu, $th1, $bl1, $tg1);

  $actrst = get_sum_hi_est_id($tb_restan, $pu, $th1, $bl1, 'RSTN', $tg1);


  if ($ml == '') {
    array_push($internal, array('tgl' => $tg2, 'bgt' => round($bgtint), 'act' => round($actint)));
    array_push($eksternal, array('tgl' => $tg2, 'bgt' => round($bgtext), 'act' => round($actext)));
    array_push($restan, array('tgl' => $tg2, 'act' => round($actrst)));
  }
}

?>
<script>
  //----------------------------------------------------------------------------------------------------------------  
  var options = {
    series: [{
      name: ' Budget',
      data: [<?php foreach ($internal as $key => $v) {
                echo $v['bgt'] . ',';
              } ?>],
    }, {
      name: ' Aktual',
      data: [<?php foreach ($internal as $key => $v) {
                echo $v['act'] . ',';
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
      categories: [<?php foreach ($internal as $key => $v) {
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
  var chart = new ApexCharts(document.querySelector("#ffb_prod_int"), options);
  chart.render();
  //----------------------------------------------------------  
  var options = {
    series: [{
      name: ' Budget',
      data: [<?php foreach ($eksternal as $key => $v) {
                echo $v['bgt'] . ',';
              } ?>],
    }, {
      name: ' Aktual',
      data: [<?php foreach ($eksternal as $key => $v) {
                echo $v['act'] . ',';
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
      categories: [<?php foreach ($eksternal as $key => $v) {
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
  var chart = new ApexCharts(document.querySelector("#ffb_prod_ext"), options);
  chart.render();
  //----------------------------------------------------------
  var options = {
    series: [{
      name: ' Restan',
      data: [<?php foreach ($restan as $key => $v) {
                echo $v['act'] . ',';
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
      categories: [<?php foreach ($restan as $key => $v) {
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