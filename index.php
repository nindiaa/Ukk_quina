<?php
require_once 'koneksi.php';
$result = $mysqli->query("SELECT * FROM barang ORDER BY created_at DESC");
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>ukk</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<style>
    /* ===== GLOBAL ===== */
body {
    font-family: Arial, sans-serif;
    background-color: #4a0e0e; /* maroon gelap */
    margin: 0;
    padding: 0;
    color: white;
}

/* ===== CONTAINER ===== */
.container {
    width: 85%;
    margin: 40px auto;
    background: #ffffff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 0 15px rgba(0,0,0,0.4);
    color: #000;
}

/* ===== TITLE ===== */
.container h1 {
    text-align: center;
    color: #800000; /* maroon */
    margin-bottom: 20px;
    text-transform: uppercase;
}

/* ===== LINK MENU ===== */
.container a {
    color: #800000;
    font-weight: bold;
    text-decoration: none;
}

.container a:hover {
    color: #b30000;
}

/* ===== TABLE ===== */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

table th {
    background-color: #800000; /* maroon */
    color: white;
    padding: 10px;
    text-align: left;
}

table td {
    border: 1px solid #800000;
    padding: 10px;
}

table tr:nth-child(even) {
    background-color: #f5e2e2; /* maroon muda */
}

table tr:nth-child(odd) {
    background-color: #ffffff;
}

/* ===== LINK TABEL ===== */
table td a {
    color: #800000;
    font-weight: bold;
}

table td a:hover {
    color: #b30000;
}

/* ===== ICON TEXT ===== */
span {
    font-weight: bold;
}

</style>

<body>
    <div class="container">
        <h1>ukk</h1>

        </p>
        <p>
            <a href="barang_add.php">Tambah Barang</a> |
            <a href="transaksi.php">Lihat Transaksi</a> | <a href="logout.php">Logout</a>
        </p>

        <table border="1" cellpadding="6" cellspacing="0">
            <tr>

                <th>Kode</th>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th>Jumlah</th>
                <th>Tersedia</th>
                <th>Lokasi</th>
                <th>Aksi</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>

                    <td><?= htmlspecialchars($row['kode']) ?></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= nl2br(htmlspecialchars($row['deskripsi'])) ?></td>
                    <td><?= $row['jumlah'] ?></td>
                    <td><?= $row['tersedia'] ?></td>
                    <td><?= htmlspecialchars($row['lokasi']) ?></td>
                    <td>
                        <a href="barang_edit.php?id=<?= $row['id'] ?>">Edit</a> |
                        <a href="barang_delet.php?id=<?= $row['id'] ?>" onclick="return confirm('Hapus barang?')">Hapus</a> |
                        <?php if ($row['tersedia'] > 0): ?>
                            <a href="pinjam.php?id=<?= $row['id'] ?>">Pinjam</a>
                        <?php else: ?>
                            <span style="color:gray">Kosong</span>
                        <?php endif; ?>
                         <?php if ($row['jumlah'] > $row['tersedia']): ?>
                            | <a href="kembalikan.php?id=<?= $row['id'] ?>">Kembalikan</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>

</html>