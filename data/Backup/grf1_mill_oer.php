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
?>
<main id="main" class="main">
<div class="pagetitle">
<h1>GRAFIK OER (%)</h1>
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
                
              </form>
</div></div>   
<br>  

             
<section class="section">
<div class="row">
<?php  
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln2' and ket<>'M' and ket<>'L' ");	
while ($fr = mysqli_fetch_array($fr0)){$result1[] = $fr; }
for($ms = 1; $ms<=$w0;$ms++){	
$fr1 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' and ket<>'M' and ket<>'L'  ");	
while ($fr2 = mysqli_fetch_array($fr1)){$result2[] = $fr2;   } }
$i=0;
if($pu=='BGA'){	$rg = mysqli_query($conn, "SELECT * FROM db_region where em='BGA' or em='MILL' order by reg,rank ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
	$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='MILL') order by data_order,kelompok  ");	}elseif(substr($pu,0,3)=='REG'){
	$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or (rank='MILL' and reg='$pu') order by data_order,kelompok  ");	
}elseif(substr($pu,0,4)=='Area'){$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (kelompok='$pu' and em='MILL') ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
	$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");	}		
while ($nrg = mysqli_fetch_array($rg)){$region = $nrg['nama_region']; 
if(substr($region,0,3)<>'BGA' or substr($region,0,3)<>'REG' or substr($region,0,3)<>'ARE' or substr($region,0,3)<>'KAL' or substr($region,0,3)<>'RIA'){
if(strlen($region)==4){$est='LEFT(estate,4)';}else{$est = 'estate';} }else{$est='estate'; }
if(substr($region,0,3)=='BGA'){ $esum = "id_area>'' "; $msum = "id_area>'' "; $tsum = "id_area>'' ";}
elseif(substr($region,0,3)=='KAL' or substr($region,0,3)=='RIA'){ $esum = "id_lokasi='".$region."'"; $msum = "id_lokasi='".$region."'";  $tsum = "id_lokasi='".$region."'";}
elseif(substr($region,0,3)=='REG'){ $esum = "id_region='".$region."'"; $msum = "id_region='".$region."'"; $tsum = "id_region='".$region."'";}
elseif(substr($region,0,3)=='Are'){ $esum = "id_area='".$region."'"; $msum = "id_area='".$region."'"; $tsum = "id_area='".$region."'";}
else{$esum = $est."='".$region."'"; $msum = "mill='".$region."'"; $tsum = "traksi='".$region."'";}

echo '
<div class="col-lg-4">
<div class="card">
<div class="card-body">
<h5 class="card-title"><strong>Trend OER ('.uk($region).')</strong></h5>
<canvas id="grf'.$i.'"></canvas>
</div></div></div>';    ?>
  
  <script>
if ($("#grf<?php echo $i ?>").length) {
var ctx = document.getElementById("grf<?php echo $i ?>").getContext("2d");
var myChart = new Chart(ctx, {
type: "line",
data: {
labels: [<?php 
//foreach($result1 as $Atg){ echo $Atg['tgl'].','; } foreach($result2 as $Btg){ echo $Btg['tgl'].','; } 
	foreach($result1 as $a1){ $act1 = 'tgl'.$a1['tgl']; 
	$ac1 = mysqli_query($conn, "SELECT sum($act1) as act1 FROM db_mill WHERE tahun='$thn1' and periode='$bln2' and mill='$region' and ket='Aktual' and detail='OER %' "); 
	while ($nb1 = mysqli_fetch_array($ac1)){ if($nb1['act1']>0){echo str_replace("tgl","",$act1).',';} } } 
	foreach($result2 as $a2){ $act2 = 'tgl'.$a2['tgl'];
	$ac2 = mysqli_query($conn, "SELECT sum($act2) as act2 FROM db_mill WHERE tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='OER %' ");	
	while ($nb2 = mysqli_fetch_array($ac2)){ if($nb2['act2']>0){echo str_replace("tgl","",$act2).',';} } }
?>],
datasets: [
{label: "Budget",
	data: [<?php 
	foreach($result1 as $Atg1){ $tact1 = 'tgl'.$Atg1['tgl']; 
	$Aact1 = mysqli_query($conn, "SELECT sum(tgl1) as Ahs1 FROM db_mill WHERE tahun='$thn1' and periode='1' and mill='$region' and ket='Budget' and detail='OER %' "); 
	while ($Anb1 = mysqli_fetch_array($Aact1)){ if($Anb1['Ahs1']>0){echo round($Anb1['Ahs1'],2).',';} } } 
	foreach($result2 as $Atg2){ $tact2 = 'tgl'.$Atg1['tgl'];
	$Aact2 = mysqli_query($conn, "SELECT sum(tgl1) as Ahs2 FROM db_mill WHERE tahun='$thn1' and periode='1' and mill='$region' and ket='Budget' and detail='OER %' ");	
	while ($Anb2 = mysqli_fetch_array($Aact2)){ if($Anb2['Ahs2']>0){echo round($Anb2['Ahs2'],2).',';}  } } ?>],
	backgroundColor: "rgba(255, 64, 123,0)",
	borderColor: "rgba(255, 64, 123,1)",
	pointRadius: 0, borderWidth: 6 }, 
{label: "Aktual",
	data: [<?php 
	foreach($result1 as $Atg3){ $tact3 = 'tgl'.$Atg3['tgl']; 
	$Aact3 = mysqli_query($conn, "SELECT sum($tact3) as Ahs3 FROM db_mill WHERE tahun='$thn1' and periode='$bln2' and mill='$region' and ket='Aktual' and detail='OER %' "); 
	while ($Anb3 = mysqli_fetch_array($Aact3)){ if($Anb3['Ahs3']>0){echo round($Anb3['Ahs3'],2).',';} } } 
	foreach($result2 as $Atg4){ $tact4 = 'tgl'.$Atg4['tgl'];
	$Aact4 = mysqli_query($conn, "SELECT sum($tact4) as Ahs4 FROM db_mill WHERE tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='OER %' ");	
	while ($Anb4 = mysqli_fetch_array($Aact4)){ if($Anb4['Ahs4']>0){echo round($Anb4['Ahs4'],2).',';} } } ?>],
	backgroundColor: "rgba(0, 0, 255,0.1)",
	borderColor: "rgba(89, 105, 255,1)",
	pointRadius: 4, borderWidth: 5 },
		  ] },

options: {
responsive: true,	
axisY: {viewportMaximum: 30,  viewportMinimum: 19 },
tooltips: {mode: 'index',intersect: false, 
//axisY: {viewportMaximum: 30,  viewportMinimum: 19 },
//callbacks: {label: function(tooltipItem, data) {return currency(tooltipItem.yLabel,'.');}} 
},
hover: {mode: 'nearest',intersect: false},
legend: {display: true, position: "top",
} }				
		
		 }); }	
  </script>   
   <?php $i++;  }  ?>
</div></div></section>
