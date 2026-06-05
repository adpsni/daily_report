<?php if (isset($_GET['c']) == 1) {
    include 'conn.php';
} else {
    include 'index.php';
}
if ($user_name == 'Administrator' or $user_name == 'Admin') {
    $balik = 'BGA';
} elseif (substr($user_name, 0, 3) == 'REG' or substr($user_name, 0, 3) == 'Are' or substr($user_name, 0, 3) == 'KAL' or substr($user_name, 0, 3) == 'RIA') {
    $balik = $user_name;
} else {
    $balik = '';
}
if (!isset($_GET['pu']) || $_GET['pu'] == '') {
    $pu = $balik;
} else {
    $pu = $_GET['pu'];
}
$pu0 = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE (nama_provinsi='$pu' or nama_region='$pu' or nama_unit='$pu') AND kelompok='Mill'");
if (mysqli_num_rows($pu0) == 0) {
    $pu = 'BGA';
} else {
    $pu = $pu;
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

// $tab_id = $_GET['tab_id'];
$directoryURI = $_SERVER['REQUEST_URI'];
$queryString = parse_url($directoryURI, PHP_URL_QUERY);
parse_str($queryString, $queryParams);
$tab_id = isset($queryParams['tab_id']) ? $queryParams['tab_id'] : null;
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
    /* .table-responsive>.fixed-column {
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
    } */
</style>

<input type="hidden" id="region" value="<?= $pu ?>">
<input type="hidden" id="tgl_hi" value="<?= $pi ?>">
<input type="hidden" id="tgl_hl" value="<?= $pl ?>">
<main id="main" class="main">
    <div id="zoom_content">
        <section class="section">
            <nav class="navbar bg-body-tertiary" style="padding-left :0; margin-left:0;">
                <form class="justify-content-start">
                    <?php
                    $kc2 = mysqli_query($conn, "SELECT * FROM db_menu WHERE sub1='1M' and $level_akses = 1 and status_module='Publish' order by sub1,order1 ");
                    $displayedButtons = [];

                    foreach ($kc2 as $fc2) {
                        $group2 = $fc2['group3'];
                        $file_link2 = $fc2['file_link'];
                        $detail_group2 = $fc2['group2'];
                        $detail_order2 = $fc2['order2'];

                        $titleButton = $detail_group2;

                        if ($tab_id == $file_link2) {
                            $sub_tab_id = $detail_group2;
                        }
                        if ($titleButton !== '') {
                            if (!in_array($titleButton, $displayedButtons)) {
                    ?>
                                <a onclick="open_tab('<?= $titleButton ?>')" id="<?= $titleButton ?>" href="#" class="btn btn-outline-primary mt-2" type="button"><?= str_replace("_", " ", $titleButton) ?></a>
                            <?php
                                $displayedButtons[] = $titleButton;
                            }
                        } else {
                            $url2 = 'kanban_tbs_internal_main' . '?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=' .  $file_link2;
                            ?>
                            <a href=" <?= $url2 ?>" id="<?= $file_link2 ?>" href="#" class="btn btn-outline-primary mt-2" type="button"><?= str_replace("_", " ", $group2) ?></a>
                    <?php }
                    }
                    ?>

                </form>
                <?php
                // if (isset($_GET['mn'])) {
                //     $url = $dashboardPart . '?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl;
                // } else {
                $url = 'main-dashboard?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl;
                //} 
                ?>
                <div class="d-flex" style="margin-top: -10px;">
                    <a href="<?= $url ?> " class="btn btn-danger">Back Dashboard</a>
                </div>
            </nav>
        </section>

        <section class="mt-3">
            <ul class="nav nav-tabs" role="tablist" id="tabContainer">
                <?php
                if ($sub_tab_id == '') {
                    $kb2 = mysqli_query($conn, "SELECT * FROM db_menu WHERE sub1='1M' and file_link='$tab_id' and $level_akses = 1 and status_module='Publish' order by order1");
                } else {
                    $kb2 = mysqli_query($conn, "SELECT * FROM db_menu WHERE sub1='1M' and group2='$sub_tab_id' and $level_akses = 1 and status_module='Publish' order by order1");
                }

                foreach ($kb2 as $fn2) {
                    $link = $fn2['file_link'];
                ?>
                    <li class="nav-item">
                        <a onclick="show_tab('<?= $link ?>')" id="<?= $link ?>" class="nav-link text-secondary tab" href="#" role="tab" data-toggle="tab"><?= $fn2['group3'] ?></a>
                    </li>

                <?php
                } ?>
            </ul>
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
    $(document).ready(function() {
        var tab_id = <?php echo json_encode($tab_id) ?>;
        var sub_tab = <?php echo json_encode($sub_tab_id) ?>;
        if (sub_tab == '') {
            sub_tab = tab_id
        }
        $('#' + sub_tab).addClass('active')
        $('a #' + tab_id).addClass('active gradient');
        $('a #' + tab_id).css({
            'background': 'rgb(255, 255, 255)',
            'background': 'linear-gradient(90deg, rgba(255, 255, 255, 1) 45%, rgba(227, 241, 157, 1) 81%)',
            'font-weight': 'bold',
            'color': '#007bff'
        });

        show_tab(tab_id);
    });

    function open_tab(id) {
        var button_id = id;

        // $('#content').html('');
        $.ajax({
            type: 'get',
            url: 'kanban_tbs_internal/menu',
            data: 'id=' + button_id,
            success: function(data) {
                // console.log('data', data);
                $('.active').removeClass('active');
                $('#' + button_id).addClass('active')
                // console.log('id1', button_id);
                $('#tabContainer').html(data);
                var id = $('#tabContainer li a').first().attr('id');
                // console.log('id2', id);
                show_tab(id);
                $('#tabContainer li a').first().addClass('active gradient');
                $('#tabContainer li a').first().css({
                    'background': 'rgb(255, 255, 255)',
                    'background': 'linear-gradient(90deg, rgba(255, 255, 255, 1) 45%, rgba(227, 241, 157, 1) 81%)',
                    'font-weight': 'bold',
                    'color': '#007bff'
                });
            },
            error: function(error) {
                console.error('Error:', error);
            }
        });

    }

    function show_tab(tab) {
        // console.log('tab', tab);
        $('#content').html('');
        $('.nav-item .gradient').removeAttr('style');
        $('.nav-item .gradient').removeClass('active');
        $('.nav-item .gradient').removeClass('gradient');
        $('.nav-item #' + tab).css({
            'background': 'rgb(255, 255, 255)',
            'background': 'linear-gradient(90deg, rgba(255, 255, 255, 1) 45%, rgba(227, 241, 157, 1) 81%)',
            'font-weight': 'bold',
            'color': '#007bff'
        });
        $('.nav-item #' + tab).addClass('gradient')
        var id = tab;
        // console.log(id);
        $("#load_tab").fadeIn();
        var pu = $('#region').val()
        var pi = $('#tgl_hi').val()
        var pl = $('#tgl_hl').val()

        $.ajax({
            type: 'get',
            url: 'kanban_tbs_internal/' + id,
            data: 'pu=' + pu + '&pi=' + pi + '&pl=' + pl,
            success: function(data) {
                // console.log(data);
                $("#load_tab").fadeOut();
                $('#tab-pane').html(data);

            },
            error: function(error) {
                console.error('Error:', error);
            }
        });
    }


    // Example usage (replace 'id' with the actual value)
</script>