<?php
include '../conn.php';
include '../fungsi_new.php';
$time_sekarang = time();

if (!isset($_GET['pu']) || $_GET['pu'] == '') {
  $pu = '';
} else {
  $pu = $_GET['pu'];
}
if (isset($_GET['view']) == '') {
  $view = 'BGA';
} else {
  $view = $_GET['view'];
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
$thn2 = $thn1 - 1; //$thn2 = substr($pl,0,4);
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
$bln2 = $bln1 - 1;
$tsdhi = sdhi($w0);
$bl = 'b' . $bln2;
$sbl = sdbl($bln1);

$div = array();
$tgl = array();
$tahun_sekarang = date('Y');
$rd = mysqli_query($conn_master, "SELECT nama_unit as nama_region FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND LEFT(nama_unit,4)='$pu' AND kelompok='Divisi' AND status = 'Y';");
while ($d = mysqli_fetch_array($rd)) {
  array_push($div, array("div" => $d['nama_region']));
}
// ----------
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE periode='$bln1'");
for ($ms = 1; $ms <= $w0; $ms++) {
  // $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE periode='$bln1' and tgl='$ms' ");
  while ($fr = mysqli_fetch_array($fr0)) {
    if ($fr['tgl'] == $ms) {
      $ml = $fr['ket'];
    }
  }
  if ($ml == 'M' or $ml == 'L') {
    $mc = '#CFF';
  } else {
    $mc = '';
  }
  array_push($tgl, array("lnk_tgl" => 'tgl' . $ms, "plh_tgl" => $ms, "ml" => $ml));
}

$xsum = esum_SQL($pu);
$result = array();
$field_harian = "b.tahun, b.periode, a.nama_provinsi as id_lokasi,a.cluster_region, a.class, a.nama_region as id_region,a.kelompok,a.status as status_region, b.estate, b.status, b.kadvel, b.tt, b.blok,  b.luastm, b.luaspn,b.id_detail, b.detail,b.tgl1,b.tgl2,b.tgl3,b.tgl4,b.tgl5,b.tgl6,b.tgl7,b.tgl8,b.tgl9,b.tgl10,b.tgl11,b.tgl12,b.tgl13,b.tgl14,b.tgl15,b.tgl16,b.tgl17,b.tgl18,b.tgl19,b.tgl20,b.tgl21,b.tgl22,b.tgl23,b.tgl24,b.tgl25,b.tgl26,b.tgl27,b.tgl28,b.tgl29,b.tgl30,b.tgl31,b.total";

$rg = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_pusingan_blok b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.estate='$xsum' group by tahun,periode,estate,kadvel,blok,id_detail ");
while ($f = mysqli_fetch_array($rg)) {
  array_push($result, array(
    'blok' => $f['blok'],
    'kadvel' => $f['kadvel'],
    'tt' => $f['tt'],
    'luaspanen' => $f['luaspn'],
    'id_detail' => $f['id_detail'],
    'tgl1' => $f['tgl1'],
    'tgl2' => $f['tgl2'],
    'tgl3' => $f['tgl3'],
    'tgl4' => $f['tgl4'],
    'tgl5' => $f['tgl5'],
    'tgl6' => $f['tgl6'],
    'tgl7' => $f['tgl7'],
    'tgl8' => $f['tgl8'],
    'tgl9' => $f['tgl9'],
    'tgl10' => $f['tgl10'],
    'tgl11' => $f['tgl11'],
    'tgl12' => $f['tgl12'],
    'tgl13' => $f['tgl13'],
    'tgl14' => $f['tgl14'],
    'tgl15' => $f['tgl15'],
    'tgl16' => $f['tgl16'],
    'tgl17' => $f['tgl17'],
    'tgl18' => $f['tgl18'],
    'tgl19' => $f['tgl19'],
    'tgl20' => $f['tgl20'],
    'tgl21' => $f['tgl21'],
    'tgl22' => $f['tgl22'],
    'tgl23' => $f['tgl23'],
    'tgl24' => $f['tgl24'],
    'tgl25' => $f['tgl25'],
    'tgl26' => $f['tgl26'],
    'tgl27' => $f['tgl27'],
    'tgl28' => $f['tgl28'],
    'tgl29' => $f['tgl29'],
    'tgl30' => $f['tgl30'],
    'tgl31' => $f['tgl31']
  ));
}
//echo json_encode($result);
?>
<style>
  :root {
    --col1-width: 0;
    --col2-width: 0;
    --col3-width: 0;
    --col4-width: 0;
    --col5-width: 0;
  }

  .fixed-header {
    position: sticky;
    top: 0;
    z-index: 1;
    background-color: #fff;
    /* You can adjust the background color as needed */
    box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1);
    /* Optional: Add a shadow for a visual effect */
  }

  .td1 {
    position: sticky;
    left: 0;
    z-index: 0;
    vertical-align: middle;
    text-align: center;
    background-color: #FFF;
    border-color: #FFF;
    width: var(--col1-width);
  }

  .td2 {
    position: sticky;
    left: var(--col1-width);
    z-index: 0;
    vertical-align: middle;
    text-align: left;
    background-color: #FFF;
    width: var(--col2-width);
  }

  .td3 {
    position: sticky;
    left: calc(var(--col1-width) + var(--col2-width));
    z-index: 0;
    vertical-align: middle;
    text-align: center;
    background-color: #FFF;
    width: var(--col3-width);
  }

  .td4 {
    position: sticky;
    left: calc(var(--col1-width) + var(--col2-width) + var(--col3-width));
    z-index: 0;
    vertical-align: middle;
    text-align: center;
    background-color: #FFF;
    width: var(--col4-width);
  }

  .td5 {
    position: sticky;
    left: calc(var(--col1-width) + var(--col2-width) + var(--col3-width) + var(--col4-width));
    z-index: 0;
    vertical-align: middle;
    text-align: center;
    background-color: #FFF;
    width: var(--col5-width);
  }

  .blok {
    position: sticky;
    left: 0;
    z-index: 0;
    vertical-align: middle;
    text-align: center;
    background-color: #f4f4f4;
    width: var(--col1-width);
  }

  .kvl {
    position: sticky;
    left: var(--col1-width);
    z-index: 0;
    vertical-align: middle;
    text-align: left;
    background-color: #f4f4f4;
    width: var(--col2-width);
  }

  .tt {
    position: sticky;
    left: calc(var(--col1-width) + var(--col2-width));
    z-index: 0;
    vertical-align: middle;
    text-align: center;
    background-color: #f4f4f4;
    width: var(--col3-width);
  }

  .luas {
    position: sticky;
    left: calc(var(--col1-width) + var(--col2-width) + var(--col3-width));
    z-index: 0;
    vertical-align: middle;
    text-align: center;
    background-color: #f4f4f4;
    width: var(--col4-width);
  }

  .ket {
    position: sticky;
    left: calc(var(--col1-width) + var(--col2-width) + var(--col3-width) + var(--col4-width));
    z-index: 0;
    vertical-align: middle;
    text-align: center;
    background-color: #f4f4f4;
    width: var(--col5-width);
  }

  @media (min-width: 320px) {
    .table-responsive {
      /* width: 100%; */
      overflow-x: auto;
      max-height: 130vh;
    }
  }

  @media (min-width: 375px) {
    .table-responsive {
      overflow-x: auto;
      max-height: 130vh;
    }

  }

  @media (min-width: 425px) {
    .table-responsive {
      overflow-x: auto;
      max-height: 130vh;
    }
  }


  @media (min-width: 768px) {
    .table-responsive {
      overflow-x: auto;
      max-height: 135vh;
    }
  }


  @media (min-width: 992px) {
    .table-responsive {
      overflow-x: auto;
      max-height: 135vh;
    }
  }


  @media (min-width: 1024px) {
    .table-responsive {
      overflow-x: auto;
      max-height: 140vh;
    }
  }

  @media (min-width: 1200px) {
    .table-responsive {
      overflow-x: auto;
      max-height: 140vh;
    }
  }


  @media (min-width: 1400px) {
    .table-responsive {
      overflow-x: auto;
      max-height: 145vh;
    }
  }
