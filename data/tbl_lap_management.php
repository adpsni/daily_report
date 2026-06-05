<?php  include 'index.php';  include 'fungsi.php'; include 'style-table-respon.php';
//echo '	<script type="text/javascript">
//		var currURL = window.location.href;
//		var url = (currURL.split(window.location.host)[1]).split("?")[0];
//		window.history.pushState({}, document.title, url);
//    </script  ';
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
$thn1 = substr($pi,0,4); $thn2 = $thn1-1;
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1);}else{$ptg1 = 'tgl'.$w0;}
if(substr($w1,0,1)==0){$ptg2 = 'tgl'.substr($w1,1);}else{$ptg2 = 'tgl'.$w1;}
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;}

$bln2=$bln1-1;
$tsdhi = sdhi($w0);
$bi = 'b'.$bln1;
$bl = 'b'.$bln2;
$sbl = sdbl($bln1);
$sthn = sthn($bln1);
$real_date =  $thn1.'-'.$xb0.'-'.$w0;

if($bln1==10){$periode ='OKTOBER';}elseif($bln1==11){$periode ='NOVEMBER';}elseif($bln1==12){$periode ='DESEMBER';}
else{$periode = bulan_angka($bln1);}

$m = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' ");
$x = mysqli_num_rows($m);
$minggu_libur = $terpakai_hke_bi = $sisa_hke = 0;
for($i=1;$i<=$x;$i++){
$hml = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and (ket='M' or ket='L') ");
while ($ta = mysqli_fetch_array($hml)){ $mlsb += $ta['tgl'];} }

for($i=1;$i<=$w0;$i++){
$hmi = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$i' ");	
while ($m = mysqli_fetch_array($hmi)){ if($m['ket']==!'M' or $m['ket']==!'L'){$terpakai_hke_bi++;}else{$terpakai_hke_bi=$terpakai_hke_bi;} } }

for($i=31;$i>=$w0+1;$i--){
$hms = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$i' ");	
while ($m = mysqli_fetch_array($hms)){ if($m['ket']==!'M' or $m['ket']==!'L'){$sisa_hke_bi++;}else{$sisa_hke_bi=$sisa_hke_bi;} } }

for($i=1;$i<=$x;$i++){
$hml = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$i' ");	
while ($y = mysqli_fetch_array($hml)){ if($y['ket']=='M' or $y['ket']=='L'){ $minggu_libur=$minggu_libur+1;}else{$minggu_libur=$minggu_libur;} } }
$hke_bi = $x-$minggu_libur;

