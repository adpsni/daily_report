<?php
include '../conn.php';
include '../fungsi.php';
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
$pu0 = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE (nama_provinsi='$pu' or class='$pu' or nama_region='$pu' or nama_unit='$pu') AND kelompok='Estate'");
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

$tsdhi = sdhi($w0);
$bl = 'b' . $bln2;
$sbl = sdbl($bln1);
if ($bln1 == 10) {
  $blna = 'OKTOBER';
  $blnb = 'OKT';
} elseif ($bln1 == 11) {
  $bln = 'NOVEMBER';
  $blnb = 'NOV';
} elseif ($bln1 == 12) {
  $blna = 'DESEMBER';
  $blnb = 'DES';
} else {
  $blna = bulan_angka($bln1);
  $blnb = ba($bln1);
}

if ($bln1 == 1) {
  $sdblbbc = '';
  $sdhibbc = $tsdhi;
} elseif ($bln1 == 2) {
  $sdblbbc = 'b1';
  $sdhibbc = $tsdhi;
} elseif ($bln1 == 3) {
  $sdblbbc = 'b1+b2';
  $sdhibbc = $tsdhi;
} elseif ($bln1 == 4) {
  $sdblbbc = 'b1+b2+b3';
  $sdhibbc = $tsdhi;
} elseif ($bln1 == 5) {
  $sdblbbc = '';
  $sdhibbc = $tsdhi;
} elseif ($bln1 == 6) {
  $sdblbbc = 'b5';
  $sdhibbc = $tsdhi;
} elseif ($bln1 == 7) {
  $sdblbbc = 'b5+b6';
  $sdhibbc = $tsdhi;
} elseif ($bln1 == 8) {
  $sdblbbc = 'b5+b6+b7';
  $sdhibbc = $tsdhi;
} elseif ($bln1 == 9) {
  $sdblbbc = '';
  $sdhibbc = $tsdhi;
} elseif ($bln1 == 10) {
  $sdblbbc = 'b9+b10';
  $sdhibbc = $tsdhi;
} elseif ($bln1 == 11) {
  $sdblbbc = 'b9+b10';
  $sdhibbc = $tsdhi;
} elseif ($bln1 == 12) {
  $sdblbbc = 'b9+b10+b11';
  $sdhibbc = $tsdhi;
}

if ($bln1 == 1 or $bln1 == 2 or $bln1 == 3 or $bln1 == 4) {
  $sbbc = 'BBC1';
  $tb1 = 'JAN';
  $tb2 = 'FEB';
  $tb3 = 'MAR';
  $tb4 = 'APR';
  $tbbc = 'b1+b2+b3+b4';
  $cw1 = 1;
  $cw2 = 2;
  $cw3 = 3;
  $cw4 = 4;
}
if ($bln1 == 5 or $bln1 == 6 or $bln1 == 7 or $bln1 == 8) {
  $sbbc = 'BBC2';
  $tb1 = 'MEI';
  $tb2 = 'JUN';
  $tb3 = 'JUL';
  $tb4 = 'AGT';
  $tbbc = 'b5+b6+b7+b8';
  $cw1 = 5;
  $cw2 = 6;
  $cw3 = 7;
  $cw4 = 8;
}
if ($bln1 == 9 or $bln1 == 10 or $bln1 == 11 or $bln1 == 12) {
  $sbbc = 'BBC3';
  $tb1 = 'SEP';
  $tb2 = 'OKT';
  $tb3 = 'NOV';
  $tb4 = 'DES';
  $tbbc = 'b9+b10+b11+b12';
  $cw1 = 9;
  $cw2 = 10;
  $cw3 = 11;
  $cw4 = 12;
}

