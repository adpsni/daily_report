<?php include 'Header.php'; include 'footer.php'; include 'fungsi.php';
$time_sekarang = time();	     
if(isset($_GET['pu'])==''){$pu = 'BGA';}else{$pu = $_GET['pu'];}
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='ESTATE')  ");	
if(mysqli_num_rows($pu0)==0){if($user_name=='Administrator' or $user_name=='Admin'){$pu = 'BGA';}else{$pu=$user_name;} }else{$pu = $pu;}
if(isset($_GET['pi'])==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $_GET['pi'];}
if(isset($_GET['pl'])==''){$pl = date("Y-m-d",strtotime("-2 days",$time_sekarang));}else{$pl = $_GET['pl'];}
if($pi==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $pi;}
if($pl==''){$pl = date("Y-m-d",strtotime("-2 days",$time_sekarang));}else{$pl = $pl;}

$w0 = substr($pi,8,2);
$w1 = substr($pl,8,2);
$xb0 = substr($pi,5,2); $xb1 = substr($pl,5,2);
$thn1 = substr($pi,0,4); $thn2 = $thn1-1;//$thn2 = substr($pl,0,4);
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1);}else{$ptg1 = 'tgl'.$w0;}
if(substr($w1,0,1)==0){$ptg2 = 'tgl'.substr($w1,1);}else{$ptg2 = 'tgl'.$w1;}
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;}
$pta = str_replace("tgl","",$ptg1);
$bln2=$bln1-1;
if($w0=='01'){
$tsdhi = 'tgl1';
}elseif($w0=='02'){
$tsdhi = 'tgl1+tgl2';	
}elseif($w0=='03'){
$tsdhi = 'tgl1+tgl2+tgl3';	
}elseif($w0=='04'){
$tsdhi = 'tgl1+tgl2+tgl3+tgl4';			
}elseif($w0=='05'){
$tsdhi = 'tgl1+tgl2+tgl3+tgl4+tgl5';	
}elseif($w0=='06'){
$tsdhi = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6';	
}elseif($w0=='07'){
$tsdhi = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7';		
}elseif($w0=='08'){
$tsdhi = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8';	
}elseif($w0=='09'){
$tsdhi = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9';
}elseif($w0=='10'){
$tsdhi = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10';	
}elseif($w0=='11'){
$tsdhi = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11';	
}elseif($w0=='12'){
$tsdhi = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12';		
}elseif($w0=='13'){
$tsdhi = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13';						
}elseif($w0=='14'){
$tsdhi = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14';	
}elseif($w0=='15'){
$tsdhi = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15';	
}elseif($w0=='16'){
$tsdhi = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16';	
}elseif($w0=='17'){
$tsdhi = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17';						
}elseif($w0=='18'){
$tsdhi = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18';		
}elseif($w0=='19'){
$tsdhi = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19';	
}elseif($w0=='20'){
$tsdhi = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20';	
}elseif($w0=='21'){
$tsdhi = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21';	
}elseif($w0=='22'){
$tsdhi = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22';	
}elseif($w0=='23'){	
$tsdhi = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23';				
}elseif($w0=='24'){
$tsdhi = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23+tgl24';		
}elseif($w0=='25'){
$tsdhi = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23+tgl24+tgl25';	
}elseif($w0=='26'){
$tsdhi = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23+tgl24+tgl25+tgl26';	
}elseif($w0=='27'){
$tsdhi = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23+tgl24+tgl25+tgl26+tgl27';						
}elseif($w0=='28'){
$tsdhi = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23+tgl24+tgl25+tgl26+tgl27+tgl28';	
}elseif($w0=='29'){
$tsdhi = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23+tgl24+tgl25+tgl26+tgl27+tgl28+tgl29';	
}elseif($w0=='30'){
$tsdhi = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23+tgl24+tgl25+tgl26+tgl27+tgl28+tgl29+tgl30';	
}elseif($w0=='31'){
$tsdhi = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23+tgl24+tgl25+tgl26+tgl27+tgl28+tgl29+tgl30+tgl31';	
}
$tsdbl = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23+tgl24+tgl25+tgl26+tgl27+tgl28+tgl29+tgl30+tgl31';
$tbhsd0 = str_replace("+",",",str_replace("tgl","",$tsdhi));
$bl = 'b'.$bln2;
if($bln1=='1'){$sbl = 'b12';
}elseif($bln1=='2'){$sbl = 'b1';
}elseif($bln1=='3'){$sbl = 'b1+b2';
}elseif($bln1=='4'){$sbl = 'b1+b2+b3';
}elseif($bln1=='5'){$sbl = 'b1+b2+b3+b4';
}elseif($bln1=='6'){$sbl = 'b1+b2+b3+b4+b5';
}elseif($bln1=='7'){$sbl = 'b1+b2+b3+b4+b5+b6';
}elseif($bln1=='8'){$sbl = 'b1+b2+b3+b4+b5+b6+b7';
}elseif($bln1=='9'){$sbl = 'b1+b2+b3+b4+b5+b6+b7+b8';
}elseif($bln1=='10'){$sbl = 'b1+b2+b3+b4+b5+b6+b7+b8+b9';
}elseif($bln1=='11'){$sbl = 'b1+b2+b3+b4+b5+b6+b7+b8+b9+b10';
}elseif($bln1=='12'){$sbl = 'b1+b2+b3+b4+b5+b6+b7+b8+b9+b10+b11'; } 

$rank_grwa1 = array(); $rank_grwb1 = array(); $rank_grwc1 = array(); $rank_grwd1 = array(); $rank_grwe1 = array();
$grwa1=1;$grwb1=1;$grwc1=1;$grwd=1;
$rank_bgta1 = array(); $rank_bgtb1 = array(); $rank_bgtc1 = array(); $rank_bgtd1 = array(); $rank_bgte1 = array();
$bgta1=1;$bgtb1=1;$bgtc1=1;$bgtd1=1;
if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where reg='' ");	}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and reg='' or (em='ESTATE' and kkr='$pu') order by ar "); }elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (kelompok='$pu' or (reg='$pu' and (em='REGION' or em='ESTATE') ) ) order by ar ");}elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (kelompok='$pu' and em='ESTATE') order by ar ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");	}

