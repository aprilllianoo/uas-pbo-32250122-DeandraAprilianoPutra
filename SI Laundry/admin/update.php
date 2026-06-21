<?php 
    session_start();
    
    if(!isset($_SESSION['nama'])){ 
        header('location: ../login.php'); 
        exit; 
    }

    require_once('../library/database.php');

    class User extends Database {
        public function __construct() {
            parent::__construct();
        }

        public function getUserById($id) {
            $id = (int)$id;
            $stmt = $this->connection->prepare("SELECT * FROM users WHERE id_user = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            return $stmt->get_result()->fetch_assoc();
        }

   
        public function isUsernameUsedByOthers($username, $id) {
            $id = (int)$id;
            $stmt = $this->connection->prepare("SELECT username FROM users WHERE username = ? AND id_user != ?");
            $stmt->bind_param("si", $username, $id);
            $stmt->execute();
            return $stmt->get_result()->num_rows > 0;
        }

        public function updateUser($id, $nama, $username, $password, $level) {
            $id = (int)$id;

            if (!empty($password)) {
                $pass_hashed = hash('sha256', $password);
                $stmt = $this->connection->prepare("UPDATE users SET nama = ?, username = ?, password = ?, level = ? WHERE id_user = ?");
                $stmt->bind_param("ssssi", $nama, $username, $pass_hashed, $level, $id);
            } else {
                $stmt = $this->connection->prepare("UPDATE users SET nama = ?, username = ?, level = ? WHERE id_user = ?");
                $stmt->bind_param("sssi", $nama, $username, $level, $id);
            }

            return $stmt->execute();
        }
    }

    $userModel = new User();
    $id = 0;
    if (isset($_GET['id']) && (int)$_GET['id'] > 0) {
        $id = (int)$_GET['id'];
    } else {
        if (preg_match('/id=(\d+)/', $_SERVER['REQUEST_URI'], $matches)) {
            $id = (int)$matches[1];
        }
    }

    if ($id <= 0) {
        echo "<script>alert('Akses Ditolak: ID tidak valid!'); window.location.href = 'index.php';</script>";
        exit;
    }

    $row = $userModel->getUserById($id);
    if (!$row) { 
        echo "<script>alert('Data user tidak ditemukan!'); window.location.href = 'index.php';</script>";
        exit; 
    }

    // 5. Proses Update saat tombol Simpan Perubahan ditekan
    $error_msg = "";

    if (isset($_POST['submit'])) {
        $nama = $_POST['nama'];
        $username = $_POST['username'];
        $password = $_POST['password']; // Bisa kosong
        $level = $_POST['level'];

        // Validasi: Cek apakah username baru sudah dipakai orang lain
        if ($userModel->isUsernameUsedByOthers($username, $id)) {
            $error_msg = "Username / NIM sudah digunakan oleh pengguna lain!";
        } else {
            if ($userModel->updateUser($id, $nama, $username, $password, $level)) {
                echo "<script>
                        alert('Data user berhasil diperbarui!'); 
                        window.location.href = 'index.php';
                      </script>";
                exit;
            } else {
                $error_msg = "Gagal memperbarui data user.";
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include '../library/header.php'; ?>
    <meta charset="UTF-8">
    <title>Edit Data User - Wish Wash Laundry</title>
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
            <h4 class="fw-bold mb-1 text-dark">Edit Data Pengguna</h4>
            <p class="text-secondary mb-4 fs-6">Silakan ubah data pengguna di bawah ini sesuai kebutuhan.</p>

            <?php if($error_msg): ?>
                <div class="alert alert-danger p-2 text-center small"><?php echo $error_msg; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary">Nama Lengkap *</label>
                    <input type="text" class="form-control py-2" name="nama" value="<?php echo htmlspecialchars($row['nama']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary">Username / NIM *</label>
                    <input type="text" class="form-control py-2" name="username" value="<?php echo htmlspecialchars($row['username']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary">Kata Sandi Baru</label>
                    <input type="password" class="form-control py-2" name="password" placeholder="Kosongkan jika tidak ingin mengubah kata sandi lama">
                    <div class="form-text text-muted small">Abaikan kolom ini jika user tidak ingin mengganti passwordnya.</div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold text-secondary">Level Akses *</label>
                    <select class="form-select py-2" name="level" required>
                        <option value="admin" <?php echo ($row['level'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                        <option value="kasir" <?php echo ($row['level'] == 'kasir') ? 'selected' : ''; ?>>Kasir</option>
                    </select>
                </div>

                <div class="d-flex justify-content-end gap-2 border-top pt-3">
                    <a href="index.php" class="btn btn-light border px-4 rounded-pill">Batal</a>
                    <button type="submit" name="submit" class="btn btn-warning text-dark fw-semibold px-4 rounded-pill">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>