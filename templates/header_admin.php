<?php 
$current_page = basename($_SERVER['PHP_SELF']);
include_once '../utils/functions.php'; 
check_login_admin(); 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PPDB Online</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    <header class="main-header">
        <nav class="container">
            <a href="index.php" class="logo">Admin Panel</a>
            
            <ul class="main-nav">
                <li class="nav-item">
                    <a href="index.php" class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a href="kelola_konten.php" class="nav-link <?php echo ($current_page == 'kelola_konten.php') ? 'active' : ''; ?>">Kelola Konten</a>
                </li>
                <li class="nav-item">
                    <a href="riwayat.php" class="nav-link <?php echo ($current_page == 'riwayat.php') ? 'active' : ''; ?>">Riwayat</a>
                </li>
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link">Laporan <i class="fas fa-caret-down"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="laporan_rekap.php" target="_blank">Cetak Rekap PDF</a></li>
                        <li><a href="ekspor_excel.php">Ekspor ke Excel</a></li>
                    </ul>
                </li>
            </ul>

            <ul class="user-menu">
                <li class="nav-item">
                    <span class="welcome-text">Halo, <?php echo htmlspecialchars($_SESSION['nama_admin']); ?></span>
                </li>
                <li class="nav-item">
                    <a href="logout.php" class="btn btn-nav-logout">Logout</a>
                </li>
            </ul>
        </nav>
    </header>
    <main>