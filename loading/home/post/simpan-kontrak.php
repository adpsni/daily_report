<?php include '../conn.php';
$tgl_simpan 	    = date("Y-m-d H:i:s", time());
$ID_Transaksi		= $_GET['ID_Transaksi'];
$Tgl_Transaksi	    = date('Y-m-d', strtotime($_GET["Tgl_Transaksi"]));
$Komoditas		    = $_GET["Komoditas"];
$Buyer		    	= $_GET["Buyer"];
$Plant		    	= $_GET["Plant"];
$PT			    	= $_GET["PT"];
$No_Kontrak		    = $_GET["No_Kontrak"];
$Qty_Kontrak 	    = str_replace('.','',$_GET["Qty_Kontrak"]);
$Harga_Exld	        = str_replace('.','',$_GET["Harga_Exld"]);	
	$cek = mysqli_num_rows(mysqli_query($conn, "SELECT * from tbl_kontrak where No_Kontrak='$No_Kontrak' "));
	if($cek==0){		
		mysqli_query($conn," INSERT INTO tbl_kontrak set ID_Transaksi='$ID_Transaksi', Tgl_Transaksi='$Tgl_Transaksi', PT='$PT', Plant='$Plant', 
		Komoditas='$Komoditas', Buyer='$Buyer', Qty_Kontrak='$Qty_Kontrak', Harga_Exld='$Harga_Exld', No_Kontrak='$No_Kontrak', Insert_By='$username' "); 
	}       
?>

