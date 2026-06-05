<?php
include '../../conn.php';
// include '../../fungsi.php';
include '../../fungsi_new.php';
$time_sekarang = time();
if (isset($_GET['pu']) == '') {
  $pu = 'BGA';
} else {
  $pu = $_GET['pu'];
}

if (!isset($_GET['pi']) || $_GET['pi'] == '') {
  $pi = date("d-m-Y", strtotime("-1 days", $time_sekarang));
} else {
  $pi = $_GET['pi'];
}
if (!isset($_GET['pl']) || $_GET['pl'] == '') {
  $pl = date("d-m-Y", strtotime("-2 days", $time_sekarang));
} else {
  $pl = $_GET['pl'];
}
if (isset($_GET['type']) == '') {
  $type = 'actual';
} else {
  $type = $_GET['type'];
}

$w0 = substr($pi, 0, 2);
$w1 = substr($pl, 0, 2);
$xb0 = substr($pi, 3, 2);
$xb1 = substr($pl, 3, 2);
$thn1 = substr($pi, 6, 4);
$thkt = substr($pl, 6, 4);
if (substr($w0, 0, 1) == 0) {
  $ptg1 = 'tgl' . substr($w0, 1);
} else {
  $ptg1 = 'tgl' . $w0;
}
if (substr($w1, 0, 1) == 0) {
  $ptg2 = 'tgl' . substr($w1, 1);
} else {
  $ptg2 = 'tgl' . $w1;
}
if (substr($xb0, 0, 1) == 0) {
  $bln1 = substr($xb0, 1);
} else {
  $bln1 = $xb0;
}
if (substr($xb1, 0, 1) == 0) {
  $blkt = substr($xb1, 1);
} else {
  $blkt = $xb1;
}
$bln = date('m', strtotime('-1 month', strtotime($pi)));
if (substr($bln, 0, 1) == 0) {
  $bln2 = substr($bln, 1);
} else {
  $bln2 = $bln;
}
$thn2 = date('Y', strtotime('-1 year', strtotime($pi)));

