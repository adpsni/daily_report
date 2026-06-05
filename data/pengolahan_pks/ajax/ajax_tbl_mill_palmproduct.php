<?php
include '../../conn.php';
include '../../fungsi_new.php';
include '../../function/get_lhpp.php';
$time_sekarang = time();
if ($user_name == 'Administrator' or $user_name == 'Admin') {
  $balik = 'BGA';
} elseif (substr($user_name, 0, 3) == 'REG' or substr($user_name, 0, 3) == 'Are' or substr($user_name, 0, 3) == 'KAL' or substr($user_name, 0, 3) == 'RIA') {
  $balik = $user_name;
} else {
  $balik = '';
}
if (!isset($_GET['pu']) || $_GET['pu'] == '') {
  $pu = $balik;
} else {
  $pu = $_GET['pu'];
}
$pu0 = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE (nama_provinsi='$pu' or class='$pu' or nama_region='$pu' or nama_unit='$pu') AND kelompok='Mill'");
if (mysqli_num_rows($pu0) == 0) {
  $pu = 'BGA';
} else {
  $pu = $pu;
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

$sbl = sdbl($bln1);
$tsdhi = sdhi($w0);
?>

<section>
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="table-responsive">
            <!--<table id="example" class="table table-hover table-bordered" width="100%"> -->
            <table id="<?php if (isset($_GET['c']) == 1) {
                          echo 'no';
                        } else {
                          echo 'example';
                        } ?>" class="table-hover table-bordered" width="100%">
              <thead class="bg-primary">
                <tr class="text-white bg-primary" style="border: 1px solid black">
                  <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">UNIT</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="3">TPH</th>
                  <th style="vertical-align:middle;text-align:center" colspan="5">CPO (Ton)</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">PERFORM (%)</th>
                  <th style="vertical-align:middle;text-align:center" colspan="5">KERNEL (TON)</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">PERFORM (%)</th>
                <tr class="text-white" style="border: 1px solid black">
                  <th style="vertical-align:middle;text-align:center" rowspan="2">Akt<br><?php echo $thn2 ?><br>sdBi</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">AKT <?php echo $thn1 ?></th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">BGT <?php echo $thn1 ?></th>
                  <th style="vertical-align:middle;text-align:center" rowspan="2">GRW<br>sdBi</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">ACH</th>
                  <th style="vertical-align:middle;text-align:center" rowspan="2">Akt<br><?php echo $thn2 ?><br>sdBi</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">AKT <?php echo $thn1 ?></th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">BGT <?php echo $thn1 ?></th>
                  <th style="vertical-align:middle;text-align:center" rowspan="2">GRW<br>sdBi</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">ACH</th>
                <tr class="text-white" style="border: 1px solid black">
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                </tr>
              </thead>
              <tbody>
                <?php $no = 0;
                $tahun_sekarang = date('Y');
                $data_reg = get_mill($pu);
                $rg = $data_reg['data_region'];
                $where = $data_reg['where'];

                $field = field('Mill');
                $field_harian = $field['hari'];
                $field_bulanan = $field['bulan'];
                $field_mill_bgt = $field['field_mill_bgt'];

                $vpt1 = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Budget' AND b.id_detail='TPHT' AND $where");

                $tbl_cpok1 = get_lhpp_actual('CPOK', $thn1, $xb0, $w0);
                $tbl_cpok2 = get_lhpp_actual('CPOK', $thn2, $xb0, $w0);
                $tbl_budget_cpok = get_lhpp_budget2('CPOK', $thn1, $xb0, $w0);

                $tbl_kernel1 = get_lhpp_actual('KRNL', $thn1, $xb0, $w0);
                $tbl_kernel2 = get_lhpp_actual('KRNL', $thn2, $xb0, $w0);
                $tbl_budget_kernel = get_lhpp_budget2('KRNL', $thn1, $xb0, $w0);
                $vpt3 = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun in ('$thn1','$thn2') and b.ket in ('Budget','Aktual') and b.id_detail in ('CPOK','KRNL') AND $where");


                $no = 0;
                $data = [];
                foreach ($rg as $key => $val) {
                  $data[$key] = $val;
                  $region = $val['nama_region'];
                  $no++;
                  $tph = get_sum_bgt_mill($vpt1, $region);

                  $data[$key] += ['tph' => $tph];

                  $cpo1 = get_sum_tsdhi_mill($w0, $tbl_cpok1, $region);
                  $cpo2 = get_sum_tsdhi_mill($w0, $tbl_cpok2, $region);

                  $cpo_sdhi = $cpo1;
                  $cpo_sdhl = $cpo2;

                  $budget_cpo = get_sum_tsdhi_mill($w0, $tbl_budget_cpok, $region);
                  $bgt_cpo = $budget_cpo;

                  $kernel1 = get_sum_tsdhi_mill($w0, $tbl_kernel1, $region);
                  $kernel2 = get_sum_tsdhi_mill($w0, $tbl_kernel2, $region);

                  $ker_sdhi = $kernel1;
                  $ker_sdhl = $kernel2;

                  $bgt_ker = get_sum_tsdhi_mill($w0, $tbl_budget_kernel, $region);


                  $data[$key] += [
                    'atlsdhi' => $cpo_sdhl,
                    'atisdhi' => $cpo_sdhi,
                    'btisdhi' => $bgt_cpo,
                    'Katlsdhi' => $ker_sdhl,
                    'Katisdhi' => $ker_sdhi,
                    'Kbtisdhi' => $bgt_ker,
                  ];

                  $cpo_bln = get_sum_sbi_id_ket_2($bln1, 'b1', $thn1, $thn2, $vpt3, 'CPOK', 'Aktual', $region);
                  $cpo_sdbl = $cpo_bln['sdbl'];
                  $cpo_sdbi = $cpo_bln['sdbi'];

                  $bgt_cpo_bln = get_sum_sbi_id_ket_2($bln1, 'b1', $thn1, $thn2, $vpt3, 'CPOK', 'Budget', $region);
                  $bgt_cpo_sdbi = $bgt_cpo_bln['sdbi'];

                  $ker_bln = get_sum_sbi_id_ket_2($bln1, 'b1', $thn1, $thn2, $vpt3, 'KRNL', 'Aktual', $region);
                  $ker_sdbl = $ker_bln['sdbl'];
                  $ker_sdbi = $ker_bln['sdbi'];

                  $bgt_ker_bln = get_sum_sbi_id_ket_2($bln1, 'b1', $thn1, $thn2, $vpt3, 'KRNL', 'Aktual', $region);
                  $bgt_ker_sdbi = $bgt_ker_bln['sdbi'];

                  $atlsdbi = $cpo_sdbl + $cpo_sdhl;
                  $atisdbi = $cpo_sdbi + $cpo_sdhi;
                  $btisdbi = $bgt_cpo_sdbi + $bgt_cpo;

                  $Katlsdbi = $ker_sdbl + $ker_sdhl;
                  $Katisdbi = $ker_sdbi + $ker_sdhi;
                  $Kbtisdbi = $bgt_ker_sdbi + $bgt_ker;
                  $data[$key] += [
                    'atlsdbi' => $atlsdbi,
                    'atisdbi' => $atisdbi,
                    'btisdbi' => $btisdbi,
                    'Katlsdbi' => $Katlsdbi,
                    'Katisdbi' => $Katisdbi,
                    'Kbtisdbi' => $Kbtisdbi,
                  ];
                  if ($atisdbi == 0 or $atlsdbi == 0) {
                    $g_cpo = 0;
                  } else {
                    $g_cpo = ($atisdbi / $atlsdbi) * 100;
                  }
                  if ($cpo_sdhi == 0 or $cpo_sdhl == 0) {
                    $g_cposdhi = 0;
                  } else {
                    $g_cposdhi = ($cpo_sdhi / $bgt_cpo) * 100;
                  }
                  if ($atisdbi == 0 or $atisdbi == 0) {
                    $g_cposdbi = 0;
                  } else {
                    $g_cposdbi = ($atisdbi / $btisdbi) * 100;
                  }
                  if ($Katisdbi == 0 or $Katlsdbi == 0) {
                    $g_ker = 0;
                  } else {
                    $g_ker = ($Katisdbi / $Katlsdbi) * 100;
                  }
                  if ($ker_sdhi == 0 or $ker_sdhl == 0) {
                    $g_kersdhi = 0;
                  } else {
                    $g_kersdhi = ($ker_sdhi / $bgt_ker) * 100;
                  }
                  if ($atisdbi == 0 or $atisdbi == 0) {
                    $g_kersdbi = 0;
                  } else {
                    $g_kersdbi = ($Katisdbi / $Kbtisdbi) * 100;
                  }

                  $data[$key] += [
                    'g_cpo' => $g_cpo,
                    'g_cposdhi' => $g_cposdhi,
                    'g_cposdbi' => $g_cposdbi,
                    'g_ker' => $g_ker,
                    'g_kersdhi' => $g_kersdhi,
                    'g_kersdbi' => $g_kersdbi,
                  ];
                }
                foreach ($data as $key => $row) {
                  $style = strukturColor($key, $row['nama_region'], $pu, 'strong');
                  $bb = $style['bb'];
                  $tebal = $style['tebal'];
                ?>
                  <tr class="<?php echo $tebal ?>" style="border: 1px solid black">
                    <td class="td" style="position:sticky; left: 0; z-index: 2; vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo uk($row['nama_region']); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['tph'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['tph'], 0, ",", ".");
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['atlsdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['atlsdbi'], 0), 0, ",", ".");
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['atisdhi'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['atisdhi'], 0), 0, ",", ".");
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['atisdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['atisdbi'], 0), 0, ",", ".");
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['btisdhi'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['btisdhi'], 0), 0, ",", ".");
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['btisdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['btisdbi'], 0), 0, ",", ".");
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['g_cpo']) ?>;color:<?php echo fn_font($row['g_cpo']) ?>">
                      <?php if ($row['g_cpo'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['g_cpo'], 0, ",", ".");
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['g_cposdhi']) ?>;color:<?php echo fn_font($row['g_cposdhi']) ?>">
                      <?php if ($row['g_cposdhi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['g_cposdhi'], 0, ",", ".");
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['g_cposdbi']) ?>;color:<?php echo fn_font($row['g_cposdbi']) ?>">
                      <?php if ($row['g_cposdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['g_cposdbi'], 0, ",", ".");
                      } ?></td>

                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['Katlsdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['Katlsdbi'], 0), 0, ",", ".");
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['Katisdhi'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['Katisdhi'], 0), 0, ",", ".");
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['Katisdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['Katisdbi'], 0), 0, ",", ".");
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['Kbtisdhi'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['Kbtisdhi'], 0), 0, ",", ".");
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['Kbtisdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format(round($row['Kbtisdbi'], 0), 0, ",", ".");
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['g_ker']) ?>;color:<?php echo fn_font($row['g_ker']) ?>">
                      <?php if ($row['g_ker'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['g_ker'], 0, ",", ".");
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['g_kersdhi']) ?>;color:<?php echo fn_font($row['g_kersdhi']) ?>">
                      <?php if ($row['g_kersdhi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['g_kersdhi'], 0, ",", ".");
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['g_kersdbi']) ?>;color:<?php echo fn_font($row['g_kersdbi']) ?>">
                      <?php if ($row['g_kersdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['g_kersdbi'], 0, ",", ".");
                      } ?></td>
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
        left: 1
      },
      // fixedHeader: {
      //   header: true,
      //   footer: true
      // }
    });
    //=================================================	
    var table = $('.content-table').DataTable({
      //scrollY: '70vh',
      //scrollCollapse: true,
      //scrollX: true,
      //bSort: false,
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