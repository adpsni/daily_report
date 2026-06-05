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
?>
<main id="main" class="main">
<div class="pagetitle">
<h1>MILL | UTILIITAS</h1>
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
<th style="vertical-align:middle;text-align:center" rowspan="3">TPH</th>
<th style="vertical-align:middle;text-align:center" colspan="6">TBS OLAH (Ton)</th>
<th style="vertical-align:middle;text-align:center" colspan="3">PERFORM (%)</th>
<th style="vertical-align:middle;text-align:center" colspan="3">THROUGHPUT (TPH)</th>
<th style="vertical-align:middle;text-align:center" colspan="3">PERFORM (%)</th>
<th style="vertical-align:middle;text-align:center" colspan="3">UTILITAS (%)</th>
<th style="vertical-align:middle;text-align:center" colspan="3">PERFORM (%)</th>
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center" colspan="2">AKT <?php echo $thn2 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="2">AKT <?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="2">BGT <?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" rowspan="2">GRW<br>sdBi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">ACH (%)</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Akt<br><?php echo $thn2 ?><br>sdBi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">AKT <?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" rowspan="2">GRW<br>sdBi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">ACH (%)</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Akt<br><?php echo $thn2 ?><br>sdBi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">AKT <?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" rowspan="2">GRW<br>sdBi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">ACH (%)</th>
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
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
while ($tp = mysqli_fetch_array($rg)){ $region = $tp['nama_region']; $no++;
if(substr($region,0,3)<>'BGA' or substr($region,0,3)<>'REG' or substr($region,0,3)<>'ARE' or substr($region,0,3)<>'KAL' or substr($region,0,3)<>'RIA'){
if(strlen($region)==4){$est='LEFT(estate,4)';}else{$est = 'estate';} }else{$est='estate'; }
if(substr($region,0,3)=='BGA'){ $esum = "id_area>'' "; $msum = "id_area>'' "; $tsum = "id_area>'' ";}
elseif(substr($region,0,3)=='KAL' or substr($region,0,3)=='RIA'){ $esum = "id_lokasi='".$region."'"; $msum = "id_lokasi='".$region."'";  $tsum = "id_lokasi='".$region."'";}
elseif(substr($region,0,3)=='REG'){ $esum = "id_region='".$region."'"; $msum = "id_region='".$region."'"; $tsum = "id_region='".$region."'";}
elseif(substr($region,0,3)=='Are'){ $esum = "id_area='".$region."'"; $msum = "id_area='".$region."'"; $tsum = "id_area='".$region."'";}
else{$esum = $est."='".$region."'"; $msum = "mill='".$region."'"; $tsum = "traksi='".$region."'";}

if($tp['em']<>'MILL'){$avg = ' AVG';}else{$avg = '';}

$mila = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='TPH SDBI' THEN $ptg1 ELSE 0 END) AS tphtlsdbi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='TPH SDHI' THEN $ptg1 ELSE 0 END) AS tphtisdhi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='TPH SDBI' THEN $ptg1 ELSE 0 END) AS tphtisdbi,
						SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='UTILITAS SDBI' THEN $ptg1 ELSE 0 END) AS utlsdbi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='UTILITAS SDHI' THEN $ptg1 ELSE 0 END) AS utisdhi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='UTILITAS SDBI' THEN $ptg1 ELSE 0 END) AS utisdbi,
						SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and ".$msum." and ket='Aktual' and detail='TBS OLAH' THEN $tsdhi ELSE 0 END) AS tbsatlsdhi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and detail='TBS OLAH' THEN $tsdhi ELSE 0 END) AS tbsatisdhi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Budget' and detail='TBS OLAH' THEN $tsdhi ELSE 0 END) AS tbsbtisdhi,												
						SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and ".$msum." and ket='Aktual' and detail='HARI OLAH' THEN $tsdhi ELSE 0 END) AS hriatlsdhi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and detail='HARI OLAH' THEN $tsdhi ELSE 0 END) AS hriatisdhi,
						SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and ".$msum." and ket='Aktual' and detail='JAM OLAH' THEN $tsdhi ELSE 0 END) AS jamatlsdhi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and detail='JAM OLAH' THEN $tsdhi ELSE 0 END) AS jamatisdhi,						
						SUM(CASE WHEN tahun='$thn1' and periode='1' and mill='$region' and ket='Budget' and detail='TPH' THEN tgl1 ELSE 0 END) AS tph0,
						SUM(CASE WHEN tahun='$thn1' and periode='1' and mill='$region' and ket='Budget' and detail='TPH$avg' THEN tgl1 ELSE 0 END) AS tph1							
                                     FROM db_mill  ");	
