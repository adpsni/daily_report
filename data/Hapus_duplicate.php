<?php include 'index.php';
include 'fungsi.php';
//echo '	<script type="text/javascript">
//		var currURL = window.location.href;
//		var url = (currURL.split(window.location.host)[1]).split("?")[0];
//		window.history.pushState({}, document.title, url);
//    	</script ';
$time_sekarang = time();

if (isset($_GET['db']) == '') {
  $ket = '';
} else {
  $ket = $_GET['db'];
}
if (isset($_GET['bln']) == '') {
  $bln1 = substr(date("Y-m-d", strtotime("-0 days", $time_sekarang)), 5, 2);
} else {
  $bln1 = $_GET['bln'];
}
if (isset($_GET['thn']) == '') {
  $thn1 = substr(date("Y-m-d", strtotime("-0 days", $time_sekarang)), 0, 4);
} else {
  $thn1 = $_GET['thn'];
}
$bln1 = str_replace('b', '', $bln1);
if (substr($bln1, 0, 1) == 0) {
  $bln1 = substr($bln1, 1);
} else {
  $bln1 = $bln1;
}

if ($bln1 == 10) {
  $periode = 'OKTOBER';
} elseif ($bln1 == 11) {
  $periode = 'NOVEMBER';
} elseif ($bln1 == 12) {
  $periode = 'DESEMBER';
} else {
  $periode = bulan_angka($bln1);
}

$bi = 'b' . $bln1;
$sbi = sdbi($bln1);
?>

<main id="main" class="main">
  <div class="pagetitle">

    <h1>HAPUS DUPLICATE</h1>
  </div><!-- End Page Title -->

  <div class="row">
    <div class="col-lg-12">
      <!-- Browser Default Validation -->
      <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get">

        <div class="col-md-2">
          <div class="input-group">
            <span class="input-group-text" id="inunit">Bulan</span>
            <select id="bln" name="bln" aria-describedby="inputGroupPrepend2" class="form-select" required>
              <option value="<?php echo $bln1 ?>" selected><?php echo $periode ?></option>
              <option value="1" <?php if ($bln1 == 1) {
                                  echo 'disabled';
                                } else {
                                  echo '';
                                } ?>>JANUARI</option>
              <option value="2" <?php if ($bln1 == 2) {
                                  echo 'disabled';
                                } else {
                                  echo '';
                                } ?>>FEBRUARI</option>
              <option value="3" <?php if ($bln1 == 3) {
                                  echo 'disabled';
                                } else {
                                  echo '';
                                } ?>>MARET</option>
              <option value="4" <?php if ($bln1 == 4) {
                                  echo 'disabled';
                                } else {
                                  echo '';
                                } ?>>APRIL</option>
              <option value="5" <?php if ($bln1 == 5) {
                                  echo 'disabled';
                                } else {
                                  echo '';
                                } ?>>MEI</option>
              <option value="6" <?php if ($bln1 == 6) {
                                  echo 'disabled';
                                } else {
                                  echo '';
                                } ?>>JUNI</option>
              <option value="7" <?php if ($bln1 == 7) {
                                  echo 'disabled';
                                } else {
                                  echo '';
                                } ?>>JULI</option>
              <option value="8" <?php if ($bln1 == 8) {
                                  echo 'disabled';
                                } else {
                                  echo '';
                                } ?>>AGUSTUS</option>
              <option value="9" <?php if ($bln1 == 9) {
                                  echo 'disabled';
                                } else {
                                  echo '';
                                } ?>>SEPTEMBER</option>
              <option value="10" <?php if ($bln1 == 10) {
                                    echo 'disabled';
                                  } else {
                                    echo '';
                                  } ?>>OKTOBER</option>
              <option value="11" <?php if ($bln1 == 11) {
                                    echo 'disabled';
                                  } else {
                                    echo '';
                                  } ?>>NOVEMBER</option>
              <option value="12" <?php if ($bln1 == 12) {
                                    echo 'disabled';
                                  } else {
                                    echo '';
                                  } ?>>DESEMBER</option>
            </select>
          </div>
        </div>

        <div class="col-md-2">
          <div class="input-group">
            <span class="input-group-text" id="inputGroupPrepend2">Tahun</span>
            <select id="thn" name="thn" aria-describedby="inputGroupPrepend2" class="form-select" required>
              <option value="2022" selected>2022</option>
            </select>
          </div>
        </div>

        <div class="col-md-2">
          <div class="input-group">
            <span class="input-group-text" id="inputGroupPrepend2">Database</span>
            <select name="db" id="db" class="form-control" aria-describedby="inputGroupPrepend2" required>
              <option value="<?php echo $db ?>" selected><?php echo $db ?></option>
              <?php $q2 = mysqli_query($conn, "select * from db_menu_database group by db order by db ");
              while ($data = mysqli_fetch_array($q2)) {
                if ($db == $data['db']) {
                  $f = 'disabled';
                } else {
                  $f = '';
                }
                echo "<option value=" . $data['db'] . " $f>" . uk($data['db']) . "</option>";
              } ?>
            </select>
          </div>
        </div>

        <div class="col-2">
          <button id="ganti" class="btn btn-primary">Kalkulasi</button>
        </div>


      </form>
    </div>
  </div>
  <link rel="stylesheet" type="text/css" href="DataTables/datatables.min.css" />
  <script type="text/javascript" src="DataTables/datatables.min.js"></script>
  <script type="text/javascript" src="DataTables/jquery.dataTables.js"></script>

  <style>
    .table-responsive>.fixed-column {
      position: absolute;
      display: inline-block;
      width: auto;
      border-right: 1px solid #ddd;
      background: #FFF;
    }

    @media(min-width:768px) {
      .table-responsive>.fixed-column {
        display: none;
      }
    }
  </style>

  <section class="section">
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-body">

            <?php
            if (isset($_GET['db']) == ! '') {
              //mysqli_query($conn, "delete t1 FROM db_mutubuah t1
              //						INNER JOIN
              //						db_mutubuah t2
              //						WHERE
              //t1.tahun=t2.tahun AND t1.periode=t2.periode AND t1.estate=t2.estate AND t1.ket=t2.ket AND t1.id_detail=t2.id_detail ");
              //}

              //$data_duplikat = mysqli_query($conn, "SELECT tahun,periode,estate,ket,id_detail,COUNT(*) AS duplikat FROM db_mutubuah HAVING duplikat > 1 ");
              //mysqli_query($conn, "DELETE FROM db_mutubuah WHERE tahun>? and periode>? and estate>? and ket>? and id_detail>? ");
              //while ($v = mysqli_fetch_array($data_duplikat)){ echo $v['duplikat'].'<br>'; }

              //$tes[] = $data_dulikat;
              //echo json_encode($tes);
              //cara 2
              //mysqli_query($conn, "CREATE TABLE temp SELECT DISTICT * FROM db_mutubuah ");
              //mysqli_query($conn, "DROP table db_mutubuah ");
              //mysqli_query($conn, "ALTER TABLE temp RENAME db_mutubuah ");
            }
            ?>

          </div>
        </div>
      </div>
    </div>
  </section>