$x1 = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$cw1' ");
$x2 = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$cw1' and (ket='M' or ket='L') ");
while ($b1 = mysqli_fetch_array($x1)) {
  $hk_bi_cw1 = $b1['tgl'];
}
while ($b2 = mysqli_fetch_array($x2)) {
  $mcw1 = $b2['tgl'];
}
$hke_cw1 = $hk_bi_cw1 - $mcw1;
$x3 = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$cw2' ");
$x4 = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$cw2' and (ket='M' or ket='L') ");
while ($b1 = mysqli_fetch_array($x3)) {
  $hk_bi_cw2 = $b1['tgl'];
}
while ($b2 = mysqli_fetch_array($x4)) {
  $mcw2 = $b2['tgl'];
}
$hke_cw2 = $hk_bi_cw2 - $mcw2;
$x5 = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$cw3' ");
$x6 = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$cw3' and (ket='M' or ket='L') ");
while ($b1 = mysqli_fetch_array($x5)) {
  $hk_bi_cw3 = $b1['tgl'];
}
while ($b2 = mysqli_fetch_array($x6)) {
  $mcw3 = $b2['tgl'];
}
$hke_cw3 = $hk_bi_cw3 - $mcw3;
$x7 = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$cw4' ");
$x8 = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$cw4' and (ket='M' or ket='L') ");
while ($b1 = mysqli_fetch_array($x7)) {
  $hk_bi_cw4 = $b1['tgl'];
}
while ($b2 = mysqli_fetch_array($x8)) {
  $mcw4 = $b2['tgl'];
}
$hke_cw4 = $hk_bi_cw4 - $mcw4;
$hke_sdbi = $hke_cw1 + $hke_cw2 + $hke_cw3 + $hke_cw4;

$sebulan = $ml = 0;
for ($pb = $cw1; $pb <= $cw4; $pb++) {
  $sbln = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$pb' ");
  $hml = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$pb' and (ket='M' or ket='L') ");
  while ($ttl = mysqli_fetch_array($sbln)) {
    $sebulan += $ttl['tgl'];
  }
  while ($ttl = mysqli_fetch_array($hml)) {
    $ml += $ttl['tgl'];
  }
}
$hke = $sebulan - $ml;

$terpakai = $mltpk = 0;
for ($pb = $cw1; $pb <= $bln1; $pb++) {
  $sbln = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$pb' ");
  $hml = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$pb' and (ket='M' or ket='L') ");
  while ($ttl = mysqli_fetch_array($sbln)) {
    $terpakai += $ttl['tgl'];
  }
  while ($ttl = mysqli_fetch_array($hml)) {
    $mltpk += $ttl['tgl'];
  }
}
$hke_terpakai_sdbi = $terpakai - $mltpk;

$hb1 = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' ");
$hb2 = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and (ket='M' or ket='L') ");
while ($b1 = mysqli_fetch_array($hb1)) {
  $hk_bi_sebulan = $b1['tgl'];
}
while ($b2 = mysqli_fetch_array($hb2)) {
  $mlbi = $b2['tgl'];
}
$hke_bi = $hk_bi_sebulan - $mlbi;

$hke_sd = 0;
for ($to = 1; $to <= $w0; $to++) {
  $hb3 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$to' ");
  while ($b3 = mysqli_fetch_array($hb3)) {
    if ($b3['ket'] == '') {
      $hke_sd = $hke_sd + 1;
    } else {
      $hke_sd = $hke_sd;
    }
  }
}
if ($bln1 == 1 or $bln1 == 5 or $bln1 == 9) {
  $hke_sbl = '';
} elseif ($bln1 == 2 or $bln1 == 6 or $bln1 == 10) {
  $hke_sbl = $hke_cw1;
} elseif ($bln1 == 3 or $bln1 == 7 or $bln1 == 11) {
  $hke_sbl = $hke_cw1 + $hke_cw2;
} elseif ($bln1 == 4 or $bln1 == 8 or $bln1 == 12) {
  $hke_sbl = $hke_cw1 + $hke_cw2 + $hke_cw3;
}

$hke_sisa = $hke_bi - $hke_sd;
$sisa_hari = $hke_bi - ($hke_bi - $hke_sisa);
$sisa_hke_bbc = ($hke_sdbi - ($hke_sbl + ($hke_bi - $hke_sisa)));
?>

