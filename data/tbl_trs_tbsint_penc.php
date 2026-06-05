<?php if(isset($_GET['c'])==1){include 'conn.php'; }else{include 'index.php';}  include 'fungsi.php';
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
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='TRAKSI')  ");	
if(mysqli_num_rows($pu0)==0){$pu ='BGA'; }else{$pu = $pu;} 
if(isset($_GET['pi'])==''){$pi = date("d-m-Y",strtotime("-1 days",$time_sekarang));}else{$pi = date("d-m-Y",strtotime($_GET['pi']));}
if(isset($_GET['pl'])==''){$pl = date("d-m-Y",strtotime("-2 days",$time_sekarang));}else{$pl = date("d-m-Y",strtotime($_GET['pl']));}
$w0 = substr($pi,0,2);
$w1 = substr($pl,0,2);
$xb0 = substr($pi,3,2); $xb1 = substr($pl,3,2);
$thn1 = substr($pi,6,4); $thn2 = $thn1-1;//$thn2 = substr($pl,0,4);
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1);}else{$ptg1 = 'tgl'.$w0;}
if(substr($w1,0,1)==0){$ptg2 = 'tgl'.substr($w1,1);}else{$ptg2 = 'tgl'.$w1;}
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;}
$tat = $thn1.'-01-01';
$tab = $thn1.'-'.$xb0.'-01';
$tb = $thn1.'-'.$xb0.'-'.$w0;
$bln2=$bln1-1;
$tsdhi = sdhi($w0);
$sbl = sdbl($bln1);

if($bln1=='1'){  	  $bg1='b1';$bt1=1; $bg2='b2';$bt2=2; $bg3='b3';$bt3=3; 
}elseif($bln1=='2'){  $bg1='b1';$bt1=1; $bg2='b2';$bt2=2; $bg3='b3';$bt3=3; 
}elseif($bln1=='3'){  $bg1='b1';$bt1=1; $bg2='b2';$bt2=2; $bg3='b3';$bt3=3; 
}elseif($bln1=='4'){  $bg1='b1';$bt1=1; $bg2='b2';$bt2=2; $bg3='b3';$bt3=3; 
}elseif($bln1=='5'){  $bg1='b2';$bt1=2; $bg2='b3';$bt2=3; $bg3='b4';$bt3=4; 
}elseif($bln1=='6'){  $bg1='b3';$bt1=3; $bg2='b4';$bt2=4; $bg3='b5';$bt3=5; 
}elseif($bln1=='7'){  $bg1='b4';$bt1=4; $bg2='b5';$bt2=5; $bg3='b6';$bt3=6; 
}elseif($bln1=='8'){  $bg1='b5';$bt1=5; $bg2='b6';$bt2=6; $bg3='b7';$bt3=7; 
}elseif($bln1=='9'){  $bg1='b6';$bt1=6; $bg2='b7';$bt2=7; $bg3='b8';$bt3=8; 
}elseif($bln1=='10'){  $bg1='b7';$bt1=7; $bg2='b8';$bt2=8; $bg3='b9';$bt3=9; 
}elseif($bln1=='11'){  $bg1='b8';$bt1=8; $bg2='b9';$bt2=9; $bg3='b10';$bt3=10; 
}elseif($bln1=='12'){  $bg1='b9';$bt1=9; $bg2='b10';$bt2=10; $bg3='b11';$bt3=11; }
 ?>
<script src="../select2/jquery.min.js"></script>
<link rel="stylesheet" href="../select2/select2.min.css">
<script src="../select2/select2.min.js"></script>  
<main id="main" class="main">
<div class="pagetitle">
<?php 
$nf = str_replace("/daily_report/data/","",$_SERVER['PHP_SELF']);
$nf2 = str_replace(".php","",$nf);
$sld = mysqli_query($conn, "SELECT * FROM db_menu where file_link='$nf2' ");
while ($sl = mysqli_fetch_array($sld)){ $hrdku = $sl['head']; }
if(isset($_GET['c'])==1){ 
include 'slide_war_room.php'; 
echo ' 
<h1 style="font-family:Bernard MT Condensed; text-align:center">
<button class="btn btn-info" onclick="plus()"><i class="bi bi-zoom-in"></i> +</button>
 '.$hrdku.'
<button class="btn btn-info" onclick="minus()"><i class="bi bi-zoom-out"></i> --</button> </h1>';
}else{
echo '<h1>'.$hrdku.'</h1>'; } ?>
</div>

