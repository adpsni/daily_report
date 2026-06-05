<?php
include '../conn.php';
$get_no_io = mysqli_query($conn, "SELECT * FROM db_nama_kendaraan where traksi='$_GET[traksi]' and no_io<>'' group by no_io order by no_io ");
echo '<option value=""  selected>-Pilih-</option>';
while ($f = mysqli_fetch_array($get_no_io)) {
        if (
            substr($f['no_io'], 4, 2) == 'DT' ||
            substr($f['no_io'], 4, 2) == 'LT'
        ) {
            echo '<option value="' . $f['no_io'] . '">' . $f['no_io'] . '</option>';
        }
}
?>