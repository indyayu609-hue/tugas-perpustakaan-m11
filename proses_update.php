<?php

require_once ('koneksi.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location:form_anggota.php');
    exit;
}

$na = trim($_POST['na'] ?? '');
$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$noHP = trim($_POST['noHP'] ?? '');
$ja = trim($_POST['ja'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$id = $_POST ['id'];


$query = "UPDATE anggota SET
          no_anggota = ?,
          nama_lengkap = ?,
          email = ?,
          no_hp =?,
          jenis_anggota = ?,
          alamat = ?
          WHERE id = ?";

$stmt = mysqli_prepare($koneksi, $query);

mysqli_stmt_bind_param(
    $stmt
    "ssssssi",
    $no_anggota,
    $nama_lengkap,
    $alamat,
    $id
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: data.php?status=update");
    exit;
}else{
    die{"Gagal mengubah data: " . mysqli_error($koneksi)};
}