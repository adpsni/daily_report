<?php  include 'index.php';  include 'fungsi.php'; include 'footer.php'; 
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
$bl = 'b'.$bln2;
$tsdhi = sdhi($w0);
$sbl = sdbl($bln1);

if(substr($pu,0,3)=='BGA'){ $dsum = "id_area>'' "; $msum = "id_area>'' "; $pusum = "id_area>'' ";}
elseif(substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){ $dsum = "id_lokasi='".$pu."'"; $msum = "id_lokasi='".$pu."'"; $pusum = "id_lokasi='".$pu."'";}
elseif(substr($pu,0,3)=='REG'){ $dsum = "id_region='".$pu."'"; $msum = "id_region='".$pu."'"; $pusum = "id_region='".$pu."'";}
elseif(substr($pu,0,3)=='ARE'){ $dsum = "id_area='".$pu."'"; $msum = "id_area='".$pu."'"; $pusum = "id_area='".$pu."'";}
else{$dsum = $pd."='".$pu."'"; $msum = "mill='".$pu."'"; $pusum = "traksi='".$pu."'";}

if($bln1==1){
$v1 = mysqli_query($conn, "SELECT sum(b12) as abl FROM db_trs_bln where tahun='$thn2' and ".$pusum." and status='Aktual' and detail='ANGKUT TBS INTERNAL' and ket='DT' ");
}else{
$v1 = mysqli_query($conn, "SELECT sum($bl) as abl FROM db_trs_bln where tahun='$thn1' and ".$pusum." and status='Aktual' and detail='ANGKUT TBS INTERNAL' and ket='DT' "); }
while ($hp1 = mysqli_fetch_array($v1)){$abl_int = $hp1['abl']; }
$v2 = mysqli_query($conn, "SELECT sum($tsdhi) as abi FROM db_trs_harian where tahun='$thn1' and periode='$bln1' and ".$pusum." and status='Aktual' and detail='ANGKUT TBS INTERNAL' and ket='DT' ");
while ($hp2 = mysqli_fetch_array($v2)){$abi_int = $hp2['abi']; }
if($abl_int==0 or $abi_int==0){$var_int=0;}else{$var_int = (($abi_int-$abl_int)/$abl_int)*100;}
 ?>
<main id="main" class="main">
<div class="pagetitle">
<h1>DASHBOARD TRACTION</h1>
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


<?php // Layout 4 = tiga layar | 6 = dua layar ?>
<section class="section">
<div class="row">

<div class="col-lg-4">
<div class="card">
<div class="card-body">
<h5 class="card-title"><strong>PRODUCTIVITAS DUMP TRUCK (ANGKUT TBS)</strong></h5>
              

                        Akt BL :<span style="margin-left:10px"><?php echo number_format($abl_int,0) ?></span>
                        <strong>|</strong> Akt Bi :<span style="margin-left:10px"><?php echo number_format($abi_int,0) ?></span>
                        <strong>|</strong> Var :<span style="margin-left:5px;color:<?php if($var_int>0){echo '#0F0';}else{echo '#F00';} ?>">
                        <?php if($var_int>0){echo '▲';}elseif($var_int<0){echo '▼';} ?> </span>
						<span style="color:<?php if($var_int>0){echo '#00F';}else{echo '#F00';} ?>"><?php echo number_format($var_int,2,",",".") ?></span>
                                <canvas id="productivity"></canvas> 
                                                 
<div class="table-responsiveX">        
<table id="example" class="element table-bordered" width="100%">
<thead class="bg-primary">
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">POP<br>UNIT</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">TGT</th>
<th style="vertical-align:middle;text-align:center" colspan="4">AKT BI</th>
<th style="vertical-align:middle;text-align:center" colspan="2">AKT <?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="2">ACH (%)</th>
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center">HL</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Var</th>
<th style="vertical-align:middle;text-align:center">sd Hi</th>
<th style="vertical-align:middle;text-align:center">sd Bi</th>
<th style="vertical-align:middle;text-align:center">sd Hi</th>
<th style="vertical-align:middle;text-align:center">sd Bi</th>

