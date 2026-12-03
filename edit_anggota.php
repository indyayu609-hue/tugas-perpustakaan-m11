<?php
require_once ('koneksi.php');

$id = $_GET['id'];

$query = "SELECT * FROM anggota WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$ar = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Anggota</title>
</head>
<body>
    <form action="proses_update.php" method="POST">
        <input type="hidden" name="id" value="<?= $ar['id']; ?>">

        <label>Nomor Anggota</label><br>
        <input type="text" name="no_anggota" value="<?= htmlspecialchars($ar['no_anggota']); ?>" maxlength="15" required><br><br>

        <label>Nama Lengkap</label><br>
        <input type="text" name="nama_lengkap" value="<?= htmlspecialchars($ar['nama_lengkap']); ?>" maxlength="100" required><br><br>

        <label>Email</label><br>
        <input type="email" name="email" value="<?= htmlspecialchars($ar['email']); ?>" maxlength="100" required><br><br>

        <label>No.HP</label><br>
        <input type="text" name="no_hp" value="<?= htmlspecialchars($ar['no_hp']); ?>" maxlength="100" required><br><br>

        <label>Jenis Anggota</label><br>
        <select name="jenis_anggota" required>
            <option value="Mahasiswa" <?= $ar['jenis_anggota'] == "Mahasiswa" ? "selected" : ""; ?>>Mahasiswa</option>
            <option value="Dosen" <?= $ar['jenis_anggota'] == "Dosen" ? "selected" : ""; ?>>Dosen</option>
            <option value="Tenaga Kependidikan" <?= $ar['jenis_anggota'] == "Tenaga Kependidikan" ? "selected" : ""; ?>>Tenaga Kependidikan</option>
        </select><br><br>

        <label>Alamat</label><br>
        <textarea name="alamat" rows="4" cols="40" required><?= htmlspecialchars($ar['alamat']); ?></textarea><br><br>

        <button type="submit" name="update">Update Data</button>
        <a href="tampil_anggota.php">Kembali</a>
    </form>
</body>
</html>