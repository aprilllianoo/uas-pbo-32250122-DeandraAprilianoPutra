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

        public function addPengeluaran($nama, $nominal, $tanggal, $catatan) {

            $nama    = $this->escape($nama);
            $nominal = (int)$nominal;
            $tanggal = $this->escape($tanggal);
            $catatan = $this->escape($catatan);
            
            $sql = "INSERT INTO pengeluaran (nama_pengeluaran, nominal, tanggal_pengeluaran, catatan) 
                    VALUES ('$nama', $nominal, '$tanggal', '$catatan')";
            
            return $this->query($sql);
        }
    }

    $pengeluaranModel = new Pengeluaran();
t
    if(isset($_POST['submit'])){
        if($pengeluaranModel->addPengeluaran($_POST['nama_pengeluaran'], $_POST['nominal'], $_POST['tanggal_pengeluaran'], $_POST['catatan'])){
            header("location: index.php");
            exit;
        } else {
            echo "<script>alert('Gagal menyimpan data!');</script>";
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
                    <h2 class="mb-4 text-dark fw-bold border-bottom pb-3">Tambah Pengeluaran</h2>
                    <form method="POST">            
                        <div class="form-group mb-3">
                            <label class="fw-bold mb-1">Kategori Pengeluaran</label>
                            <select class="form-select" name="nama_pengeluaran" required>
                                <option value="" disabled selected>-- Pilih Kategori Pengeluaran --</option>
                                <option value="Belanja Operasional (Sabun, Deterjen, dll.)">Belanja Operasional (Sabun, Deterjen, dll.)</option>
                                <option value="Tagihan Listrik">Tagihan Listrik</option>
                                <option value="Tagihan Air">Tagihan Air</option>
                                <option value="Biaya Sewa Tempat">Biaya Sewa Tempat</option>
                                <option value="Pemeliharaan & Servis Alat">Pemeliharaan & Servis Alat</option>
                                <option value="Lain-lain">Lain-lain</option>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group mb-3">
                                <label class="fw-bold mb-1">Nominal (Rp)</label>
                                <input type="number" class="form-control" name="nominal" placeholder="Nominal Rupiah" required>
                            </div>
                            <div class="col-md-6 form-group mb-3">
                                <label class="fw-bold mb-1">Tanggal Pengeluaran</label>
                                <input type="date" class="form-control" name="tanggal_pengeluaran" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="fw-bold mb-1">Catatan Keterangan</label>
                            <textarea class="form-control" name="catatan" rows="3" placeholder="Contoh: Beli Rinso 5kg, bayar listrik token, dll. (opsional)"></textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn text-white px-4 py-2 fw-bold" style="background-color: #4BB8FA; border-radius: 8px;" name="submit">Simpan</button>
                            <a href="index.php" class="btn btn-outline-secondary px-4 py-2 fw-bold" style="border-radius: 8px;">Cancel</a>
                        </div>
                    </form> 
                </div>
            </div>
        </div>
    </body>
</html>