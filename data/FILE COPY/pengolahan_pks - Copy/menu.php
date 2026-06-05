<?php
include '../conn.php';
// include '../fungsi.php';
$id = $_GET['id'];
$kb2 = mysqli_query($conn, "SELECT * FROM db_menu WHERE sub1='1C' and group2='$id' and $level_akses = 1 and status_module='Publish' order by order1");

while ($fn2 = mysqli_fetch_array($kb2)) {
    $link = $fn2['file_link'];

?>
    <li class="nav-item">
        <a onclick="show_tab('<?= $link ?>')" id="<?= $link ?>" class="nav-link text-secondary tab" href="#" role="tab" data-toggle="tab"><?= $fn2['group3']; ?></a>
    </li>

<?php
} ?>