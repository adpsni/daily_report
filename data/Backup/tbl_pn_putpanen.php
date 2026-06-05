<?php  include 'index.php';  include 'fungsi.php';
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
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='ESTATE')  ");	
if(mysqli_num_rows($pu0)==0){$pu ='BGA'; }else{$pu = $pu;} 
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
$tsdhi = sdhi($w0);
$sbl = sdbl($bln1);
$sbh = sdbh($bln1);
if($bln1=='1'){  $bg1='h1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5';
}elseif($bln1=='2'){ $bg1='b1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5';
}elseif($bln1=='3'){  $bg1='b1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5';
}elseif($bln1=='4'){  $bg1='b1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5';
}elseif($bln1=='5'){  $bg1='b1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5';
}elseif($bln1=='6'){  $bg1='b1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5';
}elseif($bln1=='7'){  $bg1='b2';$bg2='b3';$bg3='b4';$bg4='b5';$bg5='b6';
}elseif($bln1=='8'){  $bg1='b3';$bg2='b4';$bg3='b5';$bg4='b6';$bg5='b7';
}elseif($bln1=='9'){  $bg1='b4';$bg2='b5';$bg3='b6';$bg4='b7';$bg5='b8';
}elseif($bln1=='10'){ $bg1='b5';$bg2='b6';$bg3='b7';$bg4='b8';$bg5='b9';
}elseif($bln1=='11'){ $bg1='b6';$bg2='b7';$bg3='b8';$bg4='b9';$bg5='b10';
}elseif($bln1=='12'){ $bg1='b7';$bg2='b8';$bg3='b9';$bg4='b10';$bg5='b11';} 
?>
<main id="main" class="main">
<div class="pagetitle">
<h1>OUTPUT PEMANEN</h1>
<nav><ol class="breadcrumb">
</ol></nav></div><!-- End Page Title -->

<div class="row"><div class="col-lg-12">
              <!-- Browser Default Validation -->
              <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" >

                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Unit  </span>
            <select name="pu" id="pu" class="form-control" aria-describedby="inputGroupPrepend2">
            <option value="<?php echo $pu ?>"  selected><?php echo uk($pu) ?></option>
			<?php $q2 = mysqli_query($conn,"select * from db_region where em='BGA' or em='REGION' or em='ESTATE' ");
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
                  </div>
                </div>
                
                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Tgl HL</span>
            		<input type="date" name="pl2" id="pl2" value="<?php echo $pl ?>" class="form-control" aria-describedby="inputGroupPrepend2" >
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
			@import "../media/media_datatable/css/demo_table_jui.css";
			@import "../media/media_datatable/examples_support/themes/smoothness/jquery-ui-1.8.4.custom.css";
			@import "../media/media_datatable/media_ColVis/css/ColVisAlt.css";			
		</style>                                      
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/js/jquery.js"></script>
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/media_FixedColumns/js/FixedColumns.js"></script>  
<script type="text/javascript" language="javascript" src="../media/media_datatable/examples_support/syntax/js/shCore.js"></script> 
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/media_FixedColumns/js/FixedHeader.js"></script> 
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/media_ColVis/js/ColVis.js"></script>  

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

<div class="table-responsive"> 
<table id="example" class="content-table compact table-bordered" width="100%"> 
<thead class="bg-primary">
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
<th style="vertical-align:middle;text-align:center" colspan="5">HISTORIS BULANAN</th>
<th style="vertical-align:middle;text-align:center" colspan="12">Historis Per Tanggal Bulan ini</th>
<th style="vertical-align:middle;text-align:center" colspan="2">REKAP</th>
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center"><?php echo tbln($bg1) ?></th>
<th style="vertical-align:middle;text-align:center"><?php echo tbln($bg2) ?></th>
<th style="vertical-align:middle;text-align:center"><?php echo tbln($bg3) ?></th>
<th style="vertical-align:middle;text-align:center"><?php echo tbln($bg4) ?></th>
<th style="vertical-align:middle;text-align:center"><?php echo tbln($bg5) ?></th>
<?php
if($w0<=10){$wa = 1; $wb = 10;}else{$wa = $w0-9; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
if($ml=='M' or $ml=='L'){$tm = '#F00'; $tm2='';}else{$tm=''; $tm2='';}	
echo '<th style="vertical-align:middle;color:'.$tm.';background:'.$tm2.';text-align:center">Tgl<br><strong>'.$ms.'</strong></th>'; } ?>
<th style="vertical-align:middle;text-align:center">Var</th>
<th style="vertical-align:middle;text-align:center">Hi-HL</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
</tr>
</thead>
<tbody>
<?php $no = 0; if($pu=='BGA'){	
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
if(substr($region,0,3)<>'BGA' or substr($region,0,3)<>'REG' or substr($region,0,3)<>'ARE' or substr($region,0,3)<>'KAL' or substr($region,0,3)<>'RIA'){
if(strlen($region)==4){$est='LEFT(estate,4)';}else{$est = 'estate';} }else{$est='estate'; }
if(substr($region,0,3)=='BGA'){ $esum = "id_area>'' "; }
elseif(substr($region,0,3)=='KAL' or substr($region,0,3)=='RIA'){ $esum = "id_lokasi='".$region."'"; }
elseif(substr($region,0,3)=='REG'){ $esum = "id_region='".$region."'"; }
elseif(substr($region,0,3)=='Are'){  $esum = "id_area='".$region."'"; }
else{ $esum = $est."='".$region."'"; }
//----------------------------------------------------------------- Tk yang dijumlah Output = (Ton/TK)
$Fatila = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and detail='Produksi (Ton)' THEN $bg1 ELSE 0 END) AS pbg1,
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and detail='Produksi (Ton)' THEN $bg2 ELSE 0 END) AS pbg2,
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and detail='Produksi (Ton)' THEN $bg3 ELSE 0 END) AS pbg3,
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and detail='Produksi (Ton)' THEN $bg4 ELSE 0 END) AS pbg4,
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and detail='Produksi (Ton)' THEN $bg5 ELSE 0 END) AS pbg5,
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and detail='Produksi (Ton)' THEN $sbl ELSE 0 END) AS psbl FROM db_produksi_aktual_bulanan  ");
						
