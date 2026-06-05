<?php
include '../../conn.php';
include '../../fungsi_new.php';
include '../../function/get_lhpp.php';
$time_sekarang = time();
if (isset($_GET['ep']) == '') {
  $ep = '';
} else {
  $ep = $_GET['ep'];
}
if ($ep == 1) {
  $tt = '.';
  $km = ',';
} elseif ($ep == 2) {
  $tt = '.';
  $km = '.';
}
if (!isset($_GET['pu']) || $_GET['pu'] == '') {
  $pu = 'BGA';
} else {
  $pu = $_GET['pu'];
}
$pu0 = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE (nama_provinsi='$pu' or nama_region='$pu' or nama_unit='$pu') AND kelompok='Mill'");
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
$thn2 = $thn1 - 1; //$thn2 = substr($pl,0,4);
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
$pta = str_replace("tgl", "", $ptg1);
$bln2 = $bln1 - 1;
$tsdhi = sdhi($w0);
$sbl = sdbl($bln1);
if ($bln1 == 10) {
  $bln_text = 'OKTOBER';
} elseif ($bln1 == 11) {
  $bln_text = 'NOVEMBER';
} elseif ($bln1 == 12) {
  $bln_text = 'DESEMBER';
} else {
  $bln_text = bulan_angka($bln1);
}
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Mill KER Losess.xls");
?>
<h1>MILL KER LOSESS</h1>
Periode : <?php echo $bln_text . ' ' . $thn1; ?>

