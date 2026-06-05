<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Daily Report | Register</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="shortcut icon" href="img/bga2.png" />
    <link rel="stylesheet" href="menu/login/bootstrap.min.css">
    <link href="menu/login/sweetalert.css" rel="stylesheet" />
    <link rel="stylesheet" href="menu/login/font-awesome.min.css">
    <link rel="stylesheet" href="menu/login/main.css">
    <link rel="stylesheet" href="menu/login/util.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">

    <style type="text/css">
        .fit-image {object-fit: cover;width: 715px;height: 865px;}

        ::-webkit-scrollbar {
            width: 0; /* Remove scrollbar space */
            background: transparent; /* Optional: just make scrollbar invisible */
        }

        .nopadding {padding-bottom: 0px;padding-left: 0px;padding-right: 0px;padding-top: 0px;}
        .nomargin {margin-bottom: 0px;margin-left: 0px;margin-right: 0px;margin-top: 0px;}
        @media screen and (max-width: 1000px) {
            #mobile{
                display:none;
            }
        }
    </style>
</head>
<body>
<div id="trial"></div>
<div class="container-login100">
    <div class="wrap-login100" id="mobile">
        <img src="img/Background2.jpg" class="img-responsive sizefull" style="object-fit: cover;object-position: 0 0;" />
    </div>
    <div class="wrap-login100">
        <div class="panel-group ">
            <div class="panel-primary" style="border:none;background-image:url('');background-size:contain;background-repeat:no-repeat;background-attachment:scroll">                    
                <div style=""><img src="img/bga2.png" class="img-responsive center-block" style="padding-top:1%;width:20%;height:20%;" /></div>
                <div class="panel-body" style="border:none">
                    <div class="col-lg-2"></div>
                    <div class="col-lg-8">
                        <form class="myForm" id="loginform" name="loginform" >
                            <div class="form-group row" style="padding-bottom:5%;">
                            <div class="col-lg-12">
                            <span class="center-block" style="font-size:35px;color:blue; text-align:center">Register Your Account Here</span>                                                        
                            </div>
                            <br><br>
                            </div>

                            <div class="form-group row" style="padding-bottom:5%;">
                            <div class="col-lg-5">
                            <div class="input-group">
                                <div class="input-group-addon"><i class="" style="width:50px"></i></div>
                                <span style="font-size:16px;margin-left:10px;color:blue">First Name</span>
                                <input type="text" name="first_name" id="first_name" value=""  class="form-control input-md" id="floatingFirstName" style="font-size:20px" required>                                
                            </div>
                            </div>

                            <div class="col-lg-7">
                            <div class="input-group">
                                <div class="input-group-addon"><i class="" style="width:50px"></i></div>
                                <span style="font-size:16px;margin-left:10px;color:blue">Last Name</span>
                                <input type="text" name="last_name" id="last_name" value=""  class="form-control input-md" id="floatingFirstName" style="font-size:20px" required>
                                
                            </div>
                            <br>
                            </div>

                            <div class="form-group row" style="padding-bottom:5%;">
                            <div class="col-lg-12">
                            <div class="input-group">
                                <div class="input-group-addon"><i class="" style="width:50px"></i></div>
                                <span style="font-size:16px;margin-left:10px;color:blue">Fullname</span>
                                <input type="text" name="pengguna" id="pengguna" value=""  class="form-control input-md" id="floatingFirstName" style="font-size:20px" required>
                            </div>
                            <br>
                            </div>

                            <div class="form-group row" style="padding-bottom:5%;">
                            <div class="col-lg-12">
                            <div class="input-group">
                                <div class="input-group-addon"><i class="" style="width:50px"></i></div>
                                <span style="font-size:16px;margin-left:10px;color:blue">Position</span>
                                <input type="text" name="jabatan" id="jabatan" value="" class="form-control input-md" id="floatingFirstName" style="font-size:20px" required>
                            </div>
                            <br>
                            </div>

                            <div class="form-group row" style="padding-bottom:5%;">
                            <div class="col-lg-12">
                            <div class="input-group">
                                <div class="input-group-addon"><i class="" style="width:50px"></i></div>
                                <span style="font-size:16px;margin-left:10px;color:blue">Location</span>
                                <select id='user' name='user' class="form-control input-md select2bs4" style="width:100%; font-size:20px" required>
                                    <option value="" selected>-Pilih-</option>
                                    <?php 
                                        $conn = mysqli_connect("localhost", "root", "", "doc_dashboard");
                                        $q2 = mysqli_query($conn,"SELECT * from db_region where em<>'DIVISI' ");
                                        while ($r = mysqli_fetch_array($q2)) {
                                            $rg = $r['nama_region'];
                                            if($rg=='REG1'){
                                                $nama_region = 'Region Mentaya';
                                            }else if($rg=='REG2'){
                                                $nama_region = 'Region Pundu';
                                            }else if($rg=='REG3'){
                                                $nama_region = 'Region Kotawaringin';
                                            }else if($rg=='REG4A'){
                                                $nama_region = 'Region Kendawangan';
                                            }else if($rg=='REG4B'){
                                                $nama_region = 'Region Sei Rasau';
                                            }else if($rg=='REG5'){
                                                $nama_region = 'Region Nanga Tayap';
                                            }else if($rg=='REG6'){
                                                $nama_region = 'Region Sei Melayu';
                                            }else if($rg=='REG7'){
                                                $nama_region = 'Region Rokan Hulu';
                                            }else{
                                                $nama_region = str_replace('_', ' ',$r['nama_region']); 
                                            }
                                        echo "<option value=".$r['nama_region'].">".$nama_region."</option>"; }
                                    ?>
                                </select>
                                
                            </div>
                            <br>
                            </div>

                            <div class="form-group row" style="padding-bottom:5%;">
                            <div class="col-lg-12" data-validate="fullname is required">
                                <div class="input-group">
                                    <div class="input-group-addon"><i class="fa fa-user icon" style="width:50px"></i></div>
                                    <input class="form-control input-md" style="font-size:20px" type="text" name="fullname" id="fullname" 
                                    value="<?php echo $_COOKIE['fullname']; ?>" required>
                                </div>
                                <br>
                            </div>

                            <div class="form-group row" style="padding-bottom:5%;">
                            <div class="col-lg-12" data-validate="Password is required">
                                <div class="input-group">
                                    <div class="input-group-addon"><i class="fa fa-lock icon" style="width:50px"></i></div>
                                    <input class="form-control input-md" style="font-size:20px" type="password" name="password" id="password" required>                                      
                                </div>
                            </div>
                            </div>

                            <div class="form-group row" style="padding-bottom:5%;">                            
                            <div class="form-group row">
                                <div class="col-lg-12">
                                    <button class="form-control btn input-lg btn-info" type="button" name="simpan" id="simpan" value="Tambah" style="font-size:20px;">
                                        <b>Register</b>
                                    </button>
                                    <input type="hidden" name="resolution" id="resolution" value="80%" class="form-control" readonly>
                                    <input type="hidden" name="id" id="id" value="Random" class="form-control" readonly> 
                                </div>
                            </div>
                            </div>

                        </form>                     
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
     
    <script src="menu/login/jquery.min.js"></script>
    <script src="menu/login/bootstrap.min.js"></script>
    <script src="menu/login/main.js"></script>
    <script src="menu/login/sweetalert.min.js"></script>

    <!-- <script src="menu/login/jquery.min.js"></script> -->
    <!-- <script src="menu/login/bootstrap.min.js"></script> -->
    <!-- <script src="menu/login/main.js"></script> -->
  
