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
    <title>Dashboard - Sistem Informasi Sekolah</title>     
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- ✅ Tambahan agar tombol bisa diklik & tampilan menu kanan -->
    <style>
      * {
        pointer-events: auto !important;
      }

      .overlay, .dashboard-container::before {
        pointer-events: none !important;
      }

      .btn, .user-info a, button {
        position: relative;
        z-index: 999 !important;
        cursor: pointer;
      }

      /* === Header / Navbar === */
      .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: #007bff;
        color: white;
        padding: 15px 30px;
        border-radius: 0 0 10px 10px;
      }

      .dashboard-header h1 {
        margin: 0;
        font-size: 22px;
      }

      /* === Menu kanan === */
      .user-menu {
        display: flex;
        gap: 15px;
        align-items: center;
      }

      .user-menu a {
        text-decoration: none;
        background-color: white;
        color: #007bff;
        padding: 8px 14px;
        border-radius: 6px;
        font-weight: bold;
        transition: 0.3s;
      }

      .user-menu a:hover {
        background-color: #0056b3;
        color: white;
      }

      .dashboard-content {
        padding: 30px;
      }

      .welcome-card {
        margin-bottom: 25px;
        background-color: #e9f5ff;
        padding: 20px;
        border-radius: 10px;
      }

      .profile-card {
        background-color: #ffffff;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      }

      .detail-item {
        margin-bottom: 10px;
      }

      .label {
        font-weight: bold;
        color: #333;
      }

      .value {
        margin-left: 5px;
        color: #555;
      }
    </style>
</head> 

<body>     
    <div class="dashboard-container">         
        <header class="dashboard-header">             
            <h1>Sistem Informasi Sekolah</h1>             
            <div class="user-menu"> 
                <!-- ✅ Menu kanan -->
                <span>Halo, <?php echo $_SESSION['username']; ?> (<?php echo $role; ?>)</span>
                <a href="profil.php">Profil</a>
                <a href="data_siswa.php">Data Siswa</a>
                <a href="data_guru.php">Data Guru</a>
                <a href="logout.php" class="btn btn-secondary">Logout</a>  
            </div>         
        </header>                  

        <main class="dashboard-content">             
            <div class="welcome-card">                 
                <h2>Selamat Datang di Dashboard</h2>                 
                <p>Anda login sebagai <?php echo $role; ?></p>             
            </div>                          

            <div class="profile-card">                 
                <h3>Profil <?php echo ucfirst($role); ?></h3>                 
                <div class="profile-details">                     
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
                        <span class="value">
                            <?php echo $user_data['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?>
                        </span>                     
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
        </main>     
    </div> 
</body> 
</html>