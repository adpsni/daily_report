<?php
    
	$hostname = "localhost";
    $user = "root";
    $password = "";
    $database = "doc_carlog";
    
    $konekci = mysqli_connect($hostname, $user, $password, $database);
	$judul		= $_POST['judul'];

    $query = "INSERT INTO db_gambar (judul) VALUES ('".$judul."')";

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