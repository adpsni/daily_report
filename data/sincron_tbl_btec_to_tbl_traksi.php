<?php
$db_host = "localhost"; $db_user = "root"; $db_pass = ""; $db_name = "doc_dashboard";
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if(mysqli_connect_errno()){echo 'Gagal melakukan koneksi ke Database : '.mysqli_connect_error();}   
$time_sekarang = time();	

$y1 = date("Y-m-d",strtotime("-0 days",$time_sekarang));
$y2 = date("Y-m-d",strtotime("-1 days",$time_sekarang));
$y3 = date("Y-m-d",strtotime("-2 days",$time_sekarang)); 
$dtgl = array($y1,$y2,$y3);
$jam_detail = array();
$hasil = array();
$bln = date("m",strtotime($y1));
if(substr($bln,0,1)==0){$bln1=substr($bln,1,1);}else{$bln1=$bln;}
$thn = date("Y",strtotime($y1));
//echo $bln1.'<br>';
//================================ 
for($ms=1; $ms<=12;$ms++){ $ja = ($ms*2)-2;
	if($ms==1){$jama = 0; $jamb=2;}
elseif($ms==2){$jama = 2; $jamb=4;}
elseif($ms==3){$jama = 4; $jamb=6;}
elseif($ms==4){$jama = 6; $jamb=8;}
elseif($ms==5){$jama = 8; $jamb=10;}
elseif($ms==6){$jama = 10;$jamb=12;}
elseif($ms==7){$jama = 12;$jamb=14;}
elseif($ms==8){$jama = 14;$jamb=16;}
elseif($ms==9){$jama = 16;$jamb=18;}
elseif($ms==10){$jama = 18;$jamb=20;}
elseif($ms==11){$jama = 20;$jamb=22;}
elseif($ms==12){$jama = 22;$jamb=24;}
array_push($jam_detail, array("whr" => " hour(dateout) between '$jama' AND '$jamb' " )); }
//echo json_encode($jam_detail).'<br>';
//================================ 
$lbln=mysqli_query($conn, "select traksi,estate,id_area,id_region,id_lokasi,int_ext from db_produksi_btec
						  where year(dateout)='$thn' and month(dateout)='$bln'
						  group by traksi,estate,int_ext order by int_ext,traksi,estate ");
while($r = mysqli_fetch_array($lbln)) { $traksi = $r['traksi']; $estate = $r['estate']; $area = $r['id_area']; 
		$region = $r['id_region']; $lokasi = $r['id_lokasi']; $int_ext = $r['int_ext'];			
		if($int_ext=='I'){$id_detail='ATBI'; $detail='ANGKUT TBS INTERNAL'; $id_detail2='RTBI'; $detail2='RITASE TBS INTERNAL'; }
		else{$id_detail='ATBE'; $detail='ANGKUT TBS EKSTERNAL'; $id_detail2='RTBE'; $detail2='RITASE TBS EKSTERNAL';}					 
array_push($hasil,array('bln'=>$bln1, 'thn'=>$thn, 'traksi'=>$traksi, 'estate'=>$estate, 'area'=>$area, 
		  'region'=>$region, 'lokasi'=>$lokasi, 'id_detail'=>$id_detail, 'detail'=>$detail, 'id_detail2'=>$id_detail2, 'detail2'=>$detail2 )); }
//echo json_encode($hasil).'<br>';
//================================ INSERT JIKA TIDAK ADA
$x =0;
foreach($hasil as $key=>$v){ $x++;
$cek=mysqli_query($conn, "select * from db_trs_tbsint_harian where tahun='".$v['thn']."' and periode='".$v['bln']."' and traksi='".$v['traksi']."' 
						 and estate='".$v['estate']."' and id_detail='".$v['id_detail']."' ");
	if(mysqli_num_rows($cek)==0){
	mysqli_query($conn,"INSERT INTO db_trs_tbsint_harian (tahun,periode,traksi,id_area,id_region,id_lokasi,estate,ket,id_detail,detail) VALUES 
							('".$v['thn']."','".$v['bln']."','".$v['traksi']."','".$v['area']."','".$v['region']."','".$v['lokasi']."',
							'".$v['estate']."','DT','".$v['id_detail']."','".$v['detail']."' );"); //TON
	mysqli_query($conn,"INSERT INTO db_trs_tbsint_harian (tahun,periode,traksi,id_area,id_region,id_lokasi,estate,ket,id_detail,detail) VALUES 
							('".$v['thn']."','".$v['bln']."','".$v['traksi']."','".$v['area']."','".$v['region']."','".$v['lokasi']."',
							'".$v['estate']."','DT','".$v['id_detail2']."','".$v['detail2']."' );"); //RIT		
//echo 'Insert data : '.round(($x/count($hasil))*100,2);												
} }
//================================
foreach($dtgl as $key=>$yt){ $date_loop = $yt;
$f2 = date("d",strtotime($date_loop));
if(substr($f2,0,1)==0){$tgl='tgl'.substr($f2,1,1);}else{$tgl='tgl'.$f2;}
$g2 = date("m",strtotime($date_loop));
if(substr($g2,0,1)==0){$bln2=substr($g2,1,1);}else{$bln2=$g2;}
$thn2 = date("Y",strtotime($date_loop));
$x =0;
$proses=mysqli_query($conn, "select * from db_trs_tbsint_harian where tahun='$thn2' and periode='$bln2' and 
						    (id_detail='ATBI' or id_detail='ATBE' or id_detail='RTBI' or id_detail='RTBE') ");
	while ($m=mysqli_fetch_array($proses)) { $x++;
	$whr2 = " tahun='$thn2' and periode='$bln2' and traksi='".$m['traksi']."' and estate='".$m['estate']."' and id_detail='".$m['id_detail']."' ";
	$btc=mysqli_query($conn, "SELECT 
							SUM(CASE WHEN left(dateout,10)='$date_loop' and traksi='".$m['traksi']."' and estate='".$m['estate']."' and int_ext='I' THEN netto ELSE 0 END) AS tonI,
							SUM(CASE WHEN left(dateout,10)='$date_loop' and traksi='".$m['traksi']."' and estate='".$m['estate']."' and int_ext='I' THEN 1 ELSE 0 END) AS ritI,
							SUM(CASE WHEN left(dateout,10)='$date_loop' and traksi='".$m['traksi']."' and estate='".$m['estate']."' and int_ext='E' THEN netto ELSE 0 END) AS tonE,
							SUM(CASE WHEN left(dateout,10)='$date_loop' and traksi='".$m['traksi']."' and estate='".$m['estate']."' and int_ext='E' THEN 1 ELSE 0 END) AS ritE					
							FROM db_produksi_btec  ");
		while($r = mysqli_fetch_array($btc)) {$tonI = $r['tonI']; $ritI = $r['ritI']; $tonE = $r['tonE']; $ritE = $r['ritE']; } 
			if($m['id_detail']=='ATBI'){ $ins = $tonI;}
			elseif($m['id_detail']=='RTBI'){ $ins = $ritI;}
			elseif($m['id_detail']=='ATBE'){ $ins = $tonE;}
			elseif($m['id_detail']=='RTBE'){ $ins = $ritE;}
				mysqli_query($conn,"update db_trs_tbsint_harian set ".$tgl."='$ins' where ".$whr2." ");
			//echo 'Update data : '.round(($x/mysqli_num_rows($btc))*100,2);	
	}
}
//================================	
 ?>

