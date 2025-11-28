<?php
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$sql = "SELECT t.*, b.nama AS nama_barang FROM transaksi t JOIN barang b ON t.barang_id = b.id ORDER BY t.tanggal DESC";
$res = $mysqli->query($sql);
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Transaksi</title>
</head>
<style>/* ===== HALAMAN TRANSAKSI ===== */

.container h2 {
    color: #800000; /* maroon */
    margin-bottom: 15px;
}

/* Link kembali */
a {
    color: #800000;
    font-weight: bold;
    text-decoration: none;
    margin-bottom: 15px;
    display: inline-block;
}

a:hover {
    color: #b30000;
}

/* Table styling */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

table th {
    background-color: #800000; /* maroon header */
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

/* Text styling */
td, th {
    color: #000;
}

/* Hover efek untuk row (opsional) */
table tr:hover {
    background-color: #ffe6e6;
}
</style>
<body>
    <div class="container">
        <h2>Daftar Transaksi</h2>
        <p><a href="index.php">Kembali</a></p>
        <table border="1" cellpadding="6" cellspacing="0">
            <tr>

                <th>Tanggal</th>
                <th>Barang</th>
                <th>Peminjam</th>
                <th>Jenis</th>
                <th>Jumlah</th>
                <th>Catatan</th>
            </tr>
            <?php while ($row = $res->fetch_assoc()): ?>
                <tr>

                    <td><?= $row['tanggal'] ?></td>
                    <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                    <td><?= htmlspecialchars($row['peminjam']) ?></td>
                    <td><?= $row['jenis'] ?></td>
                    <td><?= $row['jumlah'] ?></td>
                    <td><?= htmlspecialchars($row['catatan']) ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>

</html>