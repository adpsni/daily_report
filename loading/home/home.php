<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <?php include 'conn.php'; ?>
  <title>CPO/PK</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="../style/img/bga2.png" rel="icon">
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
  ======================================================== -->
</head>

<body style="background:#FFFBFD">

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="dashboard" class="logo d-flex align-items-center">
        <img src="../style/img/bga2.png" alt="">
        <span class="d-none d-lg-block">CPO/PK</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

    <!-- <div class="search-bar">
      <form class="search-form d-flex align-items-center" method="POST" action="#">
        <input type="text" name="query" placeholder="Search" title="Enter search keyword">
        <button type="submit" title="Search"><i class="bi bi-search"></i></button>
      </form>
    </div> -->

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <li class="nav-item d-block d-lg-none">
          <a class="nav-link nav-icon search-bar-toggle " href="#">
            <i class="bi bi-search"></i>
          </a>
        </li><!-- End Search Icon-->

        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <span class="d-none d-md-block dropdown-toggle ps-2"><?php echo $username ?></span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6>CPO/PK</h6>
              <span>-</span>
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

  <?php include 'sidebar.php'; include 'footer.php'; ?>
<a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>  

  <!-- Vendor JS Files -->
  <script src="../style/assets_ms/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  
  <script src="../style/assets_ms/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="../style/assets_ms/vendor/chart.js/chart.min.js"></script>
  <script src="../style/assets_ms/vendor/echarts/echarts.min.js"></script>
  <script src="../style/assets_ms/vendor/quill/quill.min.js"></script>
  <script src="../style/assets_ms/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="../style/assets_ms/vendor/tinymce/tinymce.min.js"></script>

  <!-- Template Main JS File -->
  <script src="../style/assets_ms/js/main.js"></script>

</body>

</html>