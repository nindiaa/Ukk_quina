<?php
require_once 'koneksi.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $deskripsi = trim($_POST['deskripsi']);
    $jumlah = (int)$_POST['jumlah'];
    $lokasi = trim($_POST['lokasi']);
    $kode = trim($_POST['kode']);

    if ($nama === '' || $jumlah < 0) $error = 'Nama dan jumlah harus diisi dengan benar.';
    else {
        $tersedia = $jumlah;
        $stmt = $mysqli->prepare("INSERT INTO barang (nama, deskripsi, jumlah, tersedia, lokasi, kode) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('ssiiss', $nama, $deskripsi, $jumlah, $tersedia, $lokasi, $kode);
        if ($stmt->execute()) {
            header('Location: index.php');
            exit;
        } else {
            $error = "Gagal menyimpan: " . $mysqli->error;
        }
    }
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<style>/* ===== HALAMAN TAMBAH BARANG ===== */

.container h2 {
    color: #800000; /* maroon */
    margin-bottom: 15px;
}

/* Pesan error */
.error {
    background: #ffcccc;
    border: 1px solid #800000;
    color: #800000;
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 15px;
}

/* Label */
label {
    font-weight: bold;
    display: block;
    margin: 10px 0 5px;
    color: #800000;
}

/* Input & textarea */
input[type="text"],
input[type="number"],
textarea {
    width: 100%;
    padding: 10px;
    border: 2px solid #800000;
    border-radius: 5px;
    margin-bottom: 15px;
    outline: none;
    resize: vertical;
    transition: 0.2s;
}

input:focus,
textarea:focus {
    border-color: #b30000;
    box-shadow: 0 0 5px rgba(128,0,0,0.5);
}

/* Tombol */
button {
    width: 48%;
    padding: 10px;
    background-color: #800000;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    font-weight: bold;
    margin-right: 2%;
    transition: 0.3s;
}

button:last-child {
    margin-right: 0;
}

button:hover {
    background-color: #b30000;
}

/* Link kembali (jika ada) */
a {
    color: #800000;
    font-weight: bold;
    text-decoration: none;
}

a:hover {
    color: #b30000;
}
</style>
<body>
    <div class="container">
        <h2>Tambah Barang</h2>
        <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
        <form method="post">
            <label>Nama Barang</label><br>
            <input type="text" name="nama" required><br>
            <label>Kode (unik)</label><br>
            <input type="text" name="kode"><br>
            <label>Deskripsi</label><br>
            <textarea name="deskripsi"></textarea><br>
            <label>Jumlah</label><br>
            <input type="number" name="jumlah" value="1" min="0" required><br>
            <label>Lokasi</label><br>
            <input type="text" name="lokasi"><br><br>
            <button type="submit">Simpan</button>
            <button type="submit" onclick="window.location.href='index.php'">Kembali</button>
        </form>

    </div>
</body>

</html>