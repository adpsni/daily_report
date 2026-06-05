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

$sbl = sdbl($bln1);
$tsdhi = sdhi($w0);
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
                  <th style="vertical-align:middle;text-align:center" rowspan="2" colspan="3">PRODUKSI CPO<br>(TON)</th>
                  <th style="vertical-align:middle;text-align:center" colspan="9">CPO Produksi</th>
                  <th style="vertical-align:middle;text-align:center" rowspan="2" colspan="3">PRODUKSI KERNEL<br>(TON)</th>
                  <th style="vertical-align:middle;text-align:center" colspan="9">PK Produksi</th>
                <tr class="text-white bg-primary" style="border: 1px solid black">
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="3">Hi</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">Sd Hi</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">Sd Bi</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">Hi</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">Sd Hi</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">Sd Bi</th>
                <tr class="text-white bg-primary" style="border: 1px solid black">
                  <th style="vertical-align:middle;text-align:center">Hi</th>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">SdBi</th>
                  <th style="vertical-align:middle;text-align:center">FFA</th>
                  <th style="vertical-align:middle;text-align:center">Moist</th>
                  <th style="vertical-align:middle;text-align:center">Dirt</th>
                  <th style="vertical-align:middle;text-align:center">FFA</th>
                  <th style="vertical-align:middle;text-align:center">Moist</th>
                  <th style="vertical-align:middle;text-align:center">Dirt</th>
                  <th style="vertical-align:middle;text-align:center">FFA</th>
                  <th style="vertical-align:middle;text-align:center">Moist</th>
                  <th style="vertical-align:middle;text-align:center">Dirt</th>
                  <th style="vertical-align:middle;text-align:center">Hi</th>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">SdBi</th>
                  <th style="vertical-align:middle;text-align:center">FFA</th>
                  <th style="vertical-align:middle;text-align:center">Moist</th>
                  <th style="vertical-align:middle;text-align:center">Dirt</th>
                  <th style="vertical-align:middle;text-align:center">FFA</th>
                  <th style="vertical-align:middle;text-align:center">Moist</th>
                  <th style="vertical-align:middle;text-align:center">Dirt</th>
                  <th style="vertical-align:middle;text-align:center">FFA</th>
                  <th style="vertical-align:middle;text-align:center">Moist</th>
                  <th style="vertical-align:middle;text-align:center">Dirt</th>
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

                $tbl_tph = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Budget' AND b.id_detail='TPHT' AND $where");

                $br = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail in ('CPOK' ,'KRNL') AND $where");

                $ary3 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail in ('CPIF','CPDF','CPSF','CPIM','CPDM','CPSM','CPID','CPDD','CPSD','KRIF','KRDF','KRBF','KRIM','KRDM','KRBM','KRID','KRDD','KRBD') AND $where");

                $bc = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail in ('CPOK','KRNL') AND $where");

                $data = [];
                foreach ($rg as $key => $val) {
                  $data[$key] = $val;
                  $region = $val['nama_region'];
                  $no++;

                  $tph = get_sum_bgt_mill($tbl_tph, $region);
                  $data[$key] += ['tph' => $tph];

                  $cpo = get_sum_tsdhi_hihl_id_2($w0, $ptg1, $ptg2, $thn1, $thn2, $br, 'CPOK', 'Aktual', $region);
                  $tcpohi = $cpo['hi'];
                  $tcposd = $cpo['sdhi'];

                  $ker = get_sum_tsdhi_hihl_id_2($w0, $ptg1, $ptg2, $thn1, $thn2, $br, 'KRNL', 'Aktual', $region);
                  $tkerhi = $ker['hi'];
                  $tkersd = $ker['sdhi'];

                  $data[$key] += [
                    'tcpohi' => $tcpohi,
                    'tcposd' => $tcposd,
                    'tkerhi' => $tkerhi,
                    'tkersd' => $tkersd,
                  ];

                  $cpo_bln = get_sum_sbi_id_ket_2($bln1, $bl, $thn1, $thn2, $bc, 'CPOK', 'Aktual', $region);
                  $cposl = $cpo_bln['sdbi'];

                  $ker_bln = get_sum_sbi_id_ket_2($bln1, $bl, $thn1, $thn2, $bc, 'KRNL', 'Aktual', $region);
                  $kersl = $ker_bln['sdbi'];

                  $tcposb = $tcposd + $cposl;
                  $tkersb = $tkersd + $kersl;
                  $data[$key] += [
                    'tcposb' => $tcposb,
                    'tkersb' => $tkersb,
                  ];


                  $stot = stot2($rg2, $region);

                  $cposumhi = $cposumsd = $cposumsl = $cposumsb = 0;
                  $kersumhi = $kersumsd = $kersumsl = $kersumsb = 0;
                  $tCFF1 = 0;
                  $tCFF2 = $tCFF3 = $tCMO1 = $tCMO2 = $tCMO3 = $tCDI1 = $tCDI2 = $tCDI3 = 0;
                  $tKFF1 = $tKFF2 = $tKFF3 = $tKMO1 = $tKMO2 = $tKMO3 = $tKDI1 = $tKDI2 = $tKDI3 = 0;
                  $length = count($stot) - 1;
                  foreach ($stot as $long => $atot) {
                    $mill = $atot['nama_region'];

                    $ker = get_sum_tsdhi_hihl_id($w0, $ptg1, $ptg2, $thn1, $thn2, $br, 'CPOK', 'Aktual', $mill);
                    $cpohi += $ker['hi'];
                    $cposd += $ker['sdhi'];

                    $ker = get_sum_tsdhi_hihl_id($w0, $ptg1, $ptg2, $thn1, $thn2, $br, 'KRNL', 'Aktual', $mill);
                    $kerhi = $ker['hi'];
                    $kersd = $ker['sdhi'];

                    $cpo_bln = get_sum_sbi_id_ket($bln1, $bl, $thn1, $thn2, $bc, 'CPOK', 'Aktual', $mill);
                    $cposl = $cpo_bln['sdbi'];

                    $ker_bln = get_sum_sbi_id_ket($bln1, $bl, $thn1, $thn2, $bc, 'KRNL', 'Aktual', $mill);
                    $kersl = $ker_bln['sdbi'];

                    $oCFF1 = get_hi_mill_id_2($ary3, 'CPIF', $mill, $ptg1);
                    $oCFF2 = get_hi_mill_id_2($ary3, 'CPDF', $mill, $ptg1);
                    $oCFF3 = get_hi_mill_id_2($ary3, 'CPSF', $mill, $ptg1);
                    $oCMO1 = get_hi_mill_id_2($ary3, 'CPIM', $mill, $ptg1);
                    $oCMO2 = get_hi_mill_id_2($ary3, 'CPDM', $mill, $ptg1);
                    $oCMO3 = get_hi_mill_id_2($ary3, 'CPSM', $mill, $ptg1);
                    $oCDI1 = get_hi_mill_id_2($ary3, 'CPID', $mill, $ptg1);
                    $oCDI2 = get_hi_mill_id_2($ary3, 'CPDD', $mill, $ptg1);
                    $oCDI3 = get_hi_mill_id_2($ary3, 'CPSD', $mill, $ptg1);
                    $oKFF1 = get_hi_mill_id_2($ary3, 'KRIF', $mill, $ptg1);
                    $oKFF2 = get_hi_mill_id_2($ary3, 'KRDF', $mill, $ptg1);
                    $oKFF3 = get_hi_mill_id_2($ary3, 'KRBF', $mill, $ptg1);
                    $oKMO1 = get_hi_mill_id_2($ary3, 'KRIM', $mill, $ptg1);
                    $oKMO2 = get_hi_mill_id_2($ary3, 'KRDM', $mill, $ptg1);
                    $oKMO3 = get_hi_mill_id_2($ary3, 'KRBM', $mill, $ptg1);
                    $oKDI1 = get_hi_mill_id_2($ary3, 'KRID', $mill, $ptg1);
                    $oKDI2 = get_hi_mill_id_2($ary3, 'KRDD', $mill, $ptg1);
                    $oKDI3 = get_hi_mill_id_2($ary3, 'KRBD', $mill, $ptg1);

                    $cposumhi += $cpohi;
                    $cposumsd += $cposd;
                    $cposumsl += $cposl;
                    $kersumhi += $kerhi;
                    $kersumsd += $kersd;
                    $kersumsl += $kersl;

                    $tCFF1 += ($cposd + $cposl) * $oCFF1;
                    $tCMO1 += ($cposd + $cposl) * $oCMO1;
                    $tCDI1 += ($cposd + $cposl) * $oCDI1;
                    $tCFF2 += ($cposd + $cposl) * $oCFF2;
                    $tCFF3 += ($cposd + $cposl) * $oCFF3;
                    $tCMO2 += ($cposd + $cposl) * $oCMO2;
                    $tCMO3 += ($cposd + $cposl) * $oCMO3;
                    $tCDI2 += ($cposd + $cposl) * $oCDI2;

                    $tCDI3 += ($cposd + $cposl) * $oCDI3;

                    $tKFF1 += ($kersd + $kersl) * $oKFF1;
                    $tKFF2 += ($kersd + $kersl) * $oKFF2;
                    $tKFF3 += ($kersd + $kersl) * $oKFF3;
                    $tKMO1 += ($kersd + $kersl) * $oKMO1;
                    $tKMO2 += ($kersd + $kersl) * $oKMO2;
                    $tKMO3 += ($kersd + $kersl) * $oKMO3;
                    $tKDI1 += ($kersd + $kersl) * $oKDI1;
                    $tKDI2 += ($kersd + $kersl) * $oKDI2;
                    $tKDI3 += ($kersd + $kersl) * $oKDI3;
                    $kersumsb = $kersumsd + $kersumsl;
                    $cposumsb = $cposumsd + $cposumsl;

                    if ($long == $length) {

                      if ($cposumsb == 0 or $tCFF1 == 0) {
                        $CFF1 = 0;
                      } else {

                        $CFF1 = $tCFF1 / $cposumsb;
                      }
                      if ($cposumsb == 0 or $tCMO1 == 0) {
                        $CMO1 = 0;
                      } else {
                        $CMO1 = $tCMO1 / $cposumsb;
                      }
                      if ($cposumsb == 0 or $tCDI1 == 0) {
                        $CDI1 = 0;
                      } else {
                        $CDI1 = $tCDI1 / $cposumsb;
                      }
                      if ($cposumsb == 0 or $tCFF2 == 0) {
                        $CFF2 = 0;
                      } else {
                        $CFF2 = $tCFF2 / $cposumsb;
                      }

                      if ($cposumsb == 0 or $tCFF3 == 0) {
                        $CFF3 = 0;
                      } else {
                        $CFF3 = $tCFF3 / $cposumsb;
                      }

                      if ($cposumsb == 0 or $tCMO2 == 0) {
                        $CMO2 = 0;
                      } else {
                        $CMO2 = $tCMO2 / $cposumsb;
                      }

                      if ($cposumsb == 0 or  $tCMO3 == 0) {
                        $CMO3 = 0;
                      } else {
                        $CMO3 = $tCMO3 / $cposumsb;
                      }

                      if ($cposumsb == 0 or $tCDI2 == 0) {
                        $CDI2 = 0;
                      } else {
                        $CDI2 = $tCDI2 / $cposumsb;
                      }

                      if ($cposumsb == 0 or  $tCDI3 == 0) {
                        $CDI3 = 0;
                      } else {
                        $CDI3 = $tCDI3 / $cposumsb;
                      }


                      if ($kersumsb == 0 or $tKFF1 == 0) {
                        $KFF1 = 0;
                      } else {
                        $KFF1 = $tKFF1 / $kersumsb;
                      }

                      if ($kersumsb == 0 or $tKFF2 == 0) {
                        $KFF2 = 0;
                      } else {
                        $KFF2 = $tKFF2 / $kersumsb;
                      }

                      if ($kersumsb == 0 or $tKFF3 == 0) {
                        $KFF3 = 0;
                      } else {
                        $KFF3 = $tKFF3 / $kersumsb;
                      }
                      if ($kersumsb == 0 or $tKMO1 == 0) {
                        $KMO1 = 0;
                      } else {
                        $KMO1 = $tKMO1 / $kersumsb;
                      }
                      if ($kersumsb == 0 or $tKMO2 == 0) {
                        $KMO2 = 0;
                      } else {
                        $KMO2 = $tKMO2 / $kersumsb;
                      }
                      if ($kersumsb == 0 or $tKMO3 == 0) {
                        $KMO3 = 0;
                      } else {
                        $KMO3 = $tKMO3 / $kersumsb;
                      }
                      if ($kersumsb == 0 or $tKDI1 == 0) {
                        $KDI1 = 0;
                      } else {
                        $KDI1 = $tKDI1 / $kersumsb;
                      }
                      if ($kersumsb == 0 or $tKDI2 == 0) {
                        $KDI2 = 0;
                      } else {
                        $KDI2 = $tKDI2 / $kersumsb;
                      }

                      if ($kersumsb == 0 or $tKDI3 == 0) {
                        $KDI3 = 0;
                      } else {
                        $KDI3 = $tKDI3 / $kersumsb;
                      }

                      $data[$key] += [
                        'CFF1' => $CFF1,
                        'CMO1' => $CMO1,
                        'CDI1' => $CDI1,
                        'CFF2' => $CFF2,
                        'CFF3' => $CFF3,
                        'CMO2' => $CMO2,
                        'CMO3' => $CMO3,
                        'CDI2' => $CDI2,
                        'CDI3' => $CDI3,

                        'KFF1' => $KFF1,
                        'KFF2' => $KFF2,
                        'KFF3' => $KFF3,
                        'KMO1' => $KMO1,
                        'KMO2' => $KMO2,
                        'KMO3' => $KMO3,
                        'KDI1' => $KDI1,
                        'KDI2' => $KDI2,
                        'KDI3' => $KDI3,
                      ];
                    }
                  }
                }


                foreach ($data as $key => $row) {
                  $style = strukturColor($key, $row['nama_region'], $pu, 'strong');
                  $bb = $style['bb'];
                  $tebal = $style['tebal'];
                ?>
                  <tr class="<?php echo $tebal ?>" style="border: 1px solid black">
                    <td class="td" style="position:sticky; left: 0; z-index: 2; vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo uk($row['nama_region']); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?= $row['tph'] == 0 ? '' : number_format($row['tph'], 0, ",", ".") ?></td>

                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['tcpohi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['tcpohi'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['tcposd'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['tcposd'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['tcposb'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['tcposb'], 0);
                      } ?></td>

                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:
                    <?php if ($row['CFF1'] > 0 and $row['CFF1'] <= 3.5) {
                      echo '#0F0';
                    }
                    if ($row['CFF1'] > 3.5) {
                      echo '#F00';
                    } ?>;
color:<?php if ($row['CFF1'] > 0 and $row['CFF1'] <= 3.5) {
                    echo '#000';
                  } elseif ($row['CFF1'] > 0 and $row['CFF1'] > 3.5) {
                    echo '#FFF';
                  } else {
                    echo '#FFF';
                  } ?>">
                      <?php if ($row['CFF1'] == 0) {
                        echo '';
                      } else {
                        echo round($row['CFF1'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if ($row['CMO1'] > 0 and $row['CMO1'] <= 0.15) {
                    echo '#0F0';
                  }
                  if ($row['CMO1'] > 0.15) {
                    echo '#F00';
                  } ?>;
color:<?php if ($row['CMO1'] > 0 and $row['CMO1'] <= 0.15) {
                    echo '#000';
                  } elseif ($row['CMO1'] > 0 and $row['CMO1'] > 0.15) {
                    echo '#FFF';
                  } else {
                    echo '#FFF';
                  } ?>">
                      <?php if ($row['CMO1'] == 0) {
                        echo '';
                      } else {
                        echo round($row['CMO1'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if ($row['CDI1'] > 0 and $row['CDI1'] <= 0.02) {
                    echo '#0F0';
                  }
                  if ($row['CDI1'] > 0.02) {
                    echo '#F00';
                  } ?>;
color:<?php if ($row['CDI1'] > 0 and $row['CDI1'] <= 0.02) {
                    echo '#000';
                  } elseif ($row['CDI1'] > 0 and $row['CDI1'] > 0.02) {
                    echo '#FFF';
                  } else {
                    echo '#FFF';
                  } ?>">
                      <?php if ($row['CDI1'] == 0) {
                        echo '';
                      } else {
                        echo round($row['CDI1'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if ($row['CFF2'] > 0 and $row['CFF2'] <= 3.5) {
                    echo '#0F0';
                  }
                  if ($row['CFF2'] > 3.5) {
                    echo '#F00';
                  } ?>;
color:<?php if ($row['CFF2'] > 0 and $row['CFF2'] <= 3.5) {
                    echo '#000';
                  } elseif ($row['CFF2'] > 0 and $row['CFF2'] > 3.5) {
                    echo '#FFF';
                  } else {
                    echo '#FFF';
                  } ?>">
                      <?php if ($row['CFF2'] == 0) {
                        echo '';
                      } else {
                        echo round($row['CFF2'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if ($row['CMO2'] > 0 and $row['CMO2'] <= 0.15) {
                    echo '#0F0';
                  }
                  if ($row['CMO2'] > 0.15) {
                    echo '#F00';
                  } ?>;
color:<?php if ($row['CMO2'] > 0 and $row['CMO2'] <= 0.15) {
                    echo '#000';
                  } elseif ($row['CMO2'] > 0 and $row['CMO2'] > 0.15) {
                    echo '#FFF';
                  } else {
                    echo '#FFF';
                  } ?>">
                      <?php if ($row['CMO2'] == 0) {
                        echo '';
                      } else {
                        echo round($row['CMO2'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if ($row['CDI2'] > 0 and $row['CDI2'] <= 0.02) {
                    echo '#0F0';
                  }
                  if ($row['CDI2'] > 0.02) {
                    echo '#F00';
                  } ?>;
color:<?php if ($row['CDI2'] > 0 and $row['CDI2'] <= 0.02) {
                    echo '#000';
                  } elseif ($row['CDI2'] > 0 and $row['CDI2'] > 0.02) {
                    echo '#FFF';
                  } else {
                    echo '#FFF';
                  } ?>">
                      <?php if ($row['CDI2'] == 0) {
                        echo '';
                      } else {
                        echo round($row['CDI2'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if ($row['CFF3'] > 0 and $row['CFF3'] <= 3.5) {
                    echo '#0F0';
                  }
                  if ($row['CFF3'] > 3.5) {
                    echo '#F00';
                  } ?>;
color:<?php if ($row['CFF3'] > 0 and $row['CFF3'] <= 3.5) {
                    echo '#000';
                  } elseif ($row['CFF3'] > 0 and $row['CFF3'] > 3.5) {
                    echo '#FFF';
                  } else {
                    echo '#FFF';
                  } ?>">
                      <?php if ($row['CFF3'] == 0) {
                        echo '';
                      } else {
                        echo round($row['CFF3'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if ($row['CMO3'] > 0 and $row['CMO3'] <= 0.15) {
                    echo '#0F0';
                  }
                  if ($row['CMO3'] > 0.15) {
                    echo '#F00';
                  } ?>;
color:<?php if ($row['CMO3'] > 0 and $row['CMO3'] <= 0.15) {
                    echo '#000';
                  } elseif ($row['CMO3'] > 0 and $row['CMO3'] > 0.15) {
                    echo '#FFF';
                  } else {
                    echo '#FFF';
                  } ?>">
                      <?php if ($row['CMO3'] == 0) {
                        echo '';
                      } else {
                        echo round($row['CMO3'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if ($row['CDI3'] > 0 and $row['CDI3'] <= 0.02) {
                    echo '#0F0';
                  }
                  if ($row['CDI3'] > 0.02) {
                    echo '#F00';
                  } ?>;
color:<?php if ($row['CDI3'] > 0 and $row['CDI3'] <= 0.02) {
                    echo '#000';
                  } elseif ($row['CDI3'] > 0 and $row['CDI3'] > 0.02) {
                    echo '#FFF';
                  } else {
                    echo '#FFF';
                  } ?>">
                      <?php if ($row['CDI3'] == 0) {
                        echo '';
                      } else {
                        echo round($row['CDI3'], 2);
                      } ?></td>

                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['tkerhi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['tkerhi'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['tkersd'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['tkersd'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['tkersb'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['tkersb'], 0);
                      } ?></td>

                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if ($row['KFF1'] > 0 and $row['KFF1'] <= 1) {
                    echo '#0F0';
                  }
                  if ($row['KFF1'] > 1) {
                    echo '#F00';
                  } ?>;
color:<?php if ($row['KFF1'] > 0 and $row['KFF1'] <= 1) {
                    echo '#000';
                  } elseif ($row['KFF1'] > 0 and $row['KFF1'] > 1) {
                    echo '#FFF';
                  } else {
                    echo '#FFF';
                  } ?>">
                      <?php if ($row['KFF1'] == 0) {
                        echo '';
                      } else {
                        echo round($row['KFF1'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if ($row['KMO1'] > 0 and $row['KMO1'] <= 7) {
                    echo '#0F0';
                  }
                  if ($row['KMO1'] > 7) {
                    echo '#F00';
                  } ?>;
color:<?php if ($row['KMO1'] > 0 and $row['KMO1'] <= 7) {
                    echo '#000';
                  } elseif ($row['KMO1'] > 0 and $row['KMO1'] > 7) {
                    echo '#FFF';
                  } else {
                    echo '#FFF';
                  } ?>">
                      <?php if ($row['KMO1'] == 0) {
                        echo '';
                      } else {
                        echo round($row['KMO1'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if ($row['KDI1'] > 0 and $row['KDI1'] <= 6) {
                    echo '#0F0';
                  }
                  if ($row['KDI1'] > 6) {
                    echo '#F00';
                  } ?>;
color:<?php if ($row['KDI1'] > 0 and $row['KDI1'] <= 6) {
                    echo '#000';
                  } elseif ($row['KDI1'] > 0 and $row['KDI1'] > 6) {
                    echo '#FFF';
                  } else {
                    echo '#FFF';
                  } ?>">
                      <?php if ($row['KDI1'] == 0) {
                        echo '';
                      } else {
                        echo round($row['KDI1'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if ($row['KFF2'] > 0 and $row['KFF2'] <= 1) {
                    echo '#0F0';
                  }
                  if ($row['KFF2'] > 1) {
                    echo '#F00';
                  } ?>;
color:<?php if ($row['KFF2'] > 0 and $row['KFF2'] <= 1) {
                    echo '#000';
                  } elseif ($row['KFF2'] > 0 and $row['KFF2'] > 1) {
                    echo '#FFF';
                  } else {
                    echo '#FFF';
                  } ?>">
                      <?php if ($row['KFF2'] == 0) {
                        echo '';
                      } else {
                        echo round($row['KFF2'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if ($row['KMO2'] > 0 and $row['KMO2'] <= 7) {
                    echo '#0F0';
                  }
                  if ($row['KMO2'] > 7) {
                    echo '#F00';
                  } ?>;
color:<?php if ($row['KMO2'] > 0 and $row['KMO2'] <= 7) {
                    echo '#000';
                  } elseif ($row['KMO2'] > 0 and $row['KMO2'] > 7) {
                    echo '#FFF';
                  } else {
                    echo '#FFF';
                  } ?>">
                      <?php if ($row['KMO2'] == 0) {
                        echo '';
                      } else {
                        echo round($row['KMO2'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if ($row['KDI2'] > 0 and $row['KDI2'] <= 6) {
                    echo '#0F0';
                  }
                  if ($row['KDI2'] > 6) {
                    echo '#F00';
                  } ?>;
color:<?php if ($row['KDI2'] > 0 and $row['KDI2'] <= 6) {
                    echo '#000';
                  } elseif ($row['KDI2'] > 0 and $row['KDI2'] > 6) {
                    echo '#FFF';
                  } else {
                    echo '#FFF';
                  } ?>">
                      <?php if ($row['KDI2'] == 0) {
                        echo '';
                      } else {
                        echo round($row['KDI2'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if ($row['KFF3'] > 0 and $row['KFF3'] <= 1) {
                    echo '#0F0';
                  }
                  if ($row['KFF3'] > 1) {
                    echo '#F00';
                  } ?>;
color:<?php if ($row['KFF3'] > 0 and $row['KFF3'] <= 1) {
                    echo '#000';
                  } elseif ($row['KFF3'] > 0 and $row['KFF3'] > 1) {
                    echo '#FFF';
                  } else {
                    echo '#FFF';
                  } ?>">
                      <?php if ($row['KFF3'] == 0) {
                        echo '';
                      } else {
                        echo round($row['KFF3'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if ($row['KMO3'] > 0 and $row['KMO3'] <= 7) {
                    echo '#0F0';
                  }
                  if ($row['KMO3'] > 7) {
                    echo '#F00';
                  } ?>;
color:<?php if ($row['KMO3'] > 0 and $row['KMO3'] <= 7) {
                    echo '#000';
                  } elseif ($row['KMO3'] > 0 and $row['KMO3'] > 7) {
                    echo '#FFF';
                  } else {
                    echo '#FFF';
                  } ?>">
                      <?php if ($row['KMO3'] == 0) {
                        echo '';
                      } else {
                        echo round($row['KMO3'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if ($row['KDI3'] > 0 and $row['KDI3'] <= 6) {
                    echo '#0F0';
                  }
                  if ($row['KDI3'] > 6) {
                    echo '#F00';
                  } ?>;
color:<?php if ($row['KDI3'] > 0 and $row['KDI3'] <= 6) {
                    echo '#000';
                  } elseif ($row['KDI3'] > 0 and $row['KDI3'] > 6) {
                    echo '#FFF';
                  } else {
                    echo '#FFF';
                  } ?>">
                      <?php if ($row['KDI3'] == 0) {
                        echo '';
                      } else {
                        echo round($row['KDI3'], 2);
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