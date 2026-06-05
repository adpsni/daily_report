<?php if(isset($_GET['c'])==1){include 'conn.php'; }else{include 'index.php';}  include 'fungsi.php';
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
if(isset($_GET['pi'])==''){$pi = date("d-m-Y",strtotime("-1 days",$time_sekarang));}else{$pi = date("d-m-Y",strtotime($_GET['pi']));}
if(isset($_GET['pl'])==''){$pl = date("d-m-Y",strtotime("-2 days",$time_sekarang));}else{$pl = date("d-m-Y",strtotime($_GET['pl']));}

$w0 = substr($pi,0,2);
$w1 = substr($pl,0,2);
$xb0 = substr($pi,3,2); $xb1 = substr($pl,3,2);
$thn1 = substr($pi,6,4); $thkt = substr($pl,6,4); 
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1);}else{$ptg1 = 'tgl'.$w0;}
if(substr($w1,0,1)==0){$ptg2 = 'tgl'.substr($w1,1);}else{$ptg2 = 'tgl'.$w1;}
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;}
if(substr($xb1,0,1)==0){$blkt = substr($xb1,1);}else{$blkt = $xb1;}
$bln = date('m', strtotime('-1 month', strtotime( $pi )));
if(substr($bln,0,1)==0){$bln2 = substr($bln,1);}else{$bln2 = $bln;}
$thn2 = date('Y', strtotime('-1 year', strtotime( $pi )));

$tsdhi = sdhi($w0);
$sbl = sdbl($bln1);

$cluster = array();
$cls = mysqli_query($conn, "SELECT * FROM db_trs_kel_unit group by cluster order by ord ASC ");
while ($sl = mysqli_fetch_array($cls)){ array_push($cluster,array('cluster'=>$sl['cluster'] )); }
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
                    <span class="input-group-text" id="inputGroupPrepend2">Unit  </span>
            <select name="pu" id="pu" class="form-control" style="width:75%">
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
                    <span class="input-group-text" id="inputGroupPrepend2">Tgl Hi</span>
                    <input type="text" name="pi" id="pi" class="form-select" value="<?php echo $pi ?>" maxlength="10" readonly />
                  </div>
                </div>

                <div class="col-2">
                  <button type="submit" class="btn btn-primary">Kalkulasi</button>
                </div>
                
                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputdown">Export</span>
                    <select id="export" class="form-select" aria-describedby="inputdown" >
                    <option value="" selected>--</option>
                    <option value="1">Indonesia</option>
                    <option value="2">English</option>
                    </select>   
                    <span class="input-group-text" >
                    <a id="download" name="download"><img src="../img/excel-icon.png" class="fa-align-center" style="cursor:pointer; width:20px; height:20px"></a></span>               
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
                                       
