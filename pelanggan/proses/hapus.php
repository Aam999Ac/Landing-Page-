<?php
require_once "../functions/pelanggan.php";

$id = $_GET['id'];

if(hapus($id)){
    header("Location: ../index.php");
}else{
    echo "Gagal hapus";
}
?>