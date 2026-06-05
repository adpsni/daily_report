<?php  include 'index.php';  include 'fungsi.php'; //include 'footer.php'; include 'conn.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
    </script>  ';
	     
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
$thn1 = substr($pi,0,4); 
$thn2 = $thn1-1;
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1);}else{$ptg1 = 'tgl'.$w0;}
if(substr($w1,0,1)==0){$ptg2 = 'tgl'.substr($w1,1);}else{$ptg2 = 'tgl'.$w1;}
if(substr(substr($pi,5,2),0,1)==0){$bln1 = substr(substr($pi,5,2),1);}else{$bln1 = substr($pi,5,2);}
$bln2=$bln1-1;
$tsdhi = sdhi($w0);
$sbl = sdbl($bln1);
$sbh = sdbh($bln1);
if($bln1=='1' or $bln1=='2' or $bln1=='3' or $bln1=='4' or $bln1=='5' or $bln1=='6'){
$bg1='b1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5'; }elseif($bln1>6){  
$bg1='b'.$bln1-5 ;$bg2='b'.$bln1-4; $bg3='b'.$bln1-3; $bg4='b'.$bln1-2; $bg5='b'.$bln1-1; }
 
$item = 'RPNS'; //Ripeness
$std = mysqli_query($conn, "SELECT 
	sum(CASE WHEN id='$item' and detail='Excellent' THEN sub1 ELSE 0 END) AS exce1,
	sum(CASE WHEN id='$item' and detail='Excellent' THEN sub2 ELSE 0 END) AS exce2,
	sum(CASE WHEN id='$item' and detail='Good' THEN sub1 ELSE 0 END) AS good1,
	sum(CASE WHEN id='$item' and detail='Good' THEN sub2 ELSE 0 END) AS good2,
	sum(CASE WHEN id='$item' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS sati1,
	sum(CASE WHEN id='$item' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS sati2,
	sum(CASE WHEN id='$item' and detail='Fair' THEN sub1 ELSE 0 END) AS fair1,
	sum(CASE WHEN id='$item' and detail='Fair' THEN sub2 ELSE 0 END) AS fair2,
	sum(CASE WHEN id='$item' and detail='Poor' THEN sub1 ELSE 0 END) AS poor1,
	sum(CASE WHEN id='$item' and detail='Poor' THEN sub2 ELSE 0 END) AS poor2				
                                     FROM db_mutubuah_std  ");	
while ($std2 = mysqli_fetch_array($std)) { 
//$exce1 = $std2['exce1'];$exce2 = $std2['exce2'];
$good1 = $std2['good1'];$good2 = $std2['good2'];
$sati1 = $std2['sati1'];$sati2 = $std2['sati2'];
$fair1 = $std2['fair1'];$fair2 = $std2['fair2'];
$poor1 = $std2['poor1'];$poor2 = $std2['poor2']; } ?>
<main id="main" class="main">
<div class="pagetitle">
<h1>RIPENESS</h1>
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
                <div class="col-2">
              <button type="button" class="btn btn-info rounded-pill" data-bs-toggle="modal" data-bs-target="#standar">Legenda</button>
                </div>
                                
                <div class="col-md-2">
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
<?php //data-bs-backdrop="false" ?>
<div class="modal fade" id="standar" tabindex="-1" >
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title">Standar Ripeness</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
<div class="table-responsive">        
<table class="table table-bordered">
<thead>
<tr bgcolor="#CCCCCC">
<th style="text-align:center">No</th>
<th style="text-align:center">Uraian</th>
<th style="text-align:center">Standar</th>
</tr>
</thead>
<?php $i=1;
$result = mysqli_query($conn,"SELECT * FROM db_mutubuah_std where id='$item'");
while($row = mysqli_fetch_array($result)) { if($row['detail']<>'Excellent'){$wn = $row["detail"];
if($wn=='Standar' 		   ){$fn = '#000'; $wb = ''; $std_show = $row["sub1"].' '.$row["sub2"].'%';}
elseif($wn=='Poor' 		   ){$fn = '#FFF'; $wb = '#F00'; 
if($row['sub1']=='>' or $row['sub1']=='<' or $row['sub1']=='='){$psh = ' ';}else{$psh = ' sd ';}	
$std_show = $row["sub1"].$psh.$row["sub2"];}//merah
elseif($wn=='Satisfactory' ){$fn = '#000'; $wb = '#FC0';
if($row['sub1']=='>' or $row['sub1']=='<' or $row['sub1']=='='){$psh = ' ';}else{$psh = ' sd ';}	
$std_show = $row["sub1"].$psh.$row["sub2"];}//kuning
elseif($wn=='Fair'         ){$fn = '#000'; $wb = '#FF0';
if($row['sub1']=='>' or $row['sub1']=='<' or $row['sub1']=='='){$psh = ' ';}else{$psh = ' sd ';}	
$std_show = $row["sub1"].$psh.$row["sub2"];}//kuning tua
elseif($wn=='Good'         ){$fn = '#000'; $wb = '#0F0';
if($row['sub1']=='>' or $row['sub1']=='<' or $row['sub1']=='='){$psh = ' ';}else{$psh = ' sd ';}	
$std_show = $row["sub1"].$psh.$row["sub2"];}//biru
//elseif($wn=='Excellent'    ){$fn = '#FFF'; $wb = '#00F';
//if($row['sub1']=='>' or $row['sub1']=='<' or $row['sub1']=='='){$psh = ' ';}else{$psh = ' sd ';}	
//$std_show = $row["sub1"].$psh.$row["sub2"];}//Hijau
else{$fn = '#000'; $wb = ''; $std_show ='';}			
?>
<tr>
<td align="center" style="background:<?php echo $wb ?>;color:<?php echo $fn ?>"><?php echo $i; ?></td>
<td align="left" style="background:<?php echo $wb ?>;color:<?php echo $fn ?>"><?php echo $row["detail"] ?></td>
<td align="center" style="background:<?php echo $wb ?>;color:<?php echo $fn ?>"><?php echo $std_show ?></td>
</tr>
<?php $i++; } } ?>
</table>
</div>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
</div>
</div>
</div>
</div><!-- End Disabled Backdrop Modal-->
               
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
<?php $no=0;
if($pu=='BGA'){	$rg = mysqli_query($conn, "SELECT * FROM db_region where em='BGA' or em='REGION' order by bg ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='ESTATE') order by data_order,kelompok "); 
}elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or (rank='ESTATE' and reg='$pu') order by data_order,kelompok ");
}elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (ar='$pu' and em='ESTATE') or (ar='$pu' and em='DIVISI' and kkr='AKTIF') order by ar ");
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");	}
while ($tp = mysqli_fetch_array($rg)){ $region = $tp['nama_region']; $no++;
//-----------------------------------------------------------------
$Fatil = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and estate='$region' and ket='Aktual' and id_detail='RPNS' THEN $bg1 ELSE 0 END) AS bg1,
						SUM(CASE WHEN tahun='$thn1' and estate='$region' and ket='Aktual' and id_detail='RPNS' THEN $bg2 ELSE 0 END) AS bg2,
						SUM(CASE WHEN tahun='$thn1' and estate='$region' and ket='Aktual' and id_detail='RPNS' THEN $bg3 ELSE 0 END) AS bg3,
						SUM(CASE WHEN tahun='$thn1' and estate='$region' and ket='Aktual' and id_detail='RPNS' THEN $bg4 ELSE 0 END) AS bg4,
						SUM(CASE WHEN tahun='$thn1' and estate='$region' and ket='Aktual' and id_detail='RPNS' THEN $bg5 ELSE 0 END) AS bg5						
                                     FROM db_mutubuah_bln  ");									 
while ($pt0 = mysqli_fetch_array($Fatil)){
if($pt0['bg1']==0){$avn1=0;}else{$avn1=$pt0['bg1']; }
if($pt0['bg2']==0){$avn2=0;}else{$avn2=$pt0['bg2']; }
if($pt0['bg3']==0){$avn3=0;}else{$avn3=$pt0['bg3']; }
if($pt0['bg4']==0){$avn4=0;}else{$avn4=$pt0['bg4']; }
if($pt0['bg5']==0){$avn5=0;}else{$avn5=$pt0['bg5']; }  }
 
$t1 = mysqli_query($conn, "SELECT sum($ptg1) as ptg1, sum($ptg2) as ptg2, sum($tsdhi) as shi FROM 
db_mutubuah where tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='RPNS' ");
while ($pt1 = mysqli_fetch_array($t1)){$hi = $pt1['ptg1']; $hl = $pt1['ptg2']; $nshi = $pt1['shi']; }
$jshi = 0;
for($ns = 1; $ns<=$w0;$ns++){ $tgl = 'tgl'.$ns;
$bfr0 = mysqli_query($conn, "SELECT sum($tgl) as tgl FROM db_mutubuah WHERE tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='RPNS' ");	
while ($bfr = mysqli_fetch_array($bfr0)){
$n0 = $bfr['tgl']; if($bfr['tgl']==0){$jshi=$jshi;}else{$jshi++; }  }  }
if($nshi==0 or $jshi==0){$shi=0;}else{$shi = $nshi/$jshi;}

$bfr1 = mysqli_query($conn, "SELECT sum($sbl) as sbl  FROM db_mutubuah_bln WHERE tahun='$thn1' and estate='$region' and ket='Aktual' and id_detail='RPNS' ");	
while ($bfr2 = mysqli_fetch_array($bfr1)){ if($bfr2['sbl']==0){$sbl=0;}else{$sbl = $bfr2['sbl']; } }
if($sbl==0 or $shi==0){$sbi=0;}else{$sbi= ($sbl+$shi)/$bln1;}
//-----------------------------------------------------------------
if($hi==0 or $hl==0){$kurang=0; }else{ $kurang = ($hi-$hl); } 
if($kurang<0 ){
$fp0 = '#FFF'; $wp0 = '#F00';}//merah
elseif($kurang>0 ){
$fp0 = '#000'; $wp0 = '#0F0';}//biru
else{$fp0 = '#FFF'; $wp0 = '';}

if($shi>$poor1 and $shi<=$poor2 ){$fp2 = '#FFF'; $wp2 = $merah;}
elseif($shi>$sati1 and $shi<=$sati2 ){$fp2 = '#000'; $wp2 = $lime;}
elseif($shi>$fair1 and $shi<=$fair2 ){$fp2 = '#000'; $wp2 = $kuning;}
elseif($shi>$good1 and $shi<=$good2 ){$fp2 = '#000'; $wp2 = $hijau;}
else{$fp2 = '#FFF'; $wp2 = '';}

if($sbi>$poor1 and $sbi<=$poor2 ){$fp3 = '#FFF'; $wp3 = $merah;}
elseif($sbi>$sati1 and $sbi<=$sati2 ){$fp3 = '#000'; $wp3 = $lime;}
elseif($sbi>$fair1 and $sbi<=$fair2 ){$fp3 = '#000'; $wp3 = $kuning;}
elseif($sbi>$good1 and $sbi<=$good2 ){$fp3 = '#000'; $wp3 = $hijau;}
else{$fp3 = '#FFF'; $wp3 = '';}

if($avn1>$poor1 and $avn1<=$poor2 ){$fs1 = '#FFF'; $ws1 = $merah;}
elseif($avn1>$sati1 and $avn1<=$sati2 ){$fs1 = '#000'; $ws1 = $lime;}
elseif($avn1>$fair1 and $avn1<=$fair2 ){$fs1 = '#000'; $ws1 = $kuning;}
elseif($avn1>$good1 and $avn1<=$good2 ){$fs1 = '#000'; $ws1 = $hijau;}
else{$fs1 = '#FFF'; $ws1 = '';}

if($avn2>$poor1 and $avn2<=$poor2 ){$fs2 = '#FFF'; $ws2 = $merah;}
elseif($avn2>$sati1 and $avn2<=$sati2 ){$fs2 = '#000'; $ws2 = $lime;}
elseif($avn2>$fair1 and $avn2<=$fair2 ){$fs2 = '#000'; $ws2 = $kuning;}
elseif($avn2>$good1 and $avn2<=$good2 ){$fs2 = '#000'; $ws2 = $hijau;}
else{$fs2 = '#FFF'; $ws2 = '';}

if($avn3>$poor1 and $avn3<=$poor2 ){$fs3 = '#FFF'; $ws3 = $merah;}
elseif($avn3>$sati1 and $avn3<=$sati2 ){$fs3 = '#000'; $ws3 = $lime;}
elseif($avn3>$fair1 and $avn3<=$fair2 ){$fs3 = '#000'; $ws3 = $kuning;}
elseif($avn3>$good1 and $avn3<=$good2 ){$fs3 = '#000'; $ws3 = $hijau;}
else{$fs3 = '#FFF'; $ws3 = '';}

if($avn4>$poor1 and $avn4<=$poor2 ){$fs4 = '#FFF'; $ws4 = $merah;}
elseif($avn4>$sati1 and $avn4<=$sati2 ){$fs4 = '#000'; $ws4 = $lime;}
elseif($avn4>$fair1 and $avn4<=$fair2 ){$fs4 = '#000'; $ws4 = $kuning;}
elseif($avn4>$good1 and $avn4<=$good2 ){$fs4 = '#000'; $ws4 = $hijau;}
else{$fs4 = '#FFF'; $ws4 = '';}

if($avn5>$poor1 and $avn5<=$poor2 ){$fs5 = '#FFF'; $ws5 = $merah;}
elseif($avn5>$sati1 and $avn5<=$sati2 ){$fs5 = '#000'; $ws5 = $lime;}
elseif($avn5>$fair1 and $avn5<=$fair2 ){$fs5 = '#000'; $ws5 = $kuning;}
elseif($avn5>$good1 and $avn5<=$good2 ){$fs5 = '#000'; $ws5 = $hijau;}
else{$fs5 = '#FFF'; $ws5 = '';}

if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(strlen($region)==4 and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center;width:100;background-color:<?php echo $bb ?>"><?php echo uk($region); ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $ws1 ?>;color:<?php echo $fs1 ?>">
<?php if($avn1==0){echo '';}else{echo number_format($avn1,2);} ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $ws2 ?>;color:<?php echo $fs2 ?>">
<?php if($avn2==0){echo '';}else{echo number_format($avn2,2);} ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $ws3 ?>;color:<?php echo $fs3 ?>">
<?php if($avn3==0){echo '';}else{echo number_format($avn3,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $ws4 ?>;color:<?php echo $fs4 ?>">
<?php if($avn4==0){echo '';}else{echo number_format($avn4,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $ws5 ?>;color:<?php echo $fs5 ?>">
<?php if($avn5==0){echo '';}else{echo number_format($avn5,2);} ?></td>
<?php if($w0<=10){$wa = 1; $wb = 10;}else{$wa = $w0-9; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $ripe = 'tgl'.$ms;
$Crh = mysqli_query($conn, "SELECT sum($ripe) as ripe FROM db_mutubuah where tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='RPNS' ");	
while ($cr = mysqli_fetch_array($Crh)){$ripeness = $cr['ripe']; }
if($ripeness>$poor1 and $ripeness<=$poor2 ){$fp1 = '#FFF'; $wp1 = $merah;}
elseif($ripeness>$sati1 and $ripeness<=$sati2 ){$fp1 = '#000'; $wp1 = $lime;}
elseif($ripeness>$fair1 and $ripeness<=$fair2 ){$fp1 = '#000'; $wp1 = $kuning;}
elseif($ripeness>$good1 and $ripeness<=$good2 ){$fp1 = '#000'; $wp1 = $hijau;}
else{$fp1 = '#FFF'; $wp1 = '';}

?>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp1 ?>;color:<?php echo $fp1 ?>">
<?php if($ripeness==0){echo '';}else{echo number_format($ripeness,2);} ?></td>
<?php } ?>
<td style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:<?php if($kurang>0){echo '#0F0';}else{echo '#F00';} ?>">
<?php if($kurang>0){ echo '▲';}elseif($kurang<0){ echo '▼';}else{echo '';}	 ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp0 ?>;color:<?php echo $fp0 ?>">
<?php if($kurang==0){echo '';}else{echo number_format($kurang,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp2 ?>;color:<?php echo $fp2 ?>">
<?php if($shi==0){echo '';}else{echo number_format($shi,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp3 ?>;color:<?php echo $fp3 ?>">
<?php if($sbi==0){echo '';}else{echo number_format($sbi,2);} ?></td>
 </tr>
 <?php } ?>
 </tbody>
</table>
</div>
</div></div></div></div></section>

<!-- VIEW PERJALANAN BAPP -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
<div class="modal-dialog" role="document"  style="width:1200px">
<div class="modal-content">

<div class="modal-header">
<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
<h4 class="modal-title" id="item" name="item"></h4>
</div>

<div class="modal-body">
<div class="fetched-data"></div>

</div>
<div class="modal-footer">
<button type="button" class="btn btn-info" data-dismiss="modal">Tutup</button>
</div></div></div></div>


<script type="text/javascript">		
$(document).ready(function(){
$('#myModal').on('show.bs.modal',function(e){
	var  id = $(e.relatedTarget).data('id');
	var  kd = $(e.relatedTarget).data('ie');
	$("#item").children().remove().end().append('<h4>' + id + '</h4>');	
	$.ajax({
		type : 'post',
		url : 'modal/std_ffbquality.php',
		data : 'id=' + id + '&kd=' + kd,
		success : function(data){
			$('.fetched-data').html(data);
		} }); }); });		
</script>

<script type="text/javascript">
//var currURL = window.location.href;
//var url = (currURL.split(window.location.host)[1]).split("?")[0];
//window.history.pushState({}, document.title, url);
//window.history.pushState('', 'New Page Title', '/Daily Report');
//---------------------------------------------------
    //var frm = $('#form-data');
    //frm.submit(function (ev) {
    //    $.ajax({
    //        type: frm.attr('method'),
    //        url: frm.attr('action'),
    //        data: frm.serialize(),
    //        success: function (data) { 
                //window.location.reload();	
	//			var url = "<?php //$_SERVER['REQUEST_URI'] ?>?pu=<?php //echo $pu?>&pi=<?php //echo $pi?>&pl=<?php //echo $pl?>";	
	//			window.location.href = url;
    //        } });
    //    ev.preventDefault();
    // });
//---------------------------------------------------
$(document).ready(function(){
$('#download').click(function () {
f = document.getElementById('export').value;	
if(f==''){
document.getElementById('export').focus();
}else{
var url = "../Excel/excel_tbl_mb_ripeness?pu=<?php echo $pu?>&pi=<?php echo $pi?>&pl=<?php echo $pl?>&ep=" + f;	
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