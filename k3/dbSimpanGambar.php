<?php
    
	$hostname = "localhost";
    $user = "root";
    $password = "";
    $database = "db_polisik3";
    
    $konekci = mysqli_connect($hostname, $user, $password, $database);
	$foto		= $_POST['foto'];

    $query = "INSERT INTO db_jenis_pelanggaran (foto) VALUES ('".$foto."')";

    $result = mysqli_query($konekci, $query); 
    
    if($result){
        echo"1";
    }
    else
    {
        echo"2";
    }
                    
    mysqli_close($konekci);
	
?>