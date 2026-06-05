<?php include '../conn.php';	

mysqli_query($conn,"UPDATE db_master_pejabat set 
					diperiksa='".$_GET['DIPERIKSA']."', 
					disetujui='".$_GET['DISETUJUI']."', 
					admin='".$_GET['ADMIN']."'
                    where estate='".$_GET['ESTATE']."' and spbu='".$_GET['SPBU']."' ");
?>