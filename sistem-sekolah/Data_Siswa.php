<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'config/database.php';

// Query untuk mengambil semua data siswa
$stmt = $pdo->query("SELECT s.*, u.username, u.email FROM siswa s JOIN users u ON s.user_id = u.id ORDER BY s.nama_lengkap");
$siswa_list = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - Sistem Informasi Sekolah</title>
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
            <h1>Data Siswa</h1>
            <div>
                <a href="dashboard.php" class="btn btn-secondary">Kembali ke Dashboard</a>
                <a href="logout.php" class="btn">Logout</a>
            </div>
        </div>

        <div class="user-info">
            <strong>Login sebagai:</strong> <?php echo $_SESSION['username']; ?> (<?php echo $_SESSION['role']; ?>)
        </div>

        <?php if(count($siswa_list) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>Kelas</th>
                        <th>Jenis Kelamin</th>
                        <th>Tanggal Lahir</th>
                        <th>Alamat</th>
                        <th>No. Telepon</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    <?php foreach($siswa_list as $siswa): ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($siswa['nis']); ?></td>
                        <td><?php echo htmlspecialchars($siswa['nama_lengkap']); ?></td>
                        <td><?php echo htmlspecialchars($siswa['email']); ?></td>
                        <td><?php echo htmlspecialchars($siswa['kelas']); ?></td>
                        <td><?php echo $siswa['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?></td>
                        <td><?php echo date('d-m-Y', strtotime($siswa['tanggal_lahir'])); ?></td>
                        <td><?php echo htmlspecialchars($siswa['alamat']); ?></td>
                        <td><?php echo htmlspecialchars($siswa['no_telepon']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="no-data">
                <h3>Tidak ada data siswa</h3>
                <p>Belum ada data siswa yang terdaftar dalam sistem.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>