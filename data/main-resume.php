<?php include 'index.php';  include 'fungsi.php'; //include 'footer.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
    	</script>  ';
		
$time_sekarang = time();	     
if($user_name=='Administrator' or $user_name=='Admin'){$balik = 'BGA';}
elseif(substr($user_name,0,3)=='REG' or substr($user_name,0,3)=='Are' or substr($user_name,0,3)=='KAL' or substr($user_name,0,3)=='RIA'){
$balik = $user_name;}else{$balik = '';}
if(isset($_GET['pu'])==''){$pu = $balik;}else{$pu = $_GET['pu'];}
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' ");
if(mysqli_num_rows($pu0)==0){$pu ='BGA'; }else{$pu = $pu;}  

if(isset($_GET['rsm_link'])==''){$pst_rsm = '1';}else{$pst_rsm = $_GET['rsm_link'];}
if(isset($_GET['pi'])==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $_GET['pi'];}
if(isset($_GET['pl'])==''){$pl = date("Y-m-d",strtotime("-2 days",$time_sekarang));}else{$pl = $_GET['pl'];}
if($pi==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $pi;}
if($pl==''){$pl = date("Y-m-d",strtotime("-2 days",$time_sekarang));}else{$pl = $pl;}
$w0 = substr($pi,8,2);
$w1 = substr($pl,8,2);
$xb0 = substr($pi,5,2); $xb1 = substr($pl,5,2);
$thn1 = substr($pi,0,4); $thn2 = $thn1-1;
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1);}else{$ptg1 = 'tgl'.$w0;}
if(substr($w1,0,1)==0){$ptg2 = 'tgl'.substr($w1,1);}else{$ptg2 = 'tgl'.$w1;}
$bln1 = (int)date('m', strtotime($pi));
if ($bln1 == 1) {
	$bln2 = 12;
} else {
	$bln2 = (int)date('m', strtotime($pi))-1;
}
$tsdhi = sdhi($w0);
$bi = 'b'.$bln1;
$sbl = sdbl($bln1);

$sbln = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' ");
$hml = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and (ket='M' or ket='L') ");
while ($ttl = mysqli_fetch_array($sbln)){ $sebulan = $ttl['tgl'];}
$hke = $sebulan-mysqli_num_rows($hml);
$esum = esum($pu);
$msum = msum($pu);

//CURAH HUJAN
$hh = hh_ch($pu);
if(substr($pu,0,3)=='BGA' or substr($pu,0,3)=='REG' or substr($pu,0,3)=='ARE' or substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){
$ch = "estate='$pu'";}
elseif($pu=='Area_1'){ $ch = "estate='1'";}
elseif($pu=='Area_2'){ $ch = "estate='2'";}
elseif($pu=='Area_3A' or $pu=='Area_3B'){ $ch = "estate='3AB'";}	
elseif($pu=='Area_4A' or $pu=='Area_4B'){ $ch = "estate='4AB'";}
elseif($pu=='Area_5A' or $pu=='Area_5B'){ $ch = "estate='5AB'";}
elseif($pu=='Area_5C'){ $ch = "estate='5C'";}
elseif($pu=='Area_6A' or $pu=='Area_6B'){ $ch = "estate='6AB'";}
elseif($pu=='Area_7A'){ $ch = "estate='7A'";}
elseif($pu=='Area_7B'){ $ch = "estate='7B'";}
elseif($pu=='Area_8A'){ $ch = "estate='8A'";}
elseif($pu=='Area_8B'){ $ch = "estate='8B'";}
elseif($pu=='Area_9'){ $ch = "estate='9'";}
elseif($pu=='Area_10'){ $ch = "estate='10'";}									

$rstkb = mysqli_query($conn, "SELECT 
		SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$ch." and id_detail='CHJN' THEN $ptg1  ELSE 0 END) AS chjhiTi,
		SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$ch." and id_detail='CHJN' THEN $ptg2  ELSE 0 END) AS chjhlTi,
		SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$ch." and id_detail='CHJN' THEN $tsdhi  ELSE 0 END) AS chjsdTi,
		SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and ".$ch." and id_detail='CHJN' THEN $tsdhi  ELSE 0 END) AS chjsdTL																											
                        FROM db_curah_hujan ");
while ($rs = mysqli_fetch_array($rstkb)){$chjhiTi = $rs['chjhiTi']; $chjhlTi = $rs['chjhlTi']; $chjsdTi = $rs['chjsdTi']; $chjsdTL = $rs['chjsdTL']; }
$bfr1 = mysqli_query($conn, "SELECT 
		SUM(CASE WHEN tahun='$thn2' and ".$ch." and id_detail='CHJN' THEN $sbl  ELSE 0 END) AS sblTL,
		SUM(CASE WHEN tahun='$thn1' and ".$ch." and id_detail='CHJN' THEN $sbl  ELSE 0 END) AS sblTi																											
                        FROM db_curah_hujan_bln ");
while ($rs = mysqli_fetch_array($bfr1)){ $chjslTi = $rs['sblTi']; $chjslTL = $rs['sblTL']; }
$chjsbTi = $chjsdTi+$chjslTi; 
$chjsbTL = $chjsdTL+$chjslTL; 
//RESTAN
$rstkb = mysqli_query($conn, "SELECT 
		SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='RSTN' THEN $ptg1  ELSE 0 END) AS rsthiTi,
		SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='RSTN' THEN $ptg2  ELSE 0 END) AS rsthlTi,
		SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='RSTN' THEN $tsdhi  ELSE 0 END) AS rstsdTi																											
                        FROM db_panen ");
while ($rs = mysqli_fetch_array($rstkb)){$rsthiTi = $rs['rsthiTi']; $rsthlTi = $rs['rsthlTi']; $nrstsdTi = $rs['rstsdTi']; }
$jshi = 0;
for($ns = 1; $ns<=$w0;$ns++){
$rsttgl = 'tgl'.$ns;
$bfr0 = mysqli_query($conn, "SELECT sum($rsttgl) as tgl FROM db_panen WHERE tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='RSTN' ");	
while ($bfr = mysqli_fetch_array($bfr0)){
$n0 = $bfr['tgl']; if($n0==0){$jshi=$jshi;}else{$jshi++; } }  }
if($nrstsdTi==0 or $jshi==0){$rstsdTi=0;}else{$rstsdTi = $nrstsdTi/$jshi;}

$bfr1 = mysqli_query($conn, "SELECT sum($sbl) as sbl  FROM db_panen_bln WHERE tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='RSTN' ");	
while ($rs = mysqli_fetch_array($bfr1)){ if($rs['sbl']==0){$rstslTi=0;}else{$rstslTi = $rs['sbl']; } }
if($rstslTi==0 or $rstsdTi==0){$rstsbTi=0;}else{$rstsbTi = ($rstslTi+$rstsdTi)/$bln1;}
//PRODUKSI
$prdasd = mysqli_query($conn, "SELECT 
		SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='PRDT' and (status='INTI' or status='GAPOKTAN') THEN $ptg1  ELSE 0 END) AS prdihiTi,
		SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='PRDT' and (status='INTI' or status='GAPOKTAN') THEN $ptg2  ELSE 0 END) AS prdihlTi,
		SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='PRDT' and status='PLASMA' THEN $ptg1  ELSE 0 END) AS prdphiTi,
		SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='PRDT' and status='PLASMA' THEN $ptg2  ELSE 0 END) AS prdphlTi,						
		SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='PRDT' and (status='INTI' or status='GAPOKTAN') THEN $tsdhi ELSE 0 END) AS prdisdTi,
		SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='PRDT' and status='PLASMA' THEN $tsdhi ELSE 0 END) AS prdpsdTi,					
		SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='PRDT' and (status='INTI' or status='GAPOKTAN') THEN $tsdhi ELSE 0 END) AS prdisdTL,
		SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='PRDT' and status='PLASMA' THEN $tsdhi ELSE 0 END) AS prdpsdTL																												
                        FROM db_produksi_aktual_harian ");
$prdbsd = mysqli_query($conn, "SELECT
		SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Budget' and id_detail='PRDT' and (status='INTI' or status='GAPOKTAN') THEN $tsdhi ELSE 0 END) AS prdisdBG,
		SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Budget' and id_detail='PRDT' and status='PLASMA' THEN $tsdhi ELSE 0 END) AS prdpsdBG																							
                        FROM db_produksi_budget_harian ");
$prdasl = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='PRDT' and (status='INTI' or status='GAPOKTAN') THEN $sbl ELSE 0 END) AS prdislTi,
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='PRDT' and status='PLASMA' THEN $sbl ELSE 0 END) AS prdpslTi,
						SUM(CASE WHEN tahun='$thn2' and ".$esum." and ket='Aktual' and id_detail='PRDT' and (status='INTI' or status='GAPOKTAN') THEN $sbl ELSE 0 END) AS prdislTL,
						SUM(CASE WHEN tahun='$thn2' and ".$esum." and ket='Aktual' and id_detail='PRDT' and status='PLASMA' THEN $sbl ELSE 0 END) AS prdpslTL																													
                        FROM db_produksi_aktual_bulanan ");
$prdbsl = mysqli_query($conn, "SELECT 
		SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Budget' and id_detail='PRDT' and (status='INTI' or status='GAPOKTAN') THEN $bi ELSE 0 END) AS prdihiBG,
		SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Budget' and id_detail='PRDT' and status='PLASMA' THEN $bi ELSE 0 END) AS prdphiBG, 
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Budget' and id_detail='PRDT' and (status='INTI' or status='GAPOKTAN') THEN $sbl ELSE 0 END) AS prdislBG,
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Budget' and id_detail='PRDT' and status='PLASMA' THEN $sbl ELSE 0 END) AS prdpslBG																													
                        FROM db_produksi_budget_bulanan ");						
						
while ($sd = mysqli_fetch_array($prdasd)){
	$prdiahiTi = $sd['prdihiTi']; $prdiahlTi = $sd['prdphlTi']; 
	$prdpahiTi = $sd['prdphiTi']; $prdpahlTi = $sd['prdphlTi']; 
	$prdiasdTi = $sd['prdisdTi']; $prdiasdTL = $sd['prdisdTL']; 
	$prdpasdTi = $sd['prdpsdTi']; $prdpasdTL = $sd['prdpsdTL']; }

while ($sd = mysqli_fetch_array($prdbsd)){ 	
	$prdibsdBG = $sd['prdisdBG']; $prdpbsdBG = $sd['prdpsdBG']; }

while ($sd = mysqli_fetch_array($prdasl)){	
	$prdiaslTi = $sd['prdislTi']; $prdpaslTi = $sd['prdpslTi'];
	$prdiaslTL = $sd['prdislTL']; $prdpaslTL = $sd['prdpslTL'];}

while ($sd = mysqli_fetch_array($prdbsl)){
	$prdibhiBG = $sd['prdihiBG']/$hke; $prdpbhiBG = $sd['prdphiBG']/$hke;
	$prdibslBG = $sd['prdislBG']; $prdpbslBG = $sd['prdpslBG'];}
$prdiasbTi = $prdiasdTi+$prdiaslTi;
$prdpasbTi = $prdpasdTi+$prdpaslTi;
$prdiasbTL = $prdiasdTL+$prdiaslTL;
$prdpasbTL = $prdpasdTL+$prdpaslTL;
$prdibsbBG = $prdibsdBG+$prdibslBG;
$prdpbsbBG = $prdpbsdBG+$prdpbslBG;
//MILL
$milasd = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='TBSE' THEN $ptg1 ELSE 0 END) AS TBSEHiTi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='TBSE' THEN $ptg2 ELSE 0 END) AS TBSEHLTi,	
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='TOLH' THEN $ptg1 ELSE 0 END) AS TOLHHiTi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='TOLH' THEN $ptg2 ELSE 0 END) AS TOLHHLTi,	
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='CPOK' THEN $ptg1 ELSE 0 END) AS CPOKHiTi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='CPOK' THEN $ptg2 ELSE 0 END) AS CPOKHLTi,	
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='KRNL' THEN $ptg1 ELSE 0 END) AS KRNLHiTi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='KRNL' THEN $ptg2 ELSE 0 END) AS KRNLHLTi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='RSOL' THEN $ptg1 ELSE 0 END) AS RSOLHiTi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='RSOL' THEN $ptg2 ELSE 0 END) AS RSOLHLTi,	
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='SINT' THEN $ptg1 ELSE 0 END) AS SINTHiTi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='SINT' THEN $ptg2 ELSE 0 END) AS SINTHLTi,	
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='SOTT' THEN $ptg1 ELSE 0 END) AS SOTTHiTi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='SOTT' THEN $ptg2 ELSE 0 END) AS SOTTHLTi,	
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='KSTT' THEN $ptg1 ELSE 0 END) AS KSTTHiTi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='KSTT' THEN $ptg2 ELSE 0 END) AS KSTTHLTi,
															
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Budget' and id_detail='TBSE' THEN $tsdhi ELSE 0 END) AS TBSEsdBG,	
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Budget' and id_detail='TOLH' THEN $tsdhi ELSE 0 END) AS TOLHsdBG,	
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Budget' and id_detail='CPOK' THEN $tsdhi ELSE 0 END) AS CPOKsdBG,	
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Budget' and id_detail='KRNL' THEN $tsdhi ELSE 0 END) AS KRNLsdBG,
						
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='TBSE' THEN $tsdhi ELSE 0 END) AS TBSEsdTi,
						SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='TBSE' THEN $tsdhi ELSE 0 END) AS TBSEsdTL,	
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='TOLH' THEN $tsdhi ELSE 0 END) AS TOLHsdTi,
						SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='TOLH' THEN $tsdhi ELSE 0 END) AS TOLHsdTL,	
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='CPOK' THEN $tsdhi ELSE 0 END) AS CPOKsdTi,
						SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='CPOK' THEN $tsdhi ELSE 0 END) AS CPOKsdTL,	
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='KRNL' THEN $tsdhi ELSE 0 END) AS KRNLsdTi,
						SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='KRNL' THEN $tsdhi ELSE 0 END) AS KRNLsdTL,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='RSOL' THEN $tsdhi ELSE 0 END) AS RSOLsdTi,
						SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='RSOL' THEN $tsdhi ELSE 0 END) AS RSOLsdTL,	
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='SINT' THEN $tsdhi ELSE 0 END) AS SINTsdTi,
						SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='SINT' THEN $tsdhi ELSE 0 END) AS SINTsdTL,	
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='SOTT' THEN $tsdhi ELSE 0 END) AS SOTTsdTi,
						SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='SOTT' THEN $tsdhi ELSE 0 END) AS SOTTsdTL,	
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='KSTT' THEN $tsdhi ELSE 0 END) AS KSTTsdTi,
						SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='KSTT' THEN $tsdhi ELSE 0 END) AS KSTTsdTL																																																																												
                        FROM db_mill ");