while ($tp = mysqli_fetch_array($rg)){  $rgn = $tp['nama_region']; 
if(substr($rgn,0,3)<>'BGA' or substr($rgn,0,3)<>'REG' or substr($rgn,0,3)<>'ARE' or substr($rgn,0,3)<>'KAL' or substr($rgn,0,3)<>'RIA'){
if(strlen($rgn)==4){$rest='LEFT(estate,4)';}else{$rest = 'estate';} }else{$rest='estate'; }
//KALTENG - KALBAR = RIAU
$rvpt0 = mysqli_query($conn, "SELECT sum($bl) as hbl FROM db_produksi_aktual_bulanan where tahun='$thn1' and ".$rest."='$rgn' and ket='Aktual' and detail='Produksi (Ton)' ");
if(mysqli_num_rows($rvpt0)==0){$hbl=0;}else{while ($hpt0 = mysqli_fetch_array($rvpt0)){$hbl = $hpt0['hbl']; } }
$rvpt2 = mysqli_query($conn, "SELECT sum($tsdhi) as atlsdhi FROM db_produksi_aktual_harian where tahun='$thn2' and periode='$bln1' and ".$rest."='$rgn' and ket='Aktual' and detail='Produksi (Ton)' ");
$rvpt3 = mysqli_query($conn, "SELECT sum($tsdhi) as atisdhi FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ".$rest."='$rgn' and ket='Aktual' and detail='Produksi (Ton)' ");
$rvpt4 = mysqli_query($conn, "SELECT sum($tsdhi) as btisdhi FROM db_produksi_budget_harian where tahun='$thn1' and periode='$bln1' and ".$rest."='$rgn' and ket='Budget' and detail='Produksi (Ton)' ");
if(mysqli_num_rows($rvpt2)==0){$atlsdhi=0;}else{while ($hpt2 = mysqli_fetch_array($rvpt2)){$atlsdhi = $hpt2['atlsdhi']; } }
if(mysqli_num_rows($rvpt3)==0){$atisdhi=0;}else{while ($hpt3 = mysqli_fetch_array($rvpt3)){$atisdhi = $hpt3['atisdhi']; } }
if(mysqli_num_rows($rvpt4)==0){$btisdhi=0;}else{while ($hpt4 = mysqli_fetch_array($rvpt4)){$btisdhi = $hpt4['btisdhi']; } }
$rvpt5 = mysqli_query($conn, "SELECT sum($sbl) as atlsdbl FROM db_produksi_aktual_bulanan where tahun='$thn1' and ".$rest."='$rgn' and ket='Aktual' and detail='Produksi (Ton)' ");
$rvpt6 = mysqli_query($conn, "SELECT sum($sbl) as atisdbl FROM db_produksi_aktual_bulanan where tahun='$thn1' and ".$rest."='$rgn' and ket='Aktual' and detail='Produksi (Ton)' ");
$rvpt7 = mysqli_query($conn, "SELECT sum($sbl) as btisdbl FROM db_produksi_budget_bulanan where tahun='$thn1' and ".$rest."='$rgn' and ket='Budget' and detail='Produksi (Ton)' ");
if(mysqli_num_rows($rvpt5)==0){$atlsdbl=0;}else{while ($hpt5 = mysqli_fetch_array($rvpt5)){$atlsdbl = $hpt5['atlsdbl'];} }
if(mysqli_num_rows($rvpt6)==0){$atisdbl=0;}else{while ($hpt6 = mysqli_fetch_array($rvpt6)){$atisdbl = $hpt6['atisdbl'];} }
if(mysqli_num_rows($rvpt7)==0){$btisdbl=0;}else{while ($hpt7 = mysqli_fetch_array($rvpt7)){$btisdbl = $hpt7['btisdbl'];} }
$atlsdbi = $atlsdbl+$atlsdhi;
$atisdbi = $atisdbl+$atisdhi;
$btisdbi = $btisdbl+$btisdhi;

if($atlsdhi==0 or $atisdhi==0){$persdhi=''; }else{ $persdhi = ($atisdhi/$atlsdhi)*100; }
if($atlsdbi==0 or $atisdbi==0){$persdbi=''; }else{ $persdbi = ($atisdbi/$atlsdbi)*100; }//rangking growth

if($atisdhi==0 or $hbl==0){$bibl=''; }else{ $bibl = ($atisdhi/$hbl)*100; }	
if($btisdhi==0 or $atisdhi==0){$persdhib=''; }else{ $persdhib = ($atisdhi/$btisdhi)*100; }
if($btisdbi==0 or $atisdbi==0){$persdbib=''; }else{ $persdbib = ($atisdbi/$btisdbi)*100; }//ranking budget

if($rgn==$pu){
	array_push($rank_grwe1, array('hsl' =>  $persdbi,'est' => $rgn, 'ord' => 'E', 'urut' => 0));	
}elseif(substr($rgn,0,3)=='KAL' or substr($rgn,0,3)=='RIA'){
	array_push($rank_grwa1, array('hsl' =>  $persdbi,'est' => $rgn, 'ord' => 'A', 'urut' => $grwa1++));
}elseif(substr($rgn,0,3)=='REG'){
	array_push($rank_grwb1, array('hsl' =>  $persdbi,'est' => $rgn, 'ord' => 'B', 'urut' => $grwb1++));
}elseif(substr($rgn,0,3)=='Are'){
	array_push($rank_grwc1, array('hsl' =>  $persdbi,'est' => $rgn, 'ord' => 'C', 'urut' => $grwc1++));
}elseif(substr($rgn,0,3)<>'BGA' or substr($rgn,0,3)<>'REG' or substr($rgn,0,3)<>'Are' or substr($rgn,0,3)<>'KAL' or substr($rgn,0,3)<>'RIA'){
	array_push($rank_grwd1, array('hsl' =>  $persdbi,'est' => $rgn, 'ord' => 'D', 'urut' => $grwd1++)); }	

if($rgn==$pu){
	array_push($rank_bgte1, array('hsl' =>  $persdbib,'est' => $rgn, 'ord' => 'E', 'urut' => 0));	
}elseif(substr($rgn,0,3)=='KAL' or substr($rgn,0,3)=='RIA'){
	array_push($rank_bgta1, array('hsl' =>  $persdbib,'est' => $rgn, 'ord' => 'A', 'urut' => $bgta1++));
}elseif(substr($rgn,0,3)=='REG'){
	array_push($rank_bgtb1, array('hsl' =>  $persdbib,'est' => $rgn, 'ord' => 'B', 'urut' => $bgtb1++));
}elseif(substr($rgn,0,3)=='Are'){
	array_push($rank_bgtc1, array('hsl' =>  $persdbib,'est' => $rgn, 'ord' => 'C', 'urut' => $bgtc1++));
}elseif(substr($rgn,0,3)<>'BGA' or substr($rgn,0,3)<>'REG' or substr($rgn,0,3)<>'Are' or substr($rgn,0,3)<>'KAL' or substr($rgn,0,3)<>'RIA'){
	array_push($rank_bgtd1, array('hsl' =>  $persdbib,'est' => $rgn, 'ord' => 'D', 'urut' => $bgtd1++)); }	

} // END RESULT LIST