</style>
<div class="content">
  <div id="overlay">
    <div class="cv-spinner">
      <span id="spinner" class="spinner"></span>
      <span id="progress-text">0%</span>
    </div>
  </div>
  <section class="mt-5">
    <div class="pagetitle">
      <h1>Pusingan Panen per Blok</h1>
    </div><!-- End Page Title -->

    <div class="row">
      <div class="col-lg-12">
        <!-- Browser Default Validation -->
        <form action="javascript:void(0);" class="row g-2" id="form-data" enctype="multipart/form-data" method="get">
          <div class="col-md-4">
            <div class="input-group">
              <span class="input-group-text">Group</span>
              <select name="group" id="group" class="form-control select2bs4">
                <option value="<?php echo $pu ?>"><?php echo uk($pu) ?></option>
                <option value="BGA">BGA</option>
                <?php
                $tahun_sekarang = date('Y');
                echo '<optgroup label="LOKASI" >';
                $q2 = mysqli_query($conn_master, "SELECT nama_provinsi as nama_region FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate' AND status = 'Y' GROUP BY nama_provinsi ORDER BY id");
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
                $q2 = mysqli_query($conn_master, "SELECT class as nama_region FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate' AND status = 'Y' GROUP BY class ORDER BY id");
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
                $q2 = mysqli_query($conn_master, "SELECT nama_region FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate' AND status = 'Y' GROUP BY nama_region ORDER BY id");
                while ($r = mysqli_fetch_array($q2)) {
                  if ($pu == $r['nama_region']) {
                    $f = 'disabled';
                  } else {
                    $f = '';
                  }
                  echo '<option value=' . $r['nama_region'] . ' data-subtext=' . $r['nama_region'] . " $f>" . uk($r['nama_region']) . '</option>';
                }
                echo '</optgroup>';
                // echo '<optgroup label="AREA" >';
                // $q2 = mysqli_query($conn, "select * from db_region where rank='AREA' ");
                // while ($r = mysqli_fetch_array($q2)) {
                //   if ($pu == $r['nama_region']) {
                //     $f = 'disabled';
                //   } else {
                //     $f = '';
                //   }
                //   echo '<option value=' . $r['nama_region'] . ' data-subtext=' . $r['nama_region'] . " $f>" . uk($r['nama_region']) . '</option>';
                // }
                // echo '</optgroup>';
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
              <span class="input-group-text">Unit Kerja</span>
              <select name="pu" id="pu" class="form-control select2bs4">
                <?php

                echo '</optgroup>';
                $tahun_sekarang = date('Y');
                if ($pu == 'BGA') {
                  $rg = mysqli_query($conn_master, "SELECT nama_unit as nama_region  FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate'  AND status = 'Y'");
                } elseif ($pu == 'KALTENG' or $pu == 'KALBAR'  or $pu == 'RIAU') {
                  $rg = mysqli_query($conn_master, "SELECT nama_unit as nama_region  FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND nama_provinsi='$pu' AND kelompok='Estate'  AND status = 'Y'");
                } elseif (substr($pu, 0, 3) == 'MDO') {
                  $rg = mysqli_query($conn_master, "SELECT nama_unit as nama_region  FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND class='$pu' AND kelompok='Estate' AND status = 'Y'");
                } elseif (substr($pu, 0, 3) == 'REG') {
                  $rg = mysqli_query($conn_master, "SELECT nama_unit as nama_region  FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND nama_region='$pu' AND kelompok='Estate' AND status = 'Y'");
                } elseif (substr($pu, 0, 3) <> 'BGA' or substr($pu, 0, 3) <> 'REG' or substr($pu, 0, 3) <> 'Are' or substr($pu, 0, 3) <> 'KAL' or substr($pu, 0, 3) <> 'RIA') {
                  $rg = mysqli_query($conn_master, "SELECT nama_unit as nama_region  FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND LEFT(nama_unit, 4) = '$pu' AND kelompok='Estate' AND status = 'Y'");
                }



                foreach ($rg as $k => $r) {
                  if ($k == 0) {
                    $f = 'selected';
                  } else {
                    $f = '';
                  }
                  echo "<option value=" . $r['nama_region'] . " data-subtext=" . $r['nama_region'] . " $f>" . uk($r['nama_region']) . "</option>";
                }

                ?>
              </select>
            </div>
          </div>

          <div class="col-md-3">
            <div class="input-group">
              <span class="input-group-text" id="inputGroupPrepend2">Tanggal Laporan</span>
              <input type="text" name="pi" id="pi" class="form-select" value="<?php echo $pi ?>" maxlength="10" readonly />
            </div>
          </div>


          <div class="col-1">
            <button id="ganti" class="btn btn-primary">Kalkulasi</button>
          </div>


          <div class="col-md-2">
            <div class="input-group">
              <span class="input-group-text" id="inputGroupPrepend2">Group</span>
              <select name="view" id="view" class="form-select" aria-describedby="inputGroupPrepend2">
                <option value="<?php echo $view ?>" selected><?php echo uk($view) ?></option>
                <?php $q2 = mysqli_query($conn, "select * from db_region where em='BGA' or em='REGION' or em='ESTATE' or (em='DIVISI' and kkr='AKTIF') ");
                while ($data = mysqli_fetch_array($q2)) {
                  if ($view == $data['nama_region']) {
                    $f = 'disabled';
                  } else {
                    $f = '';
                  }
                  echo "<option value=" . $data['nama_region'] . " $f>" . uk($data['nama_region']) . "</option>";
                } ?>
              </select>
              <span class="input-group-text">
                <a id="download" name="download"><img src="../img/excel-icon.jpeg" class="fa-align-center" style="cursor:pointer; width:20px; height:20px"></a>
              </span>
            </div>
          </div>

        </form>
      </div>
    </div>

    <div class="modal fade" id="form_unit" tabindex="-1">
      <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Pilih Unit</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">

            <div style="padding-top: 3px;">
              <div class="table_wrapper2">
                <div class="tableFixHead2">
                  <table class="table datatable" id="table-modal">
                    <thead>
                      <th style="position: sticky;text-align:center; background-color:#FF8080;">No</th>
                      <th style="text-align:center; background-color:#FF8080;">Lokasi</th>
                      <th style="text-align:center; background-color:#FF8080;">Region</th>
                      <th style="text-align:center; background-color:#FF8080;">Area</th>
                      <th style="text-align:center; background-color:#FF8080;">Unit</th>
                    </thead>
                    <tbody>

                      <?php $n = 1;
                      $mn2 = mysqli_query($conn, "SELECT * FROM db_region WHERE rank='ESTATE' ");
                      while ($mn = mysqli_fetch_array($mn2)) {
                        if ($mn['lokasi'] == $user_name or $mn['rg'] == $user_name or $mn['ar'] == $user_name) {
                          $bgr = '#AFF';
                        } else {
                          $bgr = '';
                        }
                      ?>
                        <tr class="cari-unit" nama-unit="<?php echo $mn['nama_region'] ?>" style="cursor:pointer;height:10px">
                          <td scope="row" style="vertical-align:middle" align="center"><?php echo $n++; ?></td>
                          <td scope="row" style="vertical-align:middle" align="center"><?php echo $mn['lokasi']; ?></td>
                          <td scope="row" style="vertical-align:middle" align="center"><?php echo $mn['rg']; ?></td>
                          <td scope="row" style="vertical-align:middle" align="center"><?php echo uk($mn['ar']); ?></td>
                          <td scope="row" style="vertical-align:middle; background:<?php echo $bgr ?>" align="center"><?php echo $mn['nama_region']; ?></td>
                        </tr>
                      <?php } ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div><!-- End Disabled Backdrop Modal-->
  </section>


  <section class="section">
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-body" id="tabledata">
            <!-- <div id="#tabledata"> -->

          </div>

        </div>
      </div>
    </div>
  </section>
