<?php
include "koneksi.php";

$cari = trim($_GET["cari"] ?? "");

if ($cari !== "") {
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM mahasiswa WHERE nama LIKE ? ORDER BY nim ASC");
    $keyword = "%$cari%";
    mysqli_stmt_bind_param($stmt, "s", $keyword);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
} else {
    $hasil = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY nim ASC");
}

$pesan = [
    "sukses" => "Data berhasil disimpan.",
    "diubah" => "Data berhasil diubah.",
];
$status = $_GET["status"] ?? "";
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #333; padding: 6px 10px; text-align: left; }
        th { background: #ddd; }
        .btn-edit {
            display: inline-block;
            padding: 4px 12px;
            background: #2e8b57;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
        }
        .btn-edit:hover { background: #256f46; }
    </style>
</head>
<body>
    <h2>Data Mahasiswa</h2>

    <?php if (isset($pesan[$status])): ?>
        <p style="color: green;"><?= $pesan[$status] ?></p>
    <?php endif; ?>

    <form method="GET" action="tampil.php">
        <input type="text" name="cari" placeholder="Cari nama..." value="<?= htmlspecialchars($cari) ?>">
        <button type="submit">Cari</button>
        <?php if ($cari !== ""): ?>
            <a href="tampil.php">Reset</a>
        <?php endif; ?>
    </form>
    <br>

    <table>
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Angkatan</th>
            <th>Email</th>
            <th>Tanggal Lahir</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        while ($row = mysqli_fetch_assoc($hasil)) {
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . htmlspecialchars($row['nim']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
            echo "<td>" . htmlspecialchars($row['jurusan']) . "</td>";
            echo "<td>" . $row['angkatan'] . "</td>";
            echo "<td>" . htmlspecialchars($row['email'] ?? '') . "</td>";
            echo "<td>" . htmlspecialchars($row['tanggal_lahir'] ?? '') . "</td>";
            echo "<td><a class='btn-edit' href='form_ubah.php?id=" . $row['id'] . "'>Edit</a></td>";
            echo "</tr>";
        }
        ?>
    </table>

    <p><a href="tambah_data.php">Tambah Data Mahasiswa</a></p>
</body>
</html>