</tr>
</thead>
<tbody>
<?php $no = 0; //------------------------------------- PRODUKTIVITAS								
if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where (rank='LOK' or rank='REG' or rank='TRAKSI') and lokasi<>'RIAU' order by reg,data_order ");	}elseif($pu=='KALTENG' or $pu=='KALBAR'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where (nama_region='$pu' or rank='REG' or rank='TRAKSI') and lokasi<>'RIAU' order by reg,nama_region "); }elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or  kelompok='$pu' and rank='TRAKSI' and lokasi<>'RIAU' ");}elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or ar='$pu' and rank='TRAKSI' and lokasi<>'RIAU' ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu'  ");	}
while ($tp = mysqli_fetch_array($rg)){  $region = $tp['nama_region']; $no++; 
if(substr($region,0,3)<>'BGA' or substr($region,0,3)<>'REG' or substr($region,0,3)<>'ARE' or substr($region,0,3)<>'KAL' or substr($region,0,3)<>'RIA'){
if(strlen($region)==4){$est='LEFT(estate,4)';}else{$est = 'estate';} }else{$est='estate'; }
if(substr($region,0,3)=='BGA'){ $esum = "id_area>'' "; $msum = "id_area>'' "; $tsum = "id_area>'' ";}
elseif(substr($region,0,3)=='KAL' or substr($region,0,3)=='RIA'){ $esum = "id_lokasi='".$region."'"; $msum = "id_lokasi='".$region."'";  $tsum = "id_lokasi='".$region."'";}
elseif(substr($region,0,3)=='REG'){ $esum = "id_region='".$region."'"; $msum = "id_region='".$region."'"; $tsum = "id_region='".$region."'";}
elseif(substr($region,0,3)=='ARE'){ $esum = "id_area='".$region."'"; $msum = "id_area='".$region."'"; $tsum = "id_area='".$region."'";}
else{$esum = $est."='".$region."'"; $msum = "mill='".$region."'"; $tsum = "traksi='".$region."'";}

$pp = mysqli_query($conn, "SELECT sum(target_harian) as target_harian FROM db_trs_harian where tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and detail='UNIT OPERASI' and ket='DT' ");
while ($pp1 = mysqli_fetch_array($pp)){ $pop = $pp1['target_harian']; }

$vpt1 = mysqli_query($conn, "SELECT sum($ptg1) as ptg1,sum($ptg2) as ptg2, sum(target_harian) as target_harian FROM db_trs_harian where tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and detail='ANGKUT TBS INTERNAL' ");
if(mysqli_num_rows($vpt1)==0){$hi=0; $hl=0; $target_harian =0;}else{
while ($hpt = mysqli_fetch_array($vpt1)){$hi = $hpt['ptg1']; $hl = $hpt['ptg2']; $target_harian = $hpt['target_harian']; } }

$hari = 0;
for($ms = 1; $ms<=$w0;$ms++){	
$hke0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' and ket='' ");	
while ($hk = mysqli_fetch_array($hke0)){$hari++;} }
if($target_harian==0){$tgt_sdhi = 0;}else{$tgt_sdhi = $target_harian*$hari; }

$vpt2 = mysqli_query($conn, "SELECT sum($tsdhi) as atisdhi FROM db_trs_harian where tahun='$thn1' and  periode='$bln1' and ".$tsum." and status='Aktual' and detail='ANGKUT TBS INTERNAL' ");
if(mysqli_num_rows($vpt2)==0){$atisdhi=0;}else{while ($hpt2 = mysqli_fetch_array($vpt2)){$atisdhi = $hpt2['atisdhi']; } }
$vpt3 = mysqli_query($conn, "SELECT sum(total) as atisdbl FROM db_trs_harian where tahun='$thn1' and  periode='$bln1' and ".$tsum." and status='Aktual' and detail='ANGKUT TBS INTERNAL' ");
if(mysqli_num_rows($vpt3)==0){$atisdbl=0;}else{while ($hpt3 = mysqli_fetch_array($vpt3)){$atisdbl = $hpt3['atisdbl'];} }
$atisdbi = $atisdbl+$atisdhi;

if($hi >0 and $hl >0){$hivshl = round($hi-$hl,0);}else{$hivshl = 0;}
if($hivshl<0){$fn = '#FFF'; $wn = '#F00';}elseif($hivshl>0){ $fn = '#000'; $wn = '#0F0';} else{ $fn = '#FFF'; $wn = '';} 
if($atisdhi == 0 or $tgt_sdhi == 0){$penc_sdhi = 0;}else{$penc_sdhi = ($atisdbi/$tgt_sdhi)*100;}

$bfr1 = mysqli_query($conn, "SELECT sum($sbl) as sbl  FROM db_trs_bln WHERE tahun='$thn1' and ".$tsum." and status='Target' and detail='ANGKUT TBS INTERNAL' ");	
while ($bfr2 = mysqli_fetch_array($bfr1)){ if($bfr2['sbl']==0){$target_sbl=0;}else{$target_sbl = $bfr2['sbl']; } }
if($sbl==0 or ($target_sbl+$tgt_sdhi)==0){$penc_sdbi=0;}else{$penc_sdbi= $atisdbi/($target_sbl+$tgt_sdhi);}

if($no==1){$bb = '#96CBCB'; $tebal = '';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = '';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = '';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = '';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = '';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = '';}else{$bb = '#FFF'; $tebal = '';}
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td  style="vertical-align:middle;text-align:center;width:10;background-color:<?php echo $bb ?>"><?php echo uk($region); ?></td> 
<td style="vertical-align:middle;text-align:right;width:60;color:<?php if($pop>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($pop==0){echo '';}else{echo number_format($pop,0);} ?></td> 
<td style="vertical-align:middle;text-align:right;width:60;color:<?php if($target_harian>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($target_harian==0){echo '';}else{echo number_format($target_harian,0);} ?></td> 
<td style="vertical-align:middle;text-align:right;width:60;color:<?php if($hl>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($hl==0){echo '';}else{echo number_format($hl,0);} ?></td>
<td style="vertical-align:middle;text-align:right;width:60;color:<?php if($hi>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($hi==0){echo '';}else{echo number_format($hi,0);} ?></td>
<td style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:<?php if($hivshl>0){echo '#0F0';}else{echo '#F00';} ?>">
<?php if($hivshl>0){ echo '▲';}elseif($hivshl<0){ echo '▼';}else{echo '';}	 ?></td>
<td style="vertical-align:middle;text-align:right;width:50;background-color:<?php echo $bb ?>;background:<?php echo $wn ?>;color:<?php echo $fn ?>">
<?php if($hivshl==0){echo '';}else{echo number_format($hivshl,0,",",".");} ?></td>
<td style="vertical-align:middle;text-align:right;width:60;color:<?php if($atisdhi>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($atisdhi==0){echo '';}else{echo number_format(round($atisdhi,0),0,",",".");} ?></td>
<td style="vertical-align:middle;text-align:right;width:60;color:<?php if($atisdbi>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($atisdbi==0){echo '';}else{echo number_format(round($atisdbi,0),0,",",".");} ?></td>
<td style="vertical-align:middle;text-align:right;width:5;background-color:<?php echo $bb ?>;background:<?php echo $wp2 ?>;color:<?php echo $fp2 ?>"><?php echo round($penc_sdhi,0) ?></td>
<td style="vertical-align:middle;text-align:right;width:5;background-color:<?php echo $bb ?>;background:<?php echo $wp3 ?>;color:<?php echo $fp3 ?>"><?php echo round($penc_sdbi,0)  ?></td>
 </tr>
 <?php } ?>
 </tbody>