<div class="content">
  <section class="mt-5">
    <div class="pagetitle">
      <h1>Pencapaian Sensus</h1>
    </div>

    <div class="row">
      <div class="col-lg-12">
        <!-- Browser Default Validation -->
        <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" action="javascript:void(0)">

          <div class="col-md-2">
            <div class="input-group-prepend">
              <span class="input-group-text">Unit Kerja</span>
              <select name="pu" id="pu" class="form-control select2bs4" style="width:100%">
                <option value="<?php echo $pu ?>"><?php echo uk($pu) ?></option>
                <option value="BGA">BGA</option>
                <?php
                $tahun_sekarang = date('Y');
                echo '<optgroup label="LOKASI" >';
                $q2 = mysqli_query($conn_master, "SELECT nama_provinsi as nama_region FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate' AND status = 'Y' GROUP BY nama_provinsi ORDER BY id_provinsi");
                while ($r = mysqli_fetch_array($q2)) {
                  if ($pu == $r['nama_region']) {
                    $f = 'disabled';
                  } else {
                    $f = '';
                  }
                  echo '<option value=' . $r['nama_region'] . ' data-subtext=' . $r['nama_region'] . " $f>" . uk($r['nama_region']) . '</option>';
                }
                echo '</optgroup>';
                echo '<optgroup label="MDO" >';
                $q2 = mysqli_query($conn_master, "SELECT class as nama_region FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate' AND status = 'Y' GROUP BY class");
                while ($r = mysqli_fetch_array($q2)) {
                  if ($pu == $r['nama_region']) {
                    $f = 'disabled';
                  } else {
                    $f = '';
                  }
                  echo '<option value=' . $r['nama_region'] . ' data-subtext=' . $r['nama_region'] . " $f>" . uk($r['nama_region']) . '</option>';
                }
                echo '</optgroup>';
                echo '<optgroup label="REGION" >';
                $q2 = mysqli_query($conn_master, "SELECT nama_region FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate' AND status = 'Y' GROUP BY nama_region ORDER BY id_region");
                while ($r = mysqli_fetch_array($q2)) {
                  if ($pu == $r['nama_region']) {
                    $f = 'disabled';
                  } else {
                    $f = '';
                  }
                  echo '<option value=' . $r['nama_region'] . ' data-subtext=' . $r['nama_region'] . " $f>" . uk($r['nama_region']) . '</option>';
                }
                echo '</optgroup>';
                echo '<optgroup label="ESTATE" >';
                $q2 = mysqli_query($conn_master, "SELECT nama_unit as nama_region FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate' AND status = 'Y' ORDER BY id");
                while ($r = mysqli_fetch_array($q2)) {
                  if ($pu == $r['nama_region']) {
                    $f = 'disabled';
                  } else {
                    $f = '';
                  }
                  echo '<option value=' . $r['nama_region'] . ' data-subtext=' . $r['nama_region'] . " $f>" . uk($r['nama_region']) . '</option>';
                }
                echo '</optgroup>';
                ?>
              </select>
            </div>
          </div>

          <div class="col-md-1">
            <div class="input-group">
              <input type="text" name="bbc" id="bbc" value="<?php echo str_replace('C', 'C ', $sbbc) ?>" class="form-control" aria-describedby="inbbc" disabled>
            </div>
          </div>

          <div class="col-md-3">
            <div class="input-group">
              <span class="input-group-text" id="inputGroupPrepend2">Tanggal Laporan</span>
              <input type="text" name="pi" id="pi" class="form-select" value="<?php echo $pi ?>" maxlength="10" readonly />
              <span class="input-group-text d-none">Tgl HL</span>
              <input type="text" name="pl" id="pl" class="form-select d-none" value="<?php echo $pl ?>" maxlength="10" readonly />
            </div>
          </div>

          <div class="col-2">
            <button id="submit" class="btn btn-primary">Kalkulasi</button>
          </div>
          <div class="col-1">
            <button class="btn btn-warning" type="button" id="load" style="display:none" disabled>
              <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
              Proses...
            </button>
          </div>
          <div class="col-1">
            <button type="button" class="btn btn-info rounded-pill" data-bs-toggle="modal" data-bs-target="#keterangan">Keterangan</button>
          </div>

          <div class="col-md-2">
            <div class="input-group">
              <span class="input-group-text" id="indown">Export</span>
              <select id="export" class="form-select" aria-describedby="indown">
                <option value="" selected>--</option>
                <option value="1">Excel Indonesia</option>
                <option value="2">Excel English</option>
              </select>
              <span class="input-group-text">
                <a id="download" name="download"><img src="../img/download.png" class="fa-align-center" style="cursor:pointer; width:20px; height:20px"></a></span>
            </div>
          </div>
        </form>
      </div>
    </div>
    <div class="modal fade" id="keterangan" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Keterangan</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="table-responsive">
              <table class="table table-bordered">
                <thead>
                  <tr bgcolor="#CCCCCC">
                    <th style="vertical-align:middle;text-align:center">Uraian</th>
                    <th style="vertical-align:middle;text-align:center">Hari<br>Sebulan</th>
                    <th style="vertical-align:middle;text-align:center">Hari<br>Efektif</th>
                    <th style="vertical-align:middle;text-align:center">Minggu<br><?php echo '&' ?><br>Libur</th>
                  </tr>
                </thead>
                <tr>
                  <td align="center"><?php echo $tb1 ?></td>
                  <td align="center"><?php echo $hk_bi_cw1 ?></td>
                  <td align="center"><?php echo $hke_cw1 ?></td>
                  <td align="center"><?php echo $mcw1 ?></td>
                <tr>
                  <td align="center"><?php echo $tb2 ?></td>
                  <td align="center"><?php echo $hk_bi_cw2 ?></td>
                  <td align="center"><?php echo $hke_cw2 ?></td>
                  <td align="center"><?php echo $mcw2 ?></td>
                <tr>
                  <td align="center"><?php echo $tb3 ?></td>
                  <td align="center"><?php echo $hk_bi_cw3 ?></td>
                  <td align="center"><?php echo $hke_cw3 ?></td>
                  <td align="center"><?php echo $mcw3 ?></td>
                <tr>
                  <td align="center"><?php echo $tb4 ?></td>
                  <td align="center"><?php echo $hk_bi_cw4 ?></td>
                  <td align="center"><?php echo $hke_cw4 ?></td>
                  <td align="center"><?php echo $mcw4 ?></td>
                <tr>
                  <td align="center" style="background:#FF9"><?php echo str_replace('C', 'C ', $sbbc) ?></td>
                  <td align="center" style="background:#FF9"><?php echo $sebulan ?></td>
                  <td align="center" style="background:#FF9"><?php echo $hke ?></td>
                  <td align="center" style="background:#FF9"><?php echo $ml ?></td>
                <tr>
                  <td align="center" colspan="3">Sisa HKE Bi</td>
                  <td align="center"><?php echo $hke_bi . ' - ' . ($hke_bi - $hke_sisa) . ' = ' . $sisa_hari . ' hari'; ?></td>
                <tr>
                  <td align="center" colspan="3">Sisa HKE sdBi</td>
                  <td align="center"><?php echo $hke_sdbi . ' - ' . ($hke_sbl + ($hke_bi - $hke_sisa)) . ' = ' . $sisa_hke_bbc . ' hari'; ?></td>

                </tr>
              </table>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div><!-- End Disabled Backdrop Modal-->

  </section>

  <section id="data_content">

  </section>