// --------------------------------------------- rank Growth
if(substr($pu,0,3)=='BGA'){ arsort($rank_grwe1); arsort($rank_grwa1); arsort($rank_grwb1); arsort($rank_grwc1);}
elseif(substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){ arsort($rank_grwe1); arsort($rank_grwb1); arsort($rank_grwc1); arsort($rank_grwd1); }
elseif(substr($pu,0,3)=='REG'){ arsort($rank_grwe1); arsort($rank_grwc1); arsort($rank_grwd1);}
elseif(substr($pu,0,3)=='Are'){ arsort($rank_grwe1); arsort($rank_grwd1);}
elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
arsort($rank_grwe1); arsort($rank_grwd1);}

if(substr($pu,0,3)=='BGA'){$mergegrw1 = array_merge($rank_grwe1, $rank_grwa1, $rank_grwb1, $rank_grwc1);}
elseif(substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){$mergegrw1 = array_merge($rank_grwe1, $rank_grwb1, $rank_grwc1, $rank_grwd1);}
elseif(substr($pu,0,3)=='REG'){$mergegrw1 = array_merge($rank_grwe1, $rank_grwc1, $rank_grwd1);}
elseif(substr($pu,0,3)=='Are'){$mergegrw1 = array_merge($rank_grwe1, $rank_grwd1);}
elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$mergegrw1 = array_merge($rank_grwe1, $rank_grwd1);}

$akhir_grw1 = array();
$grwa1=1;$grwb1=1;$grwc1=1;$grwd1=1;
foreach ($mergegrw1 as $key => $val) {
	if($val['ord']=='A'){
	array_push($akhir_grw1, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $grwa1++));
	}elseif($val['ord']=='B'){
	array_push($akhir_grw1, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $grwb1++));	
	}elseif($val['ord']=='C'){
	array_push($akhir_grw1, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $grwc1++));	
	}elseif($val['ord']=='D'){
	array_push($akhir_grw1, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $grwd1++));	
	}elseif($val['ord']=='E'){
	array_push($akhir_grw1, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => ''));	
	}
	
}

// --------------------------------------------- rank Budget
if(substr($pu,0,3)=='BGA'){ arsort($rank_bgte1); arsort($rank_bgta1); arsort($rank_bgtb1); arsort($rank_bgtc1);}
elseif(substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){ arsort($rank_bgte1); arsort($rank_bgtb1); arsort($rank_bgtc1); arsort($rank_bgtd1); }
elseif(substr($pu,0,3)=='REG'){ arsort($rank_bgte1); arsort($rank_bgtc1); arsort($rank_bgtd1);}
elseif(substr($pu,0,3)=='Are'){ arsort($rank_bgte1); arsort($rank_bgtd1);}
elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
arsort($rank_bgte1); arsort($rank_bgtd1);}

if(substr($pu,0,3)=='BGA'){$mergebgt1 = array_merge($rank_bgte1, $rank_bgta1, $rank_bgtb1, $rank_bgtc1);}
elseif(substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){$mergebgt1 = array_merge($rank_bgte1, $rank_bgtb1, $rank_bgtc1, $rank_bgtd1);}
elseif(substr($pu,0,3)=='REG'){$mergebgt1 = array_merge($rank_bgte1, $rank_bgtc1, $rank_bgtd1);}
elseif(substr($pu,0,3)=='Are'){$mergebgt1 = array_merge($rank_bgte1, $rank_bgtd1);}
elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$mergebgt1 = array_merge($rank_bgte1, $rank_bgtd1);}

$akhir_bgt1 = array();
$bgta1=1;$bgtb1=1;$bgtc1=1;$bgtd1=1;
foreach ($mergebgt1 as $key => $val) {
	if($val['ord']=='A'){
	array_push($akhir_bgt1, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $bgta1++));
	}elseif($val['ord']=='B'){
	array_push($akhir_bgt1, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $bgtb1++));	
	}elseif($val['ord']=='C'){
	array_push($akhir_bgt1, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $bgtc1++));	
	}elseif($val['ord']=='D'){
	array_push($akhir_bgt1, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $bgtd1++));	
	}elseif($val['ord']=='E'){
	array_push($akhir_bgt1, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => ''));	
	}
	
}

