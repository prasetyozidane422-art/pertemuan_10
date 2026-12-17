 <?php
include "koneksi.php";

if (!isset($_GET["id"]) || !ctype_digit($_GET["id"])) {
    header("Location: tampil.php");
    exit;
}

$id   = (int) $_GET["id"];
$stmt = mysqli_prepare($koneksi, "SELECT * FROM mahasiswa WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data) {
    die("Data tidak ditemukan. <a href='tampil.php'>Kembali</a>");
}

$daftar = ["Sistem Informasi", "Teknik Informatika", "Teknik Komputer"];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ubah Mahasiswa</title>
</head>
<body>
    <h2>Ubah Data Mahasiswa</h2>
    <form action="proses_ubah.php" method="POST">
        <input type="hidden" name="id" value="<?= $data['id'] ?>">

        <p>NIM : <input type="text" name="nim" maxlength="10"
            value="<?= htmlspecialchars($data['nim']) ?>" required></p>
        <p>Nama : <input type="text" name="nama" maxlength="100"
            value="<?= htmlspecialchars($data['nama']) ?>" required></p>
        <p>Jurusan :
            <select name="jurusan" required>
                <?php foreach ($daftar as $j): ?>
                    <option value="<?= $j ?>" <?= $j === $data['jurusan'] ? 'selected' : '' ?>><?= $j ?></option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>Angkatan : <input type="number" name="angkatan" min="2000" max="2099"
            value="<?= $data['angkatan'] ?>" required></p>
        <p>Email : <input type="email" name="email" maxlength="50"
            value="<?= htmlspecialchars($data['email'] ?? '') ?>" required></p>
        <p>Tanggal Lahir : <input type="date" name="tanggal_lahir"
            value="<?= htmlspecialchars($data['tanggal_lahir'] ?? '') ?>" required></p>

        <button type="submit">Simpan Perubahan</button>
        <a href="tampil.php">Batal</a>
    </form>
</body>
</html>