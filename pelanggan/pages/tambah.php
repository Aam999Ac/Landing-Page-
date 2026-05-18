<!DOCTYPE html>
<html lang="id">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Pelanggan</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-7">

<div class="card shadow">

<div class="card-header bg-success text-white">
<h4 class="mb-0">
<i class="bi bi-person-plus-fill me-2"></i>
Tambah Data Pelanggan
</h4>
</div>

<div class="card-body">

<form action="../proses/tambah.php" method="POST">

<div class="mb-3">
<label class="form-label">
<i class="bi bi-person"></i> Nama
</label>
<input type="text" name="nama" class="form-control" placeholder="Masukkan nama" required>
</div>

<div class="mb-3">
<label class="form-label">
<i class="bi bi-calendar"></i> Umur
</label>
<input type="number" name="umur" class="form-control" placeholder="Masukkan umur">
</div>

<div class="mb-3">
<label class="form-label">
<i class="bi bi-gender-ambiguous"></i> Jenis Kelamin
</label>
<select name="jk" class="form-select">
<option value="pria">Pria</option>
<option value="wanita">Wanita</option>
</select>
</div>

<div class="mb-3">
<label class="form-label">
<i class="bi bi-envelope"></i> Email
</label>
<input type="email" name="email" class="form-control" placeholder="Masukkan email">
</div>

<div class="mb-3">
<label class="form-label">
<i class="bi bi-lock"></i> Password
</label>
<input type="password" name="password" class="form-control" placeholder="Masukkan password">
</div>

<div class="mb-4">
<label class="form-label">
<i class="bi bi-calendar-event"></i> Event
</label>
<select name="event" class="form-select">
<option value="olahraga">Olahraga</option>
<option value="konser">Konser</option>
<option value="gamelan">Gamelan</option>
</select>
</div>

<div class="d-flex justify-content-between">

<a href="../index.php" class="btn btn-secondary">
<i class="bi bi-arrow-left"></i> Kembali
</a>

<button type="submit" class="btn btn-success">
<i class="bi bi-save"></i> Simpan
</button>

</div>

</form>

</div>
</div>

</div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>