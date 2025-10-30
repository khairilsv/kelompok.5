document.addEventListener('DOMContentLoaded', function() {
    // Toggle form fields berdasarkan role
    const roleSelect = document.getElementById('role');
    const siswaFields = document.getElementById('siswa-fields');
    const guruFields = document.getElementById('guru-fields');
    
    if(roleSelect) {
        roleSelect.addEventListener('change', function() {
            // Sembunyikan semua field role terlebih dahulu
            siswaFields.style.display = 'none';
            guruFields.style.display = 'none';
            
            // Tampilkan field yang sesuai dengan role yang dipilih
            if(this.value === 'siswa') {
                siswaFields.style.display = 'block';
                // Set required untuk field siswa
                document.getElementById('nis').required = true;
                document.getElementById('kelas').required = true;
                // Hapus required untuk field guru
                document.getElementById('nip').required = false;
                document.getElementById('mata_pelajaran').required = false;
            } else if(this.value === 'guru') {
                guruFields.style.display = 'block';
                // Set required untuk field guru
                document.getElementById('nip').required = true;
                document.getElementById('mata_pelajaran').required = true;
                // Hapus required untuk field siswa
                document.getElementById('nis').required = false;
                document.getElementById('kelas').required = false;
            } else {
                // Hapus required untuk semua field jika tidak ada role yang dipilih
                document.getElementById('nis').required = false;
                document.getElementById('kelas').required = false;
                document.getElementById('nip').required = false;
                document.getElementById('mata_pelajaran').required = false;
            }
        });
    }
    
    // Validasi form register
    const registerForm = document.getElementById('registerForm');
    if(registerForm) {
        registerForm.addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const role = document.getElementById('role').value;
            
            // Validasi password minimal 6 karakter
            if(password.length < 6) {
                e.preventDefault();
                alert('Password harus minimal 6 karakter!');
                return;
            }
            
            // Validasi role sudah dipilih
            if(!role) {
                e.preventDefault();
                alert('Silakan pilih role terlebih dahulu!');
                return;
            }
            
            // Validasi field berdasarkan role
            if(role === 'siswa') {
                const nis = document.getElementById('nis').value;
                const kelas = document.getElementById('kelas').value;
                
                if(!nis || !kelas) {
                    e.preventDefault();
                    alert('Silakan lengkapi field NIS dan Kelas!');
                    return;
                }
            } else if(role === 'guru') {
                const nip = document.getElementById('nip').value;
                const mataPelajaran = document.getElementById('mata_pelajaran').value;
                
                if(!nip || !mataPelajaran) {
                    e.preventDefault();
                    alert('Silakan lengkapi field NIP dan Mata Pelajaran!');
                    return;
                }
            }
        });
    }
    
    // Animasi input focus
    const inputs = document.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });
        
        input.addEventListener('blur', function() {
            if(!this.value) {
                this.parentElement.classList.remove('focused');
            }
        });
    });
}); 