$tsdhi = sdhi($w0);
$sbl = sdbl($bln1);
$bi = 'b' . $bln1;
?>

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
            <h4 style="font-weight: bold;text-align:center;">LAPORAN UTILITAS DAN PRODUKTIVITAS DUMP TRUCK</h4>
            <table id="<?php if (isset($_GET['c']) == 1) {
                          echo 'no';
                        } else {
                          echo 'example';
                        } ?>" class="table-hover table-bordered" width="100%">
              <thead class="bg-primary">
                <tr class="text-white" style="border: 1px solid black">
                  <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">TRAKSI</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="3">POPULASI</th>
                  <th style="vertical-align:middle;text-align:center" colspan="7">Hari ini</th>
                  <th style="vertical-align:middle;text-align:center" colspan="7">sd Hari ini</th>
                <tr class="text-white" style="border: 1px solid black">
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Operasi</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">Kilometer (Km)</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">Produktifitas (Ton)</th>

                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Operasi</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">Kilometer (Km)</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">Produktifitas (Ton)</th>

                <tr class="text-white" style="border: 1px solid black">
                  <th style="vertical-align:middle;text-align:center">Budget</th>
                  <th style="vertical-align:middle;text-align:center">Actual</th>
                  <th style="vertical-align:middle;text-align:center">Ach %</th>
                  <th style="vertical-align:middle;text-align:center">Budget</th>
                  <th style="vertical-align:middle;text-align:center">Actual</th>
                  <th style="vertical-align:middle;text-align:center;">Ach %</th>

                  <th style="vertical-align:middle;text-align:center">Budget</th>
                  <th style="vertical-align:middle;text-align:center">Actual</th>
                  <th style="vertical-align:middle;text-align:center">Ach %</th>
                  <th style="vertical-align:middle;text-align:center">Budget</th>
                  <th style="vertical-align:middle;text-align:center">Actual</th>
                  <th style="vertical-align:middle;text-align:center">Ach %</th>
                </tr>

              </thead>
              <tbody>
                <?php
                $tgl_awal = date("Y-m-01", strtotime($pi));
                $tgl_hi = date("Y-m-d", strtotime($pi));

                $conn_mst_kendaraan = mysqli_connect('localhost', 'root', '', 'db_master_kendaraan');
                $conn_carlog = mysqli_connect('localhost', 'root', '', 'doc_carlog');

                $tahun_sekarang = date('Y');
                $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='TRAKSI' AND status = 'Y' ORDER BY id_provinsi");

                $db_tgl = mysqli_query($conn, "SELECT COUNT(tgl) AS total_tgl FROM db_tgl WHERE tgl<=$w0 AND ket='' AND tahun='$thn1' AND periode ='$bln1'");

                $field = field('Traksi');
                $field_master_kendaraan = $field['master_kendaraan'];
                $field_carlog = $field['carlog_validasi'];

                $get_populasi = mysqli_query($conn, "SELECT $field_master_kendaraan FROM master_data.master_unit_usaha a INNER JOIN db_master_kendaraan.tbl_master_kendaraan b ON b.traksi = a.nama_unit WHERE a.kelompok='TRAKSI' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.jenis_unit='Dump Truck'");


                $get_operasi = mysqli_query($conn, "SELECT $field_carlog FROM master_data.master_unit_usaha a INNER JOIN doc_carlog.db_carlog_validasi b ON b.traksi = a.nama_unit WHERE a.kelompok='TRAKSI' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tgl='$tgl_hi' and b.status !='hapus' and b.kode='DT' GROUP BY b.no_io");

                $get_operasi_sdhi = mysqli_query($conn, "SELECT a.nama_provinsi AS id_lokasi,a.cluster_region, a.class,a.nama_region AS id_region,a.kelompok,a.status AS status_region, subquery.traksi,SUM(subquery.total_no_io) AS jumlah FROM master_data.master_unit_usaha a INNER JOIN (SELECT b.traksi, COUNT(DISTINCT b.no_io) AS total_no_io FROM doc_carlog.db_carlog_validasi b INNER JOIN master_data.master_unit_usaha a ON b.traksi = a.nama_unit WHERE a.kelompok = 'TRAKSI' AND a.status = 'Y' AND a.tahun = '$tahun_sekarang' AND b.tgl BETWEEN '$tgl_awal' AND '$tgl_hi' AND b.status != 'hapus' AND b.kode = 'DT' GROUP BY b.traksi, b.tgl) AS subquery ON a.nama_unit LIKE CONCAT(subquery.traksi, '%') GROUP BY a.nama_unit");

                $get_actual_km = mysqli_query($conn, "SELECT $field_carlog FROM master_data.master_unit_usaha a INNER JOIN doc_carlog.db_carlog_validasi b ON b.traksi = a.nama_unit WHERE a.kelompok='TRAKSI' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tgl='$tgl_hi' and b.status !='hapus' and b.kode='DT'");

                $get_actual_ton = mysqli_query($conn, "SELECT $field_carlog FROM master_data.master_unit_usaha a INNER JOIN doc_carlog.db_carlog_validasi b ON b.traksi = a.nama_unit WHERE a.kelompok='TRAKSI' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tgl='$tgl_hi' and b.status !='hapus' and LEFT(b.keperluan, 10) = 'ANGKUT TBS'");

                $get_actual_km_sdhi = mysqli_query($conn, "SELECT $field_carlog FROM master_data.master_unit_usaha a INNER JOIN doc_carlog.db_carlog_validasi b ON b.traksi = a.nama_unit WHERE a.kelompok='TRAKSI' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tgl BETWEEN '$tgl_awal' AND '$tgl_hi' AND b.status !='hapus' AND b.kode='DT'");

                $get_actual_ton_sdhi = mysqli_query($conn, "SELECT $field_carlog FROM master_data.master_unit_usaha a INNER JOIN doc_carlog.db_carlog_validasi b ON b.traksi = a.nama_unit WHERE a.kelompok='TRAKSI' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tgl BETWEEN '$tgl_awal' AND '$tgl_hi' AND b.status !='hapus' and LEFT(b.keperluan, 10) = 'ANGKUT TBS'");

                $count_tgl = mysqli_fetch_assoc($db_tgl);
                $total_tgl = $count_tgl['total_tgl'];

                if ($db_unit->num_rows > 0) {
                  $rg = order_unit_traksi('BGA', $db_unit);
                }

                $data = [];
                foreach ($rg as $key => $tp) {
                  $data[$key] = ['nama_region' => $tp['nama_region']];
                  $region = $tp['nama_region'];
                  // // HI
                  $populasi_hi = get_count_traksi($get_populasi, $region);
                  $operasi_hi = get_count_traksi($get_operasi, $region);
                  $actual_km_hi = get_hi_traksi('total_hm', $get_actual_km, $region);
                  $budget_km_hi = $operasi_hi * 90;
                  $budget_ton_hi = kali_bagi_1000($operasi_hi, 20000);
                  $ach_km_hi = ach($actual_km_hi, $budget_km_hi);
                  $actual_ton = get_hi_traksi('output', $get_actual_ton, $region);
                  $actual_ton_hi = bagi_1000($actual_ton);
                  $ach_ton_hi = ach($actual_ton_hi, $budget_ton_hi);

                  // // SDHI

                  if ($type == 'actual') {
                    $operasi_sdhi = get_count_traksi_sdhi($get_operasi_sdhi, $region);
                    $actual_km_sdhi = get_hi_traksi('total_hm', $get_actual_km_sdhi, $region);
                    $actual_ton = get_hi_traksi('output', $get_actual_ton_sdhi, $region);
                  } else {
                    $operasi = get_count_traksi_sdhi($get_operasi_sdhi, $region);
                    $operasi_sdhi = pembagian($operasi, $total_tgl);
                    $actual_km = get_hi_traksi('total_hm', $get_actual_km_sdhi, $region);
                    $actual_km_sdhi = pembagian($actual_km, $total_tgl);
                    $actual_sdhi_ton = get_hi_traksi('output', $get_actual_ton_sdhi, $region);
                    $actual_ton = pembagian($actual_sdhi_ton, $total_tgl);
                  }

                  $budget_km_sdhi = $operasi_sdhi * 90;
                  $ach_km_sdhi = ach($actual_km_sdhi, $budget_km_sdhi);
                  $budget_ton_sdhi = kali_bagi_1000($operasi_sdhi, 20000);

                  $actual_ton_sdhi = bagi_1000($actual_ton);
                  $ach_ton_sdhi = ach($actual_ton_sdhi, $budget_ton_sdhi);

                  $data[$key] += [
                    'populasi_hi' => number_format($populasi_hi, 0, ',', '.'),
                    'operasi_hi' => number_format($operasi_hi, 0, ',', '.'),
                    'budget_km_hi' => number_format($budget_km_hi, 0, ',', '.'),
                    'actual_km_hi' => number_format($actual_km_hi, 0, ',', '.'),
                    'ach_km_hi' => number_format($ach_km_hi, 1, ',', '.'),
                    'budget_ton_hi' => number_format($budget_ton_hi, 0, ',', '.'),
                    'actual_ton_hi' => number_format($actual_ton_hi, 0, ',', '.'),
                    'ach_ton_hi' => number_format($ach_ton_hi, 1, ',', '.'),
                    'operasi_sdhi' => number_format($operasi_sdhi, 0, ',', '.'),
                    'budget_km_sdhi' => number_format($budget_km_sdhi, 0, ',', '.'),
                    'actual_km_sdhi' => number_format($actual_km_sdhi, 0, ',', '.'),
                    'ach_km_sdhi' => number_format($ach_km_sdhi, 1, ',', '.'),
                    'budget_ton_sdhi' => number_format($budget_ton_sdhi, 0, ',', '.'),
                    'actual_ton_sdhi' => number_format($actual_ton_sdhi, 0, ',', '.'),
                    'ach_ton_sdhi' => number_format($ach_ton_sdhi, 1, ',', '.'),
                  ];
                }

                foreach ($data as $key => $row) {
                  $nama_region = $row['nama_region'];
                  $style = strukturColorTraksi($key, $nama_region);

                  $bg = $style['bg'];
                  $bold = $style['bold'];

                ?>
                  <tr style="border: 1px solid black;font-weight:<?= $bold ?>;background-color:<?= $bg ?>">
                    <td class="td" style="position:sticky; left: 0; z-index: 2; vertical-align:middle;text-align:center;background-color:<?= $bg ?>"><?= uk($nama_region); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bg ?>"><?= $row['populasi_hi'] == 0 ? '' : $row['populasi_hi']; ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['operasi_hi'] == 0 ? '' : $row['operasi_hi']; ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['budget_km_hi'] == 0 ? '' : $row['budget_km_hi']; ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['actual_km_hi'] == 0 ? '' : $row['actual_km_hi']; ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bg ? $bg : '#FFC' ?>;font-weight:bold"><?= $row['ach_km_hi'] == '0,0' ? '' : $row['ach_km_hi']; ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['budget_ton_hi'] == 0 ? '' : $row['budget_ton_hi']; ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['actual_ton_hi'] == 0 ? '' : $row['actual_ton_hi']; ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bg ? $bg : '#FFC' ?>;font-weight:bold"><?= $row['ach_ton_hi'] == '0,0' ? '' : $row['ach_ton_hi']; ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['operasi_sdhi'] == 0 ? '' : $row['operasi_sdhi']; ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['budget_km_sdhi'] == 0 ? '' : $row['budget_km_sdhi']; ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['actual_km_sdhi'] == 0 ? '' : $row['actual_km_sdhi']; ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bg ? $bg : '#FFC' ?>;font-weight:bold"><?= $row['ach_km_sdhi'] == '0,0' ? '' : $row['ach_km_sdhi']; ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['budget_ton_sdhi'] == 0 ? '' : $row['budget_ton_sdhi']; ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['actual_ton_sdhi'] == 0 ? '' : $row['actual_ton_sdhi']; ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bg ? $bg : '#FFC' ?>;font-weight:bold"><?= $row['ach_ton_sdhi'] == '0,0' ? '' : $row['ach_ton_sdhi']; ?></td>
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
      //responsive: true,
      //paging: false,        
      bSort: false,
      fixedColumns: true,
      fixedColumns: {
        left: 2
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