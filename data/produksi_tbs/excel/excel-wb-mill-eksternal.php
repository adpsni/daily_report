<?php //include '../conn.php';
function order_unit_mill($pu, $result)
{
    $data =  [];
    if ($pu == 'BGA') {
        $data[] =  ['nama_region' => 'BGA'];
        $existingProvinsi = [];
        $estateUnitData = [];

        while ($row = $result->fetch_assoc()) {
            $provinsi = $row['nama_provinsi'];
            $estate = $row['nama_unit'];
            if (!in_array($provinsi, $existingProvinsi)) {
                $data[] = ['nama_region' => $provinsi];
                $existingProvinsi[] = $provinsi;
            }

            $estateUnitData[] = [
                'nama_region' => $estate,
            ];
        }

        foreach ($estateUnitData as $item) {
            $data[] = ['nama_region' => $item['nama_region']];
        }
    } elseif (substr($pu, 0, 3) == 'KAL' || substr($pu, 0, 3) == 'RIA') {
        $data = [];
        $existingProvinsi = [];
        $estateUnitData = [];

        while ($row = $result->fetch_assoc()) {
            $provinsi = $row['nama_provinsi'];
            $estate = $row['nama_unit'];
            if (!in_array($provinsi, $existingProvinsi)) {
                $data[] = ['nama_region' => $provinsi];
                $existingProvinsi[] = $provinsi;
            }

            $estateUnitData[] = [
                'nama_region' => $estate,
            ];
        }

        foreach ($estateUnitData as $item) {
            $data[] = ['nama_region' => $item['nama_region']];
        }
    } elseif (substr($pu, 0, 3) == 'MDO') {
        $data = [];
        $existingClass = [];
        $estateUnitData = [];

        while ($row = $result->fetch_assoc()) {
            $class = $row['class'];
            $estate = $row['nama_unit'];
            if (!in_array($class, $existingClass)) {
                $data[] = ['nama_region' => $class];
                $existingClass[] = $class;
            }

            $estateUnitData[] = [
                'nama_region' => $estate,
            ];
        }

        foreach ($estateUnitData as $item) {
            $data[] = ['nama_region' => $item['nama_region']];
        }
    } elseif (substr($pu, 0, 3) == 'REG') {
        $data = [];
        $existingRegion = [];
        $estateUnitData = [];

        while ($row = $result->fetch_assoc()) {
            $region = $row['nama_region'];
            $estate = $row['nama_unit'];
            if (!in_array($region, $existingRegion)) {
                $data[] = ['nama_region' => $region];
                $existingRegion[] = $region;
            }

            $estateUnitData[] = [
                'nama_region' => $estate,
            ];
        }

        foreach ($estateUnitData as $item) {
            $data[] = ['nama_region' => $item['nama_region']];
        }
    } elseif (substr($pu, 3, 1) == 'M') {
        $groupedUnits = [];

        while ($row = $result->fetch_assoc()) {

            $estate = $row['nama_unit'];
            $prefix = substr($estate, 0, 4);
            $groupedUnits[$prefix][] = $estate;
        }
        foreach ($groupedUnits as &$units) {
            sort($units);
        }
        foreach ($groupedUnits as $units) {
            foreach ($units as $unit) {
                $data[] = ['nama_region' => $unit];
            }
        }
    }

    return $data;
}
$login_url = 'http://btec.bumitama.com:5005/api/token';
$data = [
    'username' => 'kanban',
    'password' => '12345'
];
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $login_url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
]);
$response = curl_exec($ch);
if (curl_errno($ch)) {
    echo 'cURL Error: ' . curl_error($ch);
    curl_close($ch);
    exit;
}
curl_close($ch);
$response_data = json_decode($response, true);
if (isset($response_data['token'])) {
    $token = $response_data['token'];
} else {
    echo "Login gagal. Respons: $response\n";
}
$conn_dashboard = mysqli_connect('localhost', 'root', '', 'doc_dashboard');

