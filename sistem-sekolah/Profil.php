<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'config/database.php';

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Ambil data berdasarkan role
if($role == 'siswa') {
    $stmt = $pdo->prepare("SELECT s.*, u.username, u.email FROM siswa s JOIN users u ON s.user_id = u.id WHERE u.id = ?");
    $stmt->execute([$user_id]);
    $user_data = $stmt->fetch();
} else if($role == 'guru') {
    $stmt = $pdo->prepare("SELECT g.*, u.username, u.email FROM guru g JOIN users u ON g.user_id = u.id WHERE u.id = ?");
    $stmt->execute([$user_id]);
    $user_data = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - Sistem Informasi Sekolah</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .container {
            padding: 20px;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid #007bff;
        }
        
        .btn {
            padding: 10px 15px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-right: 10px;
        }
        
        .btn-secondary {
            background-color: #6c757d;
        }
        
        .profile-card {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .detail-item {
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .label {
            font-weight: bold;
            color: #333;
            display: inline-block;
            width: 150px;
        }
        
        .value {
            color: #555;
        }
        
        .user-info {
            margin-bottom: 20px;
            padding: 15px;
            background-color: #e9f5ff;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Profil <?php echo ucfirst($role); ?></h1>
            <div>
                <a href="dashboard.php" class="btn btn-secondary">Kembali ke Dashboard</a>
                <a href="logout.php" class="btn">Logout</a>
            </div>
        </div>

        <div class="user-info">
            <strong>Login sebagai:</strong> <?php echo $_SESSION['username']; ?> (<?php echo $_SESSION['role']; ?>)
        </div>

        <div class="profile-card">
            <div class="detail-item">
                <span class="label">Nama Lengkap:</span>
                <span class="value"><?php echo $user_data['nama_lengkap']; ?></span>
            </div>
            <div class="detail-item">
                <span class="label">Email:</span>
                <span class="value"><?php echo $user_data['email']; ?></span>
            </div>
            <div class="detail-item">
                <span class="label">Jenis Kelamin:</span>
                <span class="value"><?php echo $user_data['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?></span>
            </div>
            <div class="detail-item">
                <span class="label">Tanggal Lahir:</span>
                <span class="value"><?php echo date('d-m-Y', strtotime($user_data['tanggal_lahir'])); ?></span>
            </div>
            <div class="detail-item">
                <span class="label">Alamat:</span>
                <span class="value"><?php echo $user_data['alamat']; ?></span>
            </div>
            <div class="detail-item">
                <span class="label">No. Telepon:</span>
                <span class="value"><?php echo $user_data['no_telepon']; ?></span>
            </div>
            
            <?php if($role == 'siswa'): ?>
                <div class="detail-item">
                    <span class="label">NIS:</span>
                    <span class="value"><?php echo $user_data['nis']; ?></span>
                </div>
                <div class="detail-item">
                    <span class="label">Kelas:</span>
                    <span class="value"><?php echo $user_data['kelas']; ?></span>
                </div>
            <?php elseif($role == 'guru'): ?>
                <div class="detail-item">
                    <span class="label">NIP:</span>
                    <span class="value"><?php echo $user_data['nip']; ?></span>
                </div>
                <div class="detail-item">
                    <span class="label">Mata Pelajaran:</span>
                    <span class="value"><?php echo $user_data['mata_pelajaran']; ?></span>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>