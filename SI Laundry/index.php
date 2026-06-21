<?php 
    session_start();

    // Cek login
    if(!isset($_SESSION['nama'])){
        header('location: login.php');
        exit; 
    }
    
    require_once('library/database.php');

    // OOP: Inheritance (Mewarisi class Database)
    class Dashboard extends Database {

        public function __construct() {
            parent::__construct();
        }

        // Method hitung total data
        public function getStatistik($table, $column, $condition) {
            $query = "SELECT COUNT(*) AS total FROM $table WHERE $column = '$condition'";
            $result = $this->query($query)->fetch_assoc();
            return $result['total'] ?? 0;
        }

        // Method sum nominal kolom
        public function getTotalSum($table, $column, $condition = null) {
            $where = $condition ? "WHERE $condition" : "";
            $query = "SELECT SUM($column) AS total FROM $table $where";
            $result = $this->query($query)->fetch_assoc();
            return $result['total'] ?? 0;
        }
    }

    // OOP: Instansiasi Object
    $dashboard = new Dashboard(); 

    // Ambil data statistik dashboard
    $total_pendapatan = $dashboard->getTotalSum('transaksi', 'total_harga', "status_pembayaran = 'Lunas'");
    $total_pengeluaran = $dashboard->getTotalSum('pengeluaran', 'nominal');
    
    $status_baru = $dashboard->getStatistik('transaksi', 'status_pengerjaan', 'Proses');
    $status_proses = $dashboard->getStatistik('transaksi', 'status_pengerjaan', 'Selesai');
    $status_selesai = $dashboard->getStatistik('transaksi', 'status_pengerjaan', 'Diambil');
?>
<html>
    <?php include 'library/header.php'; ?>
    <style>
        :root {
            --primary: #1D4ED8;
            --primary-hover: #2563EB;
            --bg: #F8FAFC;
            --card-bg: #FFFFFF;
            --text-main: #1E293B;
            --text-muted: #64748B;
            --border: #E2E8F0;
        }

        body { background-color: var(--bg); min-height: 100vh; font-family: 'Segoe UI', sans-serif; color: var(--text-main); }
        .main-content { margin-left: 260px; padding: 40px; }
        .banner-welcome { background-color: var(--card-bg); padding: 30px; border-radius: 12px; border: 1px solid var(--border); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        .card-custom { border-radius: 12px; border: 1px solid var(--border); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); background-color: var(--card-bg); padding: 24px 20px; height: 100%; transition: 0.3s; }
        .card-custom:hover { border-color: var(--primary); }
        .card-shortcut { background-color: var(--primary); color: white; transition: 0.3s; text-decoration: none; border-radius: 12px; display: flex; flex-direction: column; align-items: center; justify-content: center; }
        .card-shortcut:hover { background-color: var(--primary-hover); transform: translateY(-2px); color: white; }
    </style>

    <body>
        <?php include 'library/navbar.php'; ?>

        <div class="main-content">
            <div class="row mb-4">
                <div class="col-12">
                    <div class="banner-welcome shadow-sm">
                        <h2 class="fw-bold text-dark m-0">Selamat Datang, <?php echo $_SESSION['nama']; ?></h2>
                        <p class="text-muted m-0 mt-1">Ringkasan operasional SI Laundry hari ini.</p>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <?php 
                $stats = [
                    ["Sedang Proses", $status_baru],
                    ["Siap Diambil", $status_proses],
                    ["Telah Diambil", $status_selesai]
                ];
                foreach($stats as $stat) { ?>
                    <div class="col-md-4">
                        <div class="card card-custom border-start border-primary border-4">
                            <span class="text-muted small fw-bold text-uppercase"><?php echo $stat[0]; ?></span>
                            <h3 class="fw-bold text-dark mt-3 mb-0"><?php echo $stat[1]; ?> <span class="fs-6 fw-normal text-muted">Order</span></h3>
                        </div>
                    </div>
                <?php } ?>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="card card-custom border-start border-primary border-4">
                        <span class="text-muted small fw-bold text-uppercase">Total Pendapatan</span>
                        <h3 class="fw-bold text-dark mt-3 mb-0">Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?></h3>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-custom border-start border-primary border-4">
                        <span class="text-muted small fw-bold text-uppercase">Total Pengeluaran</span>
                        <h3 class="fw-bold text-dark mt-3 mb-0">Rp <?php echo number_format($total_pengeluaran, 0, ',', '.'); ?></h3>
                    </div>
                </div>
                <div class="col-md-4">
                    <a href="orders/create.php" class="card card-custom card-shortcut">
                        <i class="bi bi-plus-circle-fill fs-2 mb-2"></i>
                        <span class="fw-bold text-uppercase" style="font-size: 0.9rem;">Tambah Order</span>
                    </a>
                </div>
            </div>
        </div>
    </body>
</html>