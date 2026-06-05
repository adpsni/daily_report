<?php include '../conn.php';
$data = array();
$query = mysqli_query($conn,"SELECT * FROM db_request_fuel where CODE_REGION='".$_GET['region']."' and 
CODE_TRAKSI='".$_GET['traksi']."' and CODE_ESTATE='".$_GET['estate']."' and CODE_IO='".$_GET['no_io']."' and STATUS='' group by CODE_IO ORDER BY CODE_IO ");
$r = mysqli_fetch_array($query);
array_push($data, array('id'=>$r['ID'], 'nik'=>$r['CODE_NIK'], 'driver'=>$r['CODE_DRIVER'], 'jumlah_fuel'=>$r['FUEL_REQUEST'], 'keperluan'=>$r['REMARKS']));
echo json_encode($data);
?>