while ($pt0 = mysqli_fetch_array($mila)){
if($pt0['tphtlsdbi']==0){$tphtlsdbi=0;}else{$tphtlsdbi=$pt0['tphtlsdbi']; }
if($pt0['tphtisdhi']==0){$tphtisdhi=0;}else{$tphtisdhi=$pt0['tphtisdhi']; }
if($pt0['tphtisdbi']==0){$tphtisdbi=0;}else{$tphtisdbi=$pt0['tphtisdbi']; }
if($pt0['utlsdbi']==0){$utlsdbi=0;}else{$utlsdbi=$pt0['utlsdbi']; }
if($pt0['utisdhi']==0){$utisdhi=0;}else{$utisdhi=$pt0['utisdhi']; } 
if($pt0['utisdbi']==0){$utisdbi=0;}else{$utisdbi=$pt0['utisdbi']; } 
if($pt0['tbsatlsdhi']==0){$tbsatlsdhi=0;}else{$tbsatlsdhi=$pt0['tbsatlsdhi']; }
if($pt0['tbsatisdhi']==0){$tbsatisdhi=0;}else{$tbsatisdhi=$pt0['tbsatisdhi']; } 
if($pt0['tbsbtisdhi']==0){$tbsbtisdhi=0;}else{$tbsbtisdhi=$pt0['tbsbtisdhi']; } 
if($pt0['hriatlsdhi']==0){$hriatlsdhi=0;}else{$hriatlsdhi=$pt0['hriatlsdhi']; } 
if($pt0['hriatisdhi']==0){$hriatisdhi=0;}else{$hriatisdhi=$pt0['hriatisdhi']; } 
if($pt0['jamatlsdhi']==0){$jamatlsdhi=0;}else{$jamatlsdhi=$pt0['jamatlsdhi']; } 
if($pt0['jamatisdhi']==0){$jamatisdhi=0;}else{$jamatisdhi=$pt0['jamatisdhi']; } 
if($pt0['tph0']==0){$tph0=0;}else{$tph0=$pt0['tph0']; } 
if($pt0['tph1']==0){$tph1=0;}else{$tph1=$pt0['tph1']; } 
}
									 
$milb = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn2' and ".$msum." and ket='Aktual' and detail='TBS OLAH' THEN $sbl ELSE 0 END) AS tbsatlsdbl,
						SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Aktual' and detail='TBS OLAH' THEN $sbl ELSE 0 END) AS tbsatisdbl,
						SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Budget' and detail='TBS OLAH' THEN $sbl ELSE 0 END) AS tbsbtisdbl,
						SUM(CASE WHEN tahun='$thn2' and ".$msum." and ket='Aktual' and detail='HARI OLAH' THEN $sbl ELSE 0 END) AS hriatlsdbl,
						SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Aktual' and detail='HARI OLAH' THEN $sbl ELSE 0 END) AS hriatisdbl,
						SUM(CASE WHEN tahun='$thn2' and ".$msum." and ket='Aktual' and detail='JAM OLAH' THEN $sbl ELSE 0 END) AS jamatlsdbl,
						SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Aktual' and detail='JAM OLAH' THEN $sbl ELSE 0 END) AS jamatisdbl																							
                                     FROM db_mill_bln  ");	
									 
while ($pt1 = mysqli_fetch_array($milb)){
if($pt1['tbsatlsdbl']==0){$tbsatlsdbl=0;}else{$tbsatlsdbl=$pt1['tbsatlsdbl']; }
if($pt1['tbsatisdbl']==0){$tbsatisdbl=0;}else{$tbsatisdbl=$pt1['tbsatisdbl']; } 
if($pt1['tbsbtisdbl']==0){$tbsbtisdbl=0;}else{$tbsbtisdbl=$pt1['tbsbtisdbl']; }
if($pt1['hriatlsdbl']==0){$hriatlsdbl=0;}else{$hriatlsdbl=$pt1['hriatlsdbl']; }
if($pt1['hriatisdbl']==0){$hriatisdbl=0;}else{$hriatisdbl=$pt1['hriatisdbl']; }
if($pt1['jamatlsdbl']==0){$jamatlsdbl=0;}else{$jamatlsdbl=$pt1['jamatlsdbl']; }
if($pt1['jamatisdbl']==0){$jamatisdbl=0;}else{$jamatisdbl=$pt1['jamatisdbl']; }
}

