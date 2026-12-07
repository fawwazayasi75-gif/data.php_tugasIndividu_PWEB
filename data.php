<?php
session_start();
require_once('koneksi.php');
require_once('auth.php');

$hasil = mysqli_query($koneksi, "SELECT * FROM anggota ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota Perpustakaan</title>
</head>
<body>
    <h2>Selamat datang <?= $_SESSION['nama_lengkap']?></h2>
    <h1>Data Anggota Perpustakaan</h1>
    <a href="form_anggota.php"><button>tambah anggota</button></a>
    <br><br>
    <form action="logout.php" method="POST" style="display:inline;"
    onsubmit="return confirm('yakin ingin logout?');">
    <button type="submit">Logout</button>
    </form>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Anggota</th>
                <th>Nama Lengkap</th>
                <th>Email</th>
                <th>Nomor HP</th>
                <th>Jenis Anggota</th>
                <th>Alamat</th>
                <th>action</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            <?php while ($row = mysqli_fetch_assoc($hasil)) { ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['no_anggota']); ?></td>
                <td><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                <td><?= htmlspecialchars($row['email']); ?></td>
                <td><?= htmlspecialchars($row['no_hp']); ?></td>
                <td><?= htmlspecialchars($row['jenis_anggota']); ?></td>
                <td><?= htmlspecialchars($row['alamat']); ?></td>
                <td>
                    <form action="hapus_anggota.php" method="POST" style="display:inline;"
                    onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                    <input type="hidden" name="id" value="<?= $row['id'];?>">
                    <button type="submit">Hapus</button>
                    </form>
                </td>
                <td>
                    <a href="edit_anggota.php?id=<?= $row['id']; ?>">Edit
                    </a>
                    
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>