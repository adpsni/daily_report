<?php include '../conn.php';	
//ID | fuel_aktual | fuel_aktual_edit | fuel_manual | fuel_manual_edit | reservasi_asli | reservasi_edit | keterangan_edit | tgl_edit |
mysqli_query($conn,"UPDATE db_input_fuel set 
					tgl_dikeluarkan='".date('Y-m-d', strtotime($_GET['tgl_dikeluarkan_edit']))."',
					fuel_aktual='".$_GET['fuel_aktual_edit']."',
					fuel_manual='".$_GET['fuel_manual_edit']."',
                    no_reservasi='".$_GET['reservasi_edit']."', 
					user_edit='$username', 
					comp_edit='$comp', 
					ip_edit='$ip', 
					fuel_asli='".$_GET['fuel_aktual']."',
                    reservasi_asli='".$_GET['reservasi_asli']."',
                    keterangan_edit='".$_GET['keterangan_edit']."'
					where id='".$_GET['id']."' ");

	echo "<script>window.location='../k-koreksi';</script>";
	

?>