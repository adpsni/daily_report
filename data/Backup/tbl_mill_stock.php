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
$sbl = sdbl($bln1);
$tsdhi = sdhi($w0);
?>
<main id="main" class="main">
<div class="pagetitle">
<h1>MILL | STOCK CPO & KER</h1>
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
<th style="vertical-align:middle;text-align:center" colspan="6">Pengiriman CPO (Ton)</th>
<th style="vertical-align:middle;text-align:center" colspan="13">Stock CPO per Storage</th>
<th style="vertical-align:middle;text-align:center" colspan="4" rowspan="2">Stock PK</th>
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center" colspan="3">CPO</th>
<th style="vertical-align:middle;text-align:center" colspan="3">KERNEL</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Stock CPO</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Storage 1</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Storage 2</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Storage 3</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Storage 4</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Storage 5</th>
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">SdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">SdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">Total</th>
<th style="vertical-align:middle;text-align:center">In<br>Spec</th>
<th style="vertical-align:middle;text-align:center">Out<br>Spec</th>
<th style="vertical-align:middle;text-align:center">FFA</th>
<th style="vertical-align:middle;text-align:center">Ton</th>
<th style="vertical-align:middle;text-align:center">FFA</th>
<th style="vertical-align:middle;text-align:center">Ton</th>
<th style="vertical-align:middle;text-align:center">FFA</th>
<th style="vertical-align:middle;text-align:center">Ton</th>
<th style="vertical-align:middle;text-align:center">FFA</th>
<th style="vertical-align:middle;text-align:center">Ton</th>
<th style="vertical-align:middle;text-align:center">FFA</th>
<th style="vertical-align:middle;text-align:center">Ton</th>
<th style="vertical-align:middle;text-align:center">FFA</th>
<th style="vertical-align:middle;text-align:center">Moist</th>
<th style="vertical-align:middle;text-align:center">Dirt</th>
<th style="vertical-align:middle;text-align:center">Ton</th>
</tr>
</thead>
<tbody>
<?php $no=0;							
if($pu=='BGA'){	$rg = mysqli_query($conn, "SELECT * FROM db_region where em='BGA' or em='MILL' order by reg,rank ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
	$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='MILL') order by data_order,kelompok  ");	}elseif(substr($pu,0,3)=='REG'){
	$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or (rank='MILL' and reg='$pu') order by data_order,kelompok  ");	
}elseif(substr($pu,0,4)=='Area'){$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (kelompok='$pu' and em='MILL') ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
	$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");	}
while ($tp = mysqli_fetch_array($rg)){ $region = $tp['nama_region']; $em = $tp['em']; $no++;
if(substr($region,0,3)<>'BGA' or substr($region,0,3)<>'REG' or substr($region,0,3)<>'ARE' or substr($region,0,3)<>'KAL' or substr($region,0,3)<>'RIA'){
if(strlen($region)==4){$est='LEFT(estate,4)';}else{$est = 'estate';} }else{$est='estate'; }
if(substr($region,0,3)=='BGA'){ $esum = "id_area>'' "; $msum = "id_area>'' "; $tsum = "id_area>'' ";}
elseif(substr($region,0,3)=='KAL' or substr($region,0,3)=='RIA'){ $esum = "id_lokasi='".$region."'"; $msum = "id_lokasi='".$region."'";  $tsum = "id_lokasi='".$region."'";}
elseif(substr($region,0,3)=='REG'){ $esum = "id_region='".$region."'"; $msum = "id_region='".$region."'"; $tsum = "id_region='".$region."'";}
elseif(substr($region,0,3)=='Are'){ $esum = "id_area='".$region."'"; $msum = "id_area='".$region."'"; $tsum = "id_area='".$region."'";}
else{$esum = $est."='".$region."'"; $msum = "mill='".$region."'"; $tsum = "traksi='".$region."'";}
//PRODUKSI CPO
$vpt1 = mysqli_query($conn, "SELECT sum($ptg1) as Catihi FROM db_mill where tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and detail='CPO' ");
$vpt2 = mysqli_query($conn, "SELECT sum($tsdhi) as Catisdhi FROM db_mill where tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and detail='CPO' ");
$vpt3 = mysqli_query($conn, "SELECT sum($sbl) as Catisdbl FROM db_mill_bln where tahun='$thn1' and ".$msum." and ket='Aktual' and detail='CPO' ");
if(mysqli_num_rows($vpt1)==0){$Catihi=0;}else{while ($hpt1 = mysqli_fetch_array($vpt1)){$Catihi = $hpt1['Catihi']; } }
if(mysqli_num_rows($vpt2)==0){$Catisdhi=0;}else{while ($hpt2 = mysqli_fetch_array($vpt2)){$Catisdhi = $hpt2['Catisdhi']; } }
if(mysqli_num_rows($vpt3)==0){$Catisdbl=0;}else{while ($hpt3 = mysqli_fetch_array($vpt3)){$Catisdbl = $hpt3['Catisdbl']; } }
$Catisdbi = $Catisdbl+$Catisdhi;
//PRODUKSI KERNEL
$vpt4 = mysqli_query($conn, "SELECT sum($ptg1) as Katihi FROM db_mill where tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and detail='KERNEL' ");
$vpt5 = mysqli_query($conn, "SELECT sum($tsdhi) as Katisdhi FROM db_mill where tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and detail='KERNEL' ");
$vpt6 = mysqli_query($conn, "SELECT sum($sbl) as Katisdbl FROM db_mill_bln where tahun='$thn1' and ".$msum." and ket='Aktual' and detail='KERNEL' ");
if(mysqli_num_rows($vpt4)==0){$Katihi=0;}else{while ($hpt4 = mysqli_fetch_array($vpt4)){$Katihi = $hpt4['Katihi']; } }
if(mysqli_num_rows($vpt5)==0){$Katisdhi=0;}else{while ($hpt5 = mysqli_fetch_array($vpt5)){$Katisdhi = $hpt5['Katisdhi']; } }
if(mysqli_num_rows($vpt6)==0){$Katisdbl=0;}else{while ($hpt6 = mysqli_fetch_array($vpt6)){$Katisdbl = $hpt6['Katisdbl']; } }
$Katisdbi = $Katisdbl+$Katisdhi;

$vpt8 = mysqli_query($conn, "SELECT SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='STOCK INSPEC TON' THEN $ptg1 ELSE NULL END) AS STINS, 
									SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='STOCK OUTSPEC TON' THEN $ptg1 ELSE NULL END) AS STOUT																
									FROM db_lain2 ");
									
$vpt7 = mysqli_query($conn, "SELECT SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO FFA ST01' THEN $ptg1 ELSE NULL END) AS CFFA1, 
									SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO FFA ST02' THEN $ptg1 ELSE NULL END) AS CFFA2,
									SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO FFA ST03' THEN $ptg1 ELSE NULL END) AS CFFA3,
									SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO FFA ST04' THEN $ptg1 ELSE NULL END) AS CFFA4,
									SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO FFA ST05' THEN $ptg1 ELSE NULL END) AS CFFA5,
									SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO TON ST01' THEN $ptg1 ELSE NULL END) AS CTON1, 
									SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO TON ST02' THEN $ptg1 ELSE NULL END) AS CTON2,
									SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO TON ST03' THEN $ptg1 ELSE NULL END) AS CTON3,
									SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO TON ST04' THEN $ptg1 ELSE NULL END) AS CTON4,
									SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO TON ST05' THEN $ptg1 ELSE NULL END) AS CTON5,
									SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='KER STOCK FFA' THEN $ptg1 ELSE NULL END) AS KFFA, 
									SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='KER STOCK MOIST' THEN $ptg1 ELSE NULL END) AS KMOS,
									SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='KER STOCK DIRT' THEN $ptg1 ELSE NULL END) AS KDIR,
									SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='KER STOCK TON' THEN $ptg1 ELSE NULL END) AS KTON																
									FROM db_lain2 ");
