
<?php
include '../../conn.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $comment = $_POST['comment'];
    $unit = $_POST['pu'];
    $pi = $_POST['pi'];
    $tanggal = date('Y-m-d', strtotime($pi));
    $kategori = $_POST['kategori'];
    $fullname = mysqli_real_escape_string($conn, $fullname);

    $response = array();
    if (empty($comment)) {
        $response['comment'] = 'Comment tidak boleh kosong.';
    }


    if (!empty($response)) {
        echo json_encode($response);
    } else {
        // Database insert query
        $query = "INSERT INTO db_comments (tanggal, username, unit, comment, kategori) 
                  VALUES ('$tanggal', '$fullname', '$unit', '$comment','$kategori')";

        $result = mysqli_query($conn, $query);

        $response = ['type' => 'success', 'pesan' => 'Data berhasil dikirim.'];
        echo json_encode($response);
    }
}
