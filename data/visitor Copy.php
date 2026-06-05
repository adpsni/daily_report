<?php include 'index.php';
include 'fungsi.php';
include 'include.php'; ?>
<main id="main" class="main">
    <div id="zoom_content">

        <div class="pagetitle">
            <h1>VISITOR</h1>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="form-group">
                                <ul class="nav nav-tabs" id="myTab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="grafik-tab" data-bs-toggle="tab" data-bs-target="#tab_grafik" type="button" role="tab" aria-controls="tab_grafik" aria-selected="false">Data Grafik</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="table-tab" data-bs-toggle="tab" data-bs-target="#tab_table" type="button" role="tab" aria-controls="tab_table" aria-selected="true">Data Table</button>
                                    </li>

                                </ul>
                                <div class="tab-content pt-2" id="myTabContent">
                                    <div class="tab-pane fade show active" id="tab_grafik" role="tabpanel" aria-labelledby="grafik-tab">
                                        <div class="col-md-12">
                                            <div id="grafik_user" style="height: 270px; width: 100%"></div>
                                        </div>

                                        <div class="col-md-2">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Tanggal</span>
                                                <input type="text" name="mulai" id="mulai" class="form-select" value="<?php echo date('d-m-Y', time()) ?>" maxlength="10" style="font-size:14px" readonly />
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <table id="table_visitor_today" class="table table-hover table-bordered" width="100%">
                                                <thead class="bg-info">
                                                    <tr class="text-white">
                                                        <th class="text-white bg-info" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center"">No</th>
                <th class=" text-white bg-info" style="vertical-align:middle;text-align:center">Nama User</th>
                                                        <th class="text-white bg-info" style="vertical-align:middle;text-align:center">Pengguna</th>
                                                        <th class="text-white bg-info" style="vertical-align:middle;text-align:center">Jabatan</th>
                                                        <th class="text-white bg-info" style="vertical-align:middle;text-align:center">Level</th>
                                                        <th class="text-white bg-info" style="vertical-align:middle;text-align:center">Last Login</th>
                                                        <th class="text-white bg-info" style="vertical-align:middle;text-align:center">View By</th>
                                                </thead>
                                                <tbody>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="tab_table" role="tabpanel" aria-labelledby="table-tab">
                                        <div class="table-responsive">
                                            <table id="table_visitor" class="table table-hover table-bordered" width="100%">
                                                <thead class="bg-primary">
                                                    <tr class="text-white" style="border: 1px solid black">
                                                        <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center"">No</th>
                <th class=" text-white bg-primary" style="vertical-align:middle;text-align:center">Nama User</th>
                                                        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Jabatan</th>
                                                        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Email</th>
                                                        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Last Login</th>
                                                        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">View By</th>
                                                </thead>
                                                <?php
                                                $i = 1;
                                                $result = mysqli_query($conn, "SELECT * FROM db_user order by last_login DESC");
                                                while ($row = mysqli_fetch_array($result)) {
                                                    $nama = $row["pengguna"];
                                                    $jabatan = $row["jabatan"];
                                                    $email = $row["email"];
                                                    $lokasi = $row["user"];
                                                    $r = $row["last_login"];
                                                    $view_by = $row["view_by"];
                                                    $last_login = date('d-m-Y', strtotime($r)) . ' | ' . substr($r, 11, 8);
                                                ?>
                                                    <tr>
                                                        <td class="td" style="position:sticky;left:0;z-index:2;text-align:center; width:30px"><?php echo $i; ?></td>
                                                        <td class="td" style="vertical-align:middle;text-align:left;white-space:nowrap"><?php echo $nama ?></td>
                                                        <td class="td" style="vertical-align:middle;text-align:left;white-space:nowrap"><?php echo $jabatan ?></td>
                                                        <td class="td" style="vertical-align:middle;text-align:left;white-space:nowrap"><?php echo $email ?></td>
                                                        <td class="td" style="vertical-align:middle;text-align:center;white-space:nowrap"><?php echo $last_login ?></td>
                                                        <td class="td" style="vertical-align:middle;text-align:center;white-space:nowrap"><?php echo $view_by ?></td>
                                                    </tr>
                                                <?php
                                                    $i++;
                                                }
                                                ?>
                                            </table>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>
<script>
    window.onload = function() {
        //table_visitor_today.ajax.reload();
        $.ajax({
            type: 'get',
            url: 'ajax/option/tbl-visitor-grafik-today.php',
            data: 'mulai=' + $('#mulai').val(),
            success: function(data) {
                $('#grafik_user').html(data);
            }
        });
    }
    $(document).ready(function() {
        var table = $('#table_visitor').DataTable({
            "aLengthMenu": [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "All"]
            ],
            "iDisplayLength": 50,
            bSort: false,
            fixedColumns: true,
            fixedColumns: {
                left: 1
            },
            fixedHeader: {
                header: true,
                footer: true
            }
        });
        $("#mulai").change(function() {
            $.ajax({
                type: 'get',
                url: 'ajax/option/tbl-visitor-grafik-today.php',
                data: 'mulai=' + $('#mulai').val(),
                success: function(data) {
                    $('#grafik_user').html(data);
                }
            });
            table_visitor_today.ajax.reload();
        });
        var table_visitor_today = $('#table_visitor_today').DataTable({
            paging: false,
            bSort: false,
            info: false,
            searching: false,
            fixedColumns: true,
            fixedColumns: {
                left: 2
            },
            'autoWidth': true,
            procesing: true,
            'serverMethod': 'post',
            'ajax': {
                'url': 'ajax/option/tbl-visitor-today.php',
                'data': function(data) {
                    data.mulai = $('#mulai').val();
                }
            },
            'columns': [{
                    data: 'no'
                },
                {
                    data: 'fullname',
                    'className': 'dt-nowrap'
                },
                {
                    data: 'pengguna',
                    'className': 'dt-nowrap'
                },
                {
                    data: 'jabatan',
                    'className': 'dt-nowrap'
                },
                {
                    data: 'level',
                    'className': 'dt-nowrap',
                    "visible": false
                },
                {
                    data: 'date_login',
                    'className': 'dt-nowrap view_nama'
                },
                {
                    data: 'view_by',
                    'className': 'dt-nowrap'
                },
            ],
            columnDefs: [{
                className: "dt-center",
                targets: [0, 4, 5]
            }],
        });
    });
</script>