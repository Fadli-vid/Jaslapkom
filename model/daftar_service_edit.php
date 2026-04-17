<?php 
ob_start();
require_once('../koneksi/+koneksi.php');
require_once('../model/database.php');
include "m_daftar_service.php";

$connection = new Database($host, $user, $pass, $database);
$daftarService = new DaftarService($connection);

$id = $_POST['id'];
$keterangan = $connection->conn->real_escape_string($_POST['keterangan']);
$harga_jasa = $connection->conn->real_escape_string($_POST['harga_jasa']);

$daftarService->edit("UPDATE daftar_service SET keterangan = '$keterangan', harga_jasa = '$harga_jasa' WHERE id = '$id'");
echo "<script>window.location='?halaman=daftar_service';</script>";
?>