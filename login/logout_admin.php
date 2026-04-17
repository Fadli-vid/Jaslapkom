<?php
session_start();
unset($_SESSION['admin']);
unset($_SESSION['nama']); // jika nama hanya untuk admin
header('Location: ../login/index.php');
exit;
?>