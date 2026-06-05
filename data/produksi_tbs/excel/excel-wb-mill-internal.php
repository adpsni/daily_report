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
// $login_url = 'http://btec.bumitama.com:5005/api/token';
// $data = [
//     'username' => 'kanban',
//     'password' => '12345'
// ];
// $ch = curl_init();
// curl_setopt($ch, CURLOPT_URL, $login_url);
// curl_setopt($ch, CURLOPT_POST, true);
// curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
// curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
// curl_setopt($ch, CURLOPT_HTTPHEADER, [
//     'Content-Type: application/json',
// ]);
// $response = curl_exec($ch);
// if (curl_errno($ch)) {
//     echo 'cURL Error: ' . curl_error($ch);
//     curl_close($ch);
//     exit;
// }
// curl_close($ch);
// $response_data = json_decode($response, true);
// if (isset($response_data['token'])) {
//     $token = $response_data['token'];
// } else {
//     echo "Login gagal. Respons: $response\n";
// }


$conn_dashboard = mysqli_connect('localhost', 'root', '', 'doc_dashboard');
$conn_master = mysqli_connect('localhost', 'root', '', 'master_data');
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
    // 'No.BIN',
    'Nama Supir',
    'Tgl Masuk',
    'Jam Masuk',
    'Tgl Keluar',
    'Jam Keluar',
    // 'Tahun Tanam',
    'Jlh.JJG',
    'Berondolan',
    'Timbang 1',
    'Timbang 2',
    'Netto (Kg)',
    'PT.',
    // 'Area',
    // 'Region',
    // 'Lokasi',
    // 'No Polisi',
    // 'Traksi',
    'Kend. Angkut'
);

// $api_bearer        = $token;
// $mh_btec = curl_multi_init();
// $headers = array('Authorization: Bearer ' . $GLOBALS['api_bearer']);
// $headers = array('Authorization: Bearer ' . $token);
$time_sekarang = time();
if (!isset($_GET['pi']) || $_GET['pi'] == '') {
    $pi = date("d-m-Y", strtotime("-1 days", $time_sekarang));
} else {
    $pi = $_GET['pi'];
}
$tgl = date('Y-m-d', strtotime($pi));
$thn1 = substr($pi, 6, 4);


if (!isset($_GET['pu']) || $_GET['pu'] == '') {
    $pu = 'BGA';
} else {
    $pu = $_GET['pu'];
}

$tahun_sekarang = date('Y');
if ($pu == 'BGA') {

    $where = "a.nama_provinsi>''";
} elseif ($pu == 'KALTENG' or $pu == 'KALBAR'  or $pu == 'RIAU') {

    $where = "a.nama_provinsi='$pu'";
} elseif (substr($pu, 0, 3) == 'MDO') {

    $where = "a.class='$pu'";
} elseif (substr($pu, 0, 3) == 'REG') {

    $where = "a.nama_region='$pu'";
} elseif (substr($pu, 0, 3) <> 'BGA' or substr($pu, 0, 3) <> 'REG' or substr($pu, 0, 3) <> 'Are' or substr($pu, 0, 3) <> 'KAL' or substr($pu, 0, 3) <> 'RIA') {

    $where = "LEFT(nama_unit,4)='$pu'";
}

$field = 'a.nama_provinsi as id_lokasi,a.cluster_region, a.class, a.nama_region as id_region,a.kelompok,a.status as status_region,b.ticket, b.nospb, b.transaksi, b.datein, b.dateout, b.mill, b.traksi, b.estate, b.status, b.id_area, b.id_region, b.id_lokasi, b.kendaraan, b.driver, b.jjg, b.brondolan, b.wei1st, b.wei2nd, b.netto, b.pt, b.int_ext, b.jam, b.status_wb, b.last_update';
$db_produksi_btec = mysqli_query($conn_dashboard, "SELECT $field FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_btec b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' and b.transaksi='$tgl' AND $where");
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
        foreach ($db_produksi_btec as $key => $val) {

        ?>
            <tr style="border: 1px solid black">
                <td class="td" style="vertical-align:middle"><?php echo $val['mill'] ?></td>
                <td class="td" style="vertical-align:middle"><?php echo $val['ticket'] ?></td>
                <td class="td" style="vertical-align:middle"><?php echo substr($val['estate'], 0, 4)  ?></td>
                <td class="td" style="vertical-align:middle"><?php echo substr($val['estate'], 4, 1) ?></td>
                <td class="td" style="vertical-align:middle"><?php echo $val['nospb'] ?></td>
                <td class="td" style="vertical-align:middle"><?php echo $val['int_ext'] === 'I' ? substr($val['estate'], 0, 4) . '' . $val['kendaraan'] : $val['kendaraan'] ?></td>
                <td class="td" style="vertical-align:middle; color:<?php echo $wrn_merah ?>"><?php echo $val['estate'] ?></td>
                <!-- <td class="td" style="vertical-align:middle"><?php //echo $binno  
                                                                    ?></td> -->
                <td class="td" style="vertical-align:middle"><?php echo $val['driver'] ?></td>
                <td class="td" style="vertical-align:middle"><?php echo date('Y-m-d', strtotime($val['datein'])) ?></td>
                <td class="td" style="vertical-align:middle"><?php echo date('H:i:s', strtotime($val['datein'])) ?></td>
                <td class="td" style="vertical-align:middle"><?php echo date('Y-m-d', strtotime($val['dateout'])) ?></td>
                <td class="td" style="vertical-align:middle"><?php echo date('H:i:s', strtotime($val['dateout'])) ?></td>
                <!-- <td class="td" style="vertical-align:middle"><?php //echo $val['tahuntanam'] 
                                                                    ?></td> -->
                <td class="td" style="vertical-align:middle"><?php echo $val['jjg'] ?></td>
                <td class="td" style="vertical-align:middle"><?php echo $val['brondolan'] ?></td>
                <td class="td" style="vertical-align:middle"><?php echo ($val['wei1st'] * 1000) ?></td>
                <td class="td" style="vertical-align:middle"><?php echo ($val['wei2nd'] * 1000) ?></td>
                <td class="td" style="vertical-align:middle"><?php echo ($val['netto'] * 1000) ?></td>
                <td class="td" style="vertical-align:middle"><?php echo $val['pt'] ?></td>
                <!-- <td class="td" style="vertical-align:middle"><?php //echo $val['uniac']  
                                                                    ?></td> -->
                <!-- <td class="td" style="vertical-align:middle"><?php //echo $val['unirc']  
                                                                    ?></td> -->
                <!-- <td class="td" style="vertical-align:middle"><?php //echo $val['unigp'] 
                                                                    ?></td> -->
                <!-- <td class="td" style="vertical-align:middle"><?php //echo $nopol 
                                                                    ?></td> -->
                <!-- <td class="td" style="vertical-align:middle"><?php //echo $traksi 
                                                                    ?></td> -->
                <td class="td" style="vertical-align:middle"><?php echo $val['int_ext'] === 'I' ? 'Internal' : 'Eksternal' ?></td>
            </tr>
        <?php

        } ?>
    </tbody>
</table>