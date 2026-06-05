<?php
include '../../conn.php';
$tahun = $_POST['tahun'];
$kelompok = $_POST['kelompok'];
$provinsi = $_POST['provinsi'];
$class = $_POST['class'];
$region = $_POST['region'];
$conditions = [];
$params = [];
$types = "";
if (!empty($tahun)) {
  $conditions[] = "tahun = ?";
  $params[] = $tahun;
  $types .= "s";
}
if (!empty($kelompok)) {
  $conditions[] = "kelompok = ?";
  $params[] = $kelompok;
  $types .= "s";
}
if (!empty($provinsi)) {
  $conditions[] = "nama_provinsi = ?";
  $params[] = $provinsi;
  $types .= "s";
}
if (!empty($class)) {
  $conditions[] = "class = ?";
  $params[] = $class;
  $types .= "s";
}
if (!empty($region)) {
  $conditions[] = "nama_region = ?";
  $params[] = $region;
  $types .= "s";
}


$whereClause = "";
if (count($conditions) > 0) {
  $whereClause = "WHERE " . implode(" AND ", $conditions);
}

$sql = "SELECT * FROM master_unit_usaha $whereClause ORDER BY id ASC";
$stmt = $conn_master->prepare($sql);

if (!empty($types)) {
  $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_all(MYSQLI_ASSOC);

// var_dump($data);
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=MASTER UNIT.xls");
?>
<h1>MASTER UNIT</h1>

<table cellpadding="0" cellspacing="0" border="1" class="display" id="example">
  <thead class="bg-primary">
    <tr class="text-white" style="border: 1px solid black;background:#ccff99">
      <th style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center">TAHUN</th>
      <th style="vertical-align:middle;text-align:center">ID PROVINSI</th>
      <th style="vertical-align:middle;text-align:center">NAMA PROVINSI</th>
      <th style="vertical-align:middle;text-align:center">CLASS</th>
      <th style="vertical-align:middle;text-align:center">ID REGION</th>
      <th style="vertical-align:middle;text-align:center">REGION</th>
      <th style="vertical-align:middle;text-align:center">CLUSTER REGION</th>
      <th style="vertical-align:middle;text-align:center">UNIT</th>
      <th style="vertical-align:middle;text-align:center">KELOMPOK</th>
      <th style="vertical-align:middle;text-align:center">STATUS</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($data as $row): ?>
      <tr>
        <td style="vertical-align:middle;text-align:center"><?= htmlspecialchars($row['tahun']) ?></td>
        <td style="vertical-align:middle;text-align:center"><?= htmlspecialchars($row['id_provinsi']) ?></td>
        <td style="vertical-align:middle;text-align:left"><?= htmlspecialchars($row['nama_provinsi']) ?></td>
        <td style="vertical-align:middle;text-align:left"><?= htmlspecialchars($row['class']) ?></td>
        <td style="vertical-align:middle;text-align:center"><?= htmlspecialchars($row['id_region']) ?></td>
        <td style="vertical-align:middle;text-align:left"><?= htmlspecialchars($row['nama_region']) ?></td>
        <td style="vertical-align:middle;text-align:left"><?= htmlspecialchars($row['cluster_region']) ?></td>
        <td style="vertical-align:middle;text-align:left"><?= htmlspecialchars($row['nama_unit']) ?></td>
        <td style="vertical-align:middle;text-align:left"><?= htmlspecialchars($row['kelompok']) ?></td>
        <td style="vertical-align:middle;text-align:center"><?= htmlspecialchars($row['status']) ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>

</table>