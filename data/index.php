<?php include 'conn.php';
include 'comp_ip.php';
include 'style-table-respon.php';

session_start();
if (!isset($_SESSION['fullname'])) {
  header("location:https://dashboard.bumitama.co.id/daily_report/login");
  exit();
} elseif (isset($_SESSION['fullname']) && !isset($_SESSION['daily_report'])) {
  header("location: ../update_visitor");
}

// Cek apakah sesi sudah timeout atau belum
$timeout_duration = 3600;
if (isset($_SESSION['last_activity'])) {
  $elapsed_time = time() - $_SESSION['last_activity'];
  if ($elapsed_time > $timeout_duration) {
    session_destroy();
    header("Location:https://dashboard.bumitama.co.id/daily_report/login");
    exit();
  }
}
$_SESSION['last_activity'] = time();

$directoryURI = $_SERVER['REQUEST_URI'];
$path = parse_url($directoryURI, PHP_URL_PATH);
$queryString = parse_url($directoryURI, PHP_URL_QUERY);
parse_str($queryString, $queryParams);
$components = explode('/', $path);
$first_part = $components[3];
$tab_id = isset($queryParams['tab_id']) ? $queryParams['tab_id'] : null;


$time_sekarang = time();
if ($user_name == 'Administrator' or $user_name == 'Admin') {
  $balik = 'BGA';
} elseif (substr($user_name, 0, 3) == 'REG' or substr($user_name, 0, 3) == 'Are' or substr($user_name, 0, 3) == 'KAL' or substr($user_name, 0, 3) == 'RIA') {
  $balik = $user_name;
} else {
  $balik = '';
}
if (isset($_GET['pu']) == '') {
  $pu = $balik;
} else {
  $pu = $_GET['pu'];
}

$pu0 = mysqli_query($conn, "SELECT nama_region FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='ESTATE')  ");
if (mysqli_num_rows($pu0) == 0) {
  $pu = 'BGA';
} else {
  $pu = $pu;
}
if (!isset($_GET['pi']) || $_GET['pi'] == '') {
  $pi = date('Y-m-d', strtotime('-1 days', $time_sekarang));
} else {
  $pi = $_GET['pi'];
}
if (!isset($_GET['pl']) || $_GET['pl'] == '') {
  $pl = date('Y-m-d', strtotime('-2 days', $time_sekarang));
} else {
  $pl = $_GET['pl'];
}
if ($pi == '') {
  $pi = date('Y-m-d', strtotime('-1 days', $time_sekarang));
} else {
  $pi = $pi;
}
if ($pl == '') {
  $pl = date('Y-m-d', strtotime('-2 days', $time_sekarang));
} else {
  $pl = $pl;
}

$skr = date('Y-m-d', strtotime('-0 days', $time_sekarang));
if (substr(substr($skr, 5, 2), 0, 1) == 0) {
  $bulan = substr(substr($skr, 5, 2), 1);
} else {
  $bulan = substr($skr, 5, 2);
}
if (isset($_GET['bln'])) {
  $bln1 = $bln;
} else {
  $bln1 = $bulan;
}

if ($bln1 == 1) {
  $periode = 'JANUARI';
} elseif ($bln1 == 2) {
  $periode = 'FEBRUARI';
} elseif ($bln1 == 3) {
  $periode = 'MARET';
} elseif ($bln1 == 4) {
  $periode = 'APRIL';
} elseif ($bln1 == 5) {
  $periode = 'MEI';
} elseif ($bln1 == 6) {
  $periode = 'JUNI';
} elseif ($bln1 == 7) {
  $periode = 'JULI';
} elseif ($bln1 == 8) {
  $periode = 'AGUSTUS';
} elseif ($bln1 == 9) {
  $periode = 'SEPTEMBER';
} elseif ($bln1 == 10) {
  $periode = 'OKTOBER';
} elseif ($bln1 == 11) {
  $periode = 'NOVEMBER';
} elseif ($bln1 == 12) {
  $periode = 'DESEMBER';
} else {
  $periode = $bln1;
}  //Bulan
$thn1 = date('Y', strtotime($pi)); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta property="og:title" content="Daily Report" />
  <meta property="og:description" content="Automation & Digitalization Plantation | Corporate Social Responsibility" />
  <meta property="og:url" content="https://dashboard.bumitama.co.id/daily_report" />
  <meta property="og:image" content="https://dashboard.bumitama.co.id/daily_report/img/bga2.png" />

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Daily Report Management</title>
  <meta content="" name="description">
  <meta content="" name="keywords">
  <link rel="shortcut icon" href="../img/bga2.png" />
  <link href="../img/bga2.png" rel="apple-touch-icon">
  <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

  <style>
    /* ZOOM */
    .zoom-container {
      display: flex;
      align-items: center;
      width: auto;
      margin-bottom: 20px;
    }

    .zoom-slider {
      flex-grow: 1;
      margin: 0 10px;
    }

    /* END ZOOM */
    .rating {
      display: inline-block;
    }

    .rating input[type="radio"] {
      display: none;
    }

    .rating label {
      font-size: 40px;
      margin: 0;
      cursor: pointer;
    }

    .rating label::before {
      content: '\2605';
      /* Unicode character for star */
    }

    .rating input[type="radio"]:checked+label::before,
    .rating input[type="radio"]:hover+label::before {
      color: gold;
      /* Change color when selected or hovered */
    }

    .active3 {
      background: rgb(255, 255, 255);
      background: linear-gradient(90deg, rgba(255, 255, 255, 1) 45%, rgba(227, 241, 157, 1) 81%);
      border-radius: 10px;
    }


    @media (max-width: 768px) {

      /* .zoom-slider {
        display: none;
      } */

      .search-menu {
        display: none !important;
      }

      .input-group {
        width: auto !important;
      }

      .btn-search {
        border-bottom-left-radius: 5px !important;
        border-top-left-radius: 5px !important;
      }
    }
  </style>

  <?php include 'cssjs.php'; ?>
  <style>
    .modal-backdrop {
      position: fixed;
      top: 0;
      left: 0;
      z-index: 1040;
      width: 100% !important;
      height: 100% !important;
      background-color: #000;
      opacity: 0.5;
    }

    #overlay {
      position: fixed;
      top: 0;
      z-index: 999;
      width: 100%;
      height: 100%;
      display: none;
      background: rgba(0, 0, 0, 0.6);
    }

    .cv-spinner {
      height: 100%;
      display: flex;
      flex-direction: column;
      justify-content: center;
      justify-items: center;
      align-items: center;
    }

    .spinner {
      z-index: 999;
      width: 40px;
      height: 40px;
      border: 4px #ddd solid;
      border-top: 4px #2e93e6 solid;
      border-radius: 50%;
      animation: sp-anime 0.8s infinite linear;
    }

    #progress-text {
      font-size: 20px;
      color: #fff;
      text-align: center;
      margin-top: 10px;
      /* Adjust this value as needed */
    }

    @keyframes sp-anime {
      100% {
        transform: rotate(360deg);
      }
    }

    .is-hide {
      display: none;
    }

    .num {
      mso-number-format: General;
    }

    .text {
      mso-number-format: "\@";
      /*force text*/
    }

    .str {
      mso-number-format: "#,##0_ ;-#,##0";
    }

    .spr {
      mso-number-format: "#,##0.00_ ;[white]-#,##0.00";
    }

    .strong {
      font-weight: bold;
    }

    /* background-color:#FFC;} */

    container {
      width: 100%;
      min-height: 200px;
    }

    @font-face {
      font-family: 'Roboto';
      font-style: normal;
      font-weight: 400;
      font-display: swap;
      src: url('../menu/fonts/Poppins-Regular.ttf') format('woff2');

    }

    .condensed {
      font-family: 'Roboto', sans-serif;
      font-stretch: condensed;
    }
  </style>