if(mysqli_num_rows($vpt7)==0){$CFFA1 =0; $CFFA2 =0; $CFFA3 =0; $CFFA4 =0; $CFFA5 =0;
                              $CTON1 =0; $CTON2 =0; $CTON3 =0; $CTON4 =0; $CTON5 =0;
							  $KFFA =0;  $KMOS =0; $KDIR =0; $KTON =0;}else{									
while ($hpt7 = mysqli_fetch_array($vpt7)){
	$CFFA1 = $hpt7['CFFA1']; $CFFA2 = $hpt7['CFFA2']; $CFFA3 = $hpt7['CFFA3']; $CFFA4 = $hpt7['CFFA4']; $CFFA5 = $hpt7['CFFA5'];
	$CTON1 = $hpt7['CTON1']; $CTON2 = $hpt7['CTON2']; $CTON3 = $hpt7['CTON3']; $CTON4 = $hpt7['CTON4']; $CTON5 = $hpt7['CTON5'];
	$KFFA = $hpt7['KFFA']; $KMOS = $hpt7['KMOS']; $KDIR = $hpt7['KDIR']; $KTON = $hpt7['KTON'];
} }

if(mysqli_num_rows($vpt8)==0){$STINS =0; $STOUT =0;}else{									
while ($hpt8 = mysqli_fetch_array($vpt8)){
	$STINS = $hpt8['STINS']; $STOUT = $hpt8['STOUT']; } }

