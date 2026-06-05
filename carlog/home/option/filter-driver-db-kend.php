<?php include '../conn.php';
$mulai = date('Y-m-d', strtotime($_GET['mulai']));
$sampai = date('Y-m-d', strtotime($_GET['sampai']));
$traksi = $_GET['traksi'];
echo '<option value="" selected>-Pilih-</option>';
$query = mysqli_query($conn, 
"SELECT nik, driver_operator FROM db_nama_kendaraan
where traksi='$traksi' group by nik, driver_operator
UNION SELECT nik, driver_operator FROM db_driver_serep 
where traksi='$traksi' group by nik, driver_operator ");

// $query = mysqli_query($conn,"SELECT * FROM db_carlog_driver where traksi='$traksi' and tgl between '$mulai' and '$sampai' 
// and (substring(no_io,5,2)='DT' or substring(no_io,5,2)='LT') 
// group by driver order by driver ");
while ($r = mysqli_fetch_array($query)){ 
    if($r['driver_operator'] != '' ){
        echo '<option value="'.strtoupper(str_replace(' ','_',$r['driver_operator'])).'" >'.strtoupper($r['driver_operator']).'</option>'; 
    }
}    
?>