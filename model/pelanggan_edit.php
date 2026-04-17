<?php 
ob_start();
require_once('../koneksi/+koneksi.php');
require_once('../model/database.php');
include "m_pelanggan.php";

$connection = new Database($host, $user, $pass, $database);
$pelanggan = new Pelanggan($connection);

$id_pelanggan = $_POST['id_pelanggan'];
$nama = $connection->conn->real_escape_string($_POST['nama']);
$alamat = $connection->conn->real_escape_string($_POST['alamat']);
$no_hp = $connection->conn->real_escape_string($_POST['no_hp']);
$password = $connection->conn->real_escape_string($_POST['password']);

$pelanggan->edit("UPDATE pelanggan SET nama = '$nama', alamat = '$alamat', no_hp = '$no_hp', password = '$password' WHERE id_pelanggan = '$id_pelanggan'");
echo "<script>window.location='../../halaman/transaksi/data_pelanggan.php';</script>";
?>