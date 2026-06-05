<?php include '../conn.php';
if(isset($_GET['save'])=='true'){

if($_GET['user'] == '' ){
	echo "<script>alert('tidak ada user yang diupdate ....'); window.history.go(-1);</script>";
	die(); }
		
	$fullnama = $_GET['user'];
	$nomor = $_GET['nomor'];
		
		$proses = array();
		for($y=1;$y<=$nomor;$y++){	
			$sub = $_GET['sb1'.$y];
			$id1 = $_GET['id1'.$y];
			$id2 = $_GET['id2'.$y];
			$lnk = $_GET['lnk'.$y];
			$dlt = $_GET['dlt'.$y];
			$del = $_GET['pa'.$y];	
		array_push($proses, array('sub'=>$sub, 'id1' =>$id1, 'id2' =>$id2, 'lnk' =>$lnk, 'dlt' =>$dlt, 'del' =>$del, 'user' =>$fullnama )); 
		}
		
		foreach($proses as $key=>$v){
			$ada = mysqli_num_rows(mysqli_query($conn, "SELECT * from db_otoritas where sub1='".$v['sub']."' and file_link='".$v['lnk']."' and fullname='".$v['user']."' "));
			
            if($ada==0 and $v['del']==1){
				mysqli_query($conn, "INSERT INTO db_otoritas (sub1, order1, order2, file_link, fullname) 
				VALUES ('".$v['sub']."', '".$v['id1']."', '".$v['id2']."', '".$v['lnk']."', '".$v['user']."' );");
				//echo 'Insert : '.$v['sub'].' | '.$v['id1'].' | '.$v['id2'].' | '.$v['lnk'].' | '.$v['user'].'<br>';
			}
			if($v['del']==2){
				mysqli_query($conn, "DELETE from db_otoritas where sub1='".$v['sub']."' and file_link='".$v['dlt']."' and fullname='".$v['user']."' ");
				//echo 'Delete : '.$v['sub'].' | '.$v['id1'].' | '.$v['id2'].' | '.$v['lnk'].' | '.$v['dlt'].' | '.$v['user'].'<br>';
			}			
		}

 	echo "<script>
	window.location='../otoritas?user=$fullnama';
	alert('Otoritas user berhasil diupdate...');
	</script>";
}
?>

