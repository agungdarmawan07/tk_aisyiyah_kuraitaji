<?php
session_start();

unset($_SESSION['id_admin']);
unset($_SESSION['nama_admin']);

session_destroy();

header("Location: ../login.php?success=Anda telah berhasil logout.");
exit();
?>