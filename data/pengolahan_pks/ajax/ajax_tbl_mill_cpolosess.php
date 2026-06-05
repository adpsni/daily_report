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
                  <th style="vertical-align:middle;text-align:center" colspan="18">Oil Losess</th>
                <tr class="text-white bg-primary" style="border: 1px solid black">
                  <th style="vertical-align:middle;text-align:center" colspan="3">Empty Bunch<br>(Std : 0,34)</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">Fruit Losess<br>(Std : 0,05)</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">Press Cake Fibre<br>(Std : 0,46)</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">Nut<br>(Std : 0,05)</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">Final Effluent<br>(Std : 0,40)</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">Total<br>(Std : 1,30)</th>
                <tr class="text-white bg-primary" style="border: 1px solid black">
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

                // $ar = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail='CPOK' AND $where");

                $cpok1 = get_lhpp_actual('CPOK', $thn1, $xb0, $w0);

                $data_losses = get_lhpp_losses(['CIEB', 'CDEB', 'CBEB', 'CILF', 'CDLF', 'CBLF', 'CIPC', 'CDPC', 'CBPC', 'CINT', 'CDNT', 'CBNT', 'CIFE', 'CDFE', 'CBFE', 'CITT', 'CDTT', 'CBTT'], $thn1, $bln1, $w0);
                // $ary3 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail in ('CIEB','CDEB','CBEB','CILF','CDLF','CBLF','CIPC','CDPC','CBPC','CINT','CDNT','CBNT','CIFE','CDFE','CBFE','CITT','CDTT','CBTT') AND $where");

                $ab = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='CPOK' AND $where");


                $data = [];
                foreach ($rg as $key => $val) {
                  $data[$key] = $val;
                  $region = $val['nama_region'];
                  $no++;
                  $msum = msum($region);

                  $tph = get_sum_bgt_mill($tbl_tph, $region);
                  $data[$key] += ['tph' => $tph];

                  $tcpohi = get_esum_hi_mill($ptg1, $cpok1, $region);
                  $tcposd = get_sum_tsdhi_mill($w0, $cpok1, $region);
                  $data[$key] += [
                    'tcpohi' => $tcpohi,
                    'tcposd' => $tcposd,
                  ];

                  $tcposl = get_sum_sbi_mill($bln1, $ab, $region);

                  $tcposb = $tcposd + $tcposl;
                  $data[$key] += ['tcposb' => $tcposb];


                  $HI1 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['CIEB'], $region);
                  $SD1 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['CDEB'], $region);
                  $SB1 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['CBEB'], $region);
                  $HI2 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['CILF'], $region);
                  $SD2 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['CDLF'], $region);
                  $SB2 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['CBLF'], $region);
                  $HI3 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['CIPC'], $region);
                  $SD3 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['CDPC'], $region);
                  $SB3 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['CBPC'], $region);
                  $HI4 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['CINT'], $region);
                  $SD4 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['CDNT'], $region);
                  $SB4 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['CBNT'], $region);
                  $HI5 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['CIFE'], $region);
                  $SD5 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['CDFE'], $region);
                  $SB5 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['CBFE'], $region);
                  $HI6 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['CITT'], $region);
                  $SD6 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['CDTT'], $region);
                  $SB6 = get_esum_hi_mill_avg($ptg1, $data_losses[0]['CBTT'], $region);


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
                    'HI6' => $HI6,
                    'SD6' => $SD6,
                    'SB6' => $SB6,

                  ];
                }

                foreach ($data as $key => $row) {

                  if ($row['HI1'] > 0.34) {
                    $fph1 = '#FFF';
                    $wph1 = '#F00';
                  } elseif ($row['HI1'] > 0 and $row['HI1'] <= 0.34) {
                    $fph1 = '#000';
                    $wph1 = '#0F0';
                  } else {
                    $fph1 = '#FFF';
                    $wph1 = '';
                  }
                  if ($row['HI2'] > 0.05) {
                    $fph2 = '#FFF';
                    $wph2 = '#F00';
                  } elseif ($row['HI2'] > 0 and $row['HI2'] <= 0.05) {
                    $fph2 = '#000';
                    $wph2 = '#0F0';
                  } else {
                    $fph2 = '#FFF';
                    $wph2 = '';
                  }
                  if ($row['HI3'] > 0.46) {
                    $fph3 = '#FFF';
                    $wph3 = '#F00';
                  } elseif ($row['HI3'] > 0 and $row['HI3'] <= 0.46) {
                    $fph3 = '#000';
                    $wph3 = '#0F0';
                  } else {
                    $fph3 = '#FFF';
                    $wph3 = '';
                  }
                  if ($row['HI4'] > 0.05) {
                    $fph4 = '#FFF';
                    $wph4 = '#F00';
                  } elseif ($row['HI4'] > 0 and $row['HI4'] <= 0.05) {
                    $fph4 = '#000';
                    $wph4 = '#0F0';
                  } else {
                    $fph4 = '#FFF';
                    $wph4 = '';
                  }
                  if ($row['HI5'] > 0.40) {
                    $fph5 = '#FFF';
                    $wph5 = '#F00';
                  } elseif ($row['HI5'] > 0 and $row['HI5'] <= 0.40) {
                    $fph5 = '#000';
                    $wph5 = '#0F0';
                  } else {
                    $fph5 = '#FFF';
                    $wph5 = '';
                  }
                  if ($row['HI6'] > 1.30) {
                    $fph6 = '#FFF';
                    $wph6 = '#F00';
                  } elseif ($row['HI6'] > 0 and $row['HI6'] <= 1.30) {
                    $fph6 = '#000';
                    $wph6 = '#0F0';
                  } else {
                    $fph6 = '#FFF';
                    $wph6 = '';
                  }

                  if ($row['SD1'] > 0.34) {
                    $fps1 = '#FFF';
                    $wps1 = '#F00';
                  } elseif ($row['SD1'] > 0 and $row['SD1'] <= 0.34) {
                    $fps1 = '#000';
                    $wps1 = '#0F0';
                  } else {
                    $fps1 = '#FFF';
                    $wps1 = '';
                  }
                  if ($row['SD2'] > 0.05) {
                    $fps2 = '#FFF';
                    $wps2 = '#F00';
                  } elseif ($row['SD2'] > 0 and $row['SD2'] <= 0.05) {
                    $fps2 = '#000';
                    $wps2 = '#0F0';
                  } else {
                    $fps2 = '#FFF';
                    $wps2 = '';
                  }
                  if ($row['SD3'] > 0.46) {
                    $fps3 = '#FFF';
                    $wps3 = '#F00';
                  } elseif ($row['SD3'] > 0 and $row['SD3'] <= 0.46) {
                    $fps3 = '#000';
                    $wps3 = '#0F0';
                  } else {
                    $fps3 = '#FFF';
                    $wps3 = '';
                  }
                  if ($row['SD4'] > 0.05) {
                    $fps4 = '#FFF';
                    $wps4 = '#F00';
                  } elseif ($row['SD4'] > 0 and $row['SD4'] <= 0.05) {
                    $fps4 = '#000';
                    $wps4 = '#0F0';
                  } else {
                    $fps4 = '#FFF';
                    $wps4 = '';
                  }
                  if ($row['SD5'] > 0.40) {
                    $fps5 = '#FFF';
                    $wps5 = '#F00';
                  } elseif ($row['SD5'] > 0 and $row['SD5'] <= 0.40) {
                    $fps5 = '#000';
                    $wps5 = '#0F0';
                  } else {
                    $fps5 = '#FFF';
                    $wps5 = '';
                  }
                  if ($row['SD6'] > 1.30) {
                    $fps6 = '#FFF';
                    $wps6 = '#F00';
                  } elseif ($row['SD6'] > 0 and $row['SD6'] <= 1.30) {
                    $fps6 = '#000';
                    $wps6 = '#0F0';
                  } else {
                    $fps6 = '#FFF';
                    $wps6 = '';
                  }

                  if ($row['SB1'] > 0.34) {
                    $fpb1 = '#FFF';
                    $wpb1 = '#F00';
                  } elseif ($row['SB1'] > 0 and $row['SB1'] <= 0.34) {
                    $fpb1 = '#000';
                    $wpb1 = '#0F0';
                  } else {
                    $fpb1 = '#FFF';
                    $wpb1 = '';
                  }
                  if ($row['SB2'] > 0.05) {
                    $fpb2 = '#FFF';
                    $wpb2 = '#F00';
                  } elseif ($row['SB2'] > 0 and $row['SB2'] <= 0.05) {
                    $fpb2 = '#000';
                    $wpb2 = '#0F0';
                  } else {
                    $fpb2 = '#FFF';
                    $wpb2 = '';
                  }
                  if ($row['SB3'] > 0.46) {
                    $fpb3 = '#FFF';
                    $wpb3 = '#F00';
                  } elseif ($row['SB3'] > 0 and $row['SB3'] <= 0.46) {
                    $fpb3 = '#000';
                    $wpb3 = '#0F0';
                  } else {
                    $fpb3 = '#FFF';
                    $wpb3 = '';
                  }
                  if ($row['SB4'] > 0.05) {
                    $fpb4 = '#FFF';
                    $wpb4 = '#F00';
                  } elseif ($row['SB4'] > 0 and $row['SB4'] <= 0.05) {
                    $fpb4 = '#000';
                    $wpb4 = '#0F0';
                  } else {
                    $fpb4 = '#FFF';
                    $wpb4 = '';
                  }
                  if ($row['SB5'] > 0.40) {
                    $fpb5 = '#FFF';
                    $wpb5 = '#F00';
                  } elseif ($row['SB5'] > 0 and $row['SB5'] <= 0.40) {
                    $fpb5 = '#000';
                    $wpb5 = '#0F0';
                  } else {
                    $fpb5 = '#FFF';
                    $wpb5 = '';
                  }
                  if ($row['SB6'] > 1.30) {
                    $fpb6 = '#FFF';
                    $wpb6 = '#F00';
                  } elseif ($row['SB6'] > 0 and $row['SB6'] <= 1.30) {
                    $fpb6 = '#000';
                    $wpb6 = '#0F0';
                  } else {
                    $fpb6 = '#FFF';
                    $wpb6 = '';
                  }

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

                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wph1 ?>;color:<?php echo $fph1 ?>">
                      <?php if ($row['HI1'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['HI1'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wps1 ?>;color:<?php echo $fps1 ?>">
                      <?php if ($row['SD1'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['SD1'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wpb1 ?>;color:<?php echo $fpb1 ?>">
                      <?php if ($row['SB1'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['SB1'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wph2 ?>;color:<?php echo $fph2 ?>">
                      <?php if ($row['HI2'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['HI2'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wps2 ?>;color:<?php echo $fps2 ?>">
                      <?php if ($row['SD2'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['SD2'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wpb2 ?>;color:<?php echo $fpb2 ?>">
                      <?php if ($row['SB2'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['SB2'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wph3 ?>;color:<?php echo $fph3 ?>">
                      <?php if ($row['HI3'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['HI3'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wps3 ?>;color:<?php echo $fps3 ?>">
                      <?php if ($row['SD3'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['SD3'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wpb3 ?>;color:<?php echo $fpb3 ?>">
                      <?php if ($row['SB3'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['SB3'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wph4 ?>;color:<?php echo $fph4 ?>">
                      <?php if ($row['HI4'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['HI4'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wps4 ?>;color:<?php echo $fps4 ?>">
                      <?php if ($row['SD4'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['SD4'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wpb4 ?>;color:<?php echo $fpb4 ?>">
                      <?php if ($row['SB4'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['SB4'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wph5 ?>;color:<?php echo $fph5 ?>">
                      <?php if ($row['HI5'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['HI5'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wps5 ?>;color:<?php echo $fps5 ?>">
                      <?php if ($row['SD5'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['SD5'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wpb5 ?>;color:<?php echo $fpb5 ?>">
                      <?php if ($row['SB5'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['SB5'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wph6 ?>;color:<?php echo $fph6 ?>">
                      <?php if ($row['HI6'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['HI6'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wps6 ?>;color:<?php echo $fps6 ?>">
                      <?php if ($row['SD6'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['SD6'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wpb6 ?>;color:<?php echo $fpb6 ?>">
                      <?php if ($row['SB6'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['SB6'], 2);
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