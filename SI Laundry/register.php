<?php 
    require_once('library/database.php');

    // OOP: Inheritance (Mewarisi class Database)
    class User extends Database {
        
        public function __construct() {
            parent::__construct();
        }

        // Method register user baru
        public function register($nama, $username, $password) {
            $pass_hashed = hash('sha256', $password);
            
            $stmt = $this->connection->prepare("INSERT INTO users (nama, username, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $nama, $username, $pass_hashed);
            return $stmt->execute();
        }
    }

    // Proses register form
    if(isset($_POST['submit'])){
        // OOP: Instansiasi Object
        $userModel = new User();
        if($userModel->register($_POST['nama'], $_POST['username'], $_POST['password'])){
            header("location: login.php");
            exit;
        }
    }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - SI Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --primary: #1D4ED8; --secondary: #93C5FD; --bg: #F8FAFC; --text-main: #1E293B; --text-muted: #64748B; }
        body { margin: 0; height: 100vh; display: flex; font-family: 'Segoe UI', sans-serif; background-color: var(--bg); position: relative; }
        .left-panel { flex: 1; background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; padding: 40px; }
        .right-panel { flex: 1; display: flex; align-items: center; justify-content: center; background: white; }
        .box-container { width: 100%; max-width: 400px; padding: 20px; }
        .nav-buttons { display: flex; border: 1px solid #E2E8F0; border-radius: 12px; overflow: hidden; margin-bottom: 25px; }
        .btn-nav { flex: 1; padding: 10px; border: none; background: transparent; color: var(--text-muted); font-weight: 600; text-decoration: none; text-align: center; transition: 0.3s; }
        .btn-nav.active { background: var(--primary); color: white; }
        .footer-custom { position: absolute; bottom: 20px; left: 20px; color: white; font-size: 13px; z-index: 10; }
    </style>
</head>
<body>
    <div class="left-panel">
        <h3 class="fw-bold m-0">Wish Wash Laundry</h3>
    </div>
    <div class="right-panel">
        <div class="box-container">
            <h4 class="mb-4">Daftar Akun Baru</h4>
            <div class="nav-buttons">
                <a href="login.php" class="btn-nav">Masuk</a>
                <a href="register.php" class="btn-nav active">Daftar</a>
            </div>
            <form method="POST">
                <div class="mb-3">
                    <label class="fw-bold mb-1">Nama Lengkap</label>
                    <input type="text" class="form-control" name="nama" required>
                </div>
                <div class="mb-3">
                    <label class="fw-bold mb-1">NIM</label>
                    <input type="text" class="form-control" name="username" required>
                </div>
                <div class="mb-4">
                    <label class="fw-bold mb-1">Password</label>
                    <input type="password" class="form-control" name="password" required>
                </div>
                <button type="submit" name="submit" class="btn btn-primary w-100 rounded-pill py-2">Daftar Akun</button>
            </form>
        </div>
    </div>
</body>
<footer class="footer-custom">
    &copy; <?php echo date("Y"); ?> Deandra Apriliano Putra
</footer>
</html>