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
?>


<section class="section">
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

    $bulan_ini = "";
    $bulan_lalu = "";
    $tahun_lalu = "";
    $tahun_ini = "";
    $length = count($dtgl) - 1;
    foreach ($dtgl as $long => $v) {
      // if ($v['bln'] == $dtgl[0]['bln']) {
      //   $bulan_ini = $v['bln'];
      //   $thn1 = $v['thn'];
      // } else {
      //   $bulan_lalu = $dtgl[0]['bln'] + 1;
      // }


      $tahun = $v['thn'];
      if ($long == $length) {
        if ($tahun == $dtgl[0]['thn']) {
          $bulan_lalu = $dtgl[0]['bln'];
          $bulan_ini = $dtgl[0]['bln'] + 1;
          $tahun_lalu = $dtgl[0]['thn'];
          $tahun_ini = $dtgl[0]['thn'];
        } else {
          $bulan_lalu = $dtgl[0]['bln'];
          $bulan_ini = $v['bln'];
          $tahun_lalu = $dtgl[0]['thn'];
          $tahun_ini = $v['thn'];
        }
      }
    }
    $i = 0;
    $tahun_sekarang = date('Y');
    $data_reg = get_mill($pu);
    $rg = $data_reg['data_region'];
    $where = $data_reg['where'];

    $field = field('Mill');
    $field_harian = $field['hari'];
    $field_bulanan = $field['bulan'];
    // var_dump($bulan_ini);
    $month_now = strlen($bulan_ini) == 1 ? '0' . $bulan_ini : $bulan_ini;
    $month_prev = strlen($bulan_ini) == 1 ? '0' . $bulan_lalu : $bulan_lalu;

    $cpok1 = get_lhpp_actual('CPOK', $tahun_ini, $month_now, $w0);
    $cpok2 = get_lhpp_actual('CPOK', $tahun_lalu, $month_prev, '31');
    $tbo1 = get_lhpp_actual('TOLH', $tahun_ini, $month_now, $w0);
    $tbo2 = get_lhpp_actual('TOLH', $tahun_lalu, $month_prev, '31');


    // $ary = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun IN ('$tahun_lalu','$tahun_ini') AND b.periode IN ('$bulan_ini','$bulan_lalu') AND b.ket='Aktual' AND b.id_detail IN ('CPOK','TOLH') AND $where");

    $tbl_tbo = mysqli_query($conn, "SELECT $field_bulanan,b.total FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' and b.id_detail='TOLH' AND $where");

    $tbl_cpo = mysqli_query($conn, "SELECT $field_bulanan,b.total FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' and b.id_detail ='CPOK' AND $where");

    foreach ($rg as $key => $nrg) {
      $region = $nrg['nama_region'];

      $tbo = get_esum_hi_mill('total', $tbl_tbo, $region);
      $cpo = get_esum_hi_mill('total', $tbl_cpo, $region);

      if ($cpo != 0 &&  $tbo != 0) {
        $bgtoer = ($cpo / $tbo) * 100;
      }
      echo '
<div class="col-lg-4">
<div class="card">
<div class="card-body">
<h5 class="card-title"><strong>Trend OER (' . uk($region) . ')</strong></h5>
<div id="grf' . $i . '" ></div>
</div></div></div>';    ?>

      <script>
        // //  var options = {
        // // series: [{
        // //name: 'Budget',
        // //   type: 'line',
        // // data: [<?php //foreach ($dtgl as $key => $v) {
                      //           //             echo number_format($bgtoer, 2) . ',';
                      //           //           } 
                      //           
                      ?>]
        // // }, {
        // //   name: 'Aktual',
        // //type: 'column', //column
        // //  data: [<?php //foreach ($dtgl as $key => $v) {
                      //             //if ($v['thn'] == $thn1) {
                      //             //   if ($v['bln'] == $bulan_ini) {
                      //             //     $cpo1 = get_hi_mill_id($cpok_thi1, $region, $v['thn'], $v['bln'], 'CPOK', $v['stgl']);
                      //             //     $tbo1 = get_hi_mill_id($tbo_thi1, $region, $v['thn'], $v['bln'], 'TOLH', $v['stgl']);
                      //             //   } else {
                      //             //     $cpo1 = get_hi_mill_id($cpok_thi2, $region, $v['thn'], $v['bln'], 'CPOK', $v['stgl']);
                      //             //     $tbo1 = get_hi_mill_id($tbo_thi3, $region, $v['thn'], $v['bln'], 'TOLH', $v['stgl']);
                      //             //   }
                      //             // } else {
                      //             //   if ($v['bln'] == $bulan_ini) {
                      //             //     $cpo1 = get_hi_mill_id($cpok_thl1, $region, $v['thn'], $v['bln'], 'CPOK', $v['stgl']);
                      //             //     $tbo1 = get_hi_mill_id($tbo_thl1, $region, $v['thn'], $v['bln'], 'TOLH', $v['stgl']);
                      //             //   } else {
                      //             //     $cpo1 = get_hi_mill_id($cpok_thl2, $region, $v['thn'], $v['bln'], 'CPOK', $v['stgl']);
                      //             //     $tbo1 = get_hi_mill_id($tbo_thl2, $region, $v['thn'], $v['bln'], 'TOLH', $v['stgl']);
                      //             //   }
                      //             // }
                      //             // $cpo1 = get_hi_mill_id($ary, $region, $v['thn'], $v['bln'], 'CPOK', $v['stgl']);
                      //             // $tbo1 = get_hi_mill_id($ary, $region, $v['thn'], $v['bln'], 'TOLH', $v['stgl']);
                      //             //if ($cpo1 > 0 && $tbo1 > 0) {
                      //             //   echo number_format(($cpo1 / $tbo1), 2) * 100;
                      //             // } else {
                      //             //   echo number_format(0, 2) . ',';
                      //             // }
                      //             // } 
                      //             
                      ?>]
        // //   }],
        // // chart: {
        // //   height: 250,
        // //   type: 'area',
        // //   toolbar: {
        // //     show: false
        // //   },
        // //   zoom: {
        // //     enabled: false
        // //   }
        // // },
        // // display: false,
        // //chart: { height: 250, type: 'line', stacked: false },
        // // toolbar: {
        // //   show: false
        // // },
        // // dataLabels: {
        // //   enabled: false
        // // },
        // // stroke: {
        // //   width: [3, 0],
        // //   curve: 'smooth'
        // // },
        // // colors: ['#FF0000', '#2eca6a'], //#2eca6a  //'#FF0000', '#008FFB'
        // //title: { text: 'Pemakain BBM Solar', align: 'left', offsetX: 110 },
        // // xaxis: {
        // //   categories: [ <?php // foreach ($dtgl as $key => $v) {
                              //                     //                   echo $v['tgl'] . ',';
                              //                     //                 } 
                              //                     
                              ?>],
        // // },
        // // yaxis: [{
        // //     min: 19,
        // //     max: 26,
        // //     axisTicks: {
        // //       show: true,
        // //     },
        // //     axisBorder: {
        // //       show: true,
        // //       color: '#008FFB'
        // //     },
        // //     labels: {
        // //       style: {
        // //         colors: '#008FFB',
        // //       }
        // //     },
        // //     title: {
        // //       text: "OER (%)",
        // //       style: {
        // //         color: '#008FFB',
        // //       }
        // //     },
        // //     tooltip: {
        // //       enabled: true
        // //     }
        // //   } ,
        // //{
        // //  seriesName: 'Income', opposite: true, axisTicks: { show: true, },
        // //  axisBorder: { show: true, color: '#00E396' },
        // //  labels: { style: {colors: '#00E396', } },
        // //  title: { text: "Rasio", style: { color: '#00E396', } },
        // //},
        // // ],
        // // topRight, topLeft, bottomRight, bottomLeft
        // //tooltip: { fixed: {   enabled: true,  position: 'topLeft',  offsetY: 30,  offsetX: 60 }, },
        // // legend: {
        // //   position: 'top',
        // //   horizontalAlign: 'left',
        // //   offsetX: 40
        // // },
        // // grid: {
        // //   yaxis: {
        // //     lines: {
        // //       show: false,
        // //     }
        // //   },
        // //   xaxis: {
        // //     lines: {
        // //       show: false,
        // //     }
        // //   }
        // // },
        // // fill: {
        // //   opacity: [0.85, 0.25, 1],
        // //   gradient: {
        // //     inverseColors: false,
        // //     shade: 'light',
        // //     type: "vertical",
        // //     opacityFrom: 0.85,
        // //     opacityTo: 0.55,
        // //     stops: [0, 100, 100, 100]
        // //   }
        // // },

        // // plotOptions: {
        // //   bar: {
        // //     dataLabels: {
        // //       orientation: 'vertical',
        // //       position: 'top'
        // //     }
        // //   }
        // // },
        // // dataLabels: {
        // //   position: 'top',
        // //   enabled: true,
        // //   enabledOnSeries: [1],
        // //   background: {
        // //     enabled: false
        // //   },
        // //   style: {
        // //     fontSize: '8pt',
        // //     colors: ['#000']
        // //   }, //, colors: ['#000']
        // //   horizontal: true,
        // //   dropShadow: {
        // //     enabled: false
        // //   }
        // // },
        // //   };

        // // var chart = new ApexCharts(document.querySelector("#Xgrf<?php echo $i ?>"), options);
        // // chart.render();
        //====================================================================		
        var options = {
          series: [{
            name: ' Budget',
            data: [
              <?php foreach ($dtgl as $key => $v) {
                echo number_format($bgtoer, 2) . ',';
              } ?>
            ],
          }, {
            name: ' Aktual',
            data: [<?php
                    foreach ($dtgl as $key => $v) {
                      if ($v['bln'] == $bulan_ini) {
                        $cpo_oil = get_esum_hi_mill($v['stgl'], $cpok1, $region);
                        $tb_olah = get_esum_hi_mill($v['stgl'], $tbo1, $region);
                        $act = bagi_kali_2v_100($cpo_oil, $tb_olah);
                      } elseif ($v['bln'] == $bulan_lalu) {
                        $cpo_oil = get_esum_hi_mill($v['stgl'], $cpok2, $region);
                        $tb_olah = get_esum_hi_mill($v['stgl'], $tbo2, $region);
                        $act = bagi_kali_2v_100($cpo_oil, $tb_olah);
                      }

                      if ($act > 0) {
                        echo number_format($act, 2) . ',';
                      }
                    } ?>]
          }],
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
          plotOptions: {
            bar: {
              dataLabels: {
                orientation: 'vertical',
                position: 'top'
              }
            }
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
            yaxis: [{
              min: 19,
              max: 26,
              axisTicks: {
                show: true,
              },
              axisBorder: {
                show: true,
                color: '#008FFB'
              },
              labels: {
                style: {
                  colors: '#008FFB',
                }
              },
              title: {
                text: "OER (%)",
                style: {
                  color: '#008FFB',
                }
              },
              tooltip: {
                enabled: true
              }
            }],
            legend: {
              position: 'top',
              horizontalAlign: 'left',
              offsetX: 40
            },
            categories: [<?php foreach ($dtgl as $key => $v) {
                            if ($v['bln'] == $bulan_ini) {
                              $cpo_oil = get_esum_hi_mill($v['stgl'], $cpok1, $region);
                              $tb_olah = get_esum_hi_mill($v['stgl'], $tbo1, $region);
                              $act = bagi_kali_2v_100($cpo_oil, $tb_olah);
                            } elseif ($v['bln'] == $bulan_lalu) {
                              $cpo_oil = get_esum_hi_mill($v['stgl'], $cpok2, $region);
                              $tb_olah = get_esum_hi_mill($v['stgl'], $tbo2, $region);
                              $act = bagi_kali_2v_100($cpo_oil, $tb_olah);
                            }

                            if ($act > 0) {
                              echo $v['tgl'] . ',';
                            } else {
                              continue;
                            }
                          } ?>]
          },

          plotOptions: {
            bar: {
              dataLabels: {
                orientation: 'vertical',
                position: 'top'
              }
            }
          },
          dataLabels: {
            position: 'top',
            enabled: true,
            enabledOnSeries: [1],
            background: {
              enabled: false
            },
            style: {
              fontSize: '8pt',
              colors: ['#000']
            }, //, colors: ['#000']
            horizontal: true,
            dropShadow: {
              enabled: false
            }
          },

          tooltip: {
            shared: true,
            intersect: false,
            y: {
              formatter: function(y) {
                if (typeof y !== "undefined") {
                  return y.toString() + " %";
                }
                return y.toString();
              }
            }
          }

        };
        var chart = new ApexCharts(document.querySelector("#grf<?php echo $i ?>"), options);
        chart.render();
        //----------------------------------------------------------	min: 19, max: 26				
      </script>
    <?php $i++;
    }  ?>
  </div>
  </div>
</section>


<div id="chart"></div>
<!-- <script>
  // max dan min sesuai dengan bataasnya
  var options = {
    chart: {
      height: 250,
      width: "100%",
      type: "area"
    },
    stroke: {
      width: [2, 5],
      curve: 'smooth'
    },
    legend: {
      position: 'top',
      horizontalAlign: 'left'
    },
    grid: {
      yaxis: {
        lines: {
          show: false,
        }
      },
      xaxis: {
        lines: {
          show: false,
        }
      }
    },
    series: [{
      name: "Series 1",
      data: [10, 45, 11.8, 73.5, 30, 60, 65, 11.4, 27, 45]
    }],
    yaxis: {
      min: (min) => {
        console.log(`Min value: ${min}`);
        return min;
      },
      max: (max) => {
        console.log(`Max value: ${max}`);
        return max;
      }
    }
  };

  var chart = new ApexCharts(document.querySelector("#chartX"), options);
  chart.render();
</script> -->