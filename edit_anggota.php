<?php
require_once "koneksi.php";

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: data.php");
    exit;
}

$id = $_GET['id'];

$query = "SELECT * FROM anggota WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "Data anggota tidak ditemukan.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Anggota</title>
</head>
<body>
    <h2>Edit Data Anggota</h2>
    <form action="proses_update.php" method="POST">
        <input type="hidden" name="id" value="<?= htmlspecialchars($data['id']); ?>">

        <label>Nomor Anggota</label><br>
        <input type="text" name="no_anggota"
        value="<?= htmlspecialchars($data['no_anggota']); ?>"
        maxlength="15" required>
        <br><br>

        <label>Nama Lengkap</label><br>
        <input type="text" name="nama_lengkap"
        value="<?= htmlspecialchars($data['nama_lengkap']); ?>"
        maxlength="100" required>
        <br><br>

        <label>Email</label><br>
        <input type="email" name="email"
        value="<?= htmlspecialchars($data['email']); ?>"
        maxlength="100" required>
        <br><br>

        <label>Nomor HP</label><br>
        <input type="text" name="no_hp"
        value="<?= htmlspecialchars($data['no_hp']); ?>"
        maxlength="15" required>
        <br><br>

        <label>Jenis Anggota</label><br>
        <select name="jenis_anggota" required>
            <option value="Mahasiswa"
            <?= $data['jenis_anggota'] == "Mahasiswa" ? "selected" : ""; ?>>
            Mahasiswa
            </option>

            <option value="Dosen"
            <?= $data['jenis_anggota'] == "Dosen" ? "selected" : ""; ?>>
            Dosen
            </option>

            <option value="Tenaga Kependidikan"
            <?= $data['jenis_anggota'] == "Tenaga Kependidikan" ? "selected" : ""; ?>>
            Tenaga Kependidikan
            </option>
        </select>
        <br><br>

        <label>Alamat</label><br>
        <textarea name="alamat" rows="4" cols="40"
        required><?= htmlspecialchars($data['alamat']); ?></textarea>
        <br><br>

        <button type="submit" name="update">
            Update Data
        </button>
    </form>
</body>
</html>