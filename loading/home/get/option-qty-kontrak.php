<?php include '../conn.php';
$data = array();
$q1 = mysqli_query($conn,   "SELECT sum(Qty_SIPB) as Qty_SIPB from tbl_sipb where No_Kontrak='".$_GET['No_Kontrak']."' ");
$q2 = mysqli_query($conn,   "SELECT sum(Qty_Kontrak) as Qty_Kontrak from tbl_kontrak where No_Kontrak='".$_GET['No_Kontrak']."' "); 
$d1 = mysqli_fetch_array($q1);   
$d2 = mysqli_fetch_array($q2);                         
    array_push($data, array('Qty_SIPB'=>$d1['Qty_SIPB'], 'Qty_Kontrak'=>$d2['Qty_Kontrak'], 'Qty_Sisa_Kontrak'=>($d2['Qty_Kontrak']-$d1['Qty_SIPB']) ));
echo json_encode($data);
?>