<?php
include '../conn.php';
$traksi = $_POST['traksi'];
$nama = strtoupper(str_replace('_',' ', $_POST['nama']));
$query = mysqli_query($conn, 
"SELECT nik, driver_operator FROM db_nama_kendaraan
where traksi='$traksi' and driver_operator='$nama' group by nik, driver_operator
UNION SELECT nik, driver_operator FROM db_driver_serep 
where traksi='$traksi' and driver_operator='$nama' group by nik, driver_operator ");
//$query = mysqli_query($conn, "SELECT * FROM db_nama_kendaraan where traksi='$_POST[traksi]' and driver_operator='$_POST[nama]' group by nik, driver_operator ");

if (mysqli_num_rows($query) == 0) {
    echo 'XXXXXXXXX';
} else {
    while ($r = mysqli_fetch_array($query)) {
        echo $r['nik'];
    }
}
?>