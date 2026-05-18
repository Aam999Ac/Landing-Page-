<?php

require_once __DIR__ . "/../config/koneksi.php";

function getData()
{
    $conn = koneksi();
    $query = mysqli_query($conn, "SELECT * FROM mahasiswa");
    return $query;
}

function tambahData($nama, $email, $jurusan)
{
    $conn = koneksi();

    $query = "INSERT INTO mahasiswa(nama,email,jurusan)
              VALUES('$nama','$email','$jurusan')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function getById($id)
{
    $conn = koneksi();
    $query = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id='$id'");
    return mysqli_fetch_assoc($query);
}

function updateData($id, $nama, $email, $jurusan)
{
    $conn = koneksi();

    $query = "UPDATE mahasiswa SET
                nama='$nama',
                email='$email',
                jurusan='$jurusan'
              WHERE id='$id'";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function hapusData($id)
{
    $conn = koneksi();

    mysqli_query($conn, "DELETE FROM mahasiswa WHERE id='$id'");

    return mysqli_affected_rows($conn);
}

?>