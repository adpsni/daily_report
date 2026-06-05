<?php
include 'index.php';
include 'include.php';
include 'fungsi.php'; //include 'footer.php'; include 'conn.php';

$times_estate = [['jam' => '00:30'], ['jam' => '01:30'], ['jam' => '02:30'], ['jam' => '03:30'], ['jam' => '04:30'], ['jam' => '05:30'], ['jam' => '06:30'], ['jam' => '07:30'], ['jam' => '08:30'], ['jam' => '09:30'], ['jam' => '10:30'], ['jam' => '11:30'], ['jam' => '12:30'], ['jam' => '13:30'], ['jam' => '14:30'], ['jam' => '15:30'], ['jam' => '16:30'], ['jam' => '17:30'], ['jam' => '18:30'], ['jam' => '19:30'], ['jam' => '20:30'], ['jam' => '21:30'], ['jam' => '22:30'], ['jam' => '23:30']];
$times_mill = [['jam' => '10:00']];
$times_cctv = [['value' => '1', 'jam' => 'per 1 jam'], ['value' => '2', 'jam' => 'per 2 jam'], ['value' => '3', 'jam' => 'per 3 jam'], ['value' => '4', 'jam' => 'per 4 jam'], ['value' => '24', 'jam' => 'perhari']];
?>