</table>
</div>
</div></div></div>

<div class="col-lg-4">
<div class="card">
<div class="card-body">
<h5 class="card-title"><strong>% ANGKUT TBS INTERNAL vs EKSTERNAL</strong></h5>
                   
Akt BL :<span style="margin-left:10px"><?php //echo number_format($abl_ext,0) ?></span>
<strong>|</strong> Akt Bi :<span style="margin-left:10px"><?php //echo number_format($abi_ext,0) ?></span>
<strong>|</strong> Var :<span style="margin-left:5px;color:<?php //if($var_ext>0){echo '#0F0';}else{echo '#F00';} ?>">
<?php //if($var_ext>0){echo '▲';}elseif($var_ext<0){echo '▼';} ?> </span>
<span style="color:<?php //if($var_ext>0){echo '#00F';}else{echo '#F00';} ?>"><?php //echo number_format($var_ext,2,",",".") ?></span>
<canvas id="angkut_tbs_int_ext"></canvas>

<div class="table-responsiveX">        
<table id="example" class="element table-bordered" width="100%">
<thead class="bg-primary">
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">POP<br>UNIT</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">TGT</th>
<th style="vertical-align:middle;text-align:center" colspan="4">AKT BI</th>
<th style="vertical-align:middle;text-align:center" colspan="2">AKT <?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="2">ACH (%)</th>
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center">HL</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Var</th>
<th style="vertical-align:middle;text-align:center">sd Hi</th>
<th style="vertical-align:middle;text-align:center">sd Bi</th>
<th style="vertical-align:middle;text-align:center">sd Hi</th>
<th style="vertical-align:middle;text-align:center">sd Bi</th>

