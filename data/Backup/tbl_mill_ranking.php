<?php  include 'index.php';  include 'fungsi.php'; //include 'footer.php'; include 'conn.php';
$time_sekarang = time();	     
if($_GET['pu']==''){$pu = 'BGA';}else{$pu = $_GET['pu'];}
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='MILL')  ");	
if(mysqli_num_rows($pu0)==0){if($user_name=='administrator' or $user_name=='admin'){$pu = 'BGA';}else{$pu=$user_name;} }else{$pu = $pu;}
if($_GET['pi']==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $_GET['pi'];}
if($_GET['pl']==''){$pl = date("Y-m-d",strtotime("-2 days",$time_sekarang));}else{$pl = $_GET['pl'];}
if($pi==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $pi;}
if($pl==''){$pl = date("Y-m-d",strtotime("-2 days",$time_sekarang));}else{$pl = $pl;}
$w0 = substr($pi,8,2);
$w1 = substr($pl,8,2);
$xb0 = substr($pi,5,2); $xb1 = substr($pl,5,2);
$thn1 = substr($pi,0,4); $thn2 = substr($pl,0,4);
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

if($bln1=='1'){$sbl = ''; $sbh = '';  $bg1='h1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5';
}elseif($bln1=='2'){$sbl = 'b1'; $sbh = 'h1'; $bg1='b1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5';
}elseif($bln1=='3'){$sbl = 'b1+b2'; $sbh = 'h1+h2'; $bg1='b1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5';
}elseif($bln1=='4'){$sbl = 'b1+b2+b3'; $sbh = 'h1+h2+h3'; $bg1='b1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5';
}elseif($bln1=='5'){$sbl = 'b1+b2+b3+b4'; $sbh = 'h1+h2+h3+h4'; $bg1='b1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5';
}elseif($bln1=='6'){$sbl = 'b1+b2+b3+b4+b5'; $sbh = 'h1+h2+h3+h4+h5'; $bg1='b1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5';
}elseif($bln1=='7'){$sbl = 'b1+b2+b3+b4+b5+b6'; $sbh = 'h1+h2+h3+h4+h5+h6'; $bg1='b2';$bg2='b3';$bg3='b4';$bg4='b5';$bg5='b6';
}elseif($bln1=='8'){$sbl = 'b1+b2+b3+b4+b5+b6+b7'; $sbh = 'h1+h2+h3+h4+h5+h6+h7'; $bg1='b3';$bg2='b4';$bg3='b5';$bg4='b6';$bg5='b7';
}elseif($bln1=='9'){$sbl = 'b1+b2+b3+b4+b5+b6+b7+b8'; $sbh = 'h1+h2+h3+h4+h5+h6+h7+h8'; $bg1='b4';$bg2='b5';$bg3='b6';$bg4='b7';$bg5='b8';
}elseif($bln1=='10'){$sbl = 'b1+b2+b3+b4+b5+b6+b7+b8+b9'; $sbh = 'h1+h2+h3+h4+h5+h6+h7+h8+h9'; $bg1='b5';$bg2='b6';$bg3='b7';$bg4='b8';$bg5='b9';
}elseif($bln1=='11'){$sbl = 'b1+b2+b3+b4+b5+b6+b7+b8+b9+b10'; $sbh = 'h1+h2+h3+h4+h5+h6+h7+h8+h9+h10'; $bg1='b6';$bg2='b7';$bg3='b8';$bg4='b9';$bg5='b10';
}elseif($bln1=='12'){$sbl = 'b1+b2+b3+b4+b5+b6+b7+b8+b9+b10+b11'; $sbh = 'h1+h2+h3+h4+h5+h6+h7+h8+h9+h10+h11'; $bg1='b7';$bg2='b8';$bg3='b9';$bg4='b10';$bg5='b11';} 

