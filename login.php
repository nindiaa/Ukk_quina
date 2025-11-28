<?php
require_once 'koneksi.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $mysqli->prepare("SELECT id, password, fullname FROM user WHERE username = ?");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
            if ($password === $row['password']) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['fullname'] ?? $username;
            header('Location: index.php');
            exit;
        }
    }
    $error = "Username atau password salah.";
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Login - ukk</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<style>
    /* ===== GLOBAL ===== */
body {
    font-family: Arial, sans-serif;
    background-color: #4a0e0e; /* maroon gelap */
    margin: 0;
    padding: 0;
}

/* ===== LOGIN BOX ===== */
.container {
    width: 340px;
    margin: 100px auto;
    background: #ffffff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 0 15px rgba(0,0,0,0.4);
    text-align: center;
}

/* ===== JUDUL ===== */
.container h2 {
    color: #800000; /* maroon */
    margin-bottom: 20px;
}

/* ===== INPUT FORM ===== */
label {
    font-weight: bold;
    color: #800000; 
    display: block;
    margin-bottom: 5px;
    text-align: left;
}

input[type="text"],
input[type="password"] {
    width: 100%;
    padding: 10px;
    border: 2px solid #800000;  
    border-radius: 5px;
    margin-bottom: 15px;
    outline: none;
    transition: 0.2s;
}

input[type="text"]:focus,
input[type="password"]:focus {
    border-color: #b30000; 
    box-shadow: 0 0 5px rgba(128,0,0,0.5);
}

/* ===== TOMBOL LOGIN ===== */
button {
    width: 100%;
    padding: 10px;
    background-color: #800000; 
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background-color: #a20000;
}

/* ===== PESAN ERROR ===== */
.error {
    background: #ffcccc;
    border: 1px solid #800000;
    color: #800000;
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 15px;
}

</style>

<body>
    <div class="container">
        <h2>Login</h2>
        <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
        <form method="post">
            <label>Username</label><br>
            <input type="text" name="username" required><br>
            <label>Password</label><br>
            <input type="password" name="password" required><br><br>
            <button type="submit">Login</button>
        </form>
    </div>
</body>

</html>