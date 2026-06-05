<?php if (isset($_GET['c']) == 1) {
  include 'conn.php';
}
?>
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
  <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
  <link href="../JQuery/smoothness/jquery-ui-1.10.3.custom.css" rel="stylesheet">
  <script src="../JQuery/jquery-ui-1.10.3.custom.js"></script>
  <?php include 'cssjs.php';

  if (!isset($_SESSION['fullname'])) {
    header("location: ../login");
    exit();
  }
  $timeout_duration = 3600;
  if (isset($_SESSION['last_activity'])) {
    $elapsed_time = time() - $_SESSION['last_activity'];
    if ($elapsed_time > $timeout_duration) {
      session_destroy();
      header("Location: ../login");
      exit();
    }
  }
  $_SESSION['last_activity'] = time();

  // Cek apakah sesi sudah timeout atau belum
  $timeout_duration = 3600;
  if (isset($_SESSION['last_activity'])) {
    $elapsed_time = time() - $_SESSION['last_activity'];
    if ($elapsed_time > $timeout_duration) {
      session_destroy();
      header("Location: ../login");
      exit();
    }
  }
  $_SESSION['last_activity'] = time();
  ?>
  <style>
    :root {
      --td1_a-width: 0;
      --td2_a-width: 0;
      --td3_a-width: 0;
      --td1-width: 0;
      --td2-width: 0;
      --td3-width: 0;
    }



    .td1_a {
      position: sticky;
      left: 0;
      z-index: 0;
      vertical-align: middle;
      text-align: left;
      background-color: #FFF;
      width: var(--td1_a-width);
    }

    .td2_a {
      position: sticky;
      left: var(--td1_a-width);
      z-index: 0;
      vertical-align: middle;
      text-align: left;
      background-color: #FFF;
      width: var(--td2_a-width);
    }

    .td3_a {
      position: sticky;
      left: calc(var(--td1_a-width) + var(--td2_a-width));
      z-index: 0;
      vertical-align: middle;
      text-align: left;
      background-color: #FFF;
      width: var(--td3_a-width);
    }

    .td1 {
      position: sticky;
      left: 0;
      z-index: 0;
      vertical-align: middle;
      text-align: left;
      background-color: #FFF;
      width: var(--td1-width);
    }

    .td2 {
      position: sticky;
      left: var(--td1-width);
      z-index: 0;
      vertical-align: middle;
      text-align: left;
      background-color: #FFF;
      width: var(--td2-width);
    }

    .td3 {
      position: sticky;
      left: calc(var(--td1-width) + var(--td2-width));
      z-index: 0;
      vertical-align: middle;
      background-color: #FFF;
      width: var(--td3-width);
    }

    .subject {
      width: 100%;
      color: white;
      background-color: #3582fc;
      padding-right: 5px;
      padding-left: 5px;
      font-size: 18px;
    }

    .fixed-header {
      position: sticky;
      top: 0;
      z-index: 1;
      background-color: #fff;
      /* You can adjust the background color as needed */
      box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1);
      /* Optional: Add a shadow for a visual effect */
    }



    .avatar {
      border: 4px dashed #a6f7eb;
      width: 100px;
      height: 100px;
      border-radius: 50%;
    }

    .container {
      text-align: center;
    }

    h1 {
      color: #333;
      margin-bottom: 20px;
    }

    .notfound {
      width: 200px;
      height: 200px;
      fill: #666;
    }

    .card-img-top {
      width: 100px;
      height: 100px
    }

    .card-menu {
      height: 300px;
    }

    @media (max-width: 576px) {
      .card-menu {
        height: 210px
      }

      .card-img-top {
        width: 50px;
        height: 50px
      }

      .subject p {
        font-size: 12px;
      }

      .tittle {
        font-size: 12px;
      }

      th {
        font-size: 12px;
      }

      .content {
        font-size: 10px;
      }

      .bpo {
        margin-top: -10px;
        font-size: 10px;
      }
    }


    @media (max-width: 768px) {
      .card-menu {
        height: 205px;
      }

      .card-img-top {
        width: 50px;
        height: 50px
      }

      .subject p {
        font-size: 12px;
      }

      .title {
        font-size: 12px;
      }

      th {
        font-size: 12px;
      }

      .content {
        font-size: 10px;
      }

      .bpo {
        margin-top: -10px;
        font-size: 10px;
      }
    }


    @media (min-width: 992px) {}


    @media (min-width: 1200px) {}


    @media (min-width: 1400px) {}
  </style>
</head>

