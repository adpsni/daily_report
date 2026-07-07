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
  $pi = date('d-m-Y', strtotime('-1 days', $time_sekarang));
} else {
  $pi = $_GET['pi'];
}
if (!isset($_GET['pl']) || $_GET['pl'] == '') {
  $pl = date('d-m-Y', strtotime('-2 days', $time_sekarang));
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
if ($bln == 10) {
  $bln2 = '9';
} else {
  $bln2 = $bln;
}
$thn2 = date('Y', strtotime('-1 year', strtotime($pi)));

$tsdhi = sdhi($w0);
$bi = 'b' . $bln1;
$bl = 'b' . $bln2;
$sbl = sdbl($bln1);

if ($bln1 == 1 or $bln1 == 2 or $bln1 == 3 or $bln1 == 4) {
  $bbc = 'BBC 1';
  $bbc_bln1 = 'b1';
  $bbc_bln2 = 'b2';
  $bbc_bln3 = 'b3';
  $bbc_bln4 = 'b4';
} else if ($bln1 == 5 or $bln1 == 6 or $bln1 == 7 or $bln1 == 8) {
  $bbc = 'BBC 2';
  $bbc_bln1 = 'b5';
  $bbc_bln2 = 'b6';
  $bbc_bln3 = 'b7';
  $bbc_bln4 = 'b8';
} else if ($bln1 == 9 or $bln1 == 10 or $bln1 == 11 or $bln1 == 12) {
  $bbc = 'BBC 3';
  $bbc_bln1 = 'b9';
  $bbc_bln2 = 'b10';
  $bbc_bln3 = 'b11';
  $bbc_bln4 = 'b12';
}

?>
<div class="content">
  <section class="mt-5">
    <div class="pagetitle">
      <h1>Detail Capaian TBS Internal</h1>
    </div>


    <div class="row">
      <div class="col-lg-12">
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
            <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#keterangan">HKE</button>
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

          <div class="col-md-1">
            <div class="input-group">
              <span class="input-group-text" id="indown">Detail</span>
              <span class="input-group-text">
                <a id="download2" name="download2"><img src="../img/excel-icon.png" class="fa-align-center" style="cursor:pointer; width:20px; height:20px"></a></span>
            </div>
          </div>
          <?php //} 
          ?>
        </form>
      </div>
    </div>
  </section>
  <div class="modal fade" id="keterangan" tabindex="-1">
     <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Hari Kerja Efektif Tahun <?php echo $thn1 ?>
            <span style="margin-left:20px">
              <a id="download_hke" name="download_hke"><img src="../img/excel-icon.png" class="fa-align-center" style="cursor:pointer; width:20px; height:20px"></a>
            </span>
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="table-responsive">
            <table id="ss" class="table-hover table-bordered" width="100%">
              <thead>
                <tr>
                  <th style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center;background:#CCCCCC">Periode</th>
                  <th style="vertical-align:middle;text-align:center;background:#CCCCCC">Hari<br>Sebulan</th>
                  <th style="vertical-align:middle;text-align:center;background:#CCCCCC">Hari<br>Efektif<br>Sebulan</th>
                  <th style="vertical-align:middle;text-align:center;background:#CCCCCC">Minggu<br><?php echo '&' ?><br>Libur</th>
                  <?php for ($i = 1; $i <= 31; $i++) { ?>
                    <th style="vertical-align:middle;text-align:center;background:
                    <?php if ($i == str_replace('tgl', '', $ptg1)) {
                      echo '#0F9';
                    } else {
                      echo '#CCCCCC';
                    } ?>"><?php echo $i ?></th>
                  <?php } ?>
                </tr>
              </thead>
              <tr>
                <?php
                $m = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' ");
                $x = mysqli_num_rows($m);
                $minggu_libur = $terpakai_hke_bi = $sisa_hke = 0;
                for ($i = 1; $i <= $x; $i++) {
                  $hml = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and (ket='M' or ket='L') ");
                  while ($ta = mysqli_fetch_array($hml)) {
                    $mlsb += $ta['tgl'];
                  }
                }

                for ($i = 1; $i <= $w0; $i++) {
                  $hmi = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$i' ");
                  while ($m = mysqli_fetch_array($hmi)) {
                    if ($m['ket'] == !'M' or $m['ket'] == !'L') {
                      $terpakai_hke_bi++;
                    } else {
                      $terpakai_hke_bi = $terpakai_hke_bi;
                    }
                  }
                }

                for ($i = 31; $i >= $w0 + 1; $i--) {
                  $hms = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$i' ");
                  while ($m = mysqli_fetch_array($hms)) {
                    if ($m['ket'] == !'M' or $m['ket'] == !'L') {
                      $sisa_hke_bi++;
                    } else {
                      $sisa_hke_bi = $sisa_hke_bi;
                    }
                  }
                }

                for ($i = 1; $i <= $x; $i++) {
                  $hml = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$i' ");
                  while ($y = mysqli_fetch_array($hml)) {
                    if ($y['ket'] == 'M' or $y['ket'] == 'L') {
                      $minggu_libur = $minggu_libur + 1;
                    } else {
                      $minggu_libur = $minggu_libur;
                    }
                  }
                }
                $hke_bi = $x - $minggu_libur;
                //=======================================================================================
                $hke_sbl = $tw = $the = $tlm = 0;
                for ($i = 1; $i <= 12; $i++) {
                  if ($i == 10) {
                    $nb = 'OKTOBER';
                  } elseif ($i == 11) {
                    $nb = 'NOVEMBER';
                  } elseif ($i == 12) {
                    $nb = 'DESEMBER';
                  } else {
                    $nb = bulan_angka($i);
                  }
                  // $lm = 0;
                  // for ($s = 1; $s <= $x; $s++) {
                    $sl = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$i' ");
                    $w = mysqli_num_rows($sl);
                  //   $bd = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$i' and tgl='$s' ");
                  //   while ($y = mysqli_fetch_array($bd)) {
                  //     if ($y['ket'] == 'M' || $y['ket'] == 'L') {
                  //       $lm = $lm + 1;
                  //     } else {
                  //       $lm = $lm;
                  //     }
                  //   }
                  // }
                  $f = mysqli_query($conn, "SELECT count(ket) as jumlah FROM db_tgl WHERE tahun='$thn1' and periode='$i' and ket IN('L','M') ");
                  $fetch_count=mysqli_fetch_assoc($f);
                  $lm =$fetch_count['jumlah'];
                  
                  $he = $w - $lm;
                  $tw += $w;
                  $the += $he;
                  $tlm += $lm;
                  if ($i <= ($bln1 - 1)) {
                    $hke_sbl += $he;
                  } else {
                    $hke_sbl = $hke_sbl;
                  }
                  if ($i == $bln1) {
                    $bg = '#0F9';
                  } else {
                    $bg = '#FFF';
                  }
                ?>
                  <td class="td" style="position:sticky;left:0;z-index:2;text-align:left; background:<?php echo $bg ?>"><?php echo $nb ?></td>
                  <td class="td" style="text-align:center; background:<?php echo $bg ?>"><?php echo $w ?></td>
                  <td class="td" style="text-align:center; background:<?php echo $bg ?>"><?php echo $he ?></td>
                  <td class="td" style="text-align:center; background:<?php echo $bg ?>"><?php echo $lm ?></td>
                  <?php
                  $sh = 0;
                  for ($it = 1; $it <= 31; $it++) {
                    $bd = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$i' and tgl='$it' ");
                    if (mysqli_num_rows($bd) == 0) {
                      $it1 = '';
                    } else {
                      while ($y = mysqli_fetch_array($bd)) {
                        $it1 = $y['ket'];
                        if ($y['ket'] == '') {
                          $sh = $sh;
                        } else {
                          $sh = $sh + 1;
                        }
                      }
                    }

                    if ($i == $bln1 and $it <= str_replace('tgl', '', $ptg1) and ($it1 == !'M' or $it1 == !'L')) {
                      $bg2 = '#0F9';
                      $sh = $sh + 1;
                    } elseif ($it1 == 'M' or $it1 == 'L') {
                      $bg2 = '#FC6';
                      $sh = $sh - 1;
                    } else {
                      $bg2 = '';
                      $sh = $sh;
                    }

                    if ($it1 == '' and $i == $bln1 and $it <= str_replace('tgl', '', $ptg1)) {
                      $sh1 = $sh;
                    } else {
                      $sh1 = $it1;
                    }
                  ?>
                    <td style="text-align:center; background:<?php echo $bg2 ?>"><?php echo $sh1 ?></td>
                  <?php } ?>
              <tr>
              <?php } ?>
              <td class="td" align="center" style="position:sticky;left:0;z-index:2;background:#FF9">Total Setahun</td>
              <td class="td" align="center" style="background:#FF9"><?php echo $tw ?></td>
              <td class="td" align="center" style="background:#FF9"><?php echo $the ?></td>
              <td class="td" align="center" style="background:#FF9"><?php echo $tlm ?></td>
              <td class="td" align="center" style="background:#FF9" colspan="31"></td>
              <tr>
                <td class="td" align="center" colspan="2">Sisa HKE Bi</td>
                <td class="td" align="center" colspan="2"><?php echo $hke_bi . ' - ' . $terpakai_hke_bi . ' = ' . ($hke_bi - $terpakai_hke_bi) . ' hari'; ?></td>
                <td class="td" align="center" colspan="31"></td>
              <tr>
                <td class="td" align="center" colspan="2">Sisa HKE sdBi</td>
                <td class="td" align="center" colspan="2"><?php echo $the . ' - ' . ($hke_sbl + $terpakai_hke_bi) . ' = ' . ($the - ($hke_sbl + $terpakai_hke_bi)) . ' hari'; ?></td>
                <td class="td" align="center" colspan="31"></td>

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

  <section id="data_content">

  </section>
</div>


<script>
  $(document).ready(function() {
    changeURL("tbl_prod_int");
    $("#load").fadeIn();
    var pu = $("#pu").val();
    var pi = $("#pi").val();
    var pl = $("#pl").val();
    console.log(pu);
    $.ajax({
      type: 'get',
      url: 'produksi_tbs/ajax/ajax_prod_int.php',
      data: 'pu=' + pu + '&pi=' + pi + '&pl=' + pl,
      success: function(data) {
        $("#load").fadeOut();
        $('#data_content').html(data);
      }
    });

  });
  $('#submit').click(function() {
    changeURL("tbl_prod_int");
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
      url: 'produksi_tbs/ajax/ajax_prod_int.php',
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
    $('#download').click(function() {
      var pu = $("#pu").val();
      var pi = $("#pi").val();
      var pl = $("#pl").val();
      f = document.getElementById('export').value;
      if (f == '') {
        document.getElementById('export').focus();
      } else {
        var url = 'produksi_tbs/excel/excel_tbl_prod_int?pu=' + pu + '&pi=' + pi + '&pl=' + pl + '&ep=' + f;
        window.location.href = url;
      }
    });

    $('#download2').click(function() {
      var pu = $("#pu").val();
      var pi = $("#pi").val();
      var pl = $("#pl").val();
      f = document.getElementById('export').value;
      if (f == '') {
        document.getElementById('export').focus();
      } else {
        var url = 'produksi_tbs/excel/excel_tbl_prod_int_detail?pu=' + pu + '&pi=' + pi + '&pl=' + pl + '&ep=' + f;
        window.location.href = url;
      }
    });

    $('#download_hke').click(function() {
      var pi = $("#pi").val();
      var url = 'produksi_tbs/excel/excel_tbl_prod_int_hke?pi=' + pi;
      window.location.href = url;
    });

  });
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