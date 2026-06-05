<?php  
$db_host = "localhost"; $db_user = "root"; $db_pass = ""; $db_name = "doc_dashboard";
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if(mysqli_connect_errno()){echo 'Gagal melakukan koneksi ke Database : '.mysqli_connect_error();}   

//function sbln($mb){
//$mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23+tgl24+tgl25+tgl26+tgl27+tgl28+tgl29+tgl30+tgl31';
//return $mb; }

$time_sekarang = time();
$sekarang = date("Y-m-d",strtotime("-0 days",$time_sekarang));
$days = date("d");
$start = microtime(true);
//if($days=='05'){
	//============================================ Traksi Bulanan
	$today = date("d-m-Y");
	$tahun = date("Y");
	$bulan = date("m");
	$db = 'b'.$bulan;
	$tmin = date('01-m-Y', strtotime($today));
	$tmax = date('t-m-Y', strtotime($today));


	$data = array();
	$f=0;
	$unhtks=mysqli_query($conn, "select * from db_trs_harian where tahun='$tahun' and periode='$bulan' group by traksi,status,id_detail,ket order by traksi,ket ");
	while($r = mysqli_fetch_array($unhtks)) { $trs=$r['traksi'];  $idd=$r['id_detail']; $sts=$r['status']; $lks=$r['id_lokasi']; 
											$rgn=$r['id_region']; $are=$r['id_area']; $ket=$r['ket']; $dtl=$r['detail']; $f++;
		$sum=$j=0;
		for($t=1;$t<=31;$t++){$tgl = 'tgl'.$t;
			$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$tahun' and periode='$bulan' and tgl='$t' ");	
			while ($fr = mysqli_fetch_array($fr0)){$ml=$fr['ket']; }
			$pbg=mysqli_query($conn, "select sum($tgl) as tgl from db_trs_harian where tahun='$tahun' and periode='$bulan' and traksi='$trs' and id_detail='$idd' and ket='$ket' and status='$sts' ");	
				while($r2 = mysqli_fetch_array($pbg)) { 
														if($r2['tgl']>0){ 
															if(($idd=='UNOP' or $idd=='OTAB') and ($ml=='L' or $ml=='M')){ //or $idd=='PPMT'
															$j=$j; $sum=$sum;}else{$j++; $sum+=$r2['tgl'];} 
														}else{$j=$j; $sum=$sum;} 
				}	
					$pt = intval($j/31 * 100)."%";	
					if($sum==0 or $j==0){$sum2=0;}else{	
									if($idd=='UNOP'  or $idd=='OTAB'){
										$sum2=round($sum/$j,0);}else{$sum2=$sum;}
									}											 
					}
			array_push($data, array('trs' => $trs, 'idd' => $idd, 'lks' => $lks, 'rgn' => $rgn, 'are' => $are, 'sts' => $sts, 'ket' => $ket, 'dtl' => $dtl, 'sum' => $sum2 ));  
		}
		
		$hsl = 0;
		foreach($data as $key => $v){ $traksi = $v['trs']; $id_detail = $v['idd']; $id_lokasi = $v['lks']; $id_region = $v['rgn']; 
										$id_area = $v['are']; $status = $v['sts']; $keterangan = $v['ket']; $detail = $v['dtl']; $total = $v['sum']; $hsl++;
			$percent = intval($hsl/count($data) * 100)."%";
			$cek=mysqli_query($conn, "select * from db_trs_bln where tahun='$tahun' and traksi='$traksi' and status='$status' and id_detail='$id_detail' and ket='$keterangan' ");
			if(mysqli_num_rows($cek)==0){
				mysqli_query($conn,"INSERT INTO db_trs_bln (tahun,traksi,id_area,id_region,id_lokasi,ket,id_detail,detail,status, ".$db.") VALUES 
									('$tahun','$traksi','$id_area','$id_region','$id_lokasi','$keterangan','$id_detail','$detail','$status','$total' );");		
			}else{
				mysqli_query($conn,"update db_trs_bln set ".$db."='$total' where tahun='$tahun' and traksi='$traksi' and status='$status' and id_detail='$id_detail' and ket='$keterangan' ");
			}
		}
		$stop = microtime(true);
		$durasi = $stop - $start;
		echo "<br>Durasi 1 : ".number_format($durasi,2,",","."). " detik"."<br>";	
		$start = microtime(true);
		//================================ Harvesting Bulanan
		for($i=1;$i<=7;$i++){
			if($i==1){$id2 = 'HTKS'; $detail='Hancak Tidak Tuntas';	
			}elseif($i==2){$id2 = 'LSPN'; $detail='Luas Dipanen';
			}elseif($i==3){$id2 = 'RNPN'; $detail='Rencana Dipanen';
			}elseif($i==4){$id2 = 'JJPN'; $detail='Janjang Panen';
			}elseif($i==5){$id2 = 'JJKR'; $detail='Janjang Kirim';
			}elseif($i==6){$id2 = 'PUS9'; $detail='Pusingan > 9 hari';
			}elseif($i==7){$id2 = 'RSTN'; $detail='Restan Ton'; }
			
			$percent = intval($i/7 * 100)."%";
			$data = array();
			$f=0;
			$unhtks=mysqli_query($conn, "select * from db_panen where tahun='$tahun' and periode='$bulan' and id_detail='$id2' ");
			while($row2 = mysqli_fetch_array($unhtks)) { $dvs = $row2['estate'];  $id3 = $row2['id_detail']; $lks = $row2['id_lokasi']; 
														$rgn = $row2['id_region']; $are = $row2['id_area']; $sts = $row2['status']; $ttl = $row2['total']; $f++;
				if($id3=='LSPN' or $id3=='RSTN' or $id3=='PUS9' or $id3=='HTKS'){
					$j=0;
					for($t=1;$t<=31;$t++){$tgl = 'tgl'.$t;
						$pbg=mysqli_query($conn, "select sum($tgl) as tgl from db_panen where tahun='$tahun' and periode='$bulan' and id_detail='$id3' and estate='$dvs' ");	
						while($rw = mysqli_fetch_array($pbg)) { 
							if($rw['tgl']>0){$j = $j+1;}else{$j=$j;} 
							$pt = intval($t/31 * 100)."%";
						}
					}
				}
				if($ttl==0 or $j==0){$jtt=0;}else{
				if($id3=='LSPN' or $id3=='RSTN' or $id3=='PUS9' or $id3=='HTKS'){$jttl = $ttl/$j;}else{$jttl=$ttl;}	}						 
				array_push($data, array('dvs' => $dvs, 'id3' => $id3, 'lks' => $lks, 'rgn' => $rgn, 'are' => $are, 'sts' => $sts, 'ttl' => $jttl )); 
			}
		
			foreach($data as $key => $val){ $nama_estate = $val['dvs']; $id_detail = $val['id3']; $id_lokasi = $val['lks']; $id_region = $val['rgn']; 
											$id_area = $val['are']; $status = $val['sts']; $total = $val['ttl']; 
				$cek=mysqli_query($conn, "select * from db_panen_bln where tahun='$tahun' and estate='$nama_estate' and ket='Aktual' and id_detail='$id_detail' ");
				if(mysqli_num_rows($cek)==0){
					mysqli_query($conn,"INSERT INTO db_panen_bln (tahun,estate,id_area,id_region,id_lokasi,ket,id_detail,detail,status, ".$db.") VALUES 
										('$tahun','$nama_estate','$id_area','$id_region','$id_lokasi','Aktual','$id_detail','$detail','$status','$total' );");		
				}else{
					mysqli_query($conn,"update db_panen_bln set ".$db."='$total' where tahun='$tahun' and estate='$nama_estate' and ket='Aktual' and id_detail='$id_detail' ");	
				}
			}
		}
		// $stop = microtime(true);
		// $durasi = $stop - $start;
		// echo "<br>Durasi 2 : ".number_format($durasi,2,",","."). " detik"."<br>";	
		// $start = microtime(true);
		//================================ Budget Bulanan
		$hsl = 0;
		for($dta = 1;$dta<=2;$dta++){ 
			if($dta==1){$bgt = 'Produksi (Ton)';}else{$bgt = 'Produksi (Janjang)';}
			$harian = mysqli_query($conn, "SELECT * FROM db_produksi_budget_harian WHERE tahun='$tahun' and ket='Budget' and detail='$bgt' group by estate ");	
			while ($dbl = mysqli_fetch_array($harian)){ $estate = $dbl['estate']; $hsl++;	
				$bulanan = mysqli_query($conn, "SELECT * FROM db_produksi_budget_bulanan WHERE tahun='$tahun' and ket='Budget' and detail='$bgt' and estate='$estate' ");	
				if(mysqli_num_rows($bulanan)==0){ 
					mysqli_query($conn,"INSERT INTO db_produksi_budget_bulanan (tahun,estate,ket,detail) VALUES ('$tahun', '$estate','Budget','".$bgt."' );"); 
				}
			}
			//Copy Data
			$hsl = 0;
			$bulanan2 = mysqli_query($conn, "SELECT * FROM db_produksi_budget_bulanan WHERE tahun='$tahun' and ket='Budget' and detail='$bgt' ");	
			while ($dbl2 = mysqli_fetch_array($bulanan2)){ $estate2 = $dbl2['estate']; $hsl++;	
				for($bln = 1; $bln<=12; $bln++){ $ubl = "b".$bln;
					$harian2 = mysqli_query($conn, "SELECT * FROM db_produksi_budget_harian WHERE tahun='$tahun' and periode='$bln' and ket='Budget' and detail='$bgt' and estate='$estate2' ");	
					while ($dbh2 = mysqli_fetch_array($harian2)){ $sum2 = $dbh2['total']; }		
						if(mysqli_num_rows($harian2)>0){ 					  	
							mysqli_query($conn,"update db_produksi_budget_bulanan set ".$ubl."='$sum2' where tahun='$tahun' and ket='Budget' and detail='$bgt' and estate='$estate2' "); 
						}	
				}
			}
		}
		// $stop = microtime(true);
		// $durasi = $stop - $start;
		// echo "<br>Durasi 3 : ".number_format($durasi,2,",","."). " detik"."<br>";	
		// $start = microtime(true);	
		//================================ Sensus Bulanan
		$hsl = 0;
		for($dta = 1;$dta<=2;$dta++){ if($dta==1){
			$sns = 'Sensus (Ton)';}else{$sns = 'Sensus (Janjang)';}
			$harian = mysqli_query($conn, "SELECT * FROM db_produksi_budget_harian WHERE tahun='$tahun' and ket='Sensus' and detail='$sns' group by estate ");	
			while ($dbl = mysqli_fetch_array($harian)){ $estate = $dbl['estate']; $hsl++;
				$bulanan = mysqli_query($conn, "SELECT * FROM db_produksi_budget_bulanan WHERE tahun='$tahun' and ket='Sensus' and detail='$sns' and estate='$estate' ");	
				$percent = intval($hsl/mysqli_num_rows($bulanan) * 100)."%";
				if(mysqli_num_rows($bulanan)==0){ 
					mysqli_query($conn,"INSERT INTO db_produksi_budget_bulanan (tahun,estate,ket,detail) VALUES ('$tahun', '$estate','Sensus','".$sns."' );"); 
				}
			}
			//Copy Data
			$hsl = 0;
			$bulanan2 = mysqli_query($conn, "SELECT * FROM db_produksi_budget_bulanan WHERE tahun='$tahun' and ket='Sensus' and detail='$sns' ");	
			while ($dbl2 = mysqli_fetch_array($bulanan2)){ $estate2 = $dbl2['estate']; $hsl++;
				for($bln = 1; $bln<=12; $bln++){ $ubl = "b".$bln;
					$harian2 = mysqli_query($conn, "SELECT * FROM db_produksi_budget_harian WHERE tahun='$tahun' and periode='$bln' and ket='Sensus' and detail='$sns' and estate='$estate2' ");	
					while ($dbh2 = mysqli_fetch_array($harian2)){ $sum2 = $dbh2['total']; }		
					$percent = intval($hsl/mysqli_num_rows($bulanan2) * 100)."%";
					if(mysqli_num_rows($harian2)>0){ 					  	
						mysqli_query($conn,"update db_produksi_budget_bulanan set ".$ubl."='$sum2' where tahun='$tahun' and ket='Sensus' and detail='$sns' and estate='$estate2' "); 
					}	
				}	
			}	
		}

		// $stop = microtime(true);
		// $durasi = $stop - $start;
		// echo "<br>Durasi 4 : ".number_format($durasi,2,",","."). " detik"."<br>";	
		// $start = microtime(true);
		
//}else{ // end if($sekarang=='03'){
//echo $days;
//}
?>
