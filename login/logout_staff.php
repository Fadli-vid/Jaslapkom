<?php
session_start();
unset($_SESSION['staff']);
unset($_SESSION['nama']); // jika nama hanya untuk staff
header('Location: ../login/index.php');
exit;
?>