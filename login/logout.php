<?php
session_start();
unset($_SESSION['pelanggan']); // hanya logout pelanggan
header('Location: ../login/login_user.php');
exit;
?>
