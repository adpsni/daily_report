<?php include 'conn.php';  include 'comp_ip.php'; include 'style-table-respon.php'; //include 'fungsi.php';
$time_sekarang = time();
if($user_name=='Administrator' or $user_name=='Admin'){$balik = 'BGA';}
elseif(substr($user_name,0,3)=='REG' or substr($user_name,0,3)=='Are' or substr($user_name,0,3)=='KAL' or substr($user_name,0,3)=='RIA'){
$balik = $user_name;}else{$balik = '';}
if(isset($_GET['pu'])==''){$pu = $balik;}else{$pu = $_GET['pu'];}
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='ESTATE')  ");	
if(mysqli_num_rows($pu0)==0){$pu ='BGA'; }else{$pu = $pu;} 
if(isset($_GET['pi'])==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $_GET['pi'];}
if(isset($_GET['pl'])==''){$pl = date("Y-m-d",strtotime("-2 days",$time_sekarang));}else{$pl = $_GET['pl'];}
if($pi==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $pi;}
if($pl==''){$pl = date("Y-m-d",strtotime("-2 days",$time_sekarang));}else{$pl = $pl;}

$skr = date("Y-m-d",strtotime("-0 days",$time_sekarang));
if(substr(substr($skr,5,2),0,1)==0){$bulan = substr(substr($skr,5,2),1);}else{$bulan = substr($skr,5,2);}
if(isset($_GET['bln'])){$bln1 = $bln;}else{$bln1 = $bulan;}

if($bln1==1){$periode ='JANUARI';}elseif($bln1==2){$periode ='FEBRUARI';}
elseif($bln1==3){$periode ='MARET';}elseif($bln1==4){$periode ='APRIL';}
elseif($bln1==5){$periode ='MEI';}elseif($bln1==6){$periode ='JUNI';}
elseif($bln1==7){$periode ='JULI';}elseif($bln1==8){$periode ='AGUSTUS';}
elseif($bln1==9){$periode ='SEPTEMBER';}elseif($bln1==10){$periode ='OKTOBER';}
elseif($bln1==11){$periode ='NOVEMBER';}elseif($bln1==12){$periode ='DESEMBER';}
else{$periode = $bln1;}//Bulan

$thn1 = date("Y", strtotime($pi)); ?>
<!DOCTYPE html>
<html lang="en">
  <head>
  <meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
<meta name="viewport" content="width=device-width, initial-scale=1">  
<meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Daily Report Management</title>
  <meta content="" name="description">
  <meta content="" name="keywords">
<link rel="shortcut icon" href="../img/bga2.png" />  
  <link href="../img/bga2.png" rel="apple-touch-icon">
          
<?php include 'cssjs.php'; ?>
</head>
<body style="zoom: <?php echo $zoom ?>">

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="#" class="logo d-flex align-items-center" placeholder="Kembali ke Main Dashboard">
        <img src="../img/bga2.png" alt="" height="527">
        <span class="d-none d-lg-block">Daily Report</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
      <span style="margin-left:30px"></span>
      <i class="bx bx-search-alt-2 toggle-sidebar-btn" data-bs-toggle="modal" data-bs-target="#menu" data-bs-placement="bottom" title="Menu Pencarian"></i>
      <span class="d-none d-md-block"><p>Search</p></span>
      </div> <!-- </div> End Logo -->
    
    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <!--  <li class="nav-item d-block d-lg-none">
          <a class="nav-link nav-icon search-bar-toggle " href="#" >
            <i class="bi bi-search"></i>
          </a>
        </li> End Search Icon-->    


      
          <a class="nav-link nav-icon" href="#" onclick="plus()" >
            <i class="ri-zoom-in-line toggle-sidebar-btn" ></i>
          </a>

          <a class="nav-link nav-icon" href="#" onclick="minus()" >
            <i class="ri-zoom-out-line toggle-sidebar-btn" ></i>
          </a>


        <li class="nav-item dropdown pe-3">
          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <span class="d-none d-md-block dropdown-toggle ps-2" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Pengguna"><?php echo $pengguna ?></span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6>Reporting</h6>
              <span>Daily Dashboard</span>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item d-flex align-items-center" href="account">
                <i class="bi bi-gear"></i>
                <span>Account Settings</span>
              </a>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item d-flex align-items-center" href="../logout.php">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
              </a>
            </li>

          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->
        
      </ul>
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->



