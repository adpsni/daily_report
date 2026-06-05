<?php
include '../conn.php';
$data = array();
$tgl = date('Y-m-d', strtotime($_GET['tgl']));
$query = mysqli_query($conn, "SELECT * FROM db_input_fuel where tgl_input='$tgl' and no_io='$_GET[no_io]' order by pengisian_ke ");
if (mysqli_num_rows($query) > 0) {
    // while ($r = mysqli_fetch_array($query)) {
    //     array_push($data, array('no_io' => $r['no_io'], 'nik' => $r['nik'], 'driver' => $r['driver']));
    // }
    // echo json_encode($data);
    echo mysqli_num_rows($query);
} else {
    echo '';
}
?>