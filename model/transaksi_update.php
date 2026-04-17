<?php 
ob_start();
require_once('../koneksi/+koneksi.php');
require_once('../model/database.php');
include "../model/m_transaksi.php";

$connection = new Database($host, $user, $pass, $database);
$transaksi = new Transaksi($connection);

$invoice = $_POST['invoice'];
$biaya = (int) $connection->conn->real_escape_string($_POST['biaya']);
$biaya_tambah = (int) $connection->conn->real_escape_string($_POST['biaya_tambah']);
$status = $connection->conn->real_escape_string($_POST['status']);
$keterangan = $connection->conn->real_escape_string($_POST['keterangan']);
$estimasi = $connection->conn->real_escape_string($_POST['estimasi']);

// Hitung total biaya jika biaya_tambah diupdate
$total_biaya = $biaya + $biaya_tambah;

$transaksi->edit("UPDATE transaksi SET biaya = '$total_biaya', biaya_tambah = '$biaya_tambah', status = '$status', keterangan = '$keterangan', estimasi = '$estimasi' WHERE invoice = '$invoice'");
echo "<script>window.location='?halaman=transaksi';</script>";
?>