</head>

<body style="zoom:<?php echo $zoom ?>;">

  <?php
  if (isset($_SERVER['HTTP_REFERER']) && !empty($_SERVER['HTTP_REFERER'])) {
    $previousPageURL = $_SERVER['HTTP_REFERER'];
    $parsedURL = parse_url($previousPageURL);

    $path = $parsedURL['path'];
    $pathParts = explode('/', $path);
    $dashboardPart = end($pathParts);
  }
  ?>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">
    <div class="d-flex align-items-center justify-content-between" tyle="margin-right:30px">
      <a href="#" class="logo d-flex align-items-center" placeholder="Kembali ke Main Dashboard">
        <img src="../img/bga2.png" alt="" height="527">
        <span class="d-none d-lg-block">Daily Report</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn btnToggle"></i>

      <div class="input-group" style="margin-left:10px; margin-top:3px;width:200px">
        <input type="text" class="form-control search-menu" placeholder="Search Menu" aria-label="Search Menu" data-bs-toggle="modal" data-bs-target="#menu" aria-describedby="basic-addon2">
        <span class="input-group-text btn-search" id="basic-addon2"> <i class="bx bx-search p-0" data-bs-toggle="modal" data-bs-target="#menu" data-bs-placement="bottom"></i></span>
      </div>

      <!-- <span class="d-none d-md-block mt-2"> -->
      <!-- <input type="text">
        <p data-bs-toggle="modal" data-bs-target="#menu">Search Menu</p></input>
      </span>
      <i class="bx bx-search-alt-2 toggle-sidebar-btn" data-bs-toggle="modal" data-bs-target="#menu" data-bs-placement="bottom" title="Menu Pencarian"></i> -->
      <!-- <div class="zoom-container justify-center align-center" style="margin-top: 20px;margin-right:30px">

        <input class="zoom-slider" type="range" min="60" max="200" value="<?= $zoom ?>" step="5" id="zoomSlider" oninput="sliderZoom(this.value)">
        <div class="d-flex justify-center" id="zoomLevelDisplay" style=" white-space: nowrap;"><span></span></div>
      </div> -->
    </div>

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <!--  <li class="nav-item d-block d-lg-none">
          <a class="nav-link nav-icon search-bar-toggle " href="#" >
            <i class="bi bi-search"></i>
          </a>
        </li> End Search Icon-->

        <!-- <i class="toggle-sidebar-btn" data-bs-toggle="modal" data-bs-target="#message" data-bs-placement="bottom" id="add_message"><img src="../img/mail.png" alt="" width="40"></i> -->

        <a class="nav-link nav-icon" href="#" onclick="plus()">
          <i class="ri-zoom-in-line toggle-sidebar-btn"></i>
        </a>

        <a class="nav-link nav-icon" href="#" onclick="minus()">
          <i class="ri-zoom-out-line toggle-sidebar-btn"></i>
        </a>


        <li class="nav-item dropdown pe-3">
          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <span class="d-none d-md-block dropdown-toggle ps-2" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Pengguna"><?php echo $pengguna ?></span>
          </a>

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6>Reporting</h6>
              <span>Daily Dashboard</span>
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
              <a class="dropdown-item d-flex align-items-center" href="../logout.php">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
              </a>
            </li>

          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->

      </ul>
    </nav>

  </header><!-- End Header -->
  <div class="wrapper">
    <!-- ======= Sidebar ======= -->
    <aside id="sidebar" class="sidebar">
      <ul class="sidebar-nav" id="sidebar-nav">


        <?php

        // if ($fullname == 'fahrul.fauzi' or $fullname == 'muhammad.nursani') {  //Untuk Project Local
        //   echo '
        //     <li class="nav-item">
        //     <a class="nav-link  ' . $activepLocal . '" data-bs-target="#nav-rsm" data-bs-toggle="collapse" href="#">
        //     <i class="bi bi-watch"></i><span>Project Local</span><i class="bi bi-chevron-down ms-auto"></i>
        //     </a>
        //     <ul id="nav-rsm" class="nav-content collapse ' . $showLocal . '" data-bs-parent="#sidebar-nav">

        //     <li><a href= "menu-scheduler-bulanan" class="' . ($first_part == 'menu-scheduler-bulanan' ? 'active' : '') . '">
        //     <i class="bi bi-circle"></i><span>SCHEDULER BULANAN</span>
        //     </a></li>

        //     <li><a href= "tbl_pn_analisa_bulanan" class="' . ($first_part == 'tbl_pn_analisa_bulanan' ? 'active' : '') . '">
        //     <i class="bi bi-circle"></i><span>ANALISA BULANAN</span>
        //     </a></li>

        //     <li><a href= "tbl_mill_process_cek" class="' . ($first_part == 'tbl_mill_process_cek' ? 'active' : '') . '">
        //     <i class="bi bi-circle"></i><span>Cek TPH</span>
        //     </a></li>

        //     <li><a href= "upload_pusingan_panen_echo" class="' . ($first_part == 'upload_pusingan_panen_echo' ? 'active' : '') . '">
        //     <i class="bi bi-circle"></i><span>Upload Pus Panen Echo</span>
        //     </a></li>

        //     <li><a href= "tbl_mill_analisa_oer_harian" class="' . ($first_part == 'tbl_mill_analisa_oer_harian' ? 'active' : '') . '">
        //     <i class="bi bi-circle"></i><span>ANALISA OER</span>
        //     </a></li>

        //     <li><a href= "RATA-RATA" class="' . ($first_part == 'RATA-RATA' ? 'active' : '') . '">
        //     <i class="bi bi-circle"></i><span>Rata2</span>
        //     </a></li>

        //     <li><a href= "main-dashboard" class="' . ($first_part == 'main-dashboard' ? 'active' : '') . '">
        //     <i class="bi bi-circle"></i><span>Main Dashboard</span>
        //     </a></li>

        //     <li><a href= "tbl_lap_management" class="' . ($first_part == 'tbl_lap_management' ? 'active' : '') . '">
        //     <i class="bi bi-circle"></i><span>Laporan Management</span>
        //     </a></li>

        //     <li><a href="main-resume?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '" class="' . ($first_part == 'main-resume' ? 'active' : '') . '" >
        //     <i class="bi bi-circle"></i><span>Resume Daily</span>
        //     </a></li>

        //     <li><a href= "main-weekly" class="' . ($first_part == 'main-weekly' ? 'active' : '') . '">
        //     <i class="bi bi-circle"></i><span>Resume Weekly</span>
        //     </a></li>

        //     <li><a href= "scheduler-produksi-perjam" class="' . ($first_part == 'scheduler-produksi-perjam' ? 'active' : '') . '">
        //     <i class="bi bi-circle"></i><span>Schedule Prod Jam</span>
        //     </a></li>

        //     <li><a href= "upload_produksi_perjam" class="' . ($first_part == 'upload_produksi_perjam' ? 'active' : '') . '">
        //     <i class="bi bi-circle"></i><span>Upload Produksi per Jam</span>
        //     </a></li>

        //     <li><a href= "tbl_tbs_harian2" class="' . ($first_part == 'tbl_tbs_harian2' ? 'active' : '') . '">
        //     <i class="bi bi-circle"></i><span>Produksi per Jam</span>
        //     </a></li>

        //     <li><a href= "tbl_pn_rencpanen" class="' . ($first_part == 'tbl_pn_rencpanen' ? 'active' : '') . '">
        //     <i class="bi bi-circle"></i><span>Cek Hancak</span>
        //     </a></li>

        //     <li><a target="_blank" href= "ffb_production1?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&c=1" class="' . ($first_part == 'ffb_production1' ? 'active' : '') . '">
        //     <i class="bi bi-circle"></i><span>Slide Show</span>
        //     </a></li>

        //     <li><a href= "curah_hujan_contoh" class="' . ($first_part == 'curah_hujan_contoh' ? 'active' : '') . '">
        //     <i class="bi bi-circle"></i><span>Curah Hujan Contoh</span>
        //     </a></li>
        //   </ul></li>';
        // }
        ?>


        <!-- SUB 1 REPORT -->
        <?php
        $main =
          array(
            array('id' => '1A', 'icon' => 'bi bi-grid', 'page' => 'main-dashboard'),  //Dashboard
            array('id' => '1B', 'icon' => 'bi bi-bar-chart', 'page' => 'produksi_tbs_main'),  //Produksi TBS
            array('id' => '1M', 'icon' => 'bi bi-bar-chart', 'page' => 'kanban_tbs_internal_main'),  //Produksi TBS
            array('id' => '1C', 'icon' => 'bi bi-truck', 'page' => 'pengolahan_pks_main'),  //Pengolahan PKS
            array('id' => '1D', 'icon' => 'bi bi-minecart-loaded', 'page' => 'harvesting_main'),  //Harvesting Management
            array('id' => '1E', 'icon' => 'bx bxs-vial', 'page' => 'mutu_buah_main'),  //Mutu Buah
            array('id' => '1F', 'icon' => 'bi bi-cloud-lightning-rain-fill'),  //Rainfall
            array('id' => '1G', 'icon' => 'bi bi-tools', 'page' => 'traksi_main'),  //Traksi
            array('id' => '1H', 'icon' => 'bx bxl-stack-overflow'),  //Laporan Harian Assisten
            array('id' => '1I', 'icon' => 'bx bxl-stack-overflow'),  //Rekap Perawatan
            array('id' => '1J', 'icon' => 'bx bxl-stack-overflow'),  //Rekap Bahan
            array('id' => '1K', 'icon' => 'bx bxl-stack-overflow'),  //Performance
            array('id' => '1L', 'icon' => 'bx bxl-stack-overflow'),
            array('id' => '2A', 'icon' => 'bx bxl-stack-overflow'),
            array('id' => '2B', 'icon' => 'bx bxl-stack-overflow'),
            array('id' => '3A', 'icon' => 'bx bxl-stack-overflow')
          );  //Laporan Lain2

        $kb2 = mysqli_query($conn, "SELECT * FROM db_menu WHERE $level_akses = 1 and status_module='Publish'");
        $kc2 = mysqli_query($conn, "SELECT * FROM db_menu  WHERE $level_akses = 1 and status_module='Publish' order by sub1,order1");
        $kc3 = mysqli_query($conn, "SELECT * FROM db_menu WHERE $level_akses = 1 and status_module='Publish' order by order1 ");

        foreach ($main as $key => $v) {
          $jumlah_menu = 0;
          foreach ($kb2 as $fn2) {
            if ($fn2['sub1'] == $v['id']) {
              $jumlah_menu += 1;
              $id1 = $fn2['order1'];
              $id2 = $fn2['order2'];
              $group1 = $fn2['group1'];
              $group2 = $fn2['group2'];
              $menus = $fn2['file_link'];
            }
            if ($first_part == $fn2['file_link']) {
              $link1 = $fn2['file_link'];
              $namex1 = $fn2['group1'];
              $namex2 = $fn2['group2'];
            } elseif ($tab_id == $fn2['file_link'] && $tab_id != '') {
              $link2 = $fn2['file_link'];
              $namey1 = $fn2['group1'];
              $namey2 = $fn2['group2'];
            }
          }
          if ($jumlah_menu > 0) {
            if ($group1 == $namex1 && $first_part == $link1) {
              $dropdown1 = '';
              $show = 'show';
            } elseif ($group1 == $namey1 && $tab_id == $link2) {
              $dropdown1 = '';
              $show = 'show';
            } else {
              $dropdown1 = 'collapsed';
              $show = '';
            }
            echo '<li class="nav-item">
        <a class="nav-link ' . $dropdown1 . '" data-bs-target="#nav-' . $v['id'] . '" data-bs-toggle="collapse" href="#">
          <i class="' . $v['icon'] . '"></i><span>' . $group1 . '</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="nav-' . $v['id'] . '" class="nav-content collapse ' . $show . '" data-bs-parent="#sidebar-nav">';

            foreach ($kc2 as $fc2) {
              if ($fc2['sub1'] == $v['id']) {
                $group2 = $fc2['group3'];
                $file_link2 = $fc2['file_link'];
                $detail_group2 = $fc2['group2'];
                $detail_order2 = $fc2['order2'];
                if ($file_link2 == 'perf/performance_harvesting') {
                  $smdl2 = 'modal';
                  $show_perf2 = '#perf_show';
                } else {
                  $show_perf2 = '';
                  $smdl2 = '';
                }

                if ($v['page'] == 'mutu_buah_main' || $v['page'] == 'main-dashboard' || $v['page'] == 'harvesting_main' || $v['page'] == 'traksi_main' || $v['page'] == 'kanban_tbs_internal_main' || $v['page'] == 'produksi_tbs_main') {
                  $url2 = $v['page'] . '?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=' .  $file_link2;
                } else {
                  $url2 = $file_link2 . '?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl;
                }

                if ($detail_group2 == '') {
                  if ($first_part == $file_link2) {
                    $active2 = 'active3';
                  } elseif ($tab_id == $file_link2) {
                    $active2 = 'active3';
                  } else {
                    $active2 = '';
                  }

                  echo '<li><a href= "' . $url2 . '" data-bs-toggle="' . $smdl2 . '" data-bs-target="' . $show_perf2 . '" class="navUrl ' . $active2 . '">
                          <i class="bi bi-circle" ></i><span>' . $group2 . '</span></a></li>';
                  // }
                } else {
                  if (!isset($nameTaken[$detail_group2 . $fc2['sub1']])) {
                    $nameTaken[$detail_group2 . $fc2['sub1']] = true;
                    if ($detail_group2 == $namex2 && $first_part == $file_link2) {
                      $dropdown2 = 'text-primary';
                      $show2 = 'show';
                    } elseif ($detail_group2 == $namey2 && $tab_id) {
                      $dropdown2 = 'text-primary';
                      $show2 = 'show';
                    } else {
                      $dropdown2 = 'collapsed';
                      $show2 = '';
                    }

                    echo '<li class="nav-item">
                          <a class="nav-link ' . $dropdown2 . '" data-bs-parent="#' . $detail_group2 . '-nav" data-bs-toggle="collapse" data-bs-target="#' . $detail_group2 . '-nav">
                          <i class="bi bi-circle"></i><span class="' . $dropdown2 . '">' . str_replace("_", " ", $detail_group2) . '</span><i class="bi bi-chevron-down ms-auto" style="font-size:14px"></i>
                          </a>
                          <ul id="' . $detail_group2 . '-nav" class="collapse ' . $show2 . '" >';

                    foreach ($kc3 as $fc3) {
                      if ($fc3['sub1'] == $v['id'] && $fc3['group2'] == $detail_group2) {
                        $group3 = $fc3['group3'];
                        $file_link3 = $fc3['file_link'];
                        $detail_group3 = $fc3['group2'];
                        if ($v['page']) {
                          $url3 = $v['page'] . '?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=' .  $file_link3;
                        } else {
                          $url3 = $file_link3 . '?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl;
                        }

                        if ($group3 == 'Slide War Room') {
                          $smdl3 = 'modal';
                          $show_perf3 = '#perf_show';
                        } else {
                          $show_perf3 = '';
                          $smdl3 = '';
                        }
                        if ($detail_group3 > '' &&   $detail_group2 != 'Dashboard') {

                          $url = explode('?', $url3);
                          if ($first_part == $file_link3) {
                            $active3 = 'active3';
                          } elseif ($tab_id == $file_link3) {
                            $active3 = 'active3';
                          } else {
                            $active3 = '';
                          }

                          echo '<li><a href= "' . $url3 . '" data-bs-toggle="' . $smdl3 . '" data-bs-target="' . $show_perf3 . '" class="navUrl ' . $active3 . '">
                                      <i class="bi bi-circle" ></i><span>' . $group3 . '</span></a></li>';
                        }
                      }
                    }
                    echo '</ul> </li>';
                  }
                }
              }
            }
            //========================================================
            echo '</ul> </li>';
          }
        }
        ?>



        <!-- SUB 2 PROSES -->
        <?php

        if ($fullname == 'fahrul.fauzi' || $fullname == 'muhammad.nursani' || $fullname == 'sutarno' || $fullname == 'gatot.ar' || $fullname == 'it.prog.6') {
          $all_link = [
            ['type' => 'Admin', 'title' => 'Download Database', 'url' => 'download-data'],
            ['type' => 'Admin', 'title' => 'Download Pusingan xlsx', 'url' => 'tbl_pn_pusingan_blok_xlsx'],
            ['type' => 'Admin', 'title' => 'Download Ticket WB xlsx', 'url' => 'download_ticket_wb'],
            ['type' => 'Admin', 'title' => 'Master Menu', 'url' => 'tbl_menu'],
            ['type' => 'Admin', 'title' => 'Master User', 'url' => 'tbl_user'],
            ['type' => 'Admin', 'title' => 'Master Hirarki', 'url' => 'tbl_hirarki'],
            ['type' => 'Admin', 'title' => 'Otoritas User', 'url' => 'otoritas'],
            ['type' => 'Admin', 'title' => 'User Notification', 'url' => 'user_notification'],
            // ['type' => 'Admin', 'title' => 'Tarik btec.bumitama.com', 'url' => 'sum_array'],
            // ['type' => 'Admin', 'title' => 'Koreksi Data WB', 'url' => 'tbl-replace-wb-date'],
            ['type' => 'Admin', 'title' => 'Sinkron Data', 'url' => 'id_detail'],
            ['type' => 'Admin', 'title' => 'Sinkron Data', 'url' => 'id_unit'],
            ['type' => 'Admin', 'title' => 'Sinkron Data', 'url' => 'sincron_hancak'],
            ['type' => 'Admin', 'title' => 'Sinkron Data', 'url' => 'sincron_harvesting_bulanan'],
            ['type' => 'Admin', 'title' => 'Sinkron Data', 'url' => 'sincron_traksi_bulanan'],
            ['type' => 'Admin', 'title' => 'Sinkron Data', 'url' => 'sincron_budget_bulanan'],
            ['type' => 'Admin', 'title' => 'Sinkron Data', 'url' => 'sincron_sensus_bulanan'],
            // ['type' => 'Admin', 'title' => 'Sinkron Data', 'url' => 'sincron_produksi_aktual_bulanan'],
            ['type' => 'Admin', 'title' => 'Sinkron Data', 'url' => 'sincron_ffb_quality_bulanan'],
            ['type' => 'Admin', 'title' => 'Sinkron Data', 'url' => 'sincron_lhpp'],
            ['type' => 'Admin', 'title' => 'Sinkron Data', 'url' => 'sinc_data_wb']
          ];
          $menu = [
            [
              'title' => 'Admin',
              'url' => '#',
              'icon' => 'bi-person-circle',
              'menu' => [
                ['title' => 'Download Database', 'url' => 'download-data'],
                ['title' => 'Download Pusingan xlsx', 'url' => 'tbl_pn_pusingan_blok_xlsx'],
                ['title' => 'Download Ticket WB xlsx', 'url' => 'download_ticket_wb'],
                ['title' => 'Master Menu', 'url' => 'tbl_menu'],
                ['title' => 'Master User', 'url' => 'tbl_user'],
                ['title' => 'Master Hirarki', 'url' => 'tbl_hirarki'],
                ['title' => 'Otoritas User', 'url' => 'otoritas'],
                ['title' => 'User Notification', 'url' => 'user_notification'],
                // ['title' => 'Tarik btec.bumitama.com', 'url' => 'sum_array'],
                // ['title' => 'Koreksi Data WB', 'url' => 'tbl-replace-wb-date'],
                ['title' => 'Sinkron Data', 'url' => '#', 'menu2' => [
                  ['title' => 'Sinc Database Id Detail', 'url' => 'id_detail'],
                  ['title' => 'Sinc Database Unit', 'url' => 'id_unit'],
                  ['title' => 'Sinc Hancak tdk Tuntas', 'url' => 'sincron_hancak'],
                  ['title' => 'Sinc Harvesting Bulanan', 'url' => 'sincron_harvesting_bulanan'],
                  ['title' => 'Sinc Traksi Bulanan', 'url' => 'sincron_traksi_bulanan'],
                  ['title' => 'Sinc Budget Bln', 'url' => 'sincron_budget_bulanan'],
                  ['title' => 'Sinc Sensus Bln', 'url' => 'sincron_sensus_bulanan'],
                  // ['title' => 'Sinc Produksi Aktual Bln', 'url' => 'sincron_produksi_aktual_bulanan'],
                  ['title' => 'Sinc FFB Quality Bln', 'url' => 'sincron_ffb_quality_bulanan'],
                  ['title' => 'Sinc Lhpp', 'url' => 'sincron_lhpp'],
                  ['title' => 'Sinc Data WB', 'url' => 'sinc_data_wb'],
                ]],
                ['title' => 'Upload Budget/Sensus Harian', 'url' => 'upload_produksi_budget_harian']
              ]
            ],
          ];
        ?>
          <li class="nav-heading">Administrator</li>
          <li class="nav-item">
            <?php
            foreach ($all_link as $row) {
              if ($first_part == $row['url']) {
                $link_active = $row['url'];
                $type = $row['type'];
              }
            }

            foreach ($menu as $row) {
              $title = $row['title'];
              if ($title ==  $type && $first_part == $link_active) {
                $dropdown1 = '';
                $show = 'show';
              } else {
                $dropdown1 = 'collapsed';
                $show = '';
              }
            ?>
              <a class="nav-link <?= $dropdown1 ?> " data-bs-target="#admin-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-person-circle"></i><span><?= $title ?></span><i class="bi bi-chevron-down ms-auto"></i></a>
              <ul id="admin-nav" class="nav-content collapse <?= $show ?>" data-bs-parent="#admin-nav">
                <?php
                foreach ($row['menu'] as $row2) {
                  $title2 = $row2['title'];
                  $link = $row2['url'];

                  if ($link !== '#') {
                ?>

                    <li><a href="<?= $link ?>" class="<?= $first_part == $link ? 'active3' : '' ?>"><i class="bi bi-circle"></i><span><?= $title2 ?></span></a></li>
                  <?php
                  } else {
                    foreach ($all_link as $row) {
                      if ($first_part == $row['url'] && $title2 == $row['title']) {
                        $link_active = $row['url'];
                        $title_active = $row['title'];
                      }
                    }
                    if ($title2 == $title_active && $first_part == $link_active) {
                      $dropdown2 = 'text-primary';
                      $show2 = 'show';
                    } else {
                      $dropdown2 = 'collapsed';
                      $show2 = '';
                    }
                  ?>
                    <li class="nav-item">
                      <a href="<?= $link ?>" class="nav-link" data-bs-parent="#SKR-nav" data-bs-toggle="collapse" data-bs-target="#SKR1-nav">
                        <i class="bi bi-circle"></i><span class="<?= $dropdown2 ?>"><?= $title2 ?></span><i class="bi bi-chevron-down ms-auto" style="font-size:14px"></i></a>
                      <ul class="collapse <?= $show2 ?>" data-bs-parent="SKR1-nav" id="SKR1-nav" class="nav-content collapse">
                        <?php

                        foreach ($row2['menu2'] as $row3) {
                          $title3 = $row3['title'];
                          $link2 = $row3['url'];
                        ?>
                          <li><a href="<?= $link2 ?>" class="<?= $first_part == $link2 ? 'active3' : '' ?>"> <i class="bi bi-circle"></i><span><?= $title3 ?></span></a></li>
                        <?php
                        }
                        ?>
                      </ul>
                    </li>
              <?php
                  }
                }
              }
              ?>
              </ul>
          </li>

          <li class="nav-item">
            <a class="nav-link <?= $first_part === 'sincron_produksi_aktual_bulanan' ? '' : 'collapsed' ?> " href="sincron_produksi_aktual_bulanan"><i class="bi bi-arrow-repeat"></i><span>Sinc. Produksi Aktual Bln</span></a>
          </li>


        <?php } ?>

        <?php

        if ($fullname == 'admin.automation' || $fullname == 'muhamad.syarif' || $fullname == 'muhammad.faisal') {
          $all_link = [
            ['type' => 'Admin', 'title' => 'Download Database', 'url' => 'download-data']
          ];
          $menu = [
            [
              'title' => 'Admin',
              'url' => '#',
              'icon' => 'bi-person-circle',
              'menu' => [
                ['title' => 'Download Database', 'url' => 'download-data'],
              ]
            ],
          ];
        ?>
          <li class="nav-heading">Administrator</li>
          <li class="nav-item">
            <?php
            foreach ($all_link as $row) {
              if ($first_part == $row['url']) {
                $link_active = $row['url'];
                $type = $row['type'];
              }
            }

            foreach ($menu as $row) {
              $title = $row['title'];
              if ($title ==  $type && $first_part == $link_active) {
                $dropdown1 = '';
                $show = 'show';
              } else {
                $dropdown1 = 'collapsed';
                $show = '';
              }
            ?>
              <a class="nav-link <?= $dropdown1 ?> " data-bs-target="#admin-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-person-circle"></i><span><?= $title ?></span><i class="bi bi-chevron-down ms-auto"></i></a>
              <ul id="admin-nav" class="nav-content collapse <?= $show ?>" data-bs-parent="#admin-nav">
                <?php
                foreach ($row['menu'] as $row2) {
                  $title2 = $row2['title'];
                  $link = $row2['url'];

                  if ($link !== '#') {
                ?>

                    <li><a href="<?= $link ?>" class="<?= $first_part == $link ? 'active3' : '' ?>"><i class="bi bi-circle"></i><span><?= $title2 ?></span></a></li>
                  <?php
                  } else {
                    foreach ($all_link as $row) {
                      if ($first_part == $row['url'] && $title2 == $row['title']) {
                        $link_active = $row['url'];
                        $title_active = $row['title'];
                      }
                    }
                    if ($title2 == $title_active && $first_part == $link_active) {
                      $dropdown2 = 'text-primary';
                      $show2 = 'show';
                    } else {
                      $dropdown2 = 'collapsed';
                      $show2 = '';
                    }
                  ?>
                    <li class="nav-item">
                      <a href="<?= $link ?>" class="nav-link" data-bs-parent="#SKR-nav" data-bs-toggle="collapse" data-bs-target="#SKR1-nav">
                        <i class="bi bi-circle"></i><span class="<?= $dropdown2 ?>"><?= $title2 ?></span><i class="bi bi-chevron-down ms-auto" style="font-size:14px"></i></a>
                      <ul class="collapse <?= $show2 ?>" data-bs-parent="SKR1-nav" id="SKR1-nav" class="nav-content collapse">
                        <?php

                        foreach ($row2['menu2'] as $row3) {
                          $title3 = $row3['title'];
                          $link2 = $row3['url'];
                        ?>
                          <li><a href="<?= $link2 ?>" class="<?= $first_part == $link2 ? 'active3' : '' ?>"> <i class="bi bi-circle"></i><span><?= $title3 ?></span></a></li>
                        <?php
                        }
                        ?>
                      </ul>
                    </li>
              <?php
                  }
                }
              }
              ?>
              </ul>
          </li>




        <?php } ?>

        <?php

        $main2 = array(
          array('id' => '2A', 'icon' => 'bi bi-cloud-upload-fill'),  //Dashboard
          array('id' => '2B', 'icon' => 'bi bi-cloud-upload-fill'),  //Produksi TBS
          array('id' => '2C', 'icon' => 'bx bxs-factory'),  //Pengolahan PKS
          array('id' => '3A', 'icon' => 'bi bi-droplet-half')
        );  //Laporan Lain2
        $cekmain2 = [];
        $cek2main2 = [];
        foreach ($main2 as $key => $v) {
          // $cekmenu = mysqli_query($conn, "SELECT * FROM db_otoritas WHERE fullname='$fullname' and sub1='" . $v['id'] . "' ");
          // foreach ($cekmenu as $r) {
          //   if ($r['sub1'] == $v['id']) {
          //     array_push($cekmain2, $r);
          //   }
          // }
          if (count($cekmain2) > 0) {
            // if (mysqli_num_rows($cekmenu) > 0) {

            foreach ($kb2 as $fn2) {
              if ($fn2['sub1'] == $v['id']) {
                $id1 = $fn2['order1'];
                $group1 = $fn2['group1'];
                $url = $fn2['file_link'];
              }
              if ($first_part == $url) {
                $link = $url;
                $name = $group1;
              }
            }
            if ($group1 == $name && $first_part == $link) {
              $dropdown1 = '';
              $show = 'show';
            } else {
              $dropdown1 = 'collapsed';
              $show = '';
            }

            echo '<li class="nav-item">
        <a class="nav-link ' . $dropdown1 . '" data-bs-target="#nav-' . $v['id'] . '" data-bs-toggle="collapse" href="#">
          <i class="' . $v['icon'] . '"></i><span>' . $group1 . '</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="nav-' . $v['id'] . '" class="nav-content collapse' . $show . '" data-bs-parent="#sidebar-nav">';
            foreach ($kc2 as $fc2) {
              if ($fc2['sub1'] == $v['id']) {
                $id2 = $fc2['order2'];
                $group3 = $fc2['group3'];
                $file_link2 = $fc2['file_link'];

                //       foreach ($ceksubmenu2 as $r) {
                //         if ($r['file_link'] == $file_link2 && $r['sub1'] == $v['id']) {
                //           array_push($cek2main2, $r);
                //         }
                //       }

                //       if (count($cek2main2) > 0) {
                //         $url2 = $file_link2 . '?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl;
                //         echo "<li>\t\t\t<a href= \"" . $url2 . '" class="' . ($first_part == "$file_link2" ? 'active3' : '') . '">

                //     <i class="bi bi-circle"></i><span>' . $group3 . '</span>
                //   </a>
                // </li>';
                //       }
              }
            }
            echo '</ul> </li>';
          }
        }
        ?>

        <li class="nav-item">
          <a class="nav-link <?= $first_part === 'newspaper' ? '' : 'collapsed' ?> " href="newspaper"><i class="bi bi-cloud-upload-fill"></i><span>Upload Newspaper</span></a>
        </li>

        <!-- SUB 3 ACCOUNT -->
        <li class="nav-heading">Setting Konfigurasi</li>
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


  <div class="modal fade" id="message" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <div class="d-flex flex-column">
            <h4 class="fw-bold">KOTAK MASUKAN UNTUK PERBAIKAN APLIKASI</h4>
            <p>Form ini digunakan untuk memberikan masukan / saran pengembangan aplikasi daily productivity dashboard</p>
          </div>
        </div>
        <div class="modal-body me-3 ms-3">
          <form action="javascript:void(0);" class="row g-2" id="form-message" enctype="multipart/form-data" method="post">
            <div class="form-group">
              <label for="subject">Subject</label>
              <select class="form-control" name="subject" id="subject">
                <option value="" disabled selected>- Select subject -</option>
                <option value="Usulan Improve">Usulan Improve</option>
                <option value="Loading Aplikasi">Loading Aplikasi</option>
                <option value="Tampilan / Design">Tampilan / Design</option>
                <option value="Formulasi Data">Formulasi Data</option>
                <option value="Akurasi Data">Akurasi Data</option>
                <option value="Format Analisa">Format Analisa</option>
                <option value="Lainnya">Lainnya</option>
              </select>
              <span class="text-danger">
                <p id="subject-error"></p>
              </span>
            </div>


            <div class="form-group" style="margin-top: -10px;">
              <label for="input_message">Masukan</label>
              <textarea class="form-control" name="input_message" id="input_message" rows="3"></textarea>
              <span class="text-danger">
                <p id="pesan-error"></p>
              </span>
            </div>
            <div class="form-group" style="margin-top: -10px;">
              <label for="image">Upload image</label>
              <img class="img-preview img-fluid mb-3 col-sm-5">
              <input type="file" class="form-control" name="image" id="image" aria-describedby="image" onchange="previewImage()">

            </div>
            <div class="form-group d-flex flex-column justify-content-center align-items-center mt-3">
              <label for="rating">Beri Rating Aplikasi ini</label>
              <div class="rating">
                <input type="radio" name="rating" id="rating1" value="1">
                <label for="rating1"></label>
                <input type="radio" name="rating" id="rating2" value="2">
                <label for="rating2"></label>
                <input type="radio" name="rating" id="rating3" value="3">
                <label for="rating3"></label>
                <input type="radio" name="rating" id="rating4" value="4">
                <label for="rating4"></label>
                <input type="radio" name="rating" id="rating5" value="5">
                <label for="rating5"></label>
              </div>
              <span class="text-danger">
                <p id="rating-error"></p>
              </span>
            </div>



            <div class="d-flex justify-content-center">
              <button type="submit" id="save_message" class="btn btn-primary me-3">Submit</button>
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>

            <div class="modal-footer mt-3 justify-content-center">
              <p>Masukan anda merupakan improvement kami.</p>
              <p class="text-primary" style="text-decoration: underline;">Automation & Digitalization Plantation</p>
            </div>

          </form>

        </div>

      </div>
    </div>
  </div><!-- End Disabled Backdrop Modal-->

  <div class="modal fade" id="menu" tabindex="-1">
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
                <table class="table datatable" id="search">
                  <thead>
                    <th scope="col" style="position: sticky;text-align:center; background-color:#FF8080;">No</th>
                    <th scope="col" style="text-align:center; background-color:#FF8080;">Menu</th>
                    <th scope="col" style="text-align:center; background-color:#FF8080;">Sub Menu</th>
                    <!-- <th scope="col" style="text-align:center; background-color:#FF8080;">Aksi</th> -->
                  </thead>

                  <?php
                  $s = 7;
                  $n = 1;
                  $mn2 = mysqli_query($conn, "SELECT * FROM db_menu WHERE $level_akses = 1 and status_module='Publish' group by group3 ");

                  // $mn2 = mysqli_query($conn, "SELECT * FROM db_menu WHERE left(group1,6)<>'Upload' and left(group1,8)<>'Download' ");

                  foreach ($main as $key => $v) {
                    foreach ($mn2 as $mn) {
                      // var_dump($mn);
                      if ($mn['sub1'] == $v['id']) {

                        if ($v['page'] == 'mutu_buah_main' || $v['page'] == 'main-dashboard' || $v['page'] == 'harvesting_main' || $v['page'] == 'pengolahan_pks_main' || $v['page'] == 'traksi_main' || $v['page'] == 'kanban_tbs_internal_main' || $v['page'] == 'produksi_tbs_main') {
                          $url2 = $v['page'] . '?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=' .   $mn['file_link'];
                        } else {
                          $url2 =  $mn['file_link'] . '?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl;
                        }

                        // while ($mn = mysqli_fetch_array($mn2)) {
                  ?>
                        <tr class="cari" cr="<?php echo $mn['file_link'] ?>">
                          <td scope="row" style="vertical-align:middle" align="center"><?php echo $n++; ?></td>
                          <td scope="row" style="vertical-align:middle" align="left"><a href="<?php echo  $url2 ?>"><?php echo $mn['group1']; ?></a></td>
                          <td scope="row" style="vertical-align:middle" align="left"> <a href="<?php echo  $url2 ?>"><?php echo $mn['group3']; ?></a></td>
                          <!-- <td scope="row" style="vertical-align:middle" align="center">
                            <a class="btn btn-success" href="<?php echo  $url2 ?>"><i class="bi bi-check-circle"></i></a>
                          </td> -->
                        </tr>
                  <?php }
                    }
                  } ?>
                </table>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div><!-- End Disabled Backdrop Modal-->

  <div class="modal fade" id="perf_show" tabindex="-1">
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
                  $result = mysqli_query($conn, "SELECT * FROM db_work_quality_bln where tahun='$thn1' ");
                  for ($i = 1; $i <= 12; $i++) {
                    $b = 'b' . $i;  //href="#edit"     data-bs-target
                    switch ($i) {
                      case 1: {
                          $bln = 'Januari';
                        }
                        break;
                      case 2: {
                          $bln = 'Februari';
                        }
                        break;
                      case 3: {
                          $bln = 'Maret';
                        }
                        break;
                      case 4: {
                          $bln = 'April';
                        }
                        break;
                      case 5: {
                          $bln = 'Mei';
                        }
                        break;
                      case 6: {
                          $bln = 'Juni';
                        }
                        break;
                      case 7: {
                          $bln = 'Juli';
                        }
                        break;
                      case 8: {
                          $bln = 'Agustus';
                        }
                        break;
                      case 9: {
                          $bln = 'September';
                        }
                        break;
                      case 10: {
                          $bln = 'Oktober';
                        }
                        break;
                      case 11: {
                          $bln = 'November';
                        }
                        break;
                      case 12: {
                          $bln = 'Desember';
                        }
                        break;
                    }
                    // $result = mysqli_query($conn, "SELECT sum($b) as bln FROM db_work_quality_bln where tahun='$thn1' ");
                    // while ($row = mysqli_fetch_array($result)) {
                    //   $status = $row['bln'];
                    // }
                    $count_length = $result->num_rows - 1;
                    $month = 0;
                    foreach ($result as $k => $r) {
                      $month += (float)$r[$b];
                      if ($k == $count_length) {
                        $status = $month;
                      }
                    }

                    if ($status > 0) {
                      $status = '√';
                    } else {
                      $status = '-';
                    }
                  ?>
                    <tr class="pilih" bln="<?php echo $bln; ?>" thn="<?php echo $thn1; ?>">
                      <td style="text-align:center"><?php echo $i; ?></td>
                      <td style="text-align:left"><?php echo $bln . ' ' . $thn1; ?></td>
                      <td style="text-align:center"><?php echo $status ?></td>
                      <td style="vertical-align:middle" align="center">
                        <a class="btn btn-success" href="perf/harvesting-quality?pu=<?php echo $pu ?>&bln=<?php echo $b ?>&thn=<?php echo $thn1 ?>" target="_blank"><i class="bi bi-check-circle"></i></a>
                      </td>
                    </tr>
                  <?php } ?>
                </table>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div><!-- End Disabled Backdrop Modal-->


  <script>
    // Function to handle sidebar layout based on screen width
    $(document).ready(function() {
      var classValue = sessionStorage.getItem('classValue');
      if (classValue) {
        $('body').toggleClass(classValue);
        if (classValue == 'toggle-sidebar') {
          $('#zoom_content').addClass('ml-5');
        } else {
          $('#zoom_content').removeClass('ml-5');
        }
      }
      handleSidebarLayout()

    });

    function handleSidebarLayout() {
      var screenWidth = window.innerWidth;
      if (screenWidth <= 768) {
        $.getScript("../menu/assets/js/main.js");
      } else {

        $('.nav-link').click(function() {
          var classValue = sessionStorage.getItem('classValue');
          if (!classValue) {
            sessionStorage.setItem('classValue', '')
          } else {
            sessionStorage.setItem('classValue', classValue);
          }
        });

        $('.btnToggle').click(function() {


          $('body').toggleClass('toggle-sidebar');
          var classValue = $('body').attr('class');
          if (classValue == 'toggle-sidebar') {
            $('#zoom_content').addClass('ml-5');
          } else {
            $('#zoom_content').removeClass('ml-5');
          }
          var classesArray = classValue.split(' ');
          var toggleSidebarClass = classesArray.find(function(className) {
            return className === 'toggle-sidebar';
          });
          sessionStorage.setItem('classValue', toggleSidebarClass);
        });

        $(document).ready(function() {
          $('#sidebar').hover(
            function() {
              var classValue = sessionStorage.getItem('classValue');
              // console.log('class1', classValue);
              if (classValue == 'toggle-sidebar') {
                $('body').removeClass(classValue);
              }
            },
            function() {
              var classValue = sessionStorage.getItem('classValue');
              // console.log('class2', classValue);
              if (classValue == 'toggle-sidebar') {
                $('body').addClass(classValue);
              }

            }
          );

        });
      }
    }

    // Panggil fungsi saat halaman dimuat dan saat ukuran layar berubah
    // document.addEventListener('DOMContentLoaded', handleSidebarLayout);
    // window.addEventListener('resize', handleSidebarLayout);
  </script>


  <script type="text/javascript">
    function Performance() {
      var bln = document.getElementById("bln").value;
      var thn = document.getElementById("thn").value;
      var unt = document.getElementById('unit').value;

      window.location.href = 'perf/harvesting-quality.php?pu=<?php echo $pu ?>&unt=' + unt + '&bln=' + bln + '&thn=' + thn;
      //$.ajax({
      //  type : 'post',
      //  url : 'perf/harvesting-quality.php',
      //  data : 'pu=<?php  //echo $pu
                      ?>&unt=' + unt + '&bln=' + bln + '&thn=' + thn,
      //  success : function(data){
      //  window.location.href = 'perf/harvesting-quality.php' + data;  
      //  } }); 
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


  <!-- <script src="../media/js/jquery-zoom.js"></script> -->
  <script>
    var currFFZoom = 1;
    var currIEZoom = <?php echo str_replace('%', '', $zoom) ?>;

    function plus() {
      //alert('sad');
      var step = 0.01;
      currFFZoom += step;
      $('body').css('MozTransform', 'scale(' + currFFZoom + ')');
      //document.window.style.zoom = currIEZoom + '%';
      var stepie = 5;
      currIEZoom += stepie;
      $('body').css('zoom', ' ' + currIEZoom + '%');
      //document.window.style.zoom = currIEZoom + '%';

      $.ajax({
        method: 'POST',
        url: 'zoom',
        data: {
          u: currIEZoom + '%'
        },
        success: function(data) {
          //alert(currIEZoom); 
        }
      });

      //var url = "zoom?u=" + currIEZoom + '%';
      //window.location.href = url;       

    };

    function minus() {
      //alert('sad');
      var step = 0.01;
      currFFZoom -= step;
      $('body').css('MozTransform', 'scale(' + currFFZoom + ')');
      //document.window.style.zoom = currFFZoom + '%';
      var stepie = 5;
      currIEZoom -= stepie;
      $('body').css('zoom', ' ' + currIEZoom + '%');
      //document.window.style.zoom = currIEZoom + '%';

      $.ajax({
        method: 'POST',
        url: 'zoom',
        data: {
          u: currIEZoom + '%'
        },
        success: function(data) {
          //alert(currIEZoom);
        }
      });

      //var url = "zoom?u=" + currIEZoom + '%';
      //window.location.href = url;     
    };
  </script>

  <!-- <script>
    var zoom = <?php echo str_replace('%', '', $zoom) ?>;
    const slider = document.getElementById('zoomSlider');
    const contentZoom = document.getElementById('zoom_content');
    const zoomLevelDisplay = document.getElementById('zoomLevelDisplay');

    function updateZoomDisplay(value) {
      zoomLevelDisplay.innerText = ' zoom : ' +
        `${value}%`;
    }

    function applyZoom(value) {
      const contentZoom = document.getElementById('zoom_content');
      // const contentZoom = document.querySelector('body');
      console.log('CONTENT', contentZoom);

      if (contentZoom) {
        contentZoom.style.zoom = value + '%';
      }
      slider.value = value
      $.ajax({
        method: 'POST',
        url: 'zoom',
        data: {
          u: value + '%'
        },
        success: function(response) {
          // Optional: handle server response
        }
      });
    }

    function sliderZoom(value) {
      const zoomValue = parseInt(value);
      updateZoomDisplay(zoomValue);
      applyZoom(zoomValue);
    }

    function changeZoom(delta) {
      let currentValue = parseInt(slider.value);
      let newValue = currentValue + delta;
      // Clamp between 20 and 200
      newValue = Math.max(20, Math.min(200, newValue));

      slider.value = newValue;
      updateZoomDisplay(newValue);
      applyZoom(newValue);
    }


    // Initial display update
    updateZoomDisplay(zoom);
    applyZoom(zoom);
  </script> -->
  <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
  <script type="text/javascript">
    $(document).ready(function() {
      // var zoom = <?php echo str_replace('%', '', $zoom) ?>;
      // const contentZoom = document.getElementById('zoom_content');
      // if (contentZoom) {
      //   contentZoom.style.zoom = zoom + '%';
      // }
      $('#add_message').click(function() {
        $('#form-message').trigger("reset");
        $('.img-preview').hide();
        $('#pesan-error').html('');
        $('#subject-error').html('');
        $('#rating-error').html('');
        $('input[name="rating"]').prop('checked', false);
        $('.rating label').css('color', '');
      });

      $('body').on('click', '#save_message', function(event) {
        event.preventDefault();
        const rating = $('input[name="rating"]:checked').val();
        const subject = $('#subject').val();
        const isipesan = $('#input_message').val();
        const imageInput = $('#image')[0];

        // console.log(rating);

        const formData = new FormData();
        formData.append('subject', subject);
        formData.append('isipesan', isipesan);
        formData.append('image', imageInput.files[0]);
        formData.append('rating', rating);

        // console.log(rating);
        $.ajax({
          type: 'POST',
          url: 'ajax/message.php',
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          success: function(data) {
            // console.log(data);
            if (data.type == 'success') {
              Toastify({
                text: data.pesan,
                position: "center",
                duration: 3000

              }).showToast();
              $('[data-bs-dismiss="modal"]').trigger('click');
            }
            if (data.subject) {
              $('#subject-error').html(data.subject);
            } else {
              $('#subject-error').html('');
            }
            if (data.isipesan) {
              $('#pesan-error').html(data.isipesan);
            } else {
              $('#pesan-error').html('');
            }
            if (data.rating) {
              $('#rating-error').html(data.rating);
            } else {
              $('#rating-error').html('');
            }
          },

        });
      });
    });
  </script>
  <script>
    function previewImage() {
      const image = document.querySelector('#image');
      const imgPreview = document.querySelector('.img-preview');

      imgPreview.style.display = 'block';

      const oFReader = new FileReader();
      oFReader.readAsDataURL(image.files[0]);

      oFReader.onload = function(oFRevent) {
        imgPreview.src = oFRevent.target.result;
      }
    }
  </script>

  <script>
    $(document).ready(function() {
      $('.rating label').click(function() {
        // Clear the gold color from all labels
        $('.rating label').css('color', '');

        // Color the clicked label and all previous labels with gold
        $(this).css('color', 'gold');
        $(this).prevAll('label').css('color', 'gold');

        // Update the checked input radio
        $(this).prev('input').prop('checked', true);
      });
    });
  </script>

  <script type="module">
    // Import the functions you need from the SDKs you need
    import {
      initializeApp
    } from "https://www.gstatic.com/firebasejs/11.0.2/firebase-app.js";
    import {
      getAnalytics
    } from "https://www.gstatic.com/firebasejs/11.0.2/firebase-analytics.js";
    // TODO: Add SDKs for Firebase products that you want to use
    // https://firebase.google.com/docs/web/setup#available-libraries

    // Your web app's Firebase configuration
    // For Firebase JS SDK v7.20.0 and later, measurementId is optional
    const firebaseConfig = {
      apiKey: "AIzaSyAq_23IQv4eX8eDJdqvS3dq-uRPB3iM-B8",
      authDomain: "daily-dashboard-bga.firebaseapp.com",
      projectId: "daily-dashboard-bga",
      storageBucket: "daily-dashboard-bga.firebasestorage.app",
      messagingSenderId: "415600296215",
      appId: "1:415600296215:web:a7f346adb6bb1d48fb3752",
      measurementId: "G-512TTXGSTB"
    };

    // Initialize Firebase
    const app = initializeApp(firebaseConfig);
    const analytics = getAnalytics(app);
  </script>
  <!-- <script>
    $(document).ready(function() {
      var table = $('#search').DataTable({
        "aLengthMenu": [
          [10, 25, 50, 100, -1],
          [10, 25, 50, 100, "All"]
        ],
        "iDisplayLength": 100,
        bSort: false,
      });
      //================================================= 
    });
  </script> -->
  <?php include 'survey.php' ?>
</body>

</html>