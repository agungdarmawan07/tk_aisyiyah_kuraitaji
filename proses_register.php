<?php
include 'config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $password = $_POST['password'];
    $konfirmasi_password = $_POST['konfirmasi_password'];

    if ($password !== $konfirmasi_password) {
        header("Location: register_orangtua.php?error=Konfirmasi password tidak cocok!");
        exit();
    }

    $check_email_query = "SELECT * FROM tbl_orangtua WHERE email = '$email'";
    $check_email_result = mysqli_query($koneksi, $check_email_query);
    if (mysqli_num_rows($check_email_result) > 0) {
        header("Location: register_orangtua.php?error=Email sudah terdaftar!");
        exit();
    }
    
    $plain_password = $password; 

    $query = "INSERT INTO tbl_orangtua (nama_lengkap, email, no_hp, password) VALUES ('$nama_lengkap', '$email', '$no_hp', '$plain_password')";

    if (mysqli_query($koneksi, $query)) {
        header("Location: login_orangtua.php?success=Registrasi berhasil! Silakan login.");
        exit();
    } else {
        header("Location: register_orangtua.php?error=Terjadi kesalahan. Coba lagi.");
        exit();
    }
}
?>