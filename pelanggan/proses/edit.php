<?php
require_once "../functions/pelanggan.php";

if(update($_POST)){
    header("Location: ../index.php");
}else{
    echo "Gagal update";
}
?>