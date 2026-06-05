<?php
require_once('koneksi.php');

    $viewSQL =  "SELECT * FROM db_keperluan";
    $rs_view = mysqli_query($koneksi, $viewSQL) or die(mysqli_error($koneksi));
    $row_rs_view = mysqli_fetch_assoc($rs_view);
    $total_rs_view = mysqli_num_rows($rs_view);

    if ($total_rs_view) {
        $response['kode'] = 1;
        
        $response['data'] = array();
        foreach ($rs_view as $row_rs_view) {
            $data['id'] = $row_rs_view['id'];
            $data['keperluan'] = $row_rs_view['keperluan'];
            $data['sat'] = $row_rs_view['sat'];
            $data['status'] = $row_rs_view['status'];

            array_push($response['data'], $data);
      
        }

    } else {
        $response['kode'] = 0;
    }

    echo json_encode($response);
    mysqli_close($koneksi);