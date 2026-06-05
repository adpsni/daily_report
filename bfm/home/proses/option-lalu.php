<?php include '../conn.php';
$data = array();
$max_kalibrasi = mysqli_query($conn,"SELECT max(tgl_input) as maksimal from db_input_fuel WHERE no_io='".$_GET["io"]."' 
    and year(tgl_input)='".date("Y")."' "); // and traksi='".$_GET["traksi"]."' 
$r = mysqli_fetch_array($max_kalibrasi); 
$maksimal = $r['maksimal'];

$lalu = mysqli_query($conn,"SELECT pengisian_ke, fuel_aktual, spbu, hm_ahir  from db_input_fuel 
                WHERE no_io='".$_GET["io"]."' and tgl_input='$maksimal' "); // and traksi='".$_GET["traksi"]."'
while($r2 = mysqli_fetch_array($lalu)) { 
    array_push($data, array(
        'tgl_lalu' => date('d-m-Y', strtotime($maksimal)), 'bbm_ltr_lalu' => $r2['fuel_aktual'], 
        'isi_bbm_ke_lalu' => $r2['pengisian_ke'], 'spbu_lalu' => $r2['spbu'],
        'hm_ahir_lalu' => $r2['hm_ahir']
    )); 
}
echo json_encode($data);
?>