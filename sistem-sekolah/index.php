<?php
session_start();
if(isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Sekolah</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="welcome-section">
            <h1>Selamat Datang di Sistem Informasi Sekolah</h1>
            <p>Platform terintegrasi untuk guru dan siswa</p>
            <div class="button-group">
                <a href="login.php" class="btn btn-primary">Masuk</a>
                <a href="register.php" class="btn btn-secondary">Daftar</a>
            </div>
        </div>
    </div>
</body>
</html> 
