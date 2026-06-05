<?php  
$db_host = "localhost"; $db_user = "root"; $db_pass = ""; $db_name = "doc_dashboard";
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if(mysqli_connect_errno()){echo 'Gagal melakukan koneksi ke Database : '.mysqli_connect_error();}   

$time_sekarang = time();
$sekarang = date("Y-m-d",strtotime("-0 days",$time_sekarang));
$id2 = $_GET['id_detail'];
$detail = $_GET['detail'];
$bulan = $_GET['bulan'];
$tahun = $_GET['tahun'];
if($bulan<=9){$bln='0'.$bulan;}else{$bln=$bulan;}
$tanggal = $tahun.'-'.$bln.'-01';
	$db = 'b'.$bulan;
	$tmin = date('01-m-Y', strtotime($tanggal));
	$tmax = date('t-m-Y', strtotime($tanggal));
		//================================ Harvesting Bulanan
			$data = array();
			$unhtks=mysqli_query($conn, "select * from db_panen where tahun='$tahun' and periode='$bulan' and id_detail='$id2' ");
			while($row2 = mysqli_fetch_array($unhtks)) { $dvs = $row2['estate'];  $id3 = $row2['id_detail']; $lks = $row2['id_lokasi']; 
														$rgn = $row2['id_region']; $are = $row2['id_area']; $sts = $row2['status']; $ttl = $row2['total'];
				if($id3=='LSPN' or $id3=='RSTN' or $id3=='PUS9' or $id3=='HTKS'){
					$j=0;
					for($t=1;$t<=31;$t++){$tgl = 'tgl'.$t;
						$pbg=mysqli_query($conn, "SELECT sum($tgl) as tgl from db_panen where tahun='$tahun' and periode='$bulan' and id_detail='$id3' and estate='$dvs' ");	
						while($rw = mysqli_fetch_array($pbg)) { 
							if($rw['tgl']>0){$j = $j+1;}else{$j=$j;} 
							//$pt = intval($t/31 * 100)."%";
						}
					}
				}
				if($ttl==0 or $j==0){$jtt=0;}else{
					if($id3=='LSPN' or $id3=='RSTN' or $id3=='PUS9' or $id3=='HTKS'){$jttl = $ttl/$j;}else{$jttl=$ttl;}	
				}						 
				array_push($data, array('dvs' => $dvs, 'id3' => $id3, 'lks' => $lks, 'rgn' => $rgn, 'are' => $are, 'sts' => $sts, 'ttl' => $jttl )); 
			}
			//echo json_encode($data);
			foreach($data as $key => $val){ $nama_estate = $val['dvs']; $id_detail = $val['id3']; $id_lokasi = $val['lks']; $id_region = $val['rgn']; 
											$id_area = $val['are']; $status = $val['sts']; $total = $val['ttl']; 
				$cek=mysqli_query($conn, "select * from db_panen_bln where tahun='$tahun' and estate='$nama_estate' and ket='Aktual' and id_detail='$id_detail' ");
				if(mysqli_num_rows($cek)==0){
					mysqli_query($conn,"INSERT INTO db_panen_bln set tahun='$tahun',estate='$nama_estate',id_area='$id_area',id_region='$id_region',
					id_lokasi='$id_lokasi',ket='Aktual',id_detail='$id_detail',detail='$detail',status='$status', ".$db."='$total' ");		
				}else{
					mysqli_query($conn,"update db_panen_bln set ".$db."='$total' where tahun='$tahun' and estate='$nama_estate' and ket='Aktual' and id_detail='$id_detail' ");	
				}
			}
		//}
?>
