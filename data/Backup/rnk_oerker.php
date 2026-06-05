<?php include 'Header.php'; include 'footer.php'; include 'fungsi.php';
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
<h1><u>RANKING PERFORMANCE OER</u></h1>
</div>
</div>
<div class="sparkline13-graph">
<div class="datatable-dashv1-list custom-datatable-overright">

<div class="row">
<form class="form-data" id="form-data" enctype="multipart/form-data" > 
<div class="col-lg-7">
<div class="form-group">
<div class="row form-group">
<div class="btn-group col col-md-2">
<select name="pu" id="pu" class="form-control">
<option value="<?php echo $pu ?>"  selected><?php echo uk($pu) ?></option>
<?php 
$q2 = mysqli_query($conn,"select * from db_region where em='BGA' ");
while ($data = mysqli_fetch_array($q2)) {	//if($data['id']<=12 or $data['em']=='MILL'){
if($pu == $data['nama_region']){ $f = 'disabled';}else{$f = '';}
echo "<option value=".$data['nama_region']." $f>".uk($data['nama_region'])."</option>";  } //} ?>
</select>
</div></span><span style="margin-left:5px"><div class="btn-group">
<input type="date" name="pi" id="pi" value="<?php echo $pi ?>" class="form-control">
</div></span><span style="margin-left:5px"><div class="btn-group">
<input type="date" name="pl2" id="pl2" value="<?php echo $pl ?>" class="form-control">
<input type="hidden" name="pl" id="pl" value="<?php echo $pl ?>" />
</div></span><span style="margin-left:5px"><div class="btn-group">
<input type="submit" class="btn btn-custon-four btn-success" value="Pilih">
</div></span>
</div></div></div>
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
	var oTable = $('#example').dataTable( {
		"sScrollY": "<?php echo $versi_table ?>",
		"bPaginate": false,
		"sScrollX": "<?php echo $versi_width ?>",
		"sScrollXInner": "<?php echo $versi_width ?>",
		"bScrollCollapse": true,
		"bFilter": false,"bSort": false,"bInfo": false } );
	new FixedColumns( oTable );
} );
			//$(document).ready( function () {
			//	var oTable = $('#example').dataTable( {
			//		"sScrollY": "500px",
			//		"scrollX": true,
			//		"bScrollCollapse": true,
			//		        "bPaginate": false,
			//				"bInfo":     true,
			//				"bFilter":   false,
			//				"bSort":     false	
			//	} ); } );			
