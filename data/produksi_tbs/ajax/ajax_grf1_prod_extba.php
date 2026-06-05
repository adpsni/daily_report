<?php
include '../../conn.php';
include '../../fungsi_new.php';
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
?>

<section>
  <div class="row">
    <?php
    $dtgl = array();
    $mg = date('Y-m-d', strtotime('-1 month', strtotime($pi)));
    $tgl_awal = date('Y-m-d', strtotime($mg));
    $tgl_ahir = date('Y-m-d', strtotime($pi));
    $period = new DatePeriod(new DateTime($tgl_awal), new DateInterval('P1D'), new DateTime($tgl_ahir . '+1 day'));
    foreach ($period as $date) {
      $tgl = $date->format("d");
      $bln = $date->format("m");
      $th1 = $date->format("Y");
      if (substr($tgl, 0, 1) == 0) {
        $tg1 = 'tgl' . substr($tgl, 1);
        $tg2 = substr($tgl, 1);
      } else {
        $tg1 = 'tgl' . $tgl;
        $tg2 = $tgl;
      }
      if (substr($bln, 0, 1) == 0) {
        $bl1 = substr($bln, 1);
      } else {
        $bl1 = $bln;
      }
      $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$th1' and periode='$bl1' and tgl='$tg2' ");
      while ($r = mysqli_fetch_array($fr0)) {
        $ml = $r['ket'];
      }
      if ($ml == '') {
        array_push($dtgl, array('tgl' => $tg2, 'stgl' => $tg1, 'bln' => $bl1, 'thn' => $th1));
      }
    }

    $bln1 = "";
    $bln2 = "";
    $thn1 = "";
    $thn2 = "";
    $length = count($dtgl) - 1;
    foreach ($dtgl as $long => $v) {
      // if ($v['bln'] == $dtgl[0]['bln']) {
      //   $bln1 = $v['bln'];
      //   $thn1 = $v['thn'];
      // } else {
      //   $bln2 = $dtgl[0]['bln'] + 1;
      // }


      $tahun = $v['thn'];
      if ($long == $length) {
        if ($tahun == $dtgl[0]['thn']) {
          $bln1 = $dtgl[0]['bln'];
          $bln2 = $dtgl[0]['bln'] + 1;
          $thn1 = $dtgl[0]['thn'];
          $thn2 = $dtgl[0]['thn'];
        } else {

          $bln1 = $dtgl[0]['bln'];
          $bln2 = $v['bln'];
          $thn1 = $dtgl[0]['thn'];
          $thn2 = $v['thn'];
        }
      }
    }
    $i = 0;
    $tahun_sekarang = date('Y');
    $where = '';
    $tahun_sekarang = date('Y');
    $data_reg = get_mill($pu);
    $rg = $data_reg['data_region'];
    $where = $data_reg['where'];
    $field = field('Mill');
    $field_harian = $field['hari'];
    $field_bulanan = $field['bulan'];
    $field_harian_ext = $field['hari_tbl_external'];
    $field_mill_bgt = $field['field_mill_bgt'];
    // CASE WHEN b.mill='SDMM' THEN 'RIAU' ELSE a.nama_provinsi END AS id_lokasi,

    $tabel_mill_sistem_harian = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun IN ('$thn1','$thn2') AND b.periode IN ('$bln1','$bln2') AND b.ket='Budget' AND b.id_detail='TBSE' AND $where");

    $tabel_prod_btect_harian = mysqli_query($conn, "SELECT $field_harian_ext FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_btec_eksternal_harian b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun IN ('$thn1','$thn2') AND b.periode IN ('$bln1','$bln2') AND $where");

    foreach ($rg as $key => $nrg) {
      $region = $nrg['nama_region'];


      echo '
<div class="col-lg-4">
<div class="card">
<div class="card-body">
<h5 class="card-title"><strong>Trend (' . uk($region) . ')</strong></h5>
<div id="grf' . $i . '" ></div>
</div></div></div>';    ?>

      <script>
        var options = {
          series: [{
              name: ' Budget',
              data: [<?php foreach ($dtgl as $v) {
                        $bgt = get_sum_hi_hl_thn_bln_mill($v['thn'], $v['bln'], $v['stgl'], $v['tgx'], $tabel_mill_sistem_harian, $region);
                        if ($bgt['hi'] == 0) {
                          $x = $bgt['hl'];
                        } else {
                          $x = $bgt['hi'];
                        }
                        echo round($x, 0) . ',';
                      }
                      ?>],
            },
            {
              name: ' Aktual',
              data: [<?php foreach ($dtgl as $v) {
                        $act = get_sum_hi_hl_thn_bln_mill($v['thn'], $v['bln'], $v['stgl'], $v['tgx'], $tabel_prod_btect_harian, $region);
                        $y = $act['hi'];
                        echo round($y, 0) . ',';
                      }
                      ?>],
            }
          ],
          chart: {
            height: 250,
            type: 'area',
            toolbar: {
              show: false
            },
            zoom: {
              enabled: false
            }
          },
          display: false,
          markers: {
            size: 0
          },
          colors: ['#FF0000', '#00E396'],
          grid: {
            show: false
          },
          legend: {
            show: true
          },
          yaxis: {
            show: true
          },
          fill: {
            type: "gradient",
            gradient: {
              shadeIntensity: 1,
              opacityFrom: 0.3,
              opacityTo: 0.4,
              stops: [0, 90, 100]
            }
          },
          dataLabels: {
            enabled: false
          },
          stroke: {
            curve: 'smooth',
            width: 2
          },
          legend: {
            position: 'bottom',
            horizontalAlign: 'right',
            offsetX: 40
          },
          xaxis: {
            type: 'date',
            lines: {
              show: false
            },
            labels: {
              show: true
            },
            categories: [<?php foreach ($dtgl as $key => $v) {
                            echo $v['tgl'] . ',';
                          } ?>]
          },
          tooltip: {
            shared: true,
            intersect: false,
            y: {
              formatter: function(y) {
                if (typeof y !== "undefined") {
                  return y.toString() + " Ton";
                }
                return y.toString();
              }
            }
          }
        };
        var chart = new ApexCharts(document.querySelector("#grf<?php echo $i ?>"), options);
        chart.render();
        //----------------------------------------------------------						
      </script>
    <?php $i++;
    }  ?>
  </div>
  </div>
</section>