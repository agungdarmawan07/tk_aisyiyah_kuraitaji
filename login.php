<?php 
session_start();
if (isset($_SESSION['id_orangtua'])) {
    header("Location: orangtua/index.php");
    exit();
}
if (isset($_SESSION['id_admin'])) {
    header("Location: admin/index.php");
    exit();
}
include 'templates/header.php'; 
?>

<div class="login-page-container">
    <div class="login-card">
        <div class="login-header">
            <img src="assets/images/logotk - Diedit.png" alt="Logo TK Aisyiyah" class="login-logo">
            <h3>Selamat Datang Kembali</h3>
            <p>Silakan login ke akun Anda</p>
        </div>

        <?php 
        if (isset($_GET['error'])) {
            echo '<p class="error-message">' . htmlspecialchars($_GET['error']) . '</p>';
        }
        ?>

        <form action="proses_login.php" method="POST" class="login-form">
            <div class="input-group">
                <label for="username">Email / Username Admin</label>
                <input type="text" id="username" name="username" placeholder="Masukkan email atau username" required>
            </div>
            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required>
            </div>

            <div class="input-group role-selector">
                <label>Login sebagai:</label>
                <div class="role-options">
                    <input type="radio" id="role_orangtua" name="role" value="orangtua" checked>
                    <label for="role_orangtua">Orang Tua</label>
                    <input type="radio" id="role_admin" name="role" value="admin">
                    <label for="role_admin">Admin</label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary-yellow btn-full">Login</button>
        </form>
        <div class="login-footer">
            <p>Belum punya akun orang tua? <a href="register_orangtua.php">Daftar di sini</a></p>
        </div>
    </div>
</div>


<?php include 'templates/footer.php'; ?>