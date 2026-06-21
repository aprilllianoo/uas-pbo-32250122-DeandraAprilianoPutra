<?php 
    session_start();
    if(!isset($_SESSION['nama'])){
        header('location: ../login.php');
        exit;
    }

    require_once('../library/database.php');

    $db = new Database(); 
    $id_transaksi = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $query = "SELECT * FROM transaksi WHERE id_transaksi = $id_transaksi";
    $result = $db->query($query);
    
    if (!$result) {
        die("Query Error: " . $db->connection->error);
    }

    $row = $result->fetch_assoc();

    if (!$row) {
        header("location: index.php");
        exit;
    }
?>
<!DOCTYPE html>
<html>
    <?php include '../library/header.php'; ?>
    <style>
        body { background: linear-gradient(135deg, #e0f2fe 0%, #b9e6fe 100%); min-height: 100vh; }
        .form-group label { font-weight: bold; color: #343a40; margin-bottom: 5px; }
        .form-control:disabled { background-color: #f8f9fa; color: #495057; opacity: 1; }
        .main-content { margin-left: 260px; padding: 40px; }

        @media print {
            body { background: none !important; }
            .no-print, nav, .sidebar { display: none !important; }
            .main-content { margin-left: 0 !important; padding: 0 !important; }
            .card-view { box-shadow: none !important; border: none !important; padding: 0 !important; }
            .form-control:disabled { border: none !important; border-bottom: 1px solid #ccc !important; background: transparent !important; padding-left: 0 !important; }
        }
    </style>

    <body>
        <div class="no-print">
            <?php include '../library/navbar.php'; ?>
        </div>

        <div class="main-content">
            <div class="container d-flex flex-column align-items-center">
                <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm w-100 card-view" style="max-width: 650px;">
                    
                    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                        <h2 class="m-0 text-dark fw-bold">Detail Nota Laundry</h2>
                        <button class="btn btn-info text-white fw-bold px-3 no-print" style="background-color: #17a2b8; border-radius: 8px;" onclick="window.print()">
                            <i class="bi bi-printer"></i> Print Nota
                        </button>   
                    </div>

                    <form>            
                        <div class="form-group mb-3">
                            <label>Nama Pelanggan</label>
                            <input value="<?php echo htmlspecialchars($row['nama_pelanggan']); ?>" type="text" class="form-control py-2" disabled>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label>Jenis Layanan</label>
                            <input value="<?php echo htmlspecialchars($row['jenis_paket']); ?>" type="text" class="form-control py-2" disabled>
                        </div>    
                        
                        <div class="row">
                            <div class="col-md-6 form-group mb-3">
                                <label>Berat (Kg)</label>
                                <input value="<?php echo htmlspecialchars($row['berat_satuan']); ?> Kg" type="text" class="form-control py-2" disabled>
                            </div>            
                            
                            <div class="col-md-6 form-group mb-3">
                                <label>Total Bayar</label>
                                <input value="Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?>" type="text" class="form-control py-2" disabled>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group mb-4">
                                <label>Status Pengerjaan</label>
                                <input value="<?php echo htmlspecialchars($row['status_pengerjaan']); ?>" type="text" class="form-control py-2" disabled>
                            </div>

                            <div class="col-md-6 form-group mb-4">
                                <label>Status Pembayaran</label>
                                <input value="<?php echo htmlspecialchars($row['status_pembayaran']); ?>" type="text" class="form-control py-2" disabled>
                            </div>
                        </div>
                        
                        <div class="no-print mt-2">
                            <a href="index.php" class="btn btn-secondary px-4 py-2 fw-bold" style="border-radius: 8px;">Back to List</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </body>
</html>