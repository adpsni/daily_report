<?php  include 'index.php';  include 'fungsi.php'; //include 'footer.php'; include 'conn.php';
//echo '	<script type="text/javascript">
//		var currURL = window.location.href;
//		var url = (currURL.split(window.location.host)[1]).split("?")[0];
//		window.history.pushState({}, document.title, url);
//    </script  ';
$time_sekarang = time();
$tgl = substr(date("Y-m-d",strtotime("-0 days",$time_sekarang)),8,2);
$bln = substr(date("Y-m-d",strtotime("-0 days",$time_sekarang)),5,2);	
$thn1 = substr(date("Y-m-d",strtotime("-0 days",$time_sekarang)),0,4);	     
if(isset($_GET['bulan'])==''){$bln1 = $bln;}else{$bln1=$_GET['bulan'];}
if($bln1==10){$nama_bulan ='OKTOBER';}elseif($bln1==11){$nama_bulan ='NOVEMBER';}elseif($bln1==12){$nama_bulan ='DESEMBER';}
else{$nama_bulan = bulan_angka($bln1);}

$mx2 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' ");
$mx = mysqli_num_rows($mx2);
?>
<main id="main" class="main">
<div class="pagetitle">
<h1>STATUS UPDATE DAILY</h1>
<nav><ol class="breadcrumb">
</ol></nav></div><!-- End Page Title -->

<div class="row"><div class="col-lg-12">
              <!-- Browser Default Validation -->
              <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" >           
<div class="col-md-3"><div class="input-group">
<span class="input-group-text" id="inputbln">Periode</span>
            <select name="bulan" id="bulan" class="form-control" aria-describedby="inputbln">
            <option value="<?php echo $bln1 ?>"  selected><?php echo $nama_bulan ?></option>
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
</div> </div>

<div class="col-md-3">
<input name="proses" type="submit" value="Ganti Bulan" class="btn btn-primary">
</div>               
</form>
</div></div>  

<br>

<link rel="stylesheet" href="../Xchecked/bootstrap.min.css">
<script src="../checked/jquery.min.js"></script>
<style type="text/css">
.table { font-family: arial, sans-serif;
 /* border-collapse: collapse; */
}
.th {
/*  width: 126px; */
  height: 20px; padding: 0px 16px; text-align: left; background-color: #fafafa; }
.td { height: 20px; max-height: 56px; overflow: hidden; border-bottom: 2px solid #dddddd; border-left: 2px solid #dddddd;}
.pink_color {background-color: pink;}
.table_wrapper { position: relative;}
.table_scroll {  height: 73vh; overflow: auto;}
.table_wrapper table { width: 100%;}
.table_wrapper table thead th .text { position: absolute; z-index: 2;}
.tableFixHead{  overflow: auto; height: 70vh; }
.tableFixHead thead th { position: sticky; top: 0; z-index: 1; }
@media only screen and (min-width: 1440px) {
  .table_scroll { height: 77vh; overflow: auto; } }
</style>

<section class="section"><div class="row">
<div class="col-lg-12">
<div class="card"><div class="card-body">
<h5 class="card-title"></h5> 

<div style="padding-top: 3px;">
    <div class="table_wrapper">
        <div class="tableFixHead">
<table class="table">
<thead>
<th class="text th" style="position:sticky;text-align:center; background-color:#FF8080;">No</th>
<th class="text th" style="text-align:center; background-color:#FF8080;">Item</th>
<?php //for($ms = 1; $ms<=$mx;$ms++){ 
while($row = mysqli_fetch_array($mx2)) { $tgl = $row['tgl']; 	
echo '<th class="text th" style="text-align:center; background-color:#FF8080;">'.$tgl.'</th>'; } ?>
</thead>
<?php 
	$rsdb = mysqli_query($conn,"SELECT * FROM db_menu_detail group by id ");
	while($rdb = mysqli_fetch_array($rsdb)) { $id = $rdb['id']; $id_group = $rdb['id_group'];
	if($id==5){
		$mx1 = mysqli_query($conn, "SELECT * FROM db_region WHERE rank='AREA' ");
		while($row = mysqli_fetch_array($mx1)) { $area = str_replace("Area","AREA",$row['nama_region']); 	
		echo '<tr>';
		echo '<td class="td" style="vertical-align:middle;text-align:center; width:30px"></td>'; 
		echo '<td class="td" style="vertical-align:middle;text-align:left">'.uk($row['nama_region']).'</td>'; 
		
		$mx2 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' ");
		while($row2 = mysqli_fetch_array($mx2)) { $ptg1 = 'tgl'.$row2['tgl'];
			$result = mysqli_query($conn,"SELECT max($ptg1) as ptg1 FROM db_monitoring_upload where tahun='$thn1' and periode='$bln1' and id_menu='1' and estate='$area' ");
			while($row3 = mysqli_fetch_array($result)) {$data = $row3['ptg1']; } 
		
		echo '<td class="td" style="font-size:14px;vertical-align:middle;text-align:center">'.substr($data,11,8).'</td>';
		} //$mx2
		echo '</tr>';
		} //$mx1
		} //if($id==2)

echo '<tr>';
echo '<td class="td" style="vertical-align:middle;text-align:center; width:30px">'.$id.'</td>'; 
echo '<td class="td" style="vertical-align:middle;text-align:left">'.$id_group.'</td>'; 

if($id<>4){
	$mx2 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' ");
	while($row4 = mysqli_fetch_array($mx2)) { $tgl = 'tgl'.$row4['tgl']; 
	$result = mysqli_query($conn,"SELECT max($tgl) as tgl FROM db_monitoring_upload where tahun='$thn1' and periode='$bln1' and id_menu='$id' ");
		while($row5 = mysqli_fetch_array($result)) {$data2 = $row5['tgl']; }
echo '<td class="td" style="font-size:14px;vertical-align:middle;text-align:center">'.substr($data2,11,8).'</td>';
	} 
}
echo '</tr>';
}


 ?>
	
</table>
</div></div></div>

</div></div></div></div></section>


    

