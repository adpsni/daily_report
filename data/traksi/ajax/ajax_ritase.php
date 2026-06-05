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
            <h4 style="font-weight: bold;text-align:center;">LAPORAN ANALISA RITASE ANGKUTAN TBS PER ESTATE</h4>
            <table id="<?php if (isset($_GET['c']) == 1) {
                          echo 'no';
                        } else {
                          echo 'example';
                        } ?>" class="table-hover table-bordered" width="100%">
              <thead class="bg-primary">
                <tr class="text-white" style="border: 1px solid black">
                  <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">TRAKSI</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="3">POPULASI</th>
                  <th style="vertical-align:middle;text-align:center" rowspan="2" colspan="3">Standar</th>
                  <th style="vertical-align:middle;text-align:center" colspan="7">Hari ini</th>
                  <th style="vertical-align:middle;text-align:center" colspan="7">sd Hari ini</th>
                <tr class="text-white" style="border: 1px solid black">
                  <th style="vertical-align:middle;text-align:center" colspan="2">Unit Operasi</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">Hasil Kerja</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">Prestasi Kerja</th>

                  <th style="vertical-align:middle;text-align:center" colspan="2">Unit Operasi</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">Hasil Kerja</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">Prestasi Kerja</th>
                <tr class="text-white" style="border: 1px solid black">
                  <th style="vertical-align:middle;text-align:center">Ton/Unit/Hari</th>
                  <th style="vertical-align:middle;text-align:center">Ton/Rit</th>
                  <th style="vertical-align:middle;text-align:center">Km/Rit</th>

                  <th style="vertical-align:middle;text-align:center">Total</th>
                  <th style="vertical-align:middle;text-align:center">Angkut TBS</th>
                  <th style="vertical-align:middle;text-align:center">Ton</th>
                  <th style="vertical-align:middle;text-align:center">Rit</th>
                  <th style="vertical-align:middle;text-align:center">Km</th>
                  <th style="vertical-align:middle;text-align:center">Ton/Unit</th>
                  <th style="vertical-align:middle;text-align:center">Km/Rit</th>

                  <th style="vertical-align:middle;text-align:center">Total</th>
                  <th style="vertical-align:middle;text-align:center">Angkut TBS</th>
                  <th style="vertical-align:middle;text-align:center">Ton</th>
                  <th style="vertical-align:middle;text-align:center">Rit</th>
                  <th style="vertical-align:middle;text-align:center">Km</th>
                  <th style="vertical-align:middle;text-align:center">Ton/Unit</th>
                  <th style="vertical-align:middle;text-align:center">Km/Rit</th>
                </tr>

              </thead>
              <tbody>
                <?php
                $tgl_awal = date("Y-m-01", strtotime($pi));
                $tgl_hi = date("Y-m-d", strtotime($pi));
                $conn_mst_kendaraan = mysqli_connect('localhost', 'root', '', 'db_master_kendaraan');
                $conn_carlog = mysqli_connect('localhost', 'root', '', 'doc_carlog');

                $field = field('Traksi');
                $field_master_kendaraan = $field['master_kendaraan'];
                $field_carlog = $field['carlog_validasi'];

                $tahun_sekarang = date('Y');
                $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='TRAKSI' AND status = 'Y' ORDER BY id_provinsi");

                $db_tgl = mysqli_query($conn, "SELECT COUNT(tgl) AS total_tgl FROM db_tgl WHERE tgl<=$w0 AND ket='' AND tahun='$thn1' AND periode ='$bln1'");

                $get_populasi = mysqli_query($conn, "SELECT $field_master_kendaraan FROM master_data.master_unit_usaha a INNER JOIN db_master_kendaraan.tbl_master_kendaraan b ON b.traksi = a.nama_unit WHERE a.kelompok='TRAKSI' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.jenis_unit='Dump Truck'");

                $get_operasi = mysqli_query($conn, "SELECT $field_carlog FROM master_data.master_unit_usaha a INNER JOIN doc_carlog.db_carlog_validasi b ON b.traksi = a.nama_unit WHERE a.kelompok='TRAKSI' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tgl='$tgl_hi' and b.status !='hapus' and b.kode='DT' GROUP BY b.no_io");

                $tbl_standar = mysqli_query($conn, "SELECT a.nama_provinsi as id_lokasi,a.cluster_region, a.class, a.nama_region as id_region,a.kelompok,a.status as status_region, b.tahun,b.traksi,b.id,b.ket,b.satuan,b.nilai FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_standar_traksi b ON b.traksi = a.nama_unit WHERE a.kelompok='TRAKSI' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.id='standar'");

                $get_tbs_unit = mysqli_query($conn, "SELECT a.nama_provinsi AS id_lokasi,a.cluster_region,a.class,a.nama_region AS id_region,a.kelompok,a.status AS status_region,b.no_io,b.traksi FROM  master_data.master_unit_usaha a INNER JOIN doc_carlog.db_carlog_validasi b ON b.traksi = a.nama_unit WHERE a.kelompok = 'TRAKSI' AND a.status = 'Y' AND a.tahun = '$tahun_sekarang' AND b.tgl = '$tgl_hi'AND b.status != 'hapus' AND b.kode = 'DT' AND b.keperluan IN ('ANGKUT TBS BIN', 'ANGKUT TBS NON BIN', 'LANGSIR TBS') GROUP BY a.nama_provinsi, a.cluster_region, a.class, a.nama_region, a.kelompok, a.status, b.no_io, b.traksi");

                $get_tbs_ton = mysqli_query($conn, "SELECT $field_carlog FROM master_data.master_unit_usaha a INNER JOIN doc_carlog.db_carlog_validasi b ON b.traksi = a.nama_unit WHERE a.kelompok='TRAKSI' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tgl='$tgl_hi' and b.status !='hapus' and b.keperluan in('ANGKUT TBS BIN','ANGKUT TBS NON BIN', 'LANGSIR TBS') and b.kode='DT'");

                $get_actual_km = mysqli_query($conn, "SELECT $field_carlog FROM master_data.master_unit_usaha a INNER JOIN doc_carlog.db_carlog_validasi b ON b.traksi = a.nama_unit WHERE a.kelompok='TRAKSI' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tgl='$tgl_hi' and b.status !='hapus' and b.kode='DT'");

                $get_operasi_sdhi = mysqli_query($conn, "SELECT a.nama_provinsi AS id_lokasi,a.cluster_region, a.class,a.nama_region AS id_region,a.kelompok,a.status AS status_region, subquery.traksi,SUM(subquery.total_no_io) AS jumlah FROM master_data.master_unit_usaha a INNER JOIN (SELECT b.traksi, COUNT(DISTINCT b.no_io) AS total_no_io FROM doc_carlog.db_carlog_validasi b INNER JOIN master_data.master_unit_usaha a ON b.traksi = a.nama_unit WHERE a.kelompok = 'TRAKSI' AND a.status = 'Y' AND a.tahun = '$tahun_sekarang' AND b.tgl BETWEEN '$tgl_awal' AND '$tgl_hi' AND b.status != 'hapus' AND b.kode = 'DT' GROUP BY b.traksi, b.tgl) AS subquery ON a.nama_unit LIKE CONCAT(subquery.traksi, '%') GROUP BY a.nama_unit");

                $get_tbs_unit_sdhi = mysqli_query($conn, "SELECT a.nama_provinsi AS id_lokasi,a.cluster_region, a.class,a.nama_region AS id_region,a.kelompok,a.status AS status_region, subquery.traksi,SUM(subquery.total_no_io) AS jumlah FROM master_data.master_unit_usaha a INNER JOIN (SELECT b.traksi, COUNT(DISTINCT b.no_io) AS total_no_io FROM doc_carlog.db_carlog_validasi b INNER JOIN master_data.master_unit_usaha a ON b.traksi = a.nama_unit WHERE a.kelompok = 'TRAKSI' AND a.status = 'Y' AND a.tahun = '$tahun_sekarang' AND b.tgl BETWEEN '$tgl_awal' AND '$tgl_hi' AND b.status != 'hapus' AND b.keperluan in('ANGKUT TBS BIN','ANGKUT TBS NON BIN','LANGSIR TBS') AND b.kode = 'DT' GROUP BY b.traksi, b.tgl) AS subquery ON a.nama_unit LIKE CONCAT(subquery.traksi, '%') GROUP BY a.nama_unit");

                $get_tbs_ton_sdhi = mysqli_query($conn, "SELECT $field_carlog FROM master_data.master_unit_usaha a INNER JOIN doc_carlog.db_carlog_validasi b ON b.traksi = a.nama_unit WHERE a.kelompok='TRAKSI' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tgl BETWEEN '$tgl_awal' AND '$tgl_hi' and b.status !='hapus' and b.keperluan in('ANGKUT TBS BIN','ANGKUT TBS NON BIN','LANGSIR TBS') and b.kode='DT'");

                $get_actual_km_sdhi = mysqli_query($conn, "SELECT $field_carlog FROM master_data.master_unit_usaha a INNER JOIN doc_carlog.db_carlog_validasi b ON b.traksi = a.nama_unit WHERE a.kelompok='TRAKSI' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tgl BETWEEN '$tgl_awal' AND '$tgl_hi' AND b.status !='hapus' AND b.kode='DT'");



                $count_tgl = mysqli_fetch_assoc($db_tgl);
                $total_tgl = $count_tgl['total_tgl'];

                if ($db_unit->num_rows > 0) {
                  $rg = order_unit_traksi('BGA', $db_unit);
                }

                $data = [];
                foreach ($rg as $key => $tp) {
                  $data[$key] = ['nama_region' => $tp['nama_region']];
                  $region = $tp['nama_region'];

                  $populasi = get_count_traksi($get_populasi, $region);
                  $standar_traksi = get_standar_traksi($tbl_standar, $region);

                  // HI
                  $operasi_hi = get_count_traksi($get_operasi, $region);
                  $tbs_unit_hi = get_count_traksi($get_tbs_unit, $region);
                  $tbs_ton = get_hi_traksi('output', $get_tbs_ton, $region);
                  $tbs_ton_hi = bagi_1000($tbs_ton);
                  $rit = get_rit_traksi($get_tbs_ton, $region);
                  $actual_km_hi = get_hi_traksi('total_hm', $get_actual_km, $region);
                  $pres_ton_unit = pembagian($tbs_ton_hi, $populasi);
                  $pres_km_rit = pembagian($actual_km_hi, $rit);

                  // SDHI
                  if ($type == 'actual') {
                    $operasi_sdhi = get_count_traksi_sdhi($get_operasi_sdhi, $region);
                    $tbs_unit_sdhi = get_count_traksi_sdhi($get_tbs_unit_sdhi, $region);
                    $tbs_ton = get_hi_traksi('output', $get_tbs_ton_sdhi, $region);
                    $actual_km_sdhi = get_hi_traksi('total_hm', $get_actual_km_sdhi, $region);
                    $rit_sdhi = get_rit_traksi($get_tbs_ton_sdhi, $region);
                  } else {
                    $operasi = get_count_traksi_sdhi($get_operasi_sdhi, $region);
                    $operasi_sdhi = pembagian($operasi, $total_tgl);
                    $tbs_unit = get_count_traksi_sdhi($get_tbs_unit_sdhi, $region);
                    $tbs_unit_sdhi = pembagian($tbs_unit, $total_tgl);
                    $tbs_sdhi_ton = get_hi_traksi('output', $get_tbs_ton_sdhi, $region);
                    $tbs_ton = pembagian($tbs_sdhi_ton, $total_tgl);
                    $actual_km = get_hi_traksi('total_hm', $get_actual_km_sdhi, $region);
                    $actual_km_sdhi = pembagian($actual_km, $total_tgl);
                    $sdhi_rit = get_rit_traksi($get_tbs_ton_sdhi, $region);
                    $rit_sdhi = pembagian($sdhi_rit, $total_tgl);
                  }
                  $tbs_ton_sdhi = bagi_1000($tbs_ton);
                  $pres_ton_sdhi = pembagian($tbs_ton_sdhi, $populasi);
                  $pres_km_sdhi = pembagian($actual_km_sdhi, $rit_sdhi);


                  $data[$key] += [
                    'populasi' => number_format($populasi, 0, ',', '.'),
                    'ton_unit' => number_format($standar_traksi['ton_unit'], 0, ',', '.'),
                    'ton_rit' => number_format($standar_traksi['ton_rit'], 1, ',', '.'),
                    'km_rit' => number_format($standar_traksi['km_rit'], 1, ',', '.'),
                    'operasi_hi' => number_format($operasi_hi, 0, ',', '.'),
                    'tbs_unit_hi' => number_format($tbs_unit_hi, 0, ',', '.'),
                    'tbs_ton_hi' => number_format($tbs_ton_hi, 0, ',', '.'),
                    'rit' => number_format($rit, 0, ',', '.'),
                    'actual_km_hi' => number_format($actual_km_hi, 0, ',', '.'),
                    'pres_ton_unit' => number_format($pres_ton_unit, 1, ',', '.'),
                    'pres_km_rit' => number_format($pres_km_rit, 1, ',', '.'),
                    'operasi_sdhi' => number_format($operasi_sdhi, 0, ',', '.'),
                    'tbs_unit_sdhi' => number_format($tbs_unit_sdhi, 0, ',', '.'),
                    'tbs_ton_sdhi' => number_format($tbs_ton_sdhi, 0, ',', '.'),
                    'rit_sdhi' => number_format($rit_sdhi, 0, ',', '.'),
                    'actual_km_sdhi' => number_format($actual_km_sdhi, 0, ',', '.'),
                    'pres_ton_sdhi' => number_format($pres_ton_sdhi, 1, ',', '.'),
                    'pres_km_sdhi' => number_format($pres_km_sdhi, 1, ',', '.'),
                  ];
                }

                foreach ($data as $key => $row) {
                  $nama_region = $row['nama_region'];
                  $style = strukturColorTraksi($key, $nama_region);

                  $bg = $style['bg'];
                  $bold = $style['bold'];
                ?>
                  <tr style="border: 1px solid black;font-weight:<?= $bold ?>;background-color:<?= $bg ?>">
                    <td class="td" style="position:sticky; left: 0; z-index: 2; vertical-align:middle;text-align:center;font-weight:<?= $bold ?>;background-color:<?= $bg ?>"><?= uk($nama_region); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;font-weight:<?= $bold ?>;background-color:<?= $bg ?>"><?= $row['populasi'] == 0 ? '' : $row['populasi']; ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['ton_unit'] == 0 ? '' : $row['ton_unit']; ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['ton_rit'] == '0,0' ? '' : $row['ton_rit']; ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['km_rit'] == '0,0' ? '' : $row['km_rit']; ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['operasi_hi'] == 0 ? '' : $row['operasi_hi']; ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['tbs_unit_hi'] == 0 ? '' : $row['tbs_unit_hi']; ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['tbs_ton_hi'] == 0 ? '' : $row['tbs_ton_hi']; ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['rit'] == 0 ? '' : $row['rit']; ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['actual_km_hi'] == 0 ? '' : $row['actual_km_hi']; ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['pres_ton_unit'] == '0,0' ? '' : $row['pres_ton_unit']; ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['pres_km_rit'] == '0,0' ? '' : $row['pres_km_rit']; ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['operasi_sdhi'] == 0 ? '' : $row['operasi_sdhi']; ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['tbs_unit_sdhi'] == 0 ? '' : $row['tbs_unit_sdhi']; ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['tbs_ton_sdhi'] == 0 ? '' : $row['tbs_ton_sdhi']; ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['rit_sdhi'] == 0 ? '' : $row['rit_sdhi']; ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['actual_km_sdhi'] == 0 ? '' : $row['actual_km_sdhi']; ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['pres_ton_sdhi'] == '0,0' ? '' : $row['pres_ton_sdhi']; ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['pres_km_sdhi'] == '0,0' ? '' : $row['pres_km_sdhi']; ?></td>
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