<!-- <main class="px-3"> -->
<main id="main" class="main">
  <div id="zoom_content">

    <section class="section">
      <div class="pagetitle">
        <h1 class="mb-2">USER NOTIFICATION WHATSAAP</h1>
      </div><!-- End Page Title -->

      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <div class="d-flex justify-content-end mb-3 " id='button'>
                <button type="submit" data-bs-toggle="modal" data-bs-target="#user_modal" data-bs-placement="bottom" id="add_user" class="btn btn-sm btn-primary ">+ add user/group</button>

              </div>
              <div class="table-responsive">
                <table id="example" class="table-hover table-bordered" width="100%">
                  <thead class="bg-primary">
                    <tr style="border: 1px solid black">
                      <th class="text-white text-center">NO</th>
                      <th class="text-white text-center">Name</th>
                      <th class="text-white text-center">Tipe</th>
                      <th class="text-white text-center">Number</th>
                      <th class="text-white text-center">Send Time</th>
                      <th class="text-white text-center">Category</th>
                      <?php
                      if ($fullname == 'fahrul.fauzi' or $fullname == 'muhammad.nursani' or $fullname == 'it.prog.6') {
                      ?>
                        <th class="text-white text-center">STATUS</th>
                        <th class="text-white text-center">ACTION</th>
                      <?php }
                      ?>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $all_user = mysqli_query($conn, "SELECT * FROM db_user_notification ORDER BY created_at DESC");

                    foreach ($all_user as $key => $row) {
                    ?>

                      <tr>
                        <td class="text-center"><?= $key + 1 ?></td>
                        <td class="text-center"><?= $row['name'] ?></td>
                        <td class="text-center"><?= $row['tipe'] ?></td>
                        <td class="text-center"><?= $row['number'] ?></td>
                        <?php
                        if (strlen($row['send_time']) <= '2') {
                          $send_time = 'per '.$row['send_time'].' jam';
                       
                        } else {
                          $send_time =$row['send_time'];
                        }
                        ?>
                        <td class="text-center"><?= $send_time ?></td>
                        <?php
                        if ($row['category_report'] == 1) {
                          $laporan = 'Lap. Produksi Estate';
                        } else if ($row['category_report'] == 2) {
                          $laporan = 'Lap. Produksi Mill';
                        } else {
                          $laporan = 'Lap. CCTV';
                        }
                        ?>
                        <td class="text-center"><?= $laporan ?></td>
                        <?php if ($fullname == 'fahrul.fauzi' or $fullname == 'muhammad.nursani' or $fullname == 'it.prog.6') {
                        ?>
                          <td class="text-center">
                            <?php if ($row['status'] == 'Aktif') {
                              $color = 'btn-success';
                              $text = 'Publish';
                              $icon = 'bi-eye';
                            } else {
                              $color = 'btn-danger';
                              $text = 'Draft';
                              $icon = 'bi-eye-slash';
                            }
                            ?>
                            <a href="javascript:void(0)" data-id="<?= $row['id'] ?>" data-status="<?= $row['status'] ?>" class="btn <?= $color ?> btn-sm show-hide"><?= $row['status'] ?></i></a>

                          </td>

                          <td class="text-center">
                            <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#user_modal" data-id="<?= $row['id'] ?>" class="btn btn-warning btn-sm edit"><i class="bi-pencil-fill me-1"></i></a>
                            <a href="javascript:void(0)" data-id="<?= $row['id'] ?>" class="btn btn-danger btn-sm delete"><i class="bi-trash-fill me-1"></i></a>
                          </td>
                        <?php } ?>

                        <!-- <a href="" class="btn btn-sm btn-danger"> Hapus</a></td> -->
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
    <!-- Modal -->
    <div class="modal fade" id="user_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
      <!-- <div class="modal fade" id="newspaper" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true"> -->
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <div class="d-flex flex-column">
              <h4 class="fw-bold title">Add User / Group</h4>
            </div>
          </div>
          <div class="modal-body me-5 ms-5">
            <form action="javascript:void(0);" class="row g-2" id="form-user" enctype="multipart/form-data" method="post">
              <input type="hidden" class="form-control" name="id" id="id" aria-describedby="id">
              <div class="mb-2">
                <label for="name">Tipe <span class="text-danger">*</span></label>
                <select class="form-select" aria-label="Default select example" name="tipe" id="tipe">
                  <option value=''>- Pilih tipe-</option>
                  <option value="Personal">Personal</option>
                  <option value="Group">Group</option>
                </select>
                <span class="text-danger">
                  <p id="tipe-error"></p>
                </span>
              </div>
              <div class="mb-2">
                <label for="name">Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="name" id="name" aria-describedby="name">
                <span class="text-danger">
                  <p id="name-error"></p>
                </span>
              </div>
              <div class="mb-2">
                <label for="number">Number / Id group <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="number" id="number">
                <span class="text-danger">
                  <p id="number-error"></p>
                </span>
              </div>
              <!-- <div class="mb-2">
                                <label for="send_time">Send Time <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="send_time" id="send_time" placeholder="example 04:30 / 15:30">
                                <small class="text-danger"><i>Format 24 jam</i></small>
                                <span class="text-danger">
                                    <p id="send_time-error"></p>
                                </span>
                            </div> -->
              <div class="mb-2" id="input_category">
                <label for="name">Category Report <span class="text-danger">*</span></label>
                <select class="form-select" aria-label="Default select example" name="category_report" id="category_report">
                  <option value=''>- Pilih status -</option>
                  <option value="1">Lap. Produksi Estate</option>
                  <option value="2">Lap. Produksi Mill</option>
                  <option value="3">Lap. CCTV</option>
                </select>
                <span class="text-danger">
                  <p id="category_report-error"></p>
                </span>
              </div>

              <div class="mb-2">
                <label for="name">Send time <span class="text-danger">*</span></label>
                <select class="form-select" aria-label="Default select example" name="send_time" id="send_time">
                  <option value=''>- Pilih jam -</option>

                </select>
                <span class="text-danger">
                  <p id="send_time-error"></p>
                </span>
              </div>

              <div class="mb-2">
                <label for="name">Status <span class="text-danger">*</span></label>
                <select class="form-select" aria-label="Default select example" name="status" id="status">
                  <option value=''>- Pilih status -</option>
                  <option value="Aktif">Aktif</option>
                  <option value="Nonaktif">Nonaktif</option>
                </select>
                <span class="text-danger">
                  <p id="status-error"></p>
                </span>
              </div>
              <div class="d-flex justify-content-center">
                <button type="submit" id="save_user" class="btn save_edit btn-primary me-3">Save</button>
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
    $('#add_user').click(function() {
      $('.title').html('Add User / Group');
      $('.save_edit').html('Save');
      $('.save_edit').attr('id', 'save_user');

      $('#form-user').trigger("reset");
      $('#tipe-error').html('');
      $('#name-error').html('');
      $('#number-error').html('');
      $('#send_time-error').html('');
      $('#category_report-error').html('');
      $('#status-error').html('');
      $('#send_time').html("<option value=''>- Pilih jam -</option>");
    });

    $('body').on('click', '#save_user', function(event) {
      event.preventDefault();

      const action = 'add_user';
      const tipe = $('#tipe').val();
      const name = $('#name').val();
      const number = $('#number').val();
      const send_time = $('#send_time').val();
      const category_report = $('#category_report').val();
      const status = $('#status').val();

      const formData = new FormData();
      formData.append('action', action);
      formData.append('tipe', tipe);
      formData.append('name', name);
      formData.append('number', number);
      formData.append('send_time', send_time);
      formData.append('category_report', category_report);
      formData.append('status', status);

      $.ajax({
        type: 'POST',
        url: 'admin/user_notification.php',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(data) {
          console.log(data);

          if (data.type == 'success') {
            Toastify({
              text: data.pesan,
              position: "center",
              duration: 10000

            }).showToast();
            $('[data-bs-dismiss="modal"]').trigger('click');
            window.location.reload();
          }

          if (data.tipe) {
            $('#tipe-error').html(data.tipe);
          } else {
            $('#tipe-error').html('');
          }
          if (data.name) {
            $('#name-error').html(data.name);
          } else {
            $('#name-error').html('');
          }
          if (data.number) {
            $('#number-error').html(data.number);
          } else {
            $('#number-error').html('');
          }
          if (data.send_time) {
            $('#send_time-error').html(data.send_time);
          } else {
            $('#send_time-error').html('');
          }
          if (data.category_report) {
            $('#category_report-error').html(data.category_report);
          } else {
            $('#category_report-error').html('');
          }
          if (data.status) {
            $('#status-error').html(data.status);
          } else {
            $('#status-error').html('');
          }

        },

      });
    });

    $('body').on('click', '.edit', function(event) {
      $('#tipe-error').html('');
      $('#name-error').html('');
      $('#number-error').html('');
      $('#send_time-error').html('');
      $('#category_report-error').html('');
      $('#status-error').html('');
      $('#send_time').html("<option value=''>- Pilih jam -</option>");
      event.preventDefault();
      $('.title').html('Edit User / Group');
      $('.save_edit').html('Update');
      $('.save_edit').attr('id', 'update_user');
      var id = $(this).data('id');
      const action = 'edit_user';
      const formData = new FormData();
      formData.append('action', action);
      formData.append('id', id);
      $.ajax({
        type: 'POST',
        url: 'admin/user_notification.php',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(data) {
          console.log('data', data);
          select_jam(data.category_report);
          $('#id').val(data.id);
          $('#tipe').val(data.tipe);
          $('#name').val(data.name);
          $('#number').val(data.number);
          $('#send_time').val(data.send_time);
          $('#category_report').val(data.category_report);
          $('#status').val(data.status);
        },

      });
    });
    $('body').on('click', '#update_user', function(event) {
      event.preventDefault();

      const action = 'update_user';
      const id = $('#id').val();
      const tipe = $('#tipe').val();
      const name = $('#name').val();
      const number = $('#number').val();
      const send_time = $('#send_time').val();
      const category_report = $('#category_report').val();
      const status = $('#status').val();
      console.log('ID', id);

      const formData = new FormData();
      formData.append('action', action);
      formData.append('id', id);
      formData.append('tipe', tipe);
      formData.append('name', name);
      formData.append('number', number);
      formData.append('send_time', send_time);
      formData.append('category_report', category_report);
      formData.append('status', status);

      $.ajax({
        type: 'POST',
        url: 'admin/user_notification.php',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(data) {
          console.log('Data', data);

          if (data.type == 'success') {
            Toastify({
              text: data.pesan,
              position: "center",
              duration: 10000

            }).showToast();
            $('[data-bs-dismiss="modal"]').trigger('click');
            window.location.reload();
          }

          if (data.tipe) {
            $('#tipe-error').html(data.tipe);
          } else {
            $('#tipe-error').html('');
          }
          if (data.name) {
            $('#name-error').html(data.name);
          } else {
            $('#name-error').html('');
          }
          if (data.number) {
            $('#number-error').html(data.number);
          } else {
            $('#number-error').html('');
          }
          if (data.send_time) {
            $('#send_time-error').html(data.send_time);
          } else {
            $('#send_time-error').html('');
          }
          if (data.category_report) {
            $('#category_report-error').html(data.category_report);
          } else {
            $('#category_report-error').html('');
          }
          if (data.status) {
            $('#status-error').html(data.status);
          } else {
            $('#status-error').html('');
          }

        },

      });
    });
    $('body').on('click', '.delete', function() {
      if (confirm("Anda yakin ingin menghapusnya ?") == true) {
        var id = $(this).data('id');

        const action = 'delete_user';
        const formData = new FormData();
        formData.append('action', action);
        formData.append('id', id);
        console.log('id', id);
        $.ajax({
          type: 'POST',
          url: 'admin/user_notification.php',
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          success: function(data) {

            if (data.type == 'success') {
              Toastify({
                text: data.pesan,
                position: "center",
                duration: 10000

              }).showToast();
              window.location.reload();
            }

          }
        });
      }
    });

    $('body').on('click', '.show-hide', function() {

      var id = $(this).data('id');
      var status = $(this).data('status');
      if (status == 'Aktif') {
        var value = 'Nonaktif';
      } else {
        var value = 'Aktif';
      }

      const action = 'ubah_status';
      const formData = new FormData();
      formData.append('action', action);
      formData.append('id', id);
      formData.append('value', value);
      console.log(id);
      $.ajax({
        type: 'POST',
        url: 'admin/user_notification.php',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(data) {
          if (data.type == 'success') {
            Toastify({
              text: data.pesan,
              position: "center",
              duration: 10000

            }).showToast();

            window.location.reload();
          }
        }
      });

    });


    var table = $('#example').DataTable({
      searching: false
    });
    $('#category_report').change(function() {
      const val = $(this).val();
      select_jam(val);
    });

    function select_jam(category) {
      const timesEstate = <?php echo json_encode($times_estate); ?>;
      const timesMill = <?php echo json_encode($times_mill); ?>;
      const timesCCTV = <?php echo json_encode($times_cctv); ?>;
      let times = [];
      let options = "<option value=''>- Pilih jam -</option>";
      if (category == '1') {
        times = timesEstate;
        times.forEach(function(t) {
          options += "<option value='" + t.jam + "'>" + t.jam + "</option>";
        });
      } else if (category == '2') {
        times = timesMill;
        times.forEach(function(t) {
          options += "<option value='" + t.jam + "'>" + t.jam + "</option>";
        });
      } else {
        times = timesCCTV;
        times.forEach(function(t) {
          options += "<option value='" + t.value + "'>" + t.jam + "</option>";
        });
      }




      $('#send_time').html(options);

    }
  });
</script>