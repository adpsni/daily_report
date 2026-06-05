<?php if(isset($_GET['c'])==1){include 'conn.php'; }else{include 'index.php';}  include 'fungsi.php';
//echo '	<script type="text/javascript">
//		var currURL = window.location.href;
//		var url = (currURL.split(window.location.host)[1]).split("?")[0];
//		window.history.pushState({}, document.title, url);
 //   	</script  ';
$time_sekarang = time();     
if($user_name=='Administrator' or $user_name=='Admin'){$balik = 'BGA';}
elseif(substr($user_name,0,3)=='REG' or substr($user_name,0,3)=='Are' or substr($user_name,0,3)=='KAL' or substr($user_name,0,3)=='RIA'){
$balik = $user_name;}else{$balik = '';}
if(isset($_GET['pu'])==''){$pu = $balik;}else{$pu = $_GET['pu'];}
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='ESTATE')  ");	
if(mysqli_num_rows($pu0)==0){$pu ='BGA'; }else{$pu = $pu;}    

if(isset($_GET['bln'])==''){$bln1 = date("m",strtotime("-0 month",$time_sekarang));}else{$bln1 = $_GET['bln'];}
if(isset($_GET['thn'])==''){$thn1 = date("Y",strtotime("-0 year",$time_sekarang));}else{$thn1 = $_GET['thn'];}
$thn2 = $thn1-1;
$sbi = sdbi($bln_ini);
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
                    <span class="input-group-text" id="inunit">Unit</span>
                    <select name="pu" id="pu" class="form-select" style="width:75%">
                    <option value="<?php echo $pu ?>" ><?php echo uk($pu) ?></option>
                    <option value="BGA" >BGA</option>
					<?php echo '<optgroup label="LOKASI" >';
					$q2 = mysqli_query($conn,"select * from db_region where rank='LOK' and nama_region<>'BGA' ");
					while ($r = mysqli_fetch_array($q2)) { if($pu == $r['nama_region']){ $f = 'disabled';}else{$f = '';}
					echo "<option value=".$r['nama_region']." data-subtext=".$r['nama_region']." $f>".uk($r['nama_region'])."</option>"; }
					echo '</optgroup>';
					echo '<optgroup label="REGION" >';
					$q2 = mysqli_query($conn,"select * from db_region where rank='REG' ");
					while ($r = mysqli_fetch_array($q2)) { if($pu == $r['nama_region']){ $f = 'disabled';}else{$f = '';}
					echo "<option value=".$r['nama_region']." data-subtext=".$r['nama_region']." $f>".uk($r['nama_region'])."</option>"; }
					echo '</optgroup>';
					echo '<optgroup label="AREA" >';
					$q2 = mysqli_query($conn,"select * from db_region where rank='AREA' ");
					while ($r = mysqli_fetch_array($q2)) { if($pu == $r['nama_region']){ $f = 'disabled';}else{$f = '';}
					echo "<option value=".$r['nama_region']." data-subtext=".$r['nama_region']." $f>".uk($r['nama_region'])."</option>"; }
					echo '</optgroup>'; 
					echo '<optgroup label="ESTATE" >';
					$q2 = mysqli_query($conn,"select * from db_region where rank='ESTATE' ");
					while ($r = mysqli_fetch_array($q2)) { if($pu == $r['nama_region']){ $f = 'disabled';}else{$f = '';}
					echo "<option value=".$r['nama_region']." data-subtext=".$r['nama_region']." $f>".uk($r['nama_region'])."</option>"; }
					echo '</optgroup>'; 					        
					?>           
                    </select>                                                      
                  </div>
                </div>  
                                
                <div class="col-md-2">
                <div class="input-group">
                    <span class="input-group-text">Periode</span>
                    <input name="myDate" id="myDate" class="monthYearPicker form-select" value="<?php echo $myDate ?>" readonly/>
                </div>
                </div>    

                <div class="col-md-2">
                <div class="input-group">
                    <span class="input-group-text">BT</span>
                    <input type="text" name="bln" id="bln" class="form-control" value="<?php echo $bln1 ?>" readonly/>
                    <input type="text" name="thn" id="thn" class="form-control" value="<?php echo $thn1 ?>" readonly/>
                </div>
                </div>  
                                
                <div class="col-2">
                  <button id="ganti" class="btn btn-primary">Kalkulasi</button>
                </div>
                
                <div class="col-md-3">
                  <div class="input-group">
                    <span class="input-group-text" id="indown">Export</span>
                    <select id="export" class="form-select" aria-describedby="indown" >
                    <option value="" selected>--</option>
                    <option value="1">Excel Indonesia</option>
                    <option value="2">Excel English</option>
                    </select>   
                    <span class="input-group-text">
                    <a id="downloadX" name="downloadX"><img src="../img/download.png" class="fa-align-center" style="cursor:pointer; width:20px; height:20px"></a></span>               
                  </div>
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
</style>
    
            
<section class="section"><div class="row">
<div class="col-lg-12">
<div class="card"><div class="card-body">
<div class="table-responsive">        
<!--<table id="example" class="table table-hover table-bordered" width="100%"> -->
<table id="<?php if(isset($_GET['c'])==1){ echo 'no';}else{ echo 'example';} ?>" class="table-hover table-bordered" width="100%">
<thead class="bg-primary">
<tr class="text-white"  style="border: 1px solid black">
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">LUAS<br>TM</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">RUT</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">ITEM</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">SAT</th>
<th style="vertical-align:middle;text-align:center" colspan="13">HISTORIS PRODUKSI BULANAN</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">YIELD<br>TOTAL</th>

