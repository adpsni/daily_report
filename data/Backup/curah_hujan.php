<?php include 'index.php'; include 'footer.php'; include 'fungsi.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
    </script>  ';
$time_sekarang = time();	     

if(isset($_GET['pi'])==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $_GET['pi'];}
if(isset($_GET['pl'])==''){$pl = date("Y-m-d",strtotime("-2 days",$time_sekarang));}else{$pl = $_GET['pl'];}
if($pi==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $pi;}
if($pl==''){$pl = date("Y-m-d",strtotime("-2 days",$time_sekarang));}else{$pl = $pl;}
$w0 = substr($pi,8,2); $w1 = substr($pl,8,2);
$xb0 = substr($pi,5,2); $xb1 = substr($pl,5,2);
$thn1 = substr($pi,0,4); $thn2 = substr($pl,0,4);
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1);}else{$ptg1 = 'tgl'.$w0;}
if(substr($w1,0,1)==0){$ptg2 = 'tgl'.substr($w1,1);}else{$ptg2 = 'tgl'.$w1;}
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;}

if($user_name=='Administrator' or $user_name=='Admin'){$balik = 'BGA';}
elseif(substr($user_name,0,3)=='REG' or substr($user_name,0,3)=='Are' or substr($user_name,0,3)=='KAL' or substr($user_name,0,3)=='RIA'){
$balik = $user_name;}else{$balik = '';}
if(isset($_GET['pu'])==''){$pu = $balik;}else{$pu = $_GET['pu'];}
$pu0 = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and periode='1' and ket='Area' and estate='$pu'  ");	
if(mysqli_num_rows($pu0)==0){if($user_name=='Administrator' or $user_name=='Admin'){$pu = 'BGA';}else{$pu='BGA';}}

$bln2=$bln1-1;

$tsdhi = sdhi($w0);
$sbi = sdbi($bln1);
$sbl = sdbl($bln1);

$hbl = str_replace('b','h',$sbl);
?>
<main id="main" class="main">
<div class="pagetitle">
<h1>CURAH HUJAN</h1>
<nav><ol class="breadcrumb">
</ol></nav></div><!-- End Page Title -->

<div class="row"><div class="col-lg-12">
              <!-- Browser Default Validation -->
              <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" >

                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Unit  </span>
            <select name="pu" id="pu" class="form-control" aria-describedby="inputGroupPrepend2">
            <option value="<?php echo $pu ?>"  selected><?php echo ch($pu) ?></option>
            <?php $q2 = mysqli_query($conn,"select * from db_curah_hujan where periode='1' and (estate='BGA' OR ket='Area') ");
            while ($data = mysqli_fetch_array($q2)) {	
            if($pu == $data['estate']){ $f = 'disabled';}else{$f = '';}
            echo "<option value=".$data['estate']." $f>".ch($data['estate'])."</option>";  } ?>
            </select>                    
                  </div>
                </div>  
                                
                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Tgl Hi  </span>
                    <input type="date" name="pi" id="pi" value="<?php echo $pi ?>" class="form-control" aria-describedby="inputGroupPrepend2" >
                    <input type="hidden" name="pl" id="pl" value="<?php echo $pl ?>" />
                  </div>
                </div>

                <div class="col-2">
                  <button type="submit" class="btn btn-primary">Ganti Pilihan</button>
                </div>

                <div class="col-md-3">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Export</span>
                    <select id="export" class="form-control" aria-describedby="inputGroupPrepend2" >
                    <option value="" selected>--</option>
                    <option value="1">Excel Indonesia</option>
                    <option value="2">Excel English</option>
                    </select>   
                    <span class="input-group-text" id="inputGroupPrepend2">
                    <a id="download" name="download"><img src="../img/download.png" class="fa-align-center" style="cursor:pointer; width:20px; height:20px"></a></span>               
                  </div>
                </div>
                                
              </form>
