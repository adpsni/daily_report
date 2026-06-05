<?php  include 'index.php';  include 'fungsi.php'; 
$time_sekarang = time();	     
$time_sekarang = time();	     
$skr = date("Y-m-d",strtotime("-0 days",$time_sekarang));
$sekarang = substr($skr,5,2);

if(isset($_GET['bln'])){$bln = $_GET['bln'];}else{$bln='';}
if(isset($_GET['thn'])){$thn1 = $_GET['thn'];}else{$thn1 =  substr($skr,0,4);}
if(substr(substr($skr,5,2),0,1)==0){$bulan = substr(substr($skr,5,2),1);}else{$bulan = substr($skr,5,2);}
if(isset($_GET['bln'])){$bln1 = $bln;}else{$bln1 = $bulan;}
if($bln1==10){$periode ='OKTOBER';}elseif($bln1==11){$periode ='NOVEMBER';}elseif($bln1==12){$periode ='DESEMBER';}
else{$periode = bulan_angka($bln1);}
$tgl_awal = '2022-'.$sekarang.'-01';
DEFINE('REFRESH_EVERY_X_SECOND', 15); //3600
?>
<main id="main" class="main">
<div class="pagetitle">
<h1>Tarik Data Kanban</h1>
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

<div class="col-md-2"><div class="input-group">
<span class="input-group-text" id="inputGroupPrepend2">Bulan</span> 
<select id="bln" name="bln" aria-describedby="inputGroupPrepend2" class="form-control" required >
            <option value="<?php echo $bln1 ?>"  selected><?php echo $periode ?></option>
            <option value="1" <?php if($bln1 == 1){ echo 'disabled';}else{echo'';} ?> >JANUARI</option>
            <option value="2" <?php if($bln1 == 2){ echo 'disabled';}else{echo'';} ?> >FEBRUARI</option>
            <option value="3" <?php if($bln1 == 3){ echo 'disabled';}else{echo'';} ?> >MARET</option>
            <option value="4" <?php if($bln1 == 4){ echo 'disabled';}else{echo'';} ?> >APRIL</option>
            <option value="5" <?php if($bln1 == 5){ echo 'disabled';}else{echo'';} ?> >MEI</option>
            <option value="6" <?php if($bln1 == 6){ echo 'disabled';}else{echo'';} ?> >JUNI</option>
            <option value="7" <?php if($bln1 == 7){ echo 'disabled';}else{echo'';} ?> >JULI</option>
            <option value="8" <?php if($bln1 == 8){ echo 'disabled';}else{echo'';} ?> >AGUSTUS</option>
            <option value="9" <?php if($bln1 == 9){ echo 'disabled';}else{echo'';} ?> >SEPTEMBER</option>
            <option value="10" <?php if($bln1 == 10){ echo 'disabled';}else{echo'';} ?> >OKTOBER</option>
            <option value="11" <?php if($bln1 == 11){ echo 'disabled';}else{echo'';} ?> >NOVEMBER</option>
            <option value="12" <?php if($bln1 == 12){ echo 'disabled';}else{echo'';} ?> >DESEMBER</option> 
</select>              
</div></div>

<div class="col-md-1"><div class="input-group">
<span class="input-group-text" id="inputGroupPrepend2">Thn</span> 
<select id="thn" name="thn" aria-describedby="inputGroupPrepend2" class="form-control" required >
<option value="2022" selected >2022</option>
</select>              
</div></div> 

                <div class="col-2">
                  <button type="submit" class="btn btn-primary">Ganti Pilihan</button>
                </div>
                                
              </form>