<table cellpadding="0" cellspacing="0" border="1" class="display" id="example" style="background:#ccff99">
  <thead class="bg-primary">
    <tr class="text-white bg-primary" style="border: 1px solid black;background:#ccff99">
      <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">UNIT</th>
      <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">TPH</th>
      <th style="vertical-align:middle;text-align:center" rowspan="2" colspan="3">PRODUKSI KERNEL<br>(TON)</th>
      <th style="vertical-align:middle;text-align:center" colspan="15">Kernel Losess</th>
    <tr class="text-white bg-primary" style="border: 1px solid black">
      <th style="vertical-align:middle;text-align:center" colspan="3">Fruit Losess<br>(Std : 0,03)</th>
      <th style="vertical-align:middle;text-align:center" colspan="3">Cyclone Fibre<br>(Std : 0,14)</th>
      <th style="vertical-align:middle;text-align:center" colspan="3">LTDS<br>(Std : 0,04)</th>
      <th style="vertical-align:middle;text-align:center" colspan="3">Claybath<br>(Std : 0,03)</th>
      <th style="vertical-align:middle;text-align:center" colspan="3">Total<br>(Std : 0,24)</th>
    <tr class="text-white bg-primary" style="border: 1px solid black;background:#ccff99">
      <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Hi</th>
      <th style="vertical-align:middle;text-align:center">sdHi</th>
      <th style="vertical-align:middle;text-align:center">SdBi</th>
      <th style="vertical-align:middle;text-align:center">Hi</th>
      <th style="vertical-align:middle;text-align:center">sdHi</th>
      <th style="vertical-align:middle;text-align:center">SdBi</th>
      <th style="vertical-align:middle;text-align:center">Hi</th>
      <th style="vertical-align:middle;text-align:center">sdHi</th>
      <th style="vertical-align:middle;text-align:center">SdBi</th>
      <th style="vertical-align:middle;text-align:center">Hi</th>
      <th style="vertical-align:middle;text-align:center">sdHi</th>
      <th style="vertical-align:middle;text-align:center">SdBi</th>
      <th style="vertical-align:middle;text-align:center">Hi</th>
      <th style="vertical-align:middle;text-align:center">sdHi</th>
      <th style="vertical-align:middle;text-align:center">SdBi</th>
      <th style="vertical-align:middle;text-align:center">Hi</th>
      <th style="vertical-align:middle;text-align:center">sdHi</th>
      <th style="vertical-align:middle;text-align:center">SdBi</th>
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

    $kernel1 = get_lhpp_actual('KRNL', $thn1, $xb0, $w0);
    // $ar = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='KRNL' AND $where");

    $data_losses = get_lhpp_losses(['KILF', 'KDLF', 'KBLF', 'KICF', 'KDCF', 'KBCF', 'KILT', 'KDLT', 'KBLT', 'KICB', 'KDCB', 'KBCB', 'KITT', 'KDTT', 'KBTT'], $thn1, $bln1, $w0);
    // $ary3 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail in ('KILF','KDLF','KBLF','KICF','KDCF','KBCF','KILT','KDLT','KBLT','KICB','KDCB','KBCB','KITT','KDTT','KBTT') AND $where");

    $ab = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='KRNL' AND $where");


    $data = [];
    foreach ($rg as $key => $val) {
      $data[$key] = $val;
      $region = $val['nama_region'];
      $no++;

      $tph = get_sum_bgt_mill($tbl_tph, $region);
      $data[$key] += ['tph' => $tph];
      $tcpohi = get_esum_hi_mill($ptg1, $kernel1, $region);
      $tcposd = get_sum_tsdhi_mill($w0, $kernel1, $region);
      $data[$key] += [
        'tcpohi' => $tcpohi,
        'tcposd' => $tcposd,
      ];

      $tcposl = get_sum_sbi_mill($bln1, $ab, $region);

      $tcposb = $tcposd + $tcposl;

      $data[$key] += ['tcposb' => $tcposb];
      $HI1 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['KILF'], $region);
      $SD1 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['KDLF'], $region);
      $SB1 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['KBLF'], $region);
      $HI2 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['KICF'], $region);
      $SD2 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['KDCF'], $region);
      $SB2 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['KBCF'], $region);
      $HI3 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['KILT'], $region);
      $SD3 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['KDLT'], $region);
      $SB3 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['KBLT'], $region);
      $HI4 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['KICB'], $region);
      $SD4 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['KDCB'], $region);
      $SB4 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['KDCB'], $region);
      $HI5 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['KITT'], $region);
      $SD5 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['KDTT'], $region);
      $SB5 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['KBTT'], $region);


      $data[$key] += [
        'HI1' => $HI1,
        'SD1' => $SD1,
        'SB1' => $SB1,
        'HI2' => $HI2,
        'SD2' => $SD2,
        'SB2' => $SB2,
        'HI3' => $HI3,
        'SD3' => $SD3,
        'SB3' => $SB3,
        'HI4' => $HI4,
        'SD4' => $SD4,
        'SB4' => $SB4,
        'HI5' => $HI5,
        'SD5' => $SD5,
        'SB5' => $SB5,

      ];
    }



    foreach ($data as $key => $row) {
      if ($row['HI1'] > 0.03) {
        $fph1 = '#FFF';
        $wph1 = '#F00';
      } elseif ($row['HI1'] > 0 and $row['HI1'] <= 0.03) {
        $fph1 = '#000';
        $wph1 = '#0F0';
      } else {
        $fph1 = '#fff';
        $wph1 = '';
      }
      if ($row['HI2'] > 0.14) {
        $fph2 = '#FFF';
        $wph2 = '#F00';
      } elseif ($row['HI2'] > 0 and $row['HI2'] <= 0.14) {
        $fph2 = '#000';
        $wph2 = '#0F0';
      } else {
        $fph2 = '#fff';
        $wph2 = '';
      }
      if ($row['HI3'] > 0.04) {
        $fph3 = '#FFF';
        $wph3 = '#F00';
      } elseif ($row['HI3'] > 0 and $row['HI3'] <= 0.04) {
        $fph3 = '#000';
        $wph3 = '#0F0';
      } else {
        $fph3 = '#fff';
        $wph3 = '';
      }
      if ($row['HI4'] > 0.03) {
        $fph4 = '#FFF';
        $wph4 = '#F00';
      } elseif ($row['HI4'] > 0 and $row['HI4'] <= 0.03) {
        $fph4 = '#000';
        $wph4 = '#0F0';
      } else {
        $fph4 = '#fff';
        $wph4 = '';
      }
      if ($row['HI5'] > 0.24) {
        $fph5 = '#FFF';
        $wph5 = '#F00';
      } elseif ($row['HI5'] > 0 and $row['HI5'] <= 0.24) {
        $fph5 = '#000';
        $wph5 = '#0F0';
      } else {
        $fph5 = '#fff';
        $wph5 = '';
      }

      if ($row['SD1'] > 0.03) {
        $fps1 = '#FFF';
        $wps1 = '#F00';
      } elseif ($row['SD1'] > 0 and $row['SD1'] <= 0.03) {
        $fps1 = '#000';
        $wps1 = '#0F0';
      } else {
        $fps1 = '#fff';
        $wps1 = '';
      }
      if ($row['SD2'] > 0.14) {
        $fps2 = '#FFF';
        $wps2 = '#F00';
      } elseif ($row['SD2'] > 0 and $row['SD2'] <= 0.14) {
        $fps2 = '#000';
        $wps2 = '#0F0';
      } else {
        $fps2 = '#fff';
        $wps2 = '';
      }
      if ($row['SD3'] > 0.04) {
        $fps3 = '#FFF';
        $wps3 = '#F00';
      } elseif ($row['SD3'] > 0 and $row['SD3'] <= 0.04) {
        $fps3 = '#000';
        $wps3 = '#0F0';
      } else {
        $fps3 = '#fff';
        $wps3 = '';
      }
      if ($row['SD4'] > 0.03) {
        $fps4 = '#FFF';
        $wps4 = '#F00';
      } elseif ($row['SD4'] > 0 and $row['SD4'] <= 0.03) {
        $fps4 = '#000';
        $wps4 = '#0F0';
      } else {
        $fps4 = '#fff';
        $wps4 = '';
      }
      if ($row['SD5'] > 0.24) {
        $fps5 = '#FFF';
        $wps5 = '#F00';
      } elseif ($row['SD5'] > 0 and $row['SD5'] <= 0.24) {
        $fps5 = '#000';
        $wps5 = '#0F0';
      } else {
        $fps5 = '#fff';
        $wps5 = '';
      }

      if ($row['SB1'] > 0.03) {
        $fpb1 = '#FFF';
        $wpb1 = '#F00';
      } elseif ($row['SB1'] > 0 and $row['SB1'] <= 0.03) {
        $fpb1 = '#000';
        $wpb1 = '#0F0';
      } else {
        $fpb1 = '#fff';
        $wpb1 = '';
      }
      if ($row['SB2'] > 0.14) {
        $fpb2 = '#FFF';
        $wpb2 = '#F00';
      } elseif ($row['SB2'] > 0 and $row['SB2'] <= 0.14) {
        $fpb2 = '#000';
        $wpb2 = '#0F0';
      } else {
        $fpb2 = '#fff';
        $wpb2 = '';
      }
      if ($row['SB3'] > 0.04) {
        $fpb3 = '#FFF';
        $wpb3 = '#F00';
      } elseif ($row['SB3'] > 0 and $row['SB3'] <= 0.04) {
        $fpb3 = '#000';
        $wpb3 = '#0F0';
      } else {
        $fpb3 = '#fff';
        $wpb3 = '';
      }
      if ($row['SB4'] > 0.03) {
        $fpb4 = '#FFF';
        $wpb4 = '#F00';
      } elseif ($row['SB4'] > 0 and $row['SB4'] <= 0.03) {
        $fpb4 = '#000';
        $wpb4 = '#0F0';
      } else {
        $fpb4 = '#fff';
        $wpb4 = '';
      }
      if ($row['SB5'] > 0.24) {
        $fpb5 = '#FFF';
        $wpb5 = '#F00';
      } elseif ($row['SB5'] > 0 and $row['SB5'] <= 0.24) {
        $fpb5 = '#000';
        $wpb5 = '#0F0';
      } else {
        $fpb5 = '#fff';
        $wpb5 = '';
      }

      $style = strukturColor($key, $row['nama_region'], $pu, 'strong');
      $bb = $style['bb'];
      $tebal = $style['tebal'];
    ?>
      <tr class="" style="border: 1px solid black;font-weight:<?php echo $tebal ?>">
        <td class="td" style="position:sticky; left: 0; z-index: 2; vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo uk($row['nama_region']); ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
          <?= $row['tph'] == 0 ? '' : str_replace($tt, $km, $row['tph']) ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
          <?php if ($row['tcpohi'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['tcpohi']);
          } ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
          <?php if ($row['tcposd'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['tcposd']);
          } ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
          <?php if ($row['tcposb'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['tcposb']);
          } ?></td>

        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wph1 ?>;color:<?php echo $fph1 ?>">
          <?php if ($row['HI1'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['HI1']);
          } ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wps1 ?>;color:<?php echo $fps1 ?>">
          <?php if ($row['SD1'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['SD1']);
          } ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wpb1 ?>;color:<?php echo $fpb1 ?>">
          <?php if ($row['SB1'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['SB1']);
          } ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wph2 ?>;color:<?php echo $fph2 ?>">
          <?php if ($row['HI2'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['HI2']);
          } ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wps2 ?>;color:<?php echo $fps2 ?>">
          <?php if ($row['SD2'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['SD2']);
          } ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wpb2 ?>;color:<?php echo $fpb2 ?>">
          <?php if ($row['SB2'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['SB2']);
          } ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wph3 ?>;color:<?php echo $fph3 ?>">
          <?php if ($row['HI3'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['HI3']);
          } ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wps3 ?>;color:<?php echo $fps3 ?>">
          <?php if ($row['SD3'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['SD3']);
          } ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wpb3 ?>;color:<?php echo $fpb3 ?>">
          <?php if ($row['SB3'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['SB3']);
          } ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wph4 ?>;color:<?php echo $fph4 ?>">
          <?php if ($row['HI4'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['HI4']);
          } ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wps4 ?>;color:<?php echo $fps4 ?>">
          <?php if ($row['SD4'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['SD4']);
          } ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wpb4 ?>;color:<?php echo $fpb4 ?>">
          <?php if ($row['SB4'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['SB4']);
          } ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wph5 ?>;color:<?php echo $fph5 ?>">
          <?php if ($row['HI5'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['HI5']);
          } ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wps5 ?>;color:<?php echo $fps5 ?>">
          <?php if ($row['SD5'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['SD5']);
          } ?></td>
        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wpb5 ?>;color:<?php echo $fpb5 ?>">
          <?php if ($row['SB5'] == 0) {
            echo '';
          } else {
            echo str_replace($tt, $km, $row['SB5']);
          } ?></td>
      </tr>
    <?php } ?>
  </tbody>
</table>
<br>Print date : <?php echo date('d-m-Y H:i:s'); ?>