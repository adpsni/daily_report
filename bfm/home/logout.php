<?php 
// session_start();
if(isset($_SESSION['portal'])){
    echo "<script>window.close();</script>";
}else{
    session_destroy();	
    header("location: login");
}