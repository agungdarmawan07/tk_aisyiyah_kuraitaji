<?php
session_start(); 

unset($_SESSION['id_orangtua']);
unset($_SESSION['nama_orangtua']);

session_destroy();

header("Location: ../login.php?success=Anda telah berhasil logout.");
exit(); 
?>