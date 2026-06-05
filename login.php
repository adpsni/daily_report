<!DOCTYPE html>
<html>

<head>
    <meta property="og:title" content="Daily Report" />
    <meta property="og:description" content="Automation & Digitalization Plantation | Corporate Social Responsibility" />
    <meta property="og:url" content="https://dashboard.bumitama.co.id/daily_report" />
    <meta property="og:image" content="https://dashboard.bumitama.co.id/daily_report/img/bga2.png" />

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Daily Report | Login</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="shortcut icon" href="img/bga2.png" />
    <link rel="stylesheet" href="menu/login/bootstrap.min.css">
    <link href="menu/login/sweetalert.css" rel="stylesheet" />
    <link rel="stylesheet" href="menu/login/font-awesome.min.css">
    <link rel="stylesheet" href="menu/login/main.css">
    <link rel="stylesheet" href="menu/login/util.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">

    <style type="text/css">
        .fit-image {
            object-fit: cover;
            width: 715px;
            height: 865px;
        }

        ::-webkit-scrollbar {
            width: 0;
            /* Remove scrollbar space */
            background: transparent;
            /* Optional: just make scrollbar invisible */
        }

        .nopadding {
            padding-bottom: 0px;
            padding-left: 0px;
            padding-right: 0px;
            padding-top: 0px;
        }

        .nomargin {
            margin-bottom: 0px;
            margin-left: 0px;
            margin-right: 0px;
            margin-top: 0px;
        }

        @media screen and (max-width: 1000px) {
            #mobile {
                display: none;
            }
        }
    </style>
</head>