$milasl = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Budget' and id_detail='TBSE' THEN $bi ELSE 0 END) AS TBSEHiBG,
						SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Budget' and id_detail='TOLH' THEN $bi ELSE 0 END) AS TOLHHiBG,		
						SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Budget' and id_detail='CPOK' THEN $bi ELSE 0 END) AS CPOKHiBG,	
						SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Budget' and id_detail='KRNL' THEN $bi ELSE 0 END) AS KRNLHiBG,
						
						SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Aktual' and id_detail='TBSE' THEN $sbl ELSE 0 END) AS TBSEslTi,
						SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Budget' and id_detail='TBSE' THEN $sbl ELSE 0 END) AS TBSEslBG,
						SUM(CASE WHEN tahun='$thn2' and ".$msum." and ket='Aktual' and id_detail='TBSE' THEN $sbl ELSE 0 END) AS TBSEslTL,	
						SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Aktual' and id_detail='TOLH' THEN $sbl ELSE 0 END) AS TOLHslTi,
						SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Budget' and id_detail='TOLH' THEN $sbl ELSE 0 END) AS TOLHslBG,
						SUM(CASE WHEN tahun='$thn2' and ".$msum." and ket='Aktual' and id_detail='TOLH' THEN $sbl ELSE 0 END) AS TOLHslTL,	
						SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Aktual' and id_detail='CPOK' THEN $sbl ELSE 0 END) AS CPOKslTi,
						SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Budget' and id_detail='CPOK' THEN $sbl ELSE 0 END) AS CPOKslBG,
						SUM(CASE WHEN tahun='$thn2' and ".$msum." and ket='Aktual' and id_detail='CPOK' THEN $sbl ELSE 0 END) AS CPOKslTL,	
						SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Aktual' and id_detail='KRNL' THEN $sbl ELSE 0 END) AS KRNLslTi,
						SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Budget' and id_detail='KRNL' THEN $sbl ELSE 0 END) AS KRNLslBG,
						SUM(CASE WHEN tahun='$thn2' and ".$msum." and ket='Aktual' and id_detail='KRNL' THEN $sbl ELSE 0 END) AS KRNLslTL																							
                        FROM db_mill_bln ");				
						
while ($sd = mysqli_fetch_array($milasd)){
	$TBSEHiTi = $sd['TBSEHiTi']; $TBSEHLTi = $sd['TBSEHLTi']; 
	$TBSEsdTi = $sd['TBSEsdTi']; $TBSEsdTL = $sd['TBSEsdTL'];
	$TOLHHiTi = $sd['TOLHHiTi']; $TOLHHLTi = $sd['TOLHHLTi']; 
	$TOLHsdTi = $sd['TOLHsdTi']; $TOLHsdTL = $sd['TOLHsdTL'];
	$CPOKHiTi = $sd['CPOKHiTi']; $CPOKHLTi = $sd['CPOKHLTi']; 
	$CPOKsdTi = $sd['CPOKsdTi']; $CPOKsdTL = $sd['CPOKsdTL'];
	$KRNLHiTi = $sd['KRNLHiTi']; $KRNLHLTi = $sd['KRNLHLTi']; 
	$KRNLsdTi = $sd['KRNLsdTi']; $KRNLsdTL = $sd['KRNLsdTL'];	
	$RSOLHiTi = $sd['RSOLHiTi']; $RSOLHLTi = $sd['RSOLHLTi']; 
	$SINTHiTi = $sd['SINTHiTi']; $SINTHLTi = $sd['SOTTHLTi'];
	$KSTTHiTi = $sd['KSTTHiTi']; $KSTTHLTi = $sd['KSTTHLTi'];
	
	$TBSEsdBG = $sd['TBSEsdBG']; $TOLHsdBG = $sd['TOLHsdBG'];
	$CPOKsdBG = $sd['CPOKsdBG']; $KRNLsdBG = $sd['KRNLsdBG']; }
while ($sl = mysqli_fetch_array($milasl)){
	$TBSEslTi = $sl['TBSEslTi']; $TBSEslTL = $sl['TBSEslTL'];
	$TOLHslTi = $sl['TOLHslTi']; $TOLHslTL = $sl['TOLHslTL'];
	$CPOKslTi = $sl['CPOKslTi']; $CPOKslTL = $sl['CPOKslTL'];
	$KRNLslTi = $sl['KRNLslTi']; $KRNLslTL = $sl['KRNLslTL'];

	$TBSEHiBG = $sl['TBSEHiBG']/$hke; $TOLHHiBG = $sl['TOLHHiBG']/$hke;
	$CPOKHiBG = $sl['CPOKHiBG']/$hke; $KRNLHiBG = $sl['KRNLHiBG']/$hke;
	
	$TBSEslBG = $sl['TBSEslBG']; $TOLHslBG = $sl['TOLHslBG'];
	$CPOKslBG = $sl['CPOKslBG']; $KRNLslBG = $sl['KRNLslBG'];	}
	
// MILL TPH - UTILITAS
if(substr($pu,0,3)=='BGA' or substr($pu,0,3)=='REG' or substr($pu,0,3)=='Are' or substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){
	$hrt = hol_mill($pu);}else{ $hrt = 1;}
$bgt = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and mill='$pu' and ket='Budget' and id_detail='TPHT' THEN budget ELSE 0 END) AS tpht,
						SUM(CASE WHEN tahun='$thn1' and mill='$pu' and ket='Budget' and id_detail='TPHA' THEN budget ELSE 0 END) AS tpha				
                                     FROM db_mill_bgt  ");	
while ($rw3 = mysqli_fetch_array($bgt)){ $tpht=$rw3['tpht']; $tpha=$rw3['tpha']; }		
$Atphtlsdhi = $Atphtlsdbi = $Atphtisdhi = $Atphtisdbi = $Atphtihl = $Atphtihi = $Ttbsbtisdbl = $Ttbsbtisdhi = 0; 
$Thriatlsdbl = $Thriatlsdhi = $Thriatisdbl = $Thriatisdhi = $Thriatihl = $Thriatihi = 0;
$Tjamatlsdbl = $Tjamatlsdhi = $Tjamatisdbl = $Tjamatisdhi = $Tjamatihl = $Tjamatihi = 0;
$Ttbsatlsdbl = $Ttbsatlsdhi = $Ttbsatisdbl = $Ttbsatisdhi = $Ttbsatihl = $Ttbsatihi = 0;
$SUMcpokhiTi = $SUMcpokhlTi = $SUMcpoksdTi = $SUMcpokslTi = $SUMcpoksdTL = $SUMcpokslTL = 0;
$tCPIFhiTi = $tCPIFhlTi = $tCPIFsdTi = $tCPIFsbTi = $tCPIFsdTL = $tCPIFsbTL = 0;
$stokinsi = $stokinsl = $stokouti = $stokoutl = $stokkeri = $stokkerl = 0;
if($pu=='BGA'){
$stot = mysqli_query($conn, "SELECT * FROM db_region where rank='MILL' ");
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
$stot = mysqli_query($conn, "SELECT * FROM db_region where lokasi='$pu' and rank='MILL' ");	
}elseif(substr($pu,0,3)=='REG'){
$stot = mysqli_query($conn, "SELECT * FROM db_region where rg='$pu' and rank='MILL' ");	
}elseif(substr($pu,0,3)=='Are'){
$stot = mysqli_query($conn, "SELECT * FROM db_region where ar='$pu' and rank='MILL' ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$stot = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' and rank='MILL' "); }
while ($atot = mysqli_fetch_array($stot)){ $mill = $atot['nama_region']; //$msum = msum($region);
$dsd = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPOK' THEN $ptg1 ELSE 0 END) AS cpokhiTi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPOK' THEN $ptg2 ELSE 0 END) AS cpokhlTi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPOK' THEN $tsdhi ELSE 0 END) AS cpoksdTi,
						SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPOK' THEN $tsdhi ELSE 0 END) AS cpoksdTL,
						
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='SINT' THEN $ptg1 ELSE 0 END) AS stokinsi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='SOTT' THEN $ptg1 ELSE 0 END) AS stokouti,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='KSTT' THEN $ptg1 ELSE 0 END) AS stokkeri,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='SINT' THEN $ptg2 ELSE 0 END) AS stokinsl,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='SOTT' THEN $ptg2 ELSE 0 END) AS stokoutl,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='KSTT' THEN $ptg2 ELSE 0 END) AS stokkerl,						
						
						SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='TOLH' THEN $ptg2 ELSE 0 END) AS tbohl,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='TOLH' THEN $ptg1 ELSE 0 END) AS tbohi,
						SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='TOLH' THEN $tsdhi ELSE 0 END) AS tbotl,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='TOLH' THEN $tsdhi ELSE 0 END) AS tboti,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Budget' and id_detail='TOLH' THEN $tsdhi ELSE 0 END) AS tbotg,
						SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='HROL' THEN $ptg2 ELSE 0 END) AS hrohl,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='HROL' THEN $ptg1 ELSE 0 END) AS hrohi,
						SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='HROL' THEN $tsdhi ELSE 0 END) AS hrotl,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='HROL' THEN $tsdhi ELSE 0 END) AS hroti,
						SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='JAMO' THEN $ptg2 ELSE 0 END) AS jmohl,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='JAMO' THEN $ptg1 ELSE 0 END) AS jmohi,	
						SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='JAMO' THEN $tsdhi ELSE 0 END) AS jmotl,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='JAMO' THEN $tsdhi ELSE 0 END) AS jmoti						
                                     FROM db_mill  ");	
$dsl = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and mill='$mill' and ket='Aktual' and id_detail='CPOK' THEN $sbl ELSE 0 END) AS cpokslTi,
						SUM(CASE WHEN tahun='$thn2' and mill='$mill' and ket='Aktual' and id_detail='CPOK' THEN $sbl ELSE 0 END) AS cpokslTL,
						
						SUM(CASE WHEN tahun='$thn2' and mill='$mill' and ket='Aktual' and id_detail='TOLH' THEN $sbl ELSE 0 END) AS tbosl,
						SUM(CASE WHEN tahun='$thn1' and mill='$mill' and ket='Aktual' and id_detail='TOLH' THEN $sbl ELSE 0 END) AS tbosi,
						SUM(CASE WHEN tahun='$thn1' and mill='$mill' and ket='Budget' and id_detail='TOLH' THEN $sbl ELSE 0 END) AS tbosg,						
						SUM(CASE WHEN tahun='$thn2' and mill='$mill' and ket='Aktual' and id_detail='HROL' THEN $sbl ELSE 0 END) AS hrosl,
						SUM(CASE WHEN tahun='$thn1' and mill='$mill' and ket='Aktual' and id_detail='HROL' THEN $sbl ELSE 0 END) AS hrosi,
						SUM(CASE WHEN tahun='$thn2' and mill='$mill' and ket='Aktual' and id_detail='JAMO' THEN $sbl ELSE 0 END) AS jmosl,
						SUM(CASE WHEN tahun='$thn1' and mill='$mill' and ket='Aktual' and id_detail='JAMO' THEN $sbl ELSE 0 END) AS jmosi						
                                     FROM db_mill_bln  ");	
$ary3 = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPIF' THEN $ptg1 ELSE 0 END) AS cpifhiTi,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPIF' THEN $ptg2 ELSE 0 END) AS cpifhlTi, 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPDF' THEN $ptg1 ELSE 0 END) AS cpdfsdTi,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPSF' THEN $ptg1 ELSE 0 END) AS cpsfsbTi,
SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPDF' THEN $ptg1 ELSE 0 END) AS cpdfsdTL,
SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPSF' THEN $ptg1 ELSE 0 END) AS cpsfsbTL
FROM db_mill ");
while ($bry3 = mysqli_fetch_array($ary3)){ 
	$ocpifhiTi = $bry3['cpifhiTi'];
	$ocpifhlTi = $bry3['cpifhlTi'];
	$ocpifsdTi = $bry3['cpdfsdTi'];
	$ocpifsbTi = $bry3['cpsfsbTi'];
	$ocpifsdTL = $bry3['cpdfsdTL'];
	$ocpifsbTL = $bry3['cpsfsbTL']; }									 
									 
