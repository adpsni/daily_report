<?php include 'conn.php';  include 'comp_ip.php'; 
$time_sekarang = time();
if(isset($_GET['pu'])){
if(isset($_GET['pu'])==''){$pu = 'BGA';}else{$pu = $_GET['pu'];}
if(isset($_GET['pi'])==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $_GET['pi'];}
if(isset($_GET['pl'])==''){$pl = date("Y-m-d",strtotime("-2 days",$time_sekarang));}else{$pl = $_GET['pl'];}
}else{
if($user_name=='administrator' or $user_name=='admin'){$pu = 'BGA';	}else{$pu=$user_name;}	
$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));
$pl = date("Y-m-d",strtotime("-2 days",$time_sekarang)); }
?>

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

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="#" class="logo d-flex align-items-center">
        <img src="../img/bga2.png" alt="" height="527">
        <span class="d-none d-lg-block">Daily Report</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->


    
    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <li class="nav-item d-block d-lg-none">
          <a class="nav-link nav-icon search-bar-toggle " href="#">
            <i class="bi bi-search"></i>
          </a>
        </li><!-- End Search Icon-->


        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <span class="d-none d-md-block dropdown-toggle ps-2"><?php echo $pengguna ?></span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6>Reporting</h6>
              <span>Daily Dashboard</span>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="account">
                <i class="bi bi-gear"></i>
                <span>Account Settings</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="../logout">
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

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#dashboard-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-menu-button-wide"></i><span>Dashboard</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="dashboard-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="ffb_production<?php echo $Grafik_aktif ?>?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>" >
              <i class="bi bi-circle"></i><span>FFB Production</span>
            </a>
          </li>
          <li>
            <a href="mill_process<?php echo $Grafik_aktif ?>?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>Mill Process</span>
            </a>
          </li>
          <li>
            <a href="mill_extraction<?php echo $Grafik_aktif ?>?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>Mill Extraction</span>
            </a>
          </li>
          <li>
            <a href="harvesting<?php echo $Grafik_aktif ?>?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>Harvesting</span>
            </a>
          </li>
          <li>
            <a href="tbl_trs_productivity?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>Traction</span>
            </a>
          </li>      
        </ul>
      </li><!-- End Components Nav -->
    
    
    
      <li class="nav-item active">
        <a class="nav-link collapsed" data-bs-target="#ffbproduction-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-journal-text"></i><span>FFB Production</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="ffbproduction-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="ffb_production<?php echo $Grafik_aktif ?>?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>Dashboard</span>
            </a>
          </li>         
          <li>
            <a href="tbl_prod_int?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>FFB Internal (Table)</span>
            </a>
          </li>
          <li>
            <a href="grf<?php echo $Grafik_aktif ?>_prod_intba?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>FFB Internal (Chart)</span>
            </a>
          </li>
        
          <li>
            <a href="tbl_prod_ext?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>FFB Eksternal (Table)</span>              
            </a>
          </li>
          <li>
            <a href="grf<?php echo $Grafik_aktif ?>_prod_extba?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>FFB Eksternal (Chart)</span>
            </a>
          </li>          
        </ul>
      </li><!-- End Forms Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#millproduction-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-layout-text-window-reverse"></i><span>Mill Production</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="millproduction-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>    
            <a href="mill_process<?php echo $Grafik_aktif ?>?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>Dashboard Process</span>
            </a>
          </li>
          <li>
            <a href="mill_extraction<?php echo $Grafik_aktif ?>?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>Dashboard Extraction</span>
            </a>
          </li>
          <li>
            <a href="tbl_mill_process?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>Mill Utilitas</span>
            </a>
          </li>
          <li>
            <a href="tbl_mill_palmproduct?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>Palm Product</span>
            </a>
          </li>
          <li>
            <a href="tbl_mill_oer?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>OER Table</span>
            </a>
          </li>
          <li>
            <a href="grf<?php echo $Grafik_aktif ?>_mill_oer?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>OER Chart</span>
            </a>
          </li>
          <li>
            <a href="tbl_mill_ker?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>KER Table</span>
            </a>
          </li>
          <li>
            <a href="grf<?php echo $Grafik_aktif ?>_mill_ker?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>KER Chart</span>
            </a>
          </li>
          <li>
            <a href="tbl_mill_ffa?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>FFA</span>
            </a>
          </li>
          <li>
            <a href="tbl_mill_stock?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>Stock CPO & KER</span>
            </a>
          </li>
          <li>
            <a href="tbl_mill_cpolosess?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>Oil Losess</span>
            </a>
          </li>
          <li>
            <a href="tbl_mill_kerlosess?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>Kernel Losess</span>
            </a>
          </li>      
                                                              
        </ul>
      </li><!-- End Tables Nav -->

        
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#harvesting-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-gem"></i><span>Harvesting</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="harvesting-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="harvesting<?php echo $Grafik_aktif ?>?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>Dashboard</span>
            </a>
          </li>
          <li>
            <a href="tbl_pn_luaspanen?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>Luas Dipanen</span>
            </a>
          </li>
          <li>
            <a href="tbl_pn_pus?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>Pusingan > 9 hari</span>
            </a>
          </li>
          <li>
            <a href="tbl_pn_restankbn?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>Restan Kebun</span>
            </a>
          </li>
          <li>
            <a href="tbl_pn_tkpanen?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>Tenaga kerja Panen</span>
            </a>
          </li>
          <li>
            <a href="tbl_pn_putpanen?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>Output Pemanen</span>
            </a>
          </li>
          <li>
            <a href="tbl_pn_hkepanen?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>% HKE Panen</span>
            </a>
          </li>          
        </ul>
      </li><!-- End Icons Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#ffbquality-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-gem"></i><span>FFB Quality</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="ffbquality-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="tbl_mb_resume?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>Resume</span>
            </a>
          </li>
          <li>
            <a href="tbl_mb_ripeness?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>Ripeness</span>
            </a>
          </li>
          <li>
            <a href="tbl_mb_kontaminasi?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>Contamination</span>
            </a>
          </li>
          <li>
            <a href="tbl_mb_brondolan?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>% Berondolan</span>
            </a>
          </li>     
          <li>
            <a href="tbl_mb_unripe?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>Unripe</span>
            </a>
          </li> 
          <li>
            <a href="tbl_mb_vcut?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>V-Cut</span>
            </a>
          </li> 
          <li>
            <a href="tbl_mb_underripe?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>Underripe</span>
            </a>
          </li> 
          <li>
            <a href="tbl_mb_overripe?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>Overripe</span>
            </a>
          </li>                               
        </ul>
      </li><!-- End Icons Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#rainfall-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-gem"></i><span>Rainfall</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="rainfall-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="curah_hujan?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>">
              <i class="bi bi-circle"></i><span>Rainfall</span>
            </a>
          </li>                              
        </ul>
      </li><!-- End Icons Nav -->      
      
 <?php if($fullname=='fahrul.fauzi'){
	echo '
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#harian-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-gem"></i><span>Upload Harian</span><i class="bi bi-chevron-down ms-auto"></i></a>
        <ul id="harian-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
		
			<li><a href="upload_produksi_aktual_harian?pu=&pi=&pl=">Aktual Produksi</a></li>
			<li><a href="upload_produksi_budget_harian?pu=&pi=&pl=">Budget Produksi</a></li>
			<li><a href="upload_mill_harian?pu=&pi=&pl=">A. Mill Harian</a></li>
			<li><a href="upload_mill_detail?pu=&pi=&pl=">B. Mill Harian</a></li>
			<li><a href="upload_mill_detail?pu=&pi=&pl=">C. Mill Harian</a></li>
			<li><a href="upload_panen_harian?pu=&pi=&pl=">Harvesting</a></li>	
			<li><a href="upload_mutu_buah?pu=&pi=&pl=">Mutu Buah</a></li>
			<li><a href="upload_curahhujan?pu=&pi=&pl=">Curah Hujan</a></li>	
			<li><a href="upload_traksi_harian?pu=&pi=&pl=">Traksi</a></li>
			<li><a href="upload_traksi_tbs_internal_harian?pu=&pi=&pl=">Traksi (TBS Internal)</a></li>	
		</ul></li>
					

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#bulanan-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-gem"></i><span>Upload Bulanan</span><i class="bi bi-chevron-down ms-auto"></i></a>
        <ul id="bulanan-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
			<li><a href="upload_produksi_aktual_bulanan?pu=&pi=&pl=">Aktual Produksi</a></li>
			<li><a href="upload_produksi_budget_bulanan?pu=&pi=&pl=">Budget Produksi</a></li>
			<li><a href="upload_mill_bulanan?pu=&pi=&pl=">Mill</a></li>
			<li><a href="upload_target_panen?pu=&pi=&pl=">Target Panen</a></li>
			<li><a href="upload_panen_bulanan?pu=&pi=&pl=">Aktual Panen</a></li>
			<li><a href="upload_mutu_buah_bln?pu=&pi=&pl=">Mutu Buah</a></li>
			<li><a href="upload_curahhujan_bln?pu=&pi=&pl=">Curah Hujan</a></li>					
</ul></li>'; } ?>
    

              
      <li class="nav-heading">Account</li>

      <li class="nav-item">
        <a class="nav-link collapsed" href="account">
        <i class="bi bi-person"></i><span>Account Setting</span>
        </a>
      </li>

    </ul>

  </aside><!-- End Sidebar-->
</div>

<div class="overlay"></div>
<!-- JS -->
<script src="../menu/assets/js/main.js"></script>



</body>
</html>

