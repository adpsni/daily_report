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
                  <th style="vertical-align:middle;text-align:center" colspan="6">Pengiriman CPO (Ton)</th>
                  <th style="vertical-align:middle;text-align:center" colspan="13">Stock CPO per Storage</th>
                  <th style="vertical-align:middle;text-align:center" colspan="4" rowspan="2">Stock PK</th>
                <tr class="text-white bg-primary" style="border: 1px solid black">
                  <th style="vertical-align:middle;text-align:center" colspan="3">CPO</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">KERNEL</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">Stock CPO (Hi)</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">Storage 1</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">Storage 2</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">Storage 3</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">Storage 4</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">Storage 5</th>
                <tr class="text-white bg-primary" style="border: 1px solid black">
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Hi</th>
                  <th style="vertical-align:middle;text-align:center">SdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                  <th style="vertical-align:middle;text-align:center">Hi</th>
                  <th style="vertical-align:middle;text-align:center">SdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                  <th style="vertical-align:middle;text-align:center">Total</th>
                  <th style="vertical-align:middle;text-align:center">In<br>Spec</th>
                  <th style="vertical-align:middle;text-align:center">Out<br>Spec</th>
                  <th style="vertical-align:middle;text-align:center">FFA</th>
                  <th style="vertical-align:middle;text-align:center">Ton</th>
                  <th style="vertical-align:middle;text-align:center">FFA</th>
                  <th style="vertical-align:middle;text-align:center">Ton</th>
                  <th style="vertical-align:middle;text-align:center">FFA</th>
                  <th style="vertical-align:middle;text-align:center">Ton</th>
                  <th style="vertical-align:middle;text-align:center">FFA</th>
                  <th style="vertical-align:middle;text-align:center">Ton</th>
                  <th style="vertical-align:middle;text-align:center">FFA</th>
                  <th style="vertical-align:middle;text-align:center">Ton</th>
                  <th style="vertical-align:middle;text-align:center">FFA</th>
                  <th style="vertical-align:middle;text-align:center">Moist</th>
                  <th style="vertical-align:middle;text-align:center">Dirt</th>
                  <th style="vertical-align:middle;text-align:center">Ton</th>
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

                $tbl_cpo_mksk = get_lhpp_actual_cpo('MKSK', $thn1, $xb0, $w0);
                $tbl_ker_iksk = get_lhpp_actual_kernel('IKSK', $thn1, $xb0, $w0);
                $tbl_stock_cpo = stock_cpo(['SINT', 'SOTT'], $thn1, $xb0, $w0);
                // $tbl_sott = get_lhpp_actual3('SOTT', $thn1, $xb0, $w0);

                $tbl_cpt1 = get_lhpp_storage('CPT1', $thn1, $xb0, $w0);
                $tbl_cpt2 = get_lhpp_storage('CPT2', $thn1, $xb0, $w0);
                $tbl_cpt3 = get_lhpp_storage('CPT3', $thn1, $xb0, $w0);
                $tbl_cpt4 = get_lhpp_storage('CPT4', $thn1, $xb0, $w0);
                $tbl_cpt5 = get_lhpp_storage('CPT5', $thn1, $xb0, $w0);

                $tbl_cpf1 = get_lhpp_storage('CPF1', $thn1, $xb0, $w0);
                $tbl_cpf2 = get_lhpp_storage('CPF2', $thn1, $xb0, $w0);
                $tbl_cpf3 = get_lhpp_storage('CPF3', $thn1, $xb0, $w0);
                $tbl_cpf4 = get_lhpp_storage('CPF4', $thn1, $xb0, $w0);
                $tbl_cpf5 = get_lhpp_storage('CPF5', $thn1, $xb0, $w0);

                $tbl_kstt = get_lhpp_storage('KSTT', $thn1, $xb0, $w0);
                $tbl_kstf = get_lhpp_storage('KSTF', $thn1, $xb0, $w0);
                $tbl_kstm = get_lhpp_storage('KSTM', $thn1, $xb0, $w0);
                $tbl_kstd = get_lhpp_storage('KSTD', $thn1, $xb0, $w0);

                $ab = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail in ('MKSK','IKSK') AND $where");


                $data = [];
                foreach ($rg as $key => $val) {

                  $data[$key] = $val;
                  $region = $val['nama_region'];
                  $no++;;

                  $tph = get_sum_bgt_mill_avarage($tbl_tph, $region);
                  $data[$key] += ['tph' => $tph];

                  foreach ($tbl_stock_cpo as $value) {
                    if (isset($value['SINT']) && is_array($value['SINT'])) {
                      $sint = get_sum_hi_mill($ptg1, $value['SINT'], $region);
                      $CPTI = $sint;
                    }
                    if (isset($value['SOTT']) && is_array($value['SOTT'])) {
                      $sott = get_sum_hi_mill($ptg1, $value['SOTT'], $region);
                      $CPTO = $sott;
                    }
                  }
                  $mksk = get_sum_tsdhi_hi_2($w0, $ptg1, $tbl_cpo_mksk, $region);
                  $tcpohi = $mksk['hi'];
                  $tcposd = $mksk['sdhi'];

                  $iksk = get_sum_tsdhi_hi_2($w0, $ptg1, $tbl_ker_iksk, $region);
                  $tkerhi = $iksk['hi'];
                  $tkersd = $iksk['sdhi'];


                  $data[$key] += [
                    'tcpohi' => $tcpohi,
                    'tcposd' => $tcposd,
                    'tkerhi' => $tkerhi,
                    'tkersd' => $tkersd,
                    'CPTI' => $CPTI,
                    'CPTO' => $CPTO,
                  ];


                  $mksk_bln = get_sum_sbi_id_ket_2($bln1, $bi, $thn1, $thn2, $ab, 'MKSK', 'Aktual', $region);
                  $tcposl = $mksk_bln['sdbi'];

                  $iksk_bln = get_sum_sbi_id_ket_2($bln1, $bi, $thn1, $thn2, $ab, 'IKSK', 'Aktual', $region);
                  $tkersl = $iksk_bln['sdbi'];


                  $tcposb = $tcposd + $tcposl;
                  $tkersb = $tkersd + $tkersl;
                  $data[$key] += [
                    "tcposb" => $tcposb,
                    "tkersb" => $tkersb,
                  ];
                  $cposumhi = $cposumsd = $cposumsl = $cposumsb = 0;
                  $kersumhi = $kersumsd = $kersumsl = $kersumsb = 0;
                  $tCPT1 = $tCPT2 = $tCPT3 = $tCPT4 = $tCPT5 = $tCPF1 = $tCPF2 = $tCPF3 = $tCPF4 = $tCPF5 = 0;
                  $tKSTT = $tKSTF = $tKSTM = $tKSTD = 0;
                  //$CPT1I = $CPT2I = $CPT3I = $CPT4I = $CPT5I = $CPT1O = $CPT2O = $CPT3O = $CPT4O = $CPT5O = 0;
                  $stot = stot2($rg2, $region);
                  $length = count($stot) - 1;
                  foreach ($stot as $long => $atot) {
                    $mill = $atot['nama_region'];
                    $mksk = get_sum_tsdhi_hi($w0, $ptg1, $tbl_cpo_mksk, $mill);
                    // $mksk = get_sum_tsdhi_hihl_id($w0, $ptg1, $ptg2, $thn1, $thn2, $ar, 'MKSK', 'Aktual', $mill);
                    $cpohi = $mksk['hi'];
                    $cposd = $mksk['sdhi'];
                    $iksk = get_sum_tsdhi_hi($w0, $ptg1, $tbl_ker_iksk, $mill);
                    // $iksk = get_sum_tsdhi_hihl_id($w0, $ptg1, $ptg2, $thn1, $thn2, $ar, 'IKSK', 'Aktual', $mill);
                    $kerhi = $iksk['hi'];
                    $kersd = $iksk['sdhi'];


                    $mksk_bln = get_sum_sbi_id_ket($bln1, $thn1, $thn2, $ab, 'MKSK', 'Aktual', $mill);
                    $cposl = $mksk_bln['sdbi'];

                    $ikk_bln = get_sum_sbi_id_ket($bln1, $thn1, $thn2, $ab, 'IKSK', 'Aktual', $mill);
                    $kersl = $ikk_bln['sdbi'];


                    $oCPT1 = get_hi_mill($ptg1, $tbl_cpt1, $mill);
                    $oCPT2 = get_hi_mill($ptg1, $tbl_cpt2, $mill);
                    $oCPT3 = get_hi_mill($ptg1, $tbl_cpt3, $mill);
                    $oCPT4 = get_hi_mill($ptg1, $tbl_cpt4, $mill);
                    $oCPT5 = get_hi_mill($ptg1, $tbl_cpt5, $mill);

                    $oCPF1 = get_hi_mill($ptg1, $tbl_cpf1, $mill);
                    $oCPF2 = get_hi_mill($ptg1, $tbl_cpf2, $mill);
                    $oCPF3 = get_hi_mill($ptg1, $tbl_cpf3, $mill);
                    $oCPF4 = get_hi_mill($ptg1, $tbl_cpf4, $mill);
                    $oCPF5 = get_hi_mill($ptg1, $tbl_cpf5, $mill);

                    $oKSTT = get_hi_mill($ptg1, $tbl_kstt, $mill);
                    $oKSTF = get_hi_mill($ptg1, $tbl_kstf, $mill);
                    $oKSTM = get_hi_mill($ptg1, $tbl_kstm, $mill);
                    $oKSTD = get_hi_mill($ptg1, $tbl_kstd, $mill);

                    $tCPT1 += $oCPT1;
                    $tCPF1 += $oCPT1 * $oCPF1;
                    $tCPT2 += $oCPT2;
                    $tCPF2 += $oCPT2 * $oCPF2;
                    $tCPT3 += $oCPT3;
                    $tCPF3 += $oCPT3 * $oCPF3;
                    $tCPT4 += $oCPT4;
                    $tCPF4 += $oCPT4 * $oCPF4;
                    $tCPT5 += $oCPT5;
                    $tCPF5 += $oCPT5 * $oCPF5;

                    $tKSTF += $oKSTT * $oKSTF;
                    $tKSTT += $oKSTT;
                    $tKSTM += $oKSTT * $oKSTM;
                    $tKSTD += $oKSTT * $oKSTD;

                    if ($long == $length) {
                      $CPT1 = $tCPT1;
                      if ($tCPF1 == 0 or $tCPT1 == 0) {
                        $CPF1 = 0;
                      } else {
                        $CPF1 = $tCPF1 / $tCPT1;
                      }

                      $CPT2 = $tCPT2;
                      if ($tCPF2 == 0 or $tCPT2 == 0) {
                        $CPF2 = 0;
                      } else {
                        $CPF2 = $tCPF2 / $tCPT2;
                      }


                      $CPT3 = $tCPT3;
                      if ($tCPF3 == 0 or $tCPT3 == 0) {
                        $CPF3 = 0;
                      } else {
                        $CPF3 = $tCPF3 / $tCPT3;
                      }

                      $CPT4 = $tCPT4;
                      if ($tCPF4 == 0 or $tCPT4 == 0) {
                        $CPF4 = 0;
                      } else {
                        $CPF4 = $tCPF4 / $tCPT4;
                      }

                      $CPT5 = $tCPT5;
                      if ($tCPF5 == 0 or $tCPT5 == 0) {
                        $CPF5 = 0;
                      } else {
                        $CPF5 = $tCPF5 / $tCPT5;
                      }




                      $KSTT = $tKSTT;
                      if ($tKSTF == 0 or $tKSTT == 0) {
                        $KSTF = 0;
                      } else {
                        $KSTF = $tKSTF / $tKSTT;
                      }

                      if ($tKSTM == 0 or $tKSTT == 0) {
                        $KSTM = 0;
                      } else {
                        $KSTM = $tKSTM / $tKSTT;
                      }

                      if ($tKSTD == 0 or $tKSTT == 0) {
                        $KSTD = 0;
                      } else {
                        $KSTD = $tKSTD / $tKSTT;
                      }
                      $data[$key] += [
                        'CPF1' => $CPF1,
                        'CPT1' => $CPT1,
                        'CPF2' => $CPF2,
                        'CPT2' => $CPT2,
                        'CPF3' => $CPF3,
                        'CPT3' => $CPT3,
                        'CPF4' => $CPF4,
                        'CPT4' => $CPT4,
                        'CPF5' => $CPF5,
                        'CPT5' => $CPT5,
                        'KSTF' => $KSTF,
                        'KSTT' => $KSTT,
                        'KSTM' => $KSTM,
                        'KSTD' => $KSTD,
                      ];
                    }
                  }
                }

                foreach ($data as $key => $row) {

                  if ($row['CPF1'] > 4.7) {
                    $fp1 = '#FFF';
                    $wp1 = '#F00';
                  } //merah
                  elseif ($row['CPF1'] > 3.5 and $row['CPF1'] <= 4.7) {
                    $fp1 = '#000';
                    $wp1 = '#FF0';
                  } //kuning
                  elseif ($row['CPF1'] > 0 and $row['CPF1'] <= 3.5) {
                    $fp1 = '#000';
                    $wp1 = '#0F0';
                  } //biru
                  else {
                    $fp1 = '#FFF';
                    $wp1 = '';
                  }
                  if ($row['CPF2'] > 4.7) {
                    $fp2 = '#FFF';
                    $wp2 = '#F00';
                  } //merah
                  elseif ($row['CPF2'] > 3.5 and $row['CPF2'] <= 4.7) {
                    $fp2 = '#000';
                    $wp2 = '#FF0';
                  } //kuning
                  elseif ($row['CPF2'] > 0 and $row['CPF2'] <= 3.5) {
                    $fp2 = '#000';
                    $wp2 = '#0F0';
                  } //biru
                  else {
                    $fp2 = '#FFF';
                    $wp2 = '';
                  }
                  if ($row['CPF3'] > 4.7) {
                    $fp3 = '#FFF';
                    $wp3 = '#F00';
                  } //merah
                  elseif ($row['CPF3'] > 3.5 and $row['CPF3'] <= 4.7) {
                    $fp3 = '#000';
                    $wp3 = '#FF0';
                  } //kuning
                  elseif ($row['CPF3'] > 0 and $row['CPF3'] <= 3.5) {
                    $fp3 = '#000';
                    $wp3 = '#0F0';
                  } //biru
                  else {
                    $fp3 = '#FFF';
                    $wp3 = '';
                  }
                  if ($row['CPF4'] > 4.7) {
                    $fp4 = '#FFF';
                    $wp4 = '#F00';
                  } //merah
                  elseif ($row['CPF4'] > 3.5 and $row['CPF4'] <= 4.7) {
                    $fp4 = '#000';
                    $wp4 = '#FF0';
                  } //kuning
                  elseif ($row['CPF4'] > 0 and $row['CPF4'] <= 3.5) {
                    $fp4 = '#000';
                    $wp4 = '#0F0';
                  } //biru
                  else {
                    $fp4 = '#FFF';
                    $wp4 = '';
                  }
                  if ($row['CPF5'] > 4.7) {
                    $fp5 = '#FFF';
                    $wp5 = '#F00';
                  } //merah
                  elseif ($row['CPF5'] > 3.5 and $row['CPF5'] <= 4.7) {
                    $fp5 = '#000';
                    $wp5 = '#FF0';
                  } //kuning
                  elseif ($row['CPF5'] > 0 and $row['CPF5'] <= 3.5) {
                    $fp5 = '#000';
                    $wp5 = '#0F0';
                  } //biru
                  else {
                    $fp5 = '#FFF';
                    $wp5 = '';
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
                        echo ribu($row['tcpohi']);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['tcposd'] == 0) {
                        echo '';
                      } else {
                        echo ribu($row['tcposd']);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['tcposb'] == 0) {
                        echo '';
                      } else {
                        echo ribu($row['tcposb']);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['tkerhi'] == 0) {
                        echo '';
                      } else {
                        echo ribu($row['tkerhi']);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['tkersd'] == 0) {
                        echo '';
                      } else {
                        echo ribu($row['tkersd']);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['tkersb'] == 0) {
                        echo '';
                      } else {
                        echo ribu($row['tkersb']);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if (($row['CPTI'] + $row['CPTO']) == 0) {
                        echo '';
                      } else {
                        echo ribu($row['CPTI'] + $row['CPTO']);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['CPTI'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['CPTI']);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['CPTO'] == 0) {
                        echo '';
                      } else {
                        echo ribu($row['CPTO']);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp1 ?>;color:<?php echo $fp1 ?>">
                      <?php if ($row['CPF1'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['CPF1'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['CPT1'] == 0) {
                        echo '';
                      } else {
                        echo ribu($row['CPT1']);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp2 ?>;color:<?php echo $fp2 ?>">
                      <?php if ($row['CPF2'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['CPF2'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['CPT2'] == 0) {
                        echo '';
                      } else {
                        echo ribu($row['CPT2']);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp3 ?>;color:<?php echo $fp3 ?>">
                      <?php if ($row['CPF3'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['CPF3'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['CPT3'] == 0) {
                        echo '';
                      } else {
                        echo ribu($row['CPT3']);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp4 ?>;color:<?php echo $fp4 ?>">
                      <?php if ($row['CPF4'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['CPF4'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['CPT4'] == 0) {
                        echo '';
                      } else {
                        echo ribu($row['CPT4']);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp5 ?>;color:<?php echo $fp5 ?>">
                      <?php if ($row['CPF5'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['CPF5'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['CPT5'] == 0) {
                        echo '';
                      } else {
                        echo ribu($row['CPT5']);
                      }   ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['KSTF'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['KSTF'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['KSTM'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['KSTM'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['KSTD'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['KSTD'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['KSTT'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['KSTT'], 0);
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