<?php
include '../../conn.php';


$id = $_GET['id'];

// echo json_encode($id);
$result = mysqli_query($conn, "SELECT * FROM db_comments where id='$id'");


?>
<div class="modal-body">
    <?php foreach ($result as $row) {
    ?>
        <div class="row">
            <div class="col-md-6">
                <p>Unit : <?= $row['unit'] ?></p>
            </div>
            <div class="col-md-6">
                <p>Tanggal : <?= $row['tanggal'] ?></p>
            </div>
        </div>
        <p>Username : <?= $row['username'] ?></p>
        <p>Comment : <?= $row['comment'] ?></p>
        <div class="d-flex justify-content-center">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>
        </div>
    <?php } ?>
    <!-- End Body -->
</div>