</div></div>   
<br> 
    
		<style type="text/css" title="currentStyle">
			@import "../media/media_datatable/css/demo_page.css";
			@import "../media/media_datatable/css/demo_table.css";
			@import "../media/media_datatable/examples_support/syntax/css/shCore.css";
		</style>                                      
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/js/jquery.js"></script>
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/media_FixedColumns/js/FixedColumns.js"></script>  
<script type="text/javascript" language="javascript" src="../media/media_datatable/examples_support/syntax/js/shCore.js"></script>        

<section class="section"><div class="row">
<div class="col-lg-6">
<div class="card"><div class="card-body">
<h5 class="card-header"><u>Histroris Curah Hujan Bulan ini (<?php echo ch($pu) ?>)</u> </h5>
<canvas id="Curah_hujan1"></canvas>
<br>                                
<table id="example" class="element table-bordered" width="100%">
<thead class="bg-primary">
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center" ></th>
<th style="vertical-align:middle;text-align:center">Hari ini</th>
<th style="vertical-align:middle;text-align:center">sd Hari ini</th>
<th style="vertical-align:middle;text-align:center">sd Bulan ini</th>
<th style="vertical-align:middle;text-align:center">Keterangan</th>
</tr>
</thead>
<tbody>
<tr style="border: 1px solid black">
<?php
//SDBI
$pta = str_replace("tgl","",$ptg1);

$fra = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='1' ");	
while ($fr1 = mysqli_fetch_array($fra)){$tgl_awal = $fr1['tb']; }
$frb = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$pta' ");	
while ($fr2 = mysqli_fetch_array($frb)){$tgl_ahir = $fr2['tb']; }
$j1=0; $chj1=0; $j2=0; $chj2=0;
 	for($ms1 = $tgl_awal; $ms1<=$tgl_ahir;$ms1++){ 
	$kb1 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tb='$ms1' ");	
	while ($fn1 = mysqli_fetch_array($kb1)){ $tg1 = 'tgl'.$fn1['tgl']; $bl1 = $fn1['periode'];
	$ch1 = mysqli_query($conn, "SELECT sum($tg1) as jumlah1 FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bl1' and estate='$pu' and detail='Curah Hujan' "); 
	while ($cch1 = mysqli_fetch_array($ch1)){ if($cch1['jumlah1']>0){$j1++; $chj1 += $cch1['jumlah1'];}else{$j1=$j1; $chj1 = $chj1;} }  }	}
	
 	for($ms2 = 1; $ms2<=$tgl_ahir;$ms2++){ 
	$kb2 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tb='$ms2' ");	
	while ($fn2 = mysqli_fetch_array($kb2)){ $tg2 = 'tgl'.$fn2['tgl']; $bl2 = $fn2['periode'];  }	}

	$ch3 = mysqli_query($conn, "SELECT sum($sbi) as sbi FROM db_curah_hujan_bln WHERE tahun='$thn1' and estate='$pu' and detail='Curah Hujan' "); 
	while ($cch3 = mysqli_fetch_array($ch3)){ $chsbi = $cch3['sbi']; }
	$ch4 = mysqli_query($conn, "SELECT sum($sbi) as sbi FROM db_curah_hujan_bln WHERE tahun='$thn1' and estate='$pu' and detail='Hari Hujan' "); 
	while ($cch4 = mysqli_fetch_array($ch4)){ $hhsbi = $cch4['sbi']; }
		?>
<?php
$hrn2 = mysqli_query($conn, "SELECT sum($ptg1) as ptg1 FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln1' and estate='$pu' and detail='Curah Hujan' ");	
while ($hr2 = mysqli_fetch_array($hrn2)){$hi = $hr2['ptg1']; }
?>
<td style="vertical-align:middle;text-align:center;width:40">(Mm)</td>
<td style="vertical-align:middle;text-align:right;width:40"><?php echo number_format($hi,0,",",".") ?></td> 
<td style="vertical-align:middle;text-align:right;width:40"><?php echo number_format($chj1,0,",",".") ?></td> 
<td style="vertical-align:middle;text-align:right;width:40"><?php echo number_format($chsbi,0,",",".") ?></td> 
<td style="vertical-align:middle;text-align:right;width:320"></td> 
<tr style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center;width:40">(Hari)</td>
<td style="vertical-align:middle;text-align:right;width:40"></td> 
<td style="vertical-align:middle;text-align:right;width:40"><?php echo $j1 ?></td> 
<td style="vertical-align:middle;text-align:right;width:40"><?php echo round($hhsbi,0) ?></td> 
<td style="vertical-align:middle;text-align:right;width:320"></td>
 </tr>
 </tbody>
