<?php
include 'index.php';
include 'include.php';
include 'fungsi.php'; //include 'footer.php'; include 'conn.php';
?>
<link rel="stylesheet" href="../menu/assets/css/cropper.css" />

<!-- <main class="px-3"> -->
<main id="main" class="main">
    <div id="zoom_content">

        <section class="section">
            <div class="pagetitle">
                <h1 class="mb-2">Upload Newspaper</h1>
                <span>
                    gambar harus berbentuk landscape
                </span>
            </div><!-- End Page Title -->

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-end mb-3 " id='button'>
                                <button type="submit" data-bs-toggle="modal" data-bs-target="#newspaper" data-bs-placement="bottom" id="add_newspaper" class="btn btn-sm btn-primary ">+ add newspaper</button>

                            </div>
                            <div class="table-responsive">
                                <table id="example" class="table-hover table-bordered" width="100%">
                                    <thead class="bg-primary">
                                        <tr style="border: 1px solid black">
                                            <th class="text-white text-center">NO</th>
                                            <th class="text-white text-center">GAMBAR</th>
                                            <?php
                                            if ($fullname == 'fahrul.fauzi' or $fullname == 'muhammad.nursani' or $fullname == 'sutarno') {
                                            ?>
                                                <th class="text-white text-center">STATUS</th>
                                                <th class="text-white text-center">ACTION</th>
                                            <?php }
                                            ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $all_news = mysqli_query($conn, "SELECT * FROM db_newspaper ORDER BY CASE WHEN status = 1 THEN 0 ELSE 1 END");

                                        foreach ($all_news as $key => $row) {
                                        ?>

                                            <tr>
                                                <td class="text-center"><?= $key + 1 ?></td>
                                                <td class="text-center"><img width="200" class="img-thumbnail rounded" src="all_image/img_newspaper/<?= $row['gambar'] ?>" alt=""></td>
                                                <?php if ($fullname == 'fahrul.fauzi' or $fullname == 'muhammad.nursani' or $fullname == 'sutarno') {
                                                ?>
                                                    <td class="text-center">
                                                        <?php if ($row['status'] == 1) {
                                                            $color = 'btn-primary';
                                                            $text = 'Publish';
                                                            $icon = 'bi-eye';
                                                        } else {
                                                            $color = 'btn-warning';
                                                            $text = 'Draft';
                                                            $icon = 'bi-eye-slash';
                                                        }
                                                        ?>
                                                        <!-- <a onclick="ubah_status(<?= $row['id'] ?>, <?= $row['status'] ?>)" class="btn <?= $color ?> btn-xs show-hide"><i class=" <?= $icon ?> me-1"></i></a> -->
                                                        <a href="javascript:void(0)" data-id="<?= $row['id'] ?>" data-status="<?= $row['status'] ?>" class="btn <?= $color ?> btn-xs show-hide"><i class=" <?= $icon ?> me-1"></i></a>

                                                    </td>

                                                    <td class="text-center">
                                                        <a href="javascript:void(0)" data-id="<?= $row['id'] ?>" class="btn btn-danger btn-xs delete"><i class="bi-trash-fill me-1"></i></a>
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
        <div class="modal fade" id="newspaper" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <!-- <div class="modal fade" id="newspaper" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true"> -->
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="d-flex flex-column">
                            <h4 class="fw-bold">Add Newspaper</h4>
                            <small class="text-danger"><i>Note : Gambar harus berbentuk landscape</i></small>
                        </div>
                    </div>
                    <div class="modal-body me-3 ms-3">
                        <form action="javascript:void(0);" class="row g-2" id="form-newspaper" enctype="multipart/form-data" method="post">
                            <!-- <div class="form-group">
                            <label for="subject">Title</label>
                            <input type="text" class="form-control" name="title" id="title">
                            <span class="text-danger">
                                <p id="title-error"></p>
                            </span>
                        </div> -->

                            <div class="form-group">
                                <label for="image">Upload image</label>
                                <img class="gambar-preview img-fluid mb-3 col-sm-5">
                                <input type="file" class="form-control" name="gambar" id="gambar" aria-describedby="gambar">
                                <input type="hidden" id="gambar_fix" aria-describedby="gambar_fix">
                                <span class="text-danger">
                                    <p id="gambar-error"></p>
                                </span>
                            </div>

                            <div class="d-flex justify-content-center">
                                <button type="submit" id="save_newspaper" class="btn btn-primary me-3">Submit</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div><!-- End Disabled Backdrop Modal-->


        <div class="modal fade" id="modal_crop" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalLabel">Crop Gambar</h5>
                        <button type="button" class="close tutup" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="img-container">
                            <img class="img" id="image_crop" src="">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary tutup">Close</button>
                        <button type="button" class="btn btn-primary" id="crop">Crop</button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</main>
<script src="../menu/assets/js/cropper.js"></script>
<!-- <script>
        function previewImage2() {
            const gambar = document.querySelector('#gambar');
            const imgPreview = document.querySelector('.gambar-preview');
            console.log(gambar.file);
            imgPreview.style.display = 'block';

            const oFReader = new FileReader();

            oFReader.readAsDataURL(gambar.files[0]);
            oFReader.onload = function(oFRevent) {
                imgPreview.src = oFRevent.target.result;
            }
        }
    </script> -->
<script>
    var $modal = $("#modal_crop");
    var image = document.getElementById("image_crop");
    var cropper;
    var fileTypes = ["jpg", "jpeg", "png"];

    $("body").on("change", "#gambar", function(e) {
        var files = e.target.files;
        // console.log(files);
        var done = function(url) {
            image.src = url;
            $modal.modal({
                backdrop: "static",
                keyboard: false
            });
            $modal.modal("show");
        };

        var reader;
        var file;
        var url;
        if (files && files.length > 0) {
            file = files[0];
            var fileExt = file.type.split("/")[1]; // G
            if (fileTypes.indexOf(fileExt) !== -1) {
                if (URL) {
                    done(URL.createObjectURL(file));
                } else if (FileReader) {
                    reader = new FileReader();
                    reader.onload = function(e) {
                        done(reader.result);
                    };
                    reader.readAsDataURL(file);
                    $("#modal").modal("show");
                }
            } else {
                document.getElementById("gambar").value = "";
                // document.getElementById("img-hidden").value = "";
                document.querySelector(".gambar-preview").src = "";
                $(".error").html(
                    `<small class="text-danger">Tipe file harus gambar : JPG, JPEG, PNG</small>`
                );
            }
        }
    });

    $modal
        .on("shown.bs.modal", function() {
            cropper = new Cropper(image, {
                aspectRatio: 20 / 6,
                // viewMode: 3,
                preview: ".preview",
                autoCropArea: 1,
                // zoomable: false,
                // scalable: false,
                movable: false,
                // cropBoxResizable: true,
            });
        })
        .on("hidden.bs.modal", function() {
            cropper.destroy();
            cropper = null;
        });

    $("#crop").click(function() {
        canvas = cropper.getCroppedCanvas({
            width: 533,
            height: 160,
        });
        canvas.toBlob(function(blob) {
            url = URL.createObjectURL(blob);
            var reader = new FileReader();
            reader.readAsDataURL(blob);
            reader.onloadend = function() {
                var base64data = reader.result;

                var image = new Image();
                image.src = base64data;
                const imgPreview = document.querySelector(".gambar-preview");
                document.querySelector("#gambar_fix").value = image.src;
                imgPreview.style.display = "block";
                imgPreview.src = image.src;
                $modal.modal("hide");
                // console.log(image.src);
            };
        });
    });

    $(".tutup").click(function() {
        $modal.modal("hide");
        document.getElementById("gambar").value = "";
    });
</script>
<script type="text/javascript">
    $(document).ready(function() {
        $('#add_newspaper').click(function() {
            $('#form-newspaper').trigger("reset");
            $('.gambar-preview').hide();
            $('#gambar_fix').val('');
            $('#gambar-error').html('');
            // $('#title-error').html('');
        });

        $('body').on('click', '#save_newspaper', function(event) {
            event.preventDefault();

            const action = 'add_newspaper';
            // const title = $('#title').val();
            const gambar_input = $('#gambar_fix').val();


            const formData = new FormData();
            formData.append('action', action);
            // formData.append('title', title);
            formData.append('gambar', gambar_input);

            $.ajax({
                type: 'POST',
                url: 'ajax/newspaper_ajax.php',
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

                    // if (data.title) {
                    //     $('#title-error').html(data.title);
                    // } else {
                    //     $('#title-error').html('');
                    // }
                    if (data.gambar) {
                        $('#gambar-error').html(data.gambar);
                    } else {
                        $('#gambar-error').html('');
                    }
                },

            });
        });
        $('body').on('click', '.delete', function() {
            if (confirm("Anda yakin ingin menghapusnya ?") == true) {
                var id = $(this).data('id');

                const action = 'delete_newspaper';
                const formData = new FormData();
                formData.append('action', action);
                formData.append('id', id);
                console.log('id', id);
                $.ajax({
                    type: 'POST',
                    url: 'ajax/newspaper_ajax.php',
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
            console.log(status);
            if (status == 1) {
                var value = 0;
            } else {
                var value = 1;
            }
            const action = 'ubah_status';
            const formData = new FormData();
            formData.append('action', action);
            formData.append('id', id);
            formData.append('value', value);
            // console.log(status);
            $.ajax({
                type: 'POST',
                url: 'ajax/newspaper_ajax.php',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(data) {
                    console.log(data);
                    window.location.reload();
                }
            });

        });


        var table = $('#example').DataTable({
            searching: false
        });
    });
</script>