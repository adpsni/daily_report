<?php
require_once('koneksi.php');

    $viewSQL =  "SELECT * FROM db_user_hp";
    $rs_view = mysqli_query($koneksi, $viewSQL) or die(mysqli_error($koneksi));
    $row_rs_view = mysqli_fetch_assoc($rs_view);
    $total_rs_view = mysqli_num_rows($rs_view);

    if ($total_rs_view) {
        $response['kode'] = 1;
        
        $response['data'] = array();
        foreach ($rs_view as $row_rs_view) {
            $data['userid'] = $row_rs_view['username']; //userid
			$data['no_io'] = $row_rs_view['kode_io']; //no_io
            $data['nik'] = $row_rs_view['nik'];
            $data['nama'] = $row_rs_view['pengguna']; //nama
            $data['traksi'] = $row_rs_view['traksi'];
            $data['estate'] = $row_rs_view['estate'];
			$data['aktif'] = $row_rs_view['status_aktif']; //aktif
			$data['keterangan'] = $row_rs_view['keterangan'];
            array_push($response['data'], $data);
        }

    } else {
        $response['kode'] = 0;
    }

    echo json_encode($response);
    mysqli_close($koneksi);