if($CFFA1>0 and $CFFA1<4.7){$CFFA1I = $CTON1; $CFFA1O=0;}elseif($CFFA1>=4.7){$CFFA1O = $CTON1; $CFFA1I=0;}else{$CFFA1I=0; $CFFA1O=0;}
if($CFFA2>0 and $CFFA2<4.7){$CFFA2I = $CTON2; $CFFA2O=0;}elseif($CFFA2>=4.7){$CFFA2O = $CTON2; $CFFA2I=0;}else{$CFFA2I=0; $CFFA2O=0;}
if($CFFA3>0 and $CFFA3<4.7){$CFFA3I = $CTON3; $CFFA3O=0;}elseif($CFFA3>=4.7){$CFFA3O = $CTON3; $CFFA3I=0;}else{$CFFA3I=0; $CFFA3O=0;}
if($CFFA4>0 and $CFFA4<4.7){$CFFA4I = $CTON4; $CFFA4O=0;}elseif($CFFA4>=4.7){$CFFA4O = $CTON4; $CFFA4I=0;}else{$CFFA4I=0; $CFFA4O=0;}
if($CFFA5>0 and $CFFA5<4.7){$CFFA5I = $CTON5; $CFFA5O=0;}elseif($CFFA5>=4.7){$CFFA5O = $CTON5; $CFFA5I=0;}else{$CFFA5I=0; $CFFA5O=0;}
$CFFAI = $CFFA1I+$CFFA2I+$CFFA3I+$CFFA4I+$CFFA5I;	
$CFFAO = $CFFA1O+$CFFA2O+$CFFA3O+$CFFA4O+$CFFA5O;	

if($em == 'BGA' or $em == 'REGION'){
$INSPEC = $STINS; $OUTSPEC = $STOUT; }else{
$INSPEC = $CFFAI; $OUTSPEC = $CFFAO; }
		
