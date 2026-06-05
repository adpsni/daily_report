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
if(isset($_GET['shw'])==''){$shw = 'Jam';}else{$shw = $_GET['shw'];}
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
if($w0<=10){$wa=1; $wb=10;}else{$wa=1; $wb=$w0;}

if($bln1=='1'){  	  $bg1='b1';$bt1=1; $bg2='b2';$bt2=2; $bg3='b3';$bt3=3; 
}elseif($bln1=='2'){  $bg1='b1';$bt1=1; $bg2='b2';$bt2=2; $bg3='b3';$bt3=3; 
}elseif($bln1=='3'){  $bg1='b1';$bt1=1; $bg2='b2';$bt2=2; $bg3='b3';$bt3=3; 
}elseif($bln1=='4'){  $bg1='b1';$bt1=1; $bg2='b2';$bt2=2; $bg3='b3';$bt3=3; 
}elseif($bln1=='5'){  $bg1='b2';$bt1=2; $bg2='b3';$bt2=3; $bg3='b4';$bt3=4; 
}elseif($bln1=='6'){  $bg1='b3';$bt1=3; $bg2='b4';$bt2=4; $bg3='b5';$bt3=5; 
}elseif($bln1=='7'){  $bg1='b4';$bt1=4; $bg2='b5';$bt2=5; $bg3='b6';$bt3=6; 
}elseif($bln1=='8'){  $bg1='b5';$bt1=5; $bg2='b6';$bt2=6; $bg3='b7';$bt3=7; 
}elseif($bln1=='9'){  $bg1='b6';$bt1=6; $bg2='b7';$bt2=7; $bg3='b8';$bt3=8; 
}elseif($bln1=='10'){  $bg1='b7';$bt1=7; $bg2='b8';$bt2=8; $bg3='b9';$bt3=9; 
}elseif($bln1=='11'){  $bg1='b8';$bt1=8; $bg2='b9';$bt2=9; $bg3='b10';$bt3=10; 
}elseif($bln1=='12'){  $bg1='b9';$bt1=9; $bg2='b10';$bt2=10; $bg3='b11';$bt3=11; } 
//================================================
$ril = $thn1.'-'.$xb0.'-'.$w0;
$jam_detail = array();
for($ms=1; $ms<=12;$ms++){ $ja = ($ms*2)-2;
	if($ms==1){$jama = 0; $jamb=2;}
elseif($ms==2){$jama = 2; $jamb=4;}
elseif($ms==3){$jama = 4; $jamb=6;}
elseif($ms==4){$jama = 6; $jamb=8;}
elseif($ms==5){$jama = 8; $jamb=10;}
elseif($ms==6){$jama = 10;$jamb=12;}
elseif($ms==7){$jama = 12;$jamb=14;}
elseif($ms==8){$jama = 14;$jamb=16;}
elseif($ms==9){$jama = 16;$jamb=18;}
elseif($ms==10){$jama = 18;$jamb=20;}
elseif($ms==11){$jama = 20;$jamb=22;}
elseif($ms==12){$jama = 22;$jamb=24;}
if($ms==12){$jb='00';}else{$jb = $ms*2;}
array_push($jam_detail, array("whr" => "hour(dateout)>='$jama' AND hour(dateout)<'$jamb' and left(dateout,10)='$ril'", "tgl" => $ja.'.01<br>'.$jb.'.00', "wrn" => "#FFF", "bgn" => "" ));
}