$rank_hia = array(); $rank_hib = array(); $rank_hic = array(); $rank_hid = array(); $rank_hie = array();
$hia=1;$hib=1;$hic=1;$hid=1;
$rank_sha = array(); $rank_shb = array(); $rank_shc = array(); $rank_shd = array(); $rank_she = array();
$sha=1;$shb=1;$shc=1;$shd=1;
$rank_sba = array(); $rank_sbb = array(); $rank_sbc = array(); $rank_sbd = array(); $rank_sbe = array();
$sba=1;$sbb=1;$sbc=1;$sbd=1;
if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where em='MILL' ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and  em='MILL' "); 
}elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where reg='$pu' AND em='MILL' ");
}elseif(substr($pu,0,4)=='Area'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where kelompok='$pu' and em='MILL' "); }
while ($tp = mysqli_fetch_array($rg)){ $rgn = $tp['nama_region'];
//-----------------------------------------------------------------
$vcp0 = mysqli_query($conn, "SELECT sum(total) as cpotibl FROM db_mill where periode='$bln2' and mill='$region' and ket='Aktual' and detail='CPO' ");
$vto0 = mysqli_query($conn, "SELECT sum(total) as tbotibl FROM db_mill where periode='$bln2' and mill='$region' and ket='Aktual' and detail='TBS OLAH' ");
while ($hpt0 = mysqli_fetch_array($vcp0)){$cpobl = $hpt0['cpotibl']; }
while ($hto0 = mysqli_fetch_array($vto0)){$tbobl = $hto0['tbotibl']; }
if($cpobl == 0 or $tbobl == 0){ $bl = 0; }else{ $bl = round(($cpobl/$tbobl)*100,2); }

$vcp1 = mysqli_query($conn, "SELECT sum($ptg1) as cptg1,sum($ptg2) as cptg2 FROM db_mill where periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO' ");
$vto1 = mysqli_query($conn, "SELECT sum($ptg1) as optg1,sum($ptg2) as optg2 FROM db_mill where periode='$bln1' and mill='$region' and ket='Aktual' and detail='TBS OLAH' ");
while ($hcp1 = mysqli_fetch_array($vcp1)){$cphi = $hcp1['cptg1']; $cphl = $hcp1['cptg2']; }
while ($hto1 = mysqli_fetch_array($vto1)){$tohi = $hto1['optg1']; $tohl = $hto1['optg2']; }
if($cphi == 0 or $tohi == 0){ $hi = 0; }else{ $oerhi = round(($cphi/$tohi)*100,2); }
if($cphl == 0 or $tohl == 0){ $hl = 0; }else{ $oerhl = round(($cphl/$tohl)*100,2); }

$vcp2 = mysqli_query($conn, "SELECT sum($tsdhi) as cpotlsdhi FROM db_mill_tl where periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO' ");
$vto2 = mysqli_query($conn, "SELECT sum($tsdhi) as tbotlsdhi FROM db_mill_tl where periode='$bln1' and mill='$region' and ket='Aktual' and detail='TBS OLAH' ");
$vcp3 = mysqli_query($conn, "SELECT sum($tsdhi) as cpotisdhi FROM db_mill where periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO' ");
$vto3 = mysqli_query($conn, "SELECT sum($tsdhi) as tbotisdhi FROM db_mill where periode='$bln1' and mill='$region' and ket='Aktual' and detail='TBS OLAH' ");
$vcp0 = mysqli_query($conn, "SELECT tgl1 as bcpo FROM db_mill where periode='1' and mill='$region' and ket='Budget' and detail='OER %' ");
while ($hcp2 = mysqli_fetch_array($vcp2)){$cptlsdhi = $hcp2['cpotlsdhi']; }
while ($hto2 = mysqli_fetch_array($vto2)){$totlsdhi = $hto2['tbotlsdhi']; }
while ($hcp3 = mysqli_fetch_array($vcp3)){$cptisdhi = $hcp3['cpotisdhi']; }
while ($hto3 = mysqli_fetch_array($vto3)){$totisdhi = $hto3['tbotisdhi']; }
while ($hcp0 = mysqli_fetch_array($vcp0)){$bcptisdhi = $hcp0['bcpo']; }
if($cptlsdhi == 0 or $totlsdhi == 0){ $atlsdhi = 0; }else{ $atlsdhi = round(($cptlsdhi/$totlsdhi)*100,2); }
if($cptisdhi == 0 or $totisdhi == 0){ $atisdhi = 0; }else{ $atisdhi = round(($cptisdhi/$totisdhi)*100,2); }
if(mysqli_num_rows($vcp0) == 0){ $btisdhi = 0; }else{ $btisdhi = round($bcptisdhi,2); }

$vcp4 = mysqli_query($conn, "SELECT sum(total) as cpotlsdbl FROM db_mill_tl where periode<='$bln2' and mill='$region' and ket='Aktual' and detail='CPO' ");
$vto4 = mysqli_query($conn, "SELECT sum(total) as tbotlsdbl FROM db_mill_tl where periode<='$bln2' and mill='$region' and ket='Aktual' and detail='TBS OLAH' ");
$vcp5 = mysqli_query($conn, "SELECT sum(total) as cpotisdbl FROM db_mill where periode<='$bln2' and mill='$region' and ket='Aktual' and detail='CPO' ");
$vto5 = mysqli_query($conn, "SELECT sum(total) as tbotisdbl FROM db_mill where periode<='$bln2' and mill='$region' and ket='Aktual' and detail='TBS OLAH' ");
while ($hcp4 = mysqli_fetch_array($vcp4)){$cpotlsdbl = $hcp4['cpotlsdbl']; } 
while ($hto4 = mysqli_fetch_array($vto4)){$tbotlsdbl = $hto4['tbotlsdbl']; } 
while ($hcp5 = mysqli_fetch_array($vcp5)){$cpotisdbl = $hcp5['cpotisdbl']; } 
while ($hto5 = mysqli_fetch_array($vto5)){$tbotisdbl = $hto5['tbotisdbl']; } 
if($cpotlsdbl == 0 or $tbotlsdbl == 0){ $atlsdbl = 0; }else{ $atlsdbl = round(($cpotlsdbl/$tbotlsdbl)*100,2); }
if($cpotisdbl == 0 or $tbotisdbl == 0){ $atisdbl = 0; }else{ $atisdbl = round(($cpotisdbl/$tbotisdbl)*100,2); }
$btisdbl = $btisdhi; 
if(($cpotlsdbl+$cptlsdhi)==0 or ($tbotlsdbl+$totlsdhi)==0){$atlsdbi =0;}else{$atlsdbi = round((($cpotlsdbl+$cptlsdhi)/($tbotlsdbl+$totlsdhi))*100,2);}
if(($cpotisdbl+$cptisdhi)==0 or ($tbotisdbl+$totisdhi)==0){$atisdbi =0;}else{$atisdbi = round((($cpotisdbl+$cptisdhi)/($tbotisdbl+$totisdhi))*100,2);}
$btisdbi = $btisdhi;//round((($bcpotisdbl+$bcptisdhi)/($btbotisdbl+$btotisdhi))*100,2);

if($hi>0){
if($rgn==$pu){
	array_push($rank_hie, array('hsl' =>  $hi,'est' => $rgn, 'ord' => 'E', 'urut' => 0));	
}elseif(substr($rgn,0,3)=='KAL' or substr($rgn,0,3)=='RIA' and $hi>0){
	array_push($rank_hia, array('hsl' =>  $hi,'est' => $rgn, 'ord' => 'A', 'urut' => $hia++));
}elseif(substr($rgn,0,3)=='REG'){
	array_push($rank_hib, array('hsl' =>  $hi,'est' => $rgn, 'ord' => 'B', 'urut' => $hib++));
}elseif(substr($rgn,0,3)=='Are'){
	array_push($rank_hic, array('hsl' =>  $hi,'est' => $rgn, 'ord' => 'C', 'urut' => $hic++));
}elseif(substr($rgn,0,3)<>'BGA' or substr($rgn,0,3)<>'REG' or substr($rgn,0,3)<>'Are' or substr($rgn,0,3)<>'KAL' or substr($rgn,0,3)<>'RIA'){
	array_push($rank_hid, array('hsl' =>  $hi,'est' => $rgn, 'ord' => 'D', 'urut' => $hid++)); }	}

if($shi>0){
if($rgn==$pu){
	array_push($rank_she, array('hsl' =>  $shi,'est' => $rgn, 'ord' => 'E', 'urut' => 0));	
}elseif(substr($rgn,0,3)=='KAL' or substr($rgn,0,3)=='RIA'){
	array_push($rank_sha, array('hsl' =>  $shi,'est' => $rgn, 'ord' => 'A', 'urut' => $sha++));
}elseif(substr($rgn,0,3)=='REG'){
	array_push($rank_shb, array('hsl' =>  $shi,'est' => $rgn, 'ord' => 'B', 'urut' => $shb++));
}elseif(substr($rgn,0,3)=='Are'){
	array_push($rank_shc, array('hsl' =>  $shi,'est' => $rgn, 'ord' => 'C', 'urut' => $shc++));
}elseif(substr($rgn,0,3)<>'BGA' or substr($rgn,0,3)<>'REG' or substr($rgn,0,3)<>'Are' or substr($rgn,0,3)<>'KAL' or substr($rgn,0,3)<>'RIA'){
	array_push($rank_shd, array('hsl' =>  $shi,'est' => $rgn, 'ord' => 'D', 'urut' => $shd++)); }	}

if($sbi>0){
if($rgn==$pu){
	array_push($rank_sbe, array('hsl' =>  $sbi,'est' => $rgn, 'ord' => 'E', 'urut' => 0));	
}elseif(substr($rgn,0,3)=='KAL' or substr($rgn,0,3)=='RIA'){
	array_push($rank_sba, array('hsl' =>  $sbi,'est' => $rgn, 'ord' => 'A', 'urut' => $sba++));
}elseif(substr($rgn,0,3)=='REG'){
	array_push($rank_sbb, array('hsl' =>  $sbi,'est' => $rgn, 'ord' => 'B', 'urut' => $sbb++));
}elseif(substr($rgn,0,3)=='Are'){
	array_push($rank_sbc, array('hsl' =>  $sbi,'est' => $rgn, 'ord' => 'C', 'urut' => $sbc++));
}elseif(substr($rgn,0,3)<>'BGA' or substr($rgn,0,3)<>'REG' or substr($rgn,0,3)<>'Are' or substr($rgn,0,3)<>'KAL' or substr($rgn,0,3)<>'RIA'){
	array_push($rank_sbd, array('hsl' =>  $sbi,'est' => $rgn, 'ord' => 'D', 'urut' => $sbd++)); }	}	

} // END RESULT LIST

// --------------------------------------------- rank HI
if(substr($pu,0,3)=='BGA'){ arsort($rank_hie); arsort($rank_hia); arsort($rank_hib); arsort($rank_hic);}
elseif(substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){ arsort($rank_hie); arsort($rank_hib); arsort($rank_hic); arsort($rank_hid); }
elseif(substr($pu,0,3)=='REG'){ arsort($rank_hie); arsort($rank_hic); arsort($rank_hid);}
elseif(substr($pu,0,3)=='Are'){ arsort($rank_hie); arsort($rank_hid);}
elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
arsort($rank_hie); arsort($rank_hid);}

