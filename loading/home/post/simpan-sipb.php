<?php include '../conn.php';
$tgl_simpan 	    = date("Y-m-d H:i:s", time());
$ID_Transaksi		= $_GET['ID_Transaksi'];
$Tgl_Transaksi	    = date('Y-m-d', strtotime($_GET["Tgl_Transaksi"]));
$No_Kontrak		    = $_GET["No_Kontrak"];
$No_SIPB 		    = $_GET['No_SIPB'];
$Qty_SIPB 	        = str_replace('.','',$_GET["Qty_SIPB"]);	
$Qty_Sisa_Kontrak 	= str_replace('.','',$_GET['Qty_Sisa_Kontrak']);
$Tgl_Share	 	    = date('Y-m-d', strtotime($_GET['Tgl_Share']));
$Tgl_Start 	        = date('Y-m-d', strtotime($_GET['Tgl_Start']));
$Tgl_Finish 	    = date('Y-m-d', strtotime($_GET['Tgl_Finish']));

$g = mysqli_query($conn, "SELECT * FROM tbl_kontrak WHERE No_Kontrak='$No_Kontrak' ");
$r = mysqli_fetch_array($g);
$PT = $r['PT'];
$Plant = $r['Plant'];
$Komoditas = $r['Komoditas'];
$Buyer = $r['Buyer'];
$Qty_Kontrak = $r['Qty_Kontrak'];
$Harga_Exld = $r['Harga_Exld'];
		
	mysqli_query($conn," INSERT INTO tbl_sipb set ID_Transaksi='$ID_Transaksi', Tgl_Transaksi='$Tgl_Transaksi', PT='$PT', Plant='$Plant', 
		Komoditas='$Komoditas', Buyer='$Buyer', Qty_Kontrak='$Qty_Kontrak', Harga_Exld='$Harga_Exld', No_Kontrak='$No_Kontrak',
        No_SIPB='$No_SIPB',Qty_SIPB='$Qty_SIPB',Qty_Sisa_Kontrak='$Qty_Sisa_Kontrak',Tgl_Share='$Tgl_Share',
        Tgl_Start='$Tgl_Start',Tgl_Finish='$Tgl_Finish',Update_By='$username' ");
?>

