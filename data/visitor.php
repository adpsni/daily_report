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

                                        <!-- Filter Tanggal Start - End -->
                                        <div class="row mb-3 mt-2">
                                            <div class="col-md-3">
                                                <div class="input-group">
                                                    <span class="input-group-text">Start</span>
                                                    <input type="text" name="startdate" id="startdate" class="form-control" value="<?php echo date('d-m-Y', time()) ?>" maxlength="10" style="font-size:14px" readonly />
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="input-group">
                                                    <span class="input-group-text">End</span>
                                                    <input type="text" name="enddate" id="enddate" class="form-control" value="<?php echo date('d-m-Y', time()) ?>" maxlength="10" style="font-size:14px" readonly />
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <button type="button" id="btn_filter" class="btn btn-primary"><i class="fa fa-search"></i> Filter</button>
                                                <button type="button" id="btn_export" class="btn btn-success"><i class="fa fa-file-excel-o"></i> Export Excel</button>
                                            </div>
                                        </div>

                                        <div class="table-responsive">
                                            <table id="table_visitor_today" class="table table-hover table-bordered" width="100%">
                                                <thead class="bg-info">
                                                    <tr class="text-white">
                                                        <th class="text-white bg-info" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center">No</th>
                                                        <th class="text-white bg-info" style="vertical-align:middle;text-align:center">Nama User</th>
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
                                        <!-- Filter Tanggal Start - End untuk Data Table -->
                                        <div class="row mb-3 mt-2">
                                            <div class="col-md-3">
                                                <div class="input-group">
                                                    <span class="input-group-text">Start</span>
                                                    <input type="text" name="table_startdate" id="table_startdate" class="form-control" value="<?php echo date('d-m-Y', time()) ?>" maxlength="10" style="font-size:14px" readonly />
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="input-group">
                                                    <span class="input-group-text">End</span>
                                                    <input type="text" name="table_enddate" id="table_enddate" class="form-control" value="<?php echo date('d-m-Y', time()) ?>" maxlength="10" style="font-size:14px" readonly />
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <button type="button" id="btn_filter_table" class="btn btn-primary"><i class="fa fa-search"></i> Filter</button>
                                                <button type="button" id="btn_export_table" class="btn btn-success"><i class="fa fa-file-excel-o"></i> Export Excel</button>
                                            </div>
                                        </div>

                                        <div class="table-responsive">
                                            <table id="table_visitor" class="table table-hover table-bordered" width="100%">
                                                <thead class="bg-primary">
                                                    <tr class="text-white" style="border: 1px solid black">
                                                        <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center">No</th>
                                                        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Nama User</th>
                                                        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Jabatan</th>
                                                        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Email</th>
                                                        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Last Login</th>
                                                        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">View By</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                </tbody>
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
        loadGrafik();
    }

    function loadGrafik() {
        $.ajax({
            type: 'get',
            url: 'ajax/option/tbl-visitor-grafik-today.php',
            data: 'enddate=' + $('#enddate').val(),
            success: function(data) {
                $('#grafik_user').html(data);
            }
        });
    }

    $(document).ready(function() {
        // Datepicker untuk startdate dan enddate (Grafik tab)
        $("#startdate").datepicker({
            dateFormat: "dd-mm-yy",
            changeMonth: true,
            changeYear: true,
            onClose: function(selectedDate) {
                $("#enddate").datepicker("option", "minDate", selectedDate);
            }
        });
        $("#enddate").datepicker({
            dateFormat: "dd-mm-yy",
            changeMonth: true,
            changeYear: true,
            onClose: function(selectedDate) {
                $("#startdate").datepicker("option", "maxDate", selectedDate);
            }
        });

        // Datepicker untuk table_startdate dan table_enddate (Table tab)
        $("#table_startdate").datepicker({
            dateFormat: "dd-mm-yy",
            changeMonth: true,
            changeYear: true,
            onClose: function(selectedDate) {
                $("#table_enddate").datepicker("option", "minDate", selectedDate);
            }
        });
        $("#table_enddate").datepicker({
            dateFormat: "dd-mm-yy",
            changeMonth: true,
            changeYear: true,
            onClose: function(selectedDate) {
                $("#table_startdate").datepicker("option", "maxDate", selectedDate);
            }
        });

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
            },
            'autoWidth': true,
            processing: true,
            'serverMethod': 'post',
            'ajax': {
                'url': 'ajax/option/tbl-visitor-all.php',
                'data': function(data) {
                    data.startdate = $('#table_startdate').val();
                    data.enddate = $('#table_enddate').val();
                }
            },
            'columns': [
                { data: 'no' },
                { data: 'pengguna', 'className': 'dt-nowrap' },
                { data: 'jabatan', 'className': 'dt-nowrap' },
                { data: 'email', 'className': 'dt-nowrap' },
                { data: 'last_login', 'className': 'dt-nowrap dt-center' },
                { data: 'view_by', 'className': 'dt-nowrap dt-center' }
            ],
            columnDefs: [{
                className: "dt-center",
                targets: [0]
            }],
        });

        var table_visitor_today = $('#table_visitor_today').DataTable({
            paging: true,
            "aLengthMenu": [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "All"]
            ],
            "iDisplayLength": 25,
            bSort: false,
            info: true,
            searching: true,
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
                    data.startdate = $('#startdate').val();
                    data.enddate = $('#enddate').val();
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

        // Tombol Filter (Grafik tab)
        $("#btn_filter").click(function() {
            loadGrafik();
            table_visitor_today.ajax.reload();
        });

        // Tombol Export Excel (Grafik tab)
        $("#btn_export").click(function() {
            var startdate = $('#startdate').val();
            var enddate = $('#enddate').val();
            window.location.href = 'ajax/option/export-visitor-excel.php?startdate=' + startdate + '&enddate=' + enddate;
        });

        // Tombol Filter (Table tab)
        $("#btn_filter_table").click(function() {
            table.ajax.reload();
        });

        // Tombol Export Excel (Table tab)
        $("#btn_export_table").click(function() {
            var startdate = $('#table_startdate').val();
            var enddate = $('#table_enddate').val();
            window.location.href = 'ajax/option/export-visitor-all-excel.php?startdate=' + startdate + '&enddate=' + enddate;
        });
    });
</script>