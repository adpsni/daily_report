<?php include 'conn.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Carlog Driver</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="../style/img/icon.png" rel="icon">
  <link href="../style/assets_ms/img/apple-touch-icon.png" rel="apple-touch-icon">
  <link href="../style/assets_ms/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../style/assets_ms/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../style/assets_ms/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="../style/assets_ms/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="../style/assets_ms/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="../style/assets_ms/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="../style/assets_ms/vendor/simple-datatables/style.css" rel="stylesheet">
  <link href="../style/assets_ms/css/style.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: NiceAdmin - v2.2.2
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== 
  style="background:#E6FFE6"
  -->
</head>

<body style="zoom: <?php echo $zoom ?>">

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center" style="background-color:darkorange">

    <div class="d-flex align-items-center justify-content-between">
      <a href="home" class="logo d-flex align-items-center">
        <img src="../style/img/icon.png" alt="">
        <span class="d-none d-lg-block">Carlog | Driver</span>
      </a>
	  
      <i class="bi bi-list toggle-sidebar-btn">Daftar Menu</i>
    </div><!-- End Logo -->
          <a class="nav-link nav-icon" href="#" onclick="minus()" >
            <i class="ri-zoom-out-line toggle-sidebar-btn" ></i>
          </a>
          <a class="nav-link nav-icon" href="#" onclick="plus()" >
            <i class="ri-zoom-in-line toggle-sidebar-btn" ></i>
          </a>

          
    <!-- End Search Bar -->

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">
        <li class="nav-item dropdown pe-3">          
          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <span class="d-none d-md-block dropdown-toggle ps-2"><?php echo $pengguna ?></span>
          </a><!-- End Profile Iamge Icon -->
          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6>Aplikasi Carlog</h6>
              <span><?php echo $role ?></span>
            </li>
            
			<li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item d-flex align-items-center" href="#">
                <i class="bi bi-person"></i>
                <span><?php echo $traksi_log.'/'.$alokasi_unit ?></span>
              </a>
            </li>
            
			<li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item d-flex align-items-center" href="#">
                <i class="bi bi-gear"></i>
                <span><?php echo $no_io_log ?></span>
              </a>
            </li>
            
            <li><hr class="dropdown-divider"></li>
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

  <?php include 'sidebar.php'; include 'footer.php'; ?>
<a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>  

  <script src="../style/assets_ms/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../style/assets_ms/vendor/quill/quill.min.js"></script>
  <script src="../style/assets_ms/vendor/tinymce/tinymce.min.js"></script>
  <script src="../style/assets_ms/vendor/php-email-form/validate.js"></script>
  <script src="../style/assets_ms/js/main.js"></script>
  <script src="../style/jquery-zoom.js"></script>
        <script>
        var currFFZoom = 1;
        var currIEZoom = <?php echo str_replace("%","",$zoom) ?>;

        function plus(){
                var step = 0.01;
                currFFZoom += step;
                $('body').css('MozTransform','scale(' + currFFZoom + ')');
                var stepie = 5;
                currIEZoom += stepie;
                $('body').css('zoom', ' ' + currIEZoom + '%');
          $.ajax({ method: 'POST', url: 'zoom',
            data: {zoom : currIEZoom + '%'}, success: function(data){ 
          } });			
        };

        function minus(){
                var step = 0.01;
                currFFZoom -= step;
                $('body').css('MozTransform','scale(' + currFFZoom + ')');
                var stepie = 5;
                currIEZoom -= stepie;
                $('body').css('zoom', ' ' + currIEZoom + '%');
          $.ajax({ method: 'POST', url: 'zoom',
          data: {zoom : currIEZoom + '%'}, success: function(data){ 
          } });		
        };	
    </script>
</body>
</html>