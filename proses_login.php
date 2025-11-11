<?php
session_start();
require_once 'config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if ($role == 'orangtua') {
        $query = "SELECT * FROM tbl_orangtua WHERE email = '$username'";
        $result = mysqli_query($koneksi, $query);

        if (mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);
            if ($password == $user['password']) {
                $_SESSION['id_orangtua'] = $user['id'];
                $_SESSION['nama_orangtua'] = $user['nama_lengkap'];
                header("Location: orangtua/index.php");
                exit();
            } else {
                header("Location: login.php?error=Password salah!");
                exit();
            }
        } else {
            header("Location: login.php?error=Email tidak ditemukan!");
            exit();
        }

    } elseif ($role == 'admin') {
        $query = "SELECT * FROM tbl_admin WHERE username = '$username'";
        $result = mysqli_query($koneksi, $query);

        if (mysqli_num_rows($result) == 1) {
            $admin = mysqli_fetch_assoc($result);
            if ($password == $admin['password']) {
                $_SESSION['id_admin'] = $admin['id'];
                $_SESSION['nama_admin'] = $admin['nama_lengkap'];
                header("Location: admin/index.php");
                exit();
            } else {
                header("Location: login.php?error=Password admin salah!");
                exit();
            }
        } else {
            header("Location: login.php?error=Username admin tidak ditemukan!");
            exit();
        }

    } else {
        header("Location: login.php?error=Peran tidak valid!");
        exit();
    }
}
?>