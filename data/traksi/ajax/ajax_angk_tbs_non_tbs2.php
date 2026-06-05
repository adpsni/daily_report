<?php
include '../../conn.php';
include '../../fungsi.php';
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

$w0 = substr($pi, 0, 2);
$xb0 = substr($pi, 3, 2);
$thn1 = substr($pi, 6, 4);
if (substr($w0, 0, 1) == 0) {
  $ptg1 = 'tgl' . substr($w0, 1);
} else {
  $ptg1 = 'tgl' . $w0;
}
if (substr($xb0, 0, 1) == 0) {
  $bln1 = substr($xb0, 1);
} else {
  $bln1 = $xb0;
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
            <h4 style="font-weight: bold;text-align:center;">LAPORAN PROPORSI ANGKUTAN TBS DAN NON TBS2</h4>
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
                  <th style="vertical-align:middle;text-align:center" colspan="3">Jumlah Unit</th>
                  <th style="vertical-align:middle;text-align:center" colspan="4">Angkutan (Ton)</th>

                  <th style="vertical-align:middle;text-align:center" colspan="3">Jumlah Unit</th>
                  <th style="vertical-align:middle;text-align:center" colspan="4">Angkutan (Ton)</th>

                <tr class="text-white" style="border: 1px solid black">
                  <th style="vertical-align:middle;text-align:center">Operasi</th>
                  <th style="vertical-align:middle;text-align:center">TBS</th>
                  <th style="vertical-align:middle;text-align:center">Non TBS</th>
                  <th style="vertical-align:middle;text-align:center">Total</th>
                  <th style="vertical-align:middle;text-align:center">TBS</th>
                  <th style="vertical-align:middle;text-align:center">Non TBS</th>
                  <th style="vertical-align:middle;text-align:center">% TBS</th>

                  <th style="vertical-align:middle;text-align:center">Operasi</th>
                  <th style="vertical-align:middle;text-align:center">TBS</th>
                  <th style="vertical-align:middle;text-align:center">Non TBS</th>
                  <th style="vertical-align:middle;text-align:center">Total</th>
                  <th style="vertical-align:middle;text-align:center">TBS</th>
                  <th style="vertical-align:middle;text-align:center">Non TBS</th>
                  <th style="vertical-align:middle;text-align:center">% TBS</th>
                </tr>

              </thead>
              <tbody>
                <?php
                $tgl_awal = date("Y-m-01", strtotime($pi));
                $tgl_hi = date("Y-m-d", strtotime($pi));

                $conn_carlog = mysqli_connect('localhost', 'root', '', 'doc_carlog');
                $rg = mysqli_query($conn, "SELECT DISTINCT traksi, nama_region FROM db_region where rank='LOK' or rank='AREA' GROUP BY traksi order by bg ");
                $db_tgl = mysqli_query($conn, "SELECT * FROM db_tgl where tahun='$thn1' and periode='$bln1' and operasi_unit='KERJA' ");

                $get_populasi = mysqli_query($conn_carlog, "SELECT * FROM db_io where kelompok='Dump Truck'");

                $get_tbs_unit = mysqli_query($conn_carlog, "SELECT DISTINCT no_io, traksi FROM db_carlog_posting where tgl='$tgl_hi' and status='Validasi' and kode='DT' and keperluan in('ANGKUT TBS BIN','ANGKUT TBS NON BIN') GROUP BY no_io");
                $get_tbs_ton = mysqli_query($conn_carlog, "SELECT * FROM db_carlog_posting where tgl='$tgl_hi' and status='Validasi' and keperluan in('ANGKUT TBS BIN','ANGKUT TBS NON BIN') and kode='DT'");

                $get_nontbs_unit = mysqli_query($conn_carlog, "SELECT * FROM db_carlog_posting where tgl='$tgl_hi' and status='Validasi' and keperluan not in('ANGKUT TBS BIN','ANGKUT TBS NON BIN') and kode='DT' GROUP BY no_io");
                $get_nontbs_ton = mysqli_query($conn_carlog, "SELECT * FROM db_carlog_posting where tgl='$tgl_hi' and status='Validasi' and keperluan not in('ANGKUT TBS BIN','ANGKUT TBS NON BIN') and kode='DT'");

                $get_operasi = mysqli_query($conn_carlog, "SELECT * FROM db_carlog_posting where tgl='$tgl_hi' and status='Validasi' and kode='DT' GROUP BY no_io");

                $get_tbs_unit_sdhi = mysqli_query($conn_carlog, "SELECT * FROM db_carlog_posting where tgl BETWEEN '$tgl_awal' AND '$tgl_hi' and status='Validasi' and keperluan in('ANGKUT TBS BIN','ANGKUT TBS NON BIN') and kode='DT' GROUP BY no_io");
                $get_nontbs_unit_sdhi = mysqli_query($conn_carlog, "SELECT * FROM db_carlog_posting where tgl BETWEEN '$tgl_awal' AND '$tgl_hi' and status='Validasi' and keperluan not in('ANGKUT TBS BIN','ANGKUT TBS NON BIN') and kode='DT' GROUP BY no_io");

                $get_tbs_ton_sdhi = mysqli_query($conn_carlog, "SELECT * FROM db_carlog_posting where tgl BETWEEN '$tgl_awal' AND '$tgl_hi' and status='Validasi' and keperluan in('ANGKUT TBS BIN','ANGKUT TBS NON BIN') and kode='DT'");
                $get_nontbs_ton_sdhi = mysqli_query($conn_carlog, "SELECT * FROM db_carlog_posting where tgl BETWEEN '$tgl_awal' AND '$tgl_hi' and status='Validasi' and keperluan not in('ANGKUT TBS BIN','ANGKUT TBS NON BIN') and kode='DT'");

                $get_operasi_sdhi = mysqli_query($conn_carlog, "SELECT * FROM db_carlog_posting where tgl BETWEEN '$tgl_awal' AND '$tgl_hi' and status='Validasi' and kode='DT' GROUP BY no_io");
                $count_tgl = mysqli_num_rows($db_tgl);

                $data = [];
                foreach ($rg as $key => $tp) {
                  if ($tp['traksi'] == '') {
                    $data[$key] = ['nama_region' => 'BGA'];
                    $region = 'BGA';
                    $unit = $tp['nama_region'];
                  } else {
                    $data[$key] = ['nama_region' => $tp['traksi']];
                    $region = $tp['traksi'];
                    $unit = $tp['nama_region'];
                  }

                  // HI
                  $populasi = get_count_traksi($get_populasi, $region);
                  $tbs_unit_hi = get_count_traksi($get_tbs_unit, $region);
                  $non_tbs_unit_hi = get_count_traksi($get_nontbs_unit, $region);
                  $operasi_hi = get_count_traksi($get_operasi, $region);

                  $tbs_ton = get_hi_traksi('output', $get_tbs_ton, $region);
                  $non_tbs_ton = get_hi_traksi('konversi', $get_nontbs_ton, $region);
                  $tbs_ton_hi = bagi_1000($tbs_ton);
                  $non_tbs_ton_hi = bagi_1000($non_tbs_ton);
                  $total_hi = $tbs_ton_hi + $non_tbs_ton_hi;
                  $persen_tbs_hi = ach($tbs_ton_hi, $total_hi);


                  // SDHI

                  $tbs_unit_sdhi = get_count_traksi($get_tbs_unit_sdhi, $region);
                  $non_tbs_unit_sdhi = get_count_traksi($get_nontbs_unit_sdhi, $region);

                  $operasi_sdhi = get_count_traksi($get_operasi_sdhi, $region);

                  $tbs_ton = get_hi_traksi('output', $get_tbs_ton_sdhi, $region);
                  $non_tbs_ton = get_hi_traksi('konversi', $get_nontbs_ton_sdhi, $region);

                  $tbs_ton_sdhi = bagi_1000($tbs_ton);
                  $non_tbs_ton_sdhi = bagi_1000($non_tbs_ton);
                  $total_sdhi = $tbs_ton_sdhi + $non_tbs_ton_sdhi;

                  $persen_tbs_sdhi = ach($tbs_ton_sdhi, $total_sdhi);

                  $data[$key] += [
                    'populasi' => $populasi,
                    'operasi_hi' => $operasi_hi,
                    'tbs_unit_hi' => $tbs_unit_hi,
                    'non_tbs_unit_hi' => $non_tbs_unit_hi,
                    'total_hi' => $total_hi,
                    'tbs_ton_hi' => $tbs_ton_hi,
                    'non_tbs_ton_hi' => $non_tbs_ton_hi,
                    'persen_tbs_hi' => $persen_tbs_hi,
                    'operasi_sdhi' => $operasi_sdhi,
                    'tbs_unit_sdhi' => $tbs_unit_sdhi,
                    'non_tbs_unit_sdhi' => $non_tbs_unit_sdhi,
                    'total_sdhi' => $total_sdhi,
                    'tbs_ton_sdhi' => $tbs_ton_sdhi,
                    'non_tbs_ton_sdhi' => $non_tbs_ton_sdhi,
                    'persen_tbs_sdhi' => $persen_tbs_sdhi,
                  ];
                }

                foreach ($data as $key => $row) {
                  if ($key == 0) {
                    $bg = '#CFF';
                    $bold = 'bold';
                  } elseif ($key == 1 || $key == 4 || $key == 5 || $key == 6 || $key == 7) {
                    $bg = '#ffff4a';
                    $bold = '';
                  } else  if ($key == 2 || $key == 8 || $key == 9 || $key == 10 || $key == 11) {
                    $bg = '#e3e3e1';
                    $bold = '';
                  } else  if ($key == 3 || $key == 12 || $key == 13 || $key == 14 || $key == 15) {
                    $bg = '#79ff4d';
                    $bold = '';
                  } else {
                    $bg = '';
                    $bold = '';
                  }
                ?>
                  <tr style="border: 1px solid black;font-weight:<?= $bold ?>">
                    <td class="td" style="position:sticky; left: 0; z-index: 2; vertical-align:middle;text-align:center;background-color:<?= $bg ?>"><?= uk($row['nama_region']); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['populasi'] == 0 ? '' : number_format($row['populasi'], 0, ',', '.'); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['operasi_hi'] == 0 ? '' : number_format($row['operasi_hi'], 0, ',', '.'); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['tbs_unit_hi'] == 0 ? '' : number_format($row['tbs_unit_hi'], 0, ',', '.'); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['non_tbs_unit_hi'] == 0 ? '' : number_format($row['non_tbs_unit_hi'], 0, ',', '.'); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['total_hi'] == 0 ? '' : number_format($row['total_hi'], 0, ',', '.'); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['tbs_ton_hi'] == 0 ? '' : number_format($row['tbs_ton_hi'], 0, ',', '.'); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['non_tbs_ton_hi'] == 0 ? '' : number_format($row['non_tbs_ton_hi'], 0, ',', '.'); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:#FFC;font-weight:bold""><?= $row['persen_tbs_hi'] == '0.00' ? '' : number_format($row['persen_tbs_hi'], 2, ',', '.'); ?></td>
                    <td class=" td" style="vertical-align:middle;text-align:right;"><?= $row['operasi_sdhi'] == 0 ? '' : number_format($row['operasi_sdhi'], 0, ',', '.'); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['tbs_unit_sdhi'] == 0 ? '' : number_format($row['tbs_unit_sdhi'], 0, ',', '.'); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['non_tbs_unit_sdhi'] == 0 ? '' : number_format($row['non_tbs_unit_sdhi'], 0, ',', '.'); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['total_sdhi'] == 0 ? '' : number_format($row['total_sdhi'], 0, ',', '.'); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['tbs_ton_sdhi'] == 0 ? '' : number_format($row['tbs_ton_sdhi'], 0, ',', '.'); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;"><?= $row['non_tbs_ton_sdhi'] == 0 ? '' : number_format($row['non_tbs_ton_sdhi'], 0, ',', '.'); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:#FFC;font-weight:bold""><?= $row['persen_tbs_sdhi'] == '0.00' ? '' : number_format($row['persen_tbs_sdhi'], 2, ',', '.'); ?></td>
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
      " aLengthMenu": [
                      [10, 25, 50, 100, -1],
                      [10, 25, 50, 100, "All" ]
                      ], "iDisplayLength" : 50,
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
                      //=================================================var table=$('.content-table').DataTable({
                      scrollY: '70vh' ,
                      scrollCollapse: true,
                      scrollX: true,
                      bSort: false,
                      // autoWidth: false,

                      columnDefs: [{
                      targets: [0, 1],
                      width: '100px'
                      }, ],
                      initComplete: function() {
                      this.api().columns().every(function() {
                      var that=this;
                      $('input', this.footer()).on('keyup change clear', function() {
                      if (that.search() !==this.value) {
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
                      var column=table.column($(this).attr('data-column'));
                      column.visible(!column.visible());
                      });
                      });
                      </script>