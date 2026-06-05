<?php
require_once('hp_koneksi.php');

    $username = $_POST['username'];
    $password = $_POST['password'];


    $LoginRS__query = sprintf(
        "SELECT username, password, spbu, id_region, traksi, estate, nama From db_user_fuel
		Where username='$username' and password='$password'");
		
    $LoginRS = mysqli_query($koneksi, $LoginRS__query) or die(mysqli_error($koneksi));
    $row_rs_LoginRS = mysqli_fetch_assoc($LoginRS);
    $loginFoundUser = mysqli_num_rows($LoginRS);

    if ($loginFoundUser) {
        $response['kode'] = 1;
        $response['pesan'] = "Login Sukses";
        $response['halaman'] = "Main_Menu";
        $response['data'] = array();

        foreach ($LoginRS as $row_rs_LoginRS) {
			$data['username'] = $row_rs_LoginRS['username'];
            $data['password'] = $row_rs_LoginRS['password'];
			$data['spbu'] = $row_rs_LoginRS['spbu'];
            $data['id_region'] = $row_rs_LoginRS['id_region'];
            $data['traksi'] = $row_rs_LoginRS['traksi'];
			$data['estate'] = $row_rs_LoginRS['estate'];
			$data['nama'] = $row_rs_LoginRS['nama'];
            array_push($response['data'], $data);

        }

    } else {
        $response['kode'] = 0;
        $response['pesan'] = "Login Gagal! Pastikan Username & Password Anda Benar!";
        $response['halaman'] = "Login";
    }

    echo json_encode($response);
    mysqli_close($koneksi);