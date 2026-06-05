<?php include 'index.php';
include 'fungsi.php';
include 'include.php';  ?>
<?php $time_sekarang = time();
if ($user_name == 'Administrator' or $user_name == 'Admin') {
    $balik = 'BGA';
} elseif (substr($user_name, 0, 3) == 'REG' or substr($user_name, 0, 3) == 'Are' or substr($user_name, 0, 3) == 'KAL' or substr($user_name, 0, 3) == 'RIA') {
    $balik = $user_name;
} else {
    $balik = '';
}
if (isset($_GET['pu']) == '') {
    $pu = $balik;
} else {
    $pu = $_GET['pu'];
}
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='ESTATE')  ");
if (mysqli_num_rows($pu0) == 0) {
    $pu = 'BGA';
} else {
    $pu = $pu;
}

if (!isset($_GET['pi']) || $_GET['pi'] == '') {
    $pi = date("d-m-Y", strtotime("-1 days", $time_sekarang));
} else {
    $pi = $_GET['pi'];
}
if ($pi == '') {
    $pi = date("d-m-Y", strtotime("-1 days", $time_sekarang));
} else {
    $pi = date("d-m-Y", strtotime($pi));
}
?>

<main id="main" class="main">
    <div id="zoom_content">
        <div class="pagetitle">
            <h1>Ambil Ulang Data btec.bumitama.com</h1>
        </div>


        <div class="row">
            <div class="col-lg-12">
                <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get">

                    <div class="col-md-2">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Unit</span>
                            <select name="mill" id="mill" class="form-control select2bs4">
                                <option value="" selected>ALL MILL</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="input-group">
                            <span class="input-group-text">Mulai</span>
                            <input type="text" name="mulai" id="mulai" class="form-select" value="<?php echo $pi ?>" maxlength="10" readonly />
                            <span class="input-group-text">Sampai</span>
                            <input type="text" name="sampai" id="sampai" class="form-select" value="<?php echo $pi ?>" maxlength="10" readonly />
                        </div>
                    </div>

                    <div class="col-2">
                        <button type="button" id="proses" class="btn btn-primary">Proses Koreksi</button>
                        <button class="btn btn-warning" type="button" id="imgku" style="display:none" disabled>
                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                            Proses...
                        </button>
                    </div>
                    <br>

                </form>
            </div>
        </div>
        <div class="col-lg-6">
            <div id="view"></div>
            <div id="progress_Bar" style="width:100%;height:25px;font-size: 15px; vertical-align: middle;background-color: #ddd">Proses 0%</div>
        </div>
    </div>
</main>
<script src="sweetalert/sweetalert2.toast.js"></script>
<script src="sweetalert/sweetalert2.all.min.js"></script>
<link rel='stylesheet' href='sweetalert/sweetalert2.min.css'>
<script type="text/javascript">
    function pesan_sukses() {
        var id = document.getElementById('pesan');
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-start',
            showConfirmButton: false,
            target: id,
            timer: 2000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        })

        Toast.fire({
            icon: 'success',
            title: 'Tarik Ulang Data',
            text: ' Proses Data Sukses'
        })
    }
    $(document).ready(function() {
        $("#pi").datepicker({
            buttonImageOnly: true,
            changeMonth: true,
            changeYear: true,
            dateFormat: "dd-mm-yy"
        });

        $("#proses").on('click', function() {
            $("#imgku").fadeIn();
            $("#proses").fadeOut();
            var elem = document.getElementById("progress_Bar");
            var i = 0;

            $.ajax({
                url: 'tbl-get-btec-by-mill-by-date.php', //'scheduler-btec-manual.php'
                type: "GET",
                data: 'mill=' + $('#mill').val() + '&mulai=' + $('#mulai').val() + '&sampai=' + $('#sampai').val(),
                success: function(data) {
                    $('#view').html(data);
                    pesan_sukses();
                    $("#proses").fadeIn();
                    $("#imgku").fadeOut();
                }
            });

            // $.ajax({
            //     url : 'tbl-get-btec-by-mill-by-date.php', //'scheduler-btec-manual.php'
            //     type: "GET",
            //     data : 'mill=' + $('#mill').val() + '&mulai=' + $('#mulai').val() + '&sampai=' + $('#sampai').val(),
            // 	dataType: "json",
            // 	xhr: function() {
            // 		var xhr = new window.XMLHttpRequest();
            //        xhr.addEventListener("progress", function(evt) {
            //            if (evt.lengthComputable) {
            //                	var percentComplete = (evt.loaded / evt.total) * 100;
            // 				elem.innerHTML="<div style='width: " + percentComplete + "%; color: white; font-size: 15px; vertical-align: middle;height:25px; background-color:#04AA6D'>" + percentComplete + "% [Pengambilan Data WB Sukses..]</div>";
            //            }
            //        }, false);
            //        return xhr;
            //     },
            //     success: function(data){
            // 		pesan_sukses();
            // 		$("#proses").fadeIn();
            // 		$("#imgku").fadeOut();	
            //     },
            // 	error: function() {
            // 		$("#proses").fadeIn();
            // 		$("#imgku").fadeOut();	
            //         alert("Error fetching data from the server.");
            //     }			
            // });	

        });

    });
</script>