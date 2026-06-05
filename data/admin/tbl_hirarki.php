
<?php
include '../conn.php';

$action = isset($_POST['action']) ? $_POST['action'] : '';

if ($action === 'add') {
    add();
} elseif ($action === 'edit') {
    edit();
} elseif ($action === 'update') {
    update();
} elseif ($action === 'delete') {
    delete();
} elseif ($action === 'ubah_status') {
    ubah_status();
} elseif ($action === 'get_data') {
    get_data();
} else {
    get_data_select();
}

function get_data_select()
{
    include '../conn.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $kelompok = $_POST['kelompok'];
        $provinsi = $_POST['provinsi'];
        $class = $_POST['class'];
        $tipe = $_POST['tipe'];

        $conditions = [];
        $params = [];
        $types = "";
        if ($tipe == 'provinsi') {
            $group = 'GROUP BY nama_provinsi';
            $field = 'nama_provinsi as name';
        } elseif ($tipe == 'class') {
            $group = 'GROUP BY class';
            $field = 'class as name';
        } elseif ($tipe == 'region') {
            $group = 'GROUP BY nama_region';
            $field = 'nama_region as name';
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
        $whereClause = "";
        if (count($conditions) > 0) {
            $whereClause = "WHERE " . implode(" AND ", $conditions);
        }

        $sql = "SELECT $field FROM master_unit_usaha $whereClause $group ORDER BY id ASC";
        $stmt = $conn_master->prepare($sql);

        if (!empty($types)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $data = $result->fetch_all(MYSQLI_ASSOC);

            echo json_encode($data, JSON_PRETTY_PRINT);
        } else {
            echo json_encode([]);
        }
    }
}

function get_data()
{
    include '../conn.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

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
        if ($result->num_rows > 0) {
            $data = $result->fetch_all(MYSQLI_ASSOC);

            echo json_encode($data, JSON_PRETTY_PRINT);
        } else {
            echo json_encode([]);
        }
    }
}

function add()
{
    include '../conn.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        // Ambil dan sanitasi input
        $tahun       = isset($_POST['tahun']) ? (int)$_POST['tahun'] : 0;
        $kelompok    = isset($_POST['kelompok']) ? trim($_POST['kelompok']) : '';
        $provinsi    = isset($_POST['provinsi']) ? trim($_POST['provinsi']) : '';
        $class       = isset($_POST['class']) ? trim($_POST['class']) : '';
        $region      = isset($_POST['region']) ? trim($_POST['region']) : '';
        $nama_unit   = isset($_POST['nama_unit']) ? trim($_POST['nama_unit']) : '';
        $status      = isset($_POST['status']) ? trim($_POST['status']) : '';

        // Validasi input kosong
        $response = [];

        if (empty($tahun))      $response['tahun'] = 'Silahkan pilih tahun.';
        if (empty($kelompok))   $response['kelompok'] = 'Silahkan pilih kelompok.';
        if (empty($provinsi))   $response['provinsi'] = 'Silahkan pilih provinsi.';
        if (empty($class))      $response['class'] = 'Silahkan pilih class.';
        if (empty($region))     $response['region'] = 'Silahkan pilih region.';
        if (empty($nama_unit))  $response['nama_unit'] = 'Nama unit tidak boleh kosong.';
        if (empty($status))     $response['status'] = 'Silahkan pilih status.';
        if (!empty($response)) {
            // Jika ada error validasi
            echo json_encode(['errors' => $response]);
            exit;
        }

        // Escape data untuk keamanan
        $kelompok      = mysqli_real_escape_string($conn_master, $kelompok);
        $provinsi      = mysqli_real_escape_string($conn_master, $provinsi);
        $class         = mysqli_real_escape_string($conn_master, $class);
        $region        = mysqli_real_escape_string($conn_master, $region);
        $nama_unit     = mysqli_real_escape_string($conn_master, $nama_unit);
        $status        = mysqli_real_escape_string($conn_master, $status);


        // Ambil data region (id_provinsi, id_region, cluster_region)
        $cek = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE nama_region = '$region' LIMIT 1");
        $data = mysqli_fetch_assoc($cek);

        if (!$data) {
            echo json_encode(['type' => 'error', 'pesan' => 'Region tidak ditemukan.']);
            exit;
        }

        $id_provinsi     = (int)$data['id_provinsi'];
        $id_region       = (int)$data['id_region'];
        $cluster_region  = mysqli_real_escape_string($conn_master, $data['cluster_region']);

        $cek_query = "SELECT COUNT(*) as total FROM master_unit_usaha WHERE tahun = $tahun AND id_provinsi = $id_provinsi AND nama_provinsi = '$provinsi' AND class = '$class' AND id_region = $id_region AND nama_region = '$region' AND cluster_region = '$cluster_region' AND nama_unit = '$nama_unit' AND kelompok = '$kelompok'";

        $cek_result = mysqli_query($conn_master, $cek_query);
        $cek_data = mysqli_fetch_assoc($cek_result);

        if ($cek_data['total'] > 0) {
            echo json_encode(['type' => 'error', 'pesan' => 'Data sudah ada, tidak boleh duplikat.']);
            exit;
        }

        // Query insert
        $query = "INSERT INTO master_unit_usaha (tahun, id_provinsi, nama_provinsi, class, id_region, nama_region, cluster_region, nama_unit, kelompok, status) VALUES ($tahun, $id_provinsi, '$provinsi', '$class', $id_region, '$region', '$cluster_region', '$nama_unit', '$kelompok', '$status')";

        $result = mysqli_query($conn_master, $query);

        if ($result) {
            echo json_encode(['type' => 'success', 'pesan' => 'Data berhasil dikirim.']);
        } else {
            echo json_encode(['type' => 'error', 'pesan' => 'Gagal menyimpan ke database: ' . mysqli_error($conn_master)]);
        }
    }
}
function edit()
{
    include '../conn.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id = $_POST['id'];
        $query = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE id =$id");
        $user = mysqli_fetch_assoc($query);
        echo json_encode($user);
    }
}

