<?php 
    session_start();

    // Cek login
    if(!isset($_SESSION['nama'])){ 
        header('location: ../login.php'); 
        exit; 
    }

    require_once('../library/database.php');

    // OOP: Inheritance (Mewarisi class Database)
    class Transaksi extends Database {
        
        public function __construct() {
            parent::__construct(); 
        }

        // Method hapus transaksi
        public function deleteTransaksi($id) {
            $id = (int)$id;
            return $this->query("DELETE FROM transaksi WHERE id_transaksi = $id");
        }

        // Method update status pengerjaan laundry
        public function updateStatus($id, $status) {
            $id = (int)$id;
            $tanggal = ($status == 'Diambil') ? date('Y-m-d') : 'NULL';
            $tgl_val = ($status == 'Diambil') ? "'$tanggal'" : "NULL";
            
            $sql = "UPDATE transaksi SET status_pengerjaan = '$status', tanggal_pengambilan = $tgl_val WHERE id_transaksi = $id";
            return $this->query($sql);
        }

        // Method cari data berdasarkan status
        public function getTransaksiByStatus($status, $search) {
            $status = $this->escape($status);
            $query = "SELECT * FROM transaksi WHERE status_pengerjaan = '$status'";
            
            if(!empty($search)) {
                $search = $this->escape($search);
                $query .= " AND nama_pelanggan LIKE '%$search%'";
            }
            
            $query .= " ORDER BY id_transaksi DESC";
            return $this->query($query); 
        }
    }

    // OOP: Instansiasi Object
    $transaksiModel = new Transaksi();

    // Proses hapus data
    if(isset($_POST['delete'])){
        $transaksiModel->deleteTransaksi($_POST['id_transaksi']);
        header("location: " . basename($_SERVER['PHP_SELF']) . "?tab=" . $_GET['tab']);
        exit;
    }

    // Proses update status langsung dari tabel
    if(isset($_POST['update_status_langsung'])){
        $transaksiModel->updateStatus($_POST['id_transaksi'], $_POST['status_pengerjaan_baru']);
        header("location: " . basename($_SERVER['PHP_SELF']) . "?tab=" . strtolower($_POST['status_pengerjaan_baru']));
        exit;
    }

    $active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'proses';
    $search = isset($_GET['search']) ? $_GET['search'] : ''; 
?>
<html>
    <?php include '../library/header.php'; ?>
    <style>
        :root { --primary: #1D4ED8; --bg: #F8FAFC; --card-bg: #FFFFFF; --border: #E2E8F0; --text-main: #1E293B; }
        body { background-color: var(--bg); min-height: 100vh; color: var(--text-main); font-family: 'Segoe UI', sans-serif; }
        .main-content { margin-left: 260px; padding: 40px; }
        .wrapper-box { background-color: var(--card-bg); padding: 24px; border-radius: 12px; border: 1px solid var(--border); }
        .table-custom { border-radius: 12px; overflow: hidden; border: 1px solid var(--border); width: 100%; border-collapse: separate; border-spacing: 0; }
        .table-custom thead th { background-color: var(--primary) !important; color: white !important; padding: 14px 15px; }
        .table-custom tbody td { padding: 14px 15px; border-bottom: 1px solid var(--border); }
        .btn-custom { border-radius: 8px !important; font-weight: 600; }
        .nav-tabs .nav-link { border: none !important; color: #64748B; font-weight: 600; padding: 12px 20px; }
        .nav-tabs .nav-link.active { color: var(--primary) !important; border-bottom: 3px solid var(--primary) !important; }
    </style>
    <body>
        <div class="no-print"><?php include '../library/navbar.php'; ?></div>
        
        <div class="main-content">
            <div class="wrapper-box">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold text-dark">Manajemen Order</h2>
                    <a href="./create.php" class="btn btn-primary btn-custom"><i class="bi bi-plus-lg"></i> Tambah Order</a>
                </div>

                <form method="GET" class="mb-4">
                    <input type="hidden" name="tab" value="<?php echo htmlspecialchars($active_tab); ?>">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Cari nama pelanggan..." value="<?php echo htmlspecialchars($search); ?>">
                        <button class="btn btn-primary" type="submit">Cari</button>
                        <?php if($search): ?><a href="?tab=<?php echo htmlspecialchars($active_tab); ?>" class="btn btn-outline-danger">Reset</a><?php endif; ?>
                    </div>
                </form>

                <ul class="nav nav-tabs mb-4">
                    <li class="nav-item"><a class="nav-link <?php echo ($active_tab == 'proses') ? 'active' : ''; ?>" href="?tab=proses">Proses</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo ($active_tab == 'selesai') ? 'active' : ''; ?>" href="?tab=selesai">Selesai</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo ($active_tab == 'diambil') ? 'active' : ''; ?>" href="?tab=diambil">Diambil</a></li>
                </ul>

                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th>Tgl Masuk</th>
                                <th>Pelanggan</th>
                                <th>Paket</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Ubah</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $status_kategori = ucfirst($active_tab);
                                $data = $transaksiModel->getTransaksiByStatus($status_kategori, $search);
                                
                                if($data && $data->num_rows > 0){
                                    while($row = $data->fetch_assoc()){
                                        echo '<tr>
                                            <td>'.date('d-m-Y', strtotime($row['tanggal_transaksi'])).'</td>
                                            <td>'.htmlspecialchars($row['nama_pelanggan']).'</td>
                                            <td>'.htmlspecialchars($row['jenis_paket']).'</td>
                                            <td>Rp '.number_format($row['total_harga'], 0, ',', '.').'</td>
                                            <td><span class="badge '.($row['status_pembayaran'] == 'Lunas' ? 'bg-success' : 'bg-secondary').'">'.htmlspecialchars($row['status_pembayaran']).'</span></td>
                                            <td>
                                                <form method="POST" action="">
                                                    <input type="hidden" name="id_transaksi" value="'.$row['id_transaksi'].'">
                                                    <select name="status_pengerjaan_baru" class="form-select form-select-sm" onchange="this.form.submit()">
                                                        <option value="Proses" '.($status_kategori == 'Proses' ? 'selected' : '').'>Proses</option>
                                                        <option value="Selesai" '.($status_kategori == 'Selesai' ? 'selected' : '').'>Selesai</option>
                                                        <option value="Diambil" '.($status_kategori == 'Diambil' ? 'selected' : '').'>Diambil</option>
                                                    </select>
                                                    <input type="hidden" name="update_status_langsung" value="1">
                                                </form>
                                            </td>
                                            <td class="text-center">
                                                <a href="view.php?id='.$row['id_transaksi'].'" class="btn btn-sm btn-outline-primary btn-custom">Detail</a>
                                                <a href="update.php?id='.$row['id_transaksi'].'" class="btn btn-sm btn-outline-secondary btn-custom">Edit</a>
                                            </td>
                                        </tr>';
                                    }
                                } else {
                                    echo '<tr><td colspan="7" class="text-center">Data tidak ditemukan</td></tr>';
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </body>
</html>