<?php if(isset($_GET['c'])==1){ }else{?>
<div class="row"><div class="col-lg-12">
              <!-- Browser Default Validation -->
              <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" >

                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Unit  </span>
                    <select name="pu" id="pu" class="form-select" style="width:75%">
                    <option value="<?php echo $pu ?>"  selected><?php echo uk($pu) ?></option>
                    <?php if($user_name=='Administrator' or $user_name=='Admin'){
                    $q2 = mysqli_query($conn,"select * from db_region where em='BGA' or em='REGION' or em='TRAKSI' ");
                    }elseif(substr($user_name,0,3)=='KAL' or substr($user_name,0,3)=='RIA'){
                    $q2 = mysqli_query($conn,"select * from db_region where (lokasi='$user_name' and (rank='LOK' or rank='REG' or rank='AREA' or rank='TRAKSI' )) ");
                    }elseif(substr($user_name,0,3)=='REG'){
                    $q2 = mysqli_query($conn,"select * from db_region where (rg='$user_name' and (rank='REG' or rank='AREA' or rank='TRAKSI' )) ");
                    }elseif(substr($user_name,0,3)=='Are'){
                    $q2 = mysqli_query($conn,"select * from db_region where (ar='$user_name' and (rank='AREA' or rank='TRAKSI' )) ");}
                    while ($data = mysqli_fetch_array($q2)) {
                    if($pu == $data['nama_region']){ $f = 'disabled';}else{$f = '';}
                    echo "<option value=".$data['nama_region']." $f>".uk($data['nama_region'])."</option>"; } ?>
                    </select>                    
                  </div>
                </div>  
                                
                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Tgl Hi</span>
                    <input type="text" name="pi" id="pi" class="form-select" value="<?php echo $pi ?>" maxlength="10" readonly />
                  </div>
                </div>
                
                <div class="col-2">
                  <button type="submit" class="btn btn-primary">Kalkulasi</button>
                </div>
                
              </form>
</div></div>  
<?php } ?>   
<link rel="stylesheet" type="text/css" href="DataTables/datatables.min.css"/>
<script type="text/javascript" src="DataTables/datatables.min.js"></script>  
                                           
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

.table-responsive2>.fixed-column {
    position: absolute;
    display: inline-block;
    width: auto;
    border-right: 1px solid #ddd;
    background:#FFF;}
@media(min-width:768px) {
    .table-responsive2>.fixed-column {
        display: none; } }		
</style>
                                       
<section class="section">
<div class="row">
<div class="col-lg-12">
<div class="card">
<div class="card-body">
<h5><u></u> </h5>
<div id="Grafik-Tbs" style="height: 250px; max-width: 100%; margin: 0px auto;"></div>
<br>
<div class="table-responsive">        
<!--<table id="example2" class=" compact table-bordered" width="100%"> -->
<?php $bb = array('JAN','FEB','MAR','APR','MEI','JUN','JUL','AGT','SEP','OKT','NOV','DES'); ?>  
<table id="<?php if(isset($_GET['c'])==1){ echo 'no';}else{ echo 'example2';} ?>" class="table-hover table-bordered" width="100%">
<thead class="bg-primary">
<tr class="text-white bg-primary" style="border: 1px solid black">
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Unit</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="2">Uraian</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="3">Historis Bulanan</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="5">Historis Pertanggal Bulan Ini</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="2">Rekap</th>
</tr>
<tr class="text-white bg-primary" style="border: 1px solid black">
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b','',$bg1)-1] ?></th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b','',$bg2)-1] ?></th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b','',$bg3)-1] ?></th>
<?php
if($w0<=5){$wa = 1; $wb = 5;}else{$wa = $w0-4; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){$hari = $thn1.'-'.$bln1.'-'.$ms;
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
if($ml=='M' or $ml=='L'){$tm = '#F00'; $tm2='';}else{$tm=''; $tm2='';}
echo '<th class="bg-primary" style="vertical-align:middle;color:'.$tm.';background:'.$tm2.';text-align:center">'.hari($hari).'<br><strong>'.$ms.'</strong></th>'; } ?>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">sdHi</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">sdBi</th>
</thead>
<tbody>							

<?php $no = 0;
if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where rank='LOK' or rank='REG' or rank='TRAKSI' order by reg,data_order ");	}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or rank='REG' or rank='TRAKSI' order by reg,nama_region "); }elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or  kelompok='$pu' and rank='TRAKSI' ");}elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or ar='$pu' and rank='TRAKSI' ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu'  ");	}
while ($tp = mysqli_fetch_array($rg)){  $region = $tp['nama_region']; $no++; 
$tsum = tsum($region);

$hb = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN year(dateout)='$thn1' and month(dateout)='$bt1' and ".$tsum." and left(kendaraan,2)='DT' THEN netto ELSE 0 END) AS pbg1,
						SUM(CASE WHEN year(dateout)='$thn1' and month(dateout)='$bt2' and ".$tsum." and left(kendaraan,2)='DT' THEN netto ELSE 0 END) AS pbg2,
						SUM(CASE WHEN year(dateout)='$thn1' and month(dateout)='$bt3' and ".$tsum." and left(kendaraan,2)='DT' THEN netto ELSE 0 END) AS pbg3,
						SUM(CASE WHEN ".$tsum." and dateout BETWEEN '$tab' and '$tb' and left(kendaraan,2)='DT' THEN netto ELSE 0 END) AS psdi,
						SUM(CASE WHEN ".$tsum." and dateout BETWEEN '$tat' and '$tb' and left(kendaraan,2)='DT' THEN netto ELSE 0 END) AS psdb					
                                     FROM db_produksi_btec ");									 
