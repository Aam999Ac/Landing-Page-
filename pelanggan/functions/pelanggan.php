<?php
require_once __DIR__ . "/../config/koneksi.php";

function getAll()
{
    $conn = koneksi();
    $query = "SELECT * FROM pelanggan";
    return mysqli_query($conn, $query);
}

function getById($id)
{
    $conn = koneksi();
    $query = "SELECT * FROM pelanggan WHERE id_pelanggan='$id'";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_assoc($result);
}

function tambah($data)
{
    $conn = koneksi();

    $nama = $data['nama'];
    $umur = $data['umur'];
    $jk = $data['jk'];
    $email = $data['email'];
    $password = $data['password'];
    $event = $data['event'];

    $query = "INSERT INTO pelanggan 
    VALUES (NULL,'$nama','$umur','$jk','$email','$password','$event')";

    return mysqli_query($conn, $query);
}

function update($data)
{
    $conn = koneksi();

    $id = $data['id'];
    $nama = $data['nama'];
    $umur = $data['umur'];
    $jk = $data['jk'];
    $email = $data['email'];
    $password = $data['password'];
    $event = $data['event'];

    $query = "UPDATE pelanggan SET
            nama='$nama',
            umur='$umur',
            jk='$jk',
            email='$email',
            password='$password',
            event='$event'
            WHERE id_pelanggan='$id'
            ";

    return mysqli_query($conn, $query);
}

function hapus($id)
{
    $conn = koneksi();
    $query = "DELETE FROM pelanggan WHERE id_pelanggan='$id'";
    return mysqli_query($conn, $query);
}
?>