//------------------------------------------------------------------
$rank_grwa2 = array(); $rank_grwb2 = array(); $rank_grwc2 = array(); $rank_grwd2 = array(); $rank_grwe2 = array();
$grwa2=1;$grwb2=1;$grwc2=1;$grwd2=1;
$rank_bgta2 = array(); $rank_bgtb2 = array(); $rank_bgtc2 = array(); $rank_bgtd2 = array(); $rank_bgte2 = array();
$bgta2=1;$bgtb2=1;$bgtc2=1;$bgtd2=1;
if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where em='MILL' or id='1' or id='2' or id='3' or id='4' order by ar ");	}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (em='BGA' or em='REGION' or em='MILL') order by ar "); }elseif(substr($pu,0,4)=='Area'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (kelompok='$pu' and em='MILL') order by ar "); }else{
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (kelompok='$pu' or reg='$pu' and em='MILL') order by ar ");	}
while ($tp = mysqli_fetch_array($rg)){ $rgn = $tp['nama_region'];

$vpt2 = mysqli_query($conn, "SELECT sum($tsdhi) as atlsdhi FROM db_mill_tl where periode='$bln1' and mill='$rgn' and ket='Aktual' and detail='TBS EKSTERNAL' ");
$vpt3 = mysqli_query($conn, "SELECT sum($tsdhi) as atisdhi FROM db_mill where periode='$bln1' and mill='$rgn' and ket='Aktual' and detail='TBS EKSTERNAL' ");
$vpt4 = mysqli_query($conn, "SELECT sum($tsdhi) as btisdhi FROM db_mill where periode='$bln1' and mill='$rgn' and ket='Budget' and detail='TBS EKSTERNAL' ");
while ($hpt2 = mysqli_fetch_array($vpt2)){$atlsdhi = $hpt2['atlsdhi']; }
while ($hpt3 = mysqli_fetch_array($vpt3)){$atisdhi = $hpt3['atisdhi']; }
while ($hpt4 = mysqli_fetch_array($vpt4)){$btisdhi = $hpt4['btisdhi']; }
$vpt5 = mysqli_query($conn, "SELECT sum(total) as atlsdbl FROM db_mill_tl where periode<='$bln2' and mill='$rgn' and ket='Aktual' and detail='TBS EKSTERNAL' ");
$vpt6 = mysqli_query($conn, "SELECT sum(total) as atisdbl FROM db_mill where periode<='$bln2' and mill='$rgn' and ket='Aktual' and detail='TBS EKSTERNAL' ");
$vpt7 = mysqli_query($conn, "SELECT sum(total) as btisdbl FROM db_mill where periode<='$bln2' and mill='$rgn' and ket='Budget' and detail='TBS EKSTERNAL' ");
while ($hpt5 = mysqli_fetch_array($vpt5)){$atlsdbl = $hpt5['atlsdbl'];}
while ($hpt6 = mysqli_fetch_array($vpt6)){$atisdbl = $hpt6['atisdbl'];}
while ($hpt7 = mysqli_fetch_array($vpt7)){$btisdbl = $hpt7['btisdbl'];}
$atlsdbi = $atlsdbl+$atlsdhi;
$atisdbi = $atisdbl+$atisdhi;
$btisdbi = $btisdbl+$btisdhi;

if($atlsdhi==0 or $atisdhi==0){$persdhi=''; }else{ $persdhi = ($atisdhi/$atlsdhi)*100; }
if($atlsdbi==0 or $atisdbi==0){$persdbi=''; }else{ $persdbi = ($atisdbi/$atlsdbi)*100; }//rangking growth

if($btisdhi==0 or $atisdhi==0){$persdhib=''; }else{ $persdhib = ($atisdhi/$btisdhi)*100; }
if($btisdbi==0 or $atisdbi==0){$persdbib=''; }else{ $persdbib = ($atisdbi/$btisdbi)*100; }//ranking budget

if($rgn==$pu){
	array_push($rank_grwe2, array('hsl' =>  $persdbi,'est' => $rgn, 'ord' => 'E', 'urut' => 0));	
}elseif(substr($rgn,0,3)=='KAL' or substr($rgn,0,3)=='RIA'){
	array_push($rank_grwa2, array('hsl' =>  $persdbi,'est' => $rgn, 'ord' => 'A', 'urut' => $grwa2++));
}elseif(substr($rgn,0,3)=='REG'){
	array_push($rank_grwb2, array('hsl' =>  $persdbi,'est' => $rgn, 'ord' => 'B', 'urut' => $grwb2++));
}elseif(substr($rgn,0,3)=='Are'){
	array_push($rank_grwc2, array('hsl' =>  $persdbi,'est' => $rgn, 'ord' => 'C', 'urut' => $grwc2++));
}elseif(substr($rgn,0,3)<>'BGA' or substr($rgn,0,3)<>'REG' or substr($rgn,0,3)<>'Are' or substr($rgn,0,3)<>'KAL' or substr($rgn,0,3)<>'RIA'){
	array_push($rank_grwd2, array('hsl' =>  $persdbi,'est' => $rgn, 'ord' => 'D', 'urut' => $grwd2++)); }	

if($rgn==$pu){
	array_push($rank_bgte2, array('hsl' =>  $persdbib,'est' => $rgn, 'ord' => 'E', 'urut' => 0));	
}elseif(substr($rgn,0,3)=='KAL' or substr($rgn,0,3)=='RIA'){
	array_push($rank_bgta2, array('hsl' =>  $persdbib,'est' => $rgn, 'ord' => 'A', 'urut' => $bgta2++));
}elseif(substr($rgn,0,3)=='REG'){
	array_push($rank_bgtb2, array('hsl' =>  $persdbib,'est' => $rgn, 'ord' => 'B', 'urut' => $bgtb2++));
}elseif(substr($rgn,0,3)=='Are'){
	array_push($rank_bgtc2, array('hsl' =>  $persdbib,'est' => $rgn, 'ord' => 'C', 'urut' => $bgtc2++));
}elseif(substr($rgn,0,3)<>'BGA' or substr($rgn,0,3)<>'REG' or substr($rgn,0,3)<>'Are' or substr($rgn,0,3)<>'KAL' or substr($rgn,0,3)<>'RIA'){
	array_push($rank_bgtd2, array('hsl' =>  $persdbib,'est' => $rgn, 'ord' => 'D', 'urut' => $bgtd2++)); }	

} // END RESULT LIST

// --------------------------------------------- rank Growth
if(substr($pu,0,3)=='BGA'){ arsort($rank_grwe2); arsort($rank_grwa2); arsort($rank_grwb2); arsort($rank_grwc2);}
elseif(substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){ arsort($rank_grwe2); arsort($rank_grwb2); arsort($rank_grwc2); arsort($rank_grwd2); }
elseif(substr($pu,0,3)=='REG'){ arsort($rank_grwe2); arsort($rank_grwc2); arsort($rank_grwd2);}
elseif(substr($pu,0,3)=='Are'){ arsort($rank_grwe2); arsort($rank_grwd2);}
elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
arsort($rank_grwe2); arsort($rank_grwd2);}

if(substr($pu,0,3)=='BGA'){$mergegrw2 = array_merge($rank_grwe2, $rank_grwa2, $rank_grwb2, $rank_grwc2);}
elseif(substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){$mergegrw2 = array_merge($rank_grwe2, $rank_grwb2, $rank_grwc2, $rank_grwd2);}
elseif(substr($pu,0,3)=='REG'){$mergegrw2 = array_merge($rank_grwe2, $rank_grwc2, $rank_grwd2);}
elseif(substr($pu,0,3)=='Are'){$mergegrw2 = array_merge($rank_grwe2, $rank_grwd2);}
elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$mergegrw2 = array_merge($rank_grwe2, $rank_grwd2);}

$akhir_grw2 = array();
$grwa2=1;$grwb2=1;$grwc2=1;$grwd2=1;
foreach ($mergegrw2 as $key => $val) {
	if($val['ord']=='A'){
	array_push($akhir_grw2, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $grwa2++));
	}elseif($val['ord']=='B'){
	array_push($akhir_grw2, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $grwb2++));	
	}elseif($val['ord']=='C'){
	array_push($akhir_grw2, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $grwc2++));	
	}elseif($val['ord']=='D'){
	array_push($akhir_grw2, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $grwd2++));	
	}elseif($val['ord']=='E'){
	array_push($akhir_grw2, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => ''));	
	}
	
}

// --------------------------------------------- rank Budget
if(substr($pu,0,3)=='BGA'){ arsort($rank_bgte2); arsort($rank_bgta2); arsort($rank_bgtb2); arsort($rank_bgtc2);}
elseif(substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){ arsort($rank_bgte2); arsort($rank_bgtb2); arsort($rank_bgtc2); arsort($rank_bgtd2); }
elseif(substr($pu,0,3)=='REG'){ arsort($rank_bgte2); arsort($rank_bgtc2); arsort($rank_bgtd2);}
elseif(substr($pu,0,3)=='Are'){ arsort($rank_bgte2); arsort($rank_bgtd2);}
elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
arsort($rank_bgte2); arsort($rank_bgtd2);}

if(substr($pu,0,3)=='BGA'){$mergebgt2 = array_merge($rank_bgte2, $rank_bgta2, $rank_bgtb2, $rank_bgtc2);}
elseif(substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){$mergebgt2 = array_merge($rank_bgte2, $rank_bgtb2, $rank_bgtc2, $rank_bgtd2);}
elseif(substr($pu,0,3)=='REG'){$mergebgt2 = array_merge($rank_bgte2, $rank_bgtc2, $rank_bgtd2);}
elseif(substr($pu,0,3)=='Are'){$mergebgt2 = array_merge($rank_bgte2, $rank_bgtd2);}
elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$mergebgt2 = array_merge($rank_bgte2, $rank_bgtd2);}