</tr>
</thead>
<tbody>
<?php $no = 0;//------------------------------------- % ANGKUT INTERNAL								
if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where (rank='LOK' or rank='REG' or rank='TRAKSI') and lokasi<>'RIAU' order by reg,data_order ");	}elseif($pu=='KALTENG' or $pu=='KALBAR'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where (nama_region='$pu' or rank='REG' or rank='TRAKSI') and lokasi<>'RIAU' order by reg,nama_region "); }elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or  kelompok='$pu' and rank='TRAKSI' and lokasi<>'RIAU' ");}elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or ar='$pu' and rank='TRAKSI' and lokasi<>'RIAU' ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu'  ");	}
while ($tp = mysqli_fetch_array($rg)){  $region = $tp['nama_region']; $no++; 
if(substr($region,0,3)<>'BGA' or substr($region,0,3)<>'REG' or substr($region,0,3)<>'ARE' or substr($region,0,3)<>'KAL' or substr($region,0,3)<>'RIA'){
if(strlen($region)==4){$est='LEFT(estate,4)';}else{$est = 'estate';} }else{$est='estate'; }
if(substr($region,0,3)=='BGA'){ $esum = "id_area>'' "; $msum = "id_area>'' "; $tsum = "id_area>'' ";}
elseif(substr($region,0,3)=='KAL' or substr($region,0,3)=='RIA'){ $esum = "id_lokasi='".$region."'"; $msum = "id_lokasi='".$region."'";  $tsum = "id_lokasi='".$region."'";}
elseif(substr($region,0,3)=='REG'){ $esum = "id_region='".$region."'"; $msum = "id_region='".$region."'"; $tsum = "id_region='".$region."'";}
elseif(substr($region,0,3)=='ARE'){ $esum = "id_area='".$region."'"; $msum = "id_area='".$region."'"; $tsum = "id_area='".$region."'";}
else{$esum = $est."='".$region."'"; $msum = "mill='".$region."'"; $tsum = "traksi='".$region."'";}

$pp = mysqli_query($conn, "SELECT sum(target_harian) as target_harian FROM db_trs_harian where tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and detail='UNIT OPERASI' and ket='DT' ");
while ($pp1 = mysqli_fetch_array($pp)){ $pop = $pp1['target_harian']; }

$vpt1 = mysqli_query($conn, "SELECT sum($ptg1) as ptg1,sum($ptg2) as ptg2, sum(target_harian) as targeti FROM db_trs_harian where tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and detail='ANGKUT TBS INTERNAL' ");
while ($hpt = mysqli_fetch_array($vpt1)){$hii = $hpt['ptg1']; $hli = $hpt['ptg2']; $targeti = $hpt['targeti']; }
$vph1 = mysqli_query($conn, "SELECT sum($ptg1) as ptg1,sum($ptg2) as ptg2, sum(target_harian) as targete FROM db_trs_harian where tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and detail='ANGKUT TBS EKSTERNAL' ");
while ($hph = mysqli_fetch_array($vph1)){$hie = $hph['ptg1']; $hle = $hph['ptg2']; $targete = $hph['targete']; }

$vpt2 = mysqli_query($conn, "SELECT sum($tsdhi) as atisdhi FROM db_trs_harian where tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and detail='ANGKUT TBS INTERNAL' ");
while ($hpt2 = mysqli_fetch_array($vpt2)){$atisdhii = $hpt2['atisdhi']; }
$vph2 = mysqli_query($conn, "SELECT sum($tsdhi) as atisdhi FROM db_trs_harian where tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and detail='ANGKUT TBS EKSTERNAL' ");
while ($hph2 = mysqli_fetch_array($vph2)){$atisdhie = $hph2['atisdhi']; }

$vpt3 = mysqli_query($conn, "SELECT sum(total) as atisdbl FROM db_trs_harian where tahun='$thn1' and  periode='$bln1' and ".$tsum." and status='Aktual' and detail='ANGKUT TBS INTERNAL' ");
if(mysqli_num_rows($vpt3)==0){$atisdbli=0;}else{while ($hpt3 = mysqli_fetch_array($vpt3)){$atisdbli = $hpt3['atisdbl'];} }
$vph3 = mysqli_query($conn, "SELECT sum(total) as atisdbl FROM db_trs_harian where tahun='$thn1' and  periode='$bln1' and ".$tsum." and status='Aktual' and detail='ANGKUT TBS EKSTERNAL' ");
if(mysqli_num_rows($vph3)==0){$atisdble=0;}else{while ($hph3 = mysqli_fetch_array($vph3)){$atisdble = $hph3['atisdbl'];} }

$atisdbii = $atisdhii+$atisdbli;
$atisdbie = $atisdhii+$atisdble;

if($hii==0 or $hie==0){$per_hii = 0; $per_hie = 0;}else{
$per_hii = ($hii/($hii+$hie))*100;
$per_hie = ($hie/($hii+$hie))*100; }
if($hli==0 or $hle==0){$per_hli = 0; $per_hle = 0;}else{
$per_hli = ($hli/($hli+$hle))*100;
$per_hle = ($hle/($hli+$hle))*100; }

if($atisdhii==0 or $atisdhie==0){$per_atisdhii = 0; $per_atisdhie = 0;}else{
$per_atisdhii = ($atisdhii/($atisdhii+$atisdhie))*100;
$per_atisdhie = ($atisdhie/($atisdhii+$atisdhie))*100; }

$atisdbii = $atisdbli+$atisdhii;
$atisdbie = $atisdble+$atisdhie;
if($atisdbii==0 or $atisdbie==0){$per_atisdbii = 0; $per_atisdbie = 0;}else{
$per_atisdbii = ($atisdbii/($atisdbii+$atisdbie))*100;
$per_atisdbie = ($atisdbie/($atisdbii+$atisdbie))*100; }

$penc_sdhii = ($per_atisdhii/80)*100;
$penc_sdbii = ($per_atisdbii/80)*100;

if($per_hii >0 and $per_hli >0){$hivshli = round($per_hii-$per_hli,0);}else{$hivshli = 0;}
if($hivshli<0){$fn = '#FFF'; $wn = '#F00';}elseif($hivshli>0){ $fn = '#000'; $wn = '#0F0';} else{ $fn = '#FFF'; $wn = '';} 

if($no==1){$bb = '#96CBCB'; $tebal = '';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = '';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = '';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = '';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = '';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = '';}else{$bb = '#FFF'; $tebal = '';}
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td  style="vertical-align:middle;text-align:center;width:10;background-color:<?php echo $bb ?>"><?php echo uk($region); ?></td> 
<td style="vertical-align:middle;text-align:right;width:60;background-color:<?php echo $bb ?>">
<?php if($pop==0){echo '';}else{echo number_format($pop,0);} ?></td> 
<td style="vertical-align:middle;text-align:right;width:60;background-color:<?php echo $bb ?>">
<?php echo 80 ?></td> 
<td style="vertical-align:middle;text-align:right;width:60;background-color:<?php echo $bb ?>">
<?php if($per_hli==0){echo '';}else{echo number_format($per_hli,2);} ?></td>
<td style="vertical-align:middle;text-align:right;width:60;background-color:<?php echo $bb ?>">
<?php if($per_hii==0){echo '';}else{echo number_format($per_hii,2);} ?></td>
<td style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:<?php if($hivshli>0){echo '#0F0';}else{echo '#F00';} ?>">
<?php if($hivshli>0){ echo '▲';}elseif($hivshli<0){ echo '▼';}else{echo '';}	 ?></td>
<td style="vertical-align:middle;text-align:right;width:50;background-color:<?php echo $bb ?>;background:<?php echo $wn ?>;color:<?php echo $fn ?>">
<?php if($hivshli==0){echo '';}else{echo number_format($hivshli,2);} ?></td>
<td style="vertical-align:middle;text-align:right;width:60;color:<?php if($atisdhii>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($atisdhii==0){echo '';}else{echo number_format($per_atisdhii,2);} ?></td>
<td style="vertical-align:middle;text-align:right;width:60;color:<?php if($atisdbii>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($atisdbii==0){echo '';}else{echo number_format($per_atisdbii,2);} ?></td>
<td style="vertical-align:middle;text-align:right;width:5;background-color:<?php echo $bb ?>;background:<?php echo $wp2 ?>;color:<?php echo $fp2 ?>">
<?php echo number_format($penc_sdhii,2) ?></td>
<td style="vertical-align:middle;text-align:right;width:5;background-color:<?php echo $bb ?>;background:<?php echo $wp3 ?>;color:<?php echo $fp3 ?>">
<?php echo number_format($penc_sdbii,2)  ?></td>
 </tr>
 <?php } ?>
 </tbody>
</table>  
</table>
</div>
</div></div></div>

<div class="col-lg-4">
<div class="card">
<div class="card-body">
<h5 class="card-title"><strong>% UNIT DUMP TRUCK BREAK DOWN</strong></h5>
                   
                        Hari lalu :<span style="margin-left:10px"><?php //echo number_format($ahl_rst,0) ?></span>
                        <strong>|</strong> Hari ini :<span style="margin-left:10px"><?php //echo number_format($ahi_rst,0) ?> </span>
                        <strong>|</strong> Var :<span style="margin-left:5px;color:<?php //if($var_rst>0){echo '#0F0';}else{echo '#F00';} ?>">
                        <?php //if($var_rst>0){echo '▲';}elseif($var_rst<0){echo '▼';} ?> </span>
						<span style="color:<?php //if($var_rst>0){echo '#00F';}else{echo '#F00';} ?>"><?php //echo number_format($var_rst,0,",",".") ?></span>                        
                                <canvas id="unit_breakdown"></canvas>

