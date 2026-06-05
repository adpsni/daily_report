<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="Dashboard">
    <meta name="keyword">

    <title>Loading CPO/PK</title>
	<link href="//netdna.bootstrapcdn.com/bootstrap/3.1.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
    <!-- Bootstrap core CSS -->
    <link href="../style/img/bga2.png" rel="icon">
    <link href="../style/assets/css/bootstrap.css" rel="stylesheet">
    <!--external css-->
    <link href="../style/assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link href="../style/assets/css/style_login.css" rel="stylesheet">
  </head>

  <body>

      <!-- **********************************************************************************************************************************************************
      MAIN CONTENT
      *********************************************************************************************************************************************************** -->
	  <div id="login-page" style="padding-top:3pc;">
	  	<div class="container">
              <form class="form-login" method="POST" action="conn_LDAP.php">
		        <h2 class="form-login-heading">Loading CPO/PK</h2>
            <div id="error" style="display:none;"></div>
                <center><img src="../style/img/bga2.png" width='230' height='200' alt="Profile" class="rounded-circle"></center>
		        <div class="login-wrap">
                <input type="text" class="form-control" name="username" id="username" placeholder="Username" autofocus>
		            <br>
		            <input type="password" class="form-control" id="password" name="password" placeholder="password">
		            <!-- <br>
                    <div class="input-group">
                        <div class="checkbox">
                        <label>
                            <input id="login-remember" type="checkbox" name="ingataku" value="1" <?php //if($ingataku == '1') echo "checked"?>> 
                            Remember Me
                        </label>
                        </div>
                    </div>                     -->
		            <br>
                <button type="button" class="btn btn-primary btn-block" id="login"><i class="fa fa-lock"></i> Login</button>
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

