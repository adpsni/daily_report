<?php 
error_reporting(E_ALL ^ E_NOTICE);
ini_set('display_errors','Off');
session_start();
//atur koneksi ke database
$db_host = "localhost"; $db_user = "root"; $db_pass = ""; $db_name = "doc_dashboard";
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if(mysqli_connect_errno()){echo 'Gagal melakukan koneksi ke Database : '.mysqli_connect_error();}  
//atur variabel
$err        = "";
$fullname   = "";
$ingataku   = "";

if(isset($_COOKIE['cookie_fullname'])){
    $cookie_fullname = $_COOKIE['cookie_fullname'];
    $cookie_password = $_COOKIE['cookie_password'];
	$cookie_resulotion = $_COOKIE['cookie_resulotion'];

    $q1   = mysqli_query($conn,"select * from db_user where fullname = '$cookie_fullname'");
    $r1   = mysqli_fetch_array($q1);
    if($r1['pass'] == $cookie_password){
        $_SESSION['session_fullname'] = $cookie_fullname;
        $_SESSION['session_password'] = $cookie_password;
		$_SESSION['session_resulotion'] = $cookie_resulotion;
    }
}

if(isset($_SESSION['session_fullname'])){
   // header("location:home.php");
	header("location: data/main-dashboard");
    //exit();
}