if($CFFA1>4.7){$fp1 = '#FFF'; $wp1 = '#F00';}//merah
elseif($CFFA1>3.5 and $CFFA1<=4.7 ){$fp1 = '#000'; $wp1 = '#FF0';}//kuning
elseif($CFFA1>0 and $CFFA1<3.5 ){$fp1 = '#000'; $wp1 = '#0F0';}//biru
else{$fp1 = '#FFF'; $wp1 = '';}
if($CFFA2>4.7){$fp2 = '#FFF'; $wp2 = '#F00';}//merah
elseif($CFFA2>3.5 and $CFFA2<=4.7 ){$fp2 = '#000'; $wp2 = '#FF0';}//kuning
elseif($CFFA2>0 and $CFFA2<3.5 ){$fp2 = '#000'; $wp2 = '#0F0';}//biru
else{$fp2 = '#FFF'; $wp2 = '';}
if($CFFA3>4.7){$fp3 = '#FFF'; $wp3 = '#F00';}//merah
elseif($CFFA3>3.5 and $CFFA3<=4.7 ){$fp3 = '#000'; $wp3 = '#FF0';}//kuning
elseif($CFFA3>0 and $CFFA3<3.5 ){$fp3 = '#000'; $wp3 = '#0F0';}//biru
else{$fp3 = '#FFF'; $wp3 = '';}
if($CFFA4>4.7){$fp4 = '#FFF'; $wp4 = '#F00';}//merah
elseif($CFFA4>3.5 and $CFFA4<=4.7 ){$fp4 = '#000'; $wp4 = '#FF0';}//kuning
elseif($CFFA4>0 and $CFFA4<3.5 ){$fp4 = '#000'; $wp4 = '#0F0';}//biru
else{$fp4 = '#FFF'; $wp4 = '';}
if($CFFA5>4.7){$fp5 = '#FFF'; $wp5 = '#F00';}//merah
elseif($CFFA5>3.5 and $CFFA5<=4.7 ){$fp5 = '#000'; $wp5 = '#FF0';}//kuning
elseif($CFFA5>0 and $CFFA5<3.5 ){$fp5 = '#000'; $wp5 = '#0F0';}//biru
else{$fp5 = '#FFF'; $wp5 = '';}

if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo uk($region); ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($Catihi==0){echo '';}else{ echo ribu($Catihi);} ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($Catisdhi==0){echo '';}else{echo ribu($Catisdhi);} ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($Catisdbi==0){echo '';}else{echo ribu($Catisdbi);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($Katihi==0){echo '';}else{echo ribu($Katihi);} ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($Katisdhi==0){echo '';}else{echo ribu($Katisdhi);} ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($Katisdbi==0){echo '';}else{echo ribu($Katisdbi);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if(($INSPEC+$OUTSPEC)==0){echo '';}else{echo ribu(($INSPEC+$OUTSPEC)/1000);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($INSPEC==0){echo '';}else{echo number_format(($INSPEC/1000));} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($OUTSPEC==0){echo '';}else{echo ribu(($OUTSPEC/1000));} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp1 ?>;color:<?php echo $fp1 ?>">
<?php if($CFFA1==0){echo '';}else{echo number_format($CFFA1,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($CTON1==0){echo '';}else{echo ribu(($CTON1/1000));} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp2 ?>;color:<?php echo $fp2 ?>">
<?php if($CFFA2==0){echo '';}else{echo number_format($CFFA2,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($CTON2==0){echo '';}else{echo ribu(($CTON2/1000));} ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp3 ?>;color:<?php echo $fp3 ?>">
<?php if($CFFA3==0){echo '';}else{echo number_format($CFFA3,2);} ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($CTON3==0){echo '';}else{echo ribu(($CTON3/1000));} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp4 ?>;color:<?php echo $fp4 ?>">
<?php if($CFFA4==0){echo '';}else{echo number_format($CFFA4,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($CTON4==0){echo '';}else{echo ribu(($CTON4/1000));} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp5 ?>;color:<?php echo $fp5 ?>">
<?php if($CFFA5==0){echo '';}else{echo number_format($CFFA5,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($CTON5==0){echo '';}else{echo ribu(($CTON5/1000));}	 ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($KFFA==0){echo '';}else{echo number_format($KFFA,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($KMOS==0){echo '';}else{echo number_format($KMOS,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($KDIR==0){echo '';}else{echo number_format($KDIR,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($KTON==0){echo '';}else{echo number_format(round(($KTON/1000),0),0,",",".");} ?></td>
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
var url = "../Excel/excel_tbl_mill_stock?pu=<?php echo $pu?>&pi=<?php echo $pi?>&pl=<?php echo $pl?>&ep=" + f;	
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

    });
</script>