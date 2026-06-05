<?php
include '../conn.php';
$traksi = $_GET['traksi'];
$nama = strtoupper(str_replace('_',' ', $_GET['nama']));
$query_list = mysqli_query($conn, 
"SELECT nik, driver_operator FROM db_nama_kendaraan
where traksi='$traksi' and driver_operator='$nama' group by nik, driver_operator
UNION SELECT nik, driver_operator FROM db_driver_serep 
where traksi='$traksi' and driver_operator='$nama' group by nik, driver_operator ");

if (mysqli_num_rows($query_list) == 0) {
    echo 'xxxxxxxxx';
} else {
    while ($r = mysqli_fetch_array($query_list)) {
        echo $r['nik'];
    }
}
?>