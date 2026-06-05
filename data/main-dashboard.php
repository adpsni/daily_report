<?php if (isset($_GET['c']) == 1) {
    include 'conn.php';
} else {
    include 'index.php';
}
$time_sekarang = time();
if ($user_name == 'Administrator' or $user_name == 'Admin') {
    $balik = 'BGA';
} elseif (substr($user_name, 0, 3) == 'REG' or substr($user_name, 0, 3) == 'Are' or substr($user_name, 0, 3) == 'KAL' or substr($user_name, 0, 3) == 'RIA') {
    $balik = $user_name;
} else {
    $balik = '';
}
if (isset($_GET['pu']) == '') {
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
    $pi = date("d-m-Y", strtotime("-1 day", $time_sekarang));
} else {
    $pi = date("d-m-Y", strtotime($_GET['pi']));
}

if (!isset($_GET['pl']) || $_GET['pl'] == '') {
    $pl = date("d-m-Y", strtotime("-2 day", $time_sekarang));
} else {
    $pl = date("d-m-Y", strtotime($_GET['pl']));
}
$directoryURI = $_SERVER['REQUEST_URI'];
$queryString = parse_url($directoryURI, PHP_URL_QUERY);
parse_str($queryString, $queryParams);
$tab_id = isset($queryParams['tab_id']) ? $queryParams['tab_id'] : 'management';

?>
<style>
    .gradient {

        background: rgb(255, 255, 255);
        background: linear-gradient(90deg, rgba(255, 255, 255, 1) 45%, rgba(227, 241, 157, 1) 81%);
        font-weight: bold;
        color: #007bff;
    }
</style>
<link rel="stylesheet" href="../include/select2/css/select2.min.css">
<link rel="stylesheet" href="../include/select2-bootstrap4-theme/select2-bootstrap4.min.css">
<script src="../include/select2/js/select2.full.min.js"></script>

<link href="../JQuery/smoothness/jquery-ui-1.10.3.custom.css" rel="stylesheet">
<script src="../JQuery/jquery-ui-1.10.3.custom.js"></script>

<link rel="stylesheet" type="text/css" href="DataTables/datatables.min.css" />
<script type="text/javascript" src="DataTables/datatables.min.js"></script>

<style type="text/css">
    div.ui-datepicker {
        font-size: 16px;
        text-align: center;
    }
</style>
<style>
    .table-responsive>.fixed-column {
        position: absolute;
        display: inline-block;
        width: auto;
        border-right: 1px solid #ddd;
        background: #FFF;
    }

    @media(min-width:768px) {
        .table-responsive>.fixed-column {
            display: none;
        }
    }
</style>



<input type="hidden" id="region" value="<?= $pu ?>">
<input type="hidden" id="tgl_hi" value="<?= $pi ?>">
<input type="hidden" id="tgl_hl" value="<?= $pl ?>">
<main id="main" class="main">
    <div id="zoom_content">
        <section class="section">
            <nav class="navbar bg-body-tertiary" style="padding-left :0; margin-left:0;">
                <form class="justify-content-start">
                    <a onclick="open_tab('management')" href="#" id="management" class="btn btn-outline-primary mt-2" type="button">DASHBOARD MANAGEMENT</a>

                    <a onclick="open_tab('estate')" id="estate" href="#" class=" btn btn-outline-primary mt-2" type="button">DASHBOARD ESTATE</a>
                    <a onclick="open_tab('mill')" id="mill" href="#" class=" btn btn-outline-primary mt-2" type="button">DASHBOARD MILL</a>
                </form>
                <!-- <div class="text-end">
                    <a href="https://dashboard.bumitama.com/portal" class="btn btn-danger">Back to menu</a>
                </div> -->
            </nav>

        </section>
        <section>
            <ul class="nav nav-tabs" role="tablist" id="tabContainer"></ul>
            <div class="tab-content">
                <div id="tab-pane">
                </div>
                <div class="text-center">
                    <button class="btn btn-warning" type="button" id="load_tab" style="display:none" disabled>
                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                        Proses...
                    </button>
                </div>
            </div>
        </section>
    </div>
</main>

<script>
    var currentRequest = null;
    var currentChartRequests = [];

    $(document).ready(function() {
        var tab_id = <?= json_encode($tab_id) ?>;
        open_tab(tab_id);


        window.addEventListener('beforeunload', function() {
            abortAllRequests();
        });
    });

    function abortAllRequests() {

        if (currentRequest) {
            currentRequest.abort();
            currentRequest = null;
        }
        currentChartRequests.forEach(request => {
            if (request) request.abort();
        });
        currentChartRequests = [];
    }

    function open_tab(item) {
        abortAllRequests();

        var tab_id = [];
        if (item == 'management') {
            tab_id = [{
                    key: 'main-dashboard_v1',
                    name: 'Dashboard V1'
                },
                {
                    key: 'main-dashboard_v2',
                    name: 'Dashboard V2'
                }
            ];

        } else if (item == 'estate') {
            tab_id = [{
                key: 'estate_summary',
                name: 'Summary'
            }];
        } else if (item == 'mill') {
            tab_id = [{
                key: 'mill_summary',
                name: 'Summary'
            }];
        }

        var tabHTML = '';
        tab_id.forEach(row => {
            tabHTML += `<li class="nav-item">
      <a onclick="show_tab('${row.key}')" id="${row.key}" class="nav-link text-secondary tab" href="#" role="tab" data-toggle="tab">${row.name}</a>
    </li>`;
        });

        $('.active').removeClass('active');
        $('#' + item).addClass('active');
        $('#tabContainer').html(tabHTML);

        var firstTab = $('#tabContainer li a').first();
        if (firstTab.length) {
            var firstTabId = firstTab.attr('id');
            show_tab(firstTabId);
            firstTab.addClass('active gradient').css({
                'background': 'linear-gradient(90deg, rgba(255,255,255,1) 45%, rgba(227,241,157,1) 81%)',
                'font-weight': 'bold',
                'color': '#007bff'
            });
        }
    }

    function show_tab(tab) {
      
        abortAllRequests();

        $('#content').html('');
        $('.nav-item .gradient').removeAttr('style').removeClass('active gradient');
        $('.nav-item #' + tab).css({
            'background': 'linear-gradient(90deg, rgba(255,255,255,1) 45%, rgba(227,241,157,1) 81%)',
            'font-weight': 'bold',
            'color': '#007bff'
        }).addClass('gradient');

        $("#load_tab").fadeIn();

        var pu = $('#region').val();
        var pi = $('#tgl_hi').val();
        var pl = $('#tgl_hl').val();

        currentRequest = $.ajax({
            type: 'get',
            url: 'dashboard/' + tab,
            data: {
                pu,
                pi,
                pl
            },
            success: function(data) {
                $("#load_tab").fadeOut();
                $('#tab-pane').html(data);
                currentRequest = null;
            },
            error: function(error) {
                console.error('Error:', error);
                $("#load_tab").fadeOut();
                currentRequest = null;
            }
        });
    }
</script>