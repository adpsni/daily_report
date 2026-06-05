<?php
include '../../conn.php';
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
  $pl = date("d-m-Y", strtotime("-1 days", $time_sekarang));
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
            <h4 style="font-weight: bold;text-align:center;">LAPORAN PRODUKTIFITAS ALAT BERAT</h4>
            <table id="<?php if (isset($_GET['c']) == 1) {
                          echo 'no';
                        } else {
                          echo 'example';
                        } ?>" class="table-hover table-bordered" width="100%">
              <thead class="bg-primary">
                <tr class="text-white" style="border: 1px solid black">
                  <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">UNIT</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="3">Jumlah <br> Populasi</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">Unit Beroperasi</th>
                  <th style="vertical-align:middle;text-align:center" colspan="6">Penggunaan HM</th>
                  <th style="vertical-align:middle;text-align:center" colspan="6">Output (Mtr/m3)</th>
                <tr class="text-white" style="border: 1px solid black">
                  <th style="vertical-align:middle;text-align:center" rowspan="2">Aktual <br> Hari ini</th>
                  <th style="vertical-align:middle;text-align:center" rowspan="2">Aktual <br> sd Hari ini</th>

                  <th style="vertical-align:middle;text-align:center" colspan="3">Hari Ini</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">sd Hari ini</th>

                  <th style="vertical-align:middle;text-align:center" colspan="3">Hari Ini</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">sd Hari ini</th>
                <tr class="text-white" style="border: 1px solid black">

                  <th style="vertical-align:middle;text-align:center">Budget</th>
                  <th style="vertical-align:middle;text-align:center">Aktual</th>
                  <th style="vertical-align:middle;text-align:center">Ach</th>
                  <th style="vertical-align:middle;text-align:center">Budget</th>
                  <th style="vertical-align:middle;text-align:center">Aktual</th>
                  <th style="vertical-align:middle;text-align:center">Ach</th>

                  <th style="vertical-align:middle;text-align:center">Budget</th>
                  <th style="vertical-align:middle;text-align:center">Aktual</th>
                  <th style="vertical-align:middle;text-align:center">Ach</th>
                  <th style="vertical-align:middle;text-align:center">Budget</th>
                  <th style="vertical-align:middle;text-align:center">Aktual</th>
                  <th style="vertical-align:middle;text-align:center">Ach</th>
                </tr>

              </thead>
              <tbody>
                <?php
                $tgl_awal = date("Y-m-01", strtotime($pi));
                $tgl_hi = date("Y-m-d", strtotime($pi));
                $conn_carlog = mysqli_connect('localhost', 'root', '', 'doc_carlog');
                $conn_mst_kendaraan = mysqli_connect('localhost', 'root', '', 'db_master_kendaraan');
                $tahun_sekarang = date('Y');

                $field = field('Traksi');
                $field_master_kendaraan = $field['master_kendaraan'];
                $field_alat_berat = $field['alat_berat'];

                $data_region = get_traksi($pu, 'order');
                $rg = $data_region['data_region'];
                $where_traksi = $data_region['where'];


                $db_tgl = mysqli_query($conn, "SELECT COUNT(tgl) AS total_tgl FROM db_tgl WHERE tgl<=$w0 AND ket='' AND tahun='$thn1' AND periode ='$bln1'");

                $rg = mysqli_query($conn_carlog, "SELECT * FROM db_kelompok where kelompok='ALAT BERAT' and detail !='0'");

                $get_populasi = mysqli_query($conn, "SELECT $field_master_kendaraan FROM master_data.master_unit_usaha a INNER JOIN db_master_kendaraan.tbl_master_kendaraan b ON b.traksi = a.nama_unit WHERE a.kelompok='TRAKSI' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.jenis_unit in('Bulldozer','Bakchoe Loader','Compactor','Excavator','Forklift','Farm Tractor','Road Grader','Kapal Motor','WAW','Wintor') AND $where_traksi");

                $get_operasi = mysqli_query($conn, "SELECT $field_alat_berat FROM master_data.master_unit_usaha a INNER JOIN doc_carlog.db_carlog_alat_berat_validasi b ON b.traksi = a.nama_unit WHERE a.kelompok='TRAKSI' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tgl='$tgl_hi' and b.status !='hapus' AND $where_traksi GROUP BY b.no_io");

                $get_actual_hi = mysqli_query($conn, "SELECT $field_alat_berat FROM master_data.master_unit_usaha a INNER JOIN doc_carlog.db_carlog_alat_berat_validasi b ON b.traksi = a.nama_unit WHERE a.kelompok='TRAKSI' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tgl='$tgl_hi' and b.status !='hapus' AND $where_traksi");

                $get_actual_sdhi = mysqli_query($conn, "SELECT $field_alat_berat FROM master_data.master_unit_usaha a INNER JOIN doc_carlog.db_carlog_alat_berat_validasi b ON b.traksi = a.nama_unit WHERE a.kelompok='TRAKSI' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tgl BETWEEN '$tgl_awal' AND '$tgl_hi' and b.status !='hapus' AND $where_traksi");

                $get_operasi_sdhi = mysqli_query($conn, "SELECT a.nama_provinsi AS id_lokasi,a.cluster_region, a.class,a.nama_region AS id_region,a.kelompok,a.status AS status_region, subquery.no_io,SUM(subquery.total_no_io) AS jumlah FROM master_data.master_unit_usaha a INNER JOIN (SELECT b.no_io, b.traksi, COUNT(DISTINCT b.no_io) AS total_no_io FROM doc_carlog.db_carlog_alat_berat_validasi b INNER JOIN master_data.master_unit_usaha a ON b.traksi = a.nama_unit WHERE a.kelompok = 'TRAKSI' AND a.status = 'Y' AND a.tahun = '$tahun_sekarang' AND b.tgl BETWEEN '$tgl_awal' AND '$tgl_hi' AND b.status != 'hapus' GROUP BY b.no_io, b.tgl) AS subquery ON a.nama_unit LIKE CONCAT(subquery.traksi, '%') GROUP BY subquery.no_io");

                $count_tgl = mysqli_fetch_assoc($db_tgl);
                $total_tgl = $count_tgl['total_tgl'];


                $rg2[] = ['unit' => 'ALL UNIT'];
                foreach ($rg as $key => $tp) {
                  array_push($rg2, ['unit' => $tp['detail'], 'kode' => $tp['kode']]);
                }
                $data = [];
                foreach ($rg2 as $key => $row) {
                  $unit = $row['unit'];
                  $kode = $row['kode'];
                  $populasi = get_populasi_alat_berat($get_populasi, $unit);

                  // HI
                  $operasi_hi = get_count_alat_berat($get_operasi, $kode, $unit);
                  // HM
                  $actual_hm_hi = get_hi_alat_berat('total_hm', $get_actual_hi, $kode, $unit);
                  $budget_hm_hi = 0;
                  $ach_hm_hi = ach($actual_hm_hi, $budget_hm_hi);

                  // OUTPUT
                  $actual_output_hi = get_hi_alat_berat('output', $get_actual_hi, $kode, $unit);
                  $budget_output_hi = 0;
                  $ach_output_hi = ach($actual_output_hi, $budget_output_hi);

                  // SDHI
                  if ($type == 'actual') {
                    $operasi_sdhi = get_count_alat_berat_sdhi($get_operasi_sdhi, $kode, $unit);
                    // HM
                    $actual_hm_sdhi = get_hi_alat_berat('total_hm', $get_actual_sdhi, $kode, $unit);
                    $budget_hm_sdhi = 0;
                    $ach_hm_sdhi = ach($actual_hm_sdhi, $budget_hm_sdhi);

                    // OUTPUT
                    $actual_output_sdhi = get_hi_alat_berat('output', $get_actual_sdhi, $kode, $unit);
                    $budget_output_sdhi = 0;
                    $ach_output_sdhi = ach($actual_output_sdhi, $budget_output_sdhi);
                  } else {
                    $operasi = get_count_alat_berat_sdhi($get_operasi_sdhi, $kode, $unit);
                    $operasi_sdhi = pembagian($operasi, $total_tgl);
                    // HM
                    $actual_hm =  get_hi_alat_berat('total_hm', $get_actual_sdhi, $kode, $unit);
                    $actual_hm_sdhi = pembagian($actual_hm, $total_tgl);
                    $budget_hm_sdhi = 0;
                    $ach_hm_sdhi = ach($actual_hm_sdhi, $budget_hm_sdhi);

                    // OUTPUT
                    $actual_output =  get_hi_alat_berat('output', $get_actual_sdhi, $kode, $unit);
                    $actual_output_sdhi = pembagian($actual_output, $total_tgl);
                    $budget_output_sdhi = 0;
                    $ach_output_sdhi = ach($actual_output_sdhi, $budget_output_sdhi);
                  }
                  $data[$key] = [
                    'unit' =>  $row['unit'],
                    'populasi' => number_format($populasi, 0, ',', '.'),
                    'operasi_hi' => number_format($operasi_hi, 0, ',', '.'),
                    'operasi_sdhi' => number_format($operasi_sdhi, 0, ',', '.'),

                    'actual_hm_hi' => number_format($actual_hm_hi, 0, ',', '.'),
                    'budget_hm_hi' => number_format($budget_hm_hi, 0, ',', '.'),
                    'ach_hm_hi' => number_format($ach_hm_hi, 0, ',', '.'),
                    'actual_hm_sdhi' => number_format($actual_hm_sdhi, 0, ',', '.'),
                    'budget_hm_sdhi' => number_format($budget_hm_sdhi, 0, ',', '.'),
                    'ach_hm_sdhi' => number_format($ach_hm_sdhi, 0, ',', '.'),

                    'actual_output_hi' => number_format($actual_output_hi, 0, ',', '.'),
                    'budget_output_hi' => number_format($budget_output_hi, 0, ',', '.'),
                    'ach_output_hi' => number_format($ach_output_hi, 0, ',', '.'),
                    'operasi_sdhi' => number_format($operasi_sdhi, 0, ',', '.'),
                    'actual_output_sdhi' => number_format($actual_output_sdhi, 0, ',', '.'),
                    'budget_output_sdhi' => number_format($budget_output_sdhi, 0, ',', '.'),
                    'ach_output_sdhi' => number_format($ach_output_sdhi, 0, ',', '.'),
                  ];
                }
                foreach ($data as $key => $row) {
                  if ($key == 0) {
                    $bg = '#99fff5';
                    $bold = 'bold';
                  } else {
                    $bold = '';
                    $bg = '';
                  }
                ?>
                  <tr style="border: 1px solid black;font-weight:<?= $bold ?>;background-color:<?= $bg ?>">
                    <td class="td" style="position:sticky; left: 0; z-index: 99; vertical-align:middle;text-align:left;background-color:<?= $bg ?>"><?= uk($row['unit']); ?></td>
                    <td style="vertical-align:middle;text-align:right;background-color:<?= $bg ?>"><?= $row['populasi'] == 0 ? '' : $row['populasi'] ?></td>
                    <td style="vertical-align:middle;text-align:right;"><?= $row['operasi_hi'] == 0 ? '' : $row['operasi_hi'] ?></td>
                    <td style="vertical-align:middle;text-align:right;"><?= $row['operasi_sdhi'] == 0 ? '' : $row['operasi_sdhi'] ?></td>
                    <td style="vertical-align:middle;text-align:right;"><?= $row['budget_hm_hi'] == 0 ? '' : $row['budget_hm_hi'] ?></td>
                    <td style="vertical-align:middle;text-align:right;"><?= $row['actual_hm_hi'] == 0 ? '' : $row['actual_hm_hi'] ?></td>
                    <td style="vertical-align:middle;text-align:right;background-color:<?= $bg ? $bg : '#FFC' ?>;font-weight:bold"><?= $row['ach_hm_hi'] == 0 ? '' : $row['ach_hm_hi'] ?></td>
                    <td style="vertical-align:middle;text-align:right;"><?= $row['budget_hm_sdhi'] == 0 ? '' : $row['budget_hm_sdhi'] ?></td>
                    <td style="vertical-align:middle;text-align:right;"><?= $row['actual_hm_sdhi'] == 0 ? '' : $row['actual_hm_sdhi'] ?></td>
                    <td style="vertical-align:middle;text-align:right;background-color:<?= $bg ? $bg : '#FFC' ?>;font-weight:bold"><?= $row['ach_hm_sdhi'] == 0 ? '' : $row['ach_hm_sdhi'] ?></td>

                    <td style="vertical-align:middle;text-align:right;"><?= $row['budget_output_hi'] == 0 ? '' : $row['budget_output_hi'] ?></td>
                    <td style="vertical-align:middle;text-align:right;"><?= $row['actual_output_hi'] == 0 ? '' : $row['actual_output_hi'] ?></td>
                    <td style="vertical-align:middle;text-align:right;background-color:<?= $bg ? $bg : '#FFC' ?>;font-weight:bold"><?= $row['ach_output_hi'] == 0 ? '' : $row['ach_output_hi'] ?></td>
                    <td style="vertical-align:middle;text-align:right;"><?= $row['budget_output_sdhi'] == 0 ? '' : $row['budget_output_sdhi'] ?></td>
                    <td style="vertical-align:middle;text-align:right;"><?= $row['actual_output_sdhi'] == 0 ? '' : $row['actual_output_sdhi'] ?></td>
                    <td style="vertical-align:middle;text-align:right;background-color:<?= $bg ? $bg : '#FFC' ?>;font-weight:bold"><?= $row['ach_output_sdhi'] == 0 ? '' : $row['ach_output_sdhi'] ?></td>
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