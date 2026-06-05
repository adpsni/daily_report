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
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
<link rel="shortcut icon" href="../img/bga2.png" />  
  <link href="../img/bga2.png" rel="apple-touch-icon">
  
    <title>Daily Report Management</title>

    <!-- Bootstrap CSS CDN -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/css/bootstrap.min.css" integrity="sha384-9gVQ4dYFwwWSjIDZnLEWnxCjeSWFphJiwGPXr1jddIhOegiu1FwO5qRGvFXOdJZ4" crossorigin="anonymous">
    <!-- Our Custom CSS -->
    <link rel="stylesheet" href="style3.css">
    <!-- Scrollbar Custom CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/malihu-custom-scrollbar-plugin/3.1.5/jquery.mCustomScrollbar.min.css">

    <!-- Font Awesome JS -->
    <script defer src="https://use.fontawesome.com/releases/v5.0.13/js/solid.js" ></script>
    <script defer src="https://use.fontawesome.com/releases/v5.0.13/js/fontawesome.js"></script>

<?php //include 'cssjs.php'; ?>

</head>

<body>

    <div class="wrapper">
        <!-- Sidebar  -->
        <nav id="sidebar">
            <div id="dismiss">
                <i class="fas fa-arrow-left"></i>
            </div>

            <div class="sidebar-header">
                <h5>Daily Report</h5>
            </div>

            <ul class="list-unstyled components">
            
                <li> <!-- <li class="active">  -->
                    <a href="#homeSubmenu" data-toggle="collapse" aria-expanded="false">FFB Production</a>
                    <ul class="collapse list-unstyled" id="homeSubmenu"><li>
                        <a href="ffb_production<?php echo $Grafik_aktif ?>?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
                        Dashboard</a></li>
				<li><a href="#homeSubmenu2" data-toggle="collapse" aria-expanded="false">FFB Internal</a>
                    <ul class="collapse list-unstyled" id="homeSubmenu2">
                        <li>
                        <a href="tbl_prod_int?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
                        Table</a>
                        </li>
                        <li>
                        <a href="grf<?php echo $Grafik_aktif ?>_prod_intba?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
                        Grafik</a>
                        </li>
                    </ul>
                </li>
				<li><a href="#homeSubmenu3" data-toggle="collapse" aria-expanded="false">FFB Eksternal</a>
                    <ul class="collapse list-unstyled" id="homeSubmenu3">
                        <li>
                        <a href="tbl_prod_ext?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
                        Table</a>
                        </li>
                        <li>
                        <a href="grf<?php echo $Grafik_aktif ?>_prod_extba?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
                        Grafik</a>
                        </li>
                    </ul>
                </li>                  
                </ul>
                </li>
 <!-- --------------------------------------------  -->  
<li><a href="#homemill" data-toggle="collapse" aria-expanded="false">Mill Production</a>
<ul class="collapse list-unstyled" id="homemill"><li>
<li><a href="mill_process<?php echo $Grafik_aktif ?>?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">Process</a></li>
<li><a href="mill_extraction<?php echo $Grafik_aktif ?>?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">Extraction</a></li>
<li><a href="tbl_mill_process?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">Utilitas</a></li>
<li><a href="tbl_mill_palmproduct?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">Palm Product</a></li>                        
				<li><a href="#mill2" data-toggle="collapse" aria-expanded="false">OER</a>
                    <ul class="collapse list-unstyled" id="mill2">
                        <li>
                        <a href="tbl_mill_oer?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
                        Table</a>
                        </li>
                        <li>
                        <a href="grf<?php echo $Grafik_aktif ?>_mill_oer?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
                        Grafik</a>
                        </li>
                    </ul>
                </li>
				<li><a href="#mill3" data-toggle="collapse" aria-expanded="false">KER</a>
                    <ul class="collapse list-unstyled" id="mill3">
                        <li>
                        <a href="tbl_mill_ker?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
                        Table</a>
                        </li>
                        <li>
                        <a href="grf<?php echo $Grafik_aktif ?>_mill_ker?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
                        Grafik</a>
                        </li>
                    </ul>
                </li>
