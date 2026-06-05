<?php include '../../conn.php';

$startdate = date('Y-m-d', strtotime($_GET['startdate']));
$enddate = date('Y-m-d', strtotime($_GET['enddate']));

$query = mysqli_query($conn, "SELECT a.fullname, a.date_login, a.view_by, a.view_ip, b.jabatan, b.level_user, b.pengguna  
FROM db_user_login_monitoring a
JOIN (
    SELECT * FROM db_user 
    GROUP BY fullname
) b ON a.fullname = b.fullname
WHERE LEFT(a.date_login,10) BETWEEN '$startdate' AND '$enddate'
ORDER BY a.date_login DESC");

$filename = "Visitor_" . date('d-m-Y', strtotime($startdate)) . "_to_" . date('d-m-Y', strtotime($enddate)) . ".xls";

// Header untuk download Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Pragma: no-cache");
header("Expires: 0");

?>
<html>
<head>
<meta charset="utf-8">
</head>
<body>
<table border="1" cellpadding="5" cellspacing="0">
    <thead>
        <tr style="background-color: #17a2b8; color: #ffffff; font-weight: bold;">
            <th>No</th>
            <th>Nama User</th>
            <th>Pengguna</th>
            <th>Jabatan</th>
            <th>Level</th>
            <th>Last Login</th>
            <th>View By</th>
            <th>IP Address</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 0;
        if (mysqli_num_rows($query) > 0) {
            while ($row = mysqli_fetch_assoc($query)) {
                $no++;
        ?>
        <tr>
            <td align="center"><?php echo $no; ?></td>
            <td><?php echo htmlspecialchars($row['fullname']); ?></td>
            <td><?php echo htmlspecialchars($row['pengguna']); ?></td>
            <td><?php echo htmlspecialchars($row['jabatan']); ?></td>
            <td><?php echo str_replace('_', ' ', $row['level_user']); ?></td>
            <td align="center"><?php echo date("d-m-Y H:i:s", strtotime($row['date_login'])); ?></td>
            <td align="center"><?php echo htmlspecialchars($row['view_by']); ?></td>
            <td align="center"><?php echo htmlspecialchars($row['view_ip']); ?></td>
        </tr>
        <?php
            }
        } else {
        ?>
        <tr>
            <td colspan="8" align="center">Tidak ada data</td>
        </tr>
        <?php } ?>
    </tbody>
</table>
<br>
<table>
    <tr>
        <td><strong>Period:</strong></td>
        <td><?php echo date('d-m-Y', strtotime($startdate)) . ' s/d ' . date('d-m-Y', strtotime($enddate)); ?></td>
    </tr>
    <tr>
        <td><strong>Total Visitor:</strong></td>
        <td><?php echo $no; ?></td>
    </tr>
    <tr>
        <td><strong>Export Date:</strong></td>
        <td><?php echo date('d-m-Y H:i:s'); ?></td>
    </tr>
</table>
</body>
</html>