<body>

  <div class="fixed-top" style="width: 18%; text-align: right; margin-top: 20px;">
    <i class="bi toggle-sidebar-btn shadow p-2 mb-5 rounded-pill" style="background-color: white;font-size: 20px;"></i>
  </div>


  <div class="wrapper">
    <aside id="sidebar" class="sidebar elevation-4" style="top: 0; bottom: 0; display: flex; flex-direction: column;">
      <div class="text-center" style="margin-top: 60px;">
        <img class="avatar w-15" src="../img/Blank_foto.png" alt="" />
        <h4 class="fw-bold fs-3 title px-2 mt-2 fullname"><?= ucwords(str_replace('.', ' ', $_SESSION['fullname'])) ?></h4>
      </div>
      <div class="logout" style="margin-top:400px">
        <ul class="sidebar-nav" id="sidebar-nav">
          <!-- Konten sidebar -->
          <li class="nav-item">
            <a class="nav-link collapsed" href="../logout.php">
              <i class="bx bx-power-off"></i><span>Sign Out</span>
            </a>
          </li>
        </ul>
      </div>
    </aside>
  </div>


  <main id="main" class="main">
    <section class="section">
      <div class="row">
        <div class="col-lg-9 d-flex justify-content-start mb-3">
          <button type="button" onclick="show_menu('list')" id="list" class="btn btn-lg btn-outline-info menu me-3"><i class="bi bi-card-checklist"></i></button>
          <button type="button" onclick="show_menu('card')" id="card" class="btn btn-lg btn-outline-info menu"><i class="bi bi-grid-fill"></i></button>
        </div>
        <div class="col-lg-3 d-flex justify-content-start mb-3">
          <input id="searchInput" class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
        </div>
      </div>


      <div id="main_menu"></div>

    </section>
  </main>

  <script src="../menu/assets/js/main.js"></script>


  <script>
    $(document).ready(function() {
      show_menu('list')
    });

    function show_menu(id) {
      $('.menu').removeClass('active');
      $('#' + id).addClass('active');
      $.ajax({
        type: 'get',
        url: 'menu/' + id,
        // data: 'query' + query,
        success: function(data) {
          console.log(data);
          $('#main_menu').html(data);
          $('#searchInput').val('');
        },
        error: function(error) {
          console.error('Error:', error);
        }
      });
    }
  </script>
  <script>
    function searchMenuAndUpdateTable(query) {
      var id = $('.active').attr('id')
      var query = query
      $.ajax({
        type: 'get',
        url: 'menu/' + id,
        data: 'query=' + query,
        success: function(data) {
          console.log(data);
          $('#main_menu').html(data);

        },
        error: function(error) {
          console.error('Error:', error);
        }
      });
    }
    document.getElementById('searchInput').addEventListener('keyup', function(event) {
      console.log('even', event.target.value);
      searchMenuAndUpdateTable(event.target.value);
    });
    searchInput.addEventListener('search', function(event) {
      if (event.target.value === '') {
        searchMenuAndUpdateTable('');
      }
    });
  </script>
  <script>
    // Function to handle sidebar layout based on screen width
    function handleSidebarLayout() {

      var screenWidth = window.innerWidth;


      if (screenWidth <= 768) {
        // $('.card').css('height', '250px');
        $('.title').removeClass('fs-3');
        $('.title').addClass('fs-6');
        $('.card-img-top').attr('width', '100');
        $('.card-img-top').attr('height', '100');


        $('.toggle-sidebar-btn').addClass('bi-arrow-bar-right');
        var toggleState = false; // Variable to store toggle state
        var longname = <?= json_encode(ucwords(str_replace('.', ' ', $_SESSION['fullname']))) ?>; // Ensure proper JSON encoding
        $('.toggle-sidebar-btn').click(function() {
          $('.toggle-sidebar-btn').removeClass(' bi-arrow-bar-left');
          $('.toggle-sidebar-btn').addClass(' bi-arrow-bar-right');
          var fullname = $('.fullname').text()
          if (toggleState) {
            toggleState = false; // Set toggle state to false
            $('.fullname').text(longname)
            $('.avatar').css({
              'width': '100px',
              'height': '100px'
            })
            $('.fixed-top').css({
              'width': '15%',
            })

          } else {
            $('.toggle-sidebar-btn').removeClass(' bi-arrow-bar-right');
            $('.toggle-sidebar-btn').addClass(' bi-arrow-bar-left');
            toggleState = true; // Set toggle state to true
            var nickname = fullname.match(/\b\w/g) || [];
            nickname = nickname.join('').toUpperCase();
            $('.fullname').text(longname)
            $('.avatar').css({
              'width': '100px',
              'height': '100px'
            })
            $('.fixed-top').css({
              'width': '80%',
            })
            $('.logout').css(
              'margin-bottom', '100px',
            )
          }

        })
      } else {
        $('.card-img-top').attr('width', '200');
        $('.card-img-top').attr('height', '200');
        $('.title').removeClass('fs-6');
        $('.title').addClass('fs-3');
        $('.toggle-sidebar-btn').addClass('bi-arrow-bar-left');
        var toggleState = false; // Variable to store toggle state
        var longname = <?= json_encode(ucwords(str_replace('.', ' ', $_SESSION['fullname']))) ?>; // Ensure proper JSON encoding
        $('.toggle-sidebar-btn').click(function() {
          $('.toggle-sidebar-btn').removeClass('bi-arrow-bar-right');
          $('.toggle-sidebar-btn').addClass('bi-arrow-bar-left');
          var fullname = $('.fullname').text()
          if (toggleState) {
            toggleState = false; // Set toggle state to false
            $('.fullname').text(longname)
            $('.avatar').css({
              'width': '100px',
              'height': '100px'
            })
            $('.fixed-top').css({
              'width': '18%',
            })
          } else {
            $('.toggle-sidebar-btn').removeClass('bi-arrow-bar-left');
            $('.toggle-sidebar-btn').addClass(' bi-arrow-bar-right');
            toggleState = true; // Set toggle state to true
            var nickname = fullname.match(/\b\w/g) || [];
            nickname = nickname.join('').toUpperCase();
            $('.fullname').text(nickname)
            $('.avatar').css({
              'width': '50px',
              'height': '50px'
            })
            $('.fixed-top').css({
              'width': '4%',
            })
          }

        })
      }
    }

    // Panggil fungsi saat halaman dimuat dan saat ukuran layar berubah
    document.addEventListener('DOMContentLoaded', handleSidebarLayout);
    window.addEventListener('resize', handleSidebarLayout);
  </script>

</body>

</html>