<?php 
    session_start();
    if(!isset($_SESSION['nama'])){
        header('location: ../login.php');
        exit;
    }
    require_once('../library/database.php');
    
    $query = "SELECT * FROM pengeluaran WHERE id_pengeluaran=".$_GET['id'];
    $result = $connection->query($query);
    $row = $result->fetch_assoc();
?>
<html>
    <?php include '../library/header.php'; ?>
    <style>
        body { background: linear-gradient(135deg, #e0f2fe 0%, #b9e6fe 100%); min-height: 100vh; }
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
        <div class="no-print"> <?php include '../library/navbar.php'; ?> </div>
        <div class="main-content">
            <div class="container d-flex flex-column align-items-center">
                <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm w-100 card-view" style="max-width: 600px;">
                    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                        <h2 class="m-0 text-dark fw-bold">Detail Pengeluaran</h2>
                        <button class="btn btn-info text-white fw-bold px-3 no-print" style="background-color: #17a2b8; border-radius: 8px;" onclick="window.print()">
                            <i class="bi bi-printer"></i> Print
                        </button>   
                    </div>
                    <form class="m-0">            
                        <div class="form-group mb-3">
                            <label class="fw-bold mb-1">Nama Pengeluaran</label>
                            <input value="<?php echo $row['nama_pengeluaran'];?>" type="text" class="form-control py-2" disabled>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group mb-3">
                                <label class="fw-bold mb-1">Nominal</label>
                                <input value="Rp <?php echo number_format($row['nominal'], 0, ',', '.');?>" type="text" class="form-control py-2" disabled>
                            </div>            
                            <div class="col-md-6 form-group mb-3">
                                <label class="fw-bold mb-1">Tanggal</label>
                                <input value="<?php echo date('d-m-Y', strtotime($row['tanggal_pengeluaran']));?>" type="text" class="form-control py-2" disabled>
                            </div>
                        </div>
                        <div class="form-group mb-4">
                            <label class="fw-bold mb-1">Catatan / Keterangan</label>
                            <textarea class="form-control" rows="3" disabled><?php echo $row['catatan'] ? $row['catatan'] : '-'; ?></textarea>
                        </div>
                        <div class="no-print">
                            <a href="index.php" class="btn btn-secondary px-4 py-2 fw-bold" style="border-radius: 8px;">Back to List</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </body>
</html>