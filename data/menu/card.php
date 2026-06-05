<?php
function truncateText($text, $limit, $id)
{
  if (strlen($text) > $limit) {
    $text = '<span class="truncated-' . $id . '">' . substr($text, 0, $limit) . '...</span><span class="fulltext" style="display:none;">' . $text . '</span><span class="show-more fw-bold" id="' . $id . '" style="cursor:pointer;">show more</span>';
  }
  return $text;
}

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
  <div class="row mt-5">
    <?php foreach ($filtered_menu as $key => $row) {
    ?>
      <div class="col-md-3 col-6 py-1 px-1 mb-5">

        <div class="card shadow bg-body-tertiary align-items-center card-menu" style="border: 3px solid #83b2fc;border-radius: 10px">
          <a href="<?= $row['url'] ?>" target="_blank">
            <div class="rounded-circle" style="border: 10px solid white; margin-top:-50px">
              <div class="rounded-circle" style="border: 3px solid #3582fc;">
                <img class="card-img-top rounded-circle" src="<?= '../img/main_menu/' . $row['icon'] ?>" alt="" />
              </div>
            </div>
          </a>
          <div class="card-body text-center">
            <a href="<?= $row['url'] ?>" target="_blank">
              <div class="subject">
                <p><?= $row['name'] ?></p>
              </div>
            </a>
            <p class="bpo">
              <?= $row['dept'] . ' - ' . $row['pic'] ?>
            </p>

            <div style="text-align:justify">
              <p class="text-secondary text-justify content">
                <?= truncateText($row['content'], 100, $key + 1) ?>
              </p>
            </div>


          </div>
        </div>

      </div>


    <?php } ?>

  </div>
<?php } ?>
<script>
  $(document).ready(function() {
    $('.show-more').on('click', function() {

      var id = $(this).attr('id');
      console.log(id);
      $('.truncated-' + id).hide();
      $(this).prevAll('.fulltext').first().show();
      $(this).hide();
      //  $(this).closest('.card').css('height', '380px');
    });
  });
</script>