while ($rw1 = mysqli_fetch_array($dsd)){ 
	
$ocpokhiTi=$rw1['cpokhiTi'];
$ocpokhlTi=$rw1['cpokhlTi'];
$ocpoksdTi=$rw1['cpoksdTi'];
$ocpoksdTL=$rw1['cpoksdTL'];


$stokinsi+=$rw1['stokinsi']; $stokinsl+=$rw1['stokinsl'];
$stokouti+=$rw1['stokouti']; $stokoutl+=$rw1['stokoutl'];
$stokkeri+=$rw1['stokkeri']; $stokkerl+=$rw1['stokkerl'];

$tbsatihl=$rw1['tbohl']; 
$tbsatihi=$rw1['tbohi'];
$tbsbtisdhi=$rw1['tbotg']; 
$tbsatlsdhi=$rw1['tbotl']; 
$tbsatisdhi=$rw1['tboti']; 
		$hriatihl=$rw1['hrohl']; 
		$hriatihi=$rw1['hrohi'];
		$hriatlsdhi=$rw1['hrotl']; 
		$hriatisdhi=$rw1['hroti']; 
$jamatihl=$rw1['jmohl']; 
$jamatihi=$rw1['jmohi'];
$jamatlsdhi=$rw1['jmotl']; 
$jamatisdhi=$rw1['jmoti']; }

while ($rw2 = mysqli_fetch_array($dsl)){ 
	$ocpokslTi = $rw1['cpokslTi'];
	$ocpokslTL = $rw1['cpokslTL'];
$tbsbtisdbl=$rw2['tbosg']; 
$tbsatlsdbl=$rw2['tbosl']; 
$tbsatisdbl=$rw2['tbosi']; 
		$hriatlsdbl=$rw2['hrosl']; 
		$hriatisdbl=$rw2['hrosi']; 
		$jamatlsdbl=$rw2['jmosl']; 
		$jamatisdbl=$rw2['jmosi']; }

$SUMcpokhiTi += $ocpokhiTi;
$SUMcpokhlTi += $ocpokhlTi;
$SUMcpoksdTi += $ocpoksdTi;
$SUMcpoksdTL += $ocpoksdTL;

$SUMcpokslTi += $ocpokslTi;
$SUMcpokslTL += $ocpokslTL;

$Thriatihl += $hriatihl;
$Thriatihi += $hriatihi;
$Thriatlsdbl += $hriatlsdbl;
$Thriatlsdhi += $hriatlsdhi;
$Thriatisdbl += $hriatisdbl;
$Thriatisdhi += $hriatisdhi;

$Tjamatihl += $jamatihl;
$Tjamatihi += $jamatihi;
$Tjamatlsdbl += $jamatlsdbl;
$Tjamatlsdhi += $jamatlsdhi;
$Tjamatisdbl += $jamatisdbl;
$Tjamatisdhi += $jamatisdhi;

$Ttbsatihl += $tbsatihl;
$Ttbsatihi += $tbsatihi;
$Ttbsatlsdbl += $tbsatlsdbl;
$Ttbsatlsdhi += $tbsatlsdhi;
$Ttbsatisdbl += $tbsatisdbl;
$Ttbsatisdhi += $tbsatisdhi;

$Ttbsbtisdbl += $tbsbtisdbl;
$Ttbsbtisdhi += $tbsbtisdhi;

$hriatlsdbi = $Thriatlsdbl+$Thriatlsdhi;
$hriatisdbi = $Thriatisdbl+$Thriatisdhi;
$jamatlsdbi = $Tjamatlsdbl+$Tjamatlsdhi;
$jamatisdbi = $Tjamatisdbl+$Tjamatisdhi;
$tbsatlsdbi = $Ttbsatlsdbl+$Ttbsatlsdhi;
$tbsatisdbi = $Ttbsatisdbl+$Ttbsatisdhi;
$tbsbtisdbi = $Ttbsbtisdbl+$Ttbsbtisdhi;

if($tbsatihl==0 or $jamatihl){$Atphtihl = $Atphtihl;}else{$Atphtihl += ($tbsatihl/$jamatihl);}
if($tbsatihi==0 or $jamatihi){$Atphtihi = $Atphtihi;}else{$Atphtihi += ($tbsatihi/$jamatihi);}

$Atphtlsdhi += ($tbsatlsdhi/$jamatlsdhi);
$Atphtlsdbi += ($tbsatlsdbi/$jamatlsdbi);
$Atphtisdhi += ($tbsatisdhi/$jamatisdhi);
$Atphtisdbi += ($tbsatisdbi/$jamatisdbi);

$tCPIFhiTi += $ocpokhiTi*$ocpifhiTi;
if($tCPIFhiTi==0 or $SUMcpokhiTi==0){$cpifhiTi = 0;}else{$cpifhiTi = $tCPIFhiTi/$SUMcpokhiTi;}
	$tCPIFhlTi += $ocpokhlTi*$ocpifhlTi;
	if($tCPIFhlTi==0 or $SUMcpokhlTi==0){$cpifhlTi = 0;}else{$cpifhlTi = $tCPIFhlTi/$SUMcpokhlTi;}
$tCPIFsdTi += $ocpoksdTi*$ocpifsdTi;
if($tCPIFsdTi==0 or $SUMcpoksdTi==0){$cpifsdTi = 0;}else{$cpifsdTi = $tCPIFsdTi/$SUMcpoksdTi;}
	$tCPIFsbTi += ($ocpoksdTi*$ocpifsdTi)+($ocpokslTi*$ocpifsbTi);
	$cpifsbTi = $tCPIFsbTi/($SUMcpoksdTi+$SUMcpokslTi);

$tCPIFsdTL += $ocpoksdTL*$ocpifsdTL;
$cpifsdTL = $tCPIFsdTL/$SUMcpoksdTL;
	$tCPIFsbTL += ($ocpoksdTL*$ocpifsdTL)+($ocpokslTL*$ocpifsbTL);
	$cpifsbTL = $tCPIFsbTL/($SUMcpoksdTL+$SUMcpokslTL);	
}

$hariti_hl = $Thriatihl/$hrt;
$hariti_hi = $Thriatihi/$hrt;
$haritl_sdbi = $hriatlsdbi/$hrt;
$hariti_sdhi = $Thriatisdhi/$hrt;
$hariti_sdbi = $hriatisdbi/$hrt;

$utihl = ($Ttbsatihl/(20*$hariti_hl*$tpht))*100;
$utihi = ($Ttbsatihi/(20*$hariti_hi*$tpht))*100;
if($utihl==0 or $utihl==0){$var_utihihl = 0;}else{$var_utihihl = $utihi-$utihl;}
$utlsdhi = ($Ttbsatlsdhi/(20*$haritl_sdbi*$tpht))*100;
$utlsdbi = ($tbsatlsdbi/(20*$haritl_sdbi*$tpht))*100;
$utisdhi = ($Ttbsatisdhi/(20*$hariti_sdhi*$tpht))*100;
$utisdbi = ($tbsatisdbi/(20*$hariti_sdbi*$tpht))*100;		
//---------
if(($prdiahiTi+$prdpahiTi+$TBSEHiTi)==0 or ($prdiahlTi+$prdpahlTi+$TBSEHLTi)==0){$var_ffbhil = 0;}else{$var_ffbhil = ($prdiahiTi+$prdpahiTi+$TBSEHiTi)-($prdiahlTi+$prdpahlTi+$TBSEHLTi);}
$ach_ffbhi = (($prdiahiTi+$prdpahiTi+$TBSEHiTi)/($prdibhiBG+$prdpbhiBG+$TBSEHiBG))*100;
$ach_ffbsd = (($prdiasdTi+$prdpaslTi+$TBSEsdTi)/($prdibsdBG+$prdpbslBG+$TBSEsdBG))*100;
$ach_ffbsb = (($prdiasbTi+$prdpasbTi+$TBSEslTi+$TBSEsdTi)/($prdibsbBG+$prdpbsbBG+$TBSEslBG+$TBSEsdBG))*100;
$grw_ffbsd = (($prdiasdTi+$prdpaslTi+$TBSEsdTi)/($prdiasdTL+$prdpaslTL+$TBSEsdTL))*100;
$grw_ffbsb = (($prdiasbTi+$prdpasbTi+$TBSEslTi+$TBSEsdTi)/($prdiasbTL+$prdpasbTL+$TBSEslTL+$TBSEsdTL))*100;

if(($prdiahiTi+$prdpahiTi)==0 or ($prdiahlTi+$prdpahlTi)==0){$var_ftlhil = 0;}else{$var_ftlhil = ($prdiahiTi+$prdpahiTi)-($prdiahlTi+$prdpahlTi);}
$ach_ftlhi = (($prdiahiTi+$prdpahiTi)/($prdibhiBG+$prdpbhiBG))*100;
$ach_ftlsd = (($prdiasdTi+$prdpasdTi)/($prdibsdBG+$prdpbsdBG))*100;
$ach_ftlsb = (($prdiasbTi+$prdpasbTi)/($prdibsbBG+$prdpbsbBG))*100;
$grw_ftlsd = (($prdiasdTi+$prdpasdTi)/($prdiasdTL+$prdpasdTL))*100;
$grw_ftlsb = (($prdiasbTi+$prdpasbTi)/($prdiasbTL+$prdpasbTL))*100;

if($prdiahiTi==0 or $prdiahlTi==0){$var_ftihil = 0;}else{$var_ftihil = $prdiahiTi-$prdiahlTi;}
$ach_ftihi = ($prdiahiTi/$prdibhiBG)*100;
$ach_ftisd = ($prdiasdTi/$prdibsdBG)*100;
$ach_ftisb = ($prdiasbTi/$prdibsbBG)*100;
$grw_ftisd = ($prdiasdTi/$prdiasdTL)*100;
$grw_ftisb = ($prdiasbTi/$prdiasbTL)*100;

if($prdpahiTi==0 or $prdpahlTi==0){$var_ftphil = 0;}else{$var_ftphil = $prdpahiTi-$prdpahlTi;}
$ach_ftphi = ($prdpahiTi/$prdpbhiBG)*100;
$ach_ftpsd = ($prdpasdTi/$prdpbsdBG)*100;
$ach_ftpsb = ($prdpasbTi/$prdpbsbBG)*100;
$grw_ftpsd = ($prdpasdTi/$prdpasdTL)*100;
$grw_ftpsb = ($prdpasbTi/$prdpasbTL)*100;

if($TBSEHiTi==0 or $TBSEHLTi==0){$var_ftehil = 0;}else{$var_ftehil = $TBSEHiTi-$TBSEHLTi;}
$ach_ftehi = ($TBSEHiTi/$TBSEHiBG)*100;
$ach_ftesd = ($TBSEsdTi/$TBSEsdBG)*100;
$ach_ftesb = (($TBSEsdTi+$TBSEslTi)/($TBSEsdBG+$TBSEslBG))*100;
$grw_ftesd = ($TBSEsdTi/$TBSEsdTL)*100;
$grw_ftesb = (($TBSEsdTi+$TBSEslTi)/($TBSEsdTL+$TBSEslTL))*100;

if($TOLHHiTi==0 or $TOLHHLTi==0){$var_tbohil = 0;}else{$var_tbohil = $TOLHHiTi-$TOLHHLTi;}
$ach_tbohi = ($TOLHHiTi/$TOLHHiBG)*100;
$ach_tbosd = ($TOLHsdTi/$TOLHsdBG)*100;
$ach_tbosb = (($TOLHsdTi+$TOLHslTi)/($TOLHsdBG+$TOLHslBG))*100;
$grw_tbosd = ($TOLHsdTi/$TOLHsdTL)*100;
$grw_tbosb = (($TOLHsdTi+$TOLHslTi)/($TOLHsdTL+$TOLHslTL))*100;

if(($CPOKHiTi+$KRNLHiTi)==0 or ($CPOKHLTi+$KRNLHLTi)==0){$var_plmhil = 0;}else{$var_plmhil = ($CPOKHiTi+$KRNLHiTi)-($CPOKHLTi+$KRNLHLTi);}
$ach_plmhi = (($CPOKHiTi+$KRNLHiTi)/($CPOKHiBG+$KRNLHiBG))*100;
$ach_plmsd = (($CPOKsdTi+$KRNLsdTi)/($CPOKsdBG+$KRNLsdBG))*100;
$ach_plmsb = (($CPOKsdTi+$CPOKslTi+$KRNLsdTi+$KRNLslTi)/($CPOKsdBG+$CPOKslBG+$KRNLsdBG+$KRNLslBG))*100;
$grw_plmsd = (($CPOKsdTi+$KRNLsdTi)/($CPOKsdTL+$KRNLsdTL))*100;
$grw_plmsb = (($CPOKsdTi+$CPOKslTi+$KRNLsdTi+$KRNLslTi)/($CPOKsdTL+$CPOKslTL+$KRNLsdTL+$KRNLslTL))*100;

if($CPOKHiTi==0 or $CPOKHLTi==0){$var_cpohil = 0;}else{$var_cpohil = $CPOKHiTi-$CPOKHLTi;}
$ach_cpohi = ($CPOKHiTi/$CPOKHiBG)*100;
$ach_cposd = ($CPOKsdTi/$CPOKsdBG)*100;
$ach_cposb = (($CPOKsdTi+$CPOKslTi)/($CPOKsdBG+$CPOKslBG))*100;
$grw_cposd = ($CPOKsdTi/$CPOKsdTL)*100;
$grw_cposb = (($CPOKsdTi+$CPOKslTi)/($CPOKsdTL+$CPOKslTL))*100;

if($KRNLHiTi==0 or $KRNLHLTi==0){$var_kerhil = 0;}else{$var_kerhil = $KRNLHiTi-$KRNLHLTi;}
$ach_kerhi = ($KRNLHiTi/$KRNLHiBG)*100;
$ach_kersd = ($KRNLsdTi/$KRNLsdBG)*100;
$ach_kersb = (($KRNLsdTi+$KRNLslTi)/($KRNLsdBG+$KRNLslBG))*100;
$grw_kersd = ($KRNLsdTi/$KRNLsdTL)*100;
$grw_kersb = (($KRNLsdTi+$KRNLslTi)/($KRNLsdTL+$KRNLslTL))*100;