$akhir_bgt2 = array();
$bgta2=1;$bgtb2=1;$bgtc2=1;$bgtd2=1;
foreach ($mergebgt2 as $key => $val) {
	if($val['ord']=='A'){
	array_push($akhir_bgt2, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $bgta2++));
	}elseif($val['ord']=='B'){
	array_push($akhir_bgt2, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $bgtb2++));	
	}elseif($val['ord']=='C'){
	array_push($akhir_bgt2, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $bgtc2++));	
	}elseif($val['ord']=='D'){
	array_push($akhir_bgt2, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $bgtd2++));	
	}elseif($val['ord']=='E'){
	array_push($akhir_bgt2, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => ''));	
	} }
?>
  <link rel="stylesheet" href="../css/bootstrap-multiselect.css" />
  <script src="../js/jquery.min.js"></script>
  <script src="../js/bootstrap-multiselect.js"></script>
  
<div class="breadcome-area">
<div class="container-fluid">
<div class="row">                              
<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
<ul class="breadcome-menu">                 
</ul>
</div></div></div></div>
<br>
<!-- Static Table Start -->
<div class="data-table-area mg-b-15">
<div class="container-fluid">
<div class="row">
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
<div class="sparkline13-list">
<div class="sparkline13-hd">
<div class="main-sparkline13-hd">
<h1>RANKING PRODUKSI</h1>
</div>
</div>
<div class="sparkline13-graph">
<div class="datatable-dashv1-list custom-datatable-overright">
<div class="row">
<form class="form-data" id="form-data" enctype="multipart/form-data" > 
<div class="col-lg-7">
<div class="form-group">
<div class="row form-group">
<div class="col col-md-2">
<select name="pu" id="pu" class="form-control cc-name valid" style="height:35px;cursor:pointer;text-align:left;width:150px" >
<option value="<?php echo $pu ?>"  selected><?php echo uk($pu) ?></option>
<?php if($user_name=='Administrator' or $user_name=='Admin'){
$q2 = mysqli_query($conn,"select * from db_region where em='BGA' or em='REGION' or em='ESTATE' ");}else{
$q2 = mysqli_query($conn,"select * from db_region where nama_region='$user_name' or kelompok='$user_name' or (reg='$user_name' and em<>'MILL') ");}
while ($data = mysqli_fetch_array($q2)) {	
if($pu == $data['nama_region']){ $f = 'disabled';}else{$f = '';}
echo "<option value=".$data['nama_region']." $f>".uk($data['nama_region'])."</option>";  } ?>
</select>
</div><div class="col col-md-2">
<input type="date" name="pi" id="pi" value="<?php echo $pi ?>" class="form-control cc-name valid" style="height:35px;cursor:pointer;text-align:left;width:150px"/>
</div><div class="col col-md-2">
<input type="date" name="pl2" id="pl2" value="<?php echo $pl ?>" class="form-control cc-name valid" style="height:35px;cursor:pointer;text-align:left;width:150px"/>
<input type="hidden" name="pl" id="pl" value="<?php echo $pl ?>" />
</div><div class="col col-md-2">
<input type="submit"  style="line-height:33px; width:60px" value="Pilih"></button> 
</div></div></div></div>
</form>     
</div>   
<script>
window.onload = function(){document.getElementById('pl2').disabled=true}
$(document).ready(function(){
$("#pi").change(function(){
var t = $(this).val();
thn = t.substr(0,4); bln = t.substr(5,2); tgl = t.substr(8,2)-1;
if(tgl==0){tgl='01';}else{ if(tgl<=9){tgl='0'+tgl;}else{tgl=tgl;} }
document.getElementById('pl2').disabled=false;
	$("#pl2").val(thn+'-'+bln+'-'+tgl);
	$("#pl").val(thn+'-'+bln+'-'+tgl);
	$("#pu").val(document.getElementById('pu').val())
}); });
$("#pl2").change(function(){
	var t = $(this).val();
	$("#pl").val(t);
});	
</script>                                     
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/js/jquery.js"></script>
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/media_FixedColumns/js/FixedColumns.js"></script>           
<script type="text/javascript" charset="utf-8">
$(document).ready( function () {
	var oTable = $('#example1').dataTable( {
		"sScrollY": "<?php echo $versi_table ?>",
		"bPaginate": false,
		//"sScrollX": "<?php //echo $versi_width ?>",
		//"sScrollXInner": "<?php //echo $versi_width ?>",
		"bScrollCollapse": true,
		"bFilter": false,"bSort": false,"bInfo": false } );
	new FixedColumns( oTable );
} );

$(document).ready( function () {
	var oTable = $('#example2').dataTable( {
		"sScrollY": "<?php echo $versi_table ?>",
		"bPaginate": false,
		//"sScrollX": "<?php //echo $versi_width ?>",
		//"sScrollXInner": "<?php //echo $versi_width ?>",
		"bScrollCollapse": true,
		"bFilter": false,"bSort": false,"bInfo": false } );
	new FixedColumns( oTable );
} );		
</script> 
<div class="row">
<div class="col-xl-4 col-lg-4 col-md-4 col-sm-15 col-15">
<div class="card">
<h3 class="card-header"><strong>INTERNAL</strong></h3> 
<div class="card-body">                                                                                                                
<table cellpadding="0" cellspacing="0" border="0" class="display" id="example1">
<thead class="bg-primary">
<tr class="text-white" >
<th style="vertical-align:middle;text-align:center" rowspan="3">UNIT</th>
<th style="vertical-align:middle;text-align:center" colspan="3">GROWTH (%)</th>
<th style="vertical-align:middle;text-align:center" colspan="2">ACH (%)</th>
<th style="vertical-align:middle;text-align:center" colspan="2">RANKING</th>
<tr>
<th style="vertical-align:middle;text-align:center" colspan="2"><?php echo $thn2 ?></th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Bi-BL<br><?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="2">vs BGT</th>
<th style="vertical-align:middle;text-align:center" colspan="2">sdBi</th>
<tr>

<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center;background:#666">sdBi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center;background:#666">Grw</th>
<th style="vertical-align:middle;text-align:center;background:#999">Bgt</th>
</tr>
</thead>
<tbody>
<?php if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where reg='' ");	}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and reg='' or (em='ESTATE' and kkr='$pu') order by ar "); }elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (kelompok='$pu' or (reg='$pu' and (em='REGION' or em='ESTATE') ) ) order by ar ");}elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (kelompok='$pu' and em='ESTATE') order by ar ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");	}

