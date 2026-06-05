<?php
include '../../conn.php';
$time_sekarang = time();

if (!isset($_GET['tahun']) || $_GET['tahun'] == '') {
  $tahun = date('Y');
} else {
  $tahun = $_GET['tahun'];
}

$bb = array('JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGT', 'SEP', 'OKT', 'NOV', 'DES');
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
                <div class="bg-success border border-secondary" style="width: 16px; height: 16px;"></div>
                <span class="ms-2 small">Upload</span>
              </div>

            </div>
            <table id="example" class="table-hover table-bordered" width="100%">
              <thead class="bg-primary">
                <tr style="border: 1px solid black">
                  <th class="bg-primary text-white text-center p-3" rowspan="2">NO</th>
                  <th class="bg-primary text-white text-center" rowspan="2">REGION</th>
                  <th class="text-white text-center" rowspan="2">NAMA MENU</th>
                  <th class="text-white text-center" rowspan="2">USER</th>
                  <th class="text-white text-center" style="vertical-align:middle;text-align:center" colspan="12">PERIODE</th>
                <tr>

                  <?php
                  for ($i = 1; $i <= 12; $i++) {
                    echo '<th class="text-white text-center">' .  $bb[$i - 1]  . '</th>';
                  }
                  ?>
                </tr>
              </thead>
              <tbody>
                <?php
                $data = mysqli_query($conn, "SELECT 
                            a.nama_region, 
                            c.group3 AS nama_menu, 
                            b.*
                          FROM 
                            master_data.master_unit_usaha a
                          JOIN 
                            doc_dashboard.db_menu c 
                            ON CONCAT(c.sub1, '-', c.order1) = '2B-A'
                          LEFT JOIN 
                            doc_dashboard.db_monitoring_upload_bln b 
                            ON b.estate = a.nama_region
                            AND b.id_menu = '2B-A'
                            AND b.tahun = '$tahun'
                            AND b.ket = 'BULANAN'
                          WHERE 
                            a.tahun = '$tahun_sekarang'
                            AND a.status='Y'
                            AND a.kelompok='Estate'
                          GROUP BY 
                            a.nama_region
                            ORDER BY a.id
                          ");


                foreach ($data as $key => $row) {
                ?>

                  <tr>
                    <td class="text-center"><?= $key + 1 ?></td>
                    <td class="text-left"><?= $row['nama_region'] ?></td>
                    <td class="text-left"><?= $row['nama_menu'] ?></td>
                    <td class="text-left"><?= $row['user'] ?></td>
                    <?php
                    $today_day = date('j');
                    $today_month = date('n');
                    $today_year = date('Y');

                    for ($i = 1; $i <= 12; $i++) {
                      $bg_color = '';
                      $jam = '';

                      if ($tahun < $today_year) {
                        // Tahun yang dipilih lebih kecil dari sekarang => semua bulan sudah lewat
                        if (!empty($row['b' . $i])) {
                          $datetime = $row['b' . $i];
                          $d = date('d', strtotime($datetime));
                          $time = date('H:i', strtotime($datetime));

                          // Circle Bootstrap
                           $circle = '<span class="badge rounded-circle bg-warning text-dark text-center" style="width:25px; height:25px;  display:inline-block;line-height:18px;">' . $d . '</span>';

                          $jam = $circle . ' ' . $time;
                          $bg_color = 'bg-success';
                        } else {
                          $bg_color = 'bg-danger';
                        }
                      } elseif ($tahun == $today_year) {
                        // Tahun sama dengan sekarang
                        if ($i < $today_month) {
                          // Bulan sudah terlewat
                          if (!empty($row['b' . $i])) {
                            $datetime = $row['b' . $i];
                            $d = date('d', strtotime($datetime));
                            $time = date('H:i', strtotime($datetime));

                            $circle = '<span class="badge rounded-circle bg-warning text-dark text-center" style="width:25px; height:25px;  display:inline-block;line-height:18px;">' . $d . '</span>';

                            $jam = $circle . ' ' . $time;
                            $bg_color = 'bg-success';
                          } else {
                            $bg_color = 'bg-danger';
                          }
                        } elseif ($i == $today_month) {
                          // Bulan sekarang
                          if (!empty($row['b' . $i])) {
                            $datetime = $row['b' . $i];
                            $d = date('d', strtotime($datetime));
                            $time = date('H:i', strtotime($datetime));

                             $circle = '<span class="badge rounded-circle bg-warning text-dark text-center" style="width:25px; height:25px;  display:inline-block;line-height:18px;">' . $d . '</span>';

                            $jam = $circle . ' ' . $time;
                            $bg_color = 'bg-success';
                          }
                          // Jika kosong, biarkan bg putih (tidak diapa-apakan)
                        } else {
                          // Bulan mendatang
                          if (!empty($row['b' . $i])) {
                            $datetime = $row['b' . $i];
                            $d = date('d', strtotime($datetime));
                            $time = date('H:i', strtotime($datetime));

                             $circle = '<span class="badge rounded-circle bg-warning text-dark text-center" style="width:25px; height:25px;  display:inline-block;line-height:18px;">' . $d . '</span>';

                            $jam = $circle . ' ' . $time;
                            $bg_color = 'bg-success';
                          }
                          // Jika kosong, biarkan bg putih
                        }
                      } else {
                        // Tahun di masa depan
                        if (!empty($row['b' . $i])) {
                          $datetime = $row['b' . $i];
                          $d = date('d', strtotime($datetime));
                          $time = date('H:i', strtotime($datetime));

                          $circle = '<span class="badge rounded-circle bg-warning text-dark" style="width:25px; height:25px;  display:inline-block; text-align:center;">' . $d . '</span>';

                          $jam = $circle . ' ' . $time;
                          $bg_color = 'bg-success';
                        }
                        // Jika kosong, biarkan bg putih
                      }

                      echo '<td class="text-center text-white ' . $bg_color . '">' . $jam . '</td>';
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