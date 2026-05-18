<?php
require_once "backend/fungsi.php";
$data = getData();
?>

<!DOCTYPE html>
<html>
<head>

<title>Data Mahasiswa</title>

<style>

body{
    font-family: Arial, Helvetica, sans-serif;
    background:#f4f6f9;
    margin:0;
    padding:40px;
}

.container{
    max-width:900px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

h2{
    margin-bottom:20px;
}

.btn{
    text-decoration:none;
    padding:10px 16px;
    border-radius:6px;
    color:white;
    font-size:14px;
}

.btn-tambah{
    background:#28a745;
}

.btn-edit{
    background:#007bff;
}

.btn-hapus{
    background:#dc3545;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

th{
    background:#343a40;
    color:white;
    padding:12px;
}

td{
    padding:10px;
    border-bottom:1px solid #ddd;
}

tr:hover{
    background:#f1f1f1;
}

.aksi a{
    margin-right:5px;
}

</style>

</head>

<body>

<div class="container">

<h2>📚 Data Mahasiswa</h2>

<a class="btn btn-tambah" href="tambah.php">+ Tambah Data</a>

<table>

<tr>
<th>No</th>
<th>Nama</th>
<th>Email</th>
<th>Jurusan</th>
<th>Aksi</th>
</tr>

<?php $no=1; ?>
<?php while($row = mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['nama']; ?></td>

<td><?= $row['email']; ?></td>

<td><?= $row['jurusan']; ?></td>

<td class="aksi">
<a class="btn btn-edit" href="edit.php?id=<?= $row['id']; ?>">Edit</a>
<a class="btn btn-hapus" href="hapus.php?id=<?= $row['id']; ?>">Hapus</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>