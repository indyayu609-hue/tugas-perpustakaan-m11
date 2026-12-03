<?php
require_once("koneksi.php");

$sql = "SELECT * FROM anggota";
$data = mysqli_query($koneksi, $sql);

// mengubah hasil query jadi array asosiatif biar gampang di looping
$array = mysqli_fetch_all($data, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota Perpustakaan</title>
</head>
<body>

    <h2>Data Anggota Perpustakaan</h2>
    <a href="tampil_anggota.php">
        <button>Lihat Data Anggota</button>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>No Anggota</th>
                <th>Nama Lengkap</th>
                <th>Email</th>
                <th>No HP</th>
                <th>Jenis Anggota</th>
                <th>Alamat</th>
                <th>Edit</th>
                <th>Aksi</th>
            </tr>
            <action
        </thead>
        <tbody>
            <?php
            $no = 1;
            foreach ($array as $ar) {
            ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($ar['no_anggota']); ?></td>
                    <td><?php echo htmlspecialchars($ar['nama_lengkap']); ?></td>
                    <td><?php echo htmlspecialchars($ar['email']); ?></td>
                    <td><?php echo htmlspecialchars($ar['no_hp']); ?></td>
                    <td><?php echo htmlspecialchars($ar['jenis_anggota']); ?></td>
                    <td><?php echo htmlspecialchars($ar['alamat']); ?></td>
                    <td>
                        <a href="edit_anggota.php?id=<?= $ar['id']; ?>">Edit</a>
                    </td>
                    <td>
                        <form action="hapus_anggota.php" method="POST";
                        style="display:iniline;" onesubmit="return confirm('Yakin Anda Ingin Menghapus Data ini?');">
                        <input type="hidden" name="id" value="<?= $ar['id']; ?>">
                        <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

</body>
</html>