$conn_carlog = mysqli_connect('localhost', 'root', '', 'doc_carlog');
$kepala = array(
    'Mill',
    'No.Tiket',
    'Estate',
    'Divisi',
    'No.SPB',
    'No.Kendaraan',
    'No.BIN',
    'Nama Supir',
    'Tgl Masuk',
    'Jam Masuk',
    'Tgl Keluar',
    'Jam Keluar',
    'Tahun Tanam',
    'Jlh.JJG',
    'Berondolan',
    'Timbang 1',
    'Timbang 2',
    'Netto (Kg)',
    'PT.',
    'Area',
    'Region',
    'Lokasi',
    'No Polisi',
    'Traksi'
);

// $api_bearer        =  $token;
$mh_btec = curl_multi_init();
$headers = array('Authorization: Bearer ' . $token);
$tgl = date('Y-m-d', strtotime($_GET['pi']));
$pu = $_GET['pu'];
// if (substr($pu, 0, 3) == 'BGA') {
//     $pabrik = " lokasi>'' ";
// } elseif (substr($pu, 0, 3) == 'REG') {
//     $pabrik = " rg='$pu' ";
// } elseif (substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') {
//     $pabrik = " lokasi='$pu' ";
// } elseif (substr($pu, 0, 3) == 'Are') {
//     $pabrik = " ar='$pu' ";
// } else {
//     $pabrik = " nama_region='$pu' ";
// }
$tahun_sekarang = date('Y');
$conn_master = mysqli_connect('localhost', 'root', '', 'master_data');
if ($pu == 'BGA') {
    $tbl_region = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun='$tahun_sekarang' AND kelompok='MILL' AND status = 'Y'");
} elseif ($pu == 'KALTENG' or $pu == 'KALBAR'  or $pu == 'RIAU') {
    $tbl_region = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun='$tahun_sekarang' AND nama_provinsi='$pu' AND kelompok='MILL' AND status = 'Y'");
} elseif (substr($pu, 0, 3) == 'MDO') {
    $tbl_region = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun='$tahun_sekarang' AND class='$pu' AND kelompok='MILL' AND status = 'Y'");
} elseif (substr($pu, 0, 3) == 'REG') {
    $tbl_region = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun='$tahun_sekarang' AND nama_region='$pu' AND kelompok='MILL' AND status = 'Y'");
} elseif (substr($pu, 0, 3) <> 'BGA' or substr($pu, 0, 3) <> 'REG' or substr($pu, 0, 3) <> 'Are' or substr($pu, 0, 3) <> 'KAL' or substr($pu, 0, 3) <> 'RIA') {
    $tbl_region = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun='$tahun_sekarang' AND LEFT(nama_unit, 4) = '$pu' AND kelompok='MILL' AND status = 'Y'");
}
if ($tbl_region->num_rows > 0) {
    $all_mill = order_unit_mill($pu, $tbl_region);
}
// $all_mill = array();
// $ml = mysqli_query($conn_dashboard, "SELECT * FROM db_region WHERE rank='MILL' and " . $pabrik . " order by nama_region  ");
// while ($m = mysqli_fetch_array($ml)) {
//     array_push($all_mill, $m['nama_region']);
// }
$list_nopol = mysqli_query($conn_carlog, "SELECT * FROM db_nama_kendaraan WHERE no_polisi<>''  ");
$response         = array();
$response["data"] = array();
$combine = [];
foreach ($all_mill as $mill_list) {
    $mill = $mill_list['nama_region'];
    $btec = curl_init();
    curl_setopt($btec, CURLOPT_URL, 'http://btec.bumitama.com:5005/api/getdailyreport/eksternal/' . $tgl . "/" . $mill);
    curl_setopt($btec, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($btec, CURLOPT_HTTPHEADER, $headers);
    curl_multi_add_handle($mh_btec, $btec);

    $running = null;
    do {
        curl_multi_exec($mh_btec, $running);
    } while ($running > 0);
    $result_btec =  json_decode(curl_multi_getcontent($btec), true);
    $combine[] = $result_btec;
}
curl_multi_close($mh_btec);

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan WB Eksternal.xls");
?>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<h1>Laporan Timbang WB</h1>

<table border="1" width="100%">
    <thead class="bg-primary">
        <tr class="text-white bg-primary" style="border:1px solid black;background:#6464FF;color:#FFF">
            <?php foreach ($kepala as $v) { ?>
                <th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $v ?></th>
            <?php } ?>
        </tr>
    </thead>
    <tbody>
        <?php
        foreach ($combine as $key => $hasil) {
            foreach ($hasil as $key1 => $val) {
                if (@$result_btec[$key1 + 1]['spbno'] != $val['spbno']) {
                    if ($val['unitcode'] == 'TRNE') {
                        $binno = str_replace(' ', '', substr($val['vehnocode'], 0, 3) . sprintf("%03d", substr($val['vehnocode'], 2, 4)));
                    } else {
                        $binno = '';
                    }
                    foreach ($list_nopol as $c => $m) {
                        if (str_replace(' ', '', $m['no_polisi']) == str_replace(' ', '', $val['vehnocode'])) {
                            $traksi = $m['traksi'];
                            $nopol = $m['no_polisi'];
                        } else {
                            $traksi = '';
                            $nopol = '';
                        }
                    }
                    if ($val['unirc'] != 'REG04') {
        ?>
                        <tr style="border: 1px solid black">
                            <td class="td" style="vertical-align:middle"><?php echo $val['millcode'] ?></td>
                            <td class="td" style="vertical-align:middle"><?php echo $val['ticketnO2'] ?></td>
                            <td class="td" style="vertical-align:middle"><?php echo $val['unitcode'] ?></td>
                            <td class="td" style="vertical-align:middle"><?php echo $val['divcode'] ?></td>
                            <td class="td" style="vertical-align:middle"><?php echo $val['spbno'] ?></td>
                            <td class="td" style="vertical-align:middle"><?php echo $val['vehnocode'] ?></td>
                            <td class="td" style="vertical-align:middle"><?php echo $binno ?></td>
                            <td class="td" style="vertical-align:middle"><?php echo $val['driver'] ?></td>
                            <td class="td" style="vertical-align:middle"><?php echo date('Y-m-d', strtotime($val['datein'])) ?></td>
                            <td class="td" style="vertical-align:middle"><?php echo date('H:i:s', strtotime($val['datein'])) ?></td>
                            <td class="td" style="vertical-align:middle"><?php echo date('Y-m-d', strtotime($val['dateout'])) ?></td>
                            <td class="td" style="vertical-align:middle"><?php echo date('H:i:s', strtotime($val['dateout'])) ?></td>
                            <td class="td" style="vertical-align:middle"><?php echo $val['tahuntanam'] ?></td>
                            <td class="td" style="vertical-align:middle"><?php echo $val['jmlhjjg'] ?></td>
                            <td class="td" style="vertical-align:middle"><?php echo $val['brondolan'] ?></td>
                            <td class="td" style="vertical-align:middle"><?php echo $val['weI1ST'] ?></td>
                            <td class="td" style="vertical-align:middle"><?php echo $val['weI2ND'] ?></td>
                            <td class="td" style="vertical-align:middle"><?php echo $val['netto'] ?></td>
                            <td class="td" style="vertical-align:middle"><?php echo $val['trpname'] ?></td>
                            <td class="td" style="vertical-align:middle"><?php echo $val['uniac'] //uniar 
                                                                            ?></td>
                            <td class="td" style="vertical-align:middle"><?php echo $val['unirc'] //unirg 
                                                                            ?></td>
                            <td class="td" style="vertical-align:middle"><?php echo $val['unigp'] ?></td>
                            <td class="td" style="vertical-align:middle"><?php echo $traksi ?></td>
                            <td class="td" style="vertical-align:middle"><?php echo $nopol ?></td>
                        </tr>
        <?php
                    }
                }
            }
        } ?>
    </tbody>
</table>