<?php 
    session_start();
    
    // Cek login
    if(!isset($_SESSION['nama'])){ header('location: ../login.php'); exit; }

    require_once('../library/database.php');

    // OOP: Inheritance (Mewarisi class Database)
    class Laporan extends Database {
        
        public function __construct() {
            parent::__construct(); 
        }

        // Method hitung total nominal kolom
        public function getSummary($table, $column, $where) {
            $query = "SELECT SUM($column) AS total FROM $table $where";
            $result = $this->query($query);
            return $result->fetch_assoc()['total'] ?? 0;
        }

        // Method ambil semua data
        public function getData($table, $where, $orderBy) {
            return $this->query("SELECT * FROM $table $where ORDER BY $orderBy DESC");
        }
    }

    // OOP: Instansiasi Object
    $laporanModel = new Laporan();

    // Filter tanggal dari URL
    $tgl_awal = $_GET['tgl_awal'] ?? '';
    $tgl_akhir = $_GET['tgl_akhir'] ?? '';
    
    $where_trans = "WHERE status_pembayaran = 'Lunas'";
    $where_peng = "WHERE 1=1";
    
    if($tgl_awal && $tgl_akhir){
        $where_trans .= " AND tanggal_transaksi BETWEEN '$tgl_awal' AND '$tgl_akhir'";
        $where_peng .= " AND tanggal_pengeluaran BETWEEN '$tgl_awal' AND '$tgl_akhir'";
    }

    // Ambil summary data keuangan
    $total_pemasukan = $laporanModel->getSummary('transaksi', 'total_harga', $where_trans);
    $total_pengeluaran = $laporanModel->getSummary('pengeluaran', 'nominal', $where_peng);
    $keuntungan_bersih = $total_pemasukan - $total_pengeluaran;
?>
<html>
    <?php include '../library/header.php'; ?>
    <style>
        :root { --primary: #1D4ED8; --bg: #F8FAFC; --border: #E2E8F0; --text-main: #1E293B; }
        body { background-color: var(--bg); min-height: 100vh; font-family: 'Segoe UI', sans-serif; color: var(--text-main); }
        .main-content { margin-left: 260px; padding: 40px; }
        .card-summary { border-radius: 12px; border: 1px solid var(--border); padding: 24px; background: white; }
        .label-summary { font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: #64748B; margin-bottom: 8px; }
        .value-summary { font-size: 1.4rem; font-weight: 800; }
        .val-pemasukan { color: #059669; background: #ECFDF5; padding: 4px 10px; border-radius: 6px; }
        .val-pengeluaran { color: #DC2626; background: #FEF2F2; padding: 4px 10px; border-radius: 6px; }
        .val-bersih { color: #2563EB; background: #EFF6FF; padding: 4px 10px; border-radius: 6px; }
        .table-custom { width: 100%; border-collapse: separate; border-spacing: 0; border: 1px solid var(--border); border-radius: 12px; overflow: hidden; background: white; }
        .table-custom thead th { background-color: var(--primary); color: white; padding: 14px; font-size: 0.85rem; text-transform: uppercase; }
        .table-custom td { padding: 14px; border-bottom: 1px solid var(--border); }
        @media print { .no-print { display: none !important; } .main-content { margin-left: 0 !important; padding: 20px !important; } }
    </style>

    <body>
        <div class="no-print"><?php include '../library/navbar.php'; ?></div>
        
        <div class="main-content">
            <form method="GET" class="card-summary shadow-sm mb-4 no-print">
                <div class="row align-items-end g-3">
                    <div class="col-md-4">
                        <label class="label-summary">Dari Tanggal</label>
                        <input type="date" name="tgl_awal" class="form-control" value="<?php echo $tgl_awal; ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="label-summary">Sampai Tanggal</label>
                        <input type="date" name="tgl_akhir" class="form-control" value="<?php echo $tgl_akhir; ?>">
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary w-100">Filter Laporan</button>
                    </div>
                </div>
            </form>

            <div class="card-summary shadow-sm mb-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold m-0">Laporan Keuangan</h2>
                    <button onclick="window.print()" class="btn btn-outline-primary no-print">Cetak Laporan</button>
                </div>
                <div class="row g-4">
                    <div class="col-md-4"><div class="label-summary">Total Pemasukan</div><div class="value-summary"><span class="val-pemasukan">Rp <?php echo number_format($total_pemasukan, 0, ',', '.'); ?></span></div></div>
                    <div class="col-md-4"><div class="label-summary">Total Pengeluaran</div><div class="value-summary"><span class="val-pengeluaran">Rp <?php echo number_format($total_pengeluaran, 0, ',', '.'); ?></span></div></div>
                    <div class="col-md-4"><div class="label-summary">Keuntungan Bersih</div><div class="value-summary"><span class="val-bersih">Rp <?php echo number_format($keuntungan_bersih, 0, ',', '.'); ?></span></div></div>
                </div>
            </div>

            <ul class="nav nav-tabs mb-4">
                <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabMasuk">Rincian Pemasukan</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabKeluar">Rincian Pengeluaran</button></li>
            </ul>

            <div class="tab-content">
                <div class="tab-pane fade show active" id="tabMasuk">
                    <table class="table table-custom">
                        <thead><tr><th>ID</th><th>Tanggal</th><th>Paket</th><th>Pelanggan</th><th>Total Pembayaran</th></tr></thead>
                        <tbody>
                            <?php 
                            $dataMasuk = $laporanModel->getData('transaksi', $where_trans, 'id_transaksi');
                            while($m = $dataMasuk->fetch_assoc()){ 
                                echo "<tr><td class='fw-bold'>TR-{$m['id_transaksi']}</td><td>".date('d-m-Y', strtotime($m['tanggal_transaksi']))."</td><td>{$m['jenis_paket']}</td><td>{$m['nama_pelanggan']}</td><td><span class='val-pemasukan fw-bold'>Rp ".number_format($m['total_harga'], 0, ',', '.')."</span></td></tr>"; 
                            } ?>
                        </tbody>
                    </table>
                </div>
                <div class="tab-pane fade" id="tabKeluar">
                    <table class="table table-custom">
                        <thead><tr><th>ID</th><th>Tanggal</th><th>Kategori</th><th>Nama</th><th>Catatan</th><th>Total</th></tr></thead>
                        <tbody>
                            <?php 
                            $dataKeluar = $laporanModel->getData('pengeluaran', $where_peng, 'id_pengeluaran');
                            while($k = $dataKeluar->fetch_assoc()){ 
                                echo "<tr><td class='fw-bold'>EX-{$k['id_pengeluaran']}</td><td>".date('d-m-Y', strtotime($k['tanggal_pengeluaran']))."</td><td>{$k['catatan']}</td><td>{$k['nama_pengeluaran']}</td><td>".($k['catatan'] ?: '-')."</td><td><span class='val-pengeluaran fw-bold'>Rp ".number_format($k['nominal'], 0, ',', '.')."</span></td></tr>"; 
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </body>
</html>