<div class="wrapper">
  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">


<?php if($fullname=='fahrul.fauzi' or $fullname=='muhammad.nursani'){ //Untuk Project Local
echo '
	<li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#nav-rsm" data-bs-toggle="collapse" href="#">
        <i class="bi bi-watch"></i><span>Project Local</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
      <ul id="nav-rsm" class="nav-content collapse" data-bs-parent="#sidebar-nav">	
		
      <li><a href= "tbl_pn_analisa_bulanan" >
      <i class="bi bi-circle"></i><span>ANALISA BULANAN</span>
</a></li>

      <li><a href= "tbl_mill_process_cek" >
              <i class="bi bi-circle"></i><span>Cek TPH</span>
        </a></li>
				
				
		<li><a href= "upload_pusingan_panen_echo" >
              <i class="bi bi-circle"></i><span>Upload Pus Panen Echo</span>
        </a></li>
				
		<li><a href= "tbl_mill_analisa_oer_harian" >
              <i class="bi bi-circle"></i><span>ANALISA OER</span>
        </a></li>
				
		<li><a href= "RATA-RATA" >
              <i class="bi bi-circle"></i><span>Rata2</span>
        </a></li>
						
		<li><a href= "main-dashboard" >
              <i class="bi bi-circle"></i><span>Main Dashboard</span>
        </a></li>
		
		<li><a href= "tbl_lap_management" >
              <i class="bi bi-circle"></i><span>Laporan Management</span>
        </a></li>

		<li><a href="main-resume?pu='.$pu.'&pi='.$pi.'&pl='.$pl.'" >
              <i class="bi bi-circle"></i><span>Resume Daily</span>
        </a></li>

		<li><a href= "main-weekly" >
              <i class="bi bi-circle"></i><span>Resume Weekly</span>
        </a></li>

		<li><a href= "scheduler-produksi-perjam" >
              <i class="bi bi-circle"></i><span>Schedule Prod Jam</span>
        </a></li>
		
		<li><a href= "upload_produksi_perjam" >
              <i class="bi bi-circle"></i><span>Upload Produksi per Jam</span>
        </a></li>
		
		<li><a href= "tbl_tbs_harian2" >
              <i class="bi bi-circle"></i><span>Produksi per Jam</span>
        </a></li>
		
		<li><a href= "tbl_pn_rencpanen" >
              <i class="bi bi-circle"></i><span>Cek Hancak</span>
        </a></li>
		
		<li><a target="_blank" href= "ffb_production1?pu='.$pu.'&pi='.$pi.'&pl='.$pl.'&c=1" >
              <i class="bi bi-circle"></i><span>Slide Show</span>
        </a></li>

		<li><a href= "curah_hujan_contoh" >
              <i class="bi bi-circle"></i><span>Curah Hujan Contoh</span>
        </a></li>
				

	</ul></li>';

} ?>

                    
<!-- SUB 1 REPORT -->    
<?php 
$main = 
array(
array('id'=>'1A', 'icon'=>'bi bi-grid'), //Dashboard
array('id'=>'1B', 'icon'=>'bi bi-bar-chart'),//Produksi TBS
array('id'=>'1C', 'icon'=>'bi bi-truck'),//Pengolahan PKS
array('id'=>'1D', 'icon'=>'bi bi-minecart-loaded'),//Harvesting Management
array('id'=>'1E', 'icon'=>'bx bxs-vial'),//Mutu Buah
array('id'=>'1F', 'icon'=>'bi bi-cloud-lightning-rain-fill'),//Rainfall
array('id'=>'1G', 'icon'=>'bi bi-tools'),//Traksi
array('id'=>'1H', 'icon'=>'bx bxl-stack-overflow'),//Laporan Harian Assisten
array('id'=>'1I', 'icon'=>'bx bxl-stack-overflow'),//Rekap Perawatan
array('id'=>'1J', 'icon'=>'bx bxl-stack-overflow'),//Rekap Bahan
array('id'=>'1K', 'icon'=>'bx bxl-stack-overflow'),//Performance
array('id'=>'1L', 'icon'=>'bx bxl-stack-overflow') );//Laporan Lain2

