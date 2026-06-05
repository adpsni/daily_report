<?php  include 'index.php';  include 'fungsi.php'; 
$time_sekarang = time();	     
$time_sekarang = time();	     
$skr = date("Y-m-d",strtotime("-0 days",$time_sekarang));
$sekarang = substr($skr,5,2);

if(isset($_GET['btec'])==''){$pi = '';}else{$pi = $_GET['btec'];}
//if($pi==''){$pi = date("Y-m-d",strtotime("-0 days",$time_sekarang));}else{$pi = $pi;}
$w0 = substr($pi,8,2);
$xb0 = substr($pi,5,2); 
$thn1 = substr($pi,0,4);
$date_real = $thn1.'-'.$xb0.'-'.$w0;
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1); $dy = substr($w0,1);}else{$ptg1 = 'tgl'.$w0; $dy = $w0;}
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;}
//DEFINE('REFRESH_EVERY_X_SECOND', 15); //3600
?>
<main id="main" class="main">
<div class="pagetitle">
<h1>Tarik Data [btec.bumitama.com]</h1>
<nav><ol class="breadcrumb">
</ol></nav></div><!-- End Page Title -->

<style type="text/css" title="currentStyle">
			@import "../media/media_datatable/css/demo_page.css";
			@import "../media/media_datatable/css/demo_table.css";
			@import "../media/media_datatable/examples_support/syntax/css/shCore.css";
		</style>                                      
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/js/jquery.js"></script>
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/media_FixedColumns/js/FixedColumns.js"></script>  
<script type="text/javascript" language="javascript" src="../media/media_datatable/examples_support/syntax/js/shCore.js"></script>  
<style type="text/css">
.table { font-family: arial, sans-serif;
 /* border-collapse: collapse; */
}
.th {
/*  width: 126px; */
  height: 20px; padding: 0px 16px; text-align: left; background-color: #fafafa; }
.td { height: 20px; max-height: 56px; overflow: hidden; border-bottom: 2px solid #dddddd; border-left: 2px solid #dddddd; font-size:12px}
.pink_color {background-color: pink;}
.table_wrapper { position: relative;}
.table_scroll {  height: 73vh; overflow: auto;}
.table_wrapper table { width: 100%;}
.table_wrapper table thead th .text { position: absolute; z-index: 2;}
.tableFixHead{  overflow: auto; height: 70vh; }
.tableFixHead thead th { position: sticky; top: 0; z-index: 1; }
@media only screen and (min-width: 1440px) {
  .table_scroll { height: 77vh; overflow: auto; } }
  
.table-responsive>.fixed-column {
    position: absolute;
    display: inline-block;
    width: auto;
    border-right: 2px solid #ddd;
	border-bottom: 2px solid #dddddd; border-left: 2px solid #dddddd;
    background:#FFF;}
@media(min-width:768px) {
    .table-responsive>.fixed-column {
        display: none; } }  
</style>

<div class="row"><div class="col-lg-12">
              <!-- Browser Default Validation -->
              <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" >

                </div>  
                               
                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Tgl Hi  </span>
                    <input type="date" name="btec" id="btec" value="<?php echo $pi ?>" class="form-control" aria-describedby="inputGroupPrepend2" >
                  </div>
                </div>
                

                <div class="col-2">
                  <button type="submit" name="ambil" id="ambil" class="btn btn-primary">Ambil Data</button>
                </div>

                <div class="col-2">
                  <button type="submit" name="proses" id="proses" class="btn btn-success" disabled>Sinkron Db_produksi</button>
                </div>
                                                
              </form>
</div></div>  
<br> 
<div id="progress" class="progress-bar" role="progressbar" style="width:590px;border:1px solid #ccc;"></div>
<div id="isian"></div> 
<br> 
<?php 
if(isset($_GET['ambil'])){
$start = microtime(true);	

//GET BTEC	
$total_tonase = 0;		
$mill2 = array();
$per_mill2 = array();
$gm = mysqli_query($conn, "SELECT * FROM db_region WHERE rank='MILL' order by nama_region  ");	
while ($m = mysqli_fetch_array($gm)) { array_push($mill2, array("mill" => $m['nama_region'] ));  }

$api_bearer		= "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE3MzcyNzY1NjIsImlzcyI6Imh0dHA6Ly9sb2NhbGhvc3Q6NTAwNSIsImF1ZCI6Imh0dHA6Ly9sb2NhbGhvc3Q6NTAwNSJ9.oPGZ5GIaWbS4UY01lA5lcbkSS2ZDPyma91U6SXQbfvA";
$mh_btec2 = curl_multi_init();
$headers = array('Authorization: Bearer '.$GLOBALS['api_bearer']);	

foreach($mill2 as $key=>$val){
$db_btec2 = curl_init();	
curl_setopt($db_btec2, CURLOPT_URL			, 'http://btec.bumitama.com:5005/api/getkanban/'.$pi.'/'.$val['mill']);
curl_setopt($db_btec2, CURLOPT_RETURNTRANSFER	, 1);
curl_setopt($db_btec2, CURLOPT_HTTPHEADER		, $headers);
curl_multi_add_handle($mh_btec2,$db_btec2);	
//}
		
$running2=null;
do { curl_multi_exec($mh_btec2,$running2); } while ($running2 > 0);
$result_btec2 =  json_decode(curl_multi_getcontent($db_btec2),true);
foreach($result_btec2 as $key=>$val){
	if(	substr($val['dateout'],0,10)==$real_date and strlen($val['unitcode'])==4 ){	
	 array_push($per_mill2, array(
						"millcode" => $val['millcode'],
						"ticketnO2" => $val['ticketnO2'],
						"spbno" => $val['spbno'],
						"unigp" => $val['unigp'],
						"unirg" => $val['unirg'],
						"uniar" => $val['uniar'],
						"unitcode" => $val['unitcode'],
						"divcode" => $val['divcode'],
						"vehnocode" => $val['vehnocode'],
						"driver" => $val['driver'],
						"datein" => $val['datein'],
						"dateout" => $val['dateout'],
						"weI1ST" => $val['weI1ST'],
						"weI2ND" => $val['weI2ND'],
						"netto" => $val['netto'] ));	
	}
}	
	
}
curl_multi_close($mh_btec2);
//print_r($result_btec2);
			

//INSERT DAN UPDATE KE TABLE db_produksi_aktual_harian		
$udt = $total_tonase = 0;
foreach ($per_mill2 as $key=>$val){ $udt++;
$percent = intval($udt/count($per_mill2) * 100)."%";	
$mill = $val['millcode'];
$ticketnO2 = $val['ticketnO2'];
$datein = $val['datein'];
$dateout = $val['dateout'];
$tgl_btec = substr($val['dateout'],0,10);
$div_btec = $val['unitcode'].$val['divcode'];
$kendaraan = $val['vehnocode'];
$wei1st = $val['weI1ST']/1000;
$wei2nd = $val['weI2ND']/1000;
$netto_data = $val['netto']/1000;
$div_data = substr($div_btec,0,4).substr($div_btec,5,1); 
$db_hasil=mysqli_query($conn, "select * from db_region where nama_region='$div_data' ");
while($row_hsl = mysqli_fetch_array($db_hasil)) {	$id_area = $row_hsl['ar']; $id_region = $row_hsl['rg']; $id_lokasi = $row_hsl['lokasi']; $status = $row_hsl['reg']; }

		$trs = mysqli_query($conn,"SELECT * FROM db_region where ar='$id_area' and rank='TRAKSI' ");
		while($rt = mysqli_fetch_array($trs)) { $traksi_est = $rt['nama_region']; }		
$cari = mysqli_query($conn, "SELECT * FROM db_produksi_btec where ticket='$ticketnO2' ");
if((mysqli_num_rows($cari)>0  or mysqli_num_rows($cari)==0) and strlen($div_btec)>0 and $tgl_btec == $pi){$total_tonase += $netto_data;}
$print_total = number_format($total_tonase,0);
if(mysqli_num_rows($cari)>0 and strlen($div_btec)>0 and $tgl_btec == $pi){
		echo '<script language="javascript">
		document.getElementById("progress").innerHTML="<div style=\"width: '.$percent.'; height:25px; background-color:#006;\">'.$percent.'</div>";
		document.getElementById("isian").innerHTML="Update : '.$tgl_btec.' | '.$div_data.' | '.round($netto_data,2).'/ '.$print_total.' ton => ('.$udt.' dari '.count($per_mill2).')";</script>';	
		mysqli_query($conn,"update db_produksi_btec set mill='$mill',wei1st='$wei1st',wei2nd='$wei2nd',netto='$netto_data' where ticket='$ticketnO2' ");
}elseif(mysqli_num_rows($cari)==0 and strlen($div_btec)>0 and $tgl_btec == $pi){
		echo '<script language="javascript">
		document.getElementById("progress").innerHTML="<div style=\"width: '.$percent.'; height:25px; background-color:#006;\">'.$percent.'</div>";
		document.getElementById("isian").innerHTML="Insert : '.$tgl_btec.' | '.$div_data.' | '.round($netto_data,2).'/ '.$print_total.' ton => ('.$udt.' dari '.count($per_mill2).')";</script>';		
		mysqli_query($conn,"INSERT INTO db_produksi_btec (ticket,datein,dateout,mill,traksi,estate,status,id_area,id_region,id_lokasi,kendaraan,wei1st,wei2nd,netto ) VALUES 
					('$ticketnO2','$datein','$dateout','$mill','$traksi_est','$div_data','$status','$id_area','$id_region','$id_lokasi','$kendaraan','$wei1st','$wei2nd','$netto_data' );");
  } 
}
//=======================================
$stop = microtime(true);
$durasi = $stop - $start;
//=======================================
echo '<script language="javascript">document.getElementById("progress").innerHTML="<div style=\"width:100%; height:25px; background-color:#006;\">100%</div>";</script>';	
echo '<script language="javascript">alert("Proses ambil data dari [btec.bumitama.com] selesai...");</script>';
} 

//mysqli_query($conn,"update db_produksi_aktual_harian set ".$ptg1."='' where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='PRDT' ");
if(isset($_GET['proses'])){

for($loop=$w0;$loop>=1;$loop--){
if($loop<=9){$lp='0'.$loop;}else{$lp=$loop;} $date_loop = $thn1.'-'.$xb0.'-'.$lp;	$tgl_update = 'tgl'.$loop;
$est_prd = array(); $udt = 0; $total_tonase=0;	
$db_produksi=mysqli_query($conn, "select estate,sum(netto) as netto from db_produksi_btec where year(dateout)='$thn1' and month(dateout)='$bln1' and day(dateout)='$loop' group by estate ");
while($row_prd = mysqli_fetch_array($db_produksi)) { array_push($est_prd, array("v" => $row_prd['estate'],"n" => $row_prd['netto'] ));  }
foreach ($est_prd as $key=>$val){ $udt++;
$bt_estate = $val['v'];
$bt_netto = $val['n'];
$percent = intval($udt/count($est_prd) * 100)."%";

$db_id=mysqli_query($conn, "select * from db_region where nama_region='$bt_estate' ");
while($row_hsl = mysqli_fetch_array($db_id)) {	$id_area = $row_hsl['ar']; $id_region = $row_hsl['rg']; $id_lokasi = $row_hsl['lokasi']; $status = $row_hsl['reg']; }

$cek = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and estate='$bt_estate' and ket='Aktual' and id_detail='PRDT' ");
$total_tonase += $bt_netto;
$print_total = number_format($total_tonase,0);
if(mysqli_num_rows($cek)>0){
		echo '<script language="javascript">
		document.getElementById("progress").innerHTML="<div style=\"width: '.$percent.'; height:25px; background-color:#006;\">'.$percent.'</div>";
		document.getElementById("isian").innerHTML="Update : '.$date_loop.' | '.$bt_estate.' | '.round($bt_netto,2).'/ '.$print_total.' ton => ('.$udt.' dari '.count($est_prd).')";</script>';	
mysqli_query($conn,"update db_produksi_aktual_harian set ".$tgl_update."='$bt_netto' where tahun='$thn1' and periode='$bln1' and estate='$bt_estate' and ket='Aktual' and id_detail='PRDT' ");
}elseif(mysqli_num_rows($cek)==0){
		echo '<script language="javascript">
		document.getElementById("progress").innerHTML="<div style=\"width: '.$percent.'; height:25px; background-color:#006;\">'.$percent.'</div>";
		document.getElementById("isian").innerHTML="Insert : '.$date_loop.' | '.$bt_estate.' | '.round($bt_netto,2).'/ '.$print_total.' ton => ('.$udt.' dari '.count($est_prd).')";</script>';		
mysqli_query($conn,"INSERT INTO db_produksi_aktual_harian (tahun,periode,estate,id_area,id_region,id_lokasi,ket,id_detail,detail,status,".$tgl_update." ) VALUES 
			('$thn1','$bln1','$bt_estate','$id_area','$id_region','$id_lokasi','Aktual','PRDT','Produksi (Ton)','$status','$bt_netto' );");	
} // end while
} // end foreach
} // end for
echo '<script language="javascript">document.getElementById("progress").innerHTML="<div style=\"width:100%; height:25px; background-color:#006;\">100%</div>";</script>';	
echo '<script language="javascript">alert("Proses Sinkron Produksi Harian selesai...");</script>';
} // end isset
//echo "<br>This page will reload every ".REFRESH_EVERY_X_SECOND." seconds</br>";	
//echo "<br>Durasi Update : ".number_format($durasi,2,",","."). " detik</br>";	

		echo '                                       
<section class="section"><div class="row">
<div class="col-lg-12">
<div class="card"><div class="card-body">
<br>
<div style="padding-top: 3px;">
    <div class="table_wrapper">
        <div class="tableFixHead">
            <table class="table">
<thead>
		<th class="text th" style="position: sticky;left: 0; z-index: 3;text-align:center; background-color:#00F;vertical-align:middle;color:#FFF">UNIT</th>
		<th class="text th" style="vertical-align:middle;text-align:center; background-color:#00F;color:#FFF">WEI1ST</th>
		<th class="text th" style="vertical-align:middle;text-align:center; background-color:#00F;color:#FFF">WEI2ND</th>
		<th class="text th" style="vertical-align:middle;text-align:center; background-color:#00F;color:#FFF">NETTO</th>
		<th class="text th" style="vertical-align:middle;text-align:center; background-color:#00F;color:#FFF">RIT</th></tr>';
			
			echo '<tr>
			<td style="position:sticky; left: 0; z-index: 2;text-align:center"></td>
			<td class="td" style="text-align:right"></td>
			<td class="td" style="text-align:right"></td>
			<td class="td" style="text-align:right"></td>
			<td class="td" style="text-align:right"></td>
			</tr>';
		echo '</table>';
		echo '</div></div></div>
		</div></div></div></div></section>';	
			
?>
		