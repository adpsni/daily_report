<?php  include 'index.php';  include 'fungsi.php'; //include 'footer.php'; include 'conn.php';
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
$thn1 = substr($pi,0,4); $thn2 = substr($pl,0,4);
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1);}else{$ptg1 = 'tgl'.$w0;}
if(substr($w1,0,1)==0){$ptg2 = 'tgl'.substr($w1,1);}else{$ptg2 = 'tgl'.$w1;}
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;}
$pta = str_replace("tgl","",$ptg1);
$bln2=$bln1-1;

$tsdhi = sdhi($w0);
?>
<main id="main" class="main">
<div class="pagetitle">
<h1>MILL | FFA</h1>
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
<th style="vertical-align:middle;text-align:center" rowspan="3">UNIT</th>
<th style="vertical-align:middle;text-align:center" colspan="9">CPO Produksi</th>
<th style="vertical-align:middle;text-align:center" colspan="9">PK Produksi</th>
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center" colspan="3">Hi</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Sd Hi</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Sd Bi</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Hi</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Sd Hi</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Sd Bi</th>
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center">FFA</th>
<th style="vertical-align:middle;text-align:center">Moist</th>
<th style="vertical-align:middle;text-align:center">Dirt</th>
<th style="vertical-align:middle;text-align:center">FFA</th>
<th style="vertical-align:middle;text-align:center">Moist</th>
<th style="vertical-align:middle;text-align:center">Dirt</th>
<th style="vertical-align:middle;text-align:center">FFA</th>
<th style="vertical-align:middle;text-align:center">Moist</th>
<th style="vertical-align:middle;text-align:center">Dirt</th>
<th style="vertical-align:middle;text-align:center">FFA</th>
<th style="vertical-align:middle;text-align:center">Moist</th>
<th style="vertical-align:middle;text-align:center">Dirt</th>
<th style="vertical-align:middle;text-align:center">FFA</th>
<th style="vertical-align:middle;text-align:center">Moist</th>
<th style="vertical-align:middle;text-align:center">Dirt</th>
<th style="vertical-align:middle;text-align:center">FFA</th>
<th style="vertical-align:middle;text-align:center">Moist</th>
<th style="vertical-align:middle;text-align:center">Dirt</th>
</tr>
</thead>
<tbody>
<?php	$no=0;							
if($pu=='BGA'){	$rg = mysqli_query($conn, "SELECT * FROM db_region where em='BGA' or em='MILL' order by reg,rank ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
	$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='MILL') order by data_order,kelompok  ");	}elseif(substr($pu,0,3)=='REG'){
	$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or (rank='MILL' and reg='$pu') order by data_order,kelompok  ");	
}elseif(substr($pu,0,4)=='Area'){$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (kelompok='$pu' and em='MILL') ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
	$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");	}
while ($tp = mysqli_fetch_array($rg)){ $region = $tp['nama_region']; $no++;

$vpt7 = mysqli_query($conn, "SELECT SUM(CASE WHEN periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO HI FFA' THEN $ptg1 ELSE NULL END) AS CFF1, 
									SUM(CASE WHEN periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO HI MOIST' THEN $ptg1 ELSE NULL END) AS CMO1,
									SUM(CASE WHEN periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO HI DIRT' THEN $ptg1 ELSE NULL END) AS CDI1,
									SUM(CASE WHEN periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO SDHI FFA' THEN $ptg1 ELSE NULL END) AS CFF2,
									SUM(CASE WHEN periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO SDHI MOIST' THEN $ptg1 ELSE NULL END) AS CMO2,
									SUM(CASE WHEN periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO SDHI DIRT' THEN $ptg1 ELSE NULL END) AS CDI2,
									SUM(CASE WHEN periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO SDBI FFA' THEN $ptg1 ELSE NULL END) AS CFF3,
									SUM(CASE WHEN periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO SDBI MOIST' THEN $ptg1 ELSE NULL END) AS CMO3,
									SUM(CASE WHEN periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO SDBI DIRT' THEN $ptg1 ELSE NULL END) AS CDI3,	
									SUM(CASE WHEN periode='$bln1' and mill='$region' and ket='Aktual' and detail='KER HI FFA' THEN $ptg1 ELSE NULL END) AS KFF1, 
									SUM(CASE WHEN periode='$bln1' and mill='$region' and ket='Aktual' and detail='KER HI MOIST' THEN $ptg1 ELSE NULL END) AS KMO1,
									SUM(CASE WHEN periode='$bln1' and mill='$region' and ket='Aktual' and detail='KER HI DIRT' THEN $ptg1 ELSE NULL END) AS KDI1,
									SUM(CASE WHEN periode='$bln1' and mill='$region' and ket='Aktual' and detail='KER SDHI FFA' THEN $ptg1 ELSE NULL END) AS KFF2,
									SUM(CASE WHEN periode='$bln1' and mill='$region' and ket='Aktual' and detail='KER SDHI MOIST' THEN $ptg1 ELSE NULL END) AS KMO2,
									SUM(CASE WHEN periode='$bln1' and mill='$region' and ket='Aktual' and detail='KER SDHI DIRT' THEN $ptg1 ELSE NULL END) AS KDI2,
									SUM(CASE WHEN periode='$bln1' and mill='$region' and ket='Aktual' and detail='KER SDBI FFA' THEN $ptg1 ELSE NULL END) AS KFF3,
									SUM(CASE WHEN periode='$bln1' and mill='$region' and ket='Aktual' and detail='KER SDBI MOIST' THEN $ptg1 ELSE NULL END) AS KMO3,
									SUM(CASE WHEN periode='$bln1' and mill='$region' and ket='Aktual' and detail='KER SDBI DIRT' THEN $ptg1 ELSE NULL END) AS KDI3																	
									FROM db_lain2 ");
while ($hpt7 = mysqli_fetch_array($vpt7)){
	$CFF1 = $hpt7['CFF1']; $CFF2 = $hpt7['CFF2']; $CFF3 = $hpt7['CFF3']; 
	$CMO1 = $hpt7['CMO1']; $CMO2 = $hpt7['CMO2']; $CMO3 = $hpt7['CMO3']; 
	$CDI1 = $hpt7['CDI1']; $CDI2 = $hpt7['CDI2']; $CDI3 = $hpt7['CDI3']; 
	$KFF1 = $hpt7['KFF1']; $KFF2 = $hpt7['KFF2']; $KFF3 = $hpt7['KFF3']; 
	$KMO1 = $hpt7['KMO1']; $KMO2 = $hpt7['KMO2']; $KMO3 = $hpt7['KMO3']; 
	$KDI1 = $hpt7['KDI1']; $KDI2 = $hpt7['KDI2']; $KDI3 = $hpt7['KDI3']; 	}

if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center;width:150;background-color:<?php echo $bb ?>"><?php echo uk($region); ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($CFF1>0 and $CFF1<=3.5 ){echo '#0F0';} if($CFF1>3.5 ){echo '#F00';} ?>;
color:<?php if($CFF1>0 and $CFF1<=3.5){echo '#000';} elseif($CFF1>0 and $CFF1>3.5){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($CFF1==0){echo '';}else{echo round($CFF1,2);} ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($CMO1>0 and $CMO1<=0.15 ){echo '#0F0';} if($CMO1>0.15 ){echo '#F00';} ?>;
color:<?php if($CMO1>0 and $CMO1<=0.15){echo '#000';} elseif($CMO1>0 and $CMO1>0.15){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($CMO1==0){echo '';}else{echo round($CMO1,2);} ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($CDI1>0 and $CDI1<=0.02 ){echo '#0F0';} if($CDI1>0.02 ){echo '#F00';} ?>;
color:<?php if($CDI1>0 and $CDI1<=0.02){echo '#000';} elseif($CDI1>0 and $CDI1>0.02){echo '#FFF';}  else{echo '#FFF';}?>">
<?php if($CDI1==0){echo '';}else{echo round($CDI1,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($CFF2>0 and $CFF2<=3.5 ){echo '#0F0';} if($CFF2>3.5 ){echo '#F00';} ?>;
color:<?php if($CFF2>0 and $CFF2<=3.5){echo '#000';} elseif($CFF2>0 and $CFF2>3.5){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($CFF2==0){echo '';}else{echo round($CFF2,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($CMO2>0 and $CMO2<=0.15 ){echo '#0F0';} if($CMO2>0.15 ){echo '#F00';} ?>;
color:<?php if($CMO2>0 and $CMO2<=0.15){echo '#000';} elseif($CMO2>0 and $CMO2>0.15){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($CMO2==0){echo '';}else{echo round($CMO2,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($CDI2>0 and $CDI2<=0.02 ){echo '#0F0';} if($CDI2>0.02 ){echo '#F00';} ?>;
color:<?php if($CDI2>0 and $CDI2<=0.02){echo '#000';} elseif($CDI2>0 and $CDI2>0.02){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($CDI2==0){echo '';}else{echo round($CDI2,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($CFF3>0 and $CFF3<=3.5 ){echo '#0F0';} if($CFF3>3.5 ){echo '#F00';} ?>;
color:<?php if($CFF3>0 and $CFF3<=3.5){echo '#000';} elseif($CFF3>0 and $CFF3>3.5){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($CFF3==0){echo '';}else{echo round($CFF3,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($CMO3>0 and $CMO3<=0.15 ){echo '#0F0';} if($CMO3>0.15 ){echo '#F00';} ?>;
color:<?php if($CMO3>0 and $CMO3<=0.15){echo '#000';} elseif($CMO3>0 and $CMO3>0.15){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($CMO3==0){echo '';}else{echo round($CMO3,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($CDI3>0 and $CDI3<=0.02 ){echo '#0F0';} if($CDI3>0.02 ){echo '#F00';} ?>;
color:<?php if($CDI3>0 and $CDI3<=0.02){echo '#000';} elseif($CDI3>0 and $CDI3>0.02){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($CDI3==0){echo '';}else{echo round($CDI3,2);} ?></td>

<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($KFF1>0 and $KFF1<=3.5 ){echo '#0F0';} if($KFF1>3.5 ){echo '#F00';} ?>;
color:<?php if($KFF1>0 and $KFF1<=3.5){echo '#000';} elseif($KFF1>0 and $KFF1>3.5){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($KFF1==0){echo '';}else{echo round($KFF1,2);} ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($KMO1>0 and $KMO1<=0.15 ){echo '#0F0';} if($KMO1>0.15 ){echo '#F00';} ?>;
color:<?php if($KMO1>0 and $KMO1<=0.15){echo '#000';} elseif($KMO1>0 and $KMO1>0.15){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($KMO1==0){echo '';}else{echo round($KMO1,2);} ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($KDI1>0 and $KDI1<=0.02 ){echo '#0F0';} if($KDI1>0.02 ){echo '#F00';} ?>;
color:<?php if($KDI1>0 and $KDI1<=0.02){echo '#000';} elseif($KDI1>0 and $KDI1>0.02){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($KDI1==0){echo '';}else{echo round($KDI1,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($KFF2>0 and $KFF2<=3.5 ){echo '#0F0';} if($KFF2>3.5 ){echo '#F00';} ?>;
color:<?php if($KFF2>0 and $KFF2<=3.5){echo '#000';} elseif($KFF2>0 and $KFF2>3.5){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($KFF2==0){echo '';}else{echo round($KFF2,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($KMO2>0 and $KMO2<=0.15 ){echo '#0F0';} if($KMO2>0.15 ){echo '#F00';} ?>;
color:<?php if($KMO2>0 and $KMO2<=0.15){echo '#000';} elseif($KMO2>0 and $KMO2>0.15){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($KMO2==0){echo '';}else{echo round($KMO2,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($KDI2>0 and $KDI2<=0.02 ){echo '#0F0';} if($KDI2>0.02 ){echo '#F00';} ?>;
color:<?php if($KDI2>0 and $KDI2<=0.02){echo '#000';} elseif($KDI2>0 and $KDI2>0.02){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($KDI2==0){echo '';}else{echo round($KDI2,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($KFF3>0 and $KFF3<=3.5 ){echo '#0F0';} if($KFF3>3.5 ){echo '#F00';} ?>;
color:<?php if($KFF3>0 and $KFF3<=3.5){echo '#000';} elseif($KFF3>0 and $KFF3>3.5){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($KFF3==0){echo '';}else{echo round($KFF3,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($KMO3>0 and $KMO3<=0.15 ){echo '#0F0';} if($KMO3>0.15 ){echo '#F00';} ?>;
color:<?php if($KMO3>0 and $KMO3<=0.15){echo '#000';} elseif($KMO3>0 and $KMO3>0.15){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($KMO3==0){echo '';}else{echo round($KMO3,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($KDI3>0 and $KDI3<=0.02 ){echo '#0F0';} if($KDI3>0.02 ){echo '#F00';} ?>;
color:<?php if($KDI3>0 and $KDI3<=0.02){echo '#000';} elseif($KDI3>0 and $KDI3>0.02){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($KDI3==0){echo '';}else{echo round($KDI3,2);} ?></td>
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
document.getElementById('export').focus();
}else{
var url = "../Excel/excel_tbl_mill_ffa?pu=<?php echo $pu?>&pi=<?php echo $pi?>&pl=<?php echo $pl?>&ep=" + f;	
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