</table>

<br>                     
<table id="example" class="element table-bordered" width="100%">
<thead class="bg-primary">
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
<th style="vertical-align:middle;text-align:center" colspan="7">Curah Hujan Harian (mm)</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Rekapitulasi</th>
<tr class="text-white" style="border: 1px solid black">
<?php
if($w0<=7){$wa = 1; $wb = 7;}else{$wa = $w0-6; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
if($ml=='M' or $ml=='L'){$tm = '#F00'; $tm2='';}else{$tm=''; $tm2='';}	
echo '<th style="vertical-align:middle;color:'.$tm.';background:'.$tm2.';text-align:center"><strong>Tgl<br>'.$ms.'</strong></th>'; } ?>
<th style="vertical-align:middle;text-align:center">Total<br>sdhi<br>(mm)</th>
<th style="vertical-align:middle;text-align:center">Hari<br>hujan<br>(day)</th>
<th style="vertical-align:middle;text-align:center">Dry<br>Spell<br>Day(s)</th>
</tr>
</thead>
<tbody>
<?php 
$sd = str_replace("tgl","",$ptg1);
if($pu=='BGA'){
$rg = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and periode='1' and (estate='BGA' OR ket='Area') ");
}else{$rg = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and estate='$pu' group by estate ");}

while ($tp = mysqli_fetch_array($rg)){ $region = $tp['estate'];
$hr = 0; $dry=0; $dry2=array();
for ($d = 1; $d<=$sd; $d++){$jhr = 'tgl'.$d;
$jh = mysqli_query($conn, "SELECT $jhr as jhr FROM db_curah_hujan where tahun='$thn1' and periode='$bln1' and estate='$region' and detail='Curah Hujan' ");
while ($tjh = mysqli_fetch_array($jh)){ if($tjh['jhr']==0){$hr=$hr; $dry=$dry+1;}else{$hr++; $dry=0;} $dry2[] = array('dta' => $dry); }
}
sort($dry2);
foreach($dry2 as $key=>$val){$data = $val['dta'];}
?>
<tr style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center;width:10;border-bottom:<?php echo $bb ?>"><?php echo ch($region); ?></td> 
<?php 
if($w0<=7){$wa = 1; $wb = 7;}else{$wa = $w0-6; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){$tgl = 'tgl'.$ms;
$fr0 = mysqli_query($conn, "SELECT sum($tgl) as tgl,sum($tsdhi) as sdhi FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln1' and estate='$region' and detail='Curah Hujan' ");	
while ($fr = mysqli_fetch_array($fr0)){$hi = $fr['tgl']; $sdhi = $fr['sdhi']; if($hi==0){$wi = '#FFF';}else{$wi='';}
echo '<td style="vertical-align:middle;color:'.$wi.';text-align:right">'.round($hi,0).'</td>'; } } ?>
<td style="vertical-align:middle;text-align:right;width:60"><?php if($sdhi==0){echo '';}else{echo number_format(round($sdhi,0),0,",",".");} ?></td> 
<td style="vertical-align:middle;text-align:center;width:60"><?php if($hr==0){echo '';}else{echo $hr;} ?></td> 
<td style="vertical-align:middle;text-align:center;width:60"><?php if($data==0){echo '';}else{echo $data;} ?></td> 
 </tr>
 <?php } ?>
 </tbody>
</table>
</div></div></div>

<div class="col-lg-6">
<div class="card">
<div class="card-body">
<h5 class="card-header"><u>Histroris Curah Hujan Setahun (<?php echo ch($pu) ?>)</u> </h5>
<canvas id="Curah_hujan2"></canvas>
<br>                                
<table id="example" class="element table-bordered" width="100%"> 
<thead class="bg-primary">
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center"></th>
<th style="vertical-align:middle;text-align:center">01</th>
<th style="vertical-align:middle;text-align:center">02</th>
<th style="vertical-align:middle;text-align:center">03</th>
<th style="vertical-align:middle;text-align:center">04</th>
<th style="vertical-align:middle;text-align:center">05</th>
<th style="vertical-align:middle;text-align:center">06</th>
<th style="vertical-align:middle;text-align:center">07</th>
<th style="vertical-align:middle;text-align:center">08</th>
<th style="vertical-align:middle;text-align:center">09</th>
<th style="vertical-align:middle;text-align:center">10</th>
<th style="vertical-align:middle;text-align:center">11</th>
<th style="vertical-align:middle;text-align:center">12</th>
</tr>
</thead>
<tbody>
<td style="vertical-align:middle;text-align:center;width:40">(Mm)</td>
<?php
 	for($ms1 = 1; $ms1<=12;$ms1++){ $bl1 = 'b'.$ms1;
	$ch1 = mysqli_query($conn, "SELECT sum($bl1) as bl1 FROM db_curah_hujan_bln WHERE tahun='$thn1' and estate='$pu' and detail='Curah Hujan' "); 
	while ($cch1 = mysqli_fetch_array($ch1)){ $chj1 = $cch1['bl1'];	} ?>
<td style="vertical-align:middle;text-align:right;width:40"><?php echo number_format($chj1,0,",",".") ?></td>
<?php } ?>
<tr style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center;width:40">(Hari)</td>
<?php
 	for($ms1 = 1; $ms1<=12;$ms1++){ $bl1 = 'b'.$ms1;
	$ch2 = mysqli_query($conn, "SELECT sum($bl1) as bl2 FROM db_curah_hujan_bln WHERE tahun='$thn1' and estate='$pu' and detail='Hari Hujan' "); 
	while ($cch2 = mysqli_fetch_array($ch2)){$chj2 = $cch2['bl2'];  }	?>
<td style="vertical-align:middle;text-align:right;width:40"><?php echo number_format($chj2,0,",",".") ?></td>
<?php } ?>
 </tr>
 </tbody>
</table>
<br>
<table id="example" class="element table-bordered" width="100%">
<thead class="bg-primary">
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
<th style="vertical-align:middle;text-align:center" colspan="<?php echo $bln1+1 ?>">Rainfall (mm)</th>
<th style="vertical-align:middle;text-align:center" colspan="<?php echo $bln1+1 ?>">Rainday</th>
<tr class="text-white" style="border: 1px solid black">
<?php for($ms = 1; $ms<=$bln1;$ms++){$bg = 'b'.$ms;	 
echo '<th style="vertical-align:middle;text-align:center">'.tbln($bg).'</th>'; } ?>
<th style="vertical-align:middle;text-align:center"><br>sd.Bi<br><br></th>
<?php for($ms = 1; $ms<=$bln1;$ms++){$bg = 'b'.$ms;	 
echo '<th style="vertical-align:middle;text-align:center">'.tbln($bg).'</th>'; } ?>
<th style="vertical-align:middle;text-align:center"><br>sd.Bi<br><br></th>
</tr>
</thead>
<tbody>
<?php 
if($pu=='BGA'){
$rg = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and periode='1' and (estate='BGA' OR ket='Area') ");
}else{$rg = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and estate='$pu' group by estate ");}
while ($tp = mysqli_fetch_array($rg)){ $region = $tp['estate'];?>
<tr style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center;width:10;border-bottom:<?php echo $bb ?>"><?php echo ch($region); ?></td> 
<?php 
if($pu=='BGA'){
$thjna = 0; 	
for($ms = 1; $ms<=$bln1;$ms++){ $btg = 'b'.$ms;
$chjh = mysqli_query($conn, "SELECT sum($btg) as btg FROM db_curah_hujan_bln where tahun='$thn1' and estate='$region' and detail='Curah Hujan' ");
while ($tph = mysqli_fetch_array($chjh)){ $datt = $tph['btg']; $thjna += $datt; } 
if($datt>0 and $datt<=100 ){
$fp0 = '#000'; $wp0 = '#FF0';}//kuning
elseif($datt>100 and $datt<=300 ){
$fp0 = '#000'; $wp0 = '#0F0';}//biru
elseif($datt>300 and $datt<=500 ){
$fp0 = '#FFF'; $wp0 = '#F36';}//merah
elseif($datt>500 ){$fp0 = '#FFF'; $wp0 = '#F00';}//Merah tua
else{$fp0 = '#FFF'; $wp0 = '';}	 
echo '<td style="vertical-align:middle;text-align:right;background:'.$wp0.';color:'.$fp0.'">'.number_format($datt,0).'</td>'; } 
echo '<td style="vertical-align:middle;text-align:right">'.number_format($thjna,0).'</td>'; 
}else{///
$thjn = 0; 
for($ms = 1; $ms<=$bln1;$ms++){$bg = 'b'.$ms;
$chj = mysqli_query($conn, "SELECT sum(total) as bln FROM db_curah_hujan where tahun='$thn1' and periode='$ms' and estate='$region' and detail='Curah Hujan' ");
while ($tp = mysqli_fetch_array($chj)){ $chj0 = $tp['bln']; $thjn += $tp['bln'];  } 
if($chj0>0 and $chj0<=100 ){
$fp1 = '#000'; $wp1 = '#FF0';}//kuning
elseif($chj0>100 and $chj0<=300 ){
$fp1 = '#000'; $wp1 = '#0F0';}//biru
elseif($chj0>300 and $chj0<=500 ){
$fp1 = '#FFF'; $wp1 = '#F36';}//merah
elseif($chj0>500 ){$fp1 = '#FFF'; $wp1 = '#F00';}//Merah tua
else{$fp1 = '#FFF'; $wp1 = '';}	 
echo '<td style="vertical-align:middle;text-align:center;background:'.$wp1.';color:'.$fp1.'">'.round($chj0,0).'</td>';  } 
echo '<td style="vertical-align:middle;text-align:center">'.round($thjn,0).'</td>'; 
} ///
?>

<?php 
if($pu=='BGA'){
$thha = 0; 	
for($ms = 1; $ms<=$bln1;$ms++){ $btg = 'b'.$ms;
$chjh = mysqli_query($conn, "SELECT sum($btg) as btg FROM db_curah_hujan_bln where tahun='$thn1' and estate='$region' and detail='Hari Hujan' ");
while ($tph = mysqli_fetch_array($chjh)){ $datt = $tph['btg'];  $thha += $tph['btg']; } 
echo '<td style="vertical-align:middle;text-align:center">'.round($datt,0).'</td>';} 
echo '<td style="vertical-align:middle;text-align:center">'.round($thha,0).'</td>';
}else{///
$hh = 0; $thh = 0; 
for($ms = 1; $ms<=$bln1;$ms++){
for($jh = 1; $jh<=31;$jh++){$tg1 = 'tgl'.$jh;	
$chjh = mysqli_query($conn, "SELECT sum($tg1) as tg1 FROM db_curah_hujan where tahun='$thn1' and periode='$ms' and estate='$region' and detail='Curah Hujan' ");
while ($tph = mysqli_fetch_array($chjh)){ if($tph['tg1']>0){$hh++; $thh++;}else{$hh=$hh; $thh=$thh;} }} 
echo '<td style="vertical-align:middle;text-align:center">'.round($hh,0).'</td>';} 
echo '<td style="vertical-align:middle;text-align:center">'.round($thh,0).'</td>';
} ///

?>
 </tr>
 <?php  } ?>
 </tbody>
</table>                                
</div></div></div>
</div></div></section>

<?php $fr1 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln2' and ket<>'M' and ket<>'L' ");	
while ($fg1 = mysqli_fetch_array($fr1)){$result1[] = $fg1; }
for($ms = 1; $ms<=$w0;$ms++){	
$fr2 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' and ket<>'M' and ket<>'L'  ");	
while ($fg2 = mysqli_fetch_array($fr2)){$result2[] = $fg2;   } }

for($ms = 1; $ms<=$bln1;$ms++){	
$fr3 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$ms' and ket<>'M' and ket<>'L'  ");	
while ($fg3 = mysqli_fetch_array($fr3)){$result3[] = $fg3;   } } 
?>
<script>
if ($("#Curah_hujan1").length) {
var ctx = document.getElementById("Curah_hujan1").getContext("2d");
var myChart = new Chart(ctx, {
type: "bar",
data: {
labels: [<?php 
	foreach($result1 as $a1){ $act1 = 'tgl'.$a1['tgl']; 
	$ac1 = mysqli_query($conn, "SELECT sum($act1) as act1 FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln2' and estate='$pu' and detail='Curah Hujan' "); 
	while ($nb1 = mysqli_fetch_array($ac1)){ if($nb1['act1']>0){echo str_replace("tgl","",$act1).',';} } } 
	foreach($result2 as $a2){ $act2 = 'tgl'.$a2['tgl'];
	$ac2 = mysqli_query($conn, "SELECT sum($act2) as act2 FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln1' and estate='$pu' and detail='Curah Hujan' ");	
	while ($nb2 = mysqli_fetch_array($ac2)){ if($nb2['act2']>0){echo str_replace("tgl","",$act2).',';} } }
?>],
datasets: [
{label: "Standar",type: "line",
	data: [<?php 
	foreach($result1 as $a3){ $act3 = 'tgl'.$a3['tgl']; 
	$ac3 = mysqli_query($conn, "SELECT sum($act3) as act3 FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln2' and estate='$pu' and detail='Curah Hujan' "); 
	while ($nb3 = mysqli_fetch_array($ac3)){ if($nb3['act3']>0){echo '20,';} } } 
	foreach($result2 as $a4){ $act4 = 'tgl'.$a4['tgl'];
	$ac4 = mysqli_query($conn, "SELECT sum($act4) as act4 FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln1' and estate='$pu' and detail='Curah Hujan' ");	
	while ($nb4 = mysqli_fetch_array($ac4)){ if($nb4['act4']>0){echo '20,';} } }
	?>],
	backgroundColor: "rgba(255, 64, 123,0)",
	borderColor: "rgba(255, 64, 123,1)",
	
	pointRadius: 0, borderWidth: 6 },
{label: "Aktual",type: "bar",
	data: [<?php 
	foreach($result1 as $a5){ $act5 = 'tgl'.$a5['tgl']; 
	$ac5 = mysqli_query($conn, "SELECT sum($act5) as act5 FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln2' and estate='$pu' and detail='Curah Hujan' "); 
	while ($nb5 = mysqli_fetch_array($ac5)){ if($nb5['act5']>0){echo round($nb5['act5'],2).',';} } } 
	foreach($result2 as $a6){ $act6 = 'tgl'.$a6['tgl']; 
	$ac6 = mysqli_query($conn, "SELECT sum($act6) as act6 FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln1' and estate='$pu' and detail='Curah Hujan' "); 
	while ($nb6 = mysqli_fetch_array($ac6)){ if($nb6['act6']>0){echo round($nb6['act6'],2).',';} } }  
	?>],
	backgroundColor: "rgba(89, 105, 255,1)",
	borderColor: "rgba(89, 105, 255,1)",
	borderWidth: 1 }
		  ] },
options: {
responsive: true,	
tooltips: {mode: 'index',intersect: false, 
//callbacks: {label: function(tooltipItem, data) {return currency(tooltipItem.yLabel,'.');}} 
},
hover: {mode: 'nearest',intersect: false},
legend: {display: true, position: "top",
} }			
		
		 }); }	
//----------------------------------------------------------			
if ($("#Curah_hujan2").length) {
var ctx = document.getElementById("Curah_hujan2").getContext("2d");
var myChart = new Chart(ctx, {
type: "bar",
data: {
labels: [<?php 
	foreach($result3 as $a2){ $act2 = 'tgl'.$a2['tgl']; $bl2 = $a2['periode'];
	$ac2 = mysqli_query($conn, "SELECT sum($act2) as act2 FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bl2' and estate='$pu' and detail='Curah Hujan' ");	
	while ($nb2 = mysqli_fetch_array($ac2)){ if($nb2['act2']>0){echo str_replace("tgl","",$act2).',';} } }
?>],
datasets: [
{label: "Standar",type: "line",
	data: [<?php 
	foreach($result3 as $a4){ $act4 = 'tgl'.$a4['tgl']; $bl4 = $a4['periode'];
	$ac4 = mysqli_query($conn, "SELECT sum($act4) as act4 FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bl4' and estate='$pu' and detail='Curah Hujan' ");	
	while ($nb4 = mysqli_fetch_array($ac4)){ if($nb4['act4']>0){echo '20,';} } }
	?>],
	backgroundColor: "rgba(255, 64, 123,0)",
	borderColor: "rgba(255, 64, 123,1)",
	pointRadius: 0, borderWidth: 6 },
{label: "Aktual",type: "line",
	data: [<?php 
	foreach($result3 as $a6){ $act6 = 'tgl'.$a6['tgl']; $bl6 = $a6['periode'];
	$ac6 = mysqli_query($conn, "SELECT sum($act6) as act6 FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bl6' and estate='$pu' and detail='Curah Hujan' "); 
	while ($nb6 = mysqli_fetch_array($ac6)){ if($nb6['act6']>0){echo round($nb6['act6'],2).',';} } }  
	?>],
	backgroundColor: "rgba(0, 0, 255,0.1)",
	borderColor: "rgba(89, 105, 255,1)",
	pointRadius: 0, borderWidth: 5 },
		  ] },
options: {
responsive: true,	
tooltips: {mode: 'index',intersect: false, 
//callbacks: {label: function(tooltipItem, data) {return currency(tooltipItem.yLabel,'.');}}
 },
hover: {mode: 'nearest',intersect: false},
legend: {display: true, position: "top",  labels: {usePointStyle: false } },
    //plugins: {title: {display: true, text: (ctx) => 'Tooltip position mode: ' + ctx.chart.options.plugins.tooltip.position},}
 }			
		
		 }); }	
//----------------------------------------------------------				
</script>
<script type="text/javascript">
//---------------------------------------------------
$(document).ready(function () {		
        var table = $('.content-table').DataTable({
            scrollY: '70vh',
            scrollCollapse: true,
            scrollX: true,
			bSort: false,
			bFilter: false, bSort: false, bInfo: false,
           //  autoWidth: false,

            columnDefs: [ { targets: [0,1], width: '100px' }, ],
            initComplete: function () {
                this.api().columns().every(function () {
                    var that = this;
                    $('input', this.footer()).on('keyup change clear', function () {
                        if (that.search() !== this.value) {
                            that
                                .search(this.value)
                                .draw();
                        }  });   });   }   });

        $('a.toggle-vis').on('click', function (e) {
            e.preventDefault();
            var column = table.column($(this).attr('data-column'));
            column.visible(!column.visible());
			        });	
//--------------------------------------------------------
    });
</script>    

<script type="text/javascript">
//---------------------------------------------------
$(document).ready(function(){
$('#download').click(function () {
f = document.getElementById('export').value;	
if(f==''){
document.getElementById('export').focus();
}else{
var url = "../Excel/excel_curahhujan?pu=<?php echo $pu?>&pi=<?php echo $pi?>&pl=<?php echo $pl?>&ep=" + f;	
window.location.href = url; }	
}); });
</script>