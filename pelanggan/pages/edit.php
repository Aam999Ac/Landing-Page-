<?php
require_once "../functions/pelanggan.php";

$id = $_GET['id'];
$data = getById($id);
?>

<!DOCTYPE html>
<html lang="id">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Data Pelanggan</title>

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

<div class="card-header bg-warning text-dark">
<h4 class="mb-0">
<i class="bi bi-pencil-square me-2"></i>
Edit Data Pelanggan
</h4>
</div>

<div class="card-body">

<form action="../proses/edit.php" method="POST">

<input type="hidden" name="id" value="<?= $data['id_pelanggan']; ?>">

<div class="mb-3">
<label class="form-label">
<i class="bi bi-person"></i> Nama
</label>
<input type="text" name="nama" class="form-control"
value="<?= htmlspecialchars($data['nama']); ?>" required>
</div>

<div class="mb-3">
<label class="form-label">
<i class="bi bi-calendar"></i> Umur
</label>
<input type="number" name="umur" class="form-control"
value="<?= htmlspecialchars($data['umur']); ?>">
</div>

<div class="mb-3">
<label class="form-label">
<i class="bi bi-gender-ambiguous"></i> Jenis Kelamin
</label>

<select name="jk" class="form-select">

<option value="pria" <?= $data['jk']=='pria' ? 'selected' : ''; ?>>
Pria
</option>

<option value="wanita" <?= $data['jk']=='wanita' ? 'selected' : ''; ?>>
Wanita
</option>

</select>

</div>

<div class="mb-3">
<label class="form-label">
<i class="bi bi-envelope"></i> Email
</label>
<input type="email" name="email" class="form-control"
value="<?= htmlspecialchars($data['email']); ?>">
</div>

<div class="mb-3">
<label class="form-label">
<i class="bi bi-lock"></i> Password
</label>
<input type="text" name="password" class="form-control"
value="<?= htmlspecialchars($data['password']); ?>">
</div>

<div class="mb-4">
<label class="form-label">
<i class="bi bi-calendar-event"></i> Event
</label>

<select name="event" class="form-select">

<option value="olahraga" <?= $data['event']=='olahraga' ? 'selected' : ''; ?>>
Olahraga
</option>

<option value="konser" <?= $data['event']=='konser' ? 'selected' : ''; ?>>
Konser
</option>

<option value="gamelan" <?= $data['event']=='gamelan' ? 'selected' : ''; ?>>
Gamelan
</option>

</select>

</div>

<div class="d-flex justify-content-between">

<a href="../index.php" class="btn btn-secondary">
<i class="bi bi-arrow-left"></i> Kembali
</a>

<button type="submit" class="btn btn-warning">
<i class="bi bi-save"></i> Update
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