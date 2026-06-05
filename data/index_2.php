<?php include 'conn.php';
include 'comp_ip.php';
include 'style-table-respon.php';

$directoryURI = $_SERVER['REQUEST_URI'];
$path = parse_url($directoryURI, PHP_URL_PATH);
$components = explode('/', $path);
$first_part = $components[3];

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

$thn1 = date('Y', strtotime($pi));

$directoryURI = $_SERVER['REQUEST_URI'];
$path = parse_url($directoryURI, PHP_URL_PATH);
$components = explode('/', $path);
$first_part = $components[3];

var_dump($first_part);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
  <!-- <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta content="width=device-width, initial-scale=1.0" name="viewport"> -->

  <title>Daily Report Management</title>
  <meta content="" name="description">
  <meta content="" name="keywords">
  <link rel="shortcut icon" href="../img/bga2.png" />
  <link href="../img/bga2.png" rel="apple-touch-icon">
  <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
  <style>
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
  </style>
</head>

<body style="zoom: <?php echo $zoom ?>">
  <header>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm p-3 mb-5 bg-body">
      <div class="container-fluid">
        <a href="#" class="logo d-flex align-items-center" placeholder="Kembali ke Main Dashboard">
          <img src="../img/bga2.png" alt="" height="527">
          <span class="d-none d-lg-block">Daily Report</span>
        </a>
        <div id="menuWeb" class="d-flex justify-content-between">
          <?php
          $main =
            array(
              array('id' => '1A', 'icon' => 'bi bi-grid'),  //Dashboard
              array('id' => '1B', 'icon' => 'bi bi-bar-chart'),  //Produksi TBS
              array('id' => '1C', 'icon' => 'bi bi-truck'),  //Pengolahan PKS
              array('id' => '1D', 'icon' => 'bi bi-minecart-loaded'),  //Harvesting Management
              array('id' => '1E', 'icon' => 'bx bxs-vial'),  //Mutu Buah
              array('id' => '1F', 'icon' => 'bi bi-cloud-lightning-rain-fill'),  //Rainfall
              array('id' => '1G', 'icon' => 'bi bi-tools'),  //Traksi
              array('id' => '1H', 'icon' => 'bx bxl-stack-overflow'),  //Laporan Harian Assisten
              array('id' => '1I', 'icon' => 'bx bxl-stack-overflow'),  //Rekap Perawatan
              array('id' => '1J', 'icon' => 'bx bxl-stack-overflow'),  //Rekap Bahan
              array('id' => '1K', 'icon' => 'bx bxl-stack-overflow'),  //Performance
              array('id' => '1L', 'icon' => 'bx bxl-stack-overflow')
            );
          $cekmenu = mysqli_query($conn, "SELECT * FROM db_otoritas WHERE fullname='$fullname' group by file_link,fullname order by sub1,order1 ");
          $kb2 = mysqli_query($conn, 'SELECT * FROM db_menu');
          $datamenu = [];
          $cek1 = [];
          foreach ($main as $key => $v) {
            foreach ($cekmenu as $r) {
              if ($r['sub1'] == $v['id']) {
                array_push($cek1, $r);
              }
            }
            if (count($cek1) > 0) {
              foreach ($kb2 as $fn2) {
                if ($fn2['sub1'] == $v['id']) {
                  $menu = $fn2['group1'];
                  if ($menu == 'Produksi TBS') {
                    $url = 'ffb_production1';
                  } elseif ($menu == 'Pengolahan PKS') {
                    $url = 'mill_process1';
                  } elseif ($menu == 'Harvesting Management') {
                    $url = 'harvesting1';
                  } elseif ($menu == 'Mutu Buah') {
                    $url = 'tbl_mb_ripeness';
                  } elseif ($menu == 'Rainfall') {
                    $url = 'curah_hujan';
                  } elseif ($menu == 'Traksi') {
                    $url = '#';
                  } elseif ($menu == 'Laporan Harian Assisten') {
                    $url = '#';
                  } elseif ($menu == 'Rekap Perawatan') {
                    $url = '#';
                  } elseif ($menu == 'Rekap Bahan') {
                    $url = '#';
                  } elseif ($menu == 'Monthly Performance') {
                    $url = 'tbl_perf_type';
                  } elseif ($menu == 'Laporan Lainnya') {
                    $url = 'tbl_lap_wag_v2';
                  } else {
                    $url = 'main-dashboard';
                  }
                }
              }

              $datamenu[$key] = ['menu' => $menu, 'url' => $url];
            }
          }

          foreach ($datamenu as $key => $row) {
            if ($key < 6) {
          ?>

              <div id="menu<?= $key ?>" class="text-secondary">
                <a class="nav-link text-secondary" href="<?= $row['url'] ?>"><?= $row['menu'] ?></a>
              </div>

          <?php
            }
          }


          ?>
        </div>
        <div class="nav-item dropdown" id="menuLainnya">
          <a class="nav-link dropdown-toggle text-secondary" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Menu Lainnnya
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown" id="listMenu">
            <?php foreach ($datamenu as $key => $row) {
              if ($key > 6) {
            ?>
                <li>
                  <a class="nav-link text-secondary" href="<?= $row['url'] ?>"><?= $row['menu'] ?></a>
                </li>

            <?php
              }
            }
            ?>
          </ul>
        </div>


        <div class="nav-item dropdown" id="menuLainnya">
          <a class="nav-link dropdown-toggle text-secondary" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Upload & Download
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown" id="listMenu">
            <?php



            $main2 = array(
              array('id' => '2A', 'icon' => 'bi bi-cloud-upload-fill'),  //Dashboard
              array('id' => '2B', 'icon' => 'bi bi-cloud-upload-fill'),  //Produksi TBS
              array('id' => '2C', 'icon' => 'bx bxs-factory'),  //Pengolahan PKS
              array('id' => '3A', 'icon' => 'bi bi-droplet-half')
            );
            $cekmain2 = [];
            foreach ($main2 as $key => $v) {
              foreach ($cekmenu as $r) {
                if ($r['sub1'] == $v['id']) {
                  array_push($cekmain2, $r);
                }
              }
              if (count($cekmain2) > 0) {

                foreach ($kb2 as $fn2) {
                  if ($fn2['sub1'] == $v['id']) {
                    $id1 = $fn2['order1'];
                    $group1 = $fn2['group1'];
                    if ($group1 == 'Upload Harian') {
                      $link = 'upload_produksi_aktual_harian';
                    } elseif ($group1 == 'Upload Bulanan') {
                      $link = 'upload_produksi_aktual_bulanan';
                    } elseif ($group1 == 'Download') {
                      $link = 'download_ffb_production';
                    } elseif ($group1 == 'Setting') {
                      $link = 'std_ffb_quality';
                    }
                  }
                }
              }
            ?>


              <li>
                <a class="nav-link text-secondary" href="<?= $link ?>"><?= $group1 ?></a>
              </li>


            <?php
            }

            ?>

          </ul>
        </div>
        <div id="navbarMenu"></div>
        <i class="toggle-sidebar-btn" data-bs-toggle="modal" data-bs-target="#message" data-bs-placement="bottom" id="add_message"><img src="../img/mail.png" alt="" width="40"></i>

        <!-- <a class="nav-link nav-icon" href="#" onclick="plus()">
          <i class="ri-zoom-in-line toggle-sidebar-btn"></i>
        </a>

        <a class="nav-link nav-icon" href="#" onclick="minus()">
          <i class="ri-zoom-out-line toggle-sidebar-btn"></i> -->
        </a>
        <div class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <?php echo $pengguna ?>
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li class="dropdown-header">
              <h6>Reporting</h6>
              <span>Daily Dashboard</span>
            </li>
            <?php
            if ($fullname == 'fahrul.fauzi' or $fullname == 'muhammad.nursani' or $fullname == 'sutarno') {
            ?>
              <div>
                <a class="nav-link text-secondary" href="#"> <i class="bi bi-user"></i> Admin</a>
              </div>
            <?php }
            ?>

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

        </div>
      </div>
    </nav>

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
                    while ($mn = mysqli_fetch_array($mn2)) {
                    ?>
                      <tr class="cari" cr="<?php echo $mn['file_link'] ?>">
                        <td scope="row" style="vertical-align:middle" align="center"><?php echo $n++; ?></td>
                        <td scope="row" style="vertical-align:middle" align="left"><?php echo $mn['group1']; ?></td>
                        <td scope="row" style="vertical-align:middle" align="left"><?php echo $mn['group3']; ?></td>
                        <td scope="row" style="vertical-align:middle" align="center">
                          <a class="btn btn-success" href="<?php echo $mn['file_link'] . '?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl ?>"><i class="bi bi-check-circle"></i></a>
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
                      $result = mysqli_query($conn, "SELECT sum($b) as bln FROM db_work_quality_bln where tahun='$thn1' ");
                      while ($row = mysqli_fetch_array($result)) {
                        $status = $row['bln'];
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


    <!-- JS -->
    <script src="../menu/assets/js/main.js"></script>
</body>

</html>

<script type="text/javascript">
  function Performance() {
    var bln = document.getElementById("bln").value;
    var thn = document.getElementById("thn").value;
    var unt = document.getElementById('unit').value;

    window.location.href = 'perf/harvesting-quality.php?pu=<?php echo $pu ?>&unt=' + unt + '&bln=' + bln + '&thn=' + thn;
    //$.ajax({
    //	type : 'post',
    //	url : 'perf/harvesting-quality.php',
    //	data : 'pu=<?php  //echo $pu
                    ?>&unt=' + unt + '&bln=' + bln + '&thn=' + thn,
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
  $('.nav-link').click(function() {
    $('body').removeClass('toggle-sidebar')
  })
</script> -->
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<script type="text/javascript">
  $(document).ready(function() {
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

      console.log(rating);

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
          console.log(data);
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
<script>
  const mediaQuery = window.matchMedia('(max-width: 768px)');

  function handleMediaChange(mediaQuery) {
    if (mediaQuery.matches) {
      const menuContainer = document.getElementById('menuLainnya');

      const dropdownList = document.getElementById('listMenu');

      // Pindahkan menu 4, 5, 6, dan 7 ke dropdown
      const menusToMove = ['menu3', 'menu4', 'menu5', 'menu6'];
      menusToMove.forEach(menuId => {
        const menuElement = document.getElementById(menuId);
        if (menuElement) {
          const listItem = document.createElement('li');
          listItem.id = menuId
          listItem.appendChild(menuElement.querySelector('a'));
          dropdownList.appendChild(listItem);
        }
        menuElement.remove()
      });

      menuContainer.appendChild(dropdownList);


    } else {

      const menuWeb = document.getElementById('menuWeb');
      const dropdownList = document.getElementById('listMenu');
      const menusToMove = ['menu3', 'menu4', 'menu5', 'menu6'];
      menusToMove.forEach(menuId => {
        const menuElement = document.querySelector('#' + menuId); // Fixed: Added '#' to select by ID
        console.log(menuElement);

        if (menuElement) {
          const listItem = document.createElement('div');
          listItem.id = menuId
          listItem.appendChild(menuElement.querySelector('a'));
          menuWeb.appendChild(listItem); // Assuming "menuWeb" is the container where you want to append the new items
        }
        menuElement.remove()
      });



    }
  }

  mediaQuery.addListener(handleMediaChange);
  handleMediaChange(mediaQuery);
</script>