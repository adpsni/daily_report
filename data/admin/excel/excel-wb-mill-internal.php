<?php //include '../conn.php';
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
$db_hasil = mysqli_query($conn_dashboard, "SELECT * from db_region where em='DIVISI' ");
$kepala = array(
    'Mill',
    'No.Tiket',
    'Estate',
    'Divisi',
    'No.SPB',
    'No.Kendaraan',
    'Estate2',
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
    'Traksi',
    'Kend. Angkut'
);

$api_bearer        = $token;
$mh_btec = curl_multi_init();
$headers = array('Authorization: Bearer ' . $GLOBALS['api_bearer']);
$tgl = date('Y-m-d', strtotime($_GET['pi']));
$pu = $_GET['pu'];
if (substr($pu, 0, 3) == 'BGA') {
    $pabrik = " lokasi>'' ";
} elseif (substr($pu, 0, 3) == 'REG') {
    $pabrik = " rg='$pu' ";
} elseif (substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') {
    $pabrik = " lokasi='$pu' ";
} elseif (substr($pu, 0, 3) == 'Are') {
    $pabrik = " ar='$pu' ";
} else {
    $pabrik = " nama_region='$pu' ";
}

$list_nopol = mysqli_query($conn_carlog, "SELECT * FROM db_nama_kendaraan WHERE no_polisi<>''  ");
$all_mill = array();
$ml = mysqli_query($conn_dashboard, "SELECT * FROM db_region WHERE rank='MILL' and " . $pabrik . " order by nama_region  ");
while ($m = mysqli_fetch_array($ml)) {
    array_push($all_mill, $m['nama_region']);
}

$db_unit = mysqli_query($conn_carlog, "SELECT * from db_unit WHERE (CODE_GROUP='DIVISI' or CODE_GROUP='ESTATE')");
$db_unit2 = mysqli_query($conn_carlog, "SELECT * from db_unit WHERE CODE_GROUP='ESTATE'");
$code_unit = [];
$code_wb = [];
foreach ($db_unit as $k => $row) {
    if ($row['CODE_GROUP'] == 'DIVISI') {
        $code_unit[$k] = $row['CODE_UNIT'];
    } elseif ($row['CODE_GROUP'] == 'ESTATE') {
        $code_wb[$k] = $row['CODE_WB'];
    }
}

$response         = array();
$response["data"] = array();
$combine = [];
foreach ($all_mill as $mill_list) {
    $btec = curl_init();
    curl_setopt($btec, CURLOPT_URL, 'http://btec.bumitama.com:5005/api/getdailyreport/internal/' . $tgl . "/" . $mill_list);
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
header("Content-Disposition: attachment; filename=Laporan WB Internal.xls");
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
                            //$angkutan = 'INTERNAL';
                        } else {
                            $traksi = '';
                            $nopol = '';
                            //$angkutan = 'EKSTERNAL';
                        }
                    }
                    if (substr($val['vehnocode'], 0, 2) == 'DT' || substr($val['vehnocode'], 4, 2) == 'DT' || substr($val['vehnocode'], 0, 2) == 'LT' || substr($val['vehnocode'], 4, 2) == 'LT') {
                        $angkutan = 'INTERNAL';
                    } else if ($nopol != '') {
                        $angkutan = 'INTERNAL';
                    } else {
                        $angkutan = 'EKSTERNAL';
                    }

                    if (strlen($val['spbno']) > 15) {
                        // echo $val['spbno'] . ' ';
                        $parts = explode('/', $val['spbno']);
                        if (count($parts) >= 3) {
                            $hasil = $parts[1] . (float)substr($parts[2], 1, 2);
                            if (in_array($hasil, $code_unit)) {
                                $estate = $hasil;
                            } else {
                                $estate = $val['unitcode'] . (float)$val['divcode'];
                            }
                        }
                    } elseif (strlen($val['spbno']) == 15) {
                        // echo $v0['spbno'] . ' ';
                        $start = strcspn($val['spbno'], 'ABCDEFGHIJKLMNOPQRSTUVWXYZ');
                        if ($start !== strlen($val['spbno'])) {
                            $letters = substr($val['spbno'], $start, strspn(substr($val['spbno'], $start), 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'));
                            $remaining = substr($val['spbno'], $start + strlen($letters));
                            if (preg_match('/[1-9]/', $remaining, $digitMatch)) {
                                $hasil = $letters . (float)$digitMatch[0];
                                if (in_array($hasil, $code_unit)) {
                                    $estate = $hasil;
                                } else {
                                    $estate = $val['unitcode'] . (float)$val['divcode'];
                                }
                            }
                        }
                    } else {

                        if (preg_match('/(\d)([A-Za-z])(\d)(\d)/', $val['spbno'], $matches)) {
                            $hasil = $matches[1] . (float)$matches[2];
                            if (in_array($hasil, $code_wb)) {
                                foreach ($db_unit2 as $row) {
                                    if ($row['CODE_WB'] == $hasil) {
                                        $estate = $row['CODE_UNIT'] . (float)$matches[4];
                                        break;
                                    }
                                }
                            } else {
                                $estate = $val['unitcode'] . (float)$val['divcode'];
                            }
                        }
                    }
                    $wrn_merah = ($val['unitcode'] . (float)$val['divcode'] != $estate) ? 'red' : '';
                    if ($val['unirc'] != 'REG04') {
                        // foreach ($db_hasil as $row_hsl) {
                        //     if ($row_hsl['nama_region'] == $val['unitcode'].$val['divcode']) {
                        //         $id_area = $row_hsl['ar'];
                        //         $id_region = $row_hsl['rg'];
                        //         $id_lokasi = $row_hsl['lokasi'];
                        //     }
                        // }
        ?>
                        <tr style="border: 1px solid black">
                            <td class="td" style="vertical-align:middle"><?php echo $val['millcode'] ?></td>
                            <td class="td" style="vertical-align:middle"><?php echo $val['ticketnO2'] ?></td>
                            <td class="td" style="vertical-align:middle"><?php echo $val['unitcode'] ?></td>
                            <td class="td" style="vertical-align:middle"><?php echo $val['divcode'] ?></td>
                            <td class="td" style="vertical-align:middle"><?php echo $val['spbno'] ?></td>
                            <td class="td" style="vertical-align:middle"><?php echo $val['vehnocode'] ?></td>
                            <td class="td" style="vertical-align:middle; color:<?php echo $wrn_merah ?>"><?php echo $estate ?></td>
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
                            <td class="td" style="vertical-align:middle"><?php echo $nopol ?></td>
                            <td class="td" style="vertical-align:middle"><?php echo $traksi ?></td>
                            <td class="td" style="vertical-align:middle"><?php echo $angkutan ?></td>
                        </tr>
        <?php
                    }
                }
            }
        } ?>
    </tbody>
</table>