<div class="table-responsiveX">        
<table id="example" class="element table-bordered" width="100%">  
<thead class="bg-primary">
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">POP<br>UNIT</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">STD<br>%</th>
<th style="vertical-align:middle;text-align:center" colspan="6">AKT BULAN INI</th>
<th style="vertical-align:middle;text-align:center" colspan="2">RATA2</th>
<tr class="text-white" style="border: 1px solid black">
<?php
if($w0<=5){$wa = 1; $wb = 5;}else{$wa = $w0-4; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
if($ml=='M' or $ml=='L'){$tm = '#F00';}else{$tm='';}	
echo '<th style="vertical-align:middle;color:'.$tm.';text-align:center"><strong>'.$ms.'</strong></th>'; } ?>
<th style="vertical-align:middle;text-align:center">Hi-HL</th>
<th style="vertical-align:middle;text-align:center">sd Hi</th>
<th style="vertical-align:middle;text-align:center">sd Bi</th>
</tr>
</thead>
<tbody>
<?php $no = 0;//------------------------------------- BREAKDOWN
if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where (rank='LOK' or rank='REG' or rank='TRAKSI') and lokasi<>'RIAU' order by reg,data_order ");	}elseif($pu=='KALTENG' or $pu=='KALBAR'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where (nama_region='$pu' or rank='REG' or rank='TRAKSI') and lokasi<>'RIAU' order by reg,nama_region "); }elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or  kelompok='$pu' and rank='TRAKSI' and lokasi<>'RIAU' ");}elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or ar='$pu' and rank='TRAKSI' and lokasi<>'RIAU' ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu'  ");	}
while ($tp = mysqli_fetch_array($rg)){  $region = $tp['nama_region']; $no++; 
if(substr($region,0,3)<>'BGA' or substr($region,0,3)<>'REG' or substr($region,0,3)<>'ARE' or substr($region,0,3)<>'KAL' or substr($region,0,3)<>'RIA'){
if(strlen($region)==4){$est='LEFT(estate,4)';}else{$est = 'estate';} }else{$est='estate'; }
if(substr($region,0,3)=='BGA'){ $esum = "id_area>'' "; $msum = "id_area>'' "; $tsum = "id_area>'' ";}
elseif(substr($region,0,3)=='KAL' or substr($region,0,3)=='RIA'){ $esum = "id_lokasi='".$region."'"; $msum = "id_lokasi='".$region."'";  $tsum = "id_lokasi='".$region."'";}
elseif(substr($region,0,3)=='REG'){ $esum = "id_region='".$region."'"; $msum = "id_region='".$region."'"; $tsum = "id_region='".$region."'";}
elseif(substr($region,0,3)=='ARE'){ $esum = "id_area='".$region."'"; $msum = "id_area='".$region."'"; $tsum = "id_area='".$region."'";}
else{$esum = $est."='".$region."'"; $msum = "mill='".$region."'"; $tsum = "traksi='".$region."'";}

$vpt1 = mysqli_query($conn, "SELECT sum($ptg1) as ptg1,sum($ptg2) as ptg2, sum(target_harian) as target_harian FROM db_trs_harian where tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and detail='UNIT OPERASI' and ket='DT' ");
while ($hpt = mysqli_fetch_array($vpt1)){$hi = $hpt['ptg1']; $hl = $hpt['ptg2']; $pop = $hpt['target_harian']; }
if($hi==0){$phi = 0;}else{$phi = $pop-$hi;}
if($pop==0 or $phi==0){$perhi = '';}else{$perhi = ($phi/$pop)*100; } 
if($hl==0){$phl = 0;}else{$phl = $pop-$hl;}
if($pop==0 or $phl==0){$perhl = '';}else{$perhl = ($phl/$pop)*100; } 

$vpt2 = mysqli_query($conn, "SELECT sum($tsdhi) as atisdhi FROM db_trs_harian where tahun='$thn1' and  periode='$bln1' and ".$tsum." and status='Aktual' and detail='UNIT OPERASI' and ket='DT' ");
while ($hpt2 = mysqli_fetch_array($vpt2)){$atisdhi = $hpt2['atisdhi']; }
$vpt3 = mysqli_query($conn, "SELECT sum(total) as atisdbl FROM db_trs_harian where tahun='$thn1' and  periode='$bln1' and ".$tsum." and status='Aktual' and detail='UNIT OPERASI' and ket='DT' ");
if(mysqli_num_rows($vpt3)==0){$atisdbl=0;}else{while ($hpt3 = mysqli_fetch_array($vpt3)){$atisdbl = $hpt3['atisdbl'];} }
$atisdbi = $atisdbl+$atisdhi;

if($perhi >0 and $perhl >0){$hivshl = $perhi-$perhl;}else{$hivshl = 0;}
if($hivshl<0){$fn = '#FFF'; $wn = '#F00';}elseif($hivshl>0){ $fn = '#000'; $wn = '#0F0';} else{ $fn = '#FFF'; $wn = '';} 

if($no==1){$bb = '#96CBCB'; $tebal = '';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = '';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = '';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = '';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = '';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = '';}else{$bb = '#FFF'; $tebal = '';}
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center;width:150;background-color:<?php echo $bb ?>"><?php echo uk($region); ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo number_format($pop,0) ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">5.00</td> 
<?php
if($w0<=4){$wa = 1; $wb = 5;}else{$wa = $w0-4; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $hrn = 'tgl'.$ms;
$hr = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");	
while ($hr2 = mysqli_fetch_array($hr)){$libur = $hr2['ket']; }
$Crh = mysqli_query($conn, "SELECT sum($hrn) as opr FROM db_trs_harian where tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and detail='UNIT OPERASI' and ket='DT' ");	
while ($cr = mysqli_fetch_array($Crh)){$opr = $cr['opr']; }
if($opr==0){$bd = 0;}else{$bd = $pop-$opr;}
if($pop==0 or $bd==0 or $libur=='M' or $libur=='L'){$per = '';}else{$per = number_format(($bd/$pop)*100,2); } 
echo '<td style="vertical-align:middle;text-align:right;width:60;background-color:'.$bb.'">'.$per.'</td>'; } ?>
<td style="vertical-align:middle;text-align:right;width:50;background-color:<?php echo $bb ?>;background:<?php echo $wn ?>">
<?php if($hivshl==0){echo '';}else{echo number_format($hivshl,2);} ?></td> 
<td style="vertical-align:middle;text-align:right;width:50;background-color:<?php echo $bb ?>">
<?php //if($hivshl==0){echo '';}else{echo number_format($hivshl,2);} ?></td> 
<td style="vertical-align:middle;text-align:right;width:50;background-color:<?php echo $bb ?>">
<?php //if($hivshl==0){echo '';}else{echo number_format($hivshl,2);} ?></td> 
 </tr>
 <?php }  ?>
 </tbody>
