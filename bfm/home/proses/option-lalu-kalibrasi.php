<?php include '../conn.php';
$data = array();
$max_kalibrasi = mysqli_query($conn,"SELECT max(tgl_input) as maksimal from db_input_kalibrasi WHERE no_io='".$_GET["io"]."'  "); // and traksi='".$_GET["traksi"]."'
$r = mysqli_fetch_array($max_kalibrasi); 
$maksimal = $r['maksimal'];

$max_kalibrasi2 = mysqli_query($conn,"SELECT rasio_bbm  from db_input_kalibrasi WHERE no_io='".$_GET["io"]."' and tgl_input='$maksimal' "); // and traksi='".$_GET["traksi"]."'
while($r2 = mysqli_fetch_array($max_kalibrasi2)) { 
    array_push($data, array(
        'tgl_kalibrasi_terakhir' => date('d-m-Y',strtotime($maksimal)), 'rasio_kalibrasi' => round($r2['rasio_bbm'],2)
    )); 
}
echo json_encode($data);
?>