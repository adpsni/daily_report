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
$q2 = mysqli_query($conn,"select * from db_tgl where tahun='$thn1' and periode='$bln1'  ");
            while ($ds = mysqli_fetch_array($q2)) { $max_tgl = $ds['tgl']; }
$tgl_ahir = $thn1.'-'.$sekarang.'-'.$max_tgl;
DEFINE('REFRESH_EVERY_X_SECOND', 15); //3600
?>
<main id="main" class="main">
<div class="pagetitle">
<h1>Tarik Data Kanban Detail</h1>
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
$udt = 0;
$start 		= microtime(true);				
//INSERT DAN UPDATE KE TABLE db_produksi_kanban
$to_data = array();
$cek_data = mysqli_query($GLOBALS['kanban'], "SELECT * FROM ".$db['dbname'].".wbdata where year(datein)='$thn1' and month(datein)='$bln1' " );
while ($dt = mysqli_fetch_array($cek_data)){  
$ticket = $dt['TICKETNO2'];
$estate = $dt['UNITCODE'].substr($dt['DIVCODE'],1,2);
$mill = $dt['MILLCODE'];
$kendaraan = $dt['VEHNOCODE'];
$datein = $dt['DATEIN'];
$dateout = $dt['DATEOUT'];
$wei1st = $dt['WEI1ST'];
$wei2nd = $dt['WEI2ND'];
$netto = $dt['NETTO'];

$udt++;	
$percent = intval($udt/mysqli_num_rows($cek_data) * 100)."%";	
$db=mysqli_query($conn, "select * from db_region where nama_region='$estate' ");
while($row = mysqli_fetch_array($db)) {	$id_area = $row['ar']; $id_region = $row['rg']; $id_lokasi = $row['lokasi']; $status = $row['reg']; }	

if (substr($dt['DIVCODE'],1,2)>0){
	$hasil = mysqli_query($conn, "SELECT * FROM db_produksi_kanban where ticket='$ticket' and datein='$datein' ");
	if(mysqli_num_rows($hasil)>0){
		mysqli_query($conn,"update db_produksi_kanban set status='$status',id_area='$id_area',id_region='$id_region',id_lokasi='$id_lokasi', 
							kendaraan='$kendaraan', wei1st='$wei1st', wei2nd='$wei2nd', netto='$netto' where ticket='$ticket' and datein='$datein' ");
		echo '<script language="javascript">
		document.getElementById("progress").innerHTML="<div style=\"width: '.$percent.'; height:25px; background-color:#006;\">'.$percent.'</div>";
		document.getElementById("isian").innerHTML="Update : '.$mill.' | '.$estate.' | '.$datein.' | '.$netto.'";</script>';
	}else{
		mysqli_query($conn,"INSERT INTO db_produksi_kanban (ticket,datein,dateout,mill,estate,status,id_area,id_region,id_lokasi,kendaraan,wei1st,wei2nd,netto ) VALUES 
							('$ticket','$datein','$dateout','$mill','$estate','$status','$id_area','$id_region','$id_lokasi','$kendaraan','$wei1st','$wei2nd','$netto' );");
		echo '<script language="javascript">
		document.getElementById("progress").innerHTML="<div style=\"width: '.$percent.'; height:25px; background-color:#006;\">'.$percent.'</div>";
		document.getElementById("isian").innerHTML="Insert : '.$mill.' | '.$estate.' | '.$datein.' | '.$netto.'";</script>';
	}
}
}


$stop = microtime(true);
	$durasi = $stop - $start;
//echo "<br>This page will reload every ".REFRESH_EVERY_X_SECOND." seconds</br>";	
echo "<br>Durasi Update : ".number_format($durasi,2,",","."). " detik</br>";	

//if(isset($_GET['remove'])){ mysqli_query($conn,"delete n1 FROM db_produksi_kanban n1, db_produksi_kanban n2 where n2.id>n1.id "); }

?>
		