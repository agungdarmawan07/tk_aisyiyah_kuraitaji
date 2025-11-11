<?php 
session_start();

$form_input = $_SESSION['form_input'] ?? [];
$form_errors = $_SESSION['form_errors'] ?? [];

unset($_SESSION['form_input']);
unset($_SESSION['form_errors']);

include 'templates/header.php'; 
?>

<div class="login-page-container">
    <div class="register-card"> 
        <div class="login-header">
            <h3>Buat Akun Orang Tua</h3>
            <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
        </div>

        <?php if (isset($form_errors['general'])): ?>
            <p class="error-message"><?php echo $form_errors['general']; ?></p>
        <?php endif; ?>

        <form action="proses_register.php" method="POST" class="login-form">
            <div class="input-group">
                <label for="nama_lengkap">Nama Lengkap</label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?php echo htmlspecialchars($form_input['nama_lengkap'] ?? ''); ?>" required>
                <?php if (isset($form_errors['nama_lengkap'])): ?>
                    <small class="error-text"><?php echo $form_errors['nama_lengkap']; ?></small>
                <?php endif; ?>
            </div>
            
            <div class="form-grid-2">
                 <div class="input-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($form_input['email'] ?? ''); ?>" required>
                     <?php if (isset($form_errors['email'])): ?>
                        <small class="error-text"><?php echo $form_errors['email']; ?></small>
                    <?php endif; ?>
                </div>
                <div class="input-group">
                    <label for="no_hp">Nomor HP/WhatsApp</label>
                    <input type="tel" id="no_hp" name="no_hp" value="<?php echo htmlspecialchars($form_input['no_hp'] ?? ''); ?>" required placeholder="Contoh: 081234567890">
                    <?php if (isset($form_errors['no_hp'])): ?>
                        <small class="error-text"><?php echo $form_errors['no_hp']; ?></small>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-grid-2">
                <div class="input-group">
                    <label for="password">Password (minimal 6 karakter)</label>
                    <input type="password" id="password" name="password" required>
                    <?php if (isset($form_errors['password'])): ?>
                        <small class="error-text"><?php echo $form_errors['password']; ?></small>
                    <?php endif; ?>
                </div>
                <div class="input-group">
                    <label for="konfirmasi_password">Konfirmasi Password</label>
                    <input type="password" id="konfirmasi_password" name="konfirmasi_password" required>
                     <?php if (isset($form_errors['konfirmasi_password'])): ?>
                        <small class="error-text"><?php echo $form_errors['konfirmasi_password']; ?></small>
                    <?php endif; ?>
                </div>
            </div>

            <button type="submit" class="btn btn-primary-yellow btn-full">Buat Akun</button>
        </form>
    </div>
</div>

<style>
    .error-text {
        color: var(--color-danger);
        font-size: 0.85rem;
        margin-top: 5px;
        display: block;
    }
</style>

<?php include 'templates/footer.php'; ?>