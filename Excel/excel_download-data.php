<?php
include '../data/conn.php';

function NewGuid()
{
    $sid = strtoupper(md5(uniqid(rand(), true)));
    $guidText = substr($sid, 0, 10);
    return $guidText;
}

//$Guid = strtolower(NewGuid());

if (isset($_GET['ep']) == '') {
    $ep = '';
} else {
    $ep = $_GET['ep'];
}
if ($ep == 1) {
    $tt = '.';
    $km = ',';
} elseif ($ep == 2) {
    $tt = '.';
    $km = '.';
}
$th = $_GET['th'];
$bl = $_GET['bl'];
$data = $_GET['data'];
//if(isset($_GET['bl'])){$bl=$_GET['bl'];}else{$bl='';}
//if(isset($_GET['data'])){$data=$_GET['data'];}else{$data='db_carlog_driver';}
$database = array();
$sql = mysqli_query($conn, 'SHOW TABLES FROM doc_dashboard_v2');
while ($row = mysqli_fetch_row($sql)) {
    $db = "{$row[0]}";
    array_push($database, array('db' => $db));
}

$qColumnNames = mysqli_query($conn, "SHOW COLUMNS FROM $data ") or die ('mysql error');
$numColumns = mysqli_num_rows($qColumnNames);
$x = 0;
while ($x < $numColumns) {
    $colname = mysqli_fetch_row($qColumnNames);
    $col[$colname[0]] = $colname[0];
    $x++;
}

error_reporting(E_ALL ^ E_NOTICE);
ini_set('display_errors', 'Off');
header('Content-type: application/vnd-ms-excel');
header("Content-Disposition: attachment; filename=$data.xls");
?>

<h1><?php echo $data ?></h1>
Print Date : <?php echo date('d-m-Y H:i:s'); ?>
<table border=1>
    <thead class="bg-primary">
        <tr style=" background:#33FF00">
            <th style="text-align:center">No</th>
            <!-- <th style="text-align:center">Kode</th> -->
            <?php foreach ($col as $key) {
                echo '<th style="text-align:center">' . $key . '</th>';
            } ?>
        </tr>
    </thead>
    <tbody>
        <?php $no = 0;
        if (
            $data == 'db_curah_hujan' ||
                $data == 'db_mill' ||
                $data == 'db_mill_dashboard' ||
                $data == 'db_mill_sistem' ||
                $data == 'db_mutubuah' ||
                $data == 'db_panen' ||
                $data == 'db_produksi_aktual_harian' ||
                $data == 'db_produksi_budget_harian' ||
                $data == 'db_pusingan_blok' ||
                $data == 'db_trs_harian' ||
                $data == 'db_trs_tbsint_harian'
        ) {
            //if($data == 'db_carlog_driver' or $data == 'db_carlog_posting' or $data == 'db_carlog_validasi'){
            $wh = " where tahun='$th' and periode='$bl' ";
        } else if ($data == 'db_produksi_btec') {
            $wh = " where year(dateout)='$th' and month(dateout)='$bl' ";
        } else {
            $wh = '';
        }
        $query = mysqli_query($conn, "select * From $data $wh ");
        while ($r = mysqli_fetch_array($query)) {
            $no++; ?>
            <tr>
                <td style="text-align:center"><?php echo $no; ?></td>
                <!-- <td style="text-align:center"><?php  // echo strtolower(NewGuid());
        ?></td> -->
                <?php foreach ($col as $key) {
                    echo '<td>' . str_replace($tt, $km, $r[$key]) . '</td>';
                } ?>
            </tr>
        <?php
        }
                ?>
    </tbody>
</table>