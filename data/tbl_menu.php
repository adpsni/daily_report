<?php
include 'index.php';
include 'fungsi.php';
include 'include.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
    </script>  ';

$rt = mysqli_query($conn, "SELECT * FROM db_user ");
$noid = mysqli_num_rows($rt) + 1;    ?>

<main id="main" class="main">
    <div id="zoom_content">
        <div class="pagetitle">
            <h1>Setting Menu
                <?php
                // echo '<span style="margin-left:80">
                // <a style="cursor:pointer; appearance:icon; width:180" class="btn btn-success" href="menu_add">Tambah Menu</a>   
                // </span><br>';
                ?>
            </h1>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <div id="trial"></div>
                            <div class="table-responsive">
                                <table id="table_menu" class="table-hover table-bordered" width="100%">
                                    <thead class="bg-info">
                                        <tr class="text-white bg-info" style="border: 1px solid black">
                                            <th style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center">No</th>
                                            <th style="vertical-align:middle;text-align:center">Sub</th>
                                            <th style="vertical-align:middle;text-align:center">Order 1</th>
                                            <th style="vertical-align:middle;text-align:center">Group 1</th>
                                            <th style="vertical-align:middle;text-align:center">Order 2</th>
                                            <th style="vertical-align:middle;text-align:center">Group 2</th>
                                            <th style="vertical-align:middle;text-align:center">Group 3</th>
                                            <th style="vertical-align:middle;text-align:center">File<br>Link</th>
                                            <th style="vertical-align:middle;text-align:center">Header<br>Name</th>
                                            <th style="vertical-align:middle;text-align:center">Status<br>Aktif</th>
                                            <th style="vertical-align:middle;text-align:center">Status<br>Module</th>

                                            <th style="vertical-align:middle;text-align:center">Admin</th>
                                            <th style="vertical-align:middle;text-align:center">Khusus</th>
                                            <th style="vertical-align:middle;text-align:center">General</th>
                                            <th style="vertical-align:middle;text-align:center">Upload</th>
                                        </tr>
                                    </thead>
                                    <tbody style="cursor:pointer">
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>
<script src="modal/sweetalert2.toast.js"></script>
<script src="modal/sweetalert2.all.min.js"></script>
<link rel='stylesheet' href='modal/sweetalert2.min.css'>
<script type="text/javascript">
    function pesan_update_row(tipe, pesan) {
        var id = document.getElementById('trial');
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-start',
            showConfirmButton: false,
            target: id,
            timer: 2000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        })

        Toast.fire({
            icon: tipe,
            title: tipe,
            text: pesan
        })
    }
</script>

