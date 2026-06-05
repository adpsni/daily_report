<?php
require_once('koneksi.php');

    $viewSQL =  "SELECT * FROM db_spk where status='Aktif' ";
    $rs_view = mysqli_query($koneksi, $viewSQL) or die(mysqli_error($koneksi));
    $row_rs_view = mysqli_fetch_assoc($rs_view);
    $total_rs_view = mysqli_num_rows($rs_view);

    if ($total_rs_view) {
        $response['kode'] = 1;
        
        $response['data'] = array();
        foreach ($rs_view as $row_rs_view) {
			$data['estate'] = $row_rs_view['estate'];
			$data['id_region'] = $row_rs_view['id_region'];
			$data['mulai'] = $row_rs_view['mulai'];
			$data['sampai'] = $row_rs_view['sampai'];
			$data['no_spk'] = $row_rs_view['no_spk'];
            $data['no_kontraktor'] = $row_rs_view['no_kontraktor'];
			$data['nama_kontraktor'] = $row_rs_view['nama_kontraktor'];
            $data['kode_io'] = $row_rs_view['kode_io'];
            $data['nama_io'] = $row_rs_view['nama_io'];
			$data['keterangan'] = $row_rs_view['keterangan'];
			

            array_push($response['data'], $data);
      
        }

    } else {
        $response['kode'] = 0;
    }

    echo json_encode($response);
    mysqli_close($koneksi);