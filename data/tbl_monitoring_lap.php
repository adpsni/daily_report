<?php include 'index.php';
include 'fungsi.php';
include 'style-table-respon.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
    </script>  ';
$time_sekarang = time();
$skr = date("d-m-Y", strtotime("-1 days", $time_sekarang));

$w0 = substr($skr, 0, 2);
$xb0 = substr($skr, 3, 2);
if (substr($xb0, 0, 1) == 0) {
  $bln1 = substr($xb0, 1);
} else {
  $bln1 = $xb0;
}
$thn1 = substr($skr, 6, 4);
$thn2 = $thn1 - 1;
$bln2 = $bln1 - 1;
$tsdhi = sdhi($w0);
$bl = 'b' . $bln2;
$sbl = sdbl($bln1);


$ulg = array();
if ($w0 <= 9) {
  $wb = 10;
} else {
  $wb = $w0;
}
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE periode='$bln1' ");
for ($ms = 1; $ms <= $wb; $ms++) {
  $ml = '';
  foreach ($fr0 as $fr) {
    // while ($fr = mysqli_fetch_array($fr0)) {
    if ($fr['tgl'] == $ms) {
      $ml = $fr['ket'];
    }
  }
  if ($ml == 'M' or $ml == 'L') {
    $mc = '#CFF';
  } else {
    $mc = '';
  }
  array_push($ulg, array("lnk" => 'tgl' . $ms, "tgl" => $ms, "ml" => $ml, "mc" => $mc));
}

?>