//==============================================================
if($bln1=='1'){  $bg1='b1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5';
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

$nl1 = mysqli_query($conn, "SELECT 
	sum(CASE WHEN id='RPNS' and detail='Excellent' THEN sub1 ELSE 0 END) AS rpns_exce1,
	sum(CASE WHEN id='RPNS' and detail='Excellent' THEN sub2 ELSE 0 END) AS rpns_exce2,
	sum(CASE WHEN id='RPNS' and detail='Good' THEN sub1 ELSE 0 END) AS rpns_good1,
	sum(CASE WHEN id='RPNS' and detail='Good' THEN sub2 ELSE 0 END) AS rpns_good2,
	sum(CASE WHEN id='RPNS' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS rpns_sati1,
	sum(CASE WHEN id='RPNS' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS rpns_sati2,
	sum(CASE WHEN id='RPNS' and detail='Fair' THEN sub1 ELSE 0 END) AS rpns_fair1,
	sum(CASE WHEN id='RPNS' and detail='Fair' THEN sub2 ELSE 0 END) AS rpns_fair2,
	sum(CASE WHEN id='RPNS' and detail='Poor' THEN sub1 ELSE 0 END) AS rpns_poor1,
	sum(CASE WHEN id='RPNS' and detail='Poor' THEN sub2 ELSE 0 END) AS rpns_poor2,

	sum(CASE WHEN id='KONT' and detail='Excellent' THEN sub1 ELSE 0 END) AS kont_exce1,
	sum(CASE WHEN id='KONT' and detail='Excellent' THEN sub2 ELSE 0 END) AS kont_exce2,
	sum(CASE WHEN id='KONT' and detail='Good' THEN sub1 ELSE 0 END) AS kont_good1,
	sum(CASE WHEN id='KONT' and detail='Good' THEN sub2 ELSE 0 END) AS kont_good2,
	sum(CASE WHEN id='KONT' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS kont_sati1,
	sum(CASE WHEN id='KONT' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS kont_sati2,
	sum(CASE WHEN id='KONT' and detail='Fair' THEN sub1 ELSE 0 END) AS kont_fair1,
	sum(CASE WHEN id='KONT' and detail='Fair' THEN sub2 ELSE 0 END) AS kont_fair2,
	sum(CASE WHEN id='KONT' and detail='Poor' THEN sub1 ELSE 0 END) AS kont_poor1,
	sum(CASE WHEN id='KONT' and detail='Poor' THEN sub2 ELSE 0 END) AS kont_poor2,

	sum(CASE WHEN id='LOSE' and detail='Excellent' THEN sub1 ELSE 0 END) AS lose_exce1,
	sum(CASE WHEN id='LOSE' and detail='Excellent' THEN sub2 ELSE 0 END) AS lose_exce2,
	sum(CASE WHEN id='LOSE' and detail='Good' THEN sub1 ELSE 0 END) AS lose_good1,
	sum(CASE WHEN id='LOSE' and detail='Good' THEN sub2 ELSE 0 END) AS lose_good2,
	sum(CASE WHEN id='LOSE' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS lose_sati1,
	sum(CASE WHEN id='LOSE' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS lose_sati2,
	sum(CASE WHEN id='LOSE' and detail='Fair' THEN sub1 ELSE 0 END) AS lose_fair1,
	sum(CASE WHEN id='LOSE' and detail='Fair' THEN sub2 ELSE 0 END) AS lose_fair2,
	sum(CASE WHEN id='LOSE' and detail='Poor' THEN sub1 ELSE 0 END) AS lose_poor1,
	sum(CASE WHEN id='LOSE' and detail='Poor' THEN sub2 ELSE 0 END) AS lose_poor2,						

	sum(CASE WHEN id='UNRP' and detail='Excellent' THEN sub1 ELSE 0 END) AS unrp_exce1,
	sum(CASE WHEN id='UNRP' and detail='Excellent' THEN sub2 ELSE 0 END) AS unrp_exce2,
	sum(CASE WHEN id='UNRP' and detail='Good' THEN sub1 ELSE 0 END) AS unrp_good1,
	sum(CASE WHEN id='UNRP' and detail='Good' THEN sub2 ELSE 0 END) AS unrp_good2,
	sum(CASE WHEN id='UNRP' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS unrp_sati1,
	sum(CASE WHEN id='UNRP' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS unrp_sati2,
	sum(CASE WHEN id='UNRP' and detail='Fair' THEN sub1 ELSE 0 END) AS unrp_fair1,
	sum(CASE WHEN id='UNRP' and detail='Fair' THEN sub2 ELSE 0 END) AS unrp_fair2,
	sum(CASE WHEN id='UNRP' and detail='Poor' THEN sub1 ELSE 0 END) AS unrp_poor1,
	sum(CASE WHEN id='UNRP' and detail='Poor' THEN sub2 ELSE 0 END) AS unrp_poor2,

	sum(CASE WHEN id='UNDR' and detail='Excellent' THEN sub1 ELSE 0 END) AS undr_exce1,
	sum(CASE WHEN id='UNDR' and detail='Excellent' THEN sub2 ELSE 0 END) AS undr_exce2,
	sum(CASE WHEN id='UNDR' and detail='Good' THEN sub1 ELSE 0 END) AS undr_good1,
	sum(CASE WHEN id='UNDR' and detail='Good' THEN sub2 ELSE 0 END) AS undr_good2,
	sum(CASE WHEN id='UNDR' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS undr_sati1,
	sum(CASE WHEN id='UNDR' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS undr_sati2,
	sum(CASE WHEN id='UNDR' and detail='Fair' THEN sub1 ELSE 0 END) AS undr_fair1,
	sum(CASE WHEN id='UNDR' and detail='Fair' THEN sub2 ELSE 0 END) AS undr_fair2,
	sum(CASE WHEN id='UNDR' and detail='Poor' THEN sub1 ELSE 0 END) AS undr_poor1,
	sum(CASE WHEN id='UNDR' and detail='Poor' THEN sub2 ELSE 0 END) AS undr_poor2,

	sum(CASE WHEN id='OVER' and detail='Excellent' THEN sub1 ELSE 0 END) AS over_exce1,
	sum(CASE WHEN id='OVER' and detail='Excellent' THEN sub2 ELSE 0 END) AS over_exce2,
	sum(CASE WHEN id='OVER' and detail='Good' THEN sub1 ELSE 0 END) AS over_good1,
	sum(CASE WHEN id='OVER' and detail='Good' THEN sub2 ELSE 0 END) AS over_good2,
	sum(CASE WHEN id='OVER' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS over_sati1,
	sum(CASE WHEN id='OVER' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS over_sati2,
	sum(CASE WHEN id='OVER' and detail='Fair' THEN sub1 ELSE 0 END) AS over_fair1,
	sum(CASE WHEN id='OVER' and detail='Fair' THEN sub2 ELSE 0 END) AS over_fair2,
	sum(CASE WHEN id='OVER' and detail='Poor' THEN sub1 ELSE 0 END) AS over_poor1,
	sum(CASE WHEN id='OVER' and detail='Poor' THEN sub2 ELSE 0 END) AS over_poor2,

	sum(CASE WHEN id='TKSB' and detail='Excellent' THEN sub1 ELSE 0 END) AS tksb_exce1,
	sum(CASE WHEN id='TKSB' and detail='Excellent' THEN sub2 ELSE 0 END) AS tksb_exce2,
	sum(CASE WHEN id='TKSB' and detail='Good' THEN sub1 ELSE 0 END) AS tksb_good1,
	sum(CASE WHEN id='TKSB' and detail='Good' THEN sub2 ELSE 0 END) AS tksb_good2,
	sum(CASE WHEN id='TKSB' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS tksb_sati1,
	sum(CASE WHEN id='TKSB' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS tksb_sati2,
	sum(CASE WHEN id='TKSB' and detail='Fair' THEN sub1 ELSE 0 END) AS tksb_fair1,
	sum(CASE WHEN id='TKSB' and detail='Fair' THEN sub2 ELSE 0 END) AS tksb_fair2,
	sum(CASE WHEN id='TKSB' and detail='Poor' THEN sub1 ELSE 0 END) AS tksb_poor1,
	sum(CASE WHEN id='TKSB' and detail='Poor' THEN sub2 ELSE 0 END) AS tksb_poor2	
                                     FROM db_mutubuah_std  ");	
while ($dt1 = mysqli_fetch_array($nl1)) { 
$rpns_good1 = $dt1['rpns_good1'];$rpns_good2 = $dt1['rpns_good2'];
$rpns_sati1 = $dt1['rpns_sati1'];$rpns_sati2 = $dt1['rpns_sati2'];
$rpns_fair1 = $dt1['rpns_fair1'];$rpns_fair2 = $dt1['rpns_fair2'];
$rpns_poor1 = $dt1['rpns_poor1'];$rpns_poor2 = $dt1['rpns_poor2']; 

$kont_good1 = $dt1['kont_good1'];$kont_good2 = $dt1['kont_good2'];
$kont_sati1 = $dt1['kont_sati1'];$kont_sati2 = $dt1['kont_sati2'];
$kont_fair1 = $dt1['kont_fair1'];$kont_fair2 = $dt1['kont_fair2'];
$kont_poor1 = $dt1['kont_poor1'];$kont_poor2 = $dt1['kont_poor2']; 

$lose_good1 = $dt1['lose_good1'];$lose_good2 = $dt1['lose_good2'];
$lose_sati1 = $dt1['lose_sati1'];$lose_sati2 = $dt1['lose_sati2'];
$lose_fair1 = $dt1['lose_fair1'];$lose_fair2 = $dt1['lose_fair2'];
$lose_poor1 = $dt1['lose_poor1'];$lose_poor2 = $dt1['lose_poor2'];

$unrp_good1 = $dt1['unrp_good1'];$unrp_good2 = $dt1['unrp_good2'];
$unrp_sati1 = $dt1['unrp_sati1'];$unrp_sati2 = $dt1['unrp_sati2'];
$unrp_fair1 = $dt1['unrp_fair1'];$unrp_fair2 = $dt1['unrp_fair2'];
$unrp_poor1 = $dt1['unrp_poor1'];$unrp_poor2 = $dt1['unrp_poor2'];

$undr_good1 = $dt1['undr_good1'];$undr_good2 = $dt1['undr_good2'];
$undr_sati1 = $dt1['undr_sati1'];$undr_sati2 = $dt1['undr_sati2'];
$undr_fair1 = $dt1['undr_fair1'];$undr_fair2 = $dt1['undr_fair2'];
$undr_poor1 = $dt1['undr_poor1'];$undr_poor2 = $dt1['undr_poor2']; 

$over_good1 = $dt1['over_good1'];$over_good2 = $dt1['over_good2'];
$over_sati1 = $dt1['over_sati1'];$over_sati2 = $dt1['over_sati2'];
$over_fair1 = $dt1['over_fair1'];$over_fair2 = $dt1['over_fair2'];
$over_poor1 = $dt1['over_poor1'];$over_poor2 = $dt1['over_poor2']; 

$tksb_good1 = $dt1['tksb_good1'];$tksb_good2 = $dt1['tksb_good2'];
$tksb_sati1 = $dt1['tksb_sati1'];$tksb_sati2 = $dt1['tksb_sati2'];
$tksb_fair1 = $dt1['tksb_fair1'];$tksb_fair2 = $dt1['tksb_fair2'];
$tksb_poor1 = $dt1['tksb_poor1'];$tksb_poor2 = $dt1['tksb_poor2']; 
}
?>

<main id="main" class="main">
<div class="pagetitle">
<h1>LAPORAN HARIAN MANAGEMENT</h1>
<nav><ol class="breadcrumb">
</ol></nav></div><!-- End Page Title -->

<div class="row"><div class="col-lg-12">
              <!-- Browser Default Validation -->
              <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" >

                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inunit">Unit</span>
            <select name="pu" id="pu" class="form-control" aria-describedby="inunit">
            <option value="<?php echo $pu ?>"  selected><?php echo uk($pu) ?></option>
            <?php 
            $q2 = mysqli_query($conn,"select * from db_region where em='BGA' or em='REGION' or em='ESTATE' ");						
            while ($data = mysqli_fetch_array($q2)) {	
            if($pu == $data['nama_region']){ $f = 'disabled';}else{$f = '';}
            echo "<option value=".$data['nama_region']." $f>".uk($data['nama_region'])."</option>";  } ?>
            </select>                    
                  </div>
                </div>  
                                
                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inhi">Tgl Hi</span>
                    <input type="date" name="pi" id="pi" value="<?php echo $pi ?>" class="form-control" aria-describedby="inhi" >
                  </div>
                </div>
                
                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inhl">Tgl HL</span>
            		<input type="date" name="pl2" id="pl2" value="<?php echo $pl ?>" class="form-control" aria-describedby="inhl" >                   
					<input type="text" name="pl" id="pl" class="form-control" value="<?php echo $pl ?>" />                    
                  </div>
                </div>
                
                <div class="col-2">
                  <button id="ganti" class="btn btn-primary">Kalkulasi</button>
                </div>

                <div class="col-1">
              <button type="button" class="btn btn-info rounded-pill" data-bs-toggle="modal" data-bs-target="#keterangan">Hari Kerja</button>
                </div>
                                
                <div class="col-md-3">
                  <div class="input-group">
                    <span class="input-group-text" id="indown">Export</span>
                    <select id="export" class="form-control" aria-describedby="indown" >
                    <option value="" selected>--</option>
                    <option value="1">Excel Indonesia</option>
                    <option value="2">Excel English</option>
                    </select>   
                    <span class="input-group-text">
                    <a id="download" name="download"><img src="../img/download.png" class="fa-align-center" style="cursor:pointer; width:20px; height:20px"></a></span>               
                  </div>
                </div>
              </form>
</div></div>   
<br> 
<div class="modal fade" id="keterangan" tabindex="-1" >
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title">Hari Kerja Efektif Tahun <?php echo $thn1 ?></h5>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
<div class="table-responsive">        
<table class="table table-bordered">
<thead>
<tr bgcolor="#CCCCCC">
<th style="vertical-align:middle;text-align:center">Periode</th>
<th style="vertical-align:middle;text-align:center">Hari<br>Sebulan</th>
<th style="vertical-align:middle;text-align:center">Hari<br>Efektif</th>
<th style="vertical-align:middle;text-align:center">Minggu<br><?php echo '&' ?><br>Libur</th>
</tr>
</thead>
<tr>
<?php
$hke_sbl = $tw = $the = $tlm = 0;
for($i=1;$i<=12;$i++){
if($i==10){$nb ='OKTOBER';}elseif($i==11){$nb ='NOVEMBER';}elseif($i==12){$nb ='DESEMBER';}
else{$nb = bulan_angka($i);}
$lm = 0;
for($s=1;$s<=$x;$s++){
$sl = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$i' ");
$w = mysqli_num_rows($sl);	
$bd = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$i' and tgl='$s' ");	
while ($y = mysqli_fetch_array($bd)){ if($y['ket']=='M' or $y['ket']=='L'){ $lm=$lm+1;}else{$lm=$lm;} } }
$he = $w-$lm;	
$tw += $w; $the += $he; $tlm +=$lm;
if($i<=($bln1-1)){$hke_sbl += $he;}else{$hke_sbl = $hke_sbl;}
if($i==$bln1){$bg ='#0F9';}else{$bg='';}
?>
<td style="text-align:left; background:<?php echo $bg ?>"><?php echo $nb ?></td>
<td style="text-align:center; background:<?php echo $bg ?>"><?php echo $w ?></td>
<td style="text-align:center; background:<?php echo $bg ?>"><?php echo $he ?></td>
<td style="text-align:center; background:<?php echo $bg ?>"><?php echo $lm ?></td>
<tr>
<?php } ?>
<td align="center" style="background:#FF9">Total Setahun</td>
<td align="center" style="background:#FF9"><?php echo $tw ?></td>
<td align="center" style="background:#FF9"><?php echo $the ?></td>
<td align="center" style="background:#FF9"><?php echo $tlm ?></td>
<tr>
<td align="center" colspan="3">Sisa HKE Bi</td>
<td align="center"><?php echo $hke_bi.' - '.$terpakai_hke_bi.' = '.($hke_bi-$terpakai_hke_bi).' hari'; ?></td>
<tr>
<td align="center" colspan="3">Sisa HKE sdBi</td>
<td align="center"><?php echo $the.' - '.($hke_sbl+$hke_bi).' = '.($the-($hke_sbl+$hke_bi)).' hari'; ?></td>

</tr>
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
<tr class="text-white"  style="border: 1px solid black">
<th class="text-white bg-primary" style="position: sticky; left: 0; z-index: 3;vertical-align:middle;text-align:center" rowspan="3">UNIT</th>
<th style="vertical-align:middle;text-align:center" rowspan="3">Luas<br>TSM<br>(Ha)</th>
<th style="vertical-align:middle;text-align:center" colspan="6">Historis Aktual Produksi</th>
<th style="vertical-align:middle;text-align:center" colspan="24"><?php echo $periode.' '.$thn1 ?></th>

<th style="vertical-align:middle;text-align:center" colspan="8">s/d <?php echo $periode.' '.$thn1 ?></th>
<th style="vertical-align:middle;text-align:center" rowspan="3">% Grw thd <?php echo $thn1-1 ?></th>
<th style="vertical-align:middle;text-align:center" rowspan="3">Annual Bgt (Ton)</th>
<th style="vertical-align:middle;text-align:center" colspan="2" rowspan="2">Hancak tdk tuntas (Ha)</th>
<th style="vertical-align:middle;text-align:center" colspan="8">Pusingan (Hi)</th>
<th style="vertical-align:middle;text-align:center" rowspan="3">Rata² Prod harian (Ton)</th>
<th style="vertical-align:middle;text-align:center" colspan="5">Curah Hujan</th>
<th style="vertical-align:middle;text-align:center" colspan="11">Mutu Buah dan Hancak QA</th>
<th style="vertical-align:middle;text-align:center" rowspan="3">TK Panen<br>Target TK Inti</th>

<th style="vertical-align:middle;text-align:center" colspan="5">Aktual Per Bulan</th>
<th style="vertical-align:middle;text-align:center" rowspan="3">sdBL</th>
<th style="vertical-align:middle;text-align:center" rowspan="3">sdBi</th>
<th style="vertical-align:middle;text-align:center" colspan="4">Hancak Harian (Ha)</th>
<th style="vertical-align:middle;text-align:center" colspan="7">Produksi (Ton)</th>
<th style="vertical-align:middle;text-align:center" colspan="8" rowspan="2">Produksi per Tanggal (Ton)</th>
<th style="vertical-align:middle;text-align:center" colspan="9" rowspan="2">Pencapaian (%)</th>

<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center" rowspan="2"><?php echo $thn1-4 ?></th>
<th style="vertical-align:middle;text-align:center" rowspan="2"><?php echo $thn1-3 ?></th>
<th style="vertical-align:middle;text-align:center" rowspan="2"><?php echo $thn1-2 ?></th>
<th style="vertical-align:middle;text-align:center" rowspan="2"><?php echo $thn1-1 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="2">Tertinggi</th>
<th style="vertical-align:middle;text-align:center" colspan="4">Budget</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Sensus BBC</th>
<th style="vertical-align:middle;text-align:center" colspan="4">Aktual</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Penc Akt vs Bgt (%)</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Penc (%) BBC</th>
<th style="vertical-align:middle;text-align:center" colspan="4">Estimasi Bi<br>sisa HKE <?php echo $sisa_hke_bi ?> hari</th>
<th style="vertical-align:middle;text-align:center" colspan="5">Restan</th>

<th style="vertical-align:middle;text-align:center" colspan="2">Bgt</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Sns BBC</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Akt</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Penc (%)</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Ha</th>
<th style="vertical-align:middle;text-align:center" colspan="2">%</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Rata² umur Pus</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Rot</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Sistem Panen</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Hi (MM)</th>
<th style="vertical-align:middle;text-align:center" colspan="2">sdHi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">sdBi</th>
<th style="vertical-align:middle;text-align:center" colspan="6">Mutu Buah sd tgl [<?php echo date_str($real_date) ?>]</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Mutu Hancak</th>
<th style="vertical-align:middle;text-align:center" colspan="2">% Losses (std 0.2)</th>

<th style="vertical-align:middle;text-align:center" rowspan="2"><?php echo tbln($bg1) ?></th>
<th style="vertical-align:middle;text-align:center" rowspan="2"><?php echo tbln($bg2) ?></th>
<th style="vertical-align:middle;text-align:center" rowspan="2"><?php echo tbln($bg3) ?></th>
<th style="vertical-align:middle;text-align:center" rowspan="2"><?php echo tbln($bg4) ?></th>
<th style="vertical-align:middle;text-align:center" rowspan="2"><?php echo tbln($bg5) ?></th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Renc</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Akt</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Tidak tuntas</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Budget</th>
<th style="vertical-align:middle;text-align:center" colspan="5">Aktual</th>

<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center">Ton</th>
<th style="vertical-align:middle;text-align:center">Thn Prod</th>
<th style="vertical-align:middle;text-align:center">sdBL</th>
<th style="vertical-align:middle;text-align:center">Bi</th>
<th style="vertical-align:middle;text-align:center">per Hari</th>
<th style="vertical-align:middle;text-align:center"><?php echo $terpakai_hke_bi ?> Hari</th>
<th style="vertical-align:middle;text-align:center">Bi</th>
<th style="vertical-align:middle;text-align:center">per Hari</th>
<th style="vertical-align:middle;text-align:center"><?php echo $terpakai_hke_bi ?> Hari</th>
<th style="vertical-align:middle;text-align:center">sdBL</th>
<th style="vertical-align:middle;text-align:center">BL</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">∑ hari Bi</th>
<th style="vertical-align:middle;text-align:center">Ton</th>
<th style="vertical-align:middle;text-align:center">% thd Budget</th>
<th style="vertical-align:middle;text-align:center">Grw Bi-BL (%)</th>
<th style="vertical-align:middle;text-align:center">Kebun Hi (Ton)</th>
<th style="vertical-align:middle;text-align:center">Rata² Restan Kebun (Ton)</th>
<th style="vertical-align:middle;text-align:center">Restan Pabrik Hi (Ton)</th>
<th style="vertical-align:middle;text-align:center">∑ hari Bi</th>
<th style="vertical-align:middle;text-align:center">∑ hari sdBi</th>

<th style="vertical-align:middle;text-align:center">Ton</th>
<th style="vertical-align:middle;text-align:center">Yield TSM</th>
<th style="vertical-align:middle;text-align:center">Ton</th>
<th style="vertical-align:middle;text-align:center">Yield TSM</th>
<th style="vertical-align:middle;text-align:center">Ton</th>
<th style="vertical-align:middle;text-align:center">Yield TSM</th>
<th style="vertical-align:middle;text-align:center">Akt vs Bgt</th>
<th style="vertical-align:middle;text-align:center">Akt vs Sns</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">sdHi (rata2)</th>
<th style="vertical-align:middle;text-align:center">≤ 7 hari</th>
<th style="vertical-align:middle;text-align:center">8-9 hari</th>
<th style="vertical-align:middle;text-align:center">> 9 hari</th>
<th style="vertical-align:middle;text-align:center">≤ 9 hari</th>
<th style="vertical-align:middle;text-align:center">> 9 hari</th>
<th style="vertical-align:middle;text-align:center">MM</th>
<th style="vertical-align:middle;text-align:center">Hari</th>
<th style="vertical-align:middle;text-align:center">MM</th>
<th style="vertical-align:middle;text-align:center">Hari</th>
<th style="vertical-align:middle;text-align:center">Ripe std ≥ 80</th>
<th style="vertical-align:middle;text-align:center">Unripe total std 0</th>
<th style="vertical-align:middle;text-align:center">Under std < 12</th>
<th style="vertical-align:middle;text-align:center">Over std < 8</th>
<th style="vertical-align:middle;text-align:center">Kont std < 2</th>
<th style="vertical-align:middle;text-align:center">Tikus Baru std < 5</th>
<th style="vertical-align:middle;text-align:center">LF/Ha std ≤25</th>
<th style="vertical-align:middle;text-align:center">Jjg/Ha</th>
<th style="vertical-align:middle;text-align:center">LF/TPH</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>

<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">HL</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Var</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<?php if($w0<=8){$wa = 1; $wb = 8;}else{$wa = $w0-7; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
if($ml=='M' or $ml=='L'){$tm = '#F00'; $tm2='';}else{$tm=''; $tm2='';}	
echo '<th style="vertical-align:middle;text-align:center;color:'.$tm.';background:'.$tm2.'"><strong>'.$ms.'</strong></th>'; } ?>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<?php if($w0<=8){$wa = 1; $wb = 8;}else{$wa = $w0-7; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
if($ml=='M' or $ml=='L'){$tm = '#F00'; $tm2='';}else{$tm=''; $tm2='';}	
echo '<th style="vertical-align:middle;text-align:center;color:'.$tm.';background:'.$tm2.'"><strong>'.$ms.'</strong></th>'; } ?>

</tr>
</thead>
<tbody>
<?php $no=0;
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
while ($tp = mysqli_fetch_array($rg)){  $region = $tp['nama_region']; $pejabat = $tp['nama_penjabat']; $no++; 
$esum = esum($region);
$msum = msum($region);
$ls = mysqli_query($conn, "SELECT sum(b1) as luas FROM db_panen_bln where tahun='$thn1' and ".$esum." and id_detail='LTNM' ");
while ($l = mysqli_fetch_array($ls)){$luas = $l['luas']; } 
$t4 = $thn1-4; $t3 = $thn1-3; $t2 = $thn1-2; $t1 = $thn1-1;
$pthn = mysqli_query($conn, "SELECT 
	sum(CASE WHEN tahun='$t4' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN total ELSE 0 END) AS aktm4,
	sum(CASE WHEN tahun='$t3' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN total ELSE 0 END) AS aktm3,
	sum(CASE WHEN tahun='$t2' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN total ELSE 0 END) AS aktm2,
	sum(CASE WHEN tahun='$t1' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN total ELSE 0 END) AS aktm1,
	sum(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN $sbl ELSE 0 END) AS aktsdbl,
	sum(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN $bl ELSE 0 END) AS aktbl,
	sum(CASE WHEN tahun='$thn2' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN $sbl ELSE 0 END) AS aktsdbltl
                                     FROM db_produksi_aktual_bulanan ");
while ($b = mysqli_fetch_array($pthn)){$tmin4 = $b['aktm4']; $tmin3 = $b['aktm3']; $tmin2 = $b['aktm2']; $tmin1 = $b['aktm1'];
									   $aktsbl = $b['aktsdbl']; $aktbl = $b['aktbl']; $aktsbltl = $b['aktsdbltl']; } 
$mx = max($tmin1,$tmin2,$tmin3,$tmin4);	
if($tmin1>$tmin2 or $tmin1>$tmin3 or $tmin1>$tmin4){$t = $t1;}	
elseif($tmin2>$tmin1 or $tmin2>$tmin3 or $tmin2>$tmin4){$t = $t2;}
elseif($tmin3>$tmin1 or $tmin3>$tmin2 or $tmin3>$tmin4){$t = $t3;}
elseif($tmin4>$tmin1 or $tmin4>$tmin2 or $tmin4>$tmin3){$t = $t4;}	

$akth = mysqli_query($conn, "SELECT 
	sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN $ptg1 ELSE 0 END) AS akthi,
	sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN $tsdhi ELSE 0 END) AS aktsdhi,
	sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN $tsdhi ELSE 0 END) AS aktsdhitl			
                                     FROM db_produksi_aktual_harian  ");	
while ($b = mysqli_fetch_array($akth)){$akthi = $b['akthi']; $aktshi = $b['aktsdhi']; $aktshitl = $b['aktsdhitl']; } 

$j = 0;
for($ns = 1; $ns<=$w0;$ns++){ $tgl = 'tgl'.$ns;
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ns' ");	
while ($fr = mysqli_fetch_array($fr0)){$lbr = $fr['ket']; }

$bf = mysqli_query($conn, "SELECT 
				sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN $tgl ELSE 0 END) AS tgl
				FROM db_produksi_aktual_harian ");	
while ($b = mysqli_fetch_array($bf)){ if($b['tgl']==0 or $lbr=='M' or $lbr=='L'){$j=$j;}else{$j++; }  }  }
if($aktshi==0 or $j==0){$rt2aktbi=0;}else{$rt2aktbi = $aktshi/$j;}
							 
//===========================================================================================									 
$bgth = mysqli_query($conn, "SELECT 
	sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Budget' and id_detail='PRDT' THEN $tsdhi ELSE 0 END) AS bgtsdhi		
                                     FROM db_produksi_budget_harian  ");	
$bgtb = mysqli_query($conn, "SELECT 
	sum(CASE WHEN tahun='$thn1' and ".$esum." and ket='Budget' and id_detail='PRDT' THEN $sthn ELSE 0 END) AS sthn,	
	sum(CASE WHEN tahun='$thn1' and ".$esum." and ket='Budget' and id_detail='PRDT' THEN $sbl ELSE 0 END) AS bgtsdbl,
	sum(CASE WHEN tahun='$thn1' and ".$esum." and ket='Budget' and id_detail='PRDT' THEN $bi ELSE 0 END) AS bgtbi			
                                     FROM db_produksi_budget_bulanan  ");
while ($b = mysqli_fetch_array($bgth)){$bgtshi = $b['bgtsdhi']; } 
while ($b = mysqli_fetch_array($bgtb)){$bgt_sthn = $b['sthn']; $bgtsbl = $b['bgtsdbl']; $bgtbi = $b['bgtbi']; } 
//===========================================================================================
$snsh = mysqli_query($conn, "SELECT 
	sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Sensus' and id_detail='PRST' THEN $tsdhi ELSE 0 END) AS snssdhi			
                                     FROM db_produksi_budget_harian  ");	
$snsb = mysqli_query($conn, "SELECT 
	sum(CASE WHEN tahun='$thn1' and ".$esum." and ket='Sensus' and id_detail='PRST' THEN $sbl ELSE 0 END) AS snssdbl,
	sum(CASE WHEN tahun='$thn1' and ".$esum." and ket='Sensus' and id_detail='PRST' THEN $bi ELSE 0 END) AS snsbi			
                                     FROM db_produksi_budget_bulanan  ");
while ($b = mysqli_fetch_array($snsh)){ $snsshi = $b['snssdhi']; } 
while ($b = mysqli_fetch_array($snsb)){$snssbl = $b['snssdbl']; $snsbi = $b['snsbi']; } 
//===========================================================================================
$rstk = mysqli_query($conn, "SELECT 
	sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='RSTN' THEN $ptg1 ELSE 0 END) AS rsthi,
	sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='RSTN' THEN $tsdhi ELSE 0 END) AS rstsdhi			
                                     FROM db_panen  ");	
while ($b = mysqli_fetch_array($rstk)){$rstkhi = $b['rsthi']; $rstkshi = $b['rstsdhi']; } 
$j = 0;
for($ns = 1; $ns<=$w0;$ns++){ $tgl = 'tgl'.$ns;
$bf = mysqli_query($conn, "SELECT sum($tgl) as tgl FROM db_panen WHERE tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='RSTN' ");	
while ($b = mysqli_fetch_array($bf)){
if($b['tgl']==0){$j=$j;}else{$j++; }  }  }
if($aktshi==0 or $j==0){$rt2rstkbi=0;}else{$rt2rstkbi = $rstkshi/$j;}
//===========================
$rstp = mysqli_query($conn, "SELECT 
	sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='RSOL' THEN $ptg1 ELSE 0 END) AS rsthi,
	sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='RSOL' THEN $tsdhi ELSE 0 END) AS rstsdhi			
                                     FROM db_mill  ");	
while ($b = mysqli_fetch_array($rstp)){$rstphi = $b['rsthi']; $rstpshi = $b['rstsdhi']; }
$j = 0;
for($ns = 1; $ns<=$w0;$ns++){ $tgl = 'tgl'.$ns;
$bfr0 = mysqli_query($conn, "SELECT sum($tgl) as tgl FROM db_mill WHERE tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='RSOL' ");	
while ($bfr = mysqli_fetch_array($bfr0)){
if($bfr['tgl']==0){$j=$j;}else{$j++; }  }  }
if($rstpshi==0 or $j==0){$rt2rstpbi=0;}else{$rt2rstpbi = $rstpshi/$j;} 

$rstb = mysqli_query($conn, "SELECT 
	sum(CASE WHEN tahun='$thn1' and ".$msum." and ket='Aktual' and id_detail='RSOL' THEN $sbl ELSE 0 END) AS rstbl	FROM db_mill_bln  ");	
while ($b = mysqli_fetch_array($rstb)){$rstpbl = $b['rstbl']; }
									 									 
if(($rstpbl+$rstpshi)==0){$rata2sb=0;}else{$rata2sb = ($rstpbl+$rstpshi)/$bln1;}

//======================= LAPORAN 2 =========================================================================== LAPORAN 2
$ch_ar = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$region'  ");
while ($b = mysqli_fetch_array($ch_ar)){  $nama_ch = $b['ar_ch']; }
$ch1 = mysqli_query($conn, "SELECT 
	sum(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$nama_ch' and id_detail='CHJN' THEN $ptg1 ELSE 0 END) AS chhi,
	sum(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$nama_ch' and id_detail='CHJN' THEN $tsdhi ELSE 0 END) AS chsd,
	sum(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$nama_ch' and id_detail='HHJN' THEN $tsdhi ELSE 0 END) AS hhsd
                                     FROM db_curah_hujan ");
while ($l = mysqli_fetch_array($ch1)){$chhi = $l['chhi']; $chsd = $l['chsd']; $hhsd = $l['hhsd']; } 
$ch2 = mysqli_query($conn, "SELECT 
	sum(CASE WHEN tahun='$thn1' and estate='$nama_ch' and id_detail='CHJN' THEN $sbl ELSE 0 END) AS chsl,
	sum(CASE WHEN tahun='$thn1' and estate='$nama_ch' and id_detail='HHJN' THEN $sbl ELSE 0 END) AS hhsl
                                     FROM db_curah_hujan_bln ");
while ($l = mysqli_fetch_array($ch2)){ $chsl = $l['chsl']; $hhsl = $l['hhsl']; } 
$chsb = $chsd+$chsl; $hhsb = $hhsd+$hhsl;							 
//===========================================================================================
$rts = mysqli_query($conn, "SELECT max($ptg1) as rerata_pus FROM db_pusingan_blok where tahun='$thn1' and periode='$bln1' and ".$esum." and id_detail='PUSP' ");	
while ($b = mysqli_fetch_array($rts)){$rerata_pus = $b['rerata_pus'];}

$pus = mysqli_query($conn, "SELECT 
	sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and id_detail='LUAS' THEN luaspn ELSE 0 END) AS lspn,
	sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and id_detail='LUAS' THEN $tsdhi ELSE 0 END) AS akt_lspn,
	sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and id_detail='PUSP' and $ptg1 BETWEEN 1 AND 7 THEN luaspn ELSE 0 END) AS pus17,
	sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and id_detail='PUSP' and $ptg1 BETWEEN 8 AND 9 THEN luaspn ELSE 0 END) AS pus89,
	sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and id_detail='PUSP' and $ptg1>=9 THEN luaspn ELSE 0 END) AS pusl9,	
	sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and id_detail='PUSP' and $ptg1<9 THEN luaspn ELSE 0 END) AS pusg9			
                                     FROM db_pusingan_blok  ");	
while ($b = mysqli_fetch_array($pus)){$luas_kadvel = $b['lspn']; $luas_aktual = $b['akt_lspn']; $pus17 = $b['pus17']; $pus89 = $b['pus89']; $pusl9 = $b['pusl9']; $pusg9 = $b['pusg9']; } 
if($pusl9==0 or $luas_kadvel==0){$per_pusl9 = 0;}else{$per_pusl9 = ($pusl9/$luas_kadvel)*100;}
if($pusg9==0 or $luas_kadvel==0){$per_pusg9 = 0;}else{$per_pusg9 = ($pusg9/$luas_kadvel)*100;}
if($luas_kadvel==0 or $luas_aktual==0){$rotasi = 0;}else{$rotasi = ($luas_aktual/$luas_kadvel);}
//===========================================================================================
$rstk = mysqli_query($conn, "SELECT 
	sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='RSTN' THEN $ptg1 ELSE 0 END) AS rsthi,
	sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='RSTN' THEN $tsdhi ELSE 0 END) AS rstsdhi,
	sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='HTKS' THEN $ptg1 ELSE 0 END) AS hckhi,
	sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='HTKS' THEN $tsdhi ELSE 0 END) AS hcksdhi				
                                     FROM db_panen  ");	
while ($b = mysqli_fetch_array($rstk)){$rstkhi = $b['rsthi']; $rstkshi = $b['rstsdhi']; $hckhi = $b['hckhi']; $hcksdhi = $b['hcksdhi']; } 
$j = 0;
for($ns = 1; $ns<=$w0;$ns++){ $tgl = 'tgl'.$ns;
$bf = mysqli_query($conn, "SELECT sum($tgl) as tgl FROM db_panen WHERE tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='HTKS' ");	
while ($b = mysqli_fetch_array($bf)){
if($b['tgl']==0){$j=$j;}else{$j++; }  }  }
if($hcksdhi==0 or $j==0){$hckshi=0;}else{$hckshi = $hcksdhi/$j;}

$tp = mysqli_query($conn, "SELECT 
	sum(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='TGPN' THEN b1 ELSE 0 END) AS tgpn			
                                     FROM db_panen_bln  ");	
while ($b = mysqli_fetch_array($tp)){$tgpn = $b['tgpn']; } 
//===========================================================================================
$rstp = mysqli_query($conn, "SELECT 
	sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='RSOL' THEN $ptg1 ELSE 0 END) AS rsthi,
	sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='RSOL' THEN $tsdhi ELSE 0 END) AS rstsdhi			
                                     FROM db_mill  ");	
while ($b = mysqli_fetch_array($rstp)){$rstphi = $b['rsthi']; $rstpshi = $b['rstsdhi']; }
$rstb = mysqli_query($conn, "SELECT 
	sum(CASE WHEN tahun='$thn1' and ".$msum." and ket='Aktual' and id_detail='RSOL' THEN $sbl ELSE 0 END) AS rstbl	FROM db_mill_bln  ");	
while ($b = mysqli_fetch_array($rstb)){$rstpbl = $b['rstbl']; }

$j = 0;
for($ns = 1; $ns<=$w0;$ns++){ $tgl = 'tgl'.$ns;
$bfr0 = mysqli_query($conn, "SELECT sum($tgl) as tgl FROM db_mill WHERE tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='RSOL' ");	
while ($bfr = mysqli_fetch_array($bfr0)){
$n0 = $bfr['tgl']; if($bfr['tgl']==0){$j=$j;}else{$j++; }  }  }
if($rstpshi==0 or $j==0){$rata2bi=0;}else{$rata2bi = $rstpshi/$j;} 									 									 
if(($rstpbl+$rstpshi)==0){$rata2sb=0;}else{$rata2sb = ($rstpbl+$rstpshi)/$bln1;}

$bgtsdbi = $bgtsbl+$bgtshi;
$snssdbi = $snssbl+$snsshi;
$aktsdbi = $aktsbl+$aktshi;
$aktsdbl = $aktsbltl+$aktshitl;

if($aktshi==0 or $aktbl==0){$varbibl=0;}else{$varbibl=($aktshi/$aktbl)*100;}
if($varbibl>0 and $varbibl>100){$gvarbibl = ($varbibl-100).'%';}elseif($varbibl>0 and $varbibl<100){$gvarbibl = '-'.(100-$varbibl);}else{$gvarbibl ='';}
if(($bgtbi/$hke_bi)==0 or $akthi==0){$varbgthi=0;}else{$varbgthi=($akthi/($bgtbi/$hke_bi))*100;}
if($bgtshi==0 or $aktshi==0){$varbgtshi=0;}else{$varbgtshi=($aktshi/$bgtshi)*100;}
if($bgtsdbi==0 or $aktsdbi==0){$varbgtsbi=0;}else{$varbgtsbi=($aktsdbi/$bgtsdbi)*100;}
if(($snsbi/$hke_bi)==0 or $akthi==0){$varsnshi=0;}else{$varsnshi=($akthi/($snsbi/$hke_bi))*100;}
if($snsshi==0 or $aktshi==0){$varsnsshi=0;}else{$varsnsshi=($aktshi/$snsshi)*100;}
if($snssdbi==0 or $aktsdbi==0){$varsnssbi=0;}else{$varsnssbi=($aktsdbi/$snssdbi)*100;}
if($aktsdbi==0 or $aktsdbl==0){$grwsdbi=0;}else{$grwsdbi=($aktsdbi/$aktsdbl)*100;}
if($grwsdbi>0 and $grwsdbi>100){$ggrwsdbi = ($grwsdbi-100).'%';}elseif($grwsdbi>0 and $grwsdbi<100){$ggrwsdbi = '-'.(100-$grwsdbi);}else{$ggrwsdbi ='';}

$dhi = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='RPNS' THEN $tsdhi ELSE 0 END) AS rpnss,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='UNRP' THEN $tsdhi ELSE 0 END) AS unrps,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='UNDR' THEN $tsdhi ELSE 0 END) AS undrs,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='OVER' THEN $tsdhi ELSE 0 END) AS overs,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='KONT' THEN $tsdhi ELSE 0 END) AS konts,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='TKSB' THEN $tsdhi ELSE 0 END) AS tksbs,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='LOSE' THEN $ptg1 ELSE 0 END) AS losehi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='LOSE' THEN $tsdhi ELSE 0 END) AS losesd
                                     FROM db_mutubuah  ");	
while ($p = mysqli_fetch_array($dhi)){
$rpns=$p['rpnss']; $unrp=$p['unrps']; $undr=$p['undrs']; $over=$p['overs']; $kont=$p['konts']; $tksb=$p['tksbs']; $losehi=$p['losehi']; $lose=$p['losesd']; }
// ------------ Ripeness									 
$j1 = $j2 = $j3 = $j4 = $j5 = $j6 = $j7 = 0;
for($n=1; $n<=$w0;$n++){ $tx='tgl'.$n;
$bf1 = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='RPNS' THEN $tx ELSE 0 END) AS rpnst,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='UNRP' THEN $tx ELSE 0 END) AS unrpt,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='UNDR' THEN $tx ELSE 0 END) AS undrt,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='OVER' THEN $tx ELSE 0 END) AS overt,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='KONT' THEN $tx ELSE 0 END) AS kontt,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='TKSB' THEN $tx ELSE 0 END) AS tksbt,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='LOSE' THEN $tx ELSE 0 END) AS loset					
                                     FROM db_mutubuah  ");		
while ($b = mysqli_fetch_array($bf1)){ 
if($b['rpnst']>0){$j1++;}else{$j1=$j1; }
if($b['unrpt']>0){$j2++;}else{$j2=$j2; }
if($b['undrt']>0){$j3++;}else{$j3=$j3; }
if($b['overt']>0){$j4++;}else{$j4=$j4; }
if($b['kontt']>0){$j5++;}else{$j5=$j5; }
if($b['tksbt']>0){$j6++;}else{$j6=$j6; }
if($b['loset']>0){$j7++;}else{$j7=$j7; }
} }     
if($rpns==0 or $j1==0){$trpns=0;}else{$trpns=$rpns/$j1;}
if($unrp==0 or $j2==0){$tunrp=0;}else{$tunrp=$unrp/$j2;}
if($undr==0 or $j3==0){$tundr=0;}else{$tundr=$undr/$j3;}
if($over==0 or $j4==0){$tover=0;}else{$tover=$over/$j4;}
if($kont==0 or $j5==0){$tkont=0;}else{$tkont=$kont/$j5;}
if($tksb==0 or $j6==0){$ttksb=0;}else{$ttksb=$tksb/$j6;}
if($lose==0 or $j7==0){$losesd=0;}else{$losesd=$lose/$j7;}

//Ripeness
	if($trpns>$rpns_poor1 and $trpns<=$rpns_poor2 ){$rpnsf = '#FFF'; $rpnsw = $merah;}
elseif($trpns>$rpns_sati1 and $trpns<=$rpns_sati2 ){$rpnsf = '#000'; $rpnsw = $lime;}
elseif($trpns>$rpns_fair1 and $trpns<=$rpns_fair2 ){$rpnsf = '#000'; $rpnsw = $kuning;}
elseif($trpns>$rpns_good1 and $trpns<=$rpns_good2 ){$rpnsf = '#000'; $rpnsw = $hijau;}
								 		   	   else{$rpnsf = '#FFF'; $rpnsw = '';}								 
//Unripe
	if($tunrp>$unrp_poor1 and $tunrp<=$unrp_poor2 ){$unrpf = '#FFF'; $unrpw = $merah;}
elseif($tunrp>$unrp_sati1 and $tunrp<=$unrp_sati2 ){$unrpf = '#000'; $unrpw = $lime;}
elseif($tunrp>$unrp_fair1 and $tunrp<=$unrp_fair2 ){$unrpf = '#000'; $unrpw = $kuning;}
elseif($tunrp>$unrp_good1 and $tunrp<=$unrp_good2 ){$unrpf = '#000'; $unrpw = $hijau;}
								 		   	   else{$unrpf = '#FFF'; $unrpw = '';}	
//Underripe
	if($tundr>$undr_poor1 and $tundr<=$undr_poor2 ){$undrf = '#FFF'; $undrw = $merah;}
elseif($tundr>$undr_sati1 and $tundr<=$undr_sati2 ){$undrf = '#000'; $undrw = $lime;}
elseif($tundr>$undr_fair1 and $tundr<=$undr_fair2 ){$undrf = '#000'; $undrw = $kuning;}
elseif($tundr>$undr_good1 and $tundr<=$undr_good2 ){$undrf = '#000'; $undrw = $hijau;}
								 		   	   else{$undrf = '#FFF'; $undrw = '';}	
//Overripe
	if($tover>$over_poor1 and $tover<=$over_poor2 ){$overf = '#FFF'; $overw = $merah;}
elseif($tover>$over_sati1 and $tover<=$over_sati2 ){$overf = '#000'; $overw = $lime;}
elseif($tover>$over_fair1 and $tover<=$over_fair2 ){$overf = '#000'; $overw = $kuning;}
elseif($tover>$over_good1 and $tover<=$over_good2 ){$overf = '#000'; $overw = $hijau;}
								 		   	   else{$overf = '#FFF'; $overw = '';}
//Kontaminasi
	if($tkont>$kont_poor1 and $tkont<=$kont_poor2 ){$kontf = '#FFF'; $kontw = $merah;}
elseif($tkont>$kont_sati1 and $tkont<=$kont_sati2 ){$kontf = '#000'; $kontw = $lime;}
elseif($tkont>$kont_fair1 and $tkont<=$kont_fair2 ){$kontf = '#000'; $kontw = $kuning;}
elseif($tkont>$kont_good1 and $tkont<=$kont_good2 ){$kontf = '#000'; $kontw = $hijau;}
								 		   	   else{$kontf = '#FFF'; $kontw = '';}											   											   											//Serangan Tikus Baru
	if($ttksb>$tksb_poor1 and $ttksb<=$tksb_poor2 ){$tksbf = '#FFF'; $tksbw = $merah;}
elseif($ttksb>$tksb_sati1 and $ttksb<=$tksb_sati2 ){$tksbf = '#000'; $tksbw = $lime;}
elseif($ttksb>$tksb_fair1 and $ttksb<=$tksb_fair2 ){$tksbf = '#000'; $tksbw = $kuning;}
elseif($ttksb>$tksb_good1 and $ttksb<=$tksb_good2 ){$tksbf = '#000'; $tksbw = $hijau;}
								 		   	   else{$tksbf = '#FFF'; $tksbw = '';}	
//Lose
	if($losehi>$lose_poor1 and $losehi<=$lose_poor2 ){$losef1 = '#FFF'; $losew1 = $merah;}
elseif($losehi>$lose_sati1 and $losehi<=$lose_sati2 ){$losef1 = '#000'; $losew1 = $lime;}
elseif($losehi>$lose_fair1 and $losehi<=$lose_fair2 ){$losef1 = '#000'; $losew1 = $kuning;}
elseif($losehi>$lose_good1 and $losehi<=$lose_good2 ){$losef1 = '#000'; $losew1 = $hijau;}
								 		   	     else{$losef1 = '#FFF'; $losew1 = '';}
	if($losesd>$lose_poor1 and $losesd<=$lose_poor2 ){$losef2 = '#FFF'; $losew2 = $merah;}
elseif($losesd>$lose_sati1 and $losesd<=$lose_sati2 ){$losef2 = '#000'; $losew2 = $lime;}
elseif($losesd>$lose_fair1 and $losesd<=$lose_fair2 ){$losef2 = '#000'; $losew2 = $kuning;}
elseif($losesd>$lose_good1 and $losesd<=$lose_good2 ){$losef2 = '#000'; $losew2 = $hijau;}
								 		   	     else{$losef2 = '#FFF'; $losew2 = '';}	
//======================= LAPORAN 3 =========================================================================== LAPORAN 3
$Fatil = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN $bg1 ELSE 0 END) AS pbg1,
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN $bg2 ELSE 0 END) AS pbg2,
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN $bg3 ELSE 0 END) AS pbg3,
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN $bg4 ELSE 0 END) AS pbg4,
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN $bg5 ELSE 0 END) AS pbg5				
                                     FROM db_produksi_aktual_bulanan ");									 
