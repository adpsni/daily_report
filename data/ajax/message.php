<?php
include '../conn.php';
include '../conn.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $targetDir = "D:/image_upload_dailyreport/"; // Ganti dengan path ke drive D:
  $filename = $_FILES["image"]["name"];
    $targetFile = $targetDir . $_FILES["image"]["name"];
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    $subject = isset($_POST['subject']) ? $_POST['subject'] : '';
    $isipesan = $_POST['isipesan'];
    $rating = $_POST['rating'];
    $fullname = mysqli_real_escape_string($conn, $fullname);

    $response = array();

    if ($subject == 'null') {
        $subject = '';
        $response['subject'] = 'Subjek tidak boleh kosong.';
    }

    if (empty($isipesan)) {
        $response['isipesan'] = 'Isi pesan tidak boleh kosong.';
    }

    if ($rating == 'undefined') {
        $rating = '';
        $response['rating'] = 'Berikan rating untuk aplikasi ini.';
    }

    if (!empty($response)) {
        echo json_encode($response);
    } else {
        // Database insert query
        $query = "INSERT INTO db_message (username, subject, pesan, image, status,rating) 
                  VALUES ('$fullname', '$subject', '$isipesan', '$filename', 1, '$rating')";

        $result = mysqli_query($conn, $query);

        if ($result) {
            if ($_FILES["image"]["name"] != '') {
                move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile);
            }
            $response = ['type' => 'success', 'pesan' => 'Data berhasil dikirim.'];
            echo json_encode($response);
        } else {
            echo "Maaf, terjadi kesalahan saat menyimpan data ke database.";
        }
    }
}
