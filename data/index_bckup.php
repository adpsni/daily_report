<?php include 'conn.php';  include 'comp_ip.php'; //include 'fungsi.php'; 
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
if($pl==''){$pl = date("Y-m-d",strtotime("-2 days",$time_sekarang));}else{$pl = $pl;} ?>
<!DOCTYPE html>
<html lang="en">
  <head>
  <meta charset="utf-8">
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
      <a href="main-dashboard?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>" class="logo d-flex align-items-center" placeholder="Kembali ke Main Dashboard">
        <img src="../img/bga2.png" alt="" height="527">
        <span class="d-none d-lg-block">Daily Report</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
      <span style="margin-left:30px"></span>
      <i class="bx bx-search-alt-2 toggle-sidebar-btn" data-bs-toggle="modal" data-bs-target="#menu"></i>
      
     </div> <!-- </div> End Logo -->
    
    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

       <!--  <li class="nav-item d-block d-lg-none">
          <a class="nav-link nav-icon search-bar-toggle " href="#" >
            <i class="bi bi-search"></i>
          </a>
        </li> End Search Icon-->    


        <li class="nav-item">
          <a class="nav-link nav-icon" href="#" onclick="plus()" >
            <i class="bi bi-zoom-in"></i>
          </a>
        </li> 
        <span style="margin-left:20px"></span>
        <li class="nav-item">
          <a class="nav-link nav-icon" href="#" onclick="minus()" >
            <i class="bi bi-zoom-out"></i>
          </a>
        </li> 
                       

        <li class="nav-item dropdown pe-3">
          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <span class="d-none d-md-block dropdown-toggle ps-2"><?php echo $pengguna ?></span>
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

 
<?php if($fullname=='fahrul.fauzi'){ //Untuk Project Loocal
echo '
	<li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#nav-rsm" data-bs-toggle="collapse" href="#">
         <i class="bi bi-watch"></i><span>Project Local</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
       <ul id="nav-rsm" class="nav-content collapse" data-bs-parent="#sidebar-nav">	
				
		<li><a href= "tbl_pn_pusingan_blok" >
              <i class="bi bi-circle"></i><span>Pusingan Harian</span>
        </a></li>
		
		<li><a href= "tbl_pn_rencpanen" >
              <i class="bi bi-circle"></i><span>Rencana panen</span>
        </a></li>
		
		<li><a href= "tbl_lap_management" >
              <i class="bi bi-circle"></i><span>Laporan Management</span>
        </a></li>
		
		<li><a href= "tbl_lap1" >
              <i class="bi bi-circle"></i><span>Laporan 1</span>
        </a></li>

		<li><a href= "tbl_lap2" >
              <i class="bi bi-circle"></i><span>Laporan 2</span>
        </a></li>

		<li><a href= "tbl_lap3" >
              <i class="bi bi-circle"></i><span>Laporan 3</span>
        </a></li>
						
		<li><a href= "tbl_user" >
              <i class="bi bi-circle"></i><span>Master User</span>
        </a></li>					

		<li><a href="main-resume?pu='.$pu.'&pi='.$pi.'&pl='.$pl.'" >
              <i class="bi bi-circle"></i><span>Resume Daily</span>
        </a></li>

		<li><a href= "main-weekly" >
              <i class="bi bi-circle"></i><span>Resume Weekly</span>
        </a></li>
									  		  
	</ul></li>';


		
//echo '
//	<li class="nav-item">
//        <a class="nav-link collapsed" data-bs-target="#nav-rsm" data-bs-toggle="collapse" href="#">
//         <i class="bi bi-watch"></i><span>Resume</span><i class="bi bi-chevron-down ms-auto"></i>
//        </a>
//       <ul id="nav-rsm" class="nav-content collapse" data-bs-parent="#sidebar-nav">
//		<li><a href="main-resume?pu='.$pu.'&pi='.$pi.'&pl='.$pl.'" >
//              <i class="bi bi-circle"></i><span>Resume Daily</span>
//        </a></li>

//		<li><a href= "main-weekly" >
//              <i class="bi bi-circle"></i><span>Resume Weekly</span>
//        </a></li>	

//		<li><a href= "zoom-window" >
//              <i class="bi bi-circle"></i><span>Zoom</span>
//        </a></li>	
	  		  
//	</ul></li>';

	
//	echo '
//      <li class="nav-item">
//        <a class="nav-link collapsed" href="main-dashboard?pu=<?php echo $pu &pi=<?php echo $pi &pl=<?php //echo $pl ">
//        <i class="bi bi-x-diamond-fill"></i><span>Main Dashboard</span>
//        </a>
//      </li>';	
	  	  	
	   } ?>
	  
                    
 <!-- SUB 1 REPORT -->    
