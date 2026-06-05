<?php include '../conn.php';
$data = array();
$q1 = mysqli_query($conn, "SELECT sum(Qty_Aktual) as Qty_Aktual from tbl_transaksi where No_SIPB='".$_GET['No_SIPB']."' ");
$q2 = mysqli_query($conn, "SELECT ID_Transaksi, No_Kontrak, sum(Qty_SIPB) as Qty_SIPB from tbl_sipb where No_SIPB='".$_GET['No_SIPB']."' "); 
$d1 = mysqli_fetch_array($q1);   
$d2 = mysqli_fetch_array($q2);                         
    array_push($data, array('ID_SIPB'=>$d2['ID_Transaksi'], 'No_Kontrak'=>$d2['No_Kontrak'], 'Qty_Aktual'=>$d1['Qty_Aktual'], 'Qty_SIPB'=>$d2['Qty_SIPB'], 
        'Qty_Sisa_SIPB'=>($d2['Qty_SIPB']-$d1['Qty_Aktual']) 
    ));
echo json_encode($data);
?>