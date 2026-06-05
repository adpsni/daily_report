<?php include '../conn.php';
$traksi = $_GET['traksi'];
$bln = date("m");
$thn = date("Y");
$tr = mysqli_query($conn_carlog, "select * From db_traksi where traksi='$traksi' ");
while ($r = mysqli_fetch_array($tr)){$pt = $r['pt'];}

$nb = mysqli_query($conn, "select * From db_input_fuel where traksi='$traksi' and year(tgl_input)='$thn' ");
$nomor = sprintf("%06d",mysqli_num_rows($nb)+1);
$rmw = array('I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII');
$brm = $rmw[$bln-1];
echo $nomor.'/DBPB/'.$pt.'/'.$traksi.'/'.$brm.'/'.$thn;
?>