<li><a href="tbl_mill_ffa?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">FFA</a></li> 
<li><a href="tbl_mill_stock?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">Stock CPO & KER</a></li>                 
				<li><a href="#mill4" data-toggle="collapse" aria-expanded="false">Losess</a>
                    <ul class="collapse list-unstyled" id="mill4">
                        <li>
                        <a href="tbl_mill_cpolosess?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
                        Oil Losess</a>
                        </li>
                        <li>
                        <a href="tbl_mill_kerlosess?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
                        Kernel Losess</a>
                        </li>
                    </ul>
                </li>
                                                  
                </ul>
                </li>
 <!-- --------------------------------------------  -->  
<li><a href="#harvesting" data-toggle="collapse" aria-expanded="false">Harvesting</a>
<ul class="collapse list-unstyled" id="harvesting"><li>
<li><a href="harvesting<?php echo $Grafik_aktif ?>?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">Dashboard</a></li>
<li><a href="tbl_pn_luaspanen?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">Luas Dipanen</a></li>
<li><a href="tbl_pn_pus?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i>Pusingan > 9 hari
            </a></li>
<li><a href="tbl_pn_restankbn?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i>Restan Kebun
            </a></li>
<li><a href="tbl_pn_tkpanen?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i>Tenaga kerja Panen
            </a> </li>
<li><a href="tbl_pn_putpanen?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i>Output Pemanen
            </a> </li>

<li><a href="tbl_pn_hkepanen?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i>% HKE Panen
              </a> </li>              
                                                  
                </ul>
                </li>
 <!-- --------------------------------------------  -->     
<li><a href="#quality" data-toggle="collapse" aria-expanded="false">FFB Quality</a>
<ul class="collapse list-unstyled" id="quality"><li>
<li><a href="tbl_mb_resume?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>Resume</span>
            </a></li>
<li><a href="tbl_mb_ripeness?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>Ripeness</span>
            </a></li>
<li><a href="tbl_mb_kontaminasi?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>Contamination</span>
            </a></li>
<li> <a href="tbl_mb_brondolan?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>Losses</span>
            </a></li>     
<li><a href="tbl_mb_unripe?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>Unripe</span>
            </a></li> 
<li><a href="tbl_mb_vcut?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>V-Cut</span>
            </a></li> 
<li><a href="tbl_mb_underripe?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>Underripe</span>
            </a></li> 
<li><a href="tbl_mb_overripe?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>">
              <i class="bi bi-circle"></i><span>Overripe</span>
            </a></li>  
                                                  
                </ul>
                </li>
 <!-- --------------------------------------------  -->      
<li><a href="#rainfall" data-toggle="collapse" aria-expanded="false">Rainfall</a>
<ul class="collapse list-unstyled" id="rainfall"><li>
<li><a href="curah_hujan?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>">Rainfall</a></li>
                                                  
                </ul>
                </li>
 <!-- --------------------------------------------  -->   
<hr>           
<li><a href="account">Account Setting</a></li>
<li><a href="../logout">Logout</a></li>
            </ul>


        </nav>

        <!-- Page Content  -->      
        <div id="content">

            <nav class="navbar navbar-expand-lg navbar-light bg-light">
                <div class="container-fluid">

                    <button type="button" id="sidebarCollapse" class="btn btn-info">
                        <i class="fas fa-align-left"></i>
                        <span>Daily Report</span>
                    </button>
                    <button class="btn btn-dark d-inline-block d-lg-none ml-auto" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                        <i class="fas fa-align-justify"></i>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="nav navbar-nav ml-auto">

                                
                            <li class="nav-item active">
                                <a class="nav-link" href="#">Page</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">Page</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>

<!-- -------------------------------------- -->
    
        </div>
    </div>


    <div class="overlay"></div>

    <!-- jQuery CDN - Slim version (=without AJAX) -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <!-- Popper.JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js"></script>
    <!-- jQuery Custom Scroller CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/malihu-custom-scrollbar-plugin/3.1.5/jquery.mCustomScrollbar.concat.min.js"></script>

    <script type="text/javascript">
        $(document).ready(function () {
            $("#sidebar").mCustomScrollbar({
                theme: "minimal"
            });

            $('#dismiss, .overlay').on('click', function () {
                $('#sidebar').removeClass('active');
                $('.overlay').removeClass('active');
            });

            $('#sidebarCollapse').on('click', function () {
                $('#sidebar').addClass('active');
                $('.overlay').addClass('active');
                $('.collapse.in').toggleClass('in');
                $('a[aria-expanded=true]').attr('aria-expanded', 'false');
            });
        });
    </script>
</body>

</html>