<?php 
    session_start();

    // Proteksi akses
    if(!isset($_SESSION['nama'])){
        header('location: ../login.php');
        exit; 
    }

    require_once('../library/database.php');

    class Pengeluaran extends Database {
        public function __construct() {
            parent::__construct(); 
        }

        public function getPengeluaran($tgl = '', $keyword = '') {
            $where = "WHERE 1=1";
            if(!empty($tgl)) $where .= " AND tanggal_pengeluaran = '$tgl'";
            if(!empty($keyword)) {
                $key = $this->escape($keyword);
                $where .= " AND (nama_pengeluaran LIKE '%$key%' OR catatan LIKE '%$key%')";
            }
            return $this->query("SELECT * FROM pengeluaran $where ORDER BY id_pengeluaran DESC"); 
        }

        public function deletePengeluaran($id) {
            $id = (int)$id;
            return $this->query("DELETE FROM pengeluaran WHERE id_pengeluaran = $id");
        }
    }

    $pengeluaranModel = new Pengeluaran();

    // LOGIKA HAPUS: Menggunakan 'basename' agar selalu mengarah ke file saat ini
    if(isset($_POST['delete'])){
        $pengeluaranModel->deletePengeluaran($_POST['id_pengeluaran']);
        
        // Redirect ke file saat ini untuk refresh tampilan
        header("Location: " . basename($_SERVER['PHP_SELF']));
        exit;
    }

    $tgl_cari = $_GET['tgl_cari'] ?? '';
    $keyword = $_GET['keyword'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include '../library/header.php'; ?>
    <style>
        :root { --primary: #1D4ED8; --bg: #F8FAFC; --card-bg: #FFFFFF; --border: #E2E8F0; }
        body { background-color: var(--bg); min-height: 100vh; font-family: 'Segoe UI', sans-serif; }
        .main-content { margin-left: 260px; padding: 40px; }
        .wrapper-box { background-color: var(--card-bg); padding: 24px; border-radius: 12px; border: 1px solid var(--border); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        .table-custom { border-radius: 12px; overflow: hidden; border: 1px solid var(--border); width: 100%; }
        .table-custom thead th { background-color: var(--primary); color: white; padding: 14px; }
        .table-custom tbody td { padding: 14px; border-bottom: 1px solid var(--border); }
        @media print { .no-print { display: none !important; } .main-content { margin-left: 0 !important; } }
    </style>
</head>
<body>
    <div class="no-print"><?php include '../library/navbar.php'; ?></div>
    
    <div class="main-content">
        <div class="wrapper-box">
            <h2 class="mb-4 fw-bold">Daftar Pengeluaran</h2>
            
            <form method="GET" class="row g-3 mb-4 no-print">
                <div class="col-md-3">
                    <input type="date" name="tgl_cari" class="form-control" value="<?php echo htmlspecialchars($tgl_cari); ?>">
                </div>
                <div class="col-md-4">
                    <input type="text" name="keyword" class="form-control" placeholder="Cari..." value="<?php echo htmlspecialchars($keyword); ?>">
                </div>
                <div class="col-md-5">
                    <button type="submit" class="btn btn-primary">Cari</button>
                    <a href="?" class="btn btn-outline-secondary">Reset</a>
                    <a href="./create.php" class="btn btn-success float-end">Tambah</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nama Pengeluaran</th>
                            <th>Nominal</th>
                            <th>Catatan</th>
                            <th class="no-print text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            $result = $pengeluaranModel->getPengeluaran($tgl_cari, $keyword);
                            if($result && $result->num_rows > 0) {
                                while($row = $result->fetch_assoc()){
                                    echo '<tr>
                                        <td>'.date('d-m-Y', strtotime($row['tanggal_pengeluaran'])).'</td>
                                        <td class="fw-bold">'.htmlspecialchars($row['nama_pengeluaran']).'</td>
                                        <td class="text-danger fw-bold">Rp '.number_format($row['nominal'], 0, ',', '.').'</td>
                                        <td>'.($row['catatan'] ? htmlspecialchars($row['catatan']) : '-').'</td>
                                        <td class="no-print text-center">
                                            <a href="update.php?id='.$row['id_pengeluaran'].'" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                                            
                                            <form method="POST" style="display:inline" onsubmit="return confirm(\'Yakin hapus data ini?\')">
                                                <input type="hidden" name="id_pengeluaran" value="'.$row['id_pengeluaran'].'">
                                                <button type="submit" name="delete" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>';
                                }
                            } else {
                                echo '<tr><td colspan="5" class="text-center py-4">Data tidak ditemukan.</td></tr>';
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>