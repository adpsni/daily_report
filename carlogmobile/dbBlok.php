<?php
require_once('koneksi.php');

    $viewSQL =  "SELECT * FROM db_blok";
    $rs_view = mysqli_query($koneksi, $viewSQL) or die(mysqli_error($koneksi));
    $row_rs_view = mysqli_fetch_assoc($rs_view);
    $total_rs_view = mysqli_num_rows($rs_view);

    if ($total_rs_view) {
        $response['kode'] = 1;
        
        $response['data'] = array();
        foreach ($rs_view as $row_rs_view) {
            $data['link_kode'] = $row_rs_view['link_kode'];
			$data['region'] = $row_rs_view['region'];
            $data['area'] = $row_rs_view['area'];
            $data['estate'] = $row_rs_view['estate'];
            $data['divisi'] = $row_rs_view['divisi'];
            $data['blok'] = $row_rs_view['blok'];
			$data['tt'] = $row_rs_view['tt'];
			$data['luas'] = $row_rs_view['luas'];
            $data['pokok'] = $row_rs_view['pokok'];
            $data['sph'] = $row_rs_view['sph'];

            array_push($response['data'], $data);
      
        }

    } else {
        $response['kode'] = 0;
    }

    echo json_encode($response);
    mysqli_close($koneksi);