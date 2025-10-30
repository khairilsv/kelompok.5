<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'config/database.php';

// Query untuk mengambil semua data guru
$stmt = $pdo->query("SELECT g.*, u.username, u.email FROM guru g JOIN users u ON g.user_id = u.id ORDER BY g.nama_lengkap");
$guru_list = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru - Sistem Informasi Sekolah</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .container {
            padding: 20px;
            max-width: 1200px;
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
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        
        th {
            background-color: #007bff;
            color: white;
            font-weight: bold;
        }
        
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        tr:hover {
            background-color: #e9f5ff;
        }
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: #6c757d;
            font-style: italic;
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
            <h1>Data Guru</h1>
            <div>
                <a href="dashboard.php" class="btn btn-secondary">Kembali ke Dashboard</a>
                <a href="logout.php" class="btn">Logout</a>
            </div>
        </div>

        <div class="user-info">
            <strong>Login sebagai:</strong> <?php echo $_SESSION['username']; ?> (<?php echo $_SESSION['role']; ?>)
        </div>

        <?php if(count($guru_list) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIP</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>Mata Pelajaran</th>
                        <th>Jenis Kelamin</th>
                        <th>Tanggal Lahir</th>
                        <th>Alamat</th>
                        <th>No. Telepon</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    <?php foreach($guru_list as $guru): ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($guru['nip']); ?></td>
                        <td><?php echo htmlspecialchars($guru['nama_lengkap']); ?></td>
                        <td><?php echo htmlspecialchars($guru['email']); ?></td>
                        <td><?php echo htmlspecialchars($guru['mata_pelajaran']); ?></td>
                        <td><?php echo $guru['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?></td>
                        <td><?php echo date('d-m-Y', strtotime($guru['tanggal_lahir'])); ?></td>
                        <td><?php echo htmlspecialchars($guru['alamat']); ?></td>
                        <td><?php echo htmlspecialchars($guru['no_telepon']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="no-data">
                <h3>Tidak ada data guru</h3>
                <p>Belum ada data guru yang terdaftar dalam sistem.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>