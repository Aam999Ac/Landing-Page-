<?php

require_once "backend/fungsi.php";

$id = $_GET['id'];

hapusData($id);

header("Location: index.php");

?>