while ($pt0 = mysqli_fetch_array($Fatil)){
$avn1=$pt0['pbg1']; $avn2=$pt0['pbg2']; $avn3=$pt0['pbg3']; $avn4=$pt0['pbg4']; $avn5=$pt0['pbg5'];  }	

$akth = mysqli_query($conn, "SELECT 
	sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN $ptg1 ELSE 0 END) AS akthi,
	sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN $ptg2 ELSE 0 END) AS akthl,
	sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN $tsdhi ELSE 0 END) AS aktsdhi		
                                     FROM db_produksi_aktual_harian  ");	
while ($b = mysqli_fetch_array($akth)){$akthi = $b['akthi']; $akthl = $b['akthl']; $aktshi = $b['aktsdhi']; } 						 
//===========================================================================================									 

//===========================================================================================
$rstk = mysqli_query($conn, "SELECT 
	sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='HTKS' THEN $ptg1 ELSE 0 END) AS hckhi,
	sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='HTKS' THEN $tsdhi ELSE 0 END) AS hcksdhi				
                                     FROM db_panen  ");	
while ($b = mysqli_fetch_array($rstk)){ $hckhi = $b['hckhi']; $hcksdhi = $b['hcksdhi']; } 
$j = 0;
for($ns = 1; $ns<=$w0;$ns++){ $tgl = 'tgl'.$ns;
$bf = mysqli_query($conn, "SELECT sum($tgl) as tgl FROM db_panen WHERE tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='HTKS' ");	
while ($b = mysqli_fetch_array($bf)){
if($b['tgl']==0){$j=$j;}else{$j++; }  }  }
if($hcksdhi==0 or $j==0){$hckshi=0;}else{$hckshi = $hcksdhi/$j;}	