while ($tp = mysqli_fetch_array($rg)){  $region = $tp['nama_region']; 
if($tp['em']=='ESTATE'){$list = str_replace("Area_","AR",$tp['ar']).'-'.$region;}else{$list = $region;}

foreach ($akhir_grw1 as $key1 => $val1) {
	if($val1['est_rank'] == $region){$rank_grw1 = $val1['no_rank']; }   }
	
foreach ($akhir_bgt1 as $key2 => $val2) {
	if($val2['est_rank'] == $region){$rank_bgt1 = $val2['no_rank']; }  }
	
if(substr($region,0,3)<>'BGA' or substr($region,0,3)<>'REG' or substr($region,0,3)<>'ARE' or substr($region,0,3)<>'KAL' or substr($region,0,3)<>'RIA'){
if(strlen($region)==4){$est='LEFT(estate,4)';}else{$est = 'estate';} }else{$est='estate'; }
$vpt1 = mysqli_query($conn,"SELECT sum($ptg1) as ptg1, sum($ptg2) as ptg2 FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ".$est."='$region' and ket='Aktual' and detail='Produksi (Ton)' ");
if(mysqli_num_rows($vpt1)==0){$hi=0;$hl=0;}else{while ($hpt1 = mysqli_fetch_array($vpt1)){$hi = $hpt1['ptg1']; $hl = $hpt1['ptg2']; } }
$vpt8 = mysqli_query($conn, "SELECT sum($bl) as btiBL FROM db_produksi_budget_bulanan where tahun='$thn1' and ".$est."='$region' and ket='Budget' and detail='Produksi (Ton)' ");
if(mysqli_num_rows($vpt8)==0){$btiBL=0;}else{while ($hpt8 = mysqli_fetch_array($vpt8)){$btiBL = $hpt8['btiBL']; } }
$vpt0 = mysqli_query($conn, "SELECT sum($bl) as hbl FROM db_produksi_aktual_bulanan where tahun='$thn1' and ".$est."='$region' and ket='Aktual' and detail='Produksi (Ton)' ");
if(mysqli_num_rows($vpt0)==0){$hbl=0;}else{while ($hpt0 = mysqli_fetch_array($vpt0)){$hbl = $hpt0['hbl']; } }
$vpt2 = mysqli_query($conn, "SELECT sum($tsdhi) as atlsdhi FROM db_produksi_aktual_harian where tahun='$thn2' and periode='$bln1' and ".$est."='$region' and ket='Aktual' and detail='Produksi (Ton)' ");
$vpt3 = mysqli_query($conn, "SELECT sum($tsdhi) as atisdhi FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ".$est."='$region' and ket='Aktual' and detail='Produksi (Ton)' ");
$vpt4 = mysqli_query($conn, "SELECT sum($tsdhi) as btisdhi FROM db_produksi_budget_harian where tahun='$thn1' and periode='$bln1' and ".$est."='$region' and ket='Budget' and detail='Produksi (Ton)' ");
if(mysqli_num_rows($vpt2)==0){$atlsdhi=0;}else{while ($hpt2 = mysqli_fetch_array($vpt2)){$atlsdhi = $hpt2['atlsdhi']; } }
if(mysqli_num_rows($vpt3)==0){$atisdhi=0;}else{while ($hpt3 = mysqli_fetch_array($vpt3)){$atisdhi = $hpt3['atisdhi']; } }
if(mysqli_num_rows($vpt4)==0){$btisdhi=0;}else{while ($hpt4 = mysqli_fetch_array($vpt4)){$btisdhi = $hpt4['btisdhi']; } }
$vpt5 = mysqli_query($conn, "SELECT sum($sbl) as atlsdbl FROM db_produksi_aktual_bulanan where tahun='$thn2' and ".$est."='$region' and ket='Aktual' and detail='Produksi (Ton)' ");
$vpt6 = mysqli_query($conn, "SELECT sum($sbl) as atisdbl FROM db_produksi_aktual_bulanan where tahun='$thn1' and ".$est."='$region' and ket='Aktual' and detail='Produksi (Ton)' ");
$vpt7 = mysqli_query($conn, "SELECT sum($sbl) as btisdbl FROM db_produksi_budget_bulanan where tahun='$thn1' and ".$est."='$region' and ket='Budget' and detail='Produksi (Ton)' ");
if(mysqli_num_rows($vpt5)==0){$atlsdbl=0;}else{while ($hpt5 = mysqli_fetch_array($vpt5)){$atlsdbl = $hpt5['atlsdbl'];} }
if(mysqli_num_rows($vpt6)==0){$atisdbl=0;}else{while ($hpt6 = mysqli_fetch_array($vpt6)){$atisdbl = $hpt6['atisdbl'];} }
if(mysqli_num_rows($vpt7)==0){$btisdbl=0;}else{while ($hpt7 = mysqli_fetch_array($vpt7)){$btisdbl = $hpt7['btisdbl'];} }
$atlsdbi = $atlsdbl+$atlsdhi;
$atisdbi = $atisdbl+$atisdhi;
$btisdbi = $btisdbl+$btisdhi;

if($hi==0 or $hl==0){$kurang=''; }else{ $kurang = round(($hi-$hl),2); }
if($atlsdhi==0 or $atisdhi==0){$persdhi=''; }else{ $persdhi = round(($atisdhi/$atlsdhi)*100,2); }
if($atlsdbi==0 or $atisdbi==0){$persdbi=''; }else{ $persdbi = round(($atisdbi/$atlsdbi)*100,2); }
if($atisdhi==0 or $hbl==0){$bibl=''; }else{ $bibl = round(($atisdhi/$hbl)*100,2); }	
if($btisdhi==0 or $atisdhi==0){$persdhib=''; }else{ $persdhib = round(($atisdhi/$btisdhi)*100,2); }
if($btisdbi==0 or $atisdbi==0){$persdbib=''; }else{ $persdbib = round(($atisdbi/$btisdbi)*100,2); }
if($persdhi>0 and $persdhi<=90){$fp1 = '#FFF'; $wp1 = '#F00';}
elseif($persdhi>90 and $persdhi<=100){$fp1 = '#000'; $wp1 = '#FF0';}	
elseif($persdhi>100){$fp1 = '#000'; $wp1 = '#0F0';}else{$fp1 = '#000'; $wp1 = '';}	
if($persdbi>0 and $persdbi<=90){$fp2 = '#FFF'; $wp2 = '#F00';}
elseif($persdbi>90 and $persdbi<=100){$fp2 = '#000'; $wp2 = '#FF0';}	
elseif($persdbi>100){$fp2 = '#000'; $wp2 = '#0F0';}else{$fp2 = '#000'; $wp2 = '';}	
if($persdhib>0 and $persdhib<=90){$fp3 = '#FFF'; $wp3 = '#F00';}
elseif($persdhib>90 and $persdhib<=100){$fp3 = '#000'; $wp3 = '#FF0';}	
elseif($persdhib>100){$fp3 = '#000'; $wp3 = '#0F0';}else{$fp3 = '#000'; $wp3 = '';}	
if($persdbib>0 and $persdbib<=90){$fp4 = '#FFF'; $wp4 = '#F00';}
elseif($persdbib>90 and $persdbib<=100){$fp4 = '#000'; $wp4 = '#FF0';}	
elseif($persdbib>100){$fp4 = '#000'; $wp4 = '#0F0';}else{$fp4 = '#000'; $wp4 = '';}	
if($bibl>0 and $bibl<=90){$fp5 = '#FFF'; $wp5 = '#F00';}
elseif($bibl>90 and $bibl<=100){$fp5 = '#000'; $wp5 = '#FF0';}	
elseif($bibl>100){$fp5 = '#000'; $wp5 = '#0F0';}else{$fp5 = '#000'; $wp5 = '';}	
if($kurang<0 ){$fp0 = '#FFF'; $wp0 = '#F00';}elseif($kurang>0 ){
$fp0 = '#000'; $wp0 = '#0F0';}else{$fp0 = '#000'; $wp0 = '';}
if($region=='BGA' or $region=='RIAU' or $region=='REG7'){$bb = ''; }else{$bb='';}	
?>
<tr >
<td style="font-size:14px;vertical-align:middle;text-align:center;border-bottom:<?php echo $bb ?>"><?php echo uk($list); ?></td> 
	
<td style="font-size:14px;vertical-align:middle;text-align:right;border-bottom:<?php echo $bb ?>;
background:<?php echo $wp1 ?>;color:<?php echo $fp1 ?>"><?php echo number_format(round($persdhi,0),0,",",".") ?></td>
<td style="font-size:14px;vertical-align:middle;text-align:right;border-bottom:<?php echo $bb ?>;
background:<?php echo $wp2 ?>;color:<?php echo $fp2 ?>"><?php echo number_format(round($persdbi,0),0,",",".") ?></td>
<td style="font-size:14px;vertical-align:middle;text-align:right;border-bottom:<?php echo $bb ?>;
background:<?php echo $wp5 ?>;color:<?php echo $fp5 ?>"><?php echo number_format(round($bibl,0),0,",",".") ?></td>
<td style="font-size:14px;vertical-align:middle;text-align:right;border-bottom:<?php echo $bb ?>;
background:<?php echo $wp3 ?>;color:<?php echo $fp3 ?>"><?php echo number_format(round($persdhib,0),0,",",".") ?></td>
<td style="font-size:14px;vertical-align:middle;text-align:right;border-bottom:<?php echo $bb ?>;
background:<?php echo $wp4 ?>;color:<?php echo $fp4 ?>"><?php echo number_format(round($persdbib,0),0,",",".") ?></td>
<td style="font-size:14px;vertical-align:middle;text-align:center;border-bottom:<?php echo $bb ?>;
background:<?php if($rank_grw1>0 and $rank_grw1<=3){echo '#3FF';} ?>"><?php echo $rank_grw1 ?></td>
<td style="font-size:14px;vertical-align:middle;text-align:center;border-bottom:<?php echo $bb ?>;
background:<?php if($rank_bgt1>0 and $rank_bgt1<=3){echo '#3FF';} ?>"><?php echo $rank_bgt1 ?></td>
 </tr>
 <?php } ?>
 </tbody>
