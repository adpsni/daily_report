
<?php
include '../conn.php';

$action = isset($_POST['action']) ? $_POST['action'] : '';

if ($action === 'add_newspaper') {
    add_newspaper();
} elseif ($action === 'delete_newspaper') {
    delete_newspaper();
} elseif ($action === 'ubah_status') {
    ubah_status();
}

function add_newspaper()
{
    include '../conn.php';
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $path = '../all_image/img_newspaper/';
        $image = $_POST['gambar'];
        $data = explode(',', $image);
        $image = str_replace(' ', '+', $data[1]);
        $imageName = rand(11111, 99999) . '_' . time() . '.jpg';
        $fullPath = $path . $imageName;
        $savedb = $imageName;
        // $title = isset($_POST['title']) ? $_POST['title'] : '';
        $fullname = mysqli_real_escape_string($conn, $fullname);

        $response = array();

        // if (empty($title)) {
        //     $response['title'] = 'title tidak boleh kosong.';
        // }

        if (empty($image)) {
            $response['gambar'] = 'gambar tidak boleh kosong.';
        }

        if (!empty($response)) {
            echo json_encode($response);
        } else {
            // Database insert query
            $query = "INSERT INTO db_newspaper (username, gambar, status) 
                      VALUES ('$fullname', '$savedb',1)";

            $result = mysqli_query($conn, $query);

            if ($result) {
                if ($imageName != '') {
                    file_put_contents($fullPath, base64_decode($image));
                }
                $response = ['type' => 'success', 'pesan' => 'Data berhasil dikirim.'];
                echo json_encode($response);
            } else {
                echo "Maaf, terjadi kesalahan saat menyimpan data ke database.";
            }
        }
    }
}

function delete_newspaper()
{
    include '../conn.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id = $_POST['id'];


        if (empty($id)) {
            echo json_encode(['type' => 'error', 'pesan' => 'id tidak di temukan']);
        } else {
            $getImagePathQuery = "SELECT gambar FROM db_newspaper WHERE id = $id";
            $imageResult = mysqli_query($conn, $getImagePathQuery);
            if (mysqli_num_rows($imageResult) > 0) {

                $row = mysqli_fetch_assoc($imageResult);
                $imagePath = '../all_image/img_newspaper/' . $row['gambar'];
                if (delete_image($imagePath)) {
                    $query = "DELETE FROM db_newspaper WHERE id = $id";
                    $result = mysqli_query($conn, $query);
                    echo json_encode(['type' => 'success', 'pesan' => 'Data berhasil dihapus beserta gambar.']);
                } else {

                    echo json_encode(['type' => 'warning', 'pesan' => 'Data berhasil dihapus, tetapi gagal menghapus gambar.']);
                }
            } else {
                echo json_encode(['type' => 'success', 'pesan' => 'Data berhasil dihapus, tetapi gambar tidak ditemukan.']);
            }
        }
    }
}

function delete_image($imagePath)
{
    if (file_exists($imagePath)) {
        if (unlink($imagePath)) {
            return true; // Gambar berhasil dihapus
        } else {
            return false; // Gagal menghapus gambar
        }
    } else {
        return true; // Gambar sudah tidak ada, dianggap berhasil dihapus
    }
}

function ubah_status()
{
    include '../conn.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id = $_POST['id'];
        $value = $_POST['value'];

        $query = "UPDATE db_newspaper SET status = $value WHERE id = $id";
        $result = mysqli_query($conn, $query);

        if ($result) {
            echo $id;
        } else {
            echo json_encode(['type' => 'error', 'pesan' => 'Gagal mengupdate data.']);
        }
    }
}
