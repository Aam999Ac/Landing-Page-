<?php
require_once "config/koneksi.php";
require_once "functions/pelanggan.php";

$data = getAll();
?>
<!DOCTYPE html>
<html lang="id">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Pelanggan</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
<h4 class="mb-0">
<i class="bi bi-people-fill me-2"></i>Data Pelanggan
</h4>

<a href="pages/tambah.php" class="btn btn-light btn-sm">
<i class="bi bi-person-plus-fill"></i> Tambah Data
</a>
</div>

<div class="card-body">

<table class="table table-bordered table-striped table-hover">

<thead class="table-dark">
<tr>
<th><i class="bi bi-hash"></i> No</th>
<th><i class="bi bi-person"></i> Nama</th>
<th><i class="bi bi-calendar"></i> Umur</th>
<th><i class="bi bi-gender-ambiguous"></i> JK</th>
<th><i class="bi bi-envelope"></i> Email</th>
<th><i class="bi bi-calendar-event"></i> Event</th>
<th class="text-center"><i class="bi bi-gear"></i> Aksi</th>
</tr>
</thead>

<tbody>

<?php $no=1; while($row=mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $no++; ?></td>

<td>
<i class="bi bi-person-circle text-primary"></i>
<?= htmlspecialchars($row['nama']); ?>
</td>

<td>
<i class="bi bi-clock"></i>
<?= htmlspecialchars($row['umur']); ?> Tahun
</td>

<td>

<?php if($row['jk']=="pria"){ ?>

<span class="badge bg-primary">
<i class="bi bi-gender-male"></i> Pria
</span>

<?php }else{ ?>

<span class="badge bg-danger">
<i class="bi bi-gender-female"></i> Wanita
</span>

<?php } ?>

</td>

<td>
<i class="bi bi-envelope-at text-secondary"></i>
<?= htmlspecialchars($row['email']); ?>
</td>

<td>
<span class="badge bg-success">
<i class="bi bi-calendar-event"></i>
<?= htmlspecialchars($row['event']); ?>
</span>
</td>

<td class="text-center">

<a href="pages/edit.php?id=<?= $row['id_pelanggan']; ?>"
class="btn btn-warning btn-sm">
<i class="bi bi-pencil-square"></i>
</a>

<a href="proses/hapus.php?id=<?= $row['id_pelanggan']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus data ini?')">
<i class="bi bi-trash-fill"></i>
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>