<tr class="text-white" style="border: 1px solid black">
<?php $bb = array('JAN','FEB','MAR','APR','MEI','JUN','JUL','AGT','SEP','OKT','NOV','DES'); 
for($bln = 0; $bln<=11;$bln++){
echo '<th class="bg-primary" style="vertical-align:middle;text-align:center">'.$bb[$bln].'</th>'; } ?>
<th class="bg-primary" style="vertical-align:middle;text-align:center">TOTAL</th>
</tr>
</thead>
<tbody>
<?php $no=0;
if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where rank='LOK' or rank='REG' or rank='AREA' order by bg ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='ESTATE') order by data_order,kelompok "); 
}elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or 
(rank='ESTATE' and reg='$pu') or (rank='DIVISI' and kkr='AKTIF' and rg='$pu') order by garis,wag ");
}elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (ar='$pu' and em='ESTATE') or (ar='$pu' and em='DIVISI' and kkr='AKTIF') order by ar ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");	}
while ($tp = mysqli_fetch_array($rg)){  $region = $tp['nama_region']; $no++; $ket=$tp['rank'];

$esum = esum($region);
$tg = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='LTNM' THEN b1 ELSE 0 END) AS luas_tmti,
						SUM(CASE WHEN tahun='$thn2' and ".$esum." and ket='Aktual' and id_detail='LTNM' THEN b1 ELSE 0 END) AS luas_tmtl,
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='RUTT' THEN b1 ELSE 0 END) AS rut			
                                     FROM db_panen_bln  ");									 
while ($l = mysqli_fetch_array($tg)){ $luas_tmtl = $l['luas_tmtl']; $luas_tmti = $l['luas_tmti']; $rut = $l['rut']; }

$pn = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn2' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN b1 ELSE 0 END) AS akttl01,
						SUM(CASE WHEN tahun='$thn2' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN b2 ELSE 0 END) AS akttl02,
						SUM(CASE WHEN tahun='$thn2' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN b3 ELSE 0 END) AS akttl03,
						SUM(CASE WHEN tahun='$thn2' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN b4 ELSE 0 END) AS akttl04,	
						SUM(CASE WHEN tahun='$thn2' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN b5 ELSE 0 END) AS akttl05,
						SUM(CASE WHEN tahun='$thn2' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN b6 ELSE 0 END) AS akttl06,
						SUM(CASE WHEN tahun='$thn2' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN b7 ELSE 0 END) AS akttl07,
						SUM(CASE WHEN tahun='$thn2' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN b8 ELSE 0 END) AS akttl08,	
						SUM(CASE WHEN tahun='$thn2' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN b9 ELSE 0 END) AS akttl09,
						SUM(CASE WHEN tahun='$thn2' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN b10 ELSE 0 END) AS akttl10,	
						SUM(CASE WHEN tahun='$thn2' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN b11 ELSE 0 END) AS akttl11,
						SUM(CASE WHEN tahun='$thn2' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN b12 ELSE 0 END) AS akttl12,
						
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN b1 ELSE 0 END) AS aktti01,
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN b2 ELSE 0 END) AS aktti02,
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN b3 ELSE 0 END) AS aktti03,
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN b4 ELSE 0 END) AS aktti04,	
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN b5 ELSE 0 END) AS aktti05,
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN b6 ELSE 0 END) AS aktti06,
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN b7 ELSE 0 END) AS aktti07,
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN b8 ELSE 0 END) AS aktti08,	
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN b9 ELSE 0 END) AS aktti09,
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN b10 ELSE 0 END) AS aktti10,	
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN b11 ELSE 0 END) AS aktti11,
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN b12 ELSE 0 END) AS aktti12,
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN $sbi ELSE 0 END) AS sbi																																														
                                     FROM db_produksi_aktual_bulanan  ");									 