if((($CPOKHiTi/$TOLHHiTi)-($CPOKHLTi/$TOLHHLTi))==0){$var_exthil = 0;}else{$var_exthil = ($CPOKHiTi/$TOLHHiTi)-($CPOKHLTi/$TOLHHLTi);}
$ach_exthi = ((($CPOKHiTi/$TOLHHiTi)+($KRNLHiTi/$TOLHHiTi))/(($CPOKHiBG/$TOLHHiBG)+($KRNLHiBG/$TOLHHiBG)))*100;
$ach_extsd = ((($CPOKsdTi/$TOLHsdTi)+($KRNLsdTi/$TOLHsdTi))/(($CPOKsdBG/$TOLHsdBG)+($KRNLsdBG/$TOLHsdBG)))*100;
$ach_extsb = ((($CPOKsdTi+$CPOKslTi+$KRNLsdTi+$KRNLslTi)/($TOLHsdTi+$TOLHslTi+$TOLHsdTi+$TOLHslTi))/(($CPOKsdBG+$CPOKslBG+$KRNLsdBG+$KRNLslBG)/($TOLHsdBG+$TOLHslBG+$TOLHsdBG+$TOLHslBG)))*100;
$grw_extsd = ((($CPOKsdTi/$TOLHsdTi)+($KRNLsdTi/$TOLHsdTi))/(($CPOKsdTL/$TOLHsdTL)+($KRNLsdTL/$TOLHsdTL)))*100;
$grw_extsb = ((($CPOKsdTi+$CPOKslTi+$KRNLsdTi+$KRNLslTi)/($TOLHsdTi+$TOLHslTi+$TOLHsdTi+$TOLHslTi))/(($CPOKsdTL+$CPOKslTL+$KRNLsdTL+$KRNLslTL)/($TOLHsdTL+$TOLHslTL+$TOLHsdTL+$TOLHslTL)))*100;

if(($CPOKHiTi/$TOLHHiTi)==0 or ($CPOKHLTi/$TOLHHLTi)==0){$var_oerhil = 0;}else{$var_oerhil = ($CPOKHiTi/$TOLHHiTi)-($CPOKHLTi/$TOLHHLTi);}
$ach_oerhi = (($CPOKHiTi/$TOLHHiTi)/($CPOKHiBG/$TOLHHiBG))*100;
$ach_oersd = (($CPOKsdTi/$TOLHsdTi)/($CPOKsdBG/$TOLHsdBG))*100;
$ach_oersb = ((($CPOKsdTi+$CPOKslTi)/($TOLHsdTi+$TOLHslTi))/(($CPOKsdBG+$CPOKslBG)/($TOLHsdBG+$TOLHslBG)))*100;
$grw_oersd = (($CPOKsdTi/$TOLHsdTi)/($CPOKsdTL/$TOLHsdTL))*100;
$grw_oersb = ((($CPOKsdTi+$CPOKslTi)/($TOLHsdTi+$TOLHslTi))/(($CPOKsdTL+$CPOKslTL)/($TOLHsdTL+$TOLHslTL)))*100;

if(($KRNLHiTi/$TOLHHiTi)==0 or ($KRNLHLTi/$TOLHHLTi)==0){$var_kkrhil = 0;}else{$var_kkrhil = ($KRNLHiTi/$TOLHHiTi)-($KRNLHLTi/$TOLHHLTi);}
$ach_kkrhi = (($KRNLHiTi/$TOLHHiTi)/($KRNLHiBG/$TOLHHiBG))*100;
$ach_kkrsd = (($KRNLsdTi/$TOLHsdTi)/($KRNLsdBG/$TOLHsdBG))*100;
$ach_kkrsb = ((($KRNLsdTi+$KRNLslTi)/($TOLHsdTi+$TOLHslTi))/(($KRNLsdBG+$KRNLslBG)/($TOLHsdBG+$TOLHslBG)))*100;
$grw_kkrsd = (($KRNLsdTi/$TOLHsdTi)/($KRNLsdTL/$TOLHsdTL))*100;
$grw_kkrsb = ((($KRNLsdTi+$KRNLslTi)/($TOLHsdTi+$TOLHslTi))/(($KRNLsdTL+$KRNLslTL)/($TOLHsdTL+$TOLHslTL)))*100;
?>

<main id="main" class="main">
<div class="pagetitle">
<h1>RESUME DAILY REPORT</h1> 
<nav><ol class="breadcrumb">
</ol></nav></div><!-- End Page Title -->

<div class="row"><div class="col-lg-12">
              <!-- Browser Default Validation -->
<form class="row g-2" >

                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Unit  </span>
            <select name="pu" id="pu" class="form-control" aria-describedby="inputGroupPrepend2">
            <option value="<?php echo $pu ?>"  selected><?php echo uk($pu) ?></option>
			<?php $q2 = mysqli_query($conn,"select * from db_region where em='BGA' or em='REGION' or em='ESTATE'or em='MILL' ");
            while ($data = mysqli_fetch_array($q2)) {
            if($pu == $data['nama_region']){ $f = 'disabled';}else{$f = '';}
            echo "<option value=".$data['nama_region']." $f>".uk($data['nama_region'])."</option>"; } ?>
            </select>                    
                  </div>
                </div>  
                                
                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Tgl Hi  </span>
                    <input type="date" name="pi" id="pi" value="<?php echo $pi ?>" class="form-control" aria-describedby="inputGroupPrepend2" >
                    <input type="hidden" name="pl2" id="pl2" value="<?php echo $pl ?>" class="form-control" aria-describedby="inputGroupPrepend2" >
                    <input type="hidden" name="pl" id="pl" value="<?php echo $pl ?>" class="form-control" aria-describedby="inputGroupPrepend2" >
                  </div>
                </div>

                <div class="col-2">
                  <button id="ganti" class="btn btn-primary">Ganti Pilihan</button>
                </div>
                               
</form></div></div>   

