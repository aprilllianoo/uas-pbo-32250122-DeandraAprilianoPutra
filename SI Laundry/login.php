<?php 
    session_start();
    require_once('library/database.php');

    // ===== OOP: INHERITANCE =====
    // Class Auth mewarisi koneksi dari class Database
    class Auth extends Database {
        
        public function __construct() {
            parent::__construct();
        }

        // ===== OOP: METHOD (AUTHENTICATION) =====
        public function login($username, $password) {
            $pass_hashed = hash('sha256', $password);
            
            // Menggunakan method 'query' dari parent, tapi untuk keamanan 
            // tetap disarankan menggunakan prepared statement.
            // Di sini kita gunakan mysqli bawaan dari parent untuk prepare.
            $stmt = $this->connection->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
            $stmt->bind_param("ss", $username, $pass_hashed);
            $stmt->execute();
            $result = $stmt->get_result();

            if($result->num_rows > 0){
                $row = $result->fetch_assoc();
                $_SESSION['nama'] = $row['nama'];
                return true;
            }
            return false;
        }
    }

    $error_msg = "";
    if(isset($_POST['submit'])){
        $auth = new Auth();
        if($auth->login($_POST['username'], $_POST['password'])){
            header('Location: index.php');
            exit;
        } else {
            $error_msg = "Username atau Password salah!";
        }
    }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - SI Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --primary: #1D4ED8; --secondary: #93C5FD; --bg: #F8FAFC; --text-muted: #64748B; --border: #E2E8F0; }
        body { margin: 0; height: 100vh; display: flex; font-family: 'Segoe UI', Tahoma, sans-serif; background-color: var(--bg); position: relative; }
        .left-panel { flex: 1; background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; padding: 40px; }
        .right-panel { flex: 1; display: flex; align-items: center; justify-content: center; background: white; }
        .box-container { width: 100%; max-width: 400px; padding: 20px; }
        .nav-buttons { display: flex; border: 1px solid var(--border); border-radius: 12px; overflow: hidden; margin-bottom: 25px; }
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
            <h4 class="mb-4">Masuk ke Akun</h4>
            <div class="nav-buttons">
                <a href="login.php" class="btn-nav active">Masuk</a>
                <a href="register.php" class="btn-nav">Daftar</a>
            </div>
            <?php if($error_msg): ?><div class="alert alert-danger p-2 text-center"><?php echo $error_msg; ?></div><?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="fw-bold mb-1">NIM *</label>
                    <input type="text" class="form-control" name="username" required>
                </div>
                <div class="mb-4">
                    <label class="fw-bold mb-1">Kata Sandi *</label>
                    <input type="password" class="form-control" name="password" required>
                </div>
                <button type="submit" name="submit" class="btn btn-primary w-100 rounded-pill py-2">Masuk</button>
            </form>
        </div>
    </div>
</body>
<footer class="footer-custom">
    &copy; <?php echo date("Y"); ?> Deandra Apriliano Putra
</footer>
</html>