function update()
{
    include '../conn.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        $tahun       = isset($_POST['tahun']) ? (int)$_POST['tahun'] : 0;
        $kelompok    = isset($_POST['kelompok']) ? trim($_POST['kelompok']) : '';
        $provinsi    = isset($_POST['provinsi']) ? trim($_POST['provinsi']) : '';
        $class       = isset($_POST['class']) ? trim($_POST['class']) : '';
        $region      = isset($_POST['region']) ? trim($_POST['region']) : '';
        $nama_unit   = isset($_POST['nama_unit']) ? trim($_POST['nama_unit']) : '';
        $status      = isset($_POST['status']) ? trim($_POST['status']) : '';

        // Validasi input kosong
        $response = [];

        if (empty($tahun))      $response['tahun'] = 'Silahkan pilih tahun.';
        if (empty($kelompok))   $response['kelompok'] = 'Silahkan pilih kelompok.';
        if (empty($provinsi))   $response['provinsi'] = 'Silahkan pilih provinsi.';
        if (empty($class))      $response['class'] = 'Silahkan pilih class.';
        if (empty($region))     $response['region'] = 'Silahkan pilih region.';
        if (empty($nama_unit))  $response['nama_unit'] = 'Nama unit tidak boleh kosong.';
        if (empty($status))     $response['status'] = 'Silahkan pilih status.';

        if (!empty($response)) {
            // Jika ada error validasi
            echo json_encode(['errors' => $response]);
            exit;
        }
        $kelompok      = mysqli_real_escape_string($conn_master, $kelompok);
        $provinsi      = mysqli_real_escape_string($conn_master, $provinsi);
        $class         = mysqli_real_escape_string($conn_master, $class);
        $region        = mysqli_real_escape_string($conn_master, $region);
        $nama_unit     = mysqli_real_escape_string($conn_master, $nama_unit);
        $status        = mysqli_real_escape_string($conn_master, $status);

        // Ambil data region (id_provinsi, id_region, cluster_region)
        $cek = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE nama_region = '$region' LIMIT 1");
        $data = mysqli_fetch_assoc($cek);

        if (!$data) {
            echo json_encode(['type' => 'error', 'pesan' => 'Region tidak ditemukan.']);
            exit;
        }
        $id_provinsi     = (int)$data['id_provinsi'];
        $id_region       = (int)$data['id_region'];
        $cluster_region  = mysqli_real_escape_string($conn_master, $data['cluster_region']);

        $cek_query = "SELECT COUNT(*) as total FROM master_unit_usaha WHERE tahun = $tahun AND id_provinsi = $id_provinsi AND nama_provinsi = '$provinsi' AND class = '$class' AND id_region = $id_region AND nama_region = '$region' AND cluster_region = '$cluster_region' AND nama_unit = '$nama_unit' AND kelompok = '$kelompok' AND id != $id";

        $cek_result = mysqli_query($conn_master, $cek_query);
        $cek_data = mysqli_fetch_assoc($cek_result);

        if ($cek_data['total'] > 0) {
            echo json_encode(['type' => 'error', 'pesan' => 'Data sudah ada, tidak boleh duplikat.']);
            exit;
        }

        // Query insert
        $query = " UPDATE master_unit_usaha SET tahun = $tahun, id_provinsi = $id_provinsi, nama_provinsi = '$provinsi', class = '$class', id_region = $id_region, nama_region = '$region', cluster_region = '$cluster_region', nama_unit = '$nama_unit', kelompok = '$kelompok', status = '$status' WHERE id = $id";

        $result = mysqli_query($conn_master, $query);

        if ($result) {
            echo json_encode(['type' => 'success', 'pesan' => 'Data berhasil diperbarui.']);
        } else {
            $error_code = mysqli_errno($conn_master);
            $error_msg = mysqli_error($conn_master);

            if ($error_code == 1062) {
                echo json_encode(['type' => 'error', 'pesan' => 'Data duplikat. Tidak boleh ada entri yang sama.']);
            } else {
                echo json_encode(['type' => 'error', 'pesan' => 'Gagal update: ' . $error_msg]);
            }
        }
    }
}

function delete()
{
    include '../conn.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id = $_POST['id'];


        if (empty($id)) {
            echo json_encode(['type' => 'error', 'pesan' => 'id tidak di temukan']);
        } else {
            $query = "DELETE FROM master_unit_usaha WHERE id = $id";
            $result = mysqli_query($conn_master, $query);
            echo json_encode(['type' => 'success', 'pesan' => 'Data berhasil dihapus.']);
        }
    }
}


function ubah_status()
{
    include '../conn.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id = $_POST['id'];
        $value = $_POST['value'];

        $stmt = $conn_master->prepare("UPDATE master_unit_usaha SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $value, $id); // "ii" = integer, integer
        $result = $stmt->execute();

        if ($result) {
            $response = ['type' => 'success', 'pesan' => 'Data berhasil diupdate.'];
            echo json_encode($response);
        } else {
            echo "Gagal update: " . $stmt->error;
        }
    }
}
