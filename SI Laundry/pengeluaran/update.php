<?php 
    session_start();
    if(!isset($_SESSION['nama'])){
        header('location: ../login.php');
        exit; 
    }
    
    require_once('../library/database.php');

  
    class Pengeluaran extends Database {
        public function __construct() {
            parent::__construct();
        }

        public function getPengeluaranById($id) {
            $id = (int)$id;
            return $this->query("SELECT * FROM pengeluaran WHERE id_pengeluaran = $id")->fetch_assoc();
        }

        public function updatePengeluaran($id, $nama, $nominal, $tanggal, $catatan) {
            $id      = (int)$id;
            $nama    = $this->escape($nama);
            $nominal = (int)$nominal;
            $tanggal = $this->escape($tanggal);
            $catatan = $this->escape($catatan);

            $sql = "UPDATE pengeluaran SET 
                    nama_pengeluaran = '$nama',
                    nominal = $nominal,
                    tanggal_pengeluaran = '$tanggal',
                    catatan = '$catatan'
                    WHERE id_pengeluaran = $id";
            
            return $this->query($sql);
        }
    }

    $pengeluaranModel = new Pengeluaran();
    $id = $_GET['id'];
    $row = $pengeluaranModel->getPengeluaranById($id);

    if(isset($_POST['submit'])){
        if($pengeluaranModel->updatePengeluaran($id, $_POST['nama_pengeluaran'], $_POST['nominal'], $_POST['tanggal_pengeluaran'], $_POST['catatan'])){
            header("location: index.php");
            exit;
        } else {
            echo "<script>alert('Gagal update data!');</script>";
        }
    }
?>
<html>
    <?php include '../library/header.php'; ?>
    <style>
        body { background: linear-gradient(135deg, #e0f2fe 0%, #b9e6fe 100%); min-height: 100vh; }
        .main-content { margin-left: 260px; padding: 40px; }
    </style>
    <body>
        <?php include '../library/navbar.php'; ?>
        <div class="main-content">
            <div class="container d-flex justify-content-center">
                <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm w-100" style="max-width: 600px;">
                    <h2 class="mb-4 fw-bold text-dark border-bottom pb-3">Edit Data Pengeluaran</h2>
                    <form method="POST">                
                        <div class="form-group mb-3">
                            <label class="fw-bold mb-1">Nama Pengeluaran</label>
                            <input value="<?php echo htmlspecialchars($row['nama_pengeluaran']); ?>" type="text" class="form-control" name="nama_pengeluaran" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group mb-3">
                                <label class="fw-bold mb-1">Nominal (Rp)</label>
                                <input value="<?php echo $row['nominal']; ?>" type="number" class="form-control" name="nominal" required>
                            </div>
                            <div class="col-md-6 form-group mb-3">
                                <label class="fw-bold mb-1">Tanggal</label>
                                <input value="<?php echo $row['tanggal_pengeluaran']; ?>" type="date" class="form-control" name="tanggal_pengeluaran" required>
                            </div>
                        </div>
                        <div class="form-group mb-4">
                            <label class="fw-bold mb-1">Catatan</label>
                            <textarea class="form-control" name="catatan" rows="3"><?php echo htmlspecialchars($row['catatan']); ?></textarea>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn text-white px-4 py-2 fw-bold" style="background-color: #4BB8FA; border-radius: 8px;" name="submit">Simpan Perubahan</button>
                            <a href="index.php" class="btn btn-secondary px-4 py-2 fw-bold" style="border-radius: 8px;">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </body>
</html>