</div></div>  
<br> 
<div id="progress" class="progress-bar" role="progressbar" style="width:590px;border:1px solid #ccc;"></div>
<div id="isian"></div> 
<br> 
<?php include 'conn.php';
$start 		= microtime(true);
//$tarik_data = array();
//$sql = mysqli_query($GLOBALS['kanban'], "SELECT * FROM ".$db['dbname'].".wbdata where unitcode='SPNE' and left(datein,10)>='$tgl_awal' and left(datein,10)<='$skr'  " ); //
//while ($row = mysqli_fetch_array($sql)){  
//	array_push($tarik_data, array("MILLCODE" => $row['MILLCODE'], "IDWB" => $row['IDWB'],
//							"TICKETNO2" => $row['TICKETNO2'], "TRPNAME" => $row['TRPNAME'],
//							"PRODUCTCODE" => $row['PRODUCTCODE'], "SPBNO" => $row['SPBNO'],
//							"UNITCODE" => $row['UNITCODE'], "DIVCODE" => $row['DIVCODE'],
//							"VEHNOCODE" => $row['VEHNOCODE'], "DRIVER" => $row['DRIVER'],
//							"DATEIN" => $row['DATEIN'], "DATEOUT" => $row['DATEOUT'],
//							"TAHUNTANAM" => $row['TAHUNTANAM'], "JMLHJJG" => $row['JMLHJJG'],
//							"BRONDOLAN" => $row['BRONDOLAN'], "WEI1ST" => $row['WEI1ST'],
//							"WEI2ND" => $row['WEI2ND'], "NETTO" => $row['NETTO'],
//							"updateby" => $row['updateby'], "Revised" => $row['Revised'] ));  };

//$proses = array();
//foreach($tarik_data as $key=>$val){
//$estate = $val['UNITCODE'].substr($val['DIVCODE'],1,2);
//$mill = $val['MILLCODE'];
//$tgl = substr($val['DATEIN'],0,10);
//$kendaraan = $val['VEHNOCODE'];
//$jam = substr($val['DATEIN'],10,9);
//$ton = $val['NETTO'];
//	array_push($proses, array("estate" => $estate, "mill" => $mill, "tgl" => $tgl, "kendaraan" => $kendaraan, "jam" => $jam, "ton" => $ton ));  }
	
									
//	echo '                                       
//<section class="section"><div class="row">
//<div class="col-lg-12">
//<div class="card"><div class="card-body">
//<br>
//<div style="padding-top: 3px;">
//    <div class="table_wrapper">
//        <div class="tableFixHead">
//            <table class="table">
//<thead>
//		<th class="text th" style="position: sticky;left: 0; z-index: 3;text-align:center; background-color:#00F;vertical-align:middle;color:#FFF">TGL</th>
//		<th class="text th" style="vertical-align:middle;text-align:center; background-color:#00F;color:#FFF">ESTATE</th>
//		<th class="text th" style="vertical-align:middle;text-align:center; background-color:#00F;color:#FFF">MILL</th>
//		<th class="text th" style="vertical-align:middle;text-align:center; background-color:#00F;color:#FFF">KODE UNIT</th>
//		<th class="text th" style="vertical-align:middle;text-align:center; background-color:#00F;color:#FFF">JAM</th>
//		<th class="text th" style="vertical-align:middle;text-align:center; background-color:#00F;color:#FFF">NETTO</th></tr>';
//		foreach($proses as $key=>$val){
//			echo '<tr><td style="position:sticky; left: 0; z-index: 2;text-align:center">'.$val['tgl'].'</td>
//			<td class="td" style="text-align:center">'.$val['estate'].'</td>
//			<td class="td" style="text-align:center">'.$val['mill'].'</td>
//			<td class="td" style="text-align:center">'.$val['kendaraan'].'</td>
//			<td class="td" style="text-align:center">'.$val['jam'].'</td>
//			<td class="td" style="text-align:right">'.number_format($val['ton'],0).'</td>
//			</tr>';
//		}
//		echo '</table>
//		</div></div></div>
//		</div></div></div></div></section>';					

