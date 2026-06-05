<?php

$query = isset($_GET['query']) ? $_GET['query'] : '';

$all_menu = [
  ['icon' => 'daily_logo.png', 'name' => 'Daily Productivity', 'content' => 'Laporan harian produksi, management panen, kualitas, pengolahan, performance & curah hujan.', 'url' => 'https://dashboard.bumitama.com/daily_report', 'folder_utama' => 'Estate', 'share_general' => 'Yes', 'dept' => 'PDR', 'pic' => 'Abdul Aziz', 'last_update' => ''],

  ['icon' => 'monthly_logo.png', 'name' => 'Monthly Report', 'content' => 'Kompilasi Laporan bulanan operasional meliputi: Productivity, Yield Enhancement, Crop Recovery, People & Cost Managed, Mill & Traksi Performance.', 'url' => 'https://dashboard.bumitama.com/monthly_report', 'folder_utama' => 'Estate', 'share_general' => 'Yes', 'dept' => 'PDR', 'pic' => 'Abdul Aziz', 'last_update' => ''],

  ['icon' => 'gip_logo.png', 'name' => 'GIP', 'content' => 'Laporan hasil inspeksi atau patroli di lapangan dan follwup hasil temuan audit.', 'url' => 'https://dashboard.bumitama.com/gip', 'folder_utama' => 'Estate', 'share_general' => 'Yes', 'dept' => 'ADP', 'pic' => 'M. Nursani', 'last_update' => ''],

  ['icon' => 'oss_logo.png', 'name' => 'OSS Agronomy', 'content' => 'Kompilasi laporan harian dan bulanan pekerjaan perawatan, bahan dan kontrak Estate.', 'url' => 'https://dashboard.bumitama.com/oss', 'folder_utama' => 'Estate', 'share_general' => 'Yes', 'dept' => 'PDR', 'pic' => 'Abdul Aziz', 'last_update' => ''],

  ['icon' => 'repository_logo.png', 'name' => 'BGA Repository', 'content' => 'Platform knowledge yang berisi tentang kumpulan SOP, Memo, Petunjuk Kerja dan Informasi penting lainnya.', 'url' => 'https://repository.bumitama.com/', 'folder_utama' => 'General', 'share_general' => 'Yes', 'dept' => 'CPCI', 'pic' => 'Abid Zulfikar', 'last_update' => ''],

  ['icon' => 'jangkom_logo.png', 'name' => 'Jangkos & Kompos', 'content' => 'Monitoring pengiriman, penerimaan & aplikasi jangkos / kompos', 'url' => 'https://dashboard.bumitama.com/docket', 'folder_utama' => 'Traksi', 'share_general' => 'Yes', 'dept' => 'Traksi', 'pic' => 'Yogi Akbar', 'last_update' => ''],

  ['icon' => 'lhpp_logo.png', 'name' => 'LHPP Online', 'content' => 'Laporan harian pengolahan produksi mill', 'url' => 'https://dashboard.bumitama.com/lhpp', 'folder_utama' => 'Mill', 'share_general' => 'Yes', 'dept' => 'Mill', 'pic' => 'Timoria Sani', 'last_update' => ''],

  ['icon' => 'bima_logo.png', 'name' => 'BIMA', 'content' => 'Monitoring progres kerja, kondisi areal, issue operasional yang di display dengan peta.', 'url' => 'https://gismaps.bumitama.com/', 'folder_utama' => 'GPN', 'share_general' => 'No', 'dept' => 'GPN', 'pic' => 'I Putu Agus	', 'last_update' => ''],

  ['icon' => 'carlog_logo.png', 'name' => 'Carlog Mobile', 'content' => 'Laporan aktivitas pekerjaan driver berikut dengan output dan premi yang diperoleh.', 'url' => 'https://dashboard.bumitama.com/carlog', 'folder_utama' => 'Traksi', 'share_general' => 'No', 'dept' => 'Traksi', 'pic' => 'Rochmad Kusmono', 'last_update' => ''],

  ['icon' => 'fuel_logo.png', 'name' => 'Fuel Monitoring', 'content' => 'Laporan permintaan, pengeluaran dan rasio pemakaian bahan bakar di operasional.', 'url' => 'https://dashboard.bumitama.com/daily_report/bfm', 'folder_utama' => 'Traksi', 'share_general' => 'No', 'dept' => 'Traksi', 'pic' => 'Shofi Mubarok', 'last_update' => ''],

  ['icon' => 'calibration_logo.png', 'name' => 'Calibration System', 'content' => 'System aplikasi yang digunakan untuk mencatat rasio kalibrasi kendaraan/alat berat dan mesin.', 'url' => 'https://dashboard.bumitama.com/kalibrasi', 'folder_utama' => 'Traksi', 'share_general' => 'No', 'dept' => 'Traksi', 'pic' => 'Shofi Mubarok', 'last_update' => ''],

  ['icon' => 'fleet_logo.png', 'name' => 'Fleet Management System	', 'content' => 'System Tracking dan Monitoring Kendaraan / Alat Berat.', 'url' => 'https://bumitama.inovatrack.com', 'folder_utama' => 'Traksi', 'share_general' => 'No', 'dept' => 'Traksi', 'pic' => 'Shofi Mubarok', 'last_update' => ''],

  ['icon' => 'traffic_logo.png', 'name' => 'Traffic Management', 'content' => 'Monitoring traffic kendaraan keluar-masuk kebun', 'url' => 'https://dashboard.bumitama.com/traffic', 'folder_utama' => 'Kamtibnas', 'share_general' => 'No', 'dept' => 'Kamtibnas', 'pic' => 'C. Beni Krisanto', 'last_update' => ''],

  ['icon' => 'sustain_logo.png', 'name' => 'Sustainability', 'content' => 'Input & Monitoring performance sustainability departement', 'url' => 'https://dashboard.bumitama.com/sustain', 'folder_utama' => 'Sustainability', 'share_general' => 'No', 'dept' => 'Sustainability', 'pic' => 'Saeshaputi R. Prathiwi', 'last_update' => ''],


];

