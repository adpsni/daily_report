<?php include '../conn.php';
if(isset($_GET['nik'])){
$nik = $_GET['nik'];	
	$hsl = mysqli_query($conn, "SELECT max(right(No_doc,4)) as no from db_file_ftb where left(No_doc,6)='$nik' ");
    if(mysqli_num_rows($hsl) == 0){
        $nodoc = $nik.'0001'; 
    }else{
        while ($qsb = mysqli_fetch_array($hsl)) { $rw = $qsb['no']; }	
        $nodoc = $nik.sprintf("%04d", $rw+1);
    }    

    echo $nodoc;
}
?>