if(substr($pu,0,3)=='BGA'){$mergehi = array_merge($rank_hie, $rank_hia, $rank_hib, $rank_hic);}
elseif(substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){$mergehi = array_merge($rank_hie, $rank_hib, $rank_hic, $rank_hid);}
elseif(substr($pu,0,3)=='REG'){$mergehi = array_merge($rank_hie, $rank_hic, $rank_hid);}
elseif(substr($pu,0,3)=='Are'){$mergehi = array_merge($rank_hie, $rank_hid);}
elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$mergehi = array_merge($rank_hie, $rank_hid);}

$akhir_hi = array();
$hia=1;$hib=1;$hic=1;$hid=1;
foreach ($mergehi as $key => $val) {
	if($val['ord']=='A'){
	array_push($akhir_hi, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $hia++));
	}elseif($val['ord']=='B'){
	array_push($akhir_hi, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $hib++));	
	}elseif($val['ord']=='C'){
	array_push($akhir_hi, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $hic++));	
	}elseif($val['ord']=='D'){
	array_push($akhir_hi, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $hid++));	
	}elseif($val['ord']=='E'){
	array_push($akhir_hi, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => ''));	} }

if(substr($pu,0,3)=='BGA'){ sort($rank_hie); sort($rank_hia); sort($rank_hib); sort($rank_hic);}
elseif(substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){ sort($rank_hie); sort($rank_hib); sort($rank_hic); sort($rank_hid); }
elseif(substr($pu,0,3)=='REG'){ sort($rank_hie); sort($rank_hic); sort($rank_hid);}
elseif(substr($pu,0,3)=='Are'){ sort($rank_hie); sort($rank_hid);}
elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
sort($rank_hie); sort($rank_hid);}
if(substr($pu,0,3)=='BGA'){$mergehid = array_merge($rank_hie, $rank_hia, $rank_hib, $rank_hic);}
elseif(substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){$mergehid = array_merge($rank_hie, $rank_hib, $rank_hic, $rank_hid);}
elseif(substr($pu,0,3)=='REG'){$mergehid = array_merge($rank_hie, $rank_hic, $rank_hid);}
elseif(substr($pu,0,3)=='Are'){$mergehid = array_merge($rank_hie, $rank_hid);}
elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$mergehid = array_merge($rank_hie, $rank_hid);}
$akhir_hid = array();
$hiad=1;$hibd=1;$hicd=1;$hidd=1;
foreach ($mergehid as $key => $val) {
	if($val['ord']=='A'){
	array_push($akhir_hid, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $hiad++));
	}elseif($val['ord']=='B'){
	array_push($akhir_hid, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $hibd++));	
	}elseif($val['ord']=='C'){
	array_push($akhir_hid, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $hicd++));	
	}elseif($val['ord']=='D'){
	array_push($akhir_hid, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $hidd++));	
	}elseif($val['ord']=='E'){
	array_push($akhir_hid, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => ''));	} }
