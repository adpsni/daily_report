<?php
require_once('koneksi.php');

    $viewSQL =  "SELECT * FROM db_keperluan_ab";
    $rs_view = mysqli_query($koneksi, $viewSQL) or die(mysqli_error($koneksi));
    $row_rs_view = mysqli_fetch_assoc($rs_view);
    $total_rs_view = mysqli_num_rows($rs_view);

    if ($total_rs_view) {
        $response['kode'] = 1;
        
        $response['data'] = array();
        foreach ($rs_view as $row_rs_view) {
            $data['kode'] = $row_rs_view['kode'];
            $data['kelompok'] = $row_rs_view['kelompok'];
            $data['jenis_pekerjaan'] = $row_rs_view['jenis_pekerjaan'];
            $data['sat'] = $row_rs_view['sat'];

            array_push($response['data'], $data);
      
        }

    } else {
        $response['kode'] = 0;
    }

    echo json_encode($response);
    mysqli_close($koneksi);