foreach($main as $key=>$v){
	$cekmenu = mysqli_query($conn, "SELECT * FROM db_otoritas WHERE fullname='$fullname' and sub1='".$v['id']."' group by file_link,fullname order by sub1,order1 ");
	if(mysqli_num_rows($cekmenu)>0){
	$kb2 = mysqli_query($conn, "SELECT * FROM db_menu WHERE sub1='".$v['id']."' ");	
	while ($fn2 = mysqli_fetch_array($kb2)){ $id1 = $fn2['order1']; $id2 = $fn2['order2']; $group1 = $fn2['group1']; $group2 = $fn2['group2']; }   
	echo '<li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#nav-'.$v['id'].'" data-bs-toggle="collapse" href="#">
          <i class="'.$v['icon'].'"></i><span>'.$group1.'</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="nav-'.$v['id'].'" class="nav-content collapse" data-bs-parent="#sidebar-nav">';

    $kc2 = mysqli_query($conn, "SELECT * FROM db_menu WHERE sub1='".$v['id']."' order by sub1,order1 ");	
    while ($fc2 = mysqli_fetch_array($kc2)){ $group2 = $fc2['group3']; $file_link2 = $fc2['file_link']; $detail_group2 = $fc2['group2']; $detail_order2 = $fc2['order2'];
	$ceksubmenu2 = mysqli_query($conn, "SELECT * FROM db_otoritas WHERE fullname='$fullname' and file_link='$file_link2' group by file_link,fullname ");
	//========================================================
	if(mysqli_num_rows($ceksubmenu2)>0){
		$url2 = $file_link2.'?pu='.$pu.'&pi='.$pi.'&pl='.$pl;
		if($file_link2=='perf/performance_harvesting'){ $smdl2 = 'modal'; $show_perf2 = '#perf_show';}else{$show_perf2=''; $smdl2 = '';}
		
				if($detail_group2==''){
					echo '<li><a href= "'.$url2.'" data-bs-toggle="'.$smdl2.'" data-bs-target="'.$show_perf2.'" style="color:#009">
					<i class="bi bi-circle" ></i><span>'.$group2.'</span></a></li>';  
				}else{
 				//========================================================
					if($detail_order2=='A' ){
							echo '<li class="nav-item">
								<a class="nav-link collapsed" data-bs-parent="#'.$detail_group2.'-nav" data-bs-toggle="collapse" data-bs-target="#'.$detail_group2.'-nav" style="color:#00F">
								  <i class="bi bi-circle"></i><span>'.$detail_group2.'</span><i class="bi bi-chevron-down ms-auto"></i>
								</a>
								<ul id="'.$detail_group2.'-nav" class="collapse" >';
								//========================================================
								$kc3 = mysqli_query($conn, "SELECT * FROM db_menu WHERE sub1='".$v['id']."' and group2='$detail_group2' ");	
								while ($fc3 = mysqli_fetch_array($kc3)){ $group3 = $fc3['group3']; $file_link3 = $fc3['file_link']; $detail_group3 = $fc3['group2'];
									$ceksubmenu3 = mysqli_query($conn, "SELECT * FROM db_otoritas WHERE fullname='$fullname' and file_link='$file_link3' group by file_link,fullname ");
									if(mysqli_num_rows($ceksubmenu3)>0){
										$url3 = $file_link3.'?pu='.$pu.'&pi='.$pi.'&pl='.$pl;
										if($group3=='Slide War Room'){ $smdl3 = 'modal'; $show_perf3 = '#perf_show';}else{$show_perf3=''; $smdl3 = '';}
												if($detail_group3>''){
													echo '<li><a href= "'.$url3.'" data-bs-toggle="'.$smdl3.'" data-bs-target="'.$show_perf3.'" style="color:#AEAEFF">
													<i class="bi bi-circle" ></i><span>'.$group3.'</span></a></li>';  
												}       
									}   
								}	  
							//======================================================== 		
							echo '</ul> </li>';
					}
				//========================================================
				}
 	//========================================================									
	}
		  		}   
		  	}	  
 //========================================================                    
 echo '</ul> </li>'; } 
 //}  ?>

 
 <!-- SUB 2 PROSES -->        
 <?php  