while ($x1 = mysqli_fetch_array($hb)){
	$avn1=$x1['pbg1']; $avn2=$x1['pbg2']; $avn3=$x1['pbg3']; $tbsshi=$x1['psdi']; $tbssbi=$x1['psdb'];  }


if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(strlen($region)==4 and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';} ?>


<?php $harian = array();
if($w0<=5){$wa = 1; $wb = 5;}else{$wa = $w0-4; $wb = $w0;}
for($ms=$wa; $ms<=$wb;$ms++){ if($ms<=9){$ms1='0'.$ms;}else{$ms1=$ms;} 
$tgl = 'tgl'.$ms; $hr = $thn1.'-'.$xb0.'-'.$ms1;
$prd = mysqli_query($conn, "SELECT sum(netto) as netto FROM db_produksi_btec where ".$tsum." and left(kendaraan,2)='DT' and left(dateout,10)='$hr' " );
while ($y2 = mysqli_fetch_array($prd)){ $prds = $y2['netto']; } 
$lyn = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and id_detail='AJJK' THEN $tgl ELSE 0 END) AS ajjk,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and id_detail='AKLN' THEN $tgl ELSE 0 END) AS akln						
                                     FROM db_trs_harian ");	
while ($y3 = mysqli_fetch_array($lyn)){ $ajjk = $y3['ajjk'];  $akln = $y3['akln'];} 
array_push($harian, array("tbs_hr" => $prds, "lyn_hr" => $ajjk+$akln, "ttl_hr" => $prds+$ajjk+$akln )); } //end tgl
?>

<tr class="<?php echo $tebal ?>" style="border: 1px solid black">	
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>" ><?php echo uk($region) ?></td>
<td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">Target</td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php  ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php  ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php  ?></td>
<?php foreach ($harian as $key=>$v){ ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php  ?></td> 
<?php } ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php  ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php  ?></td> 
 
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">	
<td class="td" style="text-align:center;color:#FFF"><?php echo uk($region) ?></td>
<td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">Aktual</td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($avn1==0){echo '';}else{echo ribu($avn1,0);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($avn1==0){echo '';}else{echo ribu($avn2,0);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($avn1==0){echo '';}else{echo ribu($avn3,0);} ?></td>
<?php foreach ($harian as $key=>$v){ ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($v['tbs_hr']==0){echo '';}else{echo ribu($v['tbs_hr'],0);} ?></td> 
<?php } ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($tbsshi==0){echo '';}else{echo ribu($tbsshi);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($tbssbi==0){echo '';}else{echo ribu($tbssbi);} ?></td> 

<tr class="<?php echo $tebal ?>" style="border: 1px solid black">	
<td class="td" style="text-align:center;color:#FFF"><?php echo uk($region) ?></td>		
<td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">Var %</td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php ?></td>
<?php foreach ($harian as $key=>$v){ ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php  ?></td> 
<?php } ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php ?></td> 
 	  </tr>
<?php } ?>
 </tr>
 </tbody>
</table>
</div>
</div></div></div>

</div></section>


<?php
$bi = 'b'.$bln1;
$tsum = tsum($pu);

$f = mysqli_query($conn, "SELECT sum($bi) as tgt FROM db_traksi_target_bln where tahun='$thn1' and ".$tsum." and id_detail='TTBS' ");	
while ($x = mysqli_fetch_array($f)){ $tgttbs = $x['tgt']; } 

$tgt_tbs = array(); $act_tbs = array();
$tgl1 = array(); $tbs1 = array(); $tbs2 = array(); $lyn1 = array(); $lyn2 = array();
$unop = array(); $unbd = array(); $prbd = array(); $prop = array(); $popu = array(); 
for($ms=1; $ms<=$w0;$ms++){ $akt = 'tgl'.$ms; if($ms<=9){$ms1='0'.$ms;}else{$ms1=$ms;}  $hr = $thn1.'-'.$xb0.'-'.$ms1;
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }

$fr3 = mysqli_query($conn, "SELECT sum(netto) as kg FROM db_produksi_btec where ".$tsum." and left(kendaraan,2)='DT' and left(dateout,10)='$hr' " );
while ($rw = mysqli_fetch_array($fr3)){ $tbsn = $rw['kg'];}	