</div>


<?php
function max_Array($array, $keyToSearch)
{
  $currentMax = NULL;
  foreach ($array as $arr) {
    foreach ($arr as $key => $value) {
      if ($key == $keyToSearch && ($value >= $currentMax)) {
        $currentMax = $value;
      }
    }
  }

  return $currentMax;
}
?>

<script>
  $(document).ready(function() {
    changeURL('tbl_pn_pusingan_blok')
    // getData()

    $('body').on('click', '#ganti', function(event) {
      changeURL('tbl_pn_pusingan_blok')
      getData()
    });

    function getData() {
      // Tampilkan overlay saat pertama kali tombol di-klik
      $("#overlay").fadeIn(300, function() {
        var progressText = document.getElementById('progress-text');
        progressText.textContent = '0%'; // Set progres ke 0%

        // Ambil data dari form dan serialize ke dalam format yang bisa dikirimkan
        const form = $('#form-data');
        const formData = {};
        const serializedData = form.serializeArray();
        serializedData.forEach(item => {
          formData[item.name] = item.value;
        });

        console.log(formData);

        // Inisialisasi variabel untuk progres
        var startTime = Date.now();
        var totalTime = 50000; // Total waktu untuk mencapai 100% (misalnya 3 detik)
        var interval = 100; // Interval pembaruan progres (ms)

        // Update progres setiap interval
        var progressInterval = setInterval(function() {
          var elapsedTime = Date.now() - startTime; // Waktu yang telah berlalu
          var percentComplete = Math.min((elapsedTime / totalTime) * 100, 100); // Hitung persentase
          progressText.textContent = Math.round(percentComplete) + '%'; // Update teks progres

          if (elapsedTime >= totalTime) {
            clearInterval(progressInterval); // Hentikan interval setelah waktu selesai
          }
        }, interval);

        // Lakukan permintaan AJAX
        $.ajax({
          type: 'get',
          url: 'harvesting/ajax/ajax_pusingan_blok.php',
          data: formData,
          success: function(data) {
            console.log(data);
            $('#tabledata').html(data); // Menampilkan data di tabel

            // Setelah data diterima, pastikan progres menunjukkan 100%
            progressText.textContent = '100%';

            // Sembunyikan overlay setelah data ditampilkan
            setTimeout(function() {
              $("#overlay").fadeOut(300);
            }, 500);

            // Menyesuaikan lebar kolom setelah data ditampilkan
            const tableContainer = document.querySelector('.table-responsive');
            const dataTable = document.getElementById('example');
            const tableHead = dataTable.querySelector('thead');

            tableContainer.addEventListener('scroll', () => {
              const scrollTop = tableContainer.scrollTop;
              if (scrollTop > 0) {
                tableHead.classList.add('fixed-header');
              } else {
                tableHead.classList.remove('fixed-header');
              }
            });

            const col1Width = document.querySelector('.blok').offsetWidth;
            const col2Width = document.querySelector('.kvl').offsetWidth;
            const col3Width = document.querySelector('.tt').offsetWidth;
            const col4Width = document.querySelector('.luas').offsetWidth;
            const col5Width = document.querySelector('.ket').offsetWidth;
            document.documentElement.style.setProperty('--col1-width', `${col1Width}px`);
            document.documentElement.style.setProperty('--col2-width', `${col2Width}px`);
            document.documentElement.style.setProperty('--col3-width', `${col3Width}px`);
            document.documentElement.style.setProperty('--col4-width', `${col4Width}px`);
            document.documentElement.style.setProperty('--col5-width', `${col5Width}px`);
          },
          error: function(error) {
            console.error(error);
            // Jika error, sembunyikan overlay
            setTimeout(function() {
              $("#overlay").fadeOut(300);
            }, 300);
          }
        });
      });
    }


    // ====================================================================
    function ajaxFunctions(params) {
      changeURL('tbl_pn_pusingan_blok')
      const form = $('#form-data');
      const formData = {};
      const serializedData = form.serializeArray();
      serializedData.forEach(item => {
        formData[item.name] = item.value;
      });

      // Tambahkan nilai value ke dalam objek formData
      formData['pu2'] = params;
      console.log(formData);
      $("#overlay").fadeIn(300, function() {
        var progressText = document.getElementById('progress-text');
        progressText.textContent = '0%';

        $.ajax({
          type: 'get',
          url: 'ajax/harvesting/ajax_pusingan_blok.php',
          data: formData,
          success: function(data) {
            console.log('DATA', data);
            $('#tabledata').html(data);
            setTimeout(function() {
              $("#overlay").fadeOut(300);
            }, 500);
            const tableContainer = document.querySelector('.table-responsive');
            const dataTable = document.getElementById('example');
            const tableHead = dataTable.querySelector('thead');

            tableContainer.addEventListener('scroll', () => {
              const scrollTop = tableContainer.scrollTop;
              if (scrollTop > 0) {
                tableHead.classList.add('fixed-header');
              } else {
                tableHead.classList.remove('fixed-header');
              }
            });

            const col1Width = document.querySelector('.blok').offsetWidth;
            const col2Width = document.querySelector('.kvl').offsetWidth;
            const col3Width = document.querySelector('.tt').offsetWidth;
            const col4Width = document.querySelector('.luas').offsetWidth;
            const col5Width = document.querySelector('.ket').offsetWidth;
            document.documentElement.style.setProperty('--col1-width', `${col1Width}px`);
            document.documentElement.style.setProperty('--col2-width', `${col2Width}px`);
            document.documentElement.style.setProperty('--col3-width', `${col3Width}px`);
            document.documentElement.style.setProperty('--col4-width', `${col4Width}px`);
            document.documentElement.style.setProperty('--col5-width', `${col5Width}px`);
          },
          error: function(error) {
            console.error(error);
            // Hide the overlay with fadeOut animation on error
            setTimeout(function() {
              $("#overlay").fadeOut(300);
            }, 300);
          },
          xhr: function() {
            var xhr = new window.XMLHttpRequest();
            xhr.addEventListener("progress", function(evt) {
              if (evt.lengthComputable) {
                // Calculate and update the progress percentage
                var percentComplete = (evt.loaded / evt.total) * 100;
                progressText.textContent = Math.round(percentComplete) + '%'; // Update the progress text
              }
            }, false);
            return xhr;
          }
        });
      });
    }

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
      var pu = $("#group").val();
      var pi = $("#pi").val();
      var dateComponents = pi.split("-");
      var day = parseInt(dateComponents[0], 10);
      var month = parseInt(dateComponents[1], 10) - 1;
      var year = parseInt(dateComponents[2], 10);
      var parsedDate = new Date(year, month, day);
      parsedDate.setDate(parsedDate.getDate() - 1);
      var pl = ("0" + parsedDate.getDate()).slice(-2) + "-" + ("0" + (parsedDate.getMonth() + 1)).slice(-2) + "-" + parsedDate.getFullYear();

      $('#region').val(pu)
      $('#tgl_hi').val(pi)
      $('#tgl_hl').val(pl)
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
  })

  $("#group").change(function() {
    $('#pu').html('');
    var group = $('#group').val();
    console.log('GROUP', group);
    $.ajax({
      type: 'get',
      url: 'harvesting/ajax/getUnit.php',
      data: 'group=' + group,
      success: function(data) {
        $('#pu').html(data);
      }
    });
  });