$aktsbi = $aktsbl+$aktshi;



if($bgtshi==0 or $aktshi==0){$varbgtshi=0;}else{$varbgtshi=($aktshi/$bgtshi)*100;}

if($akthi==0 or $akthl==0){$kurang=0; }else{ $kurang = ($akthi-$akthl); }
if($kurang<0 ){$fp0 = '#FFF'; $wp0 = '#F00';}elseif($kurang>0 ){
$fp0 = '#000'; $wp0 = '#0F0';}else{$fp0 = '#000'; $wp0 = '';}
												 
if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(strlen($region)==4 and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td class="td" style="position:sticky; left: 0; z-index: 2; vertical-align:middle;text-align:center; width:100px;background-color:<?php echo $bb ?>"><?php echo uk($region); ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo number_format($luas,0) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo number_format($tmin4,0) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo number_format($tmin3,0) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo number_format($tmin2,0) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo number_format($tmin1,0) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo number_format($mx,0) ?></td>
<td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo $t ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo number_format($bgtsbl,0) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo number_format($bgtbi,0) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo number_format(($bgtbi/$hke_bi),0) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo number_format(($bgtbi/$hke_bi)*$terpakai_hke_bi,0) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo number_format($snsbi,0) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo number_format(($snsbi/$hke_bi),0) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo number_format(($snsbi/$hke_bi)*$terpakai_hke_bi,0) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo number_format($aktsbl,0) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo number_format($aktbl,0) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo number_format($akthi,0) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo number_format($aktshi,0) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($varbgthi) ?>;color:<?php echo fn_font($varbgthi) ?>">
<?php echo number_format($varbgthi,0) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($varbgtshi) ?>;color:<?php echo fn_font($varbgtshi) ?>">
<?php echo number_format($varbgtshi,0) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($varsnshi) ?>;color:<?php echo fn_font($varsnshi) ?>">
<?php echo number_format($varsnshi,0) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($varsnsshi) ?>;color:<?php echo fn_font($varsnsshi) ?>">
<?php echo number_format($varsnsshi,0) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo number_format($rt2aktbi,0) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo number_format(($aktshi+($rt2aktbi*$sisa_hke_bi)),0) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo bg_grwn(($aktshi+($rt2aktbi*$sisa_hke_bi))) ?>;color:<?php echo fn_font(($aktshi+($rt2bi*$sisa_hke_bi))) ?>">
<?php if(($aktshi+($rt2aktbi*$sisa_hke_bi))==0 or $bgtshi==0){echo '';}else{echo number_format((($aktshi+($rt2aktbi*$sisa_hke_bi))/$bgtshi)*100,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($varbibl) ?>;color:<?php echo fn_font($varbibl) ?>">
<?php echo number_format($gvarbibl,0) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo number_format($rstkhi,0) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo number_format($rt2rstkbi,0) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo number_format($rstphi,0) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo number_format($rt2rstpbi,0) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo number_format($rata2sb,0) ?></td>
<?php //============================ LAPORAN 2 ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo number_format($bgtsdbi,0) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo number_format($bgtsdbi/$luas,2) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo number_format($snssdbi,0) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo number_format($snssdbi/$luas,2) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo number_format($aktsdbi,0) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo number_format($aktsdbi/$luas,2) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($varbgtsbi) ?>;color:<?php echo fn_font($varbgtsbi) ?>"><?php echo number_format($varbgtsbi,0) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($varsnssbi) ?>;color:<?php echo fn_font($varsnssbi) ?>"><?php echo number_format($varsnssbi,0) ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($ggrwsdbi==0){echo '';}else{echo number_format($ggrwsdbi,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($bgt_sthn==0){echo '';}else{echo number_format($bgt_sthn,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($hckhi==0){echo '';}else{echo number_format($hckhi,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($hckshi==0){echo '';}else{echo number_format($hckshi,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($pus17==0){echo '';}else{echo number_format($pus17,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($pus89==0){echo '';}else{echo number_format($pus89,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($pusg9==0){echo '';}else{echo number_format($pusg9,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($per_pusl9==0){echo '';}else{echo number_format($per_pusl9,2);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($per_pusg9==0){echo '';}else{echo number_format($per_pusg9,2);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($rerata_pus==0){echo '';}else{echo number_format($rerata_pus,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($rotasi==0){echo '';}else{echo number_format($rotasi,2);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($rt2aktbi==0){echo '';}else{echo number_format($rt2aktbi,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($chhi==0){echo '';}else{echo number_format($chhi,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($chsd==0){echo '';}else{echo number_format($chsd,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($hhsd==0){echo '';}else{echo number_format($hhsd,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($chsb==0){echo '';}else{echo number_format($chsb,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($hhsb==0){echo '';}else{echo number_format($hhsb,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;
background-color:<?php echo $bb ?>;background:<?php echo $rpnsw ?>;color:<?php echo $rpnsf ?>"><?php if($trpns==0){echo '';}else{echo number_format($trpns,2);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;
background-color:<?php echo $bb ?>;background:<?php echo $unrpw ?>;color:<?php echo $unrpf ?>"><?php if($tunrp==0){echo '';}else{echo number_format($tunrp,2);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;
background-color:<?php echo $bb ?>;background:<?php echo $undrw ?>;color:<?php echo $undrf ?>"><?php if($tundr==0){echo '';}else{echo number_format($tundr,2);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;
background-color:<?php echo $bb ?>;background:<?php echo $overw ?>;color:<?php echo $overf ?>"><?php if($tover==0){echo '';}else{echo number_format($tover,2);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;
background-color:<?php echo $bb ?>;background:<?php echo $kontw ?>;color:<?php echo $kontf ?>"><?php if($tkont==0){echo '';}else{echo number_format($tkont,2);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;
background-color:<?php echo $bb ?>;background:<?php echo $tksbw ?>;color:<?php echo $tksbf ?>"><?php if($ttksb==0){echo '';}else{echo number_format($ttksb,2);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"></td>
<td class="td" style="vertical-align:middle;text-align:right;
background-color:<?php echo $bb ?>;background:<?php echo $losew1 ?>;color:<?php echo $losef1 ?>"><?php if($losehi==0){echo '';}else{echo number_format($losehi,2);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;
background-color:<?php echo $bb ?>;background:<?php echo $losew2 ?>;color:<?php echo $losef2 ?>"><?php if($losesd==0){echo '';}else{echo number_format($losesd,2);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($tgpn==0){echo '';}else{echo number_format($tgpn,0);} ?></td>
<?php //============================ LAPORAN 3 ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($avn1==0){echo '';}else{echo number_format($avn1,0);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($avn2==0){echo '';}else{echo number_format($avn2,0);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($avn3==0){echo '';}else{echo number_format($avn3,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($avn4==0){echo '';}else{echo number_format($avn4,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($avn5==0){echo '';}else{echo number_format($avn5,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($aktsbl==0){echo '';}else{echo number_format($aktsbl,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($aktsbi==0){echo '';}else{echo number_format($aktsbi,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($hckhi==0){echo '';}else{echo number_format($hckhi,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($hckshi==0){echo '';}else{echo number_format($hckshi,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if(($bgtbi/$hke_bi)==0){echo '';}else{echo number_format(($bgtbi/$hke_bi),0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($bgtshi==0){echo '';}else{echo number_format($bgtshi,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($akthl==0){echo '';}else{echo number_format($akthl,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($akthi==0){echo '';}else{echo number_format($akthi,0);} ?></td>
<td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:<?php if($kurang>0){echo '#0F0';}else{echo '#F00';} ?>">
<?php if($kurang>0){ echo '▲';}elseif($kurang<0){ echo '▼';}else{echo '';}	 ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($kurang==0){echo '';}else{echo number_format($kurang,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($aktshi==0){echo '';}else{echo number_format($aktshi,0);} ?></td>
<?php if($w0<=8){$wa = 1; $wb = 8;}else{$wa = $w0-7; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $prd = 'tgl'.$ms; if($ms==1){$m = 1;}else{$m=$ms-1;} $prds = 'tgl'.$m;
$Crh = mysqli_query($conn, "SELECT sum($prd) as prd, sum($prds) as prds FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='PRDT' ");	
while ($cr = mysqli_fetch_array($Crh)){$prd2 = $cr['prd']; $prd3 = $cr['prds']; }
if($prd2<$prd3 and $prd2<>0){$merah = '#F00';}elseif($prd2==0){$merah='#FFF';}else{$merah='';} ?>
<td class="td" style="vertical-align:middle;text-align:right;color:<?php echo $merah ?>;background-color:<?php echo $bb ?>">
<?php if($prd2==0){echo '';}else{echo number_format($prd2,0);} ?></td>
<?php } ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($varbgtshi) ?>;color:<?php echo fn_font($varbgtshi) ?>">
<?php if($varbgtshi==0){echo '';}else{echo number_format($varbgtshi,0);} ?></td>
<?php if($w0<=8){$wa = 1; $wb = 8;}else{$wa = $w0-7; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $prd = 'tgl'.$ms; if($ms==1){$m = 1;}else{$m=$ms-1;} $prds = 'tgl'.$m;
$Crh = mysqli_query($conn, "SELECT sum($prd) as prd, sum($prds) as prds FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='PRDT' ");	
while ($cr = mysqli_fetch_array($Crh)){
	if($cr['prd']==0 or ($bgtbi/$hke_bi)===0){$prd2=0;}else{$prd2 = ($cr['prd']/($bgtbi/$hke_bi))*100;}
	if($cr['prds']==0 or ($bgtbi/$hke_bi)===0){$prd3=0;}else{$prd3 = ($cr['prds']/($bgtbi/$hke_bi))*100;}
	 } ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($prd2) ?>;color:<?php echo fn_font($prd2) ?>">
<?php if($prd2==0){echo '';}else{echo number_format($prd2,0);} ?></td>
<?php } ?>

 </tr>
 <?php } ?>
 </tbody>
</table>  
</div>
            
</div></div></div></div></section>

          
<script type="text/javascript">
$(document).ready(function(){
$('#download').click(function () {
f = document.getElementById('export').value;	
if(f==''){
document.getElementById('export').focus();
}else{
if(f==3){
var url = "../pdf/createpdf?pu=<?php echo $pu?>&pi=<?php echo $pi?>&pl=<?php echo $pl?>&file=" + f;	
window.location.href = url; 
}else{
var url = "../Excel/excel_tbl_prod_int?pu=<?php echo $pu?>&pi=<?php echo $pi?>&pl=<?php echo $pl?>&ep=" + f;	
window.location.href = url; } }	
}); });
</script>  

<script>
$(document).ready(function () {	
//new FixedHeader( document.getElementById('example') );
	//var oTable = $('#example').dataTable( {
	//	"sScrollY": "50vh", 
	//	"bPaginate": false,
	//	"sScrollX": "105%",
	//	"bScrollCollapse": true,
	//	"bFilter": false,"bSort": false,"bInfo": false } );
	//new FixedColumns( oTable );		
//--------------------------------------------------------	
//<table id="example" class="content-table compact display table-bordered" width="100%"> 
        var table = $('.content-table').DataTable({
            scrollY: '70vh',
            scrollCollapse: true,
            scrollX: true,
			bSort: false,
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