<section class="section">
<div class="row">
<div class="col-lg-12">
<div class="card">
<div class="card-body">
<h5><u>Rasio Solar Unit (Km/Ltr)</u> </h5>
<div id="Grafik-solar" style="height: 250px; max-width: 100%; margin: 0px auto;"></div>
<br>
<div class="table-responsive">        
<table id="<?php if(isset($_GET['c'])==1){ echo 'no';}else{ echo 'example2';} ?>" class="table-hover table-bordered" width="100%">
<thead class="bg-primary">
<tr class="text-white bg-primary" style="border: 1px solid black">
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Unit</th>
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Kelompok<br>Unit</th>
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Std<br>Rasio</th>
<?php
if($w0<=10){$wa = 1; $wb = 10;}else{$wa = $w0-9; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){$hari = $thn1.'-'.$bln1.'-'.$ms;
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
if($ml=='M' or $ml=='L'){$tm = '#F00'; $tm2='';}else{$tm=''; $tm2='';}
echo '<th class="bg-primary" style="vertical-align:middle;color:'.$tm.';background:'.$tm2.';text-align:center" colspan="3">'.hari($hari).'<br><strong>Tgl '.$ms.'</strong></th>'; } ?>
</tr>
<tr class="text-white bg-primary" style="border: 1px solid black">
<?php
if($w0<=10){$wa = 1; $wb = 10;}else{$wa = $w0-9; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){$hari = $thn1.'-'.$bln1.'-'.$ms;
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
if($ml=='M' or $ml=='L'){$tm = '#F00'; $tm2='';}else{$tm=''; $tm2='';}
echo '<th class="bg-primary" style="vertical-align:middle;color:'.$tm.';background:'.$tm2.';text-align:center">HM/KM</th>'; 
echo '<th class="bg-primary" style="vertical-align:middle;color:'.$tm.';background:'.$tm2.';text-align:center">BBM<br>(Ltr)</th>'; 
echo '<th class="bg-primary" style="vertical-align:middle;color:'.$tm.';background:'.$tm2.';text-align:center">Rasio</th>'; 
} ?>
</thead>
<tbody>							
<?php $no = 0;
if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where rank='LOK' or rank='REG' or rank='TRAKSI' order by reg,data_order ");	}
elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or lokasi='$pu' and rank='TRAKSI' order by reg,nama_region "); }
elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or  kelompok='$pu' and rank='TRAKSI' ");}
elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or ar='$pu' and rank='TRAKSI' ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu'  ");	}
while ($tp = mysqli_fetch_array($rg)){  $region = $tp['nama_region']; $no++; 
$tsum = tsum($region);

if(substr($region,0,3)=='BGA' or substr($region,0,3)=='REG' or substr($region,0,3)=='Are' or substr($region,0,3)=='KAL' or substr($region,0,3)=='RIA'){
	$hrt = hol_traksi($region);}else{ $hrt = 1;}
$jm = mysqli_query($conn, "SELECT sum($pb) as pb FROM db_traksi_target_bln WHERE tahun='$thn1' and ".$tsum." and id_detail='JAAB' ");	
while ($fr = mysqli_fetch_array($jm)){$jam_ab = $fr['pb']; }

if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(strlen($region)==4 and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';} ?>

<?php
//=======================================================
$harian = array();
if($w0<=10){$wa=1; $wb=10;}else{$wa=$w0-9; $wb=$w0;}
for($ms=$wa; $ms<=$wb; $ms++){ $hr = 'tgl'.$ms;
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
$result = mysqli_query($conn, "SELECT
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and id_detail='BMDT' and cluster>'' THEN $hr ELSE 0 END) AS bbm,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and id_detail='KMDT' and cluster>'' THEN $hr ELSE 0 END) AS kmd FROM db_trs_harian ");
while ($v = mysqli_fetch_array($result)){ $bbm = $v['bbm']; $kmd = $v['kmd']; }
if($bbm==0 or $kmd==0){$rasio =0;}else{$rasio = ($kmd/$bbm);}
//if($ml=='M' or $ml=='L'){$bbm=$km=$rasio='';}else{$bbm=$bbm; $km=$km; $rasio = $rasio;}
	array_push($harian, array("bbm" => $bbm, "kmd" => $kmd, "rasio" => $rasio, "hr" => $hr ));    } ?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo uk($region) ?></td>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">Total</td> 
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"></td> 
<?php foreach ($harian as $key=>$v){ ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;font-weight:bold"><?php if($v['bbm']==0){echo '';}else{echo ribu($v['bbm'],0);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;font-weight:bold"><?php if($v['kmd']==0){echo '';}else{echo ribu($v['kmd'],0);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;font-weight:bold;
background:<?php echo bg_grwn_slr($v['rasio']) ?>;color:<?php echo fn_font_slr($v['rasio']) ?>"><?php if($v['rasio']==0){echo '';}else{echo round($v['rasio'],2);} ?></td> 
<?php } ?>
 	  </tr> 
<?php foreach($cluster as $key=>$c){ 
?>      
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php //echo uk($region) ?></td>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo $c['cluster']; ?></td> 
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"></td>   
<?php foreach ($harian as $key=>$v){ $tgl = $v['hr'];
$result = mysqli_query($conn, "SELECT
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and id_detail='BMDT' and cluster='".$c['cluster']."' THEN $tgl ELSE 0 END) AS bbm,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and id_detail='KMDT' and cluster='".$c['cluster']."' THEN $tgl ELSE 0 END) AS kmd FROM db_trs_harian ");
while ($y = mysqli_fetch_array($result)){ $bbm = $y['bbm']; $kmd = $y['kmd']; }
if($bbm==0 or $kmd==0){$rasio =0;}else{$rasio = ($kmd/$bbm);}
?>  
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($bbm==0){echo '';}else{echo ribu($bbm,0);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($kmd==0){echo '';}else{echo ribu($kmd,0);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo bg_grwn_slr($rasio) ?>;color:<?php echo fn_font_slr($rasio) ?>"><?php if($rasio==0){echo '';}else{echo round($rasio,2);} ?></td> 
<?php } ?>
</tr>
<?php } ?>          
<?php } ?>
 </tbody>
</table>
</div></div></div>
</div></div></div></div></section>


<script type="text/javascript" src="canvasjs.min.js"></script>
<?php
$tgl_mulai2 = date("d-m-Y",strtotime ( '-31 day' , strtotime ( $pi ) )) ;
$tgl_akhir2 = date('t-m-Y', strtotime($tgl_mulai2));
$tgl_mulai1 = date('01-m-Y', strtotime($pi));
$tgl_akhir1 = date("d-m-Y", strtotime($pi));
if(substr(substr($tgl_mulai1,3,2),0,1)==0){$xbln1 = substr(substr($tgl_mulai1,3,2),1);}else{$xbln1 = substr($tgl_mulai1,3,2);}
if(substr(substr($tgl_mulai2,3,2),0,1)==0){$xbln2 = substr(substr($tgl_mulai2,3,2),1);}else{$xbln2 = substr($tgl_mulai2,3,2);}
$xthn1 = substr($tgl_mulai1,6,4); $xthn2 = substr($tgl_mulai2,6,4);

$tsum = tsum($pu);
$solar1 = array(); $solar2 = array();
$tbbm = array(); $tkmu = array(); $trso = array();
for($ms2 = substr($tgl_mulai2,0,2); $ms2<=substr($tgl_akhir2,0,2);$ms2++){	
$fr2 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$xthn2' and periode='$xbln2' and tgl='$ms2' and ket<>'M' and ket<>'L' ");	
while ($f2 = mysqli_fetch_array($fr2)){$result2[] = $f2; } }
for($ms1 = substr($tgl_mulai1,0,2); $ms1<=substr($tgl_akhir1,0,2);$ms1++){	
$fr1 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$xthn1' and periode='$xbln1' and tgl='$ms1' and ket<>'M' and ket<>'L' ");	
while ($f1 = mysqli_fetch_array($fr1)){$result1[] = $f1;   } }

foreach($result2 as $v2){	$akt = 'tgl'.$v2['tgl'];
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$xthn2' and periode='$xbln2' and tgl='".$v2['tgl']."' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
$Crh = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$xthn2' and periode='$xbln2' and ".$tsum." and status='Aktual' and id_detail='BMDT' and ket='DT' THEN $akt ELSE 0 END) AS bbm,
SUM(CASE WHEN tahun='$xthn2' and periode='$xbln2' and ".$tsum." and status='Aktual' and id_detail='KMDT' and ket='DT' THEN $akt ELSE 0 END) AS kmd
						FROM db_trs_harian ");		
while ($cr = mysqli_fetch_array($Crh)){
	$bbm = $cr['bbm']; $kmd = $cr['kmd'];
	if($bbm==0 or $kmd==0){$rasio = 0;}else{$rasio = ($kmd/$bbm);}
	if($ml==''){ array_push($solar2, array("tgl" => $v2['tgl'], "bbm" => round($bbm,0), "hmk" => round($kmd,0), "rasio" => round($rasio,2) )); }	
	} }
//--------------------------------------------------------------------  	
foreach($result1 as $v1){	$akt = 'tgl'.$v1['tgl'];
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$xthn1' and periode='$xbln1' and tgl='".$v1['tgl']."' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
$Crh = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$xthn1' and periode='$xbln1' and ".$tsum." and status='Aktual' and id_detail='BMDT' and ket='DT' THEN $akt ELSE 0 END) AS bbm,
SUM(CASE WHEN tahun='$xthn1' and periode='$xbln1' and ".$tsum." and status='Aktual' and id_detail='KMDT' and ket='DT' THEN $akt ELSE 0 END) AS kmd
						FROM db_trs_harian ");		
while ($cr = mysqli_fetch_array($Crh)){
	$bbm = $cr['bbm']; $kmd = $cr['kmd'];
	if($bbm==0 or $kmd==0){$rasio = 0;}else{$rasio = ($kmd/$bbm);}
	if($ml==''){ array_push($solar1, array("tgl" => $v1['tgl'], "bbm" => round($bbm,0), "hmk" => round($kmd,0), "rasio" => round($rasio,2) )); }	
	} }	
//--------------------------------------------------------------------     
 ?>

    <script>
        var options = {
          series: [{
          name: 'BBM',
          type: 'line',
          data: [<?php foreach($solar2 as $key=>$v2){echo $v2['bbm'].","; } foreach($solar1 as $key=>$v1){echo $v1['bbm'].","; } ?>]
        }, {
          name: 'Rasio',
          type: 'column',
          data: [<?php foreach($solar2 as $key=>$v2){echo $v2['rasio'].","; } foreach($solar1 as $key=>$v1){echo $v1['rasio'].","; } ?>]
        }],
        chart: { height: 350, type: 'line', stacked: false },
		toolbar: {show: false},
        dataLabels: { enabled: false },
        stroke: { width: [3, 0],curve: 'smooth' },
		colors: ['#4154f1', '#2eca6a'], //#2eca6a
        //title: { text: 'Pemakain BBM Solar', align: 'left', offsetX: 110 },
        xaxis: { categories: [<?php foreach($solar2 as $key=>$v2){echo $v2['tgl'].","; } foreach($solar1 as $key=>$v1){echo $v1['tgl'].","; } ?>], },
        yaxis: [
          {
            axisTicks: {  show: true, },
            axisBorder: { show: true,  color: '#008FFB'  },
            labels: { style: { colors: '#008FFB', } },
            title: { text: "BBM (Liter)",style: { color: '#008FFB',} },
            tooltip: { enabled: true } } ,
          {
            seriesName: 'Income', opposite: true, axisTicks: { show: true, },
            axisBorder: { show: true, color: '#00E396' },
            labels: { style: {colors: '#00E396', } },
            title: { text: "Rasio", style: { color: '#00E396', } },
          },
        ],
		// topRight, topLeft, bottomRight, bottomLeft
        //tooltip: { fixed: {   enabled: true,  position: 'topLeft',  offsetY: 30,  offsetX: 60 }, },
        legend: {position: 'top', horizontalAlign: 'left',  offsetX: 40 },
        grid: {yaxis: { lines: { show: false, } }, xaxis: { lines: { show: false, } } },		
        fill: {
          opacity: [0.85, 0.25, 1],
          gradient: {
            inverseColors: false,
            shade: 'light',
            type: "vertical",
            opacityFrom: 0.85,
            opacityTo: 0.55,
            stops: [0, 100, 100, 100]
          }
        },		

        plotOptions: { bar: { dataLabels: { orientation: 'vertical', position: 'top' } } },		
		dataLabels: { position: 'top', enabled: true, enabledOnSeries: [1], background: {enabled: false}, style: { fontSize: '11pt', colors: ['#000'] }, //, colors: ['#000']
    	horizontal: true, dropShadow: { enabled: false } },
        };

        var chart = new ApexCharts(document.querySelector("#Grafik-solar"), options);
        chart.render();
//============================						
    </script>

<script type="text/javascript">
$(document).ready(function(){
$('#download').click(function () {
f = document.getElementById('export').value;	
if(f==''){
document.getElementById('export').focus();
}else{
var url = "../Excel/excel_tbl_trs_solar?pu=<?php echo $pu?>&pi=<?php echo $pi?>&pl=<?php echo $pl?>&ep=" + f;	
window.location.href = url; }	
}); });
</script> 

<script>
$(document).ready(function () {	
    var table = $('#example2').DataTable( {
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
    });
</script>
<link href="../JQuery/smoothness/jquery-ui-1.10.3.custom.css" rel="stylesheet">
<script src="../JQuery/jquery-ui-1.10.3.custom.js"></script>
<style type="text/css">div.ui-datepicker{font-size:12px; text-align:center; }</style> 
<script type="text/javascript">
$("#pu").select2();
$(document).ready(function(){
    $( "#pi" ).datepicker({ dateFormat: "dd-mm-yy",changeMonth: true, changeYear: true,
	beforeShowDay: function(date) {
					if (date.getFullYear() <= 2023) { return [true, '']; } 
					else { return [false, '', 'Unavailable']; }
				},
        onClose: function() {
            var date2 = $('#pi').datepicker('getDate');
            date2.setDate(date2.getDate()-1)
            //$( "#pl" ).datepicker("setDate", date2);
        } });
});	
</script>