</table>
</table>
</div>
</div></div></div>
</div></div></section>
 
<?php $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln2' and ket<>'M' and ket<>'L' ");	
while ($fr = mysqli_fetch_array($fr0)){$result1[] = $fr; }
for($ms = 1; $ms<=$w0;$ms++){	
$fr1 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and  periode='$bln1' and tgl='$ms' and ket<>'M' and ket<>'L'  ");	
while ($fr2 = mysqli_fetch_array($fr1)){$result2[] = $fr2;   } } 

$vpt1 = mysqli_query($conn, "SELECT sum(target_harian) as pop1 FROM db_trs_harian where tahun='$thn1' and periode='$bln2' and ".$pusum." and status='Aktual' and detail='UNIT OPERASI' and ket='DT' ");
while ($hpt1 = mysqli_fetch_array($vpt1)){ $pop1 = $hpt1['pop1']; }
$vpt2 = mysqli_query($conn, "SELECT sum(target_harian) as pop2 FROM db_trs_harian where tahun='$thn1' and periode='$bln1' and ".$pusum." and status='Aktual' and detail='UNIT OPERASI' and ket='DT' ");
while ($hpt2 = mysqli_fetch_array($vpt2)){ $pop2 = $hpt2['pop2']; }
?>
<script>
if ($("#productivity").length) {
var ctx = document.getElementById("productivity").getContext("2d");
var myChart = new Chart(ctx, {
type: "line",
data: {
labels: [<?php 
	foreach($result1 as $a1){ $act1 = 'tgl'.$a1['tgl']; 
	$ac1 = mysqli_query($conn, "SELECT sum($act1) as act1 FROM db_trs_harian WHERE tahun='$thn1' and periode='$bln2' and ".$pusum." and status='Aktual' and detail='ANGKUT TBS INTERNAL' and ket='DT' "); 
	while ($nb1 = mysqli_fetch_array($ac1)){ if($nb1['act1']>0){echo str_replace("tgl","",$act1).',';} } } 
	foreach($result2 as $a2){ $act2 = 'tgl'.$a2['tgl'];
	$ac2 = mysqli_query($conn, "SELECT sum($act2) as act2 FROM db_trs_harian WHERE tahun='$thn1' and periode='$bln1' and ".$pusum." and status='Aktual' and detail='ANGKUT TBS INTERNAL' and ket='DT' ");	
	while ($nb2 = mysqli_fetch_array($ac2)){ if($nb2['act2']>0){echo str_replace("tgl","",$act2).',';} } }
?>],
datasets: [
{label: "Target",
	data: [<?php 
	foreach($result1 as $a3){ $act3 = 'tgl'.$a3['tgl']; 
	$ac3 = mysqli_query($conn, "SELECT sum(target_harian) as act3 FROM db_trs_harian WHERE tahun='$thn1' and periode='$bln2' and ".$pusum." and status='Aktual' and detail='ANGKUT TBS INTERNAL' and ket='DT' "); 
	while ($nb3 = mysqli_fetch_array($ac3)){ if($nb3['act3']>0){echo number_format($nb3['act3'],0,",",".").',';} } } 
	foreach($result2 as $a4){ $act4 = 'tgl'.$a4['tgl'];
	$ac4 = mysqli_query($conn, "SELECT sum(target_harian) as act4 FROM db_trs_harian WHERE tahun='$thn1' and periode='$bln1' and ".$pusum." and status='Aktual' and detail='ANGKUT TBS INTERNAL' and ket='DT' ");	
	while ($nb4 = mysqli_fetch_array($ac4)){ if($nb4['act4']>0){echo number_format($nb4['act4'],0,",",".").',';} } }
	?>],
	backgroundColor: "rgba(255, 64, 123,0)",
	borderColor: "rgba(255, 64, 123,1)",
	pointRadius: 0, borderWidth: 6 }, 
{label: "Aktual",
	data: [<?php 
	foreach($result1 as $a5){ $act5 = 'tgl'.$a5['tgl']; 
	$ac5 = mysqli_query($conn, "SELECT sum($act5) as act5 FROM db_trs_harian WHERE tahun='$thn1' and periode='$bln2' and ".$pusum." and status='Aktual' and detail='ANGKUT TBS INTERNAL' and ket='DT' "); 
	while ($nb5 = mysqli_fetch_array($ac5)){ if($nb5['act5']>0){echo number_format($nb5['act5'],0,",",".").',';} } } 
	foreach($result2 as $a6){ $act6 = 'tgl'.$a6['tgl']; 
	$ac6 = mysqli_query($conn, "SELECT sum($act6) as act6 FROM db_trs_harian WHERE tahun='$thn1' and periode='$bln1' and ".$pusum." and status='Aktual' and detail='ANGKUT TBS INTERNAL' and ket='DT' "); 
	while ($nb6 = mysqli_fetch_array($ac6)){ if($nb6['act6']>0){echo number_format($nb6['act6'],0,",",".").',';} } }  
	?>],
	backgroundColor: "rgba(0, 0, 255,0.1)",
	borderColor: "rgba(89, 105, 255,1)",
	pointRadius: 4, borderWidth: 5 },
		  ] },

options: {
responsive: true,	
tooltips: {mode: 'index',intersect: false, 
callbacks: {label: function(tooltipItem, data) {return currency(tooltipItem.yLabel,'.');}} },
hover: {mode: 'nearest',intersect: false},
legend: {display: true, position: "top",
} }				
		
		 }); }	