if($fullname=='fahrul.fauzi' or $fullname=='muhammad.nursani' or $fullname=='sutarno'){
//<li><a href="scheduler-btec">Schedule Btec</a></li>
echo '<li class="nav-heading">Administrator</li>
<li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#admin-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-person-circle"></i><span>Admin</span><i class="bi bi-chevron-down ms-auto"></i></a>
        <ul id="admin-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">		    
			<li><a href="download-data">Download Database</a></li>
			<li><a href="tbl_pn_pusingan_blok_xlsx">Download Pusingan xlsx</a></li>	
			<li><a href="tbl_user">Master User</a></li>
			<li><a href="otoritas">Otoritas User</a></li>
      <li><a href="sum_array">Tarik btec.bumitama.com</a></li>			

			<li><a href="#" class="nav-link collapsed" data-bs-parent="#SKR-nav" data-bs-toggle="collapse" data-bs-target="#SKR1-nav" style="color:#00F">
			<i></i><span>Sinkron  Data</span>
			<i class="bi bi-chevron-down ms-auto"></i></a>
				<ul class="collapse" id="SKR1-nav">
					<li><a style="color:#AEAEFF" href="id_detail">Sinc Database Id Detail</a></li>
					<li><a style="color:#AEAEFF" href="id_unit">Sinc Database Unit</a></li>				
					<li><a style="color:#AEAEFF" href="sincron_hancak">Sinc Hancak tdk Tuntas</a></li>
					<li><a style="color:#AEAEFF" href="sincron_harvesting_bulanan">Sinc Harvesting Bulanan</a></li>	
					<li><a style="color:#AEAEFF" href="sincron_traksi_bulanan">Sinc Traksi Bulanan</a></li>	
					<li><a style="color:#AEAEFF" href="sincron_budget_bulanan">Sinc Budget Bln</a></li>
					<li><a style="color:#AEAEFF" href="sincron_sensus_bulanan">Sinc Sensus Bln</a></li>
				</ul>
			</li>  
														
			<li><a href="upload_produksi_budget_harian">Upload Budget/Sensus Harian</a></li>
			<li><a href="scheduler-data-bulanan">Sinc Database Bulanan</a></li>	
					
  			
</ul></li>';
//			<li><a href="kanban">Kanban Harian XX</a></li>
 }

$main2 = array(array('id'=>'2A', 'icon'=>'bi bi-cloud-upload-fill'), //Dashboard
			  array('id'=>'2B', 'icon'=>'bi bi-cloud-upload-fill'),//Produksi TBS
			  array('id'=>'2C', 'icon'=>'bx bxs-factory'),//Pengolahan PKS
			  array('id'=>'3A', 'icon'=>'bi bi-droplet-half') );//Laporan Lain2
			  	
 	foreach($main2 as $key=>$v){  
	$cekmenu = mysqli_query($conn, "SELECT * FROM db_otoritas WHERE fullname='$fullname' and sub1='".$v['id']."' ");
	if(mysqli_num_rows($cekmenu)>0){
	$kb2 = mysqli_query($conn, "SELECT * FROM db_menu WHERE sub1='".$v['id']."'  ");	
	while ($fn2 = mysqli_fetch_array($kb2)){ $id1 = $fn2['order1']; $group1 = $fn2['group1'];  }   
	echo '<li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#nav-'.$v['id'].'" data-bs-toggle="collapse" href="#">
          <i class="'.$v['icon'].'"></i><span>'.$group1.'</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="nav-'.$v['id'].'" class="nav-content collapse" data-bs-parent="#sidebar-nav">';
 
    $kc2 = mysqli_query($conn, "SELECT * FROM db_menu WHERE sub1='".$v['id']."' order by sub1,order1 ");	
    while ($fc2 = mysqli_fetch_array($kc2)){ $id2 = $fc2['order2']; $group3 = $fc2['group3']; $file_link2 = $fc2['file_link'];
	$ceksubmenu = mysqli_query($conn, "SELECT * FROM db_otoritas WHERE fullname='$fullname' and sub1='".$v['id']."' and file_link='$file_link2' ");
	if(mysqli_num_rows($ceksubmenu)>0){   
		$url2 = $file_link2.'?pu='.$pu.'&pi='.$pi.'&pl='.$pl;
		echo '<li>
			<a href= "'.$url2.'" >
            
              <i class="bi bi-circle"></i><span>'.$group3.'</span>
            </a>
          </li>';  
          }   
	 }
                   
 echo '</ul> </li>'; }
 } ?>
    
  
      
 <!-- SUB 3 ACCOUNT -->             
      <li class="nav-heading">Setting  Konfigurasi</li>
      <li class="nav-item">
        <a class="nav-link collapsed" href="account">
        <i class="bi bi-person"></i><span>Account Setting</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link collapsed" href="../logout.php">
        <i class="bx bx-power-off"></i><span>Sign Out</span>
        </a>
      </li>
      
    </ul>

  </aside><!-- End Sidebar-->
