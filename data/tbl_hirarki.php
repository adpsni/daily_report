<?php
include 'index.php';
include 'include.php';
include 'fungsi.php'; //include 'footer.php'; include 'conn.php';

$tahun_sekarang = date('Y');
$kelompok = mysqli_query($conn_master, "SELECT kelompok FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' GROUP BY kelompok ORDER BY id_provinsi");


?>


<!-- <main class="px-3"> -->
<main id="main" class="main">
  <div id="zoom_content">

    <section class="section">
      <div class="pagetitle">
        <h1 class="mb-2">TABLE HIRARKI</h1>
      </div><!-- End Page Title -->

      <div class="row">
        <div class="col-lg-12">
          <form action="javascript:void(0);" class="row g-2" id="form-data" enctype="multipart/form-data" method="get">

            <div class="col-md-2">
              <div class="input-group-prepend">
                <span class="input-group-text" id="inputGroupPrepend2">Tahun </span>
                <select class="form-select" aria-label="Default select example" name="tahun_filter" id="tahun_filter">
                  <?php
                  $tahun_sekarang = date('Y');
                  for ($i = -1; $i <= 1; $i++) {
                    $tahun = $tahun_sekarang + $i;
                    $selected = ($tahun == $tahun_sekarang) ? 'selected' : '';
                    echo '<option value="' . $tahun . '" ' . $selected . '>' . $tahun . '</option>';
                  }
                  ?>
                </select>
              </div>
            </div>
            <div class="col-md-2">
              <div class="input-group-prepend">
                <span class="input-group-text" id="inputGroupPrepend2">Kelompok </span>
                <select name="kelompok" id="kelompok" class="form-control" style="width:100%">
                  <option value="">All</option>
                  <?php
                  while ($r = mysqli_fetch_array($kelompok)) {

                    echo '<option value=' . $r['kelompok'] . ' data-subtext=' . $r['kelompok'] . ">" . uk($r['kelompok']) . '</option>';
                  }
                  echo '</optgroup>';

                  ?>
                </select>
              </div>
            </div>

            <div class="col-md-2">
              <div class="input-group-prepend">
                <span class="input-group-text" id="inputGroupPrepend2">Provinsi </span>
                <select name="provinsi" id="provinsi" class="form-control" style="width:100%">
                  <option value="">All</option>
                </select>
              </div>
            </div>

            <div class="col-md-2">
              <div class="input-group-prepend">
                <span class="input-group-text" id="inputGroupPrepend2">Class </span>
                <select name="class" id="class" class="form-control" style="width:100%">
                  <option value="">All</option>

                </select>
              </div>
            </div>
            <div class="col-md-2">
              <div class="input-group-prepend">
                <span class="input-group-text" id="inputGroupPrepend2">Region </span>
                <select name="region" id="region" class="form-control" style="width:100%">
                  <option value="">All</option>

                </select>
              </div>
            </div>
          </form>
          <div class="card">
            <div class="card-body">
              <div class="row">
                <div class="col-md-6 d-flex align-items-center">
                  <button type="submit" data-bs-toggle="modal" data-bs-target="#modal" data-bs-placement="bottom" id="add" class="btn btn-xs btn-primary mb-3">+ Add New</button>
                </div>

                <div class="col-md-6 d-flex justify-content-end align-items-center">
                  <div class="d-flex gap-2">
                    <div class="input-group gap-4">
                      <div class="d-flex">
                        <span class="input-group-text">Export</span>
                        <span class="input-group-text">
                          <a id="download" name="download">
                            <img src="../img/excel-icon.png" style="cursor:pointer; width:20px; height:20px">
                          </a>
                        </span>
                      </div>
                      <div class="d-flex">
                        <span class="input-group-text">Import</span>
                        <span class="input-group-text">
                          <a id="upload" name="upload">
                            <img src="../img/excel-icon.png" style="cursor:pointer; width:20px; height:20px">
                          </a>
                          <input type="file" id="ambil" name="ambil" class="form-control d-none" accept=".xlsx">
                        </span>
                      </div>
                      <form class="row g-2" name="form_upload" id="form_upload" method="post" enctype="multipart/form-data">

                        <input type="hidden" name="upload" value="1"> <!-- penting agar `isset($_POST['upload'])` terdeteksi -->
                        <input type="hidden" id="tahun" name="tahun" value="">
                        <input type="hidden" id="nama_unit" name="nama_unit" value="">
                        <input type="hidden" id="row" name="row" value="">
                      </form>

                    </div>
                  </div>
                </div>
              </div>
              <div class="d-flex justify-content-center">
                <button class="btn btn-warning" type="button" id="load" style="display:none" disabled>
                  <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                  Proses upload...
                </button>
              </div>
              <div class="table-responsive">
                <table id="example" class="table-hover table-bordered" width="100%">
                  <thead class="bg-primary">
                    <tr class="text-white" style="border: 1px solid black">
                      <th class="bg-primary text-white" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center">TAHUN</th>
                      <th class="bg-primary text-white" style="vertical-align:middle;text-align:center">PROVINSI</th>
                      <th class="text-white p-3" style="vertical-align:middle;text-align:center">CLASS</th>
                      <th class="text-white " style="vertical-align:middle;text-align:center">REGION</th>
                      <th class="text-white " style="vertical-align:middle;text-align:center">CLUSTER REGION</th>
                      <th class="text-white " style="vertical-align:middle;text-align:center">UNIT</th>
                      <th class="text-white  " style="vertical-align:middle;text-align:center">KELOMPOK</th>
                      <?php
                      if ($fullname == 'fahrul.fauzi' or $fullname == 'muhammad.nursani' or $fullname == 'sutarno' or $fullname == 'it.prog.6') {
                      ?>
                        <th class="text-white " style="vertical-align:middle;text-align:center">STATUS</th>
                        <th class="text-white " style="vertical-align:middle;text-align:center">ACTION</th>
                      <?php }
                      ?>
                    </tr>
                  </thead>
                  <tbody id="table_body">
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- Modal -->
    <div class="modal fade" id="modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
      <!-- <div class="modal fade" id="newspaper" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true"> -->
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <div class="d-flex flex-column">
              <h4 class="fw-bold title">Add New</h4>
            </div>
          </div>
          <div class="modal-body me-5 ms-5">
            <form action="javascript:void(0);" class="row g-2" id="form-user" enctype="multipart/form-data" method="post">
              <input type="hidden" class="form-control" name="id" id="id" aria-describedby="id">
              <div class="mb-2">
                <label for="name">Tahun <span class="text-danger">*</span></label>
                <select class="form-select" aria-label="Default select example" name="tahun_modal" id="tahun_modal">
                  <?php
                  $tahun_sekarang = date('Y');
                  for ($i = -1; $i <= 1; $i++) {
                    $tahun = $tahun_sekarang + $i;
                    $selected = ($tahun == $tahun_sekarang) ? 'selected' : '';
                    echo '<option value="' . $tahun . '" ' . $selected . '>' . $tahun . '</option>';
                  }
                  ?>
                </select>
                <span class="text-danger">
                  <p id="tahun-error"></p>
                </span>
              </div>

              <div class="mb-2">
                <label for="name">Kelompok <span class="text-danger">*</span></label>
                <select class="form-select" aria-label="Default select example" name="kelompok_modal" id="kelompok_modal" onchange="get_data_select('provinsi', 'provinsi_modal')">
                  <option value=''>- Pilih-</option>
                  <?php
                  foreach ($kelompok as $row) {

                    echo '<option value=' . $row['kelompok'] . ' data-subtext=' . $row['kelompok'] . ">" . uk($row['kelompok']) . '</option>';
                  }
                  echo '</optgroup>';

                  ?>
                </select>
                <span class="text-danger">
                  <p id="kelompok-error"></p>
                </span>
              </div>

              <div class="mb-2">
                <label for="name">Provinsi <span class="text-danger">*</span></label>
                <select class="form-select" aria-label="Default select example" name="provinsi_modal" id="provinsi_modal" onchange="get_data_select('class', 'class_modal')">
                  <option value=''>- Pilih-</option>
                </select>
                <span class="text-danger">
                  <p id="provinsi-error"></p>
                </span>
              </div>

              <div class="mb-2">
                <label for="name">Class <span class="text-danger">*</span></label>
                <select class="form-select" aria-label="Default select example" name="class_modal" id="class_modal" onchange="get_data_select('region', 'region_modal')">
                  <option value=''>- Pilih-</option>
                </select>
                <span class="text-danger">
                  <p id="class-error"></p>
                </span>
              </div>

              <div class="mb-2">
                <label for="name">Region <span class="text-danger">*</span></label>
                <select class="form-select" aria-label="Default select example" name="region_modal" id="region_modal">
                  <option value=''>- Pilih-</option>
                </select>
                <span class="text-danger">
                  <p id="region-error"></p>
                </span>
              </div>
              <div class="mb-2">
                <label for="nama_unit">Unit <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="nama_unit_modal" id="nama_unit_modal" aria-describedby="name">
                <span class="text-danger">
                  <p id="nama_unit-error"></p>
                </span>
              </div>
              <div class="mb-2">
                <label for="name">Status <span class="text-danger">*</span></label>
                <select class="form-select" aria-label="Default select example" name="status" id="status">
                  <option value=''>- Pilih status -</option>
                  <option value="Y">Aktif</option>
                  <option value="N">Nonaktif</option>
                </select>
                <span class="text-danger">
                  <p id="status-error"></p>
                </span>
              </div>
              <div class="d-flex justify-content-center">
                <button type="submit" id="save" class="btn save_edit btn-primary me-3">Save</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              </div>
            </form>
          </div>

        </div>
      </div>
    </div><!-- End Disabled Backdrop Modal-->



  </div>
