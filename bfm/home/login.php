<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="Dashboard">
    <meta name="keyword">

    <title>BGA Fuel Monitoring</title>
    <link href="../style/assets/css/bootstrap.css" rel="stylesheet">
    <link href="../style/assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link href="../style/assets/css/style_login.css" rel="stylesheet">
    <link rel="shortcut icon" href="../style/img/fuel.jpg" />
  </head>

  <body style="color:#fff;">

<div id="login-page" style="padding-top:3pc;">
	<div class="container">
      <form class="form-login">
        <h2 class="form-login-heading">BFM Mobile<br><span style="font-size:16px">[BGA FUEL MONITORING]</span></h2>
            <div id="error" style="display:none;"></div>
            <center><img src="../style/img/fuel.jpg" width='200' height='200' alt="Profile" class="rounded-circle"></center>
        <div class="login-wrap">
            <input type="text" class="form-control" name="username" id="username" placeholder="User Name" autofocus>
            <br>
            <input type="password" class="form-control" name="password" id="password" placeholder="Password">
            <input type="hidden" class="form-control" name="submit" id="submit">
            <br>
            <button type="button" class="btn btn-primary btn-block" id="login"><i class="fa fa-lock"></i> SIGN IN</button>
        </div>
      </form>	  	
	
	</div>
</div>
    <script src="../style/assets/js/jquery.js"></script>
    <script src="../style/assets/js/bootstrap.min.js"></script>

<script type="text/javascript">
$(document).ready(function(){	 				
	$("#login").click(function(){		
      $.ajax({
        type : 'post',
        url : 'check.php',
        data : $('.form-login').serialize() ,
        success : function(data){ 
          obj = JSON.parse(data);
          $.each(obj, function(index, item) {
            if(item.s==1){
              window.location = item.link;
            }else{
              $('#error').html(item.link);
              $('#error').fadeIn();
            }
          }); 
        } 
      }); 							
  });
});	
</script>
  </body>
</html>

