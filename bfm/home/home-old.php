<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php include 'conn.php'; ?>
  <title>BGA Fuel Monitoring</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="../style/img/fuel.jpg" rel="icon">
  <link href="../style/assets_ms/img/apple-touch-icon.png" rel="apple-touch-icon">
  <link href="../style/assets_ms/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../style/assets_ms/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../style/assets_ms/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="../style/assets_ms/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="../style/assets_ms/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="../style/assets_ms/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="../style/assets_ms/vendor/simple-datatables/style.css" rel="stylesheet">

  <link href="../style/assets_ms/css/style.css" rel="stylesheet">
  <style>
    .floating-items {
      position: fixed;
      bottom: 25px;
      right: 25px;
      z-index: 9999;
      display: flex; 
      justify-content: center; 
      align-items: center; 
      flex-direction: column; 
    }
    
    .floating-items .floating-btn, .floating-items #reset-zoom {
      display: flex;
      justify-content: center;
      align-items: center;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      transition: background-color 0.3s;
      margin-bottom: 5px; 
    }
    
    .floating-items #slider-container {
      position: relative;
      display: flex;
      color: #fff;
      transition: background-color 0.3s;
      margin-bottom: 5px; 
    }
    /* ======================================== */
    .zoom-tool-bar {
      position: fixed;
      /* bottom: 180px; */
      right: 10px;
      width: auto;
      height: 31px;
      padding: 3px;
      font-size: 16px;
      z-index: 9999;
      color: #fff;
    }
    .zoom-tool-bar i {
      color: #77b3ff;
      font-size: 23px;
    }

    
    @media only screen and (min-width: 360px) and (max-width: 768px) {
      .ranger {
        width: 80px;
        
      }
    }

    input[type='range'] {
      -webkit-appearance: slider-vertical;
      background-color: #ccc;
      position: fixed;
      bottom: 80px;
      width:8px;
      right: 40px;
      z-index: 9999;
    }

    input[type='range']::-webkit-slider-thumb {
        -webkit-appearance: none;
        border-radius: 20px;
        background-color: #3ebede;
        height: 30px;
        width: 30px;
    }
    </style>
</head>

  <!-- Tambahan -->
  <div class="floating-items">
    <button id="tools-zoom" class="btn icon btn-sm btn-primary floating-btn bi bi-zoom-in" role="button">
    </button>
    <button id="back-to-top" href="#" class="btn icon btn-sm btn-primary floating-btn" role="button" style="display:none;">
      <i class="bi bi-arrow-up"></i>
    </button>
  </div>
  <div id='zoom-tool-bar' class="zoom-tool-bar" orient="vertical" style="display:none;"></div>
<!-- Tambahan -->
<body id="body">
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="#" class="logo d-flex align-items-center">
        <!-- <img src="../style/assets_ms/img/logo.png" alt=""> -->
        <span class="d-none d-lg-block" style="font-size:18px">Fuel Monitoring [<?php echo $role2 ?>]</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

    <div class="search-bar">
    </div><!-- End Search Bar -->

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <li class="nav-item d-block d-lg-none">
          <a class="nav-link nav-icon search-bar-toggle " href="#">
            <!--<i class="bi bi-search"></i>--> <?php echo $nama ?>
          </a>
        </li><!-- End Search Icon-->

        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <span class="d-none d-md-block dropdown-toggle ps-2"><?php echo $nama ?></span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6>BGA Fuel Monitoring</h6>
              <span>Aplikasi Pengeluaran Solar</span>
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
<?php include 'sidebar.php'; ?>
<?php include 'footer.php'; ?>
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

<script>
// document.addEventListener("contextmenu", function(e){e.preventDefault();}, false);
</script>
<script>
    var val = '<?php echo $zoom_user ?>';
    function pst_zoom(x){
      $.ajax({
        method: 'POST',
        url: 'zoom',
        data: { u: x, ny : '<?php echo $username ?>' },
        success: function(data) { }
      });
    }
    $(function () {
      $("#main").contentZoomSlider({ toolContainer: ".zoom-tool-bar" });
    });

    !function(o){
      o.fn.contentZoomSlider=function(n){
      let t=o(this),e=".ranger",
      i=o.extend({toolContainer:"#tool-container",setp:0.01,min:70,max:100,zoom:val},n);
    function a(){let o=parseFloat(t.css("zoom"));return o||(o=1),o}
    function l(n){
      t.css("-moz-transform",`scale(${n}`),
      t.css("transform-origin","50%,0"),
      t.css({zoom:n}),
      o(`${i.toolContainer} ${e}`).val(n)
      // o(`${i.toolContainer} .zoom-value`).text((100*n).toFixed(0))
    }
    o(i.toolContainer).html(`<input class="ranger" type="range" orient="vertical" value="${i.zoom/100}" step="${i.setp/100}" min="${i.min/100}" max="${i.max/100}" />`),
    o(document).off("change",`${i.toolContainer} ${e}`).on("change",`${i.toolContainer} ${e}`,
    function(){
      l(parseFloat(o(`${i.toolContainer} ${e}`).val()));
      pst_zoom(parseFloat(o(`${i.toolContainer} ${e}`).val())*100);
    }),l(i.zoom/100),
    o(document).off("click",`${i.toolContainer} .zoom-out`).on("click",`${i.toolContainer} .zoom-out`,
    function(){!function(){
      let o=a();
      o>i.min/100&&l(o-i.setp/100)
      pst_zoom(parseFloat((o-i.setp/100)*100));
    }()}),
    o(document).off("click",`${i.toolContainer} .zoom-in`).on("click",`${i.toolContainer} .zoom-in`,
    function(){!function(){
      let o=a();
      o<i.max/100&&l(o+i.setp/100)
      pst_zoom(parseFloat((o+i.setp/100)*100));
    }()}),
    o(document).off("mousemove",`${i.toolContainer} ${e}`).on("mousemove",`${i.toolContainer} ${e}`,
    function(){l(parseFloat(o(`${i.toolContainer} ${e}`).val()))}),l(i.zoom/100)}}(jQuery);

    $(document).ready(function(){
        document.getElementById('tools-zoom').addEventListener('click', function() {
          var sliderContainer = document.getElementById('zoom-tool-bar');
          if (sliderContainer.style.display === "none") {
            sliderContainer.style.display = "block";
          } else {
            sliderContainer.style.display = "none";
          }
        });
    });
  </script> 

</body>

</html>