$filtered_menu = array_filter($all_menu, function ($menu) use ($query) {
  $name_match = stripos($menu['name'], $query) !== false;
  $content_match = stripos($menu['content'], $query) !== false;
  return $name_match || $content_match;
});
if (empty($query)) {
  $filtered_menu = $all_menu;
} else {
  $filtered_menu = $filtered_menu;
}
?>
<?php if (empty($filtered_menu)) {
?>
  <div class="container">
    <h1>Not Found</h1>
    <img class="notfound" src="../img/notfound.png" alt="">
  </div>
<?php
} else { ?>
  <!-- <link rel="stylesheet" type="text/css" href="DataTables/datatables.min.css" /> -->
  <link rel="stylesheet" type="text/css" href="DataTables/datatables.min.css" />
  <script type="text/javascript" src="DataTables/datatables.min.js"></script>
  <div class="row">
    <div class="col-lg-12">
      <div class="card shadow" style="border-radius: 10px;">
        <div class="card-body">
          <div class="table-responsive">
            <table id="example" class="table-hover" width="100%">
              <!-- <thead class="bg-info">
                <tr class="text-white">
                  <th class="td1_a bg-info" style="vertical-align:middle;text-align:center">NO</th>
                  <th class="td2_a bg-info" style="vertical-align:middle;text-align:center">ICON</th>
                  <th class="td3_a bg-info" style="vertical-align:middle;text-align:center;" nowrap>NAMA MODULE</th>
                  <th style="vertical-align:middle;text-align:center;">KONTEN LAPORAN</th>
                  <th style="vertical-align:middle;text-align:center;">ALAMAT AKSES</th>
                  <th style="vertical-align:middle;text-align:center;">FOLDER</th>
                  <th style="vertical-align:middle;text-align:center;">SHARE GENERAL</th>
                  <th style="vertical-align:middle;text-align:center;width:10%">BPO DEPT</th>
                  <th style="vertical-align:middle;text-align:center;width:auto">PIC</th>
                  <th style="vertical-align:middle;text-align:center;width:auto">LAST UPDATE</th>
                </tr>
              </thead> -->
              <tbody>
                <?php foreach ($filtered_menu as $key => $row) { ?>
                  <tr class=" mb-3">
                    <!-- <td class="td1" style="vertical-align:middle;text-align:center"><?= $key + 1 ?></td> -->

                    <td class="" style="vertical-align:middle;text-align:center;width:10%">
                      <a href="<?= $row['url'] ?>" target="_blank"><img style="width:100px; height:100px" src=" <?= '../img/main_menu/' . $row['icon'] ?>" alt=""></a>
                    </td>
                    <td class="tittle" style="vertical-align:middle;text-align:left;width:50%;">
                      <a href="<?= $row['url'] ?>" target="_blank">
                        <p style="font-weight:bold;white-space: nowrap;margin-bottom:0px"><?= $row['name'] ?></p>
                        <p class="text-secondary content" style="margin-bottom: 0;"><?= $row['content'] ?></p>
                        <div class="d-flex">
                          <p style="white-space: nowrap;margin-bottom:0px" class="mr-3 text-secondary"><i class="bi bi-building"></i> <?= $row['dept'] ?></p>
                          <p style="white-space: nowrap;margin-bottom:0px" class="text-secondary"><i class="bi bi-person-fill"></i> <?= $row['pic'] ?></p>
                        </div>
                      </a>
                    </td>

                    <!-- <td style="vertical-align:middle;text-align:center;" class="tittle">
                      <p style="white-space: nowrap;margin-bottom:0px"><?= $row['folder_utama'] ?></p>
                      <p style="white-space: nowrap;margin-bottom:0px"><?= $row['dept'] ?></p>
                      <p style="white-space: nowrap;margin-bottom:0px"><?= $row['pic'] ?></p>
                    </td> -->

                  </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php } ?>

<script>
  // Fungsi yang akan dijalankan saat ukuran layar berubah
  function handleResize() {
    const td1_a = document.querySelector('.td1_a').offsetWidth;
    const td2_a = document.querySelector('.td2_a').offsetWidth;
    const td3_a = document.querySelector('.td3_a').offsetWidth;
    const td1Width = document.querySelector('.td1').offsetWidth;
    const td2Width = document.querySelector('.td2').offsetWidth;
    const td3Width = document.querySelector('.td3').offsetWidth;
    document.documentElement.style.setProperty('--td1_a-width', `${td1_a}px`);
    document.documentElement.style.setProperty('--td2_a-width', `${td2_a}px`);
    document.documentElement.style.setProperty('--td3_a-width', `${td3_a}px`);
    document.documentElement.style.setProperty('--td1-width', `${td1Width}px`);
    document.documentElement.style.setProperty('--td2-width', `${td2Width}px`);
    document.documentElement.style.setProperty('--td3-width', `${td3Width}px`);
  }

  $(document).ready(handleResize);
  $(window).resize(handleResize);
</script>