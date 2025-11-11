<?php 
$current_page = basename($_SERVER['PHP_SELF']);
include_once '../utils/functions.php'; 
check_login_orangtua(); 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Orang Tua - PPDB Online</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>
<body>
    <header class="main-header">
        <nav class="container">
            <a href="index.php" class="logo">Portal Wali Murid</a>
            <ul class="main-nav">
                <li class="nav-item">
                    <a href="index.php" class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a href="pendaftaran_anak.php" class="nav-link <?php echo ($current_page == 'pendaftaran_anak.php') ? 'active' : ''; ?>">Daftar Anak Baru</a>
                </li>
            </ul>
            <ul class="user-menu">
                <li class="nav-item">
                    <span class="welcome-text">Selamat Datang, <?php echo htmlspecialchars($_SESSION['nama_orangtua']); ?></span>
                </li>
                <li class="nav-item">
                    <a href="logout.php" class="btn btn-nav-logout">Logout</a>
                </li>
            </ul>
        </nav>
    </header>
    <main>