$Fatilb = mysqli_query($conn, "SELECT 
							SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and detail='HK Panen' THEN $bg1 ELSE 0 END) AS tbg1,
							SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and detail='HK Panen' THEN $bg2 ELSE 0 END) AS tbg2,
							SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and detail='HK Panen' THEN $bg3 ELSE 0 END) AS tbg3,
							SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and detail='HK Panen' THEN $bg4 ELSE 0 END) AS tbg4,
							SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and detail='HK Panen' THEN $bg5 ELSE 0 END) AS tbg5,
							SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and detail='HK Panen' THEN $sbl ELSE 0 END) AS tsbl								
                                     FROM db_panen_bln  ");									 
//-----------------------------------------------------------------
while ($pt0 = mysqli_fetch_array($Fatila)){
if($pt0['pbg1']==0){$pbg1=0;}else{$pbg1=$pt0['pbg1']*1000; }
if($pt0['pbg2']==0){$pbg2=0;}else{$pbg2=$pt0['pbg2']*1000; }
if($pt0['pbg3']==0){$pbg3=0;}else{$pbg3=$pt0['pbg3']*1000; }
if($pt0['pbg4']==0){$pbg4=0;}else{$pbg4=$pt0['pbg4']*1000; }
if($pt0['pbg5']==0){$pbg5=0;}else{$pbg5=$pt0['pbg5']*1000; }
if($pt0['psbl']==0){$psbl=0;}else{$psbl=$pt0['psbl']*1000; }
 }

while ($pt0 = mysqli_fetch_array($Fatilb)){
if($pt0['tbg1']==0){$tbg1=0;}else{$tbg1=$pt0['tbg1']; }
if($pt0['tbg2']==0){$tbg2=0;}else{$tbg2=$pt0['tbg2']; }
if($pt0['tbg3']==0){$tbg3=0;}else{$tbg3=$pt0['tbg3']; }
if($pt0['tbg4']==0){$tbg4=0;}else{$tbg4=$pt0['tbg4']; }
if($pt0['tbg5']==0){$tbg5=0;}else{$tbg5=$pt0['tbg5']; }
if($pt0['tsbl']==0){$tsbl=0;}else{$tsbl=$pt0['tsbl']; }
 }

if($pbg1==0 or $tbg1==0){$hbg1=0;}else{$hbg1=$pbg1/$tbg1; }
if($pbg2==0 or $tbg2==0){$hbg2=0;}else{$hbg2=$pbg2/$tbg2; }
if($pbg3==0 or $tbg3==0){$hbg3=0;}else{$hbg3=$pbg3/$tbg3; }
if($pbg4==0 or $tbg4==0){$hbg4=0;}else{$hbg4=$pbg4/$tbg4; }
if($pbg5==0 or $tbg5==0){$hbg5=0;}else{$hbg5=$pbg5/$tbg5; } 
  

