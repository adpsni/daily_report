<?php
require_once('hp_koneksi.php');

    $cari = strtoupper($_POST['cari']);
    $traksi = $_POST['traksi'];

    $LoginRS_query = sprintf(
        "SELECT id, fuel_manual, tgl_input, no_bon, no_io, traksi, keperluan, estate FROM db_input_fuel WHERE
        no_io like %s and traksi = %s AND fuel_aktual = '' order by tgl_input desc ",

        app($koneksi, $cari, "text"),
		app($koneksi, $traksi, "text")
        
    );
    $LoginRS = mysqli_query($koneksi, $LoginRS_query) or die(mysqli_error($koneksi));
    $row_rs_LoginRS = mysqli_fetch_assoc($LoginRS);
    $loginFoundUser = mysqli_num_rows($LoginRS);

    if ($loginFoundUser) {
        $response['kode'] = 1;
        $response['pesan'] = "Sukses";
        $response['data'] = array();
        $no = 1;

        foreach ($LoginRS as $row_rs_LoginRS) {
			$data['id'] = $row_rs_LoginRS['id'];
            $data['tgl_input'] = $row_rs_LoginRS['tgl_input'];
            $data['fuel_manual'] = $row_rs_LoginRS['fuel_manual'];
			$data['no_bon'] = $row_rs_LoginRS['no_bon'];
            $data['no_io'] = $row_rs_LoginRS['no_io'];
            $data['traksi'] = $row_rs_LoginRS['traksi'];
			$data['keperluan'] = $row_rs_LoginRS['keperluan'];
            $data['estate'] = $row_rs_LoginRS['estate'];
            array_push($response['data'], $data);
            $no++;
        }

    } else {
        $response['kode'] = 0;
        $response['pesan'] = "Gagal";
    }

    echo json_encode($response);
    mysqli_close($koneksi);