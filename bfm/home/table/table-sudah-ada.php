<?php
include '../conn.php';
$tgl = date('Y-m-d', strtotime($_POST['tgl']));
$query = mysqli_query($conn, "SELECT * FROM db_input_fuel WHERE tgl_input='$tgl' and no_io='$_POST[no_io]' ORDER BY pengisian_ke ");
$rows = mysqli_num_rows($query);
if ($rows <> 0) {
    $response = array();
    $response['data'] = array();
    $no = 0;
    while ($row = mysqli_fetch_assoc($query)) {
        $no++;
        $data['no'] = $no;
        $data['estate'] = $row['estate'];
        $data['spbu'] = $row['spbu'];
        $data['no_bon'] = $row['no_bon'];
        $data['driver'] = $row['driver'];
        $data['keperluan'] = $row['keperluan'];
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
    $data['estate'] = '-';
    $data['spbu'] = '-';
    $data['no_bon'] = '-';
    $data['driver'] = '-';
    $data['keperluan'] = '-';
    $data['hm_awal'] = '-';
    $data['hm_ahir'] = '-';
    $data['fuel_driver'] = '-';
    $data['fuel_manual'] = '-';
    $data['fuel_aktual'] = '-';

    array_push($response['data'], $data);
    echo json_encode($response);
}
//========================================================================================
