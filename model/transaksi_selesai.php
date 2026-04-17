<?php 
ob_start();
require_once('../koneksi/+koneksi.php');
require_once('../model/database.php');
require_once('../model/m_transaksi.php');

$connection = new Database($host, $user, $pass, $database);
$transaksi = new Transaksi($connection);

if (isset($_POST['invoice']) && isset($_POST['nama_pengambil'])) {
    $invoice = $_POST['invoice'];
    $nama_pengambil = $connection->conn->real_escape_string($_POST['nama_pengambil']);
    // Set status selesai
    $transaksi->edit("UPDATE transaksi SET tanggal_selesai = now(),nama_pengambil = '$nama_pengambil' WHERE invoice = '$invoice'");
    $transaksi->set_selesai($invoice, $nama_pengambil);
    echo "<script>window.location='?halaman=transaksi';</script>";
}
 ?>