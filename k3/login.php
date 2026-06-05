<?php
require_once('koneksi.php');

    $username = $_POST['username'];
    $password = $_POST['password'];

    $LoginRS__query = sprintf(
        "SELECT username, password, fullname, region, status, ldap, otoritas From db_user
        Where username='$username' and password='$password' and status='aktif'");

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
            $data['fullname'] = $row_rs_LoginRS['fullname'];
            $data['region'] = $row_rs_LoginRS['region'];
			$data['status'] = $row_rs_LoginRS['status'];
			$data['ldap'] = $row_rs_LoginRS['ldap'];
			$data['otoritas'] = $row_rs_LoginRS['otoritas'];
            array_push($response['data'], $data);
     
        }

    } else {
        $response['kode'] = 0;
        $response['pesan'] = "Login Gagal! Pastikan Username & Password Anda Benar!";
        $response['halaman'] = "Login";
    }

    echo json_encode($response);
    mysqli_close($koneksi);