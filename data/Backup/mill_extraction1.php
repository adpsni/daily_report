<?php include 'index.php'; include 'footer.php'; include 'fungsi.php';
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
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='MILL')  ");	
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
if($bln1=='1'){ $bbi = 'b1';
}elseif($bln1=='2'){ $bbi = 'b2';
}elseif($bln1=='3'){ $bbi = 'b3';
}elseif($bln1=='4'){ $bbi = 'b4';
}elseif($bln1=='5'){ $bbi = 'b5';
}elseif($bln1=='6'){ $bbi = 'b6';
}elseif($bln1=='7'){ $bbi = 'b7';
}elseif($bln1=='8'){ $bbi = 'b8';
}elseif($bln1=='9'){ $bbi = 'b9';
}elseif($bln1=='10'){ $bbi = 'b10';
}elseif($bln1=='11'){ $bbi = 'b11';
}elseif($bln1=='12'){ $bbi = 'b12';} 

$bl = 'b'.$bln2;
$v1 = mysqli_query($conn, "SELECT sum($bl) as abl FROM db_mill_bln where tahun='$thn1' and mill='$pu' and ket='Aktual' and detail='OER %' ");
while ($hp1 = mysqli_fetch_array($v1)){$abl_int = $hp1['abl']; }
$v2 = mysqli_query($conn, "SELECT sum(total) as abi FROM db_mill where tahun='$thn1' AND periode='$bln1' and mill='$pu' and ket='Aktual' and detail='OER %' ");
while ($hp2 = mysqli_fetch_array($v2)){$abi_int = $hp2['abi']; }
if($abl_int==0 or $abi_int==0){$var_int=0;}else{$var_int = round((($abi_int-$abl_int)/$abl_int)*100,2);}

$v3 = mysqli_query($conn, "SELECT sum($bl) as abl FROM db_mill_bln where tahun='$thn1' and mill='$pu' and ket='Aktual' and detail='KER %' ");
while ($hp3 = mysqli_fetch_array($v3)){$abl_ext = $hp3['abl']; }
$v4 = mysqli_query($conn, "SELECT sum(total) as abi FROM db_mill where tahun='$thn1' AND periode='$bln1' and mill='$pu' and ket='Aktual' and detail='KER %' ");
while ($hp4 = mysqli_fetch_array($v4)){$abi_ext = $hp4['abi']; }
if($abl_ext==0 or $abi_ext==0){$var_ext=0;}else{$var_ext = round((($abi_ext-$abl_ext)/$abl_ext)*100,2);}

$v5 = mysqli_query($conn, "SELECT sum($bl) as abl FROM db_mill_bln where tahun='$thn1' and mill='$pu' and ket='Aktual' and detail='FFA %' ");
while ($hp5 = mysqli_fetch_array($v5)){$abl_rst = $hp5['abl']; }
$v6 = mysqli_query($conn, "SELECT sum($ptg1) as abi FROM db_lain2 where tahun='$thn1' AND periode='$bln1' and mill='$pu' and ket='Aktual' and detail='CPO SDHI FFA' ");
while ($hp6 = mysqli_fetch_array($v6)){$abi_rst = $hp6['abi']; }
if($abl_rst==0 or $abi_rst==0){$var_rst=0;}else{$var_rst = round((($abi_rst-$abl_rst)/$abl_rst)*100,2);}
?>
<main id="main" class="main">
<div class="pagetitle">
<h1>MILL EXTRACTION DASHBOARD</h1>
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
			<?php $q2 = mysqli_query($conn,"select * from db_region where em='BGA' or em='REGION' or em='MILL' ");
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
<script>
var $table = $('.table');
var $fixedColumn = $table.clone().insertBefore($table).addClass('fixed-column');

$fixedColumn.find('th:not(:first-child),td:not(:first-child)').remove();

$fixedColumn.find('tr').each(function (i, elem) {
    $(this).height($table.find('tr:eq(' + i + ')').height());
});
</script>
                 
<section class="section">
<div class="row">

<div class="col-lg-4">
<div class="card">
<div class="card-body">
<h5 class="card-title"><strong>OER (%)</strong></h5>                   
                        Akt BL :<span style="margin-left:10px"><?php echo round($abl_int,2) ?> %</span>
                        <strong>|</strong> Akt Bi :<span style="margin-left:10px"><?php echo round($abi_int,2) ?> %</span>
                        <strong>|</strong> Var :<span style="margin-left:5px;color:<?php if($var_int>0){echo '#0F0';}else{echo '#F00';} ?>">
                        <?php if($var_int>0){echo '▲';}elseif($var_int<0){echo '▼';} ?> </span>
						<span style="color:<?php if($var_int>0){echo '#00F';}else{echo '#F00';} ?>"><?php echo number_format($var_int,2) ?></span>                
                                <canvas id="oer"></canvas>                                                                                     
