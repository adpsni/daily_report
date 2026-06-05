<?php
require_once('hp_koneksi.php');

$id = $_POST['id'];
$cari_query = sprintf(
        "SELECT id FROM db_input_fuel WHERE id=%s",
        app($koneksi, $id, "Text")
    );
    $cari = mysqli_query($koneksi, $cari_query) or die(mysqli_error($koneksi));
    $ResultCari = mysqli_num_rows($cari);

    if ($ResultCari > 0) {
        $updateSQL = sprintf(
            "UPDATE `db_input_fuel` SET `tgl_dikeluarkan`=%s,`spbu`=%s,
            `fuel_aktual`=%s, `ket_dikeluarkan`=%s, `user_fuel`=%s WHERE `id`=%s",

            app($koneksi, $_POST['tgl_dikeluarkan'], "text"),
            app($koneksi, $_POST['spbu'], "text"),
            app($koneksi, $_POST['fuel_aktual'], "text"),
            app($koneksi, $_POST['ket_dikeluarkan'], "text"),
            app($koneksi, $_POST['user_fuel'], "text"),
            app($koneksi, $_POST['id'], "Text")
        );

        $Result1 = mysqli_query($koneksi, $updateSQL) or die(mysqli_error($koneksi));

        if ($Result1) {
            $response['kode'] = 1;
            $response['pesan'] = "Sukses";
        }
    } else {
        $response['kode'] = 0;
        $response['pesan'] = "Gagal Penyimpan Data";
    }
    echo json_encode($response);
    mysqli_close($koneksi);