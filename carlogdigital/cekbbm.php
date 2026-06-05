<?php
require_once('koneksifuel.php');

    $ID = $_POST['ID'];
    $CODE_IO = $_POST['CODE_IO'];

    $LoginRS__query = sprintf(
        "SELECT ID, CODE_IO, CODE_NIK, FOTO_KM From db_request_fuel_v2
        Where username='$username' and password='$password' ");

    $LoginRS = mysqli_query($koneksi, $LoginRS__query) or die(mysqli_error($koneksi));
    $row_rs_LoginRS = mysqli_fetch_assoc($LoginRS);
    $loginFoundUser = mysqli_num_rows($LoginRS);

    if ($loginFoundUser) {
        $response['kode'] = 1;
        $response['data'] = array();
        
        foreach ($LoginRS as $row_rs_LoginRS) {
            $data['ID'] = $row_rs_LoginRS['ID'];
            $data['CODE_IO'] = $row_rs_LoginRS['CODE_IO'];
            $data['CODE_NIK'] = $row_rs_LoginRS['CODE_NIK'];
            $data['FOTO_KM'] = $row_rs_LoginRS['FOTO_KM'];
            array_push($response['data'], $data);
     
        }

    } else {
        $response['kode'] = 0
    }

    echo json_encode($response);
    mysqli_close($koneksi);