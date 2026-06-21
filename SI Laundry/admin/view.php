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
            $result = $stmt->get_result();
            
            return $result->fetch_assoc();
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
        echo "<script>
                alert('Akses Ditolak: ID tidak valid!'); 
                window.location.href = 'index.php';
              </script>";
        exit;
    }

    $row = $userModel->getUserById($id);

    if (!$row) { 
        echo "<script>
                alert('Data user dengan ID " . $id . " tidak ditemukan!'); 
                window.location.href = 'index.php';
              </script>";
        exit; 
    }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include '../library/header.php'; ?>
    <meta charset="UTF-8">
    <title>Detail Data User - Wish Wash Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { 
            --bg: #F8FAFC; 
            --border: #E2E8F0; 
        }
        body { 
            background: var(--bg); 
            font-family: 'Segoe UI', Tahoma, sans-serif; 
            margin: 0; 
            padding: 0; 
        }
        .main-content { 
            margin-left: 280px; 
            padding: 40px; 
            min-height: 100vh; 
        }
        .wrapper-box { 
            background: white; 
            padding: 32px; 
            border-radius: 12px; 
            border: 1px solid var(--border); 
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); 
        }
        @media (max-width: 991.98px) {
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <?php include '../library/navbar.php'; ?>
    </div>

    <div class="main-content">
        <div class="wrapper-box" style="max-width: 650px;">
            <h4 class="fw-bold mb-1 text-dark">Detail Data Pengguna</h4>
            <p class="text-secondary mb-4 fs-6">Informasi akun pengguna sistem (Hanya Lihat).</p>
            
            <form>
                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary">Nama Lengkap</label>
                    <input type="text" class="form-control py-2 bg-light text-dark fw-medium" value="<?php echo htmlspecialchars($row['nama']); ?>" disabled>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary">Username / NIM</label>
                    <input type="text" class="form-control py-2 bg-light text-dark" value="<?php echo htmlspecialchars($row['username']); ?>" disabled>
                </div>
                
                <div class="mb-4">
                    <label class="form-label fw-semibold text-secondary">Level Akses</label>
                    <select class="form-select py-2 bg-light text-dark fw-medium" disabled>
                        <option value="admin" <?php echo ($row['level'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                        <option value="kasir" <?php echo ($row['level'] == 'kasir') ? 'selected' : ''; ?>>Kasir</option>
                    </select>
                </div>
                
                <div class="d-flex justify-content-end border-top pt-3">
                    <a href="index.php" class="btn btn-secondary px-5 rounded-pill fw-medium shadow-sm">Kembali</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>