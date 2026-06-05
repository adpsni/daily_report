<?php  include 'fungsi.php';
$time_sekarang = time();	     
//if(isset($_GET['pu']) and isset($_GET['pi']) and isset($_GET['shw']) ){
//$pu=$_GET['pu'];$shw=$_GET['shw']; $pi=$_GET['pi']; }else{ $pu=$pi=$shw='';}	

$detail = array();
for($ms=1; $ms<=12;$ms++){ 
$ja = ($ms*2)-2;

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
if($ms==12){$jb='00';}else{$jb = $ms*2;}
array_push($detail, array("whr" => "hour(dateout)>='$jama' AND hour(dateout)<'$jamb' and left(dateout,10)='$pi'", 
							  "tgl" => $ja.'.01<br>'.$jb.'.00', "wrn" => "#FFF", "bgn" => "" )); }
$hjam = 'Laporan Penerimaan TBS Internal Harian per Jam';
?>
        
						
<?php $no = 0;
if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where em='BGA' or em='REGION' order by bg ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='ESTATE') order by data_order,kelompok "); 
}elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or (rank='ESTATE' and reg='$pu') order by data_order,kelompok ");
}elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (ar='$pu' and em='ESTATE') or (ar='$pu' and em='DIVISI' and kkr='AKTIF') order by ar ");
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");	}
while ($tp = mysqli_fetch_array($rg)){ $region = $tp['nama_region']; $no++;
$esum = esum($region);
if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(strlen($region)==4 and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}

$data_detail = array(); $rint = $rext = 0;
foreach($detail as $key=>$v){
$data = mysqli_query($conn, "SELECT 
SUM(CASE WHEN ".$esum." and left(kendaraan,2)='DT' and ".$v['whr']." THEN netto ELSE 0 END) AS int, 
SUM(CASE WHEN ".$esum." and left(kendaraan,2)<>'DT' and ".$v['whr']." THEN netto ELSE 0 END) AS ext	
FROM db_produksi_btec ");
while ($row = mysqli_fetch_array($data)){ $int = $row['int']; $ext = $row['ext'];
if($int>0){$rint=$rint+1;}else{$rint=$rint;} if($ext>0){$rext=$rext+1;}else{$rext=$rext;}
	array_push($data_detail, array("unit" => $esum, "sint1" => $int, "sext1" => $ext, "sint2" => $rint, "sext2" => $rext, )); } }



?> <?php }

echo json_encode($data_detail).'<br>';

// end unit ?>