$hriatlsdbi = $hriatlsdbl+$hriatlsdhi;
$hriatisdbi = $hriatisdbl+$hriatisdhi;
$jamatlsdbi = $jamatlsdbl+$jamatlsdhi;
$jamatisdbi = $jamatisdbl+$jamatisdhi;
$tbsatlsdbi = $tbsatlsdbl+$tbsatlsdhi;
$tbsatisdbi = $tbsatisdbl+$tbsatisdhi;
$tbsbtisdbi = $tbsbtisdbl+$tbsbtisdhi;

if($tbsatisdbi==0 or $tbsatlsdbi==0){ $g_tbsolah=0; }else{ $g_tbsolah = round(($tbsatisdbi/$tbsatlsdbi)*100,0); }
if($g_tbsolah>0 and $g_tbsolah<=90 ){$fp1 = '#FFF'; $wp1 = '#F00';}//merah
elseif($g_tbsolah>90 and $g_tbsolah<=100 ){$fp1 = '#000'; $wp1 = '#FF0';}//kuning	
elseif($g_tbsolah>100){ $fp1 = '#000'; $wp1 = '#0F0';} //hijau
else{$fp1 = '#fff'; $wp1 = '';}
if($tbsatlsdhi==0 or $tbsatisdhi==0){ $g_tbsolahsdhi=0; }else{ $g_tbsolahsdhi = round(($tbsatisdhi/$tbsbtisdhi)*100,0); }
if($g_tbsolahsdhi>0 and $g_tbsolahsdhi<=90 ){$fp2 = '#FFF'; $wp2 = '#F00';}//merah
elseif($g_tbsolahsdhi>90 and $g_tbsolahsdhi<=100 ){$fp2 = '#000'; $wp2 = '#FF0';}//kuning		
elseif($g_tbsolahsdhi>100){ $fp2 = '#000'; $wp2 = '#0F0';} //hijau
else{$fp2 = '#fff'; $wp2 = '';}
if($tbsatisdbi==0 or $tbsbtisdbi==0){ $g_tbsolahsdbi=0; }else{ $g_tbsolahsdbi = round(($tbsatisdbi/$tbsbtisdbi)*100,0); }
if($g_tbsolahsdbi>0 and $g_tbsolahsdbi<=90 ){$fp3 = '#FFF'; $wp3 = '#F00';}//merah
elseif($g_tbsolahsdbi>90 and $g_tbsolahsdbi<=100 ){$fp3 = '#000'; $wp3 = '#FF0';}//kuning
elseif($g_tbsolahsdbi>100){ $fp3 = '#000'; $wp3 = '#0F0';} //hijau
else{$fp3 = '#fff'; $wp3 = '';}
//THROUGHPUT %
if($tphtlsdbi==0 or $tphtisdbi==0){ $g_tph1=0; }else{ $g_tph1 = round(($tphtisdbi/$tphtlsdbi)*100,0); }
if($g_tph1>0 and $g_tph1<=90 ){$fvp1 = '#FFF'; $wvp1 = '#F00';}
elseif($g_tph1>90 and $g_tph1<=100 ){$fvp1 = '#000'; $wvp1 = '#FF0';}	
elseif($g_tph1>100){ $fvp1 = '#000'; $wvp1 = '#0F0';} //hijau
else{$fvp1 = '#fff'; $wvp1 = '';}
if($hriatisdhi==0 or $tph0==0){ $g_tph2=0; }else{ $g_tph2 = round(($tphtisdhi/$tph0)*100,0); }
if($g_tph2>0 and $g_tph2<=90 ){$fvp2 = '#FFF'; $wvp2 = '#F00';}
elseif($g_tph2>90 and $g_tph2<=100 ){$fvp2 = '#000'; $wvp2 = '#FF0';}	
elseif($g_tph2>100){ $fvp2 = '#000'; $wvp2 = '#0F0';} //hijau
else{$fvp2 = '#fff'; $wvp2 = '';}
if($hriatisdbi==0 or $tph0==0){ $g_tph3=0; }else{ $g_tph3 = round(($tphtisdbi/$tph0)*100,0); }
if($g_tph3>0 and $g_tph3<=90 ){$fvp3 = '#FFF'; $wvp3 = '#F00';}
elseif($g_tph3>90 and $g_tph3<=100 ){$fvp3 = '#000'; $wvp3 = '#FF0';}	
elseif($g_tph3>100){ $fvp3 = '#000'; $wvp3 = '#0F0';} //hijau
else{$fvp3 = '#fff'; $wvp3 = '';}
//UTILITAS %
if($utlsdbi==0 or $utisdbi==0){ $g_utl1=0; }else{ $g_utl1 = round(($utlsdbi/$utisdbi)*100,0); }
if($g_utl1>0 and $g_utl1<=90 ){$fup1 = '#FFF'; $wup1 = '#F00';}
elseif($g_utl1>90 and $g_utl1<=100 ){$fup1 = '#000'; $wup1 = '#FF0';}	
elseif($g_utl1>100){ $fup1 = '#000'; $wup1 = '#0F0';} //hijau
else{$fup1 = '#fff'; $wup1 = '';}
if($utisdhi==0 or $tph1==0){ $g_utl2=0; }else{ $g_utl2 = round(($utisdhi/$tph1)*100,0); }
if($g_utl2>0 and $g_utl2<=90 ){$fup2 = '#FFF'; $wup2 = '#F00';}
elseif($g_utl2>90 and $g_utl2<=100 ){$fup2 = '#000'; $wup2 = '#FF0';}	
elseif($g_utl2>100){ $fup2 = '#000'; $wup2 = '#0F0';} //hijau
else{$fup2 = '#fff'; $wup2 = '';}
if($utisdbi==0 or $tph1==0){ $g_utl3=0; }else{ $g_utl3 = round(($utisdbi/$tph1)*100,0); }
if($g_utl3>0 and $g_utl3<=90 ){$fup3 = '#FFF'; $wup3 = '#F00';}
elseif($g_utl3>90 and $g_utl3<=100 ){$fup3 = '#000'; $wup3 = '#FF0';}	
elseif($g_utl3>100){ $fup3 = '#000'; $wup3 = '#0F0';} //hijau
else{$fup3 = '#fff'; $wup3 = '';}
if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center;width:150;background-color:<?php echo $bb ?>"><?php echo uk($region); ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($tph0==0){echo '';}else{echo number_format($tph0,0);} ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($tbsatlsdhi==0){echo '';}else{echo number_format($tbsatlsdhi,0);} ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($tbsatlsdbi==0){echo '';}else{echo number_format($tbsatlsdbi,0);} ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($tbsatisdhi==0){echo '';}else{echo number_format($tbsatisdhi,0);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($tbsatisdbi==0){echo '';}else{echo number_format($tbsatisdbi,0);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($tbsbtisdhi==0){echo '';}else{echo number_format($tbsbtisdhi,0);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($tbsbtisdbi==0){echo '';}else{echo number_format($tbsbtisdbi,0);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp1 ?>;color:<?php echo $fp1 ?>">
<?php if($g_tbsolah==0){echo '';}else{echo number_format($g_tbsolah,0);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp2 ?>;color:<?php echo $fp2 ?>">
<?php if($g_tbsolahsdhi==0){echo '';}else{echo number_format($g_tbsolahsdhi,0);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp3 ?>;color:<?php echo $fp3 ?>">
<?php if($g_tbsolahsdbi==0){echo '';}else{echo number_format($g_tbsolahsdbi,0);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($tphtlsdbi==0){echo '';}else{echo number_format($tphtlsdbi,0);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($tphtisdhi==0){echo '';}else{echo number_format($tphtisdhi,0);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($tphtisdbi==0){echo '';}else{echo number_format($tphtisdbi,0);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wvp1 ?>;color:<?php echo $fvp1 ?>">
<?php if($g_tph1==0){echo '';}else{echo number_format($g_tph1,0);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wvp2 ?>;color:<?php echo $fvp2 ?>">
<?php if($g_tph2==0){echo '';}else{echo number_format($g_tph2,0);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wvp3 ?>;color:<?php echo $fvp3 ?>">
<?php if($g_tph3==0){echo '';}else{echo number_format($g_tph3,0);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($utlsdbi==0){echo '';}else{echo number_format($utlsdbi,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($utisdhi==0){echo '';}else{echo number_format($utisdhi,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($utisdbi==0){echo '';}else{echo number_format($utisdbi,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wup1 ?>;color:<?php echo $fup1 ?>">
<?php if($g_utl1==0){echo '';}else{echo number_format($g_utl1,0);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wup2 ?>;color:<?php echo $fup2 ?>">
<?php if($g_utl2==0){echo '';}else{echo number_format($g_utl2,0);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wup3 ?>;color:<?php echo $fup3 ?>">
<?php if($g_utl3==0){echo '';}else{echo number_format($g_utl3,0);} ?></td>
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
var url = "../Excel/excel_tbl_mill_process?pu=<?php echo $pu?>&pi=<?php echo $pi?>&pl=<?php echo $pl?>&ep=" + f;	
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