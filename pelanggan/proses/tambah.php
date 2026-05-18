<?php
require_once "../functions/pelanggan.php";

if(tambah($_POST)){
    header("Location: ../index.php");
}else{
    echo "Gagal tambah data";
}
?>