if(isset($_POST['login'])){
    $fullname   = $_POST['fullname'];
    $password   = $_POST['password'];
    $ingataku   = $_POST['ingataku'];

    if($fullname == '' or $password == ''){
        $err .= "<li>Silakan masukkan username dan juga password.</li>";
    }else{
        $q1   = mysqli_query($conn,"select * from db_user where fullname = '$fullname'");
        $r1   = mysqli_fetch_array($q1);

        if($r1['fullname'] == ''){
            $err .= "<li>Username <b>$fullname</b> tidak tersedia.</li>";
        //}elseif($r1['pass'] != $password){
        //    $err .= "<li>Password yang dimasukkan tidak sesuai.</li>";
        }       
        
        if(empty($err)){
            $_SESSION['session_fullname'] = $fullname; //server
            $_SESSION['session_password'] = $password; //md5($password);

            if($ingataku == 1){
                $cookie_name = "cookie_fullname";
                $cookie_value = $fullname;
                $cookie_time = time() + (60 * 60 * 24 * 30);
                setcookie($cookie_name,$cookie_value,$cookie_time,"/");

                $cookie_name = "cookie_password";
                $cookie_value = $password;
                $cookie_time = time() + (60 * 60 * 24 * 30);
                setcookie($cookie_name,$cookie_value,$cookie_time,"/");

                $cookie_name = "cookie_resulotion";
                $cookie_value = $password;
                $cookie_time = time() + (60 * 60 * 24 * 30);
                setcookie($cookie_name,$cookie_value,$cookie_time,"/");				
            }
            include 'conn_LDAP.php';
			//header("location:home.php");
			//header("location:conn_LDAP.php");
			//header("location: ../index");
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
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
    <div id="divLoading" class="modal fade" role="dialog" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content" style="margin-top:50%;margin-bottom:50%">
                <div class="modal-body" style="text-align:center;vertical-align: middle;">
                    <span class="fa fa-spinner fa-spin" role="status" aria-hidden="true" style="font-size:20px"></span><br />
                    Loading...
                </div>
            </div>
        </div>
    </div>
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
                         
        				<br><br><br>
<!--<form action="conn_LDAP.php" class="myForm" id="myForm" method="post" autocomplete="off">-->
<form class="myForm" id="loginform" action="" method="post" role="form">
<div class="form-group row" style="padding-bottom:5%;">
<div class="col-lg-12" data-validate="fullname is required">
                <?php if($err){ ?>
                    <div id="login-alert" class="alert alert-danger col-sm-12">
                        <ul><?php echo $err ?></ul>
                    </div>
                <?php } ?>   
<div class="input-group">
<div class="input-group-addon">
<i class="fa fa-user icon" style="width:50px"></i>
</div>
<input class="form-control input-md" style="font-size:20px" type="text" name="fullname" id="fullname" value="<?php echo $fullname ?>">
<input type="hidden" name="resolution" id="resolution" >
<span class="focus-input100"></span>                                        
</div>
<BR>
</div>

<div class="form-group row" style="padding-bottom:5%;">
<div class="col-lg-12" data-validate="Password is required">
<div class="input-group">
<div class="input-group-addon">
<i class="fa fa-lock icon" style="width:50px"></i>
</div>
<input class="form-control input-md" style="font-size:20px" type="password" name="password" id="password" data-val="true" data-val-required="The Password is required." placeholder="Enter Password"  autocomplete="off">
<span class="focus-input100"></span>                                        
</div>
</div>

<div class="form-group row" style="padding-bottom:5%;">
<div class="col-lg-12">
<div class="input-group">
  <input id="login-remember" type="checkbox" name="ingataku" value="1" <?php if($ingataku == '1') echo "checked"?>> 
  <label style="float:right; padding-top:1.5px; font-weight:400;">&nbsp; Remember Me</label>
</div>
</div>
                                  
<div class="col-lg-12" data-validate="Password is required" align="center">
</div>
</div>

                                <div class="form-group row">
                                    <div class="col-lg-12">
                                        <button class="form-control btn input-lg btn-info" name="login" id="login" style="background-color:#FE6C00; font-size:17px;">
                                            <b>Login</b>
                                        </button>
                                        
                                    </div>
                                </div>
                                <div><span>&nbsp;</span></div>
                                <div class="form-group row">
                                    <div class="col-lg-8 text-danger">
                                        
                                    </div>
                                </div>
</form>                        </div>
                    </div>                    
                    <div class="panel-footer" style="background:none; border:none">
                        <div class="col-lg-2">&nbsp;</div>
                        <div class="col-lg-12" style="text-align:center">
                            This product is licensed for PT. Bumitama Gunajaya Agro<br />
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
    <script src="menu/login/jquery.min.js"></script>
    <script src="menu/login/bootstrap.min.js"></script>
    <script src="menu/login/main.js"></script>
    <script src="menu/login/sweetalert.min.js"></script>
    
<script type="text/javascript">
var w = screen.width;
var h = screen.height;
document.getElementById("resolution").value = w + 'x' + h;
function masuk(){
//ver = document.getElementById('versi').value;	
//if(ver==''){
//alert('Pilih versi PC / Android');
//return false;
//}
//return true;
//}
//function pc(){
//	var a = 'PC';
//	document.getElementById('versi').value = a;
//	document.getElementById('tpl').innerHTML = 'Versi : PC/Laptop';
//}
//function hp(){
//	var a = 'HP';
//	document.getElementById('versi').value = a;
//	document.getElementById('tpl').innerHTML = 'Versi : Android';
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
		  $('#submitX').click(function () { 
					$.ajax({
					type : 'post',
					url : 'login_check.php',
					cache : false,
					data : 'fullname=' + $('#fullname').val() + '&password=' + $('#password').val() + '&submit=' + $('#submit').val(),
					success : function(data){ 
					window.location = "data/ffb_production1.php";
					 } 
					}); 		  
   
            //var user = {'user': 'satu','pass': 'sa'}
            //var url = '/Login/AccountManagement/directLogin1?u=__'.replace("__", JSON.stringify(user))
            //var url = "directLogin/Index?u=" + JSON.stringify(user);
            //window.location.href = url;
		   //=======================================================

		   //=======================================================
        });



        //function startLoading() {
        //    $("#divLoading").modal('show');
        //}
        //function endLoading() {
        //    $("#divLoading").modal('hide');
        //}



    </script>


    <script>
		   $(window).bind("load", function(){
		$(document).ready(function () {		   
		   //$('#fullname').change(function(){
		   //var fn = document.getElementById('fullname').value;
		   //document.getElementById('password').value = ''; 
		   //if(fn.length>5){
			//		$.ajax({
			//		type : 'post',
			//		url : 'data/proses/password.php',
			//		data : 'fn=' + fn,
			//		success : function(data){ 
			//		document.getElementById('password').value = data; } 
			//		}); 
		   //}else{
			//		document.getElementById('password').value = '';  
		   //}
		   	//	});
		   });
        });
    </script>

</body>
</html>