//----------------------------------------------------------			
if ($("#angkut_tbs_int_ext").length) {
var ctx = document.getElementById("angkut_tbs_int_ext").getContext("2d");
var myChart = new Chart(ctx, {
type: "line",
data: {
labels: [<?php 
foreach($result1 as $a1){ $act1 = 'tgl'.$a1['tgl']; 
$ac1 = mysqli_query($conn, "SELECT sum(CASE WHEN tahun='$thn1' and periode='$bln2' and ".$pusum." and 
							status='Aktual' and detail='ANGKUT TBS INTERNAL' and ket='DT' THEN $act1 ELSE NULL END) AS INTERNAL, 
							sum(CASE WHEN tahun='$thn1' and periode='$bln2' and ".$pusum." and
							status='Aktual' and detail='ANGKUT TBS EKSTERNAL' and ket='DT' THEN $act1 ELSE NULL END) AS EKSTERNAL															
									FROM db_trs_harian ");	
while ($nb1 = mysqli_fetch_array($ac1)){ $int1 = $nb1['INTERNAL'];  $ext1 = $nb1['EKSTERNAL'];  if(($int1+$ext1)>0){echo str_replace("tgl","",$act1).',';} } } 
foreach($result2 as $a2){ $act2 = 'tgl'.$a2['tgl'];
$ac2 = mysqli_query($conn, "SELECT sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$pusum." and 
							status='Aktual' and detail='ANGKUT TBS INTERNAL' and ket='DT' THEN $act2 ELSE NULL END) AS INTERNAL, 
							sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$pusum." and
							status='Aktual' and detail='ANGKUT TBS EKSTERNAL' and ket='DT' THEN $act2 ELSE NULL END) AS EKSTERNAL															
									FROM db_trs_harian ");	
while ($nb2 = mysqli_fetch_array($ac2)){ $int2 = $nb2['INTERNAL'];  $ext2 = $nb2['EKSTERNAL'];  if(($int2+$ext2)>0){echo str_replace("tgl","",$act2).',';} } }
?>],
datasets: [
{label: "Target",
	data: [<?php 
foreach($result1 as $a3){ $act3 = 'tgl'.$a3['tgl']; 
$ac3 = mysqli_query($conn, "SELECT sum(CASE WHEN tahun='$thn1' and periode='$bln2' and ".$pusum." and 
							status='Aktual' and detail='ANGKUT TBS INTERNAL' and ket='DT' THEN $act3 ELSE NULL END) AS INTERNAL, 
							sum(CASE WHEN tahun='$thn1' and periode='$bln2' and ".$pusum." and
							status='Aktual' and detail='ANGKUT TBS EKSTERNAL' and ket='DT' THEN $act3 ELSE NULL END) AS EKSTERNAL															
									FROM db_trs_harian ");	
while ($nb3 = mysqli_fetch_array($ac3)){ $int3 = $nb3['INTERNAL'];  $ext3 = $nb3['EKSTERNAL'];  if(($int3+$ext3)>0){echo round(80.2).',';} } } 
foreach($result2 as $a4){ $act4 = 'tgl'.$a4['tgl'];
$ac4 = mysqli_query($conn, "SELECT sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$pusum." and 
							status='Aktual' and detail='ANGKUT TBS INTERNAL' and ket='DT' THEN $act4 ELSE NULL END) AS INTERNAL, 
							sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$pusum." and
							status='Aktual' and detail='ANGKUT TBS EKSTERNAL' and ket='DT' THEN $act4 ELSE NULL END) AS EKSTERNAL															
									FROM db_trs_harian ");	
while ($nb4 = mysqli_fetch_array($ac4)){ $int4 = $nb4['INTERNAL'];  $ext4 = $nb4['EKSTERNAL'];  if(($int4+$ext4)>0){echo round(80.2).',';} } }
	?>],
	backgroundColor: "rgba(255, 64, 123,0)",
	borderColor: "rgba(255, 64, 123,1)",
	pointRadius: 0, borderWidth: 6 }, 
{label: "Aktual",
	data: [<?php 
foreach($result1 as $a5){ $act5 = 'tgl'.$a5['tgl'];	
$ac5 = mysqli_query($conn, "SELECT sum(CASE WHEN tahun='$thn1' and periode='$bln2' and ".$pusum." and 
							status='Aktual' and detail='ANGKUT TBS INTERNAL' and ket='DT' THEN $act5 ELSE NULL END) AS INTERNAL, 
							sum(CASE WHEN tahun='$thn1' and periode='$bln2' and ".$pusum." and
							status='Aktual' and detail='ANGKUT TBS EKSTERNAL' and ket='DT' THEN $act5 ELSE NULL END) AS EKSTERNAL															
									FROM db_trs_harian ");	
while ($nb5 = mysqli_fetch_array($ac5)){ $int5 = $nb5['INTERNAL'];  $ext5 = $nb5['EKSTERNAL'];  if(($int5+$ext5)>0){echo round(($int5/($int5+$ext5))*100,2).',';} } } 
foreach($result2 as $a6){ $act6 = 'tgl'.$a6['tgl'];
$ac6 = mysqli_query($conn, "SELECT sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$pusum." and 
							status='Aktual' and detail='ANGKUT TBS INTERNAL' and ket='DT' THEN $act6 ELSE NULL END) AS INTERNAL, 
							sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$pusum." and
							status='Aktual' and detail='ANGKUT TBS EKSTERNAL' and ket='DT' THEN $act6 ELSE NULL END) AS EKSTERNAL															
									FROM db_trs_harian ");	
while ($nb6 = mysqli_fetch_array($ac6)){ $int6 = $nb6['INTERNAL'];  $ext6 = $nb6['EKSTERNAL'];  if(($int6+$ext6)>0){echo round(($int6/($int6+$ext6))*100,2).',';} } } 
	?>],
	backgroundColor: "rgba(0, 0, 255,0.1)",
	borderColor: "rgba(89, 105, 255,1)",
	pointRadius: 4, borderWidth: 5 },
		  ] },

