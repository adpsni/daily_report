<?php
include '../../conn.php';
$time_sekarang = time();

if (!isset($_GET['tahun']) || $_GET['tahun'] == '') {
  $tahun = date('Y');
} else {
  $tahun = $_GET['tahun'];
}
if (!isset($_GET['bulan']) || $_GET['bulan'] == '') {
  $bulan = (int) date('m');
} else {
  $bulan = $_GET['bulan'];
}
$timestamp = mktime(0, 0, 0, $bulan, 1, $tahun); // buat timestamp di tanggal 1 bulan tsb
$last_day = date('t', $timestamp);
$bb = array('JANUARI', 'FEBRUARI', 'MARET', 'APRIL', 'MEI', 'JUNI', 'JULI', 'AGUSTUS', 'SEPTEMBER', 'OKTOBER', 'NOVEMBER', 'DESEMBER');
$tahun_sekarang = date('Y');
?>


<section>
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="table-responsive">
            <div class="mb-3 d-flex gap-3">
              <div class="d-flex align-items-center mb-2">
                <div class="bg-danger border border-secondary" style="width: 16px; height: 16px;"></div>
                <span class="ms-2 small">Tidak upload</span>
              </div>

               <div class="d-flex align-items-center mb-2">
                <div class="bg-info border border-secondary" style="width: 16px; height: 16px;"></div>
                <span class="ms-2 small">Upload H-1 </span>
              </div>
              <div class="d-flex align-items-center mb-2">
                <div class="bg-success border border-secondary" style="width: 16px; height: 16px;"></div>
                <span class="ms-2 small">Upload < jam 9 </span>
              </div>

              <div class="d-flex align-items-center mb-2">
                <div class="bg-warning border border-secondary" style="width: 16px; height: 16px;"></div>
                <span class="ms-2 small">Upload > jam 9</span>
              </div>

            </div>
            <table id="example" class="table-hover table-bordered" width="100%">
              <thead class="bg-primary">
                <tr style="border: 1px solid black">
                  <th class="bg-primary text-white text-center p-3" rowspan="2">NO</th>
                  <th class="bg-primary text-white text-center" rowspan="2">REGION</th>
                  <th class="text-white text-center" rowspan="2">NAMA MENU</th>
                  <!-- <th class="text-white text-center" rowspan="2">USER</th> -->
                  <th class="text-white text-center" style="vertical-align:middle;text-align:center" colspan="<?= $last_day ?>"><?= $bb[$bulan - 1] ?></th>
               <tr>

                  <?php
                  for ($i = 1; $i <= $last_day; $i++) {
                    $hari = $tahun . '-' . $bulan . '-' . $i;
                    $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$tahun' and periode='$bulan' and tgl='$i' ");
                    while ($fr = mysqli_fetch_array($fr0)) {
                      $ml = $fr['ket'];
                    }
                    if ($ml == 'M' or $ml == 'L') {
                      $tm = '#F00';
                      $tm2 = '#007bff';
                    } else {
                      $tm = '#FFF';
                      $tm2 = '#007bff';
                    }
                    echo '<th style="vertical-align:middle;color:' . $tm . ';background:' . $tm2 . ';text-align:center">' . $i . '</th>';
                  }
                  ?>
                </tr>
              </thead>
              <tbody>
                <?php
                $data = mysqli_query($conn, "SELECT a.*, b.group3 AS nama_menu, c.pengguna, c.fullname FROM db_monitoring_upload a LEFT JOIN db_menu b ON  a.id_menu = CONCAT(b.sub1, '-', b.order1) LEFT JOIN db_user c ON c.fullname=a.user WHERE id_menu='2A-G' AND a.tahun = '$tahun' AND a.periode = '$bulan'");

                //  GROUP BY a.estate
                foreach ($data as $key => $row) {
                ?>

                  <tr>
                    <td class="text-center"><?= $key + 1 ?></td>
                    <td class="text-left"><?= $row['estate'] ?></td>
                    <td class="text-left"><?= $row['nama_menu'] ?></td>
                    <!-- <td class="text-left"><?= $row['pengguna'] ?></td> -->
                    <?php
                    $today_day = date('j');
                    $today_month = date('n');
                    $today_year = date('Y');

                    for ($i = 1; $i <= $last_day; $i++) {
                      $bg_color = '';
                      $jam = '';
                      $tgl_upload = '';

                      if ($tahun < $today_year) {
                        // Tahun yang dipilih lebih kecil dari sekarang => tampilkan semua data
                        if (!empty($row['tgl' . $i])) {
                          $datetime = $row['tgl' . $i];
                          $tgl_upload = date('d/m/y H:i', strtotime($datetime));
                          $hari_upload = (int)date('d', strtotime($datetime));

                          if ($hari_upload == $i) {
                            $bg_color = 'bg-info text-white';
                          } else {
                            $jam = date('H:i', strtotime($datetime));
                            $jamInSeconds = strtotime($jam);
                            $compareTime = strtotime('09:00');
                            $bg_color = $jamInSeconds > $compareTime ? 'bg-warning' : 'bg-success text-white';
                          }
                        } else {
                          $bg_color = 'bg-danger';
                        }
                      } elseif ($tahun == $today_year) {
                        // Tahun sama dengan sekarang
                        if ($bulan < $today_month) {
                          // Bulan yang dipilih sudah lewat => tampilkan semua data
                          if (!empty($row['tgl' . $i])) {
                            $datetime = $row['tgl' . $i];
                            $tgl_upload = date('d/m/y H:i', strtotime($datetime));
                            $hari_upload = (int)date('d', strtotime($datetime));

                            if ($hari_upload == $i) {
                              $bg_color = 'bg-info text-white';
                            } else {
                              $jam = date('H:i', strtotime($datetime));
                              $jamInSeconds = strtotime($jam);
                              $compareTime = strtotime('09:00');
                              $bg_color = $jamInSeconds > $compareTime ? 'bg-warning' : 'bg-success text-white';
                            }
                          } else {
                            $bg_color = 'bg-danger';
                          }
                        } elseif ($bulan == $today_month) {
                          // Bulan sama dengan sekarang
                          if ($i < $today_day) {
                            if (!empty($row['tgl' . $i])) {
                              $datetime = $row['tgl' . $i];
                              $tgl_upload = date('d/m/y H:i', strtotime($datetime));
                              $hari_upload = (int)date('d', strtotime($datetime));

                              if ($hari_upload == $i) {
                                $bg_color = 'bg-info text-white';
                              } else {
                                $jam = date('H:i', strtotime($datetime));
                                $jamInSeconds = strtotime($jam);
                                $compareTime = strtotime('09:00');
                                $bg_color = $jamInSeconds > $compareTime ? 'bg-warning' : 'bg-success text-white';
                              }
                            } else {
                              $bg_color = 'bg-danger';
                            }
                          }
                        } else {
                          // Bulan di masa depan tahun ini
                          if (!empty($row['tgl' . $i])) {
                            $datetime = $row['tgl' . $i];
                            $jam = date('H:i', strtotime($datetime));
                            $tgl_upload = date('d/m/y H:i', strtotime($datetime));
                          }
                        }
                      } else {
                        // Tahun di masa depan
                        if (!empty($row['tgl' . $i])) {
                          $datetime = $row['tgl' . $i];
                          $jam = date('H:i', strtotime($datetime));
                          $tgl_upload = date('d/m/y H:i', strtotime($datetime));
                        }
                      }

                      echo '<td class="text-center ' . $bg_color . '">' . $tgl_upload . '</td>';
                    }
                    ?>


                  </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>



<script>
  $(document).ready(function() {
    var table = $('#example').DataTable({
      "aLengthMenu": [
        [10, 25, 50, 100, -1],
        [10, 25, 50, 100, "All"]
      ],
      "iDisplayLength": 50,
      // 'lengthChange': false,
      //responsive: true,
      //paging: false,        
      bSort: false,
      fixedColumns: true,
      fixedColumns: {
        left: 2
      },
      // fixedHeader: {
      //     header: true,
      //     footer: true
      // }
    });
    //================================================= 
  });
</script>