<main id="main" class="main">
  <div class="pagetitle">
    <h1>MONITORING STATUS DATA OPERASIONAL</h1>
  </div><!-- End Page Title -->

  <div class="row">
    <div class="col-lg-12">
      <!-- Browser Default Validation -->
      <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get">

        <div class="col-2">
          <button id="ganti" class="btn btn-primary">Refresh</button>
        </div>

      </form>
    </div>
  </div>

  <link rel="stylesheet" type="text/css" href="DataTables/datatables.min.css" />
  <script type="text/javascript" src="DataTables/datatables.min.js"></script>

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
            <div class="table-responsive">
              <table id="example" class="table-hover table-bordered" width="100%">
                <thead class="bg-primary">
                  <tr class="text-white" style="border: 1px solid black">
                    <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">MENU LAPORAN</th>
                    <?php
                    foreach ($ulg as $key => $val) {
                      if ($val['ml'] == 'M' or $val['ml'] == 'L') {
                        $tm = '#F00';
                        $tm2 = '';
                      } else {
                        $tm = '';
                        $tm2 = '';
                      }
                      echo '<th style="vertical-align:middle;color:' . $tm . ';background:' . $tm2 . ';text-align:center">Tgl<br><strong>' . $val['tgl'] . '</strong></th>';
                    } ?>
                  </tr>
                </thead>
                <tbody>


                  <tr style="border: 1px solid black">
                    <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:left;background:#FFF"><span style="margin-left:10px">1. Produksi (Ton)</span></td>
                    <?php

                    $pr = mysqli_query($conn, "SELECT * from db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='PRDT'");
                    foreach ($ulg as $key => $val) {
                      $length = $pr->num_rows - 1;
                      $lnk = 0;
                      foreach ($pr as $k => $p) {
                        $lnk += (float)$p[$val['lnk']];
                        if ($k == $length) {
                          $prd = $lnk;
                        }
                      }
                      if ($prd > 0) {
                        $prd2 = '√';
                        $bg = '';
                      } else {
                        $prd2 = '';
                        $bg = '#F00';
                      }
                      echo '<td class="td" style="vertical-align:middle;text-align:center;background-color:' . $val['mc'] . '">Ontime-' . $prd2 . '</td>';
                    } ?>
                  </tr>
                  <tr style="border: 1px solid black">
                    <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:left;background:#FFF"><span style="margin-left:10px">2. Rainfall</span></td>
                    <?php

                    $jm = mysqli_query($conn, "SELECT * FROM db_monitoring_upload WHERE tahun='$thn1' and periode='$bln1' and id_menu='6' and ket='HARIAN' ");

                    $pr = mysqli_query($conn, "SELECT * from db_curah_hujan where tahun='$thn1' and periode='$bln1' and detail='Curah Hujan' and id_detail='CHJN'");

                    foreach ($ulg as $key => $val) {

                      while ($j = mysqli_fetch_array($jm)) {
                        $jam = substr($j[$val['lnk']], 11, 8);
                      }
                      if (mysqli_num_rows($jm) == 0) {
                        $jam = '';
                      } else {
                        if (substr($jam, 3, 2) == '00') {
                          $jam = '';
                        } else {
                          $jam = $jam;
                        }
                      }

                      $length = $pr->num_rows - 1;
                      $lnk = 0;
                      foreach ($pr as $k => $p) {
                        $lnk += (float)$p[$val['lnk']];
                        if ($k == $length) {
                          $prd = $lnk;
                        }
                      }
                      if ($prd > 0) {
                        $prd2 = '√';
                        $bg = '';
                      } else {
                        $prd2 = '';
                        $bg = '#F00';
                      }
                      echo '<td class="td" style="vertical-align:middle;text-align:center;background-color:' . $val['mc'] . '">' . $jam . '-' . $prd2 . '</td>';
                    } ?>
                  </tr>
                  <tr style="border: 1px solid black">
                    <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:left;background:#FFF"><span style="margin-left:10px">3. FFB Quality</span></td>
                    <?php
                    $jm = mysqli_query($conn, "SELECT * FROM db_monitoring_upload WHERE tahun='$thn1' and periode='$bln1' and id_menu='5' and ket='HARIAN' ");
                    $pr = mysqli_query($conn, "SELECT * from db_mutubuah where tahun='$thn1' and periode='$bln1'");
                    foreach ($ulg as $key => $val) {
                      while ($j = mysqli_fetch_array($jm)) {
                        $jam = substr($j[$val['lnk']], 11, 8);
                      }
                      if (mysqli_num_rows($jm) == 0) {
                        $jam = '';
                      } else {
                        if (substr($jam, 3, 2) == '00') {
                          $jam = '';
                        } else {
                          $jam = $jam;
                        }
                      }

                      $length = $pr->num_rows - 1;
                      $lnk = 0;
                      foreach ($pr as $k => $p) {
                        $lnk += (float)$p[$val['lnk']];
                        if ($k == $length) {
                          $prd = $lnk;
                        }
                      }
                      if ($prd > 0) {
                        $prd2 = '√';
                        $bg = '';
                      } else {
                        $prd2 = '';
                        $bg = '#F00';
                      }
                      echo '<td class="td" style="vertical-align:middle;text-align:center;background-color:' . $val['mc'] . '">' . $jam . '-' . $prd2 . '</td>';
                    } ?>
                  </tr>
                  <tr style="border: 1px solid black">
                    <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:left;background:#FFF"><span style="margin-left:10px">4. Mill Process</span></td>
                    <?php
                    $jm = mysqli_query($conn, "SELECT * FROM db_monitoring_upload WHERE tahun='$thn1' and periode='$bln1' and id_menu='2' and ket='HARIAN' ");
                    $pr = mysqli_query($conn, "SELECT * FROM db_mill where tahun='$thn1' and periode='$bln1' and ket='AKTUAL' and left(detail,3)='TBS'");
                    foreach ($ulg as $key => $val) {
                      while ($j = mysqli_fetch_array($jm)) {
                        $jam = substr($j[$val['lnk']], 11, 8);
                      }
                      if (mysqli_num_rows($jm) == 0) {
                        $jam = '';
                      } else {
                        if (substr($jam, 3, 2) == '00') {
                          $jam = '';
                        } else {
                          $jam = $jam;
                        }
                      }

                      $length = $pr->num_rows - 1;
                      $lnk = 0;
                      foreach ($pr as $k => $p) {
                        $lnk += (float)$p[$val['lnk']];
                        if ($k == $length) {
                          $prd = $lnk;
                        }
                      }
                      if ($prd > 0) {
                        $prd2 = '√';
                        $bg = '';
                      } else {
                        $prd2 = '';
                        $bg = '#F00';
                      }
                      echo '<td class="td" style="vertical-align:middle;text-align:center;background-color:' . $val['mc'] . '">' . $jam . '-' . $prd2 . '</td>';
                    } ?>
                  </tr>

                  <tr style="border: 1px solid black">
                    <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:left;background:#FFC"><span style="margin-left:10px">5. Harvesting</span></td>
                    <?php foreach ($ulg as $key => $val) {
                      echo '<td class="td" style="vertical-align:middle;text-align:center;background:#FFC"></td>';
                    } ?>

                    <?php
                    $ar = mysqli_query($conn, "SELECT * FROM db_region WHERE garis='B' ");
                    $jm = mysqli_query($conn, "SELECT * FROM db_monitoring_upload WHERE tahun='$thn1' and periode='$bln1' and id_menu='4' and ket='HARIAN' ");

                    $pr = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$thn1' and periode='$bln1' and (id_detail='LSPN' or id_detail='RNPN' or id_detail='TKPN')");

                    while ($a = mysqli_fetch_array($ar)) {
                      echo '<tr style="border: 1px solid black">
                                            <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:left;background:#FFF"><span style="margin-left:30px">' . uk($a['nama_region']) . '</span></td>
                                            ';
                      foreach ($ulg as $key => $val) {
                        $count = 0;
                        foreach ($jm as $kk => $j) {
                          if ($j['estate'] == $a['nama_region']) {
                            $jam = substr($j[$val['lnk']], 11, 8);
                            $count = $kk + 1;
                          }
                        }

                        if ($count == 0) {
                          $jam = '';
                        } else {
                          if (substr($jam, 3, 2) == '00') {
                            $jam = '';
                          } else {
                            $jam = $jam;
                          }
                        }

                        $length = $pr->num_rows - 1;
                        $lnk = 0;
                        foreach ($pr as $k => $p) {
                          if ($p['id_area'] == $a['nama_region']) {
                            $lnk += (float)$p[$val['lnk']];
                          }
                          if ($k == $length) {
                            $prd = $lnk;
                          }
                        }
                        if ($prd > 0) {
                          $prd2 = '√';
                        } else {
                          $prd2 = '';
                        }

                        echo '<td class="td" style="vertical-align:middle;text-align:center;background-color:' . $val['mc'] . '">' . $jam . '-' . $prd2 . '</td>';
                      }
                      echo '</tr>';
                    } ?>
                  </tr>
                  <tr style="border: 1px solid black">
                    <td style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:left;background:#FFC"><span style="margin-left:10px">6. Pusingan / Blok</span></td>
                    <?php foreach ($ulg as $key => $val) {
                      echo '<td class="td" style="vertical-align:middle;text-align:center;background:#FFC"></td>';
                    } ?>

                    <?php
                    $ar = mysqli_query($conn, "SELECT * FROM db_region WHERE garis='B' ");
                    $pr = mysqli_query($conn, "SELECT * FROM db_pusingan_blok where tahun='$thn1' and periode='$bln1' and id_detail='LUAS'");
                    $jm = mysqli_query($conn, "SELECT * FROM db_monitoring_upload WHERE tahun='$thn1' and periode='$bln1' and id_menu='4' and ket='HARIAN' ");

                    while ($a = mysqli_fetch_array($ar)) {
                      echo '<tr style="border: 1px solid black">
                        <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:left;background:#FFF"><span style="margin-left:30px">' . uk($a['nama_region']) . '</span></td>
                        ';
                      foreach ($ulg as $key => $val) {
                        $length = $pr->num_rows - 1;
                        $lnk = 0;
                        foreach ($pr as $k => $p) {
                          if ($p['id_area'] == $a['nama_region']) {
                            $lnk += (float)$p[$val['lnk']];
                          }
                          if ($k == $length) {
                            $prd = $lnk;
                          }
                        }
                        if ($prd > 0) {
                          $prd2 = '√';
                        } else {
                          $prd2 = '';
                        }


                        $count = 0;
                        foreach ($jm as $kk => $j) {
                          if ($j['estate'] == $a['nama_region']) {
                            $jam = substr($j[$val['lnk']], 11, 8);
                            $count = $kk + 1;
                          }
                        }

                        if ($count == 0) {
                          $jam = '';
                        } else {
                          if (substr($jam, 3, 2) == '00') {
                            $jam = '';
                          } else {
                            $jam = $jam;
                          }
                        }
                        echo '<td class="td" style="vertical-align:middle;text-align:center;background-color:' . $val['mc'] . '">' . $jam . '-' . $prd2 . '</td>';
                      }
                      echo '</tr>';
                    } ?>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


  <script>
    $(document).ready(function() { //position:"fixed",top:0
      var table = $('#example').DataTable({
        "aLengthMenu": [
          [10, 25, 50, 100, -1],
          [10, 25, 50, 100, "All"]
        ],
        "iDisplayLength": 50,
        //responsive: true,
        //paging: false,	   		
        bSort: false,
        fixedColumns: true,
        fixedColumns: {
          left: 3
        },
        fixedHeader: {
          header: true,
          footer: true
        }
      });


      //=================================================	
      var table = $('.content-table').DataTable({
        scrollY: '70vh',
        scrollCollapse: true,
        scrollX: true,
        bSort: false,
        //  autoWidth: false,

        columnDefs: [{
          targets: [0, 1],
          width: '100px'
        }, ],
        initComplete: function() {
          this.api().columns().every(function() {
            var that = this;
            $('input', this.footer()).on('keyup change clear', function() {
              if (that.search() !== this.value) {
                that
                  .search(this.value)
                  .draw();
              }
            });
          });
        }
      });

      $('a.toggle-vis').on('click', function(e) {
        e.preventDefault();
        var column = table.column($(this).attr('data-column'));
        column.visible(!column.visible());
      });
      //--------------------------------------------------------
    });
  </script>

  <script type="text/javascript">
    $(document).ready(function() {
      $('#downloadX').click(function() {
        f = document.getElementById('export').value;
        if (f == '') {
          document.getElementById('export').focus();
        } else {
          if (f == 3) {
            var url = "../pdf/createpdf?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>&file=" + f;
            window.location.href = url;
          } else {
            var url = "../Excel/excel_tbl_prod_int?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>&ep=" + f;
            window.location.href = url;
          }
        }
      });
    });
  </script>