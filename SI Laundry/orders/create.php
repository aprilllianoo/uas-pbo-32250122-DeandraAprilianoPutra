<?php 
    session_start();
    if(!isset($_SESSION['nama'])){
        header('location: ../login.php');
        exit;
    }
    
    require_once('../library/database.php');

    // Buat instansiasi database
    $db = new Database(); 
    
    if(isset($_POST['submit'])){
        $nama_pelanggan    = $db->escape($_POST['nama_pelanggan']);
        $no_hp             = $db->escape($_POST['no_hp']);
        $alamat            = $db->escape($_POST['alamat']);
        $jenis_paket       = $db->escape($_POST['jenis_paket']);
        $berat_satuan      = (float)$_POST['berat_satuan'];
        $total_harga       = (int)$_POST['total_harga'];
        $status_pengerjaan = $db->escape($_POST['status_pengerjaan']);
        $status_pembayaran = $db->escape($_POST['status_pembayaran']);
        
        $tanggal_transaksi = date('Y-m-d');
        
        if($status_pengerjaan == 'Diambil') {
            $tanggal_pengambilan = "'$tanggal_transaksi'";
            $tab_tujuan = "diambil";
        } elseif($status_pengerjaan == 'Selesai') {
            $tanggal_pengambilan = "NULL";
            $tab_tujuan = "selesai";
        } else {
            $tanggal_pengambilan = "NULL";
            $tab_tujuan = "proses";
        }
        
        $sql = "INSERT INTO transaksi (nama_pelanggan, no_hp, alamat, jenis_paket, berat_satuan, total_harga, status_pengerjaan, status_pembayaran, tanggal_transaksi, tanggal_pengambilan) 
                VALUES ('$nama_pelanggan', '$no_hp', '$alamat', '$jenis_paket', '$berat_satuan', '$total_harga', '$status_pengerjaan', '$status_pembayaran', '$tanggal_transaksi', $tanggal_pengambilan)";
        
        // Gunakan $db->query() bukan $connection->query()
        if($db->query($sql)) {
            header("location: index.php?tab=" . $tab_tujuan);
            exit;
        } else {
            echo "<script>alert('Gagal menyimpan data!');</script>";
        }
    }
?>
<html>
    <?php include '../library/header.php'; ?>
    <style>
        body {
            background: linear-gradient(135deg, #e0f2fe 0%, #b9e6fe 100%);
            min-height: 100vh;
        }
        .main-content {
            margin-left: 260px;
            padding: 40px;
        }
    </style>

    <body>
        
        <?php include '../library/navbar.php'; ?>

        <div class="main-content">
            <div class="container d-flex justify-content-center">
                <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm w-100" style="max-width: 650px;">
                    <h2 class="mb-4 text-dark fw-bold border-bottom pb-3">Form Tambah Order Laundry</h2>
                    
                    <form method="POST">             
                        <div class="row">
                            <div class="col-md-6 form-group mb-3">
                                <label for="nama_pelanggan" class="fw-bold mb-1">Nama Pelanggan</label>
                                <input type="text" class="form-control" id="nama_pelanggan" placeholder="Nama pelanggan" name="nama_pelanggan" required>
                            </div>
                            <div class="col-md-6 form-group mb-3">
                                <label for="no_hp" class="fw-bold mb-1">No. HP / WhatsApp</label>
                                <input type="text" class="form-control" id="no_hp" placeholder="Contoh: 08123456789" name="no_hp" required>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="alamat" class="fw-bold mb-1">Alamat Pelanggan</label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="2" placeholder="Masukkan alamat lengkap" required></textarea>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="jenis_paket" class="fw-bold mb-1">Jenis Paket</label>
                            <select class="form-select" id="jenis_paket" name="jenis_paket" onchange="hitungTotal()" required>
                                <option value="" disabled selected>-- Pilih Paket Laundry --</option>
                                <option value="Cuci Setrika">Cuci Setrika (Rp 7.000 / Kg)</option>
                                <option value="Cuci Kering">Cuci Kering (Rp 5.000 / Kg)</option>
                                <option value="Setrika Saja">Setrika Saja (Rp 4.000 / Kg)</option>
                                <option value="Bed Cover / Selimut">Bed Cover / Selimut (Rp 15.000 / Pcs)</option>
                            </select>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 form-group mb-3">
                                <label for="berat_satuan" class="fw-bold mb-1">Jumlah (Kg / Pcs)</label>
                                <input type="number" step="any" class="form-control" id="berat_satuan" name="berat_satuan" placeholder="Contoh: 3 atau 1" oninput="hitungTotal()" min="0.1" required>
                            </div>
                            
                            <div class="col-md-6 form-group mb-3">
                                <label for="total_harga" class="fw-bold mb-1">Total Harga (Rp)</label>
                                <input type="number" class="form-control bg-light" id="total_harga" name="total_harga" placeholder="Otomatis Terhitung" readonly required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group mb-4">
                                <label for="status_pengerjaan" class="fw-bold mb-1">Status Pengerjaan</label>
                                <select class="form-select" id="status_pengerjaan" name="status_pengerjaan" required>
                                    <option value="Proses" selected>Sedang Proses</option>
                                    <option value="Selesai">Selesai</option>
                                    <option value="Diambil">Diambil</option>
                                </select>
                            </div>

                            <div class="col-md-6 form-group mb-4">
                                <label for="status_pembayaran" class="fw-bold mb-1">Status Pembayaran</label>
                                <select class="form-select" id="status_pembayaran" name="status_pembayaran" required>
                                    <option value="Belum Lunas" selected>Belum Lunas</option>
                                    <option value="Lunas">Lunas</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-2 mt-2">
                            <button type="submit" class="btn text-white px-4 py-2 fw-bold" style="background-color: #4BB8FA; border-radius: 8px;" name="submit">Simpan Transaksi</button>
                            <a href="index.php" class="btn btn-outline-secondary px-4 py-2 fw-bold" style="border-radius: 8px;">Cancel</a>
                        </div>
                    </form> 
                </div>
            </div>
        </div>

        <script>
            function hitungTotal() {
                const jenisPaket = document.getElementById('jenis_paket').value;
                let jumlahInput = document.getElementById('berat_satuan').value;
                const inputTotalHarga = document.getElementById('total_harga');

                if (!jenisPaket || !jumlahInput || jumlahInput <= 0) {
                    inputTotalHarga.value = "";
                    return;
                }

                let jumlah = parseFloat(jumlahInput);
                let hargaPerUnit = 0;

                switch (jenisPaket) {
                    case "Cuci Setrika":
                        hargaPerUnit = 7000;
                        jumlah = Math.ceil(jumlah); 
                        break;
                    case "Cuci Kering":
                        hargaPerUnit = 5000;
                        jumlah = Math.ceil(jumlah);
                        break;
                    case "Setrika Saja":
                        hargaPerUnit = 4000;
                        jumlah = Math.ceil(jumlah);
                        break;
                    case "Bed Cover / Selimut":
                        hargaPerUnit = 15000;
                        jumlah = Math.ceil(jumlah); 
                        break;
                    default:
                        hargaPerUnit = 0;
                }

                const total = jumlah * hargaPerUnit;
                inputTotalHarga.value = total;
            }
        </script>
    </body>
</html>