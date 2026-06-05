<?php
include '../../conn.php';
include '../../fungsi_new.php';
include '../../api/oss.php';
$pu = $_GET["pu"];
$pi = $_GET["pi"];
$pl = date("d-m-Y", strtotime('-1 day', strtotime($pi)));
$pst_prd = $_GET["prd_link"];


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
if ($bln1 == '1') {
	$bln2 = '0';
} else {
	$bln2 = $bln1 - 1;
}
$thn2 = $thn1 - 1;


$tsdhi = sdhi($w0);
$bl = 'b' . $bln2;
$bi = 'b' . $bln1;
$sbl = sdbl($bln1);



?>
<div class="card-body pt-0 bg-white"> <!-- #008B8B -->
  <div class="row">
    <div class="col-md-12">
      <div id="grafik_tbs_eksternal1"></div>
    </div>
  </div>
  <div class="row mt-1">
    <span class="fw-bold" style="font-size: 18px;">PRODUKSI TBS EKSTERNAL - HARI INI</span>
    <div class="table-responsive">
      <table id="example" class="table-hover table-bordered" width="100%">
        <thead style="background-color:#009999;">
          <tr class="text-white">
            <th class="py-3" style="vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
            <th class="py-3" style="vertical-align:middle;text-align:center" rowspan="2">BGT HI<br>(TON)</th>
            <th class="py-3" style="vertical-align:middle;text-align:center" colspan="3">AKTUAL (TON)</th>
            <th class="py-3" style="vertical-align:middle;text-align:center" rowspan="2">%BGT</th>

          <tr class="text-white">
            <th class="py-3" style="vertical-align:middle;text-align:center">HL</th>
            <th class="py-3" style="vertical-align:middle;text-align:center">HI</th>
            <th class="py-3" style="vertical-align:middle;text-align:center">HI-HL</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $tahun_sekarang = date('Y');
          $data_reg = get_mill($pu);
          $rg = $data_reg['data_region'];
          $where = $data_reg['where'];

          $field = field('Mill');
          $field_harian = $field['hari'];
          $field_tbl_external = $field['hari_tbl_external'];

          $tbl_aktual = mysqli_query($conn, "SELECT $field_tbl_external FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_btec_eksternal_harian b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND $where");

          $tbl_budget = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Budget' AND b.id_detail='TBSE' AND $where");


          $data = [];
          // NAMA REGION
          foreach ($rg as $key => $tp) {

            $data[$key] = $tp;
            $region = $tp['nama_region'];

            $bgt = get_sum_hi_mill($ptg1, $tbl_budget, $region);
            $hi = get_sum_hi_mill($ptg1, $tbl_aktual, $region);
            $hl = get_sum_hi_mill($ptg2, $tbl_aktual, $region);
            $hi_hl = $hi - $hl;
            $persen_bgt = bagi_kali_2v_100($hi, $bgt);

            $data[$key] += ['bgt' => $bgt, 'hl' => $hl, 'hi' => $hi, 'hi_hl' => $hi_hl, 'restan' => $restan, 'persen_bgt' => $persen_bgt];
          }

          foreach ($data as $key => $row) {
            $style = strukturColor($key, $row['nama_region'], 'BGA', 'strong');
            $bb = $style['bb'];
            $tebal = $style['tebal'];

            if ($row['hi_hl'] == '0' || $row['hi_hl'] == '0,00') {
              $hi_hl_color = '';
              $hi_hl_bgColor = $bb;
            } elseif ($row['hi_hl'] < '0' || $row['hi_hl'] < '0,00') {
              $hi_hl_color = 'white';
              $hi_hl_bgColor = 'red';
            } elseif ($row['hi_hl'] > '0' || $row['hi_hl'] > '0,00') {
              $hi_hl_color = 'black';
              $hi_hl_bgColor = 'lime';
            }

            if ($row['persen_bgt'] == '0' || $row['persen_bgt'] == '0,00') {
              $persen_bgColor = $bb;
              $persen_color = '';
            } elseif ($row['persen_bgt'] < 90) {
              $persen_bgColor = 'red';
              $persen_color = 'white';
            } elseif ($row['persen_bgt'] > 99) {
              $persen_bgColor = 'lime';
              $persen_color = 'black';
            } else {
              $persen_bgColor = 'yellow';
              $persen_color = 'black';
            }

          ?>
            <tr class="<?php echo $tebal ?>" style="border: 1px solid black">
              <td class="td" style="position:sticky; left: 0; z-index: 2; vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo uk($row['nama_region']); ?></td>
              <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?= $row['bgt'] == 0 ? '' : number_format($row['bgt'], 0, ',', '.'); ?></td>
              <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?= $row['hl'] == 0 ? '' : number_format($row['hl'], 0, ',', '.'); ?></td>
              <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?= $row['hi'] == 0 ? '' : number_format($row['hi'], 0, ',', '.'); ?></td>
              <td class="<?= $color_hi_hl ?>" style="vertical-align:middle;text-align:right;background-color:<?= $hi_hl_bgColor ?>;color:<?= $hi_hl_color ?>"><?= $row['hi_hl'] == 0 ? '' : number_format($row['hi_hl'], 0, ',', '.'); ?></td>

              <td style="vertical-align:middle;text-align:right;background-color:<?= $persen_bgColor ?>;color:<?= $persen_color ?>"><?= $row['persen_bgt'] == 0 ? '' : number_format($row['persen_bgt'], 2, ',', '.'); ?></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>

  </div>
</div>

<?php
$fr0 = mysqli_query($conn, "SELECT ket as ket FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl ='$tanggal'");
$ket = mysqli_fetch_array($fr0);
$bgt = get_sum_hi_mill($ptg1, $tbl_budget, $pu);


if ($ket == '') {
  $bgt = $bgt;
} else {
  $bgt = '';
}
$hi = get_sum_hi_mill($ptg1, $tbl_aktual, $pu);
$hl = get_sum_hi_mill($ptg2, $tbl_aktual, $pu);
?>

<script>
  var options = {
    series: [{
      name: 'TBS Eksternal',
      data: [<?= round($bgt) . ',' . round($hl) . ',' . round($hi) ?>]
    }],
    chart: {
      height: 350,
      type: 'bar'
    },
    colors: ['rgba(77, 77, 77, 1)', '#a3e657', '#7acfcf'], // warna per batang
    plotOptions: {
      bar: {
        columnWidth: '40%',
        borderRadius: 4,
        distributed: true,
        dataLabels: {
          position: 'top'
        }
      }
    },

    dataLabels: {
      enabled: true,
      formatter: function(val) {
        // 💡 Format angka dengan gaya Indonesia (pakai titik ribuan)
        return val.toLocaleString('id-ID');
      },
      offsetY: -20,
      style: {
        fontSize: '12px',
        colors: ['#304758']
      }
    },
    xaxis: {
      categories: ['Budget', 'Hari Lalu', 'Hari Ini']
    },
  };

  var chart = new ApexCharts(document.querySelector("#grafik_tbs_eksternal1"), options);
  chart.render();
</script>