<?php
$db_host2 = "localhost"; $db_user2 = "root"; $db_pass2 = ""; $db_name2 = "doc_carlog";
$conn2 = mysqli_connect($db_host2, $db_user2, $db_pass2, $db_name2);

if(mysqli_connect_errno()){echo 'Gagal melakukan koneksi ke Database : '.mysqli_connect_error();}   
date_default_timezone_set('Asia/Jakarta');
$Last_login = date("Y-m-d H:i:s", time());

$list_user = mysqli_query($conn2,"SELECT * from db_user_hp ");
//======================================	
		function isMobileDevice() {
			return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", 
			$_SERVER["HTTP_USER_AGENT"]);
		}
		if(isMobileDevice()){$view_dengan = "Mobile"; }else {$view_dengan = "Dekstop";}
//======================================		
		$data = array();
		foreach($list_user as $x){
			if($x['username']==$_POST['fullname'] && $x['password']==$_POST['password']){
				array_push($data, array('id'=>1,'fullname'=>$_POST['fullname'],'password'=>$_POST['password'],'pengguna'=>$x['pengguna'],'alokasi_unit'=>$x['estate'],'no_io'=>$x['kode_io'],'traksi'=>$x['traksi'],'role'=>$x['role'] ));
				break;
			}else{
				array_push($data, array('id'=>0,'fullname'=>'','password'=>'','pengguna'=>'','alokasi_unit'=>'','no_io'=>'','traksi'=>'','role'=>'' ));
			}
		}
		//echo json_encode($data);
		foreach($data as $key=>$v){
			if($v['id']==1){
				$masuk=1;$fullname=$v['fullname'];$password=$v['password'];$pengguna=$v['pengguna'];$alokasi_unit=$v['alokasi_unit'];$no_io=$v['no_io'];$traksi=$v['traksi']; $role=$v['role'];
			}else{
				$masuk=0;$fullname='';$password='';$pengguna='';$alokasi_unit='';$no_io='';$traksi=''; $role='';
			}
		}

		$data = array();
		if ($masuk == 1) {
			mysqli_query($conn2, "UPDATE db_user_hp SET last_login='$Last_login' WHERE fullname='$fullname' ");
			setcookie("fullname", $fullname);
			setcookie("nik", $password);
			setcookie("pengguna", $pengguna);
			setcookie("alokasi_unit", $alokasi_unit);
			setcookie("traksi", $traksi);
			setcookie("no_io", $no_io);
			setcookie("role", $role);
			array_push($data, array('s'=>1, 'link'=>'home.php'));
		}else{
			$err =  '<div class="alert alert-danger">
					<a href="#" class="close" data-dismiss="alert" aria-label="close">x</a>
					<p><strong>Pesan</strong></p>
					User atau password salah..!
				</div>';
				array_push($data, array('s'=>0, 'link'=>$err));
		}
		echo json_encode($data);
?>