$t1 = mysqli_query($conn, "SELECT sum($ptg1) as Pptg1, sum($ptg2) as Pptg2, sum($tsdhi) as Ptshi FROM 
db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and detail='Produksi (Ton)' ");
while ($pt1 = mysqli_fetch_array($t1)){
	if($pt1['Pptg1']==0){$Phi = 0;}else{$Phi = $pt1['Pptg1']*1000;}
	if($pt1['Pptg2']==0){$Phl = 0;}else{$Phl = $pt1['Pptg2']*1000;}
	if($pt1['Ptshi']==0){$Ptshi = 0;}else{$Ptshi = $pt1['Ptshi']*1000;} }

$t2 = mysqli_query($conn, "SELECT sum($ptg1) as Tptg1, sum($ptg2) as Tptg2, sum($tsdhi) as Ttshi FROM 
db_panen where tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and detail='TK Panen' ");
while ($pt2 = mysqli_fetch_array($t2)){
	if($pt2['Tptg1']==0){$Thi = 0;}else{$Thi = $pt2['Tptg1'];} 
	if($pt2['Tptg2']==0){$Thl = 0;}else{$Thl = $pt2['Tptg2'];} 
	if($pt2['Ttshi']==0){$Ttshi = 0;}else{$Ttshi = $pt2['Ttshi'];} }
if($Phi==0 or $Thi==0){$hi=0;}else{$hi = ($Phi/$Thi); }
if($Phl==0 or $Thl==0){$hl=0;}else{$hl = ($Phl/$Thl); }
if($Ptshi==0 or $Ttshi==0){$shi=0;}else{$shi = ($Ptshi/$Ttshi); }
if(($psbl+$Ptshi)==0 or ($tsbl+$Ttshi)==0){$sbi=0;}else{$sbi = (($psbl+$Ptshi)/($tsbl+$Ttshi)); }

if($hi==0 or $hl==0){$kurang=''; }else{ $kurang = (($Phi/$Thi)-($Phl/$Thl)); }
if($kurang<0 ){$fp0 = '#FFF'; $wp0 = '#F00';}//merah
elseif($kurang>0 ){$fp0 = '#000'; $wp0 = '#0F0';}//biru
else{$fp0 = '#FFF'; $wp0 = '';}
if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(strlen($region)==4 and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center;width:150;background-color:<?php echo $bb ?>"><?php echo uk($region); ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($hbg1==0){echo '';}else{echo number_format($hbg1,0);} ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($hbg2==0){echo '';}else{echo number_format($hbg2,0);} ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($hbg3==0){echo '';}else{echo number_format($hbg3,0);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($hbg4==0){echo '';}else{echo number_format($hbg4,0);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($hbg5==0){echo '';}else{echo number_format($hbg5,0);} ?></td>
<?php if($w0<=10){$wa = 1; $wb = 10;}else{$wa = $w0-9; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $pus = 'tgl'.$ms;
$Crh1 = mysqli_query($conn, "SELECT sum($pus) as tkp FROM db_panen where tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and detail='TK Panen' ");	
$Crh2 = mysqli_query($conn, "SELECT sum($pus) as prd FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and detail='Produksi (Ton)' ");	
while ($cr1 = mysqli_fetch_array($Crh1)){$tkp = $cr1['tkp']; }
while ($cr2 = mysqli_fetch_array($Crh2)){$prd = $cr2['prd']; }
if($prd==0 or $tkp==0){$opt = 0;}else{$opt = round(($prd*1000)/$tkp,0);}
?>
<td style="vertical-align:middle;text-align:right;width:60;color:<?php if($opt==0){echo '#FFF';}else{echo '';} ?>;
background-color:<?php echo $bb ?>"><?php if($opt==0){echo '';}else{echo number_format($opt,0);} ?></td>
<?php } ?>
<td style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:<?php if($kurang>0){echo '#0F0';}else{echo '#F00';} ?>">
<?php if($kurang>0){ echo '▲';}elseif($kurang<0){ echo '▼';}else{echo '';}	 ?></td>
<td style="vertical-align:middle;text-align:right;width:60;background-color:<?php echo $bb ?>
;background:<?php echo $wp0 ?>;color:<?php echo $fp0 ?>"><?php if($kurang==0){echo '';}else{echo number_format($kurang,0);} ?></td>

<td style="vertical-align:middle;text-align:right;
background-color:<?php echo $bb ?>"><?php if($shi==0){echo '';}else{echo number_format($shi,0);} ?></td>
<td style="vertical-align:middle;text-align:right;
background-color:<?php echo $bb ?>"><?php if($sbi==0){echo '';}else{echo number_format($sbi,0);} ?></td>
 </tr>
 <?php } ?>
 </tbody>
</table>
</div>
</div></div></div></div></section>
<script type="text/javascript">
//---------------------------------------------------
$(document).ready(function(){
$('#download').click(function () {
f = document.getElementById('export').value;	
if(f==''){
alert('Pilih versi Download');
}else{
var url = "../Excel/excel_tbl_pn_putpanen?pu=<?php echo $pu?>&pi=<?php echo $pi?>&pl=<?php echo $pl?>&ep=" + f;	
window.location.href = url; }	
}); });
</script> 
<script>
$(document).ready(function () {
        // Setup - add a text input to each footer cell
        //$('.content-table tfoot th').each(function () {
        //    var title = $(this).text();
            //$(this).html('<input type="text" placeholder="Search ' + title + '" />');
        //});

        // DataTable
        var table = $('.content-table').DataTable({
            scrollY: '70vh',
            scrollCollapse: true,
            scrollX: true,
			"bSort": false,
           //  autoWidth: false,

            columnDefs: [ { targets: [0,1], width: '100px' }, ],
            initComplete: function () {
                // Apply the search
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
            // Get the column API object
            var column = table.column($(this).attr('data-column'));
            // Toggle the visibility
            column.visible(!column.visible());
        });
//--------------------------------------------------------
window.onload = function(){document.getElementById('pl2').disabled=true}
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
</script> 