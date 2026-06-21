<?php 
    session_start();
    if(!isset($_SESSION['nama'])){
        header('location: ../login.php');
        exit;
    }

    require_once('../library/database.php');
    
    // Instansiasi class Database
    $db = new Database(); 
    
    // Pastikan ID ada dan valid (integer)
    $id_transaksi = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    
    // Mengambil data untuk di-edit
    $query = "SELECT * FROM transaksi WHERE id_transaksi = $id_transaksi";
    $result = $db->query($query);
    $row = $result->fetch_assoc();

    // Jika data tidak ditemukan
    if (!$row) {
        header("location: index.php");
        exit;
    }

    if(isset($_POST['submit'])){
        // Sanitasi input agar lebih aman
        $nama_pelanggan    = $db->escape($_POST['nama_pelanggan']);
        $jenis_paket       = $db->escape($_POST['jenis_paket']);
        $berat_satuan      = (float)$_POST['berat_satuan'];
        $total_harga       = (int)$_POST['total_harga'];
        $status_pengerjaan = $db->escape($_POST['status_pengerjaan']);
        $status_pembayaran = $db->escape($_POST['status_pembayaran']);

        // Query UPDATE
        $sql = "UPDATE transaksi SET 
                nama_pelanggan    = '$nama_pelanggan',
                jenis_paket       = '$jenis_paket',
                berat_satuan      = '$berat_satuan',
                total_harga       = $total_harga,
                status_pengerjaan = '$status_pengerjaan',
                status_pembayaran = '$status_pembayaran'
                WHERE id_transaksi = $id_transaksi";

        if ($db->query($sql)) {
            header("location: index.php");
            exit;
        }
    }
?>
<html>
    <?php include '../library/header.php'; ?>
    <style>
        body { background: #f1f5f9; min-height: 100vh; }
        .card-custom { background-color: white; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); padding: 30px; }
        .main-content { margin-left: 260px; padding: 40px; }
    </style>

    <body>
        <?php include '../library/navbar.php'; ?>

        <div class="main-content">
            <div class="container d-flex justify-content-center">
                <div class="card-custom w-100" style="max-width: 650px;">
                    <h2 class="mb-4 fw-bold text-dark border-bottom pb-3">Update Order</h2>
                    
                    <form method="POST" id="formOrder">                
                        <div class="form-group mb-3">
                            <label>Nama Pelanggan</label>
                            <input value="<?php echo htmlspecialchars($row['nama_pelanggan']);?>" type="text" class="form-control" name="nama_pelanggan" required>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label>Jenis Paket</label>
                            <select class="form-select" id="jenis_paket" name="jenis_paket" onchange="hitungTotal()" required>
                                <option value="Cuci Setrika" <?php if($row['jenis_paket'] == 'Cuci Setrika') echo 'selected'; ?>>Cuci Setrika (Rp 7.000)</option>
                                <option value="Cuci Kering" <?php if($row['jenis_paket'] == 'Cuci Kering') echo 'selected'; ?>>Cuci Kering (Rp 5.000)</option>
                                <option value="Setrika Saja" <?php if($row['jenis_paket'] == 'Setrika Saja') echo 'selected'; ?>>Setrika Saja (Rp 4.000)</option>
                                <option value="Bed Cover / Selimut" <?php if($row['jenis_paket'] == 'Bed Cover / Selimut') echo 'selected'; ?>>Bed Cover / Selimut (Rp 15.000)</option>
                            </select>
                        </div> 
                        
                        <div class="row">
                            <div class="col-md-6 form-group mb-3">
                                <label>Jumlah (Kg/Pcs)</label>
                                <input value="<?php echo $row['berat_satuan'];?>" type="number" step="any" class="form-control" id="berat_satuan" name="berat_satuan" oninput="hitungTotal()" required>
                            </div>
                            <div class="col-md-6 form-group mb-3">
                                <label>Total Harga (Rp)</label>
                                <input value="<?php echo $row['total_harga'];?>" type="number" class="form-control bg-light" id="total_harga" name="total_harga" readonly required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group mb-4">
                                <label>Status Pengerjaan</label>
                                <select class="form-select" name="status_pengerjaan" required>
                                    <option value="Baru" <?php if($row['status_pengerjaan'] == 'Baru') echo 'selected'; ?>>Baru</option>
                                    <option value="Proses" <?php if($row['status_pengerjaan'] == 'Proses') echo 'selected'; ?>>Proses</option>
                                    <option value="Selesai" <?php if($row['status_pengerjaan'] == 'Selesai') echo 'selected'; ?>>Selesai</option>
                                </select>
                            </div>
                            <div class="col-md-6 form-group mb-4">
                                <label>Status Pembayaran</label>
                                <select class="form-select" name="status_pembayaran" required>
                                    <option value="Belum Lunas" <?php if($row['status_pembayaran'] == 'Belum Lunas') echo 'selected'; ?>>Belum Lunas</option>
                                    <option value="Lunas" <?php if($row['status_pembayaran'] == 'Lunas') echo 'selected'; ?>>Lunas</option>
                                </select>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary px-4" name="submit">Simpan Perubahan</button>
                        <a href="index.php" class="btn btn-secondary px-4">Cancel</a>
                    </form>
                </div>
            </div>
        </div>

        <script>
            function hitungTotal() {
                const paket = document.getElementById('jenis_paket').value;
                const jumlah = Math.ceil(parseFloat(document.getElementById('berat_satuan').value) || 0);
                const harga = { "Cuci Setrika": 7000, "Cuci Kering": 5000, "Setrika Saja": 4000, "Bed Cover / Selimut": 15000 };
                document.getElementById('total_harga').value = jumlah * (harga[paket] || 0);
            }
        </script>
    </body>
</html>