<!-- <link rel="stylesheet" href="include/select2/css/select2.min.css">
<link rel="stylesheet" href="include/select2-bootstrap4-theme/select2-bootstrap4.min.css">
<script src="include/select2/js/select2.full.min.js"></script>

<script src="data/modal/sweetalert2.toast.js"></script>
<script src="data/modal/sweetalert2.all.min.js"></script>
<link rel='stylesheet' href='data/modal/sweetalert2.min.css'> -->
<script>
// $(function() {
//     $('.select2').select2()
//     $('.select2bs4').select2({
//         theme: 'bootstrap4'
//     })
// });
// function pesan_update_row(tipe, pesan){
// 	var id = document.getElementById('trial');	
// 	const Toast = Swal.mixin({
// 		toast: true,
// 		position: 'top-start',
// 		showConfirmButton: false,
// 		target: id,
// 		timer: 2000,
// 		timerProgressBar: true,
// 		didOpen: (toast) => {
// 			toast.addEventListener('mouseenter', Swal.stopTimer)
// 			toast.addEventListener('mouseleave', Swal.resumeTimer)
// 		}
// 	})

// 	Toast.fire({
// 		icon: tipe,
// 		title: tipe,
// 		text: pesan
// 	})	
// }
// function enter(e){
// 	var e=e || window.event;
// 	var keycode=e.which || e.keyCode;
// 	if(keycode!==13 || (e.target||e.srcElement).value=='') return false;
// 	$("#login").trigger('click');
// }
// function proses_login(){

// }
$(document).ready(function(){	 				
	$("#register").click(function(){
        alert('tes');
        if($('#first_name').val() == ''){
            $('#first_name').focus();
        }else if($('#last_name').val() == ''){
            $('#last_name').focus(); 
        }else if($('#pengguna').val() == ''){
            $('#pengguna').focus();
        }else if($('#jabatan').val() == ''){
            $('#jabatan').focus();
        }else if($('#user').val() == ''){
            $('#user').focus();
        }else if($('#fullname').val() == ''){
            $('#jabatan').focus(); 
        }else if($('#password').val() == ''){
            $('#jabatan').focus();
        }else{
            alert($('#loginform').serialize());
            // $.ajax({
            //     type : 'post',
            //     url : 'data/proses/proses_simpan_user.php',
            //     data : $('#loginform').serialize() ,
            //     success : function(data){ 
            //         obj = JSON.parse(data);
            //         $.each(obj, function(index, item) {
            // 			pesan_update_row(item.tipe, item.pesan);
            //         }); 
            //     } 
            // }); 
        }			
    });
});	
</script>   
</body>
</html>
