<?php 
    session_start();
    
    if(!isset($_SESSION['nama'])){ 
        header('location: ../login.php'); 
        exit; 
    }
)
    require_once('../library/database.php');

    class User extends Database {
        public function __construct() {
            parent::__construct();
        }

        public function insertUser($nama, $username, $password, $level) {
            $pass_hashed = hash('sha256', $password);
            $stmt = $this->connection->prepare("INSERT INTO users (nama, username, password, level) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $nama, $username, $pass_hashed, $level);
            
            if($stmt->execute()) {
                return true;
            }
            return false;
        }

        public function isUsernameExists($username) {
            $stmt = $this->connection->prepare("SELECT username FROM users WHERE username = ?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->num_rows > 0;
        }
    }

    $error_msg = "";

    if (isset($_POST['submit'])) {
        $userModel = new User();
        $nama = $_POST['nama'];
        $username = $_POST['username'];
        $password = $_POST['password'];
        $level = $_POST['level'];

        if ($userModel->isUsernameExists($username)) {
            $error_msg = "Username / NIM sudah terdaftar! Gunakan yang lain.";
        } else {
            if ($userModel->insertUser($nama, $username, $password, $level)) {
                echo "<script>
                        alert('Data user berhasil ditambahkan!'); 
                        window.location.href = 'index.php'; 
                      </script>";
                exit;
            } else {
                $error_msg = "Gagal menambahkan data user ke database.";
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include '../library/header.php'; ?>
    <meta charset="UTF-8">
    <title>Tambah User Baru - Wish Wash Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --bg: #F8FAFC; --border: #E2E8F0; }
        body { background: var(--bg); font-family: 'Segoe UI', Tahoma, sans-serif; margin: 0; padding: 0; }
        .main-content { margin-left: 280px; padding: 40px; min-height: 100vh; }
        .wrapper-box { background: white; padding: 32px; border-radius: 12px; border: 1px solid #E2E8F0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

    <div class="no-print">
        <?php include '../library/navbar.php'; ?>
    </div>

    <div class="main-content">
        <div class="wrapper-box" style="max-width: 650px;">
            <h4 class="fw-bold mb-1 text-dark">Tambah Pengguna Baru</h4>
            <p class="text-secondary mb-4 fs-6">Silakan isi formulir di bawah ini dengan lengkap.</p>

            <?php if($error_msg): ?>
                <div class="alert alert-danger p-2 text-center small"><?php echo $error_msg; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary">Nama Lengkap *</label>
                    <input type="text" class="form-control py-2" name="nama" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary">Username / NIM *</label>
                    <input type="text" class="form-control py-2" name="username" placeholder="Masukkan username unik" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary">Kata Sandi *</label>
                    <input type="password" class="form-control py-2" name="password" placeholder="Masukkan kata sandi akun" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold text-secondary">Level Akses *</label>
                    <select class="form-select py-2" name="level" required>
                        <option value="" disabled selected>-- Pilih Hak Akses --</option>
                        <option value="admin">Admin</option>
                        <option value="kasir">Kasir</option>
                    </select>
                </div>

                <div class="d-flex justify-content-end gap-2 border-top pt-3">
                    <a href="index.php" class="btn btn-light border px-4 rounded-pill">Batal</a>
                    <button type="submit" name="submit" class="btn btn-primary px-4 rounded-pill">Simpan User</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>