<body>
    <?php
    session_start();    
    if (empty($_SESSION['fullname']) && !empty($_SESSION['username'])) {
        $_SESSION['fullname'] = $_SESSION['username'];
    }
    if (!empty($_SESSION['fullname'])) {
        header("Location: data/main-dashboard"); // Redirect ke halaman dashboard jika sudah login
        exit();
    }
    ?>

    <div class="container-login100">
        <div class="wrap-login100" id="mobile">
            <img src="img/Background2.jpg" class="img-responsive sizefull" style="object-fit: cover;object-position: 0 0;" />
        </div>
        <div class="wrap-login100">
            <div class="panel-group ">
                <div class="panel-primary" style="border:none;background-image:url('');background-size:contain;background-repeat:no-repeat;background-attachment:scroll">
                    <div style=""><img src="img/bga2.png" class="img-responsive center-block" style="padding-top:10%;width:20%;height:20%;" /></div>
                    <div class="panel-body" style="border:none">
                        <div class="col-lg-2"></div>
                        <div class="col-lg-8">
                            <br><br>

                            <?php
                            if (isset($_SESSION['error_message'])) {
                                echo '<div class="alert alert-danger" role="alert">
                                ' . $_SESSION['error_message'] . '
                              </div>';
                                unset($_SESSION['error_message']); // Hapus pesan kesalahan setelah ditampilkan
                            }
                            ?>
                            <br>
                            <!--<form action="conn_LDAP.php" class="myForm" id="myForm" method="post" autocomplete="off">-->
                            <form class="myForm" id="loginform" name="loginform" action="conn_LDAP.php" method="post">
                                <!-- Username -->
                                <div class="form-group row" >
                                    <div class="col-lg-12" data-validate="fullname is required">
                                        <div class="input-group">
                                            <div class="input-group-addon">
                                                <i class="fa fa-user icon" style="width:50px"></i>
                                            </div>
                                            <input
                                                class="form-control input-md"
                                                style="font-size:20px"
                                                type="text"
                                                name="fullname"
                                                id="fullname"
                                                placeholder="Enter Username"
                                                required
                                                value="<?php echo isset($_COOKIE['fullname']) ? htmlspecialchars($_COOKIE['fullname'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                                            <span class="focus-input100"></span>
                                        </div>
                                        <br>
                                    </div>
                                </div>

                                <!-- Password -->
                                <div class="form-group row" style="padding-bottom:5%;">
                                    <div class="col-lg-12" data-validate="Password is required">
                                        <div class="input-group">
                                            <div class="input-group-addon">
                                                <i class="fa fa-lock icon" style="width:50px"></i>
                                            </div>
                                            <input
                                                class="form-control input-md"
                                                style="font-size:20px"
                                                type="password"
                                                name="password"
                                                id="password"
                                                placeholder="Enter Password"
                                                required
                                                value="<?php echo isset($_COOKIE['pass']) ? htmlspecialchars($_COOKIE['pass'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                                            <span class="focus-input100"></span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Remember Me -->
                                <div class="form-group row" style="padding-bottom:5%;">
                                    <div class="col-lg-12">
                                        <div class="input-group">
                                            <input
                                                id="login-remember"
                                                type="checkbox"
                                                name="ingataku"
                                                value="1"
                                                <?php echo isset($_COOKIE['fullname']) ? 'checked' : ''; ?>>
                                            <label style="float:right; padding-top:1.5px; font-weight:400;">&nbsp; Remember Me</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-12" data-validate="Password is required" align="center"></div>
                                </div>

                                <!-- Tombol Loading -->
                                <div class="form-group row">
                                    <div class="text-center">
                                        <button
                                            class="btn btn-warning"
                                            type="button"
                                            id="load"
                                            style="display:none;margin-bottom: 10px;"
                                            disabled>
                                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                            Waiting...
                                        </button>
                                    </div>

                                    <!-- Tombol Login -->
                                    <div class="col-lg-12">
                                        <button
                                            class="form-control btn input-lg btn-info"
                                            name="login"
                                            id="login"
                                            type="submit"
                                            style="background-color:#FE6C00; font-size:17px;">
                                            <b>Login</b>
                                        </button>
                                        <input type="hidden" name="resolution" id="resolution" class="form-control" readonly>
                                    </div>
                                </div>

                                <div><span>&nbsp;</span></div>
                            </form>

                            <div id="message"></div>
                        </div>
                    </div>

                    <div class="panel-footer" style="background:none; border:none">
                        <div class="col-lg-2">&nbsp;</div>
                        <div class="col-lg-12" style="text-align:center">This product is licensed for PT. Bumitama Gunajaya Agro<br />
                            &copy; <span id="copyrightOutput"></span> <a href="#modal_about" data-toggle="modal" style="color:blue;"> Automation & Digitalization Plantation</a>
                            <br />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <div class="modal fade" id="modal_about" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                    <h4 class="modal-title" id="hdr">About Apps</h4>
                </div>

                <div class="modal-body">
                    <h3>Daily Dashboard</h3>
                    <br>
                    <p>Aplikasi ini dibuat dari berbagai sumber data yang dirangkum
                        dalam satu laporan sebagai upaya untuk mempermudah pengguna
                        dalam mengevaluasi dan menganalisa aktivitas Operasional</p>
                    <br>
                    <p>Jika terdapat kendala dalam mengoperasikan sistem ini
                        silahkan komunikasikan melalui email :
                        muhammad.nursani@bumitama.com</p>
                    <br>
                    <p><u>Team development :</u><br>
                        <strong>
                            Muhammad Nursani<br>
                            Fahrul Fauzi</strong><br>
                    </p>

                </div>
            </div>
        </div>
    </div>

    <?php
    $positions = [
        ['name' => 'Regional_Head'],
        ['name' => 'Area_Controller'],
        ['name' => 'MOC'],
        ['name' => 'EPIIC'],
        ['name' => 'Estate_Manager'],
        ['name' => 'Mill_Manager'],
        ['name' => 'Head_Traksi'],
        ['name' => 'KTU'],
        ['name' => 'Kasie_Wilayah'],
        ['name' => 'Kasie_Estate'],
        ['name' => 'Kasie_Mill'],
        ['name' => 'Kasie_Traksi'],
        ['name' => 'Support'],
        ['name' => 'Assistant'],
        ['name' => 'Admin'],
        ['name' => 'Jabatan_Lainnya']
    ]
    ?>
    <div class="modal" id="myModal">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <span class="center-block" style="font-size:20px;color:blue; text-align:center">Tambahkan posision dan location anda.</span>
                </div>
                <div class="modal-body">
                    <form class="myForm mb-5">
                        <div class="form-group row" style="padding-bottom:5%;">

                            <input type="hidden" name="first_name" id="first_name" value="">
                            <input type="hidden" name="last_name" id="last_name" value="">
                            <input type="hidden" name="pengguna" id="pengguna" value="">
                            <input type="hidden" name="pass" id="pass" value="" class="form-control input-md">



                            <div class="form-group row">
                                <div class="col-lg-12">
                                    <div class="input-group">
                                        <div class="input-group-addon"><i class="" style="width:50px"></i></div>
                                        <span class="text-secondary" style="font-size:16px;margin-left:10px;">Position</span>
                                        <select id='jabatan' name='jabatan' class="form-control input-md select2bs4" style="width:100%; font-size:20px">
                                            <option value="" selected>-Pilih-</option>
                                            <?php

                                            foreach ($positions as $position) {
                                                echo "<option value=" . $position['name'] . ">" . str_replace('_', ' ', $position['name']) . "</option>";
                                            }
                                            ?>
                                        </select>

                                    </div>
                                    <small class="text-danger" style="margin-left:30px;"><i id="jabatan-error"></i></small>

                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-lg-12">
                                    <div class="input-group">
                                        <div class="input-group-addon"><i class="" style="width:50px"></i></div>
                                        <span class="text-secondary" style="font-size:16px;margin-left:10px;">Location</span>
                                        <select id='location' name='location' class="form-control input-md select2bs4" style="width:100%; font-size:20px">
                                            <option value="" selected>-Pilih-</option>
                                            <?php
                                            $conn = mysqli_connect("localhost", "root", "", "doc_dashboard");
                                            $q2 = mysqli_query($conn, "SELECT * from db_region where em<>'DIVISI' ");
                                            while ($r = mysqli_fetch_array($q2)) {
                                                $rg = $r['nama_region'];
                                                if ($rg == 'REG1') {
                                                    $nama_region = 'Region Mentaya';
                                                } else if ($rg == 'REG2') {
                                                    $nama_region = 'Region Pundu';
                                                } else if ($rg == 'REG3') {
                                                    $nama_region = 'Region Kotawaringin';
                                                } else if ($rg == 'REG4A') {
                                                    $nama_region = 'Region Kendawangan';
                                                } else if ($rg == 'REG4B') {
                                                    $nama_region = 'Region Sei Rasau';
                                                } else if ($rg == 'REG5') {
                                                    $nama_region = 'Region Nanga Tayap';
                                                } else if ($rg == 'REG6') {
                                                    $nama_region = 'Region Sei Melayu';
                                                } else if ($rg == 'REG7') {
                                                    $nama_region = 'Region Rokan Hulu';
                                                } else {
                                                    $nama_region = str_replace('_', ' ', $r['nama_region']);
                                                }
                                                echo "<option value=" . $r['nama_region'] . ">" . $nama_region . "</option>";
                                            }
                                            ?>
                                        </select>

                                    </div>
                                    <small class="text-danger" style="margin-left:30px;"><i id="location-error"></i></small>

                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-center text-center mb-5">

                            <button type="button" name="submit" id="submit" class="btn btn-info">Submit</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        </div>

                    </form>


                </div>
            </div>
        </div>
    </div>

    <script src="menu/login/jquery.min.js"></script>
    <script src="menu/login/bootstrap.min.js"></script>
    <script src="menu/login/main.js"></script>
    <script src="menu/login/sweetalert.min.js"></script>

    <link rel="stylesheet" href="include/select2/css/select2.min.css">
    <link rel="stylesheet" href="include/select2-bootstrap4-theme/select2-bootstrap4.min.css">
    <script src="include/select2/js/select2.full.min.js"></script>
    <script src="data/modal/sweetalert2.toast.js"></script>
    <script src="data/modal/sweetalert2.all.min.js"></script>
    <link rel='stylesheet' href='data/modal/sweetalert2.min.css'>
    <script type="text/javascript">
        var w = screen.width;
        var h = screen.height;
        document.getElementById("resolution").value = w + 'x' + h;

        function masuk() {
            //ver = document.getElementById('versi').value; 
            //if(ver==''){
            //alert('Pilih versi PC / Android');
            //return false;
            //}
            //return true;
            //}
            //function pc(){
            //  var a = 'PC';
            //  document.getElementById('versi').value = a;
            //  document.getElementById('tpl').innerHTML = 'Versi : PC/Laptop';
            //}
            //function hp(){
            //  var a = 'HP';
            //  document.getElementById('versi').value = a;
            //  document.getElementById('tpl').innerHTML = 'Versi : Android';
        }
    </script>
    <script type="text/javascript">
        var date = new Date(),
            year = date.getFullYear();
        document.getElementById("copyrightOutput").innerHTML = year;
    </script>
    <script>
        // $(document).ready(function () {
        //endLoading();
        // $('#btnLogin').click(function () {
        //    startLoading();
        // });

        //action="login_check.php"
        //var user = {'user': 'satu','pass': 'sa'}
        //var url = '/Login/AccountManagement/directLogin1?u=__'.replace("__", JSON.stringify(user))
        //var url = "directLogin/Index?u=" + JSON.stringify(user);
        //window.location.href = url;
        /*      $('#submitX').click(function () { 
                            $.ajax({
                            type : 'post',
                            url : 'login_check.php',
                            cache : false,
                            data : 'fullname=' + $('#fullname').val() + '&password=' + $('#password').val() + '&submit=' + $('#submit').val(),
                            success : function(data){ 
                            window.location = "data/ffb_production1.php";
                            } 
                            });           
                }); */



        //function startLoading() {
        //    $("#divLoading").modal('show');
        //}
        //function endLoading() {
        //    $("#divLoading").modal('hide');
        //}
    </script>


    <script>
        /* $(window).bind("load", function(){
    $(document).ready(function () {        
        $('#fullname').change(function(){
        var fn = document.getElementById('fullname').value;
        document.getElementById('password').value = ''; 
        if(fn.length>5){
                $.ajax({
                type : 'post',
                url : 'data/proses/password.php',
                data : 'fn=' + fn,
                success : function(data){ 
                document.getElementById('password').value = data; } 
                }); 
        }else{
            document.getElementById('password').value = '';  
        }
        });
    });
}); */

        $(document).ready(function() {
            $("#login").click(function(event) {
                $("#login").css("background-color", "gray");
                document.getElementById("load").style.display = "inline-block";
                setTimeout(function() {
                    $("#login").prop("disabled", true);
                }, 100);

            });

            $("#loginX").click(function() {
                var action = $("#loginform").attr('action');
                var form_data = {
                    fullname: $("#fullname").val(),
                    password: $("#password").val(),
                    is_ajax: 1
                };

                $.ajax({
                    type: "POST",
                    url: action,
                    data: form_data,
                    success: function(response) {
                        if (response == "success")
                            $("#loginform").slideUp('slow', function() {
                                $("#message").html('<p class="success">You have logged in successfully!</p><p>Redirecting....</p>');
                            });
                        else
                            $("#message").html('<p class="error">ERROR: Invalid username and/or password.</p>');
                    }
                });
                return false;
            });

        });
        $(function() {
            $('.select2').select2()
            $('.select2bs4').select2({
                theme: 'bootstrap4'
            })
        });
    </script>
    <script>
        $(document).ready(function() {
            $("#submit").click(function() {
                $("#submit").css("background-color", "gray");

                $("#submit").prop("disabled", true).text("Processing...");
                const first_name = $('#first_name').val();
                const last_name = $('#last_name').val();
                const pengguna = $('#pengguna').val();
                const password = $('#pass').val();
                const jabatan = $('#jabatan').val();
                const location = $('#location').val();
                console.log('ok', location);
                const formData = new FormData();
                formData.append('first_name', first_name);
                formData.append('last_name', last_name);
                formData.append('pengguna', pengguna);
                formData.append('password', password);
                formData.append('jabatan', jabatan);
                formData.append('location', location);
                $.ajax({
                    type: 'POST',
                    url: 'store_user.php',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function(data) {

                        if (data.success == 'success') {

                            window.location.href = 'data/main-dashboard'
                        }

                        if (data.error_jabatan) {
                            $('#jabatan').focus();
                        } else if (data.error_location && !data.error_jabatan) {
                            $('#location').focus();
                        }


                        if (data.error_jabatan) {
                            $('#jabatan-error').html(data.error_jabatan);
                        } else {
                            $('#jabatan-error').html('');
                        }
                        if (data.error_location) {
                            $('#location-error').html(data.error_location);
                        } else {
                            $('#location-error').html('');
                        }



                    },
                });
            })
        });
    </script>
</body>

</html>