</div>

<div class="overlay"></div>
              

<div class="modal fade" id="menu" tabindex="-1" >
<div class="modal-dialog modal-dialog-scrollable modal-lg">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title">Menu</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">

<div style="padding-top: 3px;">
    <div class="table_wrapper2">
        <div class="tableFixHead2">
            <table class="table datatable">
                <thead>
<th scope="col" style="position: sticky;text-align:center; background-color:#FF8080;">No</th>
<th scope="col" style="text-align:center; background-color:#FF8080;">Sub Menu</th>
<th scope="col" style="text-align:center; background-color:#FF8080;">Detail</th>
<th scope="col" style="text-align:center; background-color:#FF8080;">Aksi</th>
</thead>

<?php
$s = 7;
$n = 1;
    $mn2 = mysqli_query($conn, "SELECT * FROM db_menu WHERE left(group1,6)<>'Upload' and left(group1,8)<>'Download' ");	
    while ($mn = mysqli_fetch_array($mn2)){ 
?>	
<tr class="cari" cr="<?php echo $mn['file_link'] ?>">
<td scope="row" style="vertical-align:middle" align="center"><?php echo $n++; ?></td>
<td scope="row" style="vertical-align:middle" align="left"><?php echo $mn['group1']; ?></td>
<td scope="row" style="vertical-align:middle" align="left"><?php echo $mn['group3']; ?></td>
<td scope="row" style="vertical-align:middle" align="center">
<a class="btn btn-success" href="<?php echo $mn['file_link'].'?pu='.$pu.'&pi='.$pi.'&pl='.$pl ?>"><i class="bi bi-check-circle"></i></a>
</td>
</tr>
<?php } ?>
</table>
</div></div></div>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
</div>
</div>
</div>
</div><!-- End Disabled Backdrop Modal-->

<div class="modal fade" id="perf_show" tabindex="-1" >
<div class="modal-dialog modal-dialog-scrollable modal-lg">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title">Pilih Periode</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">

<div style="padding-top: 3px;">
    <div class="table_wrapper2">
        <div class="tableFixHead2">        
            <table class="table datatable">
                <thead>
