<?php

function koneksi(){
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db   = "db_pelanggan";

    $conn = mysqli_connect($host,$user,$pass,$db);

    if(!$conn){
        die("Koneksi gagal : ".mysqli_connect_error());
    }

    return $conn;
}
?>