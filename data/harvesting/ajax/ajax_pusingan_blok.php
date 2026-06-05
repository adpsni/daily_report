<?php
include '../../conn.php';
include '../../fungsi.php';

$time_sekarang = time();

if (!isset($_GET['pu']) || $_GET['pu'] == '') {
    $pu = '';
} else {
    $pu = $_GET['pu'];
}
if (isset($_GET['pu2']) && $_GET['pu2'] !== '') {
    $pu2 = $_GET['pu2'];
} else {
    $pu2 = ''; // Default value jika parameter pu2 tidak ada atau nilainya kosong
}
if (isset($_GET['view']) == '') {
    $view = 'BGA';
} else {
    $view = $_GET['view'];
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
$bln2 = $bln1 - 1;
$tsdhi = sdhi($w0);
$bl = 'b' . $bln2;
$sbl = sdbl($bln1);

$div = array();
$tgl = array();
$tahun_sekarang = date('Y');
$rd = mysqli_query($conn_master, "SELECT nama_unit as nama_region FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND LEFT(nama_unit,4)='$pu' AND kelompok='Divisi' AND status = 'Y';");

while ($d = mysqli_fetch_array($rd)) {
    array_push($div, array("div" => $d['nama_region']));
}
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE periode='$bln1'");
for ($ms = 1; $ms <= $w0; $ms++) {
    // $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE periode='$bln1' and tgl='$ms' ");
    while ($fr = mysqli_fetch_array($fr0)) {
        if ($fr['tgl'] == $ms) {
            $ml = $fr['ket'];
        }
    }
    if ($ml == 'M' or $ml == 'L') {
        $mc = '#CFF';
    } else {
        $mc = '';
    }
    array_push($tgl, array("lnk_tgl" => 'tgl' . $ms, "plh_tgl" => $ms, "ml" => $ml));
}

$xsum = esum_SQL($pu);
$result = array();
$field_harian = "b.tahun, b.periode, a.nama_provinsi as id_lokasi,a.cluster_region,a.class, a.nama_region as id_region,a.kelompok,a.status as status_region, b.estate, b.status, b.kadvel, b.tt, b.blok,  b.luastm, b.luaspn,b.id_detail, b.detail,b.tgl1,b.tgl2,b.tgl3,b.tgl4,b.tgl5,b.tgl6,b.tgl7,b.tgl8,b.tgl9,b.tgl10,b.tgl11,b.tgl12,b.tgl13,b.tgl14,b.tgl15,b.tgl16,b.tgl17,b.tgl18,b.tgl19,b.tgl20,b.tgl21,b.tgl22,b.tgl23,b.tgl24,b.tgl25,b.tgl26,b.tgl27,b.tgl28,b.tgl29,b.tgl30,b.tgl31,b.total";

$rg = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_pusingan_blok b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and '$xsum' group by tahun,periode,estate,kadvel,blok,id_detail ");

// $rg = mysqli_query($conn, "SELECT * FROM db_pusingan_blok where tahun='$thn1' and periode='$bln1' and estate='$xsum' group by tahun,periode,estate,kadvel,blok,id_detail ");
while ($f = mysqli_fetch_array($rg)) {
    array_push($result, array(
        'blok' => $f['blok'],
        'kadvel' => $f['kadvel'],
        'tt' => $f['tt'],
        'luaspanen' => $f['luaspn'],
        'id_detail' => $f['id_detail'],
        'tgl1' => $f['tgl1'],
        'tgl2' => $f['tgl2'],
        'tgl3' => $f['tgl3'],
        'tgl4' => $f['tgl4'],
        'tgl5' => $f['tgl5'],
        'tgl6' => $f['tgl6'],
        'tgl7' => $f['tgl7'],
        'tgl8' => $f['tgl8'],
        'tgl9' => $f['tgl9'],
        'tgl10' => $f['tgl10'],
        'tgl11' => $f['tgl11'],
        'tgl12' => $f['tgl12'],
        'tgl13' => $f['tgl13'],
        'tgl14' => $f['tgl14'],
        'tgl15' => $f['tgl15'],
        'tgl16' => $f['tgl16'],
        'tgl17' => $f['tgl17'],
        'tgl18' => $f['tgl18'],
        'tgl19' => $f['tgl19'],
        'tgl20' => $f['tgl20'],
        'tgl21' => $f['tgl21'],
        'tgl22' => $f['tgl22'],
        'tgl23' => $f['tgl23'],
        'tgl24' => $f['tgl24'],
        'tgl25' => $f['tgl25'],
        'tgl26' => $f['tgl26'],
        'tgl27' => $f['tgl27'],
        'tgl28' => $f['tgl28'],
        'tgl29' => $f['tgl29'],
        'tgl30' => $f['tgl30'],
        'tgl31' => $f['tgl31']
    ));
}

$nt = 0;
$whereArray = array();
foreach ($div as $key => $val1) {
    $whereArray[] = "'" . $val1['div'] . "'";
}
$where = implode(',', $whereArray);
$data = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_pusingan_blok b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.id_detail in ('PUSP','LUAS')");

// $crk = mysqli_query($conn, "SELECT * FROM db_pusingan_blok WHERE tahun='$thn1' and periode='$bln1' and estate IN ($where) group by estate, kadvel order by kadvel ");
// $rg = mysqli_query($conn, "SELECT sum(luaspn) as luaspn,blok,kadvel,tt, estate FROM db_pusingan_blok where tahun='$thn1' and periode='$bln1' and estate IN ($where) and id_detail='LUAS' group by estate,blok order by kadvel,tt  ");

$rg = mysqli_query($conn, "SELECT sum(b.luaspn) as luaspn, $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_pusingan_blok b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.estate IN ($where) and b.id_detail='LUAS' group by b.estate, b.blok order by b.kadvel,b.tt");

if ($pu2 == '') {
    $u[] = ['div' => $div[0]['div']];
} else {
    $u[] = ['div' => $pu2];
}
$data_fix = [];

foreach ($div as $key => $val1) {
    $unit = $val1['div'];
    // $data_fix[$key] = ['unit' => $val1['div']];

    // $a = $data->num_rows - 1;
    // $lttl = 0;
    // foreach ($data as $b => $v1) {
    //     if ($v1['estate'] == $unit && $v1['id_detail'] == 'LUAS') {
    //         $lttl += (float)$v1['luaspn'];
    //     }
    //     if ($b == $a) {
    //         $luastotal = $lttl;
    //         $data_fix[$key] += ['luastotal' => $luastotal];
    //     }
    // }

    // $luasrt_sum2 = 0;
    // foreach ($tgl as $vl) {
    //     // $maxValue = PHP_INT_MIN;
    //     $c = $data->num_rows - 1;
    //     $ttg = 0;
    //     $ttg1 = 0;
    //     foreach ($data as $d => $v2) {
    //         if ($v2['estate'] == $unit && $v2['id_detail'] == 'PUSP') {
    //             $ttg = (float)$v2[$vl['lnk_tgl']];
    //             if ($ttg > $maxValue) {
    //                 $maxValue = $ttg;
    //             }
    //         }
    //         if ($v2['estate'] == $unit && $v2['id_detail'] == 'LUAS') {
    //             $ttg1 += (float)$v2[$vl['lnk_tgl']];
    //         }
    //         if ($d == $c) {
    //             if ($maxValue == 0) {
    //                 $luasrt_sum2 = $luasrt_sum2;
    //                 $ttg = '';
    //                 $data_fix[$key]['data_hari'][] = ['ttg' => $ttg];
    //             } else {
    //                 $luasrt_sum2 += $ttg1;
    //                 $ttg = number_format($maxValue, 0);
    //                 $data_fix[$key]['data_hari'][] = ['ttg' => $ttg];
    //             }
    //         }
    //     }
    //     $data_fix[$key]['luasrt_sum2'] = $luasrt_sum2;
    // }

    // $luasrt_sum3 = 0;
    // foreach ($tgl as $vl) {
    //     $e = $data->num_rows - 1;
    //     $ltt = 0;
    //     foreach ($data as $f => $v3) {
    //         if ($v3['estate'] == $unit && $v3['id_detail'] == 'LUAS') {
    //             $ltt += (float)$v3[$vl['lnk_tgl']];
    //         }
    //         if ($f == $e) {
    //             if ($ltt == 0) {
    //                 $ltt = '';
    //                 $luasrt_sum3 = $luasrt_sum3;
    //             } else {
    //                 $ltt = number_format($ltt, 2);
    //                 $luasrt_sum3 += $ltt;
    //             }
    //             $data_fix[$key]['data_hari2'][] = ['ltt' => $ltt];
    //         }
    //     }
    //     $data_fix[$key]['luasrt_sum3'] = $luasrt_sum3;
    // }

    // $length = $crk->num_rows - 1;
    // foreach ($crk as $key2 => $vr) {

    //     if ($vr['estate'] == $unit) {
    //         $data_fix[$key]['data_kadvel'][$key2] = ['kadvel' => $vr['kadvel']];
    //         $g = $data->num_rows - 1;
    //         $ls = 0;
    //         foreach ($data as $h => $v4) {
    //             if ($v4['estate'] == $unit && $v4['kadvel'] == $vr['kadvel'] && $v4['id_detail'] == 'LUAS') {
    //                 $ls += (float)$v4['luaspn'];
    //             }
    //             if ($h == $g) {
    //                 $luasrl1 = $ls;
    //                 $data_fix[$key]['data_kadvel'][$key2]['luasrl1'] = $luasrl1;
    //             }
    //         }


    //         $luasrl_sum2 = 0;
    //         foreach ($tgl as $vl) {

    //             $max = PHP_INT_MIN;
    //             $i = $data->num_rows - 1;
    //             $ptg = 0;
    //             $ptg1 = 0;
    //             foreach ($data as $j => $v5) {
    //                 if ($v5['estate'] == $unit && $v5['kadvel'] == $vr['kadvel'] && $v5['id_detail'] == 'PUSP') {
    //                     $ptg = (float)$v5[$vl['lnk_tgl']];
    //                     if ($ptg > $max) {
    //                         $max = $ptg;
    //                     }
    //                 }
    //                 if ($v5['estate'] == $unit && $v5['kadvel'] == $vr['kadvel'] && $v5['id_detail'] == 'LUAS') {
    //                     $ptg1 += (float)$v5[$vl['lnk_tgl']];
    //                 }
    //                 if ($j == $i) {

    //                     if ($max == 0) {
    //                         $luasrl_sum2 = $luasrl_sum2;
    //                         $ptg = '';
    //                     } else {
    //                         $luasrl_sum2 += $ptg1;
    //                         $ptg = number_format($max, 0);
    //                     }
    //                     $data_fix[$key]['data_kadvel'][$key2]['data_hari_kadvel'][] = ['ptg' => $ptg];
    //                     $data_fix[$key]['data_kadvel'][$key2]['luasrl_sum2'] = $luasrl_sum2;
    //                 }
    //             }
    //         }

    //         $luasrl_sum3 = 0;
    //         foreach ($tgl as $vl) {

    //             $k = $data->num_rows - 1;
    //             $ltg = 0;
    //             foreach ($data as $l => $v6) {
    //                 if ($v6['estate'] == $unit && $v6['kadvel'] == $vr['kadvel'] && $v6['id_detail'] == 'LUAS') {
    //                     $ltg += (float)$v6[$vl['lnk_tgl']];
    //                 }
    //                 if ($l == $k) {
    //                     if ($ltg == 0) {
    //                         $ltg = '';
    //                         $luasrl_sum3 = $luasrl_sum3;
    //                     } else {
    //                         $ltg = number_format($ltg, 2);
    //                         $luasrl_sum3 += $ltg;
    //                     }
    //                     $data_fix[$key]['data_kadvel'][$key2]['data_hari_kadvel_luas'][] = ['ltg' => $ltg];
    //                 }
    //             }
    //             $data_fix[$key]['data_kadvel'][$key2]['luasrl_sum3'] = $luasrl_sum3;
    //         }
    //     }
    // }


    foreach ($rg as $key3 => $v) {
        // var_dump($v);
        if ($v['estate'] == $unit) {
            $blok = $v['blok'];
            $luaspn = $v['luaspn'];
            $kadvel = $v['kadvel'];
            $tt = $v['tt'];

            $data_fix[$key]['data_blok'][$key3] = [
                'blok' => $v['blok'],
                'kadvel' => $v['kadvel'],
                'tt' => $v['tt'],
                'luaspn' => $v['luaspn'],
            ];

            $luas_sum3 = 0;
            foreach ($tgl as $val3) {
                $m = $data->num_rows - 1;
                $r3 = 0;
                $l3 = 0;
                foreach ($data as $n => $v7) {
                    if ($v7['estate'] == $unit && $v7['blok'] == $blok && $v7['id_detail'] == 'PUSP') {
                        $r3 += (float)$v7[$val3['lnk_tgl']];
                    }
                    if ($v7['estate'] == $unit && $v7['blok'] == $blok && $v7['id_detail'] == 'LUAS') {
                        $l3 += (float)$v7[$val3['lnk_tgl']];
                    }
                    if ($n == $m) {
                        $rot3 = $r3;
                        $luas3 = $l3;
                        if ($rot3 == 0) {
                            $rot3 = 0;
                            $luas_sum3 = $luas_sum3;
                        } else {
                            $rot3 = number_format($rot3, 0);
                            $luas_sum3 += $luas3;
                        }
                        if ($rot3 == 1 and $luas3 > 0) {
                            $bgn = '#00F';
                            $clr = '#FFF';
                        } elseif ($rot3 > 1 and $luas3 > 0) {
                            $bgn = '#F00';
                            $clr = '#FFF';
                        } else {
                            $bgn = 0;
                            $clr = 0;
                        }
                        $data_fix[$key]['data_blok'][$key3]['data_blok_hari'][] = ['rot3' => $rot3, 'bgn' => $bgn, 'clr' => $clr];
                    }
                }
                $data_fix[$key]['data_blok'][$key3]['luas3'] = $luas3;

                $data_fix[$key]['data_blok'][$key3]['luas_sum3'] = $luas_sum3;
            }
            $hco1 = ($luaspn * (40 / 12));
            $data_fix[$key]['data_blok'][$key3]['hco1'] = $hco1;



            $luas_sum4 = 0;
            foreach ($tgl as $val4) {

                $o = $data->num_rows - 1;
                $r4 = 0;
                $l4 = 0;
                foreach ($data as $p => $v8) {
                    if ($v8['estate'] == $unit && $v8['blok'] == $blok && $v8['id_detail'] == 'PUSP') {
                        $r4 += (float)$v8[$val4['lnk_tgl']];
                    }
                    if ($v8['estate'] == $unit && $v8['blok'] == $blok && $v8['id_detail'] == 'LUAS') {
                        $l4 += (float)$v8[$val4['lnk_tgl']];
                    }
                    if ($p == $o) {
                        $rot4 = $r4;
                        $luas4 = $l4;
                        if ($luas4 == 0) {
                            $luas4 = '';
                            $bgn2 = '';
                            $luas_sum4 = $luas_sum4;
                        } else {
                            $luas4 = number_format($luas4, 2);
                            $bgn2 = '#FFC';
                            $luas_sum4 += $luas4;
                        }
                        $data_fix[$key]['data_blok'][$key3]['data_blok_hari_luas'][] = ['luas4' => $luas4,  'bgn2' => $bgn2];
                    }
                }
                $data_fix[$key]['data_blok'][$key3]['luas_sum4'] = $luas_sum4;
            }
        }
    }
}

// $htmlContent = '';

$htmlContent = '<ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">';

foreach ($div as $key => $val0) {

    if ($pu2 == '' && $key == 0) {
        $ac = 'active';
    } elseif ($pu2 == $val0['div']) {
        $ac = 'active';
    } else {
        $ac = '';
    }

    // $htmlContent .= ' <li class="nav-item" role="presentation">
    //     <button onclick="ajaxFunctions(\'' . $val0['div'] . '\')" class="nav-link ' . $ac . '" id="pills-' . $key . '-tab" name="btn_id" data-bs-toggle="pill" data-bs-target="#fill-' . $key . '" type="submit" role="tab" aria-controls="pills-' . $key . '" aria-selected="true">' . $val0['div'] . '</button>

    //   </li>';
    $htmlContent .= ' <li class="nav-item" role="presentation">
        <button class="nav-link ' . $ac . '" id="pills-' . $key . '-tab" name="btn_id" data-bs-toggle="pill" data-bs-target="#fill-' . $key . '" type="submit" role="tab" aria-controls="pills-' . $key . '" aria-selected="true">' . $val0['div'] . '</button>

      </li>';
}
$htmlContent .= '</ul>
  <div class="tab-content pt-1" id="myTabContent">';

foreach ($data_fix as $key => $row) {

    if ($key == 0) {
        $ac = 'active';
    } else {
        $ac = '';
    }

    $htmlContent .= '<div class="tab-pane fade show ' . $ac . '" id="fill-' . $key . '" role="tabpanel" aria-labelledby="' . $key . '-tab">
      <div class="table-responsive">
        <table id="example" class="table-hover table-bordered" width="100%">
          <thead class="bg-primary">
            <tr class="text-white" style="border: 1px solid black">
              <th class="blok text-white bg-primary" style="vertical-align:middle;text-align:center">Blok</th>
              <th class="kvl text-white bg-primary" style="vertical-align:middle;text-align:center">Kvl</th>
              <th class="tt text-white bg-primary" style="vertical-align:middle;text-align:center">TT</th>
              <th class="luas text-white bg-primary" style="vertical-align:middle;text-align:center">Luas</th>
              <th class="ket text-white bg-primary" style="vertical-align:middle;text-align:center">Ket</th>';
    foreach ($tgl as $key => $val2) {
        if ($val2['ml'] == 'M' or $val2['ml'] == 'L') {
            $tm = '#F00';
            $tm2 = '';
        } else {
            $tm = '';
            $tm2 = '';
        }
        $hari = $thn1 . '-' . $bln1 . '-' . $val2['plh_tgl'];
        $htmlContent .= '<th class="text-white bg-primary" style="vertical-align:middle;color:' . $tm . ';background:' . $tm2 . ';text-align:center">' . $val2['plh_tgl'] . '<br>' . hari($hari) . '</th>';
    }
    $htmlContent .= '<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Hari</th>
              <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Max<br>hari<br>Panen</th>
              <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">%Harv<br>Coverage</th>
            </tr>
          </thead>
         <tbody>
           ';
    // $htmlContent .=      '<tr><td style="vertical-align:middle;text-align:center;background:#cdffcf" colspan="3" rowspan="2">' . $row['unit'] . '</td>
    //            <td class="td" style="vertical-align:middle;text-align:right;background:#cdffcf" rowspan="2">' . number_format($row['luastotal'], 2) . '</td>
    //           <td class="td" style="vertical-align:middle;text-align:center;background:#cdffcf">Rot</td>';
    // $max_mxt = array();
    // foreach ($row['data_hari'] as $r) {
    //     array_push($max_mxt, array("mxt" => $r['ttg']));
    //     $htmlContent .= '<td class="td" style="vertical-align:middle;text-align:right;background:#cdffcf;color:' . $clr . '">' . ($r['ttg'] == 0 ? '' : $r['ttg']) . '</td>';
    // }

    // $htmlContent .= '<td class="td" style="vertical-align:middle;text-align:right;background:#cdffcf">';
    // if ($row['luasrt_sum2'] == 0 or $row['luastotal'] == 0) {
    //     $htmlContent .= '';
    // } else {
    //     $htmlContent .= number_format($row['luasrt_sum2'] / $row['luastotal'], 2);
    // }

    // $max_mxt_value = 0;
    // foreach ($max_mxt as $item) {
    //     if (isset($item['mxt']) && is_numeric($item['mxt'])) {
    //         $max_mxt_value = max($max_mxt_value, $item['mxt']);
    //     }
    // }
    // $htmlContent .= '</td>
    // <td class="td" style="vertical-align:middle;text-align:center;background:#cdffcf">' . $max_mxt_value . '</td>
    //          <td class="td" style="vertical-align:middle;text-align:right;background:#cdffcf">' . number_format(($row['luasrt_sum2'] / ($row['luastotal'] * (40 / 12))), 2) . '</td>
    //      </tr>
    //      <tr>
    //         <td class="td" style="vertical-align:middle;text-align:center;background:#cdffcf">Luas</td>';
    // foreach ($row['data_hari2'] as $r2) {
    //     $htmlContent .= '<td class="td" style="vertical-align:middle;text-align:right;background:#cdffcf">' . ($r2['ltt'] == 0 ? '' : $r2['ltt']) . '</td>';
    // }
    // $htmlContent .= '<td class="td" style="vertical-align:middle;text-align:right;background:#cdffcf">';
    // if ($row['luasrt_sum3'] == 0) {
    //     $htmlContent .= '';
    // } else {
    //     $htmlContent .= round($row['luasrt_sum3'], 2);
    // }
    // $htmlContent .= '</td>
    //           <td class="td" style="vertical-align:middle;text-align:right;background:#cdffcf"></td>
    //           <td class="td" style="vertical-align:middle;text-align:right;background:#cdffcf">' . number_format(($row['luastotal'] * (40 / 12)), 2) . '</td>
    //         </tr>';

    // foreach ($row['data_kadvel'] as $row2) {
    //     $htmlContent .= '<tr>
    //             <td class="td" style="vertical-align:middle;text-align:center;background:#fff2cc" colspan="3" rowspan="2">Kadvel ' . $row2['kadvel'] . '</td>
    //             <td class="td" style="vertical-align:middle;text-align:right;background:#fff2cc" rowspan="2">' . number_format($row2['luasrl1'], 2) . '</td>
    //             <td class="td" style="vertical-align:middle;text-align:center;background:#fff2cc">Rot</td>';
    //     $max_mxv = array();
    //     foreach ($row2['data_hari_kadvel'] as $key => $rr) {
    //         array_push($max_mxv, array("mxv" => $rr['ptg']));
    //         $htmlContent .= '<td class="td" style="vertical-align:middle;text-align:right;background:#fff2cc;">' . ($rr['ptg'] == 0 ? '' : $rr['ptg'])  . '</td>';
    //     }
    //     $htmlContent .= '<td class="td" style="vertical-align:middle;text-align:right;background:#fff2cc">';
    //     if ($row2['luasrl_sum2'] == 0 or $row2['luasrl1'] == 0) {
    //         $htmlContent .= '';
    //     } else {
    //         $htmlContent .= number_format($row2['luasrl_sum2'] / $row2['luasrl1'], 2);
    //     }

    //     $max_mxv_value = 0;
    //     foreach ($max_mxv as $item) {
    //         if (isset($item['mxv']) && is_numeric($item['mxv'])) {
    //             $max_mxv_value = max($max_mxv_value, $item['mxv']);
    //         }
    //     }

    //     $htmlContent .= '</td>
    //             <td class="td" style="vertical-align:middle;text-align:center;background:#fff2cc">' . $max_mxv_value . '</td>
    //             <td class="td" style="vertical-align:middle;text-align:right;background:#fff2cc">' . number_format(($row2['luasrl_sum2'] / ($row2['luasrl1'] * (40 / 12))), 2) . '</td>
    //           </tr>
    //           <tr>
    //             <td class="td" style="vertical-align:middle;text-align:center;background:#fff2cc">Luas</td>';
    //     foreach ($row2['data_hari_kadvel_luas'] as $key => $rdh) {
    //         $htmlContent .= '<td class="td" style="vertical-align:middle;text-align:right;background:#fff2cc">' . ($rdh['ltg'] == 0 ? '' : $rdh['ltg']) . '</td>';
    //     }
    //     $htmlContent .= '<td class="td" style="vertical-align:middle;text-align:right;background:#fff2cc">';
    //     if ($row2['luasrl_sum3'] == 0) {
    //         $htmlContent .= '';
    //     } else {
    //         $htmlContent .= round($row2['luasrl_sum3'], 2);
    //     }
    //     $htmlContent .= '</td>
    //             <td class="td" style="vertical-align:middle;text-align:right;background:#fff2cc"></td>
    //             <td class="td" style="vertical-align:middle;text-align:right;background:#fff2cc">' . number_format(($row2['luasrl1'] * (40 / 12)), 2) . '</td>
    //           </tr>';
    // }

    foreach ($row['data_blok'] as $row3) {
        $htmlContent .= '<tr>
                <td class="td" style="position:sticky;left:0;z-index:0;vertical-align:middle;text-align:center; background:#FFF" rowspan="2">' . $row3['blok'] . '</td>
                <td class="td2" style="vertical-align:middle;text-align:center;" rowspan="2">' . $row3['kadvel'] . '</td>
                <td class="td3" style="vertical-align:middle;text-align:center;" rowspan="2">' . $row3['tt'] . '</td>
                <td class="td4" style="vertical-align:middle;text-align:right;" rowspan="2">' . number_format($row3['luaspn'], 2) . '</td>
                <td class="td5" style="vertical-align:middle;text-align:center;">Rot</td>';
        $max_pus = array();
        foreach ($row3['data_blok_hari'] as $rdh2) {
            array_push($max_pus, array("mx" => $rdh2['rot3']));
            $htmlContent .= '<td class="td" style="vertical-align:middle;text-align:right;background:' . $rdh2['bgn'] . ';color:' . $rdh2['clr'] . '">' . ($rdh2['rot3'] == 0 ? '' : $rdh2['rot3']) . '</td>';
        }
        $htmlContent .= '<td class="td" style="vertical-align:middle;text-align:right;">';
        if ($row3['luas_sum3'] == 0 or $row3['luaspn'] == 0) {
            $htmlContent .= '';
        } else {
            $htmlContent .= number_format($row3['luas_sum3'] / $row3['luaspn'], 2);
        }
        $max_pus_value = 0;
        foreach ($max_pus as $item) {
            if (isset($item['mx']) && is_numeric($item['mx'])) {
                $max_pus_value = max($max_pus_value, $item['mx']);
            }
        }
        $htmlContent .= '</td>
                <td class="td" style="vertical-align:middle;text-align:center;">' . $max_pus_value . '</td>
                <td class="td" style="vertical-align:middle;text-align:right;">' . number_format(($row3['luas_sum3'] / $row3['hco1']), 2) . '</td>
              </tr>
              <tr>
                <td class="td5" style="vertical-align:middle;text-align:center;">Luas</td>';
        foreach ($row3['data_blok_hari_luas'] as $rdh3) {
            $htmlContent .= '<td class="td" style="vertical-align:middle;text-align:right;background:' . $rdh3['bgn2'] . '">' . ($rdh3['luas4'] == 0 ? '' : $rdh3['luas4']) . '</td>';
        }
        $htmlContent .= '<td class="td" style="vertical-align:middle;text-align:right;">';
        if ($row3['luas_sum4'] == 0) {
            $htmlContent .= '';
        } else {
            $htmlContent .= round($row3['luas_sum4'], 2);
        }
        $htmlContent .= '</td>
                <td class="td" style="vertical-align:middle;text-align:right;"></td>
                <td class="td" style="vertical-align:middle;text-align:right;">' . number_format($row3['hco1'], 2) . '</td>
              </tr>';
    }
    $htmlContent .= '</tbody>
        </table>
      </div>
    </div>';
}
echo $htmlContent;
// echo json_encode($pu2);
// function sendDataChunk($data_fix)
// {
//     echo $data_fix;
//     ob_flush(); // Pastikan buffer dibersihkan
//     flush();    // Pastikan data sampai ke browser
// }

// // Pastikan output buffering dimatikan untuk pengiriman chunk
// ignore_user_abort(true);  // Mengabaikan pemutusan koneksi pengguna
// set_time_limit(0);        // Hapus batas waktu eksekusi PHP

// // Mengatur header untuk menghindari caching dan memastikan pengiriman data langsung ke browser
// header("Cache-Control: no-cache, no-store, must-revalidate");
// header("Pragma: no-cache");
// header("Expires: 0");

// header("Content-Length: " . strlen($htmlContent));
// ob_end_clean();  // Matikan output buffering setelah menyiapkan data

// $totalSize = strlen($htmlContent);
// $initialChunkSize = 10000;

// // Menyesuaikan ukuran chunk
// $dynamicChunkSize = max(5000, min($initialChunkSize, round($totalSize / 5)));
// header("Content-Length: " . $totalSize);

// // Kirim data dalam chunk
// for ($i = 0; $i < $totalSize; $i += $dynamicChunkSize) {
//     $chunk = substr($htmlContent, $i, $dynamicChunkSize);
//     sendDataChunk($chunk); // Panggil fungsi sendDataChunk untuk mengirimkan data per chunk
// }

// // Pastikan koneksi tetap terbuka untuk pengiriman data
// if (function_exists('fastcgi_finish_request')) {
//     fastcgi_finish_request();
// }
