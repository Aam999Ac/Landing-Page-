<html>
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<?php
$koneksi = new mysqli('localhost', 'root', '', 'db_event');
$id = $_GET['id_pelanggan'];
$sql = "DELETE FROM tb_pelanggan WHERE id_pelanggan = '$id'";
$result = mysqli_query($koneksi, $sql);
if ($result) {
    echo "
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Data pelanggan berhasil Di hapus'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location = 'table.php';
                }
            });
        </script>
        ";
} else {
    echo "
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Data Gagal Di Hapus',
                footer: '" . mysqli_error($koneksi) . "'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location = 'table.php';
                }
            });
        </script>
        ";
}
?>
</body>
</html>