$tgl_detail = array();
for($ms = $wa; $ms<=$wb;$ms++){ if($ms<=9){$ms1='0'.$ms;}else{$ms1=$ms;} $ltgl = $thn1.'-'.$xb0.'-'.$ms1;
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$tgl = $fr['ket']; 
if($tgl=='M' or $tgl=='L'){$wrn = '#F00'; $bgn='';}else{$wrn='#FFF'; $bgn='';}	
	array_push($tgl_detail, array("whr" => "left(dateout,10)='$ltgl'", "tgl" => $ms, "wrn" => $wrn, "bgn" => $bgn ));
}
}
if($shw=='Tanggal'){
	$data_show = $tgl_detail;
	$ket = 'Tanggal';
	$r = 0;
	$colspan = $wb;
	}else{ 
	$data_show = $jam_detail;
	$ket = 'Jam';
	$r = 0;
	$colspan = 12;
	}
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
            <select name="pu" id="pu" class="form-select" style="width:75%">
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

                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Show</span>
                    <select name="shw" id="shw" class="form-select" aria-describedby="inputGroupPrepend2">
                    <option value="<?php echo $shw ?>"  selected><?php echo $shw ?></option>
                    <option value="Tanggal" <?php if($shw == 'Tanggal'){ echo 'disabled';}else{echo'';} ?> >Tanggal</option>
                    <option value="Jam" <?php if($shw == 'Jam'){ echo 'disabled';}else{echo'';} ?> >Jam</option>
                    </select>                    
                  </div>
                </div>  
                
                <div class="col-2">
                  <button type="submit" class="btn btn-primary">Kalkulasi</button>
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
<div class="card"><div class="card-body">
<div class="table-responsive">        
<table id="<?php if(isset($_GET['c'])==1){ echo 'no';}else{ echo 'example';} ?>" class="table-hover table-bordered" width="100%">
<thead class="bg-primary">
<tr class="text-white bg-primary" style="border: 1px solid black">
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Unit</th>
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center;" rowspan="2">Unit<br>Angkut</th>
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center;" rowspan="2">Ket</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="<?php echo $colspan ?>"><?php echo $ket ?></th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="2"><?php if($shw=='Jam'){echo 'Total<br>Hi';}else{echo 'Total<br>sdHi';} ?></th>
<tr>
<?php
foreach($data_show as $key=>$val){ $hari = $thn1.'-'.$bln1.'-'.$val['tgl'];
if($shw=='Tanggal'){$hr = hari($hari).'<br>';}else{$hr='';}
echo '<th class="text-white bg-primary" style="vertical-align:middle;color:'.$val['wrn'].';background:'.$val['bgn'].';text-align:center;">'.$hr.$val['tgl'].'</th>'; } ?>
</thead>
<tbody>							
<?php $no = 0;
if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where em='BGA' or em='REGION' order by bg ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='ESTATE') order by data_order,kelompok "); 
}elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or (rank='ESTATE' and reg='$pu') order by data_order,kelompok ");
}elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (ar='$pu' and em='ESTATE') or (ar='$pu' and em='DIVISI' and kkr='AKTIF') order by ar ");
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (traksi='$pu' and rank='ESTATE')  ");	}
while ($tp = mysqli_fetch_array($rg)){ $region = $tp['nama_region']; $no++;
if(substr($region,3,1)=='T'){$tsum = tsum($region);}else{$tsum = esum($region);}
if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(strlen($region)==4 and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}

$data_detail = array(); $rint = $rext = $t_intn_sd = $t_extn_sd = $r_intn_sd = $r_extn_sd = 0;
foreach($data_show as $key=>$v1){
$data = mysqli_query($conn, "SELECT 
SUM(CASE WHEN ".$tsum." and left(kendaraan,2)='DT' and ".$v1['whr']." THEN netto ELSE 0 END) AS intn, 
SUM(CASE WHEN ".$tsum." and left(kendaraan,2)<>'DT' and ".$v1['whr']." THEN netto ELSE 0 END) AS extn,
SUM(CASE WHEN ".$tsum." and left(kendaraan,2)='DT' and ".$v1['whr']." THEN 1 ELSE 0 END) AS rintn,
SUM(CASE WHEN ".$tsum." and left(kendaraan,2)<>'DT' and ".$v1['whr']." THEN 1 ELSE 0 END) AS rextn
FROM db_produksi_btec ");
while ($row = mysqli_fetch_array($data)){ 
			$t_intn = $row['intn']*1000; 		$t_extn = $row['extn']*1000; 
			$r_intn = $row['rintn']; 			$r_extn = $row['rextn']; 
			$t_intn_sd += $row['intn']*1000; 	$t_extn_sd += $row['intn']*1000;
			$r_intn_sd += $row['rintn']; 		$r_extn_sd += $row['rextn'];
	array_push($data_detail, array("hrint" => $t_intn, "hrext" => $t_extn, "rtint" => $r_intn, "rtext" => $r_extn )); } 		
}
?>
<tr style="border: 1px solid black">
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo uk($region) ?></td>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">Internal</td>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">Kg</td>
<?php foreach($data_detail as $key=>$y){ ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($y['hrint']==0){echo '';}else{echo ribu($y['hrint'],0);} ?></td> 
<?php } ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($t_intn_sd==0){echo '';}else{echo ribu($t_intn_sd,0);} ?></td> 

<tr>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:<?php echo $bb ?>"><?php echo uk($region) ?></td> 
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:<?php echo $bb ?>">Internal</td>     
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:#00F">Rit</td>
<?php foreach($data_detail as $key=>$y){ ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;color:#00F">
<?php if($y['rtint']==0){echo '';}else{echo ribu($y['rtint'],0);} ?></td> 
<?php } ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;color:#00F">
<?php if($r_intn_sd==0){echo '';}else{echo ribu($r_intn_sd,0);} ?></td> 
	   
<tr>	
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:<?php echo $bb ?>"><?php echo uk($region) ?></td> 
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">Eksternal</td>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">Kg</td>
<?php foreach($data_detail as $key=>$y){ ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($y['hrext']==0){echo '';}else{echo ribu($y['hrext'],0);} ?></td> 
<?php } ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($t_extn_sd==0){echo '';}else{echo ribu($t_extn_sd,0);} ?></td> 

<tr>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:<?php echo $bb ?>"><?php echo uk($region) ?></td> 
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:<?php echo $bb ?>">Eksternal</td>  
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:#00F">Rit</td>
<?php foreach($data_detail as $key=>$y){ ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;color:#00F">
<?php if($y['rtext']==0){echo '';}else{echo ribu($y['rtext'],0);} ?></td> 
<?php } ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;color:#00F">
<?php if($r_extn_sd==0){echo '';}else{echo ribu($r_extn_sd,0);} ?></td> 

<tr>	
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:<?php echo $bb ?>"><?php echo uk($region) ?></td> 
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;font-weight:bold;text-align:center;background-color:<?php echo $bb ?>">Total</td>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;font-weight:bold;text-align:center;background-color:<?php echo $bb ?>">Kg</td>
<?php foreach($data_detail as $key=>$y){ ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($y['hrint']+$y['hrext']==0){echo '';}else{echo ribu($y['hrint']+$y['hrext'],0);} ?></td> 
<?php } ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($t_intn_sd+$t_extn_sd==0){echo '';}else{echo ribu($t_intn_sd+$t_extn_sd,0);} ?></td> 

<tr>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:<?php echo $bb ?>"><?php echo uk($region) ?></td> 
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:<?php echo $bb ?>">Total</td>  
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;font-weight:bold;text-align:center;background-color:<?php echo $bb ?>;color:#00F">Rit</td>
<?php foreach($data_detail as $key=>$y){ ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;font-weight:bold;color:#00F">
<?php if($y['rtint']+$y['rtext']==0){echo '';}else{echo ribu($y['rtint']+$y['rtext'],0);} ?></td> 
<?php } ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;font-weight:bold;color:#00F">
<?php if($r_intn_sd+$r_extn_sd==0){echo '';}else{echo ribu($r_intn_sd+$r_extn_sd,0);} ?></td> 
<?php }
 ?>
 </tr>
 </tbody>
</table>
</div>
</div></div></div>

</div></section>

<script>
$(document).ready(function () {
    var table = $('#example').DataTable( {
        "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "iDisplayLength": 50,		
		paging: false,	   		
		bSort: false,
		fixedColumns: {left: 2 }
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