<br>                                      
<style>
.table-responsive>.fixed-column {
    position: absolute;
    display: inline-block;
    width: auto;
    border-right: 1px solid #ddd;
    background:#FFF;}
@media(min-width:768px) {
    .table-responsive>.fixed-column {
        display: none; } }
</style>
  
                                 
<section class="section"><div class="row">
<div class="col-lg-12">
<div class="card"><div class="card-body">
<br>
<!-- ============================================ -->   

<div class="table-responsive"> 
<table cellpadding="0" cellspacing="0" border="0" class="display" id="example" width="100%"> 
<thead class="bg-primary">
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center" colspan="4" rowspan="2">URAIAN</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">SAT</th>
<th style="vertical-align:middle;text-align:center" colspan="2">AKTUAL <?php echo $thn2 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="3">BUDGET <?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="7">AKTUAL Bi <?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="2">REKAP AKTUAL <?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="3">ACHIEVEMENT BUDGET (%)</th>
<th style="vertical-align:middle;text-align:center" colspan="2">% GROWTH</th>
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<?php if($w0<=4){$wa = 1; $wb = 4;}else{$wa = $w0-3; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ 
echo '<th style="vertical-align:middle;text-align:center">'.$ms.'</th>';
 } ?>
<th style="vertical-align:middle;text-align:center">HL</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">Var</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
</tr>
</thead>
<tbody>	

<tr style="border: 1px solid black">	
<td width="2%" style="vertical-align:middle;text-align:center">1</td>
<td colspan="3">FFB Production</td>
<td style="vertical-align:middle;text-align:center">Ton</td>
<td style="text-align:right"><?php echo number_format($prdiasdTL+$prdpasdTL+$TBSEsdTL,0) ?></td>
<td style="text-align:right"><?php echo number_format($prdiasbTL+$prdpasbTL+$TBSEslTL+$TBSEsdTL,0) ?></td>
<td style="text-align:right"><?php echo number_format($prdibhiBG+$prdpbhiBG+$TBSEHiBG,0) ?></td>
<td style="text-align:right"><?php echo number_format($prdibsdBG+$prdpbsdBG+$TBSEsdBG,0) ?></td>
<td style="text-align:right"><?php echo number_format($prdibsbBG+$prdpbsbBG+$TBSEslBG+$TBSEsdBG,0) ?></td>
<?php if($w0<=4){$wa = 1; $wb = 4;}else{$wa = $w0-3; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $ini = 'tgl'.$ms; if($ms==1){$m = 1;}else{$m=$ms-1;} $lalu = 'tgl'.$m;
$Crh1 = mysqli_query($conn, "SELECT sum($ini) as ini, sum($lalu) as lalu  FROM db_produksi_aktual_harian where 
tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='PRDT' ");	
$Crh2 = mysqli_query($conn, "SELECT sum($ini) as ini, sum($lalu) as lalu  FROM db_mill where 
tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='TBSE' ");
while ($cr1 = mysqli_fetch_array($Crh1)){$iniin = $cr1['ini']; $laluin = $cr1['lalu']; }
while ($cr2 = mysqli_fetch_array($Crh2)){$iniex = $cr2['ini']; $laluex = $cr2['lalu']; }
if(($iniin+$iniex)<($laluin+$laluex) and ($iniin+$iniex)<>0){$merah = '#F00';}elseif(($iniin+$iniex)==0){$merah='#FFF';}else{$merah='';}
echo '<td style="text-align:right;color:'.$merah.'">'.number_format($iniin+$iniex,0).'</th>'; } ?>
<td style="text-align:right"><?php echo number_format($prdiahlTi+$prdpahlTi+$TBSEHLTi,0) ?></td>
<td style="text-align:right"><?php echo number_format($prdiahiTi+$prdpahiTi+$TBSEHiTi,0) ?></td>
<td style="text-align:right;color:<?php if($var_ffbhil<0){echo $merah;}else{echo '';} ?>"><?php echo number_format($var_ffbhil,0) ?></td>
<td style="text-align:right"><?php echo number_format($prdiasdTi+$prdpasdTi+$TBSEsdTi,0) ?></td>
<td style="text-align:right"><?php echo number_format($prdiasbTi+$prdpasbTi+$TBSEslTi+$TBSEsdTi,0) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_ffbhi) ?>;color:<?php echo  fn_font($ach_ffbhi) ?>"><?php echo number_format($ach_ffbhi,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_ffbsd) ?>;color:<?php echo  fn_font($ach_ffbsd) ?>"><?php echo number_format($ach_ffbsd,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_ffbsb) ?>;color:<?php echo  fn_font($ach_ffbsb) ?>"><?php echo number_format($ach_ffbsb,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($grw_ffbsd) ?>;color:<?php echo  fn_font($grw_ffbsd) ?>"><?php echo number_format($grw_ffbsd,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($grw_ffbsb) ?>;color:<?php echo  fn_font($grw_ffbsb) ?>"><?php echo number_format($grw_ffbsb,2) ?></td>
<tr style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center;background:#FFF2CC;font-weight:bold"></td>
<td width="2%" style="background:#FFF2CC;font-weight:bold">1.1</td><td colspan="2" style="background:#FFF2CC;font-weight:bold">FFB Internal</td>
<td style="vertical-align:middle;text-align:center;background:#FFF2CC;font-weight:bold">Ton</td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($prdiasdTL+$prdpasdTL,0) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($prdiasbTL+$prdpasbTL,0) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($prdibhiBG+$prdpbhiBG,0) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($prdibsdBG+$prdpbsdBG,0) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($prdibsbBG+$prdpbsbBG,0) ?></td>
<?php if($w0<=4){$wa = 1; $wb = 4;}else{$wa = $w0-3; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $ini = 'tgl'.$ms; if($ms==1){$m = 1;}else{$m=$ms-1;} $lalu = 'tgl'.$m;
$Crh = mysqli_query($conn, "SELECT sum($ini) as ini, sum($lalu) as lalu  FROM db_produksi_aktual_harian where 
tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='PRDT' ");	
while ($cr = mysqli_fetch_array($Crh)){$ini = $cr['ini']; $lalu = $cr['lalu']; }
if($ini<$lalu and $ini<>0){$merah = '#F00';}elseif($ini==0){$merah='#FFF';}else{$merah='';}
echo '<td style="text-align:right;color:'.$merah.';background:#FFF2CC;font-weight:bold">'.number_format($ini,0).'</th>'; } ?>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($prdiahlTi+$prdpahlTi,0) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($prdiahiTi+$prdpahiTi,0) ?></td>
<td style="text-align:right;color:<?php if($var_ftlhil<0){echo $merah;}else{echo '';} ?>;background:#FFF2CC;font-weight:bold"><?php echo number_format($var_ftlhil,0) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($prdiasdTi+$prdpasdTi,0) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($prdiasbTi+$prdpasbTi,0) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_ftlhi) ?>;color:<?php echo  fn_font($ach_ftlhi) ?>"><?php echo number_format($ach_ftlhi,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_ftlsd) ?>;color:<?php echo  fn_font($ach_ftlsd) ?>"><?php echo number_format($ach_ftlsd,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_ftlsb) ?>;color:<?php echo  fn_font($ach_ftlsb) ?>"><?php echo number_format($ach_ftlsb,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($grw_ftlsd) ?>;color:<?php echo  fn_font($grw_ftlsd) ?>"><?php echo number_format($grw_ftlsd,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($grw_ftlsb) ?>;color:<?php echo  fn_font($grw_ftlsb) ?>"><?php echo number_format($grw_ftlsb,2) ?></td>
<tr style="border: 1px solid black">

<td style="vertical-align:middle;text-align:center"></td>
<td></td><td width="1%">-</td><td>Inti</td>
<td style="vertical-align:middle;text-align:center">Ton</td>
<td style="text-align:right"><?php echo number_format($prdiasdTL,0) ?></td>
<td style="text-align:right"><?php echo number_format($prdiasbTL,0) ?></td>
<td style="text-align:right"><?php echo number_format($prdibhiBG,0) ?></td>
<td style="text-align:right"><?php echo number_format($prdibsdBG,0) ?></td>
<td style="text-align:right"><?php echo number_format($prdibsbBG,0) ?></td>
<?php if($w0<=4){$wa = 1; $wb = 4;}else{$wa = $w0-3; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $ini = 'tgl'.$ms; if($ms==1){$m = 1;}else{$m=$ms-1;} $lalu = 'tgl'.$m;
$Crh = mysqli_query($conn, "SELECT sum($ini) as ini, sum($lalu) as lalu  FROM db_produksi_aktual_harian where 
tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and status='INTI' and id_detail='PRDT' ");	
while ($cr = mysqli_fetch_array($Crh)){$ini = $cr['ini']; $lalu = $cr['lalu']; }
if($ini<$lalu and $ini<>0){$merah = '#F00';}elseif($ini==0){$merah='#FFF';}else{$merah='';}
echo '<td style="text-align:right;color:'.$merah.'">'.number_format($ini,0).'</th>'; } ?>
<td style="text-align:right"><?php echo number_format($prdiahlTi,0) ?></td>
<td style="text-align:right"><?php echo number_format($prdiahiTi,0) ?></td>
<td style="text-align:right;color:<?php if($var_ftihil<0){echo $merah;}else{echo '';} ?>"><?php echo number_format($var_ftihil,0) ?></td>
<td style="text-align:right"><?php echo number_format($prdiasdTi,0) ?></td>
<td style="text-align:right"><?php echo number_format($prdiasbTi,0) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_ftihi) ?>;color:<?php echo  fn_font($ach_ftihi) ?>"><?php echo number_format($ach_ftihi,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_ftisd) ?>;color:<?php echo  fn_font($ach_ftisd) ?>"><?php echo number_format($ach_ftisd,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_ftisb) ?>;color:<?php echo  fn_font($ach_ftisb) ?>"><?php echo number_format($ach_ftisb,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($grw_ftisd) ?>;color:<?php echo  fn_font($grw_ftisd) ?>"><?php echo number_format($grw_ftisd,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($grw_ftisb) ?>;color:<?php echo  fn_font($grw_ftisb) ?>"><?php echo number_format($grw_ftisb,2) ?></td>
<tr style="border: 1px solid black">	
<td style="vertical-align:middle;text-align:center"></td>
<td></td><td>-</td><td>Plasma</td>
<td style="vertical-align:middle;text-align:center">Ton</td>
<td style="text-align:right"><?php echo number_format($prdpasdTL,0) ?></td>
<td style="text-align:right"><?php echo number_format($prdpasbTL,0) ?></td>
<td style="text-align:right"><?php echo number_format($prdpbhiBG,0) ?></td>
<td style="text-align:right"><?php echo number_format($prdpbsdBG,0) ?></td>
<td style="text-align:right"><?php echo number_format($prdpbsbBG,0) ?></td>
<?php if($w0<=4){$wa = 1; $wb = 4;}else{$wa = $w0-3; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $ini = 'tgl'.$ms; if($ms==1){$m = 1;}else{$m=$ms-1;} $lalu = 'tgl'.$m;
$Crh = mysqli_query($conn, "SELECT sum($ini) as ini, sum($lalu) as lalu  FROM db_produksi_aktual_harian where 
tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and status='PLASMA' and id_detail='PRDT' ");	
while ($cr = mysqli_fetch_array($Crh)){$ini = $cr['ini']; $lalu = $cr['lalu']; }
if($ini<$lalu and $ini<>0){$merah = '#F00';}elseif($ini==0){$merah='#FFF';}else{$merah='';}
echo '<td style="text-align:right;color:'.$merah.'">'.number_format($ini,0).'</th>'; } ?>
<td style="text-align:right"><?php echo number_format($prdpahlTi,0) ?></td>
<td style="text-align:right"><?php echo number_format($prdpahiTi,0) ?></td>
<td style="text-align:right;color:<?php if($var_ftphil<0){echo $merah;}else{echo '';} ?>"><?php echo number_format($var_ftphil,0) ?></td>
<td style="text-align:right"><?php echo number_format($prdpasdTi,0) ?></td>
<td style="text-align:right"><?php echo number_format($prdpasbTi,0) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_ftphi) ?>;color:<?php echo  fn_font($ach_ftphi) ?>"><?php echo number_format($ach_ftphi,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_ftpsd) ?>;color:<?php echo  fn_font($ach_ftpsd) ?>"><?php echo number_format($ach_ftpsd,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_ftpsb) ?>;color:<?php echo  fn_font($ach_ftpsb) ?>"><?php echo number_format($ach_ftpsb,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($grw_ftpsd) ?>;color:<?php echo  fn_font($grw_ftpsd) ?>"><?php echo number_format($grw_ftpsd,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($grw_ftpsb) ?>;color:<?php echo  fn_font($grw_ftpsb) ?>"><?php echo number_format($grw_ftpsb,2) ?></td>
<tr style="border: 1px solid black">	

<td style="vertical-align:middle;text-align:center"></td>
<td>1.2</td><td colspan="2">FFB External</td>
<td style="vertical-align:middle;text-align:center">Ton</td>
<td style="text-align:right"><?php echo number_format($TBSEsdTL,0) ?></td>
<td style="text-align:right"><?php echo number_format($TBSEslTL+$TBSEsdTL,0) ?></td>
<td style="text-align:right"><?php echo number_format($TBSEHiBG,0) ?></td>
<td style="text-align:right"><?php echo number_format($TBSEsdBG,0) ?></td>
<td style="text-align:right"><?php echo number_format($TBSEslBG+$TBSEsdBG,0) ?></td>
<?php if($w0<=4){$wa = 1; $wb = 4;}else{$wa = $w0-3; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $ini = 'tgl'.$ms; if($ms==1){$m = 1;}else{$m=$ms-1;} $lalu = 'tgl'.$m;
$Crh = mysqli_query($conn, "SELECT sum($ini) as ini, sum($lalu) as lalu  FROM db_mill where 
tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='TBSE' ");	
while ($cr = mysqli_fetch_array($Crh)){$ini = $cr['ini']; $lalu = $cr['lalu']; }
if($ini<$lalu and $ini<>0){$merah = '#F00';}elseif($ini==0){$merah='#FFF';}else{$merah='';}
echo '<td style="text-align:right;color:'.$merah.'">'.number_format($ini,0).'</th>'; } ?>
<td style="text-align:right"><?php echo number_format($TBSEHLTi,0) ?></td>
<td style="text-align:right"><?php echo number_format($TBSEHiTi,0) ?></td>
<td style="text-align:right;color:<?php if($var_ftehil<0){echo $merah;}else{echo '';} ?>"><?php echo number_format($var_ftehil,0) ?></td>
<td style="text-align:right"><?php echo number_format($TBSEsdTi,0) ?></td>
<td style="text-align:right"><?php echo number_format($TBSEslTi+$TBSEsdTi,0) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_ftehi) ?>;color:<?php echo  fn_font($ach_ftehi) ?>"><?php echo number_format($ach_ftehi,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_ftesd) ?>;color:<?php echo  fn_font($ach_ftesd) ?>"><?php echo number_format($ach_ftesd,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_ftesb) ?>;color:<?php echo  fn_font($ach_ftesb) ?>"><?php echo number_format($ach_ftesb,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($grw_ftesd) ?>;color:<?php echo  fn_font($grw_ftesd) ?>"><?php echo number_format($grw_ftesd,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($grw_ftesb) ?>;color:<?php echo  fn_font($grw_ftesb) ?>"><?php echo number_format($grw_ftesb,2) ?></td>
<tr style="border: 1px solid black">

<td style="vertical-align:middle;text-align:center">2</td>
<td colspan="3">TBS Olah</td>
<td style="vertical-align:middle;text-align:center">Ton</td>
<td style="text-align:right"><?php echo number_format($TOLHsdTL,0) ?></td>
<td style="text-align:right"><?php echo number_format($TOLHslTL+$TOLHsdTL,0) ?></td>
<td style="text-align:right"><?php echo number_format($TOLHHiBG,0) ?></td>
<td style="text-align:right"><?php echo number_format($TOLHsdBG,0) ?></td>
<td style="text-align:right"><?php echo number_format($TOLHslBG+$TOLHsdBG,0) ?></td>
<?php if($w0<=4){$wa = 1; $wb = 4;}else{$wa = $w0-3; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $ini = 'tgl'.$ms; if($ms==1){$m = 1;}else{$m=$ms-1;} $lalu = 'tgl'.$m;
$Crh = mysqli_query($conn, "SELECT sum($ini) as ini, sum($lalu) as lalu  FROM db_mill where 
tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='TOLH' ");	
while ($cr = mysqli_fetch_array($Crh)){$ini = $cr['ini']; $lalu = $cr['lalu']; }
if($ini<$lalu and $ini<>0){$merah = '#F00';}elseif($ini==0){$merah='#FFF';}else{$merah='';}
echo '<td style="text-align:right;color:'.$merah.'">'.number_format($ini,0).'</th>'; } ?>
<td style="text-align:right"><?php echo number_format($TOLHHLTi,0) ?></td>
<td style="text-align:right"><?php echo number_format($TOLHHiTi,0) ?></td>
<td style="text-align:right;color:<?php if($var_tbohil<0){echo $merah;}else{echo '';} ?>"><?php echo number_format($var_tbohil,0) ?></td>
<td style="text-align:right"><?php echo number_format($TOLHsdTi,0) ?></td>
<td style="text-align:right"><?php echo number_format($TOLHslTi+$TOLHsdTi,0) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_tbohi) ?>;color:<?php echo  fn_font($ach_tbohi) ?>"><?php echo number_format($ach_tbohi,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_tbosd) ?>;color:<?php echo  fn_font($ach_tbosd) ?>"><?php echo number_format($ach_tbosd,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_tbosb) ?>;color:<?php echo  fn_font($ach_tbosb) ?>"><?php echo number_format($ach_tbosb,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($grw_tbosd) ?>;color:<?php echo  fn_font($grw_tbosd) ?>"><?php echo number_format($grw_tbosd,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($grw_tbosb) ?>;color:<?php echo  fn_font($grw_tbosb) ?>"><?php echo number_format($grw_tbosb,2) ?></td>
<tr style="border: 1px solid black">

<td style="vertical-align:middle;text-align:center">3</td>
<td colspan="3">Palm Product</td>
<td style="vertical-align:middle;text-align:center">Ton</td>
<td style="text-align:right"><?php echo number_format($CPOKsdTL+$KRNLsdTL,0) ?></td>
<td style="text-align:right"><?php echo number_format($CPOKsdTL+$CPOKslTL+$KRNLsdTL+$KRNLslTL,0) ?></td>
<td style="text-align:right"><?php echo number_format($CPOKHiBG+$KRNLHiBG,0) ?></td>
<td style="text-align:right"><?php echo number_format($CPOKsdBG+$KRNLsdBG,0) ?></td>
<td style="text-align:right"><?php echo number_format($CPOKsdBG+$CPOKslBG+$KRNLsdBG+$KRNLslBG,0) ?></td>
<?php if($w0<=4){$wa = 1; $wb = 4;}else{$wa = $w0-3; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $ini = 'tgl'.$ms; if($ms==1){$m = 1;}else{$m=$ms-1;} $lalu = 'tgl'.$m;
$Crh1 = mysqli_query($conn, "SELECT sum($ini) as ini, sum($lalu) as lalu  FROM db_mill where 
tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='CPOK' ");	
$Crh2 = mysqli_query($conn, "SELECT sum($ini) as ini, sum($lalu) as lalu  FROM db_mill where 
tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='KRNL' ");
while ($cr1 = mysqli_fetch_array($Crh1)){$iniin = $cr1['ini']; $laluin = $cr1['lalu']; }
while ($cr2 = mysqli_fetch_array($Crh2)){$iniex = $cr2['ini']; $laluex = $cr2['lalu']; }
if(($iniin+$iniex)<($laluin+$laluex) and ($iniin+$iniex)<>0){$merah = '#F00';}elseif(($iniin+$iniex)==0){$merah='#FFF';}else{$merah='';}
echo '<td style="text-align:right;color:'.$merah.'">'.number_format($iniin+$iniex,0).'</th>'; } ?>
<td style="text-align:right"><?php echo number_format($CPOKHLTi+$KRNLHLTi,0) ?></td>
<td style="text-align:right"><?php echo number_format($CPOKHiTi+$KRNLHiTi,0) ?></td>
<td style="text-align:right;color:<?php if($var_plmhil<0){echo $merah;}else{echo '';} ?>"><?php echo number_format($var_plmhil,0) ?></td>
<td style="text-align:right"><?php echo number_format($CPOKsdTi+$KRNLsdTi,0) ?></td>
<td style="text-align:right"><?php echo number_format($CPOKsdTi+$CPOKslTi+$KRNLsdTi+$KRNLslTi,0) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_plmhi) ?>;color:<?php echo  fn_font($ach_plmhi) ?>"><?php echo number_format($ach_plmhi,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_plmsd) ?>;color:<?php echo  fn_font($ach_plmsd) ?>"><?php echo number_format($ach_plmsd,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_plmsb) ?>;color:<?php echo  fn_font($ach_plmsb) ?>"><?php echo number_format($ach_plmsb,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($grw_plmsd) ?>;color:<?php echo  fn_font($grw_plmsd) ?>"><?php echo number_format($grw_plmsd,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($grw_plmsb) ?>;color:<?php echo  fn_font($grw_plmsb) ?>"><?php echo number_format($grw_plmsb,2) ?></td>
<tr style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center;background:#FFF2CC;font-weight:bold"></td>
<td style="background:#FFF2CC;font-weight:bold">3.1</td><td colspan="2" style="background:#FFF2CC;font-weight:bold">CPO</td>
<td style="vertical-align:middle;text-align:center;background:#FFF2CC;font-weight:bold">Ton</td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($CPOKsdTL,0) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($CPOKslTL+$CPOKsdTL,0) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($CPOKHiBG,0) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($CPOKsdBG,0) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($CPOKslBG+$CPOKsdBG,0) ?></td>
<?php if($w0<=4){$wa = 1; $wb = 4;}else{$wa = $w0-3; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $ini = 'tgl'.$ms; if($ms==1){$m = 1;}else{$m=$ms-1;} $lalu = 'tgl'.$m;
$Crh = mysqli_query($conn, "SELECT sum($ini) as ini, sum($lalu) as lalu  FROM db_mill where 
tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='CPOK' ");	
while ($cr = mysqli_fetch_array($Crh)){$ini = $cr['ini']; $lalu = $cr['lalu']; }
if($ini<$lalu and $ini<>0){$merah = '#F00';}elseif($ini==0){$merah='#FFF';}else{$merah='';}
echo '<td style="text-align:right;color:'.$merah.';background:#FFF2CC;font-weight:bold">'.number_format($ini,0).'</th>'; } ?>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($CPOKHLTi,0) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($CPOKHiTi,0) ?></td>
<td style="text-align:right;color:<?php if($var_cpohil<0){echo $merah;}else{echo '';} ?>;background:#FFF2CC;font-weight:bold"><?php echo number_format($var_cpohil,0) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($CPOKsdTi,0) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($CPOKslTi+$CPOKsdTi,0) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_cpohi) ?>;color:<?php echo  fn_font($ach_cpohi) ?>"><?php echo number_format($ach_cpohi,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_cposd) ?>;color:<?php echo  fn_font($ach_cposd) ?>"><?php echo number_format($ach_cposd,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_cposb) ?>;color:<?php echo  fn_font($ach_cposb) ?>"><?php echo number_format($ach_cposb,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($grw_cposd) ?>;color:<?php echo  fn_font($grw_cposd) ?>"><?php echo number_format($grw_cposd,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($grw_cposb) ?>;color:<?php echo  fn_font($grw_cposb) ?>"><?php echo number_format($grw_cposb,2) ?></td>
<tr style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center"></td>
<td>3.2</td><td colspan="2">Kernel</td>
<td style="vertical-align:middle;text-align:center">Ton</td>
<td style="text-align:right"><?php echo number_format($KRNLsdTL,0) ?></td>
<td style="text-align:right"><?php echo number_format($KRNLslTL+$KRNLsdTL,0) ?></td>
<td style="text-align:right"><?php echo number_format($KRNLHiBG,0) ?></td>
<td style="text-align:right"><?php echo number_format($KRNLsdBG,0) ?></td>
<td style="text-align:right"><?php echo number_format($KRNLslBG+$KRNLsdBG,0) ?></td>
<?php if($w0<=4){$wa = 1; $wb = 4;}else{$wa = $w0-3; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $ini = 'tgl'.$ms; if($ms==1){$m = 1;}else{$m=$ms-1;} $lalu = 'tgl'.$m;
$Crh = mysqli_query($conn, "SELECT sum($ini) as ini, sum($lalu) as lalu  FROM db_mill where 
tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='KRNL' ");	
while ($cr = mysqli_fetch_array($Crh)){$ini = $cr['ini']; $lalu = $cr['lalu']; }
if($ini<$lalu and $ini<>0){$merah='#F00';}elseif($ini==0){$merah='#FFF';}else{$merah='';}
echo '<td style="text-align:right;color:'.$merah.'">'.number_format($ini,0).'</th>'; } ?>
<td style="text-align:right"><?php echo number_format($KRNLHLTi,0) ?></td>
<td style="text-align:right"><?php echo number_format($KRNLHiTi,0) ?></td>
<td style="text-align:right;color:<?php if($var_kerhil<0){echo $merah;}else{echo '';} ?>"><?php echo number_format($var_kerhil,0) ?></td>
<td style="text-align:right"><?php echo number_format($KRNLsdTi,0) ?></td>
<td style="text-align:right"><?php echo number_format($KRNLslTi+$KRNLsdTi,0) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_kerhi) ?>;color:<?php echo  fn_font($ach_kerhi) ?>"><?php echo number_format($ach_kerhi,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_kersd) ?>;color:<?php echo  fn_font($ach_kersd) ?>"><?php echo number_format($ach_kersd,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_kersb) ?>;color:<?php echo  fn_font($ach_kersb) ?>"><?php echo number_format($ach_kersb,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($grw_kersd) ?>;color:<?php echo  fn_font($grw_kersd) ?>"><?php echo number_format($grw_kersd,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($grw_kersb) ?>;color:<?php echo  fn_font($grw_kersb) ?>"><?php echo number_format($grw_kersb,2) ?></td>
<tr style="border: 1px solid black">

<td style="vertical-align:middle;text-align:center">4</td>
<td colspan="3">Extraction</td>
<td style="vertical-align:middle;text-align:center">%</td>
<td style="text-align:right"><?php echo number_format((($CPOKsdTL/$TOLHsdTL)*100)+(($KRNLsdTL/$TOLHsdTL)*100),2) ?></td>
<td style="text-align:right"><?php echo number_format(((($CPOKslTL+$CPOKsdTL)/($TOLHslTL+$TOLHsdTL))*100)+((($KRNLslTL+$KRNLsdTL)/($TOLHslTL+$TOLHsdTL))*100),2) ?></td>
<td style="text-align:right"><?php echo number_format((($CPOKHiBG/$TOLHHiBG)*100)+(($KRNLHiBG/$TOLHHiBG)*100),2) ?></td>
<td style="text-align:right"><?php echo number_format((($CPOKsdBG/$TOLHsdBG)*100)+(($KRNLsdBG/$TOLHsdBG)*100),2) ?></td>
<td style="text-align:right"><?php echo number_format(((($CPOKslBG+$CPOKsdBG)/($TOLHslBG+$TOLHsdBG))*100)+((($KRNLslBG+$KRNLsdBG)/($TOLHslBG+$TOLHsdBG))*100),2) ?></td>
<?php if($w0<=4){$wa = 1; $wb = 4;}else{$wa = $w0-3; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $ini = 'tgl'.$ms; if($ms==1){$m = 1;}else{$m=$ms-1;} $lalu = 'tgl'.$m;
$Crh = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Aktual' and id_detail='TOLH' THEN $ini ELSE 0 END) AS tolhini,
						SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Aktual' and id_detail='CPOK' THEN $ini ELSE 0 END) AS cpokini,
						SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Aktual' and id_detail='KRNL' THEN $ini ELSE 0 END) AS krnlini,
						SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Aktual' and id_detail='TOLH' THEN $lalu ELSE 0 END) AS tolhlalu,
						SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Aktual' and id_detail='CPOK' THEN $lalu ELSE 0 END) AS cpoklalu,
						SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Aktual' and id_detail='KRNL' THEN $lalu ELSE 0 END) AS krnllalu																																			
                        FROM db_mill ");		
while ($cr = mysqli_fetch_array($Crh)){$tolhini = $cr['tolhini']; $cpokini = $cr['cpokini']; $krnlini = $cr['krnlini']; $tolhlalu = $cr['tolhlalu']; $cpoklalu = $cr['cpoklalu']; $krnllalu = $cr['krnllalu']; }
$plmini = (($cpokini/$tolhini)*100)+(($krnlini/$tolhini)*100); $plmlalu = (($cpoklalu/$tolhlalu)*100)+(($krnllalu/$tolhlalu)*100);
if($plmini<$plmlalu and $plmini<>0){$merah = '#F00';}elseif($plmini==0){$merah='#FFF';}else{$merah='';}
echo '<td style="text-align:right;color:'.$merah.'">'.number_format($plmini,2).'</th>'; } ?>
<td style="text-align:right"><?php echo number_format((($CPOKHLTi/$TOLHHLTi)*100)+(($KRNLHLTi/$TOLHHLTi)*100),2) ?></td>
<td style="text-align:right"><?php echo number_format((($CPOKHiTi/$TOLHHiTi)*100)+(($KRNLHiTi/$TOLHHiTi)*100),2) ?></td>
<td style="text-align:right;color:<?php if(((($CPOKHiTi/$TOLHHiTi)*100)-(($CPOKHLTi/$TOLHHLTi)*100)+(($KRNLHiTi/$TOLHHiTi)*100)-(($KRNLHLTi/$TOLHHLTi)*100))<0){echo $merah;}else{echo '';} ?>"><?php echo number_format((($CPOKHiTi/$TOLHHiTi)*100)-(($CPOKHLTi/$TOLHHLTi)*100)+(($KRNLHiTi/$TOLHHiTi)*100)-(($KRNLHLTi/$TOLHHLTi)*100),2) ?></td>
<td style="text-align:right"><?php echo number_format((($CPOKsdTi/$TOLHsdTi)*100)+(($KRNLsdTi/$TOLHsdTi)*100),2) ?></td>
<td style="text-align:right"><?php echo number_format(((($CPOKslTi+$CPOKsdTi)/($TOLHslTi+$TOLHsdTi))*100)+((($KRNLslTi+$KRNLsdTi)/($TOLHslTi+$TOLHsdTi))*100),2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_exthi) ?>;color:<?php echo  fn_font($ach_exthi) ?>"><?php echo number_format($ach_exthi,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_extsd) ?>;color:<?php echo  fn_font($ach_extsd) ?>"><?php echo number_format($ach_extsd,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_extsb) ?>;color:<?php echo  fn_font($ach_extsb) ?>"><?php echo number_format($ach_extsb,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($grw_extsd) ?>;color:<?php echo  fn_font($grw_extsd) ?>"><?php echo number_format($grw_extsd,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($grw_extsb) ?>;color:<?php echo  fn_font($grw_extsb) ?>"><?php echo number_format($grw_extsb,2) ?></td>
<tr style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center;background:#FFF2CC;font-weight:bold"></td>
<td style="background:#FFF2CC;font-weight:bold">4.1</td><td colspan="2" style="background:#FFF2CC;font-weight:bold">OER</td>
<td style="vertical-align:middle;text-align:center;background:#FFF2CC;font-weight:bold">%</td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format(($CPOKsdTL/$TOLHsdTL)*100,2) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format((($CPOKslTL+$CPOKsdTL)/($TOLHslTL+$TOLHsdTL))*100,2) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format(($CPOKHiBG/$TOLHHiBG)*100,2) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format(($CPOKsdBG/$TOLHsdBG)*100,2) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format((($CPOKslBG+$CPOKsdBG)/($TOLHslBG+$TOLHsdBG))*100,2) ?></td>
<?php if($w0<=4){$wa = 1; $wb = 4;}else{$wa = $w0-3; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $ini = 'tgl'.$ms; if($ms==1){$m = 1;}else{$m=$ms-1;} $lalu = 'tgl'.$m;
$Crh = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Aktual' and id_detail='TOLH' THEN $ini ELSE 0 END) AS tolhini,
						SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Aktual' and id_detail='CPOK' THEN $ini ELSE 0 END) AS cpokini,
						SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Aktual' and id_detail='TOLH' THEN $lalu ELSE 0 END) AS tolhlalu,
						SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Aktual' and id_detail='CPOK' THEN $lalu ELSE 0 END) AS cpoklalu																																			
                        FROM db_mill ");		
while ($cr = mysqli_fetch_array($Crh)){$tolhini = $cr['tolhini']; $cpokini = $cr['cpokini']; $tolhlalu = $cr['tolhlalu']; $cpoklalu = $cr['cpoklalu']; }
$oerini = ($cpokini/$tolhini)*100; $oerlalu = ($cpoklalu/$tolhlalu)*100;
if($oerini<$oerlalu and $oerini<>0){$merah = '#F00';}elseif($oerini==0){$merah='#FFF';}else{$merah='';}
echo '<td style="text-align:right;color:'.$merah.';background:#FFF2CC;font-weight:bold">'.number_format($oerini,2).'</th>'; } ?>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format(($CPOKHLTi/$TOLHHLTi)*100,2) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format(($CPOKHiTi/$TOLHHiTi)*100,2) ?></td>
<td style="text-align:right;color:<?php if($var_oerhil<0){echo $merah;}else{echo '';} ?>;background:#FFF2CC;font-weight:bold"><?php echo number_format($var_oerhil,2) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format(($CPOKsdTi/$TOLHsdTi)*100,2) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format((($CPOKslTi+$CPOKsdTi)/($TOLHslTi+$TOLHsdTi))*100,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_oerhi) ?>;color:<?php echo  fn_font($ach_oerhi) ?>"><?php echo number_format($ach_oerhi,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_oersd) ?>;color:<?php echo  fn_font($ach_oersd) ?>"><?php echo number_format($ach_oersd,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_oersb) ?>;color:<?php echo  fn_font($ach_oersb) ?>"><?php echo number_format($ach_oersb,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($grw_oersd) ?>;color:<?php echo  fn_font($grw_oersd) ?>"><?php echo number_format($grw_oersd,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($grw_oersb) ?>;color:<?php echo  fn_font($grw_oersb) ?>"><?php echo number_format($grw_oersb,2) ?></td>
<tr style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center"></td>
<td>4.2</td><td colspan="2">KER</td>
<td style="vertical-align:middle;text-align:center">%</td>
<td style="text-align:right"><?php echo number_format(($KRNLsdTL/$TOLHsdTL)*100,2) ?></td>
<td style="text-align:right"><?php echo number_format((($KRNLslTL+$KRNLsdTL)/($TOLHslTL+$TOLHsdTL))*100,2) ?></td>
<td style="text-align:right"><?php echo number_format(($KRNLHiBG/$TOLHHiBG)*100,2) ?></td>
<td style="text-align:right"><?php echo number_format(($KRNLsdBG/$TOLHsdBG)*100,2) ?></td>
<td style="text-align:right"><?php echo number_format((($KRNLslBG+$KRNLsdBG)/($TOLHslBG+$TOLHsdBG))*100,2) ?></td>
<?php if($w0<=4){$wa = 1; $wb = 4;}else{$wa = $w0-3; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $ini = 'tgl'.$ms; if($ms==1){$m = 1;}else{$m=$ms-1;} $lalu = 'tgl'.$m;
$Crh = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Aktual' and id_detail='TOLH' THEN $ini ELSE 0 END) AS tolhini,
						SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Aktual' and id_detail='KRNL' THEN $ini ELSE 0 END) AS krnlini,
						SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Aktual' and id_detail='TOLH' THEN $lalu ELSE 0 END) AS tolhlalu,
						SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Aktual' and id_detail='KRNL' THEN $lalu ELSE 0 END) AS krnllalu																																			
                        FROM db_mill ");		
while ($cr = mysqli_fetch_array($Crh)){$tolhini = $cr['tolhini']; $krnlini = $cr['krnlini']; $tolhlalu = $cr['tolhlalu']; $krnllalu = $cr['krnllalu']; }
$kerini = ($krnlini/$tolhini)*100; $kerlalu = ($krnllalu/$tolhlalu)*100;
if($kerini<$kerlalu and $kerini<>0){$merah = '#F00';}elseif($kerini==0){$merah='#FFF';}else{$merah='';}
echo '<td style="text-align:right;color:'.$merah.'">'.number_format($kerini,2).'</th>'; } ?>
<td style="text-align:right"><?php echo number_format(($KRNLHLTi/$TOLHHLTi)*100,2) ?></td>
<td style="text-align:right"><?php echo number_format(($KRNLHiTi/$TOLHHiTi)*100,2) ?></td>
<td style="text-align:right;color:<?php if($var_kkrhil<0){echo $merah;}else{echo '';} ?>"><?php echo number_format($var_kkrhil,2) ?></td>
<td style="text-align:right"><?php echo number_format(($KRNLsdTi/$TOLHsdTi)*100,2) ?></td>
<td style="text-align:right"><?php echo number_format((($KRNLslTi+$KRNLsdTi)/($TOLHslTi+$TOLHsdTi))*100,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_kkrhi) ?>;color:<?php echo  fn_font($ach_kkrhi) ?>"><?php echo number_format($ach_kkrhi,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_kkrsd) ?>;color:<?php echo  fn_font($ach_kkrsd) ?>"><?php echo number_format($ach_kkrsd,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($ach_kkrsb) ?>;color:<?php echo  fn_font($ach_kkrsb) ?>"><?php echo number_format($ach_kkrsb,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($grw_kkrsd) ?>;color:<?php echo  fn_font($grw_kkrsd) ?>"><?php echo number_format($grw_kkrsd,2) ?></td>
<td style="text-align:right;background-color:<?php echo bg_grwn($grw_kkrsb) ?>;color:<?php echo  fn_font($grw_kkrsb) ?>"><?php echo number_format($grw_kkrsb,2) ?></td>
<tr style="border: 1px solid black">

<td style="vertical-align:middle;text-align:center">5</td>
<td colspan="4">Mill Management</td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<?php for($i = 1; $i<=4;$i++){ 
echo '<td style="text-align:right"></th>';
 } ?>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<tr style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center"></td>
<td>5.1</td><td colspan="2">Restan Olah</td>
<td style="vertical-align:middle;text-align:center">Ton</td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<?php if($w0<=4){$wa = 1; $wb = 4;}else{$wa = $w0-3; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $ini = 'tgl'.$ms; if($ms==1){$m = 1;}else{$m=$ms-1;} $lalu = 'tgl'.$m;
$Crh = mysqli_query($conn, "SELECT sum($ini) as ini, sum($lalu) as lalu  FROM db_mill where 
tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='RSOL' ");	
while ($cr = mysqli_fetch_array($Crh)){$ini = $cr['ini']; $lalu = $cr['lalu']; }
if($ini<$lalu and $ini<>0){$merah = '#F00';}elseif($ini==0){$merah='#FFF';}else{$merah='';}
echo '<td style="text-align:right;color:'.$merah.'">'.number_format($ini,0).'</th>'; } ?>
<td style="text-align:right"><?php echo number_format($RSOLHLTi,0) ?></td>
<td style="text-align:right"><?php echo number_format($RSOLHiTi,0) ?></td>
<td style="text-align:right;color:<?php if(($RSOLHiTi-$RSOLHLTi)<0){echo $merah;}else{echo '';} ?>"><?php echo number_format($RSOLHiTi-$RSOLHLTi,0) ?></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<tr style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center;background:#FFF2CC;font-weight:bold"></td>
<td style="background:#FFF2CC;font-weight:bold">5.2</td><td colspan="2" style="background:#FFF2CC;font-weight:bold">Utilitas</td>
<td style="vertical-align:middle;text-align:center;background:#FFF2CC;font-weight:bold">%</td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($utlsdhi,2) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($utlsdbi,2) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($tpha,2) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($tpha,2) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($tpha,2) ?></td>
<?php $bgt = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and mill='$pu' and ket='Budget' and id_detail='TPHT' THEN budget ELSE 0 END) AS tpht,
						SUM(CASE WHEN tahun='$thn1' and mill='$pu' and ket='Budget' and id_detail='TPHA' THEN budget ELSE 0 END) AS tpha				
                                     FROM db_mill_bgt  ");	
while ($rw3 = mysqli_fetch_array($bgt)){ $tpht=$rw3['tpht']; $tpha=$rw3['tpha']; }	

if($w0<=4){$wa = 1; $wb = 4;}else{$wa = $w0-3; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $ini = 'tgl'.$ms; if($ms==1){$m = 1;}else{$m=$ms-1;} $lalu = 'tgl'.$m;
if(substr($pu,0,3)=='BGA' or substr($pu,0,3)=='REG' or substr($pu,0,3)=='Are' or substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){
	$hrt = hol_mill($pu);}else{ $hrt = 1;}
								 
$Atphhi =  $Thrihi = $Tjamhi = $Ttbshi = 0;
if($pu=='BGA'){
$stot = mysqli_query($conn, "SELECT * FROM db_region where rank='MILL' ");
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
$stot = mysqli_query($conn, "SELECT * FROM db_region where lokasi='$pu' and rank='MILL' ");	
}elseif(substr($pu,0,3)=='REG'){
$stot = mysqli_query($conn, "SELECT * FROM db_region where rg='$pu' and rank='MILL' ");	
}elseif(substr($pu,0,3)=='Are'){
$stot = mysqli_query($conn, "SELECT * FROM db_region where ar='$pu' and rank='MILL' ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$stot = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' and rank='MILL' "); }
while ($atot = mysqli_fetch_array($stot)){ $mill = $atot['nama_region']; //$msum = msum($region);
$dsd = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='TOLH' THEN $ini ELSE 0 END) AS tbohi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='HROL' THEN $ini ELSE 0 END) AS hrohi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='JAMO' THEN $ini ELSE 0 END) AS jmohi					
                                     FROM db_mill  ");									 
while ($rw1 = mysqli_fetch_array($dsd)){ $tbshi=$rw1['tbohi']; $hrihi=$rw1['hrohi']; $jamhi=$rw1['jmohi'];  }
$Thrihi += $hrihi; $Tjamhi += $jamhi; $Ttbshi += $tbshi;
$Atphhi += ($tbshi/$jamhi);
}
$hari_hi = $hrihi/$hrt;
$utihian = ($tbshi/(20*$hari_hi*$tpht))*100;
echo '<td style="text-align:right;background:#FFF2CC;font-weight:bold">'.number_format($utihian,2).'</th>'; } ?>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($utihl,2) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($utihi,2) ?></td>
<td style="text-align:right;color:<?php if(($var_utihihl)<0){echo $merah;}else{echo '';} ?>;background:#FFF2CC;font-weight:bold"><?php echo number_format($var_utihihl,2) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($utisdhi,2) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($utisdbi,2) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format(($utihi/$utihi)*100,2) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format(($utlsdhi/$utisdhi)*100,2) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format(($utlsdbi/$utisdbi)*100,2) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format(($utlsdhi/$utisdhi)*100,2) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format(($utlsdbi/$utisdbi)*100,2) ?></td>
<tr style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center"></td>
<td>5.3</td><td colspan="2">Throughput</td>
<td style="vertical-align:middle;text-align:center">%</td>
<td style="text-align:right"><?php echo number_format($Atphtlsdhi,1) ?></td>
<td style="text-align:right"><?php echo number_format($Atphtlsdbi,1) ?></td>
<td style="text-align:right"><?php echo number_format($tpht,1) ?></td>
<td style="text-align:right"><?php echo number_format($tpht,1) ?></td>
<td style="text-align:right"><?php echo number_format($tpht,1) ?></td>
<?php $bgt = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and mill='$pu' and ket='Budget' and id_detail='TPHT' THEN budget ELSE 0 END) AS tpht,
						SUM(CASE WHEN tahun='$thn1' and mill='$pu' and ket='Budget' and id_detail='TPHA' THEN budget ELSE 0 END) AS tpha				
                                     FROM db_mill_bgt  ");	
while ($rw3 = mysqli_fetch_array($bgt)){ $tpht=$rw3['tpht']; $tpha=$rw3['tpha']; }	

if($w0<=4){$wa = 1; $wb = 4;}else{$wa = $w0-3; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $ini = 'tgl'.$ms; if($ms==1){$m = 1;}else{$m=$ms-1;} $lalu = 'tgl'.$m;
if(substr($pu,0,3)=='BGA' or substr($pu,0,3)=='REG' or substr($pu,0,3)=='Are' or substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){
	$hrt = hol_mill($pu);}else{ $hrt = 1;}
								 
$Atphhi =  $Thrihi = $Tjamhi = $Ttbshi = 0;
if($pu=='BGA'){
$stot = mysqli_query($conn, "SELECT * FROM db_region where rank='MILL' ");
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
$stot = mysqli_query($conn, "SELECT * FROM db_region where lokasi='$pu' and rank='MILL' ");	
}elseif(substr($pu,0,3)=='REG'){
$stot = mysqli_query($conn, "SELECT * FROM db_region where rg='$pu' and rank='MILL' ");	
}elseif(substr($pu,0,3)=='Are'){
$stot = mysqli_query($conn, "SELECT * FROM db_region where ar='$pu' and rank='MILL' ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$stot = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' and rank='MILL' "); }
while ($atot = mysqli_fetch_array($stot)){ $mill = $atot['nama_region']; //$msum = msum($region);
$dsd = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='TOLH' THEN $ini ELSE 0 END) AS tbohi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='HROL' THEN $ini ELSE 0 END) AS hrohi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='JAMO' THEN $ini ELSE 0 END) AS jmohi					
                                     FROM db_mill  ");									 
while ($rw1 = mysqli_fetch_array($dsd)){ $tbshi=$rw1['tbohi']; $hrihi=$rw1['hrohi']; $jamhi=$rw1['jmohi'];  }
$Thrihi += $hrihi; $Tjamhi += $jamhi; $Ttbshi += $tbshi;
$Atphhi += ($tbshi/$jamhi);
}
$hari_hi = $hrihi/$hrt;
$utihian = ($tbshi/(20*$hari_hi*$tpht))*100;
echo '<td style="text-align:right">'.number_format($Atphhi,1).'</th>'; } ?>
<td style="text-align:right"><?php echo number_format($Atphtihl,1) ?></td>
<td style="text-align:right"><?php echo number_format($Atphtihi,1) ?></td>
<td style="text-align:right;color:<?php if(($Atphtihi-$Atphtihl)<0){echo $merah;}else{echo '';} ?>"><?php echo number_format($Atphtihi-$Atphtihl,1) ?></td>
<td style="text-align:right"><?php echo number_format($Atphtisdhi,1) ?></td>
<td style="text-align:right"><?php echo number_format($Atphtisdbi,1) ?></td>
<td style="text-align:right"><?php echo number_format(($Atphtihi/$tpht)*100,2) ?></td>
<td style="text-align:right"><?php echo number_format(($Atphtisdhi/$tpht)*100,2) ?></td>
<td style="text-align:right"><?php echo number_format(($Atphtisdbi/$tpht)*100,2) ?></td>
<td style="text-align:right"><?php echo number_format(($Atphtisdhi/$Atphtlsdhi)*100,2) ?></td>
<td style="text-align:right"><?php echo number_format(($Atphtisdbi/$Atphtlsdbi)*100,2) ?></td>
<tr style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center"></td>
<td>5.4</td><td colspan="2">FFA Production</td>
<td style="vertical-align:middle;text-align:center">%</td>
<td style="text-align:right"><?php echo number_format($cpifsdTL,2) ?></td>
<td style="text-align:right"><?php echo number_format($cpifsbTL,2) ?></td>
<td style="text-align:right">3.50</td>
<td style="text-align:right">3.50</td>
<td style="text-align:right">3.50</td>
<?php if($w0<=4){$wa = 1; $wb = 4;}else{$wa = $w0-3; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $ini = 'tgl'.$ms; if($ms==1){$m = 1;}else{$m=$ms-1;} $lalu = 'tgl'.$m; 

$cposumhi = $kersumhi = $tCFF1 = 0;
if($pu=='BGA'){
$stot = mysqli_query($conn, "SELECT * FROM db_region where rank='MILL' ");
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
$stot = mysqli_query($conn, "SELECT * FROM db_region where lokasi='$pu' and rank='MILL' ");	
}elseif(substr($pu,0,3)=='REG'){
$stot = mysqli_query($conn, "SELECT * FROM db_region where rg='$pu' and rank='MILL' ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$stot = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' and rank='MILL' "); }
while ($atot = mysqli_fetch_array($stot)){ $mill = $atot['nama_region'];
$ary1 = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPOK' THEN $ini ELSE 0 END) AS cpohi FROM db_mill ");
while ($bry1 = mysqli_fetch_array($ary1)){ $cpohi = $bry1['cpohi']; }																											

$ary3 = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPIF' THEN $ini ELSE 0 END) AS CFF1
FROM db_mill ");
while ($bry3 = mysqli_fetch_array($ary3)){ $oCFF1 = $bry3['CFF1']; }
$cposumhi += $cpohi;
$tCFF1 += $cpohi*$oCFF1;
$CFF1 = $tCFF1/$cposumhi;			
} 
echo '<td style="text-align:right">'.number_format($CFF1,2).'</th>';
 } ?>
<td style="text-align:right"><?php echo number_format($cpifhlTi,2) ?></td>
<td style="text-align:right"><?php echo number_format($cpifhiTi,2) ?></td>
<td style="text-align:right;color:<?php if(($cpifhiTi-$cpifhlTi)<0){echo $merah;}else{echo '';} ?>"><?php echo number_format($cpifhiTi-$cpifhlTi,2) ?></td>
<td style="text-align:right"><?php echo number_format($cpifsdTi,2) ?></td>
<td style="text-align:right"><?php echo number_format($cpifsbTi,2) ?></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<tr style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center"></td>
<td>5.5</td><td colspan="3">Stock CPO</td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<?php if($w0<=4){$wa = 1; $wb = 4;}else{$wa = $w0-3; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $ini = 'tgl'.$ms; if($ms==1){$m = 1;}else{$m=$ms-1;} $lalu = 'tgl'.$m;
$Crh1 = mysqli_query($conn, "SELECT sum($ini) as ini, sum($lalu) as lalu  FROM db_mill where 
tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='SINT' ");	
$Crh2 = mysqli_query($conn, "SELECT sum($ini) as ini, sum($lalu) as lalu  FROM db_mill where 
tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='SOTT' ");
while ($cr1 = mysqli_fetch_array($Crh1)){$iniin = $cr1['ini']; $laluin = $cr1['lalu']; }
while ($cr2 = mysqli_fetch_array($Crh2)){$iniex = $cr2['ini']; $laluex = $cr2['lalu']; }
if(($iniin+$iniex)<($laluin+$laluex) and ($iniin+$iniex)<>0){$merah = '#F00';}elseif(($iniin+$iniex)==0){$merah='#FFF';}else{$merah='';}
echo '<td style="text-align:right;color:'.$merah.'">'.number_format($iniin+$iniex,0).'</th>'; } ?>
<td style="text-align:right"><?php echo number_format($stokinsl+$stokoutl,0) ?></td>
<td style="text-align:right"><?php echo number_format($stokinsi+$stokouti,0) ?></td>
<td style="text-align:right;color:<?php if((($stokinsi+$stokouti)-($stokinsl+$stokoutl))<0){echo $merah;}else{echo '';} ?>"><?php echo number_format(($stokinsi+$stokouti)-($stokinsl+$stokoutl),0) ?></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<tr style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center"></td>
<td></td><td>-</td><td width="9%">Inspec (< 4,7%)</td>
<td style="vertical-align:middle;text-align:center">Ton</td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<?php if($w0<=4){$wa = 1; $wb = 4;}else{$wa = $w0-3; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $ini = 'tgl'.$ms; if($ms==1){$m = 1;}else{$m=$ms-1;} $lalu = 'tgl'.$m;
$Crh = mysqli_query($conn, "SELECT sum($ini) as ini, sum($lalu) as lalu  FROM db_mill where 
tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='SINT' ");	
while ($cr = mysqli_fetch_array($Crh)){$ini = $cr['ini']; $lalu = $cr['lalu']; }
if($ini<$lalu and $ini<>0){$merah = '#F00';}elseif($ini==0){$merah='#FFF';}else{$merah='';}
echo '<td style="text-align:right;color:'.$merah.'">'.number_format($ini,0).'</th>'; } ?>
<td style="text-align:right"><?php echo number_format($stokinsl,0) ?></td>
<td style="text-align:right"><?php echo number_format($stokinsi,0) ?></td>
<td style="text-align:right;color:<?php if(($stokinsi-$stokinsl)<0){echo $merah;}else{echo '';} ?>"><?php echo number_format($stokinsi-$stokinsl,0) ?></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<tr style="border: 1px solid black">	
<td style="vertical-align:middle;text-align:center"></td>
<td></td><td>-</td><td style="color:#F00">Outspec (>4,7%)</td>
<td style="vertical-align:middle;text-align:center;color:#F00">Ton</td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<?php if($w0<=4){$wa = 1; $wb = 4;}else{$wa = $w0-3; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $ini = 'tgl'.$ms; if($ms==1){$m = 1;}else{$m=$ms-1;} $lalu = 'tgl'.$m;
$Crh = mysqli_query($conn, "SELECT sum($ini) as ini, sum($lalu) as lalu  FROM db_mill where 
tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='SOTT' ");	
while ($cr = mysqli_fetch_array($Crh)){$ini = $cr['ini']; $lalu = $cr['lalu']; }
if($ini<$lalu and $ini<>0){$merah = '#F00';}elseif($ini==0){$merah='#FFF';}else{$merah='';}
echo '<td style="text-align:right;color:'.$merah.'">'.number_format($ini,0).'</th>'; } ?>
<td style="text-align:right"><?php echo number_format($stokoutl,0) ?></td>
<td style="text-align:right"><?php echo number_format($stokouti,0) ?></td>
<td style="text-align:right;color:<?php if(($stokouti-$stokoutl)<0){echo $merah;}else{echo '';} ?>"><?php echo number_format($stokouti-$stokoutl,0) ?></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<tr style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center"></td>
<td>5.6</td><td colspan="2">Stock Kernel</td>
<td style="vertical-align:middle;text-align:center">Ton</td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<?php if($w0<=4){$wa = 1; $wb = 4;}else{$wa = $w0-3; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $ini = 'tgl'.$ms; if($ms==1){$m = 1;}else{$m=$ms-1;} $lalu = 'tgl'.$m;
$Crh = mysqli_query($conn, "SELECT sum($ini) as ini, sum($lalu) as lalu  FROM db_mill where 
tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='KSTT' ");	
while ($cr = mysqli_fetch_array($Crh)){$ini = $cr['ini']; $lalu = $cr['lalu']; }
if($ini<$lalu and $ini<>0){$merah = '#F00';}elseif($ini==0){$merah='#FFF';}else{$merah='';}
echo '<td style="text-align:right;color:'.$merah.'">'.number_format($ini,0).'</th>'; } ?>
<td style="text-align:right"><?php echo number_format($stokkerl,0) ?></td>
<td style="text-align:right"><?php echo number_format($stokkeri,0) ?></td>
<td style="text-align:right;color:<?php if(($stokkeri-$stokkerl)<0){echo $merah;}else{echo '';} ?>"><?php echo number_format($stokkeri-$stokkerl,0) ?></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<tr style="border: 1px solid black">

<td style="vertical-align:middle;text-align:center">6</td>
<td colspan="3">Tanam Baru</td>
<td style="vertical-align:middle;text-align:center">Ha</td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<tr style="border: 1px solid black">

<td style="vertical-align:middle;text-align:center">7</td>
<td colspan="3">Replanting</td>
<td style="vertical-align:middle;text-align:center"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<tr style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center"></td>
<td>7.1</td><td colspan="2">Tumbang Pokok</td>
<td style="vertical-align:middle;text-align:center">Ha</td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<tr style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center;background:#FFF2CC;font-weight:bold"></td>
<td style="background:#FFF2CC;font-weight:bold">7.2</td><td colspan="2" style="background:#FFF2CC;font-weight:bold">Tanam Replanting</td>
<td style="vertical-align:middle;text-align:center;background:#FFF2CC;font-weight:bold">Ha</td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"></td>
<tr style="border: 1px solid black">

<td style="vertical-align:middle;text-align:center">8</td>
<td colspan="3">Restan TBS</td>
<td style="vertical-align:middle;text-align:center">Ton</td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<?php if($w0<=4){$wa = 1; $wb = 4;}else{$wa = $w0-3; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $ini = 'tgl'.$ms; if($ms==1){$m = 1;}else{$m=$ms-1;} $lalu = 'tgl'.$m;
$Crh = mysqli_query($conn, "SELECT sum($ini) as ini, sum($lalu) as lalu  FROM db_panen where 
tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='RSTN' ");	
while ($cr = mysqli_fetch_array($Crh)){$ini = $cr['ini']; $lalu = $cr['lalu']; }
if($ini>$lalu and $ini<>0){$merah = '#F00';}elseif($ini==0){$merah='#FFF';}else{$merah='';}
echo '<td style="text-align:right;color:'.$merah.'">'.number_format($ini,0).'</th>'; } ?>
<td style="text-align:right"><?php echo number_format($rsthlTi,0) ?></td>
<td style="text-align:right"><?php echo number_format($rsthiTi,0) ?></td>
<td style="text-align:right;color:<?php if(($rsthiTi-$rsthlTi)>0){echo $merah;}else{echo '';} ?>"><?php echo number_format($rsthiTi-$rsthlTi,0) ?></td>
<td style="text-align:right"><?php echo number_format($rstsdTi,0) ?></td>
<td style="text-align:right"><?php echo number_format($rstsbTi,0) ?></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<td style="text-align:right;background-color:#CFF"></td>
<tr style="border: 1px solid black">

<td style="vertical-align:middle;text-align:center">9</td>
<td colspan="3">Rainfall</td>
<td style="vertical-align:middle;text-align:center"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<tr style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center;background:#FFF2CC;font-weight:bold"></td>
<td style="background:#FFF2CC;font-weight:bold">9.1</td><td colspan="2" style="background:#FFF2CC;font-weight:bold">Curah Hujan</td>
<td style="vertical-align:middle;text-align:center;background:#FFF2CC;font-weight:bold">mm</td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($chjsdTL,0) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($chjsbTL,0) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"></td>
<?php if($w0<=4){$wa = 1; $wb = 4;}else{$wa = $w0-3; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $ini = 'tgl'.$ms; if($ms==1){$m = 1;}else{$m=$ms-1;} $lalu = 'tgl'.$m;
$Crh = mysqli_query($conn, "SELECT sum($ini) as ini, sum($lalu) as lalu  FROM db_curah_hujan where 
tahun='$thn1' and periode='$bln1' and ".$ch." and id_detail='CHJN' ");	
while ($cr = mysqli_fetch_array($Crh)){$ini = $cr['ini']; $lalu = $cr['lalu']; }
if($ini>$lalu and $ini<>0){$merah = '#F00';}elseif($ini==0){$merah='#FFF';}else{$merah='';}
echo '<td style="text-align:right;color:'.$merah.';background:#FFF2CC;font-weight:bold">'.number_format($ini,0).'</th>'; } ?>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($chjhlTi,0) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($chjhiTi,0) ?></td>
<td style="text-align:right;color:<?php if(($chjhiTi-$chjhlTi)>0){echo $merah;}else{echo '';} ?>;background:#FFF2CC;font-weight:bold"><?php echo number_format($chjhiTi-$chjhlTi,0) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($chjsdTi,0) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"><?php echo number_format($chjsbTi,0) ?></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"></td>
<td style="text-align:right;background:#FFF2CC;font-weight:bold"></td>
<tr style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center"></td>
<td>9.2</td><td colspan="2">Hari Hujan</td>
<td style="vertical-align:middle;text-align:center">hari</td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<td style="text-align:right"></td>
<tr style="border: 1px solid black">

  </tr>
 </tbody>
</table>
</div>
<!-- ============================================ -->   
</div>

</div></div></div></div></section>
                    
<script type="text/javascript" src="link/jquery.min.js"></script>
<script type="text/javascript">
$(document).ready( function () {
	var oTable = $('#example').dataTable( {
		"sScrollY": "100%",
		"bPaginate": false,
		"sScrollX": "20%",
		"sScrollXInner": "50px",
		"bScrollCollapse": true,
		"bFilter": false,"bSort": false,"bInfo": false } );
	new FixedColumns( oTable );
} );

//$(document).ready(function() {
//    $('#example').dataTable( {
//        "sScrollY": "200px",
//        "bPaginate": false,
//        "bScrollCollapse": true
//    } );
//} );

$(document).ready(function(){
//---------------------------------------------------
$(window).bind("load", function(){
 //ol_rsm();  
});	
//---------------------------------------------------		
//function ol_rsm(){
//	var pu = $("#pu").val();
//	var pi = document.getElementById("pi").value;
//	var pl = document.getElementById("pl").value;	
//	$.ajax({
//		type : 'get',
//		url : 'link/resume_daily.php',
//		data : 'pu=' + pu + '&pi=' + pi + '&pl=' + pl,
//		success : function(data){
//			$('.tbel-rsm-show').html(data);		
//		} }); 
			
//	};	

//---------------------------------------------------		
$("#ganti").change(function(){	
// ol_rsm();    	
});			
//---------------------------------------------------	
$("#pi").change(function(){
		document.getElementById('pl2').disabled=false;
	var t = $(this).val();
	thn = t.substr(0,4); bln = t.substr(5,2); tgl = t.substr(8,2)-1;
	if(tgl==0){tgl='01';}else{ if(tgl<=9){tgl='0'+tgl;}else{tgl=tgl;} }
	
		$("#pl2").val(thn+'-'+bln+'-'+tgl);
		$("#pl").val(thn+'-'+bln+'-'+tgl);
		$("#pu").val(document.getElementById('pu').val())
	}); 
//--------------------------------------------------------
	$("#pl2").change(function(){
		var t = $(this).val();
		$("#pl").val(t);
	});	
//--------------------------------------------------------	
});
//---------------------------------------------------
</script>
