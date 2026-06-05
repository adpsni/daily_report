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
if (isset($_GET['status']) == '') {
  $status = 'Aktual';
} else {
  $status = $_GET['status'];
}

if (isset($_GET['jenis_unit']) && $_GET['jenis_unit'] === 'ALL') {
  $jenis_unit_condition = "AND b.jenis_kendaraan >''";
} else {
  $jenis_unit = str_replace('_', ' ', $_GET['jenis_unit']);
  $jenis_unit_condition = "AND b.jenis_kendaraan='$jenis_unit'";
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

$bg_bln = get_bg_bln($bln1, 5);
$bg1 = $bg_bln['bg1'] ? $bg_bln['bg1'] : '';
$bg2 = $bg_bln['bg2'] ? $bg_bln['bg2'] : '';
$bg3 = $bg_bln['bg3'] ? $bg_bln['bg3'] : '';
$bg4 = $bg_bln['bg4'] ? $bg_bln['bg4'] : '';
$bg5 = $bg_bln['bg5'] ? $bg_bln['bg5'] : '';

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
<?php $bb = array('JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGT', 'SEP', 'OKT', 'NOV', 'DES'); ?>
<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="table-responsive">
            <h4 style="font-weight: bold;text-align:center;">LAPORAN DATA UPLOAD HARIAN</h4>
            <table id="<?php if (isset($_GET['c']) == 1) {
                          echo 'no';
                        } else {
                          echo 'example';
                        } ?>" class="table-hover table-bordered" width="100%">
              <thead class="bg-primary">
                <tr class="text-white" style="border: 1px solid black">
                  <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Jenis Kendaraan</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Ket</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Satuan</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Status</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Jenis Aktivitas</th>
                  <!-- <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Jumlah</th> -->
                  <th style="vertical-align:middle;text-align:center" colspan="<?= $w0 ?>">Historis Per Tanggal Bulan ini</th>

                <tr class="text-white" style="border: 1px solid black">
                  <?php

                  for ($ms = 1; $ms <= $w0; $ms++) {
                    $hari = $thn1 . '-' . $bln1 . '-' . $ms;
                    $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");
                    while ($fr = mysqli_fetch_array($fr0)) {
                      $ml = $fr['ket'];
                    }
                    if ($ml == 'M' or $ml == 'L') {
                      $tm = '#F00';
                      $tm2 = '#FFF';
                    } else {
                      $tm = '#FFF';
                      $tm2 = '#FFF';
                    }
                    echo '<th class="bg-primary" style="vertical-align:middle;color:' . $tm . ';background:' . $tm2 . ';text-align:center">' . hari($hari) . '<br><strong>' . $ms . '</strong></th>';
                  } ?>
                </tr>

              </thead>
              <tbody>
                <?php
                $tahun_sekarang = date('Y');
                $field = field('Traksi');
                $field_traksi_harian = $field['traksi_harian'];
                $field_alat_berat = $field['alat_berat'];
                $data_region = get_traksi($pu, 'order');
                $rg = $data_region['data_region'];
                $where_traksi = $data_region['where'];
                $data_harian = mysqli_query($conn, "SELECT $field_traksi_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_traksi_harian b ON b.traksi = a.nama_unit WHERE a.kelompok='Traksi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' $jenis_unit_condition and b.status ='$status' AND $where_traksi");
                $data_kendaraan = [];
                $validate = [];
                foreach ($data_harian as $k => $val) {
                  $combination = $val['jenis_aktivitas'] . '-' . $val['jenis_kendaraan'];
                  if (!in_array($combination, $validate)) {
                    $data_kendaraan[$k] = [
                      'kendaraan' => $val['jenis_kendaraan'],
                      'ket' => $val['ket'],
                      'satuan' => $val['satuan'],
                      'status' => $val['status'],
                      'jenis_aktivitas' => $val['jenis_aktivitas'],
                      'data_tanggal' => []
                    ];
                    $validate[] = $combination;
                  }
                }

                $data = [];
                foreach ($data_kendaraan as $key => $row) {
                  $sum = 0;
                  foreach ($data_harian as $k => $val) {
                    if ($row['kendaraan'] == $val['jenis_kendaraan'] && $row['jenis_aktivitas'] == $val['jenis_aktivitas']) {
                      $data[$key] = [
                        'kendaraan' => $row['kendaraan'],
                        'ket' => $val['ket'],
                        'satuan' => $val['satuan'],
                        'status' => $val['status'],
                        'jenis_aktivitas' => $val['jenis_aktivitas'],
                        'data_tanggal' => []
                      ];
                      for ($ms = 1; $ms <= $w0; $ms++) {
                        $tgl = 'tgl' . $ms;
                        if (isset($val[$tgl])) {
                          $sum += (int)$val[$tgl];
                          $data[$key]['data_tanggal'][] = ['tgl' => $sum];
                        }
                      }
                    }
                  }
                }
                uasort($data, function ($a, $b) {
                  return strcmp($a['kendaraan'], $b['kendaraan']);
                });
                foreach ($data as $row) {
                ?>
                  <tr style="border: 1px solid black;">
                    <td class="td" nowrap style="position:sticky; left: 0; z-index: 99; vertical-align:middle;text-align:left;"><?= uk($row['kendaraan']); ?></td>
                    <td style="vertical-align:middle;text-align:right;"><?= $row['ket'] ?></td>
                    <td style="vertical-align:middle;text-align:right;"><?= $row['satuan'] ?></td>
                    <td style="vertical-align:middle;text-align:right;"><?= $row['status'] ?></td>
                    <td nowrap style="vertical-align:middle;text-align:right;"><?= $row['jenis_aktivitas'] ?></td>
                    <!-- <td style="vertical-align:middle;text-align:right;"><?= $row['count'] ?></td> -->
                    <?php
                    foreach ($row['data_tanggal'] as $val) {
                    ?>
                      <td style="vertical-align:middle;text-align:right;"><?= $val['tgl'] ? $val['tgl'] : '' ?></td>
                    <?php
                    }
                    ?>
                  </tr>
                <?php

                }
                ?>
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