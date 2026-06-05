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
if (isset($_GET['shw']) == '') {
    $shw = 'Tanggal';
} else {
    $shw = $_GET['shw'];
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

$tsdhi = sdhi($w0);
if ($w0 <= 10) {
    $wa = 1;
    $wb = 10;
} else {
    $wa = 1;
    $wb = $w0;
}
// date("Y-m-d h:i:s");

$ril = $thn1 . '-' . $xb0 . '-' . $w0;
$jam_detail = array();
for ($ms = 1; $ms <= 12; $ms++) {
    $ja = ($ms * 2) - 2;
    if ($ms == 1) {
        $jama = 0;
        $jamb = 2;
    } elseif ($ms == 2) {
        $jama = 2;
        $jamb = 4;
    } elseif ($ms == 3) {
        $jama = 4;
        $jamb = 6;
    } elseif ($ms == 4) {
        $jama = 6;
        $jamb = 8;
    } elseif ($ms == 5) {
        $jama = 8;
        $jamb = 10;
    } elseif ($ms == 6) {
        $jama = 10;
        $jamb = 12;
    } elseif ($ms == 7) {
        $jama = 12;
        $jamb = 14;
    } elseif ($ms == 8) {
        $jama = 14;
        $jamb = 16;
    } elseif ($ms == 9) {
        $jama = 16;
        $jamb = 18;
    } elseif ($ms == 10) {
        $jama = 18;
        $jamb = 20;
    } elseif ($ms == 11) {
        $jama = 20;
        $jamb = 22;
    } elseif ($ms == 12) {
        $jama = 22;
        $jamb = 24;
    }
    if ($ms == 12) {
        $jb = '00';
    } else {
        $jb = $ms * 2;
    }
    // array_push($jam_detail, array("whr" => " $jama' AND hour(dateout)<'$jamb' and left(dateout,10)='$ril'", "tgl" => $ja . '.01<br>' . $jb . '.00', "wrn" => "#FFF", "bgn" => ""));
    array_push($jam_detail, array("type" => "jam", "jama" => "$jama", "jamb" => "$jamb", "ril" => "$ril", "tgl" => $ja . '.01<br>' . $jb . '.00', "wrn" => "#FFF", "bgn" => ""));
}

$tgl_detail = array();
for ($ms = $wa; $ms <= $wb; $ms++) {
    if ($ms <= 9) {
        $ms1 = '0' . $ms;
    } else {
        $ms1 = $ms;
    }
    $ltgl = $thn1 . '-' . $xb0 . '-' . $ms1;
    $fr0 = mysqli_query($conn, "SELECT ket FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");
    while ($fr = mysqli_fetch_array($fr0)) {
        $tgl = $fr['ket'];
        if ($tgl == 'M' or $tgl == 'L') {
            $wrn = '#F00';
            $bgn = '';
        } else {
            $wrn = '#FFF';
            $bgn = '';
        }

        array_push($tgl_detail, array("type" => "date", "whr" => "$ltgl", "tgl" => $ms, "wrn" => $wrn, "bgn" => $bgn));
    }
}
if ($shw == 'Tanggal') {
    $data_show = $tgl_detail;
    $ket = 'Tanggal';
    $r = 0;
    $colspan = $wb;
} else {
    $data_show = $jam_detail;
    $ket = 'Jam';
    $r = 0;
    $colspan = 12;
}


$no = 0;
if ($data_show[0]['type'] == 'date') {
    $tgl = [];
    $date = [];
    foreach ($data_show as $r) {
        $tgl[] = ['type' => 'date', 'ril' => $r['whr']];
        $date[] = $r['whr'];
    }
    $dateString = "'" . implode("', '", $date) . "'";
    $date = "left(b.dateout,10) in ($dateString)";
} else {
    $tgl = [];
    foreach ($data_show as $r) {
        $tgl[] = ['type' => 'tgl', 'jama' => $r['jama'], 'jamb' => $r['jamb'], 'ril' => $r['ril']];
    }
    $date = "(hour(b.dateout) >= '" . $data_show[0]['jama'] . "' AND hour(b.dateout) < '" . $data_show[11]['jamb'] . "' AND left(b.dateout, 10) = '" . $data_show[0]['ril'] . "')";
}
?>

<thead class="bg-primary">
    <tr class="text-white bg-primary" style="border: 1px solid black">
        <th class="text-white bg-primary unit" rowspan="2">Unit</th>
        <th class="text-white bg-primary angkut" rowspan="2">Unit<br>Angkut</th>
        <th class="text-white bg-primary ket" rowspan="2">Ket</th>
        <th class="text-white bg-primary text-center" colspan="<?= $colspan ?>"><?= $ket ?></th>
        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="2">
            <?= ($shw == 'Jam') ? 'Total<br>Hi' : 'Total<br>sdHi' ?>
        </th>
    </tr>
    <tr>
        <?php
        foreach ($data_show as $key => $val) {
            $hari = $thn1 . '-' . $bln1 . '-' . $val['tgl'];
            $hr = ($shw == 'Tanggal') ? hari($hari) . '<br>' : '';
        ?>
            <th class="text-white bg-primary" style="vertical-align:middle;color:<?= $val['wrn'] ?>;background:<?= $val['bgn'] ?>;text-align:center;"><?= $hr . $val['tgl'] ?></th>';
        <?php
        }
        ?>
</thead>
<tbody>
    <?php
    $tahun_sekarang = date('Y');
    $data_reg = get_estate($pu);
    $rg = $data_reg['data_region'];
    $where = $data_reg['where'];
    $field = field('Estate');
    $field_btech = $field['field_btech'];

    $db_produksi_btec = mysqli_query($conn, "SELECT $field_btech FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_btec b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND $date AND $where");

    $data = [];


    foreach ($rg as $key => $tp) {
        $data[$key] = $tp;
        $region = $tp['nama_region'];
        $no++;
        $datas = [];
        if ($tgl[0]['type'] == 'date') {
            $ton_intn_sd = 0;
            $ton_extn_sd = 0;
            $rit_intn_sd = 0;
            $rit_extn_sd = 0;
            foreach ($tgl as $kunci => $r) {
                $hasil = get_btec_estate($r['ril'], $r['jama'], $r['jamb'], $db_produksi_btec,  $region, 'date');
                $hrint = $hasil['ton_intn'];
                $hrext = $hasil['ton_extn'];
                $rtint = $hasil['rit_intn'];
                $rtext = $hasil['rit_extn'];

                $ton_intn_sd += $hasil['ton_intn'];
                $ton_extn_sd += $hasil['ton_extn'];
                $rit_intn_sd += $hasil['rit_intn'];
                $rit_extn_sd += $hasil['rit_extn'];
                $data[$key]['ton_intn_sd'] = $ton_intn_sd;
                $data[$key]['ton_extn_sd'] = $ton_extn_sd;
                $data[$key]['rit_intn_sd'] = $rit_intn_sd;
                $data[$key]['rit_extn_sd'] = $rit_extn_sd;
                $data[$key]['detail'][$kunci]['hrint'] = $hrint;
                $data[$key]['detail'][$kunci]['hrext'] = $hrext;
                $data[$key]['detail'][$kunci]['rtint'] = $rtint;
                $data[$key]['detail'][$kunci]['rtext'] = $rtext;
            }
        } else {
            $ton_intn_sd = 0;
            $ton_extn_sd = 0;
            $rit_intn_sd = 0;
            $rit_extn_sd = 0;
            foreach ($tgl as $kunci => $r) {
                $hasil = get_btec_estate($r['ril'], $r['jama'], $r['jamb'], $db_produksi_btec,  $region, 'jam');
                $hrint = $hasil['ton_intn'];
                $hrext = $hasil['ton_extn'];
                $rtint = $hasil['rit_intn'];
                $rtext = $hasil['rit_extn'];

                $ton_intn_sd += $hasil['ton_intn'];
                $ton_extn_sd += $hasil['ton_extn'];
                $rit_intn_sd += $hasil['rit_intn'];
                $rit_extn_sd += $hasil['rit_extn'];
                $data[$key]['ton_intn_sd'] = $ton_intn_sd;
                $data[$key]['ton_extn_sd'] = $ton_extn_sd;
                $data[$key]['rit_intn_sd'] = $rit_intn_sd;
                $data[$key]['rit_extn_sd'] = $rit_extn_sd;
                $data[$key]['detail'][$kunci]['hrint'] = $hrint;
                $data[$key]['detail'][$kunci]['hrext'] = $hrext;
                $data[$key]['detail'][$kunci]['rtint'] = $rtint;
                $data[$key]['detail'][$kunci]['rtext'] = $rtext;
            }
        }
    }
    foreach ($data as $key => $row) {
        $style = strukturColor($key, $row['nama_region'], $pu, 'strong');
        $bb = $style['bb'];
        $tebal = $style['tebal'];
    ?>
        <tr style="border: 1px solid black">
            <td class="td1" style="vertical-align:middle;text-align:center;background-color:<?= $bb ?>"><?= uk($row['nama_region']) ?></td>
            <td class="td2" style="vertical-align:middle;text-align:center;background-color:<?= $bb ?>">DT Internal</td>
            <td class="td3" style="vertical-align:middle;text-align:center;background-color:<?= $bb ?>">Ton</td>
            <?php
            foreach ($row['detail'] as $y) { ?>
                <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
                    <?= ($y['hrint'] == 0) ? '' : number_format($y['hrint'], 0, ',', '.'); ?>
                </td>
            <?php } ?>

            <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
                <?= ($row['ton_intn_sd'] == 0) ? '' : number_format($row['ton_intn_sd'], 0, ',', '.'); ?>
            </td>
        </tr>

        <tr>
            <td class="td1" style="vertical-align:middle;text-align:center;background-color:<?= $bb ?>;color:<?= $bb ?>"><?= uk($region) ?></td>
            <td class="td2" style="vertical-align:middle;text-align:center;background-color:<?= $bb ?>">DT Eksternal</td>
            <td class="td3" style="vertical-align:middle;text-align:center;background-color:<?= $bb ?>">Ton</td>
            <?php
            foreach ($row['detail'] as $y) { ?>
                <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
                    <?= ($y['hrext'] == 0) ? '' : number_format($y['hrext'], 0, ',', '.') ?>
                </td>
            <?php } ?>

            <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
                <?= ($row['ton_extn_sd'] == 0) ? '' : number_format($row['ton_extn_sd'], 0, ',', '.'); ?>
            </td>
        </tr>

        <tr>
            <td class="td1" style="vertical-align:middle;text-align:center;background-color:<?= $bb ?>;color:<?= $bb ?>"><?= uk($region) ?></td>
            <td class="td2" style="vertical-align:middle;text-align:center;font-weight:bold;text-align:center;background-color:<?= $bb ?>">Total</td>
            <td class="td3" style="vertical-align:middle;text-align:center;font-weight:bold;text-align:center;background-color:<?= $bb ?>">Ton</td>
            <?php
            foreach ($row['detail'] as $y) {
            ?>
                <td class="td" style="vertical-align:middle;text-align:right;font-weight:bold;background-color:<?= $bb ?>">
                    <?= ($y['hrint'] + $y['hrext'] == 0) ?
                        '' : number_format($y['hrint'] + $y['hrext'], 0, ',', '.'); ?>
                </td>
            <?php } ?>
            <td class="td" style="vertical-align:middle;text-align:right;font-weight:bold;background-color:<?= $bb ?>">
                <?= ($row['ton_intn_sd'] + $row['ton_extn_sd'] == 0) ? '' : number_format($row['ton_intn_sd'] + $row['ton_extn_sd'], 0, ',', '.') ?>
            </td>
        </tr>

        <tr>
            <td class="td1" style="vertical-align:middle;text-align:center;background-color:<?= $bb ?>;color:<?= $bb ?>"><?= uk($region) ?></td>
            <td class="td2" style="vertical-align:middle;text-align:center;background-color:<?= $bb ?>;color:<?= $bb ?>">Total</td>
            <td class="td3" style="vertical-align:middle;text-align:center;font-weight:bold;text-align:center;background-color:<?= $bb ?>;color:#00F">Rit</td>
            <?php
            foreach ($row['detail'] as $y) { ?>
                <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>;font-weight:bold;color:#00F">
                    <?= ($y['rtint'] + $y['rtext'] == 0) ? '' : ribu($y['rtint'] + $y['rtext'], 0) ?>
                </td>
            <?php } ?>

            <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>;font-weight:bold;color:#00F">
                <?= ($row['rit_intn_sd'] + $row['rit_extn_sd'] == 0) ? '' : ribu($row['rit_intn_sd'] + $row['rit_extn_sd'], 0); ?>
            </td>
        </tr>
</tbody>
<?php
    }
?>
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
                left: 3
            },

        });
    });
    //================================================= 
</script>