<?php
require_once "backend/fungsi.php";

$id = $_GET['id'];
$data = getById($id);

if(isset($_POST['submit'])){

    updateData(
        $id,
        $_POST['nama'],
        $_POST['email'],
        $_POST['jurusan']
    );

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Data</title>

<style>

body{
    font-family: Arial, Helvetica, sans-serif;
    background:#f4f6f9;
    margin:0;
    padding:40px;
}

.container{
    max-width:500px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

h2{
    margin-bottom:20px;
}

.form-group{
    margin-bottom:15px;
}

label{
    display:block;
    margin-bottom:5px;
    font-weight:bold;
}

input{
    width:100%;
    padding:10px;
    border-radius:6px;
    border:1px solid #ccc;
    font-size:14px;
}

input:focus{
    border-color:#007bff;
    outline:none;
}

.btn{
    padding:10px 18px;
    border:none;
    border-radius:6px;
    color:white;
    cursor:pointer;
    font-size:14px;
}

.btn-update{
    background:#007bff;
}

.btn-kembali{
    background:#6c757d;
    text-decoration:none;
    padding:10px 18px;
    border-radius:6px;
    color:white;
    margin-left:10px;
}

</style>

</head>

<body>

<div class="container">

<h2>✏️ Edit Data Mahasiswa</h2>

<form method="POST">

<div class="form-group">
<label>Nama</label>
<input type="text" name="nama" value="<?= $data['nama']; ?>" required>
</div>

<div class="form-group">
<label>Email</label>
<input type="text" name="email" value="<?= $data['email']; ?>" required>
</div>

<div class="form-group">
<label>Jurusan</label>
<input type="text" name="jurusan" value="<?= $data['jurusan']; ?>" required>
</div>

<button type="submit" name="submit" class="btn btn-update">Update</button>

<a href="index.php" class="btn-kembali">Kembali</a>

</form>

</div>

</body>
</html>