options: {
responsive: true,	
tooltips: {mode: 'index',intersect: false, 
callbacks: {label: function(tooltipItem, data) {return currency(tooltipItem.yLabel,'.');}} },
hover: {mode: 'nearest',intersect: false},
legend: {display: true, position: "top",
} }				
		
		 }); }		
//----------------------------------------------------------	
if ($("#unit_breakdown").length) {
var ctx = document.getElementById("unit_breakdown").getContext("2d");
var myChart = new Chart(ctx, {
type: "line",
data: {
labels: [<?php 
foreach($result1 as $a1){ $act1 = 'tgl'.$a1['tgl']; 
$ac1 = mysqli_query($conn, "SELECT sum(CASE WHEN tahun='$thn1' and periode='$bln2' and ".$pusum." and 
							status='Aktual' and detail='UNIT OPERASI' and ket='DT' THEN $act1 ELSE NULL END) AS opr1														
									FROM db_trs_harian ");	
while ($nb1 = mysqli_fetch_array($ac1)){if($nb1['opr1']>0){echo str_replace("tgl","",$act1).',';} } } 
foreach($result2 as $a2){ $act2 = 'tgl'.$a2['tgl'];
$ac2 = mysqli_query($conn, "SELECT sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$pusum." and 
							status='Aktual' and detail='UNIT OPERASI' and ket='DT' THEN $act2 ELSE NULL END) AS opr2														
									FROM db_trs_harian ");	
while ($nb2 = mysqli_fetch_array($ac2)){if($nb2['opr2']>0){echo str_replace("tgl","",$act2).',';} } } 
?>],
datasets: [
{label: "Target",
	data: [<?php 
foreach($result1 as $a3){ $act3 = 'tgl'.$a3['tgl']; 
$ac3 = mysqli_query($conn, "SELECT sum(CASE WHEN tahun='$thn1' and periode='$bln2' and ".$pusum." and 
							status='Aktual' and detail='UNIT OPERASI' and ket='DT' THEN $act3 ELSE NULL END) AS pop3														
									FROM db_trs_harian ");	
while ($nb3 = mysqli_fetch_array($ac3)){ if($nb3['pop3']>0){echo '5.00,';} } } 
foreach($result2 as $a4){ $act4 = 'tgl'.$a4['tgl'];
$ac4 = mysqli_query($conn, "SELECT sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$pusum." and 
							status='Aktual' and detail='UNIT OPERASI' and ket='DT' THEN $act4 ELSE NULL END) AS pop4														
									FROM db_trs_harian ");
while ($nb4 = mysqli_fetch_array($ac4)){ if($nb4['pop4']>0){echo '5.00,';} } } 
	?>],
	backgroundColor: "rgba(255, 64, 123,0)",
	borderColor: "rgba(255, 64, 123,1)",
	pointRadius: 0, borderWidth: 6 }, 
{label: "Aktual",
	data: [<?php 
foreach($result1 as $a5){ $act5 = 'tgl'.$a5['tgl'];	
$ac5 = mysqli_query($conn, "SELECT sum(CASE WHEN tahun='$thn1' and periode='$bln2' and ".$pusum." and 
							status='Aktual' and detail='UNIT OPERASI' and ket='DT' THEN $act5 ELSE NULL END) AS akt5														
									FROM db_trs_harian ");
while ($nb5 = mysqli_fetch_array($ac5)){ $bd5 = $pop1-$nb5['akt5']; if($bd5>0){ echo round(((($pop1-$nb5['akt5'])/$pop1)*100),2).','; } } }  //number_format(($bd5/$pop1)*100,2)
foreach($result2 as $a6){ $act6 = 'tgl'.$a6['tgl'];
$ac6 = mysqli_query($conn, "SELECT sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$pusum." and 
							status='Aktual' and detail='UNIT OPERASI' and ket='DT' THEN $act6 ELSE NULL END) AS akt6														
									FROM db_trs_harian ");
while ($nb6 = mysqli_fetch_array($ac6)){ $bd6 = $pop2-$nb6['akt6']; if($bd6>0){ echo round(((($pop2-$nb6['akt6'])/$pop2)*100),2).','; } } } //number_format(($bd6/$pop2)*100,2)
	?>],
	backgroundColor: "rgba(0, 0, 255,0.1)",
	borderColor: "rgba(89, 105, 255,1)",
	pointRadius: 4, borderWidth: 5 },
		  ] },

options: {
responsive: true,	
tooltips: {mode: 'index',intersect: false, 
callbacks: {label: function(tooltipItem, data) {return currency(tooltipItem.yLabel,',');}} },
hover: {mode: 'nearest',intersect: false},
legend: {display: true, position: "top",
} }				
		
		 }); }			
//----------------------------------------------------------			 
</script> 
<script type="text/javascript">
//---------------------------------------------------
$(document).ready(function () {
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