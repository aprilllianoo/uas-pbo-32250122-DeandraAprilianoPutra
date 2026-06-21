<?php 
    session_start();
    if(!isset($_SESSION['nama'])){ 
        header('location: ../login.php'); 
        exit; 
    }

    require_once('../library/database.php');

    class DataUser extends Database {
        public function __construct() {
            parent::__construct();
        }

        public function getAllUsers() {
            return $this->query("SELECT * FROM users ORDER BY id_user DESC");
        }

        public function deleteUser($id) {
            $id = (int)$id;
            return $this->query("DELETE FROM users WHERE id_user = $id");
        }
    }

    $userModel = new DataUser();

    if(isset($_GET['hapus_id'])){
        $userModel->deleteUser($_GET['hapus_id']);
        header("Location: index.php");
        exit;
    }

    $users = $userModel->getAllUsers();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include '../library/header.php'; ?>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Wish Wash Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --bg: #F8FAFC; --primary: #1D4ED8; --border: #E2E8F0; }
        body { background: var(--bg); font-family: 'Segoe UI', Tahoma, sans-serif; }
        .main-content { margin-left: 280px; padding: 40px; min-height: 100vh; }
        .wrapper-box { background: white; padding: 28px; border-radius: 12px; border: 1px solid var(--border); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        .table th { background-color: #F1F5F9 !important; color: #475569; font-weight: 600; }
        @media (max-width: 991.98px) { .main-content { margin-left: 0; padding: 20px; } }
    </style>
</head>
<body>

    <div class="no-print"><?php include '../library/navbar.php'; ?></div>

    <div class="main-content">
        <div class="mb-5 border-bottom pb-3">
            <h3 class="fw-bold text-dark m-0">Selamat Datang, <?php echo htmlspecialchars($_SESSION['nama']); ?>!</h3>
        </div>

        <div class="wrapper-box">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold m-0 text-dark">Daftar Admin</h5>
                <a href="create.php" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm">+ Tambah User Baru</a>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle m-0">
                    <thead>
                        <tr>
                            <th width="60">No</th>
                            <th>Nama Lengkap</th>
                            <th>NIM</th>
                            <th>Akses</th>
                            <th class="text-center" width="260">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        if($users && $users->num_rows > 0):
                            while($row = $users->fetch_assoc()): 
                        ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td class="fw-semibold text-dark"><?php echo htmlspecialchars($row['nama']); ?></td>
                                <td class="text-secondary"><?php echo htmlspecialchars($row['username']); ?></td>
                                <td>
                                    <span class="badge <?php echo ($row['level'] == 'admin') ? 'bg-primary' : 'bg-success'; ?> px-3 py-2 rounded-pill text-capitalize">
                                        <?php echo htmlspecialchars($row['level']); ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group gap-2">
                                        <a href="view.php?id=<?php echo $row['id_user']; ?>" class="btn btn-sm btn-light border rounded-pill text-info">View</a>
                                        <a href="update.php?id=<?php echo $row['id_user']; ?>" class="btn btn-sm btn-light border rounded-pill text-warning">Edit</a>
                                        <a href="index.php?hapus_id=<?php echo $row['id_user']; ?>" class="btn btn-sm btn-light border rounded-pill text-danger">Hapus</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; else: ?>
                            <tr><td colspan="5" class="text-center text-muted py-5">Belum ada data user.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>