<?php
$mn1 = '8'; 	
 	for($mn0 = 0; $mn0<=$mn1;$mn0++){ 
	$cekmenu = mysqli_query($conn, "SELECT * FROM db_otoritas WHERE fullname='$fullname' and id1='$mn0' group by file_link,fullname order by id1 ");
	if(mysqli_num_rows($cekmenu)>0){
	$kb2 = mysqli_query($conn, "SELECT * FROM db_menu WHERE id1='$mn0' ");	
	while ($fn2 = mysqli_fetch_array($kb2)){ $id1 = $fn2['id1']; $group1 = $fn2['group1'];  }   
	if($mn0==0){$f = 'bx bxl-stack-overflow';}
	elseif($mn0==1){$f = 'bi bi-bar-chart';}
	elseif($mn0==2){$f = 'bi bi-truck';}
	elseif($mn0==3){$f = 'bi bi-minecart-loaded';} //bxs-building-house
	elseif($mn0==4){$f = 'bx bxs-baby-carriage';}
	elseif($mn0==5){$f = 'bx bxs-vial';}
	elseif($mn0==6){$f = 'bi bi-cloud-lightning-rain-fill';}
	elseif($mn0==7){$f = 'bi bi-tools';}
	elseif($mn0==8){$f = 'bi bi-chat-text';}
	echo '<li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#nav-'.$id1.'" data-bs-toggle="collapse" href="#">
          <i class="'.$f.'"></i><span>'.$group1.'</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="nav-'.$id1.'" class="nav-content collapse" data-bs-parent="#sidebar-nav">';
 
    $kc2 = mysqli_query($conn, "SELECT * FROM db_menu WHERE id1='$mn0' order by sub1,id_order ");	
    while ($fc2 = mysqli_fetch_array($kc2)){ $id2 = $fc2['id2']; $group4 = $fc2['group4']; $file_link = $fc2['file_link'];
	$ceksubmenu = mysqli_query($conn, "SELECT * FROM db_otoritas WHERE fullname='$fullname' and file_link='$file_link' group by file_link,fullname ");
	if(mysqli_num_rows($ceksubmenu)>0){
		$url = $file_link.'?pu='.$pu.'&pi='.$pi.'&pl='.$pl;
		echo '<li>
			<a href= "'.$url.'" >
              <i class="bi bi-circle"></i><span>'.$group4.'</span>
            </a>
          </li>';  
          }   }	  
                     
 echo '</ul> </li>'; } } //} ?>

 
 <!-- SUB 2 PROSES -->        
 <?php  
if($fullname=='fahrul.fauzi' or $fullname=='sutarno'){
echo '<li class="nav-heading">Administrator</li>
<li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#admin-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-person-circle"></i><span>Admin</span><i class="bi bi-chevron-down ms-auto"></i></a>
        <ul id="admin-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">	
			<li><a href="otoritas">Otoritas User</a></li>
			<li><a href="id_detail">Sicron Id Detail</a></li>
			<li><a href="id_unit">Sicron Unit</a></li>
			<li><a href="sincron_hancak">Kalkulasi Hancak tdk Tuntas</a></li>				
			<li><a href="upload_db_mingguan">Db Mingguan</a></li>
			<li><a href="kanban">Tampilkan Kanban Harian</a></li>
			<li><a href="sum_array">Tarik btec.bumitama.com</a></li>
  			
</ul></li>';
 }
		  
 	for($mn0 = 101; $mn0<=104;$mn0++){ 
	$cekmenu = mysqli_query($conn, "SELECT * FROM db_otoritas WHERE fullname='$fullname' and id1='$mn0' ");
	if(mysqli_num_rows($cekmenu)>0){
	$kb2 = mysqli_query($conn, "SELECT * FROM db_menu WHERE id1='$mn0'  ");	
	while ($fn2 = mysqli_fetch_array($kb2)){ $id1 = $fn2['id1']; $group1 = $fn2['group1'];  }   
	if($mn0==101){$f = 'bi bi-cloud-upload-fill';}
	elseif($mn0==102){$f = 'bi bi-cloud-upload-fill';}
	elseif($mn0==103){$f = 'bx bxs-factory';} 
	elseif($mn0==104){$f = 'bi bi-droplet-half';} 
	echo '<li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#nav-'.$id1.'" data-bs-toggle="collapse" href="#">
          <i class="'.$f.'"></i><span>'.$group1.'</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="nav-'.$id1.'" class="nav-content collapse" data-bs-parent="#sidebar-nav">';
 
    $kc2 = mysqli_query($conn, "SELECT * FROM db_menu WHERE id1='$mn0' order by sub1,id_order ");	
    while ($fc2 = mysqli_fetch_array($kc2)){ $id2 = $fc2['id2']; $group4 = $fc2['group4']; $file_link2 = $fc2['file_link'];
	$ceksubmenu = mysqli_query($conn, "SELECT * FROM db_otoritas WHERE fullname='$fullname' and id1='$mn0' and id2='$id2' ");
	if(mysqli_num_rows($ceksubmenu)>0){   
		$url2 = $file_link2.'?pu='.$pu.'&pi='.$pi.'&pl='.$pl;
		echo '<li>
			<a href= "'.$url2.'" >
            
              <i class="bi bi-circle"></i><span>'.$group4.'</span>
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
    <div class="table_wrapper">
        <div class="tableFixHead">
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
<td scope="row" style="vertical-align:middle" align="left"><?php echo $mn['group4']; ?></td>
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
<!-- JS -->
<script src="../menu/assets/js/main.js"></script>
<script>
$(document).on('click', '.cari', function (e) {	
var lk = $(this).attr('cr');
//window.location = lk;
alert(lk);
$('#menu').modal('hide'); 
})
</script>
</body>
</html>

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
        var currIEZoom = 100;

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
				data: {u : currIEZoom + '%'}, success: function(data){ } });
				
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
				data: {u : currIEZoom + '%'}, success: function(data){ } });
				
		       //var url = "zoom?u=" + currIEZoom + '%';
               //window.location.href = url;			
        };
    </script>