</main>

<script type="text/javascript">
  $(document).ready(function() {
    load_data();

    $('#add').click(function() {
      $('.title').html('Add New');
      $('.save_edit').html('Save');
      $('.save_edit').attr('id', 'save');

      $('#form-user').trigger("reset");
      $('#tahun-error').html('');
      $('#kelompok-error').html('');
      $('#provinsi-error').html('');
      $('#class-error').html('');
      $('#region-error').html('');
      $('#nama_unit-error').html('');
      $('#status-error').html('');
    });

    $('body').on('click', '#save', function(event) {
      event.preventDefault();

      const action = 'add';
      const tahun = $('#tahun_modal').val();
      const kelompok_modal = $('#kelompok_modal').val();
      const provinsi_modal = $('#provinsi_modal').val();
      const class_modal = $('#class_modal').val();
      const region_modal = $('#region_modal').val();
      const nama_unit = $('#nama_unit_modal').val();

      const status = $('#status').val();

      const formData = new FormData();
      formData.append('action', action);
      formData.append('tahun', tahun);
      formData.append('kelompok', kelompok_modal);
      formData.append('provinsi', provinsi_modal);
      formData.append('class', class_modal);
      formData.append('region', region_modal);
      formData.append('nama_unit', nama_unit);
      formData.append('status', status);

      $.ajax({
        type: 'POST',
        url: 'admin/tbl_hirarki.php',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(data) {
          $('#tahun-error').html('');
          $('#kelompok-error').html('');
          $('#provinsi-error').html('');
          $('#class-error').html('');
          $('#region-error').html('');
          $('#nama_unit-error').html('');
          $('#status-error').html('');

          // Kalau ada validasi error (struktur: { errors: { tahun: ..., kelompok: ... } })
          if (data.errors) {
            if (data.errors.tahun) $('#tahun-error').html(data.errors.tahun);
            if (data.errors.kelompok) $('#kelompok-error').html(data.errors.kelompok);
            if (data.errors.provinsi) $('#provinsi-error').html(data.errors.provinsi);
            if (data.errors.class) $('#class-error').html(data.errors.class);
            if (data.errors.region) $('#region-error').html(data.errors.region);
            if (data.errors.nama_unit) $('#nama_unit-error').html(data.errors.nama_unit);
            if (data.errors.status) $('#status-error').html(data.errors.status);
            return; // stop proses berikutnya
          }

          // Jika ada response tipe sukses
          if (data.type === 'success') {
            Toastify({
              text: data.pesan,
              position: "center",
              duration: 1000
            }).showToast();

            $('[data-bs-dismiss="modal"]').trigger('click');
            load_data()
            return;
          }

          // Jika ada response tipe error (misal duplicate key)
          if (data.type === 'error') {
            Toastify({
              text: data.pesan,
              position: "center",
              duration: 1000,
              backgroundColor: "red"
            }).showToast();
            return;
          }
        },


      });
    });

    $('body').on('click', '.edit', function(event) {
      event.preventDefault();
      get_data_select('provinsi', 'provinsi_modal');
      get_data_select('class', 'class_modal');
      get_data_select('region', 'region_modal');
      $('.title').html('Edit');
      $('.save_edit').html('Update');
      $('.save_edit').attr('id', 'update');
      var id = $(this).data('id');
      const action = 'edit';
      const formData = new FormData();
      formData.append('action', action);
      formData.append('id', id);
      $.ajax({
        type: 'POST',
        url: 'admin/tbl_hirarki.php',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(data) {
          $('#id').val(data.id);
          $('#tahun_modal').val(data.tahun);
          $('#kelompok_modal').val(data.kelompok);
          $('#provinsi_modal').val(data.nama_provinsi);
          $('#class_modal').val(data.class);
          $('#region_modal').val(data.nama_region);
          $('#nama_unit_modal').val(data.nama_unit);
          $('#status').val(data.status);

        },

      });
    });
    $('body').on('click', '#update', function(event) {
      event.preventDefault();

      const action = 'update';
      const id = $('#id').val();
      const tahun = $('#tahun_modal').val();
      const kelompok_modal = $('#kelompok_modal').val();
      const provinsi_modal = $('#provinsi_modal').val();
      const class_modal = $('#class_modal').val();
      const region_modal = $('#region_modal').val();
      const nama_unit = $('#nama_unit_modal').val();

      const status = $('#status').val();

      const formData = new FormData();
      formData.append('action', action);
      formData.append('id', id);
      formData.append('tahun', tahun);
      formData.append('kelompok', kelompok_modal);
      formData.append('provinsi', provinsi_modal);
      formData.append('class', class_modal);
      formData.append('region', region_modal);
      formData.append('nama_unit', nama_unit);
      formData.append('status', status);

      $.ajax({
        type: 'POST',
        url: 'admin/tbl_hirarki.php',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(data) {
          console.log('Data', data);
          $('#tahun-error').html('');
          $('#kelompok-error').html('');
          $('#provinsi-error').html('');
          $('#class-error').html('');
          $('#region-error').html('');
          $('#nama_unit-error').html('');
          $('#status-error').html('');

          // Kalau ada validasi error (struktur: { errors: { tahun: ..., kelompok: ... } })
          if (data.errors) {
            if (data.errors.tahun) $('#tahun-error').html(data.errors.tahun);
            if (data.errors.kelompok) $('#kelompok-error').html(data.errors.kelompok);
            if (data.errors.provinsi) $('#provinsi-error').html(data.errors.provinsi);
            if (data.errors.class) $('#class-error').html(data.errors.class);
            if (data.errors.region) $('#region-error').html(data.errors.region);
            if (data.errors.nama_unit) $('#nama_unit-error').html(data.errors.nama_unit);
            if (data.errors.status) $('#status-error').html(data.errors.status);
            return; // stop proses berikutnya
          }
          if (data.type == 'success') {
            Toastify({
              text: data.pesan,
              position: "center",
              duration: 1000

            }).showToast();
            $('[data-bs-dismiss="modal"]').trigger('click');
            load_data()
          }

          if (data.type === 'error') {
            Toastify({
              text: data.pesan,
              position: "center",
              duration: 1000,
              backgroundColor: "red"
            }).showToast();
            return;
          }

        },

      });
    });
    $('body').on('click', '.delete', function() {
      if (confirm("Anda yakin ingin menghapusnya ?") == true) {
        var id = $(this).data('id');

        const action = 'delete';
        const formData = new FormData();
        formData.append('action', action);
        formData.append('id', id);
        console.log('id', id);
        $.ajax({
          type: 'POST',
          url: 'admin/tbl_hirarki.php',
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          success: function(data) {

            if (data.type == 'success') {
              Toastify({
                text: data.pesan,
                position: "center",
                duration: 1000

              }).showToast();
              load_data()
            }

          }
        });
      }
    });

    $('body').on('click', '.ubah_status', function() {
      var button = $(this); // simpan referensi tombol
      var id = button.data('id');
      var status = button.data('status');
      var value = (status === 'Y') ? 'N' : 'Y'; // toggle status

      const action = 'ubah_status';
      const formData = new FormData();
      formData.append('action', action);
      formData.append('id', id);
      formData.append('value', value);

      $.ajax({
        type: 'POST',
        url: 'admin/tbl_hirarki.php',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(data) {
          if (data.type === 'success') {
            Toastify({
              text: data.pesan,
              position: "center",
              duration: 1000
            }).showToast();

            // Ubah tombol langsung
            var newStatus = (value === 'Y') ? 'Active' : 'Nonactive';
            var newColor = (value === 'Y') ? 'btn-success' : 'btn-danger';

            // update label dan warna tombol
            button
              .removeClass('btn-success btn-danger')
              .addClass(newColor)
              .text(newStatus)
              .data('status', value); // update data-status baru
          }
        }
      });
    });


    $("#tahun_filter").change(function() {
      load_data();
    });
    $("#kelompok").change(function() {
      empty_select('provinsi')
      empty_select('class')
      empty_select('region')
      load_data();
      get_data_select('provinsi', 'provinsi');


    });
    $("#provinsi").change(function() {
      empty_select('class')
      empty_select('region')
      load_data();
      get_data_select('class', 'class');


    });
    $("#class").change(function() {
      load_data();
      get_data_select('region', 'region');
    });
    $("#region").change(function() {
      load_data();
    });


  });

  function get_data_select(tipe, id) {
    const action = 'get_data_select';
    if (id.includes('_')) {
      if (id == 'provinsi_modal') {
        empty_select('provinsi_modal')
        empty_select('class_modal')
        empty_select('region_modal')
      } else if (id == 'class_modal') {
        empty_select('class_modal')
        empty_select('region_modal')
      }
      var kelompok = $('#kelompok_modal').val();
      var provinsi = $('#provinsi_modal').val();
      var clasS = $('#class_modal').val();
    } else {
      var kelompok = $('#kelompok').val();
      var provinsi = $('#provinsi').val();
      var clasS = $('#class').val();
    }

    console.log('params', kelompok, provinsi, clasS);
    $.ajax({
      type: 'POST',
      url: 'admin/tbl_hirarki.php',
      data: {
        kelompok: kelompok,
        provinsi: provinsi,
        class: clasS,
        tipe: tipe,
        action: action
      },
      dataType: 'json',
      success: function(data) {
        console.log('data', data);
        add_select(id, data)

      },
    })
  }

  function load_data() {
    var tahun = $('#tahun_filter').val();
    var kelompok = $('#kelompok').val();
    var provinsi = $('#provinsi').val();
    var clas = $('#class').val();
    var region = $('#region').val();
    const action = 'get_data';
    $.ajax({
      type: 'POST',
      url: 'admin/tbl_hirarki.php',
      data: {
        tahun: tahun,
        kelompok: kelompok,
        provinsi: provinsi,
        class: clas,
        region: region,
        action: action
      },
      dataType: 'json',
      success: function(data) {
        fillTable(data);
      },
    })
  }

  function fillTable(data) {
    if ($.fn.DataTable.isDataTable('#example')) {
      $('#example').DataTable().clear().destroy();
    }
    var fullname = '<?= $fullname ?>'; // inject PHP variable
    var html = '';

    if (Array.isArray(data)) {
      data.forEach(function(row) {
        html += '<tr>';
        html += '<td class="text-center">' + row.tahun + '</td>';
        html += '<td class="text-center">' + row.nama_provinsi + '</td>';
        html += '<td class="text-center">' + row.class + '</td>';
        html += '<td class="text-center">' + row.nama_region + '</td>';
        html += '<td class="text-center">' + row.cluster_region + '</td>';
        html += '<td class="text-center">' + row.nama_unit + '</td>';
        html += '<td class="text-center">' + row.kelompok + '</td>';

        if (fullname === 'fahrul.fauzi' || fullname === 'muhammad.nursani' || fullname === 'sutarno' || fullname === 'it.prog.6') {
          var color = row.status === 'Y' ? 'btn-success' : 'btn-danger';
          var text = row.status === 'Y' ? 'Active' : 'Nonactive';

          html += '<td class="text-center">' +
            '<a href="javascript:void(0)" data-id="' + row.id + '" data-status="' + row.status + '" class="btn ' + color + ' btn-sm ubah_status">' + text + '</a>' +
            '</td>';

          html += '<td class="text-center">' +
            '<a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modal" data-id="' + row.id + '" class="btn btn-warning btn-sm edit"><i class="bi-pencil-fill me-1"></i></a> ' +
            '<a href="javascript:void(0)" data-id="' + row.id + '" class="btn btn-danger btn-sm delete"><i class="bi-trash-fill me-1"></i></a>' +
            '</td>';
        }

        html += '</tr>';
      });
    } else {
      html += '<tr><td colspan="9" class="text-center">Tidak ada data</td></tr>';
    }
    $('#table_body').html(html);
    $('#example').DataTable({
      "aLengthMenu": [
        [10, 25, 50, 100, -1],
        [10, 25, 50, 100, "All"]
      ],
      "iDisplayLength": 25,
      responsive: true,
      bSort: false,
      fixedColumns: true,
      fixedColumns: {
        left: 2
      }
    });
  }

  function empty_select(id) {
    if (id.includes('_')) {
      $('#' + id).empty().append('<option value="">- Pilih -</option>');
    } else {
      $('#' + id).empty().append('<option value="">All</option>');
    }

  }

  function add_select(id, data) {
    var $select = $('#' + id);
    $select.empty(); // kosongkan dulu semua opsi
    if (id.includes('_')) {
      $select.append('<option value="">- Pilih -</option>');
    } else {
      $select.append('<option value="">All</option>');
    }

    data.forEach(function(item) {
      $select.append('<option value="' + item.name + '">' + item.name + '</option>');
    });
  }
