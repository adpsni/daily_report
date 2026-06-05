
<?php
include '../conn.php';

$action = isset($_POST['action']) ? $_POST['action'] : '';

if ($action === 'add_user') {
    add_user();
} elseif ($action === 'edit_user') {
    edit_user();
} elseif ($action === 'update_user') {
    update_user();
} elseif ($action === 'delete_user') {
    delete_user();
} elseif ($action === 'ubah_status') {
    ubah_status();
}

function add_user()
{
    include '../conn.php';
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $tipe = isset($_POST['tipe']) ? $_POST['tipe'] : '';
        $name = isset($_POST['name']) ? $_POST['name'] : '';
        $number = isset($_POST['number']) ? $_POST['number'] : '';
        $send_time = isset($_POST['send_time']) ? $_POST['send_time'] : '';
        $category_report = isset($_POST['category_report']) ? $_POST['category_report'] : '';
        $status = isset($_POST['status']) ? $_POST['status'] : '';

        if (empty($tipe)) {
            $response['tipe'] = 'Silahkan pilih tipe.';
        }
        if (empty($name)) {
            $response['name'] = 'Name tidak boleh kosong.';
        }
        if (empty($number)) {
            $response['number'] = 'Number tidak boleh kosong.';
        }
        if (empty($send_time)) {
            $response['send_time'] = 'Send time tidak boleh kosong.';
        }
        if (empty($category_report)) {
            $response['category_report'] = 'Silahkan pilih category.';
        }
        if (empty($status)) {
            $response['status'] = 'Silahkan pilih status.';
        }

        if (!empty($response)) {
            echo json_encode($response);
        } else {
            // Database insert query
            $query = "INSERT INTO db_user_notification (name, tipe, number,send_time,category_report,status,user_created) 
                      VALUES ('$name','$tipe','$number','$send_time', '$category_report','$status','$fullname')";

            $result = mysqli_query($conn, $query);

            if ($result) {
                $response = ['type' => 'success', 'pesan' => 'Data berhasil dikirim.'];
                echo json_encode($response);
            } else {
                echo "Maaf, terjadi kesalahan saat menyimpan data ke database.";
            }
        }
    }
}
function edit_user()
{
    include '../conn.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id = $_POST['id'];
        $query = mysqli_query($conn, "SELECT * FROM db_user_notification WHERE id =$id");
        $user = mysqli_fetch_assoc($query);
        echo json_encode($user);
    }
}

function update_user()
{
    include '../conn.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        $tipe = isset($_POST['tipe']) ? $_POST['tipe'] : '';
        $name = isset($_POST['name']) ? $_POST['name'] : '';
        $number = isset($_POST['number']) ? $_POST['number'] : '';
        $send_time = isset($_POST['send_time']) ? $_POST['send_time'] : '';
        $category_report = isset($_POST['category_report']) ? $_POST['category_report'] : '';
        $status = isset($_POST['status']) ? $_POST['status'] : '';

        if (empty($tipe)) {
            $response['tipe'] = 'Silahkan pilih tipe.';
        }
        if (empty($name)) {
            $response['name'] = 'Name tidak boleh kosong.';
        }
        if (empty($number)) {
            $response['number'] = 'Number tidak boleh kosong.';
        }
        if (empty($send_time)) {
            $response['send_time'] = 'Send time tidak boleh kosong.';
        }
        if (empty($category_report)) {
            $response['category_report'] = 'Silahkan pilih category.';
        }
        if (empty($status)) {
            $response['status'] = 'Silahkan pilih status.';
        }

        if (!empty($response)) {
            echo json_encode($response);
        } else {

            $stmt = $conn->prepare("UPDATE db_user_notification SET tipe = ?, name = ?, number = ?, send_time = ?, category_report= ?, status = ?, user_created=? WHERE id = ?");
            $stmt->bind_param("sssssssi", $tipe, $name, $number, $send_time, $category_report, $status, $fullname, $id); // "ii" = integer, integer
            $result = $stmt->execute();

            if ($result) {
                $response = ['type' => 'success', 'pesan' => 'Data berhasil diupdate.'];
                echo json_encode($response);
            } else {
                echo "Gagal update: " . $stmt->error;
            }
        }
    }
}

function delete_user()
{
    include '../conn.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id = $_POST['id'];


        if (empty($id)) {
            echo json_encode(['type' => 'error', 'pesan' => 'id tidak di temukan']);
        } else {
            $query = "DELETE FROM db_user_notification WHERE id = $id";
            $result = mysqli_query($conn, $query);
            echo json_encode(['type' => 'success', 'pesan' => 'Data berhasil dihapus beserta gambar.']);
        }
    }
}


function ubah_status()
{
    include '../conn.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id = $_POST['id'];
        $value = $_POST['value'];

        $stmt = $conn->prepare("UPDATE db_user_notification SET status = ? WHERE id = ?");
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