<script>
    $(document).ready(function() {
        $.fn.DataTable.ext.errMode = 'none';
        var prt = ["-Pilih-", "Publish", "Development"];
        var table_menu = $('#table_menu').DataTable({
            paging: false,
            bSort: false,
            info: false,
            searching: true,
            'autoWidth': false,
            procesing: true,
            'serverMethod': 'post',
            'ajax': {
                'url': 'tbl-menu-table.php',
                'data': function(data) {}
            },
            'columns': [{
                    data: 'no'
                },
                {
                    data: 'sub1',
                    'className': 'dt-nowrap',
                    "visible": true
                },
                {
                    data: 'order1',
                    'className': 'dt-nowrap',
                    "visible": true
                },
                {
                    data: 'group1',
                    'className': 'dt-nowrap'
                },
                {
                    data: 'order2',
                    'className': 'dt-nowrap'
                },
                {
                    data: 'group2',
                    'className': 'dt-nowrap'
                },
                {
                    data: 'group3',
                    'className': 'dt-nowrap'
                },
                {
                    data: 'file_link',
                    'className': 'dt-nowrap'
                },
                {
                    data: 'head',
                    'className': 'dt-nowrap'
                },
                {
                    data: 'status',
                    "render": function(data, type, row, meta) {
                        var $input = $("<input type='text' class='form-control status' id='status" + (meta.row + 1) + "' value='" + data + "' style='width:60px;border:0; text-align:center'>");
                        return $input.prop("outerHTML");
                        return meta;
                    }
                },
                {
                    data: 'status_module',
                    "render": function(data, type, row, meta) {
                        var $select = $("<select class='form-control status_module select2bs4' id='status_module" + (meta.row + 1) + "' style='width:200px;border:0'></select>", {});
                        $.each(prt, function(k, v) {
                            var $option = $("<option></option>", {
                                "text": v,
                                "value": v
                            });
                            if (v === data) {
                                $option.attr("selected", "selected")
                            }
                            $select.append($option);
                        });
                        return $select.prop("outerHTML");
                        return meta;
                    }
                },
                {
                    data: 'Administrator',
                    "render": function(data, type, row, meta) {
                        var $input = $("<input type='text' class='form-control admin' id='Administrator" + (meta.row + 1) + "' value='" + data + "' style='width:60px;border:0; text-align:center'>");
                        return $input.prop("outerHTML");
                        return meta;
                    }
                },
                {
                    data: 'Khusus',
                    "render": function(data, type, row, meta) {
                        var $input = $("<input type='text' class='form-control khusus' id='Khusus" + (meta.row + 1) + "' value='" + data + "' style='width:60px;border:0; text-align:center'>");
                        return $input.prop("outerHTML");
                        return meta;
                    }
                },
                {
                    data: 'General',
                    "render": function(data, type, row, meta) {
                        var $input = $("<input type='text' class='form-control general' id='General" + (meta.row + 1) + "' value='" + data + "' style='width:60px;border:0; text-align:center'>");
                        return $input.prop("outerHTML");
                        return meta;
                    }
                },
                {
                    data: 'Admin_Upload',
                    "render": function(data, type, row, meta) {
                        var $input = $("<input type='text' class='form-control upload' id='Admin_Upload" + (meta.row + 1) + "' value='" + data + "' style='width:60px;border:0; text-align:center'>");
                        return $input.prop("outerHTML");
                        return meta;
                    }
                },

            ],
            columnDefs: [{
                className: "dt-center",
                targets: [0, 1, 2, 4]
            }],
            rowCallback: function(row, data) {
                // $('td:eq(3)', row).css('color', 'blue');
                // $('td:eq(3)', row).css('font-size', 'bold');
            },
        });
        $('#table_menu tbody').on('keyup', '.status', function(e) {
            var row = $(this).parents('tr')[0];
            var fn = $(this).closest('tr').find('.status').val();
            if (e.which == 13) {
                kalkulasi_status(table_menu.row(row).data().sub1, table_menu.row(row).data().order1, 'status', fn);
            }
        });
        $('#table_menu').on('change', 'select', function() {
            var row = $(this).parents('tr')[0];
            var fn = $(this).closest('tr').find('.status_module').val();
            kalkulasi_status(table_menu.row(row).data().sub1, table_menu.row(row).data().order1, 'status_module', fn);
        });
        $('#table_menu tbody').on('keyup', '.admin', function(e) {
            var row = $(this).parents('tr')[0];
            var fn = $(this).closest('tr').find('.admin').val();
            if (e.which == 13) {
                kalkulasi_status(table_menu.row(row).data().sub1, table_menu.row(row).data().order1, 'Administrator', fn);
            }
        });
        $('#table_menu tbody').on('keyup', '.khusus', function(e) {
            var row = $(this).parents('tr')[0];
            var fn = $(this).closest('tr').find('.khusus').val();
            if (e.which == 13) {
                kalkulasi_status(table_menu.row(row).data().sub1, table_menu.row(row).data().order1, 'Khusus', fn);
            }
        });
        $('#table_menu tbody').on('keyup', '.general', function(e) {
            var row = $(this).parents('tr')[0];
            var fn = $(this).closest('tr').find('.general').val();
            if (e.which == 13) {
                kalkulasi_status(table_menu.row(row).data().sub1, table_menu.row(row).data().order1, 'General', fn);
            }
        });
        $('#table_menu tbody').on('keyup', '.upload', function(e) {
            var row = $(this).parents('tr')[0];
            var fn = $(this).closest('tr').find('.upload').val();
            if (e.which == 13) {
                kalkulasi_status(table_menu.row(row).data().sub1, table_menu.row(row).data().order1, 'Admin_Upload', fn);
            }
        });

        function kalkulasi_status(sub1, order1, kode, fn) {
            $.ajax({
                url: 'proses/update-menu.php',
                type: "post",
                data: 'sub1=' + sub1 + '&order1=' + order1 + '&kode=' + kode + '&fn=' + fn,
                success: function(data) {
                    // $('#trial').html(data);
                    obj = JSON.parse(data);
                    $.each(obj, function(index, item) {
                        pesan_update_row(item.tipe, item.pesan);
                    });
                    table_menu.ajax.reload();
                }
            });
        }
        // $( '#table_user' ).on( 'click', '.link_user', function () {
        // 	var row = $(this).parents('tr')[0];
        // 	var	id = table_user.row(row).data().id;
        //     window.location = 'username_add.php?usr=' + id;
        // });
    });
</script>