</table>
</div></div></div>

<div class="col-xl-4 col-lg-4 col-md-4 col-sm-15 col-15">
<div class="card">
<h3 class="card-header"><strong>EKSTERNAL</strong></h3> 
<div class="card-body"> 

<table cellpadding="0" cellspacing="0" border="0" class="display" id="example2">
<thead class="bg-primary">
<tr class="text-white" >
<th style="vertical-align:middle;text-align:center" rowspan="3">UNIT</th>
<th style="vertical-align:middle;text-align:center" colspan="3">GROWTH (%)</th>
<th style="vertical-align:middle;text-align:center" colspan="2">ACH (%)</th>
<th style="vertical-align:middle;text-align:center" colspan="2">RANKING</th>
<tr>
<th style="vertical-align:middle;text-align:center" colspan="2"><?php echo $thn2 ?></th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Bi-BL<br><?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="2">vs BGT</th>
<th style="vertical-align:middle;text-align:center" colspan="2">sdBi</th>
<tr>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>

<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>


<th style="vertical-align:middle;text-align:center;background:#666">Grw</th>
<th style="vertical-align:middle;text-align:center;background:#999">Bgt</th>
</tr>
</thead>
<tbody>
<?php								
if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where em='MILL' or id='1' or id='2' or id='3' or id='4' order by ar ");	}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (em='BGA' or em='REGION' or em='MILL') order by ar "); }elseif(substr($pu,0,4)=='Area'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (kelompok='$pu' and em='MILL') order by ar "); }else{
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (kelompok='$pu' or reg='$pu' and em='MILL') order by ar ");	}
while ($tp = mysqli_fetch_array($rg)){ $region = $tp['nama_region'];

foreach ($akhir_grw2 as $key1 => $val1) {
	if($val1['est_rank'] == $region){$rank_grw2 = $val1['no_rank']; }   }
	
foreach ($akhir_bgt2 as $key2 => $val2) {
	if($val2['est_rank'] == $region){$rank_bgt2 = $val2['no_rank']; }  }
		
$vpt1 = mysqli_query($conn, "SELECT sum($ptg1) as ptg1, sum($ptg2) as ptg2 FROM db_mill where periode='$bln1' and mill='$region' and ket='Aktual' and detail='TBS EKSTERNAL' ");
while ($hpt1 = mysqli_fetch_array($vpt1)){$hi = $hpt1['ptg1']; $hl = $hpt1['ptg2']; }
$vpt0 = mysqli_query($conn, "SELECT sum(total) as bl FROM db_mill where periode='$bln2' and mill='$region' and ket='Aktual' and detail='TBS EKSTERNAL' ");
while ($hpt0 = mysqli_fetch_array($vpt0)){$bl = $hpt0['bl']; }
$vpt2 = mysqli_query($conn, "SELECT sum($tsdhi) as atlsdhi FROM db_mill_tl where periode='$bln1' and mill='$region' and ket='Aktual' and detail='TBS EKSTERNAL' ");
$vpt3 = mysqli_query($conn, "SELECT sum($tsdhi) as atisdhi FROM db_mill where periode='$bln1' and mill='$region' and ket='Aktual' and detail='TBS EKSTERNAL' ");
$vpt4 = mysqli_query($conn, "SELECT sum($tsdhi) as btisdhi FROM db_mill where periode='$bln1' and mill='$region' and ket='Budget' and detail='TBS EKSTERNAL' ");
while ($hpt2 = mysqli_fetch_array($vpt2)){$atlsdhi = $hpt2['atlsdhi']; }
while ($hpt3 = mysqli_fetch_array($vpt3)){$atisdhi = $hpt3['atisdhi']; }
while ($hpt4 = mysqli_fetch_array($vpt4)){$btisdhi = $hpt4['btisdhi']; }
$vpt5 = mysqli_query($conn, "SELECT sum(total) as atlsdbl FROM db_mill_tl where periode<='$bln2' and mill='$region' and ket='Aktual' and detail='TBS EKSTERNAL' ");
$vpt6 = mysqli_query($conn, "SELECT sum(total) as atisdbl FROM db_mill where periode<='$bln2' and mill='$region' and ket='Aktual' and detail='TBS EKSTERNAL' ");
$vpt7 = mysqli_query($conn, "SELECT sum(total) as btisdbl FROM db_mill where periode<='$bln2' and mill='$region' and ket='Budget' and detail='TBS EKSTERNAL' ");
while ($hpt5 = mysqli_fetch_array($vpt5)){$atlsdbl = $hpt5['atlsdbl'];}
while ($hpt6 = mysqli_fetch_array($vpt6)){$atisdbl = $hpt6['atisdbl'];}
while ($hpt7 = mysqli_fetch_array($vpt7)){$btisdbl = $hpt7['btisdbl'];}
$atlsdbi = $atlsdbl+$atlsdhi;
$atisdbi = $atisdbl+$atisdhi;
$btisdbi = $btisdbl+$btisdhi;

if($hi==0 or $hl==0){$kurang=''; }else{ $kurang = round(($hi-$hl),2); }
if($atlsdhi==0 or $atisdhi==0){$persdhi=''; }else{ $persdhi = round(($atisdhi/$atlsdhi)*100,2); }
if($atlsdbi==0 or $atisdbi==0){$persdbi=''; }else{ $persdbi = round(($atisdbi/$atlsdbi)*100,2); }
if($atisdhi==0 or $bl==0){$bibl=''; }else{ $bibl = round(($atisdhi/$bl)*100,2); }	
if($btisdhi==0 or $atisdhi==0){$persdhib=''; }else{ $persdhib = round(($atisdhi/$btisdhi)*100,2); }
if($btisdbi==0 or $atisdbi==0){$persdbib=''; }else{ $persdbib = round(($atisdbi/$btisdbi)*100,2); }
if($persdhi>0 and $persdhi<=90){$fp1 = '#FFF'; $wp1 = '#F00';}
elseif($persdhi>90 and $persdhi<=100){$fp1 = '#000'; $wp1 = '#FF0';}	
elseif($persdhi>100){$fp1 = '#000'; $wp1 = '#0F0';}else{$fp1 = '#FFF'; $wp1 = '';}	
if($persdbi>0 and $persdbi<=90){$fp2 = '#FFF'; $wp2 = '#F00';}
elseif($persdbi>90 and $persdbi<=100){$fp2 = '#000'; $wp2 = '#FF0';}	
elseif($persdbi>100){$fp2 = '#000'; $wp2 = '#0F0';}else{$fp2 = '#FFF'; $wp2 = '';}	
if($persdhib>0 and $persdhib<=90){$fp3 = '#FFF'; $wp3 = '#F00';}
elseif($persdhib>90 and $persdhib<=100){$fp3 = '#000'; $wp3 = '#FF0';}	
elseif($persdhib>100){$fp3 = '#000'; $wp3 = '#0F0';}else{$fp3 = '#FFF'; $wp3 = '';}	
if($persdbib>0 and $persdbib<=90){$fp4 = '#FFF'; $wp4 = '#F00';}
elseif($persdbib>90 and $persdbib<=100){$fp4 = '#000'; $wp4 = '#FF0';}	
elseif($persdbib>100){$fp4 = '#000'; $wp4 = '#0F0';}else{$fp4 = '#FFF'; $wp4 = '';}	
if($bibl>0 and $bibl<=90){$fp5 = '#FFF'; $wp5 = '#F00';}
elseif($bibl>90 and $bibl<=100){$fp5 = '#000'; $wp5 = '#FF0';}	
elseif($bibl>100){$fp5 = '#000'; $wp5 = '#0F0';}else{$fp5 = '#FFF'; $wp5 = '';}	
if($kurang<0 ){$fp0 = '#FFF'; $wp0 = '#F00';}elseif($kurang>0 ){
$fp0 = '#000'; $wp0 = '#0F0';}else{$fp0 = '#FFF'; $wp0 = '';}

	
if($region=='BGA' or $region=='RIAU' or $region=='REG7'){$bb = ''; }else{$bb='';}	
?>
<tr >
<td style="font-size:14px;vertical-align:middle;text-align:center;width:150;border-bottom:<?php echo $bb ?>"><?php echo uk($region); ?></td> 
	
<td style="font-size:14px;vertical-align:middle;text-align:right;width:30;border-bottom:<?php echo $bb ?>;
background:<?php echo $wp1 ?>;color:<?php echo $fp1 ?>"><?php echo number_format(round($persdhi,0),0,",",".") ?></td>
<td style="font-size:14px;vertical-align:middle;text-align:right;width:30;border-bottom:<?php echo $bb ?>;
background:<?php echo $wp2 ?>;color:<?php echo $fp2 ?>"><?php echo number_format(round($persdbi,0),0,",",".") ?></td>
<td style="font-size:14px;vertical-align:middle;text-align:right;width:30;border-bottom:<?php echo $bb ?>;
background:<?php echo $wp5 ?>;color:<?php echo $fp5 ?>"><?php echo number_format(round($bibl,0),0,",",".") ?></td>
<td style="font-size:14px;vertical-align:middle;text-align:right;width:30;border-bottom:<?php echo $bb ?>;
background:<?php echo $wp3 ?>;color:<?php echo $fp3 ?>"><?php echo number_format(round($persdhib,0),0,",",".") ?></td>
<td style="font-size:14px;vertical-align:middle;text-align:right;width:30;border-bottom:<?php echo $bb ?>;
background:<?php echo $wp4 ?>;color:<?php echo $fp4 ?>"><?php echo number_format(round($persdbib,0),0,",",".") ?></td>
<td style="font-size:14px;vertical-align:middle;text-align:center;border-bottom:<?php echo $bb ?>;
background:<?php if($rank_grw2>0 and $rank_grw2<=3){echo '#3FF';} ?>"><?php echo $rank_grw2 ?></td>
<td style="font-size:14px;vertical-align:middle;text-align:center;border-bottom:<?php echo $bb ?>;
background:<?php if($rank_bgt2>0 and $rank_bgt2<=3){echo '#3FF';} ?>"><?php echo $rank_bgt2 ?></td>
 </tr>
 <?php } ?>
 </tbody>
</table>

</div></div></div>
</div>
<script type="text/javascript">
//---------------------------------------------
$(document).ready(function(){
$("#Simpan").click(function(){
$.ajax({
	method: 'GET',
	url: 'tbl_prod_int'//,data: {n : pu , type:'pilih'}, success: function(data){ alert(pu); }
}); }); });
</script>
