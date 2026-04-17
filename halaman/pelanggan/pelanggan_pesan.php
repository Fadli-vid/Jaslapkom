<?php
session_start();
require_once('../../koneksi/+koneksi.php');
require_once('../../model/database.php');
require_once('../../model/m_pelanggan.php');
require_once('../../model/m_transaksi.php');
require_once('../../model/m_riwayat.php');
require_once('../../model/m_daftar_service.php');
require_once('../../model/m_daftar.php');

$connection = new Database($host, $user, $pass, $database);
$pelanggan = new Pelanggan($connection);
$transaksi = new Transaksi($connection);
$riwayat = new Riwayat($connection);

$id_pelanggan = isset($_SESSION['pelanggan']) ? $_SESSION['pelanggan'] : '';
if (!$id_pelanggan) {
    echo "<script>alert('Anda harus login terlebih dahulu!');window.location='../../login/login_user.php';</script>";
    exit;
}
$data = $pelanggan->tampil($id_pelanggan)->fetch_object();

$success = false;
$error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pesan'])) {
    $tanggal = date("Ymd");
    $q = $connection->conn->query("SELECT COUNT(*) as total FROM transaksi WHERE LEFT(invoice, 12) = 'INV-".$tanggal."'");
    $row = $q ? $q->fetch_assoc() : ["total" => 0];
    $urutan = $row["total"] + 1;
    $invoice = "INV-" . $tanggal . "-" . $urutan;
    $no_transaksi = $invoice;
    $nama_barang = $connection->conn->real_escape_string($_POST['nama_barang']);
    $keluhan = $connection->conn->real_escape_string($_POST['keluhan']);
    $kelengkapan = $connection->conn->real_escape_string($_POST['kelengkapan']);
    $keterangan = $connection->conn->real_escape_string($_POST['keterangan']);
    $estimasi = isset($_POST['estimasi']) ? $connection->conn->real_escape_string($_POST['estimasi']) : '';
    $status = "Menunggu";
    $jenis_layanan = $connection->conn->real_escape_string($_POST['jenis_layanan']);
    $jenis_sparepart = $connection->conn->real_escape_string($_POST['pilih_sparepart']);
    $biaya_tambahan = 0; // Tidak ada input biaya tambahan dari pelanggan

    // Ambil harga layanan
    $harga_layanan = 0;
    if ($jenis_layanan != "") {
        $q_layanan = $connection->conn->query("SELECT harga_jasa FROM daftar_service WHERE id='$jenis_layanan'");
        if ($q_layanan && $row_layanan = $q_layanan->fetch_assoc()) {
            $harga_layanan = (int)$row_layanan['harga_jasa'];
        }
    }

    // Ambil harga sparepart
    $harga_sparepart = 0;
    if ($jenis_sparepart != "") {
        $q_sparepart = $connection->conn->query("SELECT harga FROM daftar WHERE id='$jenis_sparepart'");
        if ($q_sparepart && $row_sparepart = $q_sparepart->fetch_assoc()) {
            $harga_sparepart = (int)$row_sparepart['harga'];
        }
    }

    $biaya = $harga_layanan + $harga_sparepart + $biaya_tambahan;

    // Diskon 20% jika kode diskon benar
    $kode_diskon = isset($_POST['kode_diskon']) ? trim($_POST['kode_diskon']) : '';
    $diskon_persen = 0;
    if (strtoupper($kode_diskon) === 'WEBPOKE20') {
        $diskon_persen = 20;
        $biaya = $biaya - ($biaya * 0.2);
    }

    // Data pelanggan dari session
    $no_pelanggan = $data->id_pelanggan;
    $nama_pemilik = $data->nama;
    $alamat = $data->alamat;
    $no_hp = $data->no_hp;

    // Simpan ke database
    try {
        $transaksi->tambah(
            $invoice, $nama_barang, $nama_pemilik, $alamat, $no_hp, $keluhan, $kelengkapan,
            $keterangan, $estimasi, $status, $biaya, $jenis_layanan, $jenis_sparepart, $biaya_tambahan
        );
        $riwayat->tambah($no_pelanggan, $no_transaksi);
        $success = true;
    } catch (Exception $e) {
        $error = true;
    }
}
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<div class="container" style="max-width:600px;margin-top:40px;">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Pesan Layanan</h4>
        </div>
        <div class="card-body">
            <?php if ($success): ?>
                <div class="alert alert-success">Pesanan berhasil dikirim! <a href="../../index.php" class="btn btn-success btn-sm ml-2">Kembali</a></div>
            <?php elseif ($error): ?>
                <div class="alert alert-danger">Terjadi kesalahan, silakan coba lagi.</div>
            <?php endif; ?>
            <form method="post" autocomplete="off">
                <div class="form-group">
                    <label>Nama Barang</label>
                    <select name="nama_barang" class="form-control" required>
                        <option value="Laptop">Laptop</option>
                        <option value="PC">PC</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Keluhan</label>
                    <input type="text" name="keluhan" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Kelengkapan</label>
                    <input type="text" name="kelengkapan" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Keterangan</label>
                    <input type="text" name="keterangan" class="form-control" required>
                </div>
                <!--<div class="form-group">
                    <label>Estimasi Pengerjaan</label>
                    <select name="estimasi" class="form-control" required>
                        <option value="">-- Pilih Estimasi --</option>
                        <option value="1 Hari">1 Hari</option>
                        <option value="2 Hari">2 Hari</option>
                        <option value="3 Hari">3 Hari</option>
                        <option value="4 Hari">4 Hari</option>
                        <option value="5 Hari">5 Hari</option>
                        <option value="6 Hari">6 Hari</option>
                        <option value="7 Hari">7 Hari</option>
                    </select>
                </div>-->
                <div class="form-group">
                    <label>Jenis Layanan</label>
                    <select class="form-control" name="jenis_layanan" required>
                        <option value="">-- Pilih Jenis Layanan --</option>
                        <?php  
                        $daftarService = new DaftarService($connection);
                        $tampil= $daftarService->tampil();
                        while($layanan = $tampil->fetch_object()){
                            echo '<option value="'.$layanan->id.'">'.$layanan->keterangan.' (Rp. '.number_format($layanan->harga_jasa,0,",",".").')</option>';
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Pilih Sparepart</label>
                    <select class="form-control" name="pilih_sparepart">
                        <option value="">-- Pilih Sparepart --</option>
                        <?php  
                        $daftar = new Daftar($connection);
                        $tampil_sparepart = $daftar->tampil();
                        while($sparepart = $tampil_sparepart->fetch_object()){
                            echo '<option value="'.$sparepart->id.'">'.$sparepart->nama.' (Rp. '.number_format($sparepart->harga,0,",",".").')</option>';
                        }
                        ?>
                    </select>
                </div>
                <!--<div class="form-group">
                    <label>Biaya Tambahan</label>
                    <input type="number" name="biaya_tambahan" class="form-control" value="0" required>
                </div>-->
                <div class="form-group">
                    <label>Kode Diskon (opsional)</label>
                    <input type="text" name="kode_diskon" class="form-control" placeholder="Masukkan kode diskon jika ada">
                    <small class="form-text text-muted">Gunakan kode diskon</small>
                </div>
                <button type="submit" class="btn btn-primary" name="pesan" value="pesan">Pesan</button>
                <a href="../../index.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