//INSERT DAN UPDATE KE TABLE db_produksi_aktual_harian
$to_data = array();
$cek_data = mysqli_query($GLOBALS['kanban'], "SELECT sum(netto) as netto, UNITCODE,DIVCODE,DATEIN FROM ".$db['dbname'].".wbdata 
						where left(datein,10)>='$tgl_awal' and left(datein,10)<='$skr' 
						group by unitcode, divcode, left(datein,10) " );
while ($dt = mysqli_fetch_array($cek_data)){  
$estate = $dt['UNITCODE'].substr($dt['DIVCODE'],1,2);
$tgl = substr($dt['DATEIN'],0,10);
$netto = $dt['netto'];
//echo $estate.' | '.$tgl.' | '.$ton.'<br>';
if (substr($dt['DIVCODE'],1,2)>0){ array_push($to_data, array("estate" => $estate, "tgl" => $tgl, "netto" => $netto ));  }
}

$udt = 0;				
foreach($to_data as $key=>$val){
	$udt++;
$thn_data = substr($val['tgl'],0,4);
if(substr(substr($val['tgl'],5,2),0,1)==0){$prd_data = substr(substr($val['tgl'],5,2),1);}else{$prd_data= substr($val['tgl'],5,2);}
if(substr(substr($val['tgl'],8,2),0,1)==0){$tgl_data = 'tgl'.substr(substr($val['tgl'],8,2),1);}else{$tgl_data = 'tgl'.substr($val['tgl'],8,2);}
$estate_data = $val['estate'];
$netto_data = $val['netto']/1000;	
$db=mysqli_query($conn, "select * from db_region where nama_region='$estate' ");
while($row = mysqli_fetch_array($db)) {	$id_area = $row['ar']; $id_region = $row['rg']; $id_lokasi = $row['lokasi']; $status = $row['reg']; }	

	$hasil = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$thn_data' and periode='$prd_data' and estate='$estate_data' and ket='Aktual' and id_detail='PRDT' ");
	if(mysqli_num_rows($hasil)>0){
		//echo 'Update : '.$estate_data.' | '.$tgl_data.' | '.$ton_data.'<br>';
		mysqli_query($conn,"update db_produksi_aktual_harian set ".$tgl_data."='$netto_data'
		where tahun='$thn_data' and periode='$prd_data' and estate='$estate_data' and ket='Aktual' and id_detail='PRDT' ");
	}else{
		//echo 'Insert : '.$estate_data.' | '.$tgl_data.' | '.$ton_data.'<br>';
		mysqli_query($conn,"INSERT INTO db_produksi_aktual_harian (tahun,periode,estate,id_area,id_region,id_lokasi,ket,id_detail,detail,status,".$tgl_data.") VALUES 
							('$thn_data', '$prd_data', '$estate_data','$id_area','$id_region','$id_lokasi','Aktual','PRDT','Produksi (Ton)','$status','$ton_data' );");
	}

$percent = intval($udt/mysqli_num_rows($cek_data) * 100)."%";	
echo '<script language="javascript">
document.getElementById("progress").innerHTML="<div style=\"width: '.$percent.'; height:25px; background-color:#006;\">'.$percent.'</div>";
document.getElementById("isian").innerHTML="Proses : '.$estate_data.' | '.$val['tgl'].' | '.$ton_data.'";</script>';
}

$stop = microtime(true);
	$durasi = $stop - $start;
echo "<br>This page will reload every ".REFRESH_EVERY_X_SECOND." seconds</br>";	
echo "<br>Durasi Update : ".number_format($durasi,2,",","."). " detik</br>";	

//	echo '                                       
//<section class="section"><div class="row">
//<div class="col-lg-12">
//<div class="card"><div class="card-body">
//<br>
//<div style="padding-top: 3px;">
//    <div class="table_wrapper">
//        <div class="tableFixHead">
//            <table class="table">
//<thead>
//		<th class="text th" style="position: sticky;left: 0; z-index: 3;text-align:center; background-color:#00F;vertical-align:middle;color:#FFF">Estate</th>
//		<th class="text th" style="vertical-align:middle;text-align:center; background-color:#00F;color:#FFF">Tgl</th>
//		<th class="text th" style="vertical-align:middle;text-align:center; background-color:#00F;color:#FFF">Ton</th>
//		</tr>';
//		foreach($to_data as $key=>$val){
//			echo '<tr><td style="position:sticky; left: 0; z-index: 2;text-align:center">'.$val['estate'].'</td>
//			<td class="td" style="text-align:right">'.$val['tgl'].'</td>
//			<td class="td" style="text-align:right">'.number_format($val['ton'],0).'</td>
//			</tr>';
//		}
//		echo '</table>
//		</div></div></div>
//		</div></div></div></div></section>';	
?>
		