while ($l = mysqli_fetch_array($pn)){ 
		$aktti1 = $l['aktti01']; $aktti2 = $l['aktti02']; $aktti3 = $l['aktti03']; $aktti4 = $l['aktti04']; $aktti5 = $l['aktti05']; $aktti6 = $l['aktti06']; 
		$aktti7 = $l['aktti07']; $aktti8 = $l['aktti08']; $aktti9 = $l['aktti09']; $aktti10 = $l['aktti10']; $aktti11 = $l['aktti11']; $aktti12 = $l['aktti12'];
		$akttl1 = $l['akttl01']; $akttl2 = $l['akttl02']; $akttl3 = $l['akttl03']; $akttl4 = $l['akttl04']; $akttl5 = $l['akttl05']; $akttl6 = $l['akttl06']; 
		$akttl7 = $l['akttl07']; $akttl8 = $l['akttl08']; $akttl9 = $l['akttl09']; $akttl10 = $l['akttl10']; $akttl11 = $l['akttl11']; $akttl12 = $l['akttl12']; $akttisd = $l['sbi']; }

$pn2 = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Budget' and id_detail='PRDT' THEN b1 ELSE 0 END) AS bgtti01,
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Budget' and id_detail='PRDT' THEN b2 ELSE 0 END) AS bgtti02,
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Budget' and id_detail='PRDT' THEN b3 ELSE 0 END) AS bgtti03,
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Budget' and id_detail='PRDT' THEN b4 ELSE 0 END) AS bgtti04,	
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Budget' and id_detail='PRDT' THEN b5 ELSE 0 END) AS bgtti05,
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Budget' and id_detail='PRDT' THEN b6 ELSE 0 END) AS bgtti06,
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Budget' and id_detail='PRDT' THEN b7 ELSE 0 END) AS bgtti07,
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Budget' and id_detail='PRDT' THEN b8 ELSE 0 END) AS bgtti08,	
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Budget' and id_detail='PRDT' THEN b9 ELSE 0 END) AS bgtti09,
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Budget' and id_detail='PRDT' THEN b10 ELSE 0 END) AS bgtti10,	
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Budget' and id_detail='PRDT' THEN b11 ELSE 0 END) AS bgtti11,
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Budget' and id_detail='PRDT' THEN b12 ELSE 0 END) AS bgtti12,
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Budget' and id_detail='PRDT' THEN $sbi ELSE 0 END) AS sbi																																													
                                     FROM db_produksi_budget_bulanan  ");									 
while ($l = mysqli_fetch_array($pn2)){ 
		$bgtti1 = $l['bgtti01']; $bgtti2 = $l['bgtti02']; $bgtti3 = $l['bgtti03']; $bgtti4 = $l['bgtti04']; $bgtti5 = $l['bgtti05']; $bgtti6 = $l['bgtti06']; 
		$bgtti7 = $l['bgtti07']; $bgtti8 = $l['bgtti08']; $bgtti9 = $l['bgtti09']; $bgtti10 = $l['bgtti10']; $bgtti11 = $l['bgtti11']; $bgtti12 = $l['bgtti12']; $bgttisd = $l['sbi']; }
		
if($akttlsd==0 or $luas_tmtl==0){$yieldtl=0;}else{$yieldtl=$luas_tmtl/$akttlsd;}
if($akttisd==0 or $luas_tmti==0){$yieldti=0;}else{$yieldti=$luas_tmti/$akttisd;}
if($bgttisd==0 or $luas_tmti==0){$yieldbg=0;}else{$yieldbg=$luas_tmti/$bgttisd;}
$data_aktti = array(); $data_akttl = array(); $data_bgtti = array();
array_push($data_aktti, array('aktti1'=>$aktti1,'aktti2'=>$aktti2,'aktti3'=>$aktti3,'aktti4'=>$aktti4,'aktti5'=>$aktti5,'aktti6'=>$aktti6,
						'aktti7'=>$aktti7,'aktti8'=>$aktti8,'aktti9'=>$aktti9,'aktti10'=>$aktti10,'aktti11'=>$aktti11,'aktti12'=>$aktti12 ));