if($opr==0 or $pop==0){$bdn= '';}else{$bdn=$pop-$opr;}
if($opr==0 or $pop==0){$per_op='';}else{$per_op=($opr/$pop)*100;}
if($bdn==''){$per_bd='';}else{$per_bd=($bdn/$pop)*100;}
	
		
	if($ml==''){
	array_push($tgt_tbs, array("x" => $ms, "y" => round($tgttbs,2) ));
	array_push($act_tbs, array("x" => $ms, "y" => round($tbs_per,2) ));
	array_push($tbs1, array("x" => $ms, "y" => round($tbsn,0) )); 
	array_push($tbs2, array("x" => $ms, "y" => round($tbs_per,2) )); 
  	
	}
		
}
//--------------------------------------------------------------------     
 ?>
<script type="text/javascript" src="canvasjs.min.js"></script>
    <script>
    window.onload = function () { }
	
    var chart1 = new CanvasJS.Chart("Grafik-Tbs", {
    	animationEnabled: true,
		//exportEnabled: true,
    	//title:{text: "Angkutan DT TBS vs Lain2"},
		toolTip: {shared: true},
		axisX:{
			lineColor: "black",
			labelFontColor: "black",
			valueFormatString: "####",
			interval: 1,
			crosshair: {enabled: true, snapToDataPoint: true }
		},
		axisY:[{			
		crosshair: {enabled: true, snapToDataPoint: true },
		gridThickness: 0,
		}],
	axisY2: {
		//title: "Percent",
		suffix: "%",
		titleFontColor: "black",
		labelFontColor: "black",		
		gridThickness: 0,	
	},	
legend: {
		cursor: "pointer",
		verticalAlign: "top",	
		//itemmouseover: function(e) {
		//	e.dataSeries.lineThickness = e.chart.data[e.dataSeriesIndex].lineThickness * 2;
		//	e.dataSeries.markerSize = e.chart.data[e.dataSeriesIndex].markerSize + 2;
		//	e.chart.render();
		//},
		//itemmouseout: function(e) {
		//	e.dataSeries.lineThickness = e.chart.data[e.dataSeriesIndex].lineThickness / 2;
		//	e.dataSeries.markerSize = e.chart.data[e.dataSeriesIndex].markerSize - 2;
		//	e.chart.render();
		//},
		itemclick: function(e){
    	if (typeof(e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
    		e.dataSeries.visible = false;
    	}else{
    		e.dataSeries.visible = true;}
    	chart1.render();
    	} 
	},
	
    	//legend:{cursor: "pointer",itemclick: toggleDataSeries,verticalAlign: "top"},
    	data: [
		//{
    	//	type: "stackedColumn",
		//	color: "#FFCC00",
    	//	name: "Lain2",
    	//	showInLegend: true,
		//	indexLabel: "{y}",
    	//	yValueFormatString: "#,##0.##",
    	//	dataPoints: <?php //echo json_encode($lyn1); ?>}, 
    	{
    		type: "spline", //stackedColumn
			color: "#F08080", //#00FF00
    		name: "Target",
    		showInLegend: true,
			//indexLabel: "{y}",
    		yValueFormatString: "#,##0.##",
			//markerType: "square",
			lineDashType: "dash",
			indexLabelOrientation: "vertical",			
    		dataPoints: <?php echo json_encode($tgt_tbs); ?>}, //$tbs1 
		{
    		type: "spline", //splineArea
			color: "#4c0099",
    		name: "Aktual",
    		showInLegend: true,
    		yValueFormatString: "#,##0.##", 
			indexLabelOrientation: "vertical",                	
		//axisYType: "secondary",
		indexLabel: "{y}",			
    		dataPoints: <?php echo json_encode($act_tbs); ?>} //$tbs2
			]}
			
	);
    chart1.render();
	//}
</script>
  
<script>
$(document).ready(function () {
    var table = $('#example2').DataTable( {
        "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "iDisplayLength": 50,		
		paging: false,	   		
		bSort: false,
		fixedColumns: {left: 2 }
    } );
    });
</script>
<link href="../JQuery/smoothness/jquery-ui-1.10.3.custom.css" rel="stylesheet">
<script src="../JQuery/jquery-ui-1.10.3.custom.js"></script>
<style type="text/css">div.ui-datepicker{font-size:12px; text-align:center; }</style> 
<script type="text/javascript">
$("#pu").select2();
$(document).ready(function(){
    $( "#pi" ).datepicker({ dateFormat: "dd-mm-yy",changeMonth: true, changeYear: true,
	beforeShowDay: function(date) {
					if (date.getFullYear() <= 2023) { return [true, '']; } 
					else { return [false, '', 'Unavailable']; }
				},
        onClose: function() {
            var date2 = $('#pi').datepicker('getDate');
            date2.setDate(date2.getDate()-1)
            //$( "#pl" ).datepicker("setDate", date2);
        } });
});	
</script>
    