</script>

<script type="text/javascript">
  $(document).ready(function() {
    $('#download').click(function() {
      var tahun = $('#tahun_filter').val();
      var kelompok = $('#kelompok').val();
      var provinsi = $('#provinsi').val();
      var clas = $('#class').val();
      var region = $('#region').val();

      var url = 'admin/excel/excel_tbl_hirarki?tahun=' + tahun + '&kelompok=' + kelompok + '&provinsi=' + provinsi + '&class=' + clas + '&region=' + region;
      window.location.href = url;

    });
  });
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  const excel_file = document.getElementById('ambil');
  let nama_unitArray = [];

  $('#upload').on('click', function(e) {
    e.preventDefault();
    $('#ambil').click();
  });

  excel_file.addEventListener('change', function(event) {
    const file = event.target.files[0];
    if (!file) return;

    const fileName = file.name.toLowerCase();
    if (!fileName.endsWith('.xlsx')) {
      alert("Hanya file .xlsx yang diizinkan.");
      excel_file.value = '';
      return;
    }

    const reader = new FileReader();
    reader.readAsArrayBuffer(file);

    reader.onload = function(e) {
      const data = new Uint8Array(e.target.result);
      const workbook = XLSX.read(data, {
        type: 'array'
      });

      const sheet_name = workbook.SheetNames[0];
      const sheet_data = XLSX.utils.sheet_to_json(workbook.Sheets[sheet_name], {
        header: 1
      });

      if (sheet_data.length > 0) {
        nama_unitArray = [];
        let tahun = '';

        for (let row = 3; row < sheet_data.length; row++) {
          const tahunValue = sheet_data[row][0];
          const nama_unitValue = sheet_data[row][7];

          if (row === 3 && tahunValue) {
            tahun = tahunValue;
          }

          if (nama_unitValue && !nama_unitArray.includes(nama_unitValue)) {
            nama_unitArray.push(nama_unitValue);
          }
        }

        const formData = new FormData();
        formData.append('upload', true);
        formData.append('ambil', file); // File Excel
        formData.append('tahun', tahun);
        formData.append('row', sheet_data.length);
        formData.append('nama_unit', nama_unitArray.join(', '));
        $("#load").fadeIn();
        // 🔽 Kirim ke server
        $.ajax({
          url: 'admin/upload/tbl_hirarki.php',
          type: 'POST',
          data: formData,
          contentType: false,
          processData: false,
          dataType: 'json',
          success: function(res) {
            console.log('RES', res);
            
            $("#load").fadeOut();
            if (res.status === 'success') {
              Swal.fire({
                title: "DATA BERHASIL DI UPLOAD",
                html: "Total = " + res.inserted + " data<br>Tabel = master_unit_usaha",
                icon: "success"
              }).then(() => {
                window.location.reload();
              });
            } else {
              alert("Gagal memproses data.");
            }

          },
          error: function(xhr, status, error) {
            alert("Gagal upload: " + error);
          }
        });

      }
    };
  });
</script>