array_push($data_akttl, array('akttl1'=>$akttl1,'akttl2'=>$akttl2,'akttl3'=>$akttl3,'akttl4'=>$akttl4,'akttl5'=>$akttl5,'akttl6'=>$akttl6,
						'akttl7'=>$akttl7,'akttl8'=>$akttl8,'akttl9'=>$akttl9,'akttl10'=>$akttl10,'akttl11'=>$akttl11,'akttl12'=>$akttl12 ));
array_push($data_bgtti, array('bgtti1'=>$bgtti1,'bgtti2'=>$bgtti2,'bgtti3'=>$bgtti3,'bgtti4'=>$bgtti4,'bgtti5'=>$bgtti5,'bgtti6'=>$bgtti6,
						'bgtti7'=>$bgtti7,'bgtti8'=>$bgtti8,'bgtti9'=>$bgtti9,'bgtti10'=>$bgtti10,'bgtti11'=>$bgtti11,'bgtti12'=>$bgtti12 ));						
												
if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(strlen($region)==4 and  substr($pu,0,3)=='REG' ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(strlen($region)==4 and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td class="td" style="position:sticky; left: 0; z-index: 2; vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>" rowspan="2"><?php echo uk($region); ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>" rowspan="2"><?php if($luas_tm==0){echo '';}else{echo number_format($luas_tm,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>" rowspan="2"><?php if($rut==0){echo '';}else{echo number_format($rut,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:left;background-color:<?php echo $bb ?>">Aktual <?php echo $thn2 ?></td>
<td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">Ton</td>
<?php $n=0; foreach($data_akttl as $key=>$v){ $n++;
echo '<td class="td" style="vertical-align:middle;text-align:right;background-color:'.$bb.'">'.number_format($v['akttl'.$n]).'</td>'; } ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($yieldtl==0){echo '';}else{echo number_format($yieldtl,0);} ?></td>
</tr>
<tr> 
<td class="td" style="vertical-align:middle;text-align:left;background-color:<?php echo $bb ?>">Aktual <?php echo $thn1 ?></td>
<td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">Ton</td>
<?php $n=0; foreach($data_aktti as $key=>$v){ $n++;
echo '<td class="td" style="vertical-align:middle;text-align:right;background-color:'.$bb.'">'.number_format($v['aktti'.$n]).'</td>'; } ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($yieldti==0){echo '';}else{echo number_format($yieldti,0);} ?></td>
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
var url = "../Excel/excel_tbl_pn_analisa_harian?pu=<?php echo $pu?>&pi=<?php echo $pi?>&pl=<?php echo $pl?>&ep=" + f;	
window.location.href = url; } }	
}); });
</script>  

<script>
$(document).ready(function () {	
	$("#pu").change(function(){
		  window.location = 'tbl_pn_analisa_harian.php?pu=' + $('#pu').val() + '&pi=' + $('#pi').val() + '&pl=' + $('#pl').val();// + 
	});
	
    var table = $('#example').DataTable( {
         "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "iDisplayLength": 50,
		//responsive: true,
		//paging: false,	   		
		bSort: false,
		fixedColumns: true,
		fixedColumns: {left: 3 },		
        fixedHeader: {
            header: true,
            footer: true
        }
    } );	
//=================================================	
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
    });
</script>
<link href="../JQuery/smoothness/jquery-ui-1.10.3.custom.css" rel="stylesheet">
<script src="../JQuery/jquery-ui-1.10.3.custom.js"></script>
<style type="text/css">div.ui-datepicker{font-size:16px; text-align:center; }</style> 
<script type="text/javascript">
$("#pu").select2();
$(function() {
	$('.monthYearPicker').datepicker({
		changeMonth: true, changeYear: true, showButtonPanel: true,
		dateFormat: 'MM yy'
	}).focus(function() {
		var thisCalendar = $(this);
		$('.ui-datepicker-calendar').detach();
		$('.ui-datepicker-close').click(function() {
var month = $("#ui-datepicker-div .ui-datepicker-month :selected").val();
var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val();
thisCalendar.datepicker('setDate', new Date(year, month, 1));
var b = Number(month)+1;
$('#bln').val(b);
$('#thn').val(year);
		});
	});
});
</script>
