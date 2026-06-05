<?php
include '../conn.php';
$query = mysqli_query($conn, "SELECT * FROM db_input_fuel WHERE no_io='$_POST[no_io]' ORDER BY tgl_input DESC, pengisian_ke limit 10 ");
$rows = mysqli_num_rows($query);
if ($rows <> 0) {
    $response = array();
    $response['data'] = array();
    $no = 0;
    while ($row = mysqli_fetch_assoc($query)) {
        $no++;
        $spbu = explode('-', $row['spbu']);
        $data['no'] = $no;
        $data['tgl'] = date('d M Y', strtotime($row['tgl_input']));
        $data['estate'] = $row['estate'];
        $data['spbu'] = $spbu[1];
        $data['no_io'] = substr($row['no_io'],4,6);
        $data['no_bon'] = $row['no_bon'];
        $data['driver'] = $row['driver'];
        $data['keperluan'] = $row['keperluan'];
        $data['isi_ke'] = $row['pengisian_ke'];
        $data['hm_awal'] = $row['hm_awal'];
        $data['hm_ahir'] = $row['hm_ahir'];
        $data['fuel_driver'] = $row['fuel_driver'];
        $data['fuel_manual'] = $row['fuel_manual'];
        $data['fuel_aktual'] = $row['fuel_aktual'];
        array_push($response['data'], $data);
    }

    echo json_encode($response);
} else {
    $response = array();
    $response['data'] = array();
    $data['no'] = '-';
    $data['tgl'] = '-';
    $data['estate'] = '-';
    $data['spbu'] = '-';
    $data['no_io'] = '-';
    $data['no_bon'] = '-';
    $data['driver'] = '-';
    $data['keperluan'] = '-';
    $data['isi_ke'] = '-';
    $data['hm_awal'] = '-';
    $data['hm_ahir'] = '-';
    $data['fuel_driver'] = '-';
    $data['fuel_manual'] = '-';
    $data['fuel_aktual'] = '-';

    array_push($response['data'], $data);
    echo json_encode($response);
}
//========================================================================================