</script>                                                                                                                 
<?php $listc = array(); $listk = array();
if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where em='MILL' ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and  em='MILL' "); 
}elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where reg='$pu' AND em='MILL' ");
}elseif(substr($pu,0,4)=='Area'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where kelompok='$pu' and em='MILL' "); }
while ($tp = mysqli_fetch_array($rg)){ $region = $tp['nama_region'];
//---------OER
$vcp = mysqli_query($conn, "SELECT $ptg1 as oerhi FROM db_mill where periode='$bln1' and mill='$region' and ket='Aktual' and detail='OER %'  ");
while ($hptc = mysqli_fetch_array($vcp)){ 
if(strlen(round($hptc['oerhi'],2))==1){$cn = round($hptc['oerhi'],2).'0000';}
elseif(strlen(round($hptc['oerhi'],2))==2){$cn = round($hptc['oerhi'],2).'.00';}
elseif(strlen(round($hptc['oerhi'],2))==4){$cn = round($hptc['oerhi'],2).'0';}else{$cn=round($hptc['oerhi'],2);}
$listc[] = $cn.':'.$region; }
//---------KER
$vkn = mysqli_query($conn, "SELECT $ptg1 as kerhi FROM db_mill where periode='$bln1' and mill='$region' and ket='Aktual' and detail='KER %'  ");
while ($hptk = mysqli_fetch_array($vkn)){ 
if(strlen(round($hptk['kerhi'],2))==1){$kn = round($hptk['kerhi'],2).'000';}
elseif(strlen(round($hptk['kerhi'],2))==2){$kn = round($hptk['kerhi'],2).'00';}
elseif(strlen(round($hptk['kerhi'],2))==3){$kn = round($hptk['kerhi'],2).'0';}else{$kn=round($hptk['kerhi'],2);}
//else{$kn='0000';}
$listk[] = $kn.':'.$region; } 
//---------FFA
$vkf = mysqli_query($conn, "SELECT $ptg1 as ffahi FROM db_lain2 where periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO HI FFA'  ");
while ($hptf = mysqli_fetch_array($vkf)){ 
if($hptf['ffahi']==0){$kf = 'yyyy';}
elseif(strlen(round($hptf['ffahi'],2))==1){$kf = round($hptf['ffahi'],2).'.00';}
elseif(strlen(round($hptf['ffahi'],2))==2){$kf = round($hptf['ffahi'],2).'00';}
elseif(strlen(round($hptf['ffahi'],2))==3){$kf = round($hptf['ffahi'],2).'0';}else{$kf=round($hptf['ffahi'],2);}
//else{$kn='0000';}
$listf[] = $kf.':'.$region; }  
  }

arsort($listc);
foreach($listc as $key1=>$val1){$hsl1[] = $val1;}
arsort($listk);
foreach($listk as $key2=>$val2){$hsl2[] = $val2;}
sort($listf);
foreach($listf as $key3=>$val3){$hsl3[] = $val3;}

echo ' <div class="row">
<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
<div class="card">
<h3 class="card-header"><strong>RANKING OER</strong></h3> 
<div class="card-body">
<table id="lookup0" class="table table-bordered table-hover table-striped" style="font-size:14px">
<thead class="bg-primary">
<tr class="text-white" >
<th style="vertical-align:middle;text-align:center">No</th>
<th style="vertical-align:middle;text-align:center">Area</th>
<th style="vertical-align:middle;text-align:center">Mill</th>
<th style="vertical-align:middle;text-align:center">TBS OLAH<br>(TON)</th>
<th style="vertical-align:middle;text-align:center">PRODUKSI<br>CPO (TON)</th>
<th style="vertical-align:middle;text-align:center">OER (%)</th>
<tr>
</tr>
</thead>
<tbody>
<tr >';
$no = 0;
foreach($hsl1 as $key1=>$val1){$no++;
if(substr($val1,0,5)=='00000'){$hsl = 0;}else{$hsl=substr($val1,0,5);}
$mill = substr($val1,6,4);
$ar = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$mill' ");
while ($ar1 = mysqli_fetch_array($ar)){$area = $ar1['kelompok']; }
$tbo = mysqli_query($conn, "SELECT * FROM db_mill where periode='$bln1' and mill='$mill' and ket='Aktual' and detail='TBS OLAH' ");
if(mysqli_num_rows($tbo)==0){$tbohi=0;}else{while ($hpt1 = mysqli_fetch_array($tbo)){$tbohi = $hpt1[$ptg1]; } }
$cpo = mysqli_query($conn, "SELECT * FROM db_mill where periode='$bln1' and mill='$mill' and ket='Aktual' and detail='CPO' ");
if(mysqli_num_rows($cpo)==0){$cpohi=0;}else{while ($hpt1 = mysqli_fetch_array($cpo)){$cpohi = $hpt1[$ptg1]; } }

echo '<td style="font-size:14px;vertical-align:middle;text-align:center;width:60">'.$no.'</td> 
<td style="font-size:14px;vertical-align:middle;text-align:center;width:60">'.uk($area).'</td>
<td style="font-size:14px;vertical-align:middle;text-align:center;width:60">'.$mill.'</td>
<td style="font-size:14px;vertical-align:middle;text-align:right;width:60">'.number_format(round($tbohi,0),0,",",".").'</td> 
<td style="font-size:14px;vertical-align:middle;text-align:right;width:60">'.number_format(round($cpohi,0),0,",",".").'</td> 
<td style="font-size:14px;vertical-align:middle;text-align:right;width:60">'.$hsl.'</td> 
<tr>';
}
echo '</tr>
 </tbody>
</table>
 </div></div></div>   
 
 <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
<div class="card">
<h3 class="card-header"><strong>RANKING KER</strong></h3> 
<div class="card-body">
<table id="lookup0" class="table table-bordered table-hover table-striped" style="font-size:14px">
<thead class="bg-primary">
<tr class="text-white" >
<th style="vertical-align:middle;text-align:center">No</th>
<th style="vertical-align:middle;text-align:center">Area</th>
<th style="vertical-align:middle;text-align:center">Mill</th>
<th style="vertical-align:middle;text-align:center">TBS OLAH<br>(TON)</th>
<th style="vertical-align:middle;text-align:center">PRODUKSI<br>KERNEL (TON)</th>
<th style="vertical-align:middle;text-align:center">KER (%)</th>
<tr>
</tr>
</thead>
<tbody>
<tr >';
$no = 0;
foreach($hsl2 as $key2=>$val2){$no++;
if(substr($val2,0,4)=='0000'){$hsl = 0;}else{$hsl=substr($val2,0,4);}
$mill = substr($val2,5,4);
$ar = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$mill' ");
while ($ar1 = mysqli_fetch_array($ar)){$area = $ar1['kelompok']; }
$tkn = mysqli_query($conn, "SELECT * FROM db_mill where periode='$bln1' and mill='$mill' and ket='Aktual' and detail='TBS OLAH' ");
if(mysqli_num_rows($tkn)==0){$tknhi=0;}else{while ($hpt2 = mysqli_fetch_array($tkn)){$tknhi = $hpt2[$ptg1]; } }
$ker = mysqli_query($conn, "SELECT * FROM db_mill where periode='$bln1' and mill='$mill' and ket='Aktual' and detail='KERNEL' ");
if(mysqli_num_rows($ker)==0){$kerhi=0;}else{while ($hpt2 = mysqli_fetch_array($ker)){$kerhi = $hpt2[$ptg1]; } }

echo '<td style="font-size:14px;vertical-align:middle;text-align:center;width:60">'.$no.'</td> 
<td style="font-size:14px;vertical-align:middle;text-align:center;width:60">'.uk($area).'</td>
<td style="font-size:14px;vertical-align:middle;text-align:center;width:60">'.$mill.'</td>
<td style="font-size:14px;vertical-align:middle;text-align:right;width:60">'.number_format(round($tknhi,0),0,",",".").'</td> 
<td style="font-size:14px;vertical-align:middle;text-align:right;width:60">'.number_format(round($kerhi,0),0,",",".").'</td> 
<td style="font-size:14px;vertical-align:middle;text-align:right;width:60">'.$hsl.'</td> 
<tr>';
}
echo '</tr>
 </tbody>
</table>
 </div></div></div>                      

 <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
<div class="card">
<h3 class="card-header"><strong>RANKING FFA</strong></h3> 
<div class="card-body">
<table id="lookup0" class="table table-bordered table-hover table-striped" style="font-size:14px">
<thead class="bg-primary">
<tr class="text-white" >
<th style="vertical-align:middle;text-align:center">No</th>
<th style="vertical-align:middle;text-align:center">Area</th>
<th style="vertical-align:middle;text-align:center">Mill</th>
<th style="vertical-align:middle;text-align:center">Standard<br>(3.5 %)</th>
<th style="vertical-align:middle;text-align:center">FFA (%)</th>
<tr>
</tr>
</thead>
<tbody>
<tr >';
$no = 0;
foreach($hsl3 as $key3=>$val3){$no++;
if(substr($val3,0,4)=='0000' or substr($val3,0,4)=='yyyy'){$hsl = 0;}else{$hsl=substr($val3,0,4);}
$mill = substr($val3,5,4);
$ar = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$mill' ");
while ($ar1 = mysqli_fetch_array($ar)){$area = $ar1['kelompok']; }
$tkfhi=0;
$ffa = mysqli_query($conn, "SELECT * FROM db_lain2 where periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO HI FFA' ");
if(mysqli_num_rows($ffa)==0){$ffahi=0;}else{while ($hpt3 = mysqli_fetch_array($ffa)){$ffahi = $hpt3[$ptg1]; } }

echo '<td style="font-size:14px;vertical-align:middle;text-align:center;width:60">'.$no.'</td> 
<td style="font-size:14px;vertical-align:middle;text-align:center;width:60">'.uk($area).'</td>
<td style="font-size:14px;vertical-align:middle;text-align:center;width:60">'.$mill.'</td>
<td style="font-size:14px;vertical-align:middle;text-align:center;width:60">3.5</td> 
<td style="font-size:14px;vertical-align:middle;text-align:center;width:60">'.$hsl.'</td> 
<tr>';
}
echo '</tr>
 </tbody>
</table>
 </div></div></div>   
 </div>';

//-------------------------------------------------------------------------------
//array_multisort(array_values($oerhi), array_keys($oerhi), $oerhi);
//print_r($oerhi);

//echo '<br><br>';
//a//sort($oerhi);
//echo json_encode($oerhi).'<br>';

//$list = json_decode('{"706":GMKM,"703":LMDM,"702":KTWM,"696":BBNM,"658":BTJM}', true);
//$list = json_decode('{"bbnm":4,"gmkm":7,"702":12,"996":2,"658":1}', true);
//echo json_encode($list);


//foreach($oerhi as $a1){ 
//print_r($a1).'<br>';}

//$i=1;
//$ranking = array();
//foreach($oerhi as $key => $v){ 
//array_push($ranking,$v);
//}
//echo json_encode($ranking[$key]).'<br>';
//$max = max($oerhi);

//    echo "\n".$i." rank : ". $max."\n<br>";
//echo $i.' | '.$key[0].' | '.$key[1].'<br>';

// $i++;}

		
//foreach($oerhi as $a1){ 
//echo json_encode($a1).'<br>';
//}


//$array = Array ( "0" => 12 , "1" => 0 , "2" => 10, "3" => 27, "4" => 5 );
//echo json_encode($oerhi).'<br>';

//----------------------------------------------------

//$i=1;
//$frt = array("LMDM" => 12 ,"SRSM" => 4,"KTWM" => 6,"BBNM" => 17,"PNBM" => 7);
//echo json_encode($frt).'<br>';
//rsort($oerhi); //sort=terendah ke tertinggi | rsort=tertinggi ke terendah
//foreach($oerhi as $key=>$val){ 
//echo $i.'--'.$val.'<br>';
//$i++;}
//----------------------------------------------------


//$arr  = array(120,26,38,96,22);
//$rank = $arr;
//rsort($rank);
//$rank = array_flip($rank);

//foreach($arr as $sort) {
//    echo $sort . ' is rank '. ($rank[$sort] + 1) . '</br>';
//}

//----------------------------------------------------
//$tmp = array('ca'=>1,'cb'=>2,'ce'=>1,'pa'=>2,'pe'=>1);
//asort($tmp);
//print_r($tmp);




//$a = 'abcs347w83828sxyz'; $mid = preg_replace('/....(.*)..../', '$1', $a); echo $mid, PHP_EOL;
//$a = 'abc347-w83828xyz';
//preg_match('/(...)(.*)(...)/', $a, $matches);
//echo "First: ", $matches[1], PHP_EOL;
//echo "Mid:   ", $matches[2], PHP_EOL;
//echo "Last:  ", $matches[3], PHP_EOL;

//$content =  "Server (1.7.2) playercount: 400/500";
//preg_match('/^\w+\s\((\d\.\d\.\d)\)\s\w+:\s(\d+\/\d+)$/', $content, $result);
//print_r($result);

//$i=1;
//foreach($oerhi as $key=>$values){ 
//$max = max($oerhi);
//    echo "\n".$i." rank : ". $max."\n<br>";
	
//    $keys = array_search($max, $oerhi);    
//    unset($oerhi[$keys]); if(sizeof($oerhi) >0) if(!in_array($max,$oerhi))
//       $i++; }




//$data = "TRYM:25083015573594_";
//$data = "KALTENG:23640181086717_";
//$data = $oerhi;
//$center = substr($data, strpos($data, ':')+1);
//$center = substr($center, 0, strpos($center, '_'));
//print_r($center);
//echo json_encode($center)
?>

