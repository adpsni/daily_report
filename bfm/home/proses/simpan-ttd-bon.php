<?php include '../conn.php';	
$id = $_GET["id"];
$no_bon = $_GET["no_bon"];
$reservasi = $_GET["reservasi"];
$asisten = $_GET["asisten"];
$kasie = $_GET["kasie"];
$manager = $_GET["manager"];
$admin = $_GET["admin"];
$penerima = $_GET["penerima"];
$estate = $_GET["estate"];
$spbu = $_GET["spbu"];

//$query = mysqli_query($conn, "SELECT * FROM db_ttd_bon WHERE id='$id' ");
//if(mysqli_num_rows($query)==0 ){
//	mysqli_query($conn,"INSERT INTO db_ttd_bon set id='$id', no_bon='$no_bon', reservasi='$reservasi', 
//						asisten='$asisten', kasie='$kasie', manager='$manager', admin='$admin', penerima='$penerima' ");
//}else{
	mysqli_query($conn,"UPDATE db_input_fuel set no_reservasi='$reservasi', asisten='$asisten', kasie='$kasie', 
						manager='$manager', admin='$admin', penerima='$penerima' where id='$id' ");
//}
if(mysqli_num_rows(mysqli_query($conn, "SELECT * FROM db_master_pejabat WHERE estate='$estate' and spbu='$spbu' "))==0){
mysqli_query($conn,"INSERT db_master_pejabat set 
					diperiksa='$kasie', 
					disetujui='$manager', 
					admin='$admin'
                    where estate='$estate' and spbu='$spbu' ");
}
?>