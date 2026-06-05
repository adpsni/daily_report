<?php
ob_start();
//session_start();
if(!isset($_SESSION['login'])){
	header('location:login.php');
}
include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Tracking Dokumen</title>
  <meta content="" name="description">
  <meta content="" name="keywords">
</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center" style=" background-color:#256D85">

    <div class="d-flex align-items-center justify-content-between">
      <a href="index" class="logo d-flex align-items-center">
        <img src="" alt="" class="main-logo">
        <span class="d-none d-lg-block" style="color:#FFF">Tracking Dokumen</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn" style="color:#FFF"></i>
    </div><!-- End Logo -->

    <div class="search-bar" style=" margin-left:30px;font-family:'Courier New', Courier, monospace; font-size:25px; color:#FFF">
<?php //echo  indonesian_date (time()); ?>
    </div>
	<div id="jam2" style=" font-family:'Courier New', Courier, monospace; font-size:25px; color:#FFF"></div>

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <li class="nav-item d-block d-lg-none">
          <a class="nav-link nav-icon search-bar-toggle " href="#">
            <?php echo $_SESSION['namalengkap'] ?>
          </a>
        </li><!-- End Search Icon-->

        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <span class="d-none d-md-block dropdown-toggle ps-2" style="font-size:15px; color:#FFF"><?php echo $_SESSION['namalengkap'] ?></span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6>FTB & BAPP Tracking</h6>
              <span>Monoting Status Dokumen</span>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="#">
                <i class="bi bi-person"></i>
                <span>My Profile</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="#">
                <i class="bi bi-gear"></i>
                <span>Account Settings</span>
              </a>
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="#">
                <i class="bi bi-gear"></i>
                <span>Database</span>
              </a>
            </li>
            
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="logout">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
              </a>
            </li>

          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->

      </ul>
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->

  <?php include 'sidebar.php'; //include 'footer.php'; ?>
<a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>  


  <link href="assets_ms/img/apple-touch-icon.png" rel="apple-touch-icon">
  <link href="assets_ms/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets_ms/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets_ms/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets_ms/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="assets_ms/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="assets_ms/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets_ms/vendor/simple-datatables/style.css" rel="stylesheet">
  <link href="assets_ms/css/style.css" rel="stylesheet">
  
  <script src="assets_ms/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets_ms/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="assets_ms/vendor/chart.js/chart.min.js"></script>
  <script src="assets_ms/vendor/echarts/echarts.min.js"></script>
  <script src="assets_ms/vendor/quill/quill.min.js"></script>
  <script src="assets_ms/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="assets_ms/vendor/tinymce/tinymce.min.js"></script>
  <script src="assets_ms/js/main.js"></script>

<script type="text/javascript">
        window.onload = function() { jam(); }
       
        function jam() {
            var e = document.getElementById('jam'),
            d = new Date(), h, m, s;
            h = d.getHours();
            m = set(d.getMinutes());
            s = set(d.getSeconds());
       
            e.innerHTML = h +':'+ m +':'+ s;
       
            setTimeout('jam()', 1000);
        }
       
        function set(e) {
            e = e < 10 ? '0'+ e : e;
            return e;
        }
    </script>
    
</body>

</html>