</div>


<script type="text/javascript">
  $(document).ready(function() {
    $('#download').click(function() {
      var pu = $("#pu").val();
      var pi = $("#pi").val();
      var pl = $("#pl").val();
      f = document.getElementById('export').value;
      if (f == '') {
        document.getElementById('export').focus();
      } else {
        if (f == 3) {
          var url = "../pdf/createpdf?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>&file=" + f;
          window.location.href = url;
        } else {
          var url = 'produksi_tbs/excel/excel_tbl_prod_vs_sensus?pu=' + pu + '&pi=' + pi + '&pl=' + pl + '&ep=' + f;
          window.location.href = url;
        }
      }
    });
  });
</script>

<script>
  $(document).ready(function() {
    changeURL("tbl_prod_vs_sensus");
    $("#load").fadeIn();
    var pu = $("#pu").val();
    var pi = $("#pi").val();
    var pl = $("#pl").val();
    console.log(pu);
    $.ajax({
      type: 'get',
      url: 'produksi_tbs/ajax/ajax_prod_vs_sensus.php',
      data: 'pu=' + pu + '&pi=' + pi + '&pl=' + pl,
      success: function(data) {
        $("#load").fadeOut();
        $('#data_content').html(data);
      }
    });

  });
  $('#submit').click(function() {
    changeURL("tbl_prod_vs_sensus");
    $('#data_content').html('');
    $("#load").fadeIn();
    var pu = $("#pu").val();
    var pi = $("#pi").val();
    var pl = $("#pl").val();
    $('#region').val(pu)
    $('#tgl_hi').val(pi)
    $('#tgl_hl').val(pl)

    $.ajax({
      type: 'get',
      url: 'produksi_tbs/ajax/ajax_prod_vs_sensus.php',
      data: 'pu=' + pu + '&pi=' + pi + '&pl=' + pl,
      success: function(data) {
        $("#load").fadeOut();
        $('#data_content').html(data);

      }
    });
  })



  // ================================================================
  function getParameterValue(parameterName) {
    var url = window.location.href;
    var index = url.indexOf("?");
    var paramString = index !== -1 ? url.substring(index + 1) : '';
    var params = paramString.split("&");
    for (var i = 0; i < params.length; i++) {
      var pair = params[i].split("=");
      if (pair[0] === parameterName) {
        return pair[1];
      }
    }
    return null;
  }

  function changeURL(id) {
    var pu_val = getParameterValue("pu");
    var pi_val = getParameterValue("pi");
    var pl_val = getParameterValue("pl");
    var tabIdValue = getParameterValue("tab_id");
    var pu = $("#pu").val();
    var pi = $("#pi").val();
    var pl = $("#pl").val();


    console.log(tabIdValue, id);
    var currentURL = window.location.href;
    var newURL = currentURL
      .replace(new RegExp(pu_val, 'g'), pu)
      .replace(new RegExp(pi_val, 'g'), pi)
      .replace(new RegExp(pl_val, 'g'), pl)
      .replace(new RegExp(tabIdValue, 'g'), id);
    // window.location.href = newURL;
    history.pushState(null, null, newURL);
    $('a.navUrl').each(function() {
      var href = $(this).attr('href');
      var newHref = href.replace(/pu=[^&]*/, 'pu=' + pu)
        .replace(/pi=[^&]*/, 'pi=' + pi)
        .replace(/pl=[^&]*/, 'pl=' + pl);
      $(this).attr('href', newHref); // Atur href yang baru
    });
  }
  // =======================================================
</script>

<script type="text/javascript">
  $(document).ready(function() {
    var tanggalSekarang = new Date();
    var tahunSekarang = tanggalSekarang.getFullYear();
    $("#pi").datepicker({
      dateFormat: "dd-mm-yy",
      changeMonth: true,
      changeYear: true,
      beforeShowDay: function(date) {
        if (date.getFullYear() <= tahunSekarang) {
          return [true, ''];
        } else {
          return [false, '', 'Unavailable'];
        }
      },
      onClose: function() {
        var date2 = $('#pi').datepicker('getDate');
        date2.setDate(date2.getDate() - 1)
        $("#pl").datepicker("setDate", date2);
      }
    });
    $("#pl").datepicker({
      dateFormat: "dd-mm-yy",
      changeMonth: true,
      changeYear: true,
      beforeShowDay: function(date) {
        if (date.getFullYear() <= tahunSekarang) {
          return [true, ''];
        } else {
          return [false, '', 'Unavailable'];
        }
      },
    });
  });

  $(function() {
    $('.select2').select2()
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    })
  });
</script>