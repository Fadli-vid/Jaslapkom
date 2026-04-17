<?php
// Halaman pemesanan untuk pelanggan yang login
session_start();
if (!isset($_SESSION['pelanggan'])) {
  header('Location: ../../login/login_user.php');
  exit;
}
$is_direct = (basename($_SERVER['PHP_SELF']) == 'pemesanan.php');
if ($is_direct) {
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar Pesanan Saya</title>
  <link rel="stylesheet" href="../../tampilan/bower_components/bootstrap/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="../../tampilan/bower_components/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="../../tampilan/dist/css/AdminLTE.min.css">
  <link rel="stylesheet" href="../../tampilan/dist/css/skins/_all-skins.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
<?php }
?>
<style>
.pemesanan-card {
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 2px 12px rgba(0,0,0,0.07);
  margin-top: 30px;
  padding: 0;
  border: none;
}
.pemesanan-header {
  background: #3C8DBC;
  color: #fff;
  border-radius: 12px 12px 0 0;
  padding: 24px 10px 10px 10px;
  text-align: center;
}
.pemesanan-header h2, .pemesanan-header h3, .pemesanan-header .box-title {
  margin-bottom: 0;
  font-weight: 700;
}
.pemesanan-header p {
  color: #e3e3e3;
  margin-top: 8px;
}
.pemesanan-table th {
  background: #f5f5f5;
  color: #333;
  font-weight: 600;
  text-align: center;
}
.pemesanan-table td {
  vertical-align: middle !important;
}
.pemesanan-table .label {
  font-size: 13px;
  padding: 5px 10px;
  border-radius: 6px;
}
.pemesanan-table .btn-xs {
  border-radius: 6px;
  font-size: 13px;
  padding: 4px 10px;
}
@media (max-width: 767px) {
  .pemesanan-header { padding: 16px 2px 8px 2px; }
  .pemesanan-card { padding: 0; }
}
</style>
<?php
include_once "../../model/m_transaksi.php";
include_once "../../model/m_riwayat.php";
include_once "../../model/m_pelanggan.php";
require_once('../../koneksi/+koneksi.php');
require_once('../../model/database.php');
$connection = new Database($host, $user, $pass, $database);
$transaksi = new Transaksi($connection);
$riwayat = new Riwayat($connection);
$pelanggan = new Pelanggan($connection);
$id_pelanggan = $_SESSION['pelanggan'];

// Ambil semua transaksi milik pelanggan ini
$query = $connection->conn->query("SELECT t.* FROM transaksi t JOIN riwayat r ON t.invoice = r.no_transaksi WHERE r.no_pelanggan = '$id_pelanggan' ORDER BY t.tanggal_masuk DESC");
?>
<section class="content">
  <div class="container">
    <div class="row">
      <div class="col-md-12" style="margin-bottom:20px;">
        <a href="../../index.php" class="btn btn-default"><i class="fa fa-arrow-left"></i> Kembali ke Halaman Utama</a>
      </div>
      <div class="col-md-12">
        <div class="box box-solid pemesanan-card">
          <div class="box-header with-border pemesanan-header">
            <h3 class="box-title" style="font-size: 24px; font-weight: bold;">Daftar Pesanan Saya</h3>
            <p>Berikut adalah daftar pesanan/service yang pernah Anda lakukan.</p>
          </div>
          <div class="box-body">
            <div class="table-responsive">
              <table class="table table-bordered table-hover pemesanan-table" style="background:#fff;">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>No Invoice</th>
                    <th>Tanggal Masuk</th>
                    <th>Nama Barang</th>
                    <th>Estimasi</th>
                    <th>Status</th>
                    <th>Biaya</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                <?php $no=1; while($data = $query->fetch_object()) { ?>
                  <tr>
                    <td><?= $no++; ?></td>
                    <td><span class="label label-default"><?= htmlspecialchars($data->invoice); ?></span></td>
                    <td><?= date('d-m-Y', strtotime($data->tanggal_masuk)); ?></td>
                    <td><?= htmlspecialchars($data->nama_barang); ?></td>
                    <td><?= htmlspecialchars($data->estimasi); ?></td>
                    <td>
                      <?php if($data->status == 'Lunas') { ?>
                        <span class="label label-success">Lunas</span>
                      <?php } elseif($data->status == 'Selesai') { ?>
                        <span class="label label-primary">Selesai</span>
                      <?php } elseif($data->status == 'Pemeriksaan Awal') { ?>
                        <span class="label label-warning">Pemeriksaan Awal</span>
                      <?php } elseif($data->status == 'Menunggu') { ?>
                        <span class="label label-default">Menunggu</span>
                      <?php } elseif($data->status == 'Dikirim') { ?>
                        <span class="label label-info">Dikirim</span>
                      <?php } else { ?>
                        <span class="label label-info"><?= htmlspecialchars($data->status); ?></span>
                      <?php } ?>
                    </td>
                    <td>Rp. <?= number_format($data->biaya,0,",","."); ?></td>
                    <td>
                      <a href="../../index.php?halaman=status&invoice=<?= urlencode($data->invoice); ?>" class="btn btn-info btn-xs" style="margin-bottom:3px;"><i class="fa fa-info-circle"></i> Detail</a>
                      <?php if($data->status != 'Lunas' && $data->status != 'Selesai') { ?>
                        <button class="btn btn-success btn-xs" style="margin-bottom:3px;" onclick="window.location='../../index.php?halaman=status&invoice=<?=urlencode($data->invoice);?>#btnBayar'"><i class="fa fa-credit-card"></i> Bayar</button>
                      <?php } ?>
                      <?php if($data->status == 'Selesai' && $data->nama_pengambil == '') { ?>
                        <span class="label label-warning">Belum Diambil</span>
                      <?php } elseif($data->status == 'Selesai' && $data->nama_pengambil != '') { ?>
                        <span class="label label-success">Sudah Diambil</span>
                      <?php } ?>
                    </td>
                  </tr>
                <?php } ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php if ($is_direct) { ?>
</div>
<script src="../../tampilan/bower_components/jquery/dist/jquery.min.js"></script>
<script src="../../tampilan/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="../../tampilan/dist/js/adminlte.min.js"></script>
</body>
</html>
<?php } ?>