<th scope="col" style="position: sticky;text-align:center; background-color:#FF8080;">No</th>
<th scope="col" style="text-align:center; background-color:#FF8080;">Periode</th>
<th scope="col" style="text-align:center; background-color:#FF8080;">Status</th>
<th scope="col" style="text-align:center; background-color:#FF8080;">Pilih</th>
</thead>
<?php 
for($i=1;$i<=12;$i++){$b = 'b'.$i; //href="#edit"     data-bs-target
    switch ($i) {
        case 1 : {$bln = 'Januari'; }break;
        case 2 : { $bln = 'Februari'; }break;
        case 3 : { $bln = 'Maret'; }break;
        case 4 : { $bln = 'April'; }break;
        case 5 : { $bln = 'Mei'; }break;
        case 6 : { $bln = "Juni"; }break;
        case 7 : { $bln = 'Juli'; }break;
        case 8 : { $bln = 'Agustus'; }break;
        case 9 : { $bln = 'September'; }break;
        case 10 : { $bln = 'Oktober'; }break;
        case 11 : { $bln = 'November'; }break;
        case 12 : { $bln = 'Desember'; }break;
    }
$result = mysqli_query($conn,"SELECT sum($b) as bln FROM db_work_quality_bln where tahun='$thn1' ");
while($row = mysqli_fetch_array($result)) { $status = $row['bln']; } 
if($status>0){$status='√'; }else{$status='-';} 	
?>
<tr class="pilih" bln="<?php echo $bln; ?>" thn="<?php echo $thn1; ?>" >
<td style="text-align:center"><?php echo $i; ?></td>
<td style="text-align:left"><?php echo $bln.' '.$thn1; ?></td>
<td style="text-align:center"><?php echo $status ?></td>
<td style="vertical-align:middle" align="center">
<a class="btn btn-success" href="perf/harvesting-quality?pu=<?php echo $pu ?>&bln=<?php echo $b ?>&thn=<?php echo $thn1 ?>" target="_blank"><i class="bi bi-check-circle"></i></a>
</td>
</tr>
<?php } ?>
</table>
</div></div></div>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
</div>
</div>
</div>
</div><!-- End Disabled Backdrop Modal-->

    
<!-- JS -->
<script src="../menu/assets/js/main.js"></script>

</body>
</html>

<script type="text/javascript">  
function Performance(){  
	var bln = document.getElementById("bln").value;
	var thn = document.getElementById("thn").value;
	var unt = document.getElementById('unit').value;
	
	window.location.href = 'perf/harvesting-quality.php?pu=<?php echo $pu ?>&unt=' + unt + '&bln=' + bln + '&thn=' + thn ;
		//$.ajax({
		//	type : 'post',
		//	url : 'perf/harvesting-quality.php',
		//	data : 'pu=<?php //echo $pu ?>&unt=' + unt + '&bln=' + bln + '&thn=' + thn,
		//	success : function(data){
		//	window.location.href = 'perf/harvesting-quality.php' + data;	
		//	} }); 
}  
</script> 
  
<style>

/* body {
            -webkit-transition: background-color 1s;
            transition: background-color 1s;
        }
        html, body { min-height: 100%; }
        body.loading {
            background: #E5E5E5 url('../img/loading-22.gif') no-repeat 50% 50%;
            -webkit-transition: background-color 0;
            transition: background-color 0;
            opacity: 0;
            -webkit-transition: opacity 0;
            transition: opacity 0;
        }  */
</style>		
<script>
//var body = document.getElementsByTagName('body')[0];
//var removeLoading = function() {
//    setTimeout(function() {
//        body.className = body.className.replace(/loading/, '');
//    }, 3000);
//};
//removeLoading();
</script>


<script src="../media/js/jquery-zoom.js"></script>
        <script>
        var currFFZoom = 1;
        var currIEZoom = <?php echo str_replace("%","",$zoom) ?>;

        function plus(){
            //alert('sad');
                var step = 0.01;
                currFFZoom += step;
                $('body').css('MozTransform','scale(' + currFFZoom + ')');
				//document.window.style.zoom = currIEZoom + '%';
                var stepie = 5;
                currIEZoom += stepie;
                $('body').css('zoom', ' ' + currIEZoom + '%');
				//document.window.style.zoom = currIEZoom + '%';
           
				$.ajax({ method: 'POST', url: 'zoom',
				data: {u : currIEZoom + '%'}, success: function(data){ 
				//alert(currIEZoom); 
				} });
				
		       //var url = "zoom?u=" + currIEZoom + '%';
               //window.location.href = url;				
          
        };

        function minus(){
            //alert('sad');
                var step = 0.01;
                currFFZoom -= step;
                $('body').css('MozTransform','scale(' + currFFZoom + ')');
				//document.window.style.zoom = currFFZoom + '%';
                var stepie = 5;
                currIEZoom -= stepie;
                $('body').css('zoom', ' ' + currIEZoom + '%');
				//document.window.style.zoom = currIEZoom + '%';

				$.ajax({ method: 'POST', url: 'zoom',
				data: {u : currIEZoom + '%'}, success: function(data){ 
				//alert(currIEZoom);
				} });
				
		       //var url = "zoom?u=" + currIEZoom + '%';
               //window.location.href = url;			
        };	
    </script>