<div class="table-responsiveX">        
<table id="example" class="element table-bordered" width="100%">
<thead class="bg-primary">
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">sdBi<br><?php echo $thn2 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="4">BULAN INI</th>
<th style="vertical-align:middle;text-align:center" colspan="2">TOTAL<br><?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" rowspan="2">GRW<br><?php echo $thn2 ?><br>sdBi %</th>
<th style="vertical-align:middle;text-align:center" colspan="2">ACH (%)</th>
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center">HL</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Var</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
</tr>
</thead>
<tbody>
<?php $no =0;//------------------------------------- OER								
if($pu=='BGA'){	$rg = mysqli_query($conn, "SELECT * FROM db_region where em='BGA' or em='MILL' order by reg,rank ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
	$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='MILL') order by data_order,kelompok  ");	}elseif(substr($pu,0,3)=='REG'){
	$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or (rank='MILL' and reg='$pu') order by data_order,kelompok  ");	
}elseif(substr($pu,0,4)=='Area'){$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (kelompok='$pu' and em='MILL') ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
	$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");	}	
while ($tp = mysqli_fetch_array($rg)){ $region = $tp['nama_region']; $no++;
$vcp1 = mysqli_query($conn, "SELECT * FROM db_mill where tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO' ");
$vto1 = mysqli_query($conn, "SELECT * FROM db_mill where tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='TBS OLAH' ");
if(mysqli_num_rows($vcp1)==0 or mysqli_num_rows($vto1)==0){$hi=0;$hl=0;}else{  
while ($hcp1 = mysqli_fetch_array($vcp1)){$cphi = $hcp1[$ptg1]; $cphl = $hcp1[$ptg2]; }
while ($hto1 = mysqli_fetch_array($vto1)){$tohi = $hto1[$ptg1]; $tohl = $hto1[$ptg2]; }
if($cphi == 0 or $tohi == 0){ $hi = 0; }else{ $hi = round(($cphi/$tohi)*100,2); }
if($cphl == 0 or $tohl == 0){ $hl = 0; }else{ $hl = round(($cphl/$tohl)*100,2); } }

$vcp2 = mysqli_query($conn, "SELECT sum($sbl) as cpotlsdbi FROM db_mill_bln where tahun='$thn2' and mill='$region' and ket='Aktual' and detail='CPO' ");
$vto2 = mysqli_query($conn, "SELECT sum($sbl) as tbotlsdbi FROM db_mill_bln where tahun='$thn2' and mill='$region' and ket='Aktual' and detail='TBS OLAH' ");
$vcp3 = mysqli_query($conn, "SELECT sum($tsdhi) as cpotisdhi FROM db_mill where tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO' ");
$vto3 = mysqli_query($conn, "SELECT sum($tsdhi) as tbotisdhi FROM db_mill where tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='TBS OLAH' ");
$vcp0 = mysqli_query($conn, "SELECT sum($tsdhi) as bcpotisdhi FROM db_mill where tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Budget' and detail='CPO' ");
$vto0 = mysqli_query($conn, "SELECT sum($tsdhi) as btbotisdhi FROM db_mill where tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Budget' and detail='TBS OLAH' ");
if(mysqli_num_rows($vcp2)==0){ $cptlsdbi=0; }else{while ($hcp2 = mysqli_fetch_array($vcp2)){$cptlsdbi = $hcp2['cpotlsdbi']; } }
if(mysqli_num_rows($vto2)==0){ $totlsdbi=0; }else{while ($hto2 = mysqli_fetch_array($vto2)){$totlsdbi = $hto2['tbotlsdbi']; } }
if(mysqli_num_rows($vcp3)==0){ $cptisdhi=0; }else{while ($hcp3 = mysqli_fetch_array($vcp3)){$cptisdhi = $hcp3['cpotisdhi']; } }
if(mysqli_num_rows($vto3)==0){ $totisdhi=0; }else{while ($hto3 = mysqli_fetch_array($vto3)){$totisdhi = $hto3['tbotisdhi']; } }
if(mysqli_num_rows($vcp0)==0){ $bcptisdhi=0; }else{while ($hcp0 = mysqli_fetch_array($vcp0)){$bcptisdhi = $hcp0['bcpotisdhi']; } }
if(mysqli_num_rows($vto0)==0){ $btotisdhi=0; }else{while ($hto0 = mysqli_fetch_array($vto0)){$btotisdhi = $hto0['btbotisdhi']; } }
if($cptlsdbi == 0 or $totlsdbi == 0){ $atlsdbi = 0; }else{ $atlsdbi = ($cptlsdbi/$totlsdbi)*100; }
if($cptisdhi == 0 or $totisdhi == 0){ $atisdhi = 0; }else{ $atisdhi = ($cptisdhi/$totisdhi)*100; }
if($bcptisdhi == 0 or $btotisdhi == 0){ $btisdhi = 0; }else{ $btisdhi = ($bcptisdhi/$btotisdhi)*100; }

$vcp5 = mysqli_query($conn, "SELECT total as cpotisdbl FROM db_mill where tahun='$thn1' and periode<='$bln2' and mill='$region' and ket='Aktual' and detail='CPO' ");
$vto5 = mysqli_query($conn, "SELECT total as tbotisdbl FROM db_mill where tahun='$thn1' and periode<='$bln2' and mill='$region' and ket='Aktual' and detail='TBS OLAH' ");
$vcp6 = mysqli_query($conn, "SELECT total as bcpotisdbl FROM db_mill where tahun='$thn1' and periode<='$bln2' and mill='$region' and ket='Budget' and detail='CPO' ");
$vto6 = mysqli_query($conn, "SELECT total as btbotisdbl FROM db_mill where tahun='$thn1' and periode<='$bln2' and mill='$region' and ket='Budget' and detail='TBS OLAH' ");
if(mysqli_num_rows($vcp5)==0){ $cpotisdbl=0; }else{while ($hcp5 = mysqli_fetch_array($vcp5)){$cpotisdbl = $hcp5['cpotisdbl']; } }
if(mysqli_num_rows($vto5)==0){ $tbotisdbl=0; }else{while ($hto5 = mysqli_fetch_array($vto5)){$tbotisdbl = $hto5['tbotisdbl']; } }
if(mysqli_num_rows($vcp6)==0){ $bcpotisdbl=0; }else{while ($hto6 = mysqli_fetch_array($vcp6)){$bcpotisdbl = $hto6['bcpotisdbl']; } }
if(mysqli_num_rows($vto6)==0){ $btbotisdbl=0; }else{while ($hto6 = mysqli_fetch_array($vto6)){$btbotisdbl = $hto6['btbotisdbl']; } }
if($cpotisdbl == 0 or $tbotisdbl == 0){ $atisdbl = 0; }else{ $atisdbl = ($cpotisdbl/$tbotisdbl)*100; }
if($bcpotisdbl == 0 or $btbotisdbl == 0){ $btisdbl = 0; }else{ $btisdbl = ($bcpotisdbl/$btbotisdbl)*100; }
if(($cpotisdbl+$cptisdhi)==0 or ($tbotisdbl+$totisdhi)==0){$atisdbi = 0;}else{$atisdbi = (($cpotisdbl+$cptisdhi)/($tbotisdbl+$totisdhi))*100; }
if(($bcpotisdbl+$bcptisdhi)==0 or ($btbotisdbl+$btotisdhi)==0){$btisdbi = 0;}else{$btisdbi = (($bcpotisdbl+$bcptisdhi)/($btbotisdbl+$btotisdhi))*100; }

if($hi <> '' and $hl <> ''){$hivshl = round($hi-$hl,2);}else{$hivshl = 0;}
if($hivshl<0){$fn = '#FFF'; $wn = '#F00';}elseif($hivshl>0.0001){ $fn = '#000'; $wn = '#0F0';}elseif($hivshl==0){ $fn = '#FFF'; $wn = '';} 
if($atisdbi == 0 or $atlsdbi == 0){ $persentl = 0; }else{ $persentl = ($atisdbi/$atlsdbi)*100; }
if($persentl>0 and $persentl<=90 ){//merah
	$fp1 = '#FFF'; $wp1 = '#F00';}
elseif($persentl>90 and $persentl<=100 ){//kuning
$fp1 = '#000'; $wp1 = '#FF0';}	
elseif($persentl>100){ $fp1 = '#000'; $wp1 = '#0F0';}else{ $fp1 = '#FFF'; $wp1 = '';}	
if($atisdhi == 0 or $btisdbi == 0){ $persensdhi = 0; }else{ $persensdhi = ($atisdhi/$btisdbi)*100; }
if($persensdhi>0 and $persensdhi<=90 ){//merah
	$fp2 = '#FFF'; $wp2 = '#F00';}
elseif($persensdhi>90 and $persensdhi<=100 ){//kuning
$fp2 = '#000'; $wp2 = '#FF0';}	
elseif($persensdhi>100){ $fp2 = '#000'; $wp2 = '#0F0';}else{ $fp2 = '#FFF'; $wp2 = '';}
if($atisdbi == 0 or $btisdbi == 0){ $persensdbi = 0; }else{ $persensdbi = ($atisdbi/$btisdbi)*100; }
if($persensdbi>0 and $persensdbi<=90 ){//merah
	$fp3 = '#FFF'; $wp3 = '#F00';}
elseif($persensdbi>90 and $persensdbi<=100 ){//kuning
$fp3 = '#000'; $wp3 = '#FF0';}	
elseif($persensdbi>100){ $fp3 = '#000'; $wp3 = '#0F0';}else{ $fp3 = '#FFF'; $wp3 = '';}
if($no==1){$bb = '#96CBCB'; $tebal = '';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = '';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = '';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = '';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = '';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = '';}else{$bb = '#FFF'; $tebal = '';}
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td style="fvertical-align:middle;text-align:center;width:150;background-color:<?php echo $bb ?>"><?php echo str_replace("rea ","R",uk($tp['nama_region'])); ?></td> 
<td style="vertical-align:middle;text-align:right;width:30;color:<?php if($atlsdbi>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($atlsdbi==0){echo '';}else{echo number_format($atlsdbi,2);} ?></td> 
<td style="vertical-align:middle;text-align:right;width:30;color:<?php if($hl>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($hl==0){echo '';}else{echo number_format($hl,2);} ?></td> 
<td style="vertical-align:middle;text-align:right;width:30;color:<?php if($hi>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($hi==0){echo '';}else{echo number_format($hi,2);} ?></td>
<td style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:<?php if($hivshl>0){echo '#0F0';}else{echo '#F00';} ?>">
<?php if($hivshl>0){ echo '▲';}elseif($hivshl<0){ echo '▼';}else{echo '';}	 ?></td>
<td style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>;background:<?php echo $wn ?>;color:<?php echo $fn ?>">
<?php if($hivshl==0){echo '';}else{echo number_format($hivshl,2);} ?></td>
<td style="vertical-align:middle;text-align:right;width:30;color:<?php if($atisdhi>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($atisdhi==0){echo '';}else{echo number_format($atisdhi,2);} ?></td>
<td style="vertical-align:middle;text-align:right;width:30;color:<?php if($atisdbi>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($atisdbi==0){echo '';}else{echo number_format($atisdbi,2);} ?></td>
<td style="vertical-align:middle;text-align:center;width:30;background-color:<?php echo $bb ?>;background:<?php echo $wp1 ?>;color:<?php echo $fp1 ?>">
<?php if($persentl==0){echo '';}else{echo round($persentl,0);} ?></td>
<td style="vertical-align:middle;text-align:center;width:30;background-color:<?php echo $bb ?>;background:<?php echo $wp2 ?>;color:<?php echo $fp2 ?>">
<?php if($persensdhi==0){echo '';}else{echo round($persensdhi,0);} ?></td>
<td style="vertical-align:middle;text-align:center;width:30;background-color:<?php echo $bb ?>;background:<?php echo $wp3 ?>;color:<?php echo $fp3 ?>">
<?php if($persensdbi==0){echo '';}else{echo round($persensdbi,0);}  ?></td>
 </tr>
 <?php } ?>
 </tbody>
</table>
</div>
</div></div></div>

<div class="col-lg-4">
<div class="card">
<div class="card-body">
<h5 class="card-title"><strong>KER (%)</strong></h5>
                        Akt BL :<span style="margin-left:10px"><?php echo round($abl_ext,2) ?> %</span>
                        <strong>|</strong> Akt Bi :<span style="margin-left:10px"><?php echo round($abi_ext,2) ?> % </span>
                        <strong>|</strong> Var :<span style="margin-left:5px;color:<?php if($var_ext>0){echo '#0F0';}else{echo '#F00';} ?>">
                        <?php if($var_ext>0){echo '▲';}elseif($var_ext<0){echo '▼';} ?> </span>
						<span style="color:<?php if($var_ext>0){echo '#00F';}else{echo '#F00';} ?>"><?php echo number_format($var_ext,2) ?></span>                      
                                <canvas id="ker"></canvas>
<div class="table-responsiveX">        
<table id="example" class="element table-bordered" width="100%">  
<thead class="bg-primary">
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">sdBi<br><?php echo $thn2 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="4">BULAN INI</th>
<th style="vertical-align:middle;text-align:center" colspan="2">TOTAL<br><?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" rowspan="2">GRW<br><?php echo $thn2 ?><br>sdBi %</th>
<th style="vertical-align:middle;text-align:center" colspan="2">ACH (%)</th>
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center">HL</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Var</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
</tr>
</thead>
<tbody>
<?php $no=0;//------------------------------------- KER								
if($pu=='BGA'){	$Brg = mysqli_query($conn, "SELECT * FROM db_region where em='BGA' or em='MILL' order by reg,rank  ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
	$Brg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='MILL') order by data_order,kelompok  ");	}elseif(substr($pu,0,3)=='REG'){
	$Brg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or (rank='MILL' and reg='$pu') order by data_order,kelompok  ");	
}elseif(substr($pu,0,4)=='Area'){$Brg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (kelompok='$pu' and em='MILL') ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
	$Brg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");	}	
while ($Btp = mysqli_fetch_array($Brg)){ $Bregion = $Btp['nama_region']; $no++;
$vcp1 = mysqli_query($conn, "SELECT * FROM db_mill where tahun='$thn1' and periode='$bln1' and mill='$Bregion' and ket='Aktual' and detail='KERNEL' ");
$vto1 = mysqli_query($conn, "SELECT * FROM db_mill where tahun='$thn1' and periode='$bln1' and mill='$Bregion' and ket='Aktual' and detail='TBS OLAH' ");
if(mysqli_num_rows($vcp1)==0){ $Bcphi=0; $Bcphl=0;}else{while ($hcp1 = mysqli_fetch_array($vcp1)){$Bcphi = $hcp1[$ptg1]; $Bcphl = $hcp1[$ptg2]; } }
if(mysqli_num_rows($vto1)==0){ $Btohi=0; $hto1=0;}else{while ($hto1 = mysqli_fetch_array($vto1)){$Btohi = $hto1[$ptg1]; $Btohl = $hto1[$ptg2]; } }
if($Bcphi == 0 or $Btohi == 0){ $Bhi = 0; }else{ $Bhi = ($Bcphi/$Btohi)*100; }
if($Bcphl == 0 or $Btohl == 0){ $Bhl = 0; }else{ $Bhl = ($Bcphl/$Btohl)*100; }

$vcp2 = mysqli_query($conn, "SELECT sum($sbl) as cpotlsdbi FROM db_mill_bln where tahun='$thn2' and mill='$Bregion' and ket='Aktual' and detail='KERNEL' ");
$vto2 = mysqli_query($conn, "SELECT sum($sbl) as tbotlsdbi FROM db_mill_bln where tahun='$thn2' and mill='$Bregion' and ket='Aktual' and detail='TBS OLAH' ");
$vcp3 = mysqli_query($conn, "SELECT sum($tsdhi) as cpotisdhi FROM db_mill where tahun='$thn1' and periode='$bln1' and mill='$Bregion' and ket='Aktual' and detail='KERNEL' ");
$vto3 = mysqli_query($conn, "SELECT sum($tsdhi) as tbotisdhi FROM db_mill where tahun='$thn1' and periode='$bln1' and mill='$Bregion' and ket='Aktual' and detail='TBS OLAH' ");
$vcp0 = mysqli_query($conn, "SELECT sum($tsdhi) as bcpotisdhi FROM db_mill where tahun='$thn1' and periode='$bln1' and mill='$Bregion' and ket='Budget' and detail='KERNEL' ");
$vto0 = mysqli_query($conn, "SELECT sum($tsdhi) as btbotisdhi FROM db_mill where tahun='$thn1' and periode='$bln1' and mill='$Bregion' and ket='Budget' and detail='TBS OLAH' ");
if(mysqli_num_rows($vcp2)==0){ $Bcptlsdbi=0; }else{while ($hcp2 = mysqli_fetch_array($vcp2)){$Bcptlsdbi = $hcp2['cpotlsdbi']; } }
if(mysqli_num_rows($vto2)==0){ $Btotlsdbi=0; }else{while ($hto2 = mysqli_fetch_array($vto2)){$Btotlsdbi = $hto2['tbotlsdbi']; } }
if(mysqli_num_rows($vcp3)==0){ $Bcptisdhi=0; }else{while ($hcp3 = mysqli_fetch_array($vcp3)){$Bcptisdhi = $hcp3['cpotisdhi']; } }
if(mysqli_num_rows($vto3)==0){ $Btotisdhi=0; }else{while ($hto3 = mysqli_fetch_array($vto3)){$Btotisdhi = $hto3['tbotisdhi']; } }
if(mysqli_num_rows($vcp0)==0){ $Bbcptisdhi=0; }else{while ($hcp0 = mysqli_fetch_array($vcp0)){$Bbcptisdhi = $hcp0['bcpotisdhi']; } }
if(mysqli_num_rows($vto0)==0){ $Bbtotisdhi=0; }else{while ($hto0 = mysqli_fetch_array($vto0)){$Bbtotisdhi = $hto0['btbotisdhi']; } }
if($Bcptlsdbi == 0 or $Btotlsdbi == 0){ $Batlsdbi = 0; }else{ $Batlsdbi = ($Bcptlsdbi/$Btotlsdbi)*100; }
if($Bcptisdhi == 0 or $Btotisdhi == 0){ $Batisdhi = 0; }else{ $Batisdhi = ($Bcptisdhi/$Btotisdhi)*100; }
if($Bbcptisdhi == 0 or $Bbtotisdhi == 0){ $Bbtisdhi = 0; }else{ $Bbtisdhi = ($Bbcptisdhi/$Bbtotisdhi)*100; }

$vcp5 = mysqli_query($conn, "SELECT total as cpotisdbl FROM db_mill where tahun='$thn1' and periode<='$bln2' and mill='$Bregion' and ket='Aktual' and detail='KERNEL' ");
$vto5 = mysqli_query($conn, "SELECT total as tbotisdbl FROM db_mill where tahun='$thn1' and periode<='$bln2' and mill='$Bregion' and ket='Aktual' and detail='TBS OLAH' ");
$vcp6 = mysqli_query($conn, "SELECT total as bcpotisdbl FROM db_mill where tahun='$thn1' and periode<='$bln2' and mill='$Bregion' and ket='Budget' and detail='KERNEL' ");
$vto6 = mysqli_query($conn, "SELECT total as btbotisdbl FROM db_mill where tahun='$thn1' and periode<='$bln2' and mill='$Bregion' and ket='Budget' and detail='TBS OLAH' ");
if(mysqli_num_rows($vcp5)==0){ $Bcpotisdbl=0; }else{while ($hcp5 = mysqli_fetch_array($vcp5)){$Bcpotisdbl = $hcp5['cpotisdbl']; } }
if(mysqli_num_rows($vto5)==0){ $Btbotisdbl=0; }else{while ($hto5 = mysqli_fetch_array($vto5)){$Btbotisdbl = $hto5['tbotisdbl']; } }
if(mysqli_num_rows($vcp6)==0){ $Bbcpotisdbl=0; }else{while ($hto6 = mysqli_fetch_array($vcp6)){$Bbcpotisdbl = $hto6['bcpotisdbl']; } }
if(mysqli_num_rows($vto6)==0){ $Bbtbotisdbl=0; }else{while ($hto6 = mysqli_fetch_array($vto6)){$Bbtbotisdbl = $hto6['btbotisdbl']; } }

if($Bcpotisdbl == 0 or $Btbotisdbl == 0){ $Batisdbl = 0; }else{ $Batisdbl = round(($Bcpotisdbl/$Btbotisdbl)*100,2); }
if($Bbcpotisdbl == 0 or $Bbtbotisdbl == 0){ $Bbtisdbl = 0; }else{ $Bbtisdbl = round(($Bbcpotisdbl/$Bbtbotisdbl)*100,2); }
if(($Bcpotisdbl+$Bcptisdhi)==0 or ($Btbotisdbl+$Btotisdhi)==0){$Batisdbi = 0;}else{$Batisdbi = round((($Bcpotisdbl+$Bcptisdhi)/($Btbotisdbl+$Btotisdhi))*100,2); }
if(($Bbcpotisdbl+$Bbcptisdhi)==0 or ($Bbtbotisdbl+$Bbtotisdhi)==0){$Bbtisdbi = 0;}else{$Bbtisdbi = round((($Bbcpotisdbl+$Bbcptisdhi)/($Bbtbotisdbl+$Bbtotisdhi))*100,2); }

if($Bhi <> '' and $Bhl <> ''){$Bhivshl = round($Bhi-$Bhl,2);}else{$Bhivshl = 0;}
if($Bhivshl<0){$Bfn = '#FFF'; $Bwn = '#F00';}elseif($Bhivshl>0.0001){ $Bfn = '#000'; $Bwn = '#0F0';}elseif($Bhivshl==0){ $Bfn = '#FFF'; $Bwn = '';} 
if($Batisdbi == 0 or $Batlsdbi == 0){ $Bpersentl = 0; }else{ $Bpersentl = ($Batisdbi/$Batlsdbi)*100; }
if($Bpersentl>0 and $Bpersentl<=90 ){//merah
	$Bfp1 = '#FFF'; $Bwp1 = '#F00';}
elseif($Bpersentl>90 and $Bpersentl<=100 ){//kuning
$Bfp1 = '#000'; $Bwp1 = '#FF0';}	
elseif($Bpersentl>100){$Bfp1 = '#000'; $Bwp1 = '#0F0';}else{$Bfp1 = '#FFF'; $Bwp1 = '';}	
if($Batisdhi == 0 or $Bbtisdhi == 0){ $Bpersensdhi = 0; }else{ $Bpersensdhi = ($Batisdhi/$Bbtisdhi)*100; }
if($Bpersensdhi>0 and $Bpersensdhi<=90 ){//merah
	$Bfp2 = '#FFF'; $Bwp2 = '#F00';}
elseif($Bpersensdhi>90 and $Bpersensdhi<=100 ){//kuning
$Bfp2 = '#000'; $Bwp2 = '#FF0';}	
elseif($Bpersensdhi>100){ $Bfp2 = '#000'; $Bwp2 = '#0F0';}else{ $Bfp2 = '#FFF'; $Bwp2 = '';}
if($Batisdbi == 0 or $Bbtisdbi == 0){ $Bpersensdbi = 0; }else{ $Bpersensdbi = ($Batisdbi/$Bbtisdbi)*100; }
if($Bpersensdbi>0 and $Bpersensdbi<=90 ){//merah
	$Bfp3 = '#FFF'; $Bwp3 = '#F00';}
elseif($Bpersensdbi>90 and $Bpersensdbi<=100 ){//kuning
$Bfp3 = '#000'; $Bwp3 = '#FF0';}	
elseif($Bpersensdbi>100){ $Bfp3 = '#000'; $Bwp3 = '#0F0';}else{ $Bfp3 = '#FFF'; $Bwp3 = '';}
if($no==1){$bb = '#96CBCB'; $tebal = '';}
elseif($pu=='BGA' and ($Bregion=='KALTENG' or $Bregion=='KALBAR' or $Bregion=='RIAU') ){$bb = '#CFF'; $tebal = '';}
elseif(substr($Bregion,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = '';}
elseif(substr($Bregion,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = '';}
elseif(substr($Bregion,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = '';}
elseif(substr($Bregion,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = '';}else{$bb = '#FFF'; $tebal = '';}
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center;width:10;background-color:<?php echo $bb ?>"><?php echo str_replace("rea ","R",uk($Btp['nama_region'])); ?></td> 
<td style="vertical-align:middle;text-align:right;width:60;color:<?php if($Batlsdbi>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($Batlsdbi==0){echo '';}else{echo number_format($Batlsdbi,2);} ?></td> 
<td style="vertical-align:middle;text-align:right;width:60;color:<?php if($Bhl>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($Bhl==0){echo '';}else{echo number_format($Bhl,2);} ?></td> 
<td style="vertical-align:middle;text-align:right;width:60;color:<?php if($Bhi>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($Bhi==0){echo '';}else{echo number_format($Bhi,2);} ?></td>
<td style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:<?php if($Bhivshl>0){echo '#0F0';}else{echo '#F00';} ?>">
<?php if($Bhivshl>0){ echo '▲';}elseif($Bhivshl<0){ echo '▼';}else{echo '';}	 ?></td>
<td style="vertical-align:middle;text-align:right;width:60;background-color:<?php echo $bb ?>;background:<?php echo $Bwn ?>;color:<?php echo $Bfn ?>">
<?php if($Bhivshl==0){echo '';}else{echo number_format($Bhivshl,2);} ?></td>
<td style="vertical-align:middle;text-align:right;width:60;color:<?php if($Batisdhi>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($Batisdhi==0){echo '';}else{echo number_format($Batisdhi,2);} ?></td>
<td style="vertical-align:middle;text-align:right;width:60;color:<?php if($Batisdbi>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($Batisdbi==0){echo '';}else{echo number_format($Batisdbi,2);} ?></td>
<td style="vertical-align:middle;text-align:center;width:30;background-color:<?php echo $bb ?>;background:<?php echo $Bwp1 ?>;color:<?php echo $Bfp1 ?>">
<?php if($Bpersentl==0){echo '';}else{echo round($Bpersentl,0);} ?></td>
<td style="vertical-align:middle;text-align:center;width:30;background-color:<?php echo $bb ?>;background:<?php echo $Bwp2 ?>;color:<?php echo $Bfp2 ?>">
<?php if($Bpersensdhi==0){echo '';}else{echo round($Bpersensdhi,0);} ?></td>
<td style="vertical-align:middle;text-align:center;width:30;background-color:<?php echo $bb ?>;background:<?php echo $Bwp3 ?>;color:<?php echo $Bfp3 ?>">
<?php if($Bpersensdbi==0){echo '';}else{echo round($Bpersensdbi,0);}  ?></td>
 </tr>
 <?php } ?>
 </tbody>
</table>     
</div>                           
</div></div></div>

<div class="col-lg-4">
<div class="card">
<div class="card-body">
<h5 class="card-title"><strong>OIL LOSESS (%)</strong></h5>
                        Akt BL :<span style="margin-left:10px"><?php echo round($abl_rst,2) ?> %</span>
                        <strong>|</strong> Akt Bi :<span style="margin-left:10px"><?php echo round($abi_rst,2) ?> % </span>
                        <strong>|</strong> Var :<span style="margin-left:5px;color:<?php if($var_rst<0){echo '#0F0';}else{echo '#F00';} ?>">
                        <?php if($var_rst>0){echo '▲';}elseif($var_rst<0){echo '▼';} ?> </span>
						<span style="color:<?php if($var_rst<0){echo '#00F';}else{echo '#F00';} ?>"><?php echo number_format($var_rst,2) ?></span>                       
                                <canvas id="oil"></canvas>
<div class="table-responsiveX">        
<table id="example" class="element table-bordered" width="100%">   
<thead class="bg-primary">
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">sdBi<br><?php echo $thn2 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="4">BULAN INI</th>
<th style="vertical-align:middle;text-align:center" colspan="2">TOTAL<br><?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" rowspan="2">GRW<br><?php echo $thn2 ?><br>sdBi %</th>
<th style="vertical-align:middle;text-align:center" colspan="2">ACH (%)</th>
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center">HL</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Var</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
</tr>
</thead>
<tbody>
<?php $no=0;//------------------------------------- OIL LOSESS								
if($pu=='BGA'){	$Crg = mysqli_query($conn, "SELECT * FROM db_region where em='BGA' or em='MILL' order by reg,rank  ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
	$Crg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='MILL') order by data_order,kelompok  ");	}elseif(substr($pu,0,3)=='REG'){
	$Crg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or (rank='MILL' and reg='$pu') order by data_order,kelompok  ");	
}elseif(substr($pu,0,4)=='Area'){$Crg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (kelompok='$pu' and em='MILL') ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
	$Crg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");	}	
while ($Ctp = mysqli_fetch_array($Crg)){ $Cregion = $Ctp['nama_region']; $no++;
$Cvpt1 = mysqli_query($conn, "SELECT * FROM db_lain2 where tahun='$thn1' and periode='$bln1' and mill='$Cregion' and ket='Aktual' and detail='CPO OIL HI Total' ");
$Cvpt3 = mysqli_query($conn, "SELECT * FROM db_lain2 where tahun='$thn1' and periode='$bln1' and mill='$Cregion' and ket='Aktual' and detail='CPO OIL SDHI Total' ");
$Cvpt5 = mysqli_query($conn, "SELECT * FROM db_lain2 where tahun='$thn1' and periode='$bln1' and mill='$Cregion' and ket='Aktual' and detail='CPO OIL SDBI Total' ");
$Cvpt4 = mysqli_query($conn, "SELECT sum($bbi) as Cbtisdbi FROM db_mill_bln where tahun='$thn2' and mill='$Cregion' and ket='Aktual' and detail='CPO OIL SDBI Total' ");
if(mysqli_num_rows($Cvpt1)==0){$Chi=0;$Chl=0;}else{
while ($Chpt = mysqli_fetch_array($Cvpt1)){$Chi = $Chpt[$ptg1]; $Chl = $Chpt[$ptg2]; } }
if(mysqli_num_rows($Cvpt3)==0){$Catisdhi=0;}else{while ($Chpt3 = mysqli_fetch_array($Cvpt3)){$Catisdhi = $Chpt3[$ptg1]; } }
if(mysqli_num_rows($Cvpt4)==0){$Catlsdbi=0;}else{while ($Chpt4 = mysqli_fetch_array($Cvpt4)){$Catlsdbi = $Chpt4['Cbtisdbi']; } }
if(mysqli_num_rows($Cvpt5)==0){$Catisdbi=0;}else{while ($Chpt5 = mysqli_fetch_array($Cvpt5)){$Catisdbi = $Chpt5[$ptg1]; } }
$Cbtisdhi = 1.3;
$Cbtisdbi = 1.3;


if(($Chi-$Chl)>0){$Cfn = '#FFF'; $Cwn = '#F00';}
elseif(($Chi-$Chl)<0){ $Cfn = '#000'; $Cwn = '#0F0';}
elseif(($Chi-$Chl)==0){$Cfp3 = '#000'; $Cwp3 = '';	}
if($Catisdbi == 0 or $Catlsdbi == 0){ $Cpersentl = 0; }else{ $Cpersentl = ($Catisdbi/$Catlsdbi)*100; }
if($Cpersentl>0 and $Cpersentl<=90 ){//merah
	$Cfp1 = '#FFF'; $Cwp1 = '#F00';}
elseif($Bpersentl>90 and $Cpersentl<=100 ){//kuning
$Cfp1 = '#000'; $Cwp1 = '#FF0';}	
else{$Cfp1 = '#000'; $Cwp1 = '#0F0';}	
if($Catisdhi == 0 or $Cbtisdhi == 0){ $Cpersensdhi = 0; }else{ $Cpersensdhi = ($Catisdhi/$Cbtisdhi)*100; }
if($Cpersensdhi>0 and $Cpersensdhi<=90 ){//merah
	$Cfp2 = '#FFF'; $Cwp2 = '#F00';}
elseif($Cpersensdhi>90 and $Cpersensdhi<=100 ){//kuning
$Cfp2 = '#000'; $Cwp2 = '#FF0';}	
else{ $Cfp2 = '#000'; $Cwp2 = '#0F0';	}
if($Catisdbi == 0 or $Cbtisdbi == 0){ $Cpersensdbi = 0; }else{ $Cpersensdbi = ($Catisdbi/$Cbtisdbi)*100; }
if($Cpersensdbi>0 and $Cpersensdbi<=90 ){//merah
	$Cfp3 = '#FFF'; $Cwp3 = '#F00';}
elseif($Cpersensdbi>90 and $Cpersensdbi<=100 ){//kuning
$Cfp3 = '#000'; $Cwp3 = '#FF0';}	
else{ $Cfp3 = '#000'; $Cwp3 = '#0F0';	}
if($no==1){$bb = '#96CBCB'; $tebal = '';}
elseif($pu=='BGA' and ($Cregion=='KALTENG' or $Cregion=='KALBAR' or $Cregion=='RIAU') ){$bb = '#CFF'; $tebal = '';}
elseif(substr($Cregion,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = '';}
elseif(substr($Cregion,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = '';}
elseif(substr($Cregion,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = '';}
elseif(substr($Cregion,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = '';}else{$bb = '#FFF'; $tebal = '';}
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center;width:150;background-color:<?php echo $bb ?>"><?php echo str_replace("rea ","R",uk($Ctp['nama_region'])); ?></td> 
<td style="vertical-align:middle;text-align:right;width:60;color:<?php if($Catlsdbi>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($Catlsdbi==0){echo '';}else{echo number_format($Catlsdbi,2);} ?></td> 
<td style="vertical-align:middle;text-align:right;width:60;color:<?php if($Chl>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($Chl==0){echo '';}else{echo number_format($Chl,2);} ?></td> 
<td style="vertical-align:middle;text-align:right;width:60;color:<?php if($Chi>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($Chi==0){echo '';}else{echo number_format($Chi,2);} ?></td>
<td style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:<?php if(($Chi-$Chl)<0){echo '#0F0';}else{echo '#F00';} ?>">
<?php if(($Chi-$Chl)>0){ echo '▲';}elseif(($Chi-$Chl)<0){ echo '▼';}else{echo '';}	 ?></td>
<td style="vertical-align:middle;text-align:right;width:60;background-color:<?php echo $bb ?>;background:<?php echo $Cwn ?>;color:<?php echo $Cfn ?>">
<?php if($Chi-$Chl==0){echo '';}else{echo number_format($Chi-$Chl,2);} ?></td>
<td style="vertical-align:middle;text-align:right;width:60;color:<?php if($Catisdhi>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($Catisdhi==0){echo '';}else{echo number_format($Catisdhi,2);} ?></td>
<td style="vertical-align:middle;text-align:right;width:60;color:<?php if($Catisdbi>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($Catisdbi==0){echo '';}else{echo number_format($Catisdbi,2);} ?></td>
<td style="vertical-align:middle;text-align:center;width:40;background-color:<?php echo $bb ?>;background:<?php echo $Cwp1 ?>;color:<?php echo $Cfp1 ?>">
<?php if($Cpersentl==0){echo '';}else{echo round($Cpersentl,0);} ?></td>
<td style="vertical-align:middle;text-align:center;width:40;background-color:<?php echo $bb ?>;background:<?php echo $Cwp2 ?>;color:<?php echo $Cfp2 ?>">
<?php if($Cpersensdhi==0){echo '';}else{echo round($Cpersensdhi,0);} ?></td>
<td style="vertical-align:middle;text-align:center;width:40;background-color:<?php echo $bb ?>;background:<?php echo $Cwp3 ?>;color:<?php echo $Cfp3 ?>">
<?php if($Cpersensdbi==0){echo '';}else{echo round($Cpersensdbi,0);}  ?></td>
 </tr>
 <?php } ?>
 </tbody>
</table>  
</div>                              
</div></div></div>
</div></div></section>
<?php
 $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln2' and ket<>'M' and ket<>'L' ");	
while ($fr = mysqli_fetch_array($fr0)){$result1[] = $fr; }
for($ms = 1; $ms<=$w0;$ms++){	
$fr1 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' and ket<>'M' and ket<>'L'  ");	
while ($fr2 = mysqli_fetch_array($fr1)){$result2[] = $fr2;   } }
?>
<script>
if ($("#oer").length) {
var ctx = document.getElementById("oer").getContext("2d");
var myChart = new Chart(ctx, {
type: "line",
data: {
labels: [<?php 
	foreach($result1 as $a1){ $act1 = 'tgl'.$a1['tgl']; 
	$ac1 = mysqli_query($conn, "SELECT sum($act1) as act1 FROM db_mill WHERE tahun='$thn1' and periode='$bln2' and mill='$pu' and ket='Aktual' and detail='OER %' "); 
	while ($nb1 = mysqli_fetch_array($ac1)){ if($nb1['act1']>0){echo str_replace("tgl","",$act1).',';} } } 
	foreach($result2 as $a2){ $act2 = 'tgl'.$a2['tgl'];
	$ac2 = mysqli_query($conn, "SELECT sum($act2) as act2 FROM db_mill WHERE tahun='$thn1' and periode='$bln1' and mill='$pu' and ket='Aktual' and detail='OER %' ");	
	while ($nb2 = mysqli_fetch_array($ac2)){ if($nb2['act2']>0){echo str_replace("tgl","",$act2).',';} } }
?>],
datasets: [
{label: "Budget",
	data: [<?php 
	foreach($result1 as $a3){ $act3 = 'tgl'.$a3['tgl']; 
	$ac3 = mysqli_query($conn, "SELECT sum($act3) as act3 FROM db_mill WHERE tahun='$thn1' and periode='1' and mill='$pu' and ket='Budget' and detail='OER %' "); 
	while ($nb3 = mysqli_fetch_array($ac3)){ if($nb3['act3']>0){echo round($nb3['act3'],2).',';} } } 
	foreach($result2 as $a4){ $act4 = 'tgl'.$a4['tgl'];
	$ac4 = mysqli_query($conn, "SELECT sum($act4) as act4 FROM db_mill WHERE tahun='$thn1' and periode='1' and mill='$pu' and ket='Budget' and detail='OER %' ");	
	while ($nb4 = mysqli_fetch_array($ac4)){ if($nb4['act4']>0){echo round($nb4['act4'],2).',';} } }
	?>],
	backgroundColor: "rgba(255, 64, 123,0)",
	borderColor: "rgba(255, 64, 123,1)",
	pointRadius: 0, borderWidth: 6 },
{label: "Aktual",
	data: [<?php 
	foreach($result1 as $a5){ $act5 = 'tgl'.$a5['tgl']; 
	$ac5 = mysqli_query($conn, "SELECT sum($act5) as act5 FROM db_mill WHERE tahun='$thn1' and periode='$bln2' and mill='$pu' and ket='Aktual' and detail='OER %' "); 
	while ($nb5 = mysqli_fetch_array($ac5)){ if($nb5['act5']>0){echo round($nb5['act5'],2).',';} } } 
	foreach($result2 as $a6){ $act6 = 'tgl'.$a6['tgl']; 
	$ac6 = mysqli_query($conn, "SELECT sum($act6) as act6 FROM db_mill WHERE tahun='$thn1' and periode='$bln1' and mill='$pu' and ket='Aktual' and detail='OER %' "); 
	while ($nb6 = mysqli_fetch_array($ac6)){ if($nb6['act6']>0){echo round($nb6['act6'],2).',';} } }  
	?>],
	backgroundColor: "rgba(0, 0, 255,0.1)",
	borderColor: "rgba(89, 105, 255,1)",
	pointRadius: 4, borderWidth: 5 },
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
if ($("#ker").length) {
var ctx = document.getElementById("ker").getContext("2d");
var myChart = new Chart(ctx, {
type: "line",
data: {
labels: [<?php 
	foreach($result1 as $a1){ $act1 = 'tgl'.$a1['tgl']; 
	$ac1 = mysqli_query($conn, "SELECT sum($act1) as act1 FROM db_mill WHERE tahun='$thn1' and periode='$bln2' and mill='$pu' and ket='Aktual' and detail='KER %' "); 
	while ($nb1 = mysqli_fetch_array($ac1)){ if($nb1['act1']>0){echo str_replace("tgl","",$act1).',';} } } 
	foreach($result2 as $a2){ $act2 = 'tgl'.$a2['tgl'];
	$ac2 = mysqli_query($conn, "SELECT sum($act2) as act2 FROM db_mill WHERE tahun='$thn1' and periode='$bln1' and mill='$pu' and ket='Aktual' and detail='KER %' ");	
	while ($nb2 = mysqli_fetch_array($ac2)){ if($nb2['act2']>0){echo str_replace("tgl","",$act2).',';} } }
?>],
datasets: [
{label: "Budget",
	data: [<?php 
	foreach($result1 as $a3){ $act3 = 'tgl'.$a3['tgl']; 
	$ac3 = mysqli_query($conn, "SELECT sum($act3) as act3 FROM db_mill WHERE tahun='$thn1' and periode='1' and mill='$pu' and ket='Budget' and detail='KER %' "); 
	while ($nb3 = mysqli_fetch_array($ac3)){ if($nb3['act3']>0){echo round($nb3['act3'],2).',';} } } 
	foreach($result2 as $a4){ $act4 = 'tgl'.$a4['tgl'];
	$ac4 = mysqli_query($conn, "SELECT sum($act4) as act4 FROM db_mill WHERE tahun='$thn1' and periode='1' and mill='$pu' and ket='Budget' and detail='KER %' ");	
	while ($nb4 = mysqli_fetch_array($ac4)){ if($nb4['act4']>0){echo round($nb4['act4'],2).',';} } }
	?>],
	backgroundColor: "rgba(255, 64, 123,0)",
	borderColor: "rgba(255, 64, 123,1)",
	pointRadius: 0, borderWidth: 6 },
{label: "Aktual",
	data: [<?php 
	foreach($result1 as $a5){ $act5 = 'tgl'.$a5['tgl']; 
	$ac5 = mysqli_query($conn, "SELECT sum($act5) as act5 FROM db_mill WHERE tahun='$thn1' and periode='$bln2' and mill='$pu' and ket='Aktual' and detail='KER %' "); 
	while ($nb5 = mysqli_fetch_array($ac5)){ if($nb5['act5']>0){echo round($nb5['act5'],2).',';} } } 
	foreach($result2 as $a6){ $act6 = 'tgl'.$a6['tgl']; 
	$ac6 = mysqli_query($conn, "SELECT sum($act6) as act6 FROM db_mill WHERE tahun='$thn1' and periode='$bln1' and mill='$pu' and ket='Aktual' and detail='KER %' "); 
	while ($nb6 = mysqli_fetch_array($ac6)){ if($nb6['act6']>0){echo round($nb6['act6'],2).',';} } }  
	?>],
	backgroundColor: "rgba(0, 0, 255,0.1)",
	borderColor: "rgba(89, 105, 255,1)",
	pointRadius: 4, borderWidth: 5 },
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
if ($("#oil").length) {
var ctx = document.getElementById("oil").getContext("2d");
var myChart = new Chart(ctx, {
type: "line",
data: {
labels: [<?php 
	foreach($result1 as $a1){ $act1 = 'tgl'.$a1['tgl']; 
	$ac1 = mysqli_query($conn, "SELECT sum($act1) as act1 FROM db_lain2 WHERE tahun='$thn1' and periode='$bln2' and mill='$pu' and ket='Aktual' and detail='CPO OIL HI Total' "); 
	while ($nb1 = mysqli_fetch_array($ac1)){ if($nb1['act1']>0){echo str_replace("tgl","",$act1).',';} } } 
	foreach($result2 as $a2){ $act2 = 'tgl'.$a2['tgl'];
	$ac2 = mysqli_query($conn, "SELECT sum($act2) as act2 FROM db_lain2 WHERE tahun='$thn1' and periode='$bln1' and mill='$pu' and ket='Aktual' and detail='CPO OIL HI Total' ");	
	while ($nb2 = mysqli_fetch_array($ac2)){ if($nb2['act2']>0){echo str_replace("tgl","",$act2).',';} } }
?>],
datasets: [
{label: "Target",
	data: [<?php 
	foreach($result1 as $a3){ $act3 = 'tgl'.$a3['tgl']; 
	$ac3 = mysqli_query($conn, "SELECT sum($act3) as act3 FROM db_lain2 WHERE tahun='$thn1' and periode='$bln2' and mill='$pu' and ket='Aktual' and detail='CPO OIL HI Total' "); 
	while ($nb3 = mysqli_fetch_array($ac3)){ if($nb3['act3']>0){echo '1.3,';} } } 
	foreach($result2 as $a4){ $act4 = 'tgl'.$a4['tgl'];
	$ac4 = mysqli_query($conn, "SELECT sum($act4) as act4 FROM db_lain2 WHERE tahun='$thn1' and periode='$bln1' and mill='$pu' and ket='Aktual' and detail='CPO OIL HI Total' ");	
	while ($nb4 = mysqli_fetch_array($ac4)){ if($nb4['act4']>0){echo '1.3,';} } }
	?>],
	backgroundColor: "rgba(255, 64, 123,0)",
	borderColor: "rgba(255, 64, 123,1)",
	pointRadius: 0, borderWidth: 6 },
{label: "Aktual",
	data: [<?php 
	foreach($result1 as $a5){ $act5 = 'tgl'.$a5['tgl']; 
	$ac5 = mysqli_query($conn, "SELECT sum($act5) as act5 FROM db_lain2 WHERE tahun='$thn1' and periode='$bln2' and mill='$pu' and ket='Aktual' and detail='CPO OIL HI Total' "); 
	while ($nb5 = mysqli_fetch_array($ac5)){ if($nb5['act5']>0){echo round($nb5['act5'],2).',';} } } 
	foreach($result2 as $a6){ $act6 = 'tgl'.$a6['tgl']; 
	$ac6 = mysqli_query($conn, "SELECT sum($act6) as act6 FROM db_lain2 WHERE tahun='$thn1' and periode='$bln1' and mill='$pu' and ket='Aktual' and detail='CPO OIL HI Total' "); 
	while ($nb6 = mysqli_fetch_array($ac6)){ if($nb6['act6']>0){echo round($nb6['act6'],2).',';} } }  
	?>],
	backgroundColor: "rgba(0, 0, 255,0.1)",
	borderColor: "rgba(89, 105, 255,1)",
	pointRadius: 4, borderWidth: 5 },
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