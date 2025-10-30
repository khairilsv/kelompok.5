 <?php
session_start();
if(isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

include 'config/database.php';

$success = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $alamat = $_POST['alamat'];
    $no_telepon = $_POST['no_telepon'];
    
    try {
        $pdo->beginTransaction();
        
        // Cek apakah email atau username sudah ada
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->execute([$email, $username]);
        
        if($stmt->rowCount() > 0) {
            $error = "Email atau username sudah digunakan!";
        } else {
            // Insert ke tabel users
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$username, $email, $password, $role]);
            $user_id = $pdo->lastInsertId();
            
            // Insert ke tabel siswa atau guru berdasarkan role
            if($role == 'siswa') {
                $nis = $_POST['nis'];
                $kelas = $_POST['kelas'];
                
                $stmt = $pdo->prepare("INSERT INTO siswa (user_id, nis, nama_lengkap, jenis_kelamin, tanggal_lahir, alamat, no_telepon, kelas) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$user_id, $nis, $nama_lengkap, $jenis_kelamin, $tanggal_lahir, $alamat, $no_telepon, $kelas]);
            } else if($role == 'guru') {
                $nip = $_POST['nip'];
                $mata_pelajaran = $_POST['mata_pelajaran'];
                
                $stmt = $pdo->prepare("INSERT INTO guru (user_id, nip, nama_lengkap, jenis_kelamin, tanggal_lahir, alamat, no_telepon, mata_pelajaran) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$user_id, $nip, $nama_lengkap, $jenis_kelamin, $tanggal_lahir, $alamat, $no_telepon, $mata_pelajaran]);
            }
            
            $pdo->commit();
            $success = "Registrasi berhasil! Silakan <a href='login.php'>login</a>.";
        }
    } catch(Exception $e) {
        $pdo->rollBack();
        $error = "Terjadi kesalahan: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sistem Informasi Sekolah</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="form-container">
            <div class="form-header">
                <h1>Buat Akun Baru</h1>
                <p>Bergabung dengan komunitas sekolah kami</p>
            </div>
            
            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" class="auth-form" id="registerForm">
                <div class="form-group">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" required>
                </div>
                
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="jenis_kelamin">Jenis Kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="tanggal_lahir">Tanggal Lahir</label>
                        <input type="date" id="tanggal_lahir" name="tanggal_lahir" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="3"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="no_telepon">No. Telepon</label>
                    <input type="text" id="no_telepon" name="no_telepon">
                </div>
                
                <div class="form-group">
                    <label for="role">Role</label>
                    <select id="role" name="role" required>
                        <option value="">Pilih Role</option>
                        <option value="siswa">Siswa</option>
                        <option value="guru">Guru</option>
                    </select>
                </div>
                
                <!-- Form tambahan untuk siswa -->
                <div id="siswa-fields" class="role-fields" style="display: none;">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nis">NIS</label>
                            <input type="text" id="nis" name="nis">
                        </div>
                        
                        <div class="form-group">
                            <label for="kelas">Kelas</label>
                            <input type="text" id="kelas" name="kelas">
                        </div>
                    </div>
                </div>
                
                <!-- Form tambahan untuk guru -->
                <div id="guru-fields" class="role-fields" style="display: none;">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nip">NIP</label>
                            <input type="text" id="nip" name="nip">
                        </div>
                        
                        <div class="form-group">
                            <label for="mata_pelajaran">Mata Pelajaran</label>
                            <input type="text" id="mata_pelajaran" name="mata_pelajaran">
                        </div>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary btn-full">Daftar</button>
            </form>
            
            <div class="form-footer">
                <p>Sudah punya akun? <a href="login.php">Masuk di sini</a></p>
            </div>
        </div>
    </div>
    
    <script src="assets/js/script.js"></script>
</body>
</html>
