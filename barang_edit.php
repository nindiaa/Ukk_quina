<?php
require_once 'koneksi.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $mysqli->prepare("SELECT * FROM barang WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
if (!$data = $res->fetch_assoc()) {
    die("Barang tidak ditemukan.");
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $deskripsi = trim($_POST['deskripsi']);
    $jumlah = (int)$_POST['jumlah'];
    $lokasi = trim($_POST['lokasi']);
    $kode = trim($_POST['kode']);

    $selisih = $jumlah - $data['jumlah'];
    $tersedia = $data['tersedia'] + $selisih;
    if ($tersedia < 0) $tersedia = 0;

    $stmt = $mysqli->prepare("UPDATE barang SET nama=?, deskripsi=?, jumlah=?, tersedia=?, lokasi=?, kode=? WHERE id=?");
    $stmt->bind_param('ssiissi', $nama, $deskripsi, $jumlah, $tersedia, $lokasi, $kode, $id);
    if ($stmt->execute()) {
        header('Location: index.php');
        exit;
    } else {
        $error = "Gagal update: " . $mysqli->error;
    }
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Edit Barang</title>
</head>
<style>/* ===== HALAMAN EDIT BARANG ===== */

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
    width: 100%;
    padding: 10px;
    background-color: #800000;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}

button:hover {
    background-color: #b30000;
}

/* Link kembali */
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
        <h2>Edit Barang</h2>
        <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
        <form method="post">
            <label>Nama</label><br>
            <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required><br>
            <label>Kode</label><br>
            <input type="text" name="kode" value="<?= htmlspecialchars($data['kode']) ?>"><br>
            <label>Deskripsi</label><br>
            <textarea name="deskripsi"><?= htmlspecialchars($data['deskripsi']) ?></textarea><br>
            <label>Jumlah (total)</label><br>
            <input type="number" name="jumlah" value="<?= $data['jumlah'] ?>" min="0" required><br>
            <label>Lokasi</label><br>
            <input type="text" name="lokasi" value="<?= htmlspecialchars($data['lokasi']) ?>"><br><br>
            <button type="submit">Update</button>
        </form>
        <p><a href="index.php">Kembali</a></p>
    </div>
</body>

</html>