</script>

<script>
  $(document).on('click', '.cari-unit', function(e) {
    var lk = $(this).attr('nama-unit');
    $('#pu').val(lk);
    $('#pu').value = lk;
    $('#form_unit').modal('hide');
  })
</script>

<script type="text/javascript">
  $(document).ready(function() {
    $('#download').click(function() {
      pi = document.getElementById('pi').value;
      view = document.getElementById('view').value;
      var url = "harvesting/excel/excel_tbl_pn_pusingan_blok_format_xlsx?view=" + view + "&pi=" + pi;
      window.location.href = url;
    });
  });
</script>

<script>
  $(document).ready(function() {
    var table = $('#example').DataTable({
      "aLengthMenu": [
        [10, 25, 50, 100, -1],
        [10, 25, 50, 100, "All"]
      ],
      "iDisplayLength": 50,
      bSort: false,
      // fixedColumns: true,
      // fixedColumns: {
      //   left: 5
      // },
      // fixedHeader: {
      //   header: true,
      //   footer: true
      // }
    });

    //var oTable = $('#example').dataTable();
    //new FixedHeader( oTable, { "bottom": true } );

    //var oTable2 = $('#example2').dataTable();
    //new FixedHeader( oTable2, { "bottom": true } );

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

<script type="text/javascript">
  //$(document).ready(function(){ $("#pi, #pl").datepicker({buttonImageOnly: true, changeMonth: true, changeYear: true, dateFormat: "dd-mm-yy"}); })
  $(document).ready(function() {
    $("#pi").datepicker({
      dateFormat: "dd-mm-yy",
      changeMonth: true,
      changeYear: true,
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
    });
  });
</script>
<script>
  $(document).ready(function() {
    var table = $('#table-modal').DataTable({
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
        left: 5
      },
      fixedHeader: {
        header: true,
        footer: true
      }
    });
  });
  $(function() {
    $('.select2').select2()
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    })
  });
</script>
<script>
  const tableContainer = document.querySelector('.table-responsive');
  const dataTable = document.getElementById('example');
  const tableHead = dataTable.querySelector('thead');

  tableContainer.addEventListener('scroll', () => {
    const scrollTop = tableContainer.scrollTop;
    if (scrollTop > 0) {
      tableHead.classList.add('fixed-header');
    } else {
      tableHead.classList.remove('fixed-header');
    }
  });
</script>