// --------------------------------------------- rank SDHI
if(substr($pu,0,3)=='BGA'){ arsort($rank_she); arsort($rank_sha); arsort($rank_shb); arsort($rank_shc);}
elseif(substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){ arsort($rank_she); arsort($rank_shb); arsort($rank_shc); arsort($rank_shd); }
elseif(substr($pu,0,3)=='REG'){ arsort($rank_she); arsort($rank_shc); arsort($rank_shd);}
elseif(substr($pu,0,3)=='Are'){ arsort($rank_she); arsort($rank_shd);}
elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
arsort($rank_she); arsort($rank_shd);}

if(substr($pu,0,3)=='BGA'){$mergesh = array_merge($rank_she, $rank_sha, $rank_shb, $rank_shc);}
elseif(substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){$mergesh = array_merge($rank_she, $rank_shb, $rank_shc, $rank_shd);}
elseif(substr($pu,0,3)=='REG'){$mergesh = array_merge($rank_she, $rank_shc, $rank_shd);}
elseif(substr($pu,0,3)=='Are'){$mergesh = array_merge($rank_she, $rank_shd);}
elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$mergesh = array_merge($rank_she, $rank_shd);}

$akhir_sh = array();
$sha=1;$shb=1;$shc=1;$shd=1;
foreach ($mergesh as $key => $val) {
	if($val['ord']=='A'){
	array_push($akhir_sh, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $sha++));
	}elseif($val['ord']=='B'){
	array_push($akhir_sh, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $shb++));	
	}elseif($val['ord']=='C'){
	array_push($akhir_sh, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $shc++));	
	}elseif($val['ord']=='D'){
	array_push($akhir_sh, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $shd++));	
	}elseif($val['ord']=='E'){
	array_push($akhir_sh, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => ''));	} }
	
if(substr($pu,0,3)=='BGA'){ sort($rank_she); sort($rank_sha); sort($rank_shb); sort($rank_shc);}
elseif(substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){ sort($rank_she); sort($rank_shb); sort($rank_shc); sort($rank_shd); }
elseif(substr($pu,0,3)=='REG'){ sort($rank_she); sort($rank_shc); sort($rank_shd);}
elseif(substr($pu,0,3)=='Are'){ sort($rank_she); sort($rank_shd);}
elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
sort($rank_she); sort($rank_shd);}
if(substr($pu,0,3)=='BGA'){$mergeshd = array_merge($rank_she, $rank_sha, $rank_shb, $rank_shc);}
elseif(substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){$mergeshd = array_merge($rank_she, $rank_shb, $rank_shc, $rank_shd);}
elseif(substr($pu,0,3)=='REG'){$mergeshd = array_merge($rank_she, $rank_shc, $rank_shd);}
elseif(substr($pu,0,3)=='Are'){$mergeshd = array_merge($rank_she, $rank_shd);}
elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$mergeshd = array_merge($rank_she, $rank_shd);}
$akhir_shd = array();
$shad=1;$shbd=1;$shcd=1;$shdd=1;
foreach ($mergeshd as $key => $val) {
	if($val['ord']=='A'){
	array_push($akhir_shd, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $shad++));
	}elseif($val['ord']=='B'){
	array_push($akhir_shd, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $shbd++));	
	}elseif($val['ord']=='C'){
	array_push($akhir_shd, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $shcd++));	
	}elseif($val['ord']=='D'){
	array_push($akhir_shd, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $shdd++));	
	}elseif($val['ord']=='E'){
	array_push($akhir_shd, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => ''));	} }	
// --------------------------------------------- rank SDBI
if(substr($pu,0,3)=='BGA'){ arsort($rank_sbe); arsort($rank_sba); arsort($rank_sbb); arsort($rank_sbc);}
elseif(substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){ arsort($rank_sbe); arsort($rank_sbb); arsort($rank_sbc); arsort($rank_sbd); }
elseif(substr($pu,0,3)=='REG'){ arsort($rank_sbe); arsort($rank_sbc); arsort($rank_sbd);}
elseif(substr($pu,0,3)=='Are'){ arsort($rank_sbe); arsort($rank_sbd);}
elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
arsort($rank_sbe); arsort($rank_sbd);}

if(substr($pu,0,3)=='BGA'){$mergesb = array_merge($rank_sbe, $rank_sba, $rank_sbb, $rank_sbc);}
elseif(substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){$mergesb = array_merge($rank_sbe, $rank_sbb, $rank_sbc, $rank_sbd);}
elseif(substr($pu,0,3)=='REG'){$mergesb = array_merge($rank_sbe, $rank_sbc, $rank_sbd);}
elseif(substr($pu,0,3)=='Are'){$mergesb = array_merge($rank_sbe, $rank_sbd);}
elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$mergesb = array_merge($rank_sbe, $rank_sbd);}

$akhir_sb = array();
$sba=1;$sbb=1;$sbc=1;$sbd=1;
foreach ($mergesb as $key => $val) {
	if($val['ord']=='A'){
	array_push($akhir_sb, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $sba++));
	}elseif($val['ord']=='B'){
	array_push($akhir_sb, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $sbb++));	
	}elseif($val['ord']=='C'){
	array_push($akhir_sb, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $sbc++));	
	}elseif($val['ord']=='D'){
	array_push($akhir_sb, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $sbd++));	
	}elseif($val['ord']=='E'){
	array_push($akhir_sb, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => ''));	} }
	
	
if(substr($pu,0,3)=='BGA'){ sort($rank_sbe); sort($rank_sba); sort($rank_sbb); sort($rank_sbc);}
elseif(substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){ sort($rank_sbe); sort($rank_sbb); sort($rank_sbc); sort($rank_sbd); }
elseif(substr($pu,0,3)=='REG'){ sort($rank_sbe); sort($rank_sbc); sort($rank_sbd);}
elseif(substr($pu,0,3)=='Are'){ sort($rank_sbe); sort($rank_sbd);}
elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
sort($rank_sbe); sort($rank_sbd);}
if(substr($pu,0,3)=='BGA'){$mergesbd = array_merge($rank_sbe, $rank_sba, $rank_sbb, $rank_sbc);}
elseif(substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){$mergesbd = array_merge($rank_sbe, $rank_sbb, $rank_sbc, $rank_sbd);}
elseif(substr($pu,0,3)=='REG'){$mergesbd = array_merge($rank_sbe, $rank_sbc, $rank_sbd);}
elseif(substr($pu,0,3)=='Are'){$mergesbd = array_merge($rank_sbe, $rank_sbd);}
elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$mergesbd = array_merge($rank_sbe, $rank_sbd);}

$akhir_sbd = array();
$sbad=1;$sbbd=1;$sbcd=1;$sbdd=1;
foreach ($mergesbd as $key => $val) {
	if($val['ord']=='A'){
	array_push($akhir_sbd, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $sbad++));
	}elseif($val['ord']=='B'){
	array_push($akhir_sbd, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $sbbd++));	
	}elseif($val['ord']=='C'){
	array_push($akhir_sbd, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $sbcd++));	
	}elseif($val['ord']=='D'){
	array_push($akhir_sbd, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => $sbdd++));	
	}elseif($val['ord']=='E'){
	array_push($akhir_sbd, array('est_rank' =>  $val['est'],'hsl_rank' => $val['hsl'],'no_urut' => $val['urut'],'no_rank' => ''));	} }	
?>
<main id="main" class="main">
<div class="pagetitle">
<h1>MILL | PERFORMANCE</h1>
<nav><ol class="breadcrumb">

</ol></nav></div><!-- End Page Title -->

<div class="row"><div class="col-lg-12">
              <!-- Browser Default Validation -->
              <form class="row g-2" id="form-data" enctype="multipart/form-data" >

                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Unit  </span>
            <select name="pu" id="pu" class="form-control" aria-describedby="inputGroupPrepend2">
			<option value="<?php echo $pu ?>"  selected><?php echo uk($pu) ?></option>
			<?php if($user_name=='Administrator' or $user_name=='Admin'){
            $q2 = mysqli_query($conn,"select * from db_region where em='BGA' or em='REGION' or em='MILL' ");}else{
            $q2 = mysqli_query($conn,"select * from db_region where nama_region='$user_name' or kelompok='$user_name' or 
			(lokasi='$user_name' and em<>'DIVISI' AND em<>'ESTATE') or (reg='$user_name' and em<>'ESTATE') ");}
            while ($data = mysqli_fetch_array($q2)) {	//if($data['id']<=12 or $data['em']=='MILL'){
            if($pu == $data['nama_region']){ $f = 'disabled';}else{$f = '';}
            echo "<option value=".$data['nama_region']." $f>".uk($data['nama_region'])."</option>";  } //} ?>
            </select>                    
                  </div>
                </div>  
                                
                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Tgl Hi  </span>
                    <input type="date" name="pi" id="pi" value="<?php echo $pi ?>" class="form-control" aria-describedby="inputGroupPrepend2" >
                  </div>
                </div>
                
                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Tgl HL</span>
					<input type="hidden" name="pl" id="pl" value="<?php echo $pl ?>" /> 
                    <select name="pd" id="pd" class="form-control cc-name valid" style="height:35px;cursor:pointer;text-align:left;width:150px" >
                    <option value="<?php echo $pd ?>"  selected><?php echo $mbuah ?></option>
                    <option value="1">Ripeness</option>
                    <option value="2">Kontaminasi</option>
                    <option value="3">% Berondol</option>
                    <option value="4">Unripe</option>
                    <option value="5">V-Cut</option>
                    <option value="6">Underripe</option>
                    <option value="7">Overripe</option>
                    </select>                                       
                  </div>
                </div>

                <div class="col-2">
                  <button class="btn btn-primary" type="submit">Ganti</button>
                </div>
                

              </form>
</div></div>   
<br>  
  

<script>
$(document).ready(function(){
$("#pi").change(function(){
var t = $(this).val();
thn = t.substr(0,4); bln = t.substr(5,2); tgl = t.substr(8,2)-1;
if(tgl==0){tgl='01';}else{ if(tgl<=9){tgl='0'+tgl;}else{tgl=tgl;} }
document.getElementById('pl2').disabled=false;
	$("#pu").val(document.getElementById('pu').val())
}); });
</script>                                          
		<style type="text/css" title="currentStyle">
			@import "../media/media_datatable/css/demo_page.css";
			@import "../media/media_datatable/css/demo_table.css";
			@import "../media/media_datatable/examples_support/syntax/css/shCore.css";
		</style>                                      
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/js/jquery.js"></script>
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/media_FixedColumns/js/FixedColumns.js"></script>  
<script type="text/javascript" language="javascript" src="../media/media_datatable/examples_support/syntax/js/shCore.js"></script>          
<script type="text/javascript" charset="utf-8">
$(document).ready( function () {
var oTable = $('#example1').dataTable( {
"sScrollY": "500px","bPaginate": false,"bScrollCollapse": true,
"bPaginate": false,"bInfo":     false,"bFilter":   false,"bSort": false } );

var oTable = $('#example2').dataTable( {
"sScrollY": "500px","bPaginate": false,"bScrollCollapse": true,
"bPaginate": false,"bInfo":     false,"bFilter":   false,"bSort": false } ); 

var oTable = $('#example3').dataTable( {
"sScrollY": "500px","bPaginate": false,"bScrollCollapse": true,
"bPaginate": false,"bInfo":     false,"bFilter":   false,"bSort": false } );

var oTable = $('#example4').dataTable( {
"sScrollY": "500px","bPaginate": false,"bScrollCollapse": true,
"bPaginate": false,"bInfo":     false,"bFilter":   false,"bSort": false } );

var oTable = $('#example5').dataTable( {
"sScrollY": "500px","bPaginate": false,"bScrollCollapse": true,
"bPaginate": false,"bInfo":     false,"bFilter":   false,"bSort": false } ); 

var oTable = $('#example6').dataTable( {
"sScrollY": "500px","bPaginate": false,"bScrollCollapse": true,
"bPaginate": false,"bInfo":     false,"bFilter":   false,"bSort": false } );
} );			
</script>                                                                                                                 
<?php 

echo ' 
<h2>RANKING '.$mbuah.' | Hari ini</h2>
<hr>
<div class="row">
<div class="col-lg-6">
<div class="card">
<h3 class="card-header"><strong>5 HIGHEST</strong></h3> 
<div class="card-body">
<table cellpadding="0" cellspacing="0" border="0" class="display" id="example1">
<thead class="bg-primary">
<tr class="text-white" >
<th style="vertical-align:middle;text-align:center">No</th>
<th style="vertical-align:middle;text-align:center">Estate</th>
<th style="vertical-align:middle;text-align:center">Nama</th>
<th style="vertical-align:middle;text-align:center">(%)</th>
<th style="vertical-align:middle;text-align:center">PERINGKAT<br>TERBAIK</th>
</tr>
</thead>
<tbody>';
foreach ($akhir_hi as $key1 => $valhiu) { 
$est = $valhiu['est_rank'];
if(	$valhiu['no_rank'] == 0){$no=1;}else{$no=$valhiu['no_rank'];}
if(	$valhiu['no_rank'] == 1){$hijau='#0F0';}else{$hijau='';}
if(	$valhiu['no_rank'] > 5){$merah='#F00';}else{$merah='';}
$fn = mysqli_query($conn, "SELECT *  FROM db_region WHERE nama_region='$est' ");	
while ($fn1 = mysqli_fetch_array($fn)){ $nama = $fn1['nama_penjabat']; $area = $fn1['ar']; }

echo '<tr>
<td style="vertical-align:middle;text-align:center;background:'.$hijau.';color:'.$merah.';width:60">'.$no.'</td> 
<td style="vertical-align:middle;text-align:center;background:'.$hijau.';color:'.$merah.';width:60">'.uk($valhiu['est_rank']).'</td>
<td style="vertical-align:middle;text-align:left;background:'.$hijau.';color:'.$merah.';width:60">'.$nama.'</td> 
<td style="vertical-align:middle;text-align:right;background:'.$hijau.';color:'.$merah.';width:60">'.round($valhiu['hsl_rank'],2).'</td> 
<td style="vertical-align:middle;text-align:right;background:'.$hijau.';color:'.$merah.';width:60"></td> ';
}
echo '</tr>
 </tbody>
</table>
 </div></div></div>   
 
<div class="col-lg-6">
<div class="card">
<h3 class="card-header"><strong>5 LOWEST</strong></h3> 
<div class="card-body">
<table cellpadding="0" cellspacing="0" border="0" class="display" id="example2">
<thead class="bg-primary">
<tr class="text-white" >
<th style="vertical-align:middle;text-align:center">No</th>
<th style="vertical-align:middle;text-align:center">Estate</th>
<th style="vertical-align:middle;text-align:center">Nama</th>
<th style="vertical-align:middle;text-align:center">(%)</th>
<th style="vertical-align:middle;text-align:center">PERINGKAT<br>TERBURUK</th>
</tr>
</thead>
<tbody>';
foreach ($akhir_hid as $key1 => $valhid) { 
$est = $valhid['est_rank'];
if(	$valhid['no_rank'] == 0){$no=1;}else{$no=$valhid['no_rank'];}
if(	$valhid['no_rank'] == 1){$merah='#F00'; $putih='#FFF';}else{$merah=''; $putih='';}
$fn = mysqli_query($conn, "SELECT *  FROM db_region WHERE nama_region='$est' ");	
while ($fn1 = mysqli_fetch_array($fn)){ $nama = $fn1['nama_penjabat']; $area = $fn1['ar']; }

echo '<tr>
<td style="vertical-align:middle;text-align:center;background:'.$merah.';color:'.$putih.';width:60">'.$no.'</td> 
<td style="vertical-align:middle;text-align:center;background:'.$merah.';color:'.$putih.';width:60">'.uk($valhid['est_rank']).'</td>
<td style="vertical-align:middle;text-align:left;background:'.$merah.';color:'.$putih.';width:60">'.$nama.'</td> 
<td style="vertical-align:middle;text-align:right;background:'.$merah.';color:'.$putih.';width:60">'.round($valhid['hsl_rank'],2).'</td> 
<td style="vertical-align:middle;text-align:right;background:'.$merah.';color:'.$putih.';width:60"></td> ';
}
echo '</tr>
 </tbody>
</table>
 </div></div></div>                      

 </div>';


echo ' 
<br>
<h2>RANKING '.$mbuah.' | Sampai dengan Hari ini (sdHi)</h2>
<hr>
<div class="row">
<div class="col-lg-6">
<div class="card">
<h3 class="card-header"><strong>5 HIGHEST</strong></h3> 
<div class="card-body">
<table cellpadding="0" cellspacing="0" border="0" class="display" id="example3">
<thead class="bg-primary">
<tr class="text-white" >
<th style="vertical-align:middle;text-align:center">No</th>
<th style="vertical-align:middle;text-align:center">Estate</th>
<th style="vertical-align:middle;text-align:center">Nama</th>
<th style="vertical-align:middle;text-align:center">(%)</th>
<th style="vertical-align:middle;text-align:center">PERINGKAT<br>TERBAIK</th>
</tr>
</thead>
<tbody>';
foreach ($akhir_sh as $key1 => $valhiu) { 
$est = $valhiu['est_rank'];
if(	$valhiu['no_rank'] == 0){$no=1;}else{$no=$valhiu['no_rank'];}
if(	$valhiu['no_rank'] == 1){$hijau='#0F0';}else{$hijau='';}
if(	$valhiu['no_rank'] > 5){$merah='#F00';}else{$merah='';}
$fn = mysqli_query($conn, "SELECT *  FROM db_region WHERE nama_region='$est' ");	
while ($fn1 = mysqli_fetch_array($fn)){ $nama = $fn1['nama_penjabat']; $area = $fn1['ar']; }

echo '<tr>
<td style="vertical-align:middle;text-align:center;background:'.$hijau.';color:'.$merah.';width:60">'.$no.'</td> 
<td style="vertical-align:middle;text-align:center;background:'.$hijau.';color:'.$merah.';width:60">'.uk($valhiu['est_rank']).'</td>
<td style="vertical-align:middle;text-align:left;background:'.$hijau.';color:'.$merah.';width:60">'.$nama.'</td> 
<td style="vertical-align:middle;text-align:right;background:'.$hijau.';color:'.$merah.';width:60">'.round($valhiu['hsl_rank'],2).'</td> 
<td style="vertical-align:middle;text-align:right;background:'.$hijau.';color:'.$merah.';width:60"></td> ';
}
echo '</tr>
 </tbody>
</table>
 </div></div></div>   
 
<div class="col-lg-6">
<div class="card">
<h3 class="card-header"><strong>5 LOWEST</strong></h3> 
<div class="card-body">
<table cellpadding="0" cellspacing="0" border="0" class="display" id="example4">
<thead class="bg-primary">
<tr class="text-white" >
<th style="vertical-align:middle;text-align:center">No</th>
<th style="vertical-align:middle;text-align:center">Estate</th>
<th style="vertical-align:middle;text-align:center">Nama</th>
<th style="vertical-align:middle;text-align:center">(%)</th>
<th style="vertical-align:middle;text-align:center">PERINGKAT<br>TERBURUK</th>
</tr>
</thead>
<tbody>';
foreach ($akhir_shd as $key1 => $valshd) { 
$est = $valshd['est_rank'];
if(	$valshd['no_rank'] == 0){$no=1;}else{$no=$valshd['no_rank'];}
if(	$valshd['no_rank'] == 1){$merah='#F00'; $putih='#FFF';}else{$merah=''; $putih='';}
$fn = mysqli_query($conn, "SELECT *  FROM db_region WHERE nama_region='$est' ");	
while ($fn1 = mysqli_fetch_array($fn)){ $nama = $fn1['nama_penjabat']; $area = $fn1['ar']; }

echo '<tr>
<td style="vertical-align:middle;text-align:center;background:'.$merah.';color:'.$putih.';width:60">'.$no.'</td> 
<td style="vertical-align:middle;text-align:center;background:'.$merah.';color:'.$putih.';width:60">'.uk($valshd['est_rank']).'</td>
<td style="vertical-align:middle;text-align:left;background:'.$merah.';color:'.$putih.';width:60">'.$nama.'</td> 
<td style="vertical-align:middle;text-align:right;background:'.$merah.';color:'.$putih.';width:60">'.round($valshd['hsl_rank'],2).'</td> 
<td style="vertical-align:middle;text-align:right;background:'.$merah.';color:'.$putih.';width:60"></td> ';
}
echo '</tr>
 </tbody>
</table>
 </div></div></div>                      

 </div>';

echo ' 
<br>
<h2>RANKING '.$mbuah.' | Sampai dengan Bulan ini (sdBi)</h2>
<hr>
<div class="row">
<div class="col-lg-6">
<div class="card">
<h3 class="card-header"><strong>5 HIGHEST</strong></h3> 
<div class="card-body">
<table cellpadding="0" cellspacing="0" border="0" class="display" id="example5">
<thead class="bg-primary">
<tr class="text-white" >
<th style="vertical-align:middle;text-align:center">No</th>
<th style="vertical-align:middle;text-align:center">Estate</th>
<th style="vertical-align:middle;text-align:center">Nama</th>
<th style="vertical-align:middle;text-align:center">(%)</th>
<th style="vertical-align:middle;text-align:center">PERINGKAT<br>TERBAIK</th>
</tr>
</thead>
<tbody>';
foreach ($akhir_sb as $key1 => $valhiu) { 
$est = $valhiu['est_rank'];
if(	$valhiu['no_rank'] == 0){$no=1;}else{$no=$valhiu['no_rank'];}
if(	$valhiu['no_rank'] == 1){$hijau='#0F0';}else{$hijau='';}
if(	$valhiu['no_rank'] > 5){$merah='#F00';}else{$merah='';}
$fn = mysqli_query($conn, "SELECT *  FROM db_region WHERE nama_region='$est' ");	
while ($fn1 = mysqli_fetch_array($fn)){ $nama = $fn1['nama_penjabat']; $area = $fn1['ar']; }

echo '<tr>
<td style="vertical-align:middle;text-align:center;background:'.$hijau.';color:'.$merah.';width:60">'.$no.'</td> 
<td style="vertical-align:middle;text-align:center;background:'.$hijau.';color:'.$merah.';width:60">'.uk($valhiu['est_rank']).'</td>
<td style="vertical-align:middle;text-align:left;background:'.$hijau.';color:'.$merah.';width:60">'.$nama.'</td> 
<td style="vertical-align:middle;text-align:right;background:'.$hijau.';color:'.$merah.';width:60">'.round($valhiu['hsl_rank'],2).'</td> 
<td style="vertical-align:middle;text-align:right;background:'.$hijau.';color:'.$merah.';width:60"></td> ';
}
echo '</tr>
 </tbody>
</table>
 </div></div></div>   
 
<div class="col-lg-6">
<div class="card">
<h3 class="card-header"><strong>5 LOWEST</strong></h3> 
<div class="card-body">
<table cellpadding="0" cellspacing="0" border="0" class="display" id="example6">
<thead class="bg-primary">
<tr class="text-white" >
<th style="vertical-align:middle;text-align:center">No</th>
<th style="vertical-align:middle;text-align:center">Estate</th>
<th style="vertical-align:middle;text-align:center">Nama</th>
<th style="vertical-align:middle;text-align:center">(%)</th>
<th style="vertical-align:middle;text-align:center">PERINGKAT<br>TERBURUK</th>
</tr>
</thead>
<tbody>';
foreach ($akhir_sbd as $key1 => $valsbd) { 
$est = $valsbd['est_rank'];
if(	$valsbd['no_rank'] == 0){$no=1;}else{$no=$valsbd['no_rank'];}
if(	$valsbd['no_rank'] == 1){$merah='#F00'; $putih='#FFF';}else{$merah=''; $putih='';}
$fn = mysqli_query($conn, "SELECT *  FROM db_region WHERE nama_region='$est' ");	
while ($fn1 = mysqli_fetch_array($fn)){ $nama = $fn1['nama_penjabat']; $area = $fn1['ar']; }

echo '<tr>
<td style="vertical-align:middle;text-align:center;background:'.$merah.';color:'.$putih.';width:60">'.$no.'</td> 
<td style="vertical-align:middle;text-align:center;background:'.$merah.';color:'.$putih.';width:60">'.uk($valsbd['est_rank']).'</td>
<td style="vertical-align:middle;text-align:left;background:'.$merah.';color:'.$putih.';width:60">'.$nama.'</td> 
<td style="vertical-align:middle;text-align:right;background:'.$merah.';color:'.$putih.';width:60">'.round($valsbd['hsl_rank'],2).'</td> 
<td style="vertical-align:middle;text-align:right;background:'.$merah.';color:'.$putih.';width:60"></td> ';
